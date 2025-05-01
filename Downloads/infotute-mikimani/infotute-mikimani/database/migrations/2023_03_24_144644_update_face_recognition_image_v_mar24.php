<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFaceRecognitionImageVMar24 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('face_recognition_images', function (Blueprint $table) {

            $table->timestamp('uploaded_at')->nullable()->after('image_name');
            $table->timestamp('approved_at')->nullable()->after('uploaded_at');
            $table->unsignedInteger('approved_by')->nullable()->after('approved_at');
            $table->foreign('approved_by')->references('id')->on('logins')->onDelete('cascade');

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
