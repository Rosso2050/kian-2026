<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePaymentMethodSettingsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('payment_method_settings')) {
            return;
        }

        Schema::create('payment_method_settings', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->tinyInteger('ec_enabled')->default(1);
            $table->tinyInteger('fawaterk_enabled')->default(1);
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('payment_method_settings')->insert([
            'id' => 1,
            'ec_enabled' => 1,
            'fawaterk_enabled' => 1,
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('payment_method_settings');
    }
}
