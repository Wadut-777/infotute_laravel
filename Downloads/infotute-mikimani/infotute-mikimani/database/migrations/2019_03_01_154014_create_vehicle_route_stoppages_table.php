<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleRouteStoppagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_route_stoppages', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('vehicle_route_id');
            $table->foreign('vehicle_route_id')->references('id')->on('vehicle_routes')->onDelete('cascade');

            $table->string('stoppage_name');
            $table->integer('price');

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
        Schema::dropIfExists('vehicle_route_stoppages');
    }
}
