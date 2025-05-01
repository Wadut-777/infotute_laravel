@extends('layouts.master1')

@section('title')
    Create Examination Schedule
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
                        <span>Examination Schedule</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('exam-write')
                            <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#newExamScheduleModal">Add  Exam Schedule</button>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{route('retrieve-all-exam-schedule')}}" method="post">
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
                                <input type="submit" value="Search" class="btn btn-primary btn-lg" style="margin-top: 7%">
                            </div>
                        </div>
                    </div>
                </form>


                    @if($show==1)

                        <table class="table" style="margin-top: 10px">
                            <th>sl</th>
                            <th>Exam Name</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Subject</th>
                            <th>Seat Plan</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Room</th>
                            <th>Action</th>
                            @php $sl=0;@endphp
                            @foreach($retrieveAllExamSchedule as $retrieveSingleExamSchedule)
                                @php $sl++;@endphp
                                <tr id="examSchedule{{$retrieveSingleExamSchedule->esID}}">
                                    <td>{{$sl}}</td>
                                    <td>{{$retrieveSingleExamSchedule->exam_name}}</td>
                                    <td>{{$retrieveSingleExamSchedule->class_name}}</td>
                                    <td>{{$retrieveSingleExamSchedule->section_name}}</td>
                                    <td>{{$retrieveSingleExamSchedule->subject_name}}</td>
                                    <td>
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#seatplanModal{{$retrieveSingleExamSchedule->esID}}">
                                            @can('exam-write')
                                                Add Seat Plan
                                            @else
                                                View
                                            @endcan
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="seatplanModal{{$retrieveSingleExamSchedule->esID}}" role="dialog" style="margin-top: 5%">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Seat Plan for <b>{{$retrieveSingleExamSchedule->subject_name}}({{$retrieveSingleExamSchedule->section_name}})</b></h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table>
                                                            <th>Student</th>
                                                            <th>Room</th>
                                                            @foreach($studentFirstName as $sfn)
                                                                @foreach($studentLastName as $sln)
                                                                    @if($sfn->student_id==$sln->student_id)
                                                                        <tr>
                                                                            <td>{{$sfn->value}} {{$sln->value}}</td>
                                                                            <td>
                                                                                @can('exam-write')
                                                                                    <select name="" id="" class="form-control" onchange="examSeatPlanAllocation(this,'{{$sln->student_id}}','{{$retrieveSingleExamSchedule->esID}}')">
                                                                                        <option value="" selected hidden>Select a Room</option>
                                                                                        @foreach($allSchoolRoom as $singleSchoolRoom)
                                                                                            <?php $flag =   0; ?>
                                                                                            @foreach($studentExamSeatAllocation as $singleStudentExamSeatAllocation)
                                                                                                @if(($singleStudentExamSeatAllocation->student_id==$sln->student_id)&&($singleStudentExamSeatAllocation->exam_schedule_id==$retrieveSingleExamSchedule->esID)&&($singleStudentExamSeatAllocation->room_id==$singleSchoolRoom->srID))
                                                                                                    <?php $flag =   $sln->student_id; ?>
                                                                                                    <option value="{{$singleSchoolRoom->srID}}" selected>{{$singleSchoolRoom->srn}} ({{$singleSchoolRoom->bname}} - {{$singleSchoolRoom->sfn}})</option>
                                                                                                @endif
                                                                                            @endforeach
                                                                                            @if(($flag!=$sln->student_id))
                                                                                                <option value="{{$singleSchoolRoom->srID}}">{{$singleSchoolRoom->srn}} ({{$singleSchoolRoom->bname}} - {{$singleSchoolRoom->sfn}})</option>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </select>
                                                                                @else
                                                                                    @foreach($allSchoolRoom as $singleSchoolRoom)
                                                                                        @foreach($studentExamSeatAllocation as $singleStudentExamSeatAllocation)
                                                                                            @if(($singleStudentExamSeatAllocation->student_id==$sln->student_id)&&($singleStudentExamSeatAllocation->exam_schedule_id==$retrieveSingleExamSchedule->esID)&&($singleStudentExamSeatAllocation->room_id==$singleSchoolRoom->srID))
                                                                                                <span>{{$singleSchoolRoom->srn}} ({{$singleSchoolRoom->bname}} - {{$singleSchoolRoom->sfn}})</span>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endforeach
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{$retrieveSingleExamSchedule->exam_date}}</td>
                                    <td>{{$retrieveSingleExamSchedule->exam_start_time}} - {{$retrieveSingleExamSchedule->exam_end_time}}</td>
                                    <td>{{$retrieveSingleExamSchedule->exam_room}}</td>
                                    <td>
                                        @can('exam-write')
                                            <i class="fa fa-edit" style="color: blue" data-toggle="modal" data-target="#editExamScheduleModal" onclick="retrieveExamScheduleDetails('{{$retrieveSingleExamSchedule->esID}}')"></i>&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red" onclick="deleteExamSchedule('{{$retrieveSingleExamSchedule->esID}}')"></i>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                        <div class="modal fade" id="editExamScheduleModal" role="dialog" style="margin-top: 4%">
                            <div class="modal-dialog">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Edit Exam Schedule</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{route('update-exam-schedule')}}" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <table width="100%">
                                                <tr>
                                                    <td>Exam Name</td>
                                                    <td>
                                                        <select name="editExam" id="editExam" class="form-control">
                                                            @foreach($allExamination as $singleExamination)
                                                                <option value="" selected disabled hidden>Select an Exam</option>
                                                                <option value="{{$singleExamination->id}}" {{ old('exam') == $singleExamination->id ? "selected" : "" }} data-start="{{$singleExamination->start_date}}" data-end="{{$singleExamination->end_date}}">{{$singleExamination->exam_name}}</option>
                                                                {{--<option value="{'examId':'{{$singleExamination->id}}','startDate':'{{$singleExamination->start_date}}'}">{{$singleExamination->exam_name}}</option>--}}
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Class</td>
                                                    <td>
                                                        <select class="form-control" name="clas2" id="clas2" required>
                                                            <option value="" selected disabled hidden class="form-control">Select a Class</option>
                                                            @foreach($allDept as $singleDept)
                                                                <optgroup label="{{$singleDept->name}}">
                                                                    @foreach($allClasses as $singleClass)
                                                                        @if($singleClass->departmentid==$singleDept->id)
                                                                            @if($singleClass->id==$clas)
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
                                                                        @if($singleClass->id==$clas)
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
                                                    <td>
                                                        <select id="section2" name="section2" class="form-control" required>
                                                            <option value="" selected disabled hidden>Select a Section</option>
                                                            @foreach($allClassSections as $singleSection)
                                                                @if($singleSection->id==$retrieveSubjectSectionID)
                                                                    <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                                                @else
                                                                    <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Subject</td>
                                                    <td>
                                                        <select id="subject2" name="subject2" class="form-control" required>
                                                            <option value="" selected disabled hidden>Select a Subject</option>
                                                            @foreach($allSectionSubjects as $singleSubject)
                                                                @if($singleSubject->id==$subID)
                                                                    <option value="{{$singleSubject->id}}" selected>{{$singleSubject->name}}</option>
                                                                @else
                                                                    <option value="{{$singleSubject->id}}">{{$singleSubject->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                        From :<span id="editExamFrom" style="font-weight:bold;">{{old('examFrom')}}</span>
                                                        To :<span id="editExamTo" style="font-weight:bold;">{{old('examTo')}}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Exam Date</td>
                                                    <td><input type="date" id="edit_exam_date" name="edit_exam_date" value="{{old('edit_exam_date')}}" min="" max="" class="form-control" ></td>
                                                </tr>
                                                <tr>
                                                    <td>Time From</td>
                                                    <td><input type="time" id="edit_exam_start_time" name="edit_exam_start_time" value="{{old('edit_exam_start_time')}}" class="form-control" ></td>
                                                </tr>
                                                <tr>
                                                    <td>Time To</td>
                                                    <td><input type="time" id="edit_exam_end_time" name="edit_exam_end_time" value="{{old('edit_exam_end_time')}}" class="form-control">

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Room</td>
                                                    <td><input type="text" id="edit_exam_room" name="edit_exam_room" value="{{old('edit_exam_room')}}" class="form-control" ></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" id="esID" name="esID">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
            </div>
        </div>

        <div class="modal fade" id="newExamScheduleModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add New Exam Schedule</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{route('save-new-exam-schedule')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <table width="100%">
                                <tr>
                                    <td>Exam Name</td>
                                    <td>
                                        <select name="exam" id="exam" class="form-control">
                                            @foreach($allExamination as $singleExamination)
                                                <option value="" selected disabled hidden>Select an Exam</option>
                                                <option value="{{$singleExamination->id}}" {{ old('exam') == $singleExamination->id ? "selected" : "" }} data-start="{{$singleExamination->start_date}}" data-end="{{$singleExamination->end_date}}">{{$singleExamination->exam_name}}</option>
                                                {{--<option value="{'examId':'{{$singleExamination->id}}','startDate':'{{$singleExamination->start_date}}'}">{{$singleExamination->exam_name}}</option>--}}
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Class</td>
                                    <td>
                                        <select class="form-control" name="clas" id="clas" required>
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allDept as $singleDept)
                                                <optgroup label="{{$singleDept->name}}">
                                                    @foreach($allClasses as $singleClass)
                                                        @if($singleClass->departmentid==$singleDept->id)
                                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                        @endif
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                            <optgroup label="No Department">
                                                @foreach($allClasses as $singleClass)
                                                    @if($singleClass->departmentid==null)
                                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @endif
                                                @endforeach
                                            </optgroup>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Section</td>
                                    <td>
                                        <select class="form-control" id="section" name="section" required>
                                            <option value="" selected disabled hidden>Select a Section</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Subject</td>
                                    <td>
                                        <select id="subject" class="form-control" name="subject" required>
                                            <option value="" selected disabled hidden>Select a Subject</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        From :<span id="examFrom" style="font-weight:bold;">{{old('examFrom')}}</span>
                                        To :<span id="examTo" style="font-weight:bold;">{{old('examTo')}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Exam Date</td>
                                    <td><input type="date" id="exam_date" name="exam_date" value="{{old('exam_date')}}" min="" max="" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>Time From</td>
                                    <td><input type="time" name="exam_start_time" value="{{old('exam_start_time')}}" class="form-control" ></td>
                                </tr>
                                <tr>
                                    <td>Time To</td>
                                    <td><input type="time" name="exam_end_time" value="{{old('exam_end_time')}}" class="form-control">

                                    </td>
                                </tr>
                                <tr>
                                    <td>Room</td>
                                    <td><input type="text" name="exam_room" value="{{old('exam_room')}}" class="form-control" ></td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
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
