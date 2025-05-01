<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdmittedStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admitted_students', function (Blueprint $table) {
            $table->increments('id');
            $table->string('roll_no')->nullable();
            $table->string('source')->default('direct');

            $table->unsignedInteger('section_id')->nullable();
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('set null');

            /*$table->unsignedInteger('session_id')->nullable();
            $table->foreign('session_id')->references('id')->on('academic_student_sessions')->onDelete('cascade');*/

            $table->unsignedInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('parents')->onDelete('set null');

            $table->unsignedInteger('stoppage_id')->nullable();
            $table->foreign('stoppage_id')->references('id')->on('vehicle_route_stoppages')->onDelete('set null');

            $table->unsignedInteger('vehicle_id')->nullable();
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');

            $table->date('vehicle_alloted_on')->nullable();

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
        Schema::dropIfExists('admitted_students');
    }
}
