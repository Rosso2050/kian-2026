<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 12/19/18
 * Time: 3:07 PM
 */

namespace App\Traits\User;


trait hasProducts
{
    public function products()
    {
        return $this->hasManyThrough(
            'App\Entities\OrderItem',
            'App\Entities\Order',
            'user_id'
            );
    }
}