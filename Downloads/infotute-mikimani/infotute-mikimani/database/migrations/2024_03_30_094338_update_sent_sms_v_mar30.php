<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateSentSmsVMar30 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sent_sms', function (Blueprint $table) {
            $table->string('module',500)->nullable()->after('id');
            $table->string('sub_module',500)->nullable()->after('module');
            $table->unsignedInteger('sub_module_id')->nullable()->after('sub_module');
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
