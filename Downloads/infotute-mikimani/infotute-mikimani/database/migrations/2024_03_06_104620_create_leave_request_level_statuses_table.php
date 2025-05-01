<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeaveRequestLevelStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_request_level_statuses', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('leave_request_id');
            $table->foreign('leave_request_id')->references('id')->on('leave_requests')->onDelete('cascade');

            $table->unsignedInteger('leave_setting_id');
            $table->foreign('leave_setting_id')->references('id')->on('leave_settings')->onDelete('cascade');

            $table->unsignedInteger('assigned_to_id');
            $table->foreign('assigned_to_id')->references('id')->on('logins')->onDelete('cascade');

            $table->unsignedInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('approved_date')->nullable();

            $table->unsignedInteger('rejected_by')->nullable();
            $table->foreign('rejected_by')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('rejected_date')->nullable();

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
        Schema::dropIfExists('leave_request_level_statuses');
    }
}
