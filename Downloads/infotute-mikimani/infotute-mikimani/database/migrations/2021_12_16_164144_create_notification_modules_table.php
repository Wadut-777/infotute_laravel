<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotificationModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notification_modules', function (Blueprint $table) {
            $table->increments('id');

            $table->string('module_name',30);
            $table->boolean('module_status')->default(0);

            $table->string('type',30);
            $table->boolean('type_status')->default(0);

            $table->string('type_description',1000);

            $table->boolean('push')->default(0);
            $table->boolean('sms')->default(0);
            $table->boolean('email')->default(0);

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
        Schema::dropIfExists('notification_modules');
    }
}
