@extends('layouts_new.master')
@section('title')
    Student Attendance
@endsection
@section('custom-css')
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Student attendance</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-body">

                    @if($show==1)
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-3">
                                    <span>Period: </span>
                                    <span>{{$period_des->period->period_name}} </span>
                                </div>
                                <div class="col-md-3">
                                    <span>Subject: </span>
                                    <span>{{$period_des->subject_name}} </span>
                                </div>
                                <div class="col-md-3">
                                    <span>Teacher: </span>
                                    <span>{{$period_des->teacher_name}} </span>
                                </div>
                                <div class="col-md-3">
                                    <span>Room: </span>
                                    <span>{{$period_des->room_number}} </span>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 1%">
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
                    day_period_id   :   '{{$day_period_id}}',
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

        $(function () {
            $("#statusCode").change(function(){
                let code    =   $("#statusCode :selected").text();
                if(confirm("Do you want to mark all "+code+" ?")) {
                    if ($("#statusCode").val() != "") {
                        var url = "{{route('update-student-attendance')}}";
                        $.get(url, {
                            attendanceDate  : '{{$attendanceDate}}',
                            statusCode      : $("#statusCode").val(),
                            sectionID       : '{{$sectionID}}',
                            subjectID       : '{{$subjectID}}',
                            sessionID       : '{{$sessionID}}',
                            teacherID       : null,
                            day_period_id   : '{{$day_period_id}}',
                            _token          : "{{csrf_token()}}"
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
