<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLMSAssignmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('l_m_s_assignments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('subject_id');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');

            $table->string('title',100);
            $table->string('description',1000);
            $table->integer('online_submit')->default(0);
            $table->integer('word_limit')->default(0);
            $table->integer('file_upload')->default(0);
            $table->integer('file_size')->default(0);
            $table->integer('max_attachment')->default(0);
            $table->integer('score')->default(0);
            $table->date('available_date')->nullable();
            $table->time('available_time')->nullable();
            $table->date('due_date')->nullable();
            $table->time('due_time')->nullable();
            $table->integer('enable_submit_after_due')->default(0);

            $table->string('status')->default('draft');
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
        Schema::dropIfExists('l_m_s_assignments');
    }
}
