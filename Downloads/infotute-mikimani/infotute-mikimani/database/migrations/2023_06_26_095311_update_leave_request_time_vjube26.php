<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLeaveRequestTimeVjube26 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->renameColumn('start_time','in_time');
            $table->renameColumn('end_time','out_time');
        });
        Schema::table('student_leave_requests', function (Blueprint $table) {
            $table->renameColumn('start_time','in_time');
            $table->renameColumn('end_time','out_time');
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
