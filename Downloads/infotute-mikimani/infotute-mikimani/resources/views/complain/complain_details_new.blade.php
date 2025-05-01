@extends('layouts_new.master')
@section('custom-head')
    <title>Complain Management</title>
@endsection
@section('custom-css')
    <style>
        .abiGap
        {
            padding-bottom: 10px;
        }
        .head
        {
            font-weight: bold;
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
        /*.popup{*/
        /*    !*width: 900px;*!*/
        /*    margin: auto;*/
        /*    text-align: center*/
        /*}*/
        /*.popup img{*/
        /*    width: 200px;*/
        /*    height: 200px;*/
        /*    cursor: pointer*/
        /*}*/
        /*.show{*/
        /*    z-index: 999;*/
        /*    display: none;*/
        /*}*/
        /*.show .overlay{*/
        /*    width: 100%;*/
        /*    height: 100%;*/
        /*    background: rgba(0,0,0,.66);*/
        /*    position: absolute;*/
        /*    top: 0;*/
        /*    left: 0;*/
        /*}*/
        /*.show .img-show{*/
        /*    width: 600px;*/
        /*    height: 500px;*/
        /*    background: #FFF;*/
        /*    position: absolute;*/
        /*    top: 50%;*/
        /*    left: 50%;*/
        /*    transform: translate(-50%,-50%);*/
        /*    overflow: hidden*/
        /*}*/
        /*.img-show span{*/
        /*    position: absolute;*/
        /*    top: 10px;*/
        /*    right: 10px;*/
        /*    z-index: 99;*/
        /*    cursor: pointer;*/
        /*}*/
        /*.img-show img{*/
        /*    width: 100%;*/
        /*    height: 100%;*/
        /*    position: absolute;*/
        /*    top: 0;*/
        /*    left: 0;*/
        /*}*/
        a:link {
            color: green;
            background-color: transparent;
            text-decoration: none;
        }
        a:visited {
            color: #ed54ff;
            background-color: transparent;
            text-decoration: none;
        }
        a:hover {
            color: red;
            background-color: transparent;
            text-decoration: underline;
        }
        a:active {
            color: yellow;
            background-color: transparent;
            text-decoration: underline;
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
                            <img src="{{asset("/new_UI/images/Complain Management.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Complain Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Complain Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('all-complain')}}">All Complains</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Complain Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Complain Details</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">

                                            @php
                                                $user = \App\Services\MyHelper::getUserDetail($complain->user_type,$complain->user_type_id);
                                                $assign = \App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id);
                                            @endphp

                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Complain Category</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-5" align="left">{{$complain->complain_category}}</div>
                                                @if($complain->complain_status == 1)
                                                    <div class="col-3" align="right">
                                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#largeModal">Reopen Complain</button>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Unique ID</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">{{$complain->unique_id}}
                                                    @if($complain->complain_reference_id != null)
                                                        <span class="tag tag-red">Reopened</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Title</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">{{$complain->title}}</div>
                                            </div>
                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Complaint by</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">
                                                    <span>
                                                        @if($complain->complain_by_type<>"super_admin")
                                                            @php $myDetail = \App\Services\MyHelper::getUserDetail($complain->complain_by_type,$complain->complain_by_type_id) @endphp
                                                            {{$myDetail}}
                                                        @endif
                                                    </span>( {{$complain->complain_by_type}} )</div>
                                            </div>
                                           {{-- <div class="row abiGap">
                                                <div class="col-3 head">Complaint against</div>
                                                <div class="col-1">:</div>
                                                <div class="col-6">{{$user}} ( {{$complain->user_type}} )</div>
                                            </div>--}}

                                            <div class="row abiGap">
                                                <div class="col-3 head">Assigned to</div>
                                                <div class="col-1">:</div>
                                                <div class="col-6">
                                                    @if($complain->assign_user_type_id == null)
                                                        _____
                                                    @else
                                                        {{\App\Services\MyHelper::getUserDetail($complain->assign_user_type,$complain->assign_user_type_id)}} [{{$complain->assign_user_type}}]
                                                        {{--{{$user}} ( {{$complain->user_type}} )--}}
                                                    @endif
                                                </div>
                                                @if($com == "man")
                                                <div class="col-2" align="right">
                                                    <button type="button" class="btn btn-primary btn-sm" id="assign" data-bs-toggle="modal" data-bs-target="#assignModal">
                                                        <i class="fa fa-share" aria-hidden="true"></i>
                                                        <div class="d-inline pt-1">Assign</div>
                                                    </button>
                                                </div>
                                                @endif
                                            </div>

                                            @if($complain->complain_reference_id != null)
                                                <div class="row abiGap">
                                                    <div class="col-3 head" align="left">Complaint in reference to</div>
                                                    <div class="col-1" align="left">:</div>
                                                    <div class="col-5" align="left">{{$complainReference}}</div>
                                                    <div class="col-3" align="right">
                                                        <a href="{{route('complain-details',$complain->complain_reference_id)}}"><button class="btn btn-primary">View Complain</button></a>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="row abiGap">
                                                <div class="col-3 head">Visibility </div>
                                                <div class="col-1">:</div>
                                                <div class="col-6">
                                                    <span id="viss">
                                                         @if($complain->visible == 0)
                                                            Visibility Restricted
                                                        @else
                                                            Visible to all Concerned
                                                        @endif
                                                    </span>
                                                </div>
                                                @if($com == "man")
                                                <div class="col-2" align="right">
                                                    <button type="button" class="btn btn-primary btn-sm" data-status="{{$complain->visible}}" id="visible{{$complain->id}}" onclick="complainVisible({{$complain->id}})">
                                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                                        <div class="d-inline pt-1">Change Visibility</div>
                                                    </button>
                                                </div>
                                                @endif
                                            </div>

                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Status</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">
                                                    @if($complain->complain_status == 0)
                                                        Pending
                                                    @elseif($complain->complain_status == 1)
                                                        Closed
                                                    @endif
                                                </div>
                                                @if($com == "assign")
                                                <div class="col-2" align="right">
                                                    <button type="button" class="btn btn-primary btn-sm" id="status" data-bs-toggle="modal" data-bs-target="#complainStatus">
                                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                                        <div class="d-inline pt-1">Update Status</div>
                                                    </button>
                                                </div>
                                                @endif
                                            </div>

                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Description</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">{{$complain->description}}</div>
                                            </div>

                                            @if($complain->attachment != null)
                                                <div class="row abiGap">
                                                    <div class="col-3 head" align="left">Attachment</div>
                                                    <div class="col-1" align="left">:</div>
                                                    <div class="col-8" align="left">
                                                        @if($complain->attachment<>"default")
                                                            <a href="{{asset('/storage/complains/attachments/'.$complain->attachment)}}" target="_blank">attachment</a>
                                                        @else
                                                            <span>N/A</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Actions</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">
                                                    @if($complain->assesment == null)
                                                        ____
                                                    @else
                                                        {{$complain->assesment}}
                                                    @endif
                                                </div>
                                                @if($com == "assign")
                                                <div class="col-2" align="right">
                                                    @if($complain->complain_status != 1)
                                                        <button class="btn btn-primary btn-sm" type="button" id="asses" data-bs-toggle="modal" data-bs-target="#assessment">
                                                            <i class="fa fa-tasks"></i> Actions
                                                        </button>
                                                    @endif
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row abiGap">
                                                <div class="col-3 head" align="left">Feedback</div>
                                                <div class="col-1" align="left">:</div>
                                                <div class="col-6" align="left">
                                                    @if($complain->feedback == null)
                                                        ____
                                                    @else
                                                        {{$complain->feedback}}
                                                    @endif
                                                </div>
                                                <div class="col-2" align="right">
                                                    @if($complain->complain_status == 1)
                                                        <button class="btn btn-primary" type="button" id="feedback" data-bs-toggle="modal" data-bs-target="#feedbackModal">
                                                            <i class="fa fa-comment-o"></i> Give feedback
                                                        </button>
                                                    @endif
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
    </div>


    <!-- assessment -->
    <div id="assessment" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Actions </h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('complain-assessment',"com")}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <input type="hidden" id="cid" name="cid" value="{{$complain->id}}">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Actions</label>
                                    <textarea name="assessment" class="form-control" style="height: 116px" id="assessment"> {{$complain->assesment}}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Assign</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- change complain status -->
    <div id="complainStatus" class="modal fade">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Complain Status</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('update-complain-status')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <input type="hidden" id="cid" name="cid" value="{{$complain->id}}">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Complain Status</label>
                                    <select class="form-control" name="status" id="status" required>
                                        <option selected disabled hidden>--Select User Type--</option>
                                        @if($complain->complain_status == 0)
                                            <option value="0" selected>Pending</option>
                                            <option value="1">Closed</option>
                                        @elseif($complain->complain_status == 1)
                                            <option value="0" >Pending</option>
                                            <option value="1" selected>Closed</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- feedback Modal -->
    <div id="feedbackModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Feedback</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('update-complain-feedback')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <input type="hidden" id="cid" name="cid" value="{{$complain->id}}">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">Feedback</label>
                                    <textarea name="feedback" class="form-control" style="height: 120px" id="feedback">{{$complain->feedback}}</textarea>

                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- assign complain -->
    <div id="assignModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Assign Complain</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('complain-assign',"com")}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <input type="hidden" id="cid" name="cid" value="{{$complain->id}}">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">User Type</label>
                                    <select class="form-control" name="user_type" id="userTypeAssign" required>
                                        <option selected disabled hidden>--Select User Type--</option>
                                        <option value="staffs">Staffs</option>
                                        <option value="teachers">Teachers</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label">User</label>
                                    <div class="form-group">
                                        <select class="form-control" name="user" id="againstUserAssign" required>
                                            <option value="" selected disabled hidden>Select a User</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Assign</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- complain against a complain -->
    <div id="largeModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add Complain</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form method="post" action="{{route('complain-again')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <input type="hidden" id="cid" name="cid" value="{{$complain->id}}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">User Type</label>
                                    <select class="form-control" name="complainUser" id="complainUser" required>
                                        <option selected disabled hidden>--Select User Type--</option>
                                        <option value="parents">Parents</option>
                                        <option value="staffs">Staff</option>
                                        <option value="students">Student</option>
                                        <option value="teachers">Teacher</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 stdClass">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="checkbox" name="course" id="courseCheck">
                                            <label for="courseCheck">Course</label>
                                        </div>
                                        <div class="col-md-12">
                                            <div id="abiCourseDiv" hidden>
                                                <select name="course" id="course" class="form-control select2">
                                                    <option value="" selected disabled hidden>Select a Course</option>
                                                    @foreach($allCourses as $singleCourse)
                                                        <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row stdClass">
                            <div class="col-md-6" id="abiSpecialDiv" hidden>
                                <label for="special">Specialization</label>
                                <select name="special" id="special" class="form-control select2">
                                    <option value="" selected disabled hidden>Select a Specialization</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label for="clas">Class</label>
                                    <select name="clas" id="clas" class="form-control select2">
                                        <option value="" selected disabled hidden>Select a Class</option>
                                        @foreach($allClasses as $singleClass)
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 stdClass">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label for="section">Section</label>
                                    <select class="form-control select2" id="section" name="section">
                                        <option value="" selected disabled hidden>Select a Section</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <span style="color: #FF0000"> * </span><label>User</label>
                                <div class="form-group">
                                    <select class="form-control" name="user" id="againstUserCom" required>
                                        <option value="" selected disabled hidden>Select a User</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <span style="color: #FF0000"> * </span><label>Complain Category</label>
                                <div class="form-group">
                                    <select class="form-control" name="complainCat" required>
                                        <option value="" selected>--select complain category--</option>
                                        @foreach($complainCategory as $cat)
                                            <option value="{{$cat->id}}">{{$cat->complain_category}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span style="color: #FF0000"> * </span><label>Title</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Attachment</label>
                                <div class="form-group"  style="border: 1px solid #e3ebf3;border-radius: 5px">
                                    <input type="file" class="form-control" name="file">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <span style="color: #FF0000"> * </span><label>Description</label>
                                <div class="form-group">
                                    <textarea type="text" class="form-control" name="description" required></textarea>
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

    <script src="{{URL::asset('vendor/sweetalert/sweetalert.all.js')}}"></script>

    <script>

        $(function () {
            "use strict";

            $(".popup").click(function () {
                console.log('modal');
                var $src = $(this).attr("src");
                $(".show").fadeIn();
                $(".img-show img").attr("src", $src);
            });

            $("span, .overlay").click(function () {
                $(".show").fadeOut();
            });

        });

        $(function() {

            $('#course').change(function () {
                let course_id = $('#course').val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-base-class')}}",
                    params  : {
                        course_id  :  course_id,
                    },
                })
                    .then(function (response) {
                        $('#special').empty();
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        if (response.data.spe === 1) {
                            $('#abiSpecialDiv').prop('hidden', false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial, function (index, speObj) {
                                $('#special').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                            });
                        } else {
                            $('#abiSpecialDiv').prop('hidden', true);
                        }
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    });
            });

            $('#special').change(function () {
                let special_id = $('#special').val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-base-class')}}",
                    params  : {
                        special_id  :  special_id,
                    },
                })
                    .then(function (response) {
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {
                    });
            });

            $("#clas").change(function () {
                var cid = $("#clas").val();
                var url = "{{route('retrieve-section-complain')}}";

                $.get(url, {ClasId  :  cid}, function(data) {
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            $('#courseCheck').on('change', function () {
                if (this.checked) {
                    $('#abiCourseDiv').prop('hidden', false);
                } else {
                    axios({
                        method  : 'get',
                        url     : "{{route('retrieve-base-class')}}",
                        params  : {
                            type: "school"
                        },
                    })
                        .then(function (response) {
                            /*console.log(response.data.allSpe);*/
                            $('#clas').empty();
                            $('#section').empty();
                            $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                            $('#section').append('<option value="" hidden disabled selected>Select Section</option>');
                            $.each(response.data.allClass, function (index, clsObj) {
                                $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                            });
                        })
                        .catch(function (error) {

                        });

                    $('#abiCourseDiv').prop('hidden', true);
                    $('#abiSpecialDiv').prop('hidden', true);
                }
            });

            $("#section").change(function () {
                var sid = $("#section").val();
                var type = $('#complainUser').find(":selected").val();
                console.log(type);
                var url = "{{route('display-section-complain')}}";

                $.get(url, {SecId  :  sid}, function (data) {

                    $('#againstUserCom').empty();
                    $('#againstUserCom').append('<option value="" selected disabled hidden>Select a User</option>');

                    if(type == "student"){

                        $.each(data.details, function (index, userObj) {
                            $('#againstUserCom').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });
                    }
                    else if(type == "parent"){
                        $.each(data.details, function (index, userObj) {
                            $('#againstUserCom').append('<option value="' + userObj.parents.id + '">' + userObj.parents.father_name + ',' + userObj.parents.mother_name + '(' + userObj.first_name + ' ' + userObj.last_name + ')' + '</option>')
                        });
                    }

                })
            });

        });

        function complainVisible(cId) {
            console.log($('#visible' + cId).attr('data-status'));
            if($('#visible' + cId).attr('data-status') == 1) {
                // var r = confirm("invisible?");
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Restrict Visibility!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Restrict!'
                }).then((result) => {
                    console.log(result.value);
                    if (result.value) {
                        $.ajax({
                            method   : "post",
                            url      : "{{route('complain-visible')}}",
                            dataType : "json",
                            data: {
                                complainId      :   cId,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if(response.status==="success") {
                                    console.log("success");
                                    $('#viss').html(response.op);
                                    $('#visible' + cId).attr('data-status',0);
                                    Swal.fire(
                                        'Restricted!',
                                        'Complain Restricted!',
                                        'success'
                                    )

                                }
                                else if(response.status === "fail"){
                                    console.log("failed");
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                });
            }
            else {
                // var r = confirm("visible?");
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Make complain visible to all concerned!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay!'
                }).then((result) => {
                    console.log(result.value);
                    if (result.value) {
                        $.ajax({
                            method   : "post",
                            url      : "{{route('complain-visible')}}",
                            dataType : "json",
                            data: {
                                complainId      :   cId,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if(response.status==="success") {
                                    console.log("success");
                                    $('#viss').html(response.op);
                                    $('#visible' + cId).attr('data-status',1);
                                    Swal.fire(
                                        'Visible!',
                                        'Complain visible to all corcerned!',
                                        'success'
                                    )

                                }
                                else if(response.status === "fail"){
                                    console.log("failed");
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                });
            }
            {{--if (r === true) {--}}
            {{--    $.ajax({--}}
            {{--        method   : "post",--}}
            {{--        url      : "{{route('complain-visible')}}",--}}
            {{--        dataType : "json",--}}
            {{--        data: {--}}
            {{--            complainId      :   cId,--}}
            {{--            "_token"    :   "{{ csrf_token() }}",--}}
            {{--        },--}}
            {{--        beforeSend: function () {--}}
            {{--            console.log("beforeSend")--}}
            {{--        },--}}
            {{--        success: function (response) {--}}
            {{--            if(response.status==="success") {--}}
            {{--                console.log("success");--}}
            {{--                $('#viss').html(response.op);--}}
            {{--                // $('#deleteCafe' + cafeID).removeClass('fa-toggle-on');--}}
            {{--                // $('#barss' + cafeID).prop("hidden",true);--}}
            {{--                // $('#deleteCafe' + cafeID).attr('data-status',0);--}}

            {{--            }--}}
            {{--            else if(response.status === "fail"){--}}
            {{--                console.log("failed");--}}
            {{--            }--}}
            {{--        },--}}
            {{--        error: function () {--}}
            {{--            console.log("error")--}}
            {{--        }--}}
            {{--    })--}}
            {{--}--}}
        }


        $(document).ready(function () {

            //complain against a complain
            $('#complainUser').on('change', function() {

                if($('#complainUser').find(":selected").val() == 'students') {
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUserCom').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#complainUser').find(":selected").val() == 'parents'){
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUserCom').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#complainUser').find(":selected").val() == 'teachers' || $('#complainUser').find(":selected").val() == 'staffs'){
                    $('.stdClass').hide();
                    $('#stdSection').hide();

                    var type = $('#complainUser').find(":selected").val();
                    var url = "{{route('get-teacher',":type")}}";
                    url = url.replace(":type", type);

                    $.get(url, function (data) {

                        $('#againstUserCom').empty();
                        $('#againstUserCom').append('<option value="" selected disabled hidden>Select a User</option>');

                        $.each(data, function (index, userObj) {
                            $('#againstUserCom').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });

                    })
                }
            });




            $('.stdClass').hide();
            $('#stdSection').hide();

            $('#userTypeAssign').on('change', function() {

                if($('#userTypeAssign').find(":selected").val() == 'teachers' || $('#userTypeAssign').find(":selected").val() == 'staffs'){
                    $('.stdClass').hide();
                    $('#stdSection').hide();

                    var type = $('#userTypeAssign').find(":selected").val();
                    var url = "{{route('get-teacher',":type")}}";
                    url = url.replace(":type", type);

                    $.get(url, function (data) {

                        $('#againstUserAssign').empty();
                        $('#againstUserAssign').append('<option value="" selected disabled hidden>Select a User</option>');

                        $.each(data, function (index, userObj) {
                            $('#againstUserAssign').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });

                    })
                }
            });

        });
    </script>
@endsection
