<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReconciliationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reconciliations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('login_id');
            $table->foreign('login_id')->references('id')->on('logins')->ondelete('cascade');
            $table->date('payment_date');
            $table->bigInteger('cash_amount');
            $table->bigInteger('cash_amount_collected');
            $table->string('status')->default('pending');
            $table->unsignedInteger('verified_by_login_id')->nullable();
            $table->foreign('verified_by_login_id')->references('id')->on('logins')->ondelete('cascade');
            $table->timestamp('verified_at')->nullable();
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
        Schema::dropIfExists('reconciliations');
    }
}
