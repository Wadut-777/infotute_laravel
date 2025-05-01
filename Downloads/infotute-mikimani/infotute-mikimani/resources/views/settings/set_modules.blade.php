@extends('layouts.UI.master')

@section('title')
    Settings-Modules || APEX INFOTUTE
@endsection

@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Modules On/Off</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="expanel expanel-secondary">
                                        <div class="expanel-heading">
                                            <div class="row">
                                                <div class="col-sm-7">Modules</div>
                                                <div class="col-sm-5">Applicable For</div>
                                            </div>
                                        </div>
                                        <div class="expanel-body">
                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->teacher->enable==1) checked @endif class="custom-switch-input clsModules" value="teacher" data-module="teacher">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Teacher</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Teacher Module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of teachers when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->teacher->type->admin==1) checked @endif data-module="teacher" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->teacher->type->teacher==1) checked @endif data-module="teacher" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->teacher->type->student==1) checked @endif data-module="teacher" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->teacher->type->parent==1) checked @endif data-module="teacher" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->teacher->type->staff==1) checked @endif data-module="teacher" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->student->enable==1) checked @endif class="custom-switch-input clsModules" value="student"  data-module="student">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Student</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable parents module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of parents when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->student->type->admin==1) checked @endif data-module="student" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->student->type->teacher==1) checked @endif data-module="student" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->student->type->student==1) checked @endif data-module="student" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->student->type->parent==1) checked @endif data-module="student" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->student->type->staff==1) checked @endif data-module="student" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->staff->enable==1) checked @endif class="custom-switch-input clsModules" value="staff" data-module="staff">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Staff</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable parents module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of parents when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->staff->type->admin==1) checked @endif data-module="staff" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->staff->type->teacher==1) checked @endif data-module="staff" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->staff->type->student==1) checked @endif data-module="staff" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->staff->type->parent==1) checked @endif data-module="staff" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->staff->type->staff==1) checked @endif data-module="staff" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->parent->enable==1) checked @endif class="custom-switch-input clsModules" value="parent" data-module="parent">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Parent</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable parents module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of parents when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->parent->type->admin==1) checked @endif data-module="parent" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->parent->type->teacher==1) checked @endif data-module="parent" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->parent->type->student==1) checked @endif data-module="parent" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->parent->type->parent==1) checked @endif data-module="parent" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->parent->type->staff==1) checked @endif data-module="parent" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->attendance->enable==1) checked @endif class="custom-switch-input clsModules" value="attendance" data-module="attendance">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Attendance</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->attendance->type->admin==1) checked @endif data-module="attendance" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->attendance->type->teacher==1) checked @endif data-module="attendance" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->attendance->type->student==1) checked @endif data-module="attendance" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->attendance->type->parent==1) checked @endif data-module="attendance" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->attendance->type->staff==1) checked @endif data-module="attendance" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->assessment_grading->enable==1) checked @endif class="custom-switch-input clsModules" value="assessment_grading" data-module="assessment_grading">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Assessment & Gradings</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Assessment & Grading globally or for individual user roles. Note that disabling Assessment & Grading module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->assessment_grading->type->admin==1) checked @endif data-module="assessment_grading" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->assessment_grading->type->teacher==1) checked @endif data-module="assessment_grading" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->assessment_grading->type->student==1) checked @endif data-module="assessment_grading" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->assessment_grading->type->parent==1) checked @endif data-module="assessment_grading" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->assessment_grading->type->staff==1) checked @endif data-module="assessment_grading" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->health->enable==1) checked @endif class="custom-switch-input clsModules" value="health" data-module="health">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Health Records</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable the Health Record Module globally or for individual user roles.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->health->type->admin==1) checked @endif data-module="health" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->health->type->teacher==1) checked @endif data-module="health" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->health->type->student==1) checked @endif data-module="health" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->health->type->parent==1) checked @endif data-module="health" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->health->type->staff==1) checked @endif data-module="health" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->lms->enable==1) checked @endif class="custom-switch-input clsModules" value="lms" data-module="lms">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Learning Management System</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable the LMS Module globally or for individual user roles. Disabling LMS will not disable subject discussions on Social Learning.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->lms->type->admin==1) checked @endif data-module="lms" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->lms->type->teacher==1) checked @endif data-module="lms" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->lms->type->student==1) checked @endif data-module="lms" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->lms->type->parent==1) checked @endif data-module="lms" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->lms->type->staff==1) checked @endif data-module="lms" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->events->enable==1) checked @endif class="custom-switch-input clsModules" value="events" data-module="events">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Events</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Events Module globally or for individual user roles. Note that any Event notifications sent to disabled user-profiles doesn't stop sending emails or SMS notifications</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->events->type->admin==1) checked @endif data-module="events" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->events->type->teacher==1) checked @endif data-module="events" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->events->type->student==1) checked @endif data-module="events" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->events->type->parent==1) checked @endif data-module="events" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->events->type->staff==1) checked @endif data-module="events" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->notice_board->enable==1) checked @endif class="custom-switch-input clsModules" value="notice_board" data-module="notice_board">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Notices</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable the Notice Board Module globally or for individual user roles. Note that any Notice Board notifications sent to disabled user profiles doesn't stop sending emails or SMS notifications</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->notice_board->type->admin==1) checked @endif data-module="notice_board" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->notice_board->type->teacher==1) checked @endif data-module="notice_board" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->notice_board->type->student==1) checked @endif data-module="notice_board" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->notice_board->type->parent==1) checked @endif data-module="notice_board" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->notice_board->type->staff==1) checked @endif data-module="notice_board" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->finance_fees->enable==1) checked @endif class="custom-switch-input clsModules" value="finance_fees" data-module="finance_fees">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Fees & Invoicing</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Fee & Invoicing Module globally or for individual user roles. Note that any invoice notifications sent to disabled user profiles doesn't stop sending emails, SMS or mobile app push notifications</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->finance_fees->type->admin==1) checked @endif data-module="finance_fees" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->finance_fees->type->teacher==1) checked @endif data-module="finance_fees" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->finance_fees->type->student==1) checked @endif data-module="finance_fees" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->finance_fees->type->parent==1) checked @endif data-module="finance_fees" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->finance_fees->type->staff==1) checked @endif data-module="finance_fees" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->library->enable==1) checked @endif class="custom-switch-input clsModules" value="library" data-module="library">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Library</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->library->type->admin==1) checked @endif data-module="library" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->library->type->teacher==1) checked @endif data-module="library" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->library->type->student==1) checked @endif data-module="library" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->library->type->parent==1) checked @endif data-module="library" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->library->type->staff==1) checked @endif data-module="library" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->academic->enable==1) checked @endif class="custom-switch-input clsModules" value="academic" data-module="academic">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Academic</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->academic->type->admin==1) checked @endif data-module="academic" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->academic->type->teacher==1) checked @endif data-module="academic" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->academic->type->student==1) checked @endif data-module="academic" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->academic->type->parent==1) checked @endif data-module="academic" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->academic->type->staff==1) checked @endif data-module="academic" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->activities->enable==1) checked @endif class="custom-switch-input clsModules" value="activities" data-module="activities">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Activities</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->activities->type->admin==1) checked @endif data-module="activities" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->activities->type->teacher==1) checked @endif data-module="activities" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->activities->type->student==1) checked @endif data-module="activities" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->activities->type->parent==1) checked @endif data-module="activities" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->activities->type->staff==1) checked @endif data-module="activities" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->asset->enable==1) checked @endif class="custom-switch-input clsModules" value="asset" data-module="asset">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Asset</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->asset->type->admin==1) checked @endif data-module="asset" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->asset->type->teacher==1) checked @endif data-module="asset" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->asset->type->student==1) checked @endif data-module="asset" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->asset->type->parent==1) checked @endif data-module="asset" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->asset->type->staff==1) checked @endif data-module="asset" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->cafeteria->enable==1) checked @endif class="custom-switch-input clsModules" value="cafeteria" data-module="cafeteria">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Cafeteria</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->cafeteria->type->admin==1) checked @endif data-module="cafeteria" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->cafeteria->type->teacher==1) checked @endif data-module="cafeteria" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->cafeteria->type->student==1) checked @endif data-module="cafeteria" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->cafeteria->type->parent==1) checked @endif data-module="cafeteria" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->cafeteria->type->staff==1) checked @endif data-module="cafeteria" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->complain->enable==1) checked @endif class="custom-switch-input clsModules" value="complain" data-module="complain">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Complain</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->complain->type->admin==1) checked @endif data-module="complain" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->complain->type->teacher==1) checked @endif data-module="complain" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->complain->type->student==1) checked @endif data-module="complain" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->complain->type->parent==1) checked @endif data-module="complain" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->complain->type->staff==1) checked @endif data-module="complain" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>
                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->examination->enable==1) checked @endif class="custom-switch-input clsModules" value="examination" data-module="examination">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Examination</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->examination->type->admin==1) checked @endif data-module="examination" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->examination->type->teacher==1) checked @endif data-module="examination" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->examination->type->student==1) checked @endif data-module="examination" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->examination->type->parent==1) checked @endif data-module="examination" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->examination->type->staff==1) checked @endif data-module="examination" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->hostel->enable==1) checked @endif class="custom-switch-input clsModules" value="hostel" data-module="hostel">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Hostel</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hostel->type->admin==1) checked @endif data-module="hostel" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hostel->type->teacher==1) checked @endif data-module="hostel" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hostel->type->student==1) checked @endif data-module="hostel" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hostel->type->parent==1) checked @endif data-module="hostel" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hostel->type->staff==1) checked @endif data-module="hostel" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->hrms->enable==1) checked @endif class="custom-switch-input clsModules" value="hrms" data-module="hrms">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">HRMS</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hrms->type->admin==1) checked @endif data-module="hrms" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hrms->type->teacher==1) checked @endif data-module="hrms" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hrms->type->student==1) checked @endif data-module="hrms" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hrms->type->parent==1) checked @endif data-module="hrms" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->hrms->type->staff==1) checked @endif data-module="hrms" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->id_card->enable==1) checked @endif class="custom-switch-input clsModules" value="id_card" data-module="id_card">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">ID Card</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->id_card->type->admin==1) checked @endif data-module="id_card" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->id_card->type->teacher==1) checked @endif data-module="id_card" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->id_card->type->student==1) checked @endif data-module="id_card" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->id_card->type->parent==1) checked @endif data-module="id_card" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->id_card->type->staff==1) checked @endif data-module="id_card" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->messaging->enable==1) checked @endif class="custom-switch-input clsModules" value="messaging" data-module="messaging">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Messaging</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->messaging->type->admin==1) checked @endif data-module="messaging" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->messaging->type->teacher==1) checked @endif data-module="messaging" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->messaging->type->student==1) checked @endif data-module="messaging" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->messaging->type->parent==1) checked @endif data-module="messaging" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->messaging->type->staff==1) checked @endif data-module="messaging" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->pre_admission->enable==1) checked @endif class="custom-switch-input clsModules" value="pre_admission" data-module="pre_admission">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Pre-Admission</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->pre_admission->type->admin==1) checked @endif data-module="pre_admission" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->pre_admission->type->teacher==1) checked @endif data-module="pre_admission" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->pre_admission->type->student==1) checked @endif data-module="pre_admission" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->pre_admission->type->parent==1) checked @endif data-module="pre_admission" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->pre_admission->type->staff==1) checked @endif data-module="pre_admission" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->promotion_graduation->enable==1) checked @endif class="custom-switch-input clsModules" value="promotion_graduation" data-module="promotion_graduation">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Promotion & Graduation</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->promotion_graduation->type->admin==1) checked @endif data-module="promotion_graduation" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->promotion_graduation->type->teacher==1) checked @endif data-module="promotion_graduation" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->promotion_graduation->type->student==1) checked @endif data-module="promotion_graduation" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->promotion_graduation->type->parent==1) checked @endif data-module="promotion_graduation" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->promotion_graduation->type->staff==1) checked @endif data-module="promotion_graduation" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->report->enable==1) checked @endif class="custom-switch-input clsModules" value="report" data-module="report">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Report</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->report->type->admin==1) checked @endif data-module="report" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->report->type->teacher==1) checked @endif data-module="report" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->report->type->student==1) checked @endif data-module="report" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->report->type->parent==1) checked @endif data-module="report" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->report->type->staff==1) checked @endif data-module="report" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->school_structure->enable==1) checked @endif class="custom-switch-input clsModules" value="school_structure" data-module="school_structure">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">School Structure</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->school_structure->type->admin==1) checked @endif data-module="school_structure" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->school_structure->type->teacher==1) checked @endif data-module="school_structure" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->school_structure->type->student==1) checked @endif data-module="school_structure" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->school_structure->type->parent==1) checked @endif data-module="school_structure" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->school_structure->type->staff==1) checked @endif data-module="school_structure" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->training_placement->enable==1) checked @endif class="custom-switch-input clsModules" value="training_placement" data-module="training_placement">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Training & Placement</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->training_placement->type->admin==1) checked @endif data-module="training_placement" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->training_placement->type->teacher==1) checked @endif data-module="training_placement" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->training_placement->type->student==1) checked @endif data-module="training_placement" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->training_placement->type->parent==1) checked @endif data-module="teacher" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->training_placement->type->staff==1) checked @endif data-module="training_placement" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->transport->enable==1) checked @endif class="custom-switch-input clsModules" value="transport" data-module="transport">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Transport</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->transport->type->admin==1) checked @endif data-module="transport" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->transport->type->teacher==1) checked @endif data-module="transport" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->transport->type->student==1) checked @endif data-module="transport" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->transport->type->parent==1) checked @endif data-module="transport" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->transport->type->staff==1) checked @endif data-module="transport" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="custom-switch">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->visitor->enable==1) checked @endif class="custom-switch-input clsModules" value="visitor" data-module="visitor">
                                                        <span class="custom-switch-indicator"></span>
                                                        <span class="custom-switch-description">Visitor</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Library Module globally or for individual user roles. Note that disabling the module for specific user profiles doesn't stop the "due notifications" sent either by email or SMS</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->visitor->type->admin==1) checked @endif data-module="visitor" name="" value="admin">Admin
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->visitor->type->teacher==1) checked @endif data-module="visitor" name="" value="teacher">Teacher
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->visitor->type->student==1) checked @endif data-module="visitor" name="" value="student">Student
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->visitor->type->parent==1) checked @endif data-module="visitor" name="" value="parent">Parent
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input clsModules" @if($modules->visitor->type->staff==1) checked @endif data-module="visitor" name="" value="staff">Staff
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $(function () {

            /*clsModuleApplicable*/

            $('.clsModules').change(function (e) {
                let moduleName  =   $(this).data('module');
                let typeName    =   $(this).val();
                let check       =   false;
                if ($(this).is(":checked")){
                    check  =   true;
                }
                console.log(moduleName,check);
                axios({
                    method  : 'patch',
                    url     : '{{route('update-modules-status')}}',
                    data  : {
                        module_name   :   moduleName,
                        type_name     :   typeName,
                        check         :   check,
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            console.log(mydata.message);
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {
                    });
            });

        })
    </script>
@endsection