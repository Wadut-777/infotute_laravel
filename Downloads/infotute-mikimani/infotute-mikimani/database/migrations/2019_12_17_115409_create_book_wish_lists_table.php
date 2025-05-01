<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookWishListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_wish_lists', function (Blueprint $table) {
            $table->increments('bwl_id');
            $table->unsignedInteger('book_id');
            $table->foreign('book_id')
                ->references('book_id')->on('books');
            $table->unsignedInteger('book_copy_id')->nullable()->comment('Necessary; only if there is any suitable book copy available');
            $table->foreign('book_copy_id')
                ->references('book_copy_id')->on('book_copies');
            $table->unsignedInteger('lm_id')->comment('book requested by');
            $table->foreign('lm_id')
                ->references('lm_id')
                ->on('library_members');
            $table->date('book_needed_on');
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
        Schema::dropIfExists('book_wish_lists');
    }
}
