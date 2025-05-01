<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSWorkshopFileTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_workshop_file_types', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('workshop_id');
            $table->foreign('workshop_id')->references('id')->on('l_m_s_workshops')->onDelete('cascade');

            $table->unsignedInteger('file_type_id');
            $table->foreign('file_type_id')->references('id')->on('file_types')->onDelete('cascade');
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
        Schema::dropIfExists('l_m_s_workshop_file_types');
    }
}
