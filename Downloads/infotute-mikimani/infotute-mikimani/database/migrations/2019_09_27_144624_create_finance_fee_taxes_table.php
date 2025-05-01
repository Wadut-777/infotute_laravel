<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFinanceFeeTaxesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('finance_fee_taxes', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('fees_id');
            $table->foreign('fees_id')->references('id')->on('finance_fees')->onDelete('cascade');

            $table->string('tax_name');
            $table->integer('tax_rate');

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
        Schema::dropIfExists('finance_fee_taxes');
    }
}
