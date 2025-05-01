<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateParentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parents', function (Blueprint $table) {
            $table->increments('id');

            $table->String('user_id')->nullable();
            $table->String('father_name')->nullable();
            $table->String('mother_name')->nullable();
            $table->String('mobile')->nullable();
            $table->String('email')->nullable();
            $table->String('password')->nullable();
            $table->String('invited')->default("No");
            $table->String('status')->default('active');

            $table->timestamp('deleted_at');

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
        Schema::dropIfExists('parents');
    }
}
