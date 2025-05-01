@extends('layouts_new.master')
@section('title')
    Class Schedules
@endsection
@section('custom-css')
    {{--<link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <link href="{{ URL::asset('/new_UI/mdtimepicker.css')}}" rel="stylesheet" type="text/css">--}}

    <style>
        .cusbadge {
            position: relative;
            width: auto;
            cursor: pointer;
            text-align: left;
            user-select: none;
            -webkit-transform: translateZ(0);
            -webkit-font-smoothing: antialiased
        }

        #trigger a {
            display: block;
            height: 100%;
            width: 100%;
        }

        .dialog {

            background: #fff;
            bottom: -200%;
            color: #666;
            display: block;
            left: 30px;
            opacity: 0;
            /*padding: 25px;*/
            pointer-events: none;
            position: absolute;
            width: 100%;
            transform: translateY(10px);
            transition: all .25s ease-out;
            padding-left: 25px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        #trigger:hover~.dialog,
        #trigger:hover+.dialog #trigger:active~.dialog,
        #trigger:active+.dialog {
            opacity: 1;
        }

        .dialog:target {
            opacity: 1;
            pointer-events: auto;
        }

        #open3 {
            background: #d4e8f5;
            border: 1px solid #bce6f1;
            width: fit-content;
            padding-right: 20px;
        }

        .droppableTimeSlot {
            min-width: 180px;
            min-height: 120px;
        }
        .select2{
            width: 100%;
        }
    </style>
    <style>
        /* (A) TABLE WRAPPER */
        #demoDW {
            width: 100%;
            max-height: 500px;
            overflow: auto;
        }

        /* (B) STICKY HEADERS */
        #demoDT th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
        #demoDT th[scope=row] {
            left: 0;
            z-index: 1;
        }

        /* (C) COSMETICS - NOT IMPORTANT */
        #demoDT th{
          /*  font-size: 20px;
            padding: 10px;*/
         /*   text-align: left;*/
            /*min-width: 500px;*/
        }
        #demoDT th { background: #e4ebff; }
        #demoDT td { background: #f9fafc; }
    </style>

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/class Time Table.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Class Time Table</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Class Schedule</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Class Time Table</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div id="success_message">

            </div>
            <div class="card" style="margin-bottom: 5px">
                <div class="card-body">
                    <form id="myForm" action="{{ route('retrieve-section-time-table') }}" method="post">
                        @csrf
                        <div class="row">
                            @if ($show == 0)
                                @include('deptclass.academic_header')
                            @elseif($show==1)
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="clas">Class</label>
                                        <select id="clas" class="form-control select2" name="clas" required>
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach ($allClass as $singleClass)
                                                @if ($clas == $singleClass->id)
                                                    <option value="{{ $singleClass->id }}" selected>{{ $singleClass->name }}
                                                    </option>
                                                @else
                                                    <option value="{{ $singleClass->id }}">{{ $singleClass->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="section">Section</label>
                                        <select id="section" class="form-control select2" name="section" required>
                                            <option value="" selected disabled hidden>Select a Section</option>
                                            @foreach ($allClassSections as $singleSection)
                                                @if ($section == $singleSection->id)
                                                    <option value="{{ $singleSection->id }}" selected>
                                                        {{ $singleSection->name }}</option>
                                                @else
                                                    <option value="{{ $singleSection->id }}">{{ $singleSection->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-2 col-sm-2">
                                <div class="form-group">
                                    <label class="text-success form-label" for="scheduleDate">Date</label>
{{--                                    <input type="text" class="form-control my_date_picker" value="{{ $scheduleDate }}"--}}
{{--                                           name="scheduleDate" id="scheduleDate">--}}
                                    <input type="date" class="form-control" value="{{ $scheduleDate }}"
                                           name="scheduleDate" id="scheduleDate">

                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2">
                                <div class="form-group">
                                    <input type="submit" value="Search" class="btn btn-primary" style="margin-top: 10%">
                                </div>
                            </div>
                        </div>
                    </form>
                    {{--<div class="col-2">
                            <input type="text" id="timepicker-12-hr" name="timepicker-12-hr" class="timepicker-12-hr form-control">
                    </div>--}}
                   {{-- <input class="form-control" type="text" id="timepicker"/>--}}

                </div>
            </div>
            @if ($show == 1)
                <div class="card" style="margin-bottom: 5px">
                    <div class="card-body" style="margin: 0px; padding-bottom: 10px; padding-top:15px">
                       {{-- <form action="{{route('import_class_schedules')}}" id="import_class_schedules" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group"
                                         style="text-align: center; font-size:14px; font-weight:700; padding-top:4px">
                                        Import Class Schedule
                                    </div>
                                </div>
                                <div class="col-md-3" style="padding-top:4px">
                                    <input type="file" class="form-control" id="import_class_schedule" name="import_class_schedule" required>
                                    <input type="hidden" name="class" value="{{ $clas }}" required>
                                    <input type="hidden" name="section" value="{{ $section }}" required>
                                    <input type="hidden" name="date" value="{{ $scheduleDate }}" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" value="Import Schedule" class="btn btn-primary">Import
                                        Schedule
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group"
                                         style="text-align: left; padding-top:5px">
                                        <a href="{{ route('class_schedule_sample') }}">Download Sample Excel File</a>
                                    </div>
                                </div>
                            </div>
                        </form>--}}
                        <div class="row">
                            <div class="col-8">
                                <form method="POST" enctype="multipart/form-data" action="{{route('import_class_schedules')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-4">
                                            {{-- <input type="file" name="file" class="form-control">--}}
                                            <input type="file" class="form-control" id="import_class_schedule" name="import_class_schedule" required>
                                            <input type="hidden" name="class" value="{{ $clas }}" required>
                                            <input type="hidden" name="section" value="{{ $section }}" required>
                                            <input type="hidden" name="date" value="{{ $scheduleDate }}" required>
                                        </div>
                                        <div class="col-2">
                                            <button type="submit" class="btn btn-success btn-sm" style="margin-top: 1%">import</button>
                                        </div>
                                    </div>
                                    <a href="{{ route('class_schedule_sample',[$section_details->id]) }}">Download Sample Excel File</a>
                                </form>
                                <a class="btn btn-success btn-sm" href="{{route('class_schedule_export',[$section_details->id,$scheduleDate])}}">Export</a>
                            </div>
                            <div class="col-4">
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#copyModel"> Copy </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div @if($edit) class="col-9" @else class="col-12" @endif >
                        <div class="box">
                            <div class="box-header with-border bg-success text-white">
                                <h4 class="box-title">Timetable (TimeSet : {{ $sectionTimeSet->tsName }})  <span style="color: #29d720">For {{$class_details->name}} ({{$section_details->name}})</span></h4>

                                {{-- <i class="fa fa-plus" aria-hidden="true" style="" data-toggle="modal" data-target="#selectTeacher"></i> --}}
                            </div>
                            <div class="box-body">
                                <div id="demoDW"  class="table-responsive" style="height: 600px;overflow: scroll">
                                    <table id="demoDT" class="table time-table text-center" style="text-align: center">
                                        <thead class="text-nowrap">
                                        <tr>
                                            <th width="50">Day</th>
                                            @foreach ($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                <th>
                                                        <span
                                                            style="display: block">{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                    <span
                                                        style="display: block">{{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->start_time)->format('h:i') }}
                                                            -
                                                            {{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->end_time)->format('h:i') }}</span>
                                                </th>
                                            @endforeach

                                        </tr>
                                        </thead>
                                        <tbody class="text-nowrap">

                                        @for($i=0;$i<$diff_start_end;$i++)
                                            @php
                                                $holiday  =   \App\Services\MyHelper::checkHoliday($dayDate[$i][1]);
                                                $edit_new = Carbon\Carbon::now()->lt(\Carbon\Carbon::parse($dayDate[$i][1]));
                                                if(Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($dayDate[$i][1]))){
                                                    $cur_date   =   \Carbon\Carbon::parse($dayDate[$i][1]);
                                                    $edit_new   =   $cur_date->isSameDay();
                                                }


                                            @endphp
                                            {{--@if (Carbon\Carbon::now()->eq(\Carbon\Carbon::parse($dayDate[$i][1])))
                                                $edit_new   =   true;
                                            @endif--}}
                                           {{-- --@if($edit_new) y @else n @endif ----}}
                                            <tr>
                                                <th scope="row" class="text-nowrap" style="font-weight: 600">
                                                    @if($holiday==1)
                                                        <span style="display: block;color: red">{{$dayDate[$i][0]}}</span>
                                                        <span style="display: block;color: red">{{$dayDate[$i][1]}}</span>
                                                    @else
                                                        <span style="display: block">{{$dayDate[$i][0]}}</span>
                                                        <span style="display: block">{{$dayDate[$i][1]}}</span>
                                                    @endif
                                                </th>

                                                @foreach ($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                    @php $check   =  0;@endphp
                                                    @php $count   =  0;@endphp
                                                    @php $tID     =  null;@endphp
                                                    @php $subID   =  null;@endphp
                                                    @php $roomID  =  null;@endphp
                                                    @php $pid     =  null;@endphp
                                                    @php $category_short_code = null;@endphp
                                                    @foreach ($retrieveSectionTimeTables as $retrieveSingleSectionTimeTables)
                                                        @if ($retrieveSingleSectionTimeTables->period_id == $singleSectionTimeSetPeriod->id && $retrieveSingleSectionTimeTables->day == $dayDate[$i][0]  && $retrieveSingleSectionTimeTables->date == \Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))
                                                            @php $check   =  1; @endphp
                                                            @php $count++; @endphp
                                                            @php $tID[]     =  $retrieveSingleSectionTimeTables->teacher_id;  @endphp
                                                            @php $subID[]   =  $retrieveSingleSectionTimeTables->subject_id;  @endphp
                                                            @php $roomID[]  =  $retrieveSingleSectionTimeTables->room_id;  @endphp
                                                            @php $pid[]  =  $retrieveSingleSectionTimeTables->id;  @endphp
                                                            @php $category_short_code[]  =  $retrieveSingleSectionTimeTables->category_short_code;  @endphp
                                                        @endif
                                                    @endforeach

                                                    @if ($check == 1)
                                                        <td @if ($holiday<>1  && $singleSectionTimeSetPeriod->break <> 1 && $edit_new<>false) class="droppableTimeSlot ui-droppable" @endif>
                                                            @if ($holiday==1)
                                                                <span style="color: #ff0000">Holiday</span>
                                                            @elseif($singleSectionTimeSetPeriod->break == 1)
                                                                <span style="color: #ff0000">{{$singleSectionTimeSetPeriod->period_name}}</span>
                                                            @else
                                                                <div id="droppableTimeSlotPeriod{{ $singleSectionTimeSetPeriod->id }}{{ $dayDate[$i][0] }}"
                                                                     class="card droppableTimeSlot ui-droppable" style="border:1px solid grey">
                                                                        <span class="period"
                                                                              hidden>{{ $singleSectionTimeSetPeriod->id }}</span>
                                                                    <span class="periodName"
                                                                          hidden>{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                                    <span class="day"
                                                                          hidden>{{ $dayDate[$i][0] }}</span>
                                                                    <span class="date"
                                                                          hidden>{{ $dayDate[$i][1] }}</span>
                                                                    @if ($count == 1)
                                                                        @php $tname = App\Services\MyHelper::getUserDetail('teacher',$tID[0]) @endphp
                                                                        @php $teachers_details = App\Services\MyHelper::singleUserDetail($tID[0], 'teacher') @endphp
                                                                        @php $sname = App\Services\MyHelper::subjectDetails($subID[0]) @endphp
                                                                        @php $rname = App\Services\MyHelper::schoolRoomName($roomID[0]) @endphp



                                                                        <div id="pId{{ $pid[0] }}">

                                                                            <div class="position-relative">
                                                                                <div style="float: left" class="position-absolute">
                                                                                    @if($category_short_code[0])
                                                                                        <span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">{{$category_short_code[0]}}</span>
                                                                                    @endif
                                                                                </div>
                                                                                <img class="avatar avatar-lg rounded-circle bg-warning-light"
                                                                                     src="{{ $teachers_details['photo_thumbnail'] }}"
                                                                                     alt="">
                                                                                {{-- <button type="button" class="btn-close position-absolute top-0 end-0 btn-custom-close" aria-label="Close"></button> --}}
                                                                                @if($edit_new)
                                                                                    <span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" style="margin-top:5px; margin-right: 56px; color: red"
                                                                                             aria-hidden="true"
                                                                                             style=" color: red; padding-left: 5px; cursor: pointer;"
                                                                                             data-pid="{{ $pid[0] }}"
                                                                                             data-periodid="{{ $singleSectionTimeSetPeriod->id }}"
                                                                                             data-day="{{ $dayDate[$i][0] }}"
                                                                                             data-date="{{ $dayDate[$i][1] }}"
                                                                                             data-periodname="{{ $singleSectionTimeSetPeriod->period_name }}"></i></span>
                                                                                @endif
                                                                            </div>
                                                                            <div>
                                                                                <b>
                                                                                    <h6
                                                                                        style="margin-bottom: 0rem; margin-top: 2px">
                                                                                        {{ $teachers_details['first_name'] . ' ' . $teachers_details['last_name'] }}
                                                                                    </h6>
                                                                                </b>
                                                                            </div>
                                                                            <div class="badge badge-pill badge-warning">
                                                                                {{ $sname }}
                                                                            </div>
                                                                            <div class="text-success text-bold">
                                                                                Room No.: {{ $rname }}
                                                                            </div>


                                                                        </div>

                                                                    @else

                                                                        <div class="outer-box box-outline-secondary">
                                                                            <div id="carouselExampleControls{{$i.$pid[0]}}" class="carousel slide" data-bs-ride="carousel">
                                                                                <div class="carousel-inner">

                                                                                    <div id="carouselExampleControls{{ $i . $pid[0] }}"
                                                                                         class="carousel slide" data-ride="carousel">
                                                                                        <div class="carousel-inner"
                                                                                             style="min-width: 200px">




                                                                                            @for ($j = 0; $j < $count; $j++)
                                                                                                @php $tname = App\Services\MyHelper::getUserDetail('teacher',$tID[$j]) @endphp
                                                                                                @php $teachers_details1 = App\Services\MyHelper::singleUserDetail($tID[$j], 'teacher') @endphp
                                                                                                @php $sname = App\Services\MyHelper::subjectDetails($subID[$j]) @endphp
                                                                                                @php $rname = App\Services\MyHelper::schoolRoomName($roomID[$j]) @endphp


                                                                                                @if ($j == 0)
                                                                                                    <div class="carousel-item active"
                                                                                                         id="pId{{ $pid[$j] }}">
                                                                                                        @else
                                                                                                            <div class="carousel-item"
                                                                                                                 id="pId{{ $pid[$j] }}">
                                                                                                                @endif

                                                                                                                <div class="position-relative">
                                                                                                                    <div style="float: left" class="position-absolute">
                                                                                                                        @if($category_short_code[$j])
                                                                                                                            <span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">{{$category_short_code[$j]}}</span>
                                                                                                                        @endif
                                                                                                                    </div>
                                                                                                                    <img class="avatar avatar-lg rounded-circle bg-warning-light"
                                                                                                                         src="{{ $teachers_details1['photo_thumbnail'] }}"
                                                                                                                         alt="">

                                                                                                                </div>
                                                                                                                @if($edit_new)
                                                                                                                    <i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" style="margin-right: 56px; color: red"
                                                                                                                       aria-hidden="true"
                                                                                                                       style=" color: red; padding-left: 5px;cursor: pointer;"
                                                                                                                       data-pid="{{ $pid[$j] }}"
                                                                                                                       data-periodid="{{ $singleSectionTimeSetPeriod->id }}"
                                                                                                                       data-day="{{ $dayDate[$i][0] }}"
                                                                                                                       data-date="{{ $dayDate[$i][1] }}"
                                                                                                                       data-periodName="{{ $singleSectionTimeSetPeriod->period_name }}"></i>
                                                                                                                @endif
                                                                                                                <div>
                                                                                                                    <b>
                                                                                                                        <h6
                                                                                                                            style="margin-bottom: 0rem; padding-top: 5px">
                                                                                                                            {{ $teachers_details1['first_name'] . ' ' . $teachers_details1['last_name'] }}
                                                                                                                        </h6>
                                                                                                                    </b>
                                                                                                                </div>
                                                                                                                <div class="badge badge-pill badge-warning">
                                                                                                                    {{ $sname }}
                                                                                                                </div>
                                                                                                                <div class="text-success text-bold">
                                                                                                                    Room No.: {{ $rname }}
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            @endfor

                                                                                                    </div>
                                                                                                    <a class="carousel-control-prev"
                                                                                                       href="#carouselExampleControls{{ $i . $pid[0] }}"
                                                                                                       role="button" data-bs-slide="prev">
                                                                        <span class="carousel-control-prev-icon"
                                                                              aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-left"
                                                                                   aria-hidden="true"></i> </span></span>
                                                                                                        <span class="sr-only">Previous</span>
                                                                                                    </a>
                                                                                                    <a class="carousel-control-next"
                                                                                                       href="#carouselExampleControls{{ $i . $pid[0] }}"
                                                                                                       role="button" data-bs-slide="next">
                                                                        <span class="carousel-control-next-icon"
                                                                              aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-right"
                                                                                   aria-hidden="true"></i> </span></span>
                                                                                                        <span class="sr-only">Next</span>
                                                                                                    </a>
                                                                                        </div>


                                                                                        @endif
                                                                                    </div>
                                                            @endif
                                                        </td>
                                                    @else
                                                        <td @if ($holiday<>1 && $singleSectionTimeSetPeriod->break <> 1 && $edit_new<>false) class="droppableTimeSlot ui-droppable" @endif>
                                                            @if ($holiday==1)
                                                                <span style="color: #ff0000">Holiday</span>
                                                            @elseif($singleSectionTimeSetPeriod->break == 1)
                                                                <span style="color: #ff0000">{{$singleSectionTimeSetPeriod->period_name}}</span>
                                                               {{-- @elseif ($edit_new)
                                                                    <span style="color: #ff0000"></span>--}}
                                                            @else
                                                                <div id="droppableTimeSlotPeriod{{ $singleSectionTimeSetPeriod->id }}{{ $dayDate[$i][0] }}">
                                                                    <span class="period" hidden>{{ $singleSectionTimeSetPeriod->id }}</span>
                                                                    <span class="periodName" hidden>{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                                    <span class="day" hidden>{{ $dayDate[$i][0] }}</span>
                                                                    <span class="date" hidden>{{ $dayDate[$i][1] }}</span>
                                                                    <span class="periodType" hidden></span>
                                                                    <div id="hidden12Monday">Drop Teacher</div>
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
                                <!-- table-responsive -->
                            </div>

                        </div>
                    </div>


                    @if($edit)
                        <div class="col-3">
                            <div style="margin-top: 0px">
                                <form class="form-inline mr-auto" style="padding-bottom: 6px">
                                    <div class="search-element" style="width: 100%">
                                        <div class="form-group" style="width: 100%">
                                            <input class="form-control" type="text" id="search_teacher2" onkeyup="search_teacher1()" placeholder="Search Teacher" aria-label="Search" style="width: 100%">
                                        </div>
                                    </div>
                                </form>

                                <div id="teacher-target" class="row" style="height: 600px;overflow: scroll">
                                    @foreach ($teachers as $tea){{---:{{ $tea['first_name'] }}:---}}
                                        @if (count($tea['subjects']['core']) > 0 || count($tea['subjects']['elective']) > 0 || count($tea['subjects']['mil']) > 0)
                                    <div class="col-12 col-sm-6 col-md-12 col-lg-12" id="">
                                        <div class="card draggableTeacher">
                                            <div class="card-body position-relative">
                                                <div class="position-absolute" style="right:10px; top:10px;">
                                                    <i class="glyphicon glyphicon-info-sign teacher-drop-down teacherTimeSlots" data-bs-target="#classInfo" data-bs-toggle="modal" aria-expanded="false" data-teaid="{{ $tea['id'] }}"></i>
                                                </div>
                                                <div class="d-flex flex-row align-items-center">
                                                    <div>
                                                        <img src="{{ $tea['photo_thumbnail'] }}"
                                                             style="border-radius: 50%;width: 60px;height: 60px;" class="img-fluid"
                                                             alt="Cinque Terre">
                                                    </div>
                                                    <div class="d-flex flex-column ms-md-2 ms-xl-2 ms-xxl-50">
                                                        <div>
                                                            <span class="fw-bold fs-6 teacherName">{{ $tea['first_name'] }} {{ $tea['last_name'] }}</span>
                                                            <span class="teacherId" hidden>{{ $tea['id'] }}</span>
                                                            <span class="imageUrl" hidden>{{ $tea['photo_thumbnail'] }}</span>
                                                        </div>
                                                        <div>
                                                            <span class="fs-6">Designation : {{ $tea['designation'] }}</span>
                                                        </div>
                                                        <div>
                                                            <span class="fs-6">Qualification : {{--{{ $tea['qualification'] }}--}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    @foreach($tea['subjects']['core'] as $subjects)

                                                        <span class="badge badge-pill badge-primary mt-2">{{ $subjects->name }}</span>
                                                    @endforeach
                                                    @foreach($tea['subjects']['elective'] as $subjects)

                                                        <span class="badge badge-pill badge-info mt-2 ">{{ $subjects->name }}</span>
                                                    @endforeach
                                                    @foreach($tea['subjects']['mil'] as $subjects)
                                                        <span class="badge badge-pill badge-dark mt-2 ">{{ $subjects->name }}</span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

    @if($show==1 && $edit_new)
        <!-- teacher class info Modal -->
            <div class="modal fade" id="classInfo" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg " role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card-header bg-primary-light">
                                        <h3 class="card-title">Timetable (TimeSet : {{ $sectionTimeSet->tsName }})</h3>
                                    </div>
                                    <div class="table-responsive" style="height: 500px;overflow: scroll;">
                                        <table class="table card-table  table-bordered table-vcenter text-nowrap"
                                               id="tablescroll" style="text-align: center">
                                            <thead>
                                            <tr>
                                                <th>Day</th>
                                                @foreach ($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                    <th>
                                                        <span
                                                            style="display: block">{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                        <span
                                                            style="display: block">{{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->start_time)->format('h:i') }}
                                                            -
                                                            {{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->end_time)->format('h:i') }}</span>
                                                    </th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>

                                            @for($i=0;$i<$diff_start_end;$i++)
                                                <tr>
                                                    <td class="text-nowrap" style="font-weight: 600">
                                                        <span style="display: block">{{$dayDate[$i][0]}}</span>
                                                        <span style="display: block">{{$dayDate[$i][1]}}</span>
                                                    </td>
                                                    @foreach($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                        <td>
                                                            <div @if($singleSectionTimeSetPeriod->break==0)id="pid{{$singleSectionTimeSetPeriod->id}}{{$dayDate[$i][1]}}" @endif>
                                                                @if($singleSectionTimeSetPeriod->break==1)
                                                                    <span style="color: #ff0000">Break</span>
                                                                @else
                                                                    {{--<i class="fa fa-times-circle" aria-hidden="true" style="color: #FF0000;font-size: 18px"></i>--}}
                                                                    <i class="fa fa-check-circle" aria-hidden="true" style="color: limegreen;font-size: 18px"></i>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endfor

                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- table-responsive -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- timetable elective class info Modal -->
            {{--<div class="modal fade" id="info" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm " role="document" style="margin-top: 15%">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="example-Modal6">Elective Subject Info </h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <p><span style="font-weight: bold">Teacher Name</span>: Abinash Talukdar</p>
                                    <p><span style="font-weight: bold">Subject</span>: General Science</p>
                                    <p><span style="font-weight: bold">Room No</span>: 404</p>

                                    <!-- table-responsive -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>--}}

            <!-- timetable elective class info Modal -->
            <div class="modal fade" id="selectTeacher" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document" style="">
                    <div class="modal-content" style="border-radius: 1%;">
                        <div class="modal-header bg-primary-light">
                            <h5 class="modal-title col-12 text-center" id="example-Modal2" style="color: black">Period detail</h5>
                            <span class="" id="periodType"></span>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <b class="text-success">Day:</b> <span class="badge badge-pill badge-primary mt-2" id="periodDayDis"></span>
                                </div>
                                <div class="col-md-4">
                                    <b class="text-success">Date:</b> <span class="badge badge-pill badge-primary mt-2" id="periodDateDis"></span>
                                </div>
                                <div class="col-md-4">
                                    <b class="text-success">Period:</b> <span class="mt-2" style="font-size: 15px; color:red"
                                                         id="periodDis"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <b class="text-success">Name:</b> <span class="badge badge-pill badge-primary mt-2" id="teacherCls"></span>
                                </div>
                            </div>
                            <div class="row" style="">
                                <div class="col-md-12 mt-2">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Select Subject <span style="color: #FF0000">* </span></label>
                                        <select id="teacherSubjects" class="form-control select2"
                                                data-placeholder="Select Subject" tabindex="-1" style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12" id="SubjectsCategoryDiv">
                                    <div class="form-group">
                                        <label for="recipient-name" class="form-control-label">Select Subject Category</label>
                                        <select id="SubjectsCategory" class="form-control select2" style="width: 100%">
                                            <option value="">Select Subject Category</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Select Room No. <span style="color: #FF0000">* </span></label>
                                        <select id="timeslotrooms" class="form-control select2"
                                                data-placeholder="Select Room" tabindex="-1" aria-hidden="true" style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" name="periodType" value="this"
                                                       checked>
                                                <span class="custom-control-label">This period</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" name="periodType" value="all">
                                                <span class="custom-control-label">Current session periods</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" name="periodType" value="date_range">
                                                <span class="custom-control-label">Date Range</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="ClassDiv" hidden>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">From</label>
                                            <input class="form-control" type="date" id="date_from" {{--value="{{$AcademicSession->start_date}}"--}} name="date_from">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">To</label>
                                            <input class="form-control" type="date" id="date_till" {{--value="{{$AcademicSession->end_date}}"--}} name="date_till">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="saveTeacherTimeSlot">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <span id="periodTeacherId" hidden></span>
                            <span id="TeacherImage" hidden></span>
                            <span id="periodDay" hidden></span>
                            <span id="periodDate" hidden></span>
                            <span id="periodId" hidden></span>
                            <span id="subCategory" hidden></span>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Merge Teacher Data --}}
            <div class="modal fade" id="mergeTeacher" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document" style="">
                    <div class="modal-content"  style="border-radius: 1%;">
                        <div class="modal-header bg-primary-light">
                            <h5 class="modal-title col-12 text-center" id="example-Modal2" style="color: black">Merge Period Detail</h5>
                            <span class="" id="periodType"></span>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <b class="text-success">Day:</b> <span class="badge badge-pill badge-primary mt-2" id="MergeperiodDayDis"></span>
                                </div>
                                <div class="col-md-4">
                                    <b class="text-success">Date:</b> <span class="badge badge-pill badge-primary mt-2" id="MergeperiodDateDis"></span>
                                </div>
                                <div class="col-md-4">
                                    <b class="text-success">Period:</b> <span class="mt-2" style="font-size: 25px; color:red"
                                                         id="MergeperiodDis"></span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <b class="text-success">Name:</b> <span class="badge badge-pill badge-primary mt-2 mb-2" id="MergeteacherCls"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" style="color: red; font-size:17px; text-align:center; margin: 2px 0;">
                                    <span>This period will be merge to</span> <b><span id="MergesectionName"> </span> (<span id="MergeclassName"></span>)</b>
                                </div>

                            </div>
                            <div class="row" style="">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Select Subject <span style="color: #FF0000">* </span></label>
                                        <select id="MergeteacherSubjects" class="form-control select2"
                                                data-placeholder="Select Subject" tabindex="-1" style="">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12" id="MergeSubjectsCategoryDiv">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Select Subject Category</label>
                                            <select id="MergeSubjectsCategory" class="form-control select2">
                                            {{-- <option value="">Select Subject Category</option>                                 --}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Select Room No. <span style="color: #FF0000">* </span></label>
                                        <select id="Mergetimeslotrooms" class="form-control select2"
                                                data-placeholder="Select Room" tabindex="-1" aria-hidden="true" style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" id="MergeperiodTypethis" name="MergeperiodType" value="this" checked>
                                                <span class="custom-control-label">This period</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" id="MergeperiodTypeall" name="MergeperiodType" value="all">
                                                <span class="custom-control-label">Current session periods</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" name="MergeperiodType" value="date_range">
                                                <span class="custom-control-label">Date Range</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="ClassDivMerge" hidden>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">From</label>
                                            <input class="form-control" type="date" id="date_from_merge" {{--value="{{$AcademicSession->start_date}}"--}} name="date_from">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">To</label>
                                            <input class="form-control" type="date" id="date_till_merge" {{--value="{{$AcademicSession->end_date}}"--}} name="date_till">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="MergesaveTeacherTimeSlot">Merge</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <span id="MergeperiodTeacherId" hidden></span>
                            <span id="MergeperiodDay" hidden></span>
                            <span id="MergeperiodDate" hidden></span>
                            <span id="MergeperiodId" hidden></span>
                            <span id="MergesubCategory" hidden></span>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- #DeletePeriodModal --}}
        <!-- Modal -->
            <div class="modal fade" id="DeletePeriodModal" tabindex="-1" role="dialog" aria-labelledby="DeletePeriodModal"
                 aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content" style="border-radius: 1%;">
                        <div class="modal-header bg-primary-light">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Delete Period</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" id="periodTypeModal"
                                                       name="periodTypeModal" value="this" checked>
                                                <span class="custom-control-label">This period</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5" id="period_session">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" id="periodTypeModal1"
                                                       name="periodTypeModal" value="all">
                                                <span class="custom-control-label">Entire session periods</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="custom-controls-stacked">
                                            <label class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" name="periodTypeModal" value="date_range">
                                                <span class="custom-control-label">Date Range</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="ClassDivDe" hidden>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">From</label>
                                            <input class="form-control" type="date" id="date_from_de" {{--value="{{$AcademicSession->start_date}}"--}} name="date_from_de">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">To</label>
                                            <input class="form-control" type="date" id="date_till_de" {{--value="{{$AcademicSession->end_date}}"--}} name="date_till_de">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" id="ModaldeletePeriodAlloted1">Delete</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <span id="pId1" hidden></span>
                            <span id="periodName1" hidden></span>
                            <span id="periodDay1" hidden></span>
                            <span id="periodDate1" hidden></span>
                            <span id="periodId1" hidden></span>
                            <span id="sectionId1" hidden></span>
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
                        <form method="post" action="{{route('save-copy-teacher-schedule')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group ui-front">
                                    <span style="color: #FF0000">* </span><label class="text-success form-label">Copy From</label>
                                    <input type="text" class="typeahead form-control" id="search_teacher_copy_from" name="copyFrom" required>
                                </div>
                                <div class="form-group ui-front">
                                    <span style="color: #FF0000">* </span><label class="text-success form-label">Copy To</label>
                                    <input type="text" class="typeahead form-control" id="search_teacher_copy_to" name="copyTo" required>
                                </div>

                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input class="form-control" name="clas" value="{{$clas}}" hidden>
                                    <input class="form-control" name="section" value="{{$section}}" hidden>
                                    <input class="form-control" name="date" value="{{$scheduleDate}}" hidden>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </div>

@endsection

@section('custom-script')
    <script src="{{ asset('static1/js/academic_header.js') }}"></script>
    {{--<script src="{{ asset('new_UI/mdtimepicker.js') }}"></script>--}}
    {{--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>--}}
    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

 {{--   <script type="text/javascript">
        $(document).ready(function(){
            $('#timepicker').mdtimepicker(); //Initializes the time picker
        });
        var _gaq = _gaq || [];
        _gaq.push(['_setAccount', 'UA-36251023-1']);
        _gaq.push(['_setDomainName', 'jqueryscript.net']);
        _gaq.push(['_trackPageview']);

        (function() {
            var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
        })();

    </script>--}}
    @if ($show == 1)
        <script type="text/javascript">

            $(function () {
                $('#timeslotrooms').select2({
                    dropdownParent: $('#selectTeacher')
                });
                $('#MergeSubjectsCategory').select2({
                    dropdownParent: $('#selectTeacher')
                });
                $('#teacherSubjects').select2({
                    dropdownParent: $('#selectTeacher')
                });

            });


            $('#SubjectsCategory').on('change', function(e){
                e.preventDefault();
                $('#subCategory').text(this.value);
            });

            $('#teacherSubjects').on('change', function(e) {
                e.preventDefault();
                if(this.value != '')
                {
                    let subject_id = this.value;

                    $.ajax({
                        method: "get",
                        url: "{{ route('get-subject-category') }}",
                        dataType: "json",
                        data: {
                            subject_id: subject_id,
                            class_id: {{ $clas }},
                            "_token": "{{ csrf_token() }}"
                        },
                        beforeSend: function() {
                            console.log("Before Send")
                        },
                        success: function(response) {
                            console.log(response.data);

                            if (response.status === 'success') {
                                $('#SubjectsCategory').empty();
                                $('#SubjectsCategoryDiv').show();
                                $('#SubjectsCategory').append('<option value="" hidden disabled selected>Select Subject Category</option>');
                                $.each(response.data, function(index, obj) {
                                    $('#SubjectsCategory').append('<option value="' + obj.subject_category_id + '">' + obj.category_name + '</option>');
                                });
                            } else if(response.status === 'no_data') {
                                $('#SubjectsCategoryDiv').hide();
                                $('#SubjectsCategory').empty();
                                $('#SubjectsCategory').append('<option value="" hidden disabled selected>Select Subject Category</option>');

                            }
                        }
                    })
                }
            });

            $(document).ready(function(e) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $('#import_class_schedules').submit(function(e) {
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('import_class_schedules') }}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: (data) => {
                            if (data.status == "success") {
                                $('#success_message').append(
                                    '<div class="alert alert-success alert-dismissible" style="margin-bottom:10px !important">' +
                                    'Insert Successfully Row: ' + data.no_of_success + '</div>')
                            }
                            if (data.data_insert_fail_report != "No Error Found") {
                                $('#success_message').append(
                                    '<div class="alert alert-danger alert-dismissible" style="margin-bottom:10px !important">' +
                                    'Please Check Row No.: ' + data.data_insert_fail_report +
                                    '</div>')
                            }
                            if (data.data_insert_fail_date != "No Error Found") {
                                $('#success_message').append(
                                    '<div class="alert alert-danger alert-dismissible" style="margin-bottom:10px !important">' +
                                    'Please Check Date: ' + data.data_insert_fail_date +
                                    '</div>')
                            }
                            // console.log(data);
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                });
            });
        </script>

        <script>
            function fnShortDisplay(detail) {
                var elem = detail;
                /*if(elem) elem.text(elem.text().substr(0,10));*/
                if (elem) elem.text(elem.text().slice(0, 10) + (elem.text().length > 10 ? "..." : ""));
            }

            function allotElectiveSubject(that) {
                console.log($(that).val(), $(that).find(':selected').data('teacher'));
                var subjectID = $(that).val();
                var teacherID = $(that).find(':selected').data('teacher');
                var day = $('#myDay').val();
                var date = $('#myDate').val();
                var period = $('#myPeriodId').val();
                $.ajax({
                    method: "POST",
                    url: "{{ route('save-section-week-time-table') }}",
                    dataType: "json",
                    data: {
                        weekDay: day,
                        weekDate: date,
                        weekPeriod: period,
                        section_id: "{{ $section }}",
                        teacher_id: teacherID,
                        subject_id: subjectID,
                        "_token": "{{ csrf_token() }}"
                    },
                    beforeSend: function() {
                        console.log("Before Send")
                    },
                    success: function(response) {
                        console.log(response.message);

                        alert(response.message);
                        if (response.status === 'success') {

                        } else {

                        }
                    }
                })
            }

            function retrieveElectiveSubjectPeriodDetail(periodId, day, date) {
                //console.log(periodId,day,date);
                $('#myPeriodId').val(periodId);
                $('#myDay').val(day);
                $('#myDate').val(date);
                /*$('#assigned'+periodId+day).text(0);*/
                $.ajax({
                    method: "GET",
                    url: "{{ route('get-period-elective-subject') }}",
                    dataType: "json",
                    data: {
                        weekDay: day,
                        weekDate: date,
                        weekPeriod: periodId,
                        section_id: "{{ $section }}",
                        "_token": "{{ csrf_token() }}"
                    },
                    beforeSend: function() {
                        console.log("Before Send")
                    },
                    success: function(response) {
                        //console.log(response.mydata);
                        $('#electiveDiv').empty();
                        if (response.count > 0) {
                            $.each(response.mydata, function(index, single) {
                                //console.log(single);
                                $('#electiveDiv').append(
                                    '<div class="col-md-4">' +
                                    '<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">' +
                                    '<input class="period" type="text" value="" hidden>' +
                                    '<input class="day" type="text" value="" hidden>' +
                                    '<input class="date" type="text" value="" hidden>' +
                                    '<span class="assigned" hidden>0</span>' +
                                    '<div id="aaa">' +
                                    '<div>' +
                                    '<i class="fa fa-times" style="color: red;padding-left: 90%" aria-hidden="true" onclick=deleteAssignClassSchedule(' +ingle.period_id + ',"' + single.day + '",' + single.teacher_id + ',"' + single.date + '",' + single.subject_id +',"elective")></i>' +
                                    '</div>' +
                                    '<div><span>' + single.subject + '</span></div>' +
                                    '<div><span>' + single.teacher + '</span></div>' +
                                    '<div>' +
                                    '<select class="select2 myroom" name="" id="" onchange=retrieveClassRoom(' +single.period_id + ',"' + single.day + '",' + single.teacher_id + ',"' + single.date + '",' + single.subject_id + ',this.value)>' +
                                    '<option value="" disabled selected hidden>select class room</option>' +
                                    '@foreach ($schoolRoom as $singleRoom)' +
                                    '<option value="{{ $singleRoom->id }}">{{ $singleRoom->room_number }}</option>' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>'
                                );
                            });
                        } else {

                        }
                    }
                });
            }


            function retrieveClassRoom(tspId, day, teacherID, date, subID, value) {
                console.log(tspId, day, teacherID, date, subID, value);
                axios({
                    method: 'get',
                    url: "{{ route('retrieve-unallocated-rooms') }}",
                    params: {
                        weekPeriod: tspId,
                        weekDay: day,
                        teacherID: teacherID,
                        weekDate: date,
                        subID: subID,
                        roomID: value,
                        section_id: "{{ $section }}",
                    },
                })
                    .then(function(response) {})
                    .catch(function(error) {})
                    .finally(function() {});
            }

            function deleteAssignClassSchedule(tspId, day, teacherID, date, subID, subType) {
                if (subType == 'elective') {
                    $('#sectionElectiveSubject').modal('toggle');
                }
                console.log(date);

                var type = null;
                var dialog = $('<p>Do you want to unallocate ?</p>').dialog({
                    buttons: {
                        "Only Today": function() {
                            dialog.dialog('close');
                            $.ajax({
                                method: "delete",
                                url: "{{ route('delete-section-class-schedule') }}",
                                dataType: "json",
                                data: {
                                    periodId: tspId,
                                    weekDay: day,
                                    weekDate: date,
                                    teacherID: teacherID,
                                    section_id: "{{ $section }}",
                                    subID: subID,
                                    type: "today",
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function() {
                                    console.log("Before Send")
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        console.log(response.message);
                                        alert(response.message);
                                        $('#aaa' + tspId + day).empty();
                                        if (subType == "core") {
                                            $('#hidden' + tspId + day).prop('hidden', false);
                                        }
                                        $('#assigned' + tspId + day).text(0);

                                        $('.teacher_red' + day + tspId + teacherID).prop('hidden', true);
                                        $('.teacher_green' + day + tspId + teacherID).prop('hidden', false);
                                    } else if (response.status === 'error') {
                                        console.log(response.message);
                                    } else {
                                        console.log(response.message);
                                    }
                                }
                            });
                        },
                        "Today & Future": function() {
                            dialog.dialog('close');
                            $.ajax({
                                method: "delete",
                                url: "{{ route('delete-section-class-schedule') }}",
                                dataType: "json",
                                data: {
                                    periodId: tspId,
                                    weekDay: day,
                                    weekDate: date,
                                    teacherID: teacherID,
                                    section_id: "{{ $section }}",
                                    subID: subID,
                                    type: "future",
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function() {
                                    console.log("Before Send")
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        console.log(response.message);
                                        alert(response.message);
                                        $('#aaa' + tspId + day).empty();
                                        $('#hidden' + tspId + day).prop('hidden', false);
                                        $('#assigned' + tspId + day).text(0);

                                        $('.teacher_red' + day + tspId + teacherID).prop('hidden', true);
                                        $('.teacher_green' + day + tspId + teacherID).prop('hidden', false);
                                    } else if (response.status === 'error') {
                                        console.log(response.message);
                                    } else {
                                        console.log(response.message);
                                    }
                                }
                            });
                        },
                        "Cancel": function() {
                            dialog.dialog('close');
                        }
                    }
                });



            }

            function createButton(text, cb) {
                return $('<button>' + text + '</button>').on('click', cb);
            }

            $(".sort-droppableTimeSlot").disableSelection();

            $(".draggableTeacher").draggable({
                connectToSortable: ".droppableTimeSlot",
                helper: 'clone',
                revert: "invalid",
                start: function(event, ui) {
                    console.log("start drag")
                },
                stop: function(event, ui) {
                    console.log("stop drag")
                    //$(this).attr('style', 'width:100%;height:auto')
                }
            });

            $(".droppableTimeSlot").droppable({
                tolerance: 'pointer',
                drop: function(event, ui) {
                    // console.log($(this));
                    var dropableValues = $(this);
                    var draggableValues = $(ui.draggable);
                    console.log(draggableValues);
                    var day = dropableValues.find('.day').text();
                    var date = dropableValues.find('.date').text();
                    var period = dropableValues.find('.period').text();
                    var periodType = dropableValues.find('.periodType').text();

                    var periodName = dropableValues.find('.periodName').text();
                    var teacherID = draggableValues.find('.teacherId').text();
                    var imageUrl = draggableValues.find('.imageUrl').text();

                    var check;
                    var subType;

                    $('#teacherCls').text(draggableValues.find('.teacherName').text());
                    $('#selectTeacher').modal('show');
                    $('#periodTeacherId').text(teacherID);
                    $('#TeacherImage').text(imageUrl);
                    $('#periodDate').text(date);
                    $('#periodDay').text(day);
                    $('#periodId').text(period);
                    $('#periodDateDis').text(date);
                    $('#periodDayDis').text(day);
                    $('#periodDis').text(periodName);
                    $('#periodType').text(periodType);

                    $('#SubjectsCategory').empty();
                    $('#SubjectsCategoryDiv').hide();
                   // console.log(teacherID);

                    $.ajax({
                        method: "get",
                        url: "{{ route('get-teacher-timeslot-time-table') }}",
                        dataType: "json",
                        data: {
                            weekDay: day,
                            weekDate: date,
                            weekPeriod: period,
                            section_id: "{{ $section }}",
                            teacher_id: teacherID,
                            "_token": "{{ csrf_token() }}"
                        },
                        beforeSend: function() {
                            console.log("Before Send")
                        },
                        success: function(response) {
                            console.log(response);
                            if (response.status === 'success') {
                                $('#teacherSubjects').empty();
                                $('#teacherSubjects').append('<option value="" hidden disabled selected>Select Subject</option>');
                                $.each(response.subjects, function(index, obj) {
                                    $('#teacherSubjects').append('<option value="' + obj.subject_id + '">' + obj.name + '</option>');
                                });
                                $('#timeslotrooms').empty();
                                $('#timeslotrooms').append('<option value="" hidden disabled selected>Select Class Room</option>');
                                $.each(response.rooms, function(index, obj) {
                                    $('#timeslotrooms').append('<option value="' + obj.id +'">' + obj.room_number + '</option>');
                                });
                                // $('#teacher_radio').prop('checked', true);
                            } else if (response.status === 'error') {
                                console.log(response.message);
                                alert.log(response.message);
                            } else {
                                console.log(response.message);
                                alert.log(response.message);
                            }
                        }
                    })




                }
            });

            $(function(){
                @if($show==1 && $edit_new)
                $('.teacherTimeSlots').click(function () {
                    let ele =   $(this);
                    let tid =   ele.data('teaid');
                    console.log(tid);
                    axios({
                        method : 'get',
                        url : "{{ route('get-teacher-time-slots') }}",
                        params : {
                            t_id : tid,
                            date : '{{ $scheduleDate }}',
                           /* date : '{{ $scheduleDate }}',*/
                            section_id : "{{ $section }}",
                            "_token" : "{{ csrf_token() }}"
                        },
                    })
                        .then(function (response) {
                            let myres = response.data;
                            if (myres.status=="success"){
                                $.each(myres.allPeriod, function (index, obj) {
                                 //   console.log(allPeriod.secSlots);
                                    if (obj===0){
                                        $('#'+index).html('<i class="fa fa-check-circle" aria-hidden="true" style="color: #00FF00;font-size: 18px"></i>');
                                    }
                                    else{
                                        $('#'+index).html('<i class="fa fa-times-circle" aria-hidden="true" style="color: #FF0000;font-size: 18px"></i>');
                                    }
                                });
                                /*$.each(myres.teaSlots, function (index, obj) {
                                /!*console.log(obj);*!/
                                $('#'+obj).html(
                                '<i class="fa fa-times-circle" aria-hidden="true" style="color: #FF0000;font-size: 18px"></i>'
                                );
                                });*/

                            }
                            else{
                                alert('error');
                            }
                        })
                        .catch(function (error) {
                        });
                });


                $(document).on('click', '.deletePeriodAlloted', function() {
                    // $('.deletePeriodAlloted').click(function () {
                    //alert('delete');
                    let ele = $(this);
                    let pid = ele.data('pid');
                    let period = ele.data('periodid');
                    let section = "{{ $section }}"
                    let day = ele.data('day');
                    let periodName = ele.data('periodname');
                    let date = ele.data('date');

                    $.ajax({
                        method : "get",
                        url : "{{ route('get-session-period-time-table') }}",
                        dataType : "json",
                        data: {
                            pid : pid,
                            day : day,
                            period_id : period,
                            section_id : "{{ $section }}",
                            "_token" : "{{ csrf_token() }}"
                        },
                        beforeSend: function () {
                            console.log("Before Send")
                        },
                        success: function (response) {
                            console.log(response);
                            if (response) {

                                var x = document.getElementById("period_session");
                                if (response == '1') {
                                    x.style.display = "none";
                                } else {
                                    x.style.display = "block";
                                }
                                $('#DeletePeriodModal').modal('show');
                                $('#pId1').text(pid);
                                $('#periodDate1').text(date);
                                $('#periodDay1').text(day);
                                $('#periodId1').text(period);
                                $('#sectionId1').text(section);
                                $('#periodName1').text(periodName);
                            }
                            else if (response.status === 'error') {
                                console.log(response.message);
                            } else{
                                console.log(response.message);
                            }
                        }
                    })


                });


                $(document).on('click', '#ModaldeletePeriodAlloted1', function() {
                    //$('.ModaldeletePeriodAlloted1').click(function () {
                    let periodType = $('input[name="periodTypeModal"]:checked').val();
                    let pid = $('#pId1').text();
                    let period = $('#periodId1').text();
                    let section = $('#sectionId1').text();
                    let day = $('#periodDay1').text();
                    let periodName = $('#periodName1').text();
                    let date = $('#periodDate1').text();
                    let date_till = $('#date_till_de').val();
                    let date_from = $('#date_from_de').val();

                    if (confirm('Do you want to delete?')) {
                        console.log(pid);
                        axios({
                            method: 'delete',
                            url: "{{ route('delete-section-class-schedule') }}",
                            data: {
                                pid: pid,
                                section_id: section,
                                // type: 'this',
                                type: periodType,
                                date_till: date_till,
                                date_from: date_from,
                                "_token": "{{ csrf_token() }}"
                            },
                        })
                            .then(function (response) {
                                let myres = response.data;
                                if (myres.status == "success") {
                                    console.log(myres.details)
                                    //$('#pId' + pid).remove();

                                    if (myres.subject == "Core" || myres.subject == "None")
                                    {
                                        $('#pId' + pid).remove();
                                        $('#droppableTimeSlotPeriod' + period + day).append('<p id="hidden12Monday">Drop Teacher</p>');
                                    }
                                    else
                                    {
                                        $('#droppableTimeSlotPeriod' + period + day).empty();
                                        let statusHTML1 = '';

                                        $.each(myres.details, function (index, obj) {
                                            let statusHTMLCat = '';
                                            let disnum = 6;
                                            let disSubName = obj.subjectName.slice(0, disnum) + (obj.subjectName.length > disnum ? ".." : "");

                                            if(obj.subCategory != null)
                                            {
                                                statusHTMLCat += '<div style="float: left" class="position-absolute">'+
                                                                '<span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">'+obj.subCategory+'</span>'+
                                                                '</div>'
                                            }

                                            if(index == 0)
                                            {
                                                statusHTML1 +=
                                                    '<div class="carousel-item active" id="pId'+obj.period_id+'">'+
                                                    '<div class="position-relative">'+
                                                    statusHTMLCat
                                                    +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+obj.teacher_photo+'" alt="">'+
                                                    '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style="margin-right: 56px;  color: red; padding-left: 5px; cursor: pointer;" data-pid="'+obj.period_id+'" data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'" data-periodName="'+periodName+'"></i></span>'+
                                                    '</div>'+
                                                    '<div><b> <h6 style="margin-bottom: 0rem; margin-top: 2px">'+obj.teacherName+'</h6></b></div>'+
                                                    '<div class="text-mute">'+obj.subjectName+'</div>'+
                                                    '<div class="text-success text-bold">Room No.: '+obj.roomName+'</div>'+
                                                    '</div>'
                                            }
                                            else
                                            {
                                                statusHTML1 +=
                                                    '<div class="carousel-item" id="pId'+obj.period_id+'">'+
                                                    '<div class="position-relative">'+
                                                    statusHTMLCat
                                                    +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+obj.teacher_photo+'" alt="">'+
                                                    '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+obj.period_id+'" data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'"  data-periodName="'+periodName+'"></i></span>'+
                                                    '</div>'+
                                                    '<div><b> <h6 style="margin-bottom: 0rem; margin-top: 2px">'+obj.teacherName+'</h6></b></div>'+
                                                    '<div class="text-mute">'+obj.subjectName+'</div>'+
                                                    '<div class="text-success text-bold">Room No.: '+obj.roomName+'</div>'+
                                                    '</div>'
                                            }

                                        });
                                        $('#droppableTimeSlotPeriod' + period + day).append('<span class="period" hidden>'+period+'</span>'+
                                            '<span class="periodName" hidden>'+periodName+'</span>'+
                                            '<span class="day" hidden>'+day+'</span>'+
                                            '<span class="date" hidden>'+date+'</span>'+
                                            '<div id="carouselExampleControls5001" class="carousel slide" data-ride="carousel">'+
                                            '<div class="carousel-inner" style="min-width: 200px">'+
                                            statusHTML1
                                            +'<a class="carousel-control-prev" href="#carouselExampleControls5001" role="button" data-bs-slide="prev">'+
                                            '<span class="carousel-control-prev-icon" aria-hidden="true"><span style="color:#6c757d;"> <i class="fa fa-arrow-left" aria-hidden="true"></i> </span></span>'+
                                            '<span class="sr-only">Previous</span>'+
                                            '</a>'+
                                            '<a class="carousel-control-next" href="#carouselExampleControls5001" role="button" data-bs-slide="next">'+
                                            '<span class="carousel-control-next-icon" aria-hidden="true"><span style="color:#6c757d;"> <i class="fa fa-arrow-right" aria-hidden="true"></i> </span></span>'+
                                            '<span class="sr-only">Next</span>'+
                                            '</a>'+
                                            '</div>'+
                                            '</div>'
                                        );
                                    }
                                } else {
                                    alert('error');
                                }
                                $('#DeletePeriodModal').modal('hide');
                            })
                            .catch(function (error) {
                            });
                    }
                });

                // MergesaveTeacherTimeSlot
                $('#MergesaveTeacherTimeSlot').click(function () {
                    let teacherId = $('#MergeperiodTeacherId').text();
                    let subjectId = $('#MergeteacherSubjects').val();
                    let category_id = $('#MergeSubjectsCategory').val();
                    let roomId = $('#Mergetimeslotrooms').val();
                    let date = $('#MergeperiodDate').text();
                    let day = $('#MergeperiodDay').text();
                    let period = $('#MergeperiodId').text();
                    let periodName = $('#MergeperiodDis').text();
                    let periodType = $('input[name="MergeperiodType"]:checked').val();
                    let teacherName = $('#MergeteacherCls').text();
                    let periodMode = $('#MergeperiodType').text();
                    let subjectName = $('#MergeteacherSubjects option:selected').text();
                    let roomName = $('#Mergetimeslotrooms option:selected').text();
                    let date_till = $('#date_till_merge').val();
                    let date_from = $('#date_from_merge').val();
                    //let subCategory = $('#MergesubCategory').text();

                    if (subjectId==null){
                        alert('Please select a subject');
                    }
                    else if(roomId==null){
                        alert('Please select a room');
                    }
                    else{
                        axios({
                            method : 'patch',
                            url : "{{ route('save-merge-teacher-time-slot') }}",
                            data : {
                                teacher_id : teacherId,
                                subject_id : subjectId,
                                room_id : roomId,
                                category_id: category_id,
                                date : date,
                                day : day,
                                period_id : period,
                                period_type : periodType,
                                date_till : date_till,
                                date_from : date_from,
                                //subCategory : subCategory,
                                section_id : "{{ $section }}",
                                "_token" : "{{ csrf_token() }}"
                            },
                        })
                            .then(function (response) {
                                let myres = response.data;
                                console.log(myres);

                                if (myres.status=="success"){
                                    $('#droppableTimeSlotPeriod' + period + day).empty();
                                    /*if(periodMode==""){

                                    }
                                    else{*/
                                    if (myres.details['subject_type']=="Elective" || myres.details['subject_type']=="MIL"){

                                        let statusHTML = '';
                                        let statusHTMLCat = '';

                                        $.each(myres.subObjects, function (index, obj) {
                                            let disnum = 6;
                                            let disSubName = obj.subjectName.slice(0, disnum) + (obj.subjectName.length > disnum ? ".." : "");

                                            if(obj.subCategory != null)
                                            {
                                                statusHTMLCat += '<div style="float: left" class="position-absolute">'+
                                                                '<span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">'+obj.subCategory+'</span>'+
                                                                '</div>'
                                            }

                                            if(index == 0)
                                            {
                                                statusHTML +=
                                                    '<div class="carousel-item active" id="pId'+obj.period_id+'">'+
                                                    '<div class="position-relative">'+
                                                    statusHTMLCat
                                                    +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+obj.teacher_photo+'" alt="">'+
                                                    '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+obj.period_id+'" data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'" data-periodName="'+periodName+'"></i></span>'+
                                                    '</div>'+
                                                    '<div><b> <h6 style="margin-bottom: 0rem; margin-top: 2px">'+obj.teacherName+'</h6></b></div>'+
                                                    '<div class="text-mute">'+obj.subjectName+'</div>'+
                                                    '<div class="text-success text-bold">Room No.: '+obj.roomName+'</div>'+
                                                    '</div>'
                                            }
                                            else
                                            {
                                                statusHTML +=
                                                    '<div class="carousel-item" id="pId'+obj.period_id+'">'+
                                                    '<div class="position-relative">'+
                                                    statusHTMLCat
                                                    +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+obj.teacher_photo+'" alt="">'+
                                                    '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+obj.period_id+'" data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'"  data-periodName="'+periodName+'"></i></span>'+
                                                    '</div>'+
                                                    '<div><b><h6 style="margin-bottom: 0rem; margin-top: 2px">'+obj.teacherName+'</h6></b></div>'+
                                                    '<div class="text-mute">'+obj.subjectName+'</div>'+
                                                    '<div class="text-success text-bold">Room No.: '+obj.roomName+'</div>'+
                                                    '</div>'
                                            }

                                        });
                                        //console.log(statusHTML);
                                        $('#droppableTimeSlotPeriod' + period + day)
                                            .html('<span class="period" hidden>'+period+'</span>'+
                                                '<span class="periodName" hidden>'+periodName+'</span>'+
                                                '<span class="day" hidden>'+day+'</span>'+
                                                '<span class="date" hidden>'+date+'</span>'+
                                                '<span class="periodType" hidden>'+myres.details['subject_type']+'</span>'+
                                                '<div id="carouselExampleControls5000" class="carousel slide" data-ride="carousel">'+
                                                '<div class="carousel-inner" style="min-width: 200px">'+
                                                statusHTML
                                                +'<a class="carousel-control-prev" href="#carouselExampleControls5000" role="button" data-bs-slide="prev">'+
                                                '<span class="carousel-control-prev-icon" aria-hidden="true"><span style="color:#6c757d;">'+
                                                '<i class="fa fa-arrow-left" aria-hidden="true"></i> </span></span>'+
                                                '<span class="sr-only">Previous</span>'+
                                                '</a>'+
                                                '<a class="carousel-control-next" href="#carouselExampleControls5000" role="button" data-bs-slide="next">'+
                                                '<span class="carousel-control-next-icon" aria-hidden="true"><span style="color:#6c757d;">'+
                                                '<i class="fa fa-arrow-right" aria-hidden="true"></i> </span></span>'+
                                                '<span class="sr-only">Next</span>'+
                                                '</a>'+
                                                '</div>'+
                                                '</div>'
                                            )
                                    }
                                    else if(myres.details['subject_type']=="Core"){
                                        let statusHTMLCat = '';
                                        let disnum = 10;
                                        let subObj = myres.subObjects;
                                        let subName = subObj.subjectName;
                                        let teaPhoto = subObj.teacher_photo;
                                        let teaName = subObj.teacherName;
                                        let roomName = subObj.roomName;
                                        let periodId = subObj.period_id;
                                        let disSubName = subName.slice(0, disnum) + (subName.length > disnum ? ".." : "");
                                        let disTeaName = teaName.slice(0, disnum) + (teaName.length > disnum ? ".." : "");
                                        let disRoomName = roomName.slice(0, disnum) + (roomName.length > disnum ? ".." : "");

                                        if(subObj.subCategory != null)
                                            {
                                                statusHTMLCat += '<div style="float: left" class="position-absolute">'+
                                                                '<span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">'+subObj.subCategory+'</span>'+
                                                                '</div>'
                                            }
                                        $('#droppableTimeSlotPeriod' + period + day)
                                            .html('<span class="period" hidden>'+period+'</span>'+
                                                '<span class="periodName" hidden>'+periodName+'</span>'+
                                                '<span class="day" hidden>'+day+'</span>'+
                                                '<span class="date" hidden>'+date+'</span>'+
                                                '<span class="periodType" hidden>'+myres.details['subject_type']+'</span>'+
                                                '<div id="pId'+periodId+'">'+
                                                '<div class="position-relative">'+
                                                statusHTMLCat
                                                +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+teaPhoto+'" alt="">'+
                                                '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+periodId+'"data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'"></i></span>'+
                                                '</div><div><b>'+
                                                '<h6 style="margin-bottom: 0rem; margin-top: 2px">'+teaName+'</h6></b></div>'+
                                                '<div class="text-mute">'+subName+'</div>'+
                                                '<div class="text-success text-bold">Room No.: '+roomName+'</div>'+
                                                '</div>'
                                            )
                                    }
                                    else{
                                        console.log('dfd')
                                    }
                                    //}

                                    $('#mergeTeacher').modal('hide');
                                }
                                else{
                                    alert(myres.message);
                                }
                            })
                            .catch(function (error) {
                            });
                    }
                });


                $('#saveTeacherTimeSlot').click(function () {
                    let teacherId = $('#periodTeacherId').text();
                    let imageUrl = $('#TeacherImage').text();
                    let subjectId = $('#teacherSubjects').val();
                    let category_id = $('#SubjectsCategory').val();
                    let date_till = $('#date_till').val();
                    let date_from = $('#date_from').val();
                    let roomId = $('#timeslotrooms').val();
                    let date = $('#periodDate').text();
                    let day = $('#periodDay').text();
                    let period = $('#periodId').text();
                    let periodName = $('#periodDis').text();
                    let periodType = $('input[name="periodType"]:checked').val();
                    let teacherName = $('#teacherCls').text();
                    let periodMode = $('#periodType').text();
                    let subjectName = $('#teacherSubjects option:selected').text();
                    let roomName = $('#timeslotrooms option:selected').text();
                    let subCategory = $('#subCategory').text();

                    if (subjectId==null){
                        alert('Please select a subject');
                    }
                    else if(roomId==null){
                        alert('Please select a room');
                    }
                    else{
                        $(this).prop('disable', true);
                        $(this).val("Submitting");
                        axios({
                            method : 'patch',
                            url : "{{ route('save-teacher-time-slot') }}",
                            data : {
                                teacher_id : teacherId,
                                subject_id : subjectId,
                                room_id : roomId,
                                category_id: category_id,
                                date : date,
                                day : day,
                                period_id : period,
                                period_type : periodType,
                                subCategory : subCategory,
                                date_till : date_till,
                                date_from : date_from,
                                section_id : "{{ $section }}",
                                "_token" : "{{ csrf_token() }}"
                            },
                        })
                            .then(function (response) {
                                let myres = response.data;
                                //console.log(myres);

                                if (myres.status=="merge"){
                                    // $('#droppableTimeSlotPeriod' + period + day).empty();
                                    $('#selectTeacher').modal('hide');

                                    $('#MergeperiodDayDis').text(myres.details.day);
                                    $('#MergeperiodDateDis').text(myres.details.date);
                                    $('#MergeperiodDis').text(myres.details.period_name);
                                    $('#MergeteacherCls').text(myres.details.teacher_name);
                                    $('#MergeclassName').text(myres.details.class_name);
                                    $('#MergesectionName').text(myres.details.section_name);
                                    $('#MergeteacherSubjects').append('<option value="' + myres.details.subject_id + '" selected>' + myres.details.subject_name + '</option>');
                                    if(myres.details.sub_category_id == null)
                                    {
                                        $('#MergeSubjectsCategory').append('<option value="" selected></option>');
                                        $('#MergeSubjectsCategoryDiv').hide();
                                    }
                                    else
                                    {
                                        $('#MergeSubjectsCategory').append('<option value="' + myres.details.sub_category_id + '" selected>' + myres.details.sub_category_name + '</option>');
                                    }
                                    $('#Mergetimeslotrooms').append('<option value="' + myres.details.room_id + '" selected>' + myres.details.room_name + '</option>');
                                    $('#MergeperiodTypethis').prop('checked', true);

                                    $('#MergeperiodTeacherId').text(myres.details.teacher_id);
                                    $('#MergeperiodDay').text(myres.details.day);
                                    $('#MergeperiodDate').text(myres.details.date);
                                    $('#MergeperiodId').text(myres.details.period_id);
                                    $('#MergesubCategory').text(myres.details.sub_category_id);
                                    $('#mergeTeacher').modal('show');
                                    console.log(myres.details);
                                }

                                else if (myres.status=="success"){
                                    $('#droppableTimeSlotPeriod' + period + day).empty();
                                    //console.log("statusHTML");
                                    /*if(periodMode==""){

                                    }
                                    else{*/
                                    if (myres.details['subject_type']=="Elective" || myres.details['subject_type']=="MIL"){

                                        let statusHTML = '';

                                        $.each(myres.subObjects, function (index, obj) {
                                            console.log(myres.subObjects)
                                            let statusHTMLCat = '';
                                            let disnum = 6;
                                            let disSubName = obj.subjectName.slice(0, disnum) + (obj.subjectName.length > disnum ? ".." : "");
                                            //console.log(count(index));
                                            if(obj.subCategory != null)
                                            {
                                                statusHTMLCat += '<div style="float: left" class="position-absolute">'+
                                                                '<span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">'+obj.subCategory+'</span>'+
                                                                '</div>'
                                            }

                                            if(index == 0)
                                            {
                                                statusHTML +=
                                                    '<div class="carousel-item active" id="pId'+obj.period_id+'">'+
                                                    '<div class="position-relative">'+
                                                    statusHTMLCat
                                                    +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+obj.teacher_photo+'" alt="">'+
                                                    '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+obj.period_id+'" data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'" data-periodName="'+periodName+'"></i></span>'+
                                                    '</div>'+
                                                    '<div><b> <h6 style="margin-bottom: 0rem; margin-top: 2px">'+obj.teacherName+'</h6></b></div>'+
                                                    '<div class="text-mute">'+obj.subjectName+'</div>'+
                                                    '<div class="text-success text-bold">Room No.: '+obj.roomName+'</div>'+
                                                    '</div>'
                                            }
                                            else
                                            {
                                                statusHTML +=
                                                    '<div class="carousel-item" id="pId'+obj.period_id+'">'+
                                                    '<div class="position-relative">'+
                                                    statusHTMLCat
                                                    +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+obj.teacher_photo+'" alt="">'+
                                                    '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+obj.period_id+'" data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'"  data-periodName="'+periodName+'"></i></span>'+
                                                    '</div>'+
                                                    '<div><b><h6 style="margin-bottom: 0rem; margin-top: 2px">'+obj.teacherName+'</h6></b></div>'+
                                                    '<div class="text-mute">'+obj.subjectName+'</div>'+
                                                    '<div class="text-success text-bold">Room No.: '+obj.roomName+'</div>'+
                                                    '</div>'
                                            }

                                        });

                                        //console.log(statusHTML);
                                        $('#droppableTimeSlotPeriod' + period + day)
                                            .html('<span class="period" hidden>'+period+'</span>'+
                                                '<span class="periodName" hidden>'+periodName+'</span>'+
                                                '<span class="day" hidden>'+day+'</span>'+
                                                '<span class="date" hidden>'+date+'</span>'+
                                                '<span class="periodType" hidden>'+myres.details['subject_type']+'</span>'+
                                                '<div id="carouselExampleControls5000" class="carousel slide" data-ride="carousel">'+
                                                '<div class="carousel-inner" style="min-width: 200px">'+
                                                statusHTML
                                                +'<a class="carousel-control-prev" href="#carouselExampleControls5000" role="button" data-bs-slide="prev">'+
                                                '<span class="carousel-control-prev-icon" aria-hidden="true"><span style="color:#6c757d;">'+
                                                '<i class="fa fa-arrow-left" aria-hidden="true"></i> </span></span>'+
                                                '<span class="sr-only">Previous</span>'+
                                                '</a>'+
                                                '<a class="carousel-control-next" href="#carouselExampleControls5000" role="button" data-bs-slide="next">'+
                                                '<span class="carousel-control-next-icon" aria-hidden="true"><span style="color:#6c757d;">'+
                                                '<i class="fa fa-arrow-right" aria-hidden="true"></i> </span></span>'+
                                                '<span class="sr-only">Next</span>'+
                                                '</a>'+
                                                '</div>'+
                                                '</div>'
                                            )
                                    }
                                    else if(myres.details['subject_type']=="Core"){
                                        let statusHTMLNew = '';
                                        let disnum = 10;
                                        let subObj = myres.subObjects;
                                        let subName = subObj.subjectName;
                                        let teaPhoto = subObj.teacher_photo;
                                        let teaName = subObj.teacherName;
                                        let roomName = subObj.roomName;
                                        let periodId = subObj.period_id;
                                        let disSubName = subName.slice(0, disnum) + (subName.length > disnum ? ".." : "");
                                        let disTeaName = teaName.slice(0, disnum) + (teaName.length > disnum ? ".." : "");
                                        let disRoomName = roomName.slice(0, disnum) + (roomName.length > disnum ? ".." : "");
                                        //console.log(subObj);

                                        if(subObj.subCategory != null)
                                        {
                                            statusHTMLNew += '<div style="float: left" class="position-absolute">'+
                                                            '<span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">'+subObj.subCategory+'</span>'+
                                                            '</div>'
                                        }

                                        $('#droppableTimeSlotPeriod' + period + day)
                                            .html('<span class="period" hidden>'+period+'</span>'+
                                                '<span class="periodName" hidden>'+periodName+'</span>'+
                                                '<span class="day" hidden>'+day+'</span>'+
                                                '<span class="date" hidden>'+date+'</span>'+
                                                '<span class="periodType" hidden>'+myres.details['subject_type']+'</span>'+
                                                '<div id="pId'+periodId+'">'+
                                                '<div class="position-relative">'+
                                                statusHTMLNew
                                                +'<img class="avatar avatar-lg rounded-circle bg-warning-light" src="'+teaPhoto+'" alt="">'+
                                                '<span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" aria-hidden="true" style=" margin-right: 56px; color: red" padding-left: 5px; cursor: pointer;" data-pid="'+periodId+'"data-periodid="'+period+'" data-day="'+day+'" data-date="'+date+'"></i></span>'+
                                                '</div><div><b>'+
                                                '<h6 style="margin-bottom: 0rem; margin-top: 2px">'+teaName+'</h6></b></div>'+
                                                '<div class="text-mute">'+subName+'</div>'+
                                                '<div class="text-success text-bold">Room No.: '+roomName+'</div>'+
                                                '</div>'
                                            )
                                    }
                                    else{}
                                    //}

                                    $('#selectTeacher').modal('hide');
                                }
                                else{
                                    alert(myres.message);
                                }
                            })
                            .catch(function (error) {
                            });
                    }
                });



                $('.shortDisplayEle').text(function () {
                    let elem = $(this);
                    //console.log(elem);
                    let disnum = 6;
                    let myeletext = elem.text();
                    if (elem) elem.text(myeletext.slice(0, disnum) + (myeletext.length > disnum ? ".." : ""));
                });

                $('.shortDisplayCore').text(function () {
                    let elem = $(this);
                    //console.log(elem);
                    let disnum = 10;
                    let myeletext = elem.text();
                    if (elem) elem.text(myeletext.slice(0, disnum) + (myeletext.length > disnum ? ".." : ""));
                });

                /*$('#scrollElectiveId').click(function () {
                $('html, body').animate({
                scrollTop: $("#divElectiveSubject").offset().top
                }, 1000);
                });*/

                @if ($show == 1)
                $('#newElectiveBlocks').click(function () {
                    /*console.log($('#myPeriodId').val());
                    console.log($('#myDay').val());*/
                    var periodId = $('#myPeriodId').val();
                    var day = $('#myDay').val();
                    $('#electiveDiv').append(
                        '<div class="col-md-4">'+
                        '<div id="droppableTimeSlot" class="droppableTimeSlot ui-widget-header">'+
                        '<input class="period" type="text" value="" hidden>'+
                        '<input class="day" type="text" value="" hidden>'+
                        '<input class="date" type="text" value="" hidden>'+
                        '<span class="assigned" hidden>0</span>'+
                        '<div id="aaa">'+
                        '@can('class-schedule-write')'+
                        '@if (!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))'+
                        '<select name="" id="" class="select2" onChange="allotElectiveSubject(this)">'+
                        '<option value="" disabled selected hidden>select Subject</option>' +
                        '@foreach ($teacher_section1 as $single_teacher_section)'+
                        '<optgroup label="{{ App\Services\MyHelper::getUserDetail('teacher', $single_teacher_section->teacher_id) }}">'+
                        '@foreach ($teacher_section_elective as $single_teacher_subject)'+
                        '@if ($single_teacher_section->teacher_id == $single_teacher_subject->teacher_id)'+
                        '<option value="{{ $single_teacher_subject->subject_id }}" data-teacher="{{ $single_teacher_section->teacher_id }}">{{ $single_teacher_subject->name }}({{ $single_teacher_subject->subject_type }})</option>'+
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

                @endif
            });

            function search_teacher1() {
                var input = document.getElementById("search_teacher2");
                var filter = input.value.toLowerCase();
                var nodes = document.getElementsByClassName('draggableTeacher');

                for (i = 0; i < nodes.length; i++) {
                    if (nodes[i].innerText.toLowerCase().includes(filter)) {
                        nodes[i].style.display = "block";
                    } else {
                        nodes[i].style.display = "none";
                    }
                }
            }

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

            $('input[type="radio"]').change(function(){
                if (this.value == "date_range"){
                    $('#ClassDivMerge').prop('hidden',false);
                    $('#ClassDiv').prop('hidden',false);
                    $('#ClassDivDe').prop('hidden',false);
                }else if (this.value == "all"){
                    $('#ClassDivMerge').prop('hidden',true);
                    $('#ClassDiv').prop('hidden',true);
                    $('#ClassDivDe').prop('hidden',true);
                }
                else if (this.value == "this"){
                    $('#ClassDivMerge').prop('hidden',true);
                    $('#ClassDiv').prop('hidden',true);
                    $('#ClassDivDe').prop('hidden',true);
                }
            });
        </script>
    @endif
@endsection
