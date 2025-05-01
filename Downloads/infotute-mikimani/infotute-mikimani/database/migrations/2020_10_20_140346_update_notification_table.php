<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateNotificationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notices', function (Blueprint $table) {

            $table->integer('staffs')->after('parents')->nullable();
            $table->timestamp('start_date')->after('staffs')->nullable();
            $table->timestamp('end_date')->after('start_date')->nullable();
            $table->boolean('notification')->after('end_date')->nullable();
            $table->string('attachment',200)->after('notification')->nullable();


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
