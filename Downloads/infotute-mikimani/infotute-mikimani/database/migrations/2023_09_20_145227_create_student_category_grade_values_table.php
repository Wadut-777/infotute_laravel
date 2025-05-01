<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentCategoryGradeValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_category_grade_values', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('cat_link_id');
            $table->foreign('cat_link_id')->references('id')->on('ass_cat_cls_sub_links')->onDelete('cascade');

            $table->unsignedInteger('std_id');
            $table->foreign('std_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->float('total',10,2)->nullable();
            $table->float('value',10,2)->nullable();
            $table->float('weight',10,2)->nullable();
            $table->float('contribution',10,2)->nullable();
            $table->integer('position')->nullable();
            $table->string('grade')->nullable();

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
        Schema::dropIfExists('student_category_grade_values');
    }
}
