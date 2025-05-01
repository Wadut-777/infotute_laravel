@extends('layouts_new.master')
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
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Assignment Attempted By Students</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">LMS</a></li>
                                <li class="breadcrumb-item"><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497; cursor: pointer">Subject View</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Result</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    {{--<div class="card-header">
                        <div class="card-title">Assignment Attempted By Students</div>
                    </div>--}}
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th class="wd-15p">Sl No</th>
                                    <th class="wd-15p">Student ID</th>
                                    <th class="wd-15p">Name</th>
                                    <th class="wd-25p">Action</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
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
                            <input type="submit" class="btn btn-primary" id="saveToGradeBook" value="Save points to Grade Book" onclick="return onclick('Do you want to submit?')" style="margin-bottom: 1%; margin-right: 1%">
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
