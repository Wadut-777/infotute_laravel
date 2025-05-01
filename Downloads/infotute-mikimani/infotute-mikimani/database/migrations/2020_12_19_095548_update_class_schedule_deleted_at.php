<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateClassScheduleDeletedAt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('time_set_periods', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('break');
        });
        Schema::table('section_time_sets', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('time_sets_id');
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
