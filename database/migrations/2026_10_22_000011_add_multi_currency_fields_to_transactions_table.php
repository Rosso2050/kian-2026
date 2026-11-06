<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Add multi-currency fields to transactions table
 *
 * Currently all transactions are implicitly EGP.
 * Per business decision: members' EC wallets are in their group's currency.
 *
 * We add currency tracking WITHOUT changing existing rows (they stay EGP).
 * New rows for non-EGP members will have currency_code set accordingly.
 *
 * CRITICAL: The beneficiary's commission is credited in THEIR currency.
 * The buyer's currency has NO effect on the beneficiary's credited currency.
 */
class AddMultiCurrencyFieldsToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Currency of this transaction's cashAmount
            if (!Schema::hasColumn('transactions', 'currency_code')) {
                $table->string('currency_code', 10)->nullable()->default('EGP')
                    ->after('cashAmount')
                    ->comment('Currency of cashAmount. NULL or EGP = Egyptian Pound (legacy)');
                $table->index('currency_code');
            }

            // Reference amount in EGP for cross-currency reporting
            if (!Schema::hasColumn('transactions', 'cash_amount_egp')) {
                $table->decimal('cash_amount_egp', 15, 4)->nullable()
                    ->after('currency_code')
                    ->comment('cashAmount converted to EGP at transaction time for reporting');
            }

            // The exchange rate used at the moment of this transaction
            if (!Schema::hasColumn('transactions', 'exchange_rate_to_egp')) {
                $table->decimal('exchange_rate_to_egp', 18, 6)->nullable()
                    ->after('cash_amount_egp')
                    ->comment('Rate at transaction time. 1 unit of currency_code = X EGP');
            }

            // The commission plan that produced this transaction (for auditability)
            if (!Schema::hasColumn('transactions', 'commission_plan_id')) {
                $table->unsignedInteger('commission_plan_id')->nullable()
                    ->after('exchange_rate_to_egp')
                    ->comment('Commission plan version that triggered this transaction');
            }

            // Country group of the beneficiary (toId) at transaction time
            if (!Schema::hasColumn('transactions', 'beneficiary_group_id')) {
                $table->unsignedInteger('beneficiary_group_id')->nullable()
                    ->after('commission_plan_id')
                    ->comment('Country group of the beneficiary at time of commission grant');
                $table->index('beneficiary_group_id');
            }
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $columns = [
                'currency_code', 'cash_amount_egp', 'exchange_rate_to_egp',
                'commission_plan_id', 'beneficiary_group_id',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
