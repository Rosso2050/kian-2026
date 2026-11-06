<?php


namespace App\Jobs\Migrations;


use App\Entities\Transaction;
use App\Jobs\Job;

class FixPcExpiryTransactions extends Job
{
    public function handle()
    {
        Transaction::with('order', 'order.cards')->where('type', 20)->get()
            ->each(function ($transaction) {
                $order = $transaction->order;
                if ($order->cards->count() == 1) {
                    $card = $order->cards->first();
                    $card->status = 2;
                    $transaction->affecting = $card->id;
                    $card->save();
                    $transaction->save();
                }
            });
    }
}