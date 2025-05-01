@extends('layouts_new.master')
@section('title')
    Student Attendance
@endsection
@section('custom-css')
   {{-- <link href='https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/ui-lightness/jquery-ui.css' rel='stylesheet'>--}}
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/student attendance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Student Attendance</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Attendance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Student Attendance</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <form id="myForm" action="{{route('show-all-students-attendance')}}" method="post">
                                @csrf

                                @if($show==0)
                                    <div class="row be-3 border-success">
                                        {{--@if($findManageAttendance->subject_wise==1)--}}
                                            <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Class</label>
                                                <select name="clas" id="clas" class="form-control select2" required style="width: 100%">
                                                    <option value="" selected disabled hidden>Select a Class</option>
                                                    @foreach($allClasses as $singleClass)
                                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{--@endif--}}
                                        <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Section</label>
                                                <select id="section" name="section" class="form-control select2" required style="width: 100%">
                                                    <option value="" selected disabled hidden>Select a Section</option>
                                                    @foreach($section_teacher as $sec)
                                                        <option value="{{$sec->id}}">{{$sec->sec_code}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @if($findManageAttendance->subject_wise==1)
                                            <div class="col-md-3 col-sm-3">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">Subject</label>
                                                    <select id="subject" name="subject" class="form-control select2" required style="width: 100%">
                                                        <option value="" selected disabled hidden>Select a Subject</option>
                                                    </select>
                                                </div>
                                            </div>
                                        @else
                                            <input type="text" hidden value="0" name="subject">
                                        @endif
                                        @if($findManageAttendance->session_wise==1)
                                            <div class="col-md-3 col-sm-3">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">Session</label>
                                                    <select id="student_attendance_session" name="attendance_session" class="form-control select2" required style="width: 100%">
                                                        <option value="" selected disabled hidden>Select a Session</option>
                                                        @foreach($allSessions as $singleSession)
                                                            <option value="{{$singleSession->id}}">{{$singleSession->session_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @else
                                            <input type="text" hidden value="0" name="attendance_session">
                                        @endif
                                        <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Date</label>
                                                <input type="text" class="form-control my_date_picker" placeholder="dd-mm-yyyy" value="{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}" name="attendanceDate">
{{--                                                <input class="form-control" type="date" id="dateAttendance" value="{{date('Y-m-d')}}" name="attendanceDate">--}}
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <input type="submit" class="btn btn-primary" style="margin-top: 11%" value="Find">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($show==1)
                                    <div class="row be-3 border-success">
{{--                                        @if($findManageAttendance->subject_wise==1)--}}
                                            <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Class</label>
                                                <select name="clas" id="clas" class="form-control select2" style="width: 100%">
                                                    <option value="" selected disabled hidden>Select a Class</option>
                                                    @foreach($allClasses as $singleClass)
                                                        @if($singleClass->id==$retrieveClassID->id)
                                                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                        @else
                                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
{{--                                        @endif--}}
                                        <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Section</label>
                                                <select id="section" name="section" class="form-control select2" required style="width: 100%">
                                                    <option value="" selected disabled hidden>Select a Section</option>
                                                    @foreach($allClassSections as $singleSection)
                                                        @if($singleSection->id==$sectionID)
                                                            <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                                        @else
                                                            <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @if($findManageAttendance->subject_wise==1)
                                            <div class="col-md-3 col-sm-3">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">Subject</label>
                                                    <select id="subject" name="subject" class="form-control select2" required style="width: 100%">
                                                        <option value="" selected disabled hidden>Select a Subject</option>
                                                        @foreach($allClassSubjects as $singleSubject)
                                                            <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}}[{{$singleSubject->subject_type}}]</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @else
                                            <input type="text" hidden value="0" name="subject">
                                        @endif
                                        @if($findManageAttendance->session_wise==1)
                                            <div class="col-md-3 col-sm-3">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">Session</label>
                                                    <select id="student_attendance_session" name="attendance_session" class="form-control select2" required style="width: 100%">
                                                        @foreach($allSessions as $singleSession)
                                                            @if($sessionID==$singleSession->id)
                                                                <option value="{{$singleSession->id}}" selected>{{$singleSession->session_name}}</option>
                                                            @else
                                                                <option value="{{$singleSession->id}}">{{$singleSession->session_name}}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @else
                                            <input type="text" hidden value="0" name="attendance_session">
                                        @endif
                                        <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Date</label>
                                                <input type="text" class="form-control my_date_picker" id="" placeholder="dd-mm-yyyy" value="{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}" name="attendanceDate">
                                               {{-- <input class="form-control" type="date" id="dateAttendance" value="{{\Carbon\Carbon::parse($attendanceDate)->format('Y-m-d')}}" name="attendanceDate">--}}
                                                {{--<input type="text" id="date1Attendance" name="attendanceDate" class="form-control myDatePicker" value="{{\Carbon\Carbon::parse($attendanceDate)->format('m/d/Y')}}">--}}
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <input type="submit" class="btn btn-primary" style="margin-top: 11%" value="Retrieve">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                        <div class="col-4">
                            <form action="{{route('attendance-search-student')}}" method="get">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Date</label>
                                                <input type="text" class="form-control my_date_picker" placeholder="dd-mm-yyyy" value="{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}" name="attendanceDate">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="text-success form-label" for="">Unique Id/Student Name</label>
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                        </div>
                                        <div class="col-md-3">
                                            <button class="btn btn-primary" style="">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{--<div class="col-4">
                        <input type="text" class="form-control" id="my_date_picker" placeholder="dd-mm-yyyy">
                    </div>--}}

                    @if($show==1)
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-sm-12">
                                  {{--  @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                        <span class="badge badge-danger" style="background-color:{{$singleAttendanceStatus->status_color}};color:white;">{{$singleAttendanceStatus->status_code}}</span> {{$singleAttendanceStatus->status_name}}--}}
                                        @foreach($student_all_details  as  $tea)
                                            @foreach($tea as $sta)
                                                <span class="badge badge-danger" style="background-color:{{$sta->status_color}};color:white;">{{$sta->status_code}}</span> {{$sta->status_name}} [{{$sta->student_attendance_count}}]
                                            @endforeach
                                        @endforeach
                                    {{--@endforeach--}}
                                </div>
                                @if($holiday)
                                    <div class="col-6" align="right">
                                        <span style="color: red;font-weight: bolder">{{\Carbon\Carbon::parse($attendanceDate)->format('d-M-Y')}} is a Holiday</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div style="margin-top: 1%">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                                    <thead>
                                    <tr>
                                        <td>Sr.No.</td>
                                        <td>Roll No.</td>
                                        <td>Unique Id</td>
                                        <td>Name</td>
                                        <td>Attendance by</td>
                                        <td>Attendance Through</td>
                                        <td style="width: 400px;">
                                            <div class="row">
                                                <div class="col-6">
                                            <ul role="menu">
                                                <li>
                                                    Mark all
                                                    @if(!$holiday)
                                                        <select class="select2" name="statusCode" id="statusCode" style="width: 50%;">
                                                            <option value="" disabled selected hidden>select</option>
                                                            @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                                                <option value="{{$singleAttendanceStatus->id}}">{{$singleAttendanceStatus->status_code}}</option>
                                                            @endforeach
                                                        </select>
                                                    @endif
                                                </li>
                                            </ul>
                                                </div>
                                                <div class="col-6">
                                                    <span class="badge badge-secondary-light badge-xl" id="dateAttendance" value="" name="attendanceDate" style="width: 125px;">{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @php $sl=0; @endphp
                                    {{--@foreach($studentFirstName as $sfn)
                                        @foreach($studentLastName as $sln)
                                            @if($sfn->student_id==$sln->student_id)
                                                @php $unique_id = \App\Services\MyHelper::retrieveUniqueId("student",$sfn->student_id) ;@endphp
                                                @if($unique_id)
                                                    @php $sl++; @endphp
                                                    <tr>
                                                        <td>{{$sl}}</td>
                                                        <td><span>{{$unique_id}}</span></td>
                                                        <td><span>{{$sfn->value}} {{$sln->value}}</span></td>
                                                        <td>
                                                            @if(!$holiday)
                                                                @php $check=0; @endphp
                                                                @foreach($allStudentsAttendance as $singleAttendance)
                                                                    @if($sln->student_id==$singleAttendance->student_id)
                                                                        @php $check =   $sln->student_id; @endphp
                                                                        <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span>
                                                                            <span class="badge badge-pill badge-secondary-light">in: {{\Carbon\Carbon::parse($singleAttendance->in_time)->format('g:ia')}}</span>
                                                                            @if($singleAttendance->out_time!==null)
                                                                            <span class="badge badge-pill badge-secondary-light">Out: {{\Carbon\Carbon::parse($singleAttendance->out_time)->format('g:ia')}}</span>
                                                                            @else
                                                                            <span class="badge badge-pill badge-secondary-light">Out: N/A</span>
                                                                            @endif
                                                                        </strong>
                                                                    @endif
                                                                @endforeach
                                                                @if($check!=$sln->student_id)
                                                                    <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                                @endif
                                                            @else
                                                                <strong><span class="badge badge-danger">H</span></strong>
                                                            @endif

                                                        </td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                    @endforeach--}}

                                    @foreach($studentList['details'] as $sfn)
                                        @php $unique_id = \App\Services\MyHelper::retrieveUniqueId("student",$sfn['id']) ;@endphp
                                        @if($unique_id)
                                            @php $sl++; @endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td>{{$sfn['roll_number']}}</td>
                                                <td><span>{{$unique_id}}</span></td>
                                                <td>
                                                    <div class="avatar">
                                                        <img src="{{$sfn['photo_thumbnail']}}" alt="png">
                                                    </div>
                                                    <span>{{$sfn['first_name']}} {{$sfn['middle_name']}} {{$sfn['last_name']}}</span>
                                                </td>
                                                @php
                                                    $getAttendance = \App\Services\MyHelper::getAttendanceThr($sfn['id'],$attendanceDate);
                                                @endphp
                                                <td>
                                                    @if($getAttendance)
                                                        @php $teacher_id = \App\Login::where(['user_id'=> $getAttendance->teacher_id, 'user_type' => "teacher"])->first(); @endphp
                                                        @if($teacher_id){{\App\Services\MyHelper::loginDetails($teacher_id->id)}} @endif
                                                    @endif
                                              {{--      @foreach($allStudentsAttendance as $singleAttendance)
                                                        @if($sfn['id']==$singleAttendance->student_id)
                                                            @php $teacher_id = \App\Login::where(['user_id'=> $singleAttendance->teacher_id, 'user_type' => "teacher"])->first(); @endphp
                                                            @if($teacher_id){{\App\Services\MyHelper::loginDetails($teacher_id->id)}} @endif
                                                        @endif
                                                    @endforeach--}}
                                                </td>
                                                <td>

                                                    @if($getAttendance)
                                                        <span class="badge badge-pill badge-success-light">{{$getAttendance->mark_thr}}</span>
                                                    @endif
                                                    {{--@foreach($allStudentsAttendance as $singleAttendance)
                                                        @if($sfn['id']==$singleAttendance->student_id)
                                                            @if($singleAttendance->mark_thr) <span class="badge badge-pill badge-success-light">{{$singleAttendance->mark_thr}} </span> @endif
                                                        @endif
                                                    @endforeach--}}
                                                </td>
                                                <td>
                                                 {{--   @if(!$holiday)--}}
                                                        @php $check=0; @endphp
                                                        @foreach($allStudentsAttendance as $singleAttendance)
                                                            @if($sfn['id']==$singleAttendance->student_id)
                                                                @php $check =   $sfn['id']; @endphp
                                                                <strong><span class="badge badge-danger" id="attendance{{$sfn['id']}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sfn['id']}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span>
                                                                    @if($singleAttendance->status_code=="A" || $singleAttendance->status_code=="H")
                                                                    <span class="badge badge-pill badge-secondary-light">in: N/A </span>
                                                                    @else
                                                                        <span class="badge badge-pill badge-secondary-light">in: {{\Carbon\Carbon::parse($singleAttendance->in_time)->format('g:ia')}}</span>
                                                                    @endif
                                                                    @if($singleAttendance->out_time!==null)
                                                                        <span class="badge badge-pill badge-secondary-light">Out: {{\Carbon\Carbon::parse($singleAttendance->out_time)->format('g:ia')}}</span>
                                                                    @else
                                                                        <span class="badge badge-pill badge-secondary-light">Out: N/A</span>
                                                                    @endif
                                                                </strong>
                                                            @endif
                                                        @endforeach
                                                        @if($check!=$sfn['id'])
                                                            <strong><span class="badge badge-danger" id="attendance{{$sfn['id']}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sfn['id']}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                        @endif
                                                   {{-- @else
                                                        <strong><span class="badge badge-danger">H</span></strong>
                                                    @endif--}}

                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if($show==2)
                        <h4>CORE</h4>
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($coreSubjects as $core)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-attendance-search-student', [$unique_id, $core->id,$sessionID])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$core->name}} {{$core->code}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <h4>ELECTIVE</h4>
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($ElectiveSubjects as $elective)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-attendance-search-student', [$unique_id, $elective->id,$sessionID])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$elective->name}} {{$elective->code}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <h4>MIL</h4>
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($MILSubjects as $mil)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-attendance-search-student', [$unique_id, $mil->id,$sessionID])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$mil->name}} {{$mil->code}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    @endif

                    @if($show==3)
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-6">
                                    @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                        <span class="badge badge-danger" style="background-color:{{$singleAttendanceStatus->status_color}};color:white;">{{$singleAttendanceStatus->status_code}}</span> {{$singleAttendanceStatus->status_name}} &nbsp;&nbsp;&nbsp;&nbsp;
                                    @endforeach
                                </div>
                                <div class="col-4">
                                    <span class="badge badge-pill badge-warning badge-lg">{{$retriveClass->name}}</span>
                                    <span class="badge badge-pill badge-warning badge-lg">{{$retrieveClassID->name}}</span>
                                </div>
                                @if($holiday)
                                    <div class="col-6" align="right">
                                        <span style="color: red;font-weight: bolder">{{\Carbon\Carbon::parse($attendanceDate)->format('d-M-Y')}} is a Holiday</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div style="margin-top: 1%">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-condensed data-table">
                                    <thead>
                                    <tr>
                                        <td>Sr.No.</td>
                                        <td>Roll No.</td>
                                        <td>Unique Id</td>
                                        <td>Name</td>
                                        <td>Attendance by</td>
                                        <td>Attendance Through</td>
                                        <td style="width: 400px;">
                                            <div class="row">
                                               {{-- <div class="col-6">
                                                    <ul role="menu">
                                                        <li>
                                                            Mark all
                                                            @if(!$holiday)
                                                                <select class="select2" name="statusCode" id="statusCode" style="width: 50%;">
                                                                    <option value="" disabled selected hidden>select</option>
                                                                    @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                                                        <option value="{{$singleAttendanceStatus->id}}">{{$singleAttendanceStatus->status_code}}</option>
                                                                    @endforeach
                                                                </select>
                                                            @endif
                                                        </li>
                                                    </ul>
                                                </div>--}}
                                                <div class="col-6">
                                                    <span class="badge badge-secondary-light badge-xl" id="dateAttendance" value="" name="attendanceDate" style="width: 125px;">{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @php $sl=0; @endphp
                                    {{--@foreach($studentFirstName as $sfn)
                                        @foreach($studentLastName as $sln)
                                            @if($sfn->student_id==$sln->student_id)
                                                @php $sl++; @endphp
                                                <tr>
                                                    <td>{{$sl}}</td>
                                                    <td><span>{{\App\Services\MyHelper::retrieveUniqueId("student",$sfn->student_id)}}</span></td>
                                                    <td><span>{{$sfn->value}} {{$sln->value}}</span></td>
                                                    <td>
                                                        @if(!$holiday)
                                                            @php $check=0; @endphp
                                                            @foreach($allStudentsAttendance as $singleAttendance)
                                                                @if($sln->student_id==$singleAttendance->student_id)
                                                                    @php $check =   $sln->student_id; @endphp
                                                                    <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>
                                                                @endif
                                                            @endforeach
                                                            @if($check!=$sln->student_id)
                                                                <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                            @endif
                                                        @else
                                                            <strong><span class="badge badge-danger">H</span></strong>
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach--}}

                                   {{-- @foreach($studentList['details'] as $sfn)--}}
                                        @php $unique_id = \App\Services\MyHelper::retrieveUniqueId("student",$studentList['id']) ;@endphp
                                        @if($unique_id)
                                            @php $sl++; @endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td>{{$studentList['roll_number']}}</td>
                                                <td><span>{{$unique_id}}</span></td>
                                                <td>
                                                    <div class="avatar">
                                                        <img src="{{$studentList['photo_thumbnail']}}" alt="png">
                                                    </div>
                                                    <span>{{$studentList['first_name']}} {{$studentList['middle_name']}} {{$studentList['last_name']}}</span>
                                                </td>
                                                <td>
                                                @foreach($allStudentsAttendance as $singleAttendance)
                                                    @if($studentList['id']==$singleAttendance->student_id)
                                                        @php $teacher_id = \App\Login::where(['user_id'=> $singleAttendance->teacher_id, 'user_type' => "teacher"])->first(); @endphp
                                                        @if($teacher_id) {{\App\Services\MyHelper::loginDetails($teacher_id->id)}} @endif
                                                    @endif
                                                @endforeach
                                                </td>
                                                <td>
                                                @foreach($allStudentsAttendance as $singleAttendance)
                                                    @if($studentList['id']==$singleAttendance->student_id)
                                                        @if($singleAttendance->mark_thr) <span class="badge badge-pill badge-success-light">{{$singleAttendance->mark_thr}} </span> @endif
                                                    @endif
                                                @endforeach
                                                </td>
                                                <td>
                                                    @if(!$holiday)
                                                        @php $check=0; @endphp
                                                        @foreach($allStudentsAttendance as $singleAttendance)
                                                            @if($studentList['id']==$singleAttendance->student_id)
                                                                @php $check =   $studentList['id']; @endphp
                                                                <strong><span class="badge badge-danger" id="attendance{{$studentList['id']}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$studentList['id']}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span>
                                                                    <span class="badge badge-pill badge-secondary-light">in: {{\Carbon\Carbon::parse($singleAttendance->in_time)->format('g:ia')}}</span>
                                                                    @if($singleAttendance->out_time!==null)
                                                                        <span class="badge badge-pill badge-secondary-light">Out: {{\Carbon\Carbon::parse($singleAttendance->out_time)->format('g:ia')}}</span>
                                                                    @else
                                                                        <span class="badge badge-pill badge-secondary-light">Out: N/A</span>
                                                                    @endif
                                                                </strong>
                                                            @endif
                                                        @endforeach
                                                        @if($check!=$studentList['id'])
                                                            <strong><span class="badge badge-danger" id="attendance{{$studentList['id']}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$studentList['id']}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                        @endif
                                                    @else
                                                        <strong><span class="badge badge-danger">H</span></strong>
                                                    @endif

                                                </td>
                                            </tr>
                                        @endif
                                 {{--   @endforeach--}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if($show==4)
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($sessionName as $session)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-attendance-search-student', [$unique_id,$subjectID, $session->id])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$session->session_name}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($show==5)
                        <h4>CORE</h4>
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($coreSubjects as $core)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-session-subject-attendance-search-student', [$unique_id, $core->id])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$core->name}} {{$core->code}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <h4>ELECTIVE</h4>
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($ElectiveSubjects as $elective)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-session-subject-attendance-search-student', [$unique_id, $elective->id])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$elective->name}} {{$elective->code}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <h4>MIL</h4>
                        <div class="row">
                            <div class="row gy-2">
                                @foreach($MILSubjects as $mil)
                                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
                                        <a href="{{route('show-session-subject-attendance-search-student', [$unique_id, $mil->id])}}">
                                            <div class="box bg-secondary-light">
                                                <div class="box-body">
                                                    {{$mil->name}} {{$mil->code}}
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    @endif

                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" ></script>
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        // $('.myDatePicker').datepicker();

        var path = "{{ route('search-students-application') }}";

        $( "#search" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        $(document).ready(function() {

          /*  $(function() {
                $( "#my_date_picker" ).datepicker(
                    {
                        dateFormat: "dd-mm-yy",
                        changeMonth: true,
                        changeYear: true
                    }
                );

            });*/
        })
        function changeStudentAttendance(xx,sessionID,subjectID,sID,attendanceDate) {
            $.ajax({
                method      :   "post",
                url         :   "{{route('update-each-student-attendance')}}",
                dataType    :   "json",
                data: {
                    studentID       :   sID,
                    sessionID       :   sessionID,
                    subjectID       :   subjectID,
                    attendanceDate  :   attendanceDate,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend each student attendance changed ")
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("Assessment status changed successful");
                        console.log(response.status);
                        $('#attendance'+response.studentID).html(response.statusCode);
                        $('#attendance'+response.studentID).css("background-color", response.statusColor);
                    }
                    else if (response.status === "error") {
                        alert(response.message);
                    }
                    else if(response.status=='fail'){
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        $(function () {
            $("#statusCode").change(function(){

                if($("#statusCode").val()!=""){
                    var url             =   "{{route('update-student-attendance')}}";
                    $.get(url, {
                        attendanceDate  :   '{{$attendanceDate}}' ,
                        statusCode      :   $("#statusCode").val(),
                        sectionID       :   '{{$sectionID}}',
                        subjectID       :   '{{$subjectID}}',
                        sessionID       :   '{{$sessionID}}',
                        sectionID       :   '{{$sectionID}}',
                        _token          :   "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {
                            console.log(data);
                            $('[id^="attend"]').html(data.findStatusCode);
                            $('[id^="attend"]').css("background-color", data.statusColor);

                        }
                        else if (data.status === "error") {
                            alert(data.message);
                        }
                        else {
                            //show exist message
                            console.log('error');
                        }
                    })
                }
            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });
    </script>
@endsection
