@extends('layouts.UI.master')
@section('title')
    Student Managements
@endsection
@section('custom-css')
    <style>
        .border-left{
            border-left-width:2px !important;
            border-left-color : #0053a7 !important
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Students</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Applications</li>
                </ol>
            </div>

            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    @if($show<>0)
                        <div class="text-right">
                            <a href="{{route('Admission-Applications')}}">Home</a>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-9">
                            <form action="{{route('Admission-Applications')}}" method="get">
                                {{--@if($show<>0)
                                    <div class="text-right">
                                        <a href="{{route('Admission-Applications')}}">Home</a>
                                    </div>
                                @endif--}}
                                <div class="row">
                                    @if($show==0)
                                        @include('deptclass.academic_header')
                                    @else
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label for="clas">Class</label>
                                                <select name="clas" id="clas" required class="form-control select2 select2-show-search">
                                                    <option value="" selected disabled hidden>Select a Class</option>
                                                    @foreach($allClasses as $singleClass)
                                                        <option value="{{$singleClass->id}}" @if($classId==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label for="section">Section</label>
                                                <select class="form-control select2 select2-show-search" required id="section" name="section">
                                                    <option value="" selected disabled hidden>Select a Section</option>
                                                    @foreach($allSections as $singleSec)
                                                        <option value="{{$singleSec->id}}" @if($sectionId==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span><label for="acc_sess">Academic Session</label>
                                            <select name="mysession" id="acc_sess" class="form-control select2 select2-show-search">
                                                @foreach($allSession as $sinSess)
                                                    <option value="{{$sinSess->id}}" @if($selectedSessId==$sinSess->id) selected @endif>{{$sinSess->session_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 " style="">
                                        <div class="form-group">
                                            <button class="btn btn-primary" style="margin-top: 16%">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-3 border-left">
                            <form action="{{route('search-student')}}" method="get">
                                <div class="form-group">
                                    <label for="">Unique Id/Parent phone/Student Name</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-primary">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">
                @foreach($applications as $singleApplications)
                    <!-- card start -->
                    <div class="col-12 col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}">
                        <div class="card">
{{--                        <div class="card" style="background-color: #48cae4;">--}}
                            <div class="card-body position-relative mt-2 mb-2">
                                <div class="row">
                                    <div class="col-3 col-lg-3 col-xl-3">
                                        <div class="">
                                            <a class="avatar bg-transparent h-auto w-auto " href="#">
                                                <img src="" alt="img" class="rounded-circle bg-primary-light"  style="height:100px" id="photo{{$singleApplications['id']}}" onclick="loadImage('{{$singleApplications['photo']}}','{{$singleApplications['id']}}')">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-3 col-lg-3 col-xl-3 border-end border-dark">
                                        <div class="w-auto mt-auto">
                                            <img src="{{URL::asset('assets/infotute/QR_demo.png')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-6 col-xl-6 text-center">
                                        <div class="d-flex flex-column">
                                            <div class="mb-2">
                                                <span class="font-weight-bold ">Unique ID : {{$singleApplications['id_no']  }}</span>
                                            </div>
                                            <div>
                                                <img src="{{URL::asset('assets/infotute/barcode_demo.gif')}}" alt="">
                                            </div>
                                            <div class="mb-2">
                                                <span class="font-weight-bold ">Roll No : {{$singleApplications['roll_number']  }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-7">
                                        <div class="position-relative">
                                            <span> <b> <b>Name</b>:<span class="tooltip--triangle shortDisplay" data-limit="25" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span> </b> <small style="top:-10px;" class="text-danger position-absolute">{{$singleApplications['blood_group']  }}</small> </span>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge.png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge(1).png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/medal.png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/police-badge.png')}}" alt="">
                                        <span data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="fa fa-eye clsStudent text-success" @else class="fa fa-eye-slash clsStudent text-danger" @endif></span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        Class : {{$singleApplications['class_code']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        Section : {{$singleApplications['section_code']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        DOB : {{\Carbon\Carbon::parse($singleApplications['dob'])->format('d-m-Y')}}
{{--                                        Roll No : ZZZZZ--}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        Admission No : {{$singleApplications['admission_no']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="mdi mdi-cellphone-android me-1"></i>
                                        <span class="tooltip--triangle shortDisplay" data-limit="12" @if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) data-tooltip="{{$singleApplications['parents']['mobile']}}" @else @endif @else data-tooltip="{{$singleApplications['phone']}}" @endif>@if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) {{$singleApplications['parents']['mobile']}} @else @endif @else {{$singleApplications['phone']}} @endif</span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="mdi mdi-email me-1"></i>
                                        <span class="tooltip--triangle shortDisplay" data-limit="15" @if($singleApplications['email']==null) @if($singleApplications['parents']<>null) data-tooltip="{{$singleApplications['parents']['email']}}" @else @endif @else data-tooltip="{{$singleApplications['email']}}" @endif>@if($singleApplications['email']==null)  @if($singleApplications['parents']<>null){{$singleApplications['parents']['email']}} @else @endif @else {{$singleApplications['email']}} @endif</span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="fa fa-male me-1"></i>
                                        <span>
                                            @if($singleApplications['parents']<>null)
                                                {{$singleApplications['parents']['father_name']}}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="fa fa-female me-1"></i>
                                        <span>
                                            @if($singleApplications['parents']<>null)
                                                {{$singleApplications['parents']['mother_name']}}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="col-12 text-ellipsis">
                                        <i class="fa fa-address-book me-1"></i>
                                        <span>
                                            @if($singleApplications['address']<>null)
                                                {{$singleApplications['address']}}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="position-absolute" style="bottom:0; right:5px;">
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}"><i class="fa fa-key btn btn-default" style="color: #08b13c;"></i></a>
                                        @endif
                                    @endcan
                                        <br>
                                        <br>
                                    @can('users-delete')
                                        @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-trash deleteCls btn fa-2x" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="student"></i>
                                        @endif
                                    @endcan
                                        <br>
                                        <br>
                                    <a href="{{route('detail-student',$singleApplications['id'])}}" class="btn btn-warning"> <i class="fa fa-arrow-right"></i> </a>
                                </div>
                            </div>
                            <div class="progress progress-xs m-0">
                                <div class="progress-bar progress-bar-warning progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 100%" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Attendance : 80%">
                                    <span class="sr-only">60% Complete (warning)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- card end -->
                @endforeach
            </div>
            {{--todo needed in future--}}
            {{--<div class="row">
                @foreach($applications as $singleApplications)
                    <div class="col-lg-3" id="myApplication{{$singleApplications['id']}}">
                        <div class="card item-card">
                            <div class="card-body pb-0">
                                <div class="text-center">
                                    --}}{{--<img src="{!! $singleApplications['photo'] !!}" alt="img" class="img-fluid"  style="height:100px">--}}{{--
                                    <img src="" alt="img" class="img-fluid"  style="height:100px" id="photo{{$singleApplications['id']}}" onclick="loadImage('{{$singleApplications['photo']}}','{{$singleApplications['id']}}')">
                                </div>
                                <div class="card-body">
                                    --}}{{--<p style="text-align: center"> <b>Roll No</b>: {{$singleApplications['roll_no']  }}</p>--}}{{--
                                    <p style="text-align: center"> <b>Unique Id</b>: {{$singleApplications['id_no']  }}</p>
                                    <p class="card-text">
                                        <b>Name</b>:<span class="tooltip--triangle shortDisplay" data-limit="15" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span>
                                        <br>
                                        <b>Phone No</b>:<span class="tooltip--triangle shortDisplay" data-limit="10" @if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) data-tooltip="{{$singleApplications['parents']['mobile']}}" @else @endif @else data-tooltip="{{$singleApplications['phone']}}" @endif>@if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) {{$singleApplications['parents']['mobile']}} @else @endif @else {{$singleApplications['phone']}} @endif</span>

                                        &nbsp;<br>
                                        <b>Email</b>:
                                        <span class="tooltip--triangle shortDisplay" data-limit="15" @if($singleApplications['email']==null) @if($singleApplications['parents']<>null) data-tooltip="{{$singleApplications['parents']['email']}}" @else @endif @else data-tooltip="{{$singleApplications['email']}}" @endif>@if($singleApplications['email']==null)  @if($singleApplications['parents']<>null){{$singleApplications['parents']['email']}} @else @endif @else {{$singleApplications['email']}} @endif</span>
                                        <br>
                                        <b>Class </b> :
                                        <span class="badge badge-pill badge-primary" data-tooltip="{{$singleApplications['section_name']}} ({{$singleApplications['class_name']}})">{{$singleApplications['class_code']}} ({{$singleApplications['section_code']}})</span>
                                        --}}{{--<span class="badge badge-pill badge-primary tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['section_name']}} ({{$singleApplications['class_name']}})">{{$singleApplications['section_name']}} ({{$singleApplications['class_name']}})</span>--}}{{--
                                        <br>
                                    </p>
                                </div>
                            </div>
                            <div class="text-center border-top">
                                <a href="{{route('detail-student',$singleApplications['id'])}}" class="btn btn-default btn-sm mt-4 mb-4"> View More</a>
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <a href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}"><i class="fa fa-key" style="color: #08b13c;margin-top: 2%;margin-left: 2%"></i></a>
                                        --}}{{--<a href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}" class="btn btn-secondary btn-sm mt-4 mb-4"> Assign Roles</a>--}}{{--
                                    @endif
                                @endcan
                                @can('users-delete')
                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="student"></i>
                                    @endif
                                @endcan

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>--}}
            {{--todo needed in future--}}
        </div>
    </div>

@endsection

@section('custom-script')
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.js"></script>--}}
    {{--<script  src="{{ URL::asset('/static1/js/jquery-lazyload-191.js')}}"></script>--}}
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script  src="{{ URL::asset('/static1/js/delete_application.js')}}"></script>
    <script>
        function loadImage(url,id) {
            console.log(url);
            $('#photo'+id).attr('src',url);
        }

        window.onload   =   function(){
            console.log('onload');
            var photourl;

            @foreach($applications as $singleApplications)
                photourl    =   "{{$singleApplications['photo']}}"
                photoid    =   "{{$singleApplications['id']}}"
                $('#photo'+photoid).attr('src',photourl);
            @endforeach

            function loadImage(url,id) {
                console.log(url);
                $('#photo'+id).attr('src',url);
            }
        }
        /*$(function () {
            $("img").lazyload({
                effect : "fadeIn"
            });
        });*/

        $(".clsStudent").on("click",function () {
            console.log($(this).data('student'));
            console.log($(this).text());
            let unique_id  =   $(this).data('student');
            let status     =   $(this).data('status');
            axios({
                method  : 'patch',
                url     : "{{route('update-user-status')}}",
                data  : {
                    unique_id  :  unique_id,
                    status     :   status,
                },
            })
                .then(function (response) {
                    if (response.data.status=="success"){
                        $('#user'+unique_id).removeClass();
                        $('#user'+unique_id).data('status',response.data.login_status);
                        if(response.data.login_status=="active"){
                            $('#user'+unique_id).addClass('fa fa-eye clsStudent text-success');
                        }
                        else{
                            $('#user'+unique_id).addClass('fa fa-eye-slash clsStudent text-danger');
                        }
                    }
                })
                .catch(function (error) {

                });
        });

    </script>

@endsection
