@extends('layouts_new.master')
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/student enroll records.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Students</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div clas Names="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Applications</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    @if($show<>0)
                        <div class="text-right">
                            <a href="{{route('Admission-Applications_new')}}">Home</a>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-8 be-3 border-success">
                            <form action="{{route('Admission-Applications_new')}}" method="get">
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
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                                <select name="clas" id="clas" required class="form-control select2">
                                                    <option value="" selected disabled hidden>Select a Class</option>
                                                    @foreach($allClasses as $singleClass)
                                                        <option value="{{$singleClass->id}}" @if($classId==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                                <select class="form-control select2" required id="section" name="section">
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
                                            <span style="color: #FF0000"> * </span><label class="text-success form-label text-nowrap" for="acc_sess">Academic Session</label>
                                            <select name="mysession" id="acc_sess" class="form-control select2">
                                                @foreach($allSession as $sinSess)
                                                    <option value="{{$sinSess->id}}" @if($selectedSessId==$sinSess->id) selected @endif>{{$sinSess->session_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3" style="">
                                        <div class="form-group">
                                            <button class="btn btn-primary" style="margin-top: 11%">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-3">
                            <form action="{{route('search-student')}}" method="get">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Unique Id/Parent phone/Student Name</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                        </div>
                                        <div class="col-md-3">
                                            <button class="btn btn-primary" style="">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div>
                    <div class="box-controls pull-left">
                        <label class="switch switch-border switch-success mt-2 p-1">
                            <input type="checkbox" id="custom-switch1" value="1" class="view-all">
                            <span class="switch-indicator"></span>
                            <span class="switch-description"></span>
                        </label>
                        <span class="margin-adjustment me-1">View All</span>
                    </div>
                    <div class="box-controls pull-right">
                        <label class="switch switch-border switch-success mt-2 p-1">
                            <input type="checkbox" id="custom-switch2" value="1" class="student-view-toggle">
                            <span class="switch-indicator"></span>
                            <span class="switch-description"></span>
                        </label>
                        <span class="margin-adjustment me-1">All</span>
                    </div>
                </div>
            </div>

            <div class="row student-card">

                @foreach($applications as $singleApplications)
                    <!-- card start -->
                        @if($singleApplications['status']=="active")
                    <div class="activeteacher col-12 col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}">
                        <div class="card" style="background-color: lightskyblue;">
                            <div class="card-body position-relative mt-2 mb-2">
                                <div class="position-absolute" style="z-index: 999; top:10px; right:10px;">
                                    <li style="list-style-type: none;" class="dropdown">
                                        <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="dropdown-item" href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}"><i class="ti-key"></i> Permission</a>
                                                @endif
                                            @endcan
                                            @can('users-delete')
                                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                       <a class="dropdown-item deleteCls" data-value="{{$singleApplications['id']}}" data-user="student"><i class="ti-trash" ></i>Delete</a>
                                                    @endif
                                                @endcan
                                        </div>
                                    </li>
                                </div>
                                <div class="row">
                                    <div class="col-3 col-lg-3 col-xl-3">
                                        <div class="">
                                            <a class="avatar bg-transparent h-auto w-auto " href="#">
                                                <img src="" alt="img" class="rounded-circle bg-primary-light"  style="height:100px; width: 100px;" id="photo{{$singleApplications['id']}}" onclick="loadImage('{{$singleApplications['photo_thumbnail']}}','{{$singleApplications['id']}}')">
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
                                                @if($singleApplications['status']!=="active")
                                                    <div>
                                                        <span class="badge badge-danger">{{strtoupper($singleApplications['status'])}}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-7">
                                        <div class="position-relative">
                                            <span> <b><span style="font-size: 16px" class="tooltip--triangle" {{--data-limit="15"--}} data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}" title="{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}</span> </b> <small style="top:-10px;" class="text-danger position-absolute">{{$singleApplications['blood_group']  }}</small> </span>

                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge.png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge(1).png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/medal.png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/police-badge.png')}}" alt="">
                                        {{--@can('student-detail-write')
                                            @if(!in_array('student-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <span data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="fa fa-eye clsStudent text-success" @else class="fa fa-eye-slash clsStudent text-danger" @endif></span>
                                            @endif
                                        @endcan--}}
                                        <li style="list-style-type: none;" class="dropdown">
                                            <span data-status="{{$singleApplications['status']}}" data-bs-toggle="dropdown" @if($singleApplications['status']=="active") class="fa fa-eye  text-success" @else class="fa fa-eye-slash text-danger" @endif id="user{{ $singleApplications['id_no'] }}"></span>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="tc">TC</a>
                                                <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="dropout">DropOut</a>
{{--                                                <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" data-type="absconding">Absconding</a>--}}
                                                <a class="dropdown-item clsStudent"  data-student="{{ $singleApplications['id_no'] }}" data-value="{{$singleApplications['id']}}" data-user="student" @if($singleApplications['status']=="active") data-status="deactive" @else data-status="active" @endif @if($singleApplications['status']=="active") data-type="deactive" @else data-type="active" @endif>@if($singleApplications['status']=="active") Deactive @else Active @endif</a>
                                            </div>
                                        </li>

                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        Class : {{$singleApplications['class_code']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        Section : {{$singleApplications['section_code']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        DOB : {{$singleApplications['dob_formated']}}
                                        {{--                                        Roll No : ZZZZZ--}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        Admission No : {{$singleApplications['admission_no']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="mdi mdi-cellphone-android me-1"></i>
                                        <span class="tooltip--triangle shortDisplay" data-limit="12" @if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['parents']['mobile']}}" title="{{$singleApplications['parents']['mobile']}}" @else @endif @else data-tooltip="{{$singleApplications['phone']}}" @endif>@if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) {{$singleApplications['parents']['mobile']}} @else @endif @else {{$singleApplications['phone']}} @endif</span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="mdi mdi-email me-1"></i>
                                        <span class="tooltip--triangle shortDisplay" data-limit="20" @if($singleApplications['email']==null) @if($singleApplications['parents']<>null) data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['parents']['email']}}" title="{{$singleApplications['parents']['email']}}" @else @endif @else data-tooltip="{{$singleApplications['email']}}" @endif>@if($singleApplications['email']==null)  @if($singleApplications['parents']<>null){{$singleApplications['parents']['email']}} @else @endif @else {{$singleApplications['email']}} @endif</span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="fa fa-male me-1"></i>
                                        <span>  @if($singleApplications['parents']<>null)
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
                                        <span data-bs-toggle="tooltip" title=" @if($singleApplications['address']<>null)
                                        {{$singleApplications['address']}}
                                        @endif">
                                            @if($singleApplications['address']<>null)
                                                {{$singleApplications['address']}}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="position-absolute" style="bottom:0; right:0px; border-radius: 50%">
                                  {{--  @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}"><i class="fa fa-key btn btn-default btn-sm" style="color: #08b13c;"></i></a>
                                        @endif
                                    @endcan
                                    <br>
                                    @can('users-delete')
                                        @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-trash deleteCls btn fa-x" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="student"></i>
                                        @endif
                                    @endcan
                                        <br>--}}
                                    <a href="{{route('student-home',$singleApplications['id'])}}" class="btn btn-warning btn-sm"> <i class="fa fa-arrow-right"></i> </a>
                                </div>
                            </div>
                            <div class="progress progress-xs m-0">
                                <div class="progress-bar progress-bar-warning progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 100%" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Attendance : 80%">
                                    <span class="sr-only">60% Complete (warning)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                        @endif
                        <div class="allteacher col-12 col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}" hidden>
                            <div class="card" style="background-color: lightskyblue;">
                                <div class="card-body position-relative mt-2 mb-2">
                                    <div class="position-absolute" style="z-index: 999; top:10px; right:10px;">
                                        <li style="list-style-type: none;" class="dropdown">
                                            <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @can('roles-permissions-write')
                                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="dropdown-item" href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}"><i class="ti-key"></i> Permission</a>
                                                    @endif
                                                @endcan
                                                @can('users-delete')
                                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="dropdown-item deleteCls" data-value="{{$singleApplications['id']}}" data-user="student"><i class="ti-trash" ></i>Delete</a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </li>
                                    </div>
                                    <div class="row">
                                        <div class="col-3 col-lg-3 col-xl-3">
                                            <div class="">
                                                <a class="avatar bg-transparent h-auto w-auto " href="#">
                                                    <img src="" alt="img" class="rounded-circle bg-primary-light"  style="height:100px; width: 100px;" id="photo{{$singleApplications['id']}}" onclick="loadImage('{{$singleApplications['photo_thumbnail']}}','{{$singleApplications['id']}}')">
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
                                                    @if($singleApplications['status']!=="active")
                                                        <div>
                                                            <span class="badge badge-danger">{{strtoupper($singleApplications['status'])}}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-7">
                                            <div class="position-relative">
                                                <span> <b><span style="font-size: 16px" class="tooltip--triangle" {{--data-limit="15"--}} data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}" title="{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}</span> </b> <small style="top:-10px;" class="text-danger position-absolute">{{$singleApplications['blood_group']  }}</small> </span>

                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge.png')}}" alt="">
                                            <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge(1).png')}}" alt="">
                                            <img style="width:1.4rem" src="{{URL::asset('assets/infotute/medal.png')}}" alt="">
                                            <img style="width:1.4rem" src="{{URL::asset('assets/infotute/police-badge.png')}}" alt="">
                                            {{--@can('student-detail-write')
                                                @if(!in_array('student-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <span data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="fa fa-eye clsStudent text-success" @else class="fa fa-eye-slash clsStudent text-danger" @endif></span>
                                                @endif
                                            @endcan--}}
                                            <li style="list-style-type: none;" class="dropdown">
                                                <span data-status="{{$singleApplications['status']}}" data-bs-toggle="dropdown" @if($singleApplications['status']=="active") class="fa fa-eye  text-success" @else class="fa fa-eye-slash text-danger" @endif id="user{{ $singleApplications['id_no'] }}"></span>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="tc">TC</a>
                                                    <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="dropout">DropOut</a>
                                                    {{--                                                <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" data-type="absconding">Absconding</a>--}}
                                                    <a class="dropdown-item clsStudent"  data-student="{{ $singleApplications['id_no'] }}" data-value="{{$singleApplications['id']}}" data-user="student" @if($singleApplications['status']=="active") data-status="deactive" @else data-status="active" @endif @if($singleApplications['status']=="active") data-type="deactive" @else data-type="active" @endif>@if($singleApplications['status']=="active") Deactive @else Active @endif</a>
                                                </div>
                                            </li>

                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            Class : {{$singleApplications['class_code']}}
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            Section : {{$singleApplications['section_code']}}
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            DOB : {{$singleApplications['dob_formated']}}
                                            {{--                                        Roll No : ZZZZZ--}}
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            Admission No : {{$singleApplications['admission_no']}}
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            <i class="mdi mdi-cellphone-android me-1"></i>
                                            <span class="tooltip--triangle shortDisplay" data-limit="12" @if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['parents']['mobile']}}" title="{{$singleApplications['parents']['mobile']}}" @else @endif @else data-tooltip="{{$singleApplications['phone']}}" @endif> @if($singleApplications['phone']==null) @if($singleApplications['parents']<>null) {{$singleApplications['parents']['mobile']}} @else @endif @else {{$singleApplications['phone']}} @endif</span>
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            <i class="mdi mdi-email me-1"></i>
                                            <span class="tooltip--triangle shortDisplay" data-limit="20" @if($singleApplications['email']==null) @if($singleApplications['parents']<>null) data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['parents']['email']}}" title="{{$singleApplications['parents']['email']}}" @else @endif @else data-tooltip="{{$singleApplications['email']}}" @endif> @if($singleApplications['email']==null)  @if($singleApplications['parents']<>null){{$singleApplications['parents']['email']}} @else @endif @else {{$singleApplications['email']}} @endif</span>
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            <i class="fa fa-male me-1"></i>
                                            <span>  @if($singleApplications['parents']<>null)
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
                                            <span data-bs-toggle="tooltip" title=" @if($singleApplications['address']<>null)
                                            {{$singleApplications['address']}}
                                            @endif">
                                            @if($singleApplications['address']<>null)
                                                    {{$singleApplications['address']}}
                                                @endif
                                        </span>
                                        </div>
                                    </div>
                                    <div class="position-absolute" style="bottom:0; right:0px; border-radius: 50%">
                                        {{--  @can('roles-permissions-write')
                                              @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                  <a href="{{route('manage-roles-permissions',["student",$singleApplications['id']])}}"><i class="fa fa-key btn btn-default btn-sm" style="color: #08b13c;"></i></a>
                                              @endif
                                          @endcan
                                          <br>
                                          @can('users-delete')
                                              @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                  <i class="fa fa-trash deleteCls btn fa-x" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="student"></i>
                                              @endif
                                          @endcan
                                              <br>--}}
                                        <a href="{{route('student-home',$singleApplications['id'])}}" class="btn btn-warning btn-sm"> <i class="fa fa-arrow-right"></i> </a>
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

            <div class="box student-table">
                <div class="box-header">
                    <h4>Students Enrolled Records</h4>
                    <div class="box-controls pull-right">
                        <label class="switch switch-border switch-success mt-2 p-1">
                            <input type="checkbox" id="custom-switch2" value="1" class="enableEdit">
                            <span class="switch-indicator"></span>
                            <span class="switch-description"></span>
                        </label>
                        <span class="margin-adjustment me-1">Edit Data</span>
                    </div>
                </div>
                    <div class="box-body">

                    @if(isset($alldynamicFields))
                    <div class="table-responsive mt-0">
                        <table id="classTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <!-- editable_table -->
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th scope="col">sl</th>
                                @foreach($dynamicGroup as $dg)
                                    @foreach($alldynamicFields as $df)
                                        @if($df->dynamic_group_id == $dg->id)
                                            <th scope="col">{{ $df->label_name }}</th>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @if($show<>0)
                            @php $sl=0; @endphp
                            @foreach($studList as $key => $singleApplications)
                            @php $sl++; @endphp
                            <tr>
                                <td>{{ $sl }}</td>
                                @foreach($dynamicGroup as $dg)
                                    @foreach($alldynamicFields as $df)
                                        @if($df->dynamic_group_id == $dg->id)
                                            <td>
                                                @php $my_field_id = $df->id @endphp
                                                @if($df->rule_type=="text")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <input type="text" class="txtuppercase form-control clsEnable field field-disabled" name="{{$df->id}}" id="{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" value="{{ $singleApplications[$my_field_id] }}" onblur="fieldOnBlurFunction(this)" style="width: 225px" disabled>
                                                    @else
                                                        <input type="text" class="txtuppercase form-control clsEnable field field-disabled" name="{{$df->id}}" id="{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" value="" onblur="fieldOnBlurFunction(this)" style="width: 120px" disabled>
                                                    @endif
                                                @elseif($df->rule_type=="number")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <input type="text" class="form-control onlyNumeric clsEnable field field-disabled" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" data-limit="{{$df->char_limit}}" value="{{ $singleApplications[$my_field_id] }}" onblur="fieldOnBlurFunction(this)" style="width: 150px" disabled>
                                                    @else
                                                        <input type="text" class="form-control onlyNumeric clsEnable field field-disabled" name="{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" data-limit="{{$df->char_limit}}" value="" onblur="fieldOnBlurFunction(this)" style="width: 180px" disabled>
                                                    @endif
                                                @elseif($df->rule_type=="password")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <input type="password" class="form-control clsEnable field field-disabled" name="{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" id="pass{{$df->id}}" value="{{ $singleApplications[$my_field_id] }}" onblur="fieldOnBlurFunction(this)" disabled>
                                                    @else
                                                        <input type="password" class="form-control clsEnable field field-disabled" name="{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" id="pass{{$df->id}}" value="" onblur="fieldOnBlurFunction(this)" disabled>
                                                    @endif
                                                @elseif($df->rule_type=="date")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <input type="date" class="form-control clsEnable field field-disabled" name="{{$df->id}}" id="date{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" value="{{\Carbon\Carbon::parse($singleApplications[$my_field_id])->format('Y-m-d')}}" onblur="fieldOnBlurFunction(this)" placeholder="dd-mm-yyyy" style="width: 150px" disabled>
                                                    @else
                                                        <input type="date" class="form-control clsEnable field field-disabled" name="{{$df->id}}" id="date{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" value="" onblur="fieldOnBlurFunction(this)" placeholder="dd-mm-yyyy" style="width: 150px" disabled>
                                                    @endif
                                                @elseif($df->rule_type=="email")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <input type="email" class="form-control clsEnable field field-disabled" name="{{$df->id}}" id="email{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" value="{{ $singleApplications[$my_field_id] }}" onblur="fieldOnBlurFunction(this)" style="width: 180px" disabled>
                                                    @else
                                                        <input type="email" class="form-control clsEnable field field-disabled" name="{{$df->id}}" id="email{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" value="" onblur="fieldOnBlurFunction(this)" style="width: 180px" disabled>
                                                    @endif
                                                @elseif($df->field_type == "textarea")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <textarea rows="2" class="txtuppercase form-control clsEnable field field-disabled" name="{{$df->id}}" id="textarea{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" onblur="fieldOnBlurFunction(this)" style="width: 180px" disabled>{{ $singleApplications[$my_field_id] }}</textarea>
                                                    @else
                                                        <textarea rows="2" class="txtuppercase form-control clsEnable field field-disabled" name="{{$df->id}}" id="textarea{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" onblur="fieldOnBlurFunction(this)" style="width: 180px" disabled></textarea>
                                                    @endif
                                                @elseif($df->field_type == "select")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <select class="form-control select2 clsEnable field field-disabled" name="{{$df->id}}" id="select{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" style="width: 125px" onchange="changeSelectBoxOptions(this,'{{$df->id}}')" value="{{$singleApplications[$my_field_id]}}" disabled>
                                                            <option value="">select</option>
                                                            @foreach($fieldOptions as $fo)
                                                                @if($df->id==$fo->dynamic_field_id)
                                                                    <option value="{{$fo->id}}" @if($singleApplications[$my_field_id] == $fo->id) selected @endif>{{$fo->option_name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <select class="form-control select2 clsEnable field field-disabled" name="{{$df->id}}" id="select{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" onchange="changeSelectBoxOptions(this,'{{$df->id}}')" style="width: 125px" disabled>
                                                            <option value="">select</option>
                                                            @foreach($fieldOptions as $fo)
                                                                @if($df->id==$fo->dynamic_field_id)
                                                                    <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    @endif
                                                @elseif($df->field_type == "radio")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        @foreach($fieldOptions as $fo)
                                                            @if($df->id==$fo->dynamic_field_id)
                                                                <div class="form-check-inline">
                                                                    <input type="radio" id="dfro{{$fo->id}}{{$df->id}}{{$sl}}" name="dyradio{{$sl}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" class="with-gap radio-col-success clsEnable field field-disabled" onchange="changeRadioOptions(this,'{{$df->id}}')" value="{{$fo->id}}" @if($singleApplications[$my_field_id] == $fo->id) checked @endif disabled>
                                                                    <label class="text-success form-label clsEnable field field-disabled" for="dfro{{$fo->id}}{{$df->id}}{{$sl}}" disabled>
                                                                        {{$fo->option_name}}
                                                                    </label>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        @foreach($fieldOptions as $fo)
                                                            @if($df->id==$fo->dynamic_field_id)
                                                                <div class="form-check-inline">
                                                                    <input type="radio" id="dfro{{$fo->id}}{{$df->id}}{{$sl}}" name="dyradio{{$sl}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" class="with-gap radio-col-success clsEnable field field-disabled" onchange="changeRadioOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                    <label class="text-success form-label clsEnable field field-disabled" for="dfro{{$fo->id}}{{$df->id}}{{$sl}}" disabled>
                                                                        {{$fo->option_name}}
                                                                    </label>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @elseif($df->field_type == "checkbox")
                                                    @php $checkbox_count = 0; @endphp
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        @foreach($fieldOptions as $fo)
                                                            @if($df->id==$fo->dynamic_field_id)
                                                                <input type="checkbox" class="custom-control-input clsEnable field field-disabled"  name="{{$df->id}}" data-group-id="{{ $df->id }}" data-student-id="{{ $singleApplications['student_id'] }}" name="{{$df->id}}[0][{{$checkbox_count}}]" id="dfch{{$fo->id}}{{$df->id}}{{$sl}}" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" @if($singleApplications[$my_field_id] == $fo->id) checked @endif disabled>
                                                                <label for="dfch{{$fo->id}}{{$df->id}}{{$sl}}" class="text-success form-label  clsEnable field field-disabled" disabled>{{$fo->option_name}}</label>
                                                                @php $checkbox_count++; @endphp
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        @foreach($fieldOptions as $fo)
                                                            @if($df->id==$fo->dynamic_field_id)
                                                                <input type="checkbox" class="custom-control-input clsEnable field field-disabled"  name="{{$df->id}}" data-group-id="{{ $df->id }}" name="{{$df->id}}[0][{{$checkbox_count}}]" data-student-id="{{ $singleApplications['student_id'] }}" id="dfch{{$fo->id}}{{$df->id}}{{$sl}}" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                <label for="dfch{{$fo->id}}{{$df->id}}{{$sl}}" class="text-success form-label clsEnable field field-disabled" disabled>{{$fo->option_name}}</label>
                                                                @php $checkbox_count++; @endphp
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @elseif($df->field_type == "file")
                                                    @if(isset($singleApplications[$my_field_id]))
                                                        <div class="">
                                                            <input type="file" class="form-control clsEnable field field-disabled changeFileUpload" name="{{$df->id}}" data-group-id="{{ $df->id }}" data-fieldid="{{$df->id}}" data-student-id="{{ $singleApplications['student_id'] }}" id="{{$df->id}}"  style="width: 225px" disabled>
                                                        </div>
                                                    @else
                                                        <div class="">
                                                            <input type="file" class="form-control clsEnable field field-disabled changeFileUpload" name="{{$df->id}}" data-group-id="{{ $df->id }}" data-fieldid="{{$df->id}}" data-student-id="{{ $singleApplications['student_id'] }}" id="{{$df->id}}" style="width: 225px" disabled>
                                                        </div>
                                                    @endif
                                                @endif

                                            </td>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tr>
                            @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
    </div>

@endsection

@section('custom-script')
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.js"></script>--}}
    {{--<script  src="{{ URL::asset('/static1/js/jquery-lazyload-191.js')}}"></script>--}}
    <script  src="{{ URL::asset('/new_UI/js/academic_header.js')}}"></script>
    <script  src="{{ URL::asset('/new_UI/js/delete_application.js')}}"></script>
    <script>
        var path = "{{ route('search-students-application') }}";

        $( "#search" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            console.log(data);
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        function loadImage(url,id) {
            console.log(url);
            $('#photo'+id).attr('src',url);
        }

        window.onload   =   function(){
            console.log('onload');
            var photourl;

            @foreach($applications as $singleApplications)
                photourl    =   "{{$singleApplications['photo_thumbnail']}}"
            photoid    =   "{{$singleApplications['id']}}"
            $('#photo'+photoid).attr('src',photourl);
            @endforeach

            function loadImage(url,id) {
                console.log(url);
                $('#photo'+id).attr('src',url);
            }
            var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
            var dayNames= ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"]

// Create a newDate() object
            var newDate = new Date();
            // Extract the current date from Date object
            newDate.setDate(newDate.getDate());
// Output the day, date, month and year
            $('#header_Date').html(dayNames[newDate.getDay()] + " " + newDate.getDate() + ' ' + monthNames[newDate.getMonth()] + ' ' + newDate.getFullYear());
            clock();
            function clock() {
                var now = new Date();
                var TwentyFourHour = now.getHours();
                var hour = now.getHours();
                var min = now.getMinutes();
                var sec = now.getSeconds();
                var mid = 'pm';
                if (min < 10) {
                    min = "0" + min;
                }
                if (sec < 10) {
                    sec = "0" + sec;
                }
                if (hour > 12) {
                    hour = hour - 12;
                }
                if(hour==0){
                    hour=12;
                }
                if(TwentyFourHour < 12) {
                    mid = 'am';
                }
                document.getElementById('currentTime').innerHTML =     hour+':'+min+':'+sec +' '+mid ;
                setTimeout(clock, 1000);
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
            let type     =   $(this).data('type');
            axios({
                method  : 'patch',
                url     : "{{route('update-user-status')}}",
                data  : {
                    unique_id  :  unique_id,
                    status     :   status,
                    type        :   type,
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

        $('.view-all').change(function(){
            console.log('aa');
            if ($(this).is(":checked")) {
                $('.allteacher').prop('hidden',false);
                $(".allteacher").show();
                $(".activeteacher").hide();
            } else {
                $(".allteacher").hide();
                $('.allteacher').prop('hidden',true);
                $(".activeteacher").show();
            }
        });

        $('.enableEdit').change(function(){
            console.log('aa');
            if ($(this).is(':checked')) {
                $('.enableEdit').prop('checked', true);
                $('.clsEnable').prop('disabled',false);
                $('.clsEnable').removeClass('field-disabled');
            }
            else{
                $('.enableEdit').prop('checked', false);
                $('.clsEnable').prop('disabled',true);
                $('.clsEnable').addClass('field-disabled');
            }
        });

        $('.changeFileUpload').on('change',function() {
                if(confirm("Do you want to submit?")) {
                    fieldID = $(this).data('fieldid');
                    var student_id = $(this).data('student-id')
                    //alert(student_id);
                    console.log(fieldID)
                    var postData = new FormData();
                    postData.append('field_value', this.files[0]);
                    postData.append('type', "file");
                    postData.append('student_id', student_id);
                    postData.append('field_id', fieldID);
                    postData.append('_token', $('#token').val());
                    {{--                "_token"        :   "{{ csrf_token() }}",--}}
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type: "POST",
                        url: "{{route('field-value-update-student-file')}}",
                        // dataType    :   "json",
                        enctype: 'multipart/form-data',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: postData,

                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            var myData = response;
                            if (myData.status == "success") {
                                console.log("successfully");
                                alert(myData.message);
                                location.reload();
                                console.log(myData.message);
                            } else {
                                alert(myData.message);
                                console.log(myData.message);
                            }

                        },
                        error: function () {
                            console.log("error");
                        }
                    })
                }

        });

        $(document).ready(function () {
            $('.student-table').hide();

            $(".student-view-toggle").change(function () {
                if ($(this).is(":checked")) {
                    $('.student-card').hide();
                    $('.student-table').show();
                } else {
                    $('.student-card').show();
                    $('.student-table').hide();
                }
            });
        });

        function fieldOnBlurFunction(xx,label_name) {
            if ($(xx).val()!=""){
                console.log(xx,label_name);
                var fieldValue      =   $(xx).val();
                var fieldID         =   $(xx).data('group-id')
                var student_id      =   $(xx).data('student-id')

                $(xx).addClass('group-name-disabled')
                $.ajax({
                    method      :   "PUT",
                    url         :   "{{route('field-value-update-student')}}",
                    dataType    :   "json",
                    data        :   {
                        student_id      :   student_id,
                        field_id        :   fieldID,
                        field_value     :   fieldValue,
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successfully");
                        console.log(response);
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html(label_name+" Update Successfull");
                        $("#message").fadeOut(3000);
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }
        }

        function changeSelectBoxOptions(xx,dfid,prevVal){

            let prevUndefined   =   true;
            var student_id      =   $(xx).data('student-id')
            if (prevVal){
                //console.log(prevVal);
                prevUndefined   =   false;
            }
            else {
                //console.log('not');
                prevUndefined   =   true;
            }
            let myVal   =   $(xx).val();
            if (prevVal!==myVal) {
                //console.log(prevUndefined);
                let abiDoIt =   false;
                if ((!prevUndefined)){
                    abiDoIt =   true;
                }
                if ((prevUndefined)&&(myVal!=="")){
                    abiDoIt =   true;
                }
                if (abiDoIt){
                    //console.log(myVal,dfid);
                    var url = "{{route('change-select-box-option-student')}}";
                    $.post(url, {
                            dynamicFieldID: dfid,
                            fieldOption: myVal,
                            studentID:student_id,
                            _token: "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status == "'success") {
                                alert(data.message);
                                //console.log(data.message);
                            } else {
                                //console.log(data.message);
                                alert(data.message)
                            }
                        });
                }
            }
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var student_id = $(xx).data('student-id')
            var url     =   "{{route('change-radio-option-student')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    studentID           :   student_id,
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {
                    if(data.status==="success"){
                        alert('success')
                    }
                });
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var student_id = $(xx).data('student-id')
            var url     =   "{{route('change-check-box-option-student')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    studentID           :   student_id,
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {

                });
        }
    </script>

@endsection
