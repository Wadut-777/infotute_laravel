<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTranscriptDynamicOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transcript_dynamic_options', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('fk_transcript_id');
            $table->foreign('fk_transcript_id')->references('id')->on('transcripts')->onDelete('cascade');

            $table->unsignedInteger('fk_dynamic_field_id');
            $table->foreign('fk_dynamic_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');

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
        Schema::dropIfExists('transcript_dynamic_options');
    }
}
