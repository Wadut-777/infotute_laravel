<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFinanceFeesItemsDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('finance_fees_items_discounts', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('item_id')->nullable();
            $table->foreign('item_id')->references('id')->on('finance_fee_items')->onDelete('cascade');

            $table->unsignedInteger('discount_id')->nullable();
            $table->foreign('discount_id')->references('id')->on('finance_fees_discounts')->onDelete('cascade');

            $table->string('status',30)->default('active');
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
        Schema::dropIfExists('finance_fees_items_discounts');
    }
}
