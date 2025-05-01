<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGpSubLkVsept29 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('grade_period_class_subject_links', function (Blueprint $table) {
            $table->integer('decimal')->default(0)->after('avg_grade');
            $table->string('grade_scale_type')->default('percentage')->nullable()->after('decimal');
            $table->unsignedBigInteger('grade_scale_id')->nullable()->after('grade_scale_type');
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
