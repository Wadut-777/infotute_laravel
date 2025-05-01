@extends('layouts_new.master')
@section('title')
    Discount Students
@endsection
@section('custom-css')
    <style>
        .form-control::placeholder {
            color: red;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/collect Fees.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Discount Students</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Discount Students</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <h4>{{$FinanceFeesDiscount->name}}</h4>
                    <div class="table-responsive">
                        <table class="table text-center table-bordered table-hover nowrap margin-top-10 w-p100  export_functions">
                            <thead>
                            <tr>
                                <td>Sl</td>
                                <td>Name</td>
                                <td>Unique Id</td>
                                <td>Class</td>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($FinanceFeesStudentDiscount as $key=>$student)
                                @php
                                    $key++;
                                    $std = \App\Services\MyHelper::singleUserDetail($student->student_id, 'student');
                                @endphp
                                <tr>
                                    <td>{{$key}}</td>
                                    <td>{{\App\Services\MyHelper::getUserDetail('student', $student->student_id)}}</td>
                                    <td>{{$std['id_no']}}</td>
                                    <td>{{$std['class_section']}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('custom-script')

@endsection
