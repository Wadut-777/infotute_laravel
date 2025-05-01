@extends('layouts.master1')

@section('title')
    Examination Assessment
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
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
    <div class="container-fluid">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Examination Assessment</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('exam-write')
                            {{--<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#newExamScheduleModal">Add Exam Schedule</button>--}}
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{route('retrieve-all-exam-assessment')}}" method="post">
                    @csrf
                    <div class="row">

                        @if($show==0)
                            @include('deptclass.academic_header')
                        @elseif($show==1)
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="clas">Class</label>
                                    <select id="clas" class="select2" name="clas" required>
                                        <option value="" selected disabled hidden>Select a Class</option>
                                        @foreach($allClasses as $singleClass)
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
                                <input type="submit" value="Search" class="btn btn-primary btn-lg" style="margin-top: 10%">
                            </div>
                        </div>
                    </div>
                </form>


                @if($show==1)
                    @foreach($allGradePeriod as $singleGrade)
                        <div>
                            {{$singleGrade->name}}
                        </div>
                        <table class="table" style="margin-top: 10px">
                            <th>sl</th>
                            <th>Assessment</th>
                            <th>Max Point</th>
                            <th>Pass Point</th>
                            @php  $sl=0;  @endphp
                            @foreach($netAssessment as $singleAssessment)
                                @if($singleGrade->id==$singleAssessment->grade_period_id)
                                    <tr>
                                        <td>{{++$sl}}</td>
                                        <td>{{$singleAssessment->name}}</td>
                                        <td>{{$singleAssessment->max_point}}</td>
                                        <td>{{$singleAssessment->pass_point}}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>

        function examSeatPlanAllocation(xx,sID,esID) {
            console.log($(xx).val());
            console.log(sID);
            console.log(esID);
            var roomID  =   $(xx).val();
            $.ajax({
                method    : "post",
                url       : "{{route('save-new-seat-plan')}}",
                dataType  : "json",
                data: {
                    examScheduleID  :   esID,
                    studentID       :   sID,
                    roomID          :   roomID,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend : function () {
                    console.log("beforeSend to delete exam schedule")
                },
                success : function (response) {
                    if (response.status == 'success') {
                        console.log('success');
                    }
                    else if (response.status == 'fail') {
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function retrieveExamScheduleDetails(esID) {
            console.log(esID);
            $.ajax({
                method    : "get",
                url       : "{{route('retrieve-exam-schedule-details')}}",
                dataType  : "json",
                data: {
                    examScheduleID  : esID,
                    "_token"        : "{{ csrf_token() }}",
                },
                beforeSend : function () {
                    console.log("beforeSend to delete exam schedule")
                },
                success : function (response) {
                    if (response.status == 'success') {
                        console.log(response.retrieveExamSchedule.exam_start_time);
                        $('#editExam').val(response.retrieveExamSchedule.exam_id);
                        $('#subject2').val(response.retrieveExamSchedule.subject_id);
                        $('#edit_exam_date').val(response.retrieveExamSchedule.exam_date);
                        $('#edit_exam_start_time').val(response.retrieveExamSchedule.exam_start_time);
                        $('#edit_exam_end_time').val(response.retrieveExamSchedule.exam_end_time);
                        $('#edit_exam_room').val(response.retrieveExamSchedule.room_id);
                        $('#esID').val(response.retrieveExamSchedule.id);

                        $('#editExamFrom').html(response.retrieveExamDetail.start_date);
                        $('#editExamTo').html(response.retrieveExamDetail.end_date);

                        document.getElementById("edit_exam_date").min = $(this).find(':selected').data('start');
                        document.getElementById("edit_exam_date").max = $(this).find(':selected').data('end');
                    }
                    else if (response.status == 'fail') {
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function deleteExamSchedule(esID) {
            console.log(esID);
            var c = confirm('Do you want to delete this Exam Schedule ? ');
            if (c==true) {
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-exam-schedule')}}",
                    dataType  : "json",
                    data: {
                        examScheduleID  : esID,
                        "_token"        : "{{ csrf_token() }}",
                    },
                    beforeSend : function () {
                        console.log("beforeSend to delete exam schedule")
                    },
                    success : function (response) {
                        if (response.status == 'success') {
                            console.log("Exam Schedule Deleted Successfully.");
                            $('#message').prop('hidden', false);
                            $('#messageDetail').html('examination Schedule Deleted Successfully.');
                            $('#examSchedule'+esID).remove();
                        }
                        else if (response.status == 'fail') {
                            console.log('error....');
                            $('#message').prop('hidden', false);
                            $('#messageDetail').html('Error in deleting examination Schedule.');
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $(document).ready(function() {
            //
            $("#exam").change(function () {
                //alert($("#clas").val());
                console.log($("#exam").val());
                console.log($(this).find(':selected').data('start'));
                console.log($(this).find(':selected').data('end'));

                $('#examFrom').html($(this).find(':selected').data('start'));
                $('#examTo').html($(this).find(':selected').data('end'));

                document.getElementById("exam_date").min = $(this).find(':selected').data('start');
                document.getElementById("exam_date").max = $(this).find(':selected').data('end');
            });

            $("#editExam").change(function () {
                //alert($("#clas").val());
                console.log($("#exam").val());
                console.log($(this).find(':selected').data('start'));
                console.log($(this).find(':selected').data('end'));

                $('#editExamFrom').html($(this).find(':selected').data('start'));
                $('#editExamTo').html($(this).find(':selected').data('end'));

                document.getElementById("edit_exam_date").min = $(this).find(':selected').data('start');
                document.getElementById("edit_exam_date").max = $(this).find(':selected').data('end');
            });
/*
            //retrieve sections based on class
            $("#clas").change(function () {
                //alert($("#clas").val());
                var cid  =  $("#clas").val();
                var url  =  "{{route('retrieve-section')}}";

                $.get(url, {
                    ClasId  : cid
                }, function (data) {
                    $('#section').empty();
                    $('#subject').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');

                    $.each(data, function (index, sectionObj) {
                        //alert(clasObj.name);
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            //retrieve subjects based on section
            $("#section").change(function () {
                //alert($("#clas").val());
                var sid = $("#section").val();
                var url = "{{route('retrieve-subject')}}";

                $.get(url, {
                    sId  :  sid
                }, function (data) {
                    $('#subject').empty();

                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data, function (index, subjectObj) {
                        //alert(clasObj.name);
                        $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '</option>')
                    });
                })
            });

            //retrieve sections based on class
            $("#clas1").change(function () {
                //alert($("#clas").val());
                var cid  =  $("#clas1").val();
                var url  =  "{{route('retrieve-section')}}";

                $.get(url, {
                    ClasId  : cid
                }, function (data) {
                    $('#section1').empty();
                    $('#subject1').empty();

                    $('#section1').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject1').append('<option value="" selected disabled hidden>Select a Subject</option>');

                    $.each(data, function (index, sectionObj) {
                        //alert(clasObj.name);
                        $('#section1').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            //retrieve subjects based on section
            $("#section1").change(function () {
                //alert($("#clas").val());
                var sid = $("#section1").val();
                var url = "{{route('retrieve-subject')}}";

                $.get(url, {
                    sId  :  sid
                }, function (data) {
                    $('#subject1').empty();

                    $('#subject1').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data, function (index, subjectObj) {
                        //alert(clasObj.name);
                        $('#subject1').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '</option>')
                    });
                })
            });

            //retrieve sections based on class
            $("#clas2").change(function () {
                //alert($("#clas").val());
                var cid  =  $("#clas2").val();
                var url  =  "{{route('retrieve-section')}}";

                $.get(url, {
                    ClasId  : cid
                }, function (data) {
                    $('#section2').empty();
                    $('#subject2').empty();

                    $('#section2').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject2').append('<option value="" selected disabled hidden>Select a Subject</option>');

                    $.each(data, function (index, sectionObj) {
                        //alert(clasObj.name);
                        $('#section2').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            //retrieve subjects based on section
            $("#section2").change(function () {
                //alert($("#clas").val());
                var sid = $("#section2").val();
                var url = "{{route('retrieve-subject')}}";

                $.get(url, {
                    sId  :  sid
                }, function (data) {
                    $('#subject2').empty();

                    $('#subject2').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data, function (index, subjectObj) {
                        //alert(clasObj.name);
                        $('#subject2').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '</option>')
                    });
                })
            });*/
        });
    </script>
@endsection
