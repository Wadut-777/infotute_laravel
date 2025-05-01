<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLmsLessionPlanVmar4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_lectures', function (Blueprint $table) {
            $table->timestamp('schedule_start_date')->after('lmsSection_id')->nullable();
            $table->timestamp('schedule_end_date')->after('schedule_start_date')->nullable();

            $table->unsignedInteger('schedule_verified_by_id')->nullable()->after('schedule_end_date');
            $table->foreign('schedule_verified_by_id')->references('id')->on('logins')->onDelete('cascade');
            $table->timestamp('schedule_verified_date')->after('schedule_verified_by_id')->nullable();


            $table->timestamp('complete_start_date')->after('schedule_verified_date')->nullable();
            $table->timestamp('complete_end_date')->after('complete_start_date')->nullable();

            $table->unsignedInteger('complete_verified_by_id')->nullable()->after('complete_end_date');
            $table->foreign('complete_verified_by_id')->references('id')->on('logins')->onDelete('cascade');
            $table->timestamp('complete_verified_date')->after('complete_verified_by_id')->nullable();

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
