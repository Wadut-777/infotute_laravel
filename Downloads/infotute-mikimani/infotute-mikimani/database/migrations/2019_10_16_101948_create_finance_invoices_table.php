<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFinanceInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('finance_invoices', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('fees_id');
            $table->foreign('fees_id')->references('id')->on('finance_fees')->onDelete('cascade');

            $table->unsignedInteger('student_id');
            $table->foreign('student_id')->references('id')->on('admitted_students')->onDelete('cascade');

            $table->date('invoice_date');
            $table->date('due_date');
            $table->string('discount_label')->nullable();
            $table->integer('discount_qty')->nullable();
            $table->string('discount_type')->nullable();

            $table->timestamp('deleted_at')->nullable();
            $table->string('status')->default('active');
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
        Schema::dropIfExists('finance_invoices');
    }
}
