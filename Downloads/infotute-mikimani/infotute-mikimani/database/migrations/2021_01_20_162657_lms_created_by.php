<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LmsCreatedBy extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_sections', function (Blueprint $table) {
            $table->string('created_by', 50)->nullable()->after('id');
            $table->unsignedInteger('created_by_id')->nullable()->after('created_by');
        });

        Schema::table('l_m_s_question_bank_categories', function (Blueprint $table) {
            $table->string('created_by',50)->nullable()->after('id');
            $table->unsignedInteger('created_by_id')->nullable()->after('created_by');
        });

        Schema::table('l_m_s_question_bank_questions', function (Blueprint $table) {
            $table->string('created_by',50)->nullable()->after('id');
            $table->unsignedInteger('created_by_id')->nullable()->after('created_by');
        });

        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->string('created_by',50)->nullable()->after('id');
            $table->unsignedInteger('created_by_id')->nullable()->after('created_by');
        });

        Schema::table('l_m_s_workshops', function (Blueprint $table) {
            $table->string('created_by',50)->nullable()->after('id');
            $table->unsignedInteger('created_by_id')->nullable()->after('created_by');
        });

        Schema::table('l_m_s_quizzes', function (Blueprint $table) {
            $table->string('created_by',50)->nullable()->after('id');
            $table->unsignedInteger('created_by_id')->nullable()->after('created_by');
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
