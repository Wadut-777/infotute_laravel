<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_plans', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('grade_period_id');
            $table->foreign('grade_period_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->date('exam_from');
            $table->date('exam_till');

            $table->string('status')->default('active');
            $table->string('deleted_at')->nullable();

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
        Schema::dropIfExists('exam_plans');
    }
}
