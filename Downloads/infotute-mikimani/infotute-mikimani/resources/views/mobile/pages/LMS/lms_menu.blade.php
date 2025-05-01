@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .my_icons{
            width: 40px;
            height: 40px;
            margin-top: 9%;
        }

        .card-body{
            height: 150px;
        }

        .myText{
            margin-top: -3%;
        }
    </style>

@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container">
            <div class="affan-features-wrap py-2">
                <div class="row g-3">
                    {{--online class--}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            @php $user_type     =   Auth::user()->user_type;    @endphp
                            @if($user_type=="teacher")
                                {{--                                <a href="https://online.infotute.com/b/signin">--}}
                                <div class="card-body shadow" onclick="onlineTeacher({{$section}},{{$sid}})">
                                    <lottie-player src="https://assets9.lottiefiles.com/private_files/lf30_g0us1yjd.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                    <h6 class="mb-0 myText">Online Class</h6>
                                </div>
                                {{--                                </a>--}}
                            @else
                                @php
                                    $link = \App\Services\MyHelper::getSectionOnlineClassLink($section,$session)
                                @endphp
                                @if($link !== null)
                                    {{--                                    <a href="{{$link}}">--}}
                                    <div class="card-body shadow" onclick="onlineStudent({{$section}},{{$sid}})">
                                        <lottie-player src="https://assets9.lottiefiles.com/private_files/lf30_g0us1yjd.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                        <h6 class="mb-0 myText">Online Class</h6>
                                    </div>
                                    {{--                                    </a>--}}
                                @else
                                    {{--                                <a href="">--}}
                                    <div class="card-body shadow">
                                        <lottie-player src="https://assets9.lottiefiles.com/private_files/lf30_g0us1yjd.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                        <h6 class="mb-0 myText">Online Class (Inactive)</h6>
                                    </div>
                                    {{--                                </a>--}}
                                @endif
                            @endif
                        </div>
                    </div>

                    {{--Flip class--}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('get-lms-student-flip-class',[$sid,$clas,$section])}}">
                                <div class="card-body shadow">
                                    <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_eTM2vQ.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                    <h6 class="mb-0 myText">Flip Class</h6>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{--  discussions  --}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('get-lms-discussion',[$sid,$clas,$section])}}">
                                <div class="card-body shadow">
                                    <lottie-player src="https://assets1.lottiefiles.com/packages/lf20_gegs7als.json"  background="transparent"  speed="0.5"  style="width: 120px; height: 90px;"  loop  autoplay></lottie-player>
                                    <h6 class="mb-0 myText">Discussions</h6>
                                </div>
                            </a>
                        </div>
                    </div>


                    {{-- Homework --}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('get-lms-student-homework',[$sid,$clas,$section])}}">
                                <div class="card-body shadow">
                                    <lottie-player src="https://assets10.lottiefiles.com/private_files/lf30_yziydbap.json"  background="transparent"  speed="1"  style="width: 120px; height:90px;margin-left: 0%"  loop autoplay></lottie-player>
                                    <h6 class="mb-0 text myText">Homework</h6>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- Assignment--}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('get-lms-student-assignment',[$sid,$clas,$section])}}">
                                <div class="card-body shadow">
                                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_GtqlRg.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop  autoplay></lottie-player>
                                    <h6 class="mb-0 myText">Assignments</h6>
                                </div>
                            </a>
                        </div>
                    </div>


                    {{-- Students --}}
                    @if(Auth::user()->user_type == 'teacher')
                        <div class="col-6">
                            <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                                <a href="{{route('get-lms-student-calendar',[$sid,$section,$clas])}}">
                                    <div class="card-body shadow">
                                        <lottie-player src="https://assets4.lottiefiles.com/private_files/lf30_uddq5vcp.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop  autoplay></lottie-player>
                                        <h6 class="mb-0 myText">Students</h6>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif


                    {{-- Quizz --}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('get-lms-lms-quiz',[$sid,$clas,$section])}}">
                                <div class="card-body shadow">
                                    <lottie-player src="https://assets6.lottiefiles.com/packages/lf20_ssIwdK.json"  background="transparent"  speed="1"  style="width: 100px; height: 90px; margin-left:9%"  loop  autoplay></lottie-player>
                                    <h6 class="mb-0 myText">Quiz</h6>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- Workshop --}}
                    <div class="col-6">
                        <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                            <a href="{{route('get-lms-student-workshop',[$sid,$clas,$section])}}">
                                <div class="card-body shadow">
                                    <lottie-player src="https://assets3.lottiefiles.com/private_files/lf30_g0us1yjd.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                    <h6 class="mb-0 myText">Workshop</h6>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('mobile-custom-script')
    <script>
        function onlineTeacher(section,subject)
        {
            console.log(section,subject);
            $.ajax({
                method   : "post",
                url      : "{{route('post-lms-online-class-teacher')}}",
                dataType : "json",
                data: {
                    sectionId  : section,
                    subjectId  : subject,
                    "_token"   : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    if (response.status=="success"){
                        location.href = 'https://online.infotute.com/b/signin';

                    }
                    else if(response.status=="fail"){
                        console.log('fail');
                    }


                },
                error: function () {
                    console.log("error")
                }
            });
        }
        function onlineStudent(section,subject)
        {
            console.log(section,subject);
            $.ajax({
                method   : "post",
                url      : "{{route('post-lms-online-class-student')}}",
                dataType : "json",
                data: {
                    sectionId  : section,
                    subjectId  : subject,
                    "_token"   : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    if (response.status=="success"){
                        location.href = response.url;

                    }
                    else if(response.status=="fail"){
                        console.log('fail');
                    }


                },
                error: function () {
                    console.log("error")
                }
            });
        }
    </script>
@endsection

