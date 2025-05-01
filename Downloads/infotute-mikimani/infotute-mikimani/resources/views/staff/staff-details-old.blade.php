{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Staff Details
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
        </style>
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    <div class="container-fluid">
        <div style="padding-left: 5px;margin-top: 2%">
            @include('staff.staff-navbar')
            {{--<table width="50%">
                <tr>
                    <td>View Profile</td><td>Attendance</td><td>Result Card</td><td><a href="{{route('Health-Record',$singleDetail->id)}}">Health Record</a></td><td>Fees & Invoice</td><td>Activities</td><td>Class Schedules</td><td>Alerts</td>
                </tr>
            </table>--}}
        </div>
        <div class="card" style="padding-top: 5px">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="well">
                            <div style="padding-left: 40px">
                                <div class="card">
                                    <div class="card-header">
                                        <h4><b>Staff Details</b>&nbsp;&nbsp;&nbsp;&nbsp;<label id="message" style="color:#0000FF"></label></h4>
                                    </div>
                                    <div class="card-body">
                                        @foreach($dynamicGroup as $dg)
                                            <table>
                                                <tr>
                                                    <td><b>{{$dg->group_name}}</b></td>
                                                    <td></td><td></td>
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
                                                                        @if($singleDetails->rule_type=="date")
                                                                            <td>
                                                                                @can('staff-detail-write')
                                                                                    @if(!in_array('staff-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <input class="group-name-disabled" type="date"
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
                                                                        @elseif(($singleDetails->ftype=="textarea"))
                                                                            <td>
                                                                                @can('staff-detail-write')
                                                                                    @if(!in_array('staff-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <textarea class="group-name-disabled" data-group-id="{{ $df->id }}"
                                                                                                  onclick="fieldOnClickFunction (this)"
                                                                                                  onblur="fieldOnBlurFunction(this)" rows="4" cols="50">
                                                                                        {{$singleDetails->value}}
                                                                                        </textarea>
                                                                                    @else
                                                                                        <span>{{$singleDetails->value}}</span>
                                                                                    @endif
                                                                                @else
                                                                                    <span>{{$singleDetails->value}}</span>
                                                                                @endcan
                                                                            </td>
                                                                        @else
                                                                            <td>
                                                                                @can('staff-detail-write')
                                                                                    @if(!in_array('staff-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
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
                                                                        @endif
                                                                        @php
                                                                            $count=1;
                                                                        @endphp


                                                                        {{--<td>--}}
                                                                        {{--<input class="group-name-disabled" type="text"--}}
                                                                        {{--data-group-id="{{ $df->id }}"--}}
                                                                        {{--onclick="fieldOnClickFunction (this)"--}}
                                                                        {{--onblur="fieldOnBlurFunction(this)"--}}
                                                                        {{--value="{{$singleDetails->value}}">aa--}}
                                                                        {{--</td>--}}
                                                                        {{--@php--}}
                                                                        {{--$count=1;--}}
                                                                        {{--@endphp--}}
                                                                    @elseif(($singleDetails->ftype=="textarea")&&($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                                        <td>
                                                                            <textarea name="" id="" cols="30" rows="10">

                                                                            </textarea>
                                                                        </td>
                                                                        @php $count=1; @endphp

                                                                    @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                                        @if(($singleDetails->ftype=="radio"))
                                                                            <td>
                                                                                @can('staff-detail-write')
                                                                                    @if(!in_array('staff-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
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
                                                                                @can('staff-detail-write')
                                                                                    @if(!in_array('staff-detail-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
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
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                            @php
                                                                                $count=1;
                                                                            @endphp

                                                                        @elseif($singleDetails->ftype=="checkbox")
                                                                            @if($done!=$singleDetails->dfid)
                                                                                <td>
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
                                                                        @if(($df->field_id!="parent_father_name")&&($df->field_id!="parent_mother_name")&&($df->field_id!="parent_email")&&($df->field_id!="parent_phone"))
                                                                            @if($df->rule_type=="date")
                                                                                <input class="group-name-disabled" type="date"
                                                                                       data-group-id="{{ $df->id }}"
                                                                                       onclick="fieldOnClickFunction(this)"
                                                                                       onblur="fieldOnBlurFunction(this)"
                                                                                       value="">
                                                                            @elseif($df->rule_type=="number")
                                                                                <input class="group-name-disabled" type="number"
                                                                                       data-group-id="{{ $df->id }}"
                                                                                       onclick="fieldOnClickFunction(this)"
                                                                                       onblur="fieldOnBlurFunction(this)"
                                                                                       value="">
                                                                            @elseif($df->rule_type=="email")
                                                                                <input class="group-name-disabled" type="email"
                                                                                       data-group-id="{{ $df->id }}"
                                                                                       onclick="fieldOnClickFunction(this)"
                                                                                       onblur="fieldOnBlurFunction(this)"
                                                                                       value="">
                                                                            @elseif($df->rule_type=="password")
                                                                                <input class="group-name-disabled" type="password"
                                                                                       data-group-id="{{ $df->id }}"
                                                                                       onclick="fieldOnClickFunction(this)"
                                                                                       onblur="fieldOnBlurFunction(this)"
                                                                                       value="">
                                                                            @elseif($df->rule_type=="text")
                                                                                <input class="group-name-disabled" type="text"
                                                                                       data-group-id="{{ $df->id }}"
                                                                                       onclick="fieldOnClickFunction(this)"
                                                                                       onblur="fieldOnBlurFunction(this)"
                                                                                       value="">
                                                                            @endif
                                                                            {{--<input class="group-name-disabled" type="text"--}}
                                                                            {{--data-group-id="{{ $df->id }}"--}}
                                                                            {{--onclick="fieldOnClickFunction(this)"--}}
                                                                            {{--onblur="fieldOnBlurFunction(this)"--}}
                                                                            {{--value="">--}}
                                                                        @else

                                                                        @endif
                                                                    </td>
                                                                @elseif($df->ftype=='textarea')
                                                                    <td>
                                                        <textarea class="form-control" cols="3" rows="3" data-group-id="{{ $df->id }}"
                                                                  onclick="fieldOnClickFunction(this)"
                                                                  onblur="fieldOnBlurFunction(this)"></textarea>
                                                                    </td>
                                                                @elseif($df->ftype=='select')
                                                                    <td>
                                                                        <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')">
                                                                            <option value="">--Select--</option>
                                                                            @foreach($options as $fo)
                                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                                    <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                @elseif($df->ftype=='radio')
                                                                    <td>
                                                                        @foreach($options as $fo)
                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')">{{$fo->option_name}}
                                                                            @endif
                                                                        @endforeach
                                                                    </td>
                                                                @elseif($df->ftype=='checkbox')
                                                                    <td>
                                                                        @foreach($options as $fo)
                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                <input type="checkbox" name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                            @endif
                                                                        @endforeach
                                                                    </td>
                                                                @elseif($df->ftype=='file')
                                                                    <td>
                                                                        <input type="file" class="form-option">
                                                                    </td>
                                                                @endif
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </table>
                                        @endforeach

                                        <div class="media">
                                            Profile Picture:  &emsp;
                                            @if(isset($staffPhoto))
                                                <img src="{{URL::asset('storage/staff/'.$staffPhoto->value)}}" width="150px" height="150px">
                                            @endif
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
@endsection

@section('custom-script')
    <script>

        function changeSelectBoxOptions(xx,dfid){
            if($(xx).val()!=""){
                console.log($(xx).val());
                console.log(dfid);
                var url     =   "{{route('change-select-box-option-user')}}";
                $.post(url,{
                        dynamicFieldID  :   dfid,
                        fieldOption     :   $(xx).val(),
                        userID          :   '{{$singleDetail->id}}',
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-check-box-option-user')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    userID           :   '{{$singleDetail->id}}',
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {

                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-radio-option-user')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    userID              :   '{{$singleDetail->id}}',
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {
                    if(data.status==="success"){
                        alert('success')
                    }
                });
        }

        function fieldOnClickFunction(xx,label_name) {
            $(xx).addClass('group-name-disabled')
        }

        function fieldOnBlurFunction(xx,label_name) {
            if ($(xx).val()!=""){
                var fieldValue      =   $(xx).val();
                var fieldID         =   $(xx).data('group-id')
                $(xx).addClass('group-name-disabled')
                $.ajax({
                    method      :   "PUT",
                    url         :   "{{route('field-value-update-user')}}",
                    dataType    :   "json",
                    data        :   {
                        user_id         :   "{{$singleDetail->id}}",
                        field_id        :   fieldID,
                        field_value     :   fieldValue,
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successful");
                        console.log(response);
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html(label_name+" Update Successful");
                        $("#message").fadeOut(3000);
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }
        }

        $(document).ready(function () {

        });
    </script>
@endsection
