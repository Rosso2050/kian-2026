<?php

namespace App\Http\Controllers;

use App\Entities\FawaterkPayment;
use Illuminate\Http\Request;

class FawaterkPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = FawaterkPayment::with(['user', 'order'])->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('user')) {
            $term = trim((string) $request->get('user'));
            $query->whereHas('user', function ($q) use ($term) {
                $q->where('ref_id', 'like', '%' . $term . '%')
                    ->orWhere('fullname', 'like', '%' . $term . '%')
                    ->orWhere('mobile', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('invoice_id')) {
            $query->where('invoice_id', 'like', '%' . $request->get('invoice_id') . '%');
        }

        if ($request->filled('intent_key')) {
            $query->where('intent_key', 'like', '%' . $request->get('intent_key') . '%');
        }

        if ($request->filled('reference_number')) {
            $query->where('reference_number', 'like', '%' . $request->get('reference_number') . '%');
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->get('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->get('to_date'));
        }

        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', (float) $request->get('amount_min'));
        }

        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', (float) $request->get('amount_max'));
        }

        $totals = [
            'count' => (clone $query)->count(),
            'amount' => (float) (clone $query)->sum('amount'),
            'paid_amount' => (float) (clone $query)->where('status', 'paid')->sum('amount'),
        ];

        $payments = $query->paginate(30)->appends($request->query());

        return view('system.fawaterk.index', compact('payments', 'totals'));
    }

    public function show($id)
    {
        $payment = FawaterkPayment::with(['user', 'order.items.product'])->findOrFail($id);
        return view('system.fawaterk.show', compact('payment'));
    }
}
