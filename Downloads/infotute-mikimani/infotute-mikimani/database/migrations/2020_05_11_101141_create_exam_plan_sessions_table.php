<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlanSessionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plan_sessions', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('exam_plans_id');
            $table->foreign('exam_plan_id')->references('id')->on('exam_plans')->onDelete('cascade');

            $table->string('session_name');
            $table->time('sess_from');
            $table->time('sess_till');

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
        Schema::dropIfExists('exam_plan_sessions');
    }
}
