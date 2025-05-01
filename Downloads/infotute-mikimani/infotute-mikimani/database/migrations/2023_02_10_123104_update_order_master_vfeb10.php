<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateOrderMasterVfeb10 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_masters', function (Blueprint $table) {
            $table->date('menu_date')->after('order_datetime')->default('0000-00-00');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('everyday_menu_id')->after('amount');
            $table->foreign('everyday_menu_id')->references('id')->on('cafe_everyday_menus')->onDelete('cascade');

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
