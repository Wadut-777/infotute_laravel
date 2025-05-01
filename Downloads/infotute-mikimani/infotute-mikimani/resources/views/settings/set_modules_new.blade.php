@extends('layouts_new.master')

@section('title')
    Settings-Modules || APEX INFOTUTE
@endsection

@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Modules On/Off</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Setting</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Modules On/Off</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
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
                                            <div class="row" style="font-weight: 450; background-color: #E3F2FD; padding: 1%;">
                                                <div class="col-sm-7">Modules</div>
                                                <div class="col-sm-5">Applicable For</div>
                                            </div>
                                        </div>
                                        <div class="expanel-body">
                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->teacher->enable==1) checked @endif class="custom-switch-input clsModules" value="teacher" data-module="teacher">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Teacher</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable Teacher Module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of teachers when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox1" @if($modules->teacher->type->admin==1) checked @endif data-module="teacher" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox1">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox2" @if($modules->teacher->type->teacher==1) checked @endif data-module="teacher" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox2">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox3" @if($modules->teacher->type->student==1) checked @endif data-module="teacher" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox3">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox4"@if($modules->teacher->type->parent==1) checked @endif data-module="teacher" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox4">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox5" @if($modules->teacher->type->staff==1) checked @endif data-module="teacher" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox5">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->student->enable==1) checked @endif class="custom-switch-input clsModules" value="student" data-module="student">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Student</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable parents module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of parents when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox6" @if($modules->student->type->admin==1) checked @endif data-module="student" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox6">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox7" @if($modules->student->type->teacher==1) checked @endif data-module="student" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox7">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox8" @if($modules->student->type->student==1) checked @endif data-module="student" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox8">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox9" @if($modules->student->type->parent==1) checked @endif data-module="student" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox9">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox10" @if($modules->student->type->staff==1) checked @endif data-module="student" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox10">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->staff->enable==1) checked @endif class="custom-switch-input clsModules" value="staff" data-module="staff">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Staff</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable parents module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of parents when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox11" @if($modules->staff->type->admin==1) checked @endif data-module="staff" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox11">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox12" @if($modules->staff->type->teacher==1) checked @endif data-module="staff" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox12">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox13" @if($modules->staff->type->student==1) checked @endif data-module="staff" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox13">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox14" @if($modules->staff->type->parent==1) checked @endif data-module="staff" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox14">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox15" @if($modules->staff->type->staff==1) checked @endif data-module="staff" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox15">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->parent->enable==1) checked @endif class="custom-switch-input clsModules" value="parent" data-module="parent">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Parent</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;">Enable or disable parents module globally or for individual user roles. Note that disabling the modules will not stop sending emails or SMS messages sent to an individual or group of parents when triggered by users.</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox16" @if($modules->parent->type->admin==1) checked @endif data-module="parent" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox16">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox17" @if($modules->parent->type->teacher==1) checked @endif data-module="parent" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox17">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox18" @if($modules->parent->type->student==1) checked @endif data-module="parent" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox18">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox19" @if($modules->parent->type->parent==1) checked @endif data-module="parent" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox19">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox20" @if($modules->parent->type->staff==1) checked @endif data-module="parent" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox20">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->attendance->enable==1) checked @endif class="custom-switch-input clsModules" value="attendance" data-module="attendance">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Attendance</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox21" @if($modules->attendance->type->admin==1) checked @endif data-module="attendance" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox21">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox22" @if($modules->attendance->type->teacher==1) checked @endif data-module="attendance" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox22">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox23" @if($modules->attendance->type->student==1) checked @endif data-module="attendance" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox23">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox24" @if($modules->attendance->type->parent==1) checked @endif data-module="attendance" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox24">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox25" @if($modules->attendance->type->staff==1) checked @endif data-module="attendance" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox25">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->assessment_grading->enable==1) checked @endif class="custom-switch-input clsModules" value="assessment_grading" data-module="assessment_grading">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Assessment & Gradings</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox26" @if($modules->assessment_grading->type->admin==1) checked @endif data-module="assessment_grading" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox26">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox27" @if($modules->assessment_grading->type->teacher==1) checked @endif data-module="assessment_grading" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox27">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox28" @if($modules->assessment_grading->type->student==1) checked @endif data-module="assessment_grading" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox28">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox29" @if($modules->assessment_grading->type->parent==1) checked @endif data-module="assessment_grading" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox29">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox30" @if($modules->assessment_grading->type->staff==1) checked @endif data-module="assessment_grading" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox30">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->health->enable==1) checked @endif class="custom-switch-input clsModules" value="health" data-module="health">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Health Records</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox31" @if($modules->health->type->admin==1) checked @endif data-module="health" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox31">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox32" @if($modules->health->type->teacher==1) checked @endif data-module="health" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox32">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox33" @if($modules->health->type->student==1) checked @endif data-module="health" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox33">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox34" @if($modules->health->type->parent==1) checked @endif data-module="health" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox34">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox35" @if($modules->health->type->staff==1) checked @endif data-module="health" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox35">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->lms->enable==1) checked @endif class="custom-switch-input clsModules" value="lms" data-module="lms">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Learning Management System</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox36" @if($modules->lms->type->admin==1) checked @endif data-module="lms" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox36">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox37" @if($modules->lms->type->teacher==1) checked @endif data-module="lms" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox37">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox38" @if($modules->lms->type->student==1) checked @endif data-module="lms" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox38">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox39" @if($modules->lms->type->parent==1) checked @endif data-module="lms" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox39">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox40" @if($modules->lms->type->staff==1) checked @endif data-module="lms" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox40">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->events->enable==1) checked @endif class="custom-switch-input clsModules" value="events" data-module="events">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Events</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox41" @if($modules->events->type->admin==1) checked @endif data-module="events" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox41">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox42" @if($modules->events->type->teacher==1) checked @endif data-module="events" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox42">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox43" @if($modules->events->type->student==1) checked @endif data-module="events" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox43">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox44" @if($modules->events->type->parent==1) checked @endif data-module="events" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox44">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox45" @if($modules->events->type->staff==1) checked @endif data-module="events" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox45">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->notice_board->enable==1) checked @endif class="custom-switch-input clsModules" value="notice_board" data-module="notice_board">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Notices</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox46" @if($modules->notice_board->type->admin==1) checked @endif data-module="notice_board" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox46">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox47" @if($modules->notice_board->type->teacher==1) checked @endif data-module="notice_board" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox47">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox48" @if($modules->notice_board->type->student==1) checked @endif data-module="notice_board" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox48">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox49" @if($modules->notice_board->type->parent==1) checked @endif data-module="notice_board" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox49">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox50" @if($modules->notice_board->type->staff==1) checked @endif data-module="notice_board" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox50">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->finance_fees->enable==1) checked @endif class="custom-switch-input clsModules" value="finance_fees" data-module="finance_fees">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Fees & Invoicing</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox51" @if($modules->finance_fees->type->admin==1) checked @endif data-module="finance_fees" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox51">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox52" @if($modules->finance_fees->type->teacher==1) checked @endif data-module="finance_fees" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox52">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox53" @if($modules->finance_fees->type->student==1) checked @endif data-module="finance_fees" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox53">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox55" @if($modules->finance_fees->type->parent==1) checked @endif data-module="finance_fees" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox55">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox56" @if($modules->finance_fees->type->staff==1) checked @endif data-module="finance_fees" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox56">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->library->enable==1) checked @endif class="custom-switch-input clsModules" value="library" data-module="library">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Library</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox56" @if($modules->library->type->admin==1) checked @endif data-module="library" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox56">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox57" @if($modules->library->type->teacher==1) checked @endif data-module="library" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox57">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox58" @if($modules->library->type->student==1) checked @endif data-module="library" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox58">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox59" @if($modules->library->type->parent==1) checked @endif data-module="library" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox59">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox60" @if($modules->library->type->staff==1) checked @endif data-module="library" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox60">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->academic->enable==1) checked @endif class="custom-switch-input clsModules" value="academic" data-module="academic">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Academic</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox61" @if($modules->academic->type->admin==1) checked @endif data-module="academic" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox61">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox62" @if($modules->academic->type->teacher==1) checked @endif data-module="academic" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox62">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox63" @if($modules->academic->type->student==1) checked @endif data-module="academic" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox63">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox64" @if($modules->academic->type->parent==1) checked @endif data-module="academic" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox64">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox65" @if($modules->academic->type->staff==1) checked @endif data-module="academic" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox65">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->activities->enable==1) checked @endif class="custom-switch-input clsModules" value="activities" data-module="activities">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Activities</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox66" @if($modules->activities->type->admin==1) checked @endif data-module="activities" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox66">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox67" @if($modules->activities->type->teacher==1) checked @endif data-module="activities" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox67">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox68" @if($modules->activities->type->student==1) checked @endif data-module="activities" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox68">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox69" @if($modules->activities->type->parent==1) checked @endif data-module="activities" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox69">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox70" @if($modules->activities->type->staff==1) checked @endif data-module="activities" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox70">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->asset->enable==1) checked @endif class="custom-switch-input clsModules" value="asset" data-module="asset">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Asset</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox71" @if($modules->asset->type->admin==1) checked @endif data-module="asset" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox71">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox72" @if($modules->asset->type->teacher==1) checked @endif data-module="asset" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox72">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox73" @if($modules->asset->type->student==1) checked @endif data-module="asset" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox73">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox74" @if($modules->asset->type->parent==1) checked @endif data-module="asset" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox74">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox75" @if($modules->asset->type->staff==1) checked @endif data-module="asset" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox75">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->cafeteria->enable==1) checked @endif class="custom-switch-input clsModules" value="cafeteria" data-module="cafeteria">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Cafeteria</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox76" @if($modules->cafeteria->type->admin==1) checked @endif data-module="cafeteria" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox76">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox77" @if($modules->cafeteria->type->teacher==1) checked @endif data-module="cafeteria" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox77">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox78" @if($modules->cafeteria->type->student==1) checked @endif data-module="cafeteria" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox78">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox79" @if($modules->cafeteria->type->parent==1) checked @endif data-module="cafeteria" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox79">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox80" @if($modules->cafeteria->type->staff==1) checked @endif data-module="cafeteria" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox80">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->complain->enable==1) checked @endif class="custom-switch-input clsModules" value="complain" data-module="complain">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Complain</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox81" @if($modules->complain->type->admin==1) checked @endif data-module="complain" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox81">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox82" @if($modules->complain->type->teacher==1) checked @endif data-module="complain" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox82">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox83" @if($modules->complain->type->student==1) checked @endif data-module="complain" name="" value="student"
                                                            <label class="form-check-label" for="Checkbox83">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox84" @if($modules->complain->type->parent==1) checked @endif data-module="complain" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox84">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox85" @if($modules->complain->type->staff==1) checked @endif data-module="complain" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox85">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>
                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->examination->enable==1) checked @endif class="custom-switch-input clsModules" value="examination" data-module="examination">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Examination</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox86" @if($modules->examination->type->admin==1) checked @endif data-module="examination" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox86">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox87" @if($modules->examination->type->teacher==1) checked @endif data-module="examination" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox87">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox88" @if($modules->examination->type->student==1) checked @endif data-module="examination" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox88">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox89" @if($modules->examination->type->parent==1) checked @endif data-module="examination" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox89">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox90" @if($modules->examination->type->staff==1) checked @endif data-module="examination" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox90">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->hostel->enable==1) checked @endif class="custom-switch-input clsModules" value="hostel" data-module="hostel">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Hostel</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox91" @if($modules->hostel->type->admin==1) checked @endif data-module="hostel" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox91">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox92" @if($modules->hostel->type->teacher==1) checked @endif data-module="hostel" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox92">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox93" @if($modules->hostel->type->student==1) checked @endif data-module="hostel" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox93">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox94" @if($modules->hostel->type->parent==1) checked @endif data-module="hostel" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox94">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox95" @if($modules->hostel->type->staff==1) checked @endif data-module="hostel" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox95">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->hrms->enable==1) checked @endif class="custom-switch-input clsModules" value="hrms" data-module="hrms">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">HRMS</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox96" @if($modules->hrms->type->admin==1) checked @endif data-module="hrms" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox96">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox97" @if($modules->hrms->type->teacher==1) checked @endif data-module="hrms" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox97">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox98" @if($modules->hrms->type->student==1) checked @endif data-module="hrms" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox98">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox99" @if($modules->hrms->type->parent==1) checked @endif data-module="hrms" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox99">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox100" @if($modules->hrms->type->staff==1) checked @endif data-module="hrms" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox100">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->id_card->enable==1) checked @endif class="custom-switch-input clsModules" value="id_card" data-module="id_card">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">ID Card</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox101" @if($modules->id_card->type->admin==1) checked @endif data-module="id_card" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox101">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox102" @if($modules->id_card->type->teacher==1) checked @endif data-module="id_card" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox102">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox103" @if($modules->id_card->type->student==1) checked @endif data-module="id_card" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox103">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox104" @if($modules->id_card->type->parent==1) checked @endif data-module="id_card" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox104">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox105" @if($modules->id_card->type->staff==1) checked @endif data-module="id_card" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox105">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->messaging->enable==1) checked @endif class="custom-switch-input clsModules" value="messaging" data-module="messaging">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Messaging</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox106" @if($modules->messaging->type->admin==1) checked @endif data-module="messaging" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox106">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox107" @if($modules->messaging->type->teacher==1) checked @endif data-module="messaging" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox107">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox108" @if($modules->messaging->type->student==1) checked @endif data-module="messaging" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox108">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox109" @if($modules->messaging->type->parent==1) checked @endif data-module="messaging" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox109">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox110" @if($modules->messaging->type->staff==1) checked @endif data-module="messaging" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox110">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->pre_admission->enable==1) checked @endif class="custom-switch-input clsModules" value="pre_admission" data-module="pre_admission">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Pre-Admission</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox111" @if($modules->pre_admission->type->admin==1) checked @endif data-module="pre_admission" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox111">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox112" @if($modules->pre_admission->type->teacher==1) checked @endif data-module="pre_admission" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox112">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox113" @if($modules->pre_admission->type->student==1) checked @endif data-module="pre_admission" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox113">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox114" @if($modules->pre_admission->type->parent==1) checked @endif data-module="pre_admission" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox114">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox115" @if($modules->pre_admission->type->staff==1) checked @endif data-module="pre_admission" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox115">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->promotion_graduation->enable==1) checked @endif class="custom-switch-input clsModules" value="promotion_graduation" data-module="promotion_graduation">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Promotion & Graduation</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox116" @if($modules->promotion_graduation->type->admin==1) checked @endif data-module="promotion_graduation" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox116">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox117" @if($modules->promotion_graduation->type->teacher==1) checked @endif data-module="promotion_graduation" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox117">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox118" @if($modules->promotion_graduation->type->student==1) checked @endif data-module="promotion_graduation" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox118">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox119" @if($modules->promotion_graduation->type->parent==1) checked @endif data-module="promotion_graduation" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox119">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox120" @if($modules->promotion_graduation->type->staff==1) checked @endif data-module="promotion_graduation" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox120">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->report->enable==1) checked @endif class="custom-switch-input clsModules" value="report" data-module="report">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Report</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox121" @if($modules->report->type->admin==1) checked @endif data-module="report" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox121">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox122" @if($modules->report->type->teacher==1) checked @endif data-module="report" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox122">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox123" @if($modules->report->type->student==1) checked @endif data-module="report" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox123">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox124" @if($modules->report->type->parent==1) checked @endif data-module="report" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox124">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox125" @if($modules->report->type->staff==1) checked @endif data-module="report" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox125">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->school_structure->enable==1) checked @endif class="custom-switch-input clsModules" value="school_structure" data-module="school_structure">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">School Structure</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox126" @if($modules->school_structure->type->admin==1) checked @endif data-module="school_structure" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox126">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox127" @if($modules->school_structure->type->teacher==1) checked @endif data-module="school_structure" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox127">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox128" @if($modules->school_structure->type->student==1) checked @endif data-module="school_structure" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox128">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox129" @if($modules->school_structure->type->parent==1) checked @endif data-module="school_structure" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox129">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox130" @if($modules->school_structure->type->staff==1) checked @endif data-module="school_structure" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox130">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->training_placement->enable==1) checked @endif class="custom-switch-input clsModules" value="training_placement" data-module="training_placement">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Training & Placement</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox131" @if($modules->training_placement->type->admin==1) checked @endif data-module="training_placement" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox131">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox132" @if($modules->training_placement->type->teacher==1) checked @endif data-module="training_placement" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox132">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox133" @if($modules->training_placement->type->student==1) checked @endif data-module="training_placement" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox133">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox134" @if($modules->training_placement->type->parent==1) checked @endif data-module="teacher" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox134">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox135" @if($modules->training_placement->type->staff==1) checked @endif data-module="training_placement" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox135">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->transport->enable==1) checked @endif class="custom-switch-input clsModules" value="transport" data-module="transport">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Transport</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox136" @if($modules->transport->type->admin==1) checked @endif data-module="transport" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox136">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox137" @if($modules->transport->type->teacher==1) checked @endif data-module="transport" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox137">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox138" @if($modules->transport->type->student==1) checked @endif data-module="transport" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox138">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox139" @if($modules->transport->type->parent==1) checked @endif data-module="transport" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox139">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox140" @if($modules->transport->type->staff==1) checked @endif data-module="transport" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox140">Staff</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr style="margin-top: 5px"/>

                                            <div class="row">
                                                <div class="col-sm-7">
                                                    <label class="switch switch-border switch-primary mx-2">
                                                        <input type="checkbox" name="custom-switch-checkbox" @if($modules->visitor->enable==1) checked @endif class="custom-switch-input clsModules" value="visitor" data-module="visitor">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description" style="font-weight: bold">Visitor</span>
                                                    </label>
                                                    <p style="text-align: justify;font-size: 13px;margin-top: 4%;"> Enable or disable Attendance Module globally or for individual user roles. Note that disabling Attendance module for individual profile users will not stop absent notifications to students or parents</p>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="form-group" style="margin-top: 12%">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox141" @if($modules->visitor->type->admin==1) checked @endif data-module="visitor" name="" value="admin">
                                                            <label class="form-check-label" for="Checkbox141">Admin</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox142" @if($modules->visitor->type->teacher==1) checked @endif data-module="visitor" name="" value="teacher">
                                                            <label class="form-check-label" for="Checkbox142">Teacher</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox143" @if($modules->visitor->type->student==1) checked @endif data-module="visitor" name="" value="student">
                                                            <label class="form-check-label" for="Checkbox143">Student</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox144" @if($modules->visitor->type->parent==1) checked @endif data-module="visitor" name="" value="parent">
                                                            <label class="form-check-label" for="Checkbox144">Parent</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input clsModules" type="checkbox" id="Checkbox145" @if($modules->visitor->type->staff==1) checked @endif data-module="visitor" name="" value="staff">
                                                            <label class="form-check-label" for="Checkbox145">Staff</label>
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
