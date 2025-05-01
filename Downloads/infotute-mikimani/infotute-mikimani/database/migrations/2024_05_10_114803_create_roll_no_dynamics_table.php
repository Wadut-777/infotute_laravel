<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRollNoDynamicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roll_no_dynamics', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('enable')->default(0);
            $table->string('prefix',100)->nullable();
            $table->string('order',100);//alphabet , gradewise
            $table->integer('male');
            $table->integer('female');
            $table->integer('others');

            $table->unsignedInteger('dy_field_id');
            $table->foreign('dy_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');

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
        Schema::dropIfExists('roll_no_dynamics');
    }
}
