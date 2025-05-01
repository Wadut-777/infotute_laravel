<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStdLeaveRequestVApr1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_leave_requests', function (Blueprint $table) {

            $table->timestamp('applied_date')->nullable()->after('attachment');
            $table->timestamp('approved_date')->nullable()->after('applied_date');
            $table->unsignedInteger('approved_by')->nullable()->after('approved_date');
            $table->foreign('approved_by')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('rejected_date')->nullable()->after('approved_by');
            $table->unsignedInteger('rejected_by')->nullable()->after('rejected_date');
            $table->foreign('rejected_by')->references('id')->on('logins')->onDelete('cascade');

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
