<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->increments('id');

            $table->string('serial_no');
            $table->string('title');
            $table->string('condition');

            $table->unsignedInteger('category_id');
            $table->foreign('category_id')->references('id')->on('asset_categories')->onDelete('cascade');

            $table->unsignedInteger('location_id');
            $table->foreign('location_id')->references('id')->on('asset_locations')->onDelete('cascade');

            $table->string('asset_image');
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
        Schema::dropIfExists('assets');
    }
}
