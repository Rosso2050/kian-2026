<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-21
 * Time: 22:12
 */

namespace App\Contracts\Cms;


use App\Contracts\Core\Customer\Customer as CoreCustomer;

interface Customer extends CoreCustomer
{
    public function getContact();

    public function setContact($contact);
}