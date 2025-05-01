<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafeteriaJan9 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cafe_food_items', function (Blueprint $table) {
            $table->unsignedInteger('category⁯_id')->change();
            $table->foreign('category⁯_id')->references('id')->on('cafe_item_types')->onDelete('cascade');
        });

        Schema::table('cafe_item_carts', function (Blueprint $table) {
            $table->unsignedInteger('menu_item_id')->change();
            $table->foreign('menu_item_id')->references('id')->on('cafe_food_items')->onDelete('cascade');
        });

        Schema::table('serving_categories', function (Blueprint $table) {
            $table->unsignedInteger('cafe_id')->change();
            $table->foreign('cafe_id')->references('id')->on('cafeterias')->onDelete('cascade');
        });

        Schema::table('cafe_item_types', function (Blueprint $table) {
            $table->unsignedInteger('cafe_id')->change();
            $table->foreign('cafe_id')->references('id')->on('cafeterias')->onDelete('cascade');
        });

        Schema::table('cafe_item_carts', function (Blueprint $table) {
            $table->unsignedInteger('user_id')->change();
            $table->foreign('user_id')->references('id')->on('logins')->onDelete('cascade');
        });

        Schema::table('cafe_everyday_menus', function (Blueprint $table) {
            $table->unsignedInteger('serve_id')->change();
            $table->foreign('serve_id')->references('id')->on('serving_categories')->onDelete('cascade');

            $table->unsignedInteger('item_id')->change();
            $table->foreign('item_id')->references('id')->on('cafe_food_items')->onDelete('cascade');
        });

        Schema::table('cafe_item_available_days', function (Blueprint $table) {
            $table->unsignedInteger('item_id')->change();
            $table->foreign('item_id')->references('id')->on('cafe_food_items')->onDelete('cascade');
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
