<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookStockHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_stock_histories', function (Blueprint $table) {
            $table->increments('bsh_id');
            $table->unsignedInteger('book_stock_id');
            $table->foreign('book_stock_id')
                ->references('book_stock_id')->on('book_stocks');
            $table->unsignedInteger('vendor_id');
            $table->foreign('vendor_id')
                ->references('id')->on('vendors');
            $table->date('bsh_entry_date');
            $table->integer('bsh_quantity');
            $table->double('book_unit_price',8,2);
            $table->double('bsh_discount_in_percentage',5,2)->nullable();
            $table->double('bsh_discount_in_amount',8,2)->nullable();
            $table->double('bsh_total_price',10,2);
            $table->string('bsh_remarks','2000')->nullable();
            $table->string('bsh_invoice_copy')->nullable();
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
        Schema::dropIfExists('book_stock_histories');
    }
}
