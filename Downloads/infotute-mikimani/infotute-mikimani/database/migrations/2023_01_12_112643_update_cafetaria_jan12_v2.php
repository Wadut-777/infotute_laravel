<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCafetariaJan12V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('serving_categories', function (Blueprint $table) {
            $table->dropColumn('serve_start_time');
            $table->dropColumn('serve_end_time');
        });

        Schema::table('serving_categories', function (Blueprint $table) {
            $table->time('serve_start_time')->after('name');
            $table->time('serve_end_time')->after('serve_start_time');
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
