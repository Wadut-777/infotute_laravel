<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFinanceFeesItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('finance_fee_items', function (Blueprint $table) {
            $table->integer('discount')->after('qty')->nullable();
            $table->string('dis_type')->after('discount')->nullable();
        });

        Schema::table('finance_invoice_items', function (Blueprint $table) {
            $table->integer('discount')->after('qty')->nullable();
            $table->string('dis_type')->after('discount')->nullable();

            $table->unsignedInteger('fees_item_id')->nullable();
            $table->foreign('fees_item_id')->references('id')->on('finance_fee_items')->onDelete('cascade');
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
