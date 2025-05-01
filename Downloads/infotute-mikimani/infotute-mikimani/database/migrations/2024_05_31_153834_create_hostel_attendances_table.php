<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHostelAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hostel_attendances', function (Blueprint $table) {
            $table->increments('id');

            $table->timestamp('attendance_time');
            $table->timestamp('attendance_time_two')->nullable();

            $table->unsignedInteger('acc_sess_id');
            $table->foreign('acc_sess_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->date('attendance_date');

            $table->unsignedInteger('attendance_status_id');
            $table->foreign('attendance_status_id')->references('id')->on('attendance_statuses')->onDelete('cascade');

            $table->unsignedInteger('attendance_session_id')->nullable();
            $table->foreign('attendance_session_id')->references('id')->on('manage_sessions')->onDelete('cascade');

            $table->unsignedInteger('attendance_for');
            $table->foreign('attendance_for')->references('id')->on('logins')->onDelete('cascade');

            $table->unsignedInteger('attendance_by');
            $table->foreign('attendance_by')->references('id')->on('logins')->onDelete('cascade');

            $table->string('framework');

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
        Schema::dropIfExists('hostel_attendances');
    }
}
