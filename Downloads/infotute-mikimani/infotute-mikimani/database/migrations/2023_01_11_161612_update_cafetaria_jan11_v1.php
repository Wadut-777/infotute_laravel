<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafetariaJan11V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cafe_everyday_menus', function (Blueprint $table) {
            $table->dropColumn('menu_date');
        });

        Schema::table('cafe_food_items', function (Blueprint $table) {
            $table->dropColumn('from_time');
            $table->dropColumn('to_time');
        });

        Schema::table('cafe_item_available_days', function (Blueprint $table) {
            $table->dropColumn('days');
        });

        Schema::table('cafe_item_carts', function (Blueprint $table) {
            $table->dropColumn('amount');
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
