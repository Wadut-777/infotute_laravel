<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAssetAssignmentV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('asset_assignments', function (Blueprint $table) {
            $table->unsignedInteger('asset_copy_id')->nullable()->after('asset_id');
            $table->foreign('asset_copy_id')->references('id')->on('asset_copies')->onDelete('cascade');

            $table->dateTime('assigned_on')->change();
            $table->dateTime('due_on')->nullable(true)->change();
            $table->dateTime('returned_on')->nullable(true)->change();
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
