<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafetariaDec9V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_masters', function (Blueprint $table) {
            $table->unsignedInteger('user_id')->change();
            $table->foreign('user_id')->references('id')->on('logins')->onDelete('cascade');

            $table->string('generated_id',20)->unique()->change();
            $table->float('amount')->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('order_id')->change();
            $table->foreign('order_id')->references('id')->on('order_masters')->onDelete('cascade');

            $table->unsignedInteger('item_id')->change();
            $table->foreign('item_id')->references('id')->on('cafe_food_items')->onDelete('cascade');

            $table->float('amount')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
