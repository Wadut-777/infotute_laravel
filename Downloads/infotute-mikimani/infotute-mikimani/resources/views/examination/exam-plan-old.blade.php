@extends('layouts.master1')

@section('title')
    Examination Plan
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
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Examination Plan</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('exam-write')
                            <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#newExamPlanModal"> + New Exam Plan</button>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">

                <table class="table">
                    <thead>
                    <tr>
                        <td>sl</td>
                        <td>Exam Name</td>
                        <td>From</td>
                        <td>Till</td>
                        <td>Action(s)</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($allExamPlan as $index=>$singlePlan)
                        <tr>
                            <td>{{++$index}}</td>
                            <td>{{$singlePlan->name}}</td>
                            <td>{{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}}</td>
                            <td>{{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>

        <div class="modal fade" id="newExamPlanModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">

                        <h4 class="modal-title">Add New Exam Schedule</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{'save-exam-plan'}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <span>Grade Period</span>
                                </div>
                                <div class="col-md-6">
                                    <select name="grade_period" id="" required>
                                        <option value="" selected hidden disabled>select grade period</option>
                                        @foreach($allGradePeriods as $singlePeriod)
                                            <option value="{{$singlePeriod->id}}">{{$singlePeriod->name}}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <span>Exam From</span>
                                </div>
                                <div class="col-md-6">
                                    <input type="date" name="exam_from" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <span>Exam Till</span>
                                </div>
                                <div class="col-md-6">
                                    <input type="date" name="exam_till" required>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>

        $(document).ready(function() {

        });
    </script>
@endsection
