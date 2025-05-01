<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHostelWardenAllocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hostel_warden_allocations', function (Blueprint $table) {
            $table->increments('id');

            $table->string('type');
            $table->integer('type_id');
            $table->string('warden_type');
            $table->integer('warden_id');

            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('discharge_at')->nullable();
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
        Schema::dropIfExists('hostel_warden_allocations');
    }
}
