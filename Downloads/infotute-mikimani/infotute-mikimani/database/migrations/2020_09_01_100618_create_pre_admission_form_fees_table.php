<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionFormFeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_form_fees', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pre_admission_form_id');
            $table->foreign('pre_admission_form_id')->references('id')->on('pre_admission_forms')->onDelete('cascade');

            $table->unsignedInteger('finance_fees_id');
            $table->foreign('finance_fees_id')->references('id')->on('finance_fees')->onDelete('cascade');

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
        Schema::dropIfExists('pre_admission_form_fees');
    }
}
