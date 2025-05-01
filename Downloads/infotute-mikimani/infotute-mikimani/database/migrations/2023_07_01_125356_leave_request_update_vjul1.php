<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LeaveRequestUpdateVjul1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->unsignedInteger('assigned_to_id')->nullable()->after('attachment');
            $table->foreign('assigned_to_id')->references('id')->on('logins')->onDelete('cascade');
        });
        Schema::table('student_leave_requests', function (Blueprint $table) {
            $table->unsignedInteger('assigned_to_id')->nullable()->after('attachment');
            $table->foreign('assigned_to_id')->references('id')->on('logins')->onDelete('cascade');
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
