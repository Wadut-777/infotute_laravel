<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeaveRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('l_m_id');
            $table->foreign('l_m_id')->references('id')->on('leave_managements')->ondelete('cascade');

            $table->date('date_from');
            $table->date('date_till');
            $table->integer('halfday')->default(0);
            $table->string('reason',1000);
            $table->string('attachment',100);

            $table->string('status',20)->default('pending');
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
        Schema::dropIfExists('leave_requests');
    }
}
