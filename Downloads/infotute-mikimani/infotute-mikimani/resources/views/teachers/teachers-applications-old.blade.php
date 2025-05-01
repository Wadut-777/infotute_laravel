{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Teacher Application(s)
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
                    @foreach($allTeachers as $singleTeachers)

                        <li class="list-group-item">
                            <div class="media">
                                <a href="" class="pull-left">
                                    <img src="" width="100px" height="100px">
                                </a>
                                <div class="media-body">
                                    <span class="media-meta pull-right"></span>
                                    <h4 class="title">
                                        <a href=""></a>
                                        @foreach($teachersFirstName as $tfn)
                                            @if($tfn->teacher_ID==$singleTeachers->id)
                                                {{$tfn->value}}
                                            @endif
                                        @endforeach
                                        @foreach($teachersLastName as $tln)
                                            @if($tln->teacher_ID==$singleTeachers->id)
                                                {{$tln->value}}
                                            @endif
                                        @endforeach
                                        <span class="label label-info">{{$singleTeachers->teacher_ID}}</span>
                                        {{--<span class="label label-info">{{$singleApplications->status}}</span>--}}
                                    </h4>

                                    <a href="#">
                                        <a href="{{route('detail-teacher',$singleTeachers->id)}}"> <p class="pull-right"><span class="label label-success">View</span></p></a>
                                    </a>

                                    <p class="summary">&nbsp;&nbsp;&nbsp;Applied On: {{$singleTeachers->created_at}}</p>

                                    <a href="">
                                        <p class="pull-right"><span class="label label-success">SMS</span></p>
                                    </a>

                                    <p class="summary"><span class="glyphicon glyphicon-envelope"> :
                                            @foreach($teacherEmails as $pe)
                                                @if($pe->teacher_id==$singleTeachers->id)
                                                    {{$pe->value}}
                                                @endif
                                            @endforeach
                                        </span></p>

                                    <a href="">
                                        <p class="pull-right"><span class="label label-success">Email</span></p>
                                    </a>

                                    <p class="summary"><span class="glyphicon glyphicon-phone" > :
                                            @foreach($teacherPhoneNumbers as $pe)
                                                @if($pe->teacher_id==$singleTeachers->id)
                                                    {{$pe->value}}
                                                @endif
                                            @endforeach
                                        </span></p>
                                    @can('roles-permissions-write')
                                        <div align="right">
                                            <a href="{{route('manage-roles-permissions',["teacher",$singleTeachers->id])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
                                        </div>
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
