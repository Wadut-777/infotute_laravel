<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStdAssGradeValueVsept20 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_assessment_grade_values', function (Blueprint $table) {
            $table->float('total',10,2)->nullable()->after('subject_id');
            $table->float('weight',10,2)->nullable()->after('value');
            $table->float('contribution',10,2)->nullable()->after('weight');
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
