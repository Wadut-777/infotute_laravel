<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAcademicSessions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('l_m_s_quizzes', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('l_m_s_workshops', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('academic_link_subject_classes', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('elective_subjects_allocations', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('finance_fees', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('grade_periods', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('assessment_category', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('pre_admission_submissions', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('time_sets', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('staff_attendances', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('student_attendances', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('teacher_attendances', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('subject_allocations', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('teacher_class_capables', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });
        Schema::table('teacher_subject_capables', function (Blueprint $table) {
            $table->unsignedInteger('acc_session_id')->after('id')->nullable();
            $table->foreign('acc_session_id')->references('id')->on('academic_sessions')->onDelete('set null');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('l_m_s_quizzes', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('l_m_s_workshops', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('l_m_s_assignments', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('academic_link_subject_classes', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('elective_subjects_allocations', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('finance_fees', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('grade_periods', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('assessment_category', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('pre_admission_submissions', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('time_sets', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('staff_attendances', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('student_attendances', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('teacher_attendances', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('subject_allocations', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('teacher_class_capables', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
        Schema::table('teacher_subject_capables', function (Blueprint $table) {
            $table->dropForeign(['acc_session_id']);
        });
    }
}
