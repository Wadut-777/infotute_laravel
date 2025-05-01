<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateInstituteSettingV24june extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('institute_timings', function (Blueprint $table) {
            $table->integer('push')->default(0)->after('early_leave');
            $table->integer('sms')->default(0)->after('push');
            $table->integer('email')->default(0)->after('sms');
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
