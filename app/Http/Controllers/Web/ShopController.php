<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/13/18
 * Time: 1:52 AM
 */

namespace App\Http\Controllers\Web;


use App\Contracts\OldSystem;
use App\Entities\Course;
use App\Entities\FawaterkPayment;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserCoupon;
use App\Entities\UserCourse;
use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutFormRequest;
use App\Repositories\OrderRepository;
use App\Repositories\ProductVariationRepository;
use App\Repositories\TransactionRepository;
use App\Services\Fawaterk\FawaterkService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShopController extends Controller
{

    protected $oldSystem;

    protected $order;
    protected $variation;
    protected $transaction;

    public function __construct(

        OrderRepository            $orderRepository,
        ProductVariationRepository $productVariationRepository,
        TransactionRepository      $transactionRepository
    )
    {

        $this->order = $orderRepository;
        $this->variation = $productVariationRepository;
        $this->transaction = $transactionRepository;
    }

    public function buypc(Request $request)
    {

        $user = Auth::user();
        $transaction_type = $user->getTransactionIdByKey('Buy_Pc');
        $pc_transaction_type = $user->getTransactionIdByKey('pc_redeem');
        $balances = collect();
        $balances->em = $this->transaction->balance($user, 'ec');
        $balances->bv = $this->transaction->balance($user, 'bv');
        $balances->pc = $this->transaction->balance($user, 'pc');

        if (intval($request->cashAmount) > 0 && !is_null($user)) {

            try {
                if ($balances->em >= $request->cashAmount) {
                    DB::transaction(function () use (
                        $request, $transaction_type, $pc_transaction_type
                    ) {
                        // Make Transaction
                        $this->transaction->addTransaction(
                            $_SESSION['userid'],
                            0,
                            $request->cashAmount,
                            0,
                            $transaction_type,
                            'buy ' . $request->cashAmount . ' PC '
                        );
                        // Make Transaction
                        $this->transaction->addTransaction(
                            0,
                            $_SESSION['userid'],
                            $request->cashAmount,
                            0,
                            $pc_transaction_type,
                            'buy ' . $request->cashAmount . ' PC '
                        );

                    });
                    unset($_SESSION['buy_pc']);
                    unset($_SESSION['diff_pc']);
                    return json_encode('done');
                } else {
                    $message = 'Something went wrong!';
                    $flashMessage = $this->oldSystem->flashMessages();
                    $flashMessage->sticky($message, false, $flashMessage::ERROR);
                    return $message;
                    return redirect()
                        ->back()
                        ->withErrors($message);
                }
            } catch (\Exception $e) {
                Log::error($e);

                $message = 'Something went wrong!';
                $flashMessage = $this->oldSystem->flashMessages();
                $flashMessage->sticky($message, false, $flashMessage::ERROR);
                return $message;
                return redirect()
                    ->back()
                    ->withErrors($message);
            }
        }
        return 'error';
    }

    public function placeOrder(Request $request)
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
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();
        $cartItems = \Cart::getContent();

        // ===========================================
        $var_ids = [];
        foreach ($cartItems as $key => $x) {
            $var_ids[] = $key;
        }

        $products = \App\Entities\Product::whereHas('variations', function ($q) use ($var_ids) {
            $q->whereIntegerInRaw('id', $var_ids);
        })->get();
        // ===========================================

        list($cost, $bv, $orderItems) = $this->prepareOrder($cartItems);

        if ($orderItems->count() < 1) {
            return back()->withErrors([__('lang.Cart is empty!')]);
        }

        $cart_total = \Cart::getTotal();
        $paymentMethod = $request->payment_method;

        if (in_array($paymentMethod, ['ec', 'fawaterk'], true) && !payment_method_is_enabled($paymentMethod)) {
            return back()->withErrors([__('lang.payment_method_disabled')]);
        }

        // ===========================================
        // Validate recorded courses
        $selectedInput = (array)$request->get('selected_recorded_courses', []);
        if (count($selectedInput) > 0) {

            $allowed = 0;
            $exclude = [];

            foreach (\Cart::getContent() as $item) {
                $productId = $item['product_id'] ?? null;

                if (!$productId && isset($item['id'])) {
                    $pv = \App\Entities\ProductVariation::find($item['id']);
                    $productId = $pv ? $pv->product_id : null;
                }

                if (!$productId) continue;

                $prod = \App\Entities\Product::find($productId);
                if ($prod && in_array((int)$prod->product_type, [1, 2])) {
                    $allowed += ((int)($prod->number_of_selective_recorded_courses ?? 0) * (int)$item['quantity']);
                    foreach ($prod->package_recorded_courses as $prc) {
                        $exclude[] = $prc->recorded_course_id;
                    }
                }
            }

            $selectedClean = array_values(array_diff(array_unique($selectedInput), array_unique($exclude)));
            if (count($selectedClean) > $allowed) {
                return back()->withErrors([__('lang.Invalid Payment Method!')]);
            }

            $request->merge(['selected_recorded_courses_clean' => $selectedClean]);
        } else {
            $request->merge(['selected_recorded_courses_clean' => []]);
        }
        // ===========================================

        // ===========================================
        // Validate courses (UserCourse)
        $requiredCourses = 0;
        foreach (\Cart::getContent() as $item) {
            $productId = $item['product_id'] ?? null;
            if (!$productId && isset($item['id'])) {
                $pv = \App\Entities\ProductVariation::find($item['id']);
                $productId = $pv ? $pv->product_id : null;
            }
            if (!$productId) continue;

            $prod = \App\Entities\Product::find($productId);
            if ($prod && (int)($prod->has_course ?? 0) > 0 && (int)($prod->product_cat ?? 0) === 8) {
                $requiredCourses += ((int)($prod->has_course ?? 0) * (int)($item['quantity'] ?? 0));
            }
        }

        $selectedCourses = (array)$request->get('selected_courses', []);
        $selectedCourses = array_values(array_filter($selectedCourses, function ($v) {
            return $v !== null && $v !== '';
        }));

        if ($requiredCourses > 0) {
            if (count($selectedCourses) !== $requiredCourses) {
                return back()->withErrors([__('lang.error')]);
            }

            $selectedCourses = array_map('intval', $selectedCourses);
            $unique = array_values(array_unique($selectedCourses));

            $courseQuery = Course::query();
            if (Course::where('status', 1)->exists()) {
                $courseQuery->where('status', 1);
            }

            $existing = $courseQuery->whereIn('id', $unique)->pluck('id')->map(function ($id) {
                return (int)$id;
            })->toArray();

            foreach ($unique as $id) {
                if (!in_array((int)$id, $existing, true)) {
                    return back()->withErrors([__('lang.error')]);
                }
            }

            $request->merge(['selected_courses_clean' => $selectedCourses]);
        } else {
            $request->merge(['selected_courses_clean' => []]);
        }
        // ===========================================
        // Validate Promo Code
        $promoCodeInput = trim((string) $request->input('promo_code', session('applied_promo.code', '')));
        $promoDiscount = 0;
        $promoModel = null;
        /** @var \App\Services\PromoCodeService $promoService */
        $promoService = app(\App\Services\PromoCodeService::class);

        if ($promoCodeInput !== '') {
            $currentGroup = function_exists('current_country_group') ? current_country_group() : null;
            $currentGroupId = $currentGroup ? (int)$currentGroup->id : null;
            $promoValidation = $promoService->validate($promoCodeInput, $user, $cartItems, $paymentMethod, (float) $cost, $currentGroupId);

            if (!$promoValidation['is_valid']) {
                return back()->withErrors([$promoValidation['error_reason']])->withInput();
            }

            $promoDiscount = (float) $promoValidation['discount_amount'];
            $promoModel = $promoValidation['promo'];
        }
        $discountedCost = max(0, (float) $cost - (float) $promoDiscount);
        // ===========================================

        if ($paymentMethod == 'ec') {

            $transaction_type = $user->getTransactionIdByKey('purchases');
            $balance = $this->transaction->balance($user, 'ec');

            $replaceCashback = (string) $request->get('cashback_replace') === '1';
            $cashbackAmount = 0;
            if ($replaceCashback) {
                if (!cashback_replace_eligible($user)) {
                    return back()->withErrors([__('lang.cashback_replace_not_eligible')]);
                }
                $cashbackAmount = expected_cashback_from_bv($bv);
                if ($cashbackAmount <= 0) {
                    return back()->withErrors([__('lang.cashback_replace_not_eligible')]);
                }
            }

            $payable = max((float) $discountedCost - (float) $cashbackAmount, 0);

            if ($payable > $balance && $user->id != ADMINUID) {
                return back()->withErrors([__('lang.Not enough credit for operation')]);
            }

            DB::transaction(function () use (
                $request, $user, $orderItems, $cost, $discountedCost, $promoDiscount, $promoModel, $promoService, $bv, $transaction_type, $cashbackAmount, $replaceCashback
            ) {

                $order = $this->order->createUserOrder(
                    $user,
                    $orderItems,
                    $request->address,
                    $request->country_id,
                    $request->city_id,
                    0,
                    0,
                    $request->mobile,
                    $request->other_person_name,
                    $request->other_person_mobile,
                    $request->suit_hours
                );

                if ($promoModel && $promoDiscount > 0) {
                    $order->update([
                        'promo_code_id' => $promoModel->id,
                        'promo_code' => $promoModel->code,
                        'discount_amount' => $promoDiscount,
                    ]);
                    $promoService->recordUsage($promoModel, $order, $user, $cost, $promoDiscount, $discountedCost, 'ec', $order->buyer_country_group_id);
                    session()->forget('applied_promo');
                }

                $transferType = $user->getTransactionIdByKey('direct_transfer');

                if ($replaceCashback && $cashbackAmount > 0) {
                    // 1) Credit cashback to EC so the full package price can be paid
                    $this->transaction->addTransaction(
                        0,
                        $user->id,
                        abs($cashbackAmount),
                        0,
                        $transferType,
                        $order->id
                    );
                }

                // 2) Package price after promo discount
                $this->transaction->addTransaction(
                    $user->id,
                    0,
                    (float) $discountedCost,
                    $bv * -1,
                    $transaction_type,
                    $order->id
                );

                foreach ((array)$request->get('selected_recorded_courses_clean', []) as $rcId) {
                    \App\Entities\UserRecordedCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'recorded_course_id' => $rcId
                    ]);
                }

                foreach ((array)$request->get('selected_courses_clean', []) as $courseId) {
                    UserCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'course_id' => $courseId,
                        'status' => 0,
                    ]);
                }

                if ($replaceCashback && $cashbackAmount > 0) {
                    // 3) Return transfer at end — EC ends negative by cashback until checks settle it
                    $this->transaction->addTransaction(
                        $user->id,
                        0,
                        abs($cashbackAmount),
                        0,
                        $transferType,
                        CASHBACK_REPLACE_RETURN_AFFECTING
                    );
                }

                OrderCreated::dispatch($order, $user, 1);
            });

        } elseif ($paymentMethod == 'pc') {

            if ((string) $request->get('cashback_replace') === '1') {
                return back()->withErrors([__('lang.cashback_replace_ec_only')]);
            }

            $transaction_type = $user->getTransactionIdByKey('pc_purchases');
            $prepare_order_pc = prepare_order_pc();

            if (!$prepare_order_pc) {
                return back()->withErrors([__('lang.Not enough credit for operation')]);
            }

            DB::transaction(function () use (
                $request, $user, $orderItems, $prepare_order_pc, $bv, $transaction_type,
                $cost, $discountedCost, $promoDiscount, $promoModel, $promoService
            ) {

                $order = $this->order->createUserOrder(
                    $user,
                    $orderItems,
                    $request->address,
                    $request->country_id,
                    $request->city_id,
                    0,
                    0,
                    $request->mobile,
                    $request->other_person_name,
                    $request->other_person_mobile,
                    $request->suit_hours
                );

                if ($promoModel && $promoDiscount > 0) {
                    $order->update([
                        'promo_code_id' => $promoModel->id,
                        'promo_code' => $promoModel->code,
                        'discount_amount' => (float) $promoDiscount,
                    ]);
                    $activeCountryGroup = function_exists('current_country_group') ? current_country_group() : null;
                    $promoService->recordUsage(
                        $promoModel,
                        $user,
                        $order,
                        $cost,
                        $promoDiscount,
                        $activeCountryGroup ? $activeCountryGroup->id : null
                    );
                    session()->forget('applied_promo');
                }

                $bv = $bv * -1;

                foreach ($prepare_order_pc as $cat_id => $amount) {
                    $this->transaction->addTransaction(
                        $user->id,
                        0,
                        $amount,
                        $bv,
                        $transaction_type,
                        $order->id,
                        0,
                        $cat_id
                    );
                }

                foreach ((array)$request->get('selected_recorded_courses_clean', []) as $rcId) {
                    \App\Entities\UserRecordedCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'recorded_course_id' => $rcId
                    ]);
                }

                foreach ((array)$request->get('selected_courses_clean', []) as $courseId) {
                    UserCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'course_id' => $courseId,
                        'status' => 0,
                    ]);
                }

                OrderCreated::dispatch($order, $user, 1);
            });

        } elseif ($paymentMethod == 'coupon') {

            if ((string) $request->get('cashback_replace') === '1') {
                return back()->withErrors([__('lang.cashback_replace_ec_only')]);
            }

            $coupon_discount = $this->get_coupon_discount($user, $discountedCost);
            $ec_balance = $user->balance('ec');
            $diff = $discountedCost - $coupon_discount;

            if ($coupon_discount == 0 || $ec_balance < $diff) {
                return back()->withErrors([__('lang.Invalid Payment Method!')]);
            }

            $transaction_type = $user->getTransactionIdByKey('pc_purchases');

            DB::transaction(function () use (
                $request, $user, $orderItems, $cost, $discountedCost, $promoDiscount,
                $promoModel, $promoService, $bv, $transaction_type, $diff, $coupon_discount
            ) {

                addTransaction($user->id, 0, $diff, 0, 1, null, 'buy_pc_for_coupon');
                addTransaction(0, $user->id, $diff, 0, 11, 0, 'buy_pc_for_coupon');
                addTransaction(0, $user->id, $coupon_discount, 0, 11, 0, 'coupon_given');

                UserCoupon::where('user_id', $user->id)
                    ->where('status', 1)
                    ->update(['status' => 2]);

                $order = $this->order->createUserOrder(
                    $user,
                    $orderItems,
                    $request->address,
                    $request->country_id,
                    $request->city_id,
                    0,
                    0,
                    $request->mobile,
                    $request->other_person_name,
                    $request->other_person_mobile,
                    $request->suit_hours
                );

                if ($promoModel && $promoDiscount > 0) {
                    $order->update([
                        'promo_code_id' => $promoModel->id,
                        'promo_code' => $promoModel->code,
                        'discount_amount' => (float) $promoDiscount,
                    ]);
                    $activeCountryGroup = function_exists('current_country_group') ? current_country_group() : null;
                    $promoService->recordUsage(
                        $promoModel,
                        $user,
                        $order,
                        $cost,
                        $promoDiscount,
                        $activeCountryGroup ? $activeCountryGroup->id : null
                    );
                    session()->forget('applied_promo');
                }

                $this->transaction->addTransaction(
                    $user->id,
                    0,
                    $discountedCost,
                    $bv * -1,
                    $transaction_type,
                    $order->id
                );

                foreach ((array)$request->get('selected_recorded_courses_clean', []) as $rcId) {
                    \App\Entities\UserRecordedCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'recorded_course_id' => $rcId
                    ]);
                }

                foreach ((array)$request->get('selected_courses_clean', []) as $courseId) {
                    UserCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'course_id' => $courseId,
                        'status' => 0,
                    ]);
                }

                OrderCreated::dispatch($order, $user, 1);
            });

        } elseif ($paymentMethod == 'fawaterk') {

            if ((string) $request->get('cashback_replace') === '1') {
                return back()->withErrors([__('lang.cashback_replace_ec_only')]);
            }

            $snapshotItems = [];
            foreach ($orderItems as $item) {
                $snapshotItems[] = [
                    'product_id' => (int) $item['product']->id,
                    'variation_id' => (int) $item['variation']->id,
                    'quantity' => (int) $item['quantity'],
                    'price' => (float) $item['price'],
                    'bv' => (float) $item['bv'],
                    'name' => getDataOfLang($item['product']->product_name),
                ];
            }

            $cartSnapshot = [
                'cost' => (float) $discountedCost,
                'original_cost' => (float) $cost,
                'discount_amount' => (float) $promoDiscount,
                'promo_code_id' => $promoModel ? $promoModel->id : null,
                'promo_code' => $promoModel ? $promoModel->code : null,
                'country_group_id' => (function_exists('current_country_group') && current_country_group()) ? current_country_group()->id : null,
                'bv' => (float) $bv,
                'items' => $snapshotItems,
                'shipping' => [
                    'address' => $request->address,
                    'country_id' => $request->country_id,
                    'city_id' => $request->city_id,
                    'mobile' => $request->mobile,
                    'other_person_name' => $request->other_person_name,
                    'other_person_mobile' => $request->other_person_mobile,
                    'suit_hours' => $request->suit_hours,
                ],
                'selected_recorded_courses' => (array) $request->get('selected_recorded_courses_clean', []),
                'selected_courses' => (array) $request->get('selected_courses_clean', []),
            ];

            $payment = FawaterkPayment::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'amount' => (float) $discountedCost,
                'currency' => config('services.fawaterk.currency', 'EGP'),
                'cart_snapshot' => $cartSnapshot,
            ]);

            $nameParts = preg_split('/\s+/', trim((string) ($user->fullname ?: 'Customer')), 2);
            $firstName = $nameParts[0] ?: 'Customer';
            $lastName = $nameParts[1] ?? $firstName;

            $apiPayload = [
                'cartTotal' => (string) round((float) $discountedCost, 2),
                'currency' => config('services.fawaterk.currency', 'EGP'),
                'customer' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $user->email ?: ($user->ref_id . '@kian.local'),
                    'phone' => preg_replace('/\D+/', '', (string) ($request->mobile ?: $user->mobile)) ?: '01000000000',
                    'address' => (string) ($request->address ?: ($user->address ?: 'Egypt')),
                ],
                'redirectionUrls' => [
                    'successUrl' => route('fawaterk.success', ['payment_id' => $payment->id]),
                    'failUrl' => route('fawaterk.fail', ['payment_id' => $payment->id]),
                    'pendingUrl' => route('fawaterk.pending', ['payment_id' => $payment->id]),
                ],
                'cartItems' => array_map(function ($row) {
                    return [
                        'name' => mb_substr((string) ($row['name'] ?: 'Product'), 0, 100),
                        'price' => (string) round((float) $row['price'], 2),
                        'quantity' => (string) max(1, (int) $row['quantity']),
                    ];
                }, $snapshotItems),
                'pay_load' => [
                    'payment_id' => $payment->id,
                    'user_id' => $user->id,
                    'ref_id' => $user->ref_id,
                ],
            ];

            try {
                /** @var FawaterkService $fawaterk */
                $fawaterk = app(FawaterkService::class);
                $response = $fawaterk->createTransaction($apiPayload);
            } catch (\Throwable $e) {
                $payment->status = 'failed';
                $payment->failed_at = now();
                $payment->request_payload = $apiPayload;
                $payment->response_payload = ['error' => $e->getMessage()];
                $payment->save();
                Log::error('Fawaterk createTransaction failed', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ]);
                return back()->withErrors([__('lang.fawaterk_init_failed')]);
            }

            $data = $response['data'] ?? [];
            $paymentUrl = $data['url'] ?? null;
            if (!$paymentUrl) {
                $payment->status = 'failed';
                $payment->failed_at = now();
                $payment->request_payload = $apiPayload;
                $payment->response_payload = $response;
                $payment->save();
                return back()->withErrors([__('lang.fawaterk_init_failed')]);
            }

            $payment->intent_key = $data['intent_key'] ?? null;
            $payment->payment_url = $paymentUrl;
            $payment->request_payload = $apiPayload;
            $payment->response_payload = $response;
            $payment->save();

            return redirect()->away($paymentUrl);

        } else {
            return back()->withErrors([__('lang.Invalid Payment Method!')]);
        }

        $hasNonCat8Product = collect($orderItems)->contains(function ($item) {
            $productCat = 0;
            if (is_array($item) && isset($item['product'])) {
                $productCat = (int)($item['product']->product_cat ?? 0);
            } elseif (is_object($item) && isset($item->product)) {
                $productCat = (int)($item->product->product_cat ?? 0);
            }
            return $productCat !== 8;
        });

        if ($hasNonCat8Product && !empty($user->mobile)) {
            try {
                send_sms(2, [$user->mobile], 'تم شراء منتجات من شركة كيان تيم لتكنولوجيا المعلومات والتجارة الالكترونية');
            } catch (\Throwable $e) {
            }
        }

        \Cart::clear();
        \Cart::session($user->id)->clear();
        \Session::flash('flash_message', __('lang.Checkout Success!'));

        return back();
    }




    public function get_coupon_discount($user, $cost)
    {
        //TODO this about these Coupons and similars (6845,6844,6843)
        $active_coupon = $user->coupons()->having('pivot_status', '=', 1)->orderby('pivot_updated_at', 'desc')->first();

        if (is_null($active_coupon))
            return 0;

        if (intval($active_coupon->coupon_condition) > $cost)
            return 0;

        if (intval($active_coupon->coupon_discount) > 0 && !is_null($active_coupon->coupon_discount))
            return floatval($active_coupon->coupon_discount);

    }

    /**
     * @param Collection $cartItems
     * @return array
     */
    private function prepareOrder($cartItems)
    {
        $order = collect();

        foreach ($cartItems as $cartItem) {

            if ($cartItem['quantity'] == 0)
                return;

            $variation = $this->variation
                ->with(['product'])
                ->find($cartItem['id']);

            $product = $variation->product;


            $bv = $product->product_bv;

            $order->push([
                'product' => $product,
                'variation' => $variation,
                'quantity' => $cartItem['quantity'],
                'price' => $cartItem['price'],
                'bv' => $product['product_bv'],
                'total_price' => $cartItem['price'] * $cartItem['quantity'],
                'total_bv' => $cartItem['quantity'] * $bv,
                'is_card' => $product->product_type > 0
            ]);


            $cost = $order->sum('total_price');
            $cashback = $order->sum('total_bv');
        }
        return [
            $cost,
            $cashback,
            $order
        ];
    }
}
