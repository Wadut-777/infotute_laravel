<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGradePeriodClassSubjectLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grade_period_class_subject_links', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_link_sub_cls_id');
            $table->foreign('acc_link_sub_cls_id')->references('id')->on('academic_link_subject_classes')->onDelete('cascade');

            $table->unsignedInteger('section_id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');

            $table->unsignedInteger('gr_period_id');
            $table->foreign('gr_period_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->Integer('weight')->default(1);

            $table->string('status',30)->default("active");
            $table->timestamp("deleted_at")->nullable();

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
        Schema::dropIfExists('grade_period_class_subject_links');
    }
}
