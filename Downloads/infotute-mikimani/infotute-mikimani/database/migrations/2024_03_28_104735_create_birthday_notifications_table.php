<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBirthdayNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('birthday_notifications', function (Blueprint $table) {
            $table->increments('id');

            $table->string('type',30);
            $table->unsignedInteger('type_id')->nullable();

            $table->integer('self')->default(0);
            $table->integer('parent')->default(0);
            $table->integer('class_teacher')->default(0);
            $table->integer('alt_teacher')->default(0);

            $table->string('status',30)->default('active');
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
        Schema::dropIfExists('birthday_notifications');
    }
}
