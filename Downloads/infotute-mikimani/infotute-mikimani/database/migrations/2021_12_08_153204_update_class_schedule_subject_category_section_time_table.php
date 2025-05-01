<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateClassScheduleSubjectCategorySectionTimeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('section_time_tables', function (Blueprint $table) {
            $table->unsignedInteger('category_id')->nullable(true)->after('room_id');
            $table->foreign('category_id')->references('id')->on('subject_categories')->ondelete('cascade');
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
