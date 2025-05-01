<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionFormApplicantAcademicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_form_applicant_academics', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pre_admission_id')->nullable();
            $table->foreign('pre_admission_id')->references('id')->on('pre_admission_submissions')->onDelete('cascade');

            $table->unsignedInteger('p_a_f_a_id');
            $table->foreign('p_a_f_a_id')->references('id')->on('pre_admission_form_academics')->onDelete('cascade');

            $table->string('board_university',200);
            $table->date('passing_year');
            $table->integer('percentage');
            $table->string('institute',300);
            $table->string('image',300)->nullable();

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
        Schema::dropIfExists('pre_admission_form_applicant_academics');
    }
}
