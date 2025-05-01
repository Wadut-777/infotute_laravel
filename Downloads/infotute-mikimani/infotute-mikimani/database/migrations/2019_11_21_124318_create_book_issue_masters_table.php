<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookIssueMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_issue_masters', function (Blueprint $table) {
            $table->increments('bim_id');
            $table->string('bim_unique_id');
            $table->unsignedInteger('lm_id');
            $table->foreign('lm_id')
                ->references('lm_id')->on('library_members');
            $table->string('im_remarks',1000)->nullable();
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
        Schema::dropIfExists('book_issue_masters');
    }
}
