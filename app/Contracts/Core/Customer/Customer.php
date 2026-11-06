<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 18:12
 */

namespace App\Contracts\Core\Customer;

interface Customer
{
    public function getId();

    /**
     * All we have about him including our interactions with him everywhere.
     * @return mixed
     */
    public function getProfile();
}