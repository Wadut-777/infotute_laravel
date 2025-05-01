<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMultipaymentPaymentMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('multipayment_payment_methods', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('mul_pay_id');
            $table->foreign('mul_pay_id')->references('id')->on('multipayments')->onDelete('cascade');

            $table->float('paid_amount',8,2);
            $table->string('payment_type');
            $table->string('payment_method');
            $table->string('transaction_id');

            $table->unsignedInteger('account_id');
            $table->foreign('account_id')->references('id')->on('finance_accounts')->onDelete('cascade');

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
        Schema::dropIfExists('multipayment_payment_methods');
    }
}
