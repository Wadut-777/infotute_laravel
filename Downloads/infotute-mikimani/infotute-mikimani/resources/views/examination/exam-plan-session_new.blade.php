@extends('layouts_new.master')

@section('title')
    Examination Plan Session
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
   {{-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/bootstrap-clockpicker.min.css">--}}
    <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <link href="{{ URL::asset('/new_UI/mdtimepicker.css')}}" rel="stylesheet" type="text/css">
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
                            <a href="javascript:void(0);" class="h3 author-name">Exam Plan Session</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Exam Plan Session</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                @include('examination.examination_sidemenu_new')
                <div class="box-body">
                    <div class="row" >
                        <div align="right" class="col-sm-12">
                            @can('exam-write')
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newExamPlanSessionModal" style="margin-left: 2%">
                                    <i class="glyphicon glyphicon-edit"></i>
                                    <div class="d-inline pt-1">Exam Plan Session</div>
                                </button>
                            @endcan
                        </div>
                        <div class="table-responsive mt-2">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align:center" >
                                <tr>
                                    <th>Sl</th>
                                    <th>Session Name</th>
                                    <th>Exam Name</th>
                                    <th>Exam From</th>
                                    <th>Exam Till</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @foreach($allExamPlanSessions as $index=>$singleSession)
                                    <tr>
                                        <td>{{++$index}}</td>
                                        <td>{{$singleSession->session_name}}</td>
                                        <td>{{$singleSession->exam_name}}</td>
                                        <td>{{\Carbon\Carbon::parse($singleSession->sess_from)->format('g:ia')}}</td>
                                        <td>{{\Carbon\Carbon::parse($singleSession->sess_till)->format('g:ia')}}</td>
                                        <td>
                                            <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open clsExamInfo" data-bs-toggle="modal" data-bs-target="#viewExamPlanSessionModal" data-session="{{Hashids::encode($singleSession->session_id)}}" style="color: #1bafec"></i></a>&nbsp;
                                            <a class="tooltip-toggle" data-tooltip="View Room"><i class="glyphicon glyphicon-home clsExamInfo" data-bs-toggle="modal" data-bs-target="#viewExamPlanSessionDateRoomModal" data-session="{{Hashids::encode($singleSession->session_id)}}" style="color: #1b30ec"></i></a>&nbsp;
                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash clsExamDelete" data-session="{{Hashids::encode($singleSession->session_id)}}" style="color: red;"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{--<div class="container-fluid">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Examination Plan Session</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('exam-write')
                            <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#newExamPlanSessionModal"> + New Exam Plan Session</button>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                    <tr>
                        <td>sl</td>
                        <td>Session Name</td>
                        <td>Exam Name</td>
                        <td>From</td>
                        <td>Till</td>
                        <td>Action(s)</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($allExamPlanSessions as $index=>$singleSession)
                        <tr>
                            <td>{{++$index}}</td>
                            <td>{{$singleSession->session_name}}</td>
                            <td>{{$singleSession->name}}[ {{\Carbon\Carbon::parse($singleSession->exam_from)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($singleSession->exam_till)->format('d-m-Y')}}]</td>
                            <td>{{\Carbon\Carbon::parse($singleSession->sess_from)->format('g:ia')}}</td>
                            <td>{{\Carbon\Carbon::parse($singleSession->sess_till)->format('g:ia')}}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>--}}

    <div class="modal fade" id="newExamPlanSessionModal" role="dialog" style="margin-top: 4%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">

                    <h4 class="modal-title col-12 text-center" style="color: black">Add New Exam Plan Session</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{'save-exam-plan-session'}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Exam Plan</label>
                                    <select class="form-control" name="exam_plan" id="exam_plan" required>
                                        <option value="" selected hidden disabled>select exam plan</option>
                                        @foreach($allExamPlan as $singlePlan)
                                            <option value="{{Hashids::encode($singlePlan->id)}}" @if(old('exam_plan')==Hashids::encode($singlePlan->id)) selected @endif>{{$singlePlan->name}}[ {{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}}]</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Session Name</label>
                                    <input class="form-control" type="text" name="session_name" required value="{{old('session_name')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="starttime">Session From</label>
                                    {{--<input type="text" class="form-control" id="starttime" name="sess_from" required value="{{old('sess_from')}}" >--}}
                                    <input class="form-control timepicker" type="text" name="sess_from" required value="{{old('sess_from')}}"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="endtitme">Session Till</label>
                                    {{--<input type="text" class="form-control" id="endtitme" name="sess_till" required value="{{old('sess_till')}}" >--}}

                                    <input class="form-control timepicker" type="text" name="sess_till" required value="{{old('sess_till')}}"/>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row" id="datesRow">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewExamPlanSessionModal" role="dialog" style="margin-top: 4%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">

                    <h4 class="modal-title col-12 text-center" style="color: black">View Exam Plan Session</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Exam Plan</label>
                                <input class="form-control" type="text" name="plan_name" id="view_session_plan_name" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Session Name</label>
                                <input class="form-control" type="text" name="session_name" id="view_session_name" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Session From</label>
                                <input class="form-control" type="time" name="sess_from" id="view_sess_from" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Session Till</label>
                                <input class="form-control" type="time" name="sess_till" id="view_sess_till" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row" id="viewDatesRow">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewExamPlanSessionDateRoomModal" role="dialog" style="margin-top: 1%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <form action="{{'save-exam-plan-session-date-room'}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Session Date Room(s)</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="tableSessionDate">
                                        <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Room</th>
                                        </tr>
                                        </thead>
                                        <tbody id="tableSessionDateBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save/Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <input type="hidden" id="room_exam_plan_session_id" name="exam_plan_session_id" value="">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
    <script src="http://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>--}}
    {{--<script src="http://weareoutman.github.io/clockpicker/dist/jquery-clockpicker.min.js"></script>--}}
    <script src="{{ asset('new_UI/mdtimepicker.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('.timepicker').mdtimepicker(); //Initializes the time picker
        });
        /*var _gaq = _gaq || [];
        _gaq.push(['_setAccount', 'UA-36251023-1']);
        _gaq.push(['_setDomainName', 'jqueryscript.net']);
        _gaq.push(['_trackPageview']);

        (function() {
            var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
        })();*/

    </script>
    <script>
        $(function() {

            $('#exam_plan1').removeClass("active show");
            $('#exam_plan_session').addClass("active show");


            $('#exam_plan').click(function () {
                let exam_plan_id  =   $(this).val();
                console.log(exam_plan_id);
                axios({
                    method  : 'get',
                    url     : "{{route('get-exam-plan-details')}}",
                    params    :   {
                        'exam_plan_id'    :   exam_plan_id,
                    },
                })
                    .then(function (response) {
                        let myresponse    =   response.data;
                        if (myresponse.status==="success"){
                            $('#datesRow').empty();
                            // let myhtml;
                            $.each(myresponse.dates, function (index, dateObj) {
                                console.log(dateObj);
                                $('#datesRow').append(
                                    '<div class="col-4">'+
                                    '<div class="form-check-inline">'+
                                    '<input class="form-check-input" id="date'+index+'" type="checkbox" name="examDates[]" value="'+dateObj+'">'+
                                    '<label class="form-check-label" for="date'+index+'">'+dateObj+'</label>'+
                                    '</div>'+
                                    '</div>'
                                );
                            });
                            // $('#datesRow').append(myhtml);

                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('.clsExamInfo').click(function () {
                let exam_session_id  =   $(this).data('session');
                console.log(exam_session_id);
                axios({
                    method  : 'get',
                    url     : "{{route('get-exam-plan-session-details')}}",
                    params    :   {
                        'exam_session_id'    :   exam_session_id,
                    },
                })
                    .then(function (response) {
                        let myresponse    =   response.data;
                        if (myresponse.status==="success"){
                            $('#view_session_plan_name').val(myresponse.exam_session.ep_name);
                            $('#view_session_name').val(myresponse.exam_session.session_name);
                            $('#view_sess_from').val(myresponse.exam_session.sess_from);
                            $('#view_sess_till').val(myresponse.exam_session.sess_till);
                            $('#viewDatesRow').empty();
                            // let myhtml  =   '';
                            $.each(myresponse.dates, function (index, dateObj) {
                                console.log(dateObj);
                                $('#viewDatesRow').append(
                                    '<div class="col-3">'+
                                    '<div class="form-group">'+
                                    '<label for="date'+index+'">'+dateObj.session_date+'</label>'+
                                    '</div>'+
                                    '</div>'
                                )
                            });
                            // $('#viewDatesRow').append(myhtml);

                            $('#tableSessionDateBody').empty();
                            $.each(myresponse.dates, function (index, dateObj) {
                                console.log(dateObj.session_date);
                                $('#tableSessionDateBody').append(
                                '<tr>'+
                                '<td>' +
                                    '<span>'+dateObj.session_date+'</span>'+
                                '</td>'+
                                '<td>' +
                                    '<select name="exam_date['+dateObj.session_date+'][]" id="exam_date" class="form-control select2 clsSelect2" required multiple>'+
                                        '<option value="" hidden disabled selected>Select a date</option>'+
                                        @foreach($rooms as $sinRoom)
                                        '<option value="{{$sinRoom->room_id}}">{{$sinRoom->room_number}}</option>'+
                                        @endforeach
                                    '</select>'+
                                '</td>'+
                                '</tr>'
                                );
                            });
                            $('#room_exam_plan_session_id').val(exam_session_id);
                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('.clsSelect2').select2();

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
        });

        /*$("#starttime").clockpicker({
            twelvehour: true,
            autoclose: true
        });
        $("#endtitme").clockpicker({
            twelvehour: true,
            autoclose: true
        });*/
    </script>
@endsection
