<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomBinaryPromosTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('custom_binary_promos')) {
            return;
        }

        Schema::create('custom_binary_promos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('expiry_date');
            $table->decimal('check_amount', 15, 2);
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('custom_binary_promos');
    }
}
