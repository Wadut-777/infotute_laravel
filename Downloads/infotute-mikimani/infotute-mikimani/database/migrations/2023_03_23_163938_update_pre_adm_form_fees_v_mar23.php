<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdatePreAdmFormFeesVMar23 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pre_admission_form_fees', function (Blueprint $table) {

            $table->unsignedInteger('applicable_id')->nullable()->after('finance_fees_id');
            $table->foreign('applicable_id')->references('id')->on('pre_admission_form_applicables')->onDelete('cascade');

            $table->unsignedInteger('field_option_id')->nullable()->after('applicable_id');
            $table->foreign('field_option_id')->references('id')->on('field_options')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
