<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBookConditionPenaltyToLibrarySettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('library_settings', function (Blueprint $table) {
            $table->double('book_damage_penalty',10,2)
                ->after('penalty_in');
            $table->enum('book_damage_penalty_in',['inr','percent'])
                ->default('inr')
                ->after('book_damage_penalty');
            $table->double('book_lost_penalty',10,2)
                ->after('book_damage_penalty_in');
            $table->enum('book_lost_penalty_in',['inr','percent'])
                ->default('inr')
                ->after('book_lost_penalty');
            $table->double('book_stolen_penalty',10,2)
                ->after('book_lost_penalty_in');
            $table->enum('book_stolen_penalty_in',['inr','percent'])
                ->default('inr')
                ->after('book_stolen_penalty');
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
            $table->dropColumn(['book_damage_penalty','book_damage_penalty_in','book_lost_penalty','book_lost_penalty_in','book_stolen_penalty','book_stolen_penalty_in']);
        });
    }
}
