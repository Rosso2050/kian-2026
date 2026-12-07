<?php

namespace App\Http\Controllers;

use App\Entities\Category;
use App\Entities\OrderItem;
use App\Entities\UserCourse;
use App\Entities\UserNode;
use \App\Entities\Week;
use App\Entities\Deposit;
use App\Entities\FreqQuestion;
use App\Entities\Order;
use App\Entities\Product;
use App\Entities\ProductAttribute;
use App\Entities\ProductVariation;
use App\Entities\Question;
use App\Entities\Rank;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserCoupon;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    protected $user;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->middleware('auth');
        $this->transaction = $transactionRepository;
    }


    public function messages()
    {
        $user = Auth::user();
        $messages = $user->messages;
        return view('site.contact.messages', compact('messages'));
        return back();
    }

    public function banK_buy_pc(Request $request)
    {
        $this->validate($request, [
            'PinCode' => 'required|min:6|max:6',
            'cashAmount' => 'required|numeric|min:1|max:5000',
        ]);
        $user = Auth::user();
        #check ec balance
        $ec_balance = $user->balance('ec');

        if ($ec_balance < $request->cashAmount && $user->id != ADMINUID) {
            return back()->withErrors(['lang.Not enough credit for operation']);
        }

        addTransaction($user->id, 0, $request->cashAmount, 0, 1, null, 'buy_pc');
        addTransaction(0, $user->id, $request->cashAmount, 0, 11, 0, 'buy_pc');
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function coupons_activate($id)
    {
        $usercoupon = UserCoupon::find($id);

//        $user=$usercoupon->user;
//        $pc_balance=$user->balance('pc');
//        if($pc_balance>0){
//            return back()->withErrors([__('lang.your PC balance must be Consumed First before use Coupons')]);
//        }
        if ($usercoupon->status == 0 && $usercoupon->user_id) {
            UserCoupon::where('status',1)->where('user_id',$usercoupon->user_id)->update(['status'=>0]);
            $usercoupon->update(['status' => 1]);
        } else {
            return back()->withErrors([__('lang.error')]);
        }
        \Session::flash('flash_message', __('lang.coupon has been activated and ready to make your order'));
        return back();
    }

    public function coupons()
    {
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $pc = pc_balance_from_packages();
        $data = $user->coupons->where('status', 1);

        return view('site.coupons.index', compact('data', 'pc'));
    }

    public function deposits()
    {
        $user = Auth::user();
        $data = $user->deposits;

        return view('site.deposit.index', compact('user', 'data'));
    }

    public function deposits_store(Request $request)
    {
        $this->validate($request, [
            'bank_id' => 'required|exists:banks,id',
            'cashAmount' => 'required|numeric|min:100|max:100000',
            'trans_person' => 'required|string',
            'trans_datetime' => 'required|date',
            'attach' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:4999',
        ]);
        $specail = "#[\\~\\<\\>\\<\\/\\~\\`\\!\\#\\$\\%\\^\\&\\*\\{\\}\\[\\]\\|\\:\\;\\/\\\\\\\\]+#";

        if (preg_match($specail, $request->trans_person)) {
            return back()->withErrors([__('lang.no symbols allowed')]);
        }
        $user = Auth::user();
        $new_item = new Deposit();
        $new_item->user_id = $user->id;
        $new_item->cashAmount = $request->cashAmount;
        $new_item->trans_person = $request->trans_person;
        $new_item->bank_id = $request->bank_id;
        $new_item->trans_datetime = $request->trans_datetime;
        $new_item->attach = $request->attach;
        if (!is_null($request->file('attach'))) {
            $image = $request->file('attach');
            if (!in_array(strtolower($image->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp'])) {
                return back()->withErrors(['JPG - JPEG - PNG  تأكد من رفع ملف صالح']);
            }
        }
        if ($request->has('attach')) {
            $image = $request->file('attach');
            $name = uniqid() . time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/deposits');
            $image->move($destinationPath, $name);
            $new_item->attach = $name;
        }
        $new_item->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved_deposit_will_be_reviewed_soon_to_get_balance'));
        return back();

    }

    public function withdraws()
    {
        $user = Auth::user();
        $data = $user->withdrawals;
        $balance_em = $this->transaction->balance($user, 'ec');
        return view('site.withdraw.index', compact('user', 'data','balance_em'));
    }

    public function withdraws_store(Request $request)
    {
        $this->validate($request, [
            'cashAmount' => 'required|numeric|min:100|max:100000',
            'paymentway' => 'required|string|in:bank,vodafone cash,etisalat cash,orange cash,we cash',
            'payment_number' => 'required|string|min:5|max:50',
        ]);

        $user = Auth::user();
        $balance_em = $this->transaction->balance($user, 'ec');
        if($balance_em<$request->cashAmount){
            return  back()->withErrors(['الرصيد لا يسمح Balance Not Enough']);
        }
        $withdraw = new \App\Entities\Withdrawal();
        $withdraw->user_id = $user->id;
        $withdraw->cashAmount = $request->cashAmount;
        $withdraw->paymentway = $request->paymentway;
        $withdraw->payment_number = $request->payment_number;
        $withdraw->status = 0; // pending
        $withdraw->save();

        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function orders()
    {
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $data = Order::where('user_id', $user->id)->with(['items', 'cards'])->get();

        return view('site.orders.index', compact('user', 'data'));
    }

    public function orders_show($id)
    {
        $order = Order::findorfail($id);
        $orderItems = $order->items;
        return view('site.orders.show', compact('order', 'orderItems'));
    }


    public function medical_cards()
    {
        $user = Auth::user();
        $data = $user->medical_cards;

        return view('site.medical_cards.index', compact('data'));
    }

    public function user_courses()
    {
        $user = Auth::user();
        $data = UserCourse::where('user_id', $user->id)->with(['group', 'course', 'order'])->get();
        $recorded = \App\Entities\UserRecordedCourse::where('user_id',$user->id)->with(['recordedCourse'])->get();
        return view('site.user_courses.index', compact('data','recorded'));
    }

    public function my_courses_show($id)
    {
        $user = Auth::user();
        $recorded = \App\Entities\UserRecordedCourse::where('user_id',$user->id)
            ->where('recorded_course_id', $id)
            ->with(['recordedCourse.videos', 'recordedCourse.images'])
            ->firstOrFail();
        return view('site.user_courses.show', compact('recorded'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('site.profile', compact('user'));
    }

    public function profile_update(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'address' => 'required|min:10|max:150',
        ]);
        $user = Auth::user();
        $valid = ['jpg', 'jpeg', 'png', 'gif'];

        if ($request->has('photo')) {
            if ($request->has('photo')) {
                $image = $request->file('photo');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_photo = (public_path() . '/users/' . $user->photo);
                    if (file_exists($file_photo)) {
                        \File::delete($file_photo);
                    }
                    $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_photo);
                    $user->photo = $name_photo;
                    $user->save();
                }
            }
        }

        $user->country_id = $request->country_id;
        $user->city_id = $request->city_id;
        $user->email = $request->email;

        $user->address = $request->address;
        if (!is_null($request->password)) {
            if ($request->password == $request->password_confirmation && strlen($request->password) >= 6) {
                $user->password = bcrypt($request->password);
            }
        }


        $user->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function bank()
    {

        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0 && $user->type != 3) {
            return back();
        }
        $balance_em = $this->transaction->balance($user, 'ec');

        $balance_bv = $this->transaction->balance($user, 'bv');
        $balance_pc = purchaseCalc($user, true);
        $balance_pc_transactions = purchaseCalc($user, false);
        $holding_balance = Transaction::where('fromId', $user->id)
            ->where('toId', -3)
            ->where('type', 1)
            ->sum('cashAmount');
        $commissions = collect();

        $commissions->cash = $user
            ->checks()
            ->where('cashAmount', '>', 0)
            ->addSelect(['affecting', 'timestamp'])
            ->addSelect(DB::raw('COUNT(1) as check_count'))
            ->addSelect(DB::raw('SUM(cashAmount) as total_value'))
            ->addSelect(DB::raw('DATE(timestamp) as date'))
            ->groupBy(['timestamp', 'affecting'])
            ->orderBy('timestamp', 'desc')
            ->get();

        $data = Transaction::query()
            ->where('type', '!=', 5)
            ->where(function ($q) use ($user) {
                $q->where('fromId', $user->id)
                    ->orWhere('toId', $user->id);
            })
            ->leftJoin('weeks', function ($join) {
                $join->on('transactions.timestamp', '>=', 'weeks.start_date')
                    ->on('transactions.timestamp', '<=', 'weeks.end_date');
            })
            ->with(['fromUser', 'to'])
            ->select('transactions.*', 'weeks.name as week_name')
            ->orderBy('transactions.timestamp', 'desc')
            ->get();

        return view('site.bank.index', compact('commissions','user', 'data', 'balance_em', 'balance_bv', 'balance_pc', 'balance_pc_transactions', 'holding_balance'));
    }

    public function bank_holding_balance(Request $request)
    {
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0 && $user->type != 3) {
            return back();
        }

        $baseQuery = Transaction::query()
            ->where('fromId', $user->id)
            ->where('toId', -3)
            ->where('type', 1);

        $total_holding_balance = (float) (clone $baseQuery)->sum('cashAmount');
        $transactions_count = (int) (clone $baseQuery)->count();
        $next_release_date = (clone $baseQuery)->orderBy('affecting', 'asc')->value('affecting');

        $transactions = $baseQuery
            ->orderBy('affecting', 'asc')
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('site.bank.holding_balance', compact(
            'user',
            'transactions',
            'total_holding_balance',
            'transactions_count',
            'next_release_date'
        ));
    }
    public function bank_annual_renew(Request $request)
    {
        $user = Auth::user();
        $creation_date = Carbon::parse($user->created_at);
        $now = Carbon::now();
        $annual_pays = Transaction::where('fromId', $user->id)->where('affecting', 'annual_renew')->count();
        $diff = intval($now->diffInDays($creation_date) / 365);
        if ($annual_pays >= $diff) {
            \Session::flash('flash_message', __('lang.data_has_been_saved'));
            return back();
        }

        $annual_renew_fees = calc_annual_renew($user);
        if ($annual_renew_fees <= 0 || $user->nodes()->active()->count() === 0) {
            return back()->withErrors([__('lang.error')]);
        }

        $balance = $user->balance('ec');
        if ($balance < $annual_renew_fees && $user->id != ADMINUID) {
            return back()->withErrors([__('lang.balance not enough to transfer')]);
        }

        pay_annual_renew($user);
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }
    protected function transferRequiresOtp($user, $amount)
    {
        return (int) $user->type !== 3 && (float) $amount > 100;
    }

    public function bank_transfer_otp_send(Request $request)
    {
        $this->validate($request, [
            'amount' => 'required|numeric|min:1|max:100000',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;

        if (!$this->transferRequiresOtp($user, $amount)) {
            return response()->json([
                'status' => 0,
                'result' => __('lang.transfer_ec_otp_not_required'),
            ]);
        }

        if (empty($user->mobile)) {
            return response()->json([
                'status' => 0,
                'result' => __('lang.transfer_ec_otp_mobile_missing'),
            ]);
        }

        $cacheKey = 'ec_transfer_otp_' . $user->id;
        $existing = Cache::get($cacheKey);
        if (!empty($existing['sent_at'])) {
            $sentAt = Carbon::parse($existing['sent_at']);
            if ($sentAt->gt(Carbon::now()->subMinutes(10))) {
                $minutesLeft = max(1, (int) ceil(10 - $sentAt->diffInSeconds(Carbon::now()) / 60));
                return response()->json([
                    'status' => 0,
                    'result' => __('lang.transfer_ec_otp_wait_10_min', ['minutes' => $minutesLeft]),
                ]);
            }
        }

        $code = (string) random_int(10000, 99999);
        Cache::put($cacheKey, [
            'code' => $code,
            'sent_at' => Carbon::now()->toDateTimeString(),
        ], Carbon::now()->addMinutes(10));

        send_sms(1, [$user->mobile], 'OTP IS ' . $code);

        return response()->json([
            'status' => 1,
            'result' => __('lang.transfer_ec_otp_sent'),
        ]);
    }

    public function bank_transfer(Request $request)
    {

        $this->validate($request, [
            'amount' => 'required|numeric|min:1|max:100000',
            'to_id' => 'required|exists:users,id',
            'PinCode' => 'required|min:6',
            'otp_code' => 'nullable|string|max:10',
        ]);
        $user = Auth::user();
        $pin = $request->PinCode;
        
        // if($user->ref_id && in_array($user->ref_id,['kn0433','kn0996 '])){
        //     return back()->withErrors([__('lang.not_allowed_to_transfer')]);
        // }
        $transferEligibility = $user->checkMoneyTransferEligibility();
        if (!$transferEligibility['allowed']) {
            return back()->withErrors([$transferEligibility['reason'] ?: __('lang.not_allowed_to_transfer')]);
        }
        if ($user->id == $request->to_id) {
            return back()->withErrors([__('lang.not_allowed_to_transfer_to_yourself')]);
        }
        $to_user = User::find($request->to_id);
        $balance_em = $this->transaction->balance($user, 'ec');
        if ($balance_em < $request->amount && $user->id != ADMINUID) {
            return back()->withErrors([__('lang.balance not enough to transfer')]);
        }
        // Check Pin
        if (!password_verify($pin, $user->pin)) {
            return redirect()
                ->back()
                ->withErrors(__('lang.Wrong Pin, please try again.'));
        }

        $needsOtp = $this->transferRequiresOtp($user, $request->amount);
        if ($needsOtp) {
            if (empty($request->otp_code)) {
                return back()->withErrors([__('lang.transfer_ec_otp_required')])->withInput();
            }
            $cacheKey = 'ec_transfer_otp_' . $user->id;
            $cached = Cache::get($cacheKey);
            if (empty($cached['code']) || (string) $cached['code'] !== (string) $request->otp_code) {
                return back()->withErrors([__('lang.transfer_ec_otp_invalid')])->withInput();
            }
        }

        $transId = generateRandomString(10);
        Transaction::create([
            'transId' => $transId,
            'fromId' => $user->id,
            'toId' => $to_user->id,
            'type' => 1,
            'cashAmount' => $request->amount,
            'BvAmount' => 0.0,
            'hide' => 0,
            'affecting' => null
        ]);

        if ($needsOtp) {
            Cache::forget('ec_transfer_otp_' . $user->id);
        }

        if($request->amount >= 20000){
            send_notification(
                'تم ارسال مبلغ '.
                $request->amount.
                ' جنيه '.
                ' الى المستخدم '.
                $to_user->fullname .  ' '.$to_user->ref_id
                ,$user);
            send_notification(
                'تم استلام مبلغ '.
                $request->amount.
                ' جنيه '.
                ' من  المستخدم '.
                $user->fullname .  ' '.$user->ref_id
                ,$to_user);
        }
        //TODO Check annual Renew for ToUser
        check_balance_for_annual_renew($to_user);
        \Session::flash('flash_message', __('lang.transaction has been success') . ' ' . $request->amount . ' -> ' . $to_user->fullname . ' ' . $to_user->ref_id);
        return back();
    }

    public function rank_condition_translate($cond)
    {
        $arr = ['progress' => $cond['progress_type'],
            'condition' => null];
        switch ($cond['progress_type']) {
            case 'counter':
                {
                    $arr['progress'] = '0/' . $cond['condition'];
                    $arr['condition'] = null;
                    break;
                }
            case 'switch':
                {
                    $arr['progress'] = null;
                    $arr['condition'] = null;
                    break;
                }
            case 'value_counter':
                {
                    $arr['progress'] = Rank::find($cond['key'])->name;
                    $arr['condition'] = null;
                    break;
                }
        }
        return $arr;
    }

    public function ranks()
    {

        $c_user = Auth::user();
//        if ($c_user->orders->count() < 1 && $c_user->primaryNode->active == 0) {
//            return back();
//        }
        $ranks = Rank::all();
        $rankConditions = collect();
        foreach ($ranks as $item) {
            $temp_arr = array();
            if (!is_null($item->conditions)) {
                foreach ($item->conditions as $name => $cond) {
                    $arr = $this->rank_condition_translate($cond);
                    array_push($temp_arr, [
                        'message' => '<strong>' . Str::camel($name) . '</strong>',
                        'progress' => $arr['progress'],
                        'condition' => $arr['condition'],
                        'is_completed' => false
                    ]);
                }
            } else {
                array_push($temp_arr, [
                    'message' => '<strong>Joined</strong>',
                    'progress' => null,
                    'condition' => null,
                    'is_completed' => false
                ]);
            }
            $rankConditions->put($item->id, $temp_arr);
        }


//        $rankConditions = collect([
//            1 => [
//                [
//                    'message' => '<strong>Joined</strong>',
//                    'progress' => null,
//                    'condition' => null,
//                    'is_completed' => false
//                ]
//            ],
//            2 => [
//                [
//                    'message' => '<strong>Activate 001</strong>',
//                    'progress' => null,
//                    'condition' => null,
//                    'is_completed' => false
//                ]
//            ],
//            3 => [
//                [
//                    'message' => '<strong>Qualified</strong>',
//                    'progress' => null,
//                    'condition' => null,
//                    'is_completed' => false
//                ], [
//                    'message' => '<strong>Triple</strong>',
//                    'progress' => null,
//                    'condition' => null,
//                    'is_completed' => false
//                ],
//                [
//                    'message' => '<strong>Activated</strong>',
//                    'progress' => null,
//                    'condition' => null,
//                    'is_completed' => false
//                ],
//                [
//                    'message' => '<strong>4 Qualified</strong> Directs',
//                    'progress' => '0\4',
//                    'condition' => null,
//                    'is_completed' => false
//                ]
//            ],
//            4 => [
//                [
//                    'message' => '<strong>10 Qualified</strong> Directs',
//                    'progress' => '0\10',
//                    'condition' => null,
//                    'is_completed' => false
//                ]
//            ],
//            5 => [
//                [
//                    'message' => '<strong>20 Qualified</strong> Directs',
//                    'progress' => '0\20',
//                    'condition' => null,
//                    'is_completed' => false
//                ],
//            ],
//            6 => [
//                [
//                    'message' => '<strong>35 Qualified</strong> Directs',
//                    'progress' => '0\35',
//                    'condition' => null,
//                    'is_completed' => false
//                ],
//            ],
//            7 => [
//                [
//                    'message' => '<strong>50 Qualified</strong> Directs',
//                    'progress' => '0\50',
//                    'condition' => null,
//                    'is_completed' => false
//                ],
//            ]
//        ]);


##-----------------------------

//        $last_rank_date = Carbon::parse($c_user->userRank->created_at);
//        $c_user->userRank->updateCaches();
//        $date_from = Carbon::now()->subMonth(6);
//
//        $date_from = $date_from->gt($last_rank_date) ? $date_from : $last_rank_date;
//
//        $date_to = Carbon::now()->format('Y-m-d 23:59:59');
//        $last_6_months = $c_user
//            ->checks()
//            ->cashOnly()
//            ->whereBetween('timestamp', [$date_from, $date_to])
//            ->sum('cashAmount');


##-----------------------------
        $currentRank = $c_user->rank;
        $currentUserRank = $c_user->userRank;
        $nextRank = $currentRank->next;

        //$currentUserRank->updateCaches();


        $ranks->each(function ($rank) use ($currentUserRank, $currentRank, $nextRank, $rankConditions) {
            $conditions = [];

            if (isset($rankConditions[$rank->id]))
                $conditions = $rankConditions[$rank->id];

            if ($nextRank && $nextRank->id == $rank->id) {
                $rank->is_current = true;

                // Override

                $conditions = $currentUserRank->conditions->map(function ($cond) {
                    return [
                        'message' => $cond->message,
                        'condition' => $cond->condition,
                        'progress' => ($cond->progress_type && is_array($cond->progress)) == 'counter' ? implode('\\', $cond->progress) : '',
                        'is_completed' => $cond->is_completed
                    ];
                });
            }

            if ($currentRank && $currentRank->order >= $rank->order) {
                $rank->is_completed = true;

                // Conditions of past ranks are completed by default
                for ($i = 0; $i < count($conditions); $i++)
                    $conditions[$i]['is_completed'] = true;
            }

            $rank->conditions = $conditions;
        });
        return view('site.ranks', compact('c_user', 'ranks'));
    }


    public function checks()
    {
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $weeks = Week::orderBy('name', 'desc')->limit(40)->get();
//        $week=$weeks->first();
//
//        $user_checks = Transaction::where('toId',$user->id)->where('type',5)->whereBetween('timestamp',[Carbon::parse($week['start_date'])->addHours(2),$week['end_date']])->sum('cashAmount');
//        dd($user_checks);


        return view('site.checks', compact('user', 'weeks'));
    }

    public function user_dashboard_account_summary(){
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $user_nodes = $user->nodes()->orderBy('name', 'asc')->with('bv')->get();
        //TODO Account Summary
        $account_summary = account_summary($user, 1000);
        $weekly_activities_headers = $account_summary['summary_headers'];
        $weekly_activities = $account_summary['weekly_activities'];
        return view('site.user-dashboard.account_summary', compact('user','user_nodes', 'user_nodes', 'weekly_activities_headers', 'weekly_activities'));
    }
    public function user_dashboard_network_summary(){
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $user_nodes = $user->nodes()->orderBy('name', 'asc')->with('bv')->get();
        //TODO Network Summary
        $network_network_summary = network_summary($user, 500);
        $network_weekly_activities_headers = $network_network_summary['summary_headers'];
        $network_weekly_activities = $network_network_summary['weekly_activities'];

        return view('site.user-dashboard.network_summary', compact('user','user_nodes', 'user_nodes', 'network_weekly_activities_headers', 'network_weekly_activities'));
    }
    public function user_dashboard()
    {
        $user = Auth::user();
        if ($user->orders->count() < 1 && $user->primaryNode->active == 0) {
            return back();
        }
        $user_nodes = $user->nodes()->orderBy('name', 'asc')->with('bv')->get();

        //TODO Network Summary
        $network_network_summary = network_summary($user, 5);
        $network_weekly_activities_headers = $network_network_summary['summary_headers'];
        $network_weekly_activities = $network_network_summary['weekly_activities'];
        //TODO Account Summary
        $account_summary = account_summary($user, 5);
        $weekly_activities_headers = $account_summary['summary_headers'];
        $weekly_activities = $account_summary['weekly_activities'];


        return view('site.user-dashboard.index', compact('user', 'user_nodes', 'weekly_activities_headers', 'weekly_activities', 'network_weekly_activities_headers', 'network_weekly_activities'));
    }

    public function waiting()
    {
        $user = Auth::user();
        $waiting = $user->waiting;
        return view('site.network.waiting', compact('user', 'waiting'));
    }

    public function active_directs()
    {
        $user = Auth::user();
        $active_directs = $user->active_directs;
        return view('site.network.active_directs', compact('user', 'active_directs'));
    }

    public function network(Request $request)
    {
        $user = Auth::user();
        if (($user->orders->count() < 1 && $user->primaryNode->active == 0) ||$user->block==1) {
            return back();
        }
        $user_nodes = $user->nodes()->with('bv')->get();

        $bvclasses = collect(getBvClasses(false, 1))
            ->reject(function ($package) {

            })
            ->toArray();
        $totalBv = getTotalBV($user->id);


        $primaryNode = $user->primaryNode;
        //limit depth
        $pid = $primaryNode["pid"];

        $childNodes = getAllAccounts($user->id);

        $childNodesPid = getAllAccountsByPid($primaryNode["id"]);

        $namedChildNodes = array();
        $i = 1;
        $inactive_nodes = array();

        foreach ($childNodes as $key => $node) {
            $namedChildNodes[$key] = $node;
            $namedChildNodes[$key]['node_name'] = "00" . ++$i;
            if ($node["active"] == 0)
                $inactive_nodes[] = $node['id'];
        }

        $result = collect();
        if (!is_null($user->primaryNode->pid) || $user->id == ADMINUID) {
            $result = User::where('referrer_id', $user->id)->whereHas('primaryNode', function ($q) {
                $q->whereNull('pid');
            })->get();

            foreach ($result as $i => $row) {
                if (($row->balance('bv') < 30 && $row->primaryNode->active != 6) || $row->id == ADMINUID) {
                    $result->forget($i);
                }

            }

        }
        $user_nodes_count = $user->nodes()->count();
        if ($pid != NULL || $user->id == ADMINUID)
            $total_network = countNetwork($primaryNode['lft'], $primaryNode['rght'], $primaryNode['uid']);
        else
            $total_network = 0;


        if (!$request->has('user_id')) {
            $tree_user = $user;
        } else {
            $tree_user = User::find($_GET['user_id']);

            if (!$tree_user->primaryNode->isDescendantOf($primaryNode))
                return "<script> window.location.href='/network'</script>";
        }
        // todo exclude whole trees (from trees)
        $tree = $tree_user
            ->primaryNode
            ->descendantsAndSelf()
            ->limitDepth(5)
            ->get();

        $tree = $tree->each(function ($node) use ($primaryNode) {
            $with_spent = $primaryNode->id == $node->id;
            $node->actual_bv = $node->bvLeftRight(false, $with_spent, null, true);

        })
            ->toHierarchy();

        return view('site.network.tree', compact(
            'childNodes',
            'user_nodes_count',
            'namedChildNodes',
            'user_nodes',
            'result',
            'inactive_nodes',
            'totalBv',
            'user',
            'tree_user',
            'primaryNode',
            'bvclasses',
            'tree'));
    }


}
