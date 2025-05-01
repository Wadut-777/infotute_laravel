<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClassSubjectCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('class_subject_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('acc_lk_sub_class_id');
            $table->foreign('acc_lk_sub_class_id')->references('id')->on('academic_link_subject_classes')->ondelete('cascade');
            $table->unsignedInteger('subject_category_id');
            $table->foreign('subject_category_id')->references('id')->on('subject_categories')->ondelete('cascade');
            $table->string('status')->default('active');
            $table->timestamp('deleted_at')->nullable();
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
        Schema::dropIfExists('class_subject_categories');
    }
}
