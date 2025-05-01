<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AgainUpdateDeletedat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('field_options', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('option_name');
        });
        Schema::table('field_rules', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('rule_type');
        });
        Schema::table('field_types', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('field_type');
        });
        Schema::table('field_validations', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('validator_name');
        });
        Schema::table('file_types', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('file_type');
        });
        Schema::table('elective_subjects_allocations', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('section_id');
        });
        Schema::table('teacher_class_capables', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('class_id');
        });
        Schema::table('teacher_subject_capables', function ($table) {
            $table->timestamp("deleted_at")->nullable()->after('class_id');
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
