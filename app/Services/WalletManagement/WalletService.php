<?php

namespace App\Services\WalletManagement;

// Laravel 7 project — Livewire 3 is not compatible; this module uses Controllers + Blade + jQuery.

use App\Entities\Wallet;
use App\Entities\WalletReconciliation;
use App\Entities\WalletTransaction;
use App\Repositories\WalletManagementRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class WalletService
{
    /** @var WalletManagementRepository */
    protected $repository;

    public function __construct(WalletManagementRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getBalance($walletId)
    {
        $result = WalletTransaction::where('wallet_id', $walletId)
            ->selectRaw("COALESCE(SUM(CASE WHEN transaction_type = ? THEN amount WHEN transaction_type = ? THEN -amount ELSE 0 END), 0) as balance", [
                WalletTransaction::TYPE_IN,
                WalletTransaction::TYPE_OUT,
            ])
            ->value('balance');

        return (float) $result;
    }

    public function getTotals($walletId)
    {
        $totals = WalletTransaction::where('wallet_id', $walletId)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN transaction_type = ? THEN amount ELSE 0 END), 0) as total_in,
                COALESCE(SUM(CASE WHEN transaction_type = ? THEN amount ELSE 0 END), 0) as total_out
            ", [WalletTransaction::TYPE_IN, WalletTransaction::TYPE_OUT])
            ->first();

        $lastTransaction = WalletTransaction::where('wallet_id', $walletId)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $totalIn = (float) ($totals->total_in ?? 0);
        $totalOut = (float) ($totals->total_out ?? 0);

        return [
            'balance' => $totalIn - $totalOut,
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'last_transaction' => $lastTransaction,
        ];
    }

    public function getDashboardSummary()
    {
        $wallets = $this->repository->listWithBalances(['status' => Wallet::STATUS_ACTIVE]);

        $byType = [
            Wallet::TYPE_BANK => ['count' => 0, 'balance' => 0.0],
            Wallet::TYPE_EWALLET => ['count' => 0, 'balance' => 0.0],
            Wallet::TYPE_CASH => ['count' => 0, 'balance' => 0.0],
        ];

        $grandTotal = 0.0;
        $activeCount = 0;

        foreach ($wallets as $wallet) {
            $balance = (float) $wallet->balance;
            $grandTotal += $balance;
            $activeCount++;

            if (isset($byType[$wallet->type])) {
                $byType[$wallet->type]['count']++;
                $byType[$wallet->type]['balance'] += $balance;
            }
        }

        $today = Carbon::today()->toDateString();

        $todayStats = WalletTransaction::whereDate('transaction_date', $today)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN transaction_type = ? THEN amount ELSE 0 END), 0) as today_in,
                COALESCE(SUM(CASE WHEN transaction_type = ? THEN amount ELSE 0 END), 0) as today_out
            ", [WalletTransaction::TYPE_IN, WalletTransaction::TYPE_OUT])
            ->first();

        $todayIn = (float) ($todayStats->today_in ?? 0);
        $todayOut = (float) ($todayStats->today_out ?? 0);

        return [
            'by_type' => $byType,
            'grand_total' => $grandTotal,
            'today_in' => $todayIn,
            'today_out' => $todayOut,
            'today_net' => $todayIn - $todayOut,
            'active_count' => $activeCount,
            'wallets' => $wallets,
        ];
    }

    public function createWallet(array $data)
    {
        return DB::transaction(function () use ($data) {
            return Wallet::create([
                'title' => $data['title'],
                'type' => $data['type'],
                'account_number' => $data['account_number'] ?? null,
                'current_status' => $data['current_status'] ?? Wallet::STATUS_ACTIVE,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function updateWallet(Wallet $wallet, array $data)
    {
        return DB::transaction(function () use ($wallet, $data) {
            $wallet->update([
                'title' => $data['title'],
                'type' => $data['type'],
                'account_number' => $data['account_number'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            return $wallet->fresh();
        });
    }

    public function setStatus(Wallet $wallet, $status)
    {
        return DB::transaction(function () use ($wallet, $status) {
            $wallet->update(['current_status' => $status]);

            return $wallet->fresh();
        });
    }

    public function deleteWallet(Wallet $wallet)
    {
        if ($wallet->transactions()->exists()) {
            throw new RuntimeException(__('lang.wm_cannot_delete_has_transactions'));
        }

        return DB::transaction(function () use ($wallet) {
            return $wallet->delete();
        });
    }

    public function recordIn($walletId, $amount, $date, $notes, $userId, $isAdjustment = false)
    {
        return DB::transaction(function () use ($walletId, $amount, $date, $notes, $userId, $isAdjustment) {
            return $this->createTransaction($walletId, WalletTransaction::TYPE_IN, $amount, $date, $notes, $userId, $isAdjustment);
        });
    }

    public function recordOut($walletId, $amount, $date, $notes, $userId, $isAdjustment = false)
    {
        return DB::transaction(function () use ($walletId, $amount, $date, $notes, $userId, $isAdjustment) {
            $balance = $this->getBalance($walletId);

            if ($balance < (float) $amount) {
                throw new InvalidArgumentException(__('lang.wm_insufficient_balance'));
            }

            return $this->createTransaction($walletId, WalletTransaction::TYPE_OUT, $amount, $date, $notes, $userId, $isAdjustment);
        });
    }

    public function reconcile($walletId, $actualBalance, $notes, $userId)
    {
        return DB::transaction(function () use ($walletId, $actualBalance, $notes, $userId) {
            $systemBalance = $this->getBalance($walletId);
            $actualBalance = (float) $actualBalance;
            $difference = round($actualBalance - $systemBalance, 2);

            if ($difference == 0) {
                throw new InvalidArgumentException(__('lang.wm_reconcile_no_difference'));
            }

            $today = Carbon::today()->toDateString();
            $adjustmentNotes = $notes ?: __('lang.wm_reconcile_default_note');

            if ($difference > 0) {
                $transaction = $this->createTransaction($walletId, WalletTransaction::TYPE_IN, $difference, $today, $adjustmentNotes, $userId, true);
            } else {
                $outAmount = abs($difference);
                if ($systemBalance < $outAmount) {
                    throw new InvalidArgumentException(__('lang.wm_insufficient_balance'));
                }
                $transaction = $this->createTransaction($walletId, WalletTransaction::TYPE_OUT, $outAmount, $today, $adjustmentNotes, $userId, true);
            }

            return WalletReconciliation::create([
                'wallet_id' => $walletId,
                'system_balance' => $systemBalance,
                'actual_balance' => $actualBalance,
                'difference' => $difference,
                'adjustment_transaction_id' => $transaction->id,
                'notes' => $notes,
                'created_by' => $userId,
            ]);
        });
    }

    protected function createTransaction($walletId, $type, $amount, $date, $notes, $userId, $isAdjustment = false)
    {
        return WalletTransaction::create([
            'wallet_id' => $walletId,
            'transaction_type' => $type,
            'amount' => $amount,
            'transaction_date' => $date,
            'notes' => $notes,
            'created_by' => $userId,
            'is_adjustment' => $isAdjustment,
        ]);
    }

    public function getWalletStatement($walletId)
    {
        $transactions = WalletTransaction::where('wallet_id', $walletId)
            ->with('creator')
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $runningBalance = 0.0;

        return $transactions->map(function ($transaction) use (&$runningBalance) {
            if ($transaction->transaction_type === WalletTransaction::TYPE_IN) {
                $runningBalance += (float) $transaction->amount;
            } else {
                $runningBalance -= (float) $transaction->amount;
            }

            $transaction->running_balance = round($runningBalance, 2);

            return $transaction;
        });
    }

    public function listWalletsWithBalances(array $filters = [])
    {
        return $this->repository->listWithBalances($filters);
    }
}
