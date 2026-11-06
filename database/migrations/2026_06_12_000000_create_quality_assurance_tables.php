<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

class CreateQualityAssuranceTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('quality_assurance_records')) {
            Schema::create('quality_assurance_records', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->unique();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->string('status', 50)->nullable();
                $table->string('initial_voice_record')->nullable();
                $table->date('initial_call_date')->nullable();
                $table->unsignedBigInteger('initial_uploaded_by_admin_id')->nullable();
                $table->string('followup_voice_record')->nullable();
                $table->date('followup_call_date')->nullable();
                $table->unsignedBigInteger('followup_uploaded_by_admin_id')->nullable();
                $table->decimal('client_score', 12, 2)->default(0);
                $table->unsignedBigInteger('answered_by_admin_id')->nullable();
                $table->timestamps();

                $table->index(['order_id']);
                $table->index(['status']);
                $table->index(['client_score']);
            });
        }

        if (!Schema::hasTable('quality_assurance_questions')) {
            Schema::create('quality_assurance_questions', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->text('question_text');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(1);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        }

        if (!Schema::hasTable('quality_assurance_question_options')) {
            Schema::create('quality_assurance_question_options', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('question_id');
                $table->string('option_text');
                $table->decimal('score', 12, 2)->default(0);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index(['question_id', 'sort_order']);
            });
        }

        if (!Schema::hasTable('quality_assurance_answers')) {
            Schema::create('quality_assurance_answers', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('quality_assurance_record_id');
                $table->unsignedBigInteger('question_id');
                $table->unsignedBigInteger('selected_option_id');
                $table->decimal('score', 12, 2)->default(0);
                $table->timestamps();

                $table->unique(['quality_assurance_record_id', 'question_id'], 'qa_record_question_unique');
                $table->index(['selected_option_id']);
            });
        }

        if (Schema::hasTable('permissions')) {
            Permission::firstOrCreate([
                'name' => 'ضمان الجودة',
                'guard_name' => 'web',
            ]);
        }
    }

    public function down()
    {
        if (Schema::hasTable('permissions')) {
            Permission::where('name', 'ضمان الجودة')->delete();
        }

        if (Schema::hasTable('quality_assurance_answers')) {
            Schema::drop('quality_assurance_answers');
        }

        if (Schema::hasTable('quality_assurance_question_options')) {
            Schema::drop('quality_assurance_question_options');
        }

        if (Schema::hasTable('quality_assurance_questions')) {
            Schema::drop('quality_assurance_questions');
        }

        if (Schema::hasTable('quality_assurance_records')) {
            Schema::drop('quality_assurance_records');
        }
    }
}
