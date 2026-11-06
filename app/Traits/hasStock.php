<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 10/13/18
 * Time: 2:37 AM
 */

namespace App\Traits;


trait hasStock
{
    public function getStock()
    {
        return $this->stock()->sum('stock_in');
    }

    public function getSold()
    {
        return $this->orderItems()->sum('quantity');
    }

    public function getRemaining()
    {
        return $this->getStock() - $this->getSold();
    }
}