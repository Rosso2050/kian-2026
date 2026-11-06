<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/19/18
 * Time: 5:24 PM
 */

namespace App\Traits\User;


use App\Entities\Transaction;
use App\Entities\User;
use function foo\func;

trait hasTransactions
{
    public function transactions()
    {
        return new Transaction();
    }

    public function purchases()
    {
        return $this->hasMany('App\Entities\Transaction', 'fromId')
            ->where('transactions.type', $this->transactionIds['pc_purchases']);

    }



    public function allTransactions()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')
            ->where(function ($q) {
                $q->where('toId', $this->id)
                    ->Orwhere('fromId', $this->id);
            });

    }

    public function pcPurchases()
    {
        return $this->hasMany('App\Entities\Transaction', 'fromId')
            ->where('transactions.type', $this->transactionIds['pc_purchases']);

    }

    public function dsPurchases()
    {
        return $this->hasMany('App\Entities\Transaction', 'fromId')
            ->where('transactions.type', $this->transactionIds['ds_purchases']);

    }

    public function addedToNetwork()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')
            ->where('transactions.type', $this->transactionIds['added_to_network']);
    }

    public function checks()
    {
        return $this->hasMany(Transaction::class, 'toId')
            ->where('type', $this->transactionIds['checks']);
    }

    public function dcIn()
    {
        return $this->hasMany(Transaction::class, 'toId')
            ->where('type', $this->transactionIds['direct_commission']);
    }

    public function dcOut()
    {
        return $this->hasMany(Transaction::class, 'fromId')
            ->where('type', $this->transactionIds['direct_commission']);
    }

    public function dtIn()
    {
        return $this->hasMany(Transaction::class, 'toId')
            ->whereIn('type', [$this->transactionIds['direct_transfer'], $this->transactionIds['expired_em']]);
    }

    public function dtOut()
    {
        return $this->hasMany(Transaction::class, 'fromId')
            ->whereIn('type', [$this->transactionIds['direct_transfer'], $this->transactionIds['expired_em']]);
    }
    public function data_buy()
    {
        return $this->hasMany(Transaction::class, 'fromId')
            ->where('affecting','like','%Prospects%');
    }

    public function directActivations()
    {
        return $this
            ->hasManyThrough(
                Transaction::class,
                User::class,
                'referrer_id',
                'fromId',
                'id'
            )->where('transactions.type', $this->transactionIds['activation']);
    }

    public function bonuses()
    {
        return $this->hasMany(Transaction::class, 'toId')
            ->whereIn('type', [$this->transactionIds['bonuses']]);
    }

    public function matchingBonus()
    {
        return $this->hasMany(Transaction::class, 'toId')
            ->whereIn('type', [$this->transactionIds['matching_bonus']]);
    }

    // Installments
    public function installments()
    {
        return $this->hasMany('App\Entities\Finance\Installment', 'user_id');
    }

    public function installmentPayments()
    {
        return $this->hasMany('App\Entities\Transaction', 'fromId')
            ->where('transactions.type', $this->transactionIds['installment']);

    }


    public function hasActiveInstallments()
    {
        return $this->installments()->active()->unPaid()->count() > 0;
    }

    public function hasInstallments()
    {
        return $this->installments()->unPaid()->count() > 0;
    }


}