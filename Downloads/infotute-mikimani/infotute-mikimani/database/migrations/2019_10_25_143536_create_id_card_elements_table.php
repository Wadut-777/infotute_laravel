<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIdCardElementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('id_card_elements', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('id_card_id');
            $table->foreign('id_card_id')->references('id')->on('id_cards')->onDelete('cascade');

            $table->unsignedInteger('dynamic_field_id')->nullable();
            $table->foreign('dynamic_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');

            $table->string('static_field_text',100);
            $table->integer('height');
            $table->integer('width');
            $table->integer('top');
            $table->integer('left');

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
        Schema::dropIfExists('id_card_elements');
    }
}
