<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalarySlipEmpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_slip_emps', function (Blueprint $table) {
            $table->increments('id');

            $table->string("emp_type","20");
            $table->integer("emp_type_id");

            $table->string("type","30");
            $table->date('pay_month');
            $table->timestamp('paid_on');

            $table->integer("hourly_rate")->default(0);
            $table->integer("hours")->default(0);
            $table->integer("basic_salary")->default(0);
            $table->integer("overtime")->default(0);
            $table->string("payment_type",20);
            $table->string("description",500)->nullable();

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
        Schema::dropIfExists('salary_slip_emps');
    }
}
