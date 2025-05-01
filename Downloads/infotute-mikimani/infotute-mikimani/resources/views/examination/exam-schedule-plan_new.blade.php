@extends('layouts_new.master')

@section('title')
    Examination Schedule Plan
@endsection

@section('custom-style')
    <style xmlns:v-bind="http://www.w3.org/1999/xhtml">
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/examination.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Exam Schedule Plan</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Exam Schedule Plan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                @include('examination.examination_sidemenu_new')

                <div class="box-body pt-20">
                    <form action="{{'retrieve-exam-schedule-plan'}}" method="get">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="exam_plan">Exam Plan</label>
                                    <select name="exam_plan" id="exam_plan" class="form-control select2" required>
                                        <option value="" selected hidden disabled>Select Exam Plan</option>
                                        @foreach($allExamPlan as $singlePlan)
                                            <option value="{{$singlePlan->id}}"
                                                    @if($check==1)
                                                    @if($singlePlan->id==$examPlan) selected
                                                @php
                                                    $from  = \Carbon\Carbon::parse($exam_date);
                                                    $till  = \Carbon\Carbon::parse($exam_date);
                                                    $day   = \Carbon\Carbon::parse($exam_date);
                                                    /*$from  = \Carbon\Carbon::parse($singlePlan->exam_from);
                                                    $till  = \Carbon\Carbon::parse($singlePlan->exam_till);
                                                    $day   = \Carbon\Carbon::parse($singlePlan->exam_from);*/
                                                @endphp
                                                @endif
                                                @endif
                                            >{{$singlePlan->name}} [ {{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}} - {{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}} ]</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label class="text-success form-label" for="exam_date">Exam Date</label>
                                    <select name="exam_date" id="exam_date" class="form-control select2" required>
                                        <option value="" hidden disabled selected>Select a date</option>
                                        @foreach($abiDates as $sinDate)
                                            <option value="{{$sinDate}}" @if($exam_date==$sinDate) selected @endif>{{$sinDate}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label class="text-success form-label" for="exam_session">Session</label>
                                    <select name="exam_session" id="exam_session" class="form-control select2" required>
                                        <option value="" hidden disabled selected>Select a Session</option>
                                        @foreach($exam_session as $sinSession)
                                            <option value="{{$sinSession->id}}" @if($sinSession->id==$exam_session_id) selected @endif>{{$sinSession->session_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary" style="margin-top: 10%">
                                    <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if($check==1)
                <div id="examRoomAllocation">
                    <div class="row">
                        <div class="col-9">
                            <div class="card">
                                <div class="card-header">
                                    <span>Exam Schedule Plan</span>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered text-nowrap">
                                        <tr>
                                            <th>Day/Room Number</th>
                                            {{--@foreach($allExamPlanSessions as $singleSession)
                                                <th scope="col">{{$singleSession->session_name}}</th>
                                            @endforeach--}}
                                            @foreach($selected_rooms as $room)
                                                <th scope="col">{{$room->room_number}}</th>
                                            @endforeach
                                        </tr>
                                        @while(($day->greaterThanOrEqualTo($from))&&($day->lessThanOrEqualTo($till)))
                                            @php
                                                $holiday  =   \App\Services\MyHelper::checkHoliday($day);
                                            @endphp

                                            <tr>
                                                <td scope="row">
                                                    @if(($holiday==1) || (\Carbon\Carbon::parse($day)->format('l')=="Sunday"))
                                                        <span style="display: block;color: red">
                                                                    {{\Carbon\Carbon::parse($day)->format('d-m-Y')}}
                                                                </span>
                                                        <span style="display: block;color: red">
                                                                    {{\Carbon\Carbon::parse($day)->format('l')}}
                                                                </span>
                                                    @else
                                                        <span style="display: block">{{\Carbon\Carbon::parse($day)->format('d-m-Y')}}</span>
                                                        <span style="display: block">{{\Carbon\Carbon::parse($day)->format('l')}}</span>
                                                    @endif
                                                </td>
                                                @foreach($selected_rooms as $room)
                                                    <td @if (($holiday<>1 && \Carbon\Carbon::parse($day)->format('l')<>"Sunday"))class="droppableTimeSlot ui-droppable" @endif>
                                                        @if ($holiday==1)
                                                            <span style="color: #ff0000">Holiday</span>
                                                        @elseif(\Carbon\Carbon::parse($day)->format('l')=="Sunday")
                                                            <span style="color: #ff0000">Sunday</span>
                                                        @else
                                                            <div id="" class="droppableTimeSlot ui-droppable" style="padding-left: 10%;">
                                                                <a href="{{route('seat-plan-details',[$room->id])}}"><i class="fa fa-info-circle"></i></a>
                                                                @php $myCount = 0; @endphp
                                                                @foreach($exam_schedule as $schedule)
{{--                                                                    {{$schedule->data->rooms->id}}--}}
                                                                    @if($schedule->data->rooms->id==$room->room_id)
                                                                        @php $myCount++; @endphp
                                                                    <p>
                                                                        {{$schedule->data->class_section->secCode}}
                                                                        {{$schedule->data->assessment->name}}
                                                                        {{$schedule->data->subject}}
                                                                    </p>
                                                                    @endif

                                                                @endforeach
                                                                @if($myCount==0)
                                                                    <div id="">Drop Exam</div>
                                                                @endif
                                                                <span hidden class="room_selected">{{$room->room_id}}</span>
                                                            </div>
                                                        @endif

                                                    </td>
                                                    {{--@php $checkK   =  0;@endphp
                                                    @php $myCount  =  0;@endphp
                                                    @php $subject  =  null;@endphp
                                                    @php $class_section   =  [];@endphp
                                                    @php $room   =  [];@endphp
                                                    @php $assessment   =  null;@endphp
                                                    @foreach ($exam_schedule as $single_exam_schedule)
                                                        @if ($single_exam_schedule->exam_plans_session_id == $singleSession->session_id && $single_exam_schedule->exam_date == \Carbon\Carbon::parse($day)->format('Y-m-d'))
                                                            @php $checkK   =  1;@endphp
                                                            @php $myCount++;@endphp
                                                            @php $subject[]   =  $single_exam_schedule->data->subject;@endphp
                                                            @php $assessment[]   =  $single_exam_schedule->data->assessment->name;@endphp
                                                            @php $class_section[]   =  $single_exam_schedule->data->class_section;@endphp
                                                            @php $rooms[]   =  $single_exam_schedule->data->rooms;@endphp
                                                            @php $pid[]  =  $singleSession->session_id;  @endphp
                                                        @endif
                                                    @endforeach
                                                    <td @if (($holiday<>1 && \Carbon\Carbon::parse($day)->format('l')<>"Sunday"))class="droppableTimeSlot ui-droppable" @endif>
                                                        <span class="session" hidden>{{ $singleSession->session_id }}</span>
                                                        <span class="date" hidden>{{\Carbon\Carbon::parse($day)->format('Y-m-d')}}</span>
                                                        @if ($holiday==1)
                                                            <span style="color: #ff0000">Holiday</span>
                                                        @elseif(\Carbon\Carbon::parse($day)->format('l')=="Sunday")
                                                            <span style="color: #ff0000">Sunday</span>
                                                        @else
                                                            @if ($checkK == 1)
                                                                @if ($myCount == 1)
                                                                    <div id="" class="droppableTimeSlot ui-droppable" style="padding-left: 10%;">
                                                                        <div id="pId">
                                                                            <div class="position-relative">
                                                                                <span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" color: red; padding-left: 50%; cursor: pointer;"></i></span>
                                                                            </div>
                                                                            <div>
                                                                                <b><h6 style="margin-bottom: 0rem; margin-top: 2px">{{$assessment[0]}}</h6></b>
                                                                            </div>
                                                                            <div class="text-mute">
                                                                                {{$subject[0]}}
                                                                            </div>
                                                                            <div class="text-mute">
                                                                                {{$class_section[0]->secCode}}
                                                                            </div>
                                                                            <div class="text-mute">
                                                                                @foreach($rooms[0] as $room)
                                                                                    <span>{{$room->room_number}}</span>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="outer-box box-outline-secondary">
                                                                        <div id="carouselExampleControls{{$day.$pid[0]}}" class="carousel slide" data-bs-ride="carousel">
                                                                            <div class="carousel-inner">
                                                                                <div id="carouselExampleControls{{ $day . $pid[0] }}" class="carousel slide" data-ride="carousel">
                                                                                    <div class="carousel-inner" style="
    padding-left: 10%;
">
                                                                                        <a href="{{route('exam-plan-session-details',[$examPlan,$singleSession->session_id])}}"  style="margin-left: 80%;"><i class="fa fa-info-circle"></i></a>
                                                                                        @for ($j = 0; $j < $myCount; $j++)
                                                                                            @if ($j == 0)
                                                                                                <div class="carousel-item active" id="pId{{ $pid[$j] }}">
                                                                                                    @else
                                                                                                        <div class="carousel-item" id="pId{{ $pid[$j] }}">
                                                                                                            @endif

                                                                                                            <div>
                                                                                                                <span style="padding:1px 6px; border-radius:4px">{{$class_section[$j]->secCode}}</span>
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                @foreach($rooms[$j] as $room)
                                                                                                                    <span style="padding:1px 6px; border-radius:4px">{{$room->room_number}}</span>
                                                                                                                @endforeach
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <span style="padding:1px 6px; border-radius:4px">{{$assessment[$j]}}</span>
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <span style="padding:1px 6px; border-radius:4px">{{$subject[$j]}}</span>
                                                                                                            </div>
                                                                                                            <div class="text-mute">
                                                                                                            </div>
                                                                                                            <div class="text-mute">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        @endfor
                                                                                                </div>
                                                                                                <a class="carousel-control-prev" href="#carouselExampleControls{{ $day . $pid[0] }}" role="button" data-slide="prev">
                                                                        <span class="carousel-control-prev-icon" aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-left" aria-hidden="true"></i> </span></span>
                                                                                                    <span class="sr-only">Previous</span>
                                                                                                </a>
                                                                                                <a class="carousel-control-next" href="#carouselExampleControls{{ $day . $pid[0] }}" role="button" data-slide="next">
                                                                        <span class="carousel-control-next-icon" aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-right" aria-hidden="true"></i> </span></span>
                                                                                                    <span class="sr-only">Next</span>
                                                                                                </a>

                                                                                    </div>
                                                                                    @endif
                                                                                    @else
                                                                                        <div id="">Drop Exam</div>
                                                                @endif
                                                            @endif
                                                    </td>--}}
                                                @endforeach
                                                {{--@foreach($allExamPlanSessions as $singleSession)
                                                    @php $checkK   =  0;@endphp
                                                    @php $myCount  =  0;@endphp
                                                    @php $subject  =  null;@endphp
                                                    @php $class_section   =  [];@endphp
                                                    @php $room   =  [];@endphp
                                                    @php $assessment   =  null;@endphp
                                                    @foreach ($exam_schedule as $single_exam_schedule)
                                                        @if ($single_exam_schedule->exam_plans_session_id == $singleSession->session_id && $single_exam_schedule->exam_date == \Carbon\Carbon::parse($day)->format('Y-m-d'))
                                                            @php $checkK   =  1;@endphp
                                                            @php $myCount++;@endphp
                                                            @php $subject[]   =  $single_exam_schedule->data->subject;@endphp
                                                            @php $assessment[]   =  $single_exam_schedule->data->assessment->name;@endphp
                                                            @php $class_section[]   =  $single_exam_schedule->data->class_section;@endphp
                                                            @php $rooms[]   =  $single_exam_schedule->data->rooms;@endphp
                                                            @php $pid[]  =  $singleSession->session_id;  @endphp
                                                        @endif
                                                    @endforeach
                                                    <td @if (($holiday<>1 && \Carbon\Carbon::parse($day)->format('l')<>"Sunday"))class="droppableTimeSlot ui-droppable" @endif>
                                                        <span class="session" hidden>{{ $singleSession->session_id }}</span>
                                                        <span class="date" hidden>{{\Carbon\Carbon::parse($day)->format('Y-m-d')}}</span>
                                                        @if ($holiday==1)
                                                            <span style="color: #ff0000">Holiday</span>
                                                        @elseif(\Carbon\Carbon::parse($day)->format('l')=="Sunday")
                                                            <span style="color: #ff0000">Sunday</span>
                                                        @else
                                                            @if ($checkK == 1)
                                                                @if ($myCount == 1)
                                                                    <div id="" class="droppableTimeSlot ui-droppable" style="padding-left: 10%;">
                                                                        <div id="pId">
                                                                            <div class="position-relative">
                                                                                <span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" color: red; padding-left: 50%; cursor: pointer;"></i></span>
                                                                            </div>
                                                                            <div>
                                                                                <b><h6 style="margin-bottom: 0rem; margin-top: 2px">{{$assessment[0]}}</h6></b>
                                                                            </div>
                                                                            <div class="text-mute">
                                                                                {{$subject[0]}}
                                                                            </div>
                                                                            <div class="text-mute">
                                                                                {{$class_section[0]->secCode}}
                                                                            </div>
                                                                            <div class="text-mute">
                                                                                @foreach($rooms[0] as $room)
                                                                                    <span>{{$room->room_number}}</span>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="outer-box box-outline-secondary">
                                                                        <div id="carouselExampleControls{{$day.$pid[0]}}" class="carousel slide" data-bs-ride="carousel">
                                                                            <div class="carousel-inner">
                                                                                <div id="carouselExampleControls{{ $day . $pid[0] }}" class="carousel slide" data-ride="carousel">
                                                                                    <div class="carousel-inner" style="
    padding-left: 10%;
">
                                                                                        <a href="{{route('exam-plan-session-details',[$examPlan,$singleSession->session_id])}}"  style="margin-left: 80%;"><i class="fa fa-info-circle"></i></a>
                                                                                        @for ($j = 0; $j < $myCount; $j++)
                                                                                            @if ($j == 0)
                                                                                                <div class="carousel-item active" id="pId{{ $pid[$j] }}">
                                                                                                    @else
                                                                                                        <div class="carousel-item" id="pId{{ $pid[$j] }}">
                                                                                                            @endif

                                                                                                            <div>
                                                                                                                <span style="padding:1px 6px; border-radius:4px">{{$class_section[$j]->secCode}}</span>
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                @foreach($rooms[$j] as $room)
                                                                                                                    <span style="padding:1px 6px; border-radius:4px">{{$room->room_number}}</span>
                                                                                                                @endforeach
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <span style="padding:1px 6px; border-radius:4px">{{$assessment[$j]}}</span>
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <span style="padding:1px 6px; border-radius:4px">{{$subject[$j]}}</span>
                                                                                                            </div>
                                                                                                            <div class="text-mute">
                                                                                                            </div>
                                                                                                            <div class="text-mute">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        @endfor
                                                                                                </div>
                                                                                                <a class="carousel-control-prev" href="#carouselExampleControls{{ $day . $pid[0] }}" role="button" data-slide="prev">
                                                                        <span class="carousel-control-prev-icon" aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-left" aria-hidden="true"></i> </span></span>
                                                                                                    <span class="sr-only">Previous</span>
                                                                                                </a>
                                                                                                <a class="carousel-control-next" href="#carouselExampleControls{{ $day . $pid[0] }}" role="button" data-slide="next">
                                                                        <span class="carousel-control-next-icon" aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-right" aria-hidden="true"></i> </span></span>
                                                                                                    <span class="sr-only">Next</span>
                                                                                                </a>

                                                                                    </div>
                                                                                    @endif
                                                                                    @else
                                                                                        <div id="">Drop Exam</div>
                                                                @endif
                                                            @endif
                                                    </td>
                                                @endforeach--}}
                                            </tr>
                                            @php $day->addDays(1); @endphp
                                        @endwhile
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div style="margin-top: 0px">
                                <form class="form-inline mr-auto" style="padding-bottom: 6px">
                                    <div class="search-element" style="width: 100%">
                                        <div class="form-group" style="width: 100%">
                                            <input class="form-control" type="text" id="search_class_name" onkeyup="search_class_names()" placeholder="Search Class" aria-label="Search" style="width: 100%">
                                        </div>
                                    </div>
                                </form>
                                <div style="height:615px;overflow-y: scroll;">
                                    @foreach($classes as $cls)
                                        <div class="card border-info draggableClass" id="search_class">
                                            <div class="card-body text-info">
                                                <div class="row">
                                                    <div class="col-sm-11">
                                                        <h4 class="card-title className" style="font-weight: bold;color: #757575;font-size: 15px">{{$cls->clsName}}</h4>
                                                        <div class="row">
                                                            <div class="col-6"><span class="badge badge-pill badge-warning-light">Total Students: <b>{{\App\Services\MyHelper::classStudent($cls->clsId)}}</b></span></div>
                                                            <div class="col-6"><span class="badge badge-pill badge-warning-light">Total Assessments: <b>{{\App\Services\MyHelper::classAssessmentCount($cls->clsId)}}</b></span>
                                                            </div>
                                                        </div>
                                                        @foreach($cls->subjects as $subject)
                                                            <div class="row">
                                                                <div class="col-4">
                                                                    {{$subject->code}}
                                                                    <p><small>({{$subject->subject_type}})</small></p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <ul>
                                                                        @foreach($subject->assessments as $ass)
                                                                            <li>{{$ass->name}}</li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                                <div class="col-2">
                                                                    @foreach($subject->assessments as $ass)
                                                                    <span class="badge badge-success-light" style="font-size: 10px">1/3</span>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                        {{--<div class="row">
                                                            <div class="col-4">
                                                                GEN MATH
                                                                <p><small>(Core)</small></p>
                                                            </div>
                                                            <div class="col-6">
                                                                <ul>
                                                                    <li>assignment 1</li>
                                                                    <li>assignment 2</li>
                                                                    <li>assignment 3</li>
                                                                    <li>assignment 4</li>
                                                                    <li>assignment 5</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-2">
                                                              <span class="badge badge-success-light" style="font-size: 10px">5/5</span>
                                                              <span class="badge badge-success-light" style="font-size: 10px">5/5</span>
                                                              <span class="badge badge-success-light" style="font-size: 10px">5/5</span>
                                                              <span class="badge badge-success-light" style="font-size: 10px">5/5</span>
                                                              <span class="badge badge-success-light" style="font-size: 10px">5/5</span>

                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-4">
                                                                ENG
                                                                <p><small>(Core)</small></p>
                                                            </div>
                                                            <div class="col-6">
                                                                <ul>
                                                                    <li>assignment 1</li>
                                                                    <li>assignment 2</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-2">
                                                                <span class="badge badge-success-light" style="font-size: 10px">1/2</span>
                                                                <span class="badge badge-success-light" style="font-size: 10px">1/2</span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-4">
                                                                Ass
                                                                <p><small>(MIL)</small></p>
                                                            </div>
                                                            <div class="col-6">
                                                            </div>
                                                            <div class="col-2">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-4">
                                                                HIN
                                                                <p><small>(MIL)</small></p>
                                                            </div>
                                                            <div class="col-6">
                                                                <ul>
                                                                    <li>assignment 1</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-2">
                                                                <span class="badge badge-success-light" style="font-size: 10px">1/1</span>
                                                            </div>
                                                        </div>--}}
                                                        <span hidden class="class_name">{{$cls->clsId}}</span>
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <i class="fa fa-info-circle" data-teaid="11" data-bs-toggle="modal" data-bs-target="#classInfo" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{--<div class="container-fluid" id="">
        @include('layouts.messages')
        <div class="card" style="margin-top: 1%">
            <div class="card-body">
                <form action="{{'retrieve-exam-schedule-plan'}}" method="get">
                    @csrf
                    <div class="row">
                        <div class="col-md-1"><span>Exam Plan</span></div>
                        <div class="col-md-3">
                            <select name="exam_plan" id="" class="select2" required>
                                <option value="" selected hidden disabled>Select Exam Plan</option>
                                @foreach($allExamPlan as $singlePlan)
                                    <option value="{{$singlePlan->id}}"
                                            @if($check==1)
                                            @if($singlePlan->id==$examPlan) selected
                                            @php
                                                $from  = \Carbon\Carbon::parse($singlePlan->exam_from);
                                                $till  = \Carbon\Carbon::parse($singlePlan->exam_till);
                                                $day   = \Carbon\Carbon::parse($singlePlan->exam_from);
                                            @endphp
                                            @endif
                                            @endif
                                    >{{$singlePlan->name}} [ {{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}} - {{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}} ]</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn-primary">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($check==1)
                <div id="examRoomAllocation">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <span>Exam Schedule Plan</span>
                                </div>
                                <div class="col-md-6" align="right">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th>Day/Session</th>
                                    @foreach($allExamPlanSessions as $singleSession)
                                        <th scope="col">{{$singleSession->session_name}}</th>
                                    @endforeach
                                </tr>
                                @while(($day->greaterThanOrEqualTo($from))&&($day->lessThanOrEqualTo($till)))
                                    <tr @if(\Carbon\Carbon::parse($day)->format('l')=="Sunday")
                                        style="background-color:#FF0000"
                                            @endif
                                    >
                                        <th scope="row">{{\Carbon\Carbon::parse($day)->format('d-m-Y')}} [ {{\Carbon\Carbon::parse($day)->format('l')}} ]</th>
                                        @foreach($allExamPlanSessions as $singleSession)
                                            @if(\Carbon\Carbon::parse($day)->format('l')<>"Sunday")
                                                <td scope="col"><span @click="retrieveExamSessionDetails('{{$singleSession->id}}','{{Carbon\Carbon::parse($day)->format('d-m-Y')}}','{{$singleSession->session_name}}')" data-toggle="modal" data-target="#newExamSessionModal">{{$singleSession->session_name}}</span></td>
                                            @else
                                                <td scope="col"></td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    @php $day->addDays(1); @endphp
                                @endwhile
                            </table>
                        </div>
                    </div>

                    <div class="modal fade" id="newExamSessionModal" role="dialog" style="margin-top: 4%">
                        <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Exam Schedule for @{{ date }} ( @{{ sessName }} )</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <form action="" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div align="right">
                                            <span v-if="!newSchedule" @click="newSchedule=true"> + Add New</span>
                                        </div>
                                        <div v-if="newSchedule">
                                            <div>
                                                <span>Room Number</span>
                                                <vue-multiselect v-model="values" :custom-label="nameWithLang" name="multiExamRoom[]" tag-placeholder="Add this as new tag" label="room_number" track-by="id" :options="options" :multiple="true" @input="elementSelect" :taggable="true"></vue-multiselect>
                                                --}}{{--<select name="" id="" class="select2" multiple>
                                                    <option value="" disabled selected hidden>Select Exam Room</option>
                                                    @foreach($examRooms as $sinRoom)
                                                        <option value="{{$sinRoom->id}}">{{$sinRoom->room_number}}</option>
                                                    @endforeach

                                                </select>--}}{{--
                                            </div>
                                            <div class="col-md-10"><span>Total Capacity : @{{ roomTotCapacity }}</span></div>
                                            <div class="row">
                                                <div class="col-md-1"><span>Class</span></div>
                                                <div class="col-md-5">
                                                    <vue-multiselect v-model="valuesCls" name="multiClass[]" tag-placeholder="Add this as new tag" label="name" track-by="id" :options="optionsCls" :multiple="true" @input="elementSelectCls" :taggable="true"></vue-multiselect>
                                                </div>
                                                <div class="col-md-1"><span>Section</span></div>
                                                <div class="col-md-5">
                                                    <vue-multiselect v-model="valuesSections" name="multiSections[]" tag-placeholder="Add this as new tag" label="name" track-by="id" :options="optionsSections" :multiple="true" @input="elementSelectSections" :taggable="true"></vue-multiselect>
                                                </div>
                                            </div>
                                            <div>
                                                <span>Total Students : @{{ totStuds }}</span>
                                            </div>
                                            <div>
                                                <div class="row">
                                                    --}}{{--<div class="card">
                                                        <div class="card-header"></div>
                                                        <div class="card-body">
                                                        </div>
                                                    </div>--}}{{--
                                                    <div class="col-md-4" v-for="(sinSec,index) in valuesSections">
                                                        <div class="card">
                                                            <div class="card-header"><span>@{{sinSec['name']}}</span></div>
                                                            <div class="card-body">
                                                                <div><span style="font-weight: bold">Core</span></div>
                                                                <div v-for="(sinSection,index) in allAssessments">
                                                                    <template v-if="index==sinSec['id']">
                                                                        <template v-for="(sinAss,ind) in sinSection">
                                                                            <div v-if="sinAss['type']=='core'">
                                                                                <input type="radio" v-if="sinAss['totStudents']>0" @change="sectionAssessment(index,sinAss['assId'],sinAss['totStudents'])" :key="sinAss['assName'].ind" :id="sinAss['assName'].ind" :value="sinAss['assId']" :name="index">
                                                                                <label :for="sinAss['assName'].ind">@{{sinAss['assName']}}[ @{{ sinAss['totStudents'] }} ]</label>
                                                                            </div>
                                                                        </template>
                                                                    </template>
                                                                </div>
                                                                <div>
                                                                    <span style="font-weight: bold">Elective</span>
                                                                </div>
                                                                <div v-for="(sinSection,index) in allAssessments">
                                                                    <template v-if="index==sinSec['id']">
                                                                        <template v-for="(sinAss,ind) in sinSection">
                                                                            <div v-if="sinAss['type']=='elective'">
                                                                                <input type="radio" v-if="sinAss['totStudents']>0" @change="sectionAssessment(index,sinAss['assId'],sinAss['totStudents'])" :key="sinAss['assName'].ind" :id="sinAss['assName'].ind" :value="sinAss['assId']" :name="index">
                                                                                <label :for="sinAss['assName'].ind">@{{sinAss['assName']}}[ @{{ sinAss['totStudents'] }} ]</label>
                                                                            </div>
                                                                        </template>
                                                                    </template>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div align="right">
                                                <span class="btn btn-primary" @click="saveExamPlan()" v-if="roomTotCapacity>=totStuds && roomTotCapacity>0 && totStuds>0">Save</span>
                                                <span @click="newSchedule=false" class="btn btn-default">Close</span>
                                            </div>

                                        </div>
                                        <div>

                                            <div v-for="(groups,index) in examPlans">
                                                <div v-for="(group,inde) in groups">
                                                    <div class="row">
                                                        <div class="col-md-10">
                                                            <table class="table-bordered" width="100%" style="margin-top: 1%">
                                                                <thead class="thead-dark">
                                                                <tr>
                                                                    <th>sl</th>
                                                                    <th>Room Name</th>
                                                                    <th>Section Name  --  Assessment Name[Qty]</th>
                                                                    <th>Seat Plan</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr v-for="(room,ind) in group">
                                                                    <td>@{{ ++ind }}</td>
                                                                    <td>@{{ room['roomName'] }}</td>
                                                                    <td>
                                                                        <span style="display: block" v-for="(ass,ind) in room['assess']">@{{ ass['secName'] }} -- @{{ ass['assName'] }} [ @{{ ass['qty'] }} ]</span>
                                                                    </td>
                                                                    <td>
                                                                        <span class="btn btn-primary" @click="roomSeatPlan(room['roomId'])" data-toggle="modal" data-target="#examSeatPlan">Seat</span>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-2" style="padding-bottom: 2%">
                                                            <span class="btn btn-danger" @click="deleteExamPlanGroup(inde)">Delete</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <table class="table-bordered" width="100%">
                                                --}}{{--<thead>
                                                <tr>
                                                    <td>sl</td>
                                                    <td>Room Name</td>
                                                    <td>Section Name  --  Assessment Name[Qty]</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(plan,index) in examPlans">
                                                    <td>@{{++index}}</td>
                                                    <td>@{{ plan['roomName'] }}</td>
                                                    <td>
                                                        <span style="display: block" v-for="(ass,ind) in plan['assess']">@{{ ass['secName'] }} -- @{{ ass['assName'] }} [ @{{ ass['qty'] }} ]</span>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>--}}{{--

                                                --}}{{--<thead>
                                                <tr>
                                                    <td>sl</td>
                                                    <td>Room Name</td>
                                                    <td>Section Name  --  Assessment Name[Qty]</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(plan,index) in examPlans">
                                                    <td>@{{++index}}</td>
                                                    <td>@{{ plan['roomName'] }}</td>
                                                    <td>
                                                        <span style="display: block" v-for="(ass,ind) in plan['assess']">@{{ ass['secName'] }} -- @{{ ass['assName'] }} [ @{{ ass['qty'] }} ]</span>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>--}}{{--


                                                --}}{{--<thead>
                                                <tr>
                                                    <td>sl</td>
                                                    <td>Section Name</td>
                                                    <td>Assessment Name</td>
                                                    <td>Room(s)</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(plan,index) in examPlans">
                                                        <td>@{{++index}}</td>
                                                        <td>@{{ plan['secName'] }}</td>
                                                        <td>@{{ plan['assName'] }}</td>
                                                        <td>
                                                            <span style="display: block" v-for="(room,ind) in plan['rooms']">@{{ room['room_name'] }} [ @{{ room['qty'] }} ]</span>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>--}}{{--
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        --}}{{--<button type="submit" class="btn btn-primary">Save</button>--}}{{--
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="examSeatPlan" role="dialog" style="margin-top: 4%">
                        <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Exam Seat</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <form action="" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div v-for="(col,index) in bench" class="col-md-6">
                                                <div v-for="ind in col['row']" :key="ind" class="col-md-12">
                                                    <div class="row">
                                                        <div v-for="indQty in col['qty']" :key="indQty" class="col-md-3">
                                                            <span v-for="(seat,key) in seats">
                                                                --}}{{--@{{ index }}
                                                                @{{ indQty }}
                                                                @{{ ind-1 }}--}}{{--
                                                                <span v-if="(seat['s']==ind-1)&&(seat['c']==indQty)&&(seat['b']==index)">
                                                                    @{{ seat['stud_name'] }}(@{{ seat['student_id'] }})
                                                                </span>
                                                                --}}{{--@{{ methodSeat(index,indQty,ind) }}
                                                                @{{ indQty*ind }}--@{{ index }}--@{{ indQty }}--@{{ ind-1 }}--@{{ seatNo }}--}}{{--
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        @endif
    </div>--}}

    @if($check==1)
        <div class="modal fade" id="selectClassAss" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content" style="border-radius: 1%;">
                    <div class="modal-header bg-primary-light">
                        <h5 class="modal-title col-12 text-center" id="example-Modal2" style="color: black">Section Assessment</h5>
                        <span class="" id="periodType"></span>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name"  class="text-success form-label">Class <span style="color: #FF0000">* </span></label>
                                    <select id="myClass" class="form-control"
                                            data-placeholder="Select Subject" tabindex="-1" style="" disabled>
                                        <option value="" selected>Select Section</option>
                                        @foreach($classes as $cls)
                                            <option value="{{$cls->clsId}}">{{$cls->clsName}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name"  class="text-success form-label">Select Section <span style="color: #FF0000">* </span></label>
                                    <select id="sections" class="form-control select2"
                                            data-placeholder="Select Section" tabindex="-1" style="width: 100%">
                                        <option value="" selected disabled>Select Section</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name"  class="text-success form-label">Select Subject <span style="color: #FF0000">* </span></label>
                                    <select id="subjects" class="form-control select2"
                                            data-placeholder="Select Subject" tabindex="-1"  style="width: 100%">
                                        <option value="" selected disabled>Select Subject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name"  class="text-success form-label">Select Grade Period <span style="color: #FF0000">* </span></label>
                                    <select id="grade_periods" class="form-control select2"
                                            data-placeholder="Select Grade Period" tabindex="-1"  style="width: 100%">
                                        <option value="" selected disabled>Select Grade Period</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name"  class="text-success form-label">Select Assessment <span style="color: #FF0000">* </span></label>
                                    <select id="assessments" class="form-control select2"
                                            data-placeholder="Select Assessment" tabindex="-1"  style="width: 100%">
                                        <option value="" selected disabled>Select Assessment</option>

                                    </select>
                                </div>
                            </div>
                            {{--<div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name"  class="text-success form-label">Select Room No <span style="color: #FF0000">* </span></label>
                                    <select id="roomNos" class="form-control select2"
                                            data-placeholder="Select Room" tabindex="-1" style="width: 100%" multiple>
                                        @foreach($exam_rooms as $room)
                                            <option value="{{$room->id}}">{{$room->room_number}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>--}}
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="saveExamSchedule">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        <span id="schedule_date" hidden></span>
                        <span id="session_id" hidden></span>
                        <span id="room_selected" hidden></span>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('custom-script')

    {{--<script>
        $(function () {
            $('#exam_plan').removeClass("active show");
            $('#exam_schedule_plan').addClass("active show");
            @if($check==1)
                /*let idDiv = new Vue({
                        el : '#examRoomAllocation',
                        components:{
                            'vue-multiselect': window.VueMultiselect.default,
                        },
                        data () {
                            return {
                                values           :  [],
                                valuesCls        :  [],
                                valuesSections   :  [],
                                options          :  [],
                                optionsCls       :  [],
                                optionsSections  :  [],

                                date             :  [],
                                sessId           :  [],
                                sessName         :  [],
                                newSchedule      :  false,
                                allAssessments   :  [],
                                sectionsAssess   :  [],
                                tmpSectionAssess :  [],
                                //totStuds       :  0,
                                examPlans        :  [],
                                seats            :  [],
                                bench            :  [],
                                sl               :  0,
                            }
                        },
                        methods: {

                            methodSeat(cols,seat,row){
                                console.log(cols,row,seat);
                                //this.sl ++;
                                var mySeat  = this.sl;
                                this.bench.forEach((col,index)=>{
                                    for (j=1;j<=col['qty'];j++){
                                        for (i=1;i<=col['row'];i++){
                                            if ((index===cols)&&(i===row)&&(j===seat)){
                                                //console.log(cols,row,seat);
                                                //return this.sl++;
                                            }
                                        }

                                    }
                                });
                            },

                            roomSeatPlan(roomId){
                                console.log(roomId);
                                let examPlan  =  '{{$examPlan}}';
                                axios({
                                    method   : 'get',
                                    url      : '{{route('exam-room-seat-plan')}}',
                                    params   : {
                                        date            :  this.date,
                                        sessionId       :  this.session,
                                        examPlanId      :  examPlan,
                                        roomId          :  roomId,
                                    },
                                    data     : {

                                    },
                                })
                                    .then(function (response) {
                                        if (response.data.status=="success"){
                                            console.log(response.data.status);
                                            idDiv.seats  =  response.data.seats;
                                            idDiv.bench  =  response.data.bench;
                                        }
                                        else if (response.data.status=="error"){
                                            alert(response.data.message);
                                        }
                                        else {

                                        }
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            deleteExamPlanGroup(group){
                                console.log(group);
                                if (confirm("Do you want to delete ? ")){
                                    axios({
                                        method   : 'delete',
                                        url      : '{{route('delete-exam-plan-assessment')}}',
                                        params   : {
                                        },
                                        data     : {
                                            group_id   :  group,
                                        },
                                    })
                                        .then(function (response) {
                                            if (response.data.status=="success"){
                                                console.log(response.data.status);
                                                idDiv.retrieveExamSessionDetails(idDiv.session,idDiv.date,idDiv.sessName)
                                            }

                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });
                                }
                            },

                            saveExamPlan(){
                                let examPlan  =  '{{$examPlan}}';
                                console.log(this.date,this.session,examPlan);

                                if (this.roomTotCapacity>=this.totStuds){
                                    axios({
                                        method   : 'post',
                                        url      : '{{route('save-exam-plan-assessment')}}',
                                        params   : {
                                        },
                                        data     : {
                                            date            :  this.date,
                                            sessionId       :  this.session,
                                            examPlanId      :  examPlan,
                                            sectionsAssess  :  this.sectionsAssess,
                                            rooms           :  this.values,
                                        },
                                    })
                                        .then(function (response) {
                                            if (response.data.status=="success"){
                                                console.log(response.data.status);
                                                idDiv.retrieveExamSessionDetails(idDiv.session,idDiv.date,idDiv.sessName)
                                            }
                                            else if (response.data.status=="error"){
                                                alert(response.data.message);
                                            }
                                            else {

                                            }
                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });
                                }
                                else {
                                    alert('Total Students must be less than total seat capacity');
                                }
                            },

                            sectionAssessment(secId,assId,assStudents){
                                //console.log(secId,assId);
                                if (assStudents>0){
                                    //this.totStuds  =  0;
                                    this.sectionsAssess.forEach((value , index) => {
                                        if (secId===value['secId']){
                                            this.sectionsAssess.splice(index,1);
                                        }
                                    });

                                    let tmp = {
                                        'assId'            :  assId,
                                        'secId'            :  secId,
                                        'assStudents'      :  assStudents,
                                        'assStudents_rem'  :  assStudents,
                                    };
                                    this.sectionsAssess.push(tmp);
                                    /!*this.sectionsAssess.forEach((value , index) => {
                                        this.totStuds += value['assStudents'];
                                    });*!/
                                    //console.log(this.sectionsAssess);
                                }
                            },

                            retrieveExamSessionDetails(sessId,date,sessName){
                                console.log(sessId,date);
                                this.date     =  date;
                                this.session  =  sessId;
                                this.sessName =  sessName;
                                let examPlan  =  '{{$examPlan}}';
                                axios({
                                    method   : 'get',
                                    url      : '{{route('retrieve-exam-plan-session-schedule')}}',
                                    params   : {
                                        examPlanId         :  examPlan,
                                        examPlanSessionId  :  sessId,
                                        examPlanDate       :  date
                                    },
                                })
                                    .then(function (response) {
                                        if (response.data.status==="success"){
                                            //console.log(response.data.schedule);
                                            idDiv.examPlans  =  response.data.schedule;
                                        }
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            elementSelect(selItems){
                                var item = JSON.parse((JSON.stringify(selItems)));
                                console.log(item);
                            },

                            nameWithLang ({ room_number, exam_capacity }) {
                                return `${room_number} — [${exam_capacity}]`
                            },

                            elementSelectCls(selItems){
                                let item = JSON.parse((JSON.stringify(selItems)));
                                //var item = JSON.stringify(selItems);
                                axios({
                                    method   : 'post',
                                    url      : '{{route('retrieve-class-sections')}}',
                                    params   : {
                                    },
                                    data    :   {
                                        class  :  item
                                    }
                                })
                                    .then(function (response) {
                                        idDiv.optionsSections    =   response.data.sections;
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            elementSelectSections(selItems){

                                /!*selItems.forEach((val,ind)=>{
                                    let check = false;
                                    let secId = null;
                                    let delIndex = null;
                                    this.tmpSectionAssess.forEach((value,ind)=>{
                                        if (val['id']==value){
                                            check  =  true;
                                            delIndex  =  ind;
                                            secId  =  val['id'];
                                        }
                                    });
                                    if (!check) {
                                        this.tmpSectionAssess.push(secId);
                                    }
                                    else {
                                        this.tmpSectionAssess.splice(delIndex,1);
                                    }
                                });
                                console.log(this.tmpSectionAssess);*!/

                                this.sectionsAssess.forEach((value , index) => {
                                    let check = false;
                                    selItems.forEach((val,ind)=>{
                                        if (val['id']==value['secId']){
                                            check  =  true;
                                        }
                                    });
                                    if (!check) {
                                        this.sectionsAssess.splice(index,1);
                                    }
                                });
                                //console.log(this.tmpSectionAssess);

                                let item = JSON.parse((JSON.stringify(selItems)));
                                axios({
                                    method   : 'post',
                                    url      : '{{route('retrieve-sections-assessments')}}',
                                    params   : {
                                    },
                                    data    :   {

                                        sections    :  item,
                                        examPlanId  :  '{{$examPlan}}',
                                    }
                                })
                                    .then(function (response) {
                                        idDiv.allAssessments    =   response.data.lastNetAssessment;
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            secWithCls ({ name, code }) {
                                return `${name} — [${code}]`
                            }

                        },
                        computed:{

                            seatNo(){
                                let seat  =  this.sl;
                                seat++;
                                return seat;
                            },

                            totStuds(){
                                let check = 0;
                                this.sectionsAssess.forEach((value , index) => {
                                    check += value['assStudents'];
                                });
                                return check;
                            },

                            roomTotCapacity(){
                                let cap  = 0;
                                this.values.forEach((sigRoom, index) => {
                                    cap += sigRoom['exam_capacity'];
                                });
                                return cap;
                            },
                        },
                        mounted(){
                            axios({
                                method   : 'get',
                                url      : '{{route('retrieve-exam-rooms')}}',
                                params   : {
                                },
                            })
                                .then(function (response) {
                                    idDiv.options    =   response.data.examRooms;
                                    //idDiv.values     =   response.data.allIdElements;
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        },
                        watch:{

                            newSchedule:function (value) {
                                if (this.newSchedule){
                                    console.log('true');
                                    axios({
                                        method   : 'get',
                                        url      : '{{route('retrieve-base-class')}}',
                                        params   : {
                                        },
                                    })
                                        .then(function (response) {
                                            idDiv.optionsCls    =   response.data.allClass;
                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });

                                }
                            }
                        }
                    });*/
            @endif

        });
    </script>--}}
    <script>
        $(function () {
            $('#exam_plan1').removeClass("active show");
            $('#exam_schedule_plan').addClass("active show");
            @if($check==1)

            $(".sort-droppableTimeSlot").disableSelection();

            $(".draggableClass").draggable({
                connectToSortable: ".droppableTimeSlot",
                helper: 'clone',
                revert: "invalid",
                start: function(event, ui) {
                    console.log("start drag")
                },
                stop: function(event, ui) {
                    console.log("stop drag")
                }
            });

            $(".droppableTimeSlot").droppable({
                tolerance: 'pointer',
                drop: function(event, ui) {
                    console.log("dropped");
                    let dropableValues = $(this);
                    console.log(dropableValues.find('.room_selected').text());
                    $('#selectClassAss').modal('show');
                    let draggableValues = $(ui.draggable);

                    let class_id = draggableValues.find('.class_name').text();
                    console.log(class_id);

                    let url = "{{route('retrieve-section')}}";
                    $.get(url, {ClasId  :  class_id}, function (data) {
                        $('#sections').empty();
                        $('#subjects').empty();
                        $('#sections').append('<option value="" selected disabled hidden>Select a Section</option>');
                        $('#subjects').append('<option value="" selected disabled hidden>Select a Subject</option>');
                        $.each(data.allSection, function (index, sectionObj) {
                            $('#sections').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                        });
                        $.each(data.classSubjects, function (index, subjectObj) {
                            $('#subjects').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                        });
                    });

                    $("#myClass").val(class_id).attr('selected', 'selected');

                    let session_id = dropableValues.find('.session').text();
                    let schedule_date = dropableValues.find('.date').text();
                    let room_selected = dropableValues.find('.room_selected').text();
                    $('#session_id').text(session_id);
                    $('#schedule_date').text(schedule_date);
                    $('#room_selected').text(room_selected);
                    console.log(session_id);
                }
            });

            $("#sections").change(function () {
                $('#subjects').val("");
                $('#subjects').trigger('change.select2');
                $('#assessments').empty();

                let secid   =   $('#sections').val();
                let url = "{{route('retrieve-section-details-exam-plan')}}";
                $.get(url, {section_id  :  secid,exam_plan_id: "{{$examPlan}}",}, function (data) {
                    console.log();
                    $('#grade_periods').empty();
                    $('#grade_periods').append('<option value="" selected disabled hidden>Select a Grade Period</option>');
                    let myCount =   0;
                    $.each(data.data.section_grade_periods, function (index, gpObj) {
                        myCount++;
                        $('#grade_periods').append('<option value="' + gpObj.id + '">' + gpObj.name + '</option>')
                    });
                    console.log(myCount);
                    if (myCount>0){
                        $('#grade_periods').attr('required',true);
                    }
                    else{
                        $('#grade_periods').attr('required',false);
                    }
                })
            });

            $("#grade_periods").change(function () {
                let subject_id  =   $("#subjects").val();
                let section_id  =   $("#sections").val();
                let grade_period_id  =   $("#grade_periods").val();
                let class_id  =   $("#myClass").val();
                console.log(section_id);
                if (section_id!==null&&subject_id!==null) {
                    var url = "{{route('retrieve-section-subject-assessments')}}";
                    $.get(url, {
                        subject_id      :   subject_id,
                        exam_plan_id    :   "{{$examPlan}}",
                        section_id      :   section_id,
                        grade_period_id   :   grade_period_id,
                        class_id        :   class_id
                    }, function (data) {
                        $('#assessments').empty();
                        $('#assessments').append('<option value="" selected disabled hidden>Select a Section</option>');
                        $.each(data.data.linked_assessments, function (index, myObj) {
                            $('#assessments').append('<option value="' + myObj.ass_id + '">' + myObj.ass_name + '</option>')
                        });
                    });
                }
            });

            $("#subjects").change(function () {
                $('#grade_periods').val("");
                $('#grade_periods').trigger('change.select2');
                $('#assessments').empty();
            });

            $('#saveExamSchedule').click(function () {
                // console.log($("#room_selected").text());
                let section_id  =   $("#sections").val();
                let subject_id  =   $("#subjects").val();
                let grade_period_id    =   $("#grade_periods").val();
                let assessment_id      =   $("#assessments").val();
                let room_no_id        =   $("#room_selected").text();
                // let room_no_ids        =   $("#roomNos").val();
                // let session_id         =   $("#session_id").text();
                let session_id         =   '{{$exam_session_id}}';
                let schedule_date      =   '{{$exam_date}}';
                // let schedule_date      =   $("#schedule_date").text();
                console.log(section_id,subject_id,grade_period_id,assessment_id,room_no_id,session_id,schedule_date);
                if(section_id!==null&&subject_id!==null&&grade_period_id!==null&&assessment_id!==null&&session_id!==''&&schedule_date!==''&&room_no_id!==null){
                    console.log('if');
                    axios({
                        method  : 'post',
                        url     : "{{route('save-exam-plan-section')}}",
                        data  : {
                            section_id      : section_id,
                            subject_id      : subject_id,
                            grade_period_id : grade_period_id,
                            assessment_id   : assessment_id,
                            room_no_id     : room_no_id,
                            session_id      : session_id,
                            schedule_date   : schedule_date,
                            exam_plan_id    : "{{$examPlan}}",
                            _token          : "{{csrf_token()}}"
                        },
                    })
                        .then(function (response) {
                            myData  =   response.data;
                            console.log(myData);
                            if (myData.status=="success"){
                                $('#selectClassAss').modal('toggle');
                            }
                            else{
                                alert(myData.message);
                            }
                        })
                        .catch(function (error) {

                        });
                }
                else {
                    console.log('else');
                }
            });

            @endif

            $('#exam_plan').change(function () {
                let exam_id = $(this).val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-exam-date')}}",
                    params  : {
                        exam_id  :  exam_id,
                    },
                })
                    .then(function (response) {
                        let myResponse  =   response.data;
                        if(myResponse.status==="success") {
                            $('#exam_date').empty();
                            $('#exam_session').empty();
                            $('#exam_date').append('<option value="" hidden disabled selected>Select a date</option>');
                            $('#exam_session').append('<option value="" selected disabled hidden>Select a Session</option>');

                            $.each(myResponse.myDates, function (index, speObj) {
                                console.log(speObj);
                                $('#exam_date').append('<option value="' + speObj + '">' + speObj + '</option>');
                            });

                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('#exam_date').change(function () {
                let exam_date =   $(this).val();
                let exam_id =   $('#exam_plan').val();
                console.log(exam_date,exam_id);
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-exam-date-session')}}",
                    params  : {
                        exam_id     :  exam_id,
                        exam_date   :   exam_date
                    },
                })
                    .then(function (response) {
                        let myResponse  =   response.data;
                        if(myResponse.status==="success") {
                            $('#exam_session').empty();
                            $('#exam_session').append('<option value="" selected disabled hidden>Select a Session</option>');

                            $.each(myResponse.mySessions, function (index, speObj) {
                                console.log(speObj);
                                $('#exam_session').append('<option value="' + speObj.id + '">' + speObj.session_name + '</option>');
                            });

                        }
                    })
                    .catch(function (error) {

                    });
            });


        });

        function search_class_names() {
            let input = document.getElementById("search_class_name");
            let filter = input.value.toLowerCase();
            let nodes = document.getElementsByClassName('draggableClass');

            for (i = 0; i < nodes.length; i++) {
                if (nodes[i].innerText.toLowerCase().includes(filter)) {
                    nodes[i].style.display = "block";
                } else {
                    nodes[i].style.display = "none";
                }
            }
        }
    </script>

@endsection
