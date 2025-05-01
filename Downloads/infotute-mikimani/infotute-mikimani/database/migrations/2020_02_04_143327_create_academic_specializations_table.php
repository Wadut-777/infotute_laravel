<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicSpecializationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_specializations', function (Blueprint $table) {
            $table->increments('id');

            $table->string('name',50);

            $table->unsignedInteger('course_id');
            $table->foreign('course_id')->references('id')->on('academic_courses')->onDelete('cascade');

            $table->unsignedInteger('dept_id')->nullable();
            $table->foreign('dept_id')->references('id')->on('departments')->onDelete('cascade');

            $table->string('status',20)->default('active');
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
        Schema::dropIfExists('academic_specializations');
    }
}
