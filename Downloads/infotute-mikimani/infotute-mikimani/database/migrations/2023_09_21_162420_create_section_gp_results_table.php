<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSectionGpResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('section_gp_results', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_sess_id');
            $table->foreign('acc_sess_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->unsignedInteger('gp_id');
            $table->foreign('gp_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->unsignedInteger('section_id')->nullable();
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');

            $table->float('lowest_grade',10,2)->nullable();
            $table->float('highest_grade',10,2)->nullable();
            $table->float('avg_grade',10,2)->nullable();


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
        Schema::dropIfExists('section_gp_results');
    }
}
