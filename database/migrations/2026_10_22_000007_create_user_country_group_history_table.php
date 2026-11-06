<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create user_country_group_history table
 *
 * Tracks every change to a user's country_group_id for full audit trail.
 * Historical commission calculations reference this table to determine
 * which group (and thus which plan) applied at the time of each operation.
 */
class CreateUserCountryGroupHistoryTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('user_country_group_history')) {
            Schema::create('user_country_group_history', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id');

                $table->unsignedInteger('old_country_group_id')->nullable();
                $table->string('old_country_group_code', 50)->nullable();
                $table->string('old_wallet_currency_code', 10)->nullable();

                $table->unsignedInteger('new_country_group_id');
                $table->string('new_country_group_code', 50);
                $table->string('new_wallet_currency_code', 10)->nullable();

                // When the new group takes effect for future operations
                $table->timestamp('effective_from');

                // Admin who made the change
                $table->unsignedInteger('changed_by')->nullable();
                $table->text('reason')->nullable();

                // Whether this was a bulk migration (system seed) or manual admin action
                $table->string('change_source', 30)->default('admin')
                    ->comment('admin | system_migration | registration');

                $table->timestamps();

                $table->index(['user_id', 'effective_from']);
                $table->index('new_country_group_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('user_country_group_history');
    }
}
