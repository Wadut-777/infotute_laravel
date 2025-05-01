<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreAdmissionFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_admission_forms', function (Blueprint $table) {
            $table->increments('id');

            $table->string('form_name',100);
            $table->timestamp('start_date');
            $table->timestamp('last_date');
            $table->timestamp('payment_last_date')->nullable();
            $table->string('selection_criteria',30);
            $table->integer('extra_activity_point')->nullable();

            $table->unsignedInteger('acc_session_id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');

            $table->string('description',1000)->nullable();
            $table->string('status',30)->default('draft');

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
        Schema::dropIfExists('pre_admission_forms');
    }
}
