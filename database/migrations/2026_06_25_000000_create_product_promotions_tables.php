<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateProductPromotionsTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'basic_price')) {
                    $table->decimal('basic_price', 12, 2)->nullable()->after('product_price');
                }
                if (!Schema::hasColumn('products', 'basic_cashback')) {
                    $table->decimal('basic_cashback', 12, 2)->nullable()->after('product_cashback');
                }
            });

            if (Schema::hasColumn('products', 'basic_price')) {
                DB::statement('ALTER TABLE `products` MODIFY `basic_price` DECIMAL(12, 2) NULL');
            }
        }

        if (!Schema::hasTable('promotion_settings')) {
            Schema::create('promotion_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->dateTime('promo_expired_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });

            DB::table('promotion_settings')->insert([
                'promo_expired_at' => null,
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        if (Schema::hasTable('promotion_settings')) {
            Schema::drop('promotion_settings');
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'basic_cashback')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('basic_cashback');
            });
        }
    }
}
