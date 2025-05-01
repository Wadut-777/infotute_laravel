<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuestionBankAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_question_bank_answers', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('qn_id');
            $table->foreign('qn_id')->references('id')->on('l_m_s_question_bank_questions')->onDelete('cascade');

            $table->string('answer',500);
            $table->integer('correct')->nullable();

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
        Schema::dropIfExists('l_m_s_question_bank_answers');
    }
}
