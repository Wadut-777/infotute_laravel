<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('postals', function (Blueprint $table) {
            $table->increments('id');

            $table->string('postal_to',500);
            $table->string('postal_from',500);
            $table->string('reference_no',100);
            $table->date('postal_date');
            $table->string('postal_type',10);
            $table->string('postal_description',500);
            $table->string('meet_type');
            $table->integer('meet_type_id');

            $table->string('status')->default('pending');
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
        Schema::dropIfExists('postals');
    }
}
