<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 22:12
 */

namespace App\Contracts\Cms;


use Prettus\Repository\Contracts\RepositoryInterface;

interface CustomerRepository extends RepositoryInterface
{
    /**
     * @param $filter
     * @return $this
     */
    public function applyFilter($filter);
}