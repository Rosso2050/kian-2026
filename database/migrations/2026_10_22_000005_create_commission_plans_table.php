<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create commission_plans table
 *
 * Each commission plan belongs to one country group and defines:
 *
 * DIRECT COMMISSION:
 *   Per business decision: direct commission = a FIXED AMOUNT in the group's currency.
 *   The beneficiary's group plan determines the amount - regardless of buyer's country/currency.
 *   direct_commission_amount_egp: amount in EGP (for Egypt group)
 *   For other groups: stored in their currency via direct_commission_amount + currency_code.
 *
 *   NOTE: Current system uses DirectCommissionPercent = 0.5 constant.
 *   The plan supports both fixed-amount AND percentage modes:
 *   - direct_commission_type: 'fixed_amount' | 'percentage'
 *   If 'fixed_amount': direct_commission_fixed (in group's wallet currency) applies.
 *   If 'percentage': direct_commission_percent applies (percentage of product_cashback or price).
 *   This preserves the existing Egyptian system behaviour.
 *
 * BINARY COMMISSION:
 *   - bv_per_check: BV units per pair (currently 10 in Egyptian system)
 *   - default_check_amount: default check value in group's wallet currency
 *   - Stations 2-5 with conditions and check amounts (mirrors BinaryPromo table)
 *   - new_member_check_amount: amount for members registered ≤ 2 months ago
 *
 * WALLET CURRENCY:
 *   commission_currency_code: the currency in which commissions are credited.
 *   Per business decision: EC balance is in the member's group currency.
 */
class CreateCommissionPlansTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('commission_plans')) {
            Schema::create('commission_plans', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('country_group_id');
                $table->string('name', 150);
                $table->text('description')->nullable();

                // Internal version tag e.g. 'v1', 'v2-2026-q4'
                $table->string('version_tag', 50)->nullable();

                // Status: draft | active | archived
                $table->string('status', 20)->default('draft');

                // When this version took effect (used for historical lookups)
                $table->timestamp('effective_from')->nullable();
                $table->timestamp('effective_to')->nullable();

                // ─── DIRECT COMMISSION ──────────────────────────────────────
                // Type: 'fixed_amount' (default for new system) or 'percentage'
                $table->string('direct_commission_type', 20)->default('percentage')
                    ->comment('fixed_amount | percentage');

                // Fixed amount in the group wallet currency (used when type=fixed_amount)
                $table->decimal('direct_commission_fixed_amount', 15, 4)->default(0)
                    ->comment('Fixed DC amount in group wallet currency per qualifying purchase');

                // Percentage (used when type=percentage - preserves current 50% logic)
                // 0.5 = 50%, stored as decimal fraction matching current DirectCommissionPercent
                $table->decimal('direct_commission_percent', 8, 6)->default(0.5)
                    ->comment('Decimal fraction: 0.5 = 50%. Matches DirectCommissionPercent constant');

                // Whether to honour product_cashback field override (current behaviour)
                $table->boolean('honour_product_cashback_override')->default(true)
                    ->comment('If true, uses product_cashback field when set (current behaviour)');

                // ─── BINARY COMMISSION ──────────────────────────────────────
                // BV units needed to form one pair (currently 10 in Egyptian system)
                $table->unsignedInteger('bv_per_check')->default(10)
                    ->comment('BV units per binary pair/check');

                // Default check amount in group wallet currency
                $table->decimal('binary_default_check_amount', 15, 4)->default(0);

                // New member bonus check amount (registered ≤ new_member_months months ago)
                $table->decimal('binary_new_member_check_amount', 15, 4)->default(300)
                    ->comment('Amount for new members (e.g. 300 EGP in Egypt group)');

                $table->unsignedTinyInteger('binary_new_member_months')->default(2)
                    ->comment('Number of months a member is considered new');

                // Station tiers (mirrors BinaryPromo stations 2-5)
                $table->decimal('binary_station_2_condition', 15, 4)->default(0);
                $table->decimal('binary_station_2_check_amount', 15, 4)->default(0);
                $table->decimal('binary_station_3_condition', 15, 4)->default(0);
                $table->decimal('binary_station_3_check_amount', 15, 4)->default(0);
                $table->decimal('binary_station_4_condition', 15, 4)->default(0);
                $table->decimal('binary_station_4_check_amount', 15, 4)->default(0);
                $table->decimal('binary_station_5_condition', 15, 4)->default(0);
                $table->decimal('binary_station_5_check_amount', 15, 4)->default(0);

                // ─── ANNUAL RENEWAL ─────────────────────────────────────────
                // Annual renewal fee per active node in group wallet currency
                // (Egypt: 500 EGP currently hardcoded as AnnualRenewFees constant)
                $table->decimal('annual_renewal_fee_per_node', 15, 4)->default(500)
                    ->comment('Annual renewal fee per active node in group wallet currency');

                // ─── AUDIT ──────────────────────────────────────────────────
                $table->unsignedInteger('created_by')->nullable();
                $table->unsignedInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('change_notes')->nullable();

                $table->timestamps();

                $table->foreign('country_group_id')->references('id')->on('country_groups');
                $table->index(['country_group_id', 'status']);
                $table->index('effective_from');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('commission_plans');
    }
}
