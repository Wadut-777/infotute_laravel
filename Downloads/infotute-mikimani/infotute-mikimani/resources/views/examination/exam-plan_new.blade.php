@extends('layouts_new.master')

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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/examination.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content">
                            <a href="javascript:void(0);" class="h3 author-name">Examination Plan</a>
                            <div class="country">INFOTUTE | School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Examination Plan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="box">
                    @include('examination.examination_sidemenu_new')
                    <div class="box-body">
                        <div class="row" >
                            <div align="right" class="col-sm-12">
                                @can('exam-write')
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#newExamPlanModal">
                                        <i class="glyphicon glyphicon-edit"></i>
                                        <div class="d-inline pt-1">Add Exam Plan</div>
                                    </button>
                                @endcan
                            </div>
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align:center" >
                                    <tr>
                                        <th>Sl</th>
                                        <th>Exam Name</th>
                                        <th>Exam From</th>
                                        <th>Exam Till</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @foreach($allExamPlan as $index=>$singlePlan)
                                        <tr>
                                            <td>{{++$index}}</td>
                                            <td>{{$singlePlan->name}}</td>
                                            <td>{{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}}</td>
                                            <td>{{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}}</td>
                                            <td>
                                                @php
                                                    $admit    =   \App\Services\MyHelper::checkAdmit($singlePlan->name);
                                                @endphp
                                                @if($admit[0]==0)
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewTimingSet">
                                                        <div class="d-inline pt-1" onclick="getExamName('{{$singlePlan->name}}')">New Template</div>
                                                    </button>
                                                @elseif($admit[0]==1)
                                                    @php
                                                        $type   =   $admit[1];
                                                        $temp_id    =   Hashids::encode($admit[2]);
                                                    @endphp
                                                    @if($type=="edit")
                                                        <a href="{{route('template-detail',[Hashids::encode($admit[2]),$singlePlan->id])}}" class=""><i class="fa fa-user"></i></a>
                                                    @endif
                                                    @if($type=="new")
                                                        @php $url =    route('template-post');
                                                            $combine    =   "?url=".$url."&temp_type=new&temp_id=$admit[2]&user_id=&width=$admit[3]&height=$admit[4]"
                                                        @endphp
                                                        <a href="{{route('single-template')}}{{$combine}}">New</a>
                                                    @elseif($type=="edit")
                                                        @php $url =    route('template-get');
                                                            $temp_id    =   \Vinkla\Hashids\Facades\Hashids::encode($admit[1]);
                                                            $combine    =   "?url=".$url."&temp_type=student&temp_id=$admit[1]&user_id="

                                                        @endphp
                                                        <a href="{{route('single-template')}}{{$combine}}">Sample</a>
                                                        @php $url =    route('template-post');
                                                            $urlGet =    route('template-get');
                                                            $combine    =   "?url=".$url."&temp_type=edit&temp_id=$admit[1]&user_id=&urlGet=$urlGet&width=$admit[3]&height=$admit[4]"
                                                        @endphp
                                                        <a href="{{route('single-template')}}{{$combine}}">Edit</a>
                                                    @else
                                                        <a href="">other</a>
                                                    @endif
                                                @endif
                                                <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open clsExamInfo" data-bs-toggle="modal" data-bs-target="#examPlanViewModal" data-exam="{{Hashids::encode($singlePlan->id)}}" style="color: #1bafec"></i></a>&nbsp
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash clsExamDelete" data-exam="{{Hashids::encode($singlePlan->id)}}" style="color: red;"></i></a>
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
        <div class="modal fade" id="newExamPlanModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Add New Exam Schedule</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;"></button>
                    </div>
                    <form action="{{'save-exam-plan'}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Grade Setup</label>
                                        <span style="color: red">*</span>
                                        <select class="form-control w-100 grade_setup select2" name="grade_setup[]" id="" required multiple style="width: 100%">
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
                                        <label class="text-success form-label">Grade Period</label>
                                        <select class="form-control w-100 select2" name="grade_period[]" id="gradePeriod" required style="width: 100%">
{{--                                        <select class="form-control w-100 select2" name="grade_period[]" id="gradePeriod" required multiple style="width: 100%">--}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Exam Name</label>
                                        <span style="color: red">*</span>
                                        <input class="form-control" type="text" name="exam_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Exam From</label>
                                        <span style="color: red">*</span>
                                        <input class="form-control my_date_picker" type="text" name="exam_from" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Exam Till</label>
                                        <span style="color: red">*</span>
                                        <input class="form-control my_date_picker" type="text" name="exam_till" required>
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

        <div class="modal fade" id="examPlanViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="examPlanViewModalLabel" style="color: black">View Exam</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Exam Name</label>
                                    <input class="form-control" type="text" name="" id="viewExamName" disabled style="display: block">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Exam Start Date</label>
                                    <input class="form-control" type="text" name="" id="viewExamStartDate" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Exam End Date</label>
                                    <input class="form-control" type="text" name="" id="viewExamEndDate" disabled>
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
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="myNewTimingSet" role="dialog" style="margin-top: 3%">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="" style="color: black">Create New Template</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form action="{{route('save-new-custom-template')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <input type="text" class="form-control" name="template_name" id="template_name" required readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Type</label>
                                        <select name="template_type" id="" class="form-control select2" required style="width: 100%">
                                            {{--<option value="" hidden selected>Select</option>
                                            <option value="certificate">Certificate</option>
                                            <option value="id_card">Id Card</option>
                                            <option value="transcript">Transcript</option>
                                            <option value="tc">TC</option>--}}
                                            <option value="admit">Admit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Applicable</label>
                                        <select name="template_applicable" id="" class="form-control select2" required style="width: 100%">
                                            <option value="student" selected>Student</option>
                                            {{--<option value="teacher">Teacher</option>
                                            <option value="staff">Staff</option>
                                            <option value="parent">Parent</option>--}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Width (only integer pixel)</label>
                                        <input type="text" class="form-control onlyNumeric" name="template_width" value="640" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Height (only integer pixel)</label>
                                        <input type="text" class="form-control onlyNumeric" name="template_height" value="480" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Generate with Blank Data</label>
                                        <select name="blank" id="" class="form-control" required style="width: 100%">
                                            <option value="yes">Yes</option>
                                            <option value="no" selected>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label" style="color: red;display: block">Note:</label>
                                        <label class="form-label" style="color: red;display: block">1 inch = 96 pixels</label>
                                        <label class="form-label" style="color: red;display: block">1 centimeter = 37.795275591 pixel</label>
                                        <label class="form-label" style="color: red;display: block">1 millimeter = 3.7795275591 pixel</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    @endcan
@endsection

@section('custom-script')
    <script>
        function getExamName(EName){
            $('#template_name').val(EName);
        }

        $(function() {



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

    </script>
@endsection
