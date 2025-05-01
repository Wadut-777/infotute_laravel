<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::create('book_issues', function (Blueprint $table) {
            $table->increments('bi_id');
            $table->unsignedInteger('book_copies_id');
            $table->foreign('book_copy_id')
                ->references('book_copy_id')->on('book_copies');
            $table->dateTime('book_issued_from');
            $table->dateTime('book_issued_to');
            $table->dateTime('book_return_date')->nullable();
            $table->timestamps();
        });*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('book_issues');
    }
}
