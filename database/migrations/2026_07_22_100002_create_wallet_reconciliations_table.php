<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletReconciliationsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('wallet_reconciliations')) {
            return;
        }

        Schema::create('wallet_reconciliations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('wallet_id');
            $table->decimal('system_balance', 15, 2);
            $table->decimal('actual_balance', 15, 2);
            $table->decimal('difference', 15, 2);
            $table->unsignedInteger('adjustment_transaction_id')->nullable();
            $table->text('notes')->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();

            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');
            $table->foreign('adjustment_transaction_id')->references('id')->on('wallet_transactions')->onDelete('set null');

            $table->index('wallet_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wallet_reconciliations');
    }
}
