<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateaAssLinkV2sept extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assessment_class_subject_links', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable()->after('status');

            $table->unsignedInteger('published_by')->nullable()->after('published_at');
            $table->foreign('published_by')->references('id')->on('logins')->onDelete('cascade');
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
