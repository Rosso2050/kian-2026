<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 9/24/18
 * Time: 3:54 PM
 */

namespace App\Traits;


trait hasCoupons
{
    public function canDeactivate()
    {
        return $this->coupons()
                ->where('status', '=', 2)
                ->count() == 0;
    }
}