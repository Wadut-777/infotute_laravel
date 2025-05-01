<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLibraryForeignkey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_issues', function (Blueprint $table) {
            $table->unsignedInteger('bim_id')->change();
            $table->foreign('bim_id')->references('bim_id')->on('book_issue_masters')->onDelete('cascade');
            $table->foreign('book_copies_id')->references('book_copy_id')->on('book_copies')->onDelete('cascade');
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
