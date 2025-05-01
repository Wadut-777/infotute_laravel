<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSLecturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_lectures', function (Blueprint $table) {
            $table->increments('id');

            $table->string('title',50);
            $table->string('description',300);

            $table->unsignedInteger('lmsSection_id');
            $table->foreign('lmsSection_id')->references('id')->on('l_m_s_sections')->onDelete('cascade');

            $table->string('status')->default('draft');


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
        Schema::dropIfExists('l_m_s_lectures');
    }
}
