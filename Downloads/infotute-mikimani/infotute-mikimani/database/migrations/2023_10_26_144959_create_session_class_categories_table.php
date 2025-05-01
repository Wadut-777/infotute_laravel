<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSessionClassCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('session_class_categories', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('sess_cls_id');
            $table->foreign('sess_cls_id')->references('id')->on('session_classes')->onDelete('cascade');

            $table->unsignedInteger('cat_id');
            $table->foreign('cat_id')->references('id')->on('categories')->onDelete('cascade');

            $table->integer('min_sub');
            $table->integer('max_sub');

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
        Schema::dropIfExists('session_class_categories');
    }
}
