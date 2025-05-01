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
        .tooltip-toggle::before {
             width: 150px;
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
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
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
                            <a href="{{route('Admission-Applications')}}">Home</a>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-8 be-3 border-success">
                            <form action="{{route('Admission-Applications')}}" method="get">
                                {{--@if($show<>0)
                                    <div class="text-right">
                                        <a href="{{route('Admission-Applications')}}">Home</a>
                                    </div>
                                @endif--}}
                                <div class="row">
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
                <div class="box-controls pull-right">
                    <label class="switch switch-border switch-success mt-2 p-1">
                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                        <span class="switch-indicator"></span>
                        <span class="switch-description"></span>
                    </label>
                    <span class="margin-adjustment me-1">View All</span>
                </div>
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
                                        <a><i class="fa fa-eye text-success RetrievePendingFees"  data-bs-toggle="modal" data-bs-target="#TcDisable" data-id="{{$singleApplications['id']}}" data-sess-id="{{$selectedSessId}}" data-unique-id="{{$singleApplications['id_no']}}"></i></a>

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
                                    <a href="{{route('student-home',[$singleApplications['id'],$selectedSessId])}}" class="btn btn-warning btn-sm"> <i class="fa fa-arrow-right"></i> </a>
                                </div>
                            </div>
                            <div class="progress progress-xs m-0">
                                <div class="progress-bar progress-bar-warning progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 100%" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Attendance : 80%">
                                    <span class="sr-only">60% Complete (warning)</span>
                                </div>
                            </div>
                            <div class="modal fade" id="TcDisable" tabindex="-1" role="dialog"  aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                     {{--<form method="post" action="{{route('add-level')}}">
                                         @csrf--}}
                                    <div class="modal-content">
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Modal</h4>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                            </button>

                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label class="text-success form-label">Previous Fees Pending</label>
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="text-success form-label" id="prev_amount"></label>
                                                    </div>
                                                    <div class="col-2 showPrev">
                                                        <a class="tooltip-toggle" data-tooltip="delete invoices"><i class="fa fa-trash text-danger DeletePendingFees"  data-sess-id="{{$selectedSessId}}" data-type="prev"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label class="text-success form-label">Upcoming Fees Pending</label>
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="text-success form-label" id="up_amount"></label>
                                                    </div>
                                                    <div class="col-2 showUp">
                                                        <a class="tooltip-toggle" data-tooltip="delete invoices"><i class="fa fa-trash text-danger DeletePendingFees"  data-sess-id="{{$selectedSessId}}" data-type="upcoming"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <span>Status : {{$singleApplications['status']}}</span> <br>
                                            <li style="list-style-type: none;" class="dropdown">
                                                <span class="btn btn-primary-light" data-status="{{$singleApplications['status']}}" data-bs-toggle="dropdown" {{--@if($singleApplications['status']=="active") class="fa fa-eye  text-success" @else class="fa fa-eye-slash text-danger" @endif--}} id="user{{ $singleApplications['id_no'] }}">Update Status</span>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item clsStudent" data-sess={{$selectedSessId}} data-key="enable"  data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="tc">TC</a>
                                                    <a class="dropdown-item clsStudent" data-sess={{$selectedSessId}} data-key="enable"  data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="dropout">DropOut</a>
                                                    {{--                                                <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" data-type="absconding">Absconding</a>--}}
                                                    <a class="dropdown-item clsStudent" data-sess={{$selectedSessId}} data-key="enable"   data-student="{{ $singleApplications['id_no'] }}" data-value="{{$singleApplications['id']}}" data-user="student" @if($singleApplications['status']=="active") data-status="deactive" @else data-status="active" @endif @if($singleApplications['status']=="active") data-type="deactive" @else data-type="active" @endif>@if($singleApplications['status']=="active") Deactive @else Active @endif</a>
                                                </div>
                                            </li>
                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <div class="modal-footer">
                                                {{--<button type="submit" class="btn btn-primary">Save</button>--}}
                                                <input type="hidden" name="std_id" id="std_id">
                                                <input type="hidden" name="unique_id" id="unique_id">
                                                <input type="hidden" name="sess_id" id="sess_id">
                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                   {{-- </form>--}}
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
                                                <i data-status="{{$singleApplications['status']}}" data-bs-toggle="dropdown" @if($singleApplications['status']=="active") class="fa fa-eye  text-success" @else class="fa fa-eye-slash text-danger" @endif id="user{{ $singleApplications['id_no'] }}"></i>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item clsStudent" data-sess={{$selectedSessId}} data-key="enable"  data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="tc">TC</a>
                                                    <a class="dropdown-item clsStudent" data-sess={{$selectedSessId}} data-key="enable"  data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}"  data-type="dropout">DropOut</a>
                                                    {{--                                                <a class="dropdown-item clsStudent" data-value="{{$singleApplications['id']}}" data-user="student" data-status="{{$singleApplications['status']}}" data-student="{{ $singleApplications['id_no'] }}" data-type="absconding">Absconding</a>--}}
                                                    <a class="dropdown-item clsStudent" data-sess={{$selectedSessId}} data-key="enable"   data-student="{{ $singleApplications['id_no'] }}" data-value="{{$singleApplications['id']}}" data-user="student" @if($singleApplications['status']=="active") data-status="deactive" @else data-status="active" @endif @if($singleApplications['status']=="active") data-type="deactive" @else data-type="active" @endif>@if($singleApplications['status']=="active") Deactive @else Active @endif</a>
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
                                        <a href="{{route('student-home',[$singleApplications['id'],$selectedSessId])}}" class="btn btn-warning btn-sm"> <i class="fa fa-arrow-right"></i> </a>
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
            /*let unique_id  =   $(this).data('student');*/
            let status     =   $(this).data('status');
            let type       =   $(this).data('type');
            let key        =   $(this).data('key');
            let value      =   $(this).data('value');
            let std_id     =   $("#std_id").val();
            let unique_id     =   $("#unique_id").val();
            let sess_id       =   $("#sess_id").val();
            axios({
                method  : 'patch',
                url     : "{{route('update-user-status')}}",
                data  : {
                    unique_id  :  unique_id,
                    status     :   status,
                    type       :   type,
                    std_id     :   std_id,
                    sess_id    :   sess_id,
                    key        :   key,
                    value        :   value,
                },
            })
                .then(function (response) {
                    if (response.data.status=="success"){
                        $('#TcDisable').modal('hide');
                        $(".modal-backdrop").hide();
                        $('#myApplication'+std_id).remove();
                        $('#user'+unique_id).removeClass();
                        $('#user'+unique_id).data('status',response.data.login_status);
                        if(response.data.login_status=="active"){
                            $('#user'+unique_id).addClass('fa fa-eye clsStudent text-success');
                        }
                        else{
                            $('#user'+unique_id).addClass('fa fa-eye-slash clsStudent text-danger');
                        }
                    }
                    else if (response.data.status=="error"){
                        alert(response.data.message);
                    }
                })
                .catch(function (error) {

                });
        });

        $('.enableEdit').change(function(){
            console.log('aa');
            if ($(this).is(":checked")) {
                $('.allteacher').prop('hidden',false);
                /*   $(".allteacher").show();*/
                $(".activeteacher").hide();
            } else {
                //    $(".allteacher").hide();
                $('.allteacher').prop('hidden',true);
                $(".activeteacher").show();
            }
        });

        $('#acc_sess').change(function () {
            var aid = $("#acc_sess").val();
            var url = "retrieve-Class";

            $.get(url, {SessionId  :  aid}, function (response) {
                console.log(response.allClass);
                $('#clas').empty();
                // $('#subject').empty();
                $('#clas').append('<option value="" selected disabled hidden>Select a Class</option>');
                $.each(response.allClass, function (index, clsObj) {
                    $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>')
                });
            })
        });

        $('.RetrievePendingFees').click(function () {
            let id = $(this).data('id');
            let sess_id = $(this).data('sess-id');
            let unique_id = $(this).data('unique-id');
            console.log(id,sess_id);

            axios({
                method  : 'patch',
                url     : "{{route('retrieve-pending-fees-amount')}}",
                data  : {
                    sess_id    :  sess_id,
                    id         :  id,
                    unique_id  :  unique_id
                },
            })
                .then(function (response) {
                    var mydata  =   response.data;
                    if (mydata.status=="success") {
                        $('#prev_amount').text(mydata.rem_amt_prev);
                        $('#up_amount').text(mydata.rem_amt_upcoming);
                        $('#std_id').val(mydata.student_id);
                        $('#sess_id').val(mydata.sess_id);
                        $('#unique_id').val(mydata.unique_id);
                        if(mydata.rem_amt_prev == 0){
                            $('.showPrev').hide();
                        }
                        if(mydata.rem_amt_upcoming == 0){
                            $('.showUp').hide();
                        }
                    }
                })
                .catch(function (error) {

                });
        });

        $('.DeletePendingFees').click(function () {
            let std_id = $("#std_id").val();
            let sess_id = $(this).data('sess-id');
            let type = $(this).data('type');
            console.log(std_id,sess_id);

            axios({
                method  : 'delete',
                url     : "{{route('delete-all-pending-fees')}}",
                data  : {
                    sess_id    :  sess_id,
                    std_id     :  std_id,
                    type       :  type,
                },
            })
                .then(function (response) {
                    var mydata  =   response.data;
                    if (mydata.status=="success") {
                        $('#prev_amount').text(mydata.prev_amount);
                        $('#up_amount').text(mydata.up_amount);
                    }
                })
                .catch(function (error) {

                });
        });

    </script>

@endsection
