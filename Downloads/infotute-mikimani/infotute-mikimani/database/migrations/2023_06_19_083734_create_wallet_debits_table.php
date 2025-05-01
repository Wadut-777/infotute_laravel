<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWalletDebitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wallet_debits', function (Blueprint $table) {
            $table->increments('id');

            $table->string('transaction_id',100);

            $table->unsignedInteger('wallet_id');
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');

            $table->float('amount',8,2);

            $table->unsignedInteger('used_by_id'); //parent or accountant
            $table->foreign('used_by_id')->references('id')->on('logins')->onDelete('cascade');

            $table->unsignedInteger('used_for_id'); //student
            $table->foreign('used_for_id')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('used_date');

            $table->string('used_for_type',30);
            $table->string('used_for_details',1000);

            $table->unsignedInteger('deleted_by_id')->nullable();
            $table->foreign('deleted_by_id')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('deleted_date')->nullable();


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
        Schema::dropIfExists('wallet_debits');
    }
}
