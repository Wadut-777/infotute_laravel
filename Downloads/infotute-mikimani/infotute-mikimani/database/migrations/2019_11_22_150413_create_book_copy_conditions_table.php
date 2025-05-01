<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookCopyConditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_copy_conditions', function (Blueprint $table) {
            $table->increments('bcc_id');
            $table->unsignedInteger('book_copy_id');
            $table->foreign('book_copy_id')
                ->references('book_copy_id')->on('book_copies');
            $table->unsignedInteger('for_bcc_id')->nullable()->comment('Only available for respective damaged : repairing or repairing : repaired or lost, stolen : found');
            $table->foreign('for_bcc_id')
                ->references('bcc_id')->on('book_copy_conditions');
            $table->enum('book_copy_condition',['damaged','repairing','repaired','lost','stolen','found']);
            $table->string('bcc_remarks',1000);
            $table->unsignedInteger('lm_id')->nullable()->comment('Book copy damaged by, if available');
            $table->foreign('lm_id')
                ->references('lm_id')->on('library_members');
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
        Schema::dropIfExists('book_copy_conditions');
    }
}
