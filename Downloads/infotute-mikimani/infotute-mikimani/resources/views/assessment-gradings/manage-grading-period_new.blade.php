@extends('layouts_new.master')
@section('title')
    Grading Periods
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 1px;
            background-color: white;
        }
    </style>
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
        @include('layouts.messages')
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Manage Grading Period</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{route("grade-setup")}}">Grade Setup</a></li>
                                <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Grade Setup Details</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Manage Grading Period</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="box">
                        <div class="box-header box bb-2 border-warning">
                            <h4 style="font-weight: bold">Grading Periods</h4>
                        </div>
                        <div class="box-body pt-0">
                                <div class="box-controls pull-right">
                                    <label class="switch switch-border switch-success mt-2 p-1">
                                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                        <span class="switch-indicator"></span>
                                        <span class="switch-description"></span>
                                    </label>
                                    <span class="margin-adjustment me-1">Edit Data</span>
                                </div>


                            <div class="col-md-12">
                                @can("gradings-write")
                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newGradePeriodModal">
                                            <i class="fs-6" data-feather="plus"></i>
                                            <div class="d-inline pt-1">Add New</div>
                                        </button>

                                        <div class="box-controls pull-right">
                                            <label class="switch switch-border switch-success mt-2 p-1">
                                                <input type="checkbox" id="custom-switch" value="1" class="clsConsolidation" @if($consolidate==1) checked @endif>
                                                <span class="switch-indicator"></span>
                                                <span class="switch-description"></span>
                                            </label>
                                            <span class="margin-adjustment me-1">Enable Consolidation</span>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        <div class="box-body pt-0">
                            @php $check=0; @endphp
                            @if (session('gradePeriodStatus'))
                                <div class="alert alert-danger" role="alert" id="gradePeriodStatus" style="font-size: 15px">
                                    {{ session('gradePeriodStatus') }}
                                </div>
                            @endif
                            <div class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead  class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Name</th>
                                    <th>Enable</th>
                                    <th>Decimal<br> pt(0,1,2)</th>
                                    @if($consolidate==1)
                                    <th>Weight</th>
                                    <th>(%)</th>
                                    @endif
                                    <th>Fee(s)</th>
                                    <th>Subject <br> Remark</th>
                                    <th>Attendance <br> Remark</th>
                                    <th>CoScholastic <br> Remark</th>
                                    <th>classTeacher <br> Remark</th>
                                    <th>Result <br> Remark</th>
                                    <th>GP <br> Remark</th>
                                    <th>Convert to <br> Hundred</th>
                                    <th>Attendance Date</th>
                                    <th>GP Date</th>
                                    @role("super_admin")<th>Transcript &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>@endrole
                                    @role("super_admin")<th>carry <br> forward</th>@endrole
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl=0; @endphp
                                @php $totalWeight=0; @endphp
                                @php $totalPercentage=0; @endphp
                                @foreach($retrieveAllGradePeriods as $singleGradePeriod)
                                    @php $sl++; @endphp
                                    @php $totalWeight   =   $totalWeight    +   $singleGradePeriod->weight; @endphp
                                    <tr id="singleGradePeriod{{$singleGradePeriod->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" value="{{$singleGradePeriod->name}}" class="clsEnable" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','name')" disabled>
                                                @else
                                                    <span>{{$singleGradePeriod->name}}</span>
                                                @endif
                                            @else
                                                <span>{{$singleGradePeriod->name}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            <div class="box-controls pull-right">
                                                <label class="switch switch-border switch-success mt-2 p-1">
                                                    <input type="checkbox" id="custom-switch" value="1" class="enableGP" @if($singleGradePeriod->enable==1) checked @endif  data-gpid="{{$singleGradePeriod->id}}">
                                                    <span class="switch-indicator"></span>
                                                    <span class="switch-description"></span>
                                                </label>
                                            </div>
                                            {{--<input type="checkbox" name="" id="gp{{$singleGradePeriod->id}}" class="selectClsGpOverall" @if($singleGradePeriod->enable==1) checked @endif data-type="display" data-linkid="{{$singleGradePeriod->id}}">
                                            <label for="gp{{$singleGradePeriod->id}}">Enable</label>--}}
                                        </td>
                                        <td><input type="text" class="clsEnable form-control onlyNumeric roundGP" size="1" value="{{$singleGradePeriod->round}}" disabled data-gpid="{{$singleGradePeriod->id}}" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','round')"></td>
                                        @if($consolidate==1)
                                        <td>
                                            @can("gradings-write")
                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" value="{{$singleGradePeriod->weight}}" onblur="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','weight')" class="clsEnable onlyNumeric" disabled>
                                                @else
                                                    <span>{{$singleGradePeriod->weight}}</span>
                                                @endif
                                            @else
                                                <span>{{$singleGradePeriod->weight}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @if($totalGradingPeriodWeight>0)
                                            <label id="percentage{{$singleGradePeriod->id}}">
                                                {{$percentage = round(($singleGradePeriod->weight/$totalGradingPeriodWeight)*100,2)}}
                                            </label>
                                            @php $totalPercentage   =   $totalPercentage+$percentage; @endphp
                                            @endif
                                        </td>
                                        @endif
                                        <td>
                                            <div class="box-controls pull-right">
                                                <label class="switch switch-border switch-success mt-2 p-1">
                                                    <input type="checkbox" id="custom-switch" value="1" class="enableValidation" @if($singleGradePeriod->validation==1) checked @endif  data-gpid="{{$singleGradePeriod->id}}">
                                                    <span class="switch-indicator"></span>
                                                    <span class="switch-description"></span>
                                                </label>
                                            </div>
                                            <a href="{{route('grade-period-fees',[$singleGradePeriod->id])}}">Fees</a>
                                        </td>
                                        <td>
                                            <select name="" id="" class="form-control select2" onchange="updateGradePeriodRemark(this,'{{$singleGradePeriod->id}}','subject')" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                @foreach($remark as $rem)
                                                    <option value="{{$rem->id}}" @if($singleGradePeriod->sub_remark_id == $rem->id) selected @endif>{{$rem->name}}</option>
                                                @endforeach
                                            </select><br>
                                            @if($singleGradePeriod->sub_remark_id <> null)
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteGradePeriodRemark('{{$singleGradePeriod->id}}','subject')" style="color: red"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <select name="" id="" class="form-control select2" onchange="updateGradePeriodRemark(this,'{{$singleGradePeriod->id}}','attendance')" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                @foreach($remark as $rem)
                                                    <option value="{{$rem->id}}" @if($singleGradePeriod->attend_remark_id == $rem->id) selected @endif>{{$rem->name}}</option>
                                                @endforeach
                                            </select><br>
                                            @if($singleGradePeriod->attend_remark_id <> null)
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteGradePeriodRemark('{{$singleGradePeriod->id}}','attendance')" style="color: red"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <select name="" id="" class="form-control select2" onchange="updateGradePeriodRemark(this,'{{$singleGradePeriod->id}}','coscholastic')" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                @foreach($remark as $rem)
                                                    <option value="{{$rem->id}}"  @if($singleGradePeriod->co_remark_id == $rem->id) selected @endif>{{$rem->name}}</option>
                                                @endforeach
                                            </select><br>
                                            @if($singleGradePeriod->co_remark_id <> null)
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteGradePeriodRemark('{{$singleGradePeriod->id}}','coscholastic')" style="color: red"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <select name="" id="" class="form-control select2" onchange="updateGradePeriodRemark(this,'{{$singleGradePeriod->id}}','classTeacher')" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                @foreach($remark as $rem)
                                                    <option value="{{$rem->id}}"  @if($singleGradePeriod->cls_tea_remark_id == $rem->id) selected @endif>{{$rem->name}}</option>
                                                @endforeach
                                            </select><br>
                                            @if($singleGradePeriod->cls_tea_remark_id <> null)
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteGradePeriodRemark('{{$singleGradePeriod->id}}','classTeacher')" style="color: red"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <select name="" id="" class="form-control select2" onchange="updateGradePeriodRemark(this,'{{$singleGradePeriod->id}}','gradePeriod')" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                @foreach($remark as $rem)
                                                    <option value="{{$rem->id}}"  @if($singleGradePeriod->gp_remark_id == $rem->id) selected @endif>{{$rem->name}}</option>
                                                @endforeach
                                            </select><br>
                                            @if($singleGradePeriod->gp_remark_id <> null)
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteGradePeriodRemark('{{$singleGradePeriod->id}}','gradePeriod')" style="color: red"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <select name="" id="" class="form-control select2" onchange="updateGradePeriodRemark(this,'{{$singleGradePeriod->id}}','gp')" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                @foreach($Grade as $GP)
                                                    <option value="{{$GP->id}}"  @if($singleGradePeriod->gp_remark_grade_id == $GP->id) selected @endif>{{$GP->name}}</option>
                                                @endforeach
                                            </select>
                                            <br>
                                            @if($singleGradePeriod->gp_remark_grade_id <> null)
                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteGradePeriodRemark('{{$singleGradePeriod->id}}','gp')" style="color: red"></i></a>
                                            @endif
                                        </td>
                                        <td>
                                            <input type="checkbox" class="form-check-input filled-in chk-col-success convertToHundred" name="display" id="gp{{$singleGradePeriod->id}}" data-gp_id="{{$singleGradePeriod->id}}"  @if($singleGradePeriod->convert_to_hundred  == 1) checked @endif>
                                            <label class="form-check-label" for="gp{{$singleGradePeriod->id}}" ></label>
                                        </td>
                                        <td>
                                            <form action="{{route('generate-gp-date-range',$singleGradePeriod->id)}}" method="post">
                                                @csrf
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">From</label>
                                                    <input class="form-control" type="date" @if($singleGradePeriod->start_date <> null) value="{{$singleGradePeriod->start_date}}" @endif name="date_from">
                                                </div>
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">To</label>
                                                    <input class="form-control" type="date" @if($singleGradePeriod->end_date <> null) value="{{$singleGradePeriod->end_date}}" @endif name="date_to">
                                                </div>
                                                <button class="btn btn-sm btn-primary">Generate</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{route('generate-gp-startdate-enddate',$singleGradePeriod->id)}}" method="post">
                                                @csrf
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">Gp Start Date </label>
                                                    <input class="form-control" type="datetime-local" @if($singleGradePeriod->gp_start_date <> null) value="{{$singleGradePeriod->gp_start_date}}" @endif name="gp_date_from">
                                                </div>
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="">Gp End Date</label>
                                                    <input class="form-control" type="datetime-local" @if($singleGradePeriod->gp_end_date <> null) value="{{$singleGradePeriod->gp_end_date}}" @endif name="gp_date_to">
                                                </div>
                                                <button class="btn btn-sm btn-primary">Save</button>
                                            </form>
                                        </td>
                                        @role("super_admin")
                                            <td>
                                                <select name="" id="" class="form-control" onchange="updateGradePeriodValues(this,'{{$singleGradePeriod->id}}','transcript')">
                                                    @php
                                                        $value    =   $singleGradePeriod->transcript;
                                                    @endphp
                                                    @include('assessment-gradings.transcript-list')
                                                </select>
                                            </td>
                                        @endrole
                                        @role("super_admin")
                                            <td>
                                                <form action="{{route('generate-carry-forward-all',$singleGradePeriod->id)}}" method="post">
                                                    @csrf
                                                    <button class="btn btn-sm clsCarry" style="background-color: #fdbf0e" >Generate</button>
                                                </form>
                                            </td>
                                        @endrole
                                        <td>

                                            <div class="row">
                                                <div align="right" class="col-2">
                                                    @role("super_admin")
                                                    <a href="{{route('gp-cls-transcript-format',[$singleGradePeriod->id])}}"><i class="fa fa-graduation-cap"></i></a>
                                                    @endrole
                                                </div>
                                                <div align="left" class="col-2">
                                                    @can("gradings-write")
                                                        @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <form id="deleteGradePeriod{{$singleGradePeriod->id}}" action="{{route('delete-grade-period',$singleGradePeriod->id)}}" method="post">
                                                                @csrf
                                                                <span style="color: red" onclick="deleteGradePeriod('{{$singleGradePeriod->id}}')">
                                            <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></span>
                                                            </form>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            </div>
                            @if($consolidate==1)
                                <div class="row">
                                    <div class="col-6">
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                    <div class="col-sm-6">
                                        <b>Total Weight : <span id="totalWeight">{{$totalGradingPeriodWeight}}</span></b>
                                    </div>
                                    <div class="col-sm-6">
                                        <b>Total Percentage : <span id="totalPercentage">{{$totalPercentage}}</span> <span>%</span></b>
                                    </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- New Grade Period Modal -->
            <div class="modal fade" id="newGradePeriodModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route('save-new-grade-period',[$gsId])}}" method="post">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Grade Period</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="newGradePeriodDiv">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="">Name</label>
                                        <input type="text" class="form-control" name="gradingPeriodName" placeholder="name" value="{{old('gradingPeriodName')}}" required>
                                    </div>
                                    {{--<div class="form-group">
                                        <label for="">Start Date</label>
                                        <input type="date" class="form-control datepicker" name="startDate" value="{{old('startDate')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="">End Date</label>
                                        <input type="date" class="form-control datepicker" name="endDate" value="{{old('endDate')}}" required>
                                    </div>--}}
                                    @if($consolidate==1)
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Weight</label>
                                            <input type="text" class="form-control onlyNumeric" name="weight" placeholder="weight" value="{{old('weight')}}" required>
                                        </div>
                                    @else
                                        <input type="hidden" class="form-control onlyNumeric" name="weight" placeholder="weight" value="0" required>
                                    @endif
                                    {{--<input type="button" value="close" id="btnClose" class="btn btn-default">--}}
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">

                                <input type="submit" value="save" class="btn btn-primary">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


@endsection

@section('custom-script')
    <script>
        $('#gradePeriodStatus').fadeOut(8000);

        var weights =   [];
        @foreach($retrieveAllGradePeriods as $singleGradePeriod)
            weights['{{$singleGradePeriod->id}}']='{{$singleGradePeriod->weight}}';
        @endforeach

        function updateGradePeriodValues(xx,gpID,type) {
            if(type=="weight"){
                weights[gpID]    = $(xx).val();
                var totalWeights = 0;
                for (var weight in  weights) {
                    totalWeights = totalWeights + parseInt(weights[weight]);
                }

                var totalPercentage = 0;
                for (var weight1 in  weights) {
                    var percentage  = Math.round(((weights[weight1] / totalWeights) * 100), 2);
                    $('#percentage' + weight1).html(percentage);
                    totalPercentage = totalPercentage + percentage;
                }

                $('#totalPercentage').html(totalPercentage);

                $('#totalWeight').html(totalWeights);
            }

            var gpValue  =   $(xx).val();
            console.log(gpID);
            console.log(gpValue);
            var url     =   '{{route('update-grade-period-values')}}';
            $.post(url,{
                    gpValue   :   gpValue,
                    gpID      :   gpID,
                    type      :   type,
                    _token    :   "{{csrf_token()}}"},
                function (data){
                    if(data.status==="success"){
                        console.log("success");
                    }
                    else if(data.status==="error"){
                        console.log("error");
                    }
                });

        }

        function updateGradePeriodRemark(xx,gpID,type) {
            console.log(type);
            $.ajax({
                url         : '{{route('update-grade-period-remark')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    remarkId     : $(xx).val(),
                    gpId         : gpID,
                    type         : type,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    alert(response.message)
                },
                error: function () {
                    console.log('error in view edit')
                }
            });
        }

        function deleteGradePeriod(gpID) {
            console.log(gpID);
            var check=confirm('Do you want to delete the Grading Period ? ');
            if(check===true){
                // $('#singleGradePeriod'+gpID).remove();
                document.getElementById("deleteGradePeriod"+gpID).submit();
            }
        }

        $('.enableGP').change(function () {
            const isChecked = $(this).is(":checked");
            console.log(isChecked, $(this).data('gpid'));
            axios({
                method: 'patch',
                url: "{{route('update-gp')}}",
                data: {
                    'id': $(this).data('gpid'),
                    'value': isChecked,
                },
            })
                .then(function (response) {
                    if (response.data.status == "error") {
                        alert(response.data.message)
                    }

                })
                .catch(function (error) {

                });
        });

        $('.enableValidation').change(function () {
            const isChecked = $(this).is(":checked");
            console.log(isChecked, $(this).data('gpid'));
            axios({
                method: 'patch',
                url: "{{route('update-gp-validation')}}",
                data: {
                    'id': $(this).data('gpid'),
                    'value': isChecked,
                },
            })
                .then(function (response) {
                    if (response.data.status == "error") {
                        alert(response.data.message)
                    }

                })
                .catch(function (error) {

                });
        });

        $('.roundGP').blur(function () {
            console.log(isChecked, $(this).data('gpid'));
            axios({
                method: 'patch',
                url: "{{route('update-gp')}}",
                data: {
                    'id': $(this).data('gpid'),
                    'value': $(this).val(),
                },
            })
                .then(function (response) {
                    if (response.data.status == "error") {
                        alert(response.data.message)
                    }

                })
                .catch(function (error) {

                });
        })

        $(function () {
            $('.enableEdit').change(function(){
                if ($(this).is(':checked')) {
                    $('.enableEdit').prop('checked', true);
                    $('.clsEnable').prop('disabled',false);
                    $('.clsEnable').removeClass('field-disabled');
                }
                else{
                    $('.enableEdit').prop('checked', false);
                    $('.clsEnable').prop('disabled',true);
                    $('.clsEnable').addClass('field-disabled');
                }
            });

            $('.clsConsolidation').change(function () {
                let isChecked = $(this).is(':checked');
                var url1 = '{{route('update-grade-setting-consolidation')}}';
                $.ajax({
                    method: "PATCH",
                    url: url1,
                    dataType: "json",
                    data: {
                        isChecked: isChecked,
                        gs_id    :  '{{$gsId}}',
                        "_token" : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        console.log(response);
                        location.reload();
                    },
                    error: function () {
                        console.log("error")
                    }
                })

            });
        });

        function ajaxDeleteGradePeriodRemark(gpID,type) {
            console.log(gpID);
            let r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method    : "DELETE",
                    url       : "{{route('delete-grade-period-remark')}}",
                    dataType  : "json",
                    data: {
                        gpID   :  gpID,
                        type   :  type,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            alert(response.message);
                        }
                        else if (response.status==="error"){
                            alert(response.message);
                        }
                        else if (response.status==="errors"){
                            alert($.each(response.errors,function (k,v) {
                                v;
                            }));
                        }
                        else{}
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $('.convertToHundred').click(function () {
            let disValue =  "";
            if($(this).prop("checked") == true) {
                disValue    =   1;
            }
            else{
                disValue    =   0;
            }
            console.log(disValue);
            let gp_id = $(this).data('gp_id')
            $.ajax({
                method      :   'patch',
                url         :   '{{route('save-convert-to-hundred')}}',
                dataType    :   'json',
                data        :
                    {
                        gp_id   :   gp_id,
                        disValue     :   disValue,
                        "_token"    :   '{{csrf_token()}}'
                    },
                beforeSend:function () {
                    console.log('before Send');
                },
                success:function (response) {
                    if (response.status=='success'){
                        console.log('success');
                    }
                    else if(response.status=='fail'){
                        console.log('fail');
                        alert(response.message);
                    }
                },
                error:function () {
                    console.log('error')
                }
            });
        });

    </script>
@endsection
