<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDynamicGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dynamic_groups', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('group_type_id');

            $table->String('group_name',30);
            $table->foreign('group_type_id')->references('id')->on('group_types')->onDelete('cascade');
            $table->String('deletable',3)->default("yes");
            $table->String("status",8)->default("active");
            $table->integer("position")->default(0);

            $table->timestamp("deleted_at")->nullable();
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
        Schema::dropIfExists('dynamic_groups');
    }
}
