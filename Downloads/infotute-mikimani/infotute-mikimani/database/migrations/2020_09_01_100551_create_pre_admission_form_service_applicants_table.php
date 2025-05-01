<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionFormServiceApplicantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_form_service_applicants', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pre_admission_id');
            $table->foreign('pre_admission_id')->references('id')->on('pre_admission_submissions')->onDelete('cascade');

            $table->unsignedInteger('p_a_f_s_id');
            $table->foreign('p_a_f_s_id')->references('id')->on('pre_admission_form_services')->onDelete('cascade');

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
        Schema::dropIfExists('pre_admission_form_service_applicants');
    }
}
