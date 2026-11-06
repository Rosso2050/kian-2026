<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-23
 * Time: 16:43
 */

namespace App\Criteria\Finance\Customer;


use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class InactiveCardsCriteria implements CriteriaInterface
{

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
        return $model->whereHas('packages', function ($q) {
            $q->whereHas('product', function ($q) {
                $q->where('product_code', 'ultp');
            })
                ->where('status', 0);
        });
    }
}