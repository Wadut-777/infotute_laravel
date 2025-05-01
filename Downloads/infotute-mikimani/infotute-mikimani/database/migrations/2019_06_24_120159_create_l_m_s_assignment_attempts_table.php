<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSAssignmentAttemptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_assignment_attempts', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('student_id');
            $table->foreign('student_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->unsignedInteger('assignment_id');
            $table->foreign('assignment_id')->references('id')->on('l_m_s_assignments')->onDelete('cascade');

            $table->integer('file')->default(0);
            $table->string('attachment',500);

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
        Schema::dropIfExists('l_m_s_assignment_attempts');
    }
}
