@extends('layouts_new.master')

@section('title')
    Examination Assessment
@endsection

@section('custom-css')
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
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/examination.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Exam Assessment</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Exam Assessment</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

                @include('examination.examination_sidemenu_new')
                <div class="tab-content">
                    <div class="box">
                        <div class="box-body">
                            <div class="row" >
                                <div class="tab-pane">
                                    <form action="{{route('retrieve-all-exam-assessment')}}" method="post">
                                        @csrf
                                        <div class="row">

                                            @if($show==0)
                                                @include('deptclass.academic_header')
                                            @elseif($show==1)
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="clas">Class</label>
                                                        <select id="clas" class="form-control select2" name="clas" required>
                                                            <option value="" selected disabled hidden>Select a Class</option>
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}" @if($clas==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="section">Section</label>
                                                        <select id="section" class="form-control select2" name="section" required>
                                                            <option value="" selected disabled hidden>Select a Section</option>
                                                            @foreach($allClassSections as $singleSection)
                                                                <option value="{{$singleSection->id}}" @if($section==$singleSection->id) selected @endif>{{$singleSection->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary" style="margin-top: 8%">
                                                        <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($show==1)
                        @foreach($allGradePeriod as $singleGrade)
                            <div class="box">
                                <div class="box-header box bb-2 border-warning">
                                    <h4>{{$singleGrade->name}}</h4>
                                </div>
                                <div class="box-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align:center" >
                                        <tr>
                                            <th>sl</th>
                                            <th>Assessment</th>
                                            <th>Max Point</th>
                                            <th>Pass Point</th>
                                        </tr>
                                        </thead>
                                        <tbody>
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
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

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

        $(function() {
            $('#exam_plan1').removeClass("active show");
            $('#exam_assessment').addClass("active show");
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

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

        });
    </script>
@endsection
