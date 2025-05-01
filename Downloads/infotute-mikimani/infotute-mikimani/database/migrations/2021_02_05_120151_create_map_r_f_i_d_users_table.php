<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMapRFIDUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('map_r_f_i_d_users', function (Blueprint $table) {
            $table->increments('id');

            $table->string('RFID',100);
            $table->string('user_type',30);
            $table->unsignedInteger('user_type_id');
            $table->string('status',30)->default("active");

            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('map_r_f_i_d_users');
    }
}
