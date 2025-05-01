<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLibraryMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('library_members', function (Blueprint $table) {
            $table->increments('lm_id');
            $table->string('lm_type')->comment('Member referring table name');
            $table->integer('lm_ref_id')->comment('member referring id');
            $table->string('lm_unique_id');
            $table->date('lm_activation_date');
            $table->date('lm_expiry_date');
            $table->enum('lm_status',['active','disabled']);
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
        Schema::dropIfExists('library_members');
    }
}
