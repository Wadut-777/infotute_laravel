<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGradePeriodsVjuly22 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grade_periods', function (Blueprint $table) {
            $table->integer('convert_to_hundred')->after('gp_remark_id')->default(0);
            $table->unsignedInteger('gp_remark_grade_id')->after('convert_to_hundred')->nullable();
            $table->foreign('gp_remark_grade_id')->references('id')->on('grades')->onDelete('cascade');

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
