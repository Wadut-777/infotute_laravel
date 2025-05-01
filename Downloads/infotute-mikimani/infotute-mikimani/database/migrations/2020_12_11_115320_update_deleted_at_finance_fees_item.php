<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateDeletedAtFinanceFeesItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('finance_fee_items', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('qty');
        });
         Schema::table('finance_fee_taxes', function (Blueprint $table) {
             $table->timestamp('deleted_at')->nullable()->after('tax_rate');
         });
        Schema::table('finance_fee_payers', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('payer_id');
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
