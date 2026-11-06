<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

interface WalletManagementRepository extends RepositoryInterface
{
    /**
     * List wallets with computed balance aggregates.
     *
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function listWithBalances(array $filters = []);
}
