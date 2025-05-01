<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalaryAllowancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_allowances', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('stm_id');
            $table->foreign('stm_id')->references('id')->on('salary_template_monthlies')->onDelete('cascade');

            $table->string('allowance_name',40);
            $table->string('type',10);
            $table->integer('quantity');

            $table->string("status")->default("active");
            $table->timestamp("deleted_at")->nullable();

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
        Schema::dropIfExists('salary_allowances');
    }
}
