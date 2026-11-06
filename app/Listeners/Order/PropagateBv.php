<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/20/18
 * Time: 5:27 PM
 */

namespace App\Listeners\Order;

use App\Entities\UserNode;

class PropagateBv
{
    public function handle($event)
    {
        $user = $event->user;
        $order = $event->order;
        if(!$order)
            return;

        $propagationType = $event->propagationType;
        if(!$propagationType)
            return;

        $payment_method = $order->payment_method_id;
        if ($payment_method != 3)
            return;

        $totals = $order->total();
        $bv = $totals['bv'];


        if ($bv == 0)
            return;

        $activeNodes = $user->nodes->filter(function ($node){
            return $node->active > 0;
        })->count();


        //TODO We Commented this to Calculate Order BV to Parents
//        if ($activeNodes >= 3)
//            return;

        /** @var UserNode $node */
        $node = $user->primaryNode;

        if ($user->type == 3) {
            // Check for dualBV
            $productsWithDualBv = $order->products()
                ->whereHas('metaProperties')
                ->get()
                ->reject(function ($product) {
                    return !$product->hasMetaProperty('dual_bv');
                });

            if ($productsWithDualBv->count() > 0) {
                //Calculate what to deduct
                $original_bv = $order->items->sum(function ($item) {
                    $product = $item->product;
                    return $product->bv() * $item->quantity;
                });

                $bv = [$bv, $original_bv];
            }
        }

        $node->updateParentsBV($bv, $order->id, $propagationType);
    }
}