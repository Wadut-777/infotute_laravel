<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLmsQuiz extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_quizzes', function (Blueprint $table) {
            $table->unsignedInteger('publish_by_id')->after('grade_scale_id')->nullable();
            $table->foreign('publish_by_id')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('publish_time')->nullable()->after('publish_by_id');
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
