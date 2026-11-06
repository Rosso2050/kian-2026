<?php

namespace App\Listeners\Order;

use App\Entities\OrderItem;
use App\Entities\PackageRecordedCourse;
use App\Entities\Product;
use App\Entities\UserRecordedCourse;
use App\Events\OrderCreated;

class CreateUserRecordedCourses
{
    public function handle(OrderCreated $event)
    {
        $order = $event->order;
        $user = $event->user;
        foreach ($order->items as $item) {
            /** @var OrderItem $item */
            $product = Product::find($item->product_id);
            if ($product && in_array((int)$product->product_type,[1,2])) {
                $attached = PackageRecordedCourse::where('package_id',$product->id)->pluck('recorded_course_id')->toArray();
                if (count($attached) > 0) {
                    for ($i=0;$i<$item->quantity;$i++){
                        foreach ($attached as $rcId){
                            UserRecordedCourse::firstOrCreate([
                                'user_id' => $user->id,
                                'order_id' => $order->id,
                                'recorded_course_id' => $rcId
                            ]);
                        }
                    }
                }
            }
        }
    }
}

