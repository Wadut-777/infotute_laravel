<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTranscriptImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transcript_images', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_session_id');
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->unsignedInteger('std_id');
            $table->foreign('std_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->string('image',200);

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
        Schema::dropIfExists('transcript_images');
    }
}
