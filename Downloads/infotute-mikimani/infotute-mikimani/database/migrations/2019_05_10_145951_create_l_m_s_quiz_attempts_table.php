<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuizAttemptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_quiz_attempts', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('quiz_id');
            $table->foreign('quiz_id')->references('id')->on('l_m_s_quizzes')->onDelete('cascade');

            $table->unsignedInteger('student_id');
            $table->foreign('student_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->unsignedInteger('question_id');
            $table->foreign('question_id')->references('id')->on('l_m_s_question_bank_questions')->onDelete('cascade');

            $table->float('marks_obtained')->default(0);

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
        Schema::dropIfExists('l_m_s_quiz_attempts');
    }
}
