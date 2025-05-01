@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .top-right {
            position: absolute;
            top: 25px;
            right: 16px;
        }
        .desc{
            margin-top: 10%;
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h4>Quiz Topic</h4>

            @foreach($allQuiz as $singleQuiz)

                @php
                    $check = 0;
                    $marks = 0;
                @endphp
                <div class="card" style="border-radius: 2%; margin-top: 8%">

                    <div class="card-body shadow align-items-center">
                        <a @if(Auth::user()->user_type !== "teacher") href="{{route('get-lms-lms-quiz-details',$singleQuiz->id)}}" @endif>
                            <div class="row">
                                <div class="col-9 col-sm-9 col-md-9">
                                    <h6>{!!$singleQuiz->quizTitle!!}</h6>
                                </div>
                                @if(Auth::user()->user_type !== "teacher")
                                    <div class="col-3 col-sm-3 col-md-3">
                                        @foreach($attempt as $attm)
                                            @if($attm->quiz_id == $singleQuiz->id)
                                                <span class="badge top-right" style="background-color: #0277BD; color: #ffffff">Attempted</span>
                                                @php
                                                    $check = 1;
                                                $marks = $marks + $attm->marks_obtained;
                                                @endphp
                                            @else
                                                <span class="badge bg-success top-right">Start Quiz</span>
                                                @php
                                                    $check = 1;
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if($check == 0)
                                            <span class="badge bg-success top-right">Start Quiz</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <p class="">{{$singleQuiz->quizDescription}} </p>
                            {{--                        <hr/>--}}
                            {{--                        <p>1 question 1 marks</p>--}}

                            {{-- display this part only For teachers....Starts--}}
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12">
                                    <p class="">Starts from {{$singleQuiz->available_date}} {{$singleQuiz->available_time}} and Ends on {{$singleQuiz->till_date}} {{$singleQuiz->till_time}} </p>
                                </div>
                            </div>
                            @if(Auth::user()->user_type !== "teacher")
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12">
                                    <p>Marks Secured : {{$marks}}/{{$singleQuiz->total_score}}</p>
                                </div>
                            </div>
                            @endif
                            {{--                        <div class="row">--}}
                            {{--                            <div class="col-12 col-sm-12 col-md-12">--}}
                            {{--                                <p>5 questions 50 marks</p>--}}
                            {{--                            </div>--}}
                            {{--                        </div>--}}
                        </a>
                        @if(Auth::user()->user_type == "teacher")
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-people" style="color: #F57F17" viewBox="0 0 16 16">
                                <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                            </svg>
                            <a href="{{route('get-lms-quiz-attempt-list',$singleQuiz->id)}}"><span style="font-size: 14px">View</span></a>
                        @endif
                        {{--  display this part only For teachers .... ends  --}}
                    </div>

                </div>
            @endforeach


            {{--            <div class="card" style="border-radius: 2%; margin-top: 3%">--}}
            {{--                <a href="{{route('quiz-completed')}}">--}}
            {{--                    <div class="card-body shadow align-items-center">--}}
            {{--                        <div class="row">--}}
            {{--                            <div class="col-9 col-sm-9 col-md-9">--}}
            {{--                                <h6 style="text-align: left">Completed Mathematics Test </h6>--}}
            {{--                            </div>--}}

            {{--                            <div class="col-3 col-sm-3 col-md-3">--}}
            {{--                                <span class="badge top-right" style="background-color: #0277BD; color: #ffffff">Completed</span>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}
            {{--                        <p class="desc">Completed on 09-02-2021 03:30 PM </p>--}}
            {{--                        <hr>--}}
            {{--                        <p>1 question 1 marks</p>--}}
            {{--                        <span class="badge" style="background-color: #BDBDBD">20/30</span>--}}
            {{--                    </div>--}}
            {{--                </a>--}}
            {{--            </div>--}}

            {{--            <div class="card" style="border-radius: 2%; margin-top: 3%">--}}
            {{--                <a href="{{route('quiz-incomplete')}}">--}}
            {{--                    <div class="card-body shadow align-items-center">--}}

            {{--                        <div class="row">--}}
            {{--                            <div class="col-9 col-sm-9 col-md-9">--}}
            {{--                                <h6 style="text-align: left">Incopmplete Science Test</h6>--}}
            {{--                            </div>--}}
            {{--                            <div class="col-3 col-sm-3 col-md-3">--}}
            {{--                                <span class="badge  top-right" style="background-color: #ef5350;;color: #ffffff">Incomplete</span>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}
            {{--                        <p class="desc">Incomplete - Attended on 08-02-2021 03:30 PM  </p>--}}
            {{--                        <hr>--}}
            {{--                        <p>1 question 1 marks</p>--}}
            {{--                    </div>--}}
            {{--                </a>--}}
            {{--            </div>--}}

            {{--            <div class="card" style="border-radius: 2%; margin-top: 3%">--}}
            {{--                <a href="{{route('quiz-end')}}">--}}
            {{--                    <div class="card-body shadow  align-items-center">--}}

            {{--                        <div class="row">--}}
            {{--                            <div class="col-9 col-sm-9 col-md-9">--}}
            {{--                                <h6 style="text-align: left">Ended Accounting Test</h6>--}}
            {{--                            </div>--}}

            {{--                            <div class="col-3 col-sm-3 col-md-3">--}}
            {{--                                <span class="badge  top-right" style="background-color: #B0BEC5;;color: #ffffff">Ended</span>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}
            {{--                        <p class="desc">Closed - Quiz Ended on 08-02-2021 03:30 PM  </p>--}}
            {{--                        <hr>--}}
            {{--                        <p>1 question 1 marks</p>--}}
            {{--                    </div>--}}
            {{--                </a>--}}
            {{--            </div>--}}

        </div>
    </div>
@endsection


