<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRfidControllersV18Jan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rfid_controllers', function (Blueprint $table) {
            $table->string('antenna_oneB')->default('in')->after('antenna_one');
            $table->string('antenna_twoB')->default('in')->after('antenna_two');
            $table->string('antenna_threeB')->default('in')->after('antenna_three');
            $table->string('antenna_fourB')->default('in')->after('antenna_four');
            $table->string('setting')->default('save')->after('antenna_fourB');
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
