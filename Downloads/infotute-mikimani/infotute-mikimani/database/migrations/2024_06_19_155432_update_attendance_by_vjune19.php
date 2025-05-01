<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAttendanceByVjune19 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_attendances', function (Blueprint $table) {
            $table->string('mark_thr')->nullable()->after('teacher_id');
        });

        Schema::table('teacher_attendances', function (Blueprint $table) {
            $table->string('mark_thr')->nullable()->after('session_id');
        });

        Schema::table('staff_attendances', function (Blueprint $table) {
            $table->string('mark_thr')->nullable()->after('session_id');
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
