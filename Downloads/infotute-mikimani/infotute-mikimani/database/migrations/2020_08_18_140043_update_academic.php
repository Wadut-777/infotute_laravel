<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAcademic extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academic_courses', function (Blueprint $table) {
            $table->string('short_code',10)->after('name');
            $table->integer('duration')->after('short_code');
            $table->string('description',1000)->after('duration')->nullable();

            $table->boolean('has_specialization')->after('description');
            $table->integer('seat')->after('specialization')->nullable();
            $table->string('term_type',10)->after('seat')->nullable();
            $table->integer('term_type_duration')->after('term_type')->nullable();
        });

        Schema::table('academic_specializations', function (Blueprint $table) {
            $table->string('short_code',10)->after('name');
            $table->string('description',1000)->after('short_code')->nullable();
            $table->integer('seat')->after('description');
            $table->string('term_type',10)->after('seat');
            $table->integer('term_type_duration')->after('term_type');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->string('description',1000)->after('status')->nullable();
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->string('description',1000)->after('status')->nullable();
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
