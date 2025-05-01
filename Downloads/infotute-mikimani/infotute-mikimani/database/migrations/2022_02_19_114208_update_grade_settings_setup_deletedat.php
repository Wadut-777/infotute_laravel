<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGradeSettingsSetupDeletedat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grade_settings', function ($table) {
            $table->unsignedInteger('gr_setup_id')->nullable()->after('id');
            $table->foreign('gr_setup_id')->references('id')->on('grade_setups')->onDelete('cascade');
            $table->string('status',20)->default('active')->after('grade_book_display');
            $table->timestamp('deleted_at')->nullable()->after('status');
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
