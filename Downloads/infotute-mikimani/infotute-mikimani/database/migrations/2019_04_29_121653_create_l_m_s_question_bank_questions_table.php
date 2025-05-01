<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuestionBankQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_question_bank_questions', function (Blueprint $table) {
            $table->increments('id');

            $table->string('question',10000);
            $table->string('description',1000);

            $table->unsignedInteger('qbCategory_id');
            $table->foreign('qbCategory_id')->references('id')->on('l_m_s_question_bank_categories')->onDelete('cascade');

            $table->string('qn_type');
            $table->integer('mark')->default(1);
            $table->integer('max_char');
            $table->integer('max_file_size');

            $table->string('status')->default('active');
            $table->timestamp('deleted_at')->nullable();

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
        Schema::dropIfExists('l_m_s_question_bank_questions');
    }
}
