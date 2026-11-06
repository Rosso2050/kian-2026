<?php

namespace App\Http\Controllers;

use App\Entities\User;
use App\Entities\UserNode;
use App\Entities\Order;
use App\Entities\Transaction;
use App\Entities\Week;
use App\Repositories\NodeBvHistoryRepository;
use App\Services\CommissionCalculator;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CommissionReportController extends Controller
{
    protected $bvHistory;

    public function __construct(NodeBvHistoryRepository $bvHistory)
    {
        $this->bvHistory = $bvHistory;
    }

    public function discrepancy(Request $request)
    {
        $query = UserNode::with(['user', 'bv'])
            ->whereHas('user')
            ->whereHas('bv');

        $weeks = Week::orderBy('id', 'desc')->get();

        // Filter by User
        if ($request->has('user_query') && $request->user_query) {
            $q = $request->user_query;
            $query->whereHas('user', function ($uq) use ($q) {
                $uq->where('ref_id', 'LIKE', "%$q%")
                    ->orWhere('fullname', 'LIKE', "%$q%")
                    ->orWhere('mobile', 'LIKE', "%$q%");
            });
        }

        // Filter by Week (Users who received commission checks in this week)
        if ($request->has('week_id') && $request->week_id) {
            $week = Week::find($request->week_id);
            if ($week) {
                $query->whereHas('transactions', function ($t) use ($week) {
                    $t->whereIn('type', [5, 10])
                        ->whereBetween('timestamp', [$week->start_date, $week->end_date]);
                });
            }
        }

        $reportData = [];
        $totalOverpayment = 0;

        // Optimization: Only run query if filters are applied or export is requested
        if ($request->has('user_query') || $request->has('week_id') || $request->has('export')) {
            $nodes = $query->get();

            foreach ($nodes as $node) {
                $plan = $node->plan;
                $bvBalance = ($plan && isset($plan['bv_balance'])) ? $plan['bv_balance'] : 1;

                // 1. Calculate Total Earned BV
                $totalLeft = $node->bv->total_bv_left;
                $totalRight = $node->bv->total_bv_right;

                // 2. Calculate Total Consumed BV
                $checkCount = Transaction::where('affecting', $node->id)
                    ->whereIn('type', [5, 10])
                    ->count();

                $totalConsumed = $checkCount * $bvBalance;

                // 3. Check Discrepancy (Overpayment)
                $overpaidLeft = $totalConsumed - $totalLeft;
                $overpaidRight = $totalConsumed - $totalRight;

                if ($overpaidLeft > 0 || $overpaidRight > 0) {
                    $discrepancyBv = max($overpaidLeft, $overpaidRight);
                    $checkValue = ($plan && isset($plan['check_value'])) ? $plan['check_value'] : 0;
                    $overpaidChecks = ceil($discrepancyBv / $bvBalance);
                    $overpaidAmount = $overpaidChecks * $checkValue;

                    $totalOverpayment += $overpaidAmount;

                    $lastCheckDate = Transaction::where('affecting', $node->id)
                        ->whereIn('type', [5, 10])
                        ->max('timestamp');

                    $reportData[] = [
                        'user' => $node->user,
                        'node_id' => $node->id,
                        'total_left' => $totalLeft,
                        'total_right' => $totalRight,
                        'total_consumed' => $totalConsumed,
                        'checks_paid' => $checkCount,
                        'bv_balance' => $bvBalance,
                        'discrepancy_bv' => $discrepancyBv,
                        'estimated_overpayment' => $overpaidAmount,
                        'last_check_date' => $lastCheckDate,
                    ];
                }
            }
        }

        // Export to CSV
        if ($request->has('export') && $request->export == 'csv') {
            $filename = "commission_discrepancy_" . date('Y-m-d_H-i') . ".csv";
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $callback = function () use ($reportData) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF");
                fputcsv($file, ['User Ref', 'Name', 'Mobile', 'Node ID', 'BV per Pair', 'Est. Overpayment', 'Last Check Date']);

                foreach ($reportData as $row) {
                    fputcsv($file, [
                        $row['user']->ref_id,
                        $row['user']->fullname,
                        $row['user']->mobile,
                        $row['node_id'],
                        $row['bv_balance'],
                        $row['estimated_overpayment'],
                        $row['last_check_date']
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return view('system.reports.commission_discrepancy', compact('reportData', 'totalOverpayment', 'weeks'));
    }

    public function discrepancyDetails($node_id)
    {
        $node = UserNode::with(['user'])->findOrFail($node_id);
        $plan = $node->plan ?? [];
        $bvBalance = isset($plan['bv_balance']) ? (float)$plan['bv_balance'] : 30.0;
        $checkValue = isset($plan['check_value']) ? (float)$plan['check_value'] : 300.0;

        $weeks = Week::orderBy('start_date')->get();
        $globalStart = $weeks->first() ? $weeks->first()->start_date->copy()->startOfDay() : Carbon::create(2017, 1, 1, 0, 0, 0);
        $rows = [];
        $totalOverpay = 0.0;
        $checksBV = 0;
        foreach ($weeks as $week) {
            $end = $week->end_date->copy();
            $snapshotStart = $globalStart;
            $snapshotEnd = $end->copy();

            // End-of-week BV snapshot using bvLeftRight in the 10-minute window
            try {
                // Use raw BV without spent/morphs, bounded by the week window
                $snapshot = $node->bvLeftRight(true, false, [$snapshotStart, $snapshotEnd], false);
            } catch (\Throwable $e) {
                $snapshot = collect([1 => 0, 2 => 0]);
            }
//get Earn Direction

            $life_bv = $node->bvLeftRight(true, false, [$node->activation->first()->timestamp??$snapshotStart, $snapshotEnd], false);
            $earn_direction = $life_bv[1] < $life_bv[2] ? 1 : 2;


            $endLeftRaw = (float)($snapshot[1] ?? 0);
            $endRightRaw = (float)($snapshot[2] ?? 0);
            $endLeft = max(0.0, $endLeftRaw - $checksBV);
            $endRight = max(0.0, $endRightRaw - $checksBV);
            // Actual checks for this week
            $checksQuery = Transaction::where('affecting', $node->id)
                ->where('type', 5)
                ->where('cashAmount', '>', 0)
                ->whereBetween('timestamp', [$week->start_date, Carbon::parse($week->end_date)->addHours(2)]);
            $paidChecks = (int)$checksQuery->count();
            $actualAmount = round((float)$checksQuery->sum('cashAmount'), 2);

            // Deduct recent checks BV from snapshot to get net end-week BV
            $checksBV += $paidChecks * $bvBalance;


            // Supposed checks amount for this week from net snapshot
            $pairs = (int)floor(($earn_direction == 1 ? $endLeft : $endRight) / $bvBalance);
            $supposedAmount = round($pairs * $checkValue, 2);

            // Overpay = actual - supposed
            $overpay = round($actualAmount - $supposedAmount, 2);
            $totalOverpay += $overpay;

            // Only add weeks with any activity (optional)
            $rows[] = [
                'week' => $week,
                'end_left' => round($endLeft, 2),
                'end_right' => round($endRight, 2),
                'actual_amount' => $actualAmount,
                'supposed_amount' => $supposedAmount,
                'overpay_amount' => $overpay,
            ];
        }


        return view('system.reports.commission_discrepancy_details', [
            'node' => $node,
            'rows' => $rows,
            'totalOverpay' => round($totalOverpay, 2),
        ]);
    }

    public function discrepancyDetailsOrders($node_id)
    {
        $node = UserNode::with(['user', 'children'])->findOrFail($node_id);
        $plan = $node->plan ?? [];
        $bvBalance = isset($plan['bv_balance']) ? (float)$plan['bv_balance'] : 30.0;
        $checkValue = isset($plan['check_value']) ? (float)$plan['check_value'] : 300.0;

        $weeks = Week::orderBy('start_date')->get();

        // Left/Right subtree users
        $leftChild = $node->children()->where('position', 1)->first();
        $rightChild = $node->children()->where('position', 2)->first();
        $leftIds = $leftChild ? $leftChild->descendantsAndSelf()->pluck('id')->toArray() : [];
        $rightIds = $rightChild ? $rightChild->descendantsAndSelf()->pluck('id')->toArray() : [];
        $leftUserIds = $leftIds ? UserNode::whereIn('id', $leftIds)->pluck('uid')->filter()->toArray() : [];
        $rightUserIds = $rightIds ? UserNode::whereIn('id', $rightIds)->pluck('uid')->filter()->toArray() : [];

        $rows = [];
        $totalOverpay = 0.0;

        foreach ($weeks as $week) {
            $start = $week->start_date->endOfDay();
            $end = Carbon::parse($week->end_date->endOfDay())->addHours(6);

            // Earned BV this week (orders) per side
            $leftOrders = $leftUserIds
                ? Order::whereIn('user_id', $leftUserIds)
                    ->whereBetween('timestamp', [$start, $end])
                    ->where('status', 2)
                    ->with('items')
                    ->get()
                : collect();
            $rightOrders = $rightUserIds
                ? Order::whereIn('user_id', $rightUserIds)
                    ->whereBetween('timestamp', [$start, $end])
                    ->where('status', 2)
                    ->with('items')
                    ->get()
                : collect();

            $leftBV = (float)$leftOrders->sum(function ($o) {
                return $o->items->sum(function ($i) {
                    return (float)($i->bv ?? 0) * (int)($i->quantity ?? 0);
                });
            });
            $rightBV = (float)$rightOrders->sum(function ($o) {
                return $o->items->sum(function ($i) {
                    return (float)($i->bv ?? 0) * (int)($i->quantity ?? 0);
                });
            });
            // End-of-week BV snapshot using bvLeftRight in the 10-minute window
            try {
                // Use raw BV without spent/morphs, bounded by the week window
                $snapshot = $node->bvLeftRight(true, false, [$week->start_date, $week->end_date], false);
            } catch (\Throwable $e) {
                $snapshot = collect([1 => 0, 2 => 0]);
            }
            $life_bv = $node->bvLeftRight(true, false, [$node->activation->first()->timestamp??$week->start_date, $week->end_date], false);
            $earn_direction = $life_bv[1] < $life_bv[2] ? 1 : 2;

//            dump('->' . $earn, $snapshot[$earn]);
            // Supposed checks amount from weekly earned BV (no carry)
            $pairs = (int)floor(($earn_direction == 1 ? $leftBV : $rightBV) / $bvBalance);
            $supposedAmount = round($pairs * $checkValue, 2);

            // Actual checks amount this week
            $actualAmount = round((float)Transaction::where('affecting', $node->id)
                ->where('type', 5)
                ->where('cashAmount', '>', 0)
                ->whereBetween('timestamp', [$start, $end])
                ->sum('cashAmount'), 2);

            $overpay = round($actualAmount - $supposedAmount, 2);
            $totalOverpay += $overpay;

            $rows[] = [
                'week' => $week,
                'left_bv' => round($leftBV, 2),
                'right_bv' => round($rightBV, 2),
                'actual_amount' => $actualAmount,
                'supposed_amount' => $supposedAmount,
                'overpay_amount' => $overpay,
            ];
        }

        return view('system.reports.commission_discrepancy_details_orders', [
            'node' => $node,
            'rows' => $rows,
            'bvBalance' => $bvBalance,
            'checkValue' => $checkValue,
            'totalOverpay' => round($totalOverpay, 2),
        ]);
    }

    public function shortfall(Request $request)
    {
        $query = UserNode::with(['user', 'bv'])
            ->whereHas('user')
            ->whereHas('bv');

        $weeks = Week::orderBy('id', 'desc')->get();

        // Filter by User
        if ($request->has('user_query') && $request->user_query) {
            $q = $request->user_query;
            $query->whereHas('user', function ($uq) use ($q) {
                $uq->where('ref_id', 'LIKE', "%$q%")
                    ->orWhere('fullname', 'LIKE', "%$q%")
                    ->orWhere('mobile', 'LIKE', "%$q%");
            });
        }

        // Filter by Week
        if ($request->has('week_id') && $request->week_id) {
            $week = Week::find($request->week_id);
            if ($week) {
                $query->whereHas('bv', function ($b) use ($week) {
                    $b->whereBetween('updated_at', [$week->start_date, $week->end_date]);
                });
            }
        }

        $reportData = [];
        $totalUnderpayment = 0;

        // Optimization: Only run query if filters are applied or export is requested
        if ($request->has('user_query') || $request->has('week_id') || $request->has('export')) {
            $nodes = $query->get();

            foreach ($nodes as $node) {
                $plan = $node->plan;
                $bvBalance = ($plan && isset($plan['bv_balance'])) ? $plan['bv_balance'] : 1;

                // 1. Calculate Total Earned BV
                $totalLeft = $node->bv->total_bv_left;
                $totalRight = $node->bv->total_bv_right;

                // 2. Calculate Total Consumed BV
                $checkCount = Transaction::where('affecting', $node->id)
                    ->whereIn('type', [5, 10])
                    ->count();

                $totalConsumed = $checkCount * $bvBalance;

                // 3. Calculate Unused Balance
                $unusedLeft = $totalLeft - $totalConsumed;
                $unusedRight = $totalRight - $totalConsumed;

                // 4. Check Shortfall
                $minUnused = min($unusedLeft, $unusedRight);

                if ($minUnused >= $bvBalance) {
                    $missedChecks = floor($minUnused / $bvBalance);
                    $checkValue = ($plan && isset($plan['check_value'])) ? $plan['check_value'] : 0;
                    $missedAmount = $missedChecks * $checkValue;

                    $totalUnderpayment += $missedAmount;

                    $reportData[] = [
                        'user' => $node->user,
                        'node_id' => $node->id,
                        'total_left' => $totalLeft,
                        'total_right' => $totalRight,
                        'current_left' => $node->bv->bv_left,
                        'current_right' => $node->bv->bv_right,
                        'calculated_unused_left' => $unusedLeft,
                        'calculated_unused_right' => $unusedRight,
                        'bv_balance' => $bvBalance,
                        'missed_checks' => $missedChecks,
                        'estimated_shortfall' => $missedAmount,
                        'last_activity' => $node->bv->updated_at,
                    ];
                }
            }
        }

        // Export to CSV
        if ($request->has('export') && $request->export == 'csv') {
            $filename = "commission_shortfall_" . date('Y-m-d_H-i') . ".csv";
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $callback = function () use ($reportData) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF");
                fputcsv($file, ['User Ref', 'Name', 'Mobile', 'Node ID', 'Current Left', 'Current Right', 'Calc. Unused Left', 'Calc. Unused Right', 'Missed Checks', 'Est. Shortfall', 'Last Activity']);

                foreach ($reportData as $row) {
                    fputcsv($file, [
                        $row['user']->ref_id,
                        $row['user']->fullname,
                        $row['user']->mobile,
                        $row['node_id'],
                        $row['current_left'],
                        $row['current_right'],
                        $row['calculated_unused_left'],
                        $row['calculated_unused_right'],
                        $row['missed_checks'],
                        $row['estimated_shortfall'],
                        $row['last_activity']
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return view('system.reports.commission_shortfall', compact('reportData', 'totalUnderpayment', 'weeks'));
    }

    public function binaryExtra(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $refId = trim((string) $request->get('ref_id', ''));
        $hasFilter = $request->has('date_from') || $request->has('date_to') || $request->filled('ref_id') || $request->has('export');

        if (!$hasFilter) {
            $currentWeek = Week::thisWeek();
            if ($currentWeek) {
                $dateFrom = $currentWeek->start_date->format('Y-m-d');
                $dateTo = $currentWeek->end_date->format('Y-m-d');
            }
        }

        $rows = [];
        $totals = [
            'extra_checks' => 0,
            'extra_amount' => 0,
            'paid_checks' => 0,
            'paid_amount' => 0,
            'nodes' => 0,
        ];

        if ($dateFrom && $dateTo) {
            $from = Carbon::parse($dateFrom)->startOfDay();
            $to = Carbon::parse($dateTo)->endOfDay();

            $weeks = Week::query()
                ->where('start_date', '<=', $to)
                ->where('end_date', '>=', $from)
                ->orderBy('id')
                ->get();

            $user = $refId !== '' ? User::query()->where('ref_id', $refId)->first() : null;
            $paidInRange = collect();

            if ($user) {
                $paidInRange = Transaction::query()
                    ->where('toId', $user->id)
                    ->where('type', 5)
                    ->where('cashAmount', '>', 0)
                    ->whereBetween('timestamp', [$from, $to])
                    ->where(function ($query) {
                        $query->whereIn('hide', [0, 2])->orWhereNull('hide');
                    })
                    ->get(['id', 'toId', 'affecting', 'cashAmount', 'timestamp']);

                $totals['paid_checks'] = $paidInRange->count();
                $totals['paid_amount'] = (float) $paidInRange->sum('cashAmount');
            }

            if ($user && $paidInRange->isNotEmpty() && $weeks->isNotEmpty()) {
                $nodeIds = $paidInRange->pluck('affecting')->unique()->filter()->values();
                $nodes = UserNode::with(['user', 'children'])
                    ->whereIn('id', $nodeIds)
                    ->get()
                    ->keyBy('id');

                $allPaid = Transaction::query()
                    ->whereIn('affecting', $nodeIds)
                    ->where('type', 5)
                    ->where('cashAmount', '>', 0)
                    ->get(['id', 'affecting', 'cashAmount', 'timestamp']);
                $paidByNode = $allPaid->groupBy('affecting');

                foreach ($paidInRange->groupBy('affecting') as $nodeId => $nodePaidInRange) {
                    $node = $nodes->get($nodeId);
                    if (!$node || !$node->user) {
                        continue;
                    }

                    $bvBalance = (int) ($node->bv_balance ?: 30);
                    if ($bvBalance <= 0) {
                        $bvBalance = 30;
                    }

                    $leftChild = $node->children->firstWhere('position', 1);
                    $rightChild = $node->children->firstWhere('position', 2);
                    $leftSales = $this->subtreeSales($leftChild, $to);
                    $rightSales = $this->subtreeSales($rightChild, $to);
                    $nodePaidAll = $paidByNode->get($nodeId, collect());

                    $earnedFrom = (int) floor(min(
                        $this->sumSalesBv($leftSales, null, $from, false),
                        $this->sumSalesBv($rightSales, null, $from, false)
                    ) / $bvBalance);
                    $paidBefore = $nodePaidAll->filter(function ($transaction) use ($from) {
                        return $transaction->timestamp < $from;
                    })->count();
                    $carry = max(0, $earnedFrom - $paidBefore);

                    foreach ($weeks as $week) {
                        $weekStart = Carbon::parse($week->start_date);
                        $weekEnd = Carbon::parse($week->end_date);
                        $paidThisWeek = $nodePaidInRange->filter(function ($transaction) use ($week, $weeks) {
                            return $this->assignWeekId($transaction->timestamp, $weeks) === (int) $week->id;
                        });
                        $paidCount = $paidThisWeek->count();
                        $paidAmount = (float) $paidThisWeek->sum('cashAmount');
                        $weekLeftBv = $this->sumSalesBvForWeek($leftSales, $week, $weeks, $from, $to);
                        $weekRightBv = $this->sumSalesBvForWeek($rightSales, $week, $weeks, $from, $to);
                        $earnedStart = (int) floor(min(
                            $this->sumSalesBv($leftSales, null, $weekStart, false),
                            $this->sumSalesBv($rightSales, null, $weekStart, false)
                        ) / $bvBalance);
                        $earnedEnd = (int) floor(min(
                            $this->sumSalesBv($leftSales, null, $weekEnd, true),
                            $this->sumSalesBv($rightSales, null, $weekEnd, true)
                        ) / $bvBalance);
                        $newPairs = max(0, $earnedEnd - $earnedStart);
                        $calc = CommissionCalculator::extraFromCarry($paidCount, $carry, $newPairs);
                        $carry = $calc['carry'];

                        if ($calc['extra'] <= 0) {
                            continue;
                        }

                        $checkValue = $paidCount > 0 ? ($paidAmount / $paidCount) : 0;
                        $extraAmount = min($paidAmount, round($calc['extra'] * $checkValue, 2));

                        $rows[] = [
                            'ref_id' => $node->user->ref_id,
                            'fullname' => $node->user->fullname,
                            'mobile' => $node->user->mobile,
                            'user_id' => $node->user->id,
                            'week_id' => $week->id,
                            'week_name' => $week->name,
                            'node_id' => $node->id,
                            'node_name' => '00' . $node->name,
                            'week_left_bv' => $weekLeftBv,
                            'week_right_bv' => $weekRightBv,
                            'paid_checks' => $paidCount,
                            'allowed_checks' => $calc['allowed'],
                            'extra_checks' => $calc['extra'],
                            'extra_amount' => $extraAmount,
                            'check_value' => $checkValue,
                        ];
                        $totals['extra_checks'] += $calc['extra'];
                        $totals['extra_amount'] += $extraAmount;
                    }
                }

                if ($totals['extra_checks'] > $totals['paid_checks']) {
                    $totals['extra_checks'] = $totals['paid_checks'];
                }
                if ($totals['extra_amount'] > $totals['paid_amount']) {
                    $totals['extra_amount'] = $totals['paid_amount'];
                }

                $totals['nodes'] = collect($rows)->pluck('node_id')->unique()->count();
                usort($rows, function ($a, $b) {
                    if ($a['week_id'] === $b['week_id']) {
                        return $b['extra_checks'] <=> $a['extra_checks'];
                    }
                    return $b['week_id'] <=> $a['week_id'];
                });
            }
        }

        if ($request->get('export') === 'csv') {
            $filename = 'binary_extra_checks_' . date('Y-m-d_H-i') . '.csv';
            $headers = [
                'Content-type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename=' . $filename,
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ];

            $callback = function () use ($rows) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF");
                fputcsv($file, ['Ref ID', 'Name', 'Week', 'Node', 'Left Sales BV', 'Right Sales BV', 'Paid Checks', 'Supposed Checks', 'Extra Checks', 'Extra Amount']);
                foreach ($rows as $row) {
                    fputcsv($file, [
                        $row['ref_id'],
                        $row['fullname'],
                        $row['week_name'],
                        $row['node_name'],
                        $row['week_left_bv'],
                        $row['week_right_bv'],
                        $row['paid_checks'],
                        $row['allowed_checks'],
                        $row['extra_checks'],
                        $row['extra_amount'],
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return view('system.reports.binary_extra_checks', compact('rows', 'totals', 'dateFrom', 'dateTo', 'refId'));
    }

    protected function assignWeekId($timestamp, $weeks)
    {
        $ts = Carbon::parse($timestamp);
        foreach ($weeks as $week) {
            $start = Carbon::parse($week->start_date);
            $end = Carbon::parse($week->end_date);
            if ($ts->gt($start) && $ts->lte($end)) {
                return (int) $week->id;
            }
        }
        foreach ($weeks as $week) {
            $start = Carbon::parse($week->start_date);
            $end = Carbon::parse($week->end_date);
            if ($ts->gte($start) && $ts->lte($end)) {
                return (int) $week->id;
            }
        }

        return null;
    }

    protected function sumSalesBvForWeek($sales, $week, $weeks, $from, $to)
    {
        return (float) $sales->sum(function ($row) use ($week, $weeks, $from, $to) {
            $timestamp = Carbon::parse($row->timestamp);
            if ($timestamp->lt($from) || $timestamp->gt($to)) {
                return 0;
            }
            if ($this->assignWeekId($timestamp, $weeks) !== (int) $week->id) {
                return 0;
            }

            return abs((float) $row->BvAmount);
        });
    }

    protected function subtreeSales($child, $until)
    {
        if (!$child) {
            return collect();
        }

        return collect(DB::table('transactions')
            ->join('tree', 'tree.uid', '=', 'transactions.fromId')
            ->where('tree.type', 1)
            ->whereBetween('tree.lft', [(int) $child->lft, (int) $child->rght])
            ->whereIn('transactions.type', [3, 6])
            ->where('transactions.timestamp', '<=', $until)
            ->get(['transactions.timestamp', 'transactions.BvAmount']));
    }

    protected function sumSalesBv($sales, $from, $to, $toInclusive = true)
    {
        return (float) $sales->sum(function ($row) use ($from, $to, $toInclusive) {
            $timestamp = Carbon::parse($row->timestamp);
            if ($from && $timestamp < $from) {
                return 0;
            }
            if ($to) {
                if ($toInclusive && $timestamp > $to) {
                    return 0;
                }
                if (!$toInclusive && $timestamp >= $to) {
                    return 0;
                }
            }

            return abs((float) $row->BvAmount);
        });
    }
}
