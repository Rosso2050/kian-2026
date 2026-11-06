<?php

namespace App\Http\Controllers;

use App\Entities\Order;
use App\Entities\Product;
use App\Entities\Refund;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function index(Request $request)
    {
        $query = Refund::select('order_id', DB::raw('SUM(amount) as total_amount'), DB::raw('MAX(refund_date) as last_refund_date'))
            ->groupBy('order_id')
            ->with('order.user');

        if ($request->has('product_id') && !empty($request->product_id)) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('from_date') && !empty($request->from_date)) {
            $query->whereDate('refund_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && !empty($request->to_date)) {
            $query->whereDate('refund_date', '<=', $request->to_date);
        }

        $refunds = $query->orderBy('last_refund_date', 'desc')->paginate(20);
        $products = Product::all();

        return view('system.refunds.index', compact('refunds', 'products'));
    }

    public function details($order_id)
    {
        $refunds = Refund::where('order_id', $order_id)
            ->with(['user', 'product', 'order', 'node'])
            ->orderBy('refund_date', 'desc')
            ->get();

        return view('system.refunds.details', compact('refunds', 'order_id'));
    }

    /**
     * Monthly breakdown of shop order refunds (refunds table): per order_id, split by
     * refund_type — 10 fee (company income), 8 direct commission reversal, 5 network reversal.
     */
    public function monthlyProfitLoss(Request $request)
    {
        $monthInput = $request->input('month');
        if (!is_string($monthInput) || !preg_match('/^\d{4}-\d{2}$/', $monthInput)) {
            $monthInput = Carbon::now()->format('Y-m');
        }

        try {
            $start = Carbon::createFromFormat('Y-m-d', $monthInput . '-01')->startOfDay();
        } catch (\Exception $e) {
            $monthInput = Carbon::now()->format('Y-m');
            $start = Carbon::createFromFormat('Y-m-d', $monthInput . '-01')->startOfDay();
        }
        $end = (clone $start)->endOfMonth()->endOfDay();

        // System / admin wallet (id=1): exclude from all commission-clawback amounts (types 5, 8).
        $excludeCommissionUserId = 1;

        $rows = Refund::query()
            ->whereBetween('refund_date', [$start, $end])
            ->select('order_id')
            ->selectRaw('SUM(CASE WHEN refund_type = 10 THEN amount ELSE 0 END) as fee_profit')
            ->selectRaw('SUM(CASE WHEN refund_type = 8 AND (user_id IS NULL OR user_id <> ?) THEN amount ELSE 0 END) as direct_commission', [$excludeCommissionUserId])
            ->selectRaw('SUM(CASE WHEN refund_type = 5 AND (user_id IS NULL OR user_id <> ?) THEN amount ELSE 0 END) as network_commission', [$excludeCommissionUserId])
            ->selectRaw('COUNT(*) as entries_count')
            ->selectRaw('MIN(refund_date) as first_refund_at')
            ->selectRaw('MAX(refund_date) as last_refund_at')
            ->groupBy('order_id')
            ->orderByDesc('last_refund_at')
            ->get();

        $orderIds = $rows->pluck('order_id')->unique()->filter()->values();
        $orders = Order::with('user')
            ->whereIn('id', $orderIds)
            ->get()
            ->keyBy('id');

        $grandFee = 0.0;
        $grandDirect = 0.0;
        $grandNetwork = 0.0;
        foreach ($rows as $row) {
            $grandFee += (float) $row->fee_profit;
            $grandDirect += (float) $row->direct_commission;
            $grandNetwork += (float) $row->network_commission;
        }
        $grandCommission = $grandDirect + $grandNetwork;

        // Marketers hit by commission clawback (types 5, 8): if current EC balance is negative, count as loss (once per user for month totals).
        $commissionRefunds = Refund::query()
            ->whereBetween('refund_date', [$start, $end])
            ->whereIn('refund_type', [5, 8])
            ->whereNotNull('user_id')
            ->where('user_id', '<>', $excludeCommissionUserId)
            ->get(['order_id', 'user_id']);

        $orderCommissionUserIds = [];
        $userToOrderIds = [];
        $allCommissionUserIds = [];

        foreach ($commissionRefunds as $cr) {
            $uid = (int) $cr->user_id;
            if ($uid <= 0 || $uid === $excludeCommissionUserId) {
                continue;
            }
            $allCommissionUserIds[] = $uid;
            $oid = (int) $cr->order_id;
            if (!isset($orderCommissionUserIds[$oid])) {
                $orderCommissionUserIds[$oid] = [];
            }
            $orderCommissionUserIds[$oid][$uid] = true;

            if (!isset($userToOrderIds[$uid])) {
                $userToOrderIds[$uid] = [];
            }
            $userToOrderIds[$uid][$oid] = true;
        }

        $allCommissionUserIds = array_values(array_unique($allCommissionUserIds));

        $usersById = $allCommissionUserIds === []
            ? collect()
            : User::whereIn('id', $allCommissionUserIds)->get()->keyBy('id');

        $userEcBalance = [];
        foreach ($allCommissionUserIds as $uid) {
            $user = $usersById->get($uid);
            $userEcBalance[$uid] = $user ? (float) $user->balance('ec') : 0.0;
        }

        $grandNegativeEcLoss = 0.0;
        foreach ($userEcBalance as $bal) {
            if ($bal < 0) {
                $grandNegativeEcLoss += abs($bal);
            }
        }

        $orderNegativeEcLossDisplay = [];
        foreach ($orderCommissionUserIds as $oid => $uidSet) {
            $sum = 0.0;
            foreach (array_keys($uidSet) as $uid) {
                $bal = $userEcBalance[$uid] ?? 0.0;
                if ($bal < 0) {
                    $sum += abs($bal);
                }
            }
            $orderNegativeEcLossDisplay[$oid] = $sum;
        }

        $negativeEcUsers = [];
        foreach ($userEcBalance as $uid => $bal) {
            if ($bal >= 0) {
                continue;
            }
            $u = $usersById->get($uid);
            $negativeEcUsers[] = [
                'user' => $u,
                'ec_balance' => $bal,
                'loss_abs' => abs($bal),
                'order_ids' => isset($userToOrderIds[$uid]) ? array_keys($userToOrderIds[$uid]) : [],
            ];
        }
        usort($negativeEcUsers, static function ($a, $b) {
            return $b['loss_abs'] <=> $a['loss_abs'];
        });

        $grandNetApprox = $grandFee - $grandNegativeEcLoss;

        $eps = 0.000001;
        $rows = $rows->map(static function ($row) use ($orderNegativeEcLossDisplay, $eps) {
            $fee = (float) $row->fee_profit;
            $orderNeg = (float) ($orderNegativeEcLossDisplay[$row->order_id] ?? 0);
            $finalNet = $fee - $orderNeg;
            $row->final_net = $finalNet;
            if ($finalNet > $eps) {
                $row->final_result = 'profit';
            } elseif ($finalNet < -$eps) {
                $row->final_result = 'loss';
            } else {
                $row->final_result = 'neutral';
            }

            return $row;
        });

        $finalProfitCount = $rows->where('final_result', 'profit')->count();
        $finalLossCount = $rows->where('final_result', 'loss')->count();
        $finalNeutralCount = $rows->where('final_result', 'neutral')->count();

        $monthOptions = [];
        $anchor = Carbon::now()->startOfMonth();
        for ($i = 0; $i < 36; $i++) {
            $monthOptions[] = (clone $anchor)->subMonths($i)->format('Y-m');
        }

        return view('system.refunds.monthly_profit_loss', compact(
            'rows',
            'orders',
            'start',
            'end',
            'monthInput',
            'grandFee',
            'grandDirect',
            'grandNetwork',
            'grandCommission',
            'grandNegativeEcLoss',
            'grandNetApprox',
            'orderNegativeEcLossDisplay',
            'negativeEcUsers',
            'finalProfitCount',
            'finalLossCount',
            'finalNeutralCount',
            'monthOptions'
        ));
    }
}
