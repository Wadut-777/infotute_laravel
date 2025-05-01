<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportDownloadHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_download_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('custom_template_id');
            $table->foreign('custom_template_id')->references('id')->on('report_templates')->onDelete('cascade');
            $table->string('name',100);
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
        Schema::dropIfExists('report_download_histories');
    }
}
