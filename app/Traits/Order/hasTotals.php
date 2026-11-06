<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/20/18
 * Time: 5:49 PM
 */

namespace App\Traits\Order;


trait hasTotals
{
    protected $totalsTemplate = [
        'bv' => 0,
        'price' => 0
    ];

    /**
     * @param string $attribute
     * @return array
     */
    public function total($attribute = 'both')
    {
        $order = $this->getModel();

        $items = $order->items;

        $result = $this
            ->totalsTemplate;

        if ($attribute == 'both' || $attribute == 'price')
            $result['price'] = $items->sum(function ($item) {
                return $item->price * $item->quantity;
            });

        if ($attribute == 'both' || $attribute == 'bv')
            $result['bv'] = $items->sum(function ($item) {
                return $item->bv * $item->quantity;
            });

        return $result;
    }
}