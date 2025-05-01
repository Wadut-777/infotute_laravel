<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRfidControllersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rfid_controllers', function (Blueprint $table) {
            $table->increments('id');

            $table->string('controller')->default('active');
            $table->string('antenna_one')->default('active');
            $table->string('antenna_two')->default('active');
            $table->string('antenna_three')->default('active');
            $table->string('antenna_four')->default('active');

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
        Schema::dropIfExists('rfid_controllers');
    }
}
