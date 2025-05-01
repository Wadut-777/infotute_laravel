<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSectionGpAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('section_gp_attendances', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_sess_id');
            $table->foreign('acc_sess_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->unsignedInteger('gp_id');
            $table->foreign('gp_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->unsignedInteger('section_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');

            $table->integer('total_work_days')->nullable();
            $table->float('sec_avg',10,2)->nullable();
            $table->float('sec_avg_percentage',10,2)->nullable();
            $table->float('sec_lowest',10,2)->nullable();
            $table->float('sec_highest',10,2)->nullable();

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
        Schema::dropIfExists('section_gp_attendances');
    }
}
