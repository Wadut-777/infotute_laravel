<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTranscriptFixedOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transcript_fixed_options', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('fk_transcript_id');
            $table->foreign('fk_transcript_id')->references('id')->on('transcripts')->onDelete('cascade');

            $table->string('option_name',30);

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
        Schema::dropIfExists('transcript_fixed_options');
    }
}
