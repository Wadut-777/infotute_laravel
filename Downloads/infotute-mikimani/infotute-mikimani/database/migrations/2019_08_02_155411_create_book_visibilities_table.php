<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookVisibilitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_visibilities', function (Blueprint $table) {
            $table->increments('book_visibility_id');
            $table->unsignedInteger('book_id');
            $table->foreign('book_id')
                ->references('book_id')->on('books');
            $table->unsignedInteger('visible_to')->comment('Book visibility level tables id, eg. class id, section id, branch id');
            $table->string('book_visibility_level')->comment('section, class, semester, department, branch .etc table name');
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
        Schema::dropIfExists('book_visibilities');
    }
}
