<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDynamicFieldsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dynamic_fields', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('dynamic_group_id');
            $table->unsignedInteger('field_type_id');
            $table->unsignedInteger('field_rule_id');
            $table->unsignedInteger('field_validation_id');

            $table->foreign('dynamic_group_id')->references('id')->on('dynamic_groups')->onDelete('cascade');
            $table->String("label_name",30);
            $table->foreign('field_type_id')->references('id')->on('field_types')->onDelete('cascade');
            $table->foreign('field_rule_id')->references('id')->on('field_rules')->onDelete('cascade')->nullable();
            $table->foreign('field_validation_id')->references('id')->on('field_validations')->onDelete('cascade')->nullable();
            $table->String("delatable",3)->default("yes");
            $table->String("field_id")->nullable();
            $table->String("status",8)->default("active");
            $table->integer("position")->default(0);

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
        Schema::dropIfExists('dynamic_fields');
    }
}
