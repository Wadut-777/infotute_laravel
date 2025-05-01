<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDynamicFieldGroupLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dynamic_field_group_links', function (Blueprint $table) {
            $table->increments('d_f_g_l_id');
            $table->unsignedInteger('linked_table_id')->comment('fk_of_linked_table');
            $table->string('linked_table_name');
            $table->unsignedInteger('fk_dynamic_groups_id');
            $table->foreign('fk_dynamic_groups_id')
            ->references('id')->on('dynamic_groups');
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
        Schema::dropIfExists('dynamic_field_group_links');
    }
}
