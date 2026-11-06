<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinancialAuditTrailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates a unified, auditable financial log table for all monetary,
     * commission, binary balance check, purchase, and refund transactions
     * across all countries and currencies.
     */
    public function up()
    {
        if (!Schema::hasTable('financial_audit_trails')) {
            Schema::create('financial_audit_trails', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('transaction_ref', 64)->unique()->comment('Unique auditable reference (e.g. FAT-YYYYMMDD-XXXXX)');
                $table->unsignedInteger('transaction_id')->nullable()->index()->comment('FK to legacy transactions table if applicable');
                $table->unsignedInteger('beneficiary_id')->nullable()->index()->comment('Beneficiary user id');
                $table->unsignedInteger('source_user_id')->nullable()->index()->comment('Buyer/source user id if applicable');
                $table->unsignedInteger('order_id')->nullable()->index()->comment('Source order id if applicable');

                // Transaction type
                $table->string('transaction_type', 50)->index()->comment('direct_commission, binary_check, package_purchase, product_purchase, refund_reversal, etc.');

                // Original monetary details
                $table->decimal('original_amount', 15, 4)->default(0)->comment('Original amount in original_currency');
                $table->string('original_currency', 10)->default('EGP')->index()->comment('ISO code of original currency');

                // Exchange rate & accounting equivalent in EGP
                $table->decimal('exchange_rate', 18, 6)->nullable()->comment('Historical rate to EGP at transaction time. Null for pure BV');
                $table->string('conversion_direction', 50)->default('FROM_ORIGINAL_TO_EGP')->comment('Direction of conversion');
                $table->decimal('egp_amount', 15, 4)->nullable()->comment('Accounting equivalent in EGP = original_amount * exchange_rate');

                // Commission plan & market context
                $table->unsignedInteger('commission_plan_id')->nullable()->index()->comment('Active commission plan version used');
                $table->unsignedInteger('country_group_id')->nullable()->index()->comment('Beneficiary or market country group id');

                // BV Points (Non-monetary marketing volume unit: 1 BV = 1 BV globally)
                $table->decimal('bv_points', 12, 2)->default(0)->comment('Network marketing volume unit (never converted by currency rates)');

                // Status & Reversals
                $table->string('status', 30)->default('completed')->index()->comment('completed, reversed, pending, cancelled');
                $table->unsignedBigInteger('related_audit_id')->nullable()->index()->comment('Points to original audit record on reversals/refunds');

                // Source of execution
                $table->string('execution_source', 30)->default('order')->comment('order, cron, admin, system');
                $table->unsignedInteger('admin_id')->nullable()->index()->comment('Admin user id if action was administrative');

                $table->text('notes')->nullable()->comment('Human readable description');
                $table->text('metadata')->nullable()->comment('JSON breakdown of calculation formula & snapshot');

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('financial_audit_trails');
    }
}
