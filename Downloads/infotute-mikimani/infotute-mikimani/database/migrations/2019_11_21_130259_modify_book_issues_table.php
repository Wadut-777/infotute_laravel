<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ModifyBookIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::table('book_issues', function (Blueprint $table) {
            $table->unsignedInteger('bim_id')->after('bi_id');
            $table->foreign('bim_id')
                ->references('bim_id')->on('book_issue_masters');
            $table->enum('bi_status',['issued','returned','damaged','lost','stolen'])
                ->default('issued')
                ->after('book_return_date');
            $table->string('bi_remarks','1000')
                ->after('bi_status');
            $table->string('bi_return_remarks','1000')
                ->after('bi_remarks');
        });*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_issues', function (Blueprint $table) {
            $table->dropForeign('bim_id');
            $table->dropColumn(['bim_id','bi_status','bi_remarks','bi_return_remarks']);
        });
    }
}
