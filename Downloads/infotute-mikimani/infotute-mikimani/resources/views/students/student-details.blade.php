{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Student Details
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

            @include('students.student-navbar')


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
                                        <h4><b>Student Details</b>&nbsp;&nbsp;&nbsp;&nbsp;<label id="message" style="color:#0000FF"></label></h4>
                                    </div>

                                    @can('student-details-write')
                                        @if(!in_array('student-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="card-body">
                                                <table>
                                                    <tr>
                                                        <td>Roll No</td>
                                                        <td>:</td>
                                                        <td>{{$singleDetail->roll_no}} </td>
                                                    </tr>

                                                    <tr>
                                                        <td>Class</td>
                                                        <td>:</td>
                                                        <td>
                                                            {{--<select  name="clas" id="clas" value="" class="form-control">--}}
                                                            {{--<option value="">--Select--</option>--}}
                                                            {{--@foreach($allClassOfDept as $singleClas)--}}
                                                            {{--@if($singleClas->name==$className->name)--}}
                                                            {{--<option selected value="{{$singleClas->id}}">{{$singleClas->name}}</option>--}}
                                                            {{--@else--}}
                                                            {{--<option value="{{$singleClas->id}}">{{$singleClas->name}}</option>--}}
                                                            {{--@endif--}}
                                                            {{--@endforeach--}}
                                                            {{--</select>--}}


                                                            <select class="form-control" name="clas" id="clas" required>
                                                                <option value="" selected disabled hidden>Select a Class</option>
                                                                @foreach($allDept as $singleDept)
                                                                    <optgroup label="{{$singleDept->name}}">
                                                                        @foreach($allClasses as $singleClass)
                                                                            @if($singleClass->departmentid==$singleDept->id)
                                                                                @if($singleClass->id==$className->id)
                                                                                    <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                                                @else
                                                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    </optgroup>
                                                                @endforeach
                                                                <optgroup label="No Department">
                                                                    @foreach($allClasses as $singleClass)
                                                                        @if($singleClass->departmentid==null)
                                                                            @if($singleClass->id==$className->id)
                                                                                <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                                            @else
                                                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                </optgroup>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Section</td>
                                                        <td>:</td>
                                                        <td>
                                                            <select name="section" id="section" value="" class="form-control">
                                                                <option value="0">--Select--</option>
                                                                @foreach($allSectionOfClass as $singleSection)
                                                                    @if($singleSection->name==$sectionName->name)
                                                                        <option selected value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                                    @else
                                                                        <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Core</td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php $i=0?>
                                                            @foreach($coreSubjects as $singleCoreSubjects)
                                                                <?php $i++ ?>
                                                                {{$singleCoreSubjects->name}}
                                                                @if(count($coreSubjects)<>$i)
                                                                    ,
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td><label id="msg" hidden>Limit Exceeded for: </label></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Elective</td>
                                                        <td>:</td>
                                                        <td>
                                                            <select  class="select2" multiple data-live-search="true" id="select-elective" name="{{$singleDetail->id}}">
                                                                @foreach($sectionElectiveSubjects as $ses)
                                                                    <?php $flag=0 ?>
                                                                    @foreach($allAllotedElectiveSubjects as $els)
                                                                        @if(($singleDetail->id==$els->student_id)&&($els->subject_id==$ses->id))
                                                                            <?php $flag=$singleDetail->id ?>
                                                                            <option selected id="{{$ses->id}}" value="{{$ses->id}}">{{$ses->name}}</option>
                                                                        @endif
                                                                    @endforeach
                                                                    @if(($flag!=$singleDetail->id))
                                                                        <option id="{{$ses->id}}" value="{{$ses->id}}">{{$ses->name}}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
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
                                                                                @if($singleDetails->rule_type=="date")
                                                                                    <td>
                                                                                        <input class="group-name-disabled" type="date"
                                                                                               data-group-id="{{ $df->id }}"
                                                                                               onclick="fieldOnClickFunction (this)"
                                                                                               onblur="fieldOnBlurFunction(this)"
                                                                                               value="{{$singleDetails->value}}">
                                                                                    </td>
                                                                                @elseif(($singleDetails->ftype=="textarea"))
                                                                                    <td>
                                                                    <textarea class="group-name-disabled" data-group-id="{{ $df->id }}"
                                                                              onclick="fieldOnClickFunction (this)"
                                                                              onblur="fieldOnBlurFunction(this)" rows="4" cols="50">
                                                                    {{$singleDetails->value}}
                                                                    </textarea>
                                                                                    </td>
                                                                                @else
                                                                                    <td>
                                                                                        <input class="group-name-disabled" type="text"
                                                                                               data-group-id="{{ $df->id }}"
                                                                                               onclick="fieldOnClickFunction (this)"
                                                                                               onblur="fieldOnBlurFunction(this)"
                                                                                               value="{{$singleDetails->value}}">
                                                                                    </td>
                                                                                @endif
                                                                                @php
                                                                                    $count=1;
                                                                                @endphp



                                                                            @elseif(($singleDetails->ftype=="textarea")&&($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                                                <td>
                                                                <textarea name="" id="" cols="30" rows="10">

                                                                </textarea>
                                                                                </td>
                                                                                @php $count=1; @endphp

                                                                            @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                                                @if(($singleDetails->ftype=="radio"))
                                                                                    <td>
                                                                                        @foreach($options as $fo)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($singleDetails->foid==$fo->id)
                                                                                                    <input type="radio" checked  name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" >{{$fo->option_name}}
                                                                                                @else
                                                                                                    <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')">{{$fo->option_name}}
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </td>
                                                                                    @php
                                                                                        $count=1;
                                                                                    @endphp
                                                                                @elseif($singleDetails->ftype=="select")
                                                                                    <td>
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

                                                                                @else
                                                                                    @if($studentParent<>null)
                                                                                        @if($df->field_id=="parent_father_name")
                                                                                            <input class="group-name-disabled" type="text"
                                                                                                   data-group-id=""
                                                                                                   onclick=""
                                                                                                   onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                                                   value="{{$studentParent->father_name}}">
                                                                                        @elseif($df->field_id=="parent_mother_name")
                                                                                            <input class="group-name-disabled" type="text"
                                                                                                   data-group-id=""
                                                                                                   onclick=""
                                                                                                   onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                                                   value="{{$studentParent->mother_name}}">
                                                                                        @elseif($df->field_id=="parent_phone")
                                                                                            <input class="group-name-disabled" type="number"
                                                                                                   data-group-id=""
                                                                                                   onclick=""
                                                                                                   onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                                                   value="{{$studentParent->mobile}}">
                                                                                        @elseif($df->field_id=="parent_email")
                                                                                            <input class="group-name-disabled" type="email"
                                                                                                   data-group-id=""
                                                                                                   onclick=""
                                                                                                   onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                                                   value="{{$studentParent->email}}">

                                                                                        @endif
                                                                                    @endif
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
                                                    Profile Picture :
                                                    @if(isset($studentPhoto))
                                                        <img src="{{URL::asset('storage/Students/'.$studentPhoto->value)}}" width="150px" height="150px">
                                                    @else
                                                        <input type="file" name="student_photo">
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <div class="card-body">
                                                <table>
                                                    <tr>
                                                        <td>Roll No</td>
                                                        <td>:</td>
                                                        <td>{{$singleDetail->roll_no}} </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Class</td>
                                                        <td>:</td>
                                                        <td>
                                                            @foreach($allDept as $singleDept)
                                                                @foreach($allClasses as $singleClass)
                                                                    @if($singleClass->departmentid==$singleDept->id)
                                                                        @if($singleClass->id==$className->id)
                                                                            <span>{{$singleClass->name}}</span>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            @foreach($allClasses as $singleClass)
                                                                @if($singleClass->departmentid==null)
                                                                    @if($singleClass->id==$className->id)
                                                                        <span>{{$singleClass->name}}</span>
                                                                    @endif
                                                                @endif
                                                            @endforeach

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Section</td>
                                                        <td>:</td>
                                                        <td>

                                                            @foreach($allSectionOfClass as $singleSection)
                                                                @if($singleSection->name==$sectionName->name)
                                                                    <span>{{$singleSection->name}}</span>
                                                                @endif
                                                            @endforeach

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Core</td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php $i=0?>
                                                            @foreach($coreSubjects as $singleCoreSubjects)
                                                                <?php $i++ ?>
                                                                {{$singleCoreSubjects->name}}
                                                                @if(count($coreSubjects)<>$i)
                                                                    ,
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td><label id="msg" hidden>Limit Exceeded for: </label></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Elective</td>
                                                        <td>:</td>
                                                        <td>

                                                            @foreach($sectionElectiveSubjects as $ses)
                                                                <?php $flag=0 ?>
                                                                @foreach($allAllotedElectiveSubjects as $els)
                                                                    @if(($singleDetail->id==$els->student_id)&&($els->subject_id==$ses->id))
                                                                        <?php $flag=$singleDetail->id ?>
                                                                        <span>{{$ses->name}},</span>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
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
                                                                                @if($singleDetails->rule_type=="date")
                                                                                    <td>
                                                                                        <span>{{$singleDetails->value}}</span>
                                                                                    </td>
                                                                                @elseif(($singleDetails->ftype=="textarea"))
                                                                                    <td>
                                                                                        <span>{{$singleDetails->value}}</span>
                                                                                    </td>
                                                                                @else
                                                                                    <td>
                                                                                        <span>{{$singleDetails->value}}</span>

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

                                                                                </td>
                                                                                @php $count=1; @endphp

                                                                            @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                                                @if(($singleDetails->ftype=="radio"))
                                                                                    <td>
                                                                                        @foreach($options as $fo)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($singleDetails->foid==$fo->id)
                                                                                                    <span>{{$fo->option_name}}</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </td>
                                                                                    @php
                                                                                        $count=1;
                                                                                    @endphp
                                                                                @elseif($singleDetails->ftype=="select")
                                                                                    <td>
                                                                                        @foreach($options as $fo)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($singleDetails->foid==$fo->id)
                                                                                                    <span>{{$fo->option_name}}</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endforeach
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
                                                                                                                <span>{{$fo->option_name}}</span>
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endforeach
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
                                                                        <td></td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                    </table>
                                                @endforeach

                                                <div class="media">
                                                    Profile Picture :  &emsp;
                                                    @if(isset($studentPhoto))
                                                        <img src="{{URL::asset('storage/Students/'.$studentPhoto->value)}}" width="150px" height="150px">
                                                    @else
                                                        <input type="file" name="student_photo">
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div class="card-body">
                                            <table>
                                                <tr>
                                                    <td>Roll No</td>
                                                    <td>:</td>
                                                    <td>{{$singleDetail->roll_no}} </td>
                                                </tr>
                                                <tr>
                                                    <td>Class</td>
                                                    <td>:</td>
                                                    <td>
                                                        @foreach($allDept as $singleDept)
                                                            @foreach($allClasses as $singleClass)
                                                                @if($singleClass->departmentid==$singleDept->id)
                                                                    @if($singleClass->id==$className->id)
                                                                        <span>{{$singleClass->name}}</span>
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                        @foreach($allClasses as $singleClass)
                                                            @if($singleClass->departmentid==null)
                                                                @if($singleClass->id==$className->id)
                                                                    <span>{{$singleClass->name}}</span>
                                                                @endif
                                                            @endif
                                                        @endforeach

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Section</td>
                                                    <td>:</td>
                                                    <td>

                                                        @foreach($allSectionOfClass as $singleSection)
                                                            @if($singleSection->name==$sectionName->name)
                                                                <span>{{$singleSection->name}}</span>
                                                            @endif
                                                        @endforeach

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Core</td>
                                                    <td>:</td>
                                                    <td>
                                                        <?php $i=0?>
                                                        @foreach($coreSubjects as $singleCoreSubjects)
                                                            <?php $i++ ?>
                                                            {{$singleCoreSubjects->name}}
                                                            @if(count($coreSubjects)<>$i)
                                                                ,
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td><label id="msg" hidden>Limit Exceeded for: </label></td>
                                                </tr>
                                                <tr>
                                                    <td>Elective</td>
                                                    <td>:</td>
                                                    <td>

                                                        @foreach($sectionElectiveSubjects as $ses)
                                                            <?php $flag=0 ?>
                                                            @foreach($allAllotedElectiveSubjects as $els)
                                                                @if(($singleDetail->id==$els->student_id)&&($els->subject_id==$ses->id))
                                                                    <?php $flag=$singleDetail->id ?>
                                                                    <span>{{$ses->name}},</span>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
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
                                                                            @if($singleDetails->rule_type=="date")
                                                                                <td>
                                                                                    <span>{{$singleDetails->value}}</span>
                                                                                </td>
                                                                            @elseif(($singleDetails->ftype=="textarea"))
                                                                                <td>
                                                                                    <span>{{$singleDetails->value}}</span>
                                                                                </td>
                                                                            @else
                                                                                <td>
                                                                                    <span>{{$singleDetails->value}}</span>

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

                                                                            </td>
                                                                            @php $count=1; @endphp

                                                                        @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                                            @if(($singleDetails->ftype=="radio"))
                                                                                <td>
                                                                                    @foreach($options as $fo)
                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                            @if($singleDetails->foid==$fo->id)
                                                                                                <span>{{$fo->option_name}}</span>
                                                                                            @endif
                                                                                        @endif
                                                                                    @endforeach
                                                                                </td>
                                                                                @php
                                                                                    $count=1;
                                                                                @endphp
                                                                            @elseif($singleDetails->ftype=="select")
                                                                                <td>
                                                                                    @foreach($options as $fo)
                                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                                            @if($singleDetails->foid==$fo->id)
                                                                                                <span>{{$fo->option_name}}</span>
                                                                                            @endif
                                                                                        @endif
                                                                                    @endforeach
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
                                                                                                            <span>{{$fo->option_name}}</span>
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endif
                                                                                            @endforeach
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
                                                                    <td></td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </table>
                                            @endforeach

                                            <div class="media">
                                                Profile Picture :  &emsp;
                                                @if(isset($studentPhoto))
                                                    <img src="{{URL::asset('storage/Students/'.$studentPhoto->value)}}" width="150px" height="150px">
                                                @else
                                                    <input type="file" name="student_photo">
                                                @endif
                                            </div>
                                        </div>
                                    @endcan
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

        function parentFieldOnBlurFunction(xx,parentField) {
            if ($(xx).val()!=""){
                console.log($(xx).val());
                console.log(parentField);
                var url     =   "{{route('update-parent-detail')}}";
                @if($studentParent<>null)
                $.post(url,{
                        parentId    :   '{{$studentParent->id}}',
                        parentField :   parentField,
                        parentValue :   $(xx).val(),
                        _token      :   "{{csrf_token()}}"
                    },
                    function (data) {
                    });
                @endif
            }
        }

        function changeSelectBoxOptions(xx,dfid){
            if($(xx).val()!=""){
                console.log($(xx).val());
                console.log(dfid);
                var url     =   "{{route('change-select-box-option-student')}}";
                $.post(url,{
                        dynamicFieldID  :   dfid,
                        fieldOption     :   $(xx).val(),
                        studentID       :   '{{$singleDetail->id}}',
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-check-box-option-student')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    studentID           :   '{{$singleDetail->id}}',
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {

                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-radio-option-student')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    studentID           :   '{{$singleDetail->id}}',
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
                    url         :   "{{route('field-value-update-student')}}",
                    dataType    :   "json",
                    data        :   {
                        student_id      :   "{{$singleDetail->id}}",
                        field_id        :   fieldID,
                        field_value     :   fieldValue,
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successfully");
                        console.log(response);
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html(label_name+" Update Successfull");
                        $("#message").fadeOut(3000);
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }
        }

        $(document).ready(function () {
            $("#select-elective").change(function(){
                if ($("#select-elective").val()==0){
                    var subjectId=0;
                }
                else{
                    var subjectId=$("#select-elective").val();
                }
                var studentId   =   "{{$singleDetail->id}}";
                var url         =   "{{route('multiple-elective-subject-allocations')}}";
                $.post(url,{
                        subjectId       :   subjectId,
                        student_id      :   studentId,
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                        if (data.status === "success") {
                            $('#msg').empty();
                            $('#msg').show();
                            $('#msg').append("Limit Exceeded for: ")
                            $.each(data.not, function(key,val) {
                                if(val!=null){
                                    console.log(val);
                                    console.log("cant allocate : "+$('#'+val).text());
                                    $('#msg').append($('#'+val).text()+",")
                                }
                            });
                        }
                        else if(data.status ==="error"){
                            console.log("Already Alloted");
                        }
                    })
            });

            $("#elective").change(function(){
                console.log($("#elective").val());
                if($("#elective").val()!=0){
                    var subjectId   =   $("#elective").val();
                    var url         =   "{{route('elective-subject-allocations')}}";
                    $.post(url,{
                            subjectId       :   subjectId,
                            student_id      :   "{{$singleDetail->id}}",
                            _token          :   "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                                console.log("Alloted");
                                if($("#elective_alloted")==null){
                                    $("#elective_alloted").append(data.subject);
                                    $(".elective"+subjectId).remove();
                                    $("#elective option[value='0']").attr('selected',true);
                                }
                                else {
                                    $("#elective_alloted").append(" , "+data.subject);
                                    $(".elective"+subjectId).remove();
                                    $("#elective option[value='0']").attr('selected',true);
                                }
                            }
                            else if(data.status ==="error"){
                                console.log("Already Alloted");
                            }
                        })
                }
            });


            //retrieve class based on department
            {{--$("#department").change(function(){--}}
            {{--//alert($("#department").val());--}}
            {{--var did     =   $("#department").val();--}}
            {{--var url     =   "{{route('retrieve-class')}}";--}}

            {{--// if ($("#department").val()==""){--}}
            {{--//     $('#clas').empty();--}}
            {{--//     $('#section').empty();--}}
            {{--// }--}}

            {{--$.get(url,{DepartmentId:did},function (data) {--}}
            {{--//console.log('inside')--}}
            {{--$('#clas').empty();--}}
            {{--$('#section').empty();--}}

            {{--$('#clas').append('<option value=>--Select--</option>');--}}
            {{--$('#section').append('<option value=>--Select--</option>');--}}
            {{--$.each(data,function (index,clasObj) {--}}
            {{--//alert(clasObj.name);--}}
            {{--$('#clas').append('<option value="'+clasObj.id+'">'+clasObj.name+'</option>')--}}
            {{--});--}}
            {{--})--}}
            {{--});--}}

            //retrieve section based on class
            $("#clas").change(function(){
                //alert($("#clas").val());
                var cid     =   $("#clas").val();
                var url     =   "{{route('retrieve-section')}}";
                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });

            //section save
            $("#section").change(function(){
                if($("#section").val()!=0){
                    var r   =   confirm("This will change Student's Section. Do you want to do change it.");
                    if (r == true) {
                        var url     =   "{{route('change-student-section')}}";
                        $.post(url, {
                                student_id      :   "{{$singleDetail->id}}",
                                section_id      :   $("#section").val(),
                                _token          :   "{{csrf_token()}}"
                            },
                            function (data) {
                                if (data.status === "success") {
                                    //alert('Section Changed')
                                    $("#message").html("");
                                    $("#message").fadeIn();
                                    $("#message").html("Section Saved Successfully");
                                    $("#message").fadeOut(3000);
                                }
                            });
                    }
                }
            });
        });
    </script>
@endsection
