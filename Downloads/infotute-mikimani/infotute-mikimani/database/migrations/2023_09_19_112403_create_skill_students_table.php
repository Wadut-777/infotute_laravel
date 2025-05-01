<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSkillStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('skill_students', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('skill_section_id');
            $table->foreign('skill_section_id')->references('id')->on('skill_sections')->onDelete('cascade');

            $table->unsignedInteger('std_id');
            $table->foreign('std_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->unsignedInteger('ele_id');
            $table->foreign('ele_id')->references('id')->on('skill_elements')->onDelete('cascade');

            $table->float('result',8,2);
            $table->string('result_grade',100);
            $table->string('comment',1000);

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
        Schema::dropIfExists('skill_students');
    }
}
