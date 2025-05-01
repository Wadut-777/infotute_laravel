<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafeteriaModuleVMar29 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cafeterias', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('status');
        });

        Schema::table('cafe_everyday_menus', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('menu_date');
        });

        Schema::table('cafe_food_items', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('status');
        });

        Schema::table('cafe_item_available_days', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('status');
        });

        Schema::table('cafe_item_carts', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('status');
        });

        Schema::table('cafe_item_types', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('status');
        });

        Schema::table('serving_categories', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('status');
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
