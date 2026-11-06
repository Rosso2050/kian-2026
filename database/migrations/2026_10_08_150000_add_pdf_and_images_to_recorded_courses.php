<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPdfAndImagesToRecordedCourses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recorded_courses', function (Blueprint $table) {
            if (!Schema::hasColumn('recorded_courses', 'pdf_file')) {
                $table->string('pdf_file')->nullable()->after('image');
            }
            if (!Schema::hasColumn('recorded_courses', 'pdf_title')) {
                $table->string('pdf_title')->nullable()->after('pdf_file');
            }
        });

        if (!Schema::hasTable('recorded_course_images')) {
            Schema::create('recorded_course_images', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('recorded_course_id');
                $table->string('image');
                $table->string('title')->nullable();
                $table->timestamps();

                $table->foreign('recorded_course_id')
                      ->references('id')
                      ->on('recorded_courses')
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('recorded_course_images');

        Schema::table('recorded_courses', function (Blueprint $table) {
            if (Schema::hasColumn('recorded_courses', 'pdf_title')) {
                $table->dropColumn('pdf_title');
            }
            if (Schema::hasColumn('recorded_courses', 'pdf_file')) {
                $table->dropColumn('pdf_file');
            }
        });
    }
}
