<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeaveManagementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_managements', function (Blueprint $table) {
            $table->increments('id');

            $table->string('user_type',20);
            $table->integer('user_id');

            $table->unsignedInteger('leave_type_id');
            $table->foreign('leave_type_id')->references('id')->on('leaves')->onDelete('cascade');
            $table->integer('leave_assigned');

            $table->date('valid_from');
            $table->date('valid_till');

            $table->string('status',20)->default('active');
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
        Schema::dropIfExists('leave_managements');
    }
}
