<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMultipayment extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('multipayments', function (Blueprint $table) {
            $table->unsignedInteger('collector_id')->nullable()->after('id');
            $table->foreign('collector_id')->references('id')->on('logins')->ondelete('cascade');
            $table->unsignedInteger('depositor_id')->nullable()->after('collector_id');
            $table->foreign('depositor_id')->references('id')->on('logins')->ondelete('cascade');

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
