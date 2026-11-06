<?php

namespace App\Services\Promo;

use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\ThreeDimDirectPromo;
use App\Entities\ThreeDimDirectPromoLog;
use App\Entities\Transaction;
use App\Entities\User;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * 3-Level Direct Commission Promotion (product_cat = 8).
 * Invoked from ReleaseCashback after the base direct commission is released.
 */
class ThreeDimDirectCommissionPromoService
{
    const PRODUCT_CAT = 8;
    const AFFECTING_PREFIX = '3d-dc-promo';

    /** @var TransactionRepository */
    protected $transaction;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->transaction = $transactionRepository;
    }

    /**
     * @param User $buyer
     * @param Order $order
     * @param float $directCommissionAmount Base DC already granted to Level 1 (full order)
     * @return array
     */
    public function apply(User $buyer, Order $order, $directCommissionAmount)
    {
        $promo = ThreeDimDirectPromo::activeForDate(Carbon::today());
        if (!$promo) {
            return [];
        }

        if (!$order->relationLoaded('items')) {
            $order->load('items.product');
        } else {
            $order->loadMissing('items.product');
        }

        $cat8Items = $this->getCat8Items($order);
        if ($cat8Items->isEmpty()) {
            return [];
        }

        if (!$this->isFirstCat8Purchase($buyer, $order)) {
            return [];
        }

        $calculationBase = $this->resolveCalculationBase($promo, $cat8Items, $directCommissionAmount);
        if ($calculationBase <= 0) {
            return [];
        }

        $receivers = $this->resolveLevelReceivers($buyer);
        $results = [];

        foreach ([1, 2, 3] as $level) {
            if (empty($receivers[$level])) {
                continue;
            }

            /** @var User $receiver */
            $receiver = $receivers[$level];

            if ($this->shouldSkipReceiver($receiver)) {
                continue;
            }

            if ($this->alreadyGranted($order->id, $level)) {
                continue;
            }

            $percent = $promo->levelPercent($level);
            if ($percent <= 0) {
                continue;
            }

            $bonusAmount = $this->calculateBonusAmount($calculationBase, $percent);
            if ($bonusAmount <= 0) {
                continue;
            }

            $granted = $this->grantLevelBonus(
                $promo,
                $order,
                $buyer,
                $receiver,
                $level,
                $percent,
                $calculationBase,
                $bonusAmount
            );

            if ($granted) {
                $results[] = $granted;
            }
        }

        return $results;
    }

    public function calculateBonusAmount($calculationBase, $percent)
    {
        return round(((float) $calculationBase) * (((float) $percent) / 100), 2);
    }

    /**
     * Direct-commission base for cat-8 lines only (mirrors ReleaseCashback formula).
     */
    public function calculateCat8DirectCommission($cat8Items)
    {
        $percentage = DirectCommissionPercent;

        return (float) $cat8Items->sum(function ($item) use ($percentage) {
            if (!$item->product) {
                return 0;
            }

            if (is_null($item->product->product_cashback)) {
                return floor($item->price * $item->quantity * $percentage);
            }

            return floor($item->product->product_cashback * $item->quantity);
        });
    }

    protected function getCat8Items(Order $order)
    {
        return $order->items->filter(function ($item) {
            return $item->product && (int) $item->product->product_cat === self::PRODUCT_CAT;
        })->values();
    }

    /**
     * Lifetime first package (cat=8) purchase for this buyer.
     */
    protected function isFirstCat8Purchase(User $buyer, Order $order)
    {
        return !OrderItem::query()
            ->whereHas('order', function ($q) use ($buyer, $order) {
                $q->where('user_id', $buyer->id)
                    ->where('id', '!=', $order->id);
            })
            ->whereHas('product', function ($q) {
                $q->where('product_cat', self::PRODUCT_CAT);
            })
            ->exists();
    }

    protected function resolveCalculationBase(ThreeDimDirectPromo $promo, $cat8Items, $directCommissionAmount)
    {
        if ($promo->bonus_calculation_type === ThreeDimDirectPromo::CALC_PACKAGE_PRICE) {
            return (float) $cat8Items->sum(function ($item) {
                return (float) $item->price * (int) $item->quantity;
            });
        }

        // Prefer cat-8 DC slice so mixed carts do not inflate the promo base.
        $cat8Dc = $this->calculateCat8DirectCommission($cat8Items);
        if ($cat8Dc > 0) {
            return $cat8Dc;
        }

        return (float) $directCommissionAmount;
    }

    protected function resolveLevelReceivers(User $buyer)
    {
        $level1 = $buyer->relationLoaded('referrer') ? $buyer->referrer : $buyer->referrer()->first();
        $level2 = null;
        $level3 = null;

        if ($level1) {
            $level2 = $level1->relationLoaded('referrer') ? $level1->referrer : $level1->referrer()->first();
        }
        if ($level2) {
            $level3 = $level2->relationLoaded('referrer') ? $level2->referrer : $level2->referrer()->first();
        }

        return [
            1 => $level1,
            2 => $level2,
            3 => $level3,
        ];
    }

    protected function shouldSkipReceiver(User $receiver)
    {
        return (int) $receiver->block === 1 || (int) $receiver->annual_expired === 1;
    }

    protected function alreadyGranted($orderId, $level)
    {
        if (ThreeDimDirectPromoLog::where('order_id', $orderId)->where('bonus_level', $level)->exists()) {
            return true;
        }

        $affecting = $this->affectingKey($orderId, $level);

        return Transaction::where('affecting', $affecting)->exists();
    }

    protected function affectingKey($orderId, $level)
    {
        return self::AFFECTING_PREFIX . '-' . $orderId . '-L' . $level;
    }

    protected function grantLevelBonus(
        ThreeDimDirectPromo $promo,
        Order $order,
        User $buyer,
        User $receiver,
        $level,
        $percent,
        $calculationBase,
        $bonusAmount
    ) {
        $affecting = $this->affectingKey($order->id, $level);
        $bonusTypeId = $buyer->getTransactionIdByKey('bonuses'); // 7

        // Always credit Available Balance (same as bonuses / DC credit)
        $transaction = $this->transaction->addTransaction(
            $buyer->id,
            $receiver->id,
            $bonusAmount,
            0,
            $bonusTypeId,
            $affecting
        );

        // OFF = apply 14-day holding lock (same pattern as ReleaseCashback)
        if (!$promo->grant_immediately) {
            $this->transaction->addTransaction(
                $receiver->id,
                -3,
                $bonusAmount,
                0,
                1,
                Carbon::now()->addDays(14)->toDateString()
            );
        }

        $walletType = $promo->grant_immediately ? 'available' : 'pending_14_days';

        return ThreeDimDirectPromoLog::create([
            'promo_id' => $promo->id,
            'order_id' => $order->id,
            'buyer_id' => $buyer->id,
            'receiver_id' => $receiver->id,
            'bonus_level' => $level,
            'bonus_percent' => $percent,
            'calculation_base' => $calculationBase,
            'calculation_type' => $promo->bonus_calculation_type,
            'bonus_amount' => $bonusAmount,
            'wallet_type' => $walletType,
            'affecting' => $affecting,
            'transaction_id' => $transaction ? $transaction->id : null,
            'executed_at' => Carbon::now(),
        ]);
    }
}
