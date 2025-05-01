@extends('layouts.UI.master')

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
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="">
                <h4 class="page-title">Exam Plan Session</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Exam Plan Session</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('examination.examination_sidemenu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row" >
                                <div class="col-sm-12">
                                    @can('exam-write')
                                        <i class="fa fa-edit" data-toggle="modal" data-target="#newExamPlanSessionModal"  style="margin-left: 84%;font-size: 15px;"><span>Exam Plan Session</span></i>
                                    @endcan
                                    <div class="table-responsive" style="margin-top: 4%">
                                        <table class="table card-table table-vcenter text-nowrap data-table">
                                            <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Session Name</th>
                                                <th>Exam Name</th>
                                                <th>Exam From</th>
                                                <th>Exam Till</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($allExamPlanSessions as $index=>$singleSession)
                                                <tr>
                                                    <td>{{++$index}}</td>
                                                    <td>{{$singleSession->session_name}}</td>
                                                    <td>{{$singleSession->exam_name}}</td>
                                                    <td>{{\Carbon\Carbon::parse($singleSession->sess_from)->format('g:ia')}}</td>
                                                    <td>{{\Carbon\Carbon::parse($singleSession->sess_till)->format('g:ia')}}</td>
                                                    <td>
                                                        <i class="fa fa-info-circle clsExamInfo" data-toggle="modal" data-target="#viewExamPlanSessionModal" data-session="{{Hashids::encode($singleSession->session_id)}}"></i>
                                                        <i class="fa fa-trash-o clsExamDelete" data-session="{{Hashids::encode($singleSession->session_id)}}" style="color: red; margin-left: 12%;font-size: 18px;"></i>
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
                <div class="modal-header">

                    <h4 class="modal-title">Add New Exam Plan Session</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{'save-exam-plan-session'}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Exam Plan</label>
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
                                    <label for="">Session Name</label>
                                    <input class="form-control" type="text" name="session_name" required value="{{old('session_name')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Session From</label>
                                    <input class="form-control" type="time" name="sess_from" required value="{{old('sess_from')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Session Till</label>
                                    <input class="form-control" type="time" name="sess_till" required value="{{old('sess_till')}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row" id="datesRow">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewExamPlanSessionModal" role="dialog" style="margin-top: 4%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">View Exam Plan Session</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Exam Plan</label>
                                <input class="form-control" type="text" name="plan_name" id="view_session_plan_name" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Session Name</label>
                                <input class="form-control" type="text" name="session_name" id="view_session_name" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Session From</label>
                                <input class="form-control" type="time" name="sess_from" id="view_sess_from" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Session Till</label>
                                <input class="form-control" type="time" name="sess_till" id="view_sess_till" value="" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row" id="viewDatesRow">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>

        $(function() {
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
                            let myhtml;
                            $.each(myresponse.dates, function (index, dateObj) {
                                console.log(dateObj);
                                myhtml+=  '<div class="col-3">'+
                                        '<div class="form-group">'+
                                        '<input type="checkbox" name="examDates[]" value="'+dateObj+'" id="date'+index+'">'+
                                        '<label for="date'+index+'">'+dateObj+'</label>'+
                                        '</div>'+
                                        '</div>'
                            });
                            $('#datesRow').append(myhtml);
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
                            let myhtml;
                            $.each(myresponse.dates, function (index, dateObj) {
                                console.log(dateObj);
                                myhtml+=  '<div class="col-3">'+
                                    '<div class="form-group">'+
                                    '<label for="date'+index+'">'+dateObj.session_date+'</label>'+
                                    '</div>'+
                                    '</div>'
                            });
                            $('#viewDatesRow').append(myhtml);
                        }
                    })
                    .catch(function (error) {

                    });
            });

        });
    </script>
@endsection
