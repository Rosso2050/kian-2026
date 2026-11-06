<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Add multi-country financial snapshot fields to orders table
 *
 * Every order now captures at the time of purchase:
 *   - buyer_country_group_id: the group the buyer belonged to
 *   - order_currency_code: the currency of the order price
 *   - commission_plan_id: the commission plan snapshot used
 *   - exchange_rate_to_egp: the rate used for EGP reference (if any)
 *   - total_in_egp: reference value in EGP for admin reporting
 *
 * SAFE: All columns nullable; old orders retain NULL (treated as Egypt group).
 */
class AddMultiCountryFieldsToOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'buyer_country_group_id')) {
                $table->unsignedInteger('buyer_country_group_id')->nullable()
                    ->after('country_id')
                    ->comment('Country group of buyer at time of order');
                $table->index('buyer_country_group_id');
            }

            if (!Schema::hasColumn('orders', 'order_currency_code')) {
                $table->string('order_currency_code', 10)->nullable()->default('EGP')
                    ->after('buyer_country_group_id')
                    ->comment('Currency of item prices in this order');
            }

            if (!Schema::hasColumn('orders', 'commission_plan_id')) {
                $table->unsignedInteger('commission_plan_id')->nullable()
                    ->after('order_currency_code')
                    ->comment('Commission plan snapshot ID at order time');
            }

            if (!Schema::hasColumn('orders', 'exchange_rate_to_egp')) {
                $table->decimal('exchange_rate_to_egp', 18, 6)->nullable()
                    ->after('commission_plan_id')
                    ->comment('Exchange rate used for EGP reference at order time');
            }

            if (!Schema::hasColumn('orders', 'order_total')) {
                $table->decimal('order_total', 15, 4)->nullable()
                    ->after('exchange_rate_to_egp')
                    ->comment('Total in order currency');
            }

            if (!Schema::hasColumn('orders', 'order_total_egp')) {
                $table->decimal('order_total_egp', 15, 4)->nullable()
                    ->after('order_total')
                    ->comment('Reference total in EGP for admin reporting');
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'buyer_country_group_id', 'order_currency_code', 'commission_plan_id',
                'exchange_rate_to_egp', 'order_total', 'order_total_egp',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
