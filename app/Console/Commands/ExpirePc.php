<?php

namespace App\Console\Commands;

use App\Entities\EmployeeNote;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserCard;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ExpirePc extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ExpirePc';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'ExpirePc';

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
        # get cards that (willexpireAt & does not have expire pc)
        $expiryDate = Carbon::now()->format('Y-m-d 23:59');
        $cards = UserCard::willExpireAt($expiryDate)
            ->whereHas('releasedPc')
            ->whereDoesntHave('expiredPc')
            ->with(['user', 'order', 'orderItems', 'product', 'releasedPc'])
            ->get();

        foreach ($cards as $card) {
            $user = $card->user;
            foreach ($card->releasedPc->groupBy('category_id') as $cat_id => $released_trans) {
                $released_amount = $released_trans->sum('cashAmount');
                $current_balance = get_pc_balance_cat($user->id, $cat_id);
                if ($current_balance > 0) {
                    if($current_balance>=$released_amount){
                        expire_pc($user->id, $cat_id, $released_amount, $card->id);
                        $this->collectedPc += $released_amount;
                    }else{
                        expire_pc($user->id, $cat_id, $current_balance, $card->id);
                        $this->collectedPc += $current_balance;
                    }
                }
            }
        }
//        $expiryDate = Carbon::now()->format('Y-m-d 23:59');
//        $cards = UserCard::willExpireAt($expiryDate)
////            ->groupBy('user_id')
////            ->selectRaw("*,MAX(expiry_date) AS expiry_date")
//                ->where('status',1)
//            ->with(['user', 'order', 'orderItems', 'product'])
//            ->get();
//
//        $cards
//            ->groupBy('user_id')->map(function ($userCards) {
//
//
//                $user = $userCards->first()->user;
//                $user->pc_deduction = 0;
//                $user->card = $userCards->first();
//                $all_pc_in = user_card_pc_in_transactions($user->id, $user->card->id);
//                foreach ($all_pc_in->groupBy('category_id') as $cat_id => $item) {
//                    $totalPcIn = $item->sum('cashAmount');
//                    $totalPcOut = get_pc_out_by_cat_after_date($user->id, $cat_id, $user->card);
//                    $pc_reset_from_card = $totalPcIn - $totalPcOut;
//                    $current_balance = get_pc_balance_cat($user->id, $cat_id);
//                    if($user->id==265 && $cat_id==0){
//                        dump($user->card->id,$current_balance,$pc_reset_from_card);
//                    }
//                    if ($current_balance > 0 && $current_balance >= $pc_reset_from_card) {
//                        expire_pc($user->id, $cat_id, $pc_reset_from_card, $user->card->id);
//                        $this->collectedPc += $totalPcIn;
//                    }
//
//                }
//
//
//                return $user;
//            });
//TODO Expire PC Bonus
        $bonus_expiryDate = Carbon::now()->subDays(PC_BONUS_Expire_DAYS);
        $all_bonus_pc = Transaction::where('type', 11)->where('affecting', 'pc_bonus')->whereDate('timestamp', '<=', $bonus_expiryDate)->with(['to'])->get();

        foreach ($all_bonus_pc as $trans) {
            $given = $trans->cashAmount;
            $annual_renew = Transaction::where('type', 11)->where('affecting', 'annual_renew')->sum('cashAmount');
            $balance = get_pc_balance_cat($trans->toId, $trans->category_id);
            if ($trans->category_id == 0) {
                $balance = get_pc_balance_cat($trans->toId, $trans->category_id) - $annual_renew;
            }
            if ($balance >= $given) {
                $this->collectedPc += $given;
                expire_pc($trans->toId, $trans->category_id, $given, 'expired_pc_bonus');
            }
        }
        Log::info("[Command][ExpirePc] | Collected: {$this->collectedPc} PC");
		//TODO Generate Daily Report Today Record
        $emps = User::where('type', 3)->get(['id', 'type']);
        $today = Carbon::now()->format('Y-m-d');
        
        foreach ($emps as $emp) {
            if (EmployeeNote::where('user_id', $emp->id)->where('day', $today)->count() == 0) {
                EmployeeNote::create(['user_id' => $emp->id, 'day' => $today]);
            }
        }
		//todo get all users that has (user.type=1) and PrimaryNode.active=0 and user.timestamp < before month
        //delete them and there related data and nodes
        $beforeMonth = Carbon::now()->subMonth();

      //        $users = User::where('type', 1)
//            ->whereDoesntHave('orders')
//            ->whereDoesntHave('directs')
//            ->whereDoesntHave('allTransactions')
//            ->where('created_at', '<', $beforeMonth) // أو لو عندك timestamp field تاني بداله
//            ->whereHas('primaryNode', function ($q) {
//                $q->where('pid', null)
//                    ->where('active', 0);
//            })
//            ->get();
//
//
//        foreach ($users as $user) {
//            dump($user->id);
//            DB::transaction(function () use ($user) {
//                // امسح الـ nodes التابعة ليه (لو مستخدم Baum)
//                if ($user->primaryNode) {
//                    $user->PrimaryNode->destroyDescendants(); // يمسح كل الأولاد
//                    $user->primaryNode->delete();            // يمسح النود نفسها
//                }
//
//                DB::table('node_bv')
//                    ->whereIn('node_id', function ($query) use ($user) {
//                        $query->select('id')
//                            ->from('tree')
//                            ->where('uid', $user->id);
//                    })
//                    ->delete();
//
//                // 2) احذف من tree
//                DB::table('tree')
//                    ->where('uid', $user->id)
//                    ->delete();
//                UserCard::where('user_id',$user->id)->delete();
//                $file=public_path('users/'.$user->photo);
//                if (File::exists($file)) {
//                    File::delete($file);
//                }
//                $file=public_path('users/'.$user->nid_front);
//                if (File::exists($file)) {
//                    File::delete($file);
//                }
//                $file=public_path('users/'.$user->nid_back);
//                if (File::exists($file)) {
//                    File::delete($file);
//                }
//                $user->delete();
//            });
//        }
    }


}
