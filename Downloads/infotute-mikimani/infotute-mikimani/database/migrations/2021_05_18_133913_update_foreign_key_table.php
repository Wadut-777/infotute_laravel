<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateForeignKeyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('online_attendances', function (Blueprint $table) {
            $table->unsignedInteger('period_id')->change();
            $table->foreign('period_id')->references('id')->on('online_section_periods')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('online_attendances', function (Blueprint $table) {
            //
        });
    }
}
