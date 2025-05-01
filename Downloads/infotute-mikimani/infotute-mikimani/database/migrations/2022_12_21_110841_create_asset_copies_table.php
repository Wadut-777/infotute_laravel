<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssetCopiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_copies', function (Blueprint $table) {
            $table->increments('id');

            $table->string('copy_unique_id',20)->unique();

            $table->unsignedInteger('asset_purchase_id');
            $table->foreign('asset_purchase_id')->references('id')->on('asset_purchases')->onDelete('cascade');

            $table->string('status',20)->default('active');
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
        Schema::dropIfExists('asset_copies');
    }
}
