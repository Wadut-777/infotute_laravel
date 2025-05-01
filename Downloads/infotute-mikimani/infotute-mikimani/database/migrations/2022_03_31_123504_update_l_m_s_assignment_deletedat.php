<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLMSAssignmentDeletedat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_assignment_file_types', function ($table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
        });
        Schema::table('l_m_s_question_file_types', function ($table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
        });
        Schema::table('l_m_s_quiz_question_categories', function ($table) {
            $table->timestamp('deleted_at')->nullable()->after('updated_at');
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
