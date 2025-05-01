<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::create('book_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('book_cat_name');
            $table->string('book_cat_type')->nullable();
            $table->text('book_cat_details')->nullable();
            $table->string('book_cat_status');
            $table->string('status');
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
        Schema::dropIfExists('book_categories');
    }
}
