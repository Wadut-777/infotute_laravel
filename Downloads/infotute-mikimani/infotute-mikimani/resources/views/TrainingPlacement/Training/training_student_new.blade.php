@extends('layouts_new.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <style>

            /*.modal:nth-of-type(even) {*/
            /*    z-index: 1052 !important;*/
            /*}*/
            /*.modal-backdrop.show:nth-of-type(even) {*/
            /*    z-index: 1051 !important;*/
            /*}*/

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
           /* margin-top: 14%;  */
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
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/trainning.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Training</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Applicant List</h5>
                        <div class="card-bodyy pt-0 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="box-header without-border mt-0">
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end" style="margin-right: 2%">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myEnrolledTrainingModal">
                                                    <i class="fs-6" data-feather="plus"></i>
                                                    <div class="d-inline pt-1"> My Enrolled Training(s)</div>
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
                                                        <tr>
                                                            @php
                                                                $trainer = App\Services\MyHelper::allUsers('teachers');
                                                            @endphp
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td id="aDetails{{$train->id}}">{{$train->unique_id}}</td>
                                                            <td id="tName{{$train->id}}">{{$train->training}}</td>
                                                            <td>

                                                                @php
                                                                    $ss = 'not enrolled';
                                                                @endphp
                                                                @if(!count($enrollStatus))
                                                                    not applied/enrolled
                                                                @endif
                                                                @foreach($enrollStatus as $status)
                                                                    @if($status->training_id == $train->id)
                                                                        {{$status->enroll_status}}
                                                                        @php
                                                                            $ss = $status->enroll_status;
                                                                        @endphp
                                                                    @else
                                                                        not applied/enrolled
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                {{--<button  class="btn btn-info" id="editPub" data-toggle="modal" onclick="author({{$train->id}})" data-target="#editAuthor">--}}
                                                                {{--<i class="fas fa-pencil-alt"></i>--}}
                                                                <span  class="badge badge-pill badge-primary" id="invite" data-bs-toggle="modal" onclick="viewTraining({{$train->id}})" data-bs-target="#trainingDetailsModal">Details</span>
                                                                @if($ss == "accepted")
                                                                    <a href="{{route('get-feedback',$train->id)}}"><button  class="btn btn-primary" id="feedback">Feedback</button></a>
                                                                @endif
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

    {{--training details--}}
    <div id="trainingDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Training Details</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Apply</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- my enrolled training -->
    <div id="myEnrolledTrainingModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">My Training</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="table-responsive" style="padding: 25px">
                    <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                        <thead style="text-align: center">
                        <tr>
                            <th class="wd-15p">Sl No.</th>
                            <th class="wd-15p">Unique ID</th>
                            <th class="wd-15p">Training</th>
{{--                            <th class="wd-15p">Status</th>--}}
                            <th class="wd-20p">Action</th>
                        </tr>
                        </thead>
                        <tbody style="text-align: center">
                        @php $sl=0; @endphp
                        @foreach($training as $train)

                            @foreach($enrollStatus as $status)

                                @if($train->id == $status->training_id)

                                    <tr>
                                        @php
                                            $trainer = App\Services\MyHelper::allUsers('teachers');
                                        @endphp
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{$train->unique_id}}</td>
                                        <td>{{$train->training}}</td>
{{--                                        <td id="aDetails{{$train->id}}">{{$train->end_date}}</td>--}}
{{--                                        <td id="aDetails{{$train->id}}">{{$train->apply_start_date}}</td>--}}
{{--                                        <td id="aDetails{{$train->id}}">{{$train->apply_end_date}}</td>--}}
                                        <td>
                                            {{--<button  class="btn btn-info" id="editPub" data-toggle="modal" onclick="author({{$train->id}})" data-target="#editAuthor">--}}
                                            {{--<i class="fas fa-pencil-alt"></i>--}}
{{--                                            <button class="btn btn-info" data-toggle="modal" href="#trainingDetailsModal" onclick="viewTraining({{$train->id}})">Launch modal</button>--}}
                                            <button  class="btn btn-info" id="invite" data-toggle="modal" onclick="viewTraining({{$train->id}})" data-target="#trainingDetailsModal">Details</button>
                                            <a href="{{route('get-feedback',$train->id)}}"><button  class="btn btn-primary" id="feedback">Feedback</button></a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!--my enrolled trainings-->
    <div class="modal fade" id="addAuthor" role="dialog" style="margin-top: 50px">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">My Training</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                        <thead style="background-color: #F1F1F1">
                        <tr>
                            <th> Sl No. </th>
                            <th> Training </th>
                            <th> Start Date </th>
                            <th> End Date </th>
                            <th> Applicable From </th>
                            <th> Applicable To </th>
                            <th> Action </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($training as $train)

                            @foreach($enrollStatus as $status)

                                @if($train->id == $status->training_id)

                                    <tr>
                                        @php
                                            $trainer = App\Services\MyHelper::allUsers('teachers');
                                        @endphp
                                        <td>{{ $loop->iteration }}</td>
                                        <td id="tName{{$train->id}}">{{$train->training}}</td>
                                        <td id="sdate{{$train->id}}">{{$train->start_date}}</td>
                                        <td id="aDetails{{$train->id}}">{{$train->end_date}}</td>
                                        <td id="aDetails{{$train->id}}">{{$train->apply_start_date}}</td>
                                        <td id="aDetails{{$train->id}}">{{$train->apply_end_date}}</td>
                                        <td>
                                            {{--<button  class="btn btn-info" id="editPub" data-toggle="modal" onclick="author({{$train->id}})" data-target="#editAuthor">--}}
                                            {{--<i class="fas fa-pencil-alt"></i>--}}
                                            <button  class="btn btn-info" id="invite" data-toggle="modal" onclick="inviteStd({{$train->id}})" data-target="#inviteModal">Details</button>
                                            <a href="{{route('get-feedback',$train->id)}}"><button  class="btn btn-primary" id="feedback">Feedback</button></a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                    {{$training->links()}}
                </div>

            </div>
        </div>
    </div>

@endsection

@section('custom-script')

    <script>

        function author(aId)
        {
            $("#authId").val(aId);
            $("#name").val($("#tName"+aId).text());
            $("#stDate").val($("#sdate"+aId).text());
            $("#trainer").val($("#train"+aId).text());
            $("#status").val($("#aStatus"+aId).text());
            $('#editAuthor').modal('show');
        }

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

        function deleteAuthor(aId)
        {
            $("#delTrainingId").val(aId);
            $('#deleteTraining').modal('show');
        }


        $(document).ready(function () {



            $(document).ready(function () {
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

        });



    </script>
@endsection
