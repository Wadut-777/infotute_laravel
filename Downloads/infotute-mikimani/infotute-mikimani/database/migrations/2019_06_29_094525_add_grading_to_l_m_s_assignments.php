<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddGradingToLMSAssignments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->unsignedInteger('assessment_id')->after('enable_submit_after_due')->nullable();
            $table->foreign('assessment_id')->references('id')->on('assessments')->onDelete('cascade');

            $table->string('grade_scale_type',20)->after('assessment_id')->nullable();
            $table->integer('grade_scale_id')->after('grade_scale_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->dropForeign(['assessment_id']);
            $table->dropColumn(['assessment_id','grade_scale_type', 'grade_scale_id']);
        });
    }
}
