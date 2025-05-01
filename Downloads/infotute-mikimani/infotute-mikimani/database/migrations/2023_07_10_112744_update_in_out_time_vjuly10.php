<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateInOutTimeVjuly10 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('institute_timings', function (Blueprint $table) {
            $table->unsignedInteger('in_att_sts_id')->nullable()->after('in_time_grace');
            $table->foreign('in_att_sts_id')->references('id')->on('attendance_statuses')->onDelete('cascade');

            $table->unsignedInteger('out_att_sts_id')->nullable()->after('early_leave');
            $table->foreign('out_att_sts_id')->references('id')->on('attendance_statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('out_time_vjuly10', function (Blueprint $table) {
            //
        });
    }
}
