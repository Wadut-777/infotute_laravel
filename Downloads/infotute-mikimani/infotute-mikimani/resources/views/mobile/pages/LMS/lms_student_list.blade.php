@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
        .present
        {
            color: white;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h2>Attendance</h2>
            <p>{{$subject}} ( {{$cls->code}} )</p>
            <div class="card user-data-card" style="margin-top: 2%">

                <div class="card-body">
                    <h5>Present ( {{$present}} ) </h5>
                    @foreach($allStudent as $student)
                        @foreach($period as $singleAttendance)
                            <ul class="list-group">
                                @if($singleAttendance->student_id == $student->id)
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-8 col-sm-8 col-md-8">
                                                <div>{{\App\Services\MyHelper::getUserDetail('student',$student->id)}} ( {{\App\Services\MyHelper::retrieveUniqueId("student",$student->id)}} )</div>
                                            </div>
                                            <div class="col-4 col-sm-4 col-md-4">
                                                {{--                                                        @if($sln->student_id==$singleAttendance->student_id)--}}
                                                {{--                                                            @php $check =   $sln->student_id; @endphp--}}
                                                {{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>--}}
                                                {{--                                                        @endif--}}

                                                {{--                                                        @if($check!=$sln->student_id)--}}
                                                {{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;">.</span></strong>--}}
                                                {{--                                                        @endif--}}
                                            </div>
                                        </div>
                                    </li>
{{--                                    @break--}}
{{--                                @else--}}
{{--                                    <li class="list-group-item">--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="col-8 col-sm-8 col-md-8">--}}
{{--                                                <div>absent {{\App\Services\MyHelper::getUserDetail('student',$student->id)}} ( {{\App\Services\MyHelper::retrieveUniqueId("student",$student->id)}} )</div>--}}
{{--                                            </div>--}}
{{--                                            <div class="col-4 col-sm-4 col-md-4">--}}
{{--                                                --}}{{--                                                        @if($sln->student_id==$singleAttendance->student_id)--}}
{{--                                                --}}{{--                                                            @php $check =   $sln->student_id; @endphp--}}
{{--                                                --}}{{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>--}}
{{--                                                --}}{{--                                                        @endif--}}

{{--                                                --}}{{--                                                        @if($check!=$sln->student_id)--}}
{{--                                                --}}{{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;">.</span></strong>--}}
{{--                                                --}}{{--                                                        @endif--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
                                @endif
{{--                                @break--}}

                            </ul>
                        @endforeach
                    @endforeach
                </div>
            </div>


{{--            <div class="card user-data-card" style="margin-top: 2%">--}}
{{--                <div class="card-body">--}}
{{--                    <h5>Absent ( {{$absent}} )</h5>--}}
{{--                    <ul class="list-group">--}}
{{--                        @foreach($allStudent as $student)--}}
{{--                            @foreach($period as $singleAttendance)--}}
{{--                                <ul class="list-group">--}}
{{--                                    @if($singleAttendance->student_id == $student->id)--}}
{{--                                        <li class="list-group-item">--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="col-8 col-sm-8 col-md-8">--}}
{{--                                                    <div>{{\App\Services\MyHelper::getUserDetail('student',$student->id)}} ( {{\App\Services\MyHelper::retrieveUniqueId("student",$student->id)}} )</div>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-4 col-sm-4 col-md-4">--}}
{{--                                                    --}}{{--                                                        @if($sln->student_id==$singleAttendance->student_id)--}}
{{--                                                    --}}{{--                                                            @php $check =   $sln->student_id; @endphp--}}
{{--                                                    --}}{{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>--}}
{{--                                                    --}}{{--                                                        @endif--}}

{{--                                                    --}}{{--                                                        @if($check!=$sln->student_id)--}}
{{--                                                    --}}{{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;">.</span></strong>--}}
{{--                                                    --}}{{--                                                        @endif--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </li>--}}
{{--                                    @else--}}
{{--                                        <li class="list-group-item">--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="col-8 col-sm-8 col-md-8">--}}
{{--                                                    <div>{{\App\Services\MyHelper::getUserDetail('student',$student->id)}} ( {{\App\Services\MyHelper::retrieveUniqueId("student",$student->id)}} )</div>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-4 col-sm-4 col-md-4">--}}
{{--                                                    --}}{{--                                                        @if($sln->student_id==$singleAttendance->student_id)--}}
{{--                                                    --}}{{--                                                            @php $check =   $sln->student_id; @endphp--}}
{{--                                                    --}}{{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>--}}
{{--                                                    --}}{{--                                                        @endif--}}

{{--                                                    --}}{{--                                                        @if($check!=$sln->student_id)--}}
{{--                                                    --}}{{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;">.</span></strong>--}}
{{--                                                    --}}{{--                                                        @endif--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </li>--}}
{{--                                    @endif--}}
{{--                                </ul>--}}
{{--                            @endforeach--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}

            {{--            <div class="card user-data-card" style="margin-top: 2%">--}}
            {{--                <div class="card-body">--}}
            {{--                    <h5>Others ( {{$other}} )</h5>--}}
            {{--                    <ul class="list-group">--}}
            {{--                        @foreach($studentFirstName as $sfn)--}}
            {{--                            @foreach($studentLastName as $sln)--}}
            {{--                                @if($sfn->student_id==$sln->student_id)--}}
            {{--                                    @php $check=0; @endphp--}}
            {{--                                    @foreach($allStudentsAttendance as $singleAttendance)--}}
            {{--                                        @if($singleAttendance->status_code !== "A" && $singleAttendance->status_code !== "P")--}}
            {{--                                            <li class="list-group-item">--}}
            {{--                                                <div class="row">--}}
            {{--                                                    <div class="col-8 col-sm-8 col-md-8">--}}
            {{--                                                        <div>{{$sfn->value}} {{$sln->value}} ( {{\App\Services\MyHelper::retrieveUniqueId("student",$sfn->student_id)}} )</div>--}}
            {{--                                                    </div>--}}
            {{--                                                    <div class="col-4 col-sm-4 col-md-4">--}}
            {{--                                                        @if($sln->student_id==$singleAttendance->student_id)--}}
            {{--                                                            @php $check =   $sln->student_id; @endphp--}}
            {{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:{{$singleAttendance->status_color}}; color:white; font-size: 15px;">{{$singleAttendance->status_code}}</span></strong>--}}
            {{--                                                        @endif--}}

            {{--                                                        @if($check!=$sln->student_id)--}}
            {{--                                                            <strong><span class="badge badge-danger" id="attendance{{$sln->student_id}}" onclick="changeStudentAttendance(this,{{$sessionID}},{{$subjectID}},{{$sln->student_id}},'{{$attendanceDate}}')" style="background-color:red; color:white; font-size: 15px;">.</span></strong>--}}
            {{--                                                        @endif--}}
            {{--                                                    </div>--}}
            {{--                                                </div>--}}
            {{--                                            </li>--}}
            {{--                                        @endif--}}
            {{--                                    @endforeach--}}
            {{--                                @endif--}}
            {{--                            @endforeach--}}
            {{--                        @endforeach--}}
            {{--                    </ul>--}}
            {{--                </div>--}}
            {{--            </div>--}}
        </div>
    </div>
@endsection

{{--@section('mobile-custom-script')--}}
{{--    <script src="{{asset('static1/js/academic_header.js')}}"></script>--}}
{{--    <script>--}}
{{--        $('.myDatePicker').datepicker();--}}

{{--        function changeStudentAttendance(xx,sessionID,subjectID,sID,attendanceDate) {--}}
{{--            $.ajax({--}}
{{--                method      :   "post",--}}
{{--                url         :   "{{route('update-each-student-attendance')}}",--}}
{{--                dataType    :   "json",--}}
{{--                data: {--}}
{{--                    studentID       :   sID,--}}
{{--                    sessionID       :   sessionID,--}}
{{--                    subjectID       :   subjectID,--}}
{{--                    attendanceDate  :   attendanceDate,--}}
{{--                    day_period_id   :   '{{$day_period_id}}',--}}
{{--                    "_token"        :   "{{ csrf_token() }}",--}}
{{--                },--}}
{{--                beforeSend: function () {--}}
{{--                    console.log("beforeSend each student attendance changed ")--}}
{{--                },--}}
{{--                success: function (response) {--}}
{{--                    if(response.status==="success"){--}}
{{--                        console.log("Assessment status changed successful");--}}
{{--                        console.log(response.status);--}}
{{--                        $('#attendance'+response.studentID).html(response.statusCode);--}}
{{--                        $('#attendance'+response.studentID).css("background-color", response.statusColor);--}}
{{--                    }--}}
{{--                    else if(response.status=='fail'){--}}
{{--                        console.log('error....');--}}
{{--                    }--}}
{{--                },--}}
{{--                error: function () {--}}
{{--                    console.log("error")--}}
{{--                }--}}
{{--            })--}}
{{--        }--}}

{{--        $(function () {--}}
{{--            $("#statusCode").change(function(){--}}
{{--                let code    =   $("#statusCode :selected").text();--}}
{{--                if(confirm("Do you want to mark all "+code+" ?")) {--}}
{{--                    if ($("#statusCode").val() != "") {--}}
{{--                        var url = "{{route('update-student-attendance')}}";--}}
{{--                        $.get(url, {--}}
{{--                            attendanceDate  : '{{$attendanceDate}}',--}}
{{--                            statusCode      : $("#statusCode").val(),--}}
{{--                            sectionID       : '{{$sectionID}}',--}}
{{--                            subjectID       : '{{$subjectID}}',--}}
{{--                            sessionID       : '{{$sessionID}}',--}}
{{--                            teacherID       : null,--}}
{{--                            day_period_id   : '{{$day_period_id}}',--}}
{{--                            _token          : "{{csrf_token()}}"--}}
{{--                        }, function (data) {--}}
{{--                            if (data.status === "success") {--}}
{{--                                console.log(data);--}}
{{--                                $('[id^="attend"]').html(data.findStatusCode);--}}
{{--                                $('[id^="attend"]').css("background-color", data.statusColor);--}}

{{--                            } else {--}}
{{--                                //show exist message--}}
{{--                                console.log('error');--}}
{{--                            }--}}
{{--                        })--}}
{{--                    }--}}
{{--                }--}}
{{--            });--}}

{{--            try {--}}
{{--                if ($.fn.DataTable !== undefined) {--}}
{{--                    $('.data-table').DataTable({--}}
{{--                        paging: true,--}}
{{--                        searching: true,--}}
{{--                        info: true,--}}
{{--                        lengthChange: true,--}}
{{--                        lengthMenu: [10, 30, 50, 100],--}}
{{--                        columnDefs: [{--}}
{{--                            targets: [0, -1], // column or columns numbers--}}
{{--                            orderable: false // set orderable for selected columns--}}
{{--                        }],--}}
{{--                    });--}}
{{--                }--}}
{{--            }--}}
{{--            catch (err){--}}
{{--                console.log('catch data table error');--}}
{{--                console.log(err.message);--}}
{{--            }--}}
{{--        });--}}
{{--    </script>--}}
{{--@endsection--}}




