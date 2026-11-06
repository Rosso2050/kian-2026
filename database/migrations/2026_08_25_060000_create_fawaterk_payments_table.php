<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFawaterkPaymentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('fawaterk_payments')) {
            return;
        }

        Schema::create('fawaterk_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->index();
            $table->unsignedInteger('order_id')->nullable()->index();
            $table->string('status', 30)->default('pending')->index(); // pending, paid, failed, expired
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('EGP');
            $table->string('intent_key')->nullable()->index();
            $table->string('invoice_id')->nullable()->index();
            $table->string('invoice_key')->nullable()->index();
            $table->string('payment_method')->nullable();
            $table->string('reference_number')->nullable();
            $table->string('payment_url', 500)->nullable();
            $table->text('cart_snapshot')->nullable();
            $table->text('request_payload')->nullable();
            $table->text('response_payload')->nullable();
            $table->text('webhook_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fawaterk_payments');
    }
}
