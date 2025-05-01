<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateBookIssueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        Schema::table('book_issues', function (Blueprint $table) {
////            $table->integer('bim_id')->nullable()->after('bi_id');
//            $table->string('bi_status')->nullable();
//            $table->text('bi_remarks')->nullable();
//            $table->integer('bi_penalty')->nullable();
//            $table->text('bi_return_remarks')->nullable();
//            $table->integer('bi_penalty_paid')->nullable();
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
