<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDynamicFieldValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dynamic_field_values', function (Blueprint $table) {
            $table->increments('dynamic_field_value_id');
            $table->unsignedInteger('reference_id')->comment('reference to the related table row');
            $table->string('reference_table')->comment('reference to the related table name');
            $table->unsignedInteger('dynamic_field_id');
            $table->foreign('dynamic_field_id')
                ->references('id')->on('dynamic_fields');
            $table->string('dynamic_field_value');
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
        Schema::dropIfExists('dynamic_field_values');
    }
}
