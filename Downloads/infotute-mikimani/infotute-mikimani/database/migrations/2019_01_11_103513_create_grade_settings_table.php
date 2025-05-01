<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGradeSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grade_settings', function (Blueprint $table) {
            $table->increments('id');

            $table->string('over_all_score_type')->default('percentage');
            $table->integer('type_id')->nullable();
            $table->integer('display_over_all_score')->default('1');
            $table->integer('set_up_weighted_categories')->default('1');
            $table->integer('score_calculation_without_grade_entry')->default('1');
            $table->integer('grade_book_display')->default('0');
            $table->integer('grade_period')->default('1');
            $table->integer('common_grade_period')->default('1');
            $table->integer('common_category_weight')->default('1');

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
        Schema::dropIfExists('grade_settings');
    }
}
