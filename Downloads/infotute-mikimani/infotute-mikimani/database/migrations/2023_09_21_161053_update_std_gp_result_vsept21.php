<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStdGpResultVsept21 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_gp_results', function (Blueprint $table) {
            $table->unsignedInteger('section_id')->nullable()->after('std_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');

            $table->timestamp('deleted_at')->nullable();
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
