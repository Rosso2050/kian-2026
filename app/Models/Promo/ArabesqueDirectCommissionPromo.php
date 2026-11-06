<?php


namespace App\Models\Promo;


use App\Repositories\PromoRepository;

class ArabesqueDirectCommissionPromo extends Promo
{
    protected $user;
    protected $payload;
    protected $reward;

    protected $productCodes = ['MINI-ARB', 'ARB-P'];

    public function __construct(PromoRepository $promoRepository, $user, $payload = [])
    {
        parent::__construct($promoRepository);

        $this->user = $user;
        $this->payload = $payload;
    }


    public function verify()
    {
        if (!$this->user)
            return false;

        if (!$this->payload['user'])
            return false;

        if (!$this->conditions())
            return false;

        return true;
    }

    public function conditions()
    {
        $products = $this->qualifyingProducts();

        if ($products->count() == 0)
            return false;

        if ($products->count() > 1) //both products for a mysterious reason
        {
            $this->reward = 500; // give bigger reward

        } else {
            $product = $products->first();

            if ($product->product_code == 'MINI-ARB')
                $this->reward = 300;
            elseif ($product->product_code == 'ARB-P')
                $this->reward = 500;
            else
                return false; // something weird
        }

        return true;
    }

    public function reward()
    {
        return $this->reward;
    }

    private function qualifyingProducts()
    {
        return $this->payload['user']
            ->products()
            ->with('product')
            ->groupBy(['product_id'])
            ->whereHas('product', function ($q) {
                $q->whereIn('product_code', $this->productCodes);
            })
            ->get()
            ->map(function ($orderItem) {
                return $orderItem->product;
            });
    }
}