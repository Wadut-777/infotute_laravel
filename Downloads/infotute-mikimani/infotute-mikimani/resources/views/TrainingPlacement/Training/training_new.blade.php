@extends('layouts_new.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <style>

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
            /*margin-top: 14%;*/
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
        }
        .tooltip-toggle::before {
            width: 150px;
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
                            <img src="{{asset("/new_UI/images/manage training.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Training & Placement Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Training & Placement Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Training</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <h5 class="box-header box bb-2 border-warning">Training List</h5>
                <div class="box-header without-border pt-0">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end" style="margin-right: 1%">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTrainingModal">
                            <i class="fs-6" data-feather="plus"></i>
                            <div class="d-inline pt-1">Add New Training</div>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th class="wd-15p">Sl No.</th>
                                <th class="wd-15p">Unique ID</th>
                                <th class="wd-15p">Training</th>
                                <th class="wd-15p">Status</th>
                                <th class="wd-20p">Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @php $sl=0; @endphp
                            @foreach($training as $train)
                                @php
                                    $trainer = App\Services\MyHelper::allUsers('teachers');
                                    $sl++;
                                @endphp

                                <tr id="training{{$train->id}}">
                                    <td>{{$sl}}</td>
                                    <td>{{$train->unique_id}}</td>
                                    <td id="tName{{$train->id}}">{{$train->training}}</td>
                                    <td>
                                        @if($train->status == 1)
                                            <i class="fa fa-circle" style="color: green" ></i>&nbsp;
                                            Active
                                        @else
                                            <i class="fa fa-circle" style="color: red"></i>&nbsp;
                                            Inactive
                                        @endif
                                    </td>
                                    <td>
                                        <a class="tooltip--triangle tooltip-toggle" data-tooltip="View" id="viewTrainingId" data-bs-toggle="modal" onclick="viewTraining({{$train->id}})" data-bs-target="#trainingDetailsModal">
                                            <i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i>
                                        </a>&nbsp;
                                        <a class="tooltip--triangle tooltip-toggle" data-tooltip="Edit" id="editTrainingId" data-bs-toggle="modal" onclick="editTraining({{$train->id}})" data-bs-target="#editTraining">
                                            <i class="ti ti-pencil" style="color: #bd22bd"></i>
                                        </a>&nbsp;
                                        @if($train->apply_end_date > \Carbon\Carbon::today()->format('d-m-Y'))
                                            <a class="tooltip--triangle tooltip-toggle" data-tooltip="Invite Students" id="invite" data-bs-toggle="modal" onclick="inviteStd({{$train->id}})" data-bs-target="#inviteModal">
                                                <i class="glyphicon glyphicon-envelope" style="color: #f99a0f"></i>
                                            </a>&nbsp;
                                        @endif
                                        <a class="tooltip--triangle tooltip-toggle" data-tooltip="applicants" href="{{route('get-all-applicants',$train->id)}}">
                                            <i class="glyphicon glyphicon-user" style="color: #00cc08"></i>
                                        </a>&nbsp;
                                        <a class="tooltip--triangle tooltip-toggle" data-tooltip="Delete" id="deletePub" data-bs-toggle="modal" onclick="deleteAuthor({{$train->id}})" data-bs-target="#deleteAuthor">
                                            <i class="glyphicon glyphicon-trash" style="color: red"></i>
                                        </a>&nbsp;
                                        <a class="tooltip--triangle tooltip-toggle" data-tooltip="Build Questionaire" href="{{route('build-training-questionaire',$train->id)}}">
                                            <i class="glyphicon glyphicon-file" style="color: blueviolet"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                    <div class="box-bodyy pt-0 b-0 mb-0">
                    </div>
                </div>

        </div>
    </div>


    <!--training details-->
    <div id="trainingDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Training Details</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('post-enroll-training') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="trainingId" id="tId" >

                    <div class="row rheaGap">
                        <div class="col-6">
                                <label class="text-success form-label">Training</label>
                                <span  class="form-control" id="mtrainingDe"></span>
                        </div>
                        <div class="col-6">
                            <label class="text-success form-label">Unique ID</label>
                            <span  class="form-control" id="muniqueId"></span>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <label class="text-success form-label">Starts From</label>
                            <span  class="form-control" id="mstartsfrom"></span>
                        </div>
                        <div class="col-6">
                            <label class="text-success form-label">Starts To</label>
                            <span  class="form-control" id="mstartsto"></span>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-12">
                        <label class="text-success form-label">Eligibility Criteria</label>
                        <span  class="form-control" id="meligible"></span>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <label class="text-success form-label">Applicable From</label>
                            <span  class="form-control" id="mappfrom"></span>
                        </div>
                        <div class="col-6">
                            <label class="text-success form-label">Applicable To</label>
                            <span  class="form-control" id="mappto"></span>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <label class="text-success form-label">Trainer</label>
                            <span  class="form-control" id="mtrainer"></span>
                        </div>
                        <div class="col-6">
                            <label class="text-success form-label">Room No</label>
                            <span  class="form-control" id="mroom"></span>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-12">
                        <label class="text-success form-label">Description</label>
                        <span  class="form-control" id="mdescription"></span>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--invite student for training-->
    <div id="inviteModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Invite students for training</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="#" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Training</label>
                                    <select name="training" id="trainTitle" class="form-control" ref="trainTitle">
                                        @foreach($training as $train)
                                            <option value="{{$train->id}}">{{$train->training}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Department</label>
                                    <select class="form-control" name="dept" id="dept">
                                        <option selected value="">--select a department--</option>
                                        @foreach($department as $dept)
                                            <option value="{{$dept->id}}">{{$dept->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Class</label>
                                    <select class="form-control" name="cls" id="cls"></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Section</label>
                                    <select class="form-control" name="section" id="section"></select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Invite</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- edit training modal -->
    <div id="editTraining" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Edit Training Details</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('post-edit-training')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Training Name</label>
                                    <input type="text" class="form-control" id="editTrainingName" name="trainingName">
                                    <input type="hidden" class="form-control" name="trainingId" id="trainingIdField">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Start Date</label>
                                    <input type="text"  data-toggle="datepicker" class="form-control" id="editStDate" name="startDate" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">End Date</label>
                                    <input type="text" data-toggle="datepicker" class="form-control" id="endDate" name="endDate" placeholder="Enter Training End Date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Allotted Room No</label>
                                    <select class="form-control" name="room" id="roomField" required>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Eligibility Criteria</label>
                                    <textarea class="form-control" id="eligibleField" name="eligibleCriteria" placeholder="Enter Eligibility Criteria"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Apply From Date</label>
                                    <input type="text" data-toggle="datepicker" class="form-control" id="applyFromField" name="applyFrom" placeholder="Students can apply from date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Apply To Date</label>
                                    <input type="text" data-toggle="datepicker" class="form-control" id="applyToField" name="applyTo" placeholder="Students can apply to date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea type="date" class="form-control" id="descriptionField" name="description" placeholder="Training description"></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" name="trainerCheck" value="0" id="trainerCheckNoEdit">
                                <input type="checkbox" name="trainerCheck" value="1" id="trainerCheckEdit">
                                <label class="text-success form-label" for="trainerCheckEdit"> External Trainer</label>

                                <div class="form-group" id="trainerColumnEdit">
                                    <label class="text-success form-label">Trainer</label>
                                    @php
                                        $trainer = App\Services\MyHelper::allUsers('teachers');
                                    @endphp
                                    <select class="form-control" name="trainer" id="trainerEdit" required>
                                        <option selected disabled>--select trainer--</option>
                                        @foreach($trainer as $key => $value)
                                            <option value="{{$value['id']}}">{{$value['first_name']}} {{$value['last_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group" id="extTrainerColumnEdit">
                                    <span id="rheaIdEdit">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">External Trainer Name</label>
                                    <select class="form-control" id="ExtTrainerNameEdit" name="extTrainerEdit">
                                        <option selected disabled>select external trainer</option>
                                        @foreach($extTrainer as $trainer)
                                            <option value="{{$trainer->id}}">{{$trainer->trainer_name}}</option>
                                        @endforeach
                                    </select>
                                    </span>
                                    <br>
                                    <input type="hidden" name="newExtTrainer" value="0" id="newExtTrainerNoEdit">
                                    <input type="checkbox" name="newExtTrainer" value="1" id="newExtTrainerEdit">
                                    <label for="newExtTrainerEdit" class="text-success form-label"> New External Trainer</label>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="restExtTrainerDetEdit">
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Trainer Name</label>
                                    <input type="text" class="form-control" id="trainerNameEdit" name="trainer_name">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Contact Number</label>
                                    <input type="text" class="form-control" id="extContactEdit" name="contact">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Email</label>
                                    <input type="text" class="form-control" id="extEmailEdit" name="email">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--add new training-->
    <div id="addTrainingModal" class="modal fade" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add New Training</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('post-training')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Training Name</label>
                                    <input type="text" class="form-control" id="training" name="trainingName" placeholder="Enter Training Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Start Date</label>
                                    <input type="text" class="form-control my_date_picker" id="startDate" name="startDate" placeholder="Enter Training Start Date" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">End Date</label>
                                    <input type="text" class="form-control my_date_picker" id="endDate" name="endDate" placeholder="Enter Training End Date" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Allotted Room No</label>
                                    <select class="form-control" name="room" id="room" required>
                                        <option value="" selected>--please select a room--</option>
                                        @foreach($room as $schoolRoom)
                                            <option value="{{$schoolRoom->id}}">{{$schoolRoom->room_number}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Eligibility Criteria</label>
                                    <textarea type="text" class="form-control" id="eligible" name="eligibleCriteria" placeholder="Enter Eligibility Criteria"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Apply From Date</label>
                                    <input type="text" class="form-control my_date_picker" id="applyFrom" name="applyFrom" placeholder="Students can apply from date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Apply To Date</label>
                                    <input type="text" class="form-control my_date_picker" id="applyTo" name="applyTo" placeholder="Students can apply to date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea type="date" class="form-control" id="description" name="description" placeholder="Training description"></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" name="trainerCheck" value="0" id="trainerCheckNo">
                                <input type="checkbox" name="trainerCheck" value="1" id="trainerCheck">
                                <label for="trainerCheck" class="text-success form-label"> External Trainer</label>

                                <div class="form-group" id="trainerColumn">
                                    <label class="text-success form-label">Trainer</label>
                                    @php
                                        $trainer = App\Services\MyHelper::allUsers('teachers');
                                    @endphp
                                    <select class="form-control" name="trainer" id="trainer" required>
                                        <option selected disabled>--select trainer--</option>
                                        @foreach($trainer as $key => $value)
                                            <option value="{{$value['id']}}">{{$value['first_name']}} {{$value['last_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group" id="extTrainerColumn">
                                    <span id="rheaId">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">External Trainer Name</label>
                                    <select class="form-control" id="ExtTrainerName" name="extTrainer">
                                        <option selected disabled>select external trainer</option>
                                        @foreach($extTrainer as $trainer)
                                            <option value="{{$trainer->id}}">{{$trainer->trainer_name}}</option>
                                        @endforeach
                                    </select>
                                    </span>
                                    <br>
                                    <input type="hidden" name="newExtTrainer" value="0" id="newExtTrainerNo">
                                    <input type="checkbox" name="newExtTrainer" value="1" id="newExtTrainer">
                                    <label for="newExtTrainer" class="text-success form-label"> New External Trainer</label>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="restExtTrainerDet">
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Trainer Name</label>
                                    <input type="text" class="form-control" id="trainerName" name="trainer_name">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Contact Number</label>
                                    <input type="text" class="form-control" id="extContact" name="contact">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Email</label>
                                    <input type="text" class="form-control" id="extEmail" name="email">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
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

        function viewTraining(aId)
        {
            let id = aId;
            axios({
                method: 'get',
                url: "{{route('get-training-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {


                    $("#tId").val(id);
                    $('#mtrainingDe').text(response.data.training.training);
                    $('#muniqueId').text(response.data.training.unique_id);
                    $('#mstartsfrom').text(response.data.training.start_date);
                    $('#mstartsto').text(response.data.training.end_date);
                    $('#meligible').text(response.data.training.eligibility_criteria);
                    $('#mappfrom').text(response.data.training.apply_start_date);
                    $('#mappto').text(response.data.training.apply_end_date);
                    $('#mtrainer').text(response.data.trainer);
                    $('#mroom').text(response.data.training.room_number);
                    $('#mdescription').text(response.data.training.description);
                    $('#trainingDetailsModal').modal('show');
                })
                .catch(function (error) {

                })
        }

        function editTraining(aId)
        {
            let id = aId;
            axios({
                method: 'get',
                url: "{{route('get-training-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    console.log(response.data.training.id);

                    $("#trainingIdField").val(id);
                    $('#editTrainingName').val(response.data.training.training);
                    $('#editStDate').val(response.data.training.start_date);
                    $('#endDate').val(response.data.training.end_date);

                    if(response.data.training.external_trainer === 1)
                    {
                        $('#extTrainerColumnEdit').show();
                        $('#restExtTrainerDetEdit').hide();
                        $('#trainerColumnEdit').hide();

                        $('#ExtTrainerNameEdit').empty();
                        $('#ExtTrainerNameEdit').append('<option disabled selected>--select trainer--</option>');
                        $.each(response.data.allExternalTrainer, function (index, speObj) {
                            if(response.data.training.trainer_id === speObj.id)
                            {
                                $('#ExtTrainerNameEdit').append('<option value="' + speObj.id + '" selected>' + speObj.trainer_name +'</option>');
                            }
                            else
                            {
                                $('#ExtTrainerNameEdit').append('<option value="' + speObj.id + '">' + speObj.trainer_name +'</option>');
                            }
                        });

                        console.log($('#trainerCheckEdit').val());
                        $('#trainerCheckEdit').prop('checked', true);
                        $('#trainerCheckEdit:checked').val('1');
                    }
                    if(response.data.training.external_trainer === 0)
                    {
                        $('#trainerColumnEdit').show();
                        $('#extTrainerColumnEdit').hide();
                        $('#restExtTrainerDetEdit').hide();

                        $('#trainerEdit').empty();
                        $('#trainerEdit').append('<option disabled selected>--select trainer--</option>');
                        $.each(response.data.allTrainer, function (index, speObj) {
                            if(response.data.training.trainer_id === speObj.id)
                            {
                                $('#trainerEdit').append('<option value="' + speObj.id + '" selected>' + speObj.first_name +' ' + speObj.last_name + '</option>');
                            }
                            else
                            {
                                $('#trainerEdit').append('<option value="' + speObj.id + '">' + speObj.first_name +' ' + speObj.last_name + '</option>');
                            }
                        });

                        $('#trainerCheckEdit').prop('checked', false);
                        $('#trainerCheckEdit:checked').val('0');
                    }


                    $('#roomField').empty();

                    $.each(response.data.room, function (index, speObj) {
                        if(response.data.training.room_no_id === speObj.id)
                        {
                            $('#roomField').append('<option value="' + speObj.id + '" selected>' + speObj.room_number +'</option>');
                        }
                        else
                        {
                            $('#roomField').append('<option value="' + speObj.id + '">' + speObj.room_number +'</option>');
                        }
                    });

                    $('#eligibleField').val(response.data.training.eligibility_criteria);
                    $('#applyFromField').val(response.data.training.apply_start_date);
                    $('#applyToField').val(response.data.training.apply_end_date);
                    $('#descriptionField').val(response.data.training.description);
                    $('#editTraining').modal('show');
                })
                .catch(function (error) {

                })
        }

        function inviteStd(aId)
        {
            $("#authId").val(aId);
            $('#trainTitle').val(aId);
            $('#inviteStd').modal('show');
        }


        function deleteAuthor(aId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Training! you will not be able to recover this training",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('delete-training')}}",
                        dataType : "json",
                        data: {
                            trainingId     :   aId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#training' + aId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Training Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="failed") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            })
        }


        $(document).ready(function () {

            $('#extTrainerColumn').hide();
            $('#restExtTrainerDet').hide();



            $('#trainerCheck').click(function () {
                if($('#trainerCheck:checked').val() == '1') {
                    console.log('on');
                    $('#extTrainerColumn').show();
                    $('#trainerColumn').hide();
                }else {
                    console.log('off');

                    $('#extTrainerColumn').hide();
                    $('#trainerColumn').show();
                    $('#restExtTrainerDet').hide();
                    $('#newExtTrainer:checked').val('0');
                }
            })

            $('#newExtTrainer').click(function () {
                if($('#newExtTrainer:checked').val() == '1') {
                    $('#restExtTrainerDet').show();
                    $('#rheaId').hide();
                }
                else
                {
                    $('#restExtTrainerDet').hide();
                    $('#rheaId').show();
                }
            })


            $('#trainerCheckEdit').click(function () {
                if($('#trainerCheckEdit:checked').val() == '1') {
                    console.log('on');
                    $('#extTrainerColumnEdit').show();
                    $('#trainerColumnEdit').hide();
                }else {
                    console.log('off');

                    $('#extTrainerColumnEdit').hide();
                    $('#trainerColumnEdit').show();
                    $('#restExtTrainerDetEdit').hide();
                    $('#newExtTrainerEdit:checked').val('0');
                }
            })

            $('#newExtTrainerEdit').click(function () {
                if($('#newExtTrainerEdit:checked').val() == '1') {
                    $('#restExtTrainerDetEdit').show();
                    $('#rheaIdEdit').hide();
                }
                else
                {
                    $('#restExtTrainerDetEdit').hide();
                    $('#rheaIdEdit').show();
                }
            })



            $(function() {
                $('[data-toggle="datepicker"]').datepicker({
                    autoHide: true,
                    zIndex: 2048,
                });
            });

            $('#dept').change(function () {
                /*console.log($('#department').val());*/
                let dept_id = $('#dept').val();
                axios({
                    method: 'get',
                    url: "{{route('get-class-ajax')}}",
                    params: {
                        dept_id: dept_id,
                    },
                })
                    .then(function (response) {

                        $('#cls').empty();

                        $('#cls').append('<option value="" hidden disabled selected>Select Class</option>');
                        $.each(response.data, function (index, speObj) {
                            $('#cls').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    })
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



            $('#cls').change(function () {
                /*console.log($('#department').val());*/
                let cls_id = $('#cls').val();
                axios({
                    method: 'get',
                    url: "{{route('get-section-ajax')}}",
                    params: {
                        cls_id: cls_id,
                    },
                })
                    .then(function (response) {

                        $('#section').empty();

                        $('#section').append('<option value="" hidden disabled selected>Select section</option>');
                        $.each(response.data, function (index, speObj) {
                            $('#section').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });
        });



    </script>
@endsection
