<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRatingQnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rating_qns', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('rating_cat_id');
            $table->foreign('rating_cat_id')->references('id')->on('rating_qn_categories')->onDelete('cascade');

            $table->string('question',1000);
            $table->integer('min_rating');
            $table->integer('max_rating');

            $table->string('status',30)->default('active');
            $table->timestamp('deleted_at')->nullable();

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
        Schema::dropIfExists('rating_qns');
    }
}
