<?php

namespace App\Console\Commands;

use App\Entities\Transaction;
use App\Entities\UserCard;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class MatchingRenew extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'MatchingRenew';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'MatchingRenew';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $transactions;

    protected $cards;
    protected $users;
    protected $expiryDate;
    protected $collectedPc = 0;

    public function __construct(TransactionRepository $transactions, $expiryDate = null)
    {
        parent::__construct();
        $this->transactions = $transactions;
        $this->expiryDate = $expiryDate ? $expiryDate : Carbon::now();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        ini_set('max_execution_time', 300);
        $first_day_Last_month = Carbon::parse(new \Carbon\Carbon('first day of last month'))->format('Y-m-d 00:00:00');
        $last_day_Last_month = Carbon::parse(new \Carbon\Carbon('last day of last month'))->format('Y-m-d 23:59:59');
        $first_day_this_month = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
        $last_of_this_month = Carbon::now()->endOfMonth()->format('Y-m-d H:i:s');

        dump($first_day_Last_month,$last_day_Last_month,$first_day_this_month,$last_of_this_month);
        $all_user_ranks = \App\Entities\UserRank::where('rank_id', '>=', 3)->where('is_active', 1)->where('rank_expiry', '<=', $last_day_Last_month)->get();
        $d_7_users = \App\Entities\Order::whereHas('items', function ($q) {
            $q->where('product_id', 9518);
        })->pluck('user_id')->toArray();
        $d_5_users = \App\Entities\Order::whereHas('items', function ($q) {
            $q->where('product_id', 9520);
        })->pluck('user_id')->toArray();

        if (count($all_user_ranks) > 0) {
            foreach ($all_user_ranks as $user_rank) {
                $user = $user_rank->user;
                dump($user->ref_id);
                $month_dc = Transaction::where('type', 8)->where('toId', $user->id)->where('timestamp', '>=', $first_day_Last_month)->where('timestamp', '<=', $last_day_Last_month)->pluck('fromId');
                $all_orders = Order::whereIn('user_id', $month_dc)->whereBetween('timestamp', [$first_day_Last_month, $first_day_this_month])->get();
                $collected_points = 0;
                $refs = [];
                if (count($all_orders) > 0) {
                    foreach ($all_orders as $order) {
                        $collected_points += $order->products->sum('rank_renew_point');
                        $refs[] = $order->user->ref_id;
                    }
                }
                $fulfill_percent = ($collected_points / $user_rank->rank->renew_points) * 100;
                $partial_rank_from_id = 6;
                if (($user_rank->rank_id >= $partial_rank_from_id && $fulfill_percent >= 50) || ($user_rank->rank_id < $partial_rank_from_id && $fulfill_percent >= 100) || (in_array($user->id, $d_7_users)) || (in_array($user->id, $d_5_users) && $fulfill_percent >= 50)) {
                    dump('Can Extend Collected:' . $collected_points . ' And Required' . $user_rank->rank->renew_points . ' :: Fulfill = ' . $fulfill_percent);
                    if ($fulfill_percent >= 100 || in_array($user->id, $d_7_users) || (in_array($user->id, $d_5_users) && $fulfill_percent >= 50)) {
                        $user_rank->percent = 100;
                    } elseif ($fulfill_percent >= 75 && $user_rank->rank_id >= $partial_rank_from_id) {
                        $user_rank->percent = 35;
                    } elseif ($fulfill_percent >= 50 && $user_rank->rank_id >= $partial_rank_from_id) {
                        $user_rank->percent = 25;
                    }
                    if (!is_null(Input::get('extend'))) {
                        $user_rank->rank_expiry = $last_of_this_month;
                        $user_rank->save();
                    }
                } else {
                    dump('Failed Collected:' . $collected_points . ' And Required ' . $user_rank->rank->renew_points);
                }
            }
        }
    }


}
