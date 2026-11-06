<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create currencies table
 *
 * Each currency record defines:
 *   - ISO 4217 code (unique)
 *   - Display symbol and decimal places
 *   - Exchange rate TO Egyptian Pound (EGP) as reference.
 *
 * Exchange rate direction (documented explicitly to prevent reversal):
 *   egp_value = foreign_amount × exchange_rate_to_egp
 *   foreign_value = egp_amount ÷ exchange_rate_to_egp
 *
 * For EGP itself: exchange_rate_to_egp = 1.000000
 */
class CreateCurrenciesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('currencies')) {
            Schema::create('currencies', function (Blueprint $table) {
                $table->increments('id');

                // ISO 4217 code: EGP, AED, SAR, KWD, TND, USD, etc.
                $table->string('code', 10)->unique()->comment('ISO 4217 currency code');

                $table->string('name_ar', 100)->comment('Currency name in Arabic');
                $table->string('name_en', 100)->comment('Currency name in English');

                // Symbol shown to users (e.g. "ج.م" or "EGP" or "AED")
                $table->string('symbol', 20)->nullable();

                // Whether to show symbol before or after the amount
                $table->enum('symbol_position', ['before', 'after'])->default('before');

                // Number of decimal places for this currency (e.g. KWD=3, JPY=0, EGP=2)
                $table->tinyInteger('decimal_places')->unsigned()->default(2);

                // Thousands separator and decimal separator for display
                $table->string('thousands_separator', 5)->default(',');
                $table->string('decimal_separator', 5)->default('.');

                /**
                 * Exchange rate: how many EGP equals 1 unit of this currency.
                 * EGP: 1.000000
                 * AED: ~13.50
                 * SAR: ~13.20
                 * These are REFERENCE values for admin reports; actual transactional
                 * rates must be snapshotted at the time of each financial operation.
                 */
                $table->decimal('exchange_rate_to_egp', 18, 6)->default(1.000000)
                    ->comment('1 unit of this currency = X EGP. For EGP itself = 1');

                // Timestamp of last rate update (for staleness alerts)
                $table->timestamp('rate_updated_at')->nullable();

                // Optional: who last updated the rate
                $table->unsignedInteger('rate_updated_by')->nullable();

                // Max age (hours) before admin sees a staleness warning
                $table->unsignedInteger('rate_staleness_warning_hours')->default(24);

                $table->boolean('is_active')->default(true);

                // Rounding policy: 'standard' | 'floor' | 'ceil'
                $table->string('rounding_policy', 20)->default('standard');

                $table->timestamps();

                $table->index('code');
                $table->index('is_active');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('currencies');
    }
}
