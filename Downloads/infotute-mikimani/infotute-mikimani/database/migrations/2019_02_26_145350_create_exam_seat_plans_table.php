<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamSeatPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_seat_plans', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('student_id');
            $table->foreign('student_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->unsignedInteger('exam_schedule_id');
            $table->foreign('exam_schedule_id')->references('id')->on('exam_schedules')->onDelete('cascade');

            $table->unsignedInteger('room_id');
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
        Schema::dropIfExists('exam_seat_plans');
    }
}
