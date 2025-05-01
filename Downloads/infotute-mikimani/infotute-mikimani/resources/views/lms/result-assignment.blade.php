@extends('layouts.UI.master')
@section('title')
    Assignment Result
@endsection
@section('custom-style')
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
            <h4 class="page-title">Assignment Attempted By Students</h4>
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
                                @foreach($allAttemptedAssignment as $index=>$singleAttemptedAssignment)
                                    <tr>
                                        <td>{{++$index}}</td>
                                        <td>{{$singleAttemptedAssignment->student_detail['id_no']}}</td>
                                        <td>{{$singleAttemptedAssignment->student_detail['first_name']}} {{$singleAttemptedAssignment->student_detail['last_name']}}</td>
                                        <td>
                                            <a href="{{route('attempt-assignment-view-admin',[$assignmentId,$singleAttemptedAssignment->student_id])}}" class="tooltip--triangle" data-tooltip="View result">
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

                    <div align="right">
                        <form action="{{route('save-assignment-points-gradebook',[$assignmentId,$secId])}}" method="post">
                            @csrf
                            <input type="submit" class="btn btn-primary" id="saveToGradeBook" value="Save points to Grade Book" onclick="return onclick('Do you want to submit?')">
                        </form>
                    </div>
                </div>
                <!-- section-wrapper -->

            </div>
        </div>

        {{--<div class="card">
            <div class="card-header">
                <span style="font-weight: bold;font-size: 20px">Students Attempted the Assignment : </span>
            </div>
            <div class="card-body">
                @foreach($allAttemptedAssignment as $singleAttemptedAssignment)
                    <h3><a href="{{route('attempt-assignment-view-admin',[$assignmentId,$singleAttemptedAssignment->student_id])}}">Student Id :  {{$singleAttemptedAssignment->student_id}}</a></h3>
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
