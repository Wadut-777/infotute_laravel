<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRemarkElementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('remark_elements', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('remark_id');
            $table->foreign('remark_id')->references('id')->on('remarks')->onDelete('cascade');

            $table->string('name',1000);
            $table->string('status')->default('active');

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
        Schema::dropIfExists('remark_elements');
    }
}
