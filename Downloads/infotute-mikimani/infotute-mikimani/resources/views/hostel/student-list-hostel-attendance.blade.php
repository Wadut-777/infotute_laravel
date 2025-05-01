@extends('layouts_new.master')
@section('title')
    Attendance
@endsection
@section('custom-style')

@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/student attendance setting.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Attendance</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{route('hostel')}}">Hostel</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Student list</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('retrieve-student-hostel-attendance',[$hid])}}" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="">Date</label>
                                        <input type="text" class="form-control my_date_picker" placeholder="dd-mm-yyyy" value="{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}" name="attendanceDate">
                                    </div>
                                </div>

                                    @if($findManageAttendance)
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
                                    @endif

                                <div class="col-md-2">
                                    <button class="btn btn-primary" style="margin-top: 11%">Retrieve</button>
                                </div>
                                @if($show == 1)
                                    <span class="badge badge-secondary-light badge-xl" id="dateAttendance" value="" name="attendanceDate" style="width: 124px; height: 40px;">{{\Carbon\Carbon::parse($attendanceDate)->format('d-m-Y')}}</span>
                                @endif
                            </div>
                        </form>
                        @if($show == 1)
                        <h3 class="card-title">Student list</h3>
                        <div class="table-responsive">
                            <table id="allStatus" class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Sl.No.</th>
                                    <th>Unique id</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th style="width: 400px;">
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
                                    </th>
                                    <th style="width: 400px;">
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
                                    </th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center; font-weight: bold;">
                                @php $sl=0; @endphp
                                @foreach($Students as $std)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        @php
                                            $Student = \App\Services\MyHelper::singleUserDetail($std->student_id, 'student');
                                        @endphp
                                        <td>{{ $Student['id_no'] }}</td>
                                        <td>{{ \App\Services\MyHelper::getUserDetail('student',$std->student_id) }}</td>
                                        <td> {{ $Student['class_section'] }}</td>
                                        <td>
                                            @if(!$holiday)
                                                @php  $check=0; @endphp
                                                @foreach($allStudentsAttendance as $singleAttendance)
                                                    @php $login = App\Login::where(['id' =>  $singleAttendance->attendance_for])->first();
@endphp
                                                    @if($std->student_id==$login->user_id)
                                                        @php $check =   $std->student_id; @endphp
                                                        <strong><span class="badge badge-danger" id="attendance{{$std->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$std->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span>
                                                        </strong>
                                                        @if($singleAttendance->attendance_time)
                                                            <span class="badge badge-pill badge-secondary-light">First: {{\Carbon\Carbon::parse($singleAttendance->attendance_time)->format('g:ia')}}</span>
                                                        @endif
                                                    @endif

                                                @endforeach
                                                @if($check!=$std->student_id)
                                                    <strong><span class="badge badge-danger" id="attendance{{$std->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$std->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                @endif
                                            @else
                                                <strong><span class="badge badge-danger">H</span></strong>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$holiday)
                                                @php  $check=0; @endphp
                                                @foreach($allStudentsAttendanceTwo as $singleAttendance)
                                                    @php $login = App\Login::where(['id' =>  $singleAttendance->attendance_for])->first();
@endphp
                                                    @if($std->student_id==$login->user_id)
                                                        @php $check =   $std->student_id; @endphp
                                                        <strong><span class="badge badge-danger" id="attendanceTwo{{$std->student_id}}" onclick="changeStudentAttendanceTwo(this,{{$sessionID}},{{$std->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span>
                                                        </strong>
                                                        @if($singleAttendance->attendance_time_two!==null)
                                                            <span class="badge badge-pill badge-secondary-light">Second: {{\Carbon\Carbon::parse($singleAttendance->attendance_time_two)->format('g:ia')}}</span>
                                                        @else
                                                            <span class="badge badge-pill badge-secondary-light">Out: N/A</span>
                                                        @endif
                                                    @endif
                                                @endforeach
                                                @if($check!=$std->student_id)
                                                    <strong><span class="badge badge-danger" id="attendanceTwo{{$std->student_id}}" onclick="changeStudentAttendanceTwo(this,{{$sessionID}},{{$std->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;"></span></strong>
                                                @endif
                                            @else
                                                <strong><span class="badge badge-danger">H</span></strong>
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

    </div>
@endsection

@section('custom-script')

    <script>
        function changeStudentAttendance(xx,sessionID,sID,attendanceDate) {
            $.ajax({
                method      :   "post",
                url         :   "{{route('update-each-student-hostel-attendance')}}",
                dataType    :   "json",
                data: {
                    studentID       :   sID,
                    sessionID       :   sessionID,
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

        function changeStudentAttendanceTwo(xx,sessionID,sID,attendanceDate) {
            $.ajax({
                method      :   "post",
                url         :   "{{route('update-each-student-hostel-attendance-two')}}",
                dataType    :   "json",
                data: {
                    studentID       :   sID,
                    sessionID       :   sessionID,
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
                        $('#attendanceTwo'+response.studentID).html(response.statusCode);
                        $('#attendanceTwo'+response.studentID).css("background-color", response.statusColor);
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
    </script>
@endsection
