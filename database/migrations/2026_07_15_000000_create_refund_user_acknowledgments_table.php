<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefundUserAcknowledgmentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('refund_user_acknowledgments')) {
            return;
        }

        Schema::create('refund_user_acknowledgments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unique();
            $table->string('voice_recording')->nullable();
            $table->string('transfer_image')->nullable();
            $table->integer('uploaded_by_admin_id')->nullable();
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('refund_user_acknowledgments');
    }
}
