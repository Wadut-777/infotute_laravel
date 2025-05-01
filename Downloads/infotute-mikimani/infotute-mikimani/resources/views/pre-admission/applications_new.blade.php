@extends('layouts_new.master')

@section('title')
    Pre-Admission Applications
@endsection

@section('custom-css')
    <style>
        .form-control[readonly]{
            background-color:red !important;
        }
        /*.select2 {
            width:100%!important;
        }*/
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
                            <a href="javascript:void(0);" class="h3 author-name">Pre Admission Applications</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("pre-admission-form")}}">Pre-Admission</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{'pre-admission-applications'}}" method="get">
                                <div class="form-group">
                                    <label class="text-success form-label">Academic Session</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <select name="mysession" class="form-control select2" style="width: 100%;">
                                                @foreach($allSession as $sinSess)
                                                    <option value="{{$sinSess->id}}" @if($selectedSessId==$sinSess->id) selected @endif>{{$sinSess->session_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-primary">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 border-left">
                            <form action="{{route('search-pre-admission')}}" method="get">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Unique Id</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="" class="form-control" required>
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
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}">
                        <div class="card" style="background-color: lightskyblue;">
                            <div class="card-body position-relative mt-2 mb-2">
                                <div class="position-absolute" style="z-index: 999; top:10px; right:10px;">
                                    <li style="list-style-type: none;" class="dropdown">
                                        <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @can('users-delete')
                                                @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="dropdown-item"><i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="pre-admission"></i>Delete</a>
                                                @endif
                                            @endcan
                                        </div>
                                    </li>
                                </div>
                                <div class="row">
                                    <div class="col-3 col-lg-3 col-xl-3">
                                        <div class="">
                                            <a class="avatar bg-transparent h-auto w-auto " href="#">
                                                <img src="{{$singleApplications['photo_thumbnail']}}" alt="img" class="img-fluid"  style="height:100px; width: 100px;">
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
                                                <span class="badge badge-pill badge-secondary-light">Status : {{$singleApplications['status']}}</span>
                                            </div>
                                            <div>
                                                <img src="{{URL::asset('assets/infotute/barcode_demo.gif')}}" alt="">
                                            </div>
                                            <div>
                                                <span>DOB: {{\Carbon\Carbon::parse($singleApplications['dob'])->format('d-m-Y')}}</span>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-7">
                                        <div class="position-relative">
                                            <span> <b> <b>Name</b>:<span class="tooltip--triangle" data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}" title="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span></b></span>

                                        </div>
                                    </div>
                                    {{--<div class="col-5">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge.png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/badge(1).png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/medal.png')}}" alt="">
                                        <img style="width:1.4rem" src="{{URL::asset('assets/infotute/police-badge.png')}}" alt="">
                                    </div>--}}

                                    <div class="col-6 text-ellipsis">
                                        Application No : {{$singleApplications['id_no']}}
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="mdi mdi-cellphone-android me-1"></i>
                                        <span class="tooltip--triangle" data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['phone']}}" title="{{$singleApplications['phone']}}">{{$singleApplications['phone']}}</span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        <i class="mdi mdi-email me-1"></i>
                                        <span class="tooltip--triangle" data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['email']}}" title="{{$singleApplications['email']}}">{{$singleApplications['email']}}</span>
                                    </div>
                                    <div class="col-6 text-ellipsis">
                                        @foreach($singleApplications['admission'] as $adm)
                                            Course: <span class="badge badge-pill badge-success">{{$adm}}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="position-absolute" style="bottom:0; right:0px;">
                                    @if($singleApplications['status']<>"Not Submitted")
                                        <a href="{{route('detail-pre-admission',$singleApplications['id'])}}" class="btn btn-warning btn-sm"> <i class="fa fa-arrow-right"></i> </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{--  <div class="card item-card">
                            <div class="card-body pb-0">
                                <div class="text-center">
                                    <img src="{{$singleApplications['photo']}}" alt="img" class="img-fluid"  style="height:190px">
                                </div>
                                <div class="card-body">
                                    <p style="text-align: center"> <b>Application No</b>: {{$singleApplications['id_no']  }}</p>
                                    <p class="card-text">
                                        <b>Name</b>:<span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span>
                                        <br>
                                        <b>Phone No</b>:<span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['phone']}}">{{$singleApplications['phone']}}</span>

                                        &nbsp;<br>
                                        <b>Email</b>:
                                        <span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['email']}}">{{$singleApplications['email']}}</span>
                                        <br>
                                        <b>Course </b> :
                                        @foreach($singleApplications['admission'] as $adm)
                                            <span class="badge badge-pill badge-secondary">{{$adm}}</span>
                                        @endforeach
                                        <br>
                                        <b>Status </b>:
                                        {{$singleApplications['status']}}
                                        <br>
                                        <b>Points Secured </b>:
                                        {{$singleApplications['points_secured']}}
                                        <br>
                                    </p>
                                    --}}{{--<div class="cardtitle">
                                        <span>
                                            {{$singleApplications->pre_admission_no  }}
                                        </span>
                                        <span style="font-size:14px">
                                            @foreach($preFirstName as $tfn)
                                                @if($tfn->pre_admission_id==$singleApplications->id)
                                                    {{$tfn->value}}
                                                @endif
                                            @endforeach
                                            @foreach($preLastName as $tln)
                                                @if($tln->pre_admission_id==$singleApplications->id)
                                                    {{$tln->value}}
                                                @endif
                                            @endforeach
                                        </span>
                                        <a>
                                            @foreach($preEmails as $pe)
                                                @if($pe->pre_admission_id==$singleApplications->id)
                                                    {{$pe->value}}
                                                @endif
                                            @endforeach
                                        </a>
                                    </div>


                                    <div class="cardprice">
                                        <span>
                                            @foreach($prePhoneNumbers as $ppn)
                                                @if($ppn->pre_admission_id==$singleApplications->id)
                                                    {{$ppn->value}}
                                                @endif
                                            @endforeach
                                        </span>
                                    </div>
                                    <span>{{$singleApplications->status}}</span>--}}{{--
                                </div>

                            </div>
                            <div class="text-center border-top">
                                <a href="{{route('detail-pre-admission',$singleApplications['id'])}}" class="btn btn-default btn-sm mt-4 mb-4"> View More</a>
                                @can('users-delete')
                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="pre-admission"></i>
                                    @endif
                                @endcan
                            </div>
                        </div>--}}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/new_UI/js/delete_application.js')}}"></script>
@endsection
