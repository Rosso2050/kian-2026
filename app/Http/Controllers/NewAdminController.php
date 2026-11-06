<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;

use App\Entities\Deposit;
use App\Entities\Follower;
use App\Entities\Govern;
use App\Entities\NetworkSummary;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Product;
use App\Entities\FollowerDist;
use App\Entities\FollowerStatus;
use App\Entities\RenewPoint;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserPerm;
use App\Entities\Week;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;


class NewAdminController extends Controller
{
    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->middleware('auth_user');
        $this->transaction = $transactionRepository;
        $this->total = 0;
    }

    public function index()
    {
        $user = Auth::user();
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        $balance_em = $this->transaction->balance(Auth::user(), 'ec');
        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $deposits_count = Transaction::where('fromId', Auth::user()->id)->where('toId', $accountant_user->id)->count();
        $deposits_cash = Transaction::where('fromId', Auth::user()->id)->where('toId', $accountant_user->id)->sum('cashAmount');
        $withdraw_count = Transaction::where('fromId', $accountant_user->id)->where('toId', Auth::user()->id)->count();
        $withdraw_cash = Transaction::where('fromId', $accountant_user->id)->where('toId', Auth::user()->id)->sum('cashAmount');
        $values = ['deposits_count' => $deposits_count, 'deposits_cash' => $deposits_cash, 'withdraw_count' => $withdraw_count, 'withdraw_cash' => $withdraw_cash, 'balance_em' => $balance_em];
        return view('frontend.new_admin.index')
            ->with('title', 'Dox Admin')
            ->with('values', $values)
            ->with('menu', $this->adminMenu());
    }

    public function deposit_index()
    {
        $user = Auth::user();
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        $deposits = Deposit::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('frontend.new_admin.deposit.index')
            ->with('deposits', $deposits)
            ->with('title', 'Deposits List')
            ->with('menu', $this->adminMenu());
    }

    public function deposit_create()
    {
        $user = Auth::user();
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        return view('frontend.new_admin.deposit.create')
            ->with('title', 'Add New Deposit')
            ->with('menu', $this->adminMenu());
    }

    public function deposit_store(Request $request)
    {
        $user = Auth::user();
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $msg = new \FlashMessages();
        $validation = Validator::make($request->all(), [
            'cashAmount' => 'required|numeric|min:100|max:1000000',
            'bank_id' => 'required|numeric',
            'trans_person' => 'required|string',

        ]);
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        try {
            ini_set('max_execution_time', 90);
            DB::transaction(function () use (
                $request, $msg, $accountant_user
            ) {
                $new_item = new Deposit();
                $new_item->user_id = Auth::user()->id;

                $new_item->cashAmount = $request->cashAmount;
                $new_item->trans_person = $request->trans_person;
                $new_item->bank_id = $request->bank_id;
                $new_item->trans_datetime = $request->trans_datetime;
                if (!is_null($request->file('attach'))) {
                    $image = $request->file('attach');
                    $name = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('deposit');
                    $image->move($destinationPath, $name);
                    $new_item->attach = $name;
                }
                $new_item->save();
                //-----------------------------------
                $deposit_new_trans = new Transaction();
                $deposit_new_trans->transId = generateRandomString(10);
                $deposit_new_trans->fromId = 0;
                $deposit_new_trans->toId = Auth::user()->id;
                $deposit_new_trans->type = 25;
                $deposit_new_trans->cashAmount = $request->cashAmount;
                $deposit_new_trans->BvAmount = 0;
                $deposit_new_trans->affecting = $new_item->id;
                $deposit_new_trans->save();
                //-----------------------------------
                $new_trans = new Transaction();
                $new_trans->transId = generateRandomString(10);
                $new_trans->fromId = Auth::user()->id;
                $new_trans->toId = $accountant_user->id;
                $new_trans->type = 1;
                $new_trans->cashAmount = $request->cashAmount;
                $new_trans->BvAmount = 0;
                $new_trans->affecting = '';
                $new_trans->save();
                //-----------------------------------
            });
        } catch (\Exception $e) {
            Log::error($e);

            $message = 'Something went wrong!';

            $msg->sticky($message, false, $msg::ERROR);

            return redirect()
                ->back()
                ->withErrors($message);
        }


        $msg->sticky('<i class="fa fa-check"></i> تم انهاء العملية بنجاح ، تم تسديد المديونية بقيمة     ' . $request->cashAmount, null, $msg::SUCCESS);
        return redirect()->back();
    }

    //=======================================================================================
    public function withdraw_index()
    {
        $user = Auth::user();
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $withdraws = Transaction::where('toId', Auth::user()->id)->where('fromId', $accountant_user->id)->orderBy('timestamp', 'desc')->get();
        return view('frontend.new_admin.withdraw.index')
            ->with('withdraws', $withdraws)
            ->with('title', 'Deposits List')
            ->with('menu', $this->adminMenu());
    }

    public function withdraw_create()
    {
        $user = Auth::user();
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        return view('frontend.new_admin.withdraw.create')
            ->with('title', 'Add New Deposit')
            ->with('menu', $this->adminMenu());
    }

    public function withdraw_store(Request $request)
    {
        $user = Auth::user();
//        return false;
        if (in_array($user->id, [26])) {
            return false;
        }
        $msg = new \FlashMessages();
        if (!$this->allowed_time()) {
            $msg->sticky('<i class="fa fa-check"></i> لا يمكن السحب حاليا ', null, $msg::ERROR);
            return redirect()->back();
        }
        if ($user->perms()->where('permID', 53)->where('value', 1)->count() == 0)
            return redirect('/');

        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $validation = Validator::make($request->all(), [
            'cashAmount' => 'required|numeric|min:100|max:1000000',
        ]);
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        try {
            ini_set('max_execution_time', 90);
            DB::transaction(function () use (
                $request, $msg, $accountant_user
            ) {
                //-----------------------------------
                $new_trans = new Transaction();
                $new_trans->transId = generateRandomString(10);
                $new_trans->fromId = $accountant_user->id;
                $new_trans->toId = Auth::user()->id;
                $new_trans->type = 1;
                $new_trans->cashAmount = $request->cashAmount;
                $new_trans->BvAmount = 0;
                $new_trans->save();
                //-----------------------------------
            });
        } catch (\Exception $e) {
            Log::error($e);
            $message = 'Something went wrong!';
            $msg->sticky($message, false, $msg::ERROR);

            return redirect()
                ->back()
                ->withErrors($message);
        }
        $msg->sticky('<i class="fa fa-check"></i> تم تحويل     ' . $request->cashAmount, null, $msg::SUCCESS);
        return redirect()->back();
    }

    //======================================================================================================
    public function admin_deposit_index()
    {
        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if (!is_null(Input::get('start_date')) && Input::get('start_date') != "" && !is_null(Input::get('end_date')) && Input::get('end_date') != "") {
            $dates = [
                Carbon::createFromTimestamp(Input::get('start_date'))->startOfDay(),
                Carbon::createFromTimestamp(Input::get('end_date'))->endOfDay()
            ];
        }

        //=======================================================================================
        $deposits = Deposit::whereBetween('created_at', $dates)->get();
        if (!is_null(Input::get('bank_id')) && Input::get('bank_id') != "") {
            $deposits = Deposit::whereBetween('created_at', $dates)->where('bank_id', Input::get('bank_id'))->get();
        }
        return view('backend.coaches_emoney.deposit.index')
            ->with('title', 'Deposits : ' . $dates[0]->format('d-m-Y ') . ' To    :' . $dates[1]->format('d-m-Y ') . ' Count >>> ' . $deposits->sum('cashAmount') . ' EGP')
            ->with('used', 0)
            ->with('dates', $dates)
            ->with('deposits', $deposits)
            ->with('menu', $this->adminMenu());
    }

    public function admin_md_payback(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'user_id' => 'required|numeric',
            'cashAmount' => 'required|numeric|min:100|max:1000000',
        ]);
        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $msg = new \FlashMessages();
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        $user = User::find($request->user_id);
        if (is_null($user)) {

        }
        try {
            ini_set('max_execution_time', 90);
            DB::transaction(function () use (
                $request, $accountant_user
            ) {
                //-----------------------------------
                $new_trans = new Transaction();
                $new_trans->transId = generateRandomString(10);
                $new_trans->fromId = 0;
                $new_trans->toId = $request->user_id;
                $new_trans->type = 25;
                $new_trans->cashAmount = $request->cashAmount;
                $new_trans->BvAmount = 0;
                $new_trans->save();
                //-----------------------------------
                $new_trans = new Transaction();
                $new_trans->transId = generateRandomString(10);
                $new_trans->fromId = $request->user_id;
                $new_trans->toId = $accountant_user->id;
                $new_trans->type = 1;
                $new_trans->cashAmount = $request->cashAmount;
                $new_trans->BvAmount = 0;
                $new_trans->affecting = '';
                $new_trans->save();
                //-----------------------------------
            });
        } catch (\Exception $e) {
            Log::error($e);
            $message = 'Something went wrong!';
            $msg->sticky($message, false, $msg::ERROR);

            return redirect()
                ->back()
                ->withErrors($message);
        }
        $msg->sticky('<i class="fa fa-check"></i>' . $user->fullname . ' تم تسديد     ' . $request->cashAmount . ' لصالح ', null, $msg::SUCCESS);
        return redirect()->back();
    }

    public function admin_withdraw_index()
    {
        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if (!is_null(Input::get('start_date')) && !is_null(Input::get('end_date')))
            $dates = [
                Carbon::createFromTimestamp(Input::get('start_date'))->startOfDay(),
                Carbon::createFromTimestamp(Input::get('end_date'))->endOfDay()
            ];
        //=======================================================================================
        $withdraws = Transaction::where('fromId', $accountant_user->id)->whereBetween('timestamp', $dates)->get();
        return view('backend.coaches_emoney.withdraw.index')
            ->with('title', 'Withdraws : ' . $dates[0]->format('d-m-Y ') . ' To    :' . $dates[1]->format('d-m-Y ') . ' Count >>> ' . $withdraws->sum('cashAmount') . ' EGP')
            ->with('used', 0)
            ->with('dates', $dates)
            ->with('withdraws', $withdraws)
            ->with('menu', $this->adminMenu());
    }

    public function admin_summary_index()
    {
        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $all_users = UserPerm::where('permID', 53)->where('value', 1)->pluck('userID')->toArray();
        $summaries = [];
        foreach ($all_users as $user_id) {
            $withdraws = Transaction::where('fromId', $accountant_user->id)->where('toId', $user_id)->sum('cashAmount');
            $deposits = Transaction::where('fromId', $user_id)->where('type', 1)->where('toId', $accountant_user->id)->sum('cashAmount');
            $summaries[] = ['user' => User::find($user_id), 'withdraws' => $withdraws, 'deposits' => $deposits];
        }

        return view('backend.coaches_emoney.summary.index')
            ->with('title', 'Summary')
            ->with('used', 0)
            ->with('summaries', $summaries)
            ->with('menu', $this->adminMenu());
    }

    public function allowed_time()
    {
        //TODO Check if ('Mon','Tue')
        $last_week_id = ((Week::orderBy('id', 'desc')->first()->id) - 1);
        $last_week = Week::find($last_week_id);
        $from_date = strtotime(date('Y-m-d H:i:s', strtotime($last_week->end_date)));
        $to_date = strtotime('+15 hours', strtotime($last_week->end_date));
        $now = strtotime(date('Y-m-d H:i:s'));
//        dd(date('Y-m-d H:i:s',$from_date),date('Y-m-d H:i:s',$to_date),date('Y-m-d H:i:s',$now),($now >= $from_date && $now <= $to_date));
        //---------------------------
        $accountant_user = User::where('ref_id', 'vigor4')->first();
        $all_users = UserPerm::where('permID', 53)->where('value', 1)->pluck('userID')->toArray();
        if ($now >= $from_date && $now <= $to_date) {
            //TODO Check All Closed
            foreach ($all_users as $user_id) {
                $withdraws = Transaction::where('fromId', $accountant_user->id)->where('toId', $user_id)->sum('cashAmount');
                $deposits = Transaction::where('fromId', $user_id)->where('toId', $accountant_user->id)->sum('cashAmount');
                if ($withdraws - $deposits > 0) {
                    return false;
                }
            }
        }
        return true;
    }

    public function network_summary()
    {
        ini_set('max_execution_time', 90);
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if (!is_null(Input::get('start_date')) && !is_null(Input::get('end_date')))
            $dates = [
                Carbon::createFromTimestamp(Input::get('start_date'))->startOfDay(),
                Carbon::createFromTimestamp(Input::get('end_date'))->endOfDay()
            ];
        //============================================================================
        $final_collection = [];
        $all_network_summaries = NetworkSummary::all();
        $all_order=OrderItem::whereIn('order_id',Transaction::where('type',3)->whereBetween('timestamp', $dates)->pluck('affecting')->toArray());

        if (count($all_network_summaries) > 0) {
            foreach ($all_network_summaries as $network_summary) {
                $other_child_ids = [];
                $all_child_ids = $network_summary->User->primaryNode->descendantsAndSelf()->groupBy('uid')->pluck('uid')->toArray();
                //TODO GET Other As Not Child Of Current
                $other_summaries = NetworkSummary::whereNotIn('user_id', [$all_child_ids])->get();
                foreach ($other_summaries as $other_summary) {
                    $other_child_ids = array_merge($other_child_ids, $other_summary->User->primaryNode->descendantsAndSelf()->groupBy('uid')->pluck('uid')->toArray());
                }
//                $all_child_sales = DB::table('transactions')
//                    ->select(DB::raw('COUNT(*) AS count'), DB::raw('SUM(cashAmount) AS totalCash'), DB::raw('fromId AS fromId'))
//                    ->where('type', 3)
//                    ->whereIn('fromId', $all_child_ids)
//                    ->whereBetween('timestamp', $dates)
//                    ->get();

                $all_child_sales = DB::table('transactions')
                    ->where('type', 3)
                    ->whereIn('fromId', $all_child_ids)
                    ->whereBetween('timestamp', $dates)
                    ->get();
                $order_items=OrderItem::select(DB::raw('COUNT(*) as count'),DB::raw('product_id as product_id'))
                    ->whereIn('order_id',$all_child_sales->pluck('affecting'))
                    ->groupBy(['product_id'])
                    ->get();
                $packages_counts='';
                foreach ($order_items as $order_item){

                    $packages_counts.=Product::find($order_item['product_id'])->product_name.'['.$order_item['count'].'] <br>';
                }

                $all_child_pros = FollowerDist::
                whereIn('owner_id', $all_child_ids)
                    ->whereBetween('created_at', $dates)
                    ->count();
                $all_child_PC_IN = Transaction::where('type', 11)->whereIn('toId', $all_child_ids)->sum('cashAmount');
                $all_child_PC_OUT = Transaction::whereIn('type', [12, 20])->whereIn('fromId', $all_child_ids)->sum('cashAmount');
                $final_collection[] = ['id' => $network_summary->id,'packages_counts'=>$packages_counts, 'child_ids' => NetworkSummary::where('parent_id', $network_summary->id)->get(), 'ref_id' => $network_summary->User->ref_id, 'Name' => $network_summary->User->fullname, 'sales_cash' => $all_child_sales->sum('cashAmount'), 'sales_count' => $all_child_sales->count(), 'data' => $all_child_pros, 'pc' => ($all_child_PC_IN - $all_child_PC_OUT)];
            }
        }

        foreach ($final_collection as $arr) {
            $data = 0;
            $sales_count = 0;
            $sales_cash = 0;
            $pc = 0;
            if (count($arr['child_ids']) > 0) {
                foreach ($arr['child_ids'] as $child_id) {
                    $index = array_search($child_id->id, array_column($final_collection, 'id'));
                    $data += intval($final_collection[$index]['data']);
                    $pc += intval($final_collection[$index]['pc']);
                    $sales_count += intval($final_collection[$index]['sales_count']);
                    $sales_cash += intval($final_collection[$index]['sales_cash']);
                }
            }
            $cur_index = array_search($arr['id'], array_column($final_collection, 'id'));
            $final_collection[$cur_index]['data'] = (intval($arr['data']) - $data);
            $final_collection[$cur_index]['pc'] = (intval($arr['pc']) - $pc);
            $final_collection[$cur_index]['sales_count'] = (intval($arr['sales_count']) - $sales_count);
            $final_collection[$cur_index]['sales_cash'] = (intval($arr['sales_cash']) - $sales_cash);
        }

        return view('backend.network_summary.index')
            ->with('title', 'Teams Summary : ' . $dates[0]->format('d-m-Y ') . ' To    :' . $dates[1]->format('d-m-Y '))
            ->with('dates', $dates)
            ->with('final_collection', $final_collection)
            ->with('menu', $this->adminMenu());
    }

    public function magic_bounce()
    {
        $week = Week::thisWeek();

//dump(Carbon::parse($week->start_date)->toDate());
        $all_week_users = DB::table('transactions')
            ->select('transactions.toId', DB::raw('count(toId) as count'), DB::raw('sum(cashAmount) as total'))
            ->where('transactions.timestamp', '>', Carbon::parse($week->start_date)->toDate())
            ->where('transactions.type', 8)
            ->where('transactions.cashAmount', '>=', 300)
            ->orderBy('timestamp', 'asc')
            ->GroupBy('toId')
            ->get()
            ->where('count', '>=', 4);

        $target_sales_count = 4;
        $week_has_4 = $all_week_users->where('count', '>=', $target_sales_count);
        $final_week_4_user_ids = [];
        if (count($week_has_4) > 0) {
            foreach ($week_has_4 as $week_has_4_item) {
                $user = User::find($week_has_4_item->toId);
                $week_DC = Transaction::where('toId', $week_has_4_item->toId)->where('type', 8)->where('timestamp', '>=', Carbon::parse($week->start_date)->toDate())->where('cashAmount', '>=', 300)->get();
                if (count($week_DC) > 0) {
                    $right_dc = 0;
                    foreach ($week_DC as $trans) {
                        $from_user = User::find($trans->fromId);
                        if ($from_user->fullname != $user->fullname && $from_user->mobile != $user->mobile && $from_user->email != $user->email && $from_user->national_id != $user->national_id) {
                            $right_dc++;
                        }
                    }
                    if ($right_dc >= $target_sales_count) {
                        $final_week_4_user_ids[] = $week_has_4_item->toId;
                    }
                }
            }
        }
        $week_4_users_with_total_sales = [];
        if (count($final_week_4_user_ids) > 0) {
            foreach ($final_week_4_user_ids as $user_id) {
                $week_DC = Transaction::where('toId', $user_id)->where('type', 8)->where('timestamp', '>=', Carbon::parse($week->start_date)->toDate())->where('cashAmount', '>=', 300)->get();
                $total_orders = 0;
                if ($week_DC->count() > 0) {
                    foreach ($week_DC as $item) {
                        $total_orders += Transaction::where('type', 3)->where('fromId', $item->fromId)->orderBy('timestamp', 'desc')->first()->cashAmount;
                    }
                }
                $week_4_users_with_total_sales[] = [$user_id => ($total_orders * 0.2)];
            }
        }
        dump('Week 4 Users', $week_4_users_with_total_sales);
        ////////////////////////////////////////////////////////////////////////////////////
//        dump(Carbon::parse($week->start_date)->addDay(6)->toDate());
        $monday_users = DB::table('transactions')
            ->select('transactions.toId', DB::raw('count(toId) as count'), DB::raw('sum(cashAmount) as total'))
            ->where('transactions.timestamp', '>', Carbon::parse($week->start_date)->addDay(6)->addHour(2)->toDate())
            ->where('transactions.type', 8)
            ->where('transactions.cashAmount', '>=', 300)
            ->orderBy('timestamp', 'asc')
            ->GroupBy('toId')
            ->get()
            ->where('count', '>=', 2);
        $monday_user_ids = [];
        $monday_user_ids_with_bounce = [];
        $target_sales_monday = 2;
        if (count($monday_users) > 0) {
            foreach ($monday_users as $monday_item) {
                $user = User::find($monday_item->toId);
                $week_DC = Transaction::where('toId', $monday_item->toId)->where('type', 8)->where('timestamp', '>=', Carbon::parse($week->start_date)->addDay(6)->addHour(2)->toDate())->where('cashAmount', '>=', 300)->get();
                if (count($week_DC) > 0) {
                    $right_dc = 0;
                    foreach ($week_DC as $trans) {
                        $from_user = User::find($trans->fromId);
                        if ($from_user->fullname != $user->fullname && $from_user->mobile != $user->mobile && $from_user->email != $user->email && $from_user->national_id != $user->national_id) {
                            $right_dc++;
                        }
                    }
                    if ($right_dc >= $target_sales_monday) {
                        $monday_user_ids[] = $monday_item->toId;
                    }
                }
            }
            if (count($monday_user_ids) > 0) {
                foreach ($monday_user_ids as $monday_user_id) {
                    $bounce = Transaction::
                        where('toId', $monday_user_id)
                            ->where('timestamp', '>=', Carbon::parse($week->start_date)->addDay(6)->addHour(2)->toDate())
                            ->where('type', 8)
                            ->where('cashAmount', '>=', 300)
                            ->sum('cashAmount') * 0.5;
                    $monday_user_ids_with_bounce[] = [$monday_user_id => $bounce];
                }
            }
        }
        if (!is_null(Input::get('give_bounce'))) {
            dump('ExE*****************');
            if (count($monday_user_ids_with_bounce) > 0) {
                foreach ($monday_user_ids_with_bounce as $item) {
                    $new_trans = new Transaction();
                    $new_trans->transId = 'BounceMonday_' . key($item);
                    $new_trans->fromId = 0;
                    $new_trans->toId = key($item);
                    $new_trans->type = 7;
                    $new_trans->cashAmount = $item[key($item)];
                    $new_trans->BvAmount = 0.0;
                    $new_trans->hide = 0;
                    $new_trans->save();
                }
            }
        }
        dump('Monday Users', $monday_user_ids_with_bounce);
    }

    public function building_renew()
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

    public function extra_cash_back_percent()
    {
        $last_week = Week::latest('id')->skip(1)->take(1)->first();
        $orders = Order::whereHas('products')->whereBetween('timestamp', [Carbon::parse($last_week->start_date), Carbon::parse($last_week->end_date)])->get();
        $total = 0;
        foreach ($orders as $order) {
            if ($order->paymentMethod == 'E-money') {
                $prod = $order->products->first();
                if ($prod->product_cat == 6 && $prod->product_price >= 3500) {
                    dump($order->user->ref_id, ($prod->product_price * 0.1));
                    $total += ($prod->product_price * 0.1);
                    if (isset($_GET['give'])) {
                        if (Transaction::where('toId', $order->user->id)->where('affecting', 'Aug_percent_CashBack')->count() == 0) {
                            $this->giveTrans($order->user->id, ($prod->product_price * 0.1), 7, 'Aug_percent_CashBack');
                            dump('done');
                        } else {
                            dump('given');
                        }
                    }
                }
            }
        }
        dd($total);
    }

    public function extra_cash_back()
    {
        $last_week = Week::latest('id')->skip(1)->take(1)->first();

        ##Stage ONE =======================================
        $start = Carbon::parse($last_week->start_date);
        $end = Carbon::parse($last_week->start_date)->addHours(120);
        $affecting = 'CashBackBounceJuly_week3_1';
        $roles = ['-30.0' => 200, '-90.0' => 500, '-120.0' => 700, '-180.0' => 900, '-210.0' => 1000];
        ##Stage TWO =======================================
//        $start=Carbon::parse($last_week->start_date)->addHours(120);
//        $end=Carbon::parse($last_week->end_date)->addHours(0);
//        $affecting='CashBackBounceJuly_week3_2';
//        $roles = ['-30.0' => 100, '-90.0' => 300, '-120.0' => 200, '-180.0' => 0, '-210.0' => 500];

        ##Stage THREE =======================================
//        $start = Carbon::parse($last_week->start_date)->addHours(144);
//        $end = Carbon::parse($last_week->end_date);
//        $affecting = 'CashBackBounceJuly_3';
//        $roles = ['-30.0' => 150, '-90.0' => 200, '-120.0' => 200, '-180.0' => 300, '-210.0' => 500];


### AREA To Get NON BPP2 Users ############################
        $exepetion_users = Order::whereHas('items', function ($q) {
            $q->whereIn('product_id', [9517, 9518, 9519, 9520]);
        })->pluck('user_id')->toArray();
        $non180_users_has_orders = Transaction::
        where('type', 3)
            ->where('bvAmount', '<', -29)
            ->where('BvAmount', '<>', -180)
            ->whereBetween('timestamp', [$start, $end])
            ->groupBy('fromId')
            ->pluck('fromId')->toArray();
        $non180_has_recent_orders = Transaction::where('type', 3)
            ->where('bvAmount', '<', 0)
            ->where('timestamp', '<', $start)
            ->whereIn('fromId', $non180_users_has_orders)
            ->groupBy('fromId')
            ->pluck('fromId')->toArray();
        $non180_final_ids = array_diff($non180_users_has_orders, $non180_has_recent_orders);
### AREA To Get NON BPP2 Users ############################
        $y180_users_has_orders = Transaction::
        where('type', 3)
            ->where('BvAmount', -180)
            ->whereBetween('timestamp', [$start, $end])
            ->groupBy('fromId')
            ->pluck('fromId')->toArray();
        $y180_has_recent_orders = Transaction::where('type', 3)
            ->where('bvAmount', '<', 0)
            ->where('timestamp', '<', $start)
            ->whereIn('fromId', $y180_users_has_orders)
            ->groupBy('fromId')
            ->pluck('fromId')->toArray();
//        $y180_final_ids = array_diff($y180_users_has_orders, $y180_has_recent_orders);

        ##===============================================================
        ##===============================================================
//        dd($y180_final_ids);
        $all_ids = array_unique(array_merge($non180_final_ids, $y180_users_has_orders));
//        dd($all_ids);
        $all_Trans = Transaction::where('type', 3)
            ->where('bvAmount', '<', -29)
            ->whereIn('fromId', $all_ids)
            ->groupBy('fromId')
            ->get();
        $bounce = 0;
        if (count($all_Trans) > 0) {
            foreach ($all_Trans as $trans) {
                if (isset($roles[$trans['BvAmount']]) && !in_array($trans->fromUser->id, $exepetion_users)) {
                    $given_before = Transaction::where('affecting', $affecting)->where('toId', $trans->fromUser->id)->count();
                    $amount = $roles[$trans['BvAmount']];
                    if ($amount == 800) {
                        if (!in_array($trans->fromUser->id, $y180_has_recent_orders)) {
                            $amount += 300;
                        }
                    }
                    $bounce += $amount;
                    dump($trans->fromUser->ref_id);
                    dump($amount);
                    dump($given_before > 0 ? 'Given Before' : 'Not given');
                    if (isset($_GET['give_comm']) && $given_before == 0) {
                        $this->giveTrans($trans->fromUser->id, $amount, 7, $affecting);
                    }
                }
            }
        }


        dump('Total IS ==> ' . $bounce);
        dump('Fulfill IS ==> ' . Transaction::where('affecting', $affecting)->where('timestamp', '>', $last_week->end_date)->sum('CashAmount'));
    }

    public function giveTrans($toId, $cashAmount, $type, $affecting)
    {
        $deposit_new_trans = new Transaction();
        $deposit_new_trans->transId = generateRandomString(10);
        $deposit_new_trans->fromId = 0;
        $deposit_new_trans->toId = $toId;
        $deposit_new_trans->type = $type;
        $deposit_new_trans->cashAmount = $cashAmount;
        $deposit_new_trans->BvAmount = 0;
        $deposit_new_trans->affecting = $affecting;
        $deposit_new_trans->save();
        commission_taxes($cashAmount, $toId);
        return true;
    }

    public function phpinfo()
    {
        return view('backend.phpinfo')
            ->with('menu', $this->adminMenu());
    }




    //====================================================================================
    //====================================================================================
    //====================================================================================
    public function get_users_checks_highest($first_time, $release)
    {
        $week_start = \App\Entities\Week::latest('id')
            ->first()
            ->start_date
            ->toDateTimeString();
        $thisWeekUsers = Transaction::
        where('type', 5)
            ->where('cashAmount', '>', 0)
            ->where('timestamp', '>=', $week_start)
            ->groupBy('toId')
            ->pluck('toId')
            ->toArray();
        foreach ($thisWeekUsers as $thisWeekUser) {
            $this->exec_stations($thisWeekUser, $first_time, $release);
        }
    }

    public function exec_stations($user_id, $first_time, $release)
    {
        $highest_total_amount = 49800;
        if ($highest_total_amount > 2100) {
            for ($i = 2100; $i <= $highest_total_amount; $i += 300) {
                $stations[] = $i;
            }
        }

        $week_start = \App\Entities\Week::latest('id')
            ->first()
            ->start_date
            ->toDateTimeString();
        $user = \App\Entities\User::find($user_id);
        dump($user->ref_id);
        //TODO loop users to operate On them

        $check_this_week = $this->getCommission($user->id, $week_start, date("Y-m-d", strtotime("$week_start +7 day")));

        if ($check_this_week <= 0) {
            dump('He Does not have checks ');
            dump('========================');
            return;
        } else {
            dump('Checks This Week : ' . $check_this_week);
        }


        if ($this->gotStationBounce($user->id, $week_start)) {
            dump('Got This Week Bounce Before  ');
            dump('========================');
            return;
        }
        $user_sales=$this->calc_sales($user->directSales());
        $comm=(($user_sales * $first_time) / 100);
        if ($this->is_first_commission($user->id, $week_start)) {
            //--------Get 50% Station Bounce

            if (in_array($check_this_week, $stations)) {


                $this->total += $comm;
                $first_comm_users[] = $user;
                if ($release == 'true') {
                    $trans = new Transaction();
                    $trans->transId = generateRandomString(10);
                    $trans->type = 7;
                    $trans->fromId = 25;
                    $trans->toId = $user->id;
                    $trans->cashAmount = $comm;
                    $trans->affecting = 'Station ' . $first_time;
                    $trans->save();
                    commission_taxes($comm,$user->id);
                }
                dump('Got ' . $first_time .'['.$comm.']' . ' % ');
                dump('========================');
            } else {
                dump('It is First Time But not Station');
                dump('========================');
            }
        } else {
            //TODO Check If this higher Commission
            $all_checks = [];
            $twice = 0;
            if (!in_array($check_this_week, $stations)) {
                dump('Not In Station');
                dump('========================');
                return;
            }

            foreach (Week::where('start_date', '>', $user->timestamp)->get() as $week) {
                if (($this->getCommission($user->id, $week->start_date, $week->end_date)) >= $check_this_week) {
                    $twice++;
                }
            }
            if ($twice == 1) {
                $first_comm_users[] = $user;
                $this->total += $comm;
                if ($release == 'true') {
                    $trans = new Transaction();
                    $trans->transId = generateRandomString(10);
                    $trans->type = 7;
                    $trans->fromId = 25;
                    $trans->toId = $user->id;
                    $trans->cashAmount = $comm;
                    $trans->affecting = 'Station ' . $first_time;
                    $trans->save();
                    commission_taxes($comm,$user->id);
                }
                dump('got Bounce ' . $comm . ' %');
                dump('========================');
            } else {
                dump('Got this station more than once');
                dump('========================');
            }
        }
        dump($this->total);
    }

    function calc_sales($directSales)
    {
        $total = 0;
        if ($directSales->count() > 0) {
            foreach ($directSales as $directSale) {
                $total += $directSale->products->where('product_cat', 6)->sum('product_price');
            }
            return $total;
        }
        return 0;
    }

    function is_first_commission($uid, $week_start)
    {
        $check = Transaction::
        where('type', 5)
            ->where('cashAmount', '>', 0)
            ->where('timestamp', '<', $week_start)
            ->where('toId', $uid)
            ->count();
        if ($check > 0) {
            return false;
        }
        return true;
    }

    function getCommission($uid, $week_start, $week_end)
    {
        $check = Transaction::
        where('timestamp', '>=', $week_start)
            ->where('timestamp', '<', $week_end)
            ->where('toId', $uid)
            ->where('type', 5)
            ->sum('cashAmount');
        return $check;
    }

    function gotStationBounce($uid, $week_start)
    {
        $check = Transaction::
        where('timestamp', '>', $week_start)
            ->where('toId', $uid)
            ->where('type', 7)->count();
        return $check;
    }


}