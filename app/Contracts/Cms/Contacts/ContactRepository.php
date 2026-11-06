<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 17:56
 */

namespace App\Contracts\Cms\Contacts;


use Prettus\Repository\Contracts\RepositoryInterface;

interface ContactRepository extends RepositoryInterface
{

    /**
     * @param $filter
     * @return $this
     */
    public function applyFilter($filter);
}