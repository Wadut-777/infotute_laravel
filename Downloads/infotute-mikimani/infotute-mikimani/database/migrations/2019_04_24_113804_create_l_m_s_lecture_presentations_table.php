<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSLecturePresentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_lecture_presentations', function (Blueprint $table) {
            $table->increments('id');

            $table->string('title',50);
            $table->string('presentation_name',500);

            $table->unsignedInteger('lmsLecture_id');
            $table->foreign('lmsLecture_id')->references('id')->on('l_m_s_lectures')->onDelete('cascade');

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
        Schema::dropIfExists('l_m_s_lecture_presentations');
    }
}
