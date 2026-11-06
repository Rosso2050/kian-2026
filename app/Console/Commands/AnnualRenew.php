<?php

namespace App\Console\Commands;

use App\Entities\Transaction;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AnnualRenew extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'AnnualRenew';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        ini_set('max_execution_time', 0);


        foreach (User::orderBy('id', 'desc')->get(['id']) as $user) {
            $nodes = $user->nodes;
            if ($nodes->count() > 3) {
                dump($user->id);
                foreach ($nodes as $node) {
                    $node->recalculateBv();
                }
            }

        }
        //========================

        $users = User::where('id', '!=', ADMINUID)->get(['id', 'created_at']);

        foreach ($users as $user) {
            $creation_date = Carbon::parse($user->created_at);
            $now = Carbon::now();
            $annual_pays = Transaction::where('fromId', $user->id)->where('affecting', 'annual_renew')->count();
            $diff = intval($now->diffInDays($creation_date) / 365);
            if ($annual_pays < $diff) {
                $balance = $user->balance('ec');
                $annual_renew_fees = calc_annual_renew($user);
                if ($user->nodes()->active()->count() > 0 && $balance < $annual_renew_fees && $user->annual_expired == 0) {
                    $user->update(['annual_expired' => 1]);
                    send_notification('رصيدك لا يكفى لدفع التجديد السنوى برجاء توفير المبلغ لتنشيط الحساب', $user);
                }
            }
        }

    }
}
