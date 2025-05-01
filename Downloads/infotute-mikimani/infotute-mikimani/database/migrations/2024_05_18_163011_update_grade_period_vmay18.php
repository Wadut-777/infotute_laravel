<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGradePeriodVmay18 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grade_periods', function (Blueprint $table) {
            $table->unsignedInteger('sub_remark_id')->nullable()->after('transcript');
            $table->foreign('sub_remark_id')->references('id')->on('remarks')->onDelete('cascade');

            $table->unsignedInteger('attend_remark_id')->after('sub_remark_id')->nullable();
            $table->foreign('attend_remark_id')->references('id')->on('remarks')->onDelete('cascade');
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
