<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_stocks', function (Blueprint $table) {
            $table->increments('book_stock_id');
            $table->unsignedInteger('book_id');
            $table->foreign('book_id')
                ->references('book_id')->on('books');
            $table->string('book_stock_ref_id_prefix')->nullable();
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
        Schema::dropIfExists('book_stocks');
    }
}
