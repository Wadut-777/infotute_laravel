@extends('layouts.master1')
@section('title')
    Attempt Quiz
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        a {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .nav-link{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <span style="font-weight: bold;font-size: 20px">Students Attempted the Quiz : </span>
            </div>
            <div class="card-body">
                @foreach($allAttemptedQuiz as $singleAttemptedQuiz)
                    <h3><a href="{{route('attempt-quiz-view-admin',[$quizId,$singleAttemptedQuiz->student_id])}}">Student Id :  {{$singleAttemptedQuiz->student_id}}</a></h3>
                @endforeach
            </div>
        </div>


    </div>
@endsection

@section('custom-script')
    <script>
        $(document).ready(function () {

        });

    </script>

@endsection
