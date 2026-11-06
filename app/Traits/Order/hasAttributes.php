<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/22/18
 * Time: 8:35 PM
 */

namespace App\Traits\Order;


trait hasAttributes
{

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getTypeNameAttribute()
    {
        $order = $this->getModel();

        if (!isset($this->types[$order->type]))
            throw new \Exception('This Order type is not implemented yet.');

        return $this->types[$order->type];
    }

    public function getPaymentMethodIdAttribute()
    {
        $order = $this->getModel();

        return $order->transactionTo ? $order->transactionTo->type : null;
    }

    public function getPaymentMethodAttribute()
    {
        $order = $this->getModel();
        $transactionId = $order->transactionTo ? $order->transactionTo->type : null;

        if ($transactionId)
            return $this->paymentMethods[$transactionId];
        else
            return 'NF';
    }

    public function getShopAttribute()
    {
        $order = $this->getModel();

        $orderItems = $order->items()
            ->with(['shop'])
            ->groupBy('shop_id')
            ->get();

        if ($orderItems->count() > 0) {
            $shops = $orderItems->map(function ($item) {
                return $item->shop;
            })->pluck('name');

            return $shops->implode(', ');
        }

        return 'NF';
    }
}