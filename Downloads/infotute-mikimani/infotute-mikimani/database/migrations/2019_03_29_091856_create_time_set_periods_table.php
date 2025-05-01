<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTimeSetPeriodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('time_set_periods', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('time_set_id');
            $table->foreign('time_set_id')->references('id')->on('time_sets')->onDelete('cascade');

            $table->string('period_name',100);
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('break')->default(0);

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
        Schema::dropIfExists('time_set_periods');
    }
}
