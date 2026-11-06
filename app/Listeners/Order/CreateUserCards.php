<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/20/18
 * Time: 5:28 PM
 */

namespace App\Listeners\Order;


use App\Entities\Transaction;
use App\Entities\UserCoupon;
use App\Events\OrderCreated;
use App\OrderContract;
use Carbon\Carbon;


class CreateUserCards
{
    /**
     * @param OrderCreated $event
     * @return bool
     */
    public function handle(OrderCreated $event)
    {
        $user = $event->user;
        $order = $event->order;

        $orderItems = $order
            ->items()
            ->with('product')
            ->get();

        if ($orderItems->count() == 0)
            return false;



        $cards = $orderItems->filter(function ($item) {
            return $item->product->isPackage();
        });

        if ($cards->count() > 0)
            $order->update(['status'=>2]);
            OrderContract::create(['order_id'=>$order->id]);
            $cards->each(function ($item) use ($user, $order) {
                $product = $item->product;
                for ($i = 0; $i < $item->quantity; $i++) {
                    $status = 1;
                    $card=$user->cards()->create([
                        'product_id' => $product->id,
                        'order_id' => $order->id,
                        'status' => $status,
                        'expiry_date' => Carbon::parse(Carbon::now())->addMonths(PC_Expire_Months)->toDate()->format('Y-m-d')
                    ]);

                    if ($product->package_pc->count() > 0) {
                        foreach ($product->package_pc as $cat_pc) {
                            $transId = generateRandomString(10);
                            Transaction::create([
                                'transId' => $transId,
                                'fromId' => 0,
                                'toId' => $user->id,
                                'type' => 11,
                                'cashAmount' => $cat_pc->pc_amount,
                                'BvAmount' => 0.0,
                                'hide' => 0,
                                'category_id' => $cat_pc->category_id,
                                'affecting' => $card->id
                            ]);

                        }
                    }
                    //TODO Release Coupons
                    $product_coupons=$product->allCoupons->where('status',1);
                    if($product_coupons->count()>0){
                        foreach ($product_coupons as $product_coupon){
                            for ($x = 0; $x < $product_coupon->count; $x++) {
                                $new_coupon = new UserCoupon();
                                $new_coupon->coupon_id = $product_coupon->id;
                                $new_coupon->order_id = $order->id;
                                $new_coupon->user_card_id = $card->id;
                                $new_coupon->user_id = $user->id;
                                $new_coupon->status = 0;
                                $new_coupon->save();
                            }
                        }
                    }

                }

            });

        return true;
    }
}