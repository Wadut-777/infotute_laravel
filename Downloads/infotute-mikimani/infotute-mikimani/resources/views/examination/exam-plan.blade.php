@extends('layouts.UI.master')

@section('title')
    Examination Plan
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
                <h4 class="page-title">Examination Plan</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Examination Plan</li>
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
                                        <i class="fa fa-edit" data-toggle="modal" data-target="#newExamPlanModal"  style="margin-left: 84%;font-size: 15px;"><span>Add Exam Plan</span></i>
                                    @endcan
                                    <div class="table-responsive" style="margin-top: 4%">
                                        <table class="table card-table table-vcenter text-nowrap data-table">
                                            <thead>
                                            <tr>
                                                <th>Sl</th>
{{--                                                <th>Grade Setup</th>--}}
                                                <th>Exam Name</th>
                                                <th>Exam From</th>
                                                <th>Exam Till</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($allExamPlan as $index=>$singlePlan)
                                                <tr>
                                                    <td>{{++$index}}</td>
                                                    <td>{{$singlePlan->name}}</td>
                                                    <td>{{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}}</td>
                                                    <td>{{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}}</td>
                                                    <td>
                                                        <i class="fa fa-info-circle clsExamInfo" data-toggle="modal" data-target="#examPlanViewModal" data-exam="{{Hashids::encode($singlePlan->id)}}"></i>
                                                        <i class="fa fa-trash-o clsExamDelete" data-exam="{{Hashids::encode($singlePlan->id)}}" style="color: red; margin-left: 12%;font-size: 18px;"></i>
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
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Examination Plan</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('exam-write')
                            <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#newExamPlanModal"> + New Exam Plan</button>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">

                <table class="table">
                    <thead>
                    <tr>
                        <td>sl</td>
                        <td>Exam Name</td>
                        <td>From</td>
                        <td>Till</td>
                        <td>Action(s)</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($allExamPlan as $index=>$singlePlan)
                        <tr>
                            <td>{{++$index}}</td>
                            <td>{{$singlePlan->name}}</td>
                            <td>{{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}}</td>
                            <td>{{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>--}}
    @can('exam-write')
        <div class="modal fade" id="newExamPlanModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">

                        <h4 class="modal-title">Add New Exam Schedule</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{'save-exam-plan'}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Grade Setup</label>
                                        <span style="color: red">*</span>
                                        <select class="form-control w-100 grade_setup select2" name="grade_setup[]" id="" required multiple>
{{--                                            <option value="" selected hidden disabled>select grade period</option>--}}
                                            @foreach($allGradeSetUp as $singleSetup)
                                                <option value="{{Hashids::encode($singleSetup->id)}}">{{$singleSetup->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span style="color: red">*</span>
                                        <label>Grade Period</label>
                                        <select class="form-control w-100 select2" name="grade_period[]" id="gradePeriod" required multiple>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Exam Name</label>
                                        <span style="color: red">*</span>
                                        <input class="form-control" type="text" name="exam_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Exam From</label>
                                        <span style="color: red">*</span>
                                        <input class="form-control" type="date" name="exam_from" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Exam Till</label>
                                        <span style="color: red">*</span>
                                        <input class="form-control" type="date" name="exam_till" required>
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
    @endcan

    <!-- Modal -->
    <div class="modal fade" id="examPlanViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="examPlanViewModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Exam Name</label>
                                <input type="text" name="" id="viewExamName" disabled style="display: block">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Exam Start Date</label>
                                <input type="text" name="" id="viewExamStartDate" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Exam End Date</label>
                                <input type="text" name="" id="viewExamEndDate" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table card-table table-vcenter text-nowrap" id="viewTblExamGP">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Grade Period</th>
                                        <th>Grade SetUp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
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

            $('.grade_setup').change(function () {
                let grade_setup_id  =   $(this).val();
                console.log(grade_setup_id);
                $('#gradePeriod').empty();
                axios({
                    method  : 'get',
                    url     : "{{route('grade-setup-periods')}}",
                    params    :   {
                        'grade_setup_id'    :   grade_setup_id,
                    },
                })
                    .then(function (response) {
                        let myresponse    =   response.data;
                        if (myresponse.status==="success"){
                            // $('#gradePeriod').append('<option value="" selected hidden disabled>select a grade period</option>');
                            let myCount =   0;
                            $.each(myresponse.data.encode_grade_periods, function (index, gpObj) {
                                myCount++;
                                $('#gradePeriod').append('<option value="' + gpObj.gpid + '">' + gpObj.name + " (" +gpObj.gsu_name +")" + '</option>');
                            });
                            if (myCount>0){
                                $('#gradePeriod').attr('required',true);
                            }
                            else{
                                $('#gradePeriod').attr('required',false);
                            }
                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('.clsExamInfo').click(function () {
                let exam_plan_id  =   $(this).data('exam');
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
                            $('#viewTblExamGP > tbody').empty();
                            $('#viewExamName').val(myresponse.exam_plan.name);
                            $('#viewExamStartDate').val(myresponse.exam_plan.exam_from);
                            $('#viewExamEndDate').val(myresponse.exam_plan.exam_till);
                            var html;
                            $.each(myresponse.exam_plan_grade_period, function (index, gpObj) {
                                html+=  "<tr>" +
                                        "<td>"+ ++index +"</td>"+
                                        "<td>"+gpObj.gp_name+"</td>"+
                                        "<td>"+gpObj.gsu_name+"</td>"+
                                        "</tr>"
                            });
                            $('#viewTblExamGP').append(html);
                        }
                    })
                    .catch(function (error) {

                    });
            });
        });

    </script>
@endsection
