<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLateFeeRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('late_fee_rules', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('late_fees_id');
            $table->foreign('late_fees_id')->references('id')->on('late_fees')->onDelete('cascade');

            $table->unsignedInteger('start');
            $table->unsignedInteger('end');
            $table->unsignedInteger('interval');
            $table->float('qty',6,2);
            $table->string('type',30);

            $table->string('status',30)->default('active');
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('late_fee_rules');
    }
}
