<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTransportDeletedat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicle_route_stoppages', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('price');
        });
        Schema::table('payment_bus_fares', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('paid_for_month');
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
