<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuizSubmittedsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_quiz_submitteds', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('login_id');
            $table->foreign('login_id')->references('id')->on('logins')->onDelete('cascade');

            $table->unsignedInteger('quiz_id');
            $table->foreign('quiz_id')->references('id')->on('l_m_s_quizzes')->onDelete('cascade');

            $table->string('submit_status')->default('N/A');
            $table->timestamp('submitted_at')->nullable();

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
        Schema::dropIfExists('l_m_s_quiz_submitteds');
    }
}
