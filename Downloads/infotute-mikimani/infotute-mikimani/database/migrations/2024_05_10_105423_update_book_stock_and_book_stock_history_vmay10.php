<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateBookStockAndBookStockHistoryVmay10 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_stocks', function (Blueprint $table) {
            $table->timestamp('deleted_at')->after('book_stock_ref_id_prefix')->nullable();
        });
        Schema::table('book_stock_histories', function (Blueprint $table) {
            $table->timestamp('deleted_at')->after('bsh_invoice_copy')->nullable();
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
