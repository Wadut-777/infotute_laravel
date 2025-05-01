<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBookCopyConditionPenaltyToBookCopyConditions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_copy_conditions', function (Blueprint $table) {
            $table->unsignedInteger('bi_id')
                ->after('for_bcc_id')
                ->comment('condition made against this book issue');
            $table->foreign('bi_id')
                ->references('bi_id')->on('book_issues');
            $table->double('bcc_penalty','10','2')->nullable()
                ->after('bcc_remarks')
                ->comment('Available only for damaged, lost, stolen');
            $table->double('bcc_penalty_paid',10,2)
                ->nullable()
                ->after('bcc_penalty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_copy_conditions', function (Blueprint $table) {
            $table->dropForeign('bi_id');
            $table->dropColumn(['bcc_penalty','bcc_penalty_paid']);
        });
    }
}
