<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentInsertsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_inserts', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('dynamic_field_id');
            $table->foreign('dynamic_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');

            $table->string("value")->nullable();

            $table->unsignedInteger('pre_admission_id')->nullable();
            $table->foreign('pre_admission_id')->references('id')->on('pre_admission_submissions')->onDelete('cascade');

            $table->unsignedInteger('student_id');
            $table->foreign('student_id')->references('id')->on('admitted_students')->onDelete('cascade');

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
        Schema::dropIfExists('student_inserts');
    }
}
