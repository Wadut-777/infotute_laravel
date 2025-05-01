@extends('mobile.mobile-layouts.master')
@section('mobile-custom-css')
    <style>

        .ans{
            height:350px;
            overflow-y: scroll;
            padding-top: 5%;
        }
    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            @include('mobile.mobile-layouts.messages')
            <div class="row">
                <div class="col-6">
                    <h4>Attempted Students</h4>
                </div>
                <div class="col-6" align="right">
                    @if($quiz_details->assessment_id<>null)
                        <form action="{{route('link-to-gradebook',[$quizId])}}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-primary">Link Student Score to GradeBook</button>
                        </form>
                    @endif
                </div>
            </div>

            {{--            <ul class="list-group">--}}
            {{--                <li class="list-group-item d-flex align-items-center justify-content-between">Total Played<span class="badge bg-primary rounded-pill">10/20</span></li>--}}
            {{--            </ul>--}}


        </div>



        <div class="container-fluid ans">
            <ul class="list-group">
                @foreach($allAttemptedQuiz as $index=>$singleAttemptedQuiz)
                    @php
                        $marks = 0;
                    @endphp
                    @foreach($attempt as $attm)
                        @if($attm->student_id == $singleAttemptedQuiz->student_id)
                            @php
                                $marks = $marks + $attm->marks_obtained;
                            @endphp
                        @endif
                    @endforeach
                    <a href="{{route('get-lms-quiz-attempt-evaluate',[$quizId,$singleAttemptedQuiz->student_id])}}">
                        <li class="list-group-item d-flex align-items-center justify-content-between">
                            {{$singleAttemptedQuiz->student_detail['first_name']}} {{$singleAttemptedQuiz->student_detail['last_name']}} ( {{$singleAttemptedQuiz->student_detail['id_no']}} )
                            <span>{{$marks}}/{{$quiz}}</span>
                        </li>
                    </a>
                @endforeach
                {{--              <a href="{{route('view-results')}}">--}}
                {{--                  <li class="list-group-item d-flex align-items-center justify-content-between">Pari<span>10</span></li>--}}
                {{--              </a>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Das Da<span>5</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Abinash<span>4</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Rhea <span>5</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Dusam<span>10</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Jerry <span>20</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Tom <span>8</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Mickey <span>15</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Motu <span>4</span></li>--}}
                {{--              <li class="list-group-item d-flex align-items-center justify-content-between">Patlu <span>3</span></li>--}}
            </ul>
        </div>

        {{--        <div class="container-fluid" style="margin-top: 5%">--}}
        {{--            <h6>Not Played</h6>--}}
        {{--            <ul class="list-group ans">--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">hulk<span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">hmm<span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">okk<span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">mmm <span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">okk<span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">mmm <span>0</span>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">okk<span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">mmm <span>0</span><li class="list-group-item d-flex align-items-center justify-content-between">okk<span>0</span></li>--}}
        {{--                <li class="list-group-item d-flex align-items-center justify-content-between">mmm <span>0</span>--}}

        {{--            </ul>--}}
        {{--        </div>--}}
    </div>

@endsection


