@extends('layouts_new.master')

@section('custom-css')
   {{-- <style>
        .MultiCarousel { float: left; overflow: hidden; padding: 15px; width: 100%;
            /*position:relative;*/
        }
        /*.MultiCarousel{ Height: 145px;}*/
        .MultiCarousel {
            Height: inherit;
        }
        .MultiCarousel .MultiCarousel-inner
        {
            transition: 1s ease all;
            float: left;

            /*transform: translateX(35px)!important;*/
            /*width: 3346.67px!important;*/
        }
        .MultiCarousel .MultiCarousel-inner .item { float: left;}
        /*.MultiCarousel .MultiCarousel-inner .item > div {
            text-align: left;
            padding: 20px;
            width: 280px;
            !*margin: 10px;*!
            background: #f1f1f1;
            color: #666;
        }*/
        /*.MultiCarousel .MultiCarousel-inner .item > div { text-align: center; padding:10px; margin:10px; background:#f1f1f1; color:#666;}*/
        .MultiCarousel .leftLst, .MultiCarousel .rightLst { position:absolute; border-radius:50%;top:calc(50% - 20px); background:#ccc; }
        .MultiCarousel .leftLst { left:0; }
        .MultiCarousel .rightLst { right:0; }

        .MultiCarousel .leftLst.over, .MultiCarousel .rightLst.over { pointer-events: none; /*background:#ccc;*/ }
    </style>--}}

   <link rel="stylesheet" href="{{URL::asset('new_UI/css/demo.css')}}">
   <link rel="stylesheet" href="{{URL::asset('new_UI/css/simple-calendar.css')}}">
   <style type="text/css">
       .ui-datepicker-trigger {
           max-width: 5%;
           margin-left: 40%;
           margin-top: -8%;
       }
   </style>
@endsection

@section('main-content')
    <div class="col-12">
        <div class="row">
            <div class="col-xl-9 col-lg-8 col-8">
                <div class="box bg-primary-light pull-up">
                    <div class="box-body p-xl-0">
                        <div class="row align-items-center">
                            <div class="col-12 col-lg-3"><img src="" alt=""></div>
                            <div class="col-12 col-lg-9">
                                @php $type     =   Auth::user()->user_type;    @endphp
                                @php $type_id  =   Auth::user()->user_id;    @endphp
                                <h3 style="color: blue"><i class="fa fa-user" aria-hidden="true"></i> "Hello
                                    @if(($type==="student")||($type==="staff")||($type==="teacher"))
                                        @php $myDetails = \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                                        {{$myDetails['first_name']}} {{$myDetails['middle_name']}} {{$myDetails['last_name']}}
                                    @elseif($type==="admin")
                                        Admin
                                    @elseif($type == "parent")
                                        @php $myDetails = \App\Services\MyHelper::singleUserDetail($type_id,$type)->father_name @endphp
                                        {{$myDetails}}
                                    @elseif($type==="super_admin")
                                        Super Admin
                                    @endif,
                                    Welcome back to {{$objSettings->inst_name}}"</h3>
                            </div>
                        </div>
                    </div>
                </div>
                @if(\Illuminate\Support\Facades\Auth::user()->user_type != "super_admin")
                    {{--Students Statistics@if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                        <div class="row ">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body1">
                                        <div class="MultiCarousel" data-items="1,2,3,4" data-slide="1" id="MultiCarousel"  data-interval="1000">
                                            <div class="MultiCarousel-inner">
                                                <div class="row">
                                                @if(count($timeTable))
                                                    @foreach($timeSets as $sets)
                                                        @foreach($timeTable as $time)
                                                            @if($sets['break'] == 0)
                                                                @if($sets->id == $time['period_id'])
                                                                    @php
                                                                        $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                                                    @endphp
                                                                    <div class="item be-3 border-danger">
                                                                        <div class="d-flex flex-column flex-grow-1 fw-500">
                                                                            <div class="row mt-1">
                                                                                <div class="col-6">
                                                                                    <p class="hover-primary text-success mb-1 fs-14">
                                                                                        {{$time['period']}}
                                                                                        @foreach($attendance as $att)
                                                                                            @if($att->period_id == $time['period_id'])
                                                                                                <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </p>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <p class="hover-primary text-success mb-1 fs-14">
                                                                                        {{$time['room']}}
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <span class="text-dark fs-14 tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time['subject']}} ( {{$time['subject_type']}} )">{{$time['subject']}}</span>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <span class="text-dark fs-14 tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$teacher}}">{{$teacher}}</span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row mt-1">
                                                                                <div class="col-6">
                                                                                    <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                                                                        {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}}</p>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                                                                        {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @break
                                                                @endif
                                                            @else


                                                                <div class="item be-3 border-danger">
                                                                    <p class="lead" style="color: red">{{$sets['period_name'] }}</p>
                                                                    <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}</p>
                                                                </div>


                                                                @break
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                @endif
                                                </div>
                                            </div>
                                            <a class="btn  leftLst"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                                            <a class="btn  rightLst"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                        <div class="row ">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body1">
                                        <div class="MultiCarousel" data-items="1,2,3,4" data-slide="1" id="MultiCarousel"  data-interval="1000">
                                            <div class="MultiCarousel-inner">
                                                <div class="row">
                                                @if(count($section))
                                                    @foreach($section as $time)
                                                        <div class="item be-3 border-danger">
                                                            <div class="d-flex flex-column flex-grow-1 fw-500">
                                                                <a href="{{route('period-attendance',[$time->id])}}" style="color: #828282">
                                                                    <div class="row mt-1">
                                                                        <div class="col-6">
                                                                            <p class="hover-primary text-success mb-1 fs-14">{{$time->period_name}}</p>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <p class="hover-primary text-success mb-1 fs-14">{{$time->room_number}}</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-1">
                                                                        <div class="col-6">
                                                                            <span class="text-dark fs-14  tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time->subject}}">{{$time->subject}}</span>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <span class="text-dark fs-14 tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time->class_code}} ( {{$time->section_code}} )">{{$time->class_code}} ( {{$time->section_code}} )</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-1">
                                                                        <div class="col-6">
                                                                            <p class="mb-0"><span class="fa fa-clock-o" aria-hidden="true" style="color: lightgreen"></span>
                                                                                {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}}</p>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <p class="mb-0"><span class="fa fa-clock-o" aria-hidden="true" style="color: red"></span>
                                                                                {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}</p>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                                </div>
                                            </div>
                                            <a class="btn  leftLst"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                                            <a class="btn  rightLst"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endif--}}

                    @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                        <div class="box">
                            <div class="box-header">
                                <h4 class="box-title">Class Schedule</h4>
                            </div>
                        <div class="box-body">
                            <div class="owl-carousel owl-theme">
                                @if(count($timeTable))
                                    @foreach($timeSets as $sets)
                                        @foreach($timeTable as $time)
                                            @if($sets['break'] == 0)
                                                @if($sets->id == $time['period_id'])
                                                    @php
                                                        $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                                    @endphp
                                                    <div class="item box mb-0 bg-success-light">
                                                        <div class="box-body">
                                                            <div class="row mt-1">
                                                                <div class="col-6">
                                                                    <p class="hover-primary text-success mb-1 fs-14">
                                                                        {{$time['period']}}
                                                                        @foreach($attendance as $att)
                                                                            @if($att->period_id == $time['period_id'])
                                                                                <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                                            @endif
                                                                        @endforeach
                                                                    </p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <p class="hover-primary text-success mb-1 text-nowrap" style="font-size: 0.9vw">
                                                                        {{$time['room']}}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <span class="text-dark tooltip--triangle shortDisplay text-ellipse" data-limit="10" data-bs-toggle="tooltip" title="{{$time['subject']}} ( {{$time['subject_type']}} )" data-tooltip="{{$time['subject']}} ( {{$time['subject_type']}} )" style="font-size: 0.8vw">{{$time['subject']}}</span>
                                                                </div>
                                                                <div class="col-6">
                                                                    <span class="text-dark tooltip--triangle shortDisplay" data-limit="10" data-bs-toggle="tooltip" title="{{$teacher}}" data-tooltip="{{$teacher}}"  style="font-size: 0.8vw">{{$teacher}}</span>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-1">
                                                                <div class="col-6">
                                                                    <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" style="color: lightgreen; font-size: 0.9vw"></span>
                                                                        {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}}</p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" style="color: red; font-size: 0.9vw"></span>
                                                                        {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @break
                                                @endif
                                            @else
                                                <div class="item box mb-0 bg-success-light">
                                                    <div class="box-body">
                                                        <p class="lead" style="color: red">{{$sets['period_name'] }}</p>
                                                        <div class="row mt-1">
                                                            <div class="col-6">
                                                                <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: lightgreen; font-size: 0.9vw"></span>
                                                                    {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}}</p>
                                                            </div>
                                                            <div class="col-6">
                                                                <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: red; font-size: 0.9vw"></span>
                                                                    {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @break
                                            @endif
                                        @endforeach
                                    @endforeach
                                @endif
                                </div>
                            </div>
                        </div>
                    @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                        <div class="box">
                            <div class="box-header">
{{--                                <h4 class="box-title">Class Schedule {{$findManageAttendance->subject_wise}}</h4>--}}
                                <h4 class="box-title">Class Schedule</h4>
                            </div>
                            <div class="box-body">
                                <div class="owl-carousel owl-theme">
                                    @if(count($section))
                                        @foreach($section as $time)
                                            <div class="item box mb-0 bg-success-light">
                                                <div class="box-body">
                                                    @if($findManageAttendance->subject_wise==1)
                                                        <a href="{{route('period-attendance',[$time->id])}}" style="color: #828282">
                                                            @endif
                                                            <div class="row mt-1">
                                                                <div class="col-6">
                                                                    <p class="hover-primary text-success mb-1 text-nowrap" style="font-size: 0.9vw">{{$time->period_name}}</p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <p class="hover-primary text-success mb-1 text-nowrap" style="font-size: 0.9vw">{{$time->room_number}}</p>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-1">
                                                                <div class="col-6">
                                                                    <span class="text-dark tooltip--triangle shortDisplay text-ellipse" data-limit="10" title="{{$time->subject}}" data-bs-toggle="tooltip" data-tooltip="{{$time->subject}}" style="font-size: 0.8vw">{{$time->subject}}</span>
                                                                </div>
                                                                <div class="col-6">
                                                                    <span class="text-dark tooltip--triangle shortDisplay  text-nowrap" data-limit="20" data-tooltip="{{$time->class_code}} ( {{$time->section_code}} )" style="font-size: 0.8vw">{{$time->class_code}} ( {{$time->section_code}} )</span>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-1">
                                                                <div class="col-6">
                                                                    <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: lightgreen; font-size: 0.9vw"></span>
                                                                        {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}}</p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: red; font-size: 0.9vw"></span>
                                                                        {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                @endif


                <div class="row">
                    @can('statistics-student')
                        @if(!in_array('statistics-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-xl-4 col-4">
                                <div class="box box-inverse" style=" background: linear-gradient(to bottom right, #33ccff 0%, #82d282 100%);">
                                    <h6 class="box-header with-border pb-0"  style="font-size:1.4vw;">Students Statistics</h6>
                                    <div class="box-body pt-0">
                                        <h3 class="mt-0 mb-0 text-white text-center" id="total_students"><img src="/new_UI/images/load.gif" style="display: block; margin: 0 auto; width: 30px; ">{{--{{$count_std_male+$count_std_female}}--}}</h3>
                                        {{--                                        <h3 class="mt-0 mb-0 text-white text-center">{{count($student)}}</h3>--}}
                                        <p class="text-white-50 text-center">Total Students</p>
                                        <div class="p-0">
                                            <div class="row">
                                                <div class="col-6 be-1">
                                                    <div class="d-flex align-items-center">
                                                        <img src="../new_UI/images/female.svg" class="img-fluid me-10 w-20" alt="" />
                                                        <div>
                                                            <h5 class="mb-0 text-white" id="count_std_female" style="font-size:1.2vw;">{{--{{$count_std_female}}--}}loading.. F</h5>
                                                            <p class="mb-0" id="student_present_female" style="font-size:1.1vw;">P {{--{{$student_present_female}}--}}loading..</p>
                                                            <p class="mb-0" id="student_present_female_absent" style="font-size:1.1vw;">A {{--{{$student_present_female_absent}}--}}loading..</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="d-flex align-items-center">
                                                        <img src="../new_UI/images/male.svg" class="img-fluid me-10 w-20" alt="" />
                                                        <div>
                                                            <h5 class="mb-0 text-white" id="count_std_male" style="font-size:1.2vw;">{{--{{$count_std_male}}--}}loading.. M</h5>
                                                            <p class="mb-0" id="student_present_male" style="font-size:1.1vw;">P {{--{{$student_present_male}}--}}loading..</p>
                                                            <p class="mb-0" id="student_present_male_absent" style="font-size:1.1vw;">A {{--{{$student_present_male_absent}}--}}loading..</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
                    @can('statistics-teacher')
                        @if(!in_array('statistics-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-xl-4 col-4">
                                <div class="box box-inverse" style="background: linear-gradient(to bottom, #33ccff 0%, #ff99cc 100%);">
                                    <h6 class="box-header with-border pb-0" style="font-size:1.4vw;">Teachers Statistics</h6>
                                    <div class="box-body pt-0">
                                        <h3 class="mt-0 mb-0 text-white text-center" id="total_teachers" >{{--{{$count_tea_male+$count_tea_female}}--}}<img src="/new_UI/images/load.gif" style="display: block; margin: 0 auto; width: 30px; "></h3>
                                        {{--                                        <h3 class="mt-0 mb-0 text-white text-center">{{count($teacher)}}</h3>--}}
                                        <p class="text-white-50 text-center">Total Teachers</p>

                                        <div class="p-0">
                                            <div class="row">
                                                <div class="col-6 be-1">
                                                    <div class="d-flex align-items-center">
                                                        <img src="../new_UI/images/fTeacher.svg" class="img-fluid me-10 w-30" alt="" />
                                                        <div>
                                                            <h5 class="mb-0 text-white" id="count_tea_female" style="font-size:1.2vw;">{{--{{$count_tea_female}}--}}loading.. F</h5>
                                                            <p class="mb-0" id="teacher_present_female" style="font-size:1.1vw;">P {{--{{$teacher_present_female}}--}}loading..</p>
                                                            <p class="mb-0" id="teacher_present_female_absent" style="font-size:1.1vw;">A {{--{{$teacher_present_female_absent}}--}}loading..</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="d-flex align-items-center">
                                                        <img src="../new_UI/images/mTeacher.svg" class="img-fluid me-10 w-20" alt="" />
                                                        <div>
                                                            <h5 class="mb-0 text-white" id="count_tea_male" style="font-size:1.2vw;">{{--{{$count_tea_male}}--}}loading.. M</h5>
                                                            <p class="mb-0" id="teacher_present_male" style="font-size:1.1vw;">P {{--{{$teacher_present_male}}--}}loading..</p>
                                                            <p class="mb-0" id="teacher_present_male_absent" style="font-size:1.1vw;">A {{--{{$teacher_present_male_absent}}--}}loading..</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
                    @can('statistics-staff')
                        @if(!in_array('statistics-student', \Illuminate\Support\Facades\Session::get('block_permissions')))

                            <div class="col-xl-4 col-4">
                                <div class="box box-inverse" style="background-color: rgb(252, 224, 67); background-image: linear-gradient(315deg, rgb(252, 224, 67) 0%, rgb(251, 123, 162) 74%);">
                                    <h6 class="box-header with-border pb-0" style="font-size:1.4vw;">Staff Statistics</h6>
                                    <div class="box-body pt-0">
                                        <h3 class="mt-0 mb-0 text-white text-center" id="total_staffs">{{--{{$count_staff_male+$count_staff_female}}--}}<img src="/new_UI/images/load.gif" style="display: block; margin: 0 auto; width: 30px; "></h3>
                                        <p class="text-white-50 text-center">Total Staff</p>

                                        <div class="p-0">
                                            <div class="row">
                                                <div class="col-6 be-1">
                                                    <div class="d-flex align-items-center">
                                                        <img src="../new_UI/images/fStaff.svg" class="img-fluid me-10 w-20" alt="" />
                                                        <div>
                                                            <h5 class="mb-0 text-white" id="count_staff_female" style="font-size:1.2vw;">{{--{{$count_staff_female}}--}}loading.. F</h5>
                                                            <p class="mb-0" id="staff_present_female" style="font-size:1.1vw;">P {{--{{$staff_present_female}}--}}loading..</p>
                                                            <p class="mb-0" id="staff_present_female_absent" style="font-size:1.1vw;">A {{--{{$staff_present_female_absent}}--}}loading..</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="d-flex align-items-center">
                                                        <img src="../new_UI/images/mStaff.svg" class="img-fluid me-10 w-30" alt="" />
                                                        <div>
                                                            <h5 class="mb-0 text-white" id="count_staff_male" style="font-size:1.2vw;">{{--{{$count_staff_male}}--}}loading.. M</h5>
                                                            <p class="mb-0" id="staff_present_male" style="font-size:1.1vw;">P {{--{{$staff_present_male}}--}}loading..</p>
                                                            <p class="mb-0" id="staff_present_male_absent" style="font-size:1.1vw;">A {{--{{$staff_present_male_absent}}--}}loading..</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
                </div>
                @can('school-calendar-read')
                    @if(!in_array('school-calendar-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="row">
                            @include('dashboard.widgets_items.school_calender')
                        </div>
                    @endif
                @endcan
                @can('daily-bulletin-read')
                    @if(!in_array('daily-bulletin-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="row">
                            <div class="col-xl-12 col-12">
                                <div class="box" style="border-radius: 0px; height: 380px">
                                    <div class="box-header" style="border-radius: 0px; background-color: #e1e9ed">
                                        <div class="row">
                                            <div class="col-4">
                                                <h4 class="box-title">Daily Bulletin</h4>
                                            </div>

                                            <div class="col-8">
                                                {{--<button class="prev-day btn btn-success-light btn-sm"><i class="fa fa-angle-left" aria-hidden='true'></i></button>--}}
                                                {{--<button class='today-date btn btn-outline-secondary'>Today</button>--}}
                                                <input id="my_date_picker" type="text" class="form-control datepicker" style="width: 40%">
                                                {{-- <input class="form my_date_picker" type='text' id='datepicker'  name='datepicker' style="width: 35%">--}}
                                                {{--<button class='next-day btn btn-success-light btn-sm' ><i class='fa fa-angle-right' aria-hidden='true'></i></button>--}}
                                            </div>
                                            {{--<div align="right" class="col-xl-4 col-md-5 col-6">
                                                <div id="paginator1" ></div>
                                            </div>--}}
                                        </div>
                                    </div>
                                    @if($daily_bulletin)
                                    <div class="inner-user-div3" {{--style="height: 600px;overflow: scroll"--}}>
                                        <div class="box-body">

                                            @foreach($daily_bulletin as $sin_bulletin)

                                            <div class="d-flex align-items-center border-bottom">
                                                <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">

                                                    <a href="#" class="text-dark hover-primary mb-1 fs-16">
                                                        @if($sin_bulletin->type=="push"||$sin_bulletin->type=="Custom SMS")
                                                            {!!$sin_bulletin->message!!}
                                                        @elseif($sin_bulletin->type=="Custom Email")
                                                            {{$sin_bulletin->subject}}
                                                        @endif
                                                    </a>
                                                    <span class="text-fade">Posted at {{\Carbon\Carbon::parse($sin_bulletin->created_at)->format('d-m-Y H:i:s')}}</span>
                                                </div>
                                                <div align="right">
                                                    @if($sin_bulletin->type=="push")
                                                        <button class="btn btn-success btn-xs">Push</button>
                                                    @elseif($sin_bulletin->type=="Custom SMS")
                                                        <button class="btn btn-success btn-xs">SMS</button>
                                                    @elseif($sin_bulletin->type=="Custom Email")
                                                        <button class="btn btn-success btn-xs">Email</button>
                                                    @endif
                                                </div>
                                            </div>
                                            @endforeach
                                            {{--<div class="d-flex align-items-center mb-10 border-bottom">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-md rounded30 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">
                                                    <a href="#" class="text-dark hover-danger mb-1 fs-16">Dr. Carla Schleifer</a>
                                                    <span class="text-fade">Posted 2 days ago by Mr. Smith</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-success btn-xs">Drama</button>
                                                    <button class="btn btn-warning btn-xs">Important</button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center mb-10 border-bottom">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-md rounded30 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">
                                                    <a href="#" class="text-dark hover-success mb-1 fs-16">Dr. Hanna Geidt</a>
                                                    <span class="text-fade">Posted 2 days ago by Mr. Smith</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-success btn-xs">Drama</button>
                                                    <button class="btn btn-warning btn-xs">Important</button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center mb-10 border-bottom">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-md rounded30 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">
                                                    <a href="#" class="text-dark hover-info mb-1 fs-16">Dr. Roger George</a>
                                                    <span class="text-fade">Posted 2 days ago by Mr. Smith</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-success btn-xs">Drama</button>
                                                    <button class="btn btn-primary btn-xs">Staff Only</button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center border-bottom">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-md rounded30 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">
                                                    <a href="#" class="text-dark hover-warning mb-1 fs-16">Dr. Natalie doe</a>
                                                    <span class="text-fade">Posted 2 days ago by Mr. Smith</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-success btn-xs">Drama</button>
                                                    <button class="btn btn-primary btn-xs">Staff Only</button>
                                                </div>
                                            </div>--}}
                                        </div>
                                    </div>
                                    @else
                                        <div class="box-body">
                                            <div class="inner-user-div3">
                                                <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"Inbox is Empty"</h4>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan
                @can('live-attendance-read')
                    @if(!in_array('live-attendance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="row">
                            <div class="col-xl-12 col-12">
                                <div class="box" style="border-radius: 0px; height: 325px">
                                    <div class="box-header" style="border-radius: 0px; background-color: #e1e9ed">
                                        <div class="row">
                                            <div class="col-4">
                                                <h4 class="box-title">Live Attendance</h4>
                                            </div>
                                        </div>
                                    </div>
                                    @if($student_attendance)
                                    <div class="inner-user-div3" {{--style="height: 600px;overflow: scroll"--}}>
                                        <div class="box-body">
                                            @foreach($student_attendance as $att)
                                                <div class="d-flex align-items-center border-bottom">
                                                    <div class="me-15">
                                                        <img src="{{$att->photo}}" class="avatar avatar-md rounded30 bg-primary-light" alt="" />
                                                    </div>
                                                    <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">
                                                        <a href="#" class="text-dark hover-primary mb-1 fs-16">{{$att->name}}</a>
                                                        <span class="text-fade">{{$att->class_section}}</span>
                                                    </div>
                                                    <div align="right">
                                                        <button class="btn btn-success btn-xs">In</button>
                                                        <span class="badge badge-pill badge-primary">{{\Carbon\Carbon::parse($att->in_time)->format('d-m-Y, H:i')}}</span>
                                                    </div>

                                                    <div align="right" style="margin-left: 1%">
                                                        @if($att->out_time<>null)
                                                        <span class="badge badge-pill badge-primary">{{\Carbon\Carbon::parse($att->out_time)->format('d-m-Y, H:i')}}</span>
                                                        @else
                                                            <span class="badge badge-pill badge-primary">N/A</span>
                                                        @endif
                                                        <button class="btn btn-success btn-xs">Out</button>
                                                    </div>

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @else
                                        @php
                                        $holiday = \App\models\Settings\Holiday::where(['date' => \Carbon\Carbon::today()->format('Y-m-d')])->first();
                                            @endphp
                                        <div class="box-body">
                                            <div class="inner-user-div3">
                                                <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">@if($holiday) "Today is Holiday" @else "Attendance is not Marked" @endif </h4>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan
                @can('finance-dashboard')
                    @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="row">
                            <div class="col-xl-12 col-12">
                                <div class="box" style="border-radius: 0px; height: 325px">
                                    <div class="box-header" style="border-radius: 0px; background-color: #e1e9ed">
                                        <div class="row">
                                            <div class="col-4">
                                                <h4 class="box-title">Live Finance Data</h4>
                                            </div>
                                        </div>
                                    </div>
                                    @if($finance_invoice_payment)
                                    <div class="inner-user-div3" {{--style="height: 600px;overflow: scroll"--}}>
                                        <div class="box-body">
                                            @foreach($finance_invoice_payment as $payment)
                                                <div class="d-flex align-items-center border-bottom">
                                                    <div class="me-15">
                                                        <img src="{{$payment->photo}}" class="avatar avatar-md rounded30 bg-primary-light" alt="" />
                                                    </div>
                                                    <div class="d-flex flex-column flex-grow-1 fw-500 mb-2">
                                                        <a href="#" class="text-dark hover-primary mb-1 fs-16">{{$payment->name}}</a>
                                                        <span class="text-fade">{{$payment->class_section}}</span>
                                                    </div>
                                                    <div align="right">
                                                        <button class="btn btn-light btn-xs">Rs.{{$payment->paid_amount}}</button>
                                                        <span class="badge badge-pill badge-success">Paid by {{$payment->paid_by}}</span>
                                                        <span class="badge badge-pill badge-success-light">{{$payment->payment_method}}</span>
                                                        <span class="badge badge-pill badge-success-light">{{$payment->payment_date}}</span>
                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                    </div>
                                    @else
                                        <div class="box-body">
                                            <div class="inner-user-div3">
                                                <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"No Payment Received for the Date"</h4>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan
                <div class="row">
                    @can('library-dashboard-read')
                        @if(!in_array('library-dashboard-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-xl-4 col-md-6 col-sm-12">
                                <div class="box">
                                    <h4 class="box-header" style="background-color: #e1e9ed;">Library</h4>
                                  {{--  @if(($library) == 0)
                                        <div class="box-body" >
                                            <div class="inner-user-div3">
                                                <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"Library is not Setup"</h4>
                                            </div>
                                        </div>
                                    @else--}}
                                    <div class="box-body" id="library_books">
                                        <div class="row">
                                            <div class="col-4">
                                                <h5 class="text-fade">Total Books</h5>
                                            </div>
                                            <div class="col-6">
                                                <span id="total_books"><h4>{{--{{($library)}}--}}</h4></span>
                                            </div>
                                        </div>
                                        @if($username->user_type == "super_admin")
                                            <div style="min-height: 180px;">
                                                <div id="library_overview"></div>
                                            </div>
                                        @else
                                            <div style="min-height: 180px;">
                                                <div id="library_overview2"></div>
                                            </div>
                                        @endif
                                    </div>
                                   {{-- @endif--}}
                                </div>
                            </div>
                        @endif
                    @endcan
                    {{-- <div class="col-lg-6 col-sm-12">
                         <div class="card ">
                             <div class="card-body">
                                 <div class="">
                                     <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-book" aria-hidden="true"></i> Library</p>
                                     @if($username->user_type == "super_admin")
                                         <p>Total Books<span style="float: right">{{count($library)}}</span></p>
                                         <p>Available Books<span style="float: right">{{count($libraryAvailable)}}</span></p>
                                         <p style="color: green">Issued Books<span style="float: right">{{count($libraryIssue)}}</span></p>
                                         <p style="color: #ff8f8f">Pending Books<span style="float: right">{{count($libraryPending)}}</span></p>
                                     @else
                                         <p style="color: green">Issued Books<span style="float: right">{{count($libraryIssue)}}</span></p>
                                         <p style="color: #ff8f8f">Pending Books<span style="float: right">{{count($libraryPending)}}</span></p>
                                     @endif
                                 </div>
                             </div>
                         </div>
                     </div>--}}

                    <div class="col-xl-8 col-md-6 col-sm-12">
                        @can('rfid-controller-status')
                            @if(!in_array('rfid-controller-status', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <div class="box" style="height: 325px">
                            <div class="box-header"style="background-color: #e1e9ed; ">Controllers</div>
                            @if($controllers)
                                <div class="box-body" >
                                    <div class="">
                                        <div class="row">
                                            @foreach($controllers as $key=>$con)
                                                <div class="col-6">
                                                    <div class="d-flex align-items-center mb-10">
                                                        <div class="d-flex flex-column flex-grow-1 fw-500">
                                                            <a href="#" class="text-dark hover-primary mb-1 fs-16">
                                                                @if($con->name<>null)
                                                                    {{$con->name}}
                                                                @else
                                                                    Controller {{++$key}}
                                                                @endif
                                                            </a>
                                                            <span class="text-fade">
                                                                    Last Sync :
                                                                    @if($con->sync_at<>"")
                                                                    {{\Carbon\Carbon::parse($con->sync_at)->format('h:i:s')}}
                                                                @else
                                                                    N/A
                                                                @endif
                                                                </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="box-body">
                                    <div {{--class="inner-user-div3"--}}>
                                        <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 25px;  font-weight: normal; margin-top: 20px; text-align: center; text-shadow: 0 1px 1px #fff;">"Online Attendance is not Enabled"</h4>
                                    </div>
                                </div>
                            @endif
                            <div align="right">
                                <a href="{{route('rfid-controller-status')}}">...more</a>
                            </div>
                            <div class="box-footer" style="padding: 10px"></div>
                        </div>
                            @endif
                        @endcan
                    </div>

                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-4">
                <div class="row">
                    @can('online-read')
                        @if(!in_array('online-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-xl-12 col-12">
                                <div class="box">
                                    <div class="box-header" style="background-color: #e1e9ed">
                                        <div class="row">
                                        <div class="col-6">
                                            <h4 >Who's Online</h4>
                                        </div>
                                        <div class="col-6">
                                            <span class="badge badge-pill badge-success" style="margin-top: 7%"><i class="fa fa-laptop" aria-hidden="true"></i>&nbsp;<span id="online_users_web" ></span> {{--{{$online_users_web}}--}}</span>
                                            <span class="badge badge-pill badge-success" style="margin-top: 7%"><i class="fa fa-mobile" aria-hidden="true"></i>&nbsp;<span id="online_users_android" ></span> {{--{{$online_users_android}}--}}</span>
                                        </div>
                                        </div>
                                    </div>
                                    {{--@if($online_users_active)--}}
                                    <div class="box-body">
                                        <div class="inner-user-div3" id="online_users_active">
                                           {{-- @foreach($online_users_active as $usr)
                                                <div class="d-flex align-items-center mb-20">
                                                    <div class="me-15">
                                                        <img src="{{$usr->photo}}" --}}{{--src="{{ $tea['photo_thumbnail'] }}"--}}{{-- class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden" alt="" />
                                                    </div>
                                                    <div class="d-flex flex-column flex-grow-1 fw-500">
                                                        <a href="#" class="text-dark hover-primary mb-1 fs-14">{{$usr->name}}</a>
                                                        <span class="text-fade">{{$usr->type}}</span>
                                                    </div>
                                                    <a class="px-1 pt-5">
                                                        @if($usr->device=="android")
                                                            <i class="fa fa-mobile" aria-hidden="true"></i>
                                                        @elseif($usr->device=="laravel")
                                                            <i class="fa fa-laptop" aria-hidden="true"></i>
                                                        @else
                                                        @endif

                                                        <i class="fa fa-circle" aria-hidden="true" style="color: #039a03"></i></a>
                                                </div>
                                            @endforeach--}}
                                        </div>
                                    </div>
                                    {{--@else
                                        <div class="box-body">
                                            <div class="inner-user-div3">
                                                <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"No one is Online"</h4>
                                            </div>
                                        </div>
                                    @endif--}}
                                </div>
                            </div>
                        @endif
                    @endcan
                        <div class="col-xl-12 col-12">
                            <div class="box">
                                <div class="box-header" style="background-color: #e1e9ed">
                                    <div class="row">
                                        <div class="col-8">
                                            <h4 >Approvals</h4>
                                        </div>
                                        <div class="col-4">
                                            @can("leave-student")
                                                @if(!in_array('leave-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a href="{{route("student-leave-dashboard")}}" class="badge badge-pill badge-success">View All</a>
                                                @endif
                                            @endcan
                                        </div>
                                    </div>


                                </div>

                                @if($approval || $approval_students)
                                    <div class="box-body">
                                        <div class="inner-user-div3">
                                            @can('leave-employee')
                                                @if(!in_array('leave-employee', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    @foreach($approval as $app)
                                                        <div class="d-flex align-items-center mb-10">
                                                            <div class="me-15">
                                                                <img src="{{$app->photo}}" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                                            </div>
                                                            <div class="d-flex flex-column flex-grow-1 fw-500">
                                                                <a href="#" class="text-dark hover-primary mb-1 fs-16">{{$app->name}}</a>
                                                                <span class="text-fade">{{$app->reason}}</span>
                                                                <span class="text-fade">{{\Carbon\Carbon::parse($app->date_from)->format('d-M-Y')}} to {{\Carbon\Carbon::parse($app->date_till)->format('d-M-Y')}}</span>
                                                            </div>

                                                        </div>
                                                        <div align="right" >
                                                            @if($app->status=="pending")
                                                                <button class="btn btn-xs" id="leaveApp{{$app->id}}" onclick="leaveRequest('{{$app->id}}','approved')" style="background-color: #04fa04"><i class="glyphicon glyphicon-ok"></i>Approve</button>
                                                                <button class="btn btn-xs" id="leaveRej{{$app->id}}" onclick="leaveRequest('{{$app->id}}','rejected')" style="background-color: red; color: white"><i class="glyphicon glyphicon-remove"></i>Reject</button>
                                                                <span class="badge badge-pill badge-info" id="leave_status{{$app->id}}">{{$app->status}}</span>

                                                            @elseif($app->status=="approved")
                                                                <span class="badge badge-pill badge-success" id="leave_status{{$app->id}}">{{$app->status}}</span>
                                                            @elseif($app->status=="rejected")
                                                                <span class="badge badge-pill badge-danger" id="leave_status{{$app->id}}">{{$app->status}}</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @endif
                                            @endcan
                                            @can('leave-student')
                                                @if(!in_array('leave-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    @foreach($approval_students as $app)
                                                        <div class="d-flex align-items-center mb-10">
                                                            <div class="me-15">
                                                                <img src="{{$app->photo}}" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                                            </div>
                                                            <div class="d-flex flex-column flex-grow-1 fw-500">
                                                                <a href="#" class="text-dark hover-primary mb-1 fs-16">{{$app->name}} ({{$app->section_code}})</a>
                                                                <span class="text-fade shortDisplay" data-limit="30">{{$app->reason}}</span>
                                                                <span class="text-fade">{{\Carbon\Carbon::parse($app->date_from)->format('d-M-Y')}} to {{\Carbon\Carbon::parse($app->date_till)->format('d-M-Y')}}</span>
                                                            </div>
                                                        </div>
                                                        <div align="right" >
                                                            @if($app->status=="pending")
                                                                <button class="btn btn-xs" id="leaveApp{{$app->id}}" onclick="leaveRequestStudent('{{$app->id}}','approved')" style="background-color: #04fa04"><i class="glyphicon glyphicon-ok"></i>Approve</button>
                                                                <button class="btn btn-xs" id="leaveRej{{$app->id}}" onclick="leaveRequestStudent('{{$app->id}}','rejected')" style="background-color: red; color: white"><i class="glyphicon glyphicon-remove"></i>Reject</button>
                                                                <span class="badge badge-pill badge-info" id="leave_status{{$app->id}}">{{$app->status}}</span>

                                                            @elseif($app->status=="approved")
                                                                <span class="badge badge-pill badge-success" id="leave_status{{$app->id}}">{{$app->status}}</span>
                                                            @elseif($app->status=="rejected")
                                                                <span class="badge badge-pill badge-danger" id="leave_status{{$app->id}}">{{$app->status}}</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @endif
                                            @endcan
                                            {{--<div class="d-flex align-items-center mb-10">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                                    <a href="#" class="text-dark hover-danger mb-1 fs-16">Carla Schleifer</a>
                                                    <span class="text-fade">Staff</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-light btn-xs">Approve for Leave</button>
                                                    <span class="badge badge-pill badge-success">Approved</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center mb-10">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                                    <a href="#" class="text-dark hover-success mb-1 fs-16">Hanna Geidt</a>
                                                    <span class="text-fade">Teacher</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-light btn-xs">Approve for Leave</button>
                                                    <span class="badge badge-pill badge-success">Approved</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center mb-10">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                                    <a href="#" class="text-dark hover-info mb-1 fs-16">Roger George</a>
                                                    <span class="text-fade">Staff</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-light btn-xs">Approve for Leave</button>
                                                    <span class="badge badge-pill badge-success">Approved</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="me-15">
                                                    <img src="" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                                </div>
                                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                                    <a href="#" class="text-dark hover-warning mb-1 fs-16">Natalie doe</a>
                                                    <span class="text-fade">Teacher</span>
                                                </div>
                                                <div align="right">
                                                    <button class="btn btn-light btn-xs">Approve for Leave</button>
                                                    <span class="badge badge-pill badge-success">Approved</span>
                                                </div>
                                            </div>--}}
                                        </div>
                                    </div>
                                @else
                                    <div class="box-body">
                                        <div class="inner-user-div3">
                                            <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"Nothing to Approve"</h4>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                    @can('birthday-read')
                        @if(!in_array('birthday-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-xl-12 col-12">
                                <div class="box">
                                    <div class="box-header"style="background-color: #e1e9ed; font-size: large;">Birthday Card</div>
                                   {{-- @if($all_birthday_users)--}}
                                        <div class="box-body">
                                            <div class="inner-user-div3" id="all_birthday_users">
                                               {{-- @foreach($all_birthday_users as $usr)
                                                    <div class="d-flex align-items-center mb-10">
                                                        <div class="me-15">
                                                            <img src="{{$usr->photo}}" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden" alt="" />
                                                        </div>
                                                        <div class="d-flex flex-column flex-grow-1 fw-500">
                                                            <a href="#" class="text-dark hover-primary mb-1 fs-16">{{$usr->name}}</a>
                                                            <span class="text-fade">{{$usr->type}}</span>
                                                        </div>
                                                        <img src="{{asset("/new_UI/images/birthday.jpg/")}}" class="avatar avatar-lg" alt="" />
                                                    </div>
                                                @endforeach--}}
                                            </div>
                                        </div>
                                    {{--@else
                                        <div class="box-body" style="border-radius: 0px; background-color: antiquewhite">
                                            <div class="inner-user-div3">
                                                <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"It's so special day-get out there and celebrate !"</h4>
                                            </div>
                                        </div>
                                    @endif--}}
                                </div>
                            </div>
                        @endif
                    @endcan
                        @can('weather-read')
                            @if(!in_array('birthday-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div class="col-lg-12 col-12">
                                    @include('dashboard.widgets_items.weather1')
                                </div>
                            @endif
                        @endcan
                        @can('calender-read')
                            @if(!in_array('calender-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div class="col-xl-12 col-12">
                                    <div class="box">
                                        <div class="box">
                                            <div id="container" class="calendar-container"></div>
                                            {{--<div class="box-body">
                                                <div class="box no-shadow mb-0">
                                                    <div class="box-body">
                                                      --}}{{--  {!! $calendar->calendar() !!}
                                                        {!! $calendar->script() !!}--}}{{--
                                                        <div id="calendar" class="dask evt-cal max-h-300"></div>
                                                    </div>
                                                </div>
                                            </div>--}}
                                        </div>

                                    </div>
                                    {{--@if($username->user_type == "super_admin")
                                        <div class="box">
                                            <div class="box-body analytics-info">
                                                <h4 class="box-title">Library</h4>
                                                <div id="basic-pie1" style="height:190px;"></div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="box">
                                            <div class="box-body analytics-info">
                                                <h4 class="box-title">Library</h4>
                                                <div id="basic-pie2" style="height:120px;"></div>
                                            </div>
                                        </div>
                                    @endif--}}
                                </div>
                            @endif
                        @endcan
                    @can('finance-read')
                        @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-xl-12 col-12">
                                <div class="box">
                                    <div class="box-header" style="background-color: #e1e9ed">
                                        <h4 class="box-title">Finance
                                            @if(Session::has('acc_session'))
                                                {{\App\models\AcademicProcess\AcademicSession::findOrFail(Session::get('acc_session'))->session_name}}
                                            @endif
                                        </h4>
                                    </div>
                                    <div class="box-body" id="show">
                                        <p class="mb-0 text-muted">Amount to be received</p>
                                        <h3 class="text-success mt-0"><span class="fa fa-inr" id="grandInvoiceAmount">loading</span></h3>
                                        <div class="d-md-flex align-items-center">
                                            <div id="finance_overview" class="min-h-150"></div>
                                            <div class="d-md-block d-flex">
                                                <div class="d-flex align-items-center me-md-0 me-5">
                                                    <div class="me-10 bg-success w-20 h-20 rounded"></div>
                                                    <div>
                                                        <p class="text-fade mb-0">Received till date</p>
                                                        <h4 class="fw-400 my-0"><span class="fa fa-inr" id="grandInvoiceAmountReceived">loading</span></h4>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center my-20 me-md-0 me-5">
                                                    <div class="me-10 bg-warning w-20 h-20 rounded"></div>
                                                    <div>
                                                        <p class="text-fade mb-0">Unpaid</p>
                                                        <h4 class="fw-400 my-0"><span class="fa fa-inr" id="grandInvoiceAmountUnpaid">loading</span></h4>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center me-md-0 me-5">
                                                    <div class="me-10 bg-danger w-20 h-20 rounded"></div>
                                                    <div>
                                                        <p class="text-fade mb-0">Overdue</p>
                                                        <h4 class="fw-400 my-0">0</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box-body" id="hide">
                                        <div class="inner-user-div3">
                                            <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"Finance is not Setup"</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
                    {{-- @can('finance-read')
                         @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                             <div class="col-xl-4 col-md-6 col-sm-12">
                                 <div class="box">
                                     <div class="box-header">
                                         <h4 class="box-title">Finance</h4>
                                     </div>
                                     <div class="box-body">
                                         <p class="mb-0 text-muted">Total</p>
                                         <h3 class="text-success mt-0"><span class="fa fa-inr" id="grandInvoiceAmount">loading</span></h3>
                                         <div class="d-md-flex align-items-center">
                                             <div id="finance_overview" class="min-h-150"></div>
                                             <div class="d-md-block d-flex">
                                                 <div class="d-flex align-items-center me-md-0 me-5">
                                                     <div class="me-10 bg-success w-20 h-20 rounded"></div>
                                                     <div>
                                                         <p class="text-fade mb-0">Paid</p>
                                                         <h4 class="fw-400 my-0"><span class="fa fa-inr" id="grandInvoiceAmountReceived">loading</span></h4>
                                                     </div>
                                                 </div>
                                                 <div class="d-flex align-items-center my-20 me-md-0 me-5">
                                                     <div class="me-10 bg-warning w-20 h-20 rounded"></div>
                                                     <div>
                                                         <p class="text-fade mb-0">Unpaid</p>
                                                         <h4 class="fw-400 my-0"><span class="fa fa-inr" id="grandInvoiceAmountUnpaid">loading</span></h4>
                                                     </div>
                                                 </div>
                                                 <div class="d-flex align-items-center me-md-0 me-5">
                                                     <div class="me-10 bg-danger w-20 h-20 rounded"></div>
                                                     <div>
                                                         <p class="text-fade mb-0">Overdue</p>
                                                         <h4 class="fw-400 my-0">NA</h4>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         @endif
                     @endcan--}}

                    {{--@can('finance-read')
                        @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))

                            <div class="col-lg-6 col-sm-12">
                                <div class="card ">
                                    <div class="card-body">
                                        <div class="">
                                            <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i> Finance</p>
                                            <p>Total<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i><span id="grandInvoiceAmount">loading</span></span></p>
                                            <p style="color: green">Paid<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmountReceived">loading</span></span></p>
                                            <p style="color: #ff8f8f">Unpaid<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmountUnpaid">loading</span></span></p>
                                            <p style="color: red">Overdue<span style="float: right"><i class="fa fa-inr" aria-hidden="true"></i> NA</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
                    <div class="col-lg-6 col-sm-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="">
                                    <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-book" aria-hidden="true"></i> Library</p>
                                    @if($username->user_type == "super_admin")
                                        <p>Total Books<span style="float: right">{{count($library)}}</span></p>
                                        <p>Available Books<span style="float: right">{{count($libraryAvailable)}}</span></p>
                                        <p style="color: green">Issued Books<span style="float: right">{{count($libraryIssue)}}</span></p>
                                        <p style="color: #ff8f8f">Pending Books<span style="float: right">{{count($libraryPending)}}</span></p>
                                    @else
                                        <p style="color: green">Issued Books<span style="float: right">{{count($libraryIssue)}}</span></p>
                                        <p style="color: #ff8f8f">Pending Books<span style="float: right">{{count($libraryPending)}}</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>--}}

                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-xl-4 col-12">

            </div>

            {{--@can('finance-read')
                @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="col-xl-12 col-12">
                        <div class="box">
                            <div class="box-body analytics-info">
                                <h4 class="box-title">Finance</h4>
                                <div id="basic-doughnut" style="height:190px;"></div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan--}}

        </div>
    </div>


    <script src="{{URL::asset('new_UI/dashboard_elements/js/widget-blog.js')}}"></script>

@endsection

@section('custom-script')
    <script src="{{URL::asset('new_UI/weather.js')}}"></script>
    {{--<script src="https://rhythm-admin-template.multipurposethemes.com/assets/icons/feather-icons/feather.min.js"></script>

    <script src="https://rhythm-admin-template.multipurposethemes.com/assets/vendor_components/apexcharts-bundle/dist/apexcharts.js"></script>--}}

    {{--<script src="https://rhythm-admin-template.multipurposethemes.com/assets/vendor_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>--}}
   {{-- <script src="{{URL::asset('new_UI/js/echarts-en.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/js/echart-pie-doghnut.js')}}"></script>--}}
    <script src="{{URL::asset('new_UI/js/jquery.simple-calendar.js')}}"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>

        function leaveRequest(id,type){
            console.log(id,type);

            axios({
                method  : 'patch',
                url     : "{{route('update-status')}}",
                data  : {
                    leaveRequestId  :   id,
                    leaveRequestStatus:   type,
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData = response.data;
                    if (myData.status=="success"){
                        $('#leaveApp'+id).remove();
                        $('#leaveRej'+id).remove();
                        $('#leave_status'+id).text(type);
                    }
                    alert(myData.message);
                });
        }

        function leaveRequestStudent(id,type){
            console.log(id,type);

            axios({
                method  : 'patch',
                url     : "{{route('update-status-student')}}",
                data  : {
                    leaveRequestId  :   id,
                    leaveRequestStatus:   type,
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData = response.data;
                    if (myData.status=="success"){
                        $('#leaveApp'+id).remove();
                        $('#leaveRej'+id).remove();
                        $('#leave_status'+id).text(type);
                    }
                    alert(myData.message);
                });
        }

        var $calendar;
        $(document).ready(function () {
            let container = $("#container").simpleCalendar({
                fixedStartDay: 0, // begin weeks by0 sunday
                disableEmptyDetails: true,
                events: [
                    // generate new event after tomorrow for one hour
                    @foreach($events_all as $event)
                        {
                            startDate: "{{$event->start_date}}",
                            endDate: "{{$event->end_date}}",
                            summary: '{{$event->title}}'
                        },
                    @endforeach
                    /*{
                        startDate: "2023-01-12",
                        endDate: "2023-01-15",
                        summary: 'Visit of the Eiffel Towerr'
                    },
                    // generate new event for yesterday at noon
                    {
                        startDate: new Date(new Date().setHours(new Date().getHours() - new Date().getHours() - 12, 0)).toISOString(),
                        endDate: new Date(new Date().setHours(new Date().getHours() - new Date().getHours() - 11)).getTime(),
                        summary: 'Restaurant'
                    },
                    // generate new event for the last two days
                    {
                        startDate: new Date(new Date().setHours(new Date().getHours() - 48)).toISOString(),
                        endDate: new Date(new Date().setHours(new Date().getHours() - 24)).getTime(),
                        summary: 'Visit of the Louvre'
                    }*/
                ],

            });
            $calendar = container.data('plugin_simpleCalendar')
        });
    </script>
    <script>
        $(document).ready(function(){
            $('.datepicker').val(moment().format('dddd, MMMM DD, YYYY'));
            $("#my_date_picker").datepicker({
                showOn: "button",

                // Button image stored on local device
                buttonImage: "./new_UI/images/calendar.png",
                buttonImageOnly: true,
                changeYear: true,
                dateFormat: "DD, MM dd, yy",
            });
            /*$('#datepicker').datepicker();
            $('.next-day').on('click', function () {
                var date = $('#datepicker').datepicker('getDate').format('dddd, MMMM DD, YYYY');
                date.setDate(date.getDate() +1)
                $('#datepicker').datepicker('setDate', date);
            });
            $('.prev-day').on('click', function () {
                var date = $('#datepicker').datepicker('getDate');
                date.setDate(date.getDate() -1)
                $('#datepicker').datepicker('setDate', date);
            });*/
           /* $('.today-date').on('click', function () {
                var date = moment().format('MM/DD/YYYY');
                $('#datepicker').datepicker('setDate', date);
            });*/
        });

        $(document).ready(function () {
            $('.owl-carousel').owlCarousel({
                loop:false,
            })

            @can('finance-read')
            @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "retrieve-fees-summary",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    if(myData.grandInvoiceAmount == 0){
                        $('#show').hide();
                        $('#hide').show();
                    }
                    else {
                        $('#show').show();
                        $('#hide').hide();

                        $('#grandInvoiceAmount').text(myData.grandInvoiceAmount);
                        $('#grandInvoiceAmountReceived').text(myData.grandInvoiceAmountReceived);
                        $('#grandInvoiceAmountUnpaid').text(myData.grandInvoiceAmountUnpaid);

                        /*var basicdoughnutChart = echarts.init(document.getElementById('basic-doughnut'));

                        var option = {
                            // Add legend
                            legend: {
                                orient: 'vertical',
                                x: 'left',
                                data: [ 'Paid', 'Unpaid', 'Overdue']
                            },

                            // Add custom colors
                            color: ['#689f38', '#389f99', '#ee1044'],

                            // Display toolbox
                            toolbox: {
                                show: true,
                                orient: 'vertical',
                                feature: {
                                    mark: {
                                        show: true,
                                        title: {
                                            mark: 'Markline switch',
                                            markUndo: 'Undo markline',
                                            markClear: 'Clear markline'
                                        }
                                    },
                                    magicType: {
                                        show: true,
                                        title: {
                                            pie: 'Switch to pies',
                                            funnel: 'Switch to funnel',
                                        },
                                        type: ['pie', 'funnel'],
                                        option: {
                                            funnel: {
                                                x: '25%',
                                                y: '20%',
                                                width: '50%',
                                                height: '70%',
                                                funnelAlign: 'left',
                                                max: 1548
                                            }
                                        }
                                    },
                                }
                            },

                            // Enable drag recalculate
                            calculable: true,

                            // Add series
                            series: [
                                {
                                    name: 'Marketing',
                                    type: 'pie',
                                    radius: ['40%', '65%'],
                                    center: ['65%', '50%'],
                                    itemStyle: {
                                        normal: {
                                            label: {
                                                show: true
                                            },
                                            labelLine: {
                                                show: true
                                            }
                                        },
                                        emphasis: {
                                            label: {
                                                show: true,
                                                formatter: '{b}' + '\n\n' + '{c} ({d}%)',
                                                position: 'center',
                                                textStyle: {
                                                    fontSize: '12',
                                                    fontWeight: '500'
                                                }
                                            }
                                        }
                                    },

                                    data: [
                                        {value: myData.grandInvoiceAmountReceived, name: 'Paid'},
                                        {value: myData.grandInvoiceAmountUnpaid, name: 'Unpaid'},
                                        {value: 0, name: 'Overdue'}
                                    ]
                                }
                            ]
                        };

                        basicdoughnutChart.setOption(option);*/
                        var options = {
                            series: [Math.round(myData.grandInvoiceAmountReceived / myData.grandInvoiceAmount * 100, 2), Math.round(myData.grandInvoiceAmountUnpaid / myData.grandInvoiceAmount * 100, 2), 0],
                            chart: {
                                height: 250,
                                type: 'radialBar',
                            },
                            stroke: {
                                lineCap: "round",
                            },
                            plotOptions: {
                                radialBar: {
                                    dataLabels: {
                                        name: {
                                            fontSize: '22px',
                                        },
                                        value: {
                                            fontSize: '16px',
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total',
                                            formatter: function (w) {
                                                // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                                                return myData.grandInvoiceAmount
                                            }
                                        }
                                    }
                                }
                            },
                            colors: ['#3246D3', '#ffa800', '#ee3158'],
                            labels: ['Paid', 'Unpaidff', 'Overdue'],
                        };

                        var chart = new ApexCharts(document.querySelector("#finance_overview"), options);
                        chart.render();

                    }
                })
                .catch(function (error) {

                });
                @endif
                @endcan

            var itemsMainDiv = ('.MultiCarousel');
            var itemsDiv = ('.MultiCarousel-inner');
            var itemWidth = "";

            $('.leftLst, .rightLst').click(function () {
                var condition = $(this).hasClass("leftLst");
                if (condition)
                    click(0, this);
                else
                    click(1, this)
            });

            ResCarouselSize();

            $(window).resize(function () {
                ResCarouselSize();
            });

            //this function define the size of the items
            function ResCarouselSize() {
                var incno = 0;
                var dataItems = ("data-items");
                var itemClass = ('.item');
                var id = 0;
                var btnParentSb = '';
                var itemsSplit = '';
                var sampwidth = $(itemsMainDiv).width();
                var bodyWidth = $('body').width();
                $(itemsDiv).each(function () {
                    id = id + 1;
                    var itemNumbers = $(this).find(itemClass).length;
                    btnParentSb = $(this).parent().attr(dataItems);
                    itemsSplit = btnParentSb.split(',');
                    $(this).parent().attr("id", "MultiCarousel" + id);


                    if (bodyWidth >= 1200) {
                        incno = itemsSplit[3];
                        itemWidth = sampwidth / incno;
                    }
                    else if (bodyWidth >= 992) {
                        incno = itemsSplit[2];
                        itemWidth = sampwidth / incno;
                    }
                    else if (bodyWidth >= 768) {
                        incno = itemsSplit[1];
                        itemWidth = sampwidth / incno;
                    }
                    else {
                        incno = itemsSplit[0];
                        itemWidth = sampwidth / incno;
                    }
                    $(this).css({ 'transform': 'translateX(0px)', 'width': itemWidth * itemNumbers });
                    $(this).find(itemClass).each(function () {
                        $(this).outerWidth(itemWidth);
                    });

                    $(".leftLst").addClass("over");
                    $(".rightLst").removeClass("over");

                });
            }

            //this function used to move the items
            function ResCarousel(e, el, s) {
                var leftBtn = ('.leftLst');
                var rightBtn = ('.rightLst');
                var translateXval = '';
                var divStyle = $(el + ' ' + itemsDiv).css('transform');
                var values = divStyle.match(/-?[\d\.]+/g);
                var xds = Math.abs(values[4]);
                if (e == 0) {
                    translateXval = parseInt(xds) - parseInt(itemWidth * s);
                    $(el + ' ' + rightBtn).removeClass("over");

                    if (translateXval <= itemWidth / 2) {
                        translateXval = 0;
                        $(el + ' ' + leftBtn).addClass("over");
                    }
                }
                else if (e == 1) {
                    var itemsCondition = $(el).find(itemsDiv).width() - $(el).width();
                    translateXval = parseInt(xds) + parseInt(itemWidth * s);
                    $(el + ' ' + leftBtn).removeClass("over");

                    if (translateXval >= itemsCondition - itemWidth / 2) {
                        translateXval = itemsCondition;
                        $(el + ' ' + rightBtn).addClass("over");
                    }
                }
                $(el + ' ' + itemsDiv).css('transform', 'translateX(' + -translateXval + 'px)');
            }

            //It is used to get some elements from btn
            function click(ell, ee) {
                var Parent = "#" + $(ee).parent().attr("id");
                var slide = $(Parent).attr("data-slide");
                ResCarousel(ell, Parent, slide);
            }

            @can('statistics-student')
            @if(!in_array('statistics-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "statistics-student",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#total_students').text(myData.total_students);
                    $('#count_std_female').text(myData.count_std_female);
                    $('#count_std_male').text(myData.count_std_male);
                    $('#student_present_male').text(myData.student_present_male);
                    $('#student_present_female').text(myData.student_present_female);
                    $('#student_present_male_absent').text(myData.student_present_male_absent);
                    $('#student_present_female_absent').text(myData.student_present_female_absent);

                })
                .catch(function (error) {

                });
            @endif
            @endcan

            @can('statistics-teacher')
            @if(!in_array('statistics-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "statistics-teacher",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#total_teachers').text(myData.total_teachers);
                    $('#count_tea_female').text(myData.count_tea_female);
                    $('#count_tea_male').text(myData.count_tea_male);
                    $('#teacher_present_male').text(myData.teacher_present_male);
                    $('#teacher_present_female').text(myData.teacher_present_female);
                    $('#teacher_present_male_absent').text(myData.teacher_present_male_absent);
                    $('#teacher_present_female_absent').text(myData.teacher_present_female_absent);

                })
                .catch(function (error) {

                });
            @endif
            @endcan

            @can('statistics-staff')
            @if(!in_array('statistics-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "statistics-staff",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#total_staffs').text(myData.total_staffs);
                    $('#count_staff_female').text(myData.count_staff_female);
                    $('#count_staff_male').text(myData.count_staff_male);
                    $('#staff_present_male').text(myData.staff_present_male);
                    $('#staff_present_female').text(myData.staff_present_female);
                    $('#staff_present_male_absent').text(myData.staff_present_male_absent);
                    $('#staff_present_female_absent').text(myData.staff_present_female_absent);

                })
                .catch(function (error) {

                });
            @endif
            @endcan

            @can('online-read')
            @if(!in_array('online-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "online_users",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#online_users_android').text(myData.online_users_android);
                    $('#online_users_web').text(myData.online_users_web);

                    if(myData.online_users_android == 0 && myData.online_users_web == 0){
                        console.log("dddd")
                        $('#online_users_active').append(
                            '<div class="box-body">' +
                            '<div class="inner-user-div3">' +
                            '<h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"No one is Online"</h4>' +
                            '</div>' +
                            '</div>'
                        );
                   }
                    else {
                        console.log("aaaaa")
                        $('#online_users_active').empty();
                        $.each(myData.online_users_active, function (index, value) {
                            var device = "";
                            if(value.device == "android"){
                                device = '<i class= "fa fa-mobile" aria-hidden = "true"> </i>';
                            }
                            else if(value.device == "laravel"){
                                device = '<i class= "fa fa-laptop" aria-hidden = "true" > </i>';
                            }
                            console.log(device)
                            $('#online_users_active').append(
                                '<div class="d-flex align-items-center mb-20">' +
                                '<div class="me-15">' +
                                '<img src="' + value.photo + '" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden" alt="" />' +
                                '</div>' +
                                '<div class="d-flex flex-column flex-grow-1 fw-500">' +
                                '<a href="#" class="text-dark hover-primary mb-1 fs-14">' + value.name + '</a>' +
                                '<span class="text-fade">' + value.type + '</span>' +
                                '</div>' +
                                ' <a class="px-1 pt-5">'+
                                '<span>' + device + '&nbsp;</span>' +
                                '<i class="fa fa-circle" aria-hidden="true" style="color: #039a03;"></i>' +
                                '</a>' +
                                '</div>'
                            );

                        })

                    }
                })
                .catch(function (error) {

                });
            @endif
            @endcan

            @can('birthday-read')
            @if(!in_array('birthday-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "retrieve-birthday-summary",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;

                    if(myData.count == 0){
                        $('#all_birthday_users').append(
                            '<div class="box-body"  style="border-radius: 0px; background-color: antiquewhite">' +
                            '<div class="inner-user-div3">' +
                            '<h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">" Its so special day-get out there and celebrate !"</h4>' +
                            '</div>' +
                            '</div>'
                        );
                    }
                    else{
                        $('#all_birthday_users').empty();
                        $.each(myData.all_birthday_users,function (index,value) {

                            $('#all_birthday_users').append(
                                '<div class="d-flex align-items-center mb-10">'+
                                '<div class="me-15">'+
                                '<img src="'+value.photo+'" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden" alt="" />'+
                                '</div>'+
                                '<div class="d-flex flex-column flex-grow-1 fw-500">'+
                                '<a href="#" class="text-dark hover-primary mb-1 fs-16">'+value.name+'</a>'+
                                '<span class="text-fade">'+value.type+'</span>'+
                                '</div>'+
                                '<img src="{{asset("/new_UI/images/birthday.jpg/")}}" class="avatar avatar-lg" alt="" />'+
                                '</div>'
                            );

                        })
                    }

                })
                .catch(function (error) {

                });
            @endif
            @endcan

            @can('library-dashboard-read')
            @if(!in_array('library-dashboard-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "retrieve-library-summary",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData = response.data;
                    $('#total_books').text(myData.library);
                        @if($username->user_type == "super_admin")

                        var options = {
                                series: [(myData.libraryAvailable), (myData.libraryIssue), (myData.libraryPending)],
                                /*series: [1, 2, 3],*/
                                labels: ['Available Books', 'Pending Books', 'Issued Books'],
                                chart: {
                                    height: 200,
                                    type: 'donut',
                                },
                                dataLabels: {
                                    enabled: false
                                },
                                responsive: [{
                                    breakpoint: 480,
                                    options: {
                                        chart: {
                                            width: 200
                                        },
                                        legend: {
                                            show: false
                                        }
                                    }
                                }],
                                colors: ['#04a08b', '#6993ff', '#ff9920'],
                                legend: {
                                    position: 'bottom',
                                    horizontalAlign: 'center',
                                }
                            };

                        var chart = new ApexCharts(document.querySelector("#library_overview"), options);
                        chart.render();

                            @else
                        var options = {
                                series: [(myData.libraryIssue), (myDatalibraryPending)],
                                labels: ['Pending Books', 'Issued Books'],
                                chart: {
                                    height:200,
                                    type: 'donut',
                                },
                                dataLabels: {
                                    enabled: false
                                },
                                responsive: [{
                                    breakpoint: 480,
                                    options: {
                                        chart: {
                                            width: 200
                                        },
                                        legend: {
                                            show: false
                                        }
                                    }
                                }],
                                colors:['#6993ff', '#ff9920'],
                                legend: {
                                    position: 'bottom',
                                    horizontalAlign: 'center',
                                }
                            };

                        var chart = new ApexCharts(document.querySelector("#library_overview2"), options);
                        chart.render();
                        @endif
                })
                .catch(function (error) {

                });
            @endif
            @endcan

        });


        // execute function clock()
        // clock();
        //
        // // execute function clock() every 1 second
        // // 1000 milliseconds = 1 second
        // setInterval( clock, 1000 );
        //
        // function clock() {
        //
        //     // a crete date object
        //     var d = new Date();
        //
        //     // get year
        //     var year = d.getFullYear().toString().padStart(2, '0');
        //
        //     // get month - from 0 to 11
        //     var month = ( d.getMonth() + 1 ).toString().padStart(2, '0');
        //
        //     // get day of the month - from 1 to 31
        //     var day = d.getDate().toString().padStart(2, '0');
        //
        //     // get day of the week - from 0 to 6
        //     // get name of the weekday, 0 = Sunday, 1 = Monday, 2 = Tuesday, ...
        //     switch ( d.getDay() ) {
        //         case 1:
        //             var weekDay = 'MON'; break;
        //         case 2:
        //             var weekDay = 'TUE'; break;
        //         case 3:
        //             var weekDay = 'WED'; break;
        //         case 4:
        //             var weekDay = 'THU'; break;
        //         case 5:
        //             var weekDay = 'FRI'; break;
        //         case 6:
        //             var weekDay = 'SAT'; break;
        //         case 0:
        //             var weekDay = 'SUN'; break;
        //     }
        //
        //     // add leading zero
        //     var hr = d.getHours().toString().padStart(2, '0');
        //
        //     var ampm = hr >= 12 ? 'pm' : 'am';
        //     hr = hr % 12;
        //     hr = hr ? hr : 12; // the hour '0' should be '12'
        //
        //     var min = d.getMinutes().toString().padStart(2, '0');
        //     var sec = d.getSeconds().toString().padStart(2, '0');
        //
        //     // set content of date
        //     //document.querySelector('.date').innerHTML = year + '-' + month + '-' + day + ' ' + weekDay;
        //     document.querySelector('.date').innerHTML =  weekDay + ' ' + day + '-' + month + '-' +year ;
        //
        //     // set content of hour
        //     document.querySelector('.hr').innerHTML = hr;
        //
        //     // set content of minute
        //     document.querySelector('.min').innerHTML = min;
        //
        //     // set content of second
        //     document.querySelector('.sec').innerHTML = ampm;
        //
        //     //document.querySelector('.ampm').innerHTML = ampm;
        // }



    </script>
@endsection
