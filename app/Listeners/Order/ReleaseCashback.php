<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 2019-02-18
 * Time: 16:28
 */

namespace App\Listeners\Order;


use App\Entities\Order;
use App\Entities\Transaction;
use App\Entities\User;
use App\Events\OrderCreated;
use App\Repositories\TransactionRepository;
use App\Services\Promo\ThreeDimDirectCommissionPromoService;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class ReleaseCashback
{
    protected $transaction;

    protected $percentage = DirectCommissionPercent;

    /** @var ThreeDimDirectCommissionPromoService */
    protected $threeDimPromoService;

    /**
     * ReleaseCashback constructor.
     * @param TransactionRepository $transactionRepository
     * @param ThreeDimDirectCommissionPromoService $threeDimPromoService
     */
    public function __construct(
        TransactionRepository $transactionRepository,
        ThreeDimDirectCommissionPromoService $threeDimPromoService
    ) {
        $this->transaction = $transactionRepository;
        $this->threeDimPromoService = $threeDimPromoService;
    }

    /**
     * @param OrderCreated $event
     * @throws \Exception
     */
    public function handle($event)
    {
        /** @var User $user */
        $user = $event->user;
        $referrer = $user->referrer;


        /** @var Order $order */
        $order = $event->order;

        // Quick Sanity Check
        if (!$order || !$user || !$referrer)
            return;

        $payment_method = $order->payment_method_id;

        if ($payment_method != 3)
            return;

        // Filter Order for Cashback-able items
        /** @var Collection $filteredOrder */
        $filteredOrder = $order->items->reject(function ($item) {
            return !$item->product || $item->product->product_type < 1;
        });

        // Calculate cashback (base direct commission for this order)
        // Calculated in the REFERRER's country group currency using their active commission plan
        $commissionPlanService = app(\App\Services\CommissionPlanService::class);
        $cashback = $filteredOrder->sum(function ($item) use ($commissionPlanService, $referrer) {
            $pricing = $item->group_pricing_id
                ? \App\Entities\ProductGroupPricing::find($item->group_pricing_id)
                : null;

            $result = $commissionPlanService->calculateDirectCommission(
                $referrer,
                (float) $item->price,
                $item->product->product_cashback !== null ? (float)$item->product->product_cashback : null,
                (int) $item->quantity,
                $pricing
            );

            return $result['amount'];
        });

        // Idempotency check: prevent duplicate DC releases for the same order and referrer
        $auditService = app(\App\Services\FinancialAuditService::class);
        $alreadyGrantedForThisOrder = $auditService->hasDirectCommissionForOrder($order->id, $referrer->id)
            || Transaction::where('toId', $referrer->id)->where('type', 8)->where('comment', (string)$order->id)->exists();

        if ($alreadyGrantedForThisOrder) {
            return;
        }

        // First-time DC check (base commission only — does not block 3D promo)
        $alreadyHadDirectCommission = Transaction::where('fromId', $user->id)
            ->where('toId', $referrer->id)
            ->where('type', 8)
            ->where('cashAmount', '>', 0)
            ->count() > 0;

        $shouldReleaseDirectCommission = !$alreadyHadDirectCommission && $cashback > 0;

        if (!$shouldReleaseDirectCommission && $cashback <= 0) {
            return;
        }

        $totalOrderBv = $filteredOrder->sum(function ($item) {
            return (float) ($item->bv * $item->quantity);
        });

        DB::transaction(function () use ($user, $referrer, $order, $cashback, $shouldReleaseDirectCommission, $auditService, $totalOrderBv) {
            if ($shouldReleaseDirectCommission) {
                $cashback_transaction_id = $user->getTransactionIdByKey('direct_commission');

                $trans = $this->transaction
                    ->addTransaction($user->id, $referrer->id, $cashback, 0, $cashback_transaction_id, $order->id);
                $this->transaction->addTransaction(
                    $referrer->id,
                    -3,
                    $cashback,
                    0,
                    1,
                    Carbon::now()->addDays(14)->toDateString()
                );

                // Record in immutable financial audit trail
                $currencyCode = $referrer->effective_wallet_currency_code ?: 'EGP';
                $plan = app(\App\Services\CommissionPlanService::class)->getActivePlanForUser($referrer);
                $rateToEgp = 1.0;
                $curr = app(\App\Services\CurrencyService::class)->findByCode($currencyCode);
                if ($curr && (float)$curr->exchange_rate_to_egp > 0) {
                    $rateToEgp = (float)$curr->exchange_rate_to_egp;
                }
                $egpAmount = round($cashback * $rateToEgp, 4);

                $auditService->recordDirectCommission(
                    $referrer,
                    $user,
                    $order,
                    (float)$cashback,
                    $currencyCode,
                    (float)$totalOrderBv,
                    $plan ? $plan->id : null,
                    $referrer->country_group_id,
                    $rateToEgp,
                    $egpAmount,
                    ['source_order_id' => $order->id],
                    $trans ? $trans->id : null
                );
            }

            // Extra: 3-Level Direct Commission Promotion (independent of base DC first-time gate)
            if ($cashback > 0) {
                $this->threeDimPromoService->apply($user, $order, $cashback);
            }
        });

        if ($shouldReleaseDirectCommission) {
            $smsMessage = 'تم ايداع العمولة المباشرة للمبيعة فى حسابك على موقع شركة كيان تيم';
            send_sms(2, [$referrer->mobile], $smsMessage);
        }
    }
}
