<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/21/18
 * Time: 1:14 AM
 */

namespace App\Traits\User;


trait hasWallets
{
    public function balance($wallet)
    {
        if ($wallet == 'ec')
            return $this->emIn(true) - $this->emOut(true);
        elseif ($wallet == 'bv')
            return abs($this->bvIn(true)) - abs($this->bvOut(true));
        if ($wallet == 'pc')
            return $this->purchaseCreditIn(true) - $this->purchaseCreditOut(true);
        else
            return 0;
    }

    public function emIn($sum = false)
    {
        $user = $this->getModel();

        $query = $this
            ->transactions()
            ->where('toId', $user->id)
            ->whereIn('type',
                [
                    $this->getTransactionIdByKey('deposit'),
                    $this->getTransactionIdByKey('direct_transfer'),
                    $this->getTransactionIdByKey('checks'),
                    $this->getTransactionIdByKey('bonuses'),
                    $this->getTransactionIdByKey('direct_commission'),
                    $this->getTransactionIdByKey('expired_em'),
                    $this->getTransactionIdByKey('matching_bonus'),
                    // vigor13
                    $this->getTransactionIdByKey('installment')
                ]
            );

        if ($sum)
            return $query->sum('cashAmount');
        else
            return $query->get();
    }

    public function emOut($sum = false)
    {
        $user = $this->getModel();

        $query = $this
            ->transactions()
            ->where('fromId', $user->id)
            ->whereIn('type', [
                $this->getTransactionIdByKey('expired_em'),
                $this->getTransactionIdByKey('purchases'),

                $this->getTransactionIdByKey('direct_transfer')
            ]);

        if ($sum)
            return $query->sum('cashAmount');
        else
            return $query->get();
    }

    public function purchaseCreditIn($sum = false)
    {
        $user = $this->getModel();

        $query = $this
            ->transactions()
            ->where('toId', $user->id)
            ->whereIn('type', [
                $this->getTransactionIdByKey('pc_redeem')
            ]);

        if ($sum)
            return $query->sum('cashAmount');
        else
            return $query->get();
    }

    public function purchaseCreditOut($sum = false)
    {
        $user = $this->getModel();

        $query = $this
            ->transactions()
            ->where('fromId', $user->id)
            ->whereIn('type', [
                $this->getTransactionIdByKey('pc_purchases'),
                $this->getTransactionIdByKey('expired_pc')
            ]);

        if ($sum)
            return $query->sum('cashAmount');
        else
            return $query->get();
    }

    public function bvIn($sum = false)
    {
        $user = $this->getModel();

        $query = $this
            ->transactions()
            ->where('fromId', $user->id)
            ->whereIn('type', [
                $this->getTransactionIdByKey('purchases'),
                6
            ]);

        if ($sum)
            return $query->sum('BvAmount');
        else
            return $query->get();
    }

    public function bvOut($sum = false)
    {
        $user = $this->getModel();

        $query = $this
            ->transactions()
            ->where('fromId', $user->id)
            ->where('type', $this->getTransactionIdByKey('activation'));

        if ($sum)
            return $query->sum('BvAmount');
        else
            return $query->get();
    }

}