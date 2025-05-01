<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAssClsSubLinkVFeb7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assessment_class_subject_links', function (Blueprint $table) {
            $table->float('max_point')->after('weight')->default(1);
            $table->float('pass_point')->after('max_point')->default(1);
            $table->integer('duration')->after('pass_point')->default(1);
            $table->integer('overall_count')->after('duration')->default(0);
            $table->string('grade_scale_type',30)->after('overall_count')->default('percentage');
            $table->integer('grade_scale_id')->after('grade_scale_type')->default(0);
            $table->string('exam_type',30)->after('grade_scale_id')->default('sitting');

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
