<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeaveSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_settings', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_session_id');
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');
            $table->string('type',20);
            $table->unsignedInteger('type_id')->nullable();
            $table->integer('min');
            $table->integer('max');
            $table->string('cls_sub_teacher_verify')->nullable();
            $table->unsignedInteger('verify_by_id')->nullable();
            $table->foreign('verify_by_id')->references('id')->on('logins')->onDelete('cascade');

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
        Schema::dropIfExists('leave_settings');
    }
}
