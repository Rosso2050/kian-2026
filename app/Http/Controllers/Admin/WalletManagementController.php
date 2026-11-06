<?php

namespace App\Http\Controllers\Admin;

use App\Entities\Wallet;
use App\Http\Controllers\Controller;
use App\Services\WalletManagement\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use RuntimeException;

class WalletManagementController extends Controller
{
    /** @var WalletService */
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function dashboard()
    {
        $summary = $this->walletService->getDashboardSummary();

        return view('system.wallet_management.dashboard', [
            'summary' => $summary,
            'title' => __('lang.wm_dashboard'),
        ]);
    }

    public function index(Request $request)
    {
        $filters = [
            'type' => $request->get('type'),
            'status' => $request->get('status'),
            'search' => $request->get('search'),
        ];

        $wallets = $this->walletService->listWalletsWithBalances($filters);

        return view('system.wallet_management.wallets.index', [
            'wallets' => $wallets,
            'filters' => $filters,
            'title' => __('lang.wm_wallets'),
        ]);
    }

    public function create()
    {
        return view('system.wallet_management.wallets.create', [
            'title' => __('lang.wm_wallet_create'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateWallet($request);

        $this->walletService->createWallet($data);

        return redirect()->route('admin.wallets.list')
            ->with('wm_success', __('lang.wm_wallet_created'));
    }

    public function show($id)
    {
        $wallet = Wallet::findOrFail($id);
        $totals = $this->walletService->getTotals($id);
        $statement = $this->walletService->getWalletStatement($id);

        return view('system.wallet_management.wallets.show', [
            'wallet' => $wallet,
            'totals' => $totals,
            'statement' => $statement,
            'title' => $wallet->title,
        ]);
    }

    public function edit($id)
    {
        $wallet = Wallet::findOrFail($id);

        return view('system.wallet_management.wallets.edit', [
            'wallet' => $wallet,
            'title' => __('lang.wm_wallet_edit'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $wallet = Wallet::findOrFail($id);
        $data = $this->validateWallet($request, false);

        $this->walletService->updateWallet($wallet, $data);

        return redirect()->route('admin.wallets.list')
            ->with('wm_success', __('lang.wm_wallet_updated'));
    }

    public function activate($id)
    {
        $wallet = Wallet::findOrFail($id);
        $this->walletService->setStatus($wallet, Wallet::STATUS_ACTIVE);

        return redirect()->back()->with('wm_success', __('lang.wm_wallet_activated'));
    }

    public function deactivate($id)
    {
        $wallet = Wallet::findOrFail($id);
        $this->walletService->setStatus($wallet, Wallet::STATUS_INACTIVE);

        return redirect()->back()->with('wm_success', __('lang.wm_wallet_deactivated'));
    }

    public function destroy($id)
    {
        $wallet = Wallet::findOrFail($id);

        try {
            $this->walletService->deleteWallet($wallet);
        } catch (RuntimeException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('admin.wallets.list')
            ->with('wm_success', __('lang.wm_wallet_deleted'));
    }

    public function incomeCreate(Request $request)
    {
        $wallets = Wallet::where('current_status', Wallet::STATUS_ACTIVE)->orderBy('title')->get();
        $selectedWalletId = old('wallet_id', $request->session()->get('wm_selected_wallet_id'));

        return view('system.wallet_management.income', [
            'wallets' => $wallets,
            'selectedWalletId' => $selectedWalletId,
            'title' => __('lang.wm_income'),
        ]);
    }

    public function incomeStore(Request $request)
    {
        $data = $this->validateTransaction($request);

        try {
            $this->walletService->recordIn(
                $data['wallet_id'],
                $data['amount'],
                $data['transaction_date'],
                $data['notes'] ?? null,
                Auth::id()
            );
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        $request->session()->put('wm_selected_wallet_id', $data['wallet_id']);

        return redirect()->route('admin.wallets.income.create')
            ->withInput(['wallet_id' => $data['wallet_id'], 'transaction_date' => $data['transaction_date']])
            ->with('wm_success', __('lang.wm_income_recorded'))
            ->with('wm_clear_amount', true);
    }

    public function outcomeCreate(Request $request)
    {
        $wallets = Wallet::where('current_status', Wallet::STATUS_ACTIVE)->orderBy('title')->get();
        $selectedWalletId = old('wallet_id', $request->session()->get('wm_selected_wallet_id'));

        return view('system.wallet_management.outcome', [
            'wallets' => $wallets,
            'selectedWalletId' => $selectedWalletId,
            'title' => __('lang.wm_outcome'),
        ]);
    }

    public function outcomeStore(Request $request)
    {
        $data = $this->validateTransaction($request);

        try {
            $this->walletService->recordOut(
                $data['wallet_id'],
                $data['amount'],
                $data['transaction_date'],
                $data['notes'] ?? null,
                Auth::id()
            );
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        $request->session()->put('wm_selected_wallet_id', $data['wallet_id']);

        return redirect()->route('admin.wallets.outcome.create')
            ->withInput(['wallet_id' => $data['wallet_id'], 'transaction_date' => $data['transaction_date']])
            ->with('wm_success', __('lang.wm_outcome_recorded'))
            ->with('wm_clear_amount', true);
    }

    public function report(Request $request)
    {
        $filters = [
            'type' => $request->get('type'),
            'status' => $request->get('status'),
            'search' => $request->get('search'),
        ];

        $wallets = $this->walletService->listWalletsWithBalances($filters);
        $grandTotal = $wallets->sum('balance');

        return view('system.wallet_management.report', [
            'wallets' => $wallets,
            'filters' => $filters,
            'grandTotal' => $grandTotal,
            'title' => __('lang.wm_report'),
        ]);
    }

    public function reconcileStore(Request $request, $id)
    {
        $request->validate([
            'actual_balance' => 'required|numeric',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->walletService->reconcile(
                $id,
                $request->actual_balance,
                $request->notes,
                Auth::id()
            );
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('admin.wallets.report')
            ->with('wm_success', __('lang.wm_reconcile_success'));
    }

    public function walletSummaryJson($id)
    {
        $wallet = Wallet::findOrFail($id);
        $totals = $this->walletService->getTotals($id);

        return response()->json([
            'wallet' => [
                'id' => $wallet->id,
                'title' => $wallet->title,
                'type' => $wallet->type,
                'type_label' => $wallet->type_label,
            ],
            'balance' => $totals['balance'],
            'total_in' => $totals['total_in'],
            'total_out' => $totals['total_out'],
            'last_transaction' => $totals['last_transaction']
                ? $totals['last_transaction']->transaction_date->format('Y-m-d')
                : null,
        ]);
    }

    protected function validateWallet(Request $request, $requireStatus = true)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', Wallet::types()),
            'account_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ];

        if ($requireStatus) {
            $rules['current_status'] = 'nullable|in:' . implode(',', Wallet::statuses());
        }

        return $request->validate($rules);
    }

    protected function validateTransaction(Request $request)
    {
        return $request->validate([
            'wallet_id' => 'required|exists:wallets,id',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);
    }
}
