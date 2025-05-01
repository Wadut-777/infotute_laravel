<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_quizzes', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('subject_id');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');

            $table->string('quizTitle',200);
            $table->string('quizDescription',1000);
            $table->string('status')->default('draft');
            $table->integer('score_based')->default(0);
            $table->integer('partial_score')->default(0);
            $table->integer('total_score')->default(0);
            $table->integer('negative_score')->default(0);
            $table->integer('negative_point_numerator')->default(0);
            $table->integer('negative_point_denomenator')->default(0);
            $table->integer('final_grade')->default(0);
            $table->date('available_date');
            $table->time('available_time');
            $table->date('till_date');
            $table->time('till_time');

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
        Schema::dropIfExists('l_m_s_quizzes');
    }
}
