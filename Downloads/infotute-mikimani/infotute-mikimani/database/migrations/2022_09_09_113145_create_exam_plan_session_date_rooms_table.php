<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlanSessionDateRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plan_session_date_rooms', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('ex_pl_sess_date_id')->nullable();
            $table->foreign('ex_pl_sess_date_id')->references('id')->on('exam_plan_session_dates')->onDelete('cascade');

            $table->unsignedInteger('room_id')->nullable();
            $table->foreign('room_id')->references('id')->on('school_rooms')->onDelete('cascade');

            $table->string('status')->default('active');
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
        Schema::dropIfExists('exam_plan_session_date_rooms');
    }
}
