<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateSMSEmailSent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sent_sms', function (Blueprint $table) {
            $table->unsignedInteger('sms_from_id')->nullable()->after('sms_from');
            $table->foreign('sms_from_id')->references('id')->on('logins')->onDelete('cascade');

            $table->unsignedInteger('sms_to_id')->nullable()->after('sms_to');
            $table->foreign('sms_to_id')->references('id')->on('logins')->onDelete('cascade');
        });

        Schema::table('sent_mails', function (Blueprint $table) {
            $table->unsignedInteger('email_from_id')->nullable()->after('email_from');
            $table->foreign('email_from_id')->references('id')->on('logins')->onDelete('cascade');

            $table->unsignedInteger('email_to_id')->nullable()->after('email_to');
            $table->foreign('email_to_id')->references('id')->on('logins')->onDelete('cascade');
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
