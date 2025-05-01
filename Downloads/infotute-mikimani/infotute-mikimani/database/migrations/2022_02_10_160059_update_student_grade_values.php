<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStudentGradeValues extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_assessment_grade_values', function ($table) {
            $table->unsignedInteger('ass_cls_sub_lk_id')->nullable()->after('id');;
            $table->foreign('ass_cls_sub_lk_id')->references('id')->on('assessment_class_subject_links')->onDelete('cascade');

            $table->unsignedInteger('student_id')->nullable()->change();
            $table->unsignedInteger('assessment_id')->nullable()->change();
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
