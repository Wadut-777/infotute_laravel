<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBigBlueButtonSectionLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('big_blue_button_section_links', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('sess_section_id')->nullable();
            $table->foreign('sess_section_id')->references('id')->on('session_sections')->onDelete('set null');

            $table->string('link',1000);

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
        Schema::dropIfExists('big_blue_button_section_links');
    }
}
