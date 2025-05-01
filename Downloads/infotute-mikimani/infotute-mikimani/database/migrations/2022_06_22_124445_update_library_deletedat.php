<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLibraryDeletedat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('library_members', function (Blueprint $table) {
            $table->timestamp("deleted_at")->nullable();
        });

        Schema::table('book_issues', function (Blueprint $table) {
            $table->timestamp("deleted_at")->nullable();
        });

        Schema::table('book_issue_masters', function (Blueprint $table) {
            $table->timestamp("deleted_at")->nullable();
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
