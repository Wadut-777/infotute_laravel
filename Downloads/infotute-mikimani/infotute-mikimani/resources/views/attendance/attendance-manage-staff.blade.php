@extends('layouts.UI.master')
@section('title')
    Staff Attendance
@endsection
@section('custom-css')
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Staff attendance</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Attendance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student attendance</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="myForm" action="{{route('show-all-staff-attendance')}}" method="post">
                        @csrf
                        <div class="row">
                            @if($show==0)
                                @if($findManageAttendance->subject_wise==1)
                                    <div class="col-md-2 col-sm-2">Class</div>
                                    <div class="col-md-2 col-sm-2">
                                        <select name="clas" id="clas" class="select2" required>
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allDept as $singleDept)
                                                <optgroup label="{{$singleDept->name}}">
                                                    @foreach($allClasses as $singleClass)
                                                        @if($singleClass->departmentid==$singleDept->id)
                                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                        @endif
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                            <optgroup label="No Department">
                                                @foreach($allClasses as $singleClass)
                                                    @if($singleClass->departmentid==null)
                                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @endif
                                                @endforeach
                                            </optgroup>
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-2">Section</div>
                                    <div class="col-md-2 col-sm-2">
                                        <select id="section" name="section" class="select2" required>
                                            <option value="" selected disabled hidden>Select a Section</option>
                                        </select>
                                    </div>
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
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Date</label>
                                        <input type="text" name="attendanceDate" id="dateAttendance" class="form-control mydatepicker" value="{{\Carbon\Carbon::parse($attendanceDate)->format('m/d/Y')}}">
                                    </div>
                                </div>

                            @else
                                @if($findManageAttendance->subject_wise==1)
                                    <div class="col-md-2 col-sm-2">Class</div>
                                    <div class="col-md-2 col-sm-2">
                                        <select name="clas" id="clas" class="select2">
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allDept as $singleDept)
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
                                            <optgroup label="No Department">
                                                @foreach($allClasses as $singleClass)
                                                    @if($singleClass->departmentid==null)
                                                        @if($singleClass->id==$retrieveClassID->id)
                                                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                        @else
                                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </optgroup>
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
                                    <div class="col-md-2 col-sm-2">Subject</div>
                                    <div class="col-md-2 col-sm-2">
                                        <select id="subject" name="subject" class="select2" required>
                                            <option value="" selected disabled hidden>Select a Subject</option>
                                            @foreach($allSectionSubjects as $singleSubject)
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
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label for="">Date</label>
                                        <input type="text" id="date1Attendance" name="attendanceDate" class="form-control mydatepicker" value="{{\Carbon\Carbon::parse($attendanceDate)->format('m/d/Y')}}">
                                    </div>
                                </div>

                            @endif
                            <div class="col-md-2 col-sm-2">
                                <input type="submit" class="btn btn-primary" value="Retrieve" style="margin-top: 12%">
                            </div>
                        </div>

                    </form>

                    @if($show==1)
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    @foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                        <span class="badge badge-danger" style="background-color:{{$singleAttendanceStatus->status_color}};color:white;">{{$singleAttendanceStatus->status_code}}</span> {{$singleAttendanceStatus->status_name}} &nbsp;&nbsp;&nbsp;&nbsp;
                                    @endforeach
                                </div>
                            </div>
                            {{--@foreach($findAllAttendanceStatus as $singleAttendanceStatus)
                                <strong><span style="background-color:{{$singleAttendanceStatus->status_color}}; color:white; font-size: 15px;">{{$singleAttendanceStatus->status_code}}</span>-{{$singleAttendanceStatus->status_name}}</strong>
                            @endforeach--}}

                            <table style="width:100%" class="table table-bordered table-striped data-table table-condensed">
                                <thead>
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Unique Id</th>
                                    <th>Name</th>
                                    <th>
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
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl=0; @endphp
                                @foreach($staffFirstName as $sfn)
                                    @foreach($staffLastName as $sln)
                                        @if($sfn->user_id==$sln->user_id)
                                            @php $sl++; @endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td><span>{{\App\Services\MyHelper::retrieveUniqueId("staff",$sln->user_id)}}</span></td>
                                                <td>{{$sfn->value}} {{$sln->value}}</td>
                                                <td>
                                                    @php $check=0; @endphp
                                                    @foreach($allStaffAttendance as $singleAttendance)
                                                        @if($sln->user_id==$singleAttendance->staff_id)
                                                            @php $check =   $sln->user_id; @endphp
                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->user_id}}" onclick="changeTeacherAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->user_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>
                                                        @endif
                                                    @endforeach
                                                    @if($check!=$sln->user_id)
                                                        <strong><span class="badge badge-danger" id="attendance{{$sln->user_id}}" onclick="changeTeacherAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->user_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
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
        $('.mydatepicker').datepicker({
            dateFormat: 'dd-mm-yy'
        });

        /*$('#dateAttendance').datepicker({
            dateFormat: 'dd-mm-yy'
        });
        $('#date1Attendance').datepicker();*/

        function changeTeacherAttendance(xx,sessionID,subjectID,sID,attendanceDate) {
            $.ajax({
                method      :   "post",
                url         :   "{{route('update-each-staff-attendance')}}",
                dataType    :   "json",
                data: {
                    staffID         :   sID,
                    sessionID       :   sessionID,
                    subjectID       :   subjectID,
                    attendanceDate  :   attendanceDate,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend each staff attendance changed ")
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("Assessment status changed successful");
                        console.log(response.status);
                        $('#attendance'+response.staffID).html(response.statusCode);
                        $('#attendance'+response.staffID).css("background-color", response.statusColor);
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
                        var url = "{{route('update-staff-attendance')}}";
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
                //alert($("#clas").val());
                var cid     =       $("#clas").val();
                var url     =       "{{route('retrieve-section')}}";

                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();
                    $('#subject').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });

            //retrieve subjects based on section
            $("#section").change(function(){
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
