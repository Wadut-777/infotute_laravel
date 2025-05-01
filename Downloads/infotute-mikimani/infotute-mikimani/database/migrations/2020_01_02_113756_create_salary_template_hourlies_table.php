<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalaryTemplateHourliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_template_hourlies', function (Blueprint $table) {
            $table->increments('id');

            $table->string("grade_name",40);
            $table->integer("hourly_rate")->default(0);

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
        Schema::dropIfExists('salary_template_dailies');
    }
}
