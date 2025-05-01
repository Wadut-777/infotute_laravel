<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdatePreAdmFormVMar23 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pre_admission_forms', function (Blueprint $table) {

            $table->integer('payment_diff_cls')->after('terms')->default(0);
            $table->integer('payment_diff_caste')->after('payment_diff_cls')->default(0);

            $table->integer('multi_fees')->after('payment_diff_caste')->default(0);
            //fees: if applied more than 1 course; max invoice generate

            $table->string('mul_dis',30)->after('multi_fees')->nullable();
            //highest/lowest
            $table->integer('mul_dis_qty')->after('mul_dis')->nullable();
            //1/2/3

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
