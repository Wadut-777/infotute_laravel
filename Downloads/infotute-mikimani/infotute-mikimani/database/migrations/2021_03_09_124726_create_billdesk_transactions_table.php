<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBilldeskTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billdesk_transactions', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('auth_id')->nullable();
            $table->foreign('auth_id')->references('id')->on('logins')->onDelete('set null');

            $table->string('pay_type',30);
            $table->unsignedInteger('pay_type_id');

            $table->string('request_msg',2000)->nullable();
            $table->string('response_msg',2000)->nullable();

            $table->timestamp('initiated_on');
            $table->timestamp('closed_on')->nullable();

            $table->string('auth_status',30)->nullable();
            $table->string('payment_status',30)->default('pending');

            $table->string('BankReferenceNo',100)->nullable();
            $table->string('TxnReferenceNo',100)->nullable();
            $table->float('TxnAmount',8,2)->nullable();
            $table->string('BankID',30)->nullable();
            $table->string('handled_by',10)->nullable();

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
        Schema::dropIfExists('billdesk_transactions');
    }
}
