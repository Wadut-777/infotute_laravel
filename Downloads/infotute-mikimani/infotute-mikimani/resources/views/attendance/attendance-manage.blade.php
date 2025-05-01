@extends('layouts.UI.master')
@section('title')
    Student Attendance
@endsection
@section('custom-css')
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Student Attendance</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Attendance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student attendance</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="myForm" action="{{route('show-all-students-attendance')}}" method="post">
                        @csrf

                        @if($show==0)
                            <div class="row">
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Class</label>
                                        <select name="clas" id="clas" class="form-control select2-show-search" required>
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Section</label>
                                        <select id="section" name="section" class="form-control select2-show-search" required>
                                            <option value="" selected disabled hidden>Select a Section</option>
                                        </select>
                                    </div>
                                </div>
                                @if($findManageAttendance->subject_wise==1)
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label for="">Subject</label>
                                            <select id="subject" name="subject" class="form-control select2-show-search" required>
                                                <option value="" selected disabled hidden>Select a Subject</option>
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <input type="text" hidden value="0" name="subject">
                                @endif
                                @if($findManageAttendance->session_wise==1)
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label for="">Session</label>
                                            <select id="student_attendance_session" name="attendance_session" class="form-control select2-show-search" required>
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
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Date</label>
                                        <input type="text" name="attendanceDate" id="dateAttendance" class="form-control myDatePicker" value="<?php echo date('m/d/Y'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="submit" class="btn btn-primary" style="width: 200px; height: 34px; box-shadow: none;margin-top: 14%" value="Find">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row">
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Class</label>
                                        <select name="clas" id="clas" class="form-control select2-show-search">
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
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Section</label>
                                        <select id="section" name="section" class="form-control select2-show-search" required>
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
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label for="">Subject</label>
                                            <select id="subject" name="subject" class="form-control select2-show-search" required>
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
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label for="">Session</label>
                                            <select id="student_attendance_session" name="attendance_session" class="form-control select2-show-search" required>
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
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Date</label>
                                        <input type="text" id="date1Attendance" name="attendanceDate" class="form-control myDatePicker" value="{{\Carbon\Carbon::parse($attendanceDate)->format('m/d/Y')}}">
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="submit" class="btn btn-primary" style="box-shadow: none;margin-top: 12%" value="Retrieve">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </form>
                    @if($show==1)
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-sm-12">
                                    @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                        <span class="badge badge-danger" style="background-color:{{$singleAttendanceStatus->status_color}};color:white;">{{$singleAttendanceStatus->status_code}}</span> {{$singleAttendanceStatus->status_name}} &nbsp;&nbsp;&nbsp;&nbsp;
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div style="margin-top: 1%">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-condensed data-table">
                                    <thead>
                                    <tr>
                                        <td>Sr.No.</td>
                                        <td>Unique Id</td>
                                        <td>Name</td>
                                        <td>
                                            <ul role="menu">
                                                <li>
                                                    Mark all
                                                    <select name="statusCode" id="statusCode">
                                                        <option value="" disabled selected hidden>--select--</option>
                                                        @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                                            <option value="{{$singleAttendanceStatus->id}}">{{$singleAttendanceStatus->status_code}}</option>
                                                        @endforeach
                                                    </select>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @php $sl=0; @endphp
                                    @foreach($studentFirstName as $sfn)
                                        @foreach($studentLastName as $sln)
                                            @if($sfn->student_id==$sln->student_id)
                                                @php $sl++; @endphp
                                                <tr>
                                                    <td>{{$sl}}</td>
                                                    <td><span>{{\App\Services\MyHelper::retrieveUniqueId("student",$sfn->student_id)}}</span></td>
                                                    <td><span>{{$sfn->value}} {{$sln->value}}</span></td>
                                                    <td>
                                                        @if($holiday)
                                                            <span class="badge badge-danger">Holiday</span>
                                                        @else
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
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>



        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        $('.myDatePicker').datepicker();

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
                        teacherID       :   null,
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
