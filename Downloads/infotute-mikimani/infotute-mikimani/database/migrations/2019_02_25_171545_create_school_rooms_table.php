<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSchoolRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(){

        Schema::create('school_rooms', function (Blueprint $table) {
            $table->increments('id');

            $table->string('room_number');

            $table->unsignedInteger('floor_id');
            $table->foreign('floor_id')->references('id')->on('school_floors')->onDelete('cascade');

            $table->integer('x');
            $table->integer('y');
            $table->integer('width');
            $table->integer('height');
            $table->integer('capacity')->default(0);
            $table->integer('exam_capacity')->default(0);

            $table->string('status')->default('active');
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
        Schema::dropIfExists('school_rooms');
    }
}
