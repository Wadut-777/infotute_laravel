<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::create('books', function (Blueprint $table) {
            $table->increments('book_id');
            $table->string('book_title','255');
            $table->unsignedInteger('book_category_id');
            $table->foreign('book_category_id')
                ->references('id')->on('book_categories');
            $table->enum('book_type',['hard_copy','digital']);
            $table->string('book_cover','255');
            $table->string('book_isbn');
            $table->unsignedInteger('publisher_id');
            $table->foreign('publisher_id')
            ->references('id')->on('publishers');
            $table->string('book_soft_copy')->nullable();
            $table->string('book_e_pub')->nullable();
            $table->string('book_description','1000')->nullable();
            $table->enum('book_status',['available','unavailable']);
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
        Schema::dropIfExists('books');
    }
}
