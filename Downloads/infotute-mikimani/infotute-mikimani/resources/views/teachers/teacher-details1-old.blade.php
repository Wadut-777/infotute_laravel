@extends('layouts.master1')

@section('title')
    Teachers Details
@endsection

@section('custom-style')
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
    </style>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    @include('layouts.messages')
        <div class="container-fluid">
            @include('teachers.teacher-navbar')
            {{--<div style="padding-left: 10px">
                <div class="tabbable">
                    <ul class="nav nav-tabs wizard">
                        <table width="50%">
                            <tr>
                                <td>View Profile</td>
                                <td><a href="{{route('Teacher-Health-Record',$singleDetail->id)}}">Health Record</a>
                                <td><a href="{{route('teacher-skills',$singleDetail->id)}}">Skills</a>
                            </tr>
                        </table>

                    </ul>
                </div>
            </div>--}}
            <div class="card">
                <div class="card-header">
                    <h4>Applicant Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="well">
                                <div style="padding-left: 40px">
                                    <div>
                                        <table>
                                            <tr>
                                                <td>Teacher ID</td>
                                                <td>:</td>
                                                <td>{{$singleDetail->teacher_ID}}</td>
                                            </tr>
                                        </table>
                                        @foreach($dynamicGroup as $dg)
                                            <table>
                                                <tr>
                                                    <td><b>{{$dg->group_name}}</b></td><td></td><td></td>
                                                </tr>
                                                @php $done=0; @endphp
                                                @foreach($allDynamicFields as $df)
                                                    @if($df->dynamic_group_id == $dg->id)
                                                        @php
                                                            $count=0;
                                                        @endphp
                                                        @foreach($details as $singleDetails)
                                                            @if(($df->id==$singleDetails->dfid))
                                                                <tr>
                                                                    @if($done!=$singleDetails->dfid)
                                                                        <td>{{$df->label_name}}</td>
                                                                        <td>:</td>
                                                                    @endif
                                                                    @if(($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                                        <td>
                                                                            @can('teacher-details-write')
                                                                                @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    <input class="group-name-disabled" type="text"
                                                                                           data-group-id="{{ $df->id }}"
                                                                                           onclick="fieldOnClickFunction (this)"
                                                                                           onblur="fieldOnBlurFunction(this)"
                                                                                           value="{{$singleDetails->value}}">
                                                                                @else
                                                                                    <span>{{$singleDetails->value}}</span>
                                                                                @endif
                                                                            @else
                                                                                <span>{{$singleDetails->value}}</span>
                                                                            @endcan
                                                                        </td>
                                                                        @php
                                                                            $count=1;
                                                                        @endphp
                                                                    @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                                        @if(($singleDetails->ftype=="radio"))
                                                                            <td>
                                                                                @can('teacher-details-write')
                                                                                    @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        @foreach($options as $fo)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($singleDetails->foid==$fo->id)
                                                                                                    <input type="radio" checked  name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" >{{$fo->option_name}}
                                                                                                @else
                                                                                                    <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')">{{$fo->option_name}}
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @else
                                                                                        @foreach($options as $fo)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($singleDetails->foid==$fo->id)
                                                                                                    <span>{{$fo->option_name}}</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endif
                                                                                @else
                                                                                    @foreach($options as $fo)
                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                            @if($singleDetails->foid==$fo->id)
                                                                                                <span>{{$fo->option_name}}</span>
                                                                                            @endif
                                                                                        @endif
                                                                                    @endforeach
                                                                                @endcan
                                                                            </td>
                                                                            @php
                                                                                $count=1;
                                                                            @endphp
                                                                        @elseif($singleDetails->ftype=="select")
                                                                            <td>
                                                                                @can('teacher-details-write')
                                                                                    @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')">
                                                                                            <option value="">--Select--</option>
                                                                                            @foreach($options as $fo)
                                                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                                                    @if($singleDetails->foid==$fo->id)
                                                                                                        <option selected value="{{$fo->id}}" >{{$fo->option_name}}</option>
                                                                                                    @else
                                                                                                        <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                                                    @endif
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </select>
                                                                                    @else
                                                                                        @foreach($options as $fo)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($singleDetails->foid==$fo->id)
                                                                                                    <span>{{$fo->option_name}}</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endif
                                                                                @else
                                                                                    @foreach($options as $fo)
                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                            @if($singleDetails->foid==$fo->id)
                                                                                                <span>{{$fo->option_name}}</span>
                                                                                            @endif
                                                                                        @endif
                                                                                    @endforeach
                                                                                @endcan
                                                                            </td>
                                                                            @php
                                                                                $count=1;
                                                                            @endphp
                                                                        @elseif($singleDetails->ftype=="checkbox")
                                                                            @if($done!=$singleDetails->dfid)
                                                                                <td>
                                                                                    @can('teacher-details-write')
                                                                                        @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                            @foreach($options as $fo)
                                                                                                @php
                                                                                                    $flag=0;
                                                                                                @endphp
                                                                                                @foreach($details as $checkDetail)
                                                                                                    @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                                            @if($checkDetail->foid==$fo->id)
                                                                                                                <input type="checkbox" checked  name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                                                                @php
                                                                                                                    $flag=1;
                                                                                                                @endphp
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if(($flag == 0)&&($df->id==$fo->dynamic_field_id))
                                                                                                    <input type="checkbox" name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @else
                                                                                            @foreach($options as $fo)
                                                                                                @foreach($details as $checkDetail)
                                                                                                    @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                                            @if($checkDetail->foid==$fo->id)
                                                                                                                <span>{{$fo->option_name}}</span>
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @else
                                                                                        @foreach($options as $fo)
                                                                                            @foreach($details as $checkDetail)
                                                                                                @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                                                        @if($checkDetail->foid==$fo->id)
                                                                                                            <span>{{$fo->option_name}}</span>
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endforeach
                                                                                    @endcan
                                                                                </td>
                                                                            @endif
                                                                            @php
                                                                                $count=1;
                                                                            @endphp
                                                                        @endif
                                                                        @php
                                                                            $done=$df->id;
                                                                        @endphp
                                                                    @endif
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        @if($count == 0)
                                                            <tr>
                                                                <td>{{$df->label_name}}</td>
                                                                <td>:</td>
                                                                @if($df->ftype=="text")
                                                                    <td>
                                                                        @can('teacher-details-write')
                                                                            @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <input class="group-name-disabled" type="text"
                                                                                       data-group-id="{{ $df->id }}"
                                                                                       onclick="fieldOnClickFunction(this)"
                                                                                       onblur="fieldOnBlurFunction(this)"
                                                                                       value="">
                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @elseif($df->ftype=='textarea')
                                                                    <td>
                                                                        @can('teacher-details-write')
                                                                            @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <textarea class="form-control" cols="3" rows="3" data-group-id="{{ $df->id }}"
                                                                                          onclick="fieldOnClickFunction(this)"
                                                                                          onblur="fieldOnBlurFunction(this)"></textarea>
                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @elseif($df->ftype=='select')
                                                                    <td>
                                                                        @can('teacher-details-write')
                                                                            @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')">
                                                                                    <option value="">--Select--</option>
                                                                                    @foreach($options as $fo)
                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                            <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </select>
                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @elseif($df->ftype=='radio')
                                                                    <td>
                                                                        @can('teacher-details-write')
                                                                            @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                @foreach($options as $fo)
                                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                                        <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')">{{$fo->option_name}}
                                                                                    @endif
                                                                                @endforeach
                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @elseif($df->ftype=='checkbox')
                                                                    <td>
                                                                        @can('teacher-details-write')
                                                                            @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                @foreach($options as $fo)
                                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                                        <input type="checkbox" name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                                    @endif
                                                                                @endforeach
                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @elseif($df->ftype=='file')
                                                                    <td>
                                                                        @can('teacher-details-write')
                                                                            @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <input type="file" class="form-option">
                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @endif
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </table>
                                        @endforeach
                                        <div class="media">
                                            Profile Picture:  &emsp; <img src="" width="150px" height="150px">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section('custom-script')
    {{--<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>--}}
    <script>

        function changeSelectBoxOptions(xx,dfid){
            if($(xx).val()!=""){
                console.log($(xx).val());
                console.log(dfid);
                var url = "{{route('change-select-box-option-teacher')}}";
                $.post(url,{
                        dynamicFieldID:dfid,
                        fieldOption:$(xx).val(),
                        teacherID:{{$singleDetail->id}},
                        _token:"{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }

        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-check-box-option-teacher')}}";
            $.post(url,{
                    dynamicFieldID:dfid,
                    fieldOption:$(xx).val(),
                    teacherID:{{$singleDetail->id}},
                    _token:"{{csrf_token()}}"
                },
                function (data) {

                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-radio-option-teacher')}}";
            $.post(url,{
                    dynamicFieldID:dfid,
                    fieldOption:$(xx).val(),
                    teacherID:{{$singleDetail->id}},
                    _token:"{{csrf_token()}}"
                },
                function (data) {
                    //alert('done')
                    if(data.status==="success") {
                    }
                });
        }

        function fieldOnClickFunction(xx) {
            //console.log({{$singleDetail->id}});
            //console.log($(xx).data('group-id'))
            $(xx).addClass('group-name-disabled')
        }

        function fieldOnBlurFunction(xx) {
            console.log($(xx).val())
            console.log({{$singleDetail->id}})
            console.log($(xx).data('group-id'))
            var fieldValue = $(xx).val();
            var fieldID = $(xx).data('group-id')
            $(xx).addClass('group-name-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('teacher-field-value-update')}}",
                dataType: "json",
                data: {
                    teacher_id:"{{$singleDetail->id}}",
                    field_id:fieldID,
                    field_value: fieldValue,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("successfully");
                    //console.log(response);

                },
                error: function () {
                    console.log("error");
                }
            })
        }
        $(function () {
            $('#saveAsStudent').click(function () {
                //console.log($("#section").val());
                if($("#section").val()!=0){
                    var url = "{{route('change-application-status',$singleDetail->id)}}";
                    $.post(url,{
                            status:"Enrol",
                            section_id:$("#section").val(),
                            _token:"{{csrf_token()}}"},
                        function (data){
                            //alert('done')
                            if(data.status==="success"){
                                alert('Status Change to Enrol')
                                $("#sta").html("Status: Enrol");
                                $("#enr").addClass("red");

                                $("#pen").removeClass("red");
                                $("#acc").removeClass("red");
                                $("#adm").removeClass("red");
                            }
                            else if(data.status==="error"){
                                alert("Status cant be Directly change to Enol.")
                            }
                        });
                }

            });
        });
    </script>
@endsection

