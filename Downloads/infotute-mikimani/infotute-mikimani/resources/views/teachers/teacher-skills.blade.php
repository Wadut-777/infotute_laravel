@extends('layouts.UI.master')
@section('title')
    Teacher's Skill
@endsection
@section('custom-css')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .red {
            color: red;
        }
        .group-name-disabled {
            border: none;
            padding-left: 7px;
        }
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

        * {
            box-sizing: border-box;
        }

        /* Create two equal columns that floats next to each other */
        .column {
            float: left;
            /*width: 50%;*/
            padding: 10px;
            /*height: 300px;*/
        }

        /* Clear floats after the columns */
        .row:after {
            content: "";
            display: table;
            clear: both;
        }

    </style>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />--}}
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="content-area" style="overflow:auto">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Class Time Table</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

            </div>
            @include('teachers.teacher-navbar')
            <div class="card">
                <div class="card-header">
                    <span style="font-weight: bold">Teacher's Skill for </span><span style="font-size: large">{{$user_details->first_name}} {{$user_details->last_name}}</span>
                </div>
                <div class="card-body">
<!--                    <div class="card">
                        <div class="card-body">
                            <label>Elective Subjects:</label>
                            <form action="{{route('save-teacher-skill-elective-subject',$tid)}}" method="post">
                                {{--@csrf
                                <select id="subjects" name="subjects[]" multiple="multiple" class="form-control">
                                    @foreach($electiveSubjects as $singleElectiveSubject)
                                        @php $check =   0; @endphp
                                        @foreach($capableSubjects as $sinCapSub)
                                            @if($singleElectiveSubject->id==$sinCapSub->subject_id)
                                                @php $check =  1; @endphp
                                            @endif
                                        @endforeach
                                        <option value="{{$singleElectiveSubject->id}}" @if($check==1) selected @endif>{{$singleElectiveSubject->name}}</option>
                                    @endforeach--}}
                                </select>
                                <div align="right">
                                    <input type="submit" value="Save" class="btn btn-success">
                                </div>
                            </form>
                        </div>
                    </div>-->

                    <div class="card">
                        <div class="card-body">
                            <label>Class:</label>
                            <form action="{{route('save-teacher-skill',$tid)}}" method="post">
                                @csrf
                                <select id="clas" name="classes[]" multiple="multiple" class="form-control">
                                    @foreach($allClasses as $singleClass)
                                        @php $check =   0; @endphp
                                        @foreach($allTeacherClassCapabilities as $allTeacherSingleClassCapabilities)
                                            @if($allTeacherSingleClassCapabilities->class_id==$singleClass->id)
                                                @php $check =  1; @endphp
                                            @endif
                                        @endforeach
                                        @if($check==1)
                                            <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                        @elseif($check==0)
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <div align="right">
                                    <input type="submit" value="Reload" class="btn btn-primary">
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @foreach($allCapableClasses as $singleCapableClasses)
                                    <div class="col-md-4">
                                        <span style="font-weight: bold;display: block">{{$singleCapableClasses->name}}( {{$singleCapableClasses->code}} )</span>
                                        <div class="row">
                                            @foreach($classSubjects as $singleSubject)
                                                @php $check=0; @endphp
                                                @if($singleSubject->classId==$singleCapableClasses->class_id)
                                                    @foreach($capableSubjects as $singleCapableSubjects)
                                                        @if(($singleCapableSubjects->subject_id==$singleSubject->subId)&&($singleCapableSubjects->class_id==$singleCapableClasses->class_id))
                                                            @php $check =   1; @endphp
                                                        @endif
                                                    @endforeach
                                                    <span class="form-group" style="margin-left: 1%">
                                                        @if($check==1)
                                                            <p>
                                                                <input type="checkbox" checked onclick="assignSubject('{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}')">
                                                                <label for=""
                                                                       @if($singleSubject->subject_type=="Core") style="color: #6772E4;"
                                                                       @elseif($singleSubject->subject_type=="MIL") style="color: #cf5ce4;"
                                                                       @else style="color: #28afd0;"
                                                                       @endif>{{$singleSubject->subName}}</label>
                                                            </p>
                                                        @elseif($check==0)
                                                            <p>
                                                                <input type="checkbox" onclick="assignSubject('{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}')">
                                                                <label
                                                                    @if($singleSubject->subject_type=="Core")style="color: #6772E4;"
                                                                    @elseif($singleSubject->subject_type=="MIL") style="color: #cf5ce4;"
                                                                    @else style="color: #28afd0;;"
                                                                    @endif>{{$singleSubject->subName}}</label>
                                                            </p>
                                                        @endif
                                                    </span>
                                                @endif
                                            @endforeach


                                            {{--@foreach($sections as $singleSections)
                                                @if($singleSections->class_id==$singleCapableClasses->class_id)
                                                    <div class="column" style="background-color:#2bbbab;">
                                                        <h5><b>{{$singleSections->name}}</b></h5>
                                                        @foreach($subjects as $singleSubjects)
                                                            @php $check =   0; @endphp
                                                            @if($singleSubjects->subSectionId==$singleSections->id)
                                                                @foreach($capableSubjects as $singleCapableSubjects)
                                                                    @if($singleCapableSubjects->subject_id==$singleSubjects->subId)
                                                                        @php $check =   1; @endphp
                                                                    @endif
                                                                @endforeach
                                                                @if($check==1)
                                                                    <p><input type="checkbox" checked onclick="assignSubject('{{$singleSubjects->subId}}')"><b>{{$singleSubjects->subName}}</b></p>
                                                                @elseif($check==0)
                                                                    <p><input type="checkbox" onclick="assignSubject('{{$singleSubjects->subId}}')"><b>{{$singleSubjects->subName}}</b></p>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @endforeach--}}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
            crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>--}}
    <script>

        function assignSubject(subId,clsId) {
            console.log(subId);
            console.log({{$tid}});
            $.ajax({
                method      :   'post',
                url         :   '{{route('save-teacher-subject-capable',$tid)}}',
                dataType    :   'json',
                data        :
                {
                    subjectId   :   subId,
                    classId     :   clsId,
                    "_token"    :   '{{csrf_token()}}'
                },
                beforeSend:function () {
                    console.log('before Send');
                },
                success:function (data) {
                    if (data.status=='success'){
                        console.log('success');
                    }
                    else if(data.status=='fail'){
                        console.log('fail');
                    }
                },
                error:function () {
                    console.log('error')
                }
            });
        }

        $(function () {
            $('#clas').select2();
            $('#subjects').select2();
        });
    </script>
@endsection

