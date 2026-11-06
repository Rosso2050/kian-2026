<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignedAcknowledgmentToRefundUserAcknowledgmentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('refund_user_acknowledgments', 'signed_acknowledgment')) {
            return;
        }

        Schema::table('refund_user_acknowledgments', function (Blueprint $table) {
            $table->string('signed_acknowledgment')->nullable()->after('transfer_image');
        });
    }

    public function down()
    {
        Schema::table('refund_user_acknowledgments', function (Blueprint $table) {
            $table->dropColumn('signed_acknowledgment');
        });
    }
}
