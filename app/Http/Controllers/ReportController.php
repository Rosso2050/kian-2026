<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Category;
use App\Entities\Expense;
use App\Entities\FwUserNode;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\Shop;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserNode;
use App\Entities\UserNodeDS;
use App\Entities\Week;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use App\Repositories\TransactionRepository;


class ReportController extends Controller
{
    protected $trans;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->middleware('IsAdmin');
        $this->trans = $transactionRepository;
    }

    public function saving()
    {
        $months = [];
        $year = Input::get('year') ?? date('Y');

        $total_sales = 0;
        $total_annual_renew_fees = 0;
        $total_expired_pc = 0;
        $total_blocked_deducts = 0;
        $total_expired_accounts_deducts = 0;
        $total_commissions = 0;
        $total_released_pc = 0;
        $total_expenses = 0;
        $total_profit = 0;

        for ($i = 1; $i <= 12; $i++) {
            $month = $year . '-' . sprintf('%02d', ($i));


            $sales = Transaction::where('timestamp', 'like', $month . '%')->where('type', 3)->sum('cashAmount');
            $annual_renew_fees = Transaction::where('timestamp', 'like', $month . '%')->where('type', 1)->where('affecting', 'annual_renew')->sum('cashAmount');
            $expired_pc = Transaction::where('timestamp', 'like', $month . '%')->where('type', 20)->sum('cashAmount') / 3;
            $blocked_deducts = Transaction::where('timestamp', 'like', $month . '%')->where('type', 1)->where('affecting', 'blocked')->sum('cashAmount');
            $expired_accounts_deducts = Transaction::where('timestamp', 'like', $month . '%')->where('type', 1)->where('affecting', 'annual_expired')->sum('cashAmount');

            $commissions = Transaction::where('timestamp', 'like', $month . '%')->whereIntegerInRaw('type', [5, 7, 8])->sum('cashAmount');
            $released_pc = Transaction::where('timestamp', 'like', $month . '%')->where('type', 11)->sum('cashAmount') / 3;

            $expenses = Expense::where('created_at', 'like', $month . '%')->sum('amount');

            $profit = ($sales + $annual_renew_fees + $expired_pc + $blocked_deducts + $expired_accounts_deducts)
                - ($commissions + $released_pc + $expenses);


            $months[] = [
                'month' => $month,
                'sales' => ceil($sales),
                'annual_renew_fees' => ceil($annual_renew_fees),
                'expired_pc' => ceil($expired_pc),
                'blocked_deducts' => ceil($blocked_deducts),
                'expired_accounts_deducts' => ceil($expired_accounts_deducts),
                'commissions' => ceil($commissions),
                'released_pc' => ceil($released_pc),
                'expenses' => ceil($expenses),
                'profit' => ceil($profit),
            ];
            $total_sales += ceil($sales);
            $total_annual_renew_fees += ceil($annual_renew_fees);
            $total_expired_pc += ceil($expired_pc);
            $total_blocked_deducts += ceil($blocked_deducts);
            $total_expired_accounts_deducts += ceil($expired_accounts_deducts);
            $total_commissions += ceil($commissions);
            $total_released_pc += ceil($released_pc);
            $total_expenses += ceil($expenses);
            $total_profit += ceil($profit);
        }
        $total_arr = ['total_sales' => $total_sales,
            'total_annual_renew_fees' => $total_annual_renew_fees,
            'total_expired_pc' => $total_expired_pc,
            'total_blocked_deducts' => $total_blocked_deducts,
            'total_expired_accounts_deducts' => $total_expired_accounts_deducts,
            'total_commissions' => $total_commissions,
            'total_released_pc' => $total_released_pc,
            'total_expenses' => $total_expenses,
            'total_profit' => $total_profit,
        ];



        return view('system.reports.saving', compact(
            'year',
            'months',
            'total_arr',
            'sales',
            'annual_renew_fees',
            'expired_pc',
            'blocked_deducts',
            'expired_accounts_deducts',
            'commissions',
            'released_pc',
            'expenses',
            'profit'
        ));

    }

    public function holdingBalances(Request $request)
    {
        $refId = trim((string)$request->get('ref_id', ''));
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $dueDate = $request->get('due_date');

        $base = Transaction::query()
            ->where('transactions.toId', -3)
            ->where('transactions.type', 1);

        if (!empty($dateFrom)) {
            $base->where('transactions.affecting', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $base->where('transactions.affecting', '<=', $dateTo);
        }

        if (!empty($dueDate)) {
            $details = (clone $base)
                ->where('transactions.affecting', $dueDate)
                ->leftJoin('users', 'users.id', '=', 'transactions.fromId')
                ->select([
                    'transactions.*',
                    'users.ref_id as user_ref_id',
                    'users.fullname as user_fullname',
                    'users.mobile as user_mobile',
                ])
                ->orderBy('transactions.timestamp', 'desc');

            if ($refId !== '') {
                $details->where('users.ref_id', 'like', '%' . $refId . '%');
            }

            $data = $details->paginate(100)->appends($request->query());
            $total = (float)(clone $details)->sum('transactions.cashAmount');

            return view('system.reports.holding_balances', compact('data', 'total', 'refId', 'dateFrom', 'dateTo', 'dueDate'));
        }

        $summary = (clone $base);
        if ($refId !== '') {
            $summary->leftJoin('users', 'users.id', '=', 'transactions.fromId')
                ->where('users.ref_id', 'like', '%' . $refId . '%');
        }

        $groups = $summary
            ->select([
                'transactions.affecting as due_date',
                DB::raw('COUNT(1) as tx_count'),
                DB::raw('COUNT(DISTINCT transactions.fromId) as users_count'),
                DB::raw('SUM(transactions.cashAmount) as total_amount'),
            ])
            ->groupBy(['transactions.affecting'])
            ->orderBy('transactions.affecting', 'asc')
            ->get();

        $total = (float)$groups->sum('total_amount');

        return view('system.reports.holding_balances', compact('groups', 'total', 'refId', 'dateFrom', 'dateTo', 'dueDate'));
    }

    public function usersBinaryCheck(Request $request)
    {
        $perPage = 100;

        $query = User::query()
            ->select(['id', 'fullname', 'mobile', 'ref_id'])
            ->with('primaryNode')
            ->orderByDesc('id');

        $query->where(function ($q) {
            $q->where('block', '!=', 1)->orWhereNull('block');
        });
        $query->where(function ($q) {
            $q->where('annual_expired', '!=', 1)->orWhereNull('annual_expired');
        });

        if ($request->filled('ref_id')) {
            $query->where('ref_id', 'like', '%' . $request->ref_id . '%');
        }
        if ($request->filled('fullname')) {
            $query->where('fullname', 'like', '%' . $request->fullname . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'like', '%' . $request->mobile . '%');
        }

        $minAmount = $request->filled('check_amount_min') ? (float) $request->check_amount_min : null;
        $maxAmount = $request->filled('check_amount_max') ? (float) $request->check_amount_max : null;

        // If filtering by check amount, we must compute amounts then filter in memory.
        if ($minAmount !== null || $maxAmount !== null) {
            $allUsers = $query->get();

            $rows = $allUsers->map(function ($u) {
                $u->binary_check_amount = (float) get_user_binary_check_amount($u);
                return $u;
            })->filter(function ($u) use ($minAmount, $maxAmount) {
                if ($minAmount !== null && $u->binary_check_amount < $minAmount) {
                    return false;
                }
                if ($maxAmount !== null && $u->binary_check_amount > $maxAmount) {
                    return false;
                }
                return true;
            })->values();

            $page = (int) ($request->get('page', 1));
            $total = $rows->count();
            $items = $rows->slice(($page - 1) * $perPage, $perPage)->values();

            $users = new \Illuminate\Pagination\LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $users = $query->paginate($perPage)->appends($request->query());
        }

        return view('system.reports.users_binary_check', [
            'users' => $users,
            'filters' => $request->only(['ref_id', 'fullname', 'mobile', 'check_amount_min', 'check_amount_max']),
        ]);
    }

    public function inventory()
    {
        // Inputs
        $hide = request('hide');
        // Default to 0 (Show) if not set, but allow 'all' to show both
        if (is_null($hide)) {
            $hide = 0;
        }

        $product_id = request('product_id');
        $product_cat = request('product_cat');
        $from_date = request('from_date');
        $to_date = request('to_date');

        // Build Query
        $query = DB::table('products as p')
            ->selectRaw('
                p.product_name,
                p.product_cost,
                p.product_price,
                p.product_code,
                (SELECT sum(stock_in) from product_stock WHERE product_id=p.id) AS stock_in,
                COALESCE(SUM(oi.quantity), 0) AS OI
            ')
            ->leftJoin('order_items as oi', 'p.id', '=', 'oi.product_id')
            ->leftJoin('orders as o', function($join) {
                $join->on('oi.order_id', '=', 'o.id')
                     ->whereIn('o.status', [1, 2]);
            })
            ->where('p.product_cat', '!=', 8)
            ->groupBy('p.id');

        // Apply filters
        if ($hide !== 'all') {
             $query->where('p.hide', $hide);
        }

        if ($product_id) {
            $query->where('p.id', $product_id);
        }

        if ($product_cat) {
            $query->where('p.product_cat', $product_cat);
        }

        if ($from_date) {
            $query->whereDate('p.created_at', '>=', $from_date);
        }

        if ($to_date) {
            $query->whereDate('p.created_at', '<=', $to_date);
        }

        $data = $query->get();

        $final_data = collect();
        $totals = [
            'qty' => 0,
            'total_cost' => 0,
            'total_price' => 0,
        ];
        foreach ($data as $item) {
            $available_stock = floatval($item->stock_in) - $item->OI;
            if ($available_stock > 0) {
                $rowCost = (float) $item->product_cost * $available_stock;
                $rowPrice = (float) $item->product_price * $available_stock;
                $totals['qty'] += $available_stock;
                $totals['total_cost'] += $rowCost;
                $totals['total_price'] += $rowPrice;
                $final_data->push([
                    'product_name' => getDataOfLang($item->product_name) . ' [ ' . $item->product_code . ' ]',
                    'product_price' => $item->product_price,
                    'product_cost' => $item->product_cost,
                    'available_stock' => $available_stock,
                    'total_cost' => $rowCost,
                    'total_price' => $rowPrice,
                ]);
            }
        }

        // Data for filters
        $products = Product::select('id', 'product_name', 'product_code')->get();
        $categories = Category::whereHas('products')->select('id', 'name')->get();

        return view('system.reports.inventory', compact('final_data', 'hide', 'products', 'categories', 'totals'));
    }

    /**
     * Warehouse inventory valuation report (qty + cost + sell totals).
     */
    public function warehouseInventory(Request $request)
    {
        $hide = $request->get('hide', 0);
        $product_id = $request->get('product_id');
        $product_cat = $request->get('product_cat');
        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $only_available = $request->get('only_available', 1);

        $query = DB::table('products as p')
            ->selectRaw('
                p.id,
                p.product_name,
                p.product_cost,
                p.product_price,
                p.product_code,
                p.product_cat,
                p.hide,
                (SELECT COALESCE(sum(stock_in),0) from product_stock WHERE product_id=p.id) AS stock_in,
                COALESCE((
                    SELECT SUM(oi.quantity)
                    FROM order_items oi
                    INNER JOIN orders o ON oi.order_id = o.id AND o.status IN (1,2)
                    WHERE oi.product_id = p.id
                ), 0) AS sold_qty
            ')
            ->where('p.product_cat', '!=', 8);

        if ($hide !== 'all' && $hide !== null && $hide !== '') {
            $query->where('p.hide', $hide);
        }
        if ($product_id) {
            $query->where('p.id', $product_id);
        }
        if ($product_cat) {
            $query->where('p.product_cat', $product_cat);
        }
        if ($from_date) {
            $query->whereDate('p.created_at', '>=', $from_date);
        }
        if ($to_date) {
            $query->whereDate('p.created_at', '<=', $to_date);
        }

        $rows = $query->orderBy('p.id')->get();
        $final_data = collect();
        $totals = [
            'qty' => 0,
            'total_cost' => 0,
            'total_price' => 0,
        ];

        foreach ($rows as $item) {
            $available = (float) $item->stock_in - (float) $item->sold_qty;
            if ((int) $only_available === 1 && $available <= 0) {
                continue;
            }
            $rowCost = (float) $item->product_cost * $available;
            $rowPrice = (float) $item->product_price * $available;
            $totals['qty'] += $available;
            $totals['total_cost'] += $rowCost;
            $totals['total_price'] += $rowPrice;

            $final_data->push([
                'id' => $item->id,
                'product_name' => getDataOfLang($item->product_name),
                'product_code' => $item->product_code,
                'product_cost' => (float) $item->product_cost,
                'product_price' => (float) $item->product_price,
                'stock_in' => (float) $item->stock_in,
                'sold_qty' => (float) $item->sold_qty,
                'available_stock' => $available,
                'total_cost' => $rowCost,
                'total_price' => $rowPrice,
            ]);
        }

        $products = Product::select('id', 'product_name', 'product_code')->get();
        $categories = Category::whereHas('products')->select('id', 'name')->get();

        return view('system.reports.warehouse_inventory', compact(
            'final_data',
            'totals',
            'hide',
            'products',
            'categories',
            'only_available'
        ));
    }

    public function annual_expires_refund(Request $request)
    {
        $trans = Transaction::findorfail($request->trans_id);
        $trans->delete();
        \Session::flash('flash_message', __('lang.refund has been done'));
        return back();
    }

    public function annual_expires()
    {
        $data = Transaction::where('affecting', 'annual_expired')->with('fromUser:id,ref_id,fullname,mobile')->orderBy('timestamp', 'desc')->get();

        return view('system.reports.annual_expires', compact('data'));
    }

    public function annualExpiredUsers(Request $request)
    {
        $perPage = 100;
        $now = Carbon::now();

        $query = User::query()
            ->where('annual_expired', 1)
            ->where('id', '!=', ADMINUID)
            ->select(['id', 'fullname', 'mobile', 'ref_id', 'created_at'])
            ->orderByDesc('id');

        if ($request->filled('ref_id')) {
            $query->where('ref_id', 'like', '%' . $request->ref_id . '%');
        }
        if ($request->filled('fullname')) {
            $query->where('fullname', 'like', '%' . $request->fullname . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'like', '%' . $request->mobile . '%');
        }

        $allUserIds = (clone $query)->pluck('id');
        $totals = $this->summarizeAnnualRenewDueForUsers($allUserIds, $now);

        $users = $query->paginate($perPage)->appends($request->query());
        $pageSummaries = $this->summarizeAnnualRenewDueForUsers($users->pluck('id'), $now, true);

        foreach ($users as $user) {
            $summary = $pageSummaries['by_user'][$user->id] ?? [
                'years_need_renew' => 0,
                'due_amount' => 0.0,
                'renewal_fee_per_year' => 0.0,
            ];
            $user->years_need_renew = $summary['years_need_renew'];
            $user->due_amount = $summary['due_amount'];
            $user->renewal_fee_per_year = $summary['renewal_fee_per_year'];
        }

        return view('system.reports.annual_expired_users', [
            'users' => $users,
            'totalDueAmount' => $totals['total_due_amount'],
            'totalUsersNeedRenew' => $totals['users_count'],
            'filters' => $request->only(['ref_id', 'fullname', 'mobile']),
        ]);
    }

    /**
     * @param \Illuminate\Support\Collection|array $userIds
     * @return array{users_count:int, total_due_amount:float, by_user?:array<int, array{years_need_renew:int, due_amount:float, renewal_fee_per_year:float}>}
     */
    private function summarizeAnnualRenewDueForUsers($userIds, Carbon $now, bool $withPerUser = false): array
    {
        $userIds = collect($userIds)->filter()->values();
        if ($userIds->isEmpty()) {
            return [
                'users_count' => 0,
                'total_due_amount' => 0.0,
                'by_user' => [],
            ];
        }

        $annualPayCounts = Transaction::query()
            ->where('affecting', 'annual_renew')
            ->whereIn('fromId', $userIds)
            ->selectRaw('fromId, COUNT(*) as pay_count')
            ->groupBy('fromId')
            ->pluck('pay_count', 'fromId');

        $activeNodeCounts = UserNode::query()
            ->whereIn('uid', $userIds)
            ->where('active', '>', 0)
            ->selectRaw('uid, COUNT(*) as active_count')
            ->groupBy('uid')
            ->pluck('active_count', 'uid');

        $users = User::query()
            ->whereIn('id', $userIds)
            ->get(['id', 'created_at']);

        $totalDueAmount = 0.0;
        $byUser = [];

        foreach ($users as $user) {
            $summary = annual_renew_due_summary_for_user(
                $user,
                (int) ($annualPayCounts[$user->id] ?? 0),
                (int) ($activeNodeCounts[$user->id] ?? 0),
                $now
            );
            $totalDueAmount += $summary['due_amount'];
            if ($withPerUser) {
                $byUser[$user->id] = [
                    'years_need_renew' => $summary['years_need_renew'],
                    'due_amount' => $summary['due_amount'],
                    'renewal_fee_per_year' => $summary['renewal_fee_per_year'],
                ];
            }
        }

        return [
            'users_count' => $users->count(),
            'total_due_amount' => $totalDueAmount,
            'by_user' => $byUser,
        ];
    }

    public function blocked_users_refund(Request $request)
    {
        $trans = Transaction::findorfail($request->trans_id);
        $trans->delete();
        \Session::flash('flash_message', __('lang.refund has been done'));
        return back();
    }

    public function blocked_users()
    {
        $data = Transaction::where('affecting', 'blocked')->with('fromUser:id,ref_id,fullname,mobile')->orderBy('timestamp', 'desc')->get();

        return view('system.reports.blocked_users', compact('data'));
    }


    public function ec()
    {
        $user_id = Auth::id();
        if ($user_id != ADMINUID) {
            return back();
        }
        $users = User::all(['id', 'fullname', 'ref_id', 'mobile']);
        foreach ($users as $user) {
            $balance = $this->trans->balance($user, 'ec');
            $user->setAttribute('ec', $balance);

        }
        $data = $users->where('ec', '>', 0)->sortBy('ec', 0, true);
        return \view('system.reports.ec', compact('data'));
    }

    public function user_expire_pc()
    {

        $data = Transaction::where('cashAmount', '>', 0)->where('type', 20)->orderBy('timestamp', 'desc')->with(['Category', 'fromUser'])->get();
        return \view('system.reports.user_pc_expire', compact('data'));
    }

    public function refund_expire_pc($id)
    {

        Transaction::find($id)->delete();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function pc()
    {
        // Exclude packages category (id = 8)
        $categories = Category::where('id', '!=', 8)->get(['id', 'name']);
        $all_trans = Transaction::whereIntegerInRaw('type', [11, 12, 20])
            ->where('category_id', '!=', 8)
            ->get(['category_id', 'type', 'cashAmount']);

        // Available warehouse stock sell-value by category
        $stockByCat = DB::table('products as p')
            ->selectRaw('
                p.product_cat,
                p.product_price,
                (SELECT COALESCE(sum(stock_in),0) from product_stock WHERE product_id=p.id) AS stock_in,
                COALESCE((
                    SELECT SUM(oi.quantity)
                    FROM order_items oi
                    INNER JOIN orders o ON oi.order_id = o.id AND o.status IN (1,2)
                    WHERE oi.product_id = p.id
                ), 0) AS sold_qty
            ')
            ->where('p.hide', 0)
            ->where('p.product_cat', '!=', 8)
            ->get()
            ->groupBy('product_cat');

        foreach ($categories as $category) {
            $released = $all_trans->where('type', 11)->where('category_id', $category->id)->sum('cashAmount');
            $expired = $all_trans->where('type', 20)->where('category_id', $category->id)->sum('cashAmount');
            $used = $all_trans->where('type', 12)->where('category_id', $category->id)->sum('cashAmount');
            $category->setAttribute('released', $released);
            $category->setAttribute('expired', $expired);
            $category->setAttribute('used', $used);
            $category->setAttribute('current', ($released - ($used + $expired)));

            $stockSellValue = 0;
            foreach ($stockByCat->get($category->id, collect()) as $row) {
                $available = (float) $row->stock_in - (float) $row->sold_qty;
                if ($available > 0) {
                    $stockSellValue += $available * (float) $row->product_price;
                }
            }
            $category->setAttribute('stock_sell_value', $stockSellValue);
        }
        return view('system.reports.pc', compact('categories'));
    }

    public function checks()
    {

        $user_id = Auth::id();
        if ($user_id != ADMINUID) {
            return back();
        }
        $current_week = isset($_GET['week_id']) ? Week::findorfail($_GET['week_id']) : Week::orderBy('id', 'desc')->first();
        $weeks = Week::orderBy('id', 'desc')->get(['id', 'name']);
        $users_has_checks = collect(usersWithChecks($current_week));
        foreach ($users_has_checks as $check) {
            $c_user = User::find($check->id);
            $primaryNode = $c_user->PrimaryNode;
            $left = $primaryNode['lft'];
            $right = $primaryNode['rght'];
            $check->team = $c_user->team->title;
            $check->user_sales = getEmoneyBetweenDates($left, $right, $current_week->start_date, $current_week->end_date);
            $all_checks = Transaction::where('toId', $check->id)->whereIntegerInRaw('type', [5, 7, 8, 22])->get();
            $check->userAllChecks = $all_checks->sum('cashAmount');
            $check->userChecksWeek = $all_checks->whereBetween('timestamp', [$current_week->start_date, $current_week->end_date])->sum('cashAmount');
        }

        return view('system.reports.checks', compact('weeks', 'current_week', 'users_has_checks'));
    }

    public function weekly()
    {

        $user_id = Auth::id();
        if ($user_id != ADMINUID) {
            return back();
        }
        $weeks = Week::orderBy('name', 'desc')->get();
        $data = collect();
        foreach ($weeks as $i=>$week) {
if($i==0){$week['end_date']=date('Y-m-d 23:59:59');}
            $trans = Transaction::whereIntegerInRaw('type', [3, 7, 8, 11, 22])->whereBetween('timestamp', [$week->start_date, $week->end_date])->get();
            $sales = $trans->where('type', 3)->sum('cashAmount');
            $binaryChecksQuery = Transaction::where('type', 5)
                ->where('cashAmount', '>', 0)
                ->whereBetween('timestamp', [\Carbon\Carbon::parse($week['start_date'])->addHours(2), $week['end_date']]);
            $binary = (float) $binaryChecksQuery->sum('cashAmount');
            $binaryCount = (int) $binaryChecksQuery->count();
            $binaryAvg = $binaryCount > 0 ? ($binary / $binaryCount) : 0;
            $direct = $trans->where('type', 8)->sum('cashAmount');
            $bounce = $trans->where('type', 7)->sum('cashAmount');
            $matching = $trans->where('type', 22)->sum('cashAmount');
            $pc = $trans->where('type', 11)->sum('cashAmount') * 0.35;
            $data->push([
                'week' => $week->name,
                'start' => $week->start_date,
                'end' => $week->end_date,
                'sales' => $sales,
                'binary' => $binary,
                'binary_avg' => $binaryAvg,
                'direct' => $direct,
                'bounce' => $bounce,
                'matching' => $matching,
                'pc' => $pc,
                'profit' => ($sales - ($binary + $direct + $bounce + $matching + $pc)),
            ]);
        }
        return view('system.reports.weekly', compact('data'));
    }

    public function rebuild_network()
    {
        ini_set('max_execution_time', 0);
        print "Valid: " . (UserNode::isValidNestedSet() ? 'Yes' : 'No') . "\r\n";

        $start = Carbon::now();
        print "Started: " . $start . "\r\n";

        UserNode::rebuild(true);
        print "Rebuilding... \r\n";
        print "Started: " . $start . "\r\n";

        $end = Carbon::now();
        print "Ended: " . $end . "\r\n";

        print "Valid: " . (UserNode::isValidNestedSet() ? 'Yes' : 'No') . "\r\n";

        print "Done in: " . $start->diffForHumans($end, true) . "\r\n";
    }

    public function summary()
    {
        /*
         * - Total Purchase Credit
         * - Total Users
         * - Network Health
         * */
        $packages = \TreeView::getBvClasses(true);
        $users = collect();

        $users->total = UserNode::where([
            ['type', 1],
            ['pid', '!=', NULL]
        ])->count();

        $users->active_total = UserNode::where([
            ['type', 1],
            ['pid', '!=', NULL],
            ['active', '>', 0]
        ])->count();

        $users->packages = collect();

        foreach ($packages as $package)
            $users->packages->put($package['name'], UserNode::where([
                ['pid', '!=', NULL],
                ['active', '=', $package['id']]
            ])->count());

        $totals = collect();


        $stats = collect();
        $stats->network_health = UserNode::isValidNestedSet();
        $stats->network_ds_health = UserNodeDS::isValidNestedSet();
        $stats->network_ff_health = FwUserNode::isValidNestedSet();


        return view('system.reports.summary')
            ->with('totals', $totals)
            ->with('users', $users)
            ->with('stats', $stats)
            ->with('title', 'Summary');
    }

    public function salesReport(Request $request, $shop_id)
    {

        $user_id = Auth::id();
        if ($user_id != ADMINUID) {
            return back();
        }
        $shop = Shop::find($shop_id);
        $without_admins = true;

        $admins = [1107, 7378, 8703];

        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];

        if ($request->has('start_date') && !$request->has('without_admins'))
            $without_admins = false;

        if ($request->has('start_date') && $request->has('end_date'))
            $dates = [
                Carbon::createFromTimestamp($request->start_date)->startOfDay(),
                Carbon::createFromTimestamp($request->end_date)->endOfDay()
            ];

        $breadcrumbs[] = [
            'title' => 'Reports',
            'url' => '#'
        ];

        $model = OrderItem::with(['product', 'variation'])
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('transactions', 'transactions.affecting', '=', 'order_items.order_id')
            ->whereBetween('orders.timestamp', $dates)
            ->whereIn('transactions.type', [3])
            ->orderBy('order_items.id', 'desc');

        if ($without_admins) {
            $model
                ->where([['cashAmount', '>', 0], ['bvAmount', '<=', 0]])
                ->whereNotIn('orders.user_id', $admins);
        }

        $totals = (clone $model)
            ->selectRaw("
             Sum(`bv`  * `quantity`) as bv,
             Sum(`price` * `quantity`) as em,
             Sum(`quantity`) as quantity
             ");

        $orderItems = $model
            ->paginate();

        return view('backend.shop.reports.sales')
            ->with('orderItems', $orderItems->appends($request->except('page')))
            ->with('totals', $totals->first())
            ->with('queryDates', $dates)
            ->with('without_admins', $without_admins)
            ->with('breadcrumbs', $breadcrumbs)
            ->with('shop', $shop)
            ->with('menu', $this->shopMenu($shop_id))
            ->with('title', 'All Shops Sales Report');
    }

    public function orders(Request $request)
    {

//        $all_orders=\App\Entities\Order::where('status',2)->pluck('id');
//        $all_copartner_orders=Order::where('status',2)->whereHas('products',function ($query) {
//            $query->where('copartner_id', 1);
//        })->with('items')->get();
        $result = [];
        $dates = [
            Carbon::now()->startOfMonth(),
            Carbon::now()
        ];
        if ($request->has('start_date') && !$request->has('without_admins'))
            $without_admins = false;

        if ($request->has('start_date') && $request->has('end_date'))
            $dates = [
                Carbon::createFromTimestamp($request->start_date)->startOfDay(),
                Carbon::createFromTimestamp($request->end_date)->endOfDay()
            ];

        $period = new \DatePeriod(
            new \DateTime($dates[0]),
            new \DateInterval('P1D'),
            new \DateTime($dates[1])
        );
        foreach ($period as $key => $value) {
            $total_sherval = 0;
            $total_dox = 0;
            $total_earn = 0;
            //==========================================================
            $order_items = OrderItem::whereHas('product', function ($query) {
            })->whereHas('order', function ($query) use ($value) {
                $query->whereIn('status', [2])->whereBetween('timestamp', [Carbon::parse($value->format('Y-m-d'))->startOfDay(), Carbon::parse($value->format('Y-m-d'))->endOfDay()]);
            })->with('order')->with('product')->get();
            foreach ($order_items as $orderItem) {
                if (is_null($orderItem->product->copartner_id) || $orderItem->product->copartner_id == 0) {
                    $total_dox += ($orderItem->quantity * $orderItem->price);
                } else {
                    $total_sherval += ($orderItem->quantity * $orderItem->price);
                    $diff = 0;
                    if ($orderItem->order->timestamp >= '2019-12-24 00:00:00') {
                        $diff = ($orderItem->product->product_price - $orderItem->product->product_cost);
                        $total_earn += (0.25 * ($orderItem->quantity * $orderItem->product->product_cost)) + $diff;
                    } else {
                        $total_earn += 0.25 * ($orderItem->quantity * $orderItem->price);
                    }
                }
            }
            $total_earn = $total_dox + $total_earn;
            $result[] = ['total_sherval' => $total_sherval, 'total_dox' => $total_dox, 'total_earn' => $total_earn, 'date' => $value->format('Y-m-d'), 'day' => $value->format('l')];

        }
        $title = 'Dox Orders Summary';
        return view('backend.report.orders', compact('title', 'result', 'dates'));
    }
    public function sales(Request $request)
    {
        $weeks = Week::orderBy('id', 'desc')->get();
        $categories = Category::where('status',1)->get();

        $selected_week_id = $request->input('week_id');
        if (!$selected_week_id) {
            $latest_week = Week::latest('id')->first();
            $selected_week_id = $latest_week ? $latest_week->id : null;
        }

        $selected_category_id = $request->input('category_id');

        $selected_week = Week::find($selected_week_id);
        $orders = collect([]);

        if ($selected_week) {
            $query = Order::with(['user', 'items.product'])
                ->whereBetween('timestamp', [$selected_week->start_date, $selected_week->end_date])
                ->has('transactionTo')
                ->whereIn('status', [1, 2]);

            if ($selected_category_id) {
                $query->whereHas('items.product', function ($q) use ($selected_category_id) {
                    $q->where('product_cat', $selected_category_id);
                });
            }

            $orders = $query->get();
        }

        return view('system.reports.sales', compact('weeks', 'categories', 'orders', 'selected_week_id', 'selected_category_id'));
    }
     public function negativeBv()
    {
        $users = \App\Entities\User::whereHas('nodes.bv', function ($q) {
            $q->where('bv_left', '<', 0)
                ->orWhere('bv_right', '<', 0)
                ->orWhere('total_bv_left', '<', 0)
                ->orWhere('total_bv_right', '<', 0);
        })->with(['nodes' => function ($q) {
            $q->whereHas('bv', function ($q2) {
                $q2->where('bv_left', '<', 0)
                    ->orWhere('bv_right', '<', 0)
                    ->orWhere('total_bv_left', '<', 0)
                    ->orWhere('total_bv_right', '<', 0);
            })->with('bv');
        }])->get();

        return view('system.reports.negative_bv', compact('users'));
    }


}
