<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomTemplateResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_template_results', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('cus_temp_id')->nullable();
            $table->foreign('cus_temp_id')->references('id')->on('custom_templates')->onDelete('set null');
            $table->string('type');
            $table->unsignedInteger('type_id');
            $table->string('image_name',300)->nullable();
            $table->string('pdf_name',300)->nullable();

            $table->string('status',10)->default('active');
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
        Schema::dropIfExists('custom_template_results');
    }
}
