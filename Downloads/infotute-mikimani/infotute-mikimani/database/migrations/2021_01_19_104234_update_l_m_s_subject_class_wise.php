<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLMSSubjectClassWise extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_sections', function (Blueprint $table) {
            $table->unsignedInteger('class_id')->after('subject_id')->nullable();
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
        });

        Schema::table('l_m_s_posts', function (Blueprint $table) {
            $table->unsignedInteger('class_id')->after('subject_id')->nullable();
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
        });

        Schema::table('l_m_s_question_bank_categories', function (Blueprint $table) {
            $table->unsignedInteger('class_id')->after('subject_id')->nullable();
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
        });

        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->unsignedInteger('class_id')->after('subject_id')->nullable();
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');

            //homework
            $table->string('type',50)->default('assignment')->after('class_id');
        });

        Schema::table('l_m_s_workshops', function (Blueprint $table) {
            $table->unsignedInteger('class_id')->after('subject_id')->nullable();
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
        });

        Schema::table('l_m_s_quizzes', function (Blueprint $table) {
            $table->unsignedInteger('class_id')->after('subject_id')->nullable();
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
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
