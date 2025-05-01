<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateHostelPayment extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hostel_room_payments', function (Blueprint $table) {
            $table->unsignedInteger('account_id')->nullable()->after('id');
            $table->foreign('account_id')->references('id')->on('finance_accounts')->onDelete('set null');
            $table->string('payment_type')->nullable()->after('account_id');
            $table->string('payment_method')->nullable()->after('payment_type');
            $table->string('transaction_id')->nullable()->after('payment_method');
            $table->timestamp('payment_date')->nullable()->after('transaction_id');
            $table->string('paid_by')->nullable()->after('payment_date');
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
