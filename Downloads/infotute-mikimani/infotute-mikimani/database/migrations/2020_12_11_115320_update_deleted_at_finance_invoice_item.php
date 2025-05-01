<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateDeletedAtFinanceInvoiceItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('finance_invoice_items', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('qty');
        });

        Schema::table('finance_invoice_item_taxes', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('tax_rate');
        });

        Schema::table('finance_invoice_payments', function (Blueprint $table) {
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
