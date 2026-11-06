<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/22/18
 * Time: 4:39 PM
 */

namespace App\Models\Promo;


use App\Entities\Week;
use Illuminate\Support\Facades\DB;

class DiamondDirectCommissionPromo extends DoubleDirectCommissionPromo
{
    protected $promoId = 2;

    public function conditions()
    {
        // Make sure is diamond.
        if ($this->payload['package'] != 3)
            return false;

        $week = Week::latest('id')
            ->first();

        $start_date = $week->start_date;
        $end_date = $week->end_date;

        $row = $this->user
            ->dcIn()
            ->whereBetween('timestamp', [$start_date, $end_date])
            ->where('cashAmount', '>=', $this->directCommission)// >= 350
            ->addSelect(DB::raw('COUNT(1) as direct_count'))
            ->first();

        $dcCount = $row['direct_count'];

        $this->reward = $this->calculate($dcCount);

        if ($this->reward > 0)
            return true;
        else
            return false;
    }

    protected function calculate($count, $totalCash = 0)
    {
        if ($count >= 2) {
            return $this->directCommission * 2;
        } elseif ($count == 1) {
            return $this->directCommission * 3;
        } else {
            return $this->directCommission;
        }
    }
}