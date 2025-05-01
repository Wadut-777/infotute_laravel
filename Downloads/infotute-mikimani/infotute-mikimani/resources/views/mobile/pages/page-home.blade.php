@extends('mobile.mobile-layouts.master')
@section('mobile-custom-css')
    <style>


        /*.card-body {*/
        /*    min-height: 100px;*/
        /*}*/

        .my_icons{
            width: 40px;
            height: 40px;
            margin-top: 15%;
        }

        .card-body1{
            height: 150px;
        }

        .myText{
            margin-top: 7%;
        }

        .present
        {
            float: right;
            padding: 5px;
            border-radius: 5px;
            font-size: 11px;
            color: white;
        }

    </style>

@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper">

        @php $type     =   Auth::user()->user_type;    @endphp
        @php $type_id  =   Auth::user()->user_id;    @endphp


        {{--USER NAME--}}
        <div class="container">
            @if(\Illuminate\Support\Facades\Session::has('student'))
                @include('mobile.mobile-layouts.student_select')
            @endif


            <p style=" padding-top: 13px; font-size: 16px; font-weight: bold; color: #1f0757">Welcome,
                @if(($type==="student")||($type==="staff")||($type==="teacher"))
                    @php $myDetails    =   \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                    {{$myDetails['first_name']}} {{$myDetails['last_name']}}
                @elseif($type==="parent")
                    @php $myDetails    =   \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                    {{$myDetails}}
                @elseif($type==="admin")
                    Admin
                @elseif($type==="super_admin")
                    Super Admin
                @endif
            </p>

        </div>

        {{--TIMETABLE--}}
        {{--        @if($type !=="parent")--}}
        <div class="container">
            <div class="card">
                <div class="card-body p-0">
                    <div class="testimonial-slide2 owl-carousel testimonial-style2">
                        @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                            @if(count($timeTable))
                                @foreach($timeSets as $sets)
                                    @foreach($timeTable as $time)
                                        @if($sets['break'] == 0)
                                            @if($sets->id == $time['period_id'])
                                                @php
                                                    $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                                @endphp
                                                <div class="single-testimonial-slide">
                                                    <h3> {{$time['period']}}
                                                        <span>
                                                                @foreach($attendance as $att)
                                                                @if($att->period_id == $time['period_id'])
                                                                    <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                                @endif
                                                            @endforeach
                                                            </span>
                                                    </h3>
                                                    <div class="text-content" style="text-align: left">
                                                        <p class="mb-0">
                                                            {{$time['subject']}}
                                                            @if($time['subject_type'] == 'Elective')
                                                                (E)
                                                            @elseif($time['subject_type'] == 'Core')
                                                                (C)
                                                            @endif
                                                            {{$time['room']}}<br>
                                                            {{$teacher}}<br>
                                                            <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                            {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <div class="single-testimonial-slide">
                                                <h3 style="color: red"> {{$sets['period_name']}}</h3>
                                                <div class="text-content" style="text-align: left">
                                                    <p class="mb-0"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}</p>
                                                </div>
                                            </div>
                                            @break
                                        @endif
                                    @endforeach
                                @endforeach
                            @endif
                        @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                            @if(count($section))
                                @foreach($section as $time)
                                    <a  href="{{route('attendance-list',[$time->id])}}">
                                        <div class="single-testimonial-slide">
                                            <h3>{{$time->period_name}}</h3>
                                            <div class="text-content" style="text-align: left">
                                                <p class="mb-0">{{$time->subject}} {{$time->room_number}}<br>{{$time->class_code}} ( {{$time->section_code}} )<br><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}} - {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}</p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>


        {{--EVENTS--}}
        @if(count($allEvents))
            <div class="container" style="padding-top: 10px;height: 150px;">
                <div class="card" style="">
                    <div class="card-body p-0">
                        <ul class="list-group" style="overflow: scroll">
                            @foreach($allEvents as $event)
                                @if(\Carbon\Carbon::now()->between(\Carbon\Carbon::parse($event->start_date),\Carbon\Carbon::parse($event->end_date)))
                                    <li class="list-group-item">
                                        <a href="#">
                                            {{$event->title}}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif


        {{--ATTENDANCE--}}
        <div class="container py-3">
            <div class="card bg-primary shadow-sm page-card wow fadeInUp" data-wow-duration="1s">
                <div class="card-body">
                    <h2 class="text-white">My monthly attendance</h2>
                    <p class="text-white mb-4">Todo calendar work </p>
                    <a class="btn btn-light" href="{{route('check-attendance')}}">View</a>
                </div>
            </div>
        </div>

        {{--COUNT CARDS--}}
        <div class="affan-features-wrap py-3">
            <div class="container">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <div class="card-body"><span style="color: orangered; font-size: 25px">{{count($libraryIssue)}}</span>
                                <h6 class="mb-0">Books <br> Isssued</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <div class="card-body"><span style="color: limegreen; font-size: 25px">{{count($libraryPending)}}</span>
                                <h6 class="mb-0">Books<br> Pending</h6>
                            </div>
                        </div>
                    </div>
<!--                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <div class="card-body"> <i class="fa fa-inr" style="font-size: 20px" aria-hidden="true"></i> <span style="color: mediumpurple; font-size: 25px">2500</span>
                                <h6 class="mb-0">Bus Fee Pending</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <div class="card-body"> <i class="fa fa-inr" style="font-size: 20px"  aria-hidden="true"></i> <span style="color: #0b5ed7; font-size: 25px">5</span>
                                <h6 class="mb-0">Montly Fees Due </h6>
                            </div>
                        </div>
                    </div>-->
                </div>
            </div>
        </div>


        <div class="container py-3">
            <div class="card bg-warning mb-3 shadow-sm element-card wow fadeInUp" data-wow-duration="1s">
                <div class="card-body">
                    <h2 class="text-white">Take a Tour to LMS</h2>
                    <p class="text-white mb-4">Checkout for Assignments, Quiz, Discussions and much more!!</p><a class="btn btn-light" href="{{route('get-lms-dash')}}">View </a>
                </div>
            </div>
        </div>

        <div class="affan-features-wrap py-2">
            <div class="container">
                <div class="row g-3">
                    {{--Flip class--}}


<!--                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="">
                                <div class="card-body1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person my_icons" viewBox="0 0 16 16">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                    </svg>

                                    <h6 class="mb-0 myText">Students</h6>
                                </div>
                            </a>
                        </div>
                    </div>-->


                    {{--  discussions  --}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('mob-notification')}}">
{{--                            <a href="{{route('lms-discuss')}}">--}}
                                <div class="card-body1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-envelope my_icons" viewBox="0 0 16 16">
                                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383l-4.758 2.855L15 11.114v-5.73zm-.034 6.878L9.271 8.82 8 9.583 6.728 8.82l-5.694 3.44A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.739zM1 11.114l4.758-2.876L1 5.383v5.73z"/>
                                    </svg>
                                    <h6 class="mb-0 myText">Email</h6>
                                </div>
                            </a>
                        </div>
                    </div>


                    {{-- Homework --}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('mob-notification-sms')}}">
                                <div class="card-body1">
                                    <svg xmlns="http://www.w3.org/2000/svg"  fill="currentColor" class="bi bi-chat-dots my_icons" viewBox="0 0 16 16">
                                        <path d="M5 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                                        <path d="M2.165 15.803l.02-.004c1.83-.363 2.948-.842 3.468-1.105A9.06 9.06 0 0 0 8 15c4.418 0 8-3.134 8-7s-3.582-7-8-7-8 3.134-8 7c0 1.76.743 3.37 1.97 4.6a10.437 10.437 0 0 1-.524 2.318l-.003.011a10.722 10.722 0 0 1-.244.637c-.079.186.074.394.273.362a21.673 21.673 0 0 0 .693-.125zm.8-3.108a1 1 0 0 0-.287-.801C1.618 10.83 1 9.468 1 8c0-3.192 3.004-6 7-6s7 2.808 7 6c0 3.193-3.004 6-7 6a8.06 8.06 0 0 1-2.088-.272 1 1 0 0 0-.711.074c-.387.196-1.24.57-2.634.893a10.97 10.97 0 0 0 .398-2z"/>
                                    </svg>

                                    <h6 class="mb-0 text myText">Message</h6>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- Assignment--}}
<!--                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="">
                                <div class="card-body1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-people my_icons" viewBox="0 0 16 16">
                                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                                    </svg>

                                    <h6 class="mb-0 myText">Staffs</h6>
                                </div>
                            </a>
                        </div>
                    </div>-->

                </div>
            </div>
        </div>
        {{--        @endif--}}
    </div>
@endsection

@section('mobile-custom-script')

@endsection


