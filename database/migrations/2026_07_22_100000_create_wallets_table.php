<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('wallets')) {
            return;
        }

        Schema::create('wallets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('type', 20);
            $table->string('account_number')->nullable();
            $table->string('current_status', 20)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('type');
            $table->index('current_status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wallets');
    }
}
