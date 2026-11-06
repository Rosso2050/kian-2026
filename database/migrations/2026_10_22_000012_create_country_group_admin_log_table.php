<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create country_group_admin_log table
 *
 * Audit log for all administrative changes to countries, groups, currencies,
 * commission plans, and product pricing.
 */
class CreateCountryGroupAdminLogTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('country_group_admin_log')) {
            Schema::create('country_group_admin_log', function (Blueprint $table) {
                $table->increments('id');

                // What entity was changed
                $table->string('entity_type', 50)
                    ->comment('country | country_group | currency | commission_plan | product_pricing | user_group');

                $table->unsignedInteger('entity_id');

                // Action performed
                $table->string('action', 30)
                    ->comment('created | updated | activated | deactivated | approved | user_group_changed');

                // JSON snapshot of what changed
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();

                // Who did it
                $table->unsignedInteger('admin_id')->nullable();
                $table->string('admin_name', 150)->nullable();

                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['entity_type', 'entity_id']);
                $table->index('admin_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('country_group_admin_log');
    }
}
