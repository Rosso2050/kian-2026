<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletTransactionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('wallet_transactions')) {
            return;
        }

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('wallet_id');
            $table->string('transaction_type', 10);
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date');
            $table->text('notes')->nullable();
            $table->integer('created_by')->nullable();
            $table->boolean('is_adjustment')->default(false);
            $table->timestamps();

            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');

            $table->index('wallet_id');
            $table->index('transaction_type');
            $table->index('transaction_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wallet_transactions');
    }
}
