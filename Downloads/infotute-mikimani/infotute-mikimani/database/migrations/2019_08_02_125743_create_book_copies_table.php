<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookCopiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_copies', function (Blueprint $table) {
            $table->increments('book_copy_id');
            $table->string('book_copy_unique_id');
            $table->unsignedInteger('book_id');
            $table->foreign('book_id')
                ->references('book_id')->on('books');
            $table->enum('book_copy_status',['available','booked','issued','lost','stolen','repairing'])->default('available');
            $table->timestamps();
        });
        // TODO :: Book Discard
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('book_copies');
    }
}
