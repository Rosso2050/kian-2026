<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 12/17/18
 * Time: 8:11 AM
 */

namespace App\Collections;


use Illuminate\Database\Eloquent\Collection;

class OrderItemsCollection extends Collection
{
    public function hasProduct($product_id)
    {
        return $this->where('product_id', '=', $product_id)
            ->first();
    }
}