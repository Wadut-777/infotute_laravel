<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComplainActionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complain_actions', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('complain_id');
            $table->foreign('complain_id')->references('id')->on('complains')->onDelete('cascade');

            $table->unsignedInteger('login_assigned_id');
            $table->foreign('login_assigned_id')->references('id')->on('logins')->onDelete('cascade');

            $table->string('description',400)->nullable();
            $table->string('file',400)->nullable();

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
        Schema::dropIfExists('complain_actions');
    }
}
