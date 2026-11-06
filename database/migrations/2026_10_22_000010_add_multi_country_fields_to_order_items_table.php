<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Add multi-country snapshot fields to order_items table
 *
 * Each order item captures the price and currency at purchase time.
 * This prevents price changes from affecting historical records.
 */
class AddMultiCountryFieldsToOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Currency of this item's price at purchase time
            if (!Schema::hasColumn('order_items', 'currency_code')) {
                $table->string('currency_code', 10)->nullable()->default('EGP')
                    ->after('price')
                    ->comment('Currency of price at purchase time');
            }

            // Reference price in EGP for admin reporting
            if (!Schema::hasColumn('order_items', 'price_egp')) {
                $table->decimal('price_egp', 15, 4)->nullable()
                    ->after('currency_code')
                    ->comment('Price converted to EGP reference at purchase time');
            }

            // The group pricing snapshot ID (references product_group_pricing)
            if (!Schema::hasColumn('order_items', 'group_pricing_id')) {
                $table->unsignedInteger('group_pricing_id')->nullable()
                    ->after('price_egp')
                    ->comment('Reference to product_group_pricing row used at purchase');
            }

            // BV earned from this item (may differ from product default if group-specific)
            if (!Schema::hasColumn('order_items', 'bv_earned')) {
                $table->decimal('bv_earned', 10, 4)->nullable()
                    ->after('bv')
                    ->comment('Actual BV/points granted for this item at purchase time');
            }
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $columns = ['currency_code', 'price_egp', 'group_pricing_id', 'bv_earned'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('order_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
