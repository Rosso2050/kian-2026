<?php

namespace App\Http\Controllers\Admin;

use App\Entities\CountryGroup;
use App\Entities\FinancialAuditTrail;
use App\Entities\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FinancialAuditManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = FinancialAuditTrail::with(['beneficiary', 'sourceUser', 'countryGroup', 'commissionPlan', 'order'])
            ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('transaction_ref', 'like', "%{$s}%")
                  ->orWhere('notes', 'like', "%{$s}%")
                  ->orWhereHas('beneficiary', function ($uq) use ($s) {
                      $uq->where('fullname', 'like', "%{$s}%")
                         ->orWhere('ref_id', 'like', "%{$s}%")
                         ->orWhere('email', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        if ($request->filled('group_id')) {
            $query->where('country_group_id', $request->group_id);
        }

        if ($request->filled('currency')) {
            $query->where('original_currency', $request->currency);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $records = $query->paginate(25);
        $groups = CountryGroup::all();

        // Calculate summary stats
        $totalOriginal = (clone $query)->sum('original_amount');
        $totalEgpEquivalent = (clone $query)->sum('egp_amount');
        $totalBv = (clone $query)->sum('bv_points');

        return view('system.financial_audit.index', compact('records', 'groups', 'totalOriginal', 'totalEgpEquivalent', 'totalBv'));
    }

    public function show($id)
    {
        $record = FinancialAuditTrail::with(['beneficiary', 'sourceUser', 'countryGroup', 'commissionPlan', 'order', 'relatedAudit', 'reversals'])
            ->findOrFail($id);

        return response()->json([
            'record' => $record,
            'metadata' => $record->metadata,
        ]);
    }
}
