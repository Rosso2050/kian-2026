<?php

namespace App\Services;

use App\Entities\Category;
use App\Entities\CountryGroup;
use App\Entities\Order;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\PromoCode;
use App\Entities\PromoCodeUsage;
use App\Entities\User;
use Carbon\Carbon;

class PromoCodeService
{
    /**
     * Validate a promo code against current cart, user, payment method, and country group.
     *
     * @param string|PromoCode $promoCodeOrString
     * @param User|null $user
     * @param mixed $cartItems
     * @param string|null $paymentMethod
     * @param float|null $orderTotal
     * @param int|null $targetCountryGroupId
     * @return array
     */
    public function validate($promoCodeOrString, $user = null, $cartItems = null, $paymentMethod = null, $orderTotal = null, $targetCountryGroupId = null)
    {
        if ($promoCodeOrString instanceof PromoCode) {
            $promo = $promoCodeOrString;
        } else {
            $code = strtoupper(trim((string)$promoCodeOrString));
            if (empty($code)) {
                return [
                    'is_valid' => false,
                    'error_code' => 'EMPTY_CODE',
                    'error_reason' => 'يرجى إدخال كود الخصم.',
                    'promo' => null,
                    'discount_amount' => 0,
                    'original_total' => (float)$orderTotal,
                    'final_total' => (float)$orderTotal,
                ];
            }
            $promo = PromoCode::where('code', $code)->first();
        }

        if (!$promo) {
            return [
                'is_valid' => false,
                'error_code' => 'NOT_FOUND',
                'error_reason' => 'كود الخصم غير موجود أو تم إدخاله بشكل غير صحيح.',
                'promo' => null,
                'discount_amount' => 0,
                'original_total' => (float)$orderTotal,
                'final_total' => (float)$orderTotal,
            ];
        }

        $currency = $promo->currency_code;

        // 1) Active status check
        if (!$promo->status) {
            return [
                'is_valid' => false,
                'error_code' => 'INACTIVE',
                'error_reason' => 'هذا البرومو كود غير مفعّل أو تم إيقافه حالياً من قبل الإدارة.',
                'promo' => $promo,
                'discount_amount' => 0,
                'original_total' => (float)$orderTotal,
                'final_total' => (float)$orderTotal,
            ];
        }

        // 2) Country Group Restriction check
        if (!empty($promo->country_group_id)) {
            $activeGroup = null;
            if ($targetCountryGroupId) {
                $activeGroup = CountryGroup::find((int)$targetCountryGroupId);
            } elseif ($user && $user->country_group_id) {
                $activeGroup = CountryGroup::find((int)$user->country_group_id);
            } elseif (function_exists('current_country_group')) {
                $activeGroup = current_country_group();
            }

            $activeGroupId = $activeGroup ? (int)$activeGroup->id : 1;

            if ((int)$promo->country_group_id !== $activeGroupId) {
                $targetGroupName = $promo->countryGroup ? $promo->countryGroup->name_ar : 'مجموعة دول أخرى';
                $currentGroupName = $activeGroup ? $activeGroup->name_ar : 'منطقتك الحالية';

                return [
                    'is_valid' => false,
                    'error_code' => 'COUNTRY_GROUP_MISMATCH',
                    'error_reason' => 'عذراً، كود الخصم هذا مخصص فقط لمجموعة دول (' . $targetGroupName . ')، ولا يسري استخدامه في (' . $currentGroupName . ').',
                    'promo' => $promo,
                    'discount_amount' => 0,
                    'original_total' => (float)$orderTotal,
                    'final_total' => (float)$orderTotal,
                ];
            }
        }

        $now = Carbon::now();

        // 3) Start date check
        if ($promo->start_date && $now->lt($promo->start_date)) {
            return [
                'is_valid' => false,
                'error_code' => 'NOT_STARTED',
                'error_reason' => 'هذا البرومو كود لم يبدأ سريانه بعد، سيكون متاحاً للاستخدام اعتباراً من ' . $promo->start_date->format('Y-m-d H:i') . '.',
                'promo' => $promo,
                'discount_amount' => 0,
                'original_total' => (float)$orderTotal,
                'final_total' => (float)$orderTotal,
            ];
        }

        // 4) Expiration date check
        if ($promo->end_date && $now->gt($promo->end_date)) {
            return [
                'is_valid' => false,
                'error_code' => 'EXPIRED',
                'error_reason' => 'هذا البرومو كود منتهي الصلاحية بتاريخ ' . $promo->end_date->format('Y-m-d H:i') . '، يرجى استخدام كود آخر فعال.',
                'promo' => $promo,
                'discount_amount' => 0,
                'original_total' => (float)$orderTotal,
                'final_total' => (float)$orderTotal,
            ];
        }

        // 5) Overall usage limit
        if (!is_null($promo->usage_limit) && $promo->times_used >= $promo->usage_limit) {
            return [
                'is_valid' => false,
                'error_code' => 'MAX_USES_REACHED',
                'error_reason' => 'عفواً، تم استنفاد الحد الأقصى المتاح لاستخدام هذا الكود (' . $promo->usage_limit . ' استخدام).',
                'promo' => $promo,
                'discount_amount' => 0,
                'original_total' => (float)$orderTotal,
                'final_total' => (float)$orderTotal,
            ];
        }

        // 6) Per-user usage limit
        if ($user && $promo->usage_limit_per_user > 0) {
            $userUsages = PromoCodeUsage::where('promo_code_id', $promo->id)
                ->where('user_id', $user->id)
                ->count();

            if ($userUsages >= $promo->usage_limit_per_user) {
                return [
                    'is_valid' => false,
                    'error_code' => 'USER_LIMIT_REACHED',
                    'error_reason' => 'لقد تجاوزت الحد الأقصى المسموح به لاستخدام هذا الكود لحسابك (مسموح لك ' . $promo->usage_limit_per_user . ' مرة وقد استخدمته ' . $userUsages . ' مرة).',
                    'promo' => $promo,
                    'discount_amount' => 0,
                    'original_total' => (float)$orderTotal,
                    'final_total' => (float)$orderTotal,
                ];
            }
        }

        // 7) Calculate cart totals and categories
        if ($cartItems === null && class_exists('\Cart')) {
            $cartItems = \Cart::getContent();
        }

        $calculatedCartTotal = 0;
        $eligibleTotal = 0;
        $allowedCats = ($promo->category_scope === 'specific') ? array_map('intval', (array)$promo->category_ids) : [];

        if ($cartItems) {
            foreach ($cartItems as $item) {
                $qty = (int)($item['quantity'] ?? 1);
                $price = (float)($item['price'] ?? 0);
                $itemTotal = $price * $qty;
                $calculatedCartTotal += $itemTotal;

                $catId = null;
                if (isset($item['product_cat']) && $item['product_cat'] !== null) {
                    $catId = (int)$item['product_cat'];
                } elseif (isset($item['attributes']) && is_array($item['attributes']) && isset($item['attributes']['product_cat'])) {
                    $catId = (int)$item['attributes']['product_cat'];
                } elseif (isset($item['attributes']) && is_object($item['attributes']) && isset($item['attributes']->product_cat)) {
                    $catId = (int)$item['attributes']->product_cat;
                } elseif (isset($item['product_id']) && $item['product_id']) {
                    $p = Product::find($item['product_id']);
                    $catId = $p ? (int)$p->product_cat : null;
                } elseif (isset($item['id'])) {
                    $pv = ProductVariation::find($item['id']);
                    $catId = ($pv && $pv->product) ? (int)$pv->product->product_cat : null;
                }

                if ($promo->category_scope !== 'specific' || ($catId !== null && in_array($catId, $allowedCats, true))) {
                    $eligibleTotal += $itemTotal;
                }
            }
        }

        $cartTotal = ($orderTotal !== null && (float)$orderTotal > 0) ? (float)$orderTotal : $calculatedCartTotal;
        if ($promo->category_scope !== 'specific') {
            $eligibleTotal = $cartTotal;
        }

        // 8) Specific category check
        if ($promo->category_scope === 'specific' && $eligibleTotal <= 0) {
            $catNames = Category::whereIn('id', $allowedCats)->get()->map(function ($c) {
                return getDataOfLang($c->name);
            })->filter()->implode('، ');

            if (empty($catNames)) {
                $catNames = 'أقسام محددة';
            }

            return [
                'is_valid' => false,
                'error_code' => 'CATEGORY_MISMATCH',
                'error_reason' => 'هذا البرومو كود متاح فقط لمنتجات أقسام: (' . $catNames . ')، وسلة مشترياتك الحالية لا تحتوي على أي منتج من هذه الأقسام.',
                'promo' => $promo,
                'discount_amount' => 0,
                'original_total' => $cartTotal,
                'final_total' => $cartTotal,
            ];
        }

        // 9) Minimum order total check
        $checkBaseForMinOrder = ($promo->category_scope === 'specific') ? $eligibleTotal : $cartTotal;
        if ($promo->min_order_total > 0 && $checkBaseForMinOrder < (float)$promo->min_order_total) {
            $missing = number_format((float)$promo->min_order_total - $checkBaseForMinOrder, 2);
            $reason = 'الحد الأدنى لقيمة الطلب لتفعيل هذا الكود هو ' . number_format($promo->min_order_total, 2) . ' ' . $currency;
            if ($promo->category_scope === 'specific') {
                $reason .= ' من المنتجات المشمولة بالعرض (تبقى لك ' . $missing . ' ' . $currency . ' من منتجات الأقسام المشمولة لتفعيل الخصم).';
            } else {
                $reason .= ' (إجمالي طلبك الحالي: ' . number_format($cartTotal, 2) . ' ' . $currency . '، تبقى لك ' . $missing . ' ' . $currency . ').';
            }

            return [
                'is_valid' => false,
                'error_code' => 'MIN_ORDER_NOT_MET',
                'error_reason' => $reason,
                'promo' => $promo,
                'discount_amount' => 0,
                'original_total' => $cartTotal,
                'final_total' => $cartTotal,
            ];
        }

        // 10) Payment method check
        if (!empty($paymentMethod)) {
            $allowedMethods = (array)$promo->payment_methods;
            if (!empty($allowedMethods) && !in_array('all', $allowedMethods, true)) {
                if (!in_array($paymentMethod, $allowedMethods, true)) {
                    $labels = [
                        'ec' => 'رصيد المحفظة (EC)',
                        'pc' => 'رصيد المشتريات (PC)',
                        'fawaterk' => 'الدفع الإلكتروني (فواتيرك)',
                        'coupon' => 'كوبونات المتجر',
                    ];
                    $allowedNames = collect($allowedMethods)->map(function ($m) use ($labels) {
                        return $labels[$m] ?? $m;
                    })->implode(' أو ');

                    $currentName = $labels[$paymentMethod] ?? $paymentMethod;

                    return [
                        'is_valid' => false,
                        'error_code' => 'PAYMENT_METHOD_INVALID',
                        'error_reason' => 'هذا البرومو كود صالح فقط عند الدفع بواسطة: (' . $allowedNames . ')، ولا يمكن استخدامه مع طريقة الدفع المختارة حالياً (' . $currentName . ').',
                        'promo' => $promo,
                        'discount_amount' => 0,
                        'original_total' => $cartTotal,
                        'final_total' => $cartTotal,
                    ];
                }
            }
        }

        // 11) Calculate Discount
        $discountBase = ($promo->category_scope === 'specific') ? $eligibleTotal : $cartTotal;
        if ($promo->discount_type === 'percentage') {
            $discount = round(($discountBase * (float)$promo->discount_value) / 100, 2);
            if ($promo->max_discount > 0 && $discount > (float)$promo->max_discount) {
                $discount = (float)$promo->max_discount;
            }
        } else {
            $discount = min((float)$promo->discount_value, (float)$discountBase);
        }

        $discount = max(0, round($discount, 2));
        $finalTotal = max(0, round($cartTotal - $discount, 2));

        return [
            'is_valid' => true,
            'error_code' => null,
            'error_reason' => null,
            'promo' => $promo,
            'discount_amount' => $discount,
            'eligible_total' => $eligibleTotal,
            'original_total' => $cartTotal,
            'final_total' => $finalTotal,
            'message' => 'تم تطبيق كود الخصم (' . $promo->code . ') بنجاح! قيمة الخصم: ' . number_format($discount, 2) . ' ' . $currency,
        ];
    }

    /**
     * Record usage of a promo code upon successful order placement.
     *
     * @param PromoCode|null $promo
     * @param Order $order
     * @param User $user
     * @param float $orderTotalBefore
     * @param float $discountAmount
     * @param float $orderTotalAfter
     * @param string|null $paymentMethod
     * @param int|null $countryGroupId
     * @return PromoCodeUsage|null
     */
    public function recordUsage($promo, $order, $user, $orderTotalBefore, $discountAmount, $orderTotalAfter, $paymentMethod = null, $countryGroupId = null)
    {
        if (!$promo || $discountAmount <= 0) {
            return null;
        }

        // Prevent double recording for same order
        $existing = PromoCodeUsage::where('order_id', $order->id)->first();
        if ($existing) {
            return $existing;
        }

        $cgId = $countryGroupId ?: ($promo->country_group_id ?: ($order->buyer_country_group_id ?? ($user->country_group_id ?? null)));

        $usage = PromoCodeUsage::create([
            'promo_code_id' => $promo->id,
            'country_group_id' => $cgId,
            'order_id' => $order->id,
            'user_id' => $user->id,
            'code' => $promo->code,
            'order_total_before' => (float)$orderTotalBefore,
            'discount_amount' => (float)$discountAmount,
            'order_total_after' => (float)$orderTotalAfter,
            'payment_method' => $paymentMethod,
        ]);

        $promo->increment('times_used');

        return $usage;
    }
}
