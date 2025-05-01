<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLMSClassSectionId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_sections', function ($table) {
            $table->unsignedInteger('section_id')->nullable()->after('class_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });

        Schema::table('l_m_s_assignments', function ($table) {
            $table->unsignedInteger('section_id')->nullable()->after('class_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });

        Schema::table('l_m_s_posts', function ($table) {
            $table->unsignedInteger('section_id')->nullable()->after('class_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });

        Schema::table('l_m_s_question_bank_categories', function ($table) {
            $table->unsignedInteger('section_id')->nullable()->after('class_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });

        Schema::table('l_m_s_quizzes', function ($table) {
            $table->unsignedInteger('section_id')->nullable()->after('class_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });

        Schema::table('l_m_s_workshops', function ($table) {
            $table->unsignedInteger('section_id')->nullable()->after('class_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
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
