@extends('layouts_new.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <link rel="stylesheet" href="{{URL::asset('static1/css/bootstrap-tagsinput.css')}}">

    <style>

        .tag {
            font-size: 12px;
            padding: 1px 7px;
        }
        .bootstrap-tagsinput .tag {
            margin-right: 2px;
            color: white;
            margin-top: 6px;
        }

        .bootstrap-tagsinput {
            background-color: #fff;
            border: 1px solid #e3ebf3;
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0);
            display: block;
            padding: 4px 6px;
            color: #555;
            vertical-align: middle;
            border-radius: 4px;
            max-width: 100%;
            line-height: 28px;
            cursor: text;
        }

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        /*.modal{
            margin-top: 14%;
            !*padding: 20px;*!
            !*width: 90%;*!
        }*/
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
                            <img src="{{asset("/new_UI/images/placement.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Manage Placement</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Job Post List</h5>
                        <div class="m-t-10">
                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    <div class="box-body pt-0">
                                        <div align="right" class="box-header without-border mt-0">
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addJobPost">
                                                <i class="fs-6" data-feather="plus"></i>
                                                <div class="d-inline pt-1">Add Job Post</div>
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th class="wd-15p">Sl No.</th>
                                                    <th class="wd-15p">Unique ID</th>
                                                    <th class="wd-15p">Title</th>
                                                    <th class="wd-15p">Qualification</th>
                                                    <th class="wd-15p">Status</th>
                                                    <th class="wd-15p">Action</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl=0; @endphp
                                                @foreach($jobPost as $job)
                                                    <tr id="job{{$job->id}}">

                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{$job->unique_id}}</td>
                                                        <td id="jName{{$job->id}}">{{$job->job_title}}</td>
                                                        <td id="jQualification{{$job->id}}">{{$job->qualification}}</td>
                                                        <td>
                                                            @if($job->status == 1)
                                                                <i class="fa fa-circle" style="color: green" ></i>&nbsp;
                                                                Active
                                                            @else
                                                                <i class="fa fa-circle" style="color: red" ></i>&nbsp;
                                                                Inactive
                                                            @endif
                                                        </td>
                                                        <td>

                                                            <a class="tooltip-toggle" data-tooltip="view" data-bs-toggle="modal" onclick="viewJobDetail({{$job->id}})" data-bs-target="#jobDetailsModal">
                                                                <i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="edit" data-bs-toggle="modal" onclick="editJobPost({{$job->id}})" data-bs-target="#editJobPostModal">
                                                                <i class="ti-pencil" style="color: #bd22bd"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="applicants" href="{{route('get-all-job-applicants',$job->id)}}">
                                                                <i class="glyphicon glyphicon-user" style="color: #00cc08"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="applicable for" data-bs-toggle="modal" onclick="applicableFor({{$job->id}})" data-bs-target="#applicaleForModal">
                                                                <i class="fa fa-user-plus" style="color: #3434ff"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="delete" id="deleteJob" data-bs-toggle="modal" onclick="deleteJob({{$job->id}})">
                                                                <i class="glyphicon glyphicon-trash" style="color: red"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="schedule interview" id="scheduleJobInterview" data-bs-toggle="modal" onclick="jobSchedule({{$job->id}})" data-bs-target="#scheduleInterview">
                                                                <i class="fa fa-users" style="color: #ff9800"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="interview details" id="scheduleJobInterview" data-bs-toggle="modal" onclick="jobScheduleDetail({{$job->id}})" data-bs-target="#interviewDetail">
                                                                <i class="ti-comment" style="color: #ff685c"></i>
                                                            </a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="build feedback" href="{{route('get-job-feedback',$job->id)}}">
                                                                <i class="ti-clipboard" style="color: blueviolet"></i>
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


    <!--job post details-->
    <div id="jobDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Job Details</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('post-enroll-training') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="trainingId" id="tId" >

                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Job Title</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mjobDe"></span></div>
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
                        <div class="col-2 head" align="left">Qualification</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mqualification"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Salary Range</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="msalary"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Key Skills</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="mkeyskills"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Description</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mdescription"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Location</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mlocation"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Applicable For</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mapplicablefor"></span></div>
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

    <!--add job post-->
    <div id="addJobPost" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add Job Post</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('post-save-job-post')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Job Title</label>
                                    <input type="text" class="form-control" id="jobTitle" name="jobTitle" placeholder="Enter Job Title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Salary Range</label>
                                    <input type="text" class="form-control" id="salary" name="salary" placeholder="Enter salary range">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Qualification</label>
                                    <textarea class="form-control" id="jobQualification" name="jobQualification" placeholder="Enter Qualifications" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Location</label>
                                    <textarea class="form-control" id="jobLocation" name="jobLocation" placeholder="Enter Job Location"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Key Skills</label>
                                    <input type="text" data-role="tagsinput" class="form-control" id="skills" name="skills">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Description</label>
                                    <textarea class="form-control" id="jobDescription" name="jobDescription" placeholder="Enter Job Description" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- edit job modal -->
    <div id="editJobPostModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Edit Job Details</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('post-edit-job-post')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <input type="hidden" name="id" id="jobId">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Job Title</label>
                                    <input type="text" class="form-control" id="jobTitleEdit" name="jobTitle" placeholder="Enter Job Title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Salary Range</label>
                                    <input type="text" class="form-control" id="salaryEdit" name="salary" placeholder="Enter salary range">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Qualification</label>
                                    <textarea class="form-control" id="jobQualificationEdit" name="jobQualification" placeholder="Enter Qualifications" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Location</label>
                                    <textarea class="form-control" id="jobLocationEdit" name="jobLocation" placeholder="Enter Job Location"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Key Skills</label>
                                    <input type="text" data-role="tagsinput" class="form-control" id="skillsEdit" name="skills">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Description</label>
                                    <textarea class="form-control" id="jobDescriptionEdit" name="jobDescription" placeholder="Enter Job Description" required></textarea>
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

    <!--applicable for-->
    <div id="applicaleForModal" class="modal fade">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Job Post Applicable For</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('post-save-job-post-applicable')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <input type="hidden" name="jobId" id="job_Id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Applicable for</label>
                                    <select name="eligibleType" id="eligibleType" class="form-control" ref="eligibleType">
                                        <option value="" selected>--select type--</option>
                                        <option value="dept">Department</option>
                                        <option value="class">Class</option>
                                        <option value="section">Section</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="eli">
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
                            <div class="col-md-6" id="clsrow">
                                <div class="form-group">
                                    <label class="form-control-label">Class</label>
                                    <select class="form-control" name="cls" id="cls">
                                        @foreach($standard as $std)
                                            <option value="{{$std->id}}">{{$std->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="sectionrow">
                                <div class="form-group">
                                    <label class="form-control-label">Section</label>
                                    <select class="form-control" name="section" id="section"></select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- schedule interview-->
    <div id="scheduleInterview" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Schedule Interview</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('interview-scheduler-post')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <p style="color: red">All fields marked with * are mandatory</p>

                        <div class="row">
                            <div class="col-12" style="padding-bottom: 15px">
                                <p><span style="font-weight: bold">Job Title :</span> <span id="jTitles"></span>&nbsp;</p>
                            </div>
                        </div>

                        <input type="hidden" name="jobId" id="jobmodalId">
                        <div id="objective">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Title</label>
                                        <input type="text" name="inttitle[]" id="intitle" class="form-control">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Date</label>
{{--                                        <input class="form-control fc-datepicker" placeholder="MM/DD/YYYY" type="text">--}}
                                        <input type="text" class="form-control" data-bs-toggle="datepicker" name="intDate[]" id="intDate">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Time</label>
                                        <input class="form-control" name="intTime[]" placeholder="Set time" type="text">
{{--                                        <input type="text" name="intTime[]" id="intTime" class="form-control ui-timepicker-input">--}}
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Location</label>
                                        <input type="text" class="form-control" name="intLocation[]" id="intLocation">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <input type="text" name="des[]" id="des" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>
                    </div>

                    <div class="buttons" style="padding-left: 20px">
                        <button type="button" name="add" id="add" class="btn btn-success">Add More</button>
                        <span id="rem"><button type="button" name="remove" id="remove" class="btn btn-danger remove">Remove</button></span>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--interview schedule details-->
    <div id="interviewDetail" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Interview Schedule Details</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <div id="job" style="text-align: center"></div>

                <div id="detail" style="padding-left: 27px;padding-right: 27px;"></div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Okay</button>
{{--                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>--}}
                </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('custom-script')

    <script src="{{URL::asset('static1/js/bootstrap-tagsinput.js')}}"></script>


    <script>


        function viewJobDetail(jId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('get-job-detail-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#mjobDe').text();
                    $('#muniqueId').text();
                    $('#mqualification').text();
                    $('#msalary').text();
                    $('#mkeyskills').text();
                    $('#mdescription').text();
                    $('#mlocation').text();
                    $('#mapplicablefor').empty();

                    $("#tId").val(id);
                    $('#mjobDe').text(response.data.jobPost.job_title);
                    $('#muniqueId').text(response.data.jobPost.unique_id);
                    $('#mqualification').text(response.data.jobPost.qualification);
                    $('#msalary').text(response.data.jobPost.salary_range);
                    $('#mkeyskills').text(response.data.jobPost.key_skills);
                    $('#mdescription').text(response.data.jobPost.description);
                    $('#mlocation').text(response.data.jobPost.location);
                    $('#mapplicablefor').empty();
                    $.each(response.data.details, function (index, speObj) {
                        if(speObj.eligible_type === "dept")
                        {
                            $('#mapplicablefor').append('Department : ' + speObj.department+ "<br>");
                        }
                        if(speObj.eligible_type === "class")
                        {
                            $('#mapplicablefor').append('Department : ' + speObj.department + '&emsp;Class : ' + speObj.class + "<br>");
                        }
                        if(speObj.eligible_type === "section")
                        {
                            $('#mapplicablefor').append('Department : ' + speObj.department + 'Class : ' + speObj.class + 'Section : ' + speObj.section + "<br>");
                        }

                    });
                    // $('#mapplicablefor').text(response.data.trainer);
                    $('#jobDetailsModal').modal('show');

                })
                .catch(function (error) {

                })
        }

        function editJobPost(jId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('get-job-detail-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $("#jobId").val(id);
                    $('#jobTitleEdit').val(response.data.jobPost.job_title);
                    $('#jobQualificationEdit').val(response.data.jobPost.qualification);
                    $('#salaryEdit').val(response.data.jobPost.salary_range);
                    $('#jobDescriptionEdit').val(response.data.jobPost.description);
                    $('#jobLocationEdit').val(response.data.jobPost.location);
                    $('#skillsEdit').tagsinput('add', response.data.jobPost.key_skills);
                    $('#editJobPostModal').modal('show');
                })
                .catch(function (error) {

                })
        }

        function applicableFor(jId)
        {
            $("#job_Id").val(jId);
            $('#applicaleForModal').modal('show');
        }


        $('#rem').hide();

        var i = 1;

        $("#add").click(function(){

            ++i;

            $("#objective").append(
                '<span class="iid">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Title</label>' +
                '<input type="text" name="inttitle[]" id="intitle" class="form-control">' +
                '</div>' +
                '</div>' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Date</label>' +
                '<input type="text" class="form-control input_date" name="intDate[]" id="intDate">' +
                '</div>' +
                '</div>' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Time</label>' +
                '<input class="form-control" name="intTime[]" id="tpBasic" placeholder="Set time" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Location</label>' +
                '<input type="text" class="form-control" name="intLocation[]" id="intLocation">' +
                '</div>' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-12">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Description</label>' +
                '<input type="text" name="des[]" id="des" class="form-control">' +
                '</div>' +
                '</div>' +
                '</div>' +
                '<hr>' +
                '</span>'
            );
            $('#rem').show();
        });


        $(document).on('click','.remove', function(){
            if ( i > 1 ) {
                // $(this).parent('.remove').remove();
                $('#objective span:last').remove();
                $('#label' + i).remove();
                i--;
            }
            else
            {
                false;
            }
        });


        function jobScheduleDetail(jId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('interview-detail-get')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#job').empty();
                    $('#detail').empty();

                    $('#job').append(
                        '<div class="row" style="padding: 10px">' +
                        '<div class="col-12">' +
                        '<div class="form-group">' +
                        '<p><span style="font-weight: bold">Job Title :</span>&nbsp;'+ response.data.jobTitle +'</p>' +
                        '</div>' +
                        '</div>' +
                        '</div>'
                    );


                    $.each(response.data.interview, function (index, speObj) {
                        $('#detail').append(
                            '<div style="padding-bottom: 10px">' +
                            '<div style="border: 1px solid #9c9797;padding-bottom: 10px">' +
                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-md-5 head" align="left">Interview Title</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-5" align="left">'+ speObj.title+'</div>' +
                            '</div>'+
                            // '<span style="font-weight: bold">Interview Title :</span> ' + speObj.title+
                            '</div>' +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-3 head" align="left">Date</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-8" align="left">'+ speObj.date +'</div>' +
                            '</div>'+
                            '</div>'+
                            // '<span style="font-weight: bold">Date :</span>' + speObj.date +
                            '</div>' +
                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-5 head" align="left">Time</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-5" align="left">'+ speObj.time +'</div>' +
                            '</div>'+
                            '</div>'+
                            // '<span style="font-weight: bold">Time :</span>' + speObj.time +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-3 head" align="left">Venue</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-8" align="left">'+ speObj.venue +'</div>' +
                            '</div>'+
                            '</div>'+
                            // '<span style="font-weight: bold">Venue :</span>' + speObj.venue +
                            '</div>' +
                            '<div class="row" style="padding:10px">' +
                            '<div class="col-12">' +
                            '<div class="row">' +
                            '<div class="col-3 head" align="left">Description</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-8" align="left">'+ speObj.description +'</div>' +
                            '</div>'+
                            // '<span style="font-weight: bold">Description :</span>' + speObj.description+
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>'
                        );
                    });


                    $('#inviteStd').modal('show');
                })
                .catch(function (error) {

                })
        }

        function jobSchedule(jId)
        {
            // $("#objective").html("");
            console.log($("#jName"+jId).text());
            $("#jobmodalId").val(jId);
            $("#jTitles").text($("#jName"+jId).text());
            $('#scheduleInterview').modal('show');
        }


        $('#eligibleType').change(function(){

            if($('#eligibleType').val() === "dept")
            {
                $('#eli').show();
                $('#clsrow').hide();
                $('#sectionrow').hide();
            }
            if($('#eligibleType').val() === "class")
            {
                $('#eli').hide();
                $('#clsrow').show();
                $('#sectionrow').hide();
            }
            if($('#eligibleType').val() === "section")
            {
                $('#eli').hide();
                $('#clsrow').show();
                $('#sectionrow').show();
            }
        });



        $(document).ready(function () {

            $(document).on("focus", ".input_date", function(){
                $(this).datepicker({
                    autoHide: true,
                    zIndex: 2048,
                });
            });

            $(function() {
                $('[data-bs-toggle="datepicker"]').datepicker({
                    autoHide: true,
                    zIndex: 2048,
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

            $('#eli').hide();
            $('#clsrow').hide();
            $('#sectionrow').hide();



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


        function deleteJob(jId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Job Post! you will not be able to recover this job post",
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
                        url      : "{{route('delete-job-post')}}",
                        dataType : "json",
                        data: {
                            jobId     :   jId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#job' + jId).remove();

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

    </script>
@endsection
