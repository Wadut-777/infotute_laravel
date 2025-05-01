<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFCMDevicesNew extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('f_c_m_devices', function (Blueprint $table) {
            $table->integer('refresh_token_id')->after('device_model')->nullable();
            $table->foreign('refresh_token_id')->references('id')->on('token_blacklist_outstandingtoken')->onDelete('cascade');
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
