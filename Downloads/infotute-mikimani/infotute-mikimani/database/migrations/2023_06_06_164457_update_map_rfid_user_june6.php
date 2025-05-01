<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMapRfidUserJune6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('map_r_f_i_d_users', function (Blueprint $table) {

            $table->string('RFID_status',100)->default('active')->after('RFID');
            $table->string('RFID_2_status',100)->default('active')->after('RFID_2');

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
