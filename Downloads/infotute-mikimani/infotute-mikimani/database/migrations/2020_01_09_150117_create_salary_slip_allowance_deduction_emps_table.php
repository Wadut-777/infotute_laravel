<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalarySlipAllowanceDeductionEmpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_slip_allowance_deduction_emps', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('s_s_id');
            $table->foreign('s_s_id')->references('id')->on('salary_slip_emps')->onDelete('cascade');

            $table->string("name",50);
            $table->string("type",20);
            $table->integer("quantity");
            $table->string("allow_or_deduc",50);

            $table->string("status",10)->default("active");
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
        Schema::dropIfExists('salary_slip_allowance_deduction_emps');
    }
}
