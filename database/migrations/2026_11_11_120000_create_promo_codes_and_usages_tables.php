<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromoCodesAndUsagesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('promo_codes')) {
            Schema::create('promo_codes', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('code')->unique()->index();
                $table->string('title');
                $table->text('description')->nullable();
                $table->unsignedInteger('country_group_id')->nullable()->index()->comment('Target country group. Null means all country groups');
                $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
                $table->decimal('discount_value', 10, 2)->default(0);
                $table->decimal('max_discount', 10, 2)->nullable();
                $table->decimal('min_order_total', 10, 2)->default(0);
                $table->dateTime('start_date')->nullable();
                $table->dateTime('end_date')->nullable();
                $table->integer('usage_limit')->nullable();
                $table->integer('usage_limit_per_user')->default(1);
                $table->integer('times_used')->default(0);
                $table->text('payment_methods')->nullable();
                $table->string('category_scope', 20)->default('all');
                $table->text('category_ids')->nullable();
                $table->boolean('is_featured')->default(0)->index();
                $table->string('featured_badge')->nullable();
                $table->string('featured_image')->nullable();
                $table->boolean('status')->default(1)->index();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->softDeletes();
                $table->timestamps();

                $table->foreign('country_group_id')->references('id')->on('country_groups')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('promo_code_usages')) {
            Schema::create('promo_code_usages', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('promo_code_id')->index();
                $table->unsignedInteger('country_group_id')->nullable()->index();
                $table->unsignedBigInteger('order_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('code')->index();
                $table->decimal('order_total_before', 10, 2)->default(0);
                $table->decimal('discount_amount', 10, 2)->default(0);
                $table->decimal('order_total_after', 10, 2)->default(0);
                $table->string('payment_method')->nullable();
                $table->timestamps();

                $table->foreign('country_group_id')->references('id')->on('country_groups')->onDelete('set null');
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'promo_code_id')) {
                    $table->unsignedBigInteger('promo_code_id')->nullable()->after('status');
                }
                if (!Schema::hasColumn('orders', 'promo_code')) {
                    $table->string('promo_code')->nullable()->after('promo_code_id');
                }
                if (!Schema::hasColumn('orders', 'discount_amount')) {
                    $table->decimal('discount_amount', 10, 2)->default(0)->after('promo_code');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'discount_amount')) {
                    $table->dropColumn('discount_amount');
                }
                if (Schema::hasColumn('orders', 'promo_code')) {
                    $table->dropColumn('promo_code');
                }
                if (Schema::hasColumn('orders', 'promo_code_id')) {
                    $table->dropColumn('promo_code_id');
                }
            });
        }

        Schema::dropIfExists('promo_code_usages');
        Schema::dropIfExists('promo_codes');
    }
}
