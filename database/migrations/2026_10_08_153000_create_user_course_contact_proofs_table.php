<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserCourseContactProofsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('user_course_contact_proofs')) {
            Schema::create('user_course_contact_proofs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_course_id')->nullable()->index();
                $table->unsignedBigInteger('user_recorded_course_id')->nullable()->index();
                $table->string('image');
                $table->string('notes')->nullable();
                $table->unsignedInteger('admin_id')->nullable();
                $table->timestamps();

                $table->foreign('user_course_id')
                      ->references('id')
                      ->on('user_courses')
                      ->onDelete('cascade');

                $table->foreign('user_recorded_course_id')
                      ->references('id')
                      ->on('user_recorded_courses')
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
        Schema::dropIfExists('user_course_contact_proofs');
    }
}
