<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleRouteCoordinatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_route_coordinates', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('vehicle_route_id');
            $table->foreign('vehicle_route_id')->references('id')->on('vehicle_routes')->onDelete('cascade');

            $table->float('latitude',10,7);
            $table->float('longitude',10,7);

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
        Schema::dropIfExists('vehicle_route_coordinates');
    }
}
