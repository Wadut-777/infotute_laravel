<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssessmentLinkStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessment_link_statuses', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('ass_link_id');
            $table->foreign('ass_link_id')->references('id')->on('assessment_class_subject_links')->onDelete('cascade');

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('logins')->onDelete('cascade');

            $table->string('status',20);
            $table->timestamp('record_on');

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
        Schema::dropIfExists('assessment_link_statuses');
    }
}
