<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFinanceModuleAccountFeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('finance_module_account_fees', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_sess_id');
            $table->foreign('acc_sess_id')->references('id')->on('academic_sessions')->onDelete('cascade');

            $table->string('module_name',30);

            $table->unsignedInteger('account_id');
            $table->foreign('account_id')->references('id')->on('finance_accounts')->onDelete('cascade');

            $table->unsignedInteger('fees_id');
            $table->foreign('fees_id')->references('id')->on('finance_fees')->onDelete('cascade');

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
        Schema::dropIfExists('finance_module_account_fees');
    }
}
