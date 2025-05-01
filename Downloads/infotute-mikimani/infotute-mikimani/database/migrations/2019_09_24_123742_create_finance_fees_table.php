<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFinanceFeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('finance_fees', function (Blueprint $table) {
            $table->increments('id');

            $table->string('fees_name');
            $table->string('fees_type');

            $table->date('invoice_date');
            $table->date('due_date');

            $table->string('description')->nullable();
            $table->string('discount_label')->nullable();
            $table->integer('discount_qty')->nullable();
            $table->string('discount_type')->nullable();
            $table->integer('partial_payment');

            $table->unsignedInteger('account_id')->nullable();
            $table->foreign('account_id')->references('id')->on('finance_accounts')->onDelete('cascade');

            $table->timestamp('deleted_at')->nullable();
            $table->string('status')->default('active');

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
        Schema::dropIfExists('finance_fees');
    }
}
