<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCentreMay29 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('section_time_sets', function (Blueprint $table) {

            $table->unsignedInteger('course_id')->nullable()->after('gr_setup_id');
            $table->foreign('course_id')->references('id')->on('academic_courses')->onDelete('cascade');

        });

        Schema::table('academic_student_sessions', function (Blueprint $table) {

            $table->unsignedInteger('course_id')->nullable()->after('student_id');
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
