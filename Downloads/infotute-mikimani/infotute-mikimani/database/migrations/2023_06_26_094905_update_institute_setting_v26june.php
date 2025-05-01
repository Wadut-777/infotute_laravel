<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateInstituteSettingV26june extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('institute_timings', function (Blueprint $table) {
            $table->integer('push_out')->default(0)->after('email');
            $table->integer('sms_out')->default(0)->after('push_out');
            $table->integer('email_out')->default(0)->after('sms_out');
            $table->string('attendance_type')->default('rfid')->after('email_out');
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
