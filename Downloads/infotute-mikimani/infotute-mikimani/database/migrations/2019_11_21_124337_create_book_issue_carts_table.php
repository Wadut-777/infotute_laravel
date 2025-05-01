<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookIssueCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_issue_carts', function (Blueprint $table) {
            $table->increments('bic_id');
            $table->unsignedInteger('book_copy_id');
            $table->foreign('book_copy_id')
                ->references('book_copy_id')->on('book_copies');
            $table->unsignedInteger('lm_id');
            $table->foreign('lm_id')
                ->references('lm_id')->on('library_members');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('book_issue_carts');
    }
}
