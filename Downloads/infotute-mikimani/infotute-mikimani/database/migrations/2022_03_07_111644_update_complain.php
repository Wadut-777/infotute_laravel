<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateComplain extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('complains', function ($table) {
            $table->unsignedInteger('complain_category_id')->change();
            $table->foreign('complain_category_id')->references('id')->on('complain_categories')->onDelete('cascade');
            $table->timestamp("deleted_at")->nullable()->after('complain_category_id');
        });

        Schema::table('complain_categories', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('status');
        });

        Schema::table('complain_category_heads', function ($table) {
            $table->unsignedInteger('category_id')->change();
            $table->foreign('category_id')->references('id')->on('complain_categories')->onDelete('cascade');
            $table->timestamp("deleted_at")->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
