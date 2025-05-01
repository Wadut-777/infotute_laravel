<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStudentTablePreAdmissionId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('admitted_students', function (Blueprint $table) {

            $table->unsignedInteger('pre_admission_id')->after('source')->nullable();
            $table->foreign('pre_admission_id')->references('id')->on('pre_admission_submissions')->onDelete('set null');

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
