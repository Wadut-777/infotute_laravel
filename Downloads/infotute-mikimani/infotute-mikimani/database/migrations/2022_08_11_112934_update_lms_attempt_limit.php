<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLmsAttemptLimit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_workshop_attempts', function (Blueprint $table) {
            $table->integer('attempted')->after('id')->default(1);
        });
        Schema::table('l_m_s_workshops', function (Blueprint $table) {
            $table->integer('attempt_limit')->after('id')->default(1);
        });
        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->integer('attempt_limit')->after('id')->default(1);
        });
        Schema::table('l_m_s_assignment_attempts', function (Blueprint $table) {
            $table->integer('attempted')->after('id')->default(1);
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
