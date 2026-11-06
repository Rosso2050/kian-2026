<?php


namespace App\Criteria\Finance\Customer;


use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class BoughtProductCodeESMC implements CriteriaInterface
{
    protected $product = 'ESMC';

    /**
     * Apply criteria in query repository
     *
     * @param                     $model
     * @param RepositoryInterface $repository
     *
     * @return mixed
     */
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->whereHas('orderItems', function ($q) {
                $q->whereHas('product', function ($q) {
                    $q->where('product_code', $this->product);
                });
            });
    }
}