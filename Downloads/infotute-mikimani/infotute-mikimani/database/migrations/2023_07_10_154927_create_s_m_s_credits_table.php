<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSMSCreditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('s_m_s_credits', function (Blueprint $table) {
            $table->increments('id');

            $table->dateTime('add_date');
            $table->unsignedInteger('add_by_id');
            $table->foreign('add_by_id')->references('id')->on('logins')->onDelete('cascade');
            $table->integer('qty');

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
        Schema::dropIfExists('s_m_s_credits');
    }
}
