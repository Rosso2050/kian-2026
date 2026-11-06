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

class HalfDirectCommissionPromo extends Promo
{

    protected $user;
    protected $payload;
    protected $directCommission;
    protected $promoId = 7;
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

        $this->reward = $this->directCommission * 1.5;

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
        return ($this->directCommission * 1.5);

    }
}