<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVisitorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->increments('id');

            $table->string('visitor_number');
            $table->string('name');
            $table->string('email');
            $table->bigInteger('phone');
            $table->string('coming_from');

            $table->string('meet_type');
            $table->integer('meet_type_id');

            $table->string('representing');
            $table->timestamp('check_in');
            $table->timestamp('check_out')->nullable();

            $table->string('status')->default('pending');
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
        Schema::dropIfExists('visitors');
    }
}
