<?php

namespace App\Repositories;

use App\Entities\Wallet;
use Prettus\Repository\Eloquent\BaseRepository;

class WalletManagementRepositoryEloquent extends BaseRepository implements WalletManagementRepository
{
    public function model()
    {
        return Wallet::class;
    }

    public function listWithBalances(array $filters = [])
    {
        $balanceSubquery = "(SELECT COALESCE(SUM(CASE WHEN wt.transaction_type = 'IN' THEN wt.amount WHEN wt.transaction_type = 'OUT' THEN -wt.amount ELSE 0 END), 0) FROM wallet_transactions wt WHERE wt.wallet_id = wallets.id)";

        $query = $this->model->newQuery()
            ->select('wallets.*')
            ->selectRaw("{$balanceSubquery} as balance")
            ->selectRaw("(SELECT COALESCE(SUM(wt.amount), 0) FROM wallet_transactions wt WHERE wt.wallet_id = wallets.id AND wt.transaction_type = 'IN') as total_in")
            ->selectRaw("(SELECT COALESCE(SUM(wt.amount), 0) FROM wallet_transactions wt WHERE wt.wallet_id = wallets.id AND wt.transaction_type = 'OUT') as total_out")
            ->selectRaw("(SELECT wt.transaction_date FROM wallet_transactions wt WHERE wt.wallet_id = wallets.id ORDER BY wt.transaction_date DESC, wt.id DESC LIMIT 1) as last_transaction_date")
            ->selectRaw("(SELECT wt.transaction_type FROM wallet_transactions wt WHERE wt.wallet_id = wallets.id ORDER BY wt.transaction_date DESC, wt.id DESC LIMIT 1) as last_transaction_type")
            ->selectRaw("(SELECT wt.amount FROM wallet_transactions wt WHERE wt.wallet_id = wallets.id ORDER BY wt.transaction_date DESC, wt.id DESC LIMIT 1) as last_transaction_amount");

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['status'])) {
            $query->where('current_status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('account_number', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('title')->get();
    }
}
