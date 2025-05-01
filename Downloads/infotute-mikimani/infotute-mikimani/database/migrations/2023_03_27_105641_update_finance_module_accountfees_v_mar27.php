<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFinanceModuleAccountfeesVMar27 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('finance_module_account_fees', function (Blueprint $table) {

            $table->unsignedInteger('account_id')->nullable()->change();
            $table->unsignedInteger('fees_id')->nullable()->change();

            $table->string('status',30)->default('active')->after('fees_id');
            $table->timestamp('deleted_at')->nullable()->after('status');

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
