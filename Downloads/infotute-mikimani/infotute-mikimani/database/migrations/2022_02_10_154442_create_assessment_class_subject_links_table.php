<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssessmentClassSubjectLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessment_class_subject_links', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_link_sub_cls_id');
            $table->foreign('acc_link_sub_cls_id')->references('id')->on('academic_link_subject_classes')->onDelete('cascade');

            $table->unsignedInteger('assessment_id');
            $table->foreign('assessment_id')->references('id')->on('assessments')->onDelete('cascade');

            $table->Integer('weight')->default(0);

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
        Schema::dropIfExists('assessment_class_subject_links');
    }
}
