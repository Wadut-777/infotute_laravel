<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateHostelAttendanceVjune6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hostel_attendances', function (Blueprint $table) {
            $table->unsignedInteger('attendance_status_two_id')->after('attendance_status_id')->nullable();
            $table->foreign('attendance_status_two_id')->references('id')->on('attendance_statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
