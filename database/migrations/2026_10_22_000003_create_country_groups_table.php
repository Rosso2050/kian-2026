<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create country_groups table
 *
 * A country group defines a market zone. Each group has:
 *   - Its own currency
 *   - Its own commission plan
 *   - Its own product/package pricing
 *   - Its own wallet currency for member balances
 *
 * Countries are linked to exactly one active group.
 * Members are linked to exactly one group (set at registration, changeable by admin).
 */
class CreateCountryGroupsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('country_groups')) {
            Schema::create('country_groups', function (Blueprint $table) {
                $table->increments('id');

                $table->string('name_ar', 150)->comment('Group name in Arabic');
                $table->string('name_en', 150)->comment('Group name in English');
                $table->text('description')->nullable();

                // Unique internal code e.g. 'egypt', 'gulf', 'maghreb'
                $table->string('code', 50)->unique();

                // The unified trading currency for this group
                $table->unsignedInteger('currency_id');
                $table->string('currency_code', 10)->comment('Denormalized for fast lookups');

                // Wallet currency for member EC balances in this group
                // Per business decision: members hold balances in their group's currency.
                $table->unsignedInteger('wallet_currency_id')->nullable()
                    ->comment('Currency of member EC wallet in this group. Defaults to currency_id if null');
                $table->string('wallet_currency_code', 10)->nullable();

                $table->boolean('is_active')->default(true);
                $table->boolean('registration_open')->default(true)
                    ->comment('Whether new members can register in countries of this group');

                // Rounding precision for financial operations in this group
                $table->tinyInteger('amount_decimal_places')->default(2);

                // Default sort order for admin UI
                $table->unsignedSmallInteger('sort_order')->default(0);

                // Notes for admin reference
                $table->text('admin_notes')->nullable();

                $table->unsignedInteger('created_by')->nullable();
                $table->timestamps();

                $table->foreign('currency_id')->references('id')->on('currencies');
                $table->index('code');
                $table->index('is_active');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('country_groups');
    }
}
