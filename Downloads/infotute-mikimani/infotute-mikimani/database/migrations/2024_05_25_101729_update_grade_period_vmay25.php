<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGradePeriodVmay25 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grade_periods', function (Blueprint $table) {
            $table->unsignedInteger('cls_tea_remark_id')->after('co_remark_id')->nullable();
            $table->foreign('cls_tea_remark_id')->references('id')->on('remarks')->onDelete('cascade');
            $table->unsignedInteger('gp_remark_id')->after('cls_tea_remark_id')->nullable();
            $table->foreign('gp_remark_id')->references('id')->on('remarks')->onDelete('cascade');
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
