<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentGpResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_gp_results', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_sess_id');
            $table->foreign('acc_sess_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->unsignedInteger('gp_id');
            $table->foreign('gp_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->unsignedInteger('std_id');
            $table->foreign('std_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->float('total',10,2)->nullable();
            $table->float('value',10,2)->nullable();
            $table->float('weight',10,2)->nullable();
            $table->float('contribution',10,2)->nullable();
            $table->integer('position')->nullable();
            $table->string('grade',500)->nullable();

            $table->string('url',1000)->nullable();//result pdf
            $table->string('result_remark',1000)->nullable();
            $table->string('status',500)->nullable();//pass/fail
            $table->string('cls_teacher_remark',1000)->nullable();
            $table->integer('publish')->nullable();//0/1
            $table->timestamp('publish_date')->nullable();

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
        Schema::dropIfExists('student_gp_results');
    }
}
