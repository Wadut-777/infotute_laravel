<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('assessment_category_id');
            $table->foreign('assessment_category_id')->references('id')->on('assessment_category')->onDelete('cascade');

            $table->string('name');
            $table->integer('max_point');
            $table->integer('pass_point');
            $table->integer('published')->default(0);
            $table->string('status')->default('active');
            $table->integer('overall_count');
            $table->string('grade_scale_type');

            $table->integer('grade_scale_id');

            $table->unsignedInteger('grade_period_id')->nullable();
            $table->foreign('grade_period_id')->references('id')->on('grade_periods')->onDelete('cascade');

            $table->integer('applies_to');
            $table->string('description')->nullable();
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->string('attachment')->nullable();

            $table->string('exam_type',30)->nullable();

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
        Schema::dropIfExists('assessments');
    }
}
