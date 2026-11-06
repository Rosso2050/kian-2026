<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Enhance the existing countries table
 *
 * The current countries table has only: id, name (used for delivery address).
 * We add market-management fields without touching existing data.
 *
 * SAFE: All new columns are nullable or have defaults.
 * Existing rows keep functioning exactly as before until admin configures them.
 */
class EnhanceCountriesTable extends Migration
{
    public function up()
    {
        Schema::table('countries', function (Blueprint $table) {
            // ISO 3166-1 alpha-2 code (EG, AE, SA, TN, MA, KW ...)
            if (!Schema::hasColumn('countries', 'iso2')) {
                $table->string('iso2', 2)->nullable()->unique()
                    ->comment('ISO 3166-1 alpha-2 code');
            }

            if (!Schema::hasColumn('countries', 'iso3')) {
                $table->string('iso3', 3)->nullable()
                    ->comment('ISO 3166-1 alpha-3 code');
            }

            // Name in Arabic and English (name column already exists = Arabic name)
            if (!Schema::hasColumn('countries', 'name_en')) {
                $table->string('name_en', 150)->nullable()
                    ->comment('Country name in English');
            }

            // Market group this country belongs to
            if (!Schema::hasColumn('countries', 'country_group_id')) {
                $table->unsignedInteger('country_group_id')->nullable()
                    ->comment('The active market group for this country');
                $table->foreign('country_group_id')
                    ->references('id')->on('country_groups')
                    ->onDelete('set null');
            }

            // Is this country available for market operations?
            if (!Schema::hasColumn('countries', 'is_market_active')) {
                $table->boolean('is_market_active')->default(false)
                    ->comment('Whether this country is enabled as a market destination');
            }

            // Can new members register choosing this country?
            if (!Schema::hasColumn('countries', 'registration_open')) {
                $table->boolean('registration_open')->default(false);
            }

            // Is this the system's default country (for guests / legacy members)?
            if (!Schema::hasColumn('countries', 'is_system_default')) {
                $table->boolean('is_system_default')->default(false)
                    ->comment('Exactly one country should be marked default (Egypt)');
            }

            // Optional local display currency (if different from group currency)
            if (!Schema::hasColumn('countries', 'local_currency_id')) {
                $table->unsignedInteger('local_currency_id')->nullable()
                    ->comment('Local currency shown to users (may differ from group trading currency)');
            }

            if (!Schema::hasColumn('countries', 'timezone')) {
                $table->string('timezone', 60)->nullable()
                    ->comment('e.g. Africa/Cairo, Asia/Dubai');
            }

            if (!Schema::hasColumn('countries', 'phone_prefix')) {
                $table->string('phone_prefix', 10)->nullable()
                    ->comment('e.g. +20 for Egypt');
            }

            if (!Schema::hasColumn('countries', 'sort_order')) {
                $table->unsignedSmallInteger('sort_order')->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('countries', function (Blueprint $table) {
            $columns = [
                'iso2', 'iso3', 'name_en', 'country_group_id',
                'is_market_active', 'registration_open', 'is_system_default',
                'local_currency_id', 'timezone', 'phone_prefix', 'sort_order',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('countries', $col)) {
                    if ($col === 'country_group_id') {
                        $table->dropForeign(['country_group_id']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
}
