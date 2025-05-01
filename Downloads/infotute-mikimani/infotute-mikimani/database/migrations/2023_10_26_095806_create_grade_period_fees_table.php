<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGradePeriodFeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('finance_grade_period_fees', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('gp_id');
            $table->foreign('gp_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->unsignedInteger('fees_id');
            $table->foreign('fees_id')->references('id')->on('finance_fees')->onDelete('cascade');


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
        Schema::dropIfExists('grade_period_fees');
    }
}
