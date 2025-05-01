<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdatePreAdmissionSubmissionDiscountVMar29 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pre_admission_submissions', function (Blueprint $table) {

            $table->unsignedInteger('fin_fee_dis_id')->nullable()->after('section_id');
            $table->foreign('fin_fee_dis_id')->references('id')->on('finance_fees_discounts')->onDelete('cascade');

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
