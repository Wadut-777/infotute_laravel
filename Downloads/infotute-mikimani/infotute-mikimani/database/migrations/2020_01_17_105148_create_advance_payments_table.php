<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdvancePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advance_payments', function (Blueprint $table) {
            $table->increments('id');

            $table->string("emp_type","20");
            $table->integer("emp_type_id");
            $table->integer("amount");
            $table->string('description',500)->nullable();
            $table->date("payment_required_date");
            $table->integer("repay_months");
            $table->date("repay_month_start");

            $table->date("payment_date")->nullable();
            $table->string("payment_method",20)->nullable();

            $table->string("status",10)->default("pending");
            $table->timestamp("deleted_at")->nullable();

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
        Schema::dropIfExists('advance_payments');
    }
}
