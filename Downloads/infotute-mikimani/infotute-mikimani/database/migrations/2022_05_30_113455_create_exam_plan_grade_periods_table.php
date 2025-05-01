<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlanGradePeriodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plan_grade_periods', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('exam_plan_id');
            $table->foreign('exam_plan_id')->references('id')->on('exam_plans')->onDelete('cascade');

            $table->unsignedInteger('grade_period_id');
            $table->foreign('grade_period_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->boolean('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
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
        Schema::dropIfExists('exam_plan_grade_periods');
    }
}
