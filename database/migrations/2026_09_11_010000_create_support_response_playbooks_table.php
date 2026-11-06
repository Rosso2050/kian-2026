<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupportResponsePlaybooksTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('support_response_playbooks')) {
            return;
        }

        Schema::create('support_response_playbooks', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('support_department_id')->nullable()->index();
            $table->unsignedInteger('support_subdepartment_id')->nullable()->index();
            $table->string('source_type', 20)->default('legacy')->index(); // legacy, derived, manual
            $table->string('title', 255);
            $table->text('trigger_keywords')->nullable();
            $table->longText('response_template')->nullable();
            $table->longText('follow_up_template')->nullable();
            $table->tinyInteger('requires_week')->default(0)->index();
            $table->tinyInteger('auto_enabled')->default(1)->index();
            $table->decimal('confidence_threshold', 5, 2)->default(0.65);
            $table->unsignedInteger('sample_count')->default(0);
            $table->timestamp('last_refreshed_at')->nullable();
            $table->timestamps();

            $table->index(['source_type', 'auto_enabled']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('support_response_playbooks');
    }
}
