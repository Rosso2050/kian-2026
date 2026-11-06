<?php

namespace App\Repositories;

use App\Entities\Category;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\TransactionRepository;
use App\Entities\Transaction;
use App\Validators\TransactionValidator;

/**
 * Class TransactionRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class TransactionRepositoryEloquent extends BaseRepository implements TransactionRepository
{
    protected $fieldSearchable = [
        'fromUser.ref_id',
        'to.ref_id'
    ];

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Transaction::class;
    }

    public function balance($user, $bank)
    {
        if (!$user)
            return false;

        if ($bank == 'ec')
            return $this->emIn($user, true) - $this->emOut($user, true);
        elseif ($bank == 'bv')
            return abs($this->bvIn($user, true)) - abs($this->bvOut($user, true));
        if ($bank == 'pc')
            return $this->purchaseCalc($user, true);
        else
            return 0;
    }

    public function emIn($user, $sum = false)
    {
        $query = $this->model
            ->where('toId', $user->id)
            ->whereIn('type',
                [
                    $user->getTransactionIdByKey('direct_transfer'),
                    $user->getTransactionIdByKey('checks'),
                    $user->getTransactionIdByKey('bonuses'),
                    $user->getTransactionIdByKey('direct_commission'),
                    $user->getTransactionIdByKey('expired_em'),
                    $user->getTransactionIdByKey('matching_bonus'),
                    $user->getTransactionIdByKey('deposit'),
                    // vigor13
                    $user->getTransactionIdByKey('installment')
                ]
            );

        if ($sum)
            return $query->sum('cashAmount');
        else
            return $query->get();
    }

    public function emOut($user, $sum = false)
    {
        $query = $this->model
            ->where('fromId', $user->id)
            ->whereNotIn('type', [
                $user->getTransactionIdByKey('bonuses'),
                $user->getTransactionIdByKey('direct_commission'),

                $user->getTransactionIdByKey('pc_purchases'),
                $user->getTransactionIdByKey('expired_pc')

            ]);

        if ($sum)
            return $query->sum('cashAmount');
        else
            return $query->get();
    }



    public function purchaseCalc($user, $sum = false)
    {
        $categories = \App\Entities\Category::where('type', 0)->get(['id', 'name']);


        $collection = collect();
        if ($sum) {
            foreach ($categories as $category) {
                $query_in = Transaction::where('toId', $user->id)
                    ->whereIntegerInRaw('type', [
                        $user->getTransactionIdByKey('pc_redeem')
                    ])->where('category_id', $category->id);
                $query_out = Transaction::where('fromId', $user->id)
                    ->whereIntegerInRaw('type', [
                        $user->getTransactionIdByKey('pc_purchases'),
                        $user->getTransactionIdByKey('expired_pc')
                    ])->where('category_id', $category->id);


                $collection->push(['id' => $category->id, 'category_name' => getDataOfLang($category->name), 'amount' => ($query_in->sum('cashAmount') - $query_out->sum('cashAmount'))]);
            }
        } else {
            return ['in' => Transaction::where('toId', $user->id)->where('type', 11)->get(), 'out' => Transaction::where('fromId', $user->id)->whereIntegerInRaw('type', [12, 20])->get()];
        }

        return $collection;

    }

    public function bvIn($user, $sum = false)
    {
        $query = $this->model
            ->where('fromId', $user->id)
            ->whereIn('type', [
                $user->getTransactionIdByKey('purchases'),
                6
            ]);

        if ($sum)
            return $query->sum('BvAmount');
        else
            return $query->get();
    }

    public function bvOut($user, $sum = false)
    {
        $query = $this->model
            ->where('fromId', $user->id)
            ->where('type', $user->getTransactionIdByKey('activation'));

        if ($sum)
            return $query->sum('BvAmount');
        else
            return $query->get();
    }

    # Add transactions
    public function addTransaction($fromId, $toId, $cash, $BV = 0, $type = 0, $affecting = null, $hide = 0,$cat_id=null)
    {
        $transId = generateRandomString(10);
 		if ($type == 4) {
            $check_trans = Transaction::where('type', 4)->where('affecting', $affecting)->first();
            if (!is_null($check_trans)) {
                return $check_trans;
            }
        }
        $currencyCode = 'EGP';
        $beneficiaryGroupId = null;
        $exchangeRateToEgp = 1.0;
        $cashAmountEgp = $cash;

        try {
            $targetUserId = $toId > 0 ? $toId : ($fromId > 0 ? $fromId : 0);
            if ($targetUserId > 0) {
                $targetUser = \App\Entities\User::find($targetUserId);
                if ($targetUser) {
                    $currencyCode = $targetUser->effective_wallet_currency_code ?: 'EGP';
                    $beneficiaryGroupId = $targetUser->country_group_id;
                    $currencyService = app(\App\Services\CurrencyService::class);
                    $currencyModel = $currencyService->findByCode($currencyCode);
                    if ($currencyModel && (float)$currencyModel->exchange_rate_to_egp > 0) {
                        $exchangeRateToEgp = (float)$currencyModel->exchange_rate_to_egp;
                    }
                    $cashAmountEgp = round($cash * $exchangeRateToEgp, 4);
                }
            }
        } catch (\Exception $e) {
            // Keep default EGP values on any error
        }

        return $this->create(
            [
                'transId' => $transId,
                'fromId' => $fromId,
                'type' => $type,
                'toId' => $toId,
                'cashAmount' => $cash,
                'BvAmount' => $BV,
                'affecting' => $affecting,
                'hide' => $hide,
                'category_id' => $cat_id,
                'currency_code' => $currencyCode,
                'cash_amount_egp' => $cashAmountEgp,
                'exchange_rate_to_egp' => $exchangeRateToEgp,
                'beneficiary_group_id' => $beneficiaryGroupId,
            ]
        );
    }

    public function makeDirectTransfer($fromId, $toId, $cash)
    {
        $transaction = $this->addTransaction($fromId, $toId, $cash, 0, 1);

        $paycheck = $transaction->paycheck()
            ->create([
                'checkId' => generateRandomString(10),
                'toId' => $toId,
                'type' => 1
            ]);

        return $transaction;
    }

    public function createBonus($bonusId, $toId, $amount)
    {
        $transaction = $this->addTransaction(25, $toId, $amount, 0, 7);

        $bonus = \App\Entities\Bonus::find($bonusId);

        $transaction
            ->bonus()
            ->attach($bonus, ['user_id' => $toId]);

        return $transaction;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
//        $this->pushCriteria(app(RequestCriteria::class));
    }

    public function total($where, $aggregate)
    {
        return $this->model->where($where)->sum($aggregate);
    }
}
