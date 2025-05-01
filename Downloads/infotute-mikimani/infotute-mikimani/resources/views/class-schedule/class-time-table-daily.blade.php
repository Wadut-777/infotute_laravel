@extends('layouts.master1')
@section('title')
    Class Schedules Daily
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">--}}
    <style>
        td {
            cursor  :  pointer;
        }
        span{
            cursor  :  pointer;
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

        /*#draggable { width: 100px; height: 100px; padding: 0.5em; float: left; margin: 10px 10px 10px 0; }*/
        #droppableTimeSlot { width: 130px; height: 140px; padding: 0.3em; float: left;}


        * {
            box-sizing: border-box;
        }
        body {
            font: 14px/1 Arial, sans-serif;
        }
        #divTimeTable table {
            border-collapse: collapse;
            background: white;
            table-layout: fixed;
            width: 100%;
        }
        th, td {
            padding: 8px 16px;
            border: 1px solid #ddd;
            width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pane {
            background: #eee;
        }
        .pane-hScroll {
            overflow: auto;
            width: 100%;
            background: green;
        }
        .pane-vScroll {
            overflow-y: auto;
            overflow-x: hidden;
            height: 500px;
            background: red;
        }

        .pane--table2 {
            width: 100%;
            overflow-x: scroll;
        }
        .pane--table2 th, .pane--table2 td {
            width: auto;
            min-width: 160px;
        }
        .pane--table2 tbody {
            overflow-y: scroll;
            overflow-x: hidden;
            display: block;
            height: 200px;
        }
        .pane--table2 thead {
            display: table-row;
        }

        .tooltip1 {
            /*position: relative;
            display: inline-block;*/
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 280px;
            background-color: white;
            color: #000000;
            font-size: 10px;
            text-align: left;
            border-radius: 2px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }

        div.scrollDiv {
            background-color: lightblue;
            width: 300px;
            height: 560px;
            overflow: scroll;
        }

    </style>
    {{--<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>--}}
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" crossorigin="anonymous">--}}
@endsection
@section('main-content')
    <div class="container-fluid" style="margin-top: 1%">
        @include('layouts.messages')
        <div class="card">
            <div class="card-body">
                <form id="myForm" action="{{route('retrieve-section-time-table-daily')}}" method="post">
                    @csrf
                    <div class="row">
                        @if($show==0)
                            @include('deptclass.academic_header')
                        @elseif($show==1)
                            {{--<select name="" id="" class="select2">
                                @foreach($teacher_section1 as $single_teacher_section)
                                    <optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}">
                                    @foreach($teacher_section_elective as $single_teacher_subject)
                                        @if($single_teacher_section->teacher_id==$single_teacher_subject->teacher_id)
                                            <option value="">{{$single_teacher_subject->name}}({{$single_teacher_subject->subject_type}})</option>
                                        @endif
                                    @endforeach
                                    </optgroup>
                                @endforeach
                            </select>--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="clas">Class</label>
                                    <select id="clas" class="select2" name="clas" required>
                                        <option value="" selected disabled hidden>Select a Class</option>
                                        @foreach($allClass as $singleClass)
                                            @if($clas==$singleClass->id)
                                                <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                            @else
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="section">Section</label>
                                    <select id="section" class="select2" name="section" required>
                                        <option value="" selected disabled hidden>Select a Section</option>
                                        @foreach($allClassSections as $singleSection)
                                            @if($section==$singleSection->id)
                                                <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                            @else
                                                <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="scheduleDate">Date</label>
                                <input type="text" class="form-control" value="{{$scheduleDate}}" name="scheduleDate" id="scheduleDate">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="submit" value="Search" class="btn btn-primary btn-lg" style="margin-top: 7%">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @if($show==1)
            <div class="card">
                <div class="card-header">
                    <span id="timeTable" style="font-weight: bold;font-size: 20px;display: block">Timetable (TimeSet : {{$sectionTimeSet->tsName}})
                        <span style="color:#FF0000">Refresh after every change to see the effect</span>
                    </span>
                </div>
                <div class="card-body">
                    <div id="divTimeTable">
                        <div class="row">
                            <div class="col-9">
                                <div style="overflow:auto;">
                                    <div class="pane pane--table1">
                                        <div class="pane-hScroll">
                                            <table  style="font-size: 12px;width: 100%">
                                                <thead>
                                                <th>Day</th>
                                                @foreach($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                    <th style="text-align: center">
                                                        <span style="display: block">
                                                            {{$singleSectionTimeSetPeriod->period_name}}
                                                        </span>
                                                        <span style="display: block">
                                                            ({{\Carbon\Carbon::parse($singleSectionTimeSetPeriod->start_time)->format('h:i')}} -
                                                            {{\Carbon\Carbon::parse($singleSectionTimeSetPeriod->end_time)->format('h:i')}})
                                                        </span>
                                                    </th>
                                                @endforeach
                                                </thead>
                                            </table>

                                            <div class="pane-vScroll">
                                                <table style="font-size: 12px">
                                                    <tbody>
                                                    {{--@php $days = array('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');@endphp--}}
                                                    @for($i=0;$i<6;$i++)
                                                        @php $check = 0;@endphp
                                                        @php $tID   = 0;@endphp
                                                        @php $subID = 0;@endphp
                                                        <tr>
                                                            <td>
                                                                <span style="font-weight: bold">{{$dayDate[$i][0]}}:{{$dayDate[$i][1]}}</span>
                                                            </td>
                                                            @foreach($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                                @php $check  =  0;@endphp
                                                                @foreach($retrieveSectionTimeTables as $retrieveSingleSectionTimeTables)
                                                                    @if(($retrieveSingleSectionTimeTables->period_id==$singleSectionTimeSetPeriod->id)&&($retrieveSingleSectionTimeTables->day==$dayDate[$i][0]))
                                                                        @php $check   =  1; @endphp
                                                                        @php $tID     =  $retrieveSingleSectionTimeTables->teacher_id;  @endphp
                                                                        @php $subID   =  $retrieveSingleSectionTimeTables->subject_id;  @endphp
                                                                        @php $roomID  =  $retrieveSingleSectionTimeTables->room_id;  @endphp
                                                                        @php $csID    =  $retrieveSingleSectionTimeTables->id;  @endphp
                                                                        @php $altcsID =  $retrieveSingleSectionTimeTables->alternate_class_id;  @endphp
                                                                    @endif
                                                                @endforeach

                                                                @if($check==1)
                                                                    <td align="center">
                                                                        @if($singleSectionTimeSetPeriod->break==1)
                                                                            Break
                                                                        @else
                                                                            <div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">
                                                                                <input class="period" type="text" value="{{ $singleSectionTimeSetPeriod->id }}" hidden>
                                                                                <input class="day" type="text" value="{{$dayDate[$i][0]}}" hidden>
                                                                                <input class="date" type="text" value="{{$dayDate[$i][1]}}" hidden>
                                                                                <div hidden id="hidden{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">Drop Core Subject
                                                                                    <p data-toggle="modal" id="scrollElectiveId" data-target="#sectionElectiveSubject" onclick="retrieveElectiveSubjectPeriodDetail('{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}')">Detail</p>
                                                                                </div>

                                                                                @if(App\Services\MyHelper::subjectType($subID)=="Core")
                                                                                    @if(App\Services\MyHelper::subjectType($subID)!=="Core")
                                                                                        <span id="assigned{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}" hidden>1</span>
                                                                                    @endif

                                                                                    <div id="aaa{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">
                                                                                        @can('class-schedule-write')
                                                                                            @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                {{--<div>
                                                                                                    <i class="fa fa-times" style="color: red;padding-left: 90%" aria-hidden="true" onclick="deleteAssignClassSchedule('{{$singleSectionTimeSetPeriod->id}}','{{$dayDate[$i][0]}}','{{$tID}}','{{$dayDate[$i][1]}}','{{$subID}}','core')"></i>
                                                                                                </div>--}}
                                                                                            @endif
                                                                                        @endcan
                                                                                        <div>
                                                                                            <span>{{App\Services\MyHelper::getUserDetail('teacher',$tID)}}</span>
                                                                                        </div>
                                                                                        <div>
                                                                                            <span>{{App\Services\MyHelper::subjectDetails($subID)}}</span>
                                                                                        </div>
                                                                                        <div>
                                                                                            {{--<select class="select2 myroom" name="" id="" onchange="retrieveClassRoom('{{$singleSectionTimeSetPeriod->id}}','{{$dayDate[$i][0]}}','{{$tID}}','{{$dayDate[$i][1]}}','{{$subID}}',this.value)">
                                                                                                <option value="" disabled selected hidden>select class room</option>--}}
                                                                                                @foreach($schoolRoom as $singleRoom)
                                                                                                    @if($singleRoom->id==$roomID)
                                                                                                        {{$singleRoom->room_number}}
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            {{--</select>--}}
                                                                                        </div>
                                                                                        <div>
                                                                                            <span style="color: #FF0000">Alternate Class</span>
                                                                                            @if($altcsID<>null)
                                                                                                @php $detail = App\Services\MyHelper::alternateClassDetail($altcsID) @endphp
                                                                                                {{--@php $tea = App\Services\MyHelper::alternateClassDetail($altcsID)[0] @endphp
                                                                                                @php $sub = App\Services\MyHelper::alternateClassDetail($altcsID)[1] @endphp--}}
                                                                                                @php $tea = $detail[0] @endphp
                                                                                                @php $sub = $detail[1] @endphp
                                                                                                <select name="" id="" style="display: block" onchange="alternateSubject(this,'{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}',{{$csID}})">
                                                                                                    <option value="" disabled hidden>select subject</option>
                                                                                                    @foreach($teacher_school_count as $teacher_single)
                                                                                                        <optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$teacher_single->teacher_id)}}">
                                                                                                            @foreach($teacher_school as $teacher_single1)
                                                                                                                @if($teacher_single->teacher_id==$teacher_single1->teacher_id)
                                                                                                                        <option value="{{$teacher_single1->subject_id}}" data-teacher="{{$teacher_single1->teacher_id}}" @if(($sub==$teacher_single1->subject_id)&&($tea==$teacher_single1->teacher_id)) selected @endif>{{$teacher_single1->name}}</option>
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        </optgroup>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @else
                                                                                                <select name="" id="" style="display: block" onchange="alternateSubject(this,'{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}',{{$csID}})">
                                                                                                    <option value="" selected disabled hidden>select subject</option>
                                                                                                    @foreach($teacher_school_count as $teacher_single)
                                                                                                        <optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$teacher_single->teacher_id)}}">
                                                                                                            @foreach($teacher_school as $teacher_single1)
                                                                                                                @if($teacher_single->teacher_id==$teacher_single1->teacher_id)
                                                                                                                        <option value="{{$teacher_single1->subject_id}}" data-teacher="{{$teacher_single1->teacher_id}}">{{$teacher_single1->name}}</option>
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        </optgroup>
                                                                                                    @endforeach
                                                                                                </select>

                                                                                            @endif


                                                                                        </div>
                                                                                        {{--<div>
                                                                                            <span>Till</span>
                                                                                            <input type="text" class="form-control alternateDate" on name="" id="">
                                                                                        </div>--}}

                                                                                    </div>
                                                                                @elseif(App\Services\MyHelper::subjectType($subID)=="Elective")
                                                                                    @foreach($retrieveSectionTimeTables as $retrieveSingleSectionTimeTables)
                                                                                        @if(($retrieveSingleSectionTimeTables->period_id==$singleSectionTimeSetPeriod->id)&&($retrieveSingleSectionTimeTables->day==$dayDate[$i][0]))
                                                                                            @php $tID     =  $retrieveSingleSectionTimeTables->teacher_id;  @endphp
                                                                                            @php $subID   =  $retrieveSingleSectionTimeTables->subject_id;  @endphp
                                                                                            @php $roomID  =  $retrieveSingleSectionTimeTables->room_id;  @endphp
                                                                                            <div style="font-weight: bolder;font-size: x-small">
                                                                                                <span>{{App\Services\MyHelper::getUserDetail('teacher',$tID)}}</span>
                                                                                                <span style="display: block">{{App\Services\MyHelper::subjectDetails($subID)}}</span>
                                                                                                @if($roomID<>null)
                                                                                                    <span style="display: block">{{App\Services\MyHelper::schoolRoomName($roomID)}}</span>
                                                                                                @endif
                                                                                            </div>
                                                                                            <div>
                                                                                                <span style="color: #FF0000;font-size: x-small">Alternate Class</span>
                                                                                                @if($altcsID<>null)
                                                                                                    @php $detail = App\Services\MyHelper::alternateClassDetail($altcsID) @endphp
                                                                                                    {{--@php $tea = App\Services\MyHelper::alternateClassDetail($altcsID)[0] @endphp
                                                                                                    @php $sub = App\Services\MyHelper::alternateClassDetail($altcsID)[1] @endphp--}}
                                                                                                    @php $tea = $detail[0] @endphp
                                                                                                    @php $sub = $detail[1] @endphp
                                                                                                    <select name="" id="" style="display: block" onchange="alternateSubject(this,'{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}',{{$csID}})">
                                                                                                        <option value="" disabled hidden>select subject</option>
                                                                                                        @foreach($teacher_school_count as $teacher_single)
                                                                                                            <optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$teacher_single->teacher_id)}}">
                                                                                                                @foreach($teacher_school as $teacher_single1)
                                                                                                                    @if($teacher_single->teacher_id==$teacher_single1->teacher_id)
                                                                                                                        <option value="{{$teacher_single1->subject_id}}" data-teacher="{{$teacher_single1->teacher_id}}" @if(($sub==$teacher_single1->subject_id)&&($tea==$teacher_single1->teacher_id)) selected @endif>{{$teacher_single1->name}}</option>
                                                                                                                    @endif
                                                                                                                @endforeach
                                                                                                            </optgroup>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @else
                                                                                                    <select name="" id="" style="display: block" onchange="alternateSubject(this,'{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}',{{$csID}})">
                                                                                                        <option value="" selected disabled hidden>select subject</option>
                                                                                                        @foreach($teacher_school_count as $teacher_single)
                                                                                                            <optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$teacher_single->teacher_id)}}">
                                                                                                                @foreach($teacher_school as $teacher_single1)
                                                                                                                    @if($teacher_single->teacher_id==$teacher_single1->teacher_id)
                                                                                                                        <option value="{{$teacher_single1->subject_id}}" data-teacher="{{$teacher_single1->teacher_id}}">{{$teacher_single1->name}}</option>
                                                                                                                    @endif
                                                                                                                @endforeach
                                                                                                            </optgroup>
                                                                                                        @endforeach
                                                                                                    </select>

                                                                                                @endif


                                                                                            </div>
                                                                                        @endif
                                                                                    @endforeach

                                                                                @else
                                                                                @endif
                                                                                @if(App\Services\MyHelper::subjectType($subID)!=="Core")
                                                                                    <p data-toggle="modal" data-target="#sectionElectiveSubject" onclick="retrieveElectiveSubjectPeriodDetail('{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}')">Detail</p>
                                                                                @endif

                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                @else
                                                                    <td align="center">
                                                                        @if($singleSectionTimeSetPeriod->break==1)
                                                                            Break
                                                                        @else
                                                                            <div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">
                                                                                <input class="period" type="text" value="{{ $singleSectionTimeSetPeriod->id }}" hidden>
                                                                                <input class="day" type="text" value="{{$dayDate[$i][0]}}" hidden>
                                                                                <input class="date" type="text" value="{{$dayDate[$i][1]}}" hidden>


                                                                                @can('class-schedule-write')
                                                                                    @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <p id="hidden{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">Drop Core Subject</p>
                                                                                        <p data-toggle="modal" data-target="#sectionElectiveSubject" onclick="retrieveElectiveSubjectPeriodDetail('{{ $singleSectionTimeSetPeriod->id }}','{{$dayDate[$i][0]}}','{{$dayDate[$i][1]}}')">Click for Elective Subject</p>
                                                                                    @endif
                                                                                @endcan

                                                                                <span id="assigned{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}" hidden>0</span>
                                                                                <div id="aaa{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                @endif
                                                            @endforeach
                                                        </tr>
                                                    @endfor

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                @can('class-schedule-write')
                                    @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div>
                                            <span style="font-size: 15px;font-weight: bold;display: block">Teachers</span>
                                            <span style="font-size: 10px;font-weight: bold;display: block">( Drag Teachers to Time Slot / Period )</span>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" autofocus id="search" class="form-control" placeholder="teachers / subjects">
                                        </div>
                                        <div class="scrollDiv">
                                            @foreach($teacher_section1 as $single_teacher_section)
                                                <div style="text-align: center">
                                                    <p>
                                                        <span>
                                                            {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                            <span class="tooltip1">
                                                                <i class="fa fa-info-circle" style="color:blue;">
                                                                    <span hidden>
                                                                        {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                    </span>
                                                                </i>
                                                                <span class="tooltiptext">
                                                                    <span hidden>
                                                                        {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                    </span>
                                                                    @php $days = array('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');@endphp
                                                                    @for($i=0;$i<6;$i++)
                                                                        <b>{{$days[$i]}}</b>
                                                                        @foreach($allSectionTimeTable as $singleSectionTimeTable)
                                                                            @if(($singleSectionTimeTable->day==$days[$i])&&($singleSectionTimeTable->teacher_id==$single_teacher_section->teacher_id))
                                                                                ({{\Carbon\Carbon::parse($singleSectionTimeTable->start_time)->format('h:i')}}
                                                                                - {{\Carbon\Carbon::parse($singleSectionTimeTable->end_time)->format('h:i')}})
                                                                                (Sec : {{$singleSectionTimeTable->secName}} }(Sub : {{$singleSectionTimeTable->subName}} )
                                                                            @endif
                                                                        @endforeach
                                                                        <br>
                                                                    @endfor
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                    @foreach($teacher_section as $single_teacher_subject)
                                                        @if($single_teacher_section->teacher_id==$single_teacher_subject->teacher_id)
                                                            <div id="draggableTeacher" class="draggableTeacher ui-widget-content" style="font-weight: bold;text-align: center">
                                                                <p>
                                                                    <span>
                                                                        {{$single_teacher_subject->name}}({{$single_teacher_subject->subject_type}})
                                                                        <span hidden>
                                                                            {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                        </span>
                                                                    </span>
                                                                </p>
                                                                <span id="teacherId" hidden>{{$single_teacher_section->teacher_id}}</span>
                                                                <span id="subjectId" hidden>{{$single_teacher_subject->subject_id}}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($show==1)
        <!-- Modal -->
            <div class="modal fade" id="sectionElectiveSubject" role="dialog" style="margin-top: 5%">
                <div class="modal-dialog modal-lg">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title"><b>Select Elective Subject</b></h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div id="electiveDiv" class="row">
                                    </div>
                                    <p>
                                        <input type="hidden" id="myPeriodId">
                                        <input type="hidden" id="myDay">
                                        <input type="hidden" id="myDate">
                                    </p>
                                    <p>
                                        <button class="btn btn-primary" id="newElectiveBlocks">+ new</button>
                                    </p>
                                    {{--<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">
                                        <input class="period" type="text" value="" hidden>
                                        <input class="day" type="text" value="" hidden>
                                        <input class="date" type="text" value="" hidden>
                                        <span class="assigned" hidden>0</span>
                                        <div id="aaa">
                                            @can('class-schedule-write')
                                                @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <p id="hidden">Drop Elective Subject</p>
                                                    <p id="hidden{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">Drop Elective Subject</p>
                                                @endif
                                            @endcan
                                            <span id="assigned{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}" hidden>0</span>
                                        </div>
                                    </div>--}}
                                    {{--<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">
                                        <input class="period" type="text" value="" hidden>
                                        <input class="day" type="text" value="" hidden>
                                        <input class="date" type="text" value="" hidden>
                                        <span class="assigned" hidden>0</span>
                                        <div id="aaa">
                                            @can('class-schedule-write')
                                                @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <p id="hidden">Drop Elective Subject</p>
                                                    --}}{{--<p id="hidden{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">Drop Elective Subject</p>--}}{{--
                                                @endif
                                            @endcan
                                            --}}{{--<span id="assigned{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}" hidden>0</span>--}}{{--
                                        </div>
                                    </div>
                                    <div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">
                                        <input class="period" type="text" value="" hidden>
                                        <input class="day" type="text" value="" hidden>
                                        <input class="date" type="text" value="" hidden>
                                        <span class="assigned" hidden>0</span>
                                        <div id="aaa">
                                            @can('class-schedule-write')
                                                @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <p id="hidden">Drop Elective Subject</p>
                                                    --}}{{--<p id="hidden{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">Drop Elective Subject</p>--}}{{--
                                                @endif
                                            @endcan
                                            --}}{{--<span id="assigned{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}" hidden>0</span>--}}{{--
                                        </div>
                                    </div>
                                    <div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">
                                        <input class="period" type="text" value="" hidden>
                                        <input class="day" type="text" value="" hidden>
                                        <input class="date" type="text" value="" hidden>
                                        <span class="assigned" hidden>0</span>
                                        <div id="aaa">
                                            @can('class-schedule-write')
                                                @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <p id="hidden">Drop Elective Subject</p>
                                                    --}}{{--<p id="hidden{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}">Drop Elective Subject</p>--}}{{--
                                                @endif
                                            @endcan
                                            --}}{{--<span id="assigned{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][0]}}" hidden>0</span>--}}{{--
                                        </div>
                                    </div>--}}

                                </div>
                                {{--<div class="col-md-6 col-sm-6">
                                    @can('class-schedule-write')
                                        @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div>
                                                <span style="font-size: 15px;font-weight: bold;display: block">Teachers</span>
                                                <span style="font-size: 10px;font-weight: bold;display: block">( Drag Teachers to Time Slot / Period )</span>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autofocus id="search" class="form-control" placeholder="teachers / subjects">
                                            </div>
                                            <div class="scrollDiv">
                                                @foreach($teacher_section1_elective as $single_teacher_section)
                                                    <div style="text-align: center">
                                                        <p>
                                                        <span>
                                                            {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                            --}}{{--<span class="tooltip1">
                                                                <i class="fa fa-info-circle" style="color:blue;">
                                                                    <span hidden>
                                                                        {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                    </span>
                                                                </i>
                                                                <span class="tooltiptext">
                                                                    <span hidden>
                                                                        {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                    </span>
                                                                    @php $days = array('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');@endphp
                                                                    @for($i=0;$i<6;$i++)
                                                                        <b>{{$days[$i]}}</b>
                                                                        @foreach($allSectionTimeTable as $singleSectionTimeTable)
                                                                            @if(($singleSectionTimeTable->day==$days[$i])&&($singleSectionTimeTable->teacher_id==$single_teacher_section->teacher_id))
                                                                                ({{\Carbon\Carbon::parse($singleSectionTimeTable->start_time)->format('h:i')}}
                                                                                - {{\Carbon\Carbon::parse($singleSectionTimeTable->end_time)->format('h:i')}})
                                                                                (Sec : {{$singleSectionTimeTable->secName}} }(Sub : {{$singleSectionTimeTable->subName}} )
                                                                            @endif
                                                                        @endforeach
                                                                        <br>
                                                                    @endfor
                                                                </span>
                                                            </span>--}}{{--
                                                        </span>
                                                        </p>
                                                        @foreach($teacher_section_elective as $single_teacher_subject)
                                                            @if($single_teacher_section->teacher_id==$single_teacher_subject->teacher_id)
                                                                <div id="draggableTeacher" class="draggableTeacher ui-widget-content" style="font-weight: bold;text-align: center">
                                                                    <p>
                                                                    <span>
                                                                        {{$single_teacher_subject->name}}({{$single_teacher_subject->subject_type}})
                                                                        <span hidden>
                                                                            {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                        </span>
                                                                    </span>
                                                                    </p>
                                                                    <span id="teacherId" hidden>{{$single_teacher_section->teacher_id}}</span>
                                                                    <span id="subjectId" hidden>{{$single_teacher_subject->subject_id}}</span>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endcan

                                </div>--}}
                            </div>
                        </div>
                        {{--<div class="modal-footer">
                        </div>--}}
                    </div>
                </div>
            </div>

            {{--<div class="card" id="divElectiveSubject">
                    <div class="card-header">Drag Elective Subjects</div>
                    <div class="card-body">
                        <div id="dialog-message" title="Download complete">
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div id="electiveDiv">
                                    </div>
                                    <p>
                                        <input type="hidden" id="myPeriodId">
                                        <input type="hidden" id="myDay">
                                    </p>
                                    <p>
                                        <button class="btn btn-primary" id="newElectiveBlocks">+ new</button>
                                    </p>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    @can('class-schedule-write')
                                        @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div>
                                                <span style="font-size: 15px;font-weight: bold;display: block">Teachers</span>
                                                <span style="font-size: 10px;font-weight: bold;display: block">( Drag Teachers to Time Slot / Period )</span>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autofocus id="search" class="form-control" placeholder="teachers / subjects">
                                            </div>
                                            <div class="scrollDiv">
                                                @foreach($teacher_section1_elective as $single_teacher_section)
                                                    <div style="text-align: center">
                                                        <p>
                                                            <span>
                                                                {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                --}}{{--<span class="tooltip1">
                                                                    <i class="fa fa-info-circle" style="color:blue;">
                                                                        <span hidden>
                                                                            {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                        </span>
                                                                    </i>
                                                                    <span class="tooltiptext">
                                                                        <span hidden>
                                                                            {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                        </span>
                                                                        @php $days = array('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');@endphp
                                                                        @for($i=0;$i<6;$i++)
                                                                            <b>{{$days[$i]}}</b>
                                                                            @foreach($allSectionTimeTable as $singleSectionTimeTable)
                                                                                @if(($singleSectionTimeTable->day==$days[$i])&&($singleSectionTimeTable->teacher_id==$single_teacher_section->teacher_id))
                                                                                    ({{\Carbon\Carbon::parse($singleSectionTimeTable->start_time)->format('h:i')}}
                                                                                    - {{\Carbon\Carbon::parse($singleSectionTimeTable->end_time)->format('h:i')}})
                                                                                    (Sec : {{$singleSectionTimeTable->secName}} }(Sub : {{$singleSectionTimeTable->subName}} )
                                                                                @endif
                                                                            @endforeach
                                                                            <br>
                                                                        @endfor
                                                                    </span>
                                                                </span>--}}{{--
                                                            </span>
                                                        </p>
                                                        @foreach($teacher_section_elective as $single_teacher_subject)
                                                            @if($single_teacher_section->teacher_id==$single_teacher_subject->teacher_id)
                                                                <div id="draggableTeacher" class="draggableTeacher ui-widget-content" style="font-weight: bold;text-align: center">
                                                                    <p>
                                                                        <span>
                                                                            {{$single_teacher_subject->name}}({{$single_teacher_subject->subject_type}})
                                                                            <span hidden>
                                                                                {{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}
                                                                            </span>
                                                                        </span>
                                                                    </p>
                                                                    <span id="teacherId" hidden>{{$single_teacher_section->teacher_id}}</span>
                                                                    <span id="subjectId" hidden>{{$single_teacher_subject->subject_id}}</span>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endcan


                                </div>
                            </div>
                        </div>
                    </div>
                </div>--}}

        @endif
    </div>

@endsection

@section('custom-script')
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>--}}
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>

        function alternateSubject(that,period,day,date,csID) {
            console.log($(that).val(),$(that).find(':selected').data('teacher'),period,day,date,csID);
            var subjectID  =  $(that).val();
            var teacherID  =  $(that).find(':selected').data('teacher');
            $.ajax({
                method   : "POST",
                url      : "{{route('save-section-week-time-table-daily')}}",
                dataType : "json",
                data: {
                    weekDay     :  day,
                    weekDate    :  date,
                    weekPeriod  :  period,
                    section_id  :  "{{$section}}",
                    teacher_id  :  teacherID,
                    subject_id  :  subjectID,
                    cs_id       :  csID,
                    "_token"    :  "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send")
                },
                success: function (response) {
                    console.log(response.message);
                    alert(response.message);
                    if (response.status === 'success') {

                    }
                    else {

                    }
                }
            })
        }

        function allotElectiveSubject(that) {
            console.log($(that).val(),$(that).find(':selected').data('teacher'));
            var subjectID  =  $(that).val();
            var teacherID  =  $(that).find(':selected').data('teacher');
            var day        =  $('#myDay').val();
            var date       =  $('#myDate').val();
            var period     =  $('#myPeriodId').val();
            $.ajax({
                method   : "POST",
                url      : "{{route('save-section-week-time-table')}}",
                dataType : "json",
                data: {
                    weekDay     :  day,
                    weekDate    :  date,
                    weekPeriod  :  period,
                    section_id  :  "{{$section}}",
                    teacher_id  :  teacherID,
                    subject_id  :  subjectID,
                    "_token"    :  "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send")
                },
                success: function (response) {
                    console.log(response.message);
                    alert(response.message);
                    if (response.status === 'success') {

                    }
                    else {

                    }
                }
            })
        }

        @if($show==1)
            function retrieveElectiveSubjectPeriodDetail(periodId,day,date){
            //console.log(periodId,day,date);
            $('#myPeriodId').val(periodId);
            $('#myDay').val(day);
            $('#myDate').val(date);
            /*$('#assigned'+periodId+day).text(0);*/
            $.ajax({
                method   : "GET",
                url      : "{{route('get-period-elective-subject')}}",
                dataType : "json",
                data: {
                    weekDay     :   day,
                    weekDate    :   date,
                    weekPeriod  :   periodId,
                    section_id  :   "{{$section}}",
                    "_token"    :   "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send")
                },
                success: function (response) {
                    //console.log(response.mydata);
                    $('#electiveDiv').empty();
                    if (response.count>0) {
                        $.each(response.mydata, function (index, single) {
                            //console.log(single);
                            $('#electiveDiv').append(
                                '<div class="col-md-4">'+
                                '<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">' +
                                '<input class="period" type="text" value="" hidden>' +
                                '<input class="day" type="text" value="" hidden>' +
                                '<input class="date" type="text" value="" hidden>' +
                                '<span class="assigned" hidden>0</span>' +
                                '<div id="aaa">' +
                                /*'<div>'+
                                '<i class="fa fa-times" style="color: red;padding-left: 90%" aria-hidden="true" onclick=deleteAssignClassSchedule(' + single.period_id + ',"' + single.day + '",'+ single.teacher_id + ',"'+ single.date +'",'+ single.subject_id +',"elective")></i>'+
                                '</div>'+*/
                                '<div><span>' + single.subject + '</span></div>' +
                                '<div><span>' + single.teacher + '</span></div>' +
                                '<div>' +
                                '<span>' + single.room_number + '</span>'+
                                /*'<select class="select2 myroom" name="" id="" onchange=retrieveClassRoom(' + single.period_id + ',"' + single.day + '",' + single.teacher_id + ',"' + single.date + '",' + single.subject_id + ',this.value)>' +
                                '<option value="" disabled selected hidden>select class room</option>' +
                                '@foreach($schoolRoom as $singleRoom)' +
                                '<option value="{{$singleRoom->id}}">{{$singleRoom->room_number}}</option>' +
                                '@endforeach' +
                                '</select>' +*/

                                '</div>' +
                                '<div>'+
                                '<span>Alternate Class</span>'+
                                '<select name="" id="" style="display: block">'+
                                '<option value="" disabled hidden>select teacher</option>'+
                                '@foreach($teacher_school_count as $teacher_single)'+
                                '<optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$teacher_single->teacher_id)}}">'+
                                    '@foreach($teacher_school as $teacher_single1)'+
                                    '@if($teacher_single->teacher_id==$teacher_single1->teacher_id)'+
                                        '<option value="">{{$teacher_single1->name}}</option>'+
                                    '@endif'+
                                    '@endforeach'+
                                '</optgroup>'+
                                '@endforeach'+
                                '</select>'+

                                '</div>'+
                                /*'<div>'+
                                '<span>Till</span>'+
                                '<input type="text" class="form-control alternateDate" name="" id="">'+
                                '</div>'+*/
                                '</div>' +
                                '</div>' +
                                '</div>'
                            );
                        });
                        //$(".alternateDate").datepicker({dateFormat: 'dd-mm-yy'});
                    }
                    else {
                        /*$('#electiveDiv').append(
                            '<div class="col-md-4">'+
                            '<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">'+
                            '<input class="period" type="text" value="" hidden>'+
                            '<input class="day" type="text" value="" hidden>'+
                            '<input class="date" type="text" value="" hidden>'+
                            '<span class="assigned" hidden>0</span>'+
                            '<div id="aaa">'+
                            '@can('class-schedule-write')'+
                            '@if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))'+
                            // '<p id="hidden">Drop Elective Subject</p>'+
                            '<p id="hidden'+ periodId +'' + day + '">Drop Elective Subject</p>'+
                            '@endif'+
                            '@endcan'+
                            '<span id="assigned'+ periodId +'' + day + '" hidden>0</span>'+
                            '</div>'+
                            '</div>'+
                            '</div>'
                        );*/
                    }
                }
            });
        }
        @endif

        $('.pane-hScroll').scroll(function() {
            $('.pane-vScroll').width($('.pane-hScroll').width() + $('.pane-hScroll').scrollLeft());
        });

        function retrieveClassRoom(tspId,day,teacherID,date,subID,value){
            console.log(tspId,day,teacherID,date,subID,value);
            axios({
                method  :  'get',
                url     :  "{{route('retrieve-unallocated-rooms')}}",
                params:{
                    weekPeriod  :  tspId,
                    weekDay     :  day,
                    teacherID   :  teacherID,
                    weekDate    :  date,
                    subID       :  subID,
                    roomID      :  value,
                    section_id  :  "{{$section}}",
                },
            })
                .then(function (response) {
                })
                .catch(function (error) {
                })
                .finally(function(){
                });
        }

        function deleteAssignClassSchedule(tspId,day,teacherID,date,subID,subType) {
            if (subType=='elective'){
                $('#sectionElectiveSubject').modal('toggle');
            }
            console.log(date);

            var type   =  null;
            var dialog = $('<p>Do you want to unallocate ?</p>').dialog({
                buttons: {
                    "Only Today": function() {
                        dialog.dialog('close');
                        $.ajax({
                            method    : "delete",
                            url       : "{{route('delete-section-class-schedule')}}",
                            dataType  : "json",
                            data: {
                                periodId     :  tspId,
                                weekDay      :  day,
                                weekDate     :  date,
                                teacherID    :  teacherID,
                                section_id   :  "{{$section}}",
                                subID        :  subID,
                                type         :  "today",
                                "_token"     :  "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")
                            },
                            success: function (response) {
                                if (response.status==='success'){
                                    console.log(response.message);
                                    alert(response.message);
                                    $('#aaa'+tspId+day).empty();
                                    if (subType=="core"){
                                        $('#hidden'+tspId+day).prop('hidden',false);
                                    }
                                    $('#assigned'+tspId+day).text(0);

                                    $('.teacher_red'+day+tspId+teacherID).prop('hidden',true);
                                    $('.teacher_green'+day+tspId+teacherID).prop('hidden',false);
                                }
                                else if (response.status==='error'){
                                    console.log(response.message);
                                }
                                else{
                                    console.log(response.message);
                                }
                            }
                        });
                    },
                    "Today & Future":  function() {
                        dialog.dialog('close');
                        $.ajax({
                            method    : "delete",
                            url       : "{{route('delete-section-class-schedule')}}",
                            dataType  : "json",
                            data: {
                                periodId     :  tspId,
                                weekDay      :  day,
                                weekDate     :  date,
                                teacherID    :  teacherID,
                                section_id   :  "{{$section}}",
                                subID        :  subID,
                                type         :  "future",
                                "_token"     :  "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")
                            },
                            success: function (response) {
                                if (response.status==='success'){
                                    console.log(response.message);
                                    alert(response.message);
                                    $('#aaa'+tspId+day).empty();
                                    $('#hidden'+tspId+day).prop('hidden',false);
                                    $('#assigned'+tspId+day).text(0);

                                    $('.teacher_red'+day+tspId+teacherID).prop('hidden',true);
                                    $('.teacher_green'+day+tspId+teacherID).prop('hidden',false);
                                }
                                else if (response.status==='error'){
                                    console.log(response.message);
                                }
                                else{
                                    console.log(response.message);
                                }
                            }
                        });
                    },
                    "Cancel":  function() {
                        dialog.dialog('close');
                    }
                }
            });


            /*var buttons = $('<div>')
                .append(createButton('Ok', function() {
                    swal.close();
                    console.log('ok');
                })).append(createButton('Later', function() {
                    swal.close();
                    console.log('Later');
                })).append(createButton('Cancel', function() {
                    swal.close();
                    console.log('Cancel');
                }));
            swal({
                title: "Are you sure?",
                html: buttons,
                type: "warning",
                showConfirmButton: false,
                showCancelButton: false
            });*/

            /*swal({
                    title               :  "Are you sure?",
                    text                :  "You will not be able to recover this!",
                    type                :  "warning",
                    showCancelButton    :  true,
                    confirmButtonClass  :  "btn-danger",
                    confirmButtonText   :  "Yes, delete it!",
                    cancelButtonText    :  "No, cancel plx!",
                    closeOnConfirm      :  false,
                    closeOnCancel       :  false,
                },
                function(isConfirm) {
                    if (isConfirm) {
                        swal({
                                title               :  "This Period or This & Future Periods ?",
                                text                :  "You will not be able to recover this!",
                                type                :  "warning",
                                showCancelButton    :  true,
                                confirmButtonClass  :  "btn-primary",
                                cancelButtonClass   :  "btn-primary",
                                confirmButtonText   :  "This Period Only!",
                                cancelButtonText    :  "This & Future Periods !",
                                closeOnConfirm      :  false,
                                closeOnCancel       :  false,
                            },
                            function(isConfirm) {
                                if (isConfirm) {
                                    swal("Deleted!", "This Period has been deleted.", "success");

                                } else {
                                    swal("Deleted!", "This & Future Periods has been deleted.", "success");
                                }
                            });

                    } else {
                        swal("Cancelled", "Your data is safe :)", "error");
                    }
                });*/


            //$( "#dialog-message" ).dialog( "open" );


            /*var c = confirm('Do you want to unallocate ? ');
            if(c===true){
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-section-class-schedule')}}",
                    dataType  : "json",
                    data: {
                        periodId     :  tspId,
                        weekDay      :  day,
                        weekDate     :  date,
                        teacherID    :  teacherID,
                        section_id   :  "{{$section}}",
                        subID        :  subID,
                        "_token"     :  "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send")
                    },
                    success: function (response) {
                        if (response.status==='success'){
                            console.log(response.message);
                            $('#aaa'+tspId+day).empty();
                            $('#hidden'+tspId+day).prop('hidden',false);
                            $('#assigned'+tspId+day).text(0);

                            $('.teacher_red'+day+tspId+teacherID).prop('hidden',true);
                            $('.teacher_green'+day+tspId+teacherID).prop('hidden',false);
                        }
                        else if (response.status==='error'){
                            console.log(response.message);
                        }
                        else{
                            console.log(response.message);
                        }
                    }
                });
            }*/
        }

        function createButton(text, cb) {
            return $('<button>' + text + '</button>').on('click', cb);
        }

        $(".sort-droppableTimeSlot").disableSelection();

        $(".draggableTeacher").draggable({
            connectToSortable: ".droppableTimeSlot",
            helper: 'clone',
            revert: "invalid",
            start: function (event, ui) {
                console.log("start drag")
            },
            stop: function (event, ui) {
                console.log("stop drag")
                //$(this).attr('style', 'width:100%;height:auto')
            }
        });

        $(".droppableTimeSlot").droppable({
            tolerance: 'pointer',
            drop: function( event, ui ) {
                console.log('aaaa');
                var day1    =  $(this).find('.day').val();
                var date1   =  $(this).find('.date').val();
                var period1 =  $(this).find('.period').val();
                var check;
                var subType;
                console.log(period1,day1);
                if ($(this).find('#assigned'+period1+day1).text()){
                    console.log('$(this).find(\'#assigned\'+period1+day1).text()');
                    check   =  $(this).find('#assigned'+period1+day1).text();
                    subType =  "core";
                }
                else {
                    console.log('$(\'.assigned\').html()');
                    check   =  $('.assigned').html();
                    subType =  "elective";
                }

                console.log(day1,date1,period1,check);
                if (subType==="core"){
                    console.log('core');
                    if (check==='1'){
                        console.log('check==1');
                        var c = confirm('Previous Allocation will be removed. Do you still want to assign new one ? ');
                        if (c === true) {
                            var teacherID = $(ui.draggable).find('#teacherId').text();
                            var subjectID = $(ui.draggable).find('#subjectId').text();

                            var day     =   $(this).find('.day').val();
                            var date    =   $(this).find('.date').val();
                            var period  =   $(this).find('.period').val();

                            $.ajax({
                                method   : "POST",
                                url      : "{{route('save-section-week-time-table')}}",
                                dataType : "json",
                                data: {
                                    weekDay     :   day,
                                    weekDate    :   date,
                                    weekPeriod  :   period,
                                    section_id  :   "{{$section}}",
                                    teacher_id  :   teacherID,
                                    subject_id  :   subjectID,
                                    "_token"    :   "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")
                                },
                                success: function (response) {
                                    if (response.status === 'success') {
                                        console.log('success');
                                        $('#aaa' + period + day).empty();
                                        $('#aaa' + period + day)
                                            .html('<input class="period" type="text" value="' + period + '" hidden>' +
                                                '<input class="day" type="text" value="' + day + '" hidden>' +
                                                '<p id="hidden' + period + '' + day + '" hidden>Drop here</p>' +
                                                '<div id="aaa' + period + '' + day + '">' +
                                                '<span style="color: red;padding-left: 90%">' +
                                                '<i class="fa fa-times" aria-hidden="true"' +
                                                'onclick=deleteAssignClassSchedule("' + period + '","' + day + '","'+teacherID+'","'+date+'","'+subjectID+'","core")></i>' +
                                                '</span>' +
                                                '<br>' +
                                                '<span>' + response.teacherName + '</span>' +
                                                '<br>' +
                                                '<span>' + response.subjectName + '</span>' +
                                                //'<span id="assigned'+period+day+'" hidden>1</span>'+
                                                '</div>'+
                                                '<div>'+
                                                '<select class="select2 myroom" name="" id="" ' +
                                                'onchange=retrieveClassRoom("'+ period +'","'+ day +'","'+ teacherID +'","'+ date +'","'+ subjectID +'",this.value)>'+
                                                '<option value="" disabled selected hidden>select class room</option>'+
                                                '@foreach($schoolRoom as $singleRoom)'+
                                                '<option value="{{$singleRoom->id}}">{{$singleRoom->room_number}}</option>'+
                                                '@endforeach'+
                                                '</select>'+
                                                '</div>'
                                            );
                                        $('#hidden' + period + day).prop('hidden', true);
                                        $('#assigned'+period+day).text(1);
                                        console.log('dropped');

                                        $('.teacher_red'+day+period+teacherID).prop('hidden',false);
                                        $('.teacher_green'+day+period+teacherID).prop('hidden',true);
                                    }
                                    else if (response.status === 'error') {
                                        console.log(response.message);
                                        alert.log(response.message);
                                    } else{
                                        console.log(response.message);
                                        alert.log(response.message);
                                    }
                                }
                            })
                        }
                    }
                    else if (check==='0'){
                    console.log('check==0');
                    var teacherID = $(ui.draggable).find('#teacherId').text();
                    var subjectID = $(ui.draggable).find('#subjectId').text();

                    var day    = $(this).find('.day').val();
                    var date   =   $(this).find('.date').val();
                    var period = $(this).find('.period').val();

                    $.ajax({
                        method: "POST",
                        url: "{{route('save-section-week-time-table')}}",
                        dataType: "json",
                        data: {
                            weekDay     :   day,
                            weekDate    :   date,
                            weekPeriod  :   period,
                            section_id  :   "{{$section}}",
                            teacher_id  :   teacherID,
                            subject_id  :   subjectID,
                            "_token"    :   "{{ csrf_token() }}"
                        },
                        beforeSend: function () {
                            console.log("Before Send")
                        },
                        success: function (response) {
                            if (response.status === 'success') {
                                console.log('success');
                                $('#aaa' + period + day).empty();
                                $('#aaa' + period + day)
                                    .html('<input class="period" type="text" value="' + period + '" hidden>' +
                                        '<input class="day" type="text" value="' + day + '" hidden>' +
                                        '<p id="hidden' + period + '' + day + '" hidden>Drop here</p>' +
                                        '<div id="aaa' + period + '' + day + '">' +
                                        '<span style="color: red;padding-left: 90%">' +
                                        '<i class="fa fa-times" aria-hidden="true"' +
                                        'onclick=deleteAssignClassSchedule("' + period + '","' + day + '","'+teacherID+'","'+date+'","'+subjectID+'","core")></i>' +
                                        '</span>' +
                                        '<br>' +
                                        '<span>' + response.teacherName + '</span>' +
                                        '<br>' +
                                        '<span>' + response.subjectName + '</span>' +
                                        //'<span id="assigned'+period+day+'" hidden>1</span>'+
                                        '</div>'+
                                        '<select class="select2 myroom" name="" id="" ' +
                                        'onchange=retrieveClassRoom("'+ period +'","'+ day +'","'+ teacherID +'","'+ date +'","'+ subjectID +'",this.value)>'+
                                        '<option value="" disabled selected hidden>select class room</option>'+
                                        '@foreach($schoolRoom as $singleRoom)'+
                                        '<option value="{{$singleRoom->id}}">{{$singleRoom->room_number}}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'
                                    );
                                $('#hidden' + period + day).prop('hidden', true);
                                $('#assigned'+period+day).text(1);
                                console.log('dropped');

                                $('.teacher_red'+day+period+teacherID).prop('hidden',false);
                                $('.teacher_green'+day+period+teacherID).prop('hidden',true);
                            }
                            else if (response.status === 'error') {
                                console.log(response.message);
                                alert(response.message);
                            } else{
                                console.log(response.message);
                                alert(response.message);
                            }
                        }
                    })
                }
                }
                else if(subType==="elective") {
                    console.log('elective');
                    if (check==='1'){
                        console.log('check==1');
                        var c = confirm('Previous Allocation will be removed. Do you still want to assign new one ? ');
                        if (c === true) {
                            var teacherID = $(ui.draggable).find('#teacherId').text();
                            var subjectID = $(ui.draggable).find('#subjectId').text();

                            var day     =   $(this).find('.day').val();
                            var date    =   $(this).find('.date').val();
                            var period  =   $(this).find('.period').val();

                            $.ajax({
                                method   : "POST",
                                url      : "{{route('save-section-week-time-table')}}",
                                dataType : "json",
                                data: {
                                    weekDay     :   day,
                                    weekDate    :   date,
                                    weekPeriod  :   period,
                                    section_id  :   "{{$section}}",
                                    teacher_id  :   teacherID,
                                    subject_id  :   subjectID,
                                    "_token"    :   "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")
                                },
                                success: function (response) {
                                    if (response.status === 'success') {
                                        console.log('success');
                                        $('#aaa').empty();
                                        $('#aaa')
                                            .html('<input class="period" type="text" value="' + period + '" hidden>' +
                                                '<input class="day" type="text" value="' + day + '" hidden>' +
                                                '<p id="hidden' + period + '' + day + '" hidden>Drop here</p>' +
                                                '<div id="aaa' + period + '' + day + '">' +
                                                '<span style="color: red;padding-left: 90%">' +
                                                '<i class="fa fa-times" aria-hidden="true"' +
                                                'onclick=deleteAssignClassSchedule("' + period + '","' + day + '","'+teacherID+'","'+date+'","'+subjectID+'","elective")></i>' +
                                                '</span>' +
                                                '<br>' +
                                                '<span>' + response.teacherName + '</span>' +
                                                '<br>' +
                                                '<span>' + response.subjectName + '</span>' +
                                                //'<span id="assigned'+period+day+'" hidden>1</span>'+
                                                '</div>'+
                                                '<div>'+
                                                '<select class="select2 myroom" name="" id="" ' +
                                                'onchange=retrieveClassRoom("'+ period +'","'+ day +'","'+ teacherID +'","'+ date +'","'+ subjectID +'",this.value)>'+
                                                '<option value="" disabled selected hidden>select class room</option>'+
                                                '@foreach($schoolRoom as $singleRoom)'+
                                                '<option value="{{$singleRoom->id}}">{{$singleRoom->room_number}}</option>'+
                                                '@endforeach'+
                                                '</select>'+
                                                '</div>'
                                            );
                                        $('#hidden' + period + day).prop('hidden', true);
                                        $('#assigned'+period+day).text(1);
                                        console.log('dropped');

                                        $('.teacher_red'+day+period+teacherID).prop('hidden',false);
                                        $('.teacher_green'+day+period+teacherID).prop('hidden',true);
                                    }
                                    else if (response.status === 'error') {
                                        console.log(response.message);
                                        alert.log(response.message);
                                    } else{
                                        console.log(response.message);
                                        alert.log(response.message);
                                    }
                                }
                            })
                        }
                    }
                    else if (check==='0'){
                        console.log('check==0');
                        var teacherID = $(ui.draggable).find('#teacherId').text();
                        var subjectID = $(ui.draggable).find('#subjectId').text();

                        var day    =  $(this).find('.day').val();
                        var date   =  $(this).find('.date').val();
                        var period =  $(this).find('.period').val();

                        $.ajax({
                            method: "POST",
                            url: "{{route('save-section-week-time-table')}}",
                            dataType: "json",
                            data: {
                                weekDay     :   day,
                                weekDate    :   date,
                                weekPeriod  :   period,
                                section_id  :   "{{$section}}",
                                teacher_id  :   teacherID,
                                subject_id  :   subjectID,
                                "_token"    :   "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")
                            },
                            success: function (response) {
                                if (response.status === 'success') {
                                    console.log('success');
                                    $('#aaa').empty();
                                    $('#aaa')
                                        .html('<input class="period" type="text" value="' + period + '" hidden>' +
                                            '<input class="day" type="text" value="' + day + '" hidden>' +
                                            '<p id="hidden' + period + '' + day + '" hidden>Drop here</p>' +
                                            '<div id="aaa' + period + '' + day + '">' +
                                            '<span style="color: red;padding-left: 90%">' +
                                            '<i class="fa fa-times" aria-hidden="true"' +
                                            'onclick=deleteAssignClassSchedule("' + period + '","' + day + '","'+teacherID+'","'+date+'","'+subjectID+'","elective")></i>' +
                                            '</span>' +
                                            '<br>' +
                                            '<span>' + response.teacherName + '</span>' +
                                            '<br>' +
                                            '<span>' + response.subjectName + '</span>' +
                                            //'<span id="assigned'+period+day+'" hidden>1</span>'+
                                            '</div>'+
                                            '<select class="select2 myroom" name="" id="" ' +
                                            'onchange=retrieveClassRoom("'+ period +'","'+ day +'","'+ teacherID +'","'+ date +'","'+ subjectID +'",this.value)>'+
                                            '<option value="" disabled selected hidden>select class room</option>'+
                                            '@foreach($schoolRoom as $singleRoom)'+
                                            '<option value="{{$singleRoom->id}}">{{$singleRoom->room_number}}</option>'+
                                            '@endforeach'+
                                            '</select>'+
                                            '</div>'
                                        );
                                    $('#hidden' + period + day).prop('hidden', true);
                                    $('#assigned'+period+day).text(1);
                                    console.log('dropped');

                                    $('.teacher_red'+day+period+teacherID).prop('hidden',false);
                                    $('.teacher_green'+day+period+teacherID).prop('hidden',true);
                                }
                                else if (response.status === 'error') {
                                    console.log(response.message);
                                    alert(response.message);
                                } else{
                                    console.log(response.message);
                                    alert(response.message);
                                }
                            }
                        })
                    }
                }
                else{
                    console.log('neither core nor elective');
                }
            }
        });

        $(function(){

            $('.alternateDate').change(function(){
                console.log('aaa');
            });


            $('#scrollElectiveId').click(function () {
                $('html, body').animate({
                    scrollTop: $("#divElectiveSubject").offset().top
                }, 1000);
            });

            @if($show==1)
                $('#newElectiveBlocks').click(function () {
                /*console.log($('#myPeriodId').val());
                console.log($('#myDay').val());*/
                var periodId  =  $('#myPeriodId').val();
                var day       =  $('#myDay').val();
                $('#electiveDiv').append(
                    '<div class="col-md-4">'+
                    '<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">'+
                    '<input class="period" type="text" value="" hidden>'+
                    '<input class="day" type="text" value="" hidden>'+
                    '<input class="date" type="text" value="" hidden>'+
                    '<span class="assigned" hidden>0</span>'+
                    '<div id="aaa">'+
                    '@can('class-schedule-write')'+
                    '@if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))'+
                    '<select name="" id="" class="select2" onChange="allotElectiveSubject(this)">'+
                    '<option value="" disabled selected hidden>select Subject</option>' +
                    '@foreach($teacher_section1 as $single_teacher_section)'+
                    '<optgroup label="{{App\Services\MyHelper::getUserDetail('teacher',$single_teacher_section->teacher_id)}}">'+
                    '@foreach($teacher_section_elective as $single_teacher_subject)'+
                    '@if($single_teacher_section->teacher_id==$single_teacher_subject->teacher_id)'+
                    '<option value="{{$single_teacher_subject->subject_id}}" data-teacher="{{$single_teacher_section->teacher_id}}">{{$single_teacher_subject->name}}({{$single_teacher_subject->subject_type}})</option>'+
                    '@endif'+
                    '@endforeach'+
                    '</optgroup>'+
                    '@endforeach'+
                    '</select>'+

                    // '<p id="hidden">Drop Elective Subject</p>'+
                    /*'<p id="hidden'+ periodId +'' + day + '">Drop Elective Subject</p>'+*/
                    '@endif'+
                    '@endcan'+
                    '<span id="assigned'+ periodId +'' + day + '" hidden>0</span>'+
                    '</div>'+
                    '</div>'+
                    '</div>'
                );
            });
            @endif

            $("#search").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $(".scrollDiv *").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });

            /*$( "#dialog-message" ).dialog({
                modal: true,
                buttons: {
                    "This Period": function() {
                        $( this ).dialog( "close" );
                    },
                    "This & Future Periods": function() {
                        $( this ).dialog( "close" );
                    }
                }
            });
            $( "#dialog-message" ).dialog( "close" );*/

            $("#scheduleDate").datepicker({dateFormat: 'dd-mm-yy'});

            $(".alternateDate").datepicker({dateFormat: 'dd-mm-yy'});
            /*$("#scheduleDate").datepicker({dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());*/
        });
    </script>
@endsection
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>--}}
