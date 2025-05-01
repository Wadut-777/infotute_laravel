<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLateReturnPenaltyToBookIssue extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_issues', function (Blueprint $table) {
            $table->double('bi_penalty',10,2)
                ->nullable()
                ->after('bi_return_remarks');
            $table->double('bi_penalty_paid',10,2)
                ->nullable()
                ->after('bi_penalty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_issues', function (Blueprint $table) {
            $table->dropColumn(['bi_penalty','bi_penalty_paid']);
        });
    }
}
