<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFinanceAmountIntFloat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('finance_fee_items', function (Blueprint $table) {
            $table->float('rate',8,2)->change();
        });
        Schema::table('finance_fee_taxes', function (Blueprint $table) {
            $table->float('tax_rate',8,2)->change();
        });

        Schema::table('finance_invoice_items', function (Blueprint $table) {
            $table->float('rate',8,2)->change();
        });
        Schema::table('finance_invoice_item_taxes', function (Blueprint $table) {
            $table->float('tax_rate',8,2)->change();
        });
        Schema::table('finance_invoice_payments', function (Blueprint $table) {
            $table->float('paid_amount',8,2)->change();
        });

        Schema::table('advance_payments', function (Blueprint $table) {
            $table->float('amount',8,2)->change();
        });

        Schema::table('asset_purchases', function (Blueprint $table) {
            $table->float('price',8,2)->change();
        });

        Schema::table('hostel_room_payments', function (Blueprint $table) {
            $table->float('amount',8,2)->change();
        });

        Schema::table('payment_bus_fares', function (Blueprint $table) {
            $table->float('amount',8,2)->change();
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
