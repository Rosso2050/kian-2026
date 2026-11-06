<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 19:29
 */

namespace App\Criteria\Finance\Customer;


use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class PurchasedProductCriteria implements CriteriaInterface
{
    protected $product;

    public function __construct($product)
    {
        $this->product = $product;
    }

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