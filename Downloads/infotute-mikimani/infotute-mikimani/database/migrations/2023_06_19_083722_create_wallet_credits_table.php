<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWalletCreditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wallet_credits', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('wallet_id');
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');

            $table->float('amount',8,2);
            $table->string('transaction_type',30);
            $table->string('transaction_id',100);

            $table->unsignedInteger('added_by_id');
            $table->foreign('added_by_id')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('added_date');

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
        Schema::dropIfExists('wallet_credits');
    }
}
