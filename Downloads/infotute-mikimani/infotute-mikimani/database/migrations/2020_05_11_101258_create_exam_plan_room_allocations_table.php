<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlanRoomAllocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plan_room_allocations', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('exam_plan_section_id');
            $table->foreign('exam_plan_section_id')->references('id')->on('exam_plan_sections')->onDelete('cascade');

            $table->unsignedInteger('room_id');
            $table->foreign('room_id')->references('id')->on('school_rooms')->onDelete('cascade');

            $table->integer('qty')->default(0);

            $table->string('status')->default('active');
            $table->string('deleted_at')->nullable();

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
        Schema::dropIfExists('exam_plan_room_allocations');
    }
}
