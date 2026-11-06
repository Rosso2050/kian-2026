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
            'cartBv'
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
        $total = 0;
        $html = '
<div class="dropdown-cart-header">'.__('lang.my_cart').'</div>';
        foreach ($cart as $item) {
            $qty = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $price = isset($item['price']) ? (float)$item['price'] : 0;
            $name = isset($item['name']) ? $item['name'] : 'Item';
            $image = isset($item['image']) ? $item['image'] : '';
            $productId = isset($item['product_id']) ? $item['product_id'] : null;
            $href = $productId ? route('product.show', [$productId, 'variation_id' => $item['id']]) : 'javascript:void(0)';
            $prod_total = $qty * $price;

            $html .= '
                <div class="product">
                    <div class="product-details">
                        <h4 class="product-title">
                            <a href="' . $href . '">' . $name . '</a>
                        </h4>

                        <span class="cart-product-info">
                                    <span class="cart-product-qty">' . $qty . '</span> × ' . $price . '
                                </span>
                    </div>
                    <!-- End .product-details -->

                    <figure class="product-image-container">
                        <a href="' . $href . '" class="product-image">
                            <img src="' . $image . '" alt="' . $name . '" alt="product" width="80" height="80">
                        </a>

                        <a href="javascript:void(0)" onclick="cart_delete_item(' . $item['id'] . ')" class="btn-remove btn-danger text-white" title="Remove Product"><span class="text-danger " >×</span></a>
                    </figure>
                </div><script>(function(){$(".cart-count")[0].innerText='.\Cart::getContent()->count().';})</script>';
        }
        $html .= '
            <div class="dropdown-cart-total">
                <span>' . __('lang.total') . ' :</span>

                <span class="cart-total-price float-right">'. \Cart::getTotal() .'</span>
            </div>
            <div class="dropdown-cart-action">
                                <a href="'.route('cart.list').'" class="btn btn-dark btn-block">'.__('lang.checkout').'</a>

                            </div>
                ';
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
