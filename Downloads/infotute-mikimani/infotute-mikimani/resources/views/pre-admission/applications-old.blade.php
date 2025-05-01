{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Pre-Admission Application's
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
@endsection

@section('main-content')
    <div class="container-fluid">

        <div class="card" style="margin-top: 1%">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="{{'pre-admission-applications'}}" method="get">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <span>Academic Session</span>
                                        <select name="mysession" class="select2">
                                            @foreach($allSession as $sinSess)
                                                <option value="{{$sinSess->id}}" @if($selectedSessId==$sinSess->id) selected @endif>{{$sinSess->session_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <button class="btn-primary">find</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <span>Applications</span>
            </div>
        </div>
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
                                        <a href=""></a>&emsp;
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
                                        <span class="label label-info">{{$singleApplications->pre_admission_no  }}</span>
                                        <span class="label label-info">{{$singleApplications->status}}</span>
                                    </h4>

                                    <a href="#">
                                        <a href="{{route('detail-pre-admission',$singleApplications->id)}}"> <p class="pull-right"><span class="label label-success">View</span></p></a>
                                    </a>

                                    <p class="summary">Applied for:{{$singleApplications->cName}}({{$singleApplications->name}}) &nbsp;&nbsp;&nbsp;Applied On: {{$singleApplications->created_at}}</p>

                                    <a href="">
                                        <p class="pull-right"><span class="label label-success">SMS</span></p>
                                    </a>

                                    <p class="summary"><span class="glyphicon glyphicon-envelope"> :
                                            @foreach($preEmails as $pe)
                                                @if($pe->pre_admission_id==$singleApplications->id)
                                                    {{$pe->value}}
                                                @endif
                                            @endforeach
                                        </span></p>

                                    <a href="">
                                        <p class="pull-right"><span class="label label-success">Email</span></p>
                                    </a>

                                    <p class="summary"><span class="glyphicon glyphicon-phone" > :
                                        @foreach($prePhoneNumbers as $ppn)
                                            @if($ppn->pre_admission_id==$singleApplications->id)
                                                {{$ppn->value}}
                                            @endif
                                        @endforeach
                                        </span></p>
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
