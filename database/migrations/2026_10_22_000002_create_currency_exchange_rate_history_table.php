<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create currency_exchange_rate_history table
 *
 * Keeps historical exchange rates so that past financial operations
 * can always reference the rate that was in effect at the time.
 * Never re-price historical transactions using today's rate.
 */
class CreateCurrencyExchangeRateHistoryTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('currency_exchange_rate_history')) {
            Schema::create('currency_exchange_rate_history', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('currency_id');
                $table->string('currency_code', 10);

                // The rate that was active during [effective_from, effective_to)
                $table->decimal('exchange_rate_to_egp', 18, 6);
                $table->timestamp('effective_from');
                $table->timestamp('effective_to')->nullable()->comment('NULL = still active');

                $table->unsignedInteger('updated_by')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['currency_id', 'effective_from']);
                $table->index('currency_code');
                $table->foreign('currency_id')->references('id')->on('currencies')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('currency_exchange_rate_history');
    }
}
