<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateThreeDimDirectPromosTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('three_dim_direct_promos')) {
            Schema::create('three_dim_direct_promos', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title')->default('العمولة المباشرة ثلاثية الأبعاد');
                $table->decimal('bonus_level_1_percent', 8, 2)->default(0);
                $table->decimal('bonus_level_2_percent', 8, 2)->default(0);
                $table->decimal('bonus_level_3_percent', 8, 2)->default(0);
                $table->string('bonus_calculation_type', 30)->default('direct_commission'); // direct_commission | package_price
                $table->boolean('grant_immediately')->default(true);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('status')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('three_dim_direct_promo_logs')) {
            Schema::create('three_dim_direct_promo_logs', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('promo_id');
                $table->unsignedInteger('order_id');
                $table->unsignedInteger('buyer_id');
                $table->unsignedInteger('receiver_id');
                $table->unsignedTinyInteger('bonus_level');
                $table->decimal('bonus_percent', 8, 2);
                $table->decimal('calculation_base', 15, 2);
                $table->string('calculation_type', 30);
                $table->decimal('bonus_amount', 15, 2);
                $table->string('wallet_type', 20); // available | pending
                $table->string('affecting', 100)->nullable();
                $table->unsignedInteger('transaction_id')->nullable();
                $table->timestamp('executed_at')->nullable();
                $table->timestamps();

                $table->unique(['order_id', 'bonus_level'], 'tddp_order_level_unique');
                $table->index(['promo_id', 'buyer_id']);
                $table->index('receiver_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('three_dim_direct_promo_logs');
        Schema::dropIfExists('three_dim_direct_promos');
    }
}
