<?php

use Illuminate\Database\Seeder;
use App\Entities\Wallet;
use App\Entities\WalletTransaction;
use Carbon\Carbon;

class WalletManagementSeeder extends Seeder
{
    public function run()
    {
        $bank = Wallet::create([
            'title' => 'Main Bank Account',
            'type' => Wallet::TYPE_BANK,
            'account_number' => '1234567890',
            'current_status' => Wallet::STATUS_ACTIVE,
            'notes' => 'Primary company bank account',
        ]);

        $ewallet = Wallet::create([
            'title' => 'Vodafone Cash',
            'type' => Wallet::TYPE_EWALLET,
            'account_number' => '01001234567',
            'current_status' => Wallet::STATUS_ACTIVE,
            'notes' => 'Mobile wallet for daily operations',
        ]);

        $cash = Wallet::create([
            'title' => 'Office Cash Box',
            'type' => Wallet::TYPE_CASH,
            'account_number' => null,
            'current_status' => Wallet::STATUS_ACTIVE,
            'notes' => 'Petty cash',
        ]);

        $this->seedTransactions($bank->id, [
            ['IN', 50000, -30],
            ['IN', 15000, -25],
            ['OUT', 8000, -20],
            ['OUT', 12000, -10],
            ['IN', 25000, -5],
        ]);

        $this->seedTransactions($ewallet->id, [
            ['IN', 5000, -20],
            ['OUT', 1500, -15],
            ['IN', 3000, -10],
            ['OUT', 800, -3],
        ]);

        $this->seedTransactions($cash->id, [
            ['IN', 2000, -15],
            ['OUT', 500, -12],
            ['IN', 1000, -7],
            ['OUT', 300, -2],
            ['IN', 500, -1],
        ]);
    }

    protected function seedTransactions($walletId, array $transactions)
    {
        foreach ($transactions as $row) {
            WalletTransaction::create([
                'wallet_id' => $walletId,
                'transaction_type' => $row[0],
                'amount' => $row[1],
                'transaction_date' => Carbon::today()->addDays($row[2])->toDateString(),
                'notes' => 'Seeded transaction',
                'created_by' => ADMINUID,
                'is_adjustment' => false,
            ]);
        }
    }
}
