<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEvent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->unsignedInteger('organiser')->nullable(false)->change();
            $table->foreign('organiser')->references('id')->on('logins')->onDelete('cascade');

            $table->dropColumn('category');
            $table->integer('category_id')->nullable()->after('organiser');
            $table->foreign('category_id')->references('id')->on('event_categories')->onDelete('cascade');

            $table->integer('min_attendees')->nullable(false)->change();
            $table->integer('max_attendees')->nullable(false)->change();
            $table->string('event_type',30)->nullable(false)->change();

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
