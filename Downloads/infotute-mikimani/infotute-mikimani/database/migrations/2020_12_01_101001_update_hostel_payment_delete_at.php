<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateHostelPaymentDeleteAt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hostel_room_bed_price_histories', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('effective_till');
        });
        Schema::table('hostel_room_payments', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('amount');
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
