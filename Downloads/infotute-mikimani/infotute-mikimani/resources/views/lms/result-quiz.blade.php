@extends('layouts.UI.master')
@section('title')
    Attempt Quiz
@endsection
@section('custom-css')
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
    <div class="container-fluid">
        <div class="page-header">
            <h4 class="page-title">Quiz Attempted By Students</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Tables</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Tables</li>
            </ol>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    {{--<div class="card-header">
                        <div class="card-title">Assignment Attempted By Students</div>
                    </div>--}}
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="" class="table table-striped table-bordered w-100 data-table">
                                <thead>
                                <tr>
                                    <th class="wd-15p">Sl No</th>
                                    <th class="wd-15p">Student ID</th>
                                    <th class="wd-15p">Name</th>
                                    <th class="wd-25p">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($allAttemptedQuiz as $index=>$singleAttemptedQuiz)
                                    <tr>
                                        <td>{{++$index}}</td>
                                        <td>{{$singleAttemptedQuiz->student_detail['id_no']}}</td>
                                        <td>{{$singleAttemptedQuiz->student_detail['first_name']}} {{$singleAttemptedQuiz->student_detail['last_name']}}</td>
                                        <td>
                                            <a href="{{route('attempt-quiz-view-admin',[$quizId,$singleAttemptedQuiz->student_id])}}" class="tooltip--triangle" data-tooltip="View result">
                                                <i class="fa fa-calendar-check-o" style="color: #4caf50"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- table-wrapper -->
                </div>
                <!-- section-wrapper -->

            </div>
        </div>

        {{--<div class="card">
            <div class="card-header">
                <span style="font-weight: bold;font-size: 20px">Students Attempted the Quiz : </span>
            </div>
            <div class="card-body">
                @foreach($allAttemptedQuiz as $singleAttemptedQuiz)
                    <h3><a href="{{route('attempt-quiz-view-admin',[$quizId,$singleAttemptedQuiz->student_id])}}">Student Id :  {{$singleAttemptedQuiz->student_id}}</a></h3>
                @endforeach
            </div>
        </div>--}}

    </div>
@endsection

@section('custom-script')
    <script>
        $(function () {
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
