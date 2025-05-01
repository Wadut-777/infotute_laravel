<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAttendReportDailyAttendanceUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('attend_reports', function (Blueprint $table) {
            $table->integer('status')->default(0)->after('result_date');
        });
        Schema::table('daily_attendance_users', function (Blueprint $table) {
            $table->integer('status')->default(0)->after('notify');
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
