<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class SubjectImage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academic_link_subject_classes', function (Blueprint $table) {
            $table->string('image', 100)->nullable()->after('subject_id');
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->string('image', 100)->nullable()->after('type_id');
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
