<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionValueDatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_value_datas', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pre_admission_id');
            $table->foreign('pre_admission_id')->references('id')->on('pre_admission_submissions')->onDelete('cascade');

            $table->unsignedInteger('dynamic_field_id');
            $table->foreign('dynamic_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');

            $table->String("value")->nullable();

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
        Schema::dropIfExists('pre_admission_value_datas');
    }
}
