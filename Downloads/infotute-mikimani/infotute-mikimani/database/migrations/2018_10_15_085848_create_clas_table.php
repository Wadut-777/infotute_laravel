<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('code');
            $table->integer('student_limit');

            $table->string('type',20)->nullable();
            $table->unsignedInteger('type_id')->nullable();

            $table->date('start')->nullable();
            $table->date('end')->nullable();

            /*$table->unsignedInteger('departmentid')->nullable();
            $table->foreign('departmentid')->references('id')->on('departments')->onDelete('cascade');*/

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
        Schema::dropIfExists('clas');
    }
}
