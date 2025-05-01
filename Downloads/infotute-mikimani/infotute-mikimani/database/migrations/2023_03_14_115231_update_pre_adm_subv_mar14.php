<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdatePreAdmSubvMar14 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pre_admission_submissions', function (Blueprint $table) {
            $table->string('f_name',100)->after('points_secured')->nullable();
            $table->string('l_name',100)->after('f_name')->nullable();
            $table->string('mobile',15)->after('l_name')->nullable();
            $table->date('dob')->after('mobile')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
