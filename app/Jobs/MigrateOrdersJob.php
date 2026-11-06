<?php

namespace App\Jobs;

use App\Entities\Order;

class MigrateOrdersJob extends Job
{
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $orders = Order::all();
        foreach ($orders as $order) {
            if (isset($order->currentStatus->status)) {
                $status = $order->currentStatus->status;
                $order->status = $status;
                $order->save();
            }
        }
    }
}