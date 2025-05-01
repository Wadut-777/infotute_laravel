<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBadgeManualIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('badge_manual_issues', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('fk_badge_id');
            $table->foreign('fk_badge_id')->references('id')->on('badges')->onDelete('cascade');

            $table->string('issue_by',20);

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
        Schema::dropIfExists('badge_manual_issues');
    }
}
