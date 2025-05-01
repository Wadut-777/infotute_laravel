{{--@extends("pre-adm.index")--}}
@extends('layouts.master1')
@section('title')
    Student management
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <h3><b>Attendance</b></h3>
            </div>
            <div class="card-body">
                <form id="myForm" action="{{route('show-all-students-attendance')}}" method="post">
                    @csrf

                    @if($show==0)
                        <div class="row">
                            <div class="col-md-2 col-sm-2">Class</div>
                            <div class="col-md-2 col-sm-2">
                                <select name="clas" id="clas" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Class</option>
                                   {{-- @foreach($allDept as $singleDept)
                                        <optgroup label="{{$singleDept->name}}">
                                            @foreach($allClasses as $singleClass)
                                                @if($singleClass->departmentid==$singleDept->id)
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                    <optgroup label="No Department">--}}
                                        @foreach($allClasses as $singleClass)
                                            {{--@if($singleClass->departmentid==null)--}}
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            {{--@endif--}}
                                        @endforeach
                                    {{--</optgroup>--}}
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-2">Section</div>
                            <div class="col-md-2 col-sm-2">
                                <select id="section" name="section" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Section</option>
                                </select>
                            </div>
                            @if($findManageAttendance->subject_wise==1)
                                <div class="col-md-2 col-sm-2">Subject</div>
                                <div class="col-md-2 col-sm-2">
                                    <select id="subject" name="subject" class="select2" required>
                                        <option value="" selected disabled hidden>Select a Subject</option>
                                    </select>
                                </div>
                            @else
                                <input type="text" hidden value="0" name="subject">
                            @endif
                            @if($findManageAttendance->session_wise==1)
                            <div class="col-md-2 col-sm-2">Session</div>
                            <div class="col-md-2 col-sm-2">
                                <select id="student_attendance_session" name="attendance_session" class="select2" required>
                                    @foreach($allSessions as $singleSession)
                                        <option value="{{$singleSession->id}}">{{$singleSession->session_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @else
                                <input type="text" hidden value="0" name="attendance_session">
                            @endif
                            <div class="col-md-2 col-sm-2">Date</div>
                            <div class="col-md-2 col-sm-2">
                                <input type="text" name="attendanceDate" id="dateAttendance" class="form-control" value="<?php echo date('d-m-Y'); ?>">
                            </div>
                            <div class="col-md-2 col-sm-2">
                                <input type="submit" class="btn-lg btn-primary" value="Find">
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-2 col-sm-2">Class</div>
                            <div class="col-md-2 col-sm-2">
                                <select name="clas" id="clas" class="select2">
                                    <option value="" selected disabled hidden>Select a Class</option>
                                    {{--@foreach($allDept as $singleDept)
                                        <optgroup label="{{$singleDept->name}}">
                                            @foreach($allClasses as $singleClass)
                                                @if($singleClass->departmentid==$singleDept->id)
                                                    @if($singleClass->id==$retrieveClassID->id)
                                                        <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                    @else
                                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                    <optgroup label="No Department">--}}
                                        @foreach($allClasses as $singleClass)

                                                @if($singleClass->id==$retrieveClassID->id)
                                                    <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                @else
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                        @endforeach
                                    {{--</optgroup>--}}
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-2">Section</div>
                            <div class="col-md-2 col-sm-2">
                                <select id="section" name="section" class="select2" required>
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
                            @if($findManageAttendance->subject_wise==1)
                                <div class="col-md-2 col-sm-2">Subject</div>
                                <div class="col-md-2 col-sm-2">
                                    <select id="subject" name="subject" class="select2" required>
                                        <option value="" selected disabled hidden>Select a Subject</option>
                                        @foreach($allClassSubjects as $singleSubject)
                                            @if($singleSubject->id==$subID)
                                                <option value="{{$singleSubject->id}}" selected>{{$singleSubject->name}}</option>
                                            @else
                                                <option value="{{$singleSubject->id}}">{{$singleSubject->name}}</option>
                                            @endif

                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <input type="text" hidden value="0" name="subject">
                            @endif
                            @if($findManageAttendance->session_wise==1)
                                <div class="col-md-2 col-sm-2">Session</div>
                                <div class="col-md-2 col-sm-2">
                                    <select id="student_attendance_session" name="attendance_session" class="select2" required>
                                        @foreach($allSessions as $singleSession)
                                            @if($sessionID==$singleSession->id)
                                                <option value="{{$singleSession->id}}" selected>{{$singleSession->session_name}}</option>
                                            @else
                                                <option value="{{$singleSession->id}}">{{$singleSession->session_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <input type="text" hidden value="0" name="attendance_session">
                            @endif
                            <div class="col-md-2 col-sm-2">Date</div>
                            <div class="col-md-2 col-sm-2">
                                <input type="text" id="date1Attendance" name="attendanceDate" class="form-control" value="{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}">
                            </div>
                            <div class="col-md-2 col-sm-2">
                                <input type="submit" class="btn-lg btn-primary" value="Find">
                            </div>
                        </div>
                    @endif

                </form>
            </div>
        </div>

        @if($show==1)
            <div class="card-body">
                @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                    <strong><span style="background-color:{{$singleAttendanceStatus->status_color}}; color:white; font-size: 15px;">{{$singleAttendanceStatus->status_code}}</span>-{{$singleAttendanceStatus->status_name}}</strong>
                @endforeach
            </div>
            <div class="card-body" style="margin-top: 1%">
                <table style="width:80%" class="table table-bordered table-striped table-condensed">
                    <tr>
                        <td>Sr.No.</td>
                        <td>Roll No</td>
                        <td>F Name</td>
                        <td>L Name</td>
                        <td>
                            <span style="color:blue;padding-left: 7px"><i class="fa fa-cog dropdown-toggle" data-toggle="dropdown" aria-hidden="true"></i></span>
                            <ul role="menu">
                                <li>
                                    {{--<input type="radio" name="attendance" value="mark_all" id="mark_all"> Mark all--}}
                                    Mark all
                                    <select name="statusCode" id="statusCode">
                                        <option value="">--select--</option>
                                        @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                            <option value="{{$singleAttendanceStatus->id}}">{{$singleAttendanceStatus->status_code}}</option>
                                        @endforeach
                                    </select>
                                </li>
                            </ul>
                        </td>
                    </tr>

                    @php $sl=0; @endphp
                    @foreach($studentFirstName as $sfn)
                        @foreach($studentLastName as $sln)
                            @if($sfn->student_id==$sln->student_id)
                                @php $sl++; @endphp
                                <tr>
                                    <td>{{$sl}}</td>
                                    <td></td>
                                    <td>{{$sfn->value}}</td>
                                    <td>{{$sln->value}}</td>
                                    <td>
                                        @php $check=0; @endphp
                                        @foreach($allStudentsAttendance as $singleAttendance)
                                            @if($sln->student_id==$singleAttendance->student_id)
                                                @php $check =   $sln->student_id; @endphp
                                                <strong><span id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>
                                                {{--<label id="attend{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sln->student_id}})">{{$singleAttendance->status_code}}</label>--}}
                                            @endif
                                        @endforeach
                                        @if($check!=$sln->student_id)
                                            <strong><span id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                            {{--<label id="attend{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sln->student_id}})"></label>--}}
                                        @endif

                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    @endforeach
                </table>
            </div>
        @endif
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        $('#dateAttendance').datepicker();
        $('#date1Attendance').datepicker();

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
                    else if(response.status=='fail'){
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        $(document).ready(function () {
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

                        } else {
                            //show exist message
                            console.log('error');
                        }
                    })
                }
            });

            //retrieve class based on department
            /*$("#department").change(function(){
                //alert($("#department").val());
                var did     =   $("#department").val();
                var url     =   "{{route('retrieve-class')}}";

                if ($("#department").val()==""){
                    $('#clas').empty();
                    $('#section').empty();
                }

                $.get(url,{DepartmentId:did},function (data) {
                    $('#clas').empty();
                    $('#section').empty();

                    $('#clas').append('<option value="" selected disabled hidden>Select a Class</option>');
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,clasObj) {
                        $('#clas').append('<option value="'+clasObj.id+'">'+clasObj.name+'</option>')
                    });
                })
            });*/

            //retrieve section based on class
            /*$("#clas").change(function(){
                //alert($("#clas").val());
                var cid     =       $("#clas").val();
                var url     =       "{{route('retrieve-section')}}";

                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();
                    $('#subject').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data.allSection,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/

            //retrieve subjects based on section
            /*$("#section").change(function(){
                //alert($("#clas").val());
                var sid     =       $("#section").val();
                var url     =       "{{route('retrieve-subject')}}";

                $.get(url,{sId:sid},function (data) {
                    $('#subject').empty();
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data,function (index,subjectObj) {
                        //alert(clasObj.name);
                        $('#subject').append('<option value="'+subjectObj.id+'">'+subjectObj.name+'</option>')
                    });
                })
            });*/
        });
    </script>
@endsection
