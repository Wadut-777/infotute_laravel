<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateSectionGpResultVoct30 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('section_gp_results', function (Blueprint $table) {

            $table->unsignedInteger('master_close')->after('marksheet_date')->default(1);
            $table->timestamp('master_close_time')->nullable()->after('master_close');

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
