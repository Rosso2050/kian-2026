<?php

namespace App\Http\Controllers;

use App\Entities\Course;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\UserCoupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function checkout(Request $request)
    {

        if (\Cart::getContent()->count() < 1) {
            return back()->withErrors([__('lang.empty_cart')]);
        }
        $this->validate($request, [
            'address' => 'required|string',
            'mobile' => 'required|string',
            'country_id' => 'required|numeric',
            'city_id' => 'required|numeric',
            'other_person_name' => 'required|string',
            'other_person_mobile' => 'required|string',
            'suit_hours' => 'required|string',
        ]);

    }

    public function cartList()
    {

        $cartItems = \Cart::getContent();
        $user = Auth::user();
        if(!$user->PrimaryNode){
            return back()->withErrors([__('lang.error')]);
        }
        $enable_coupons = (UserCoupon::where('status', 1)->where('user_id', $user->id)->count() > 0);

        $user_courses_count = 0;
        $courses = null;

        $courses_count=0;
        $courses_options='';
        $exclude_course_ids = [];
        foreach ($cartItems as $item){
            $productId = isset($item['product_id']) ? $item['product_id'] : null;
            if (!$productId) {
                $pv = ProductVariation::find($item['id']);
                $productId = $pv ? $pv->product_id : null;
            }
            $prod = $productId ? Product::find($productId) : null;
            if(!is_null($prod) && in_array((int)$prod->product_type,[1,2])){
                $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
                $courses_count+=((int)($prod->number_of_selective_recorded_courses ?? 0) * $quantity);
                foreach ($prod->package_recorded_courses as $prc){
                    $exclude_course_ids[] = $prc->recorded_course_id;
                }
            }

            if (!is_null($prod) && (int)($prod->has_course ?? 0) > 0 && (int)($prod->product_cat ?? 0) === 8) {
                $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
                $user_courses_count += ((int)($prod->has_course ?? 0) * $quantity);
            }
        }
        if($courses_count>0){
            $courses=\App\Entities\RecordedCourse::where('status',1)
                ->whereNotIn('id',array_unique($exclude_course_ids))
                ->get(['id','title']);
            foreach ($courses as $course){
                $courses_options.='<option value="'.$course->id.'">'.getDataOfLang($course->title).'</option>';
            }
        }

        if ($user_courses_count > 0) {
            $courses = Course::where('status', 1)->orderBy('id')->get(['id', 'title']);
            if ($courses->count() === 0) {
                $courses = Course::orderBy('id')->get(['id', 'title']);
            }
        }

        $cartBv = 0;
        foreach ($cartItems as $item) {
            $qty = (int) ($item['quantity'] ?? 0);
            if ($qty < 1) {
                continue;
            }

            $bv = 0;
            // Darryldecode may keep custom fields only under attributes
            if (isset($item['product_bv']) && $item['product_bv'] !== null && $item['product_bv'] !== '') {
                $bv = (float) $item['product_bv'];
            }
            $attrs = null;
            if (is_object($item) && isset($item->attributes)) {
                $attrs = $item->attributes;
            } elseif (isset($item['attributes'])) {
                $attrs = $item['attributes'];
            }
            if ($bv <= 0 && $attrs) {
                if (is_object($attrs) && isset($attrs->product_bv)) {
                    $bv = (float) $attrs->product_bv;
                } elseif (is_array($attrs) && isset($attrs['product_bv'])) {
                    $bv = (float) $attrs['product_bv'];
                }
            }

            if ($bv <= 0) {
                $productId = $item['product_id'] ?? null;
                if (!$productId && $attrs) {
                    $productId = is_object($attrs) ? ($attrs->product_id ?? null) : ($attrs['product_id'] ?? null);
                }
                if (!$productId && isset($item['id'])) {
                    $pv = ProductVariation::find($item['id']);
                    $productId = $pv ? $pv->product_id : null;
                }
                if ($productId) {
                    $bv = (float) (Product::where('id', $productId)->value('product_bv') ?? 0);
                }
            }

            $cartBv += $bv * $qty;
        }

        $cashback_eligible_user = cashback_replace_eligible($user);
        $expected_cashback = expected_cashback_from_bv($cartBv);
        $cashback_agencies = agencies_from_bv($cartBv);
        $can_replace_cashback = $cashback_eligible_user && $expected_cashback > 0;

        $appliedPromo = null;
        if (session()->has('applied_promo.code')) {
            $promoService = app(\App\Services\PromoCodeService::class);
            $currentGroup = function_exists('current_country_group') ? current_country_group() : null;
            $res = $promoService->validate(session('applied_promo.code'), $user, $cartItems, null, \Cart::getTotal(), $currentGroup ? $currentGroup->id : null);
            if ($res['is_valid']) {
                $appliedPromo = [
                    'id' => $res['promo']->id,
                    'code' => $res['promo']->code,
                    'title' => $res['promo']->title,
                    'discount' => $res['discount_amount'],
                    'discount_formatted' => number_format($res['discount_amount'], 2) . ' ' . $res['promo']->currency_code,
                    'country_group_id' => $res['promo']->country_group_id,
                ];
            } else {
                session()->forget('applied_promo');
            }
        }

        return view('site.carts.index', compact(
            'cartItems',
            'user',
            'enable_coupons',
            'courses_count',
            'courses_options',
            'user_courses_count',
            'courses',
            'can_replace_cashback',
            'cashback_eligible_user',
            'expected_cashback',
            'cashback_agencies',
            'cartBv',
            'appliedPromo'
        ));
    }

    public function get()
    {

        return $this->draw_cart_dropdown(\Cart::getContent());
    }


    public function addToCart(Request $request)
    {
//        try {
        $variation = ProductVariation::findorfail($request->variation_id);
        $product = $variation->product;

        if (!Auth::check()) {
            return json_encode(__('lang.access denied'));
        }
        $regionalPricingService = app(\App\Services\RegionalPricingService::class);
        $user = Auth::user();

        if ($product->hide == 1 || !$regionalPricingService->isVisible($product, $user) || !$regionalPricingService->isPurchasable($product, $user)) {
            return json_encode(['status' => 'warning', 'message' => __('lang.can not buy this product now')]);
        }
        if ($request->quantity < 1) {
            \Cart::remove($request->variation_id);
            return json_encode(__('lang.removed_successfully'));
        }


        //todo check prevent mix packages with products
        $cart = \Cart::getContent();

        foreach ($cart as $item) {
            $itemType = isset($item['product_type']) ? (int)$item['product_type'] : (int)$product->product_type;
            if ($itemType !== (int)$product->product_type) {
                return json_encode(['status' => 'warning', 'message' => __('lang.can not buy multi type products in same time ')]);
            }
        }
        $in_cart = \Cart::getContent()->where('id', $request->variation_id)->first();
        $cart_var = !is_null($in_cart) ? $in_cart['quantity'] : 0;

        if (getRemaining($request->variation_id) < ($request->quantity + $cart_var)) {
            return json_encode(['status' => 'warning', 'message' => __('lang.can not add this item !')]);
        }

        $localizedPrice = (float) $regionalPricingService->getPrice($product, $user);
        $localizedBv = (float) $regionalPricingService->getBv($product, $user, $user);

        \Cart::add([
            'id' => (int)$request->variation_id,
            'name' => getDataOfLang($product->product_name),
            'image' => url('uploads/thumbs/xs_thumb_' . $variation->images->first()->url),
            'product_id' => (int)$product->id,
            'product_type' => (int)$product->product_type,
            'product_cat' => (int)$product->product_cat,
            'product_bv' => $localizedBv,
            'price' => $localizedPrice,
            'quantity' => (int)$request->quantity,
            'attributes' => [
                'product_id' => (int)$product->id,
                'product_type' => (int)$product->product_type,
                'product_cat' => (int)$product->product_cat,
                'product_bv' => $localizedBv,
            ]
        ]);

        return json_encode(['status' => 'success', 'message' => __('lang.added_successfully')]);
//        } catch (\Exception $exception) {
//            return json_encode(['status'=>'error','message'=>__('lang.error')]);
//
//        }
//        session()->flash('success', 'Product is Added to Cart Successfully !');
//
//        return redirect()->route('cart.list');
    }

    public function draw_cart_dropdown($cart)
    {
        $count = $cart ? $cart->count() : 0;
        if ($count == 0) {
            $html = '
            <div class="kian-cart-dropdown-header">
                <div class="kian-cart-header-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--kian-gold); vertical-align: -2px; margin-inline-end: 6px;">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span>' . __('lang.my_cart') . '</span>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <span class="kian-cart-items-count">0 ' . __('lang.items') . '</span>
                    <button type="button" class="kian-cart-close-btn" aria-label="Close Cart" style="background:none;border:none;color:#94A3B8;font-size:15px;cursor:pointer;padding:2px 6px;line-height:1;"><i class="fa fa-times"></i></button>
                </div>
            </div>
            <div class="kian-cart-empty-state">
                <div class="kian-cart-empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </div>
                <h5>سلة المشتريات فارغة حالياً</h5>
                <p>لم تقم بإضافة أي منتجات إلى سلتك بعد</p>
                <a href="' . route('shop.index') . '" class="btn btn-sm btn-gold mt-2" style="border-radius: 999px; padding: 7px 22px; font-weight: 800; background: linear-gradient(135deg, #D4A843 0%, #B8862B 100%) !important; color: #0A0F1D !important; border: none !important; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-shopping-basket mr-1"></i> تصفح المتجر
                </a>
            </div>
            <script>(function(){ if($(".cart-count").length) $(".cart-count").text("0"); if($(".badge-circle").length) $(".badge-circle").text("0"); })()</script>';
            return json_encode($html);
        }

        $total = \Cart::getTotal();
        $currencyCode = function_exists('current_currency_code') ? current_currency_code() : 'EGP';
        $btnText = app()->getLocale() == 'ar' ? 'عرض السلة / متابعة الطلب' : 'View Cart / Checkout';
        $html = '
        <div class="kian-cart-dropdown-header">
            <div class="kian-cart-header-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--kian-gold); vertical-align: -2px; margin-inline-end: 6px;">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span>' . __('lang.my_cart') . '</span>
            </div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <span class="kian-cart-items-count">' . $count . ' ' . __('lang.items') . '</span>
                <button type="button" class="kian-cart-close-btn" aria-label="Close Cart" style="background:none;border:none;color:#94A3B8;font-size:15px;cursor:pointer;padding:2px 6px;line-height:1;"><i class="fa fa-times"></i></button>
            </div>
        </div>
        <div class="kian-cart-items-list custom-scrollbar">';

        foreach ($cart as $item) {
            $qty = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $price = isset($item['price']) ? (float)$item['price'] : 0;
            $name = isset($item['name']) ? $item['name'] : 'Item';
            $image = isset($item['image']) ? $item['image'] : '';
            $productId = isset($item['product_id']) ? $item['product_id'] : null;
            $href = $productId ? route('product.show', [$productId, 'variation_id' => $item['id']]) : 'javascript:void(0)';

            $html .= '
            <div class="kian-cart-item product">
                <figure class="kian-cart-item-img">
                    <a href="' . $href . '">
                        <img src="' . $image . '" alt="' . htmlspecialchars($name) . '" width="60" height="60">
                    </a>
                </figure>
                <div class="kian-cart-item-details">
                    <a href="' . $href . '" class="kian-cart-item-title" title="' . htmlspecialchars($name) . '">' . htmlspecialchars($name) . '</a>
                    <div class="kian-cart-item-meta">
                        <span class="kian-cart-item-qty">' . $qty . ' × </span>
                        <span class="kian-cart-item-price">' . number_format($price, 2) . ' ' . $currencyCode . '</span>
                    </div>
                </div>
                <button type="button" onclick="cart_delete_item(' . $item['id'] . ')" class="kian-cart-item-remove" title="حذف المنتج">
                    <i class="fa fa-times"></i>
                </button>
            </div>';
        }

        $html .= '
        </div>
        <div class="kian-cart-footer">
            <div class="kian-cart-subtotal">
                <span class="kian-cart-subtotal-label">' . __('lang.total') . ' / الإجمالي:</span>
                <span class="kian-cart-subtotal-val">' . number_format($total, 2) . ' ' . $currencyCode . '</span>
            </div>
            <div class="kian-cart-actions">
                <a href="' . route('cart.products.list') . '" class="kian-submit-btn" style="height: 44px; font-size: 13.5px; border-radius: 10px; background: linear-gradient(135deg, #D4A843 0%, #B8862B 100%) !important; color: #0A0F1D !important; font-weight: 800 !important; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none !important;">
                    <i class="fa fa-shopping-cart"></i> ' . $btnText . '
                </a>
            </div>
        </div>
        <script>(function(){ if($(".cart-count").length) $(".cart-count").text("' . $count . '"); if($(".badge-circle").length) $(".badge-circle").text("' . $count . '"); })()</script>';

        return json_encode($html);
    }

    public function updateCart(Request $request)
    {
        \Cart::update(
            $request->id,
            [
                'quantity' => [
                    'relative' => false,
                    'value' => $request->quantity
                ],
            ]
        );

        session()->flash('success', 'Item Cart is Updated Successfully !');

        return redirect()->route('cart.list');
    }

    public function removeCart(Request $request)
    {
        \Cart::remove($request->id);
        session()->flash('success', 'Item Cart Remove Successfully !');

        return redirect()->route('cart.list');
    }

    public function clearAllCart()
    {
        \Cart::clear();

        session()->flash('success', 'All Item Cart Clear Successfully !');

        return redirect()->route('cart.list');
    }
}
