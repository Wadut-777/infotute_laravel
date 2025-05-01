<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionFormAcademicPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_form_academic_points', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pre_admission_form_id');
            $table->foreign('pre_admission_form_id')->references('id')->on('pre_admission_forms')->onDelete('cascade');

            $table->integer('start');
            $table->integer('end');
            $table->integer('points');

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
        Schema::dropIfExists('pre_admission_form_academic_points');
    }
}
