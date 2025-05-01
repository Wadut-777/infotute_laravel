<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuizQuestionCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_quiz_question_categories', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('quiz_id');
            $table->foreign('quiz_id')->references('id')->on('l_m_s_quizzes')->onDelete('cascade');

            $table->unsignedInteger('quiz_category_id');
            $table->foreign('quiz_category_id')->references('id')->on('l_m_s_question_bank_categories')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('l_m_s_quiz_question_categories');
    }
}
