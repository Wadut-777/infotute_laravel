<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->boolean('enable')->after('name')->default(0);
            $table->boolean('admin')->after('enable')->default(0);
            $table->boolean('student')->after('admin')->default(0);
            $table->boolean('teacher')->after('student')->default(0);
            $table->boolean('staff')->after('teacher')->default(0);
            $table->boolean('parent')->after('staff')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
