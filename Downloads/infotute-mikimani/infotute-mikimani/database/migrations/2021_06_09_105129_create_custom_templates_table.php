<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_templates', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('session_id')->nullable();
            $table->foreign('session_id')->references('id')->on('academic_sessions')->onDelete('set null');
            $table->string('name',50);
            $table->string('type',50);
            $table->string('applicable',50);
            $table->string('json_name',300)->nullable();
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
        Schema::dropIfExists('custom_templates');
    }
}
