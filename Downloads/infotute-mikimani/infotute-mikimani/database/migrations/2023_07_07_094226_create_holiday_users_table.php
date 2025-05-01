<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHolidayUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('holiday_users', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('holiday_id');
            $table->foreign('holiday_id')->references('id')->on('holidays')->onDelete('cascade');
            $table->string('type',30);
            $table->unsignedInteger('type_id');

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
        Schema::dropIfExists('holiday_users');
    }
}
