@extends('layouts.UI.master')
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
            margin-top: 14%;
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

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container">
            <div class="page-header">
                <h4 class="page-title">Training & Placement Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Training & Placement Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Manage Training</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Training List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div style="margin-bottom: 10px">
                                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#addTrainingModal"> Add New Training</button>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped data-table display text-nowrap w-100">
                                                    <thead style="text-align: center">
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
                                                                <a class="tooltip--triangle" data-tooltip="view" id="viewTrainingId" data-toggle="modal" onclick="viewTraining({{$train->id}})" data-target="#trainingDetailsModal">
                                                                    <i class="fa fa-eye" style="color: #129abb"></i>
                                                                </a>&nbsp;
                                                                <a class="tooltip--triangle" data-tooltip="edit" id="editTrainingId" data-toggle="modal" onclick="editTraining({{$train->id}})" data-target="#editTraining">
                                                                    <i class="fa fa-pencil" style="color: #bd22bd"></i>
                                                                </a>&nbsp;
                                                                @if($train->apply_end_date > \Carbon\Carbon::today()->format('d-m-Y'))
                                                                <a class="tooltip--triangle" data-tooltip="invite students" id="invite" data-toggle="modal" onclick="inviteStd({{$train->id}})" data-target="#inviteModal">
                                                                    <i class="fa fa-envelope" style="color: #f99a0f"></i>
                                                                </a>&nbsp;
                                                                @endif
                                                                <a class="tooltip--triangle" data-tooltip="applicants" href="{{route('get-all-applicants',$train->id)}}">
                                                                    <i class="fa fa-user" style="color: #00cc08"></i>
                                                                </a>&nbsp;
                                                                <a class="tooltip--triangle" data-tooltip="delete" id="deletePub" data-toggle="modal" onclick="deleteAuthor({{$train->id}})" data-target="#deleteAuthor">
                                                                    <i class="fa fa-trash" style="color: red"></i>
                                                                </a>&nbsp;
                                                                <a class="tooltip--triangle" data-tooltip="build questionaire" href="{{route('build-training-questionaire',$train->id)}}">
                                                                    <i class="fa fa-clipboard" style="color: blueviolet"></i>
                                                                </a>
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
        </div>
    </div>


    <!--training details-->
    <div id="trainingDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Training Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('post-enroll-training') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="trainingId" id="tId" >

                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Training</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mtrainingDe"></span></div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Unique ID</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="muniqueId"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Starts From</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mstartsfrom"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Starts To</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="mstartsto"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Eligibility Criteria</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="meligible"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Applicable From</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mappfrom"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Applicable To</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="mappto"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Trainer</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mtrainer"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Room No</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="mroom"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Description</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mdescription"></span></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!--invite student for training-->
    <div id="inviteModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Invite students for training</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form method="post" action="#" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Training</label>
                                    <select name="training" id="trainTitle" class="form-control" ref="trainTitle">
                                        @foreach($training as $train)
                                            <option value="{{$train->id}}">{{$train->training}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Department</label>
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
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Class</label>
                                    <select class="form-control" name="cls" id="cls"></select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Section</label>
                                    <select class="form-control" name="section" id="section"></select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Invite</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- edit training modal -->
    <div id="editTraining" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Edit Training Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form method="post" action="{{route('post-edit-training')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Training Name</label>
                                    <input type="text" class="form-control" id="editTrainingName" name="trainingName">
                                    <input type="hidden" class="form-control" name="trainingId" id="trainingIdField">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Start Date</label>
                                    <input type="text"  data-toggle="datepicker" class="form-control" id="editStDate" name="startDate" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">End Date</label>
                                    <input type="text" data-toggle="datepicker" class="form-control" id="endDate" name="endDate" placeholder="Enter Training End Date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Allotted Room No</label>
                                    <select class="form-control" name="room" id="roomField" required>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label">Eligibility Criteria</label>
                                    <textarea class="form-control" id="eligibleField" name="eligibleCriteria" placeholder="Enter Eligibility Criteria"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Apply From Date</label>
                                    <input type="text" data-toggle="datepicker" class="form-control" id="applyFromField" name="applyFrom" placeholder="Students can apply from date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Apply To Date</label>
                                    <input type="text" data-toggle="datepicker" class="form-control" id="applyToField" name="applyTo" placeholder="Students can apply to date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label">Description</label>
                                    <textarea type="date" class="form-control" id="descriptionField" name="description" placeholder="Training description"></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" name="trainerCheck" value="0" id="trainerCheckNoEdit">
                                <input type="checkbox" name="trainerCheck" value="1" id="trainerCheckEdit">
                                <label> External Trainer</label>

                                <div class="form-group" id="trainerColumnEdit">
                                    <label class="form-control-label">Trainer</label>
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
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">External Trainer Name</label>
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
                                    <label> New External Trainer</label>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="restExtTrainerDetEdit">
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Trainer Name</label>
                                    <input type="text" class="form-control" id="trainerNameEdit" name="trainer_name">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Contact Number</label>
                                    <input type="text" class="form-control" id="extContactEdit" name="contact">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Email</label>
                                    <input type="text" class="form-control" id="extEmailEdit" name="email">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--add new training-->
    <div id="addTrainingModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add New Training</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form method="post" action="{{route('post-training')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Training Name</label>
                                    <input type="text" class="form-control" id="training" name="trainingName" placeholder="Enter Training Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" name="startDate" placeholder="Enter Training Start Date" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">End Date</label>
                                    <input type="date" class="form-control" id="endDate" name="endDate" placeholder="Enter Training End Date" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Allotted Room No</label>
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
                                    <label class="form-control-label">Eligibility Criteria</label>
                                    <textarea type="text" class="form-control" id="eligible" name="eligibleCriteria" placeholder="Enter Eligibility Criteria"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Apply From Date</label>
                                    <input type="date" class="form-control" id="applyFrom" name="applyFrom" placeholder="Students can apply from date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Apply To Date</label>
                                    <input type="date" class="form-control" id="applyTo" name="applyTo" placeholder="Students can apply to date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label">Description</label>
                                    <textarea type="date" class="form-control" id="description" name="description" placeholder="Training description"></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" name="trainerCheck" value="0" id="trainerCheckNo">
                                <input type="checkbox" name="trainerCheck" value="1" id="trainerCheck">
                                <label> External Trainer</label>

                                <div class="form-group" id="trainerColumn">
                                    <label class="form-control-label">Trainer</label>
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
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">External Trainer Name</label>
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
                                    <label> New External Trainer</label>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="restExtTrainerDet">
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Trainer Name</label>
                                    <input type="text" class="form-control" id="trainerName" name="trainer_name">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Contact Number</label>
                                    <input type="text" class="form-control" id="extContact" name="contact">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Email</label>
                                    <input type="text" class="form-control" id="extEmail" name="email">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
