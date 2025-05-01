<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFaceRecognitionVjune22 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('face_recognition_images', function (Blueprint $table) {
            $table->unsignedInteger('rejected_by')->nullable()->after('approved_by');
            $table->foreign('rejected_by')->references('id')->on('logins')->onDelete('cascade');

            $table->timestamp('rejected_at')->nullable()->after('rejected_by');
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
