<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAssessmentClassSubjectLinkVsept6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assessment_class_subject_links', function (Blueprint $table) {
            $table->string('lowest_grade',10)->nullable()->after('published_by');
            $table->string('highest_grade',10)->nullable()->after('lowest_grade');
            $table->string('avg_grade',10)->nullable()->after('highest_grade');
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
