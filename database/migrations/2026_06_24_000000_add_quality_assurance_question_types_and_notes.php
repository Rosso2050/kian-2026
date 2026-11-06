<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddQualityAssuranceQuestionTypesAndNotes extends Migration
{
    public function up()
    {
        if (Schema::hasTable('quality_assurance_questions')) {
            Schema::table('quality_assurance_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('quality_assurance_questions', 'answer_type')) {
                    $table->string('answer_type', 30)->default('multiple_choice')->after('question_text');
                }
                if (!Schema::hasColumn('quality_assurance_questions', 'show_on')) {
                    $table->string('show_on', 30)->default('new')->after('answer_type');
                }
                if (!Schema::hasColumn('quality_assurance_questions', 'max_score')) {
                    $table->decimal('max_score', 12, 2)->nullable()->after('show_on');
                }
            });
        }

        if (Schema::hasTable('quality_assurance_records')) {
            Schema::table('quality_assurance_records', function (Blueprint $table) {
                if (!Schema::hasColumn('quality_assurance_records', 'note')) {
                    $table->text('note')->nullable()->after('answered_by_admin_id');
                }
            });
        }

        if (Schema::hasTable('quality_assurance_answers')) {
            Schema::table('quality_assurance_answers', function (Blueprint $table) {
                if (!Schema::hasColumn('quality_assurance_answers', 'answer_text')) {
                    $table->text('answer_text')->nullable()->after('selected_option_id');
                }
            });

            DB::statement('ALTER TABLE quality_assurance_answers MODIFY selected_option_id BIGINT UNSIGNED NULL');
        }
    }

    public function down()
    {
        if (Schema::hasTable('quality_assurance_answers')) {
            Schema::table('quality_assurance_answers', function (Blueprint $table) {
                if (Schema::hasColumn('quality_assurance_answers', 'answer_text')) {
                    $table->dropColumn('answer_text');
                }
            });
        }

        if (Schema::hasTable('quality_assurance_records')) {
            Schema::table('quality_assurance_records', function (Blueprint $table) {
                if (Schema::hasColumn('quality_assurance_records', 'note')) {
                    $table->dropColumn('note');
                }
            });
        }

        if (Schema::hasTable('quality_assurance_questions')) {
            Schema::table('quality_assurance_questions', function (Blueprint $table) {
                $columns = ['answer_type', 'show_on', 'max_score'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('quality_assurance_questions', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
}
