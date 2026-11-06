<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-19
 * Time: 01:46
 */

namespace App\Jobs\Migrations;


use App\Entities\UserCard;
use App\Jobs\Job;

class PurchaseCreditHotfix extends Job
{

    public function handle()
    {
        $this->refreshModel()->filter(function ($i) {
            return $i['count'] == $i['qty']
                && $i['pc_avg'] == $i['pc'] / $i['qty']
                && $i['active'];
        })->each(function ($i) {
            $item = $i['item'];
            $item->pc = $i['pc'] / $i['qty'];
            $item->save();
        });

        $this->refreshModel()->filter(function ($i) {
            return $i['count'] < $i['qty'] && $i['active'];
        })->each(function ($i) {
            $item = $i['item'];
            $item->pc = $i['pc_avg'];
            $item->save();
        });

        $this->refreshModel()->filter(function ($i) {
            return $i['item_pc'] == 0 && !in_array(strtolower($i['code']), ['duxp', 'brvp']);
        })->each(function ($i) {
            $item = $i['item'];
            $item->pc = $i['p_pc'];
            $item->save();
        });

        $this->refreshModel()->filter(function ($i) {
            return $i['item_pc'] == 0
                && in_array(strtolower($i['code']), ['duxp']);
        })->each(function ($i) {
            $item = $i['item'];
            $date = \Carbon\Carbon::createFromDate(2019, 2, 5, TIMEZONE);

            if ($i['created_at']->setTimezone(TIMEZONE) < $date)
                $item->pc = '750';
            else
                $item->pc = '1000';

            $item->save();
        });

        $this->refreshModel()->filter(function ($i) {
            return in_array(strtolower($i['code']), ['brvp'])
                && $i['item_pc'] == 0;
        })->each(function ($i) {
            $item = $i['item'];
            $item->pc = '1000';
            $item->save();
        });

        echo "done";

        return;
    }

    private function refreshModel()
    {
        $transactions = UserCard::whereHas('product', function ($q) {
            $q->where('product_type', 3)->where('product_cashback', '>', 0);
        })
            ->with('product', 'order', 'order.transactionFrom', 'order.items')
            ->get();

        return $transactions->map(function ($i) {
            $transactions = $i->order->transactionFrom;

            $items = $i->order->items
                ->where('product_id', '=', $i->product_id);
            $item = $items->first();

            return [
                'order_id' => $i->order_id,
                'code' => $i->product->product_code,
                'active' => $i->status == 1,
                'p_pc' => $i->product->product_cashback,
                'pc' => $transactions ? $transactions->sum('cashAmount') : 0,
                'pc_list' => $transactions ? $transactions->pluck('cashAmount') : null,
                'pc_avg' => $transactions ? $transactions->pluck('cashAmount')->avg() : null,
                'count' => $transactions->count(),
                'item' => $item,
                'item_pc' => $item->pc,
                'qty' => $item->quantity,
                'items_count' => $items->count(),
                'created_at' => $i->created_at
            ];
        });
    }
}