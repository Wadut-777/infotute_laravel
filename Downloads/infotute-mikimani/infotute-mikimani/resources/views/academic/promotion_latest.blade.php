@extends('layouts_new.master')
@section('title')
    Promotions
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Promotion</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('academic-session')}}">Go Back to Menu</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Promotion</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            @if($check==0)
                <div class="row">
                    <div class="col-sm-12" style="">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{route('retrieve-promotion-section')}}" method="get">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label">Session From </label><br>
                                                <select name="sessFrom" id="sessFrom" class="form-control select2" required data-placeholder="Select" style="width: 100%">
                                                    <option value="" selected hidden>select session</option>
                                                    @foreach($allSessions as $key=>$sinSess)
                                                        <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label">Session To</label><br>
                                                <select name="sessTo" id="sessTo" class="form-control select2" required data-placeholder="Select" style="width: 100%">
                                                    <option value="" selected hidden>select session</option>
                                                    @foreach($allSessions as $key=>$sinSess)
                                                        <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <p style="font-size: 14px;font-weight: bold">Promote Section</p>

                                    <div class="row">
                                        @include('deptclass.academic_header')
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-secondary" style="float: right">
                                                <i class="fe fe-search mr-2"></i>Search</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($check==1)
                <div class="row">
                    <div class="col-xl-3 col-lg-5 col-md-12">
                        <div class="card">
                                <div class="card-header">
                                    <div class="card-title"> Promote To Section</div>
                                </div>
                                <div class="card-body">
                                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                                        <div class="form-group">
                                            <div class="">
                                                <label class="">
                                                    <input type="checkbox" name="course" id="courseCheck" class="">
                                                    <span class="">Course</span>
                                                </label>
                                            </div>
                                            <div id="abiCourseDiv" hidden>
                                                {{--<select name="course" id="course" style="width: 100%" class="form-control select2" data-placeholder="Select">--}}
                                                <select name="course" id="course" class="form-control select2" data-placeholder="Select" style="width: 100%">
                                                    <option value="" selected disabled hidden>Select a Course</option>
                                                    @foreach($allCourses as $singleCourse)
                                                        <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="form-group" id="abiSpecialDiv" hidden>
                                        <label class="form-label"> <span style="color: red">*</span> Specialization</label>
                                        <select name="special" id="special" style="width: 100%" class="form-control select2">
                                            <option value="" selected disabled hidden>Select a Specialization</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label"><span style="color: red">*</span> Class</label>
                                        <select name="clas" id="clas" required class="form-control select2" data-placeholder="Select">
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label"><span style="color: red">*</span> Section</label>
                                        <select class="form-control select2" required id="section" name="section" data-placeholder="Select">
                                            <option value="" selected disabled hidden>Select a Section</option>
                                        </select>
                                    </div>

                                    {{--<div class="form-footer">
                                        <button type="submit" class="btn btn-primary btn-block">Get</button>
                                    </div>--}}
                                </div>
                            </div>
                    </div>


                    <div class="col-xl-9 col-lg-7 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title" style="font-size: 16px;margin-top: 20px;">
                                    <span>Promote Section <span style="color: #30cc0e;font-weight: bold">{{$sectionName}}({{$className}})</span> from Session <span style="color: #30cc0e;font-weight: bold">{{$sessFromName}}</span> to Session <span style="color: #30cc0e;font-weight: bold">{{$sessToName}}</span></span>
                                </h3>
                            </div>
                            <div class="card-body p-6">
                                <div class="">
                                    <form action="{{route('final-promote-student')}}" method="post">
                                        @csrf
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 " style="text-align: center">
                                            <thead class="bg-secondary" style="text-align:center" >
                                            <tr>
                                                <th>sl</th>
                                                <th>Roll No</th>
                                                <th>Unique Id</th>
                                                <th>Student Name</th>
                                                <th>Promote To</th>
                                                <th>Retain</th>
                                                <th>Comment</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @php $sl =0 ;@endphp
                                            @foreach($students as $std_key=>$sinStud)
                                                @php
                                                    $fees   =   \App\Services\MyHelper::checkStdInvoiceAllGp($sinStud['id']);
                                                @endphp
                                                <tr>
                                                    <td>{{++$sl}}</td>
                                                    <td>
                                                        <span>{{$sinStud['roll_number']}}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{$sinStud['id_no']}}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{$sinStud['first_name']}}</span>
                                                        <span>{{$sinStud['middle_name']}}</span>
                                                        <span>{{$sinStud['last_name']}}</span>
                                                    </td>

                                                    @if($fees=='paid')
                                                        <td>
                                                            <select name="studentSection[{{$sinStud['id']}}]" id="" class="studentSection" required>
                                                                <option value=""></option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox" name="studentRetain[{{$sinStud['id']}}]" id="{{$sinStud['id']}}" value="option1">
                                                                <label class="form-check-label" for="{{$sinStud['id']}}"></label>
                                                            </div>


                                                        <td>
                                                            <textarea name="studentComment[{{$sinStud['id']}}]" id="" cols="10" rows="2" style="width: 100%"></textarea>
                                                        </td>
                                                    @else
                                                        <td><span style="color: red">Fees Pending</span></td>
                                                        <td></td>
                                                        <td></td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        <div align="right" style="margin-top: 1%">
                                            <input type="hidden" name="sessionFrom" value="{{$sessFromId}}">
                                            <input type="hidden" name="sessionTo" value="{{$sessToId}}">
                                            <button class="btn btn-primary" onclick="return confirm('Are you sure you want to submit?')">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="{{asset('static1/js/academic_header.js')}}"></script>--}}
    <script>

        $(function() {

            $('#course').change(function () {
                let course_id = $('#course').val();
                axios({
                    method  : 'get',
                    url     : "retrieve-base-class",
                    params  : {
                        course_id  :  course_id,
                    },
                })
                    .then(function (response) {
                        $('#special').empty();
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        if (response.data.spe === 1) {
                            $('#abiSpecialDiv').prop('hidden', false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial, function (index, speObj) {
                                $('#special').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                            });
                        } else {
                            $('#abiSpecialDiv').prop('hidden', true);
                        }
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    });
            });

            $('#special').change(function () {
                let special_id = $('#special').val();
                axios({
                    method  : 'get',
                    url     : "retrieve-base-class",
                    params  : {
                        special_id  :  special_id,
                    },
                })
                    .then(function (response) {
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {
                    });
            });

            $("#clas").change(function () {
                var cid = $("#clas").val();
                var sess_id = {{$sessToId}};
                {{--var session_id = "{{$sessTo}}";--}}
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid, sess_id  :  sess_id}, function (data) {
                    console.log(cid);
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                    $('.studentSection').empty();
                    $('.studentSection').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('.studentSection').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            $("#section").change(function () {
                var sid = $("#section").val();
                $('.studentSection').val(sid).attr("selected","selected");
            });

            $('#courseCheck').on('change', function () {
                if (this.checked) {
                    $('#abiCourseDiv').prop('hidden', false);
                } else {
                    axios({
                        method  : 'get',
                        url     : "retrieve-base-class",
                        params  : {
                            type: "school"
                        },
                    })
                        .then(function (response) {
                            /*console.log(response.data.allSpe);*/
                            $('#clas').empty();
                            $('#section').empty();
                            $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                            $('#section').append('<option value="" hidden disabled selected>Select Section</option>');
                            $.each(response.data.allClass, function (index, clsObj) {
                                $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                            });
                        })
                        .catch(function (error) {

                        });

                    $('#abiCourseDiv').prop('hidden', true);
                    $('#abiSpecialDiv').prop('hidden', true);
                }
            });

        });

    </script>
@endsection
