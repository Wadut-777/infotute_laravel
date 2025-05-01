<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMapRfidUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('map_r_f_i_d_users', function (Blueprint $table) {

            $table->unsignedInteger('acc_sess_id')->nullable()->after('id');
            $table->foreign('acc_sess_id')->references('id')->on('academic_sessions')->onDelete('cascade');
            $table->string('RFID_2',100)->nullable()->after('user_type_id');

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
