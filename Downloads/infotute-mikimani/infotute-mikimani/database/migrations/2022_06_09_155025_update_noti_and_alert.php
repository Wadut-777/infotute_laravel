<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateNotiAndAlert extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedInteger('notifiable_id')->change();
            $table->foreign('notifiable_id')->references('id')->on('logins')->onDelete('cascade');
        });
        Schema::table('alerts', function (Blueprint $table) {
            $table->unsignedInteger('notifiable_id')->change();
            $table->foreign('notifiable_id')->references('id')->on('logins')->onDelete('cascade');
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
