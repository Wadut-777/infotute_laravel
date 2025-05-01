{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Student Management
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
@endsection

@section('main-content')

    <div class="container">
        <h4 style="margin-top: 30px">Applications</h4>
        <div class="row">
            <div class="col-sm-12">
                <ul class="list-group">
                    @foreach($applications as $singleApplications)

                        <li class="list-group-item">
                            <div class="media">
                                <a href="" class="pull-left">
                                    @foreach($staffPhotos as $sPo)
                                        @if($sPo->user_id==$singleApplications->id)
                                            <img src="{{URL::asset('storage/staff/'.$sPo->value)}}" width="100px" height="100px">
                                        @endif
                                    @endforeach

                                </a>
                                <div class="media-body">
                                    <span class="media-meta pull-right"></span>
                                    <h4 class="title">
                                        <a href=""></a>
                                        First Name :
                                        @foreach($firstName as $sfn)
                                            @if($sfn->user_id==$singleApplications->id)
                                                {{$sfn->value}}
                                            @endif
                                        @endforeach
                                        Last Name :
                                        @foreach($lastName as $sln)
                                            @if($sln->user_id==$singleApplications->id)
                                                {{$sln->value}}
                                            @endif
                                        @endforeach
                                        <div>
                                            <span class="label label-info">{{$singleApplications->user_identification_no  }}</span>
                                        </div>
                                        {{--<span class="label label-info">{{$singleApplications->status}}</span>--}}
                                    </h4>

                                    <div align="right">
                                        <a href="{{route('detail-staff',$singleApplications->id)}}"> <p class="pull-right"><span class="label label-success">View</span></p>
                                    </a>
                                    </div>

                                    <p class="summary">Applied On: {{\Carbon\Carbon::parse($singleApplications->created_at)->format('d-m-Y')}}</p>

                                    <div align="right">
                                        <p class="pull-right"><span class="label label-success">SMS</span></p>
                                    </div>

                                    <p class="summary"><span class="glyphicon glyphicon-envelope">Phone :
                                            @foreach($emails as $pe)
                                                @if($pe->user_id==$singleApplications->id)
                                                    {{$pe->value}}
                                                @endif
                                            @endforeach
                                        </span></p>

                                    <div align="right">
                                        <p class="pull-right"><span class="label label-success">Email</span></p>
                                    </div>

                                    <p class="summary"><span class="glyphicon glyphicon-phone">Email :
                                        @foreach($phoneNumbers as $pe)
                                            @if($pe->user_id==$singleApplications->id)
                                                {{$pe->value}}
                                            @endif
                                        @endforeach
                                        </span></p>
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div align="right">
                                                <a href="{{route('manage-roles-permissions',["staff",$singleApplications->id])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </li>

                    @endforeach
                </ul>
            </div>
        </div>

    </div>

@endsection

@section('custom-script')




@endsection
