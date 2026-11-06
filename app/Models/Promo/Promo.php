<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/22/18
 * Time: 3:41 PM
 */

namespace App\Models\Promo;


use App\Contracts\PromoContract;
use App\Repositories\PromoRepository;

class Promo implements PromoContract
{

    protected $promo;
    protected $promoId = null;

    public function __construct(PromoRepository $promoRepository)
    {
        $this->promo = $promoRepository;
    }

    public function conditions()
    {
        // TODO: Implement conditions() method.
    }

    public function verify()
    {
        // TODO: Implement verify() method.
    }

    public function reward()
    {
        // TODO: Implement reward() method.
    }
}