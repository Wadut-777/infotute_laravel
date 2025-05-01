<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStaffAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->increments('id');

            $table->date('attendance_date');

            $table->unsignedInteger('staff_id');
            $table->foreign('staff_id')->references('id')->on('dynamic_field_users')->onDelete('cascade');

            $table->unsignedInteger('attendance_status_id');
            $table->foreign('attendance_status_id')->references('id')->on('attendance_statuses')->onDelete('cascade');

            $table->unsignedInteger('subject_id')->nullable();
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');

            $table->unsignedInteger('session_id')->nullable();
            $table->foreign('session_id')->references('id')->on('manage_sessions')->onDelete('cascade');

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
        Schema::dropIfExists('staff_attendances');
    }
}
