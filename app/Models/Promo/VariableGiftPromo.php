<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/22/18
 * Time: 3:39 PM
 */

namespace App\Models\Promo;

/*
 * Offer where user gets plus 50% on first direct commission.
 *  On Second commission gets 100% (double) and the remaining 50% of previous commission.
 *  On Third and more gets double only.
 * */

use App\Entities\Week;
use App\Repositories\PromoRepository;
use Illuminate\Support\Facades\DB;

class VariableGiftPromo extends Promo
{

    protected $user;
    protected $payload;
    protected $directCommission;
    protected $promoId = 9;
    protected $promoRecord = null;
    protected $reward;

    public function __construct(
        PromoRepository $promoRepository,
        $user,
        $directCommission = 0,
        $payload = []
    )
    {
        parent::__construct($promoRepository);

        $this->user = $user;
        $this->directCommission = $directCommission;
        $this->payload = $payload;
    }

    public function verify()
    {
        if (!$this->user)
            return false;

        if (!is_null(\App\Entities\Promo::find($this->promoId))) {
            $this->promoRecord = \App\Entities\Promo::find($this->promoId);
        } else {
            return false;
        }

        $promo = $this->promo
            ->find($this->promoId);

        if ($promo->status == 0)
            return false;

        if (!$this->conditions())
            return false;

        return true;
    }

    public function conditions()
    {
        // Init
        $week = Week::latest('id')
            ->first();

        $start_date = $this->promoRecord->updated_at;
        $end_date = $week->end_date;
        $row = $this->user
            ->dcIn()
            ->whereBetween('timestamp', [$start_date, $end_date])
            ->addSelect(DB::raw('COUNT(1) as direct_count, SUM(`cashAmount`) as total_cash'))
            ->first();
        $dcCount = $row['direct_count'];
        $dcTotal = $row['total_cash'];
        $this->reward = $this->calculate($dcCount, $dcTotal);
        if ($this->reward == 0)
            return false;
        else
            return true;
    }

    public function reward()
    {
        return $this->reward;
    }

    protected function calculate($count, $totalCash = 0)
    {

        if ($count == 1) {
            return $this->directCommission + 700;
        } elseif ($count == 2) {
            return $this->directCommission + 800;
        } elseif ($count > 2 && $count < 6) { // First Commission
            return 500;
        } else {
            return $this->directCommission;
        }
    }
}