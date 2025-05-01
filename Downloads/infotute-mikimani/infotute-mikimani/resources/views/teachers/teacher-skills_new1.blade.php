@extends('layouts_new.master')
@section('title')
    Teacher's Skills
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
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Teachers Applications</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Teachers</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Skills</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('teachers.side_profile_menu_new')
                </div>

                <div class="col-xl-9 mt-2">
                    @include('teachers.teacher-topbar')
                    <div class="col-sm-6 col-lg-6 mt-2">
                        <form action="{{route('teacher-skills-new',[$teacherDetails['id']])}}" method="get">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Unique Id/Name/Phone Number</label>
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" name="unique_id" value="" class="typeahead form-control search_teacher" required>
                                    </div>
                                    <div class="col-md-4">
                                        <button class="btn btn-primary">Retrieve</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="box-body">
                                <div class="col-xl-12 col-12">
                                    <div class="box" >
                                        <div class="card-header">
                                            <span style="font-weight: bold">Teacher's Skill for </span><span style="font-size: large">{{$user_details->first_name}} {{$user_details->last_name}}</span>
                                        </div>
                                        <div class="card-body">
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
                                                        <div align="right" style="margin-top: 1%">
                                                            <input type="submit" value="Reload" class="btn btn-primary">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-body">
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#copyModel"> Copy </button>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row">
                                                    @foreach($allCapableClasses as $singleCapableClasses)
                                                            <div class="col-4">
                                                                <span style="font-weight: bold;display: block; margin-top: 2%">{{$singleCapableClasses->name}}( {{$singleCapableClasses->code}} )</span>
                                                                @foreach($classSubjects as $singleSubject)
                                                                    @php
                                                                        $check=0;
                                                                        $check2=0;
 @endphp
                                                                    @if($singleSubject->classId==$singleCapableClasses->class_id)
                                                                        @foreach($capableSubjects as $singleCapableSubjects)
                                                                            @if(($singleCapableSubjects->subject_id==$singleSubject->subId)&&($singleCapableSubjects->class_id==$singleCapableClasses->class_id))
                                                                                @php $check =   1; @endphp
                                                                            @endif
                                                                        @endforeach
                                                                            <span class="form-group" style="margin-left: 1%">
                                                          @if($check==1)
                                                                                    <div class="form-check form-check-inline" style="margin-top: 2%">
                                                                  <input class="form-check-input filled-in chk-col-success" type="checkbox" id="'{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}'" onclick="assignSubject('{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}')" checked>
                                                                <label class="form-check-label" for="'{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}'" @if($singleSubject->subject_type=="Core")
                                                                @elseif($singleSubject->subject_type=="MIL") style="color: #cf5ce4;"
                                                                       @else style="color: #28afd0;"
                                                                    @endif>{{$singleSubject->subName}}</label>

                                                            </div>
                                                                                    @php
                                                                                        $section = \App\models\Section::where(['classid' => $singleSubject->classId])->get();
                                                                                    @endphp

                                                                                    @foreach($section as $sec)
                                                                                        @php
                                                                                        $allCapableSection = \App\models\Teacher\TeacherSectionCapable::where(['section_id' => $sec->id])->first();
                                                                                        @endphp
                                                                                   {{-- @if($allCapableSection<>null)
                                                                                        @if(($singleCapableSubjects->subject_id==$singleSubject->subId)&&($allCapableSection->section_id==$sec->id)&&($singleCapableSubjects->class_id==$singleCapableClasses->class_id))
                                                                                            @php $check2 =   1; @endphp
                                                                                        @endif
                                                                                        @endif--}}
                                                                                        <div class="form-check " style="margin-top: 2%;  margin-left: 8%">


                                                                  <input class="form-check-input filled-in chk-col-success" type="checkbox" id="'{{$singleSubject->subId}}','{{$sec->id}}','{{$singleCapableClasses->class_id}}'" onclick="assignSection('{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}','{{$sec->id}}')"  @if(\App\Services\MyHelper::checkSectionCapable($user_details->id, $singleSubject->subId, $sec->id)) checked @endif>
                                                                <label class="form-check-label" for="'{{$singleSubject->subId}}','{{$sec->id}}','{{$singleCapableClasses->class_id}}'" >{{$sec->name}}</label>

                                                            </div>
                                                                                    @endforeach
                                                                                @elseif($check==0)
                                                                                    <div class="form-check form-check-inline" style="margin-top: 2%">
                                                                 <input class="form-check-input filled-in chk-col-success" type="checkbox" id="'{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}'" onclick="assignSubject('{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}')">
                                                                 <label class="form-check-label" for="'{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}'" @if($singleSubject->subject_type=="Core")
                                                                 @elseif($singleSubject->subject_type=="MIL") style="color: #cf5ce4;"
                                                                        @else style="color: #28afd0;"
                                                                     @endif>{{$singleSubject->subName}}</label>

                                                            </div>
                                                                                    @php
                                                                                        $section = \App\models\Section::where(['classid' => $singleSubject->classId])->get();
                                                                                    @endphp
                                                                                    @foreach($section as $sec)
                                                                                        <div class="form-check " style="margin-top: 2%;  margin-left: 8%">
                                                                  <input class="form-check-input filled-in chk-col-success" type="checkbox" id="'{{$singleSubject->subId}}','{{$sec->id}}','{{$singleCapableClasses->class_id}}'" onclick="assignSection('{{$singleSubject->subId}}','{{$singleCapableClasses->class_id}}','{{$sec->id}}')" @if(\App\Services\MyHelper::checkSectionCapable($user_details->id, $singleSubject->subId, $sec->id)) checked @endif>
                                                                <label class="form-check-label" for="'{{$singleSubject->subId}}','{{$sec->id}}','{{$singleCapableClasses->class_id}}'" >{{$sec->name}}</label>

                                                            </div>
                                                                                    @endforeach
                                                                                @endif
                                                    </span>
                                                                    @endif
                                                                @endforeach
                                                                </div>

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

                                                    @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="copyModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Copy</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="border-radius: 100%;"></button>

                        </div>
                        <form method="post" action="{{route('save-copy-teacher-skill')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group ui-front">
                                    <span style="color: #FF0000">* </span><label class="text-success form-label">Copy From</label>
                                    <input type="text" class="typeahead form-control" id="search_teacher_copy_from" name="copyFrom" required>
                                </div>
                                {{--<div class="form-group ui-front">
                                    <span style="color: #FF0000">* </span><label class="text-success form-label">Copy To</label>
                                    <input type="text" class="typeahead form-control" id="search_teacher_copy_to" name="copyTo" required>
                                </div>--}}

                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <input  type="hidden" name="user_id" value="{{$user_id}}">
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                       </form>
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
        $(function() {
            $('#home').removeClass("active show");
            $('#skill').addClass("active show");
        })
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

        var path = "{{ route('search-teachers') }}";

        $( ".search_teacher" ).autocomplete({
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
                $('.search_teacher').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        var path = "{{ route('search-teachers') }}";

        $( "#search_teacher_copy_from" ).autocomplete({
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
                $('#search_teacher_copy_from').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        var path = "{{ route('search-teachers') }}";

        $( "#search_teacher_copy_to" ).autocomplete({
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
                $('#search_teacher_copy_to').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        function assignSection(subId,clsId,SecId) {
            console.log(subId);
            console.log({{$tid}});
            $.ajax({
                method      :   'post',
                url         :   '{{route('save-teacher-section-capable',$tid)}}',
                dataType    :   'json',
                data        :
                    {
                        subjectId   :   subId,
                        classId     :   clsId,
                        SecId       :   SecId,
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
    </script>
@endsection

