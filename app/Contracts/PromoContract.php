<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/22/18
 * Time: 1:13 PM
 */

namespace App\Contracts;


interface PromoContract
{
    public function conditions();

    public function verify();

    public function reward();
}