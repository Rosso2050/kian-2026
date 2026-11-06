<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud 
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Finance\Installment;
use App\Entities\Question;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\Vlf;
use App\Events\OrderCreated;
use App\Repositories\TransactionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BounceController extends Controller
{
    protected $transaction;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->middleware('auth_user');
        $this->transaction = $transactionRepository;
    }

//    public function sales_percent_bounce()
//    {
//        //TODO Get all activate nodes (each diamond as point) and each signup as point
//        $users_has_activation=[];$users_has_signups=[];
//        $date_from = '2020-08-03 04:00:00';
//        $date_to = '2020-08-05 16:00:00';
//        $users_has_activation=Transaction::where('type',4)->where('BvAmount','>=',30)->whereBetween('timestamp',[$date_from,$date_to])->pluck('fromId')->toArray();
//        dump($users_has_activation);
//        $users_has_activation_2=Transaction::where('type',3)->where('cashAmount','>=',2500)->whereIn('fromId',$users_has_activation)->whereBetween('timestamp',[$date_from,$date_to])->pluck('fromId')->toArray();
//        dump($users_has_activation_2);
//        dd(1);
//        $users_has_signups=Transaction::where('type',3)->where('cashAmount','>=',2500)->whereBetween('timestamp',[$date_from,$date_to])->pluck('fromId')->toArray();
//        $all_users_ids=array_merge($users_has_activation,$users_has_signups);
//        $all_users_ids=array_unique($all_users_ids);
//        $all_users_points_cash=[];
//        //--------------- LOOP and count points and cash Equal ---------------------
//        foreach ($all_users_ids as $user_id){
//            $signups=Transaction::where('type',8)->where('BvAmount','>=',30)->whereBetween('timestamp',[$date_from,$date_to])->pluck('');
//        }
//    }
    public function sales_percent_bounce()
    {
        $date_from = '2020-08-10 12:00:00';
        $date_to = '2020-08-11 00:02:00';
        $all_order_user_ids = Transaction::where('type', 3)->where('cashAmount', '>=', 2500)->whereBetween('timestamp', [$date_from, $date_to])->pluck('fromId')->toArray();
        $all_order_user_ids = array_unique($all_order_user_ids);
//        dd($all_order_user_ids);
        $all_users_points_cash = [];
        foreach ($all_order_user_ids as $all_order_user_id) {
            $cash_amount = Transaction::where('type', 3)->where('cashAmount', '>=', 2500)->whereBetween('timestamp', [$date_from, $date_to])->where('fromId', $all_order_user_id)->first()->cashAmount;
            $all_users_points_cash[$all_order_user_id] = [1, $cash_amount];


            //TODO
            $referrer_id = User::find($all_order_user_id)->referrer_id;
            $check_referrer = Transaction::where('type', 8)->whereBetween('timestamp', [$date_from, $date_to])->where('fromId', $all_order_user_id)->where('toId', $referrer_id)->count();
            if ($check_referrer > 0) {
                if (isset($all_users_points_cash[$referrer_id])) {
                    $all_users_points_cash[$referrer_id][0] += 1;
                    $all_users_points_cash[$referrer_id][1] += $cash_amount;
                }
            }
        }
        foreach ($all_users_points_cash as $user_id => $item) {
            $user = User::find($user_id);
            $bounce = $item[1] * (($item[0] * 2) / 100);
            $percent = $item[0] * 2;
            dump($user->ref_id . ' || count: ' . $item[0] . ' || Total: ' . $item[1] . ' || Bounce: ' . ($bounce) . ' || Bounce: ' . ($percent) . ' %');
            dump('-------------------');

            //TODO Give Bounce
            $trans_check = Transaction::where('type', 7)->where('timestamp', '>', $date_to)->where('toId',  $user_id)->count();
//            if ($trans_check == 0) {
//                $new_trans = new Transaction();
//                $new_trans->transId = generateRandomString(10);
//                $new_trans->fromId = 0;
//                $new_trans->toId = $user_id;
//                $new_trans->type = 7;
//                $new_trans->cashAmount = $bounce;
//                $new_trans->BvAmount = 0;
//                $new_trans->affecting = 'SalesPercent||percent: '.$percent.'||bounce: '.$bounce;
//                $new_trans->timestamp = '2020-08-11 00:01:00';
//                $new_trans->save();
//            }
        }

    }
}