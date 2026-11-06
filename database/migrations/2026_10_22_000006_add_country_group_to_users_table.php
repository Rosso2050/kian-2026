<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Add country_group_id to users table
 *
 * Per business decision:
 *   - Each user belongs to exactly one country group.
 *   - The group determines: prices seen, wallet currency, commission plan applied.
 *   - Legacy (Egyptian) users default to Egypt group (set by seed).
 *   - Cannot be changed by the user themselves; admin-only change with audit log.
 *
 * SAFE: nullable with a migration seed that fills existing users after running.
 */
class AddCountryGroupToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'country_group_id')) {
                $table->unsignedInteger('country_group_id')->nullable()
                    ->after('country_id')
                    ->comment('Market group the user belongs to. Determines pricing, currency, and commission plan');
                $table->index('country_group_id');
            }

            // Wallet currency for this user's EC balance
            // Populated from their group's wallet_currency_code at registration time
            if (!Schema::hasColumn('users', 'wallet_currency_code')) {
                $table->string('wallet_currency_code', 10)->nullable()
                    ->after('country_group_id')
                    ->default('EGP')
                    ->comment('Currency code of this user EC wallet balance');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'wallet_currency_code')) {
                $table->dropColumn('wallet_currency_code');
            }
            if (Schema::hasColumn('users', 'country_group_id')) {
                $table->dropIndex(['country_group_id']);
                $table->dropColumn('country_group_id');
            }
        });
    }
}
