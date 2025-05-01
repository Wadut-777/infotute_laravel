<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAssGpLinksVsept20 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ass_cat_cls_sub_links', function (Blueprint $table) {
            $table->float('lowest_grade',10,2)->nullable()->after('weight');
            $table->float('highest_grade',10,2)->nullable()->after('lowest_grade');
            $table->float('avg_grade',10,2)->nullable()->after('highest_grade');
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
