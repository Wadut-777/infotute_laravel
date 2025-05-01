<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsActiveToBookCopyConditions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_copy_conditions', function (Blueprint $table) {
            $table->enum('is_active',['yes','no'])
                ->default('yes')
                ->after('book_copy_condition');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_copy_conditions', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
}
