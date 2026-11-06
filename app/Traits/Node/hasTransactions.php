<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/19/18
 * Time: 5:45 PM
 */

namespace App\Traits\Node;


use App\Entities\Transaction;

trait hasTransactions
{
    public function bvTransactions()
    {
        return $this->hasMany(
            Transaction::class,
            'fromId',
            'uid'
        )
            ->whereIn('transactions.type', [$this->transactionIds['purchase'], $this->transactionIds['activation_reward']]);
    }

    public function checks()
    {
        return $this->hasMany(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [$this->transactionIds['checks'], $this->transactionIds['flash_out']]);
    }

    public function checksWithoutFlash()
    {
        return $this->hasMany(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [$this->transactionIds['checks']]);
    }

    public function complimentaryChecks()
    {
        return $this->hasMany(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [$this->transactionIds['checks']])
            ->where('hide', '=', '2');
    }

    public function activation()
    {
        return $this->hasMany(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [$this->transactionIds['activation']]);
    }

    public function lastActivation()
    {
        return $this->hasOne(Transaction::class, 'affecting', 'id')
            ->whereIn('type', [$this->transactionIds['activation']])->latest('id');
    }

    public function directCommissionOut()
    {
        return $this->hasMany(
            Transaction::class,
            'affecting',
            'id'
        )
            ->whereIn('transactions.type', [$this->transactionIds['direct_commission']]);
    }
}