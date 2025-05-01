<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlanSectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plan_sections', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('exam_plans_id');
            $table->foreign('exam_plans_id')->references('id')->on('exam_plans')->onDelete('cascade');

            $table->unsignedInteger('exam_plans_session_id');
            $table->foreign('exam_plans_session_id')->references('id')->on('exam_plan_sessions')->onDelete('cascade');

            $table->unsignedInteger('section_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');

            $table->unsignedInteger('assessment_id');
            $table->foreign('assessment_id')->references('id')->on('assessments')->onDelete('cascade');

            $table->date('exam_date');

            $table->string('status')->default('active');
            $table->string('deleted_at')->nullable();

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
        Schema::dropIfExists('exam_plan_sections');
    }
}
