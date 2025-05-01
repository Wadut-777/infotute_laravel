<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDailyAttendanceUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('daily_attendance_users', function (Blueprint $table) {
            $table->increments('id');

            $table->string('user_type',30);
            $table->unsignedInteger('user_type_id');
            $table->timestamp('in_time')->nullable();
            $table->timestamp('out_time')->nullable();
            $table->boolean('notify')->default(0);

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
        Schema::dropIfExists('daily_attendance_users');
    }
}
