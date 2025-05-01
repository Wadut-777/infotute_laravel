<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdmissionNoDynamicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admission_no_dynamics', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('enable')->default(0);
            $table->string('prefix',100)->nullable();
            $table->string('start_no',100);

            //without prefix
            $table->string('last_used_no',100)->nullable();

            $table->unsignedInteger('dy_field_id')->nullable();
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
        Schema::dropIfExists('admission_no_dynamics');
    }
}
