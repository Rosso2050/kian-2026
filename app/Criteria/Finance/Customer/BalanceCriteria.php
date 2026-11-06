<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 14:23
 */

namespace App\Criteria\Finance\Customer;


use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class BalanceCriteria implements CriteriaInterface
{
    public $name = 'with_wallet_balance';

    protected $wallet;
    protected $condition;

    public function __construct($wallet, $condition)
    {
        $this->wallet = $wallet;
        $this->condition = $condition;
    }

    /**
     * Apply criteria in query repository
     *
     * @param                     $model
     * @param RepositoryInterface $repository
     *
     * @return mixed
     * @throws \Exception
     */
    public function apply($model, RepositoryInterface $repository)
    {
        if ($this->wallet != 'pc')
            throw new \Exception('Wallet Id is not supported. Only PC wallet is allowed atm');

        list($operator, $value) = $this->condition;

        return $model
            ->join(
                DB::raw('(SELECT SUM(cashAmount) as total_in, toId as id FROM `transactions` as inbound WHERE inbound.`type` IN (11) GROUP BY `toId`)b'),
                'b.id', '=', 'users.id'
            )
            ->join(
                DB::raw('(SELECT SUM(cashAmount) as total_out, fromId as id FROM `transactions` as outbound WHERE outbound.`type` IN (12) GROUP BY `fromId`)a'),
                'a.id', '=', 'users.id'
            )
            ->where(DB::raw('(total_in - total_out)'), $operator, $value)

            ->orderByRaw("(total_in - total_out) DESC");
    }
}