<?php

namespace App\Http\Controllers;

use App\Entities\Category;
use App\Entities\Deposit;
use App\Entities\Withdrawal;
use Illuminate\Support\Facades\File;
use App\Entities\Expense;
use App\Entities\Question;
use App\Entities\Team;
use App\Entities\MobileVerification;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserCard;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

class AdminController extends Controller
{

    protected $oldSystem;

    protected $order;
    protected $variation;
    protected $transaction;

    public function __construct(


        TransactionRepository $transactionRepository
    )
    {
        $this->middleware('IsAdmin');
        $this->transaction = $transactionRepository;
    }

    public function teams()
    {
        $data = Team::orderBy('id', 'desc')->get();
        return view('system.team.index', compact('data'));
    }

    public function team_store(Request $request)
    {
        Team::create(['title' => $request->title, 'status' => 1]);
        return back()->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function team_status($id)
    {
        $item = Team::findorfail($id);
        $item->update(['status' => ($item->status == 0 ? 1 : 0)]);
        return back()->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function mobile_verification()
    {
        $data = MobileVerification::orderBy('id', 'desc')->get(['mobile', 'code']);
        return view('system.mobile_verification.index', compact('data'));
    }

    public function clearance_refund(Request $request)
    {
        $trans = Transaction::findorfail($request->trans_id);
        $trans->delete();
        \Session::flash('flash_message', __('lang.refund has been done'));
        return back();
    }

    public function clearance_do()
    {
        $users = User::all(['id', 'fullname', 'ref_id', 'mobile']);
        foreach ($users as $user) {
            $balance = $this->transaction->balance($user, 'ec');
            $user->setAttribute('ec', $balance);

        }
        $data = $users->where('ec', '>', 0)->sortBy('ec', 0, true);
        foreach ($data as $datum) {
            addTransaction($datum->id, 0, $datum->ec, 0, 9, 0, 'Clearance');
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function clearance_report()
    {
        $data = Transaction::where('type', 9)->with('fromUser:id,ref_id,fullname,mobile')->orderBy('timestamp', 'desc')->get();

        return view('system.reports.clearance', compact('data'));
    }

    public function test()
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
                    if ($current_balance >= $released_amount) {
                        expire_pc($user->id, $cat_id, $released_amount, $card->id);
                    } else {
                        expire_pc($user->id, $cat_id, $current_balance, $card->id);
                    }
                }
            }
        }
        dd(5);
    }

    public function weekly_report()
    {
        return view('dashboard', compact('user'));
    }

    public function index()
    {
        $user = Auth::user();

        // Get date range from request or set defaults
        $date_from = request('date_from', Carbon::now()->firstOfMonth()->format('Y-m-d'));
        $date_to = request('date_to', Carbon::now()->format('Y-m-d'));

        // Get expense summary by category
        $expenseSummary = $this->getExpenseSummary($date_from, $date_to);

        // Get savings data for admin users only
        $savingsData = null;
        if ($user->id == 1) {
            $savingsData = $this->getSavingsData($date_from, $date_to);
        }

        $totalUsers = User::count();
        $ordersCount = \App\Entities\Order::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])->count();
        $activeCountryGroups = \App\Entities\CountryGroup::where('is_active', 1)->with('currency')->get();

        return view('dashboard', compact('user', 'expenseSummary', 'date_from', 'date_to', 'savingsData', 'totalUsers', 'ordersCount', 'activeCountryGroups'));
    }

    public function getExpenseSummary($date_from = null, $date_to = null)
    {
        if (!$date_from) $date_from = Carbon::now()->firstOfMonth()->format('Y-m-d');
        if (!$date_to) $date_to = Carbon::now()->format('Y-m-d');

        $expenses = Expense::whereBetween('created_at', [$date_from . ' 00:00', $date_to . ' 23:59'])
            ->select('category', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->get();

        $summary = [];
        foreach ($expenses as $expense) {
            $categoryName = ExpenseCategories[$expense->category] ?? 'Unknown';
            $summary[] = [
                'category_id' => $expense->category,
                'category_name' => $categoryName,
                'amount' => $expense->total_amount,
                'count' => $expense->count
            ];
        }

        return $summary;
    }

    public function getSavingsData($date_from = null, $date_to = null)
    {
        if (!$date_from) $date_from = Carbon::now()->firstOfMonth()->format('Y-m-d');
        if (!$date_to) $date_to = Carbon::now()->format('Y-m-d');

        // Calculate totals for the date range (similar to ReportController@saving)
        $sales = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
            ->where('type', 3)->sum('cashAmount');

        $annual_renew_fees = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
            ->where('type', 1)->where('affecting', 'annual_renew')->sum('cashAmount');

        $expired_pc = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
                ->where('type', 20)->sum('cashAmount') / 3;

        $blocked_deducts = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
            ->where('type', 1)->where('affecting', 'blocked')->sum('cashAmount');

        $expired_accounts_deducts = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
            ->where('type', 1)->where('affecting', 'annual_expired')->sum('cashAmount');

        $commissions = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
            ->whereIntegerInRaw('type', [5, 7, 8])->sum('cashAmount');

        $released_pc = Transaction::whereBetween('timestamp', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
                ->where('type', 11)->sum('cashAmount') / 3;

        $expenses = Expense::whereBetween('created_at', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
            ->sum('amount');

        $profit = ($sales + $annual_renew_fees + $expired_pc + $blocked_deducts + $expired_accounts_deducts)
            - ($commissions + $released_pc + $expenses);

        return [
            'total_sales' => ceil($sales),
            'total_annual_renew_fees' => ceil($annual_renew_fees),
            'total_expired_pc' => ceil($expired_pc),
            'total_blocked_deducts' => ceil($blocked_deducts),
            'total_expired_accounts_deducts' => ceil($expired_accounts_deducts),
            'total_commissions' => ceil($commissions),
            'total_released_pc' => ceil($released_pc),
            'total_expenses' => ceil($expenses),
            'total_profit' => ceil($profit),
        ];
    }

    public function deposits()
    {
        $data = Deposit::with(['bank', 'user'])->orderBy('created_at', 'desc')->paginate(100);
        return view('system.deposits.index', compact('data'));
    }

    public function withdraws()
    {
        $dates = [\Carbon\Carbon::now()->startOfMonth(), \Carbon\Carbon::now()];
        if (!is_null(\Illuminate\Support\Facades\Input::get('start_date')) && \Illuminate\Support\Facades\Input::get('start_date') != "" && !is_null(\Illuminate\Support\Facades\Input::get('end_date')) && \Illuminate\Support\Facades\Input::get('end_date') != "") {
            $dates = [
                \Carbon\Carbon::createFromTimestamp(\Illuminate\Support\Facades\Input::get('start_date'))->startOfDay(),
                \Carbon\Carbon::createFromTimestamp(\Illuminate\Support\Facades\Input::get('end_date'))->endOfDay()
            ];
        }
        if (!is_null(\Illuminate\Support\Facades\Input::get('date_from')) && \Illuminate\Support\Facades\Input::get('date_from') != "" && !is_null(\Illuminate\Support\Facades\Input::get('date_to')) && \Illuminate\Support\Facades\Input::get('date_to') != "") {
            $dates = [
                \Carbon\Carbon::parse(\Illuminate\Support\Facades\Input::get('date_from'))->startOfDay(),
                \Carbon\Carbon::parse(\Illuminate\Support\Facades\Input::get('date_to'))->endOfDay()
            ];
        }

        $query = Withdrawal::whereBetween('created_at', $dates);

        $status = \Illuminate\Support\Facades\Input::get('status', '0');
        if ($status !== '') {
            $query->where('status', $status);
        }
        if (!is_null(\Illuminate\Support\Facades\Input::get('paymentway')) && \Illuminate\Support\Facades\Input::get('paymentway') !== '') {
            $query->where('paymentway', \Illuminate\Support\Facades\Input::get('paymentway'));
        }
        if (!is_null(\Illuminate\Support\Facades\Input::get('user_ref_id')) && \Illuminate\Support\Facades\Input::get('user_ref_id') !== '') {
            $query->whereHas('user', function ($q) {
                $q->where('ref_id', 'like', '%' . \Illuminate\Support\Facades\Input::get('user_ref_id') . '%');
            });
        }
        if (!is_null(\Illuminate\Support\Facades\Input::get('user_fullname')) && \Illuminate\Support\Facades\Input::get('user_fullname') !== '') {
            $query->whereHas('user', function ($q) {
                $q->where('fullname', 'like', '%' . \Illuminate\Support\Facades\Input::get('user_fullname') . '%');
            });
        }

        $allowedSorts = ['created_at', 'cashAmount', 'status', 'paymentway'];
        $sortBy = \Illuminate\Support\Facades\Input::get('sort_by');
        $sortDir = strtolower(\Illuminate\Support\Facades\Input::get('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        $perPage = (int) \Illuminate\Support\Facades\Input::get('per_page', 100);
        if ($perPage < 10) { $perPage = 10; }
        if ($perPage > 300) { $perPage = 300; }

        $data = $query->with('user')->orderBy($sortBy, $sortDir)->paginate($perPage);
        return view('system.withdraws.index', compact('data', 'dates'));
    }

    public function withdraws_approve($id, Request $request)
    {
        $withdraw = Withdrawal::findOrFail($id);
        if ($withdraw->status != 0) {
            return back();
        }

        $this->validate($request, [
            'attach' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:4999',
        ]);
        if ($request->hasFile('attach')) {
            $image = $request->file('attach');
            if (!in_array(strtolower($image->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp', 'gif'])) {
                return back()->withErrors(['JPG - JPEG - PNG  تأكد من رفع ملف صالح']);
            }
            $name = uniqid() . time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/withdraws');
            if (!file_exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $image->move($destinationPath, $name);
            $withdraw->attach = $name;
        }

        $withdraw->status = 1;
        $withdraw->approved_by = Auth::user()->id;
        $withdraw->approved_at = \Carbon\Carbon::now();
        $withdraw->save();

        // Create transaction: type 1, from user -> system (-2), affecting withdrawal id
        $this->transaction->addTransaction(
            $withdraw->user_id,
            -2,
            $withdraw->cashAmount,
            0,
            1,
            $withdraw->id,
            0,
            null
        );

        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function withdraws_refuse($id, Request $request)
    {
        $withdraw = Withdrawal::findOrFail($id);
        if ($withdraw->status != 0) {
            return back();
        }
        $withdraw->status = 2;
        if ($request->has('refuse_reason')) {
            $withdraw->refuse_reason = $request->get('refuse_reason');
        }
        $withdraw->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }


    public function give_bounce_draw($user_id)
    {
        $user = User::findorfail($user_id);

        $html = '<div class="modal-header">
                <h5 class="modal-title">' . __('lang.give_Bonus') . '</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body container">
            <form method="post" action="' . route('admin.give.bounce.store') . '">
            ' . csrf_field() . '<input type="hidden" name="user_id" value="' . $user_id . '">
            <div class="row">
                <div class="col-2">' . __('lang.amount') . '</div>
                <div class="col-10">
                <input type="number" min="1" max="10000" required name="cashAmount" class="form-control">
                </div>
                <div class="col-12"><button type="submit">' . __('lang.submit') . '</button> </div>
            </div>
            </form>
            </div>';
        return json_encode($html);
    }

    public function give_virtual_check_draw($user_id)
    {
        $user = User::findorfail($user_id);

        $html = '<div class="modal-header">
                <h5 class="modal-title">' . __('lang.give_virtual_check') . '</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body container">
            <form method="post" action="' . route('admin.give.virtual_check.store') . '">
            ' . csrf_field() . '<input type="hidden" name="user_id" value="' . $user_id . '">
            <div class="row">
                <div class="col-2">' . __('lang.amount') . '</div>
                <div class="col-10">
                <input type="number" min="1" max="10000" required name="cashAmount" class="form-control">
                </div>
                <div class="col-12"><button type="submit">' . __('lang.submit') . '</button> </div>
            </div>
            </form>
            </div>';
        return json_encode($html);
    }

    public function give_pc_draw($user_id)
    {
        $user = User::findorfail($user_id);
        $categories = '';
        foreach (Category::where('status', 1)->orWhere('id', 0)->get() as $item) {
            $categories .= '<option value="' . $item->id . '">' . getDataOfLang($item->name) . '</option>';
        }
        $html = '<div class="modal-header">
                <h5 class="modal-title">' . __('lang.send_pc') . '</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body container">
            <form method="post" action="' . route('admin.give.pc.store') . '">
            ' . csrf_field() . '<input type="hidden" name="user_id" value="' . $user_id . '">
            <div class="row">
                <div class="col-2">' . __('lang.category') . '</div>
                <div class="col-4">
                <select  required name="category_id" class="form-control">' . $categories . '</select>
                </div>
                <div class="col-2">' . __('lang.amount') . '</div>
                <div class="col-4">
                <input type="number" min="-10000" max="10000" required name="cashAmount" class="form-control">
                </div>
                <div class="col-12"><button type="submit">' . __('lang.submit') . '</button> </div>
            </div>
            </form>
            </div>';
        return json_encode($html);
    }

    public function give_bounce_store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
            'cashAmount' => 'required|numeric|min:1|max:10000'
        ]);
        $user = User::findorfail($request->user_id);
        addTransaction(0, $request->user_id, $request->cashAmount, 0, 7, null, null);
        \Session::flash('flash_message', __('lang.bonus given to ') . $user->fullname . '[' . $user->ref_id . ']');
        return back();
    }

    public function give_pc_store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
            'cashAmount' => 'required|numeric|min:-10000|max:10000',
            'category_id' => 'required|exists:categories,id'
        ]);
        $user = User::findorfail($request->user_id);
        if (intval($request->cashAmount) > 0) {
            addTransaction(0, $request->user_id, $request->cashAmount, 0, 11, $request->category_id, 'pc_bonus');
        } else {
            $balance = get_pc_balance_cat($request->user_id, $request->category_id);
            if ($balance < abs($request->cashAmount)) {
                return back()->withErrors(['الرصيد غير متاح']);
            }
            addTransaction($request->user_id, 0, abs($request->cashAmount), 0, 12, $request->category_id, 'pc_deduct');
        }
        \Session::flash('flash_message', $request->cashAmount . __('lang.PC Sent TO') . $user->fullname . '[' . $user->ref_id . ']');
        return back();
    }

    public function give_virtual_check_store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
            'cashAmount' => 'required|numeric|min:1|max:10000'
        ]);
        $user = User::findorfail($request->user_id);
        addTransaction(0, $request->user_id, $request->cashAmount, 0, 7, null, null);
        addTransaction($request->user_id, 0, $request->cashAmount, 0, 1, null, null);
        \Session::flash('flash_message', __('lang.virtual Check given to ') . $user->fullname . '[' . $user->ref_id . ']');
        return back();
    }

    public function deposits_change_status($id, $status)
    {
        $deposit = Deposit::findorfail($id);
        if ($deposit->status > 0) {
            return back();
        }
        if ($status == 1) {
            $this->transaction->addTransaction(
                0,
                $deposit->user->id,
                $deposit->cashAmount,
                0,
                25,
                $id,
                0,
                null
            );
            $deposit->update(['status' => 1]);

        } else {
            $deposit->update(['status' => 2]);
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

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

    public function questions_solved($id)
    {
        $question = Question::findorfail($id);
        $question->update(['solved' => 1]);
        return json_encode('1');
    }

    public function questions_index()
    {
        $status = Input::get('status');
        if ((string) $status === '1') {
            return redirect()->route('admin.support.index', ['status' => 'resolved']);
        }

        return redirect()->route('admin.support.dashboard');
    }

    public function questions_answer(Request $request)
    {

        $message = Question::find($request->message_id);
        $message->answer = $request->answer;
        $message->solving_note = $request->solving_note;
        $message->answer_by = Auth::id();
        $message->answer_datetime = date('Y-m-d h:i:s');
        $message->save();
        send_sms(2,[$message->User->mobile],'تم الرد على رسالتك على موقع كيان تيم لتكنولوجيا المعلومات والتجارة الالكترونية');
        return "1";
    }

    public function questions_assign(Request $request)
    {
        // Check if user is admin (user_type = 3)
        if (Auth::user()->type != 3) {
            return response()->json(['error' => 'Unauthorized. Only admin users can assign cases.'], 403);
        }

        $message = Question::find($request->message_id);
        $message->assigned_to = $request->assigned_to;
        $message->save();
        return "1";
    }
}
