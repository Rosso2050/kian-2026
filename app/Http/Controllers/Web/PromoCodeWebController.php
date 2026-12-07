<?php

namespace App\Http\Controllers\Web;

use App\Entities\PromoCode;
use App\Http\Controllers\Controller;
use App\Services\CountryGroupService;
use App\Services\PromoCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromoCodeWebController extends Controller
{
    protected $service;

    public function __construct(PromoCodeService $service)
    {
        $this->service = $service;
    }

    /**
     * Validate and apply promo code via AJAX.
     */
    public function apply(Request $request)
    {
        $code = trim($request->input('code', ''));
        $paymentMethod = $request->input('payment_method');
        $user = Auth::user();

        $cartItems = \Cart::getContent();
        $cartTotal = (float)\Cart::getTotal();

        if ($cartItems->count() < 1) {
            return response()->json([
                'success' => false,
                'error_code' => 'EMPTY_CART',
                'error_reason' => 'سلة المشتريات فارغة، يرجى إضافة منتجات أولاً.',
            ]);
        }

        $currentGroup = function_exists('current_country_group') ? current_country_group() : null;
        $currentGroupId = $currentGroup ? (int)$currentGroup->id : null;

        $res = $this->service->validate($code, $user, $cartItems, $paymentMethod, $cartTotal, $currentGroupId);

        if (!$res['is_valid']) {
            session()->forget('applied_promo');
            return response()->json([
                'success' => false,
                'error_code' => $res['error_code'],
                'error_reason' => $res['error_reason'],
                'original_total' => $cartTotal,
                'final_total' => $cartTotal,
            ]);
        }

        $currency = $res['promo']->currency_code;

        session([
            'applied_promo' => [
                'id' => $res['promo']->id,
                'code' => $res['promo']->code,
                'discount' => $res['discount_amount'],
                'country_group_id' => $res['promo']->country_group_id,
            ]
        ]);

        return response()->json([
            'success' => true,
            'message' => $res['message'],
            'code' => $res['promo']->code,
            'title' => $res['promo']->title,
            'discount' => $res['discount_amount'],
            'discount_formatted' => number_format($res['discount_amount'], 2) . ' ' . $currency,
            'original_total' => $cartTotal,
            'final_total' => $res['final_total'],
            'currency' => $currency,
        ]);
    }

    /**
     * Remove promo code from cart session via AJAX.
     */
    public function remove(Request $request)
    {
        session()->forget('applied_promo');
        $cartTotal = (float)\Cart::getTotal();

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء كود الخصم.',
            'original_total' => $cartTotal,
            'final_total' => $cartTotal,
        ]);
    }

    /**
     * Display full details of a promo code (Landing page).
     */
    public function show($code)
    {
        $promo = PromoCode::with('countryGroup')->where('code', strtoupper(trim($code)))->firstOrFail();

        return view('site.promo_codes.show', compact('promo'));
    }

    /**
     * Get promo code details via JSON for interactive modals.
     */
    public function detailsJson($code)
    {
        $promo = PromoCode::with('countryGroup')->where('code', strtoupper(trim($code)))->first();
        if (!$promo) {
            return response()->json(['success' => false, 'message' => 'الكود غير موجود.'], 404);
        }

        $currency = $promo->currency_code;

        return response()->json([
            'success' => true,
            'code' => $promo->code,
            'title' => $promo->title,
            'description' => $promo->description,
            'country_group' => $promo->country_group_name,
            'country_group_id' => $promo->country_group_id,
            'currency' => $currency,
            'discount_formatted' => $promo->formatted_discount,
            'min_order_total' => $promo->min_order_total,
            'min_order_formatted' => $promo->min_order_total > 0 ? number_format($promo->min_order_total, 2) . ' ' . $currency : 'بدون حد أدنى',
            'start_date' => $promo->start_date ? $promo->start_date->format('Y-m-d') : null,
            'end_date' => $promo->end_date ? $promo->end_date->format('Y-m-d') : null,
            'is_expired' => $promo->isExpired(),
            'payment_methods' => $promo->payment_method_labels,
            'categories' => $promo->category_names,
            'usage_limit' => $promo->usage_limit,
            'times_used' => $promo->times_used,
            'featured_badge' => $promo->featured_badge,
        ]);
    }
}
