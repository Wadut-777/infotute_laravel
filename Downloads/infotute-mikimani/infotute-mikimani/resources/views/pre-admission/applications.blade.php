@extends('layouts.UI.master')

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
            <div class="page-header">
                <h4 class="page-title">Pre Admission Applications</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </div>

            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{'pre-admission-applications'}}" method="get">
                                <div class="form-group">
                                    <label>Academic Session</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <select name="mysession" class="select2 w-100 select2-show-search">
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
                                    <label for="">Unique Id</label>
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
                    <div class="col-lg-3" id="myApplication{{$singleApplications['id']}}">
                        <div class="card item-card">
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
                                    {{--<div class="cardtitle">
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
                                    <span>{{$singleApplications->status}}</span>--}}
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
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/delete_application.js')}}"></script>
@endsection
