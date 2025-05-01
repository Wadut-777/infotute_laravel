<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCentre extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('session_classes', function (Blueprint $table) {

            $table->unsignedInteger('course_id')->nullable()->after('student_limit');
            $table->foreign('course_id')->references('id')->on('academic_courses')->onDelete('cascade');

        });

        Schema::table('session_sections', function (Blueprint $table) {

            $table->unsignedInteger('course_id')->nullable()->after('alt_tea_id');
            $table->foreign('course_id')->references('id')->on('academic_courses')->onDelete('cascade');

        });

        Schema::table('academic_link_subject_classes', function (Blueprint $table) {

            $table->unsignedInteger('course_id')->nullable()->after('subject_id');
            $table->foreign('course_id')->references('id')->on('academic_courses')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
