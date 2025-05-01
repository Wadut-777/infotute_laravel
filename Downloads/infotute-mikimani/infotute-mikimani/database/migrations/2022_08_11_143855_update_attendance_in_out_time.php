<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAttendanceInOutTime extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('staff_attendances', function (Blueprint $table) {
            $table->timestamp('in_time')->after('id')->nullable();
            $table->timestamp('out_time')->after('in_time')->nullable();
        });
        Schema::table('teacher_attendances', function (Blueprint $table) {
            $table->timestamp('in_time')->after('id')->nullable();
            $table->timestamp('out_time')->after('in_time')->nullable();
        });
        Schema::table('student_attendances', function (Blueprint $table) {
            $table->timestamp('in_time')->after('id')->nullable();
            $table->timestamp('out_time')->after('in_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('out_time', function (Blueprint $table) {
            //
        });
    }
}
