<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdvancePaymentEMIMonthsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advance_payment_e_m_i_months', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('as_id');
            $table->foreign('as_id')->references('id')->on('advance_payments')->onDelete('cascade');

            $table->date('month');
            $table->integer('amount');

            $table->string('status',20)->default('unpaid');
            $table->date('paid_on')->nullable();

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
        Schema::dropIfExists('advance_payment_e_m_i_months');
    }
}
