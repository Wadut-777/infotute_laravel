<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentSubjectRemarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_subject_remarks', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('link_sub_id');
            $table->foreign('link_sub_id')->references('id')->on('academic_link_subject_classes')->onDelete('cascade');

            $table->unsignedInteger('gp_id');
            $table->foreign('gp_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->unsignedInteger('std_id');
            $table->foreign('std_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->string('comment','1000');

            $table->timestamp('deleted_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_subject_remarks');
    }
}
