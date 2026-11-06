<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddBasicPriceToProductsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'basic_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('basic_price', 12, 2)->default(0)->after('product_price');
            });

            DB::table('products')->update([
                'basic_price' => DB::raw('product_price'),
            ]);
        }
    }

    public function down()
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'basic_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('basic_price');
            });
        }
    }
}
