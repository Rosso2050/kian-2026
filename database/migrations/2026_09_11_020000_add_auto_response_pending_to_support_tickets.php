<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAutoResponsePendingToSupportTickets extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('support_tickets')) {
            return;
        }

        Schema::table('support_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('support_tickets', 'auto_response_pending')) {
                $table->tinyInteger('auto_response_pending')->default(0)->index()->after('auto_resolution');
            }
            if (!Schema::hasColumn('support_tickets', 'auto_response_message_id')) {
                $table->unsignedInteger('auto_response_message_id')->nullable()->index()->after('auto_response_pending');
            }
            if (!Schema::hasColumn('support_tickets', 'auto_response_processed_at')) {
                $table->timestamp('auto_response_processed_at')->nullable()->after('auto_response_message_id');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('support_tickets')) {
            return;
        }

        Schema::table('support_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('support_tickets', 'auto_response_processed_at')) {
                $table->dropColumn('auto_response_processed_at');
            }
            if (Schema::hasColumn('support_tickets', 'auto_response_message_id')) {
                $table->dropColumn('auto_response_message_id');
            }
            if (Schema::hasColumn('support_tickets', 'auto_response_pending')) {
                $table->dropColumn('auto_response_pending');
            }
        });
    }
}
