<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLibrarySettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::create('library_settings', function (Blueprint $table) {
            $table->increments('ls_id');
            $table->integer('max_book_allowed')->comment('Per issue per day i.e. 24 hr');
            $table->integer('max_book_on_hold');
            $table->integer('max_day_to_hold_a_book')->comment('Issue date time + no of days to time');
            $table->double('penalty_per_day','10','2')->comment('Penalty per day i.e. 24 hr');
            $table->enum('penalty_in',['inr','percent'])->default('inr');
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
        Schema::dropIfExists('library_settings');
    }
}
