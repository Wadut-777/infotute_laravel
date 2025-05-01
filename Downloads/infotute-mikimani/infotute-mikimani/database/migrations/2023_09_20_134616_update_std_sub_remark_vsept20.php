<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStdSubRemarkVsept20 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_subject_remarks', function (Blueprint $table) {
            $table->float('total',10,2)->nullable()->after('comment');
            $table->float('value',10,2)->nullable()->after('total');
            $table->float('weight',10,2)->nullable()->after('value');
            $table->float('contribution',10,2)->nullable()->after('weight');
            $table->integer('position')->nullable()->after('contribution');
            $table->string('grade')->nullable()->after('position');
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
