<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlanSessionDatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plan_session_dates', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('exam_plan_sess_id');
            $table->foreign('exam_plan_sess_id')->references('id')->on('exam_plan_sessions')->onDelete('cascade');

            $table->date('session_date');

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
        Schema::dropIfExists('exam_plan_session_dates');
    }
}
