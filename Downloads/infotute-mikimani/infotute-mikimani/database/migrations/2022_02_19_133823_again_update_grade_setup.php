<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AgainUpdateGradeSetup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assessment_category', function ($table) {
            $table->unsignedInteger('gr_setup_id')->nullable()->after('id');
            $table->foreign('gr_setup_id')->references('id')->on('grade_setups')->onDelete('cascade');
        });
        Schema::table('grades', function ($table) {
            $table->unsignedInteger('gr_setup_id')->nullable()->after('id');
            $table->foreign('gr_setup_id')->references('id')->on('grade_setups')->onDelete('cascade');
        });
        Schema::table('grade_periods', function ($table) {
            $table->unsignedInteger('gr_setup_id')->nullable()->after('id');
            $table->foreign('gr_setup_id')->references('id')->on('grade_setups')->onDelete('cascade');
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
