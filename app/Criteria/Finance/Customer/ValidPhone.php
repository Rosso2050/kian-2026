<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-23
 * Time: 00:13
 */

namespace App\Criteria\Finance\Customer;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ValidPhone implements CriteriaInterface
{

    /**
     * Apply criteria in query repository
     *
     * @param Model $model
     * @param RepositoryInterface $repository
     *
     * @return mixed
     */
    public function apply($model, RepositoryInterface $repository)
    {
        return $model
            ->whereRaw("REPLACE(`mobile`, ' ', '') REGEXP '^([0-9]{11})$'")
            ->groupBy(DB::raw("TRIM(REPLACE(`mobile`, ' ', ''))"))
            ->orderByRaw("TRIM(REPLACE(`mobile`, ' ', '')) DESC");
    }
}