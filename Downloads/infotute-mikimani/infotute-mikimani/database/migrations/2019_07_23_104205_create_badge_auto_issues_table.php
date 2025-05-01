<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBadgeAutoIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('badge_auto_issues', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('fk_badge_id');
            $table->foreign('fk_badge_id')->references('id')->on('badges')->onDelete('cascade');

            $table->unsignedInteger('fk_assessment_id');
            $table->foreign('fk_assessment_id')->references('id')->on('assessments')->onDelete('cascade');

            $table->string('min_assessment_score');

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
        Schema::dropIfExists('badge_auto_issues');
    }
}
