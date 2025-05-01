<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLibraryMemberOutsidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('library_member_outsiders', function (Blueprint $table) {
            $table->increments('lmo_id');
            $table->string('lmo_full_name');
            $table->string('lmo_contact_number');
            $table->string('lmo_email');
            $table->string('lmo_address');
            $table->string('lmo_photo')->default('dummy_user.png');
            $table->enum('lmo_status',['active','disabled']);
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
        Schema::dropIfExists('library_member_outsiders');
    }
}
