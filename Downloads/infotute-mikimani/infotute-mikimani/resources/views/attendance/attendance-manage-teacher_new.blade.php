@extends('layouts_new.master')
@section('title')
    Teacher Attendance
@endsection
@section('custom-style')
    <style>
    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/teacher attendance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Teacher attendance</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Attendance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Teacher attendance</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
               {{-- @include('attendance.attendance-teacher_topbar')--}}
                <div class="box-body">
                    <form id="myForm" action="{{route('show-all-teachers-attendance')}}" method="post">
                        @csrf
                        <div class="row">
                            @if($show==0)
                                @if($findManageAttendance->subject_wise==1)
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label class="text-success form-label">Class</label>
                                            <select name="clas" id="clas" class="form-control select2" required>
                                                <option value="" selected disabled hidden>Select a Class</option>
                                                @foreach($allClasses as $singleClass)
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label class="text-success form-label">Section</label>
                                            <select id="section" name="section" class="form-control select2" required>
                                                <option value="" selected disabled hidden>Select a Section</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label class="text-success form-label" >Subject</label>
                                            <select id="subject" name="subject" class="form-control select2" required>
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
                                                <label class="text-success form-label">Session</label>
                                                <select id="student_attendance_session" name="attendance_session" class="form-control select2" required>
                                                    @foreach($allSessions as $singleSession)
                                                        <option value="{{$singleSession->id}}">{{$singleSession->session_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                @else
                                    <input type="text" hidden value="0" name="attendance_session">
                                @endif
                            @else
                                @if($findManageAttendance->subject_wise==1)
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label class="text-success form-label">Class</label>
                                            <select name="clas" id="clas" class="form-control select2">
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
                                            <label class="text-success form-label">Section</label>
                                            <select id="section" name="section" class="form-control select2" required>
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
                                    <div class="col-md-2 col-sm-2">
                                        <div class="form-group">
                                            <label class="text-success form-label">Subject</label>
                                            <select id="subject" name="subject" class="form-control select2" required>
                                                <option value="" selected disabled hidden>Select a Subject</option>
                                                @foreach($allSectionSubjects as $singleSubject)
                                                    <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}}</option>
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
                                                <label class="text-success form-label">Session</label>
                                                <select id="student_attendance_session" name="attendance_session" class="form-control select2" required>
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
                            @endif
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="text-success form-label">Date</label>
                                    <input type="text" id="date1Attendance" name="attendanceDate" class="form-control my_date_picker" value="{{\Carbon\Carbon::parse($attendanceDate)->format('Y-m-d')}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <input type="submit" class="btn btn-primary" value="Retrieve" style="margin-top: 8%">
                            </div>
                        </div>
                    </form>

                    @if($show==1)
                        <div class="card-body">
                            {{--@foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                <span class="badge badge-danger" style="background-color:{{$singleAttendanceStatus->status_color}};color:white;">{{$singleAttendanceStatus->status_code}}</span> {{$singleAttendanceStatus->status_name}}--}}
                                @foreach($teacher_all_details  as  $tea)
                                    @foreach($tea as $sta)
                                        <span class="badge badge-danger" style="background-color:{{$sta->status_color}};color:white;">{{$sta->status_code}}</span> {{$sta->status_name}} [{{$sta->teachers_count}}]
                                    @endforeach
                                @endforeach

                                {{--<strong><span style="background-color:{{$singleAttendanceStatus->status_color}}; color:white; font-size: 15px;">{{$singleAttendanceStatus->status_code}}</span>-{{$singleAttendanceStatus->status_name}}</strong>--}}
                            {{--@endforeach--}}
                        </div>
                        <div class="card-body" style="margin-top: 1%">
                            <table style="width:100%" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                                <thead>
                                <tr>
                                    <th>Sl.No.</th>
                                    <th>Unique Id</th>
                                    <th>Name</th>
                                    <td>Attendance Through</td>
                                    <th style="width: 400px;">
                                        {{--<span style="color:blue;padding-left: 7px"><i class="fa fa-cog dropdown-toggle" data-bs-toggle="dropdown" aria-hidden="true"></i></span>--}}
                                        <div class="row">
                                            <div class="col-6">
                                                <ul role="menu">
                                                    <li>
                                                        {{--<input type="radio" name="attendance" value="mark_all" id="mark_all"> Mark all--}}
                                                        Mark all
                                                        <select class="select2" name="statusCode" id="statusCode" style="width: 50%;">
                                                            <option value="">select</option>
                                                            @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                                                <option value="{{$singleAttendanceStatus->id}}">{{$singleAttendanceStatus->status_code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-6">
                                                <span class="badge badge-secondary-light badge-xl" id="date1Attendance" name="attendanceDate" style="width: 125px;">{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}</span>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($AllTeachers as $sfn)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td>{{$sfn['id_no']}}</td>
                                        <td>{{$sfn['first_name']}} {{$sfn['middle_name']}} {{$sfn['last_name']}}</td>
                                        <td>
                                            @foreach($allTeachersAttendance as $singleAttendance)
                                                @if($sfn['id']==$singleAttendance->teacher_id)
                                                    @if($singleAttendance->mark_thr) <span class="badge badge-pill badge-success-light">{{$singleAttendance->mark_thr}} </span> @endif
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @php $check=0; @endphp
                                            @foreach($allTeachersAttendance as $singleAttendance)
                                                @if($sfn['id']==$singleAttendance->teacher_id)
                                                    @php $check =   $sfn['id']; @endphp
                                                    <strong><span class="badge badge-danger" id="attendance{{$sfn['id']}}" onclick="changeTeacherAttendance(this,{{$sessionID}},{{$subjectID}},{{$sfn['id']}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span>
                                                        @if($singleAttendance->status_code=="A")
                                                            <span class="badge badge-pill badge-secondary-light">in: N/A </span>
                                                        @else
                                                        <span class="badge badge-pill badge-secondary-light">in: {{\Carbon\Carbon::parse($singleAttendance->in_time)->format('g:ia')}}{{--{{\Carbon\Carbon::parse($singleAttendance->created_at)->format('g:ia')}}--}}</span>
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
                                                <strong><span class="badge badge-danger" id="attendance{{$sfn['id']}}" onclick="changeTeacherAttendance(this,{{$sessionID}},{{$subjectID}},{{$sfn['id']}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>


        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $('#dateAttendance').datepicker();
     //   $('#date1Attendance').datepicker();
        /*$(function () {
            $('#setting').removeClass("active show");
            $('#attendance').addClass("active show");
        });*/
        function changeTeacherAttendance(xx,sessionID,subjectID,tID,attendanceDate) {
            $.ajax({
                method      :   "post",
                url         :   "{{route('update-each-teacher-attendance')}}",
                dataType    :   "json",
                data: {
                    teacherID       :   tID,
                    sessionID       :   sessionID,
                    subjectID       :   subjectID,
                    attendanceDate  :   attendanceDate,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend each teacher attendance changed ")
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("Assessment status changed successful");
                        console.log(response.status);
                        $('#attendance'+response.teacherID).html(response.statusCode);
                        $('#attendance'+response.teacherID).css("background-color", response.statusColor);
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
                let code    =   $("#statusCode :selected").text();
                if(confirm("Do you want to mark all "+code+" ?")) {
                    if ($("#statusCode").val() != "") {
                        if ($("#statusCode").val() != "") {
                            var url = "{{route('update-teacher-attendance')}}";
                            $.get(url, {
                                attendanceDate: '{{$attendanceDate}}',
                                statusCode: $("#statusCode").val(),
                                sectionID: '{{$sectionID}}',
                                subjectID: '{{$subjectID}}',
                                sessionID: '{{$sessionID}}',
                                _token: "{{csrf_token()}}"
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
                    }
                }
            });

            //retrieve class based on department
            $("#department").change(function(){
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
            });

            //retrieve section based on class
            $("#clas").change(function(){
                // alert($("#clas").val());
                var cid     =       $("#clas").val();
                var url     =       "{{route('retrieve-section')}}";

                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();
                    $('#subject').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select Subject</option>');
                    $.each(data.allSection,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                    $.each(data.classSubjects,function (index,subjectObj) {
                        //alert(clasObj.name);
                        $('#subject').append('<option value="'+subjectObj.id+'">'+subjectObj.name+'</option>')
                    });
                })
            });

            //retrieve subjects based on section
            /*$("#section").change(function(){
                //alert($("#clas").val());
                var sid     =       $("#section").val();
                var url     =       "{{route('retrieve-subject')}}";

                $.get(url,{sId:sid},function (data) {
                    $('#subject').empty();
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data.classSubjects,function (index,subjectObj) {
                        //alert(clasObj.name);
                        $('#subject').append('<option value="'+subjectObj.id+'">'+subjectObj.name+'</option>')
                    });
                })
            });*/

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
