<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGradeSetup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grade_settings', function ($table) {
            $table->unsignedInteger('acc_session_id')->nullable()->after('id');
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');
            $table->Integer('grade_period_weight')->default(0)->after('grade_period');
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
