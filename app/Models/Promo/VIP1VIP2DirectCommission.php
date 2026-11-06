<?php


namespace App\Models\Promo;


use App\Repositories\PromoRepository;

class VIP1VIP2DirectCommission extends Promo
{
    protected $user;
    protected $payload;
    protected $reward;

    protected $productCodes = ['DDEP', 'UDEP','MHALVIP','MHALVIP','VIPN'];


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
            $this->reward = 450; // give bigger reward
            $this->assign_as_had_DC($this->user);
        } else {
            $product = $products->first();

            if ($product->product_code == 'VIPN') {
                $this->reward = 450;
                $this->assign_as_had_DC($this->user);
            } elseif ($product->product_code == 'UDEP') {
                $this->reward = 450;
                $this->assign_as_had_DC($this->user);
            } else {
                return false; // something weird
            }
        }

        return true;
    }

    public static function assign_as_had_DC($user)
    {
        $user
            ->products()
            ->where('DC', 0)
            ->update(['DC' => 1]);
    }

    public function reward()
    {
        return $this->reward;
    }

    private function qualifyingProducts()
    {
        return $this->payload['user']
            ->products()
            ->where('DC', 0)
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