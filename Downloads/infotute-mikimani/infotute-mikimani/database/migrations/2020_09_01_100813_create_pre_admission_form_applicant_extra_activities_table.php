<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionFormApplicantExtraActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_form_applicant_extra_activities', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pre_adm_id');
            $table->foreign('pre_adm_id')->references('id')->on('pre_admission_submissions')->onDelete('cascade');

            $table->unsignedInteger('p_a_f_id');
            $table->foreign('p_a_f_id')->references('id')->on('pre_admission_forms')->onDelete('cascade');

            $table->string('activity_name',200);
            $table->string('description',200);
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
        Schema::dropIfExists('pre_admission_form_applicant_extra_activities');
    }
}
