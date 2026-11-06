<?php

namespace App\Http\Controllers;

use App\Entities\Transaction;
use App\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{
    const TYPE = 1;

    public function index(Request $request)
    {
        $query = Transaction::query()
            ->with(['fromUser:id,ref_id,fullname,mobile', 'to:id,ref_id,fullname,mobile'])
            ->where('type', self::TYPE)
            ->orderByDesc('id');

        if ($request->filled('from_user')) {
            $term = trim((string) $request->get('from_user'));
            $query->whereHas('fromUser', function ($q) use ($term) {
                $q->where('ref_id', 'like', '%' . $term . '%')
                    ->orWhere('mobile', 'like', '%' . $term . '%')
                    ->orWhere('fullname', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('to_user')) {
            $term = trim((string) $request->get('to_user'));
            $query->whereHas('to', function ($q) use ($term) {
                $q->where('ref_id', 'like', '%' . $term . '%')
                    ->orWhere('mobile', 'like', '%' . $term . '%')
                    ->orWhere('fullname', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('from_id')) {
            $query->where('fromId', (int) $request->get('from_id'));
        }

        if ($request->filled('to_id')) {
            $query->where('toId', (int) $request->get('to_id'));
        }

        if ($request->filled('affecting')) {
            $query->where('affecting', 'like', '%' . $request->get('affecting') . '%');
        }

        if ($request->filled('trans_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('id', $request->get('trans_id'))
                    ->orWhere('transId', 'like', '%' . $request->get('trans_id') . '%');
            });
        }

        if ($request->filled('amount_min')) {
            $query->where('cashAmount', '>=', (float) $request->get('amount_min'));
        }

        if ($request->filled('amount_max')) {
            $query->where('cashAmount', '<=', (float) $request->get('amount_max'));
        }

        if ($request->filled('date_from')) {
            $query->where('timestamp', '>=', $request->get('date_from') . ' 00:00:00');
        }

        if ($request->filled('date_to')) {
            $query->where('timestamp', '<=', $request->get('date_to') . ' 23:59:59');
        }

        if ($request->filled('hide') && $request->get('hide') !== '') {
            $query->where('hide', (int) $request->get('hide'));
        }

        $totals = [
            'count' => (clone $query)->count(),
            'amount' => (float) (clone $query)->sum('cashAmount'),
        ];

        $transfers = $query->paginate(30)->appends($request->query());

        return view('system.transfers.index', compact('transfers', 'totals'));
    }

    public function create()
    {
        $transfer = null;
        return view('system.transfers.form', compact('transfer'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Transaction::create([
            'transId' => generateRandomString(10),
            'fromId' => $data['fromId'],
            'toId' => $data['toId'],
            'type' => self::TYPE,
            'cashAmount' => $data['cashAmount'],
            'BvAmount' => $data['BvAmount'],
            'affecting' => $data['affecting'],
            'hide' => $data['hide'],
            'category_id' => null,
        ]);

        return redirect()
            ->route('admin.transfers.index')
            ->with('flash_message', __('lang.transfer_created'));
    }

    public function edit($id)
    {
        $transfer = Transaction::where('type', self::TYPE)->findOrFail($id);
        return view('system.transfers.form', compact('transfer'));
    }

    public function update(Request $request, $id)
    {
        $transfer = Transaction::where('type', self::TYPE)->findOrFail($id);
        $data = $this->validated($request);

        $transfer->fromId = $data['fromId'];
        $transfer->toId = $data['toId'];
        $transfer->cashAmount = $data['cashAmount'];
        $transfer->BvAmount = $data['BvAmount'];
        $transfer->affecting = $data['affecting'];
        $transfer->hide = $data['hide'];
        $transfer->save();

        return redirect()
            ->route('admin.transfers.index')
            ->with('flash_message', __('lang.transfer_updated'));
    }

    public function destroy($id)
    {
        $transfer = Transaction::where('type', self::TYPE)->findOrFail($id);
        $transfer->delete();

        return redirect()
            ->route('admin.transfers.index')
            ->with('flash_message', __('lang.transfer_deleted'));
    }

    /**
     * Select2 AJAX: search users by ref_id or mobile.
     */
    public function searchUsers(Request $request)
    {
        $term = trim((string) $request->get('q', $request->get('term', '')));
        if (mb_strlen($term) < 1) {
            return response()->json(['results' => []]);
        }

        $results = [];

        if ($term === '0'
            || stripos($term, 'system') !== false
            || mb_strpos($term, 'نظام') !== false
            || mb_strpos($term, 'سيستم') !== false
        ) {
            $results[] = [
                'id' => 0,
                'text' => '0 — System — النظام',
            ];
        }

        $users = User::query()
            ->where(function ($q) use ($term) {
                $q->where('ref_id', 'like', '%' . $term . '%')
                    ->orWhere('mobile', 'like', '%' . $term . '%')
                    ->orWhere('fullname', 'like', '%' . $term . '%');
            })
            ->orderBy('ref_id')
            ->limit(20)
            ->get(['id', 'ref_id', 'fullname', 'mobile']);

        foreach ($users as $user) {
            $results[] = [
                'id' => $user->id,
                'text' => sprintf(
                    '%s — %s — %s',
                    $user->ref_id,
                    $user->mobile ?: '-',
                    $user->fullname ?: '-'
                ),
            ];
        }

        return response()->json(['results' => $results]);
    }

    /**
     * @param Request $request
     * @return array
     * @throws ValidationException
     */
    protected function validated(Request $request)
    {
        $data = $this->validate($request, [
            'fromId' => 'required|integer|min:0',
            'toId' => 'required|integer|min:0',
            'cashAmount' => 'required|numeric',
            'BvAmount' => 'nullable|numeric',
            'affecting' => 'nullable|string|max:255',
            'hide' => 'nullable|integer|in:0,1,2',
        ]);

        $fromId = (int) $data['fromId'];
        $toId = (int) $data['toId'];

        if ($fromId === $toId) {
            throw ValidationException::withMessages([
                'toId' => [__('lang.transfer_same_user')],
            ]);
        }

        if ($fromId > 0 && !User::where('id', $fromId)->exists()) {
            throw ValidationException::withMessages([
                'fromId' => [__('lang.transfer_invalid_from')],
            ]);
        }

        if ($toId > 0 && !User::where('id', $toId)->exists()) {
            throw ValidationException::withMessages([
                'toId' => [__('lang.transfer_invalid_to')],
            ]);
        }

        return [
            'fromId' => $fromId,
            'toId' => $toId,
            'cashAmount' => (float) $data['cashAmount'],
            'BvAmount' => (float) ($data['BvAmount'] ?? 0),
            'affecting' => !empty($data['affecting']) ? $data['affecting'] : null,
            'hide' => (int) ($data['hide'] ?? 0),
        ];
    }
}
