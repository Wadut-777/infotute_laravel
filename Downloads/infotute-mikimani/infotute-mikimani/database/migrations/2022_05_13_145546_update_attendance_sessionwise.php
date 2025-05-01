<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAttendanceSessionwise extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('manage_sessions', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');
        });
        Schema::table('manage_attendances', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');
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
