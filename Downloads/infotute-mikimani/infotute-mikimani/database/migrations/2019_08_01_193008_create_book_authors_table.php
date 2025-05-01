<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookAuthorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_authors', function (Blueprint $table) {
            $table->increments('book_author_id');
            $table->unsignedInteger('book_id');
            $table->foreign('book_id')
            ->references('book_id')->on('books');
            $table->unsignedInteger('author_id');
            $table->foreign('author_id')
                ->references('id')->on('authors');
            $table->string('book_author_description')->nullable();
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
        Schema::dropIfExists('book_authors');
    }
}
