@extends('layouts.master1')
@section('title')
    Student Management
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
@endsection
@section('main-content')
    <div class="container">
        <div class="card" style="margin-top: 2%">
            <div class="card-header">
                <span style="font-weight: bold">Applications</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <ul class="list-group">
                            @foreach($applications as $singleApplications)
                                <li class="list-group-item">
                                    <div class="media">
                                        <a href="" class="pull-left">
                                            <img src="" width="100px" height="100px">
                                        </a>
                                        <div class="media-body">
                                            <span class="media-meta pull-right"></span>
                                            <h4 class="title">
                                                <a href=""></a>
                                                @foreach($studentFirstName as $sfn)
                                                    @if($sfn->student_id==$singleApplications->id)
                                                        {{$sfn->value}}
                                                    @endif
                                                @endforeach
                                                @foreach($studentLastName as $sln)
                                                    @if($sln->student_id==$singleApplications->id)
                                                        {{$sln->value}}
                                                    @endif
                                                @endforeach
                                                <span class="label label-info">{{$singleApplications->roll_no  }}</span> Source: {{$singleApplications->source}}
                                                {{--<span class="label label-info">{{$singleApplications->status}}</span>--}}
                                            </h4>

                                            <div align="right">
                                                <a href="{{route('detail-student',$singleApplications->id)}}"> <p class="pull-right"><span class="label label-success">View</span></p>
                                                </a>
                                            </div>

                                            <p class="summary">Applied for:{{$singleApplications->cName}}({{$singleApplications->name}}) &nbsp;&nbsp;&nbsp;Applied On: {{$singleApplications->created_at}}</p>

                                            <div align="right">
                                                <p class="pull-right"><span class="label label-success">SMS</span></p>
                                            </div>

                                            <p class="summary">
                                                <span class="glyphicon glyphicon-envelope"> :
                                                    @foreach($studentEmails as $pe)
                                                        @if($pe->student_id==$singleApplications->id)
                                                            {{$pe->value}}
                                                        @endif
                                                    @endforeach
                                                </span>
                                            </p>

                                            <div align="right">
                                                <p class="pull-right"><span class="label label-success">Email</span></p>
                                            </div>

                                            <p class="summary">
                                                <span class="glyphicon glyphicon-phone" > :
                                                    @foreach($studentPhoneNumbers as $pe)
                                                       @if($pe->student_id==$singleApplications->id)
                                                           {{$pe->value}}
                                                       @endif
                                                    @endforeach
                                                </span>
                                            </p>
                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <div align="right">
                                                        <a href="{{route('manage-roles-permissions',["student",$singleApplications->id])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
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
        </div>

    </div>

@endsection

@section('custom-script')




@endsection
