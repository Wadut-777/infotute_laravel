<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalaryAllowanceDeductionEmpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_allowance_deduction_emps', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger("s_emp_id");
            $table->foreign("s_emp_id")->references("id")->on("salary_emps")->onDelete("cascade");

            $table->string("name",50);
            $table->string("type",20);
            $table->integer("quantity");
            $table->string("allow_or_deduc",50);
            $table->integer("allow_or_deduc_id")->nullable();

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
        Schema::dropIfExists('salary_allowance_deduction_emps');
    }
}
