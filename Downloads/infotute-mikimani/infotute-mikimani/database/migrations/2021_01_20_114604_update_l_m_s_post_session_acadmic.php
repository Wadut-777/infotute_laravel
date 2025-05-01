<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLMSPostSessionAcadmic extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        Schema::table('l_m_s_posts', function (Blueprint $table) {
//            $table->unsignedInteger('acc_session_id')->after('id');
//            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');
//        });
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
