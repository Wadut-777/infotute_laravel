<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafetariaJan12V3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cafe_food_items', function (Blueprint $table) {
            $table->dropColumn('price');
        });

        Schema::table('cafe_food_items', function (Blueprint $table) {
            $table->float('price')->after('item_name')->default("0");
            $table->float('mrp_student')->change();
            $table->float('mrp_staff')->change();
            $table->float('mrp_teacher')->after('mrp_staff')->default("0");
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
