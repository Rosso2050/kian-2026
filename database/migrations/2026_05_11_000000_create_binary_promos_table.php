<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateBinaryPromosTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('binary_promos')) {
            return;
        }

        Schema::create('binary_promos', function (Blueprint $table) {
            $table->id();
            $table->decimal('default_check_amount', 15, 2)->default(0);
            $table->unsignedInteger('station_2_condition')->default(0);
            $table->decimal('station_2_check_amount', 15, 2)->default(0);
            $table->unsignedInteger('station_3_condition')->default(0);
            $table->decimal('station_3_check_amount', 15, 2)->default(0);
            $table->unsignedInteger('station_4_condition')->default(0);
            $table->decimal('station_4_check_amount', 15, 2)->default(0);
            $table->unsignedInteger('station_5_condition')->default(0);
            $table->decimal('station_5_check_amount', 15, 2)->default(0);
            $table->timestamps();
        });

        DB::table('binary_promos')->insert([
            'id' => 1,
            'default_check_amount' => 0,
            'station_2_condition' => 0,
            'station_2_check_amount' => 0,
            'station_3_condition' => 0,
            'station_3_check_amount' => 0,
            'station_4_condition' => 0,
            'station_4_check_amount' => 0,
            'station_5_condition' => 0,
            'station_5_check_amount' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('binary_promos');
    }
}
