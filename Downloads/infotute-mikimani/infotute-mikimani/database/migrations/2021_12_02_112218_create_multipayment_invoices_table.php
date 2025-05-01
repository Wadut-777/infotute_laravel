<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMultipaymentInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('multipayment_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('multipayment_id');
            $table->foreign('multipayment_id')->references('id')->on('multipayments')->ondelete('cascade');;
            $table->unsignedInteger('invoice_id');
            $table->foreign('invoice_id')->references('id')->on('finance_invoices')->onDelete('cascade');
            $table->string('status')->default('active');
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
        Schema::dropIfExists('multipayment_invoices');
    }
}
