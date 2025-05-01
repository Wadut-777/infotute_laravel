<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLsApplicableForToLibrarySettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('library_settings', function (Blueprint $table) {
            $table->enum('ls_applicable_for',['common','teacher','student'])
                ->unique()
                ->default('common')
                ->after('ls_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('library_settings', function (Blueprint $table) {
            $table->dropColumn('ls_applicable_for');
        });
    }
}
