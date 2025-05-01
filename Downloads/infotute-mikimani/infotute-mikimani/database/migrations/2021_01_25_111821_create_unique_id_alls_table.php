<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUniqueIdAllsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        Schema::create('unique_id_alls', function (Blueprint $table) {
//            $table->increments('id');
//            $table->string('unique_id');
//            $table->integer('ref_id');
//            $table->string('type');
//            $table->integer('status');
//            $table->timestamps();
//        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('unique_id_alls');
    }
}
