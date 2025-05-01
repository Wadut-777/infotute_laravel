<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssessmentCategoryClassSubjectLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ass_cat_cls_sub_links', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('acc_link_sub_cls_id');
            $table->foreign('acc_link_sub_cls_id')->references('id')->on('academic_link_subject_classes')->onDelete('cascade');

            $table->unsignedInteger('ass_cat_id');
            $table->foreign('ass_cat_id')->references('id')->on('assessment_category')->onDelete('cascade');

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
        Schema::dropIfExists('assessment_category_class_subject_links');
    }
}
