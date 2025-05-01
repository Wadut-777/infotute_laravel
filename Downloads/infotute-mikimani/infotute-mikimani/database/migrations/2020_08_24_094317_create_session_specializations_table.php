<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSessionSpecializationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('session_specializations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('acc_session_id');
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->unsignedInteger('specialization_id');
            $table->foreign('specialization_id')->references('id')->on('academic_specializations')->onDelete('cascade');

            $table->integer('seat');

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
        Schema::dropIfExists('session_specializations');
    }
}
