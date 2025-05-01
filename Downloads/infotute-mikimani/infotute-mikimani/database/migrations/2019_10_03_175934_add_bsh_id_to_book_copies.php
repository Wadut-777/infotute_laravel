<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBshIdToBookCopies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::table('book_copies', function (Blueprint $table) {
            $table->unsignedInteger('bsh_id')->after('book_copies_unique_id');
            $table->foreign('bsh_id')
                ->references('bsh_id')->on('book_stock_histories');
        });*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_copies', function (Blueprint $table) {
            $table->dropForeign('bsh_id');
            $table->dropColumn('bsh_id');
        });
    }
}
