<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePasswordChangeSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('password_change_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('student')->default(0);
            $table->dateTime('student_time')->nullable();
            $table->integer('parent')->default(0);
            $table->dateTime('parent_time')->nullable();
            $table->integer('teacher')->default(0);
            $table->dateTime('teacher_time')->nullable();
            $table->integer('staff')->default(0);
            $table->dateTime('staff_time')->nullable();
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
        Schema::dropIfExists('password_change_settings');
    }
}
