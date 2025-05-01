<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRoomBenchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('room_benches', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('school_room_id');
            $table->foreign('school_room_id')->references('id')->on('school_rooms')->onDelete('cascade');

            $table->integer('bench_no')->default(0);
            $table->integer('class_capacity')->default(0);
            $table->integer('exam_capacity')->default(0);

            $table->string('status')->default('active');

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
        Schema::dropIfExists('room_benches');
    }
}
