<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateDeletedAt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_assignment_attachments', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::table('l_m_s_workshop_attachments', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::table('l_m_s_question_bank_answers', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable();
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
