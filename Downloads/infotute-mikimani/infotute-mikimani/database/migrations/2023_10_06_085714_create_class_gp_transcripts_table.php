<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClassGpTranscriptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('class_gp_transcripts', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('gp_id');
            $table->foreign('gp_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->unsignedInteger('cls_id');
            $table->foreign('cls_id')->references('id')->on('classes')->onDelete('cascade');

            $table->string('transcript',500);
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
        Schema::dropIfExists('class_gp_transcripts');
    }
}
