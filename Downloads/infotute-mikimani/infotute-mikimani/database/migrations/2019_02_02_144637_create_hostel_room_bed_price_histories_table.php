<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHostelRoomBedPriceHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hostel_room_bed_price_histories', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('hostel_room_id');
            $table->foreign('hostel_room_id')->references('id')->on('hostel_rooms')->onDelete('cascade');

            $table->integer('price');
            $table->timestamp('effective_from');
            $table->timestamp('effective_till');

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
        Schema::dropIfExists('hostel_room_bed_price_histories');
    }
}
