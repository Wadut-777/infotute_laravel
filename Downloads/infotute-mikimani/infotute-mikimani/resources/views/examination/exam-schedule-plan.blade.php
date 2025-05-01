@extends('layouts.UI.master')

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
            <div class="page-header" style="">
                <h4 class="page-title">Exam Schedule Plan</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Exam Schedule Plan</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                        <div class="card-body">
                            @include('examination.examination_sidemenu')
                        </div>
                    </div>

                    <div class="card" style="margin-top: 1%">
                        <div class="card-body">
                            <form action="{{'retrieve-exam-schedule-plan'}}" method="get">
                                <div class="row">
                                    <div class="col-md-2"><span>Exam Plan</span></div>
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
                                        <button type="submit" class="btn btn-primary">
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
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span>Exam Schedule Plan</span>
                                                </div>
                                                <div class="col-md-6" align="right">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-bordered text-nowrap">
                                                <tr>
                                                    <th>Day/Session</th>
                                                    @foreach($allExamPlanSessions as $singleSession)
                                                        <th scope="col">{{$singleSession->session_name}}</th>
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
                                                        @foreach($allExamPlanSessions as $singleSession)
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
                                                        @endforeach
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
                                                                <h4 class="card-title className" style="margin-top: 5%;font-weight: bold;color: #757575;font-size: 15px">{{$cls->clsName}}</h4>
                                                                <span hidden class="class_name">{{$cls->clsId}}</span>
                                                            </div>
                                                            <div class="col-sm-1">
                                                                <i class="fa fa-info-circle" data-teaid="11" data-toggle="modal" data-target="#classInfo" aria-hidden="true"></i>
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
        </div>
    </div>

    @if($check==1)
        <div class="modal fade" id="selectClassAss" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content" style="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="example-Modal2">Section Assessment</h5>
                        <span class="" id="periodType"></span>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Class <span style="color: #FF0000">* </span></label>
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
                                    <label for="recipient-name" class="form-control-label">Select Section <span style="color: #FF0000">* </span></label>
                                    <select id="sections" class="form-control select2 select2-show-search"
                                            data-placeholder="Select Section" tabindex="-1" style="">
                                        <option value="" selected disabled>Select Section</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Select Subject <span style="color: #FF0000">* </span></label>
                                    <select id="subjects" class="form-control select2 select2-show-search"
                                            data-placeholder="Select Subject" tabindex="-1" style="">
                                        <option value="" selected disabled>Select Subject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Select Grade Period <span style="color: #FF0000">* </span></label>
                                    <select id="grade_periods" class="form-control select2 select2-show-search"
                                            data-placeholder="Select Grade Period" tabindex="-1" style="">
                                        <option value="" selected disabled>Select Grade Period</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Select Assessment <span style="color: #FF0000">* </span></label>
                                    <select id="assessments" class="form-control select2 select2-show-search"
                                            data-placeholder="Select Assessment" tabindex="-1" style="">
                                        <option value="" selected disabled>Select Assessment</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Select Room No <span style="color: #FF0000">* </span></label>
                                    <select id="roomNos" class="form-control select2"
                                            data-placeholder="Select Room" tabindex="-1" style="" multiple>
                                        @foreach($exam_rooms as $room)
                                            <option value="{{$room->id}}">{{$room->room_number}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="saveExamSchedule">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <span id="schedule_date" hidden></span>
                        <span id="session_id" hidden></span>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('custom-script')

    <script>
        $(function () {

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
                        $('#session_id').text(session_id);
                        $('#schedule_date').text(schedule_date);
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
                    let section_id  =   $("#sections").val();
                    let subject_id  =   $("#subjects").val();
                    let grade_period_id    =   $("#grade_periods").val();
                    let assessment_id      =   $("#assessments").val();
                    let room_no_ids        =   $("#roomNos").val();
                    let session_id         =   $("#session_id").text();
                    let schedule_date      =   $("#schedule_date").text();
                    console.log(section_id,subject_id,grade_period_id,assessment_id,room_no_ids,session_id,schedule_date);
                    if(section_id!==null&&subject_id!==null&&grade_period_id!==null&&assessment_id!==null&&session_id!==''&&schedule_date!==''&&room_no_ids.length!==0){
                        console.log('if');
                        axios({
                            method  : 'post',
                            url     : "{{route('save-exam-plan-section')}}",
                            data  : {
                                section_id      : section_id,
                                subject_id      : subject_id,
                                grade_period_id : grade_period_id,
                                assessment_id   : assessment_id,
                                room_no_ids     : room_no_ids,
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
