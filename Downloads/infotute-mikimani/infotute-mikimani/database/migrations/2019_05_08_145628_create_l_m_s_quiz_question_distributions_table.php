<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuizQuestionDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_quiz_question_distributions', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('quiz_id');
            $table->foreign('quiz_id')->references('id')->on('l_m_s_quizzes')->onDelete('cascade');

            $table->integer('mark');
            $table->integer('required_question');
            $table->integer('total_question');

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
        Schema::dropIfExists('l_m_s_quiz_question_distributions');
    }
}
