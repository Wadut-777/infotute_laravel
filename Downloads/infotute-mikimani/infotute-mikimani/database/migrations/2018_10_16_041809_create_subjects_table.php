<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('code');
            $table->integer('credit');
            $table->string('subject_type');
            $table->integer('student_limit')->nullable();

            /*$table->unsignedInteger('sectionid');
            $table->foreign('sectionid')->references('id')->on('sections')->onDelete('cascade');*/

            $table->string('type',20)->nullable();
            $table->unsignedInteger('type_id')->nullable();

            $table->string('status')->default('active');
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
        Schema::dropIfExists('subjects');
    }
}
