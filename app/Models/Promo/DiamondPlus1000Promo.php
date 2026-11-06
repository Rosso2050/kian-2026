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

class DiamondPlus1000Promo extends DoubleDirectCommissionPromo
{
    protected $promoId = 4;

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
        if ($count >= 4)
            return $this->directCommission + 250;
        else if ($count != 0 && $count % 3 == 0) {
            return $this->directCommission + 400;
        } else {
            return $this->directCommission + 200;
        }
    }
}