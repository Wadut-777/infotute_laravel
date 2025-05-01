<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportTemplateElementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_template_elements', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('rep_tem_id');
            $table->foreign('rep_tem_id')->references('id')->on('report_templates')->onDelete('cascade');
            $table->unsignedInteger('dy_field_id')->nullable();
            $table->foreign('dy_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');
            $table->string('static_field')->nullable();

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
        Schema::dropIfExists('report_template_elements');
    }
}
