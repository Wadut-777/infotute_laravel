<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafetariaJan12V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cafe_everyday_menus', function (Blueprint $table) {
            $table->date('menu_date')->after('status');
        });

        Schema::table('cafe_food_items', function (Blueprint $table) {
            $table->dateTime('from_time')->after('available')->nullable();
            $table->dateTime('to_time')->after('from_time')->nullable();
        });

        Schema::table('cafe_item_available_days', function (Blueprint $table) {
            $table->integer('days')->default(0)->after('item_id');
        });

        Schema::table('cafe_item_carts', function (Blueprint $table) {
            $table->float('amount')->default(0)->after('quantity');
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
