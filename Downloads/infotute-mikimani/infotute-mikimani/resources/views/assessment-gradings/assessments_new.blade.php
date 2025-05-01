@extends('layouts_new.master')
@section('title')
    Assessments
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 500px;
            background-color: white;
            color: #000000;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }

        .my-custom-scrollbar {
            position: relative;
            height: 200px;
            overflow: auto;
        }
        .table-wrapper-scroll-y {
            display: block;
        }

        .grade-text-box{
            border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important;
        }

        .text-box{
            border-radius: 4px !important; padding: 10px !important; height: 32px !important;border-color: #d0d7dd !important;color: #555 !important;
        }

        .my-full-width{
            width: 100%!important;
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
                            <img src="{{asset("/new_UI/images/assesment.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Manage Assessment</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Assessment</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- BASIC WIZARD -->
                <div class="col-xl-12">
                    <div class="box">
                    @include('assessment-gradings.grading_navbar_new')
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        {{--<div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}
                            <div id="basicwizard">

                                    <!-- tavb ass starts -->
                                    <div class="tab-pane" id="ass">
                                        @can('assessments-write')
                                            <div align="right" class="box-header without-border mt-0">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newAssessment">
                                                    <i class="fs-6" data-feather="plus"></i>
                                                    <div class="d-inline pt-1">Add Assessment</div>
                                                </button>
                                            </div>
                                    @endcan

                                            <div class=" box-body pt-0">
                                    <!-- table starts -->
                                            <div class="table-responsive">
                                                <table id="ass_table" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                    <thead class="bg-secondary" style="text-align:center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-20p">Assessment Category</th>
                                                        <th class="wd-15p">Assessment Name</th>
{{--                                                        <th class="wd-15p">Applied To</th>--}}
                                                        <th class="wd-15p">Scale Type</th>
{{--                                                        <th class="wd-15p">Count in Overall</th>--}}
                                                        <th class="wd-15p">Sort</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-15p">Actions</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0 @endphp
                                                    @foreach($allAssessment as $singleAssessment)
                                                        @php $sl++ @endphp
                                                        <tr id="assessment{{$singleAssessment->aID}}">
                                                            <td>{{$sl}}</td>
                                                            <td>{{$singleAssessment->acName}}</td>
                                                            <td>{{$singleAssessment->aName}}</td>
                                                           {{-- <td>
                                                                {{$singleAssessment->applies_to}}
                                                            </td>--}}
                                                            <td>{{$singleAssessment->grade_scale_type}}</td>
                                                            <td>
                                                                <input type="text" class="onlyNumeric" onblur="assSortIndex(this)"  data-limit="4" data-ass="{{$singleAssessment->aID}}" value=" {{$singleAssessment->sorting}}" size="5" >
                                                               </td>
                                                            {{--<td>
                                                                @if(($singleAssessment->overall_count)==0)
                                                                    No
                                                                @elseif(($singleAssessment->overall_count)==1)
                                                                    yes
                                                                @endif
                                                            </td>--}}
                                                            <td>
                                                                <label id="publish{{$singleAssessment->aID}}">
                                                                    @if(($singleAssessment->published)==0)
                                                                        Unpublished
                                                                    @elseif(($singleAssessment->published)==1)
                                                                        Published
                                                                    @endif
                                                                </label>
                                                            </td>
                                                            <td>
                                                                @can("assessments-write")
                                                                    @if(!in_array('assessments-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        @if(($singleAssessment->published)==0)
                                                                            <a class="tooltip-toggle" data-tooltip="Unpublished"><i class="glyphicon glyphicon-eye-close" style="color: #1bafec" id="status0{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})"></i></a>
                                                                            <a class="tooltip-toggle" data-tooltip="Published"><i class="glyphicon glyphicon-eye-open" hidden id="status1{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})" style="color: #1bafec"></i></a>
                                                                        @elseif(($singleAssessment->published)==1)
                                                                            <a class="tooltip-toggle" data-tooltip="Unpublished"><i class="glyphicon glyphicon-eye-close" hidden style="color: #1bafec" id="status0{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})"></i></a>
                                                                            <a class="tooltip-toggle" data-tooltip="Published"><i class="glyphicon glyphicon-eye-open" id="status1{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})" style="color: #1bafec"></i></a>
                                                                        @endif
                                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-info-sign retAssCls" style="color:blue;padding-left: 7px" data-myass="{{$singleAssessment->aID}}" data-bs-toggle="modal" data-bs-target="#viewAssessment"></i></a>
                                                                            @if(!\App\Services\MyHelper::checkAssessAllotted($singleAssessment->aID))
                                                                                <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil retAssCls" style="color:blue;padding-left: 7px" data-myass="{{$singleAssessment->aID}}" data-bs-toggle="modal" data-bs-target="#editAssessment"></i></a>
                                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color:red;padding-left: 7px" onclick="deleteAssessment({{$singleAssessment->aID}})"></i></a>
                                                                            @endif
                                                                    @endif
                                                                @endcan
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        <!-- table ends -->
                                    </div>
                                    <!-- tab ass ends -->

                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <!-- Modal View Assessment -->
            <div class="modal fade" id="viewAssessment" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">View Assessment</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Category</label>
                                        <label class="form-control" id="viewAssCategory"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <label class="form-control" id="viewAssName"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Max Point</label>
                                        <label class="form-control" id="viewAssMax"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Passing Point</label>
                                        <label class="form-control" id="viewAssPass"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Publish</label>
                                        <label class="form-control" id="viewAssPublish"></label>
                                    </div>
                                </div>
                                {{--<div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label" style="display: block">Count towards Overall Score</label>
                                        <label class="form-control" id="viewAssOverall"></label>
                                    </div>
                                </div>--}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Grading Scale</label>
                                        <label class="form-control" id="viewAssGradeScale"></label>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">Duration (in minutes)</label>
                                        <label class="form-control" id="viewAssDuration"></label>
                                    </div>
                                </div>

                                @if($gradeSettings->grade_period==1)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Grading Period</label>
                                            <label class="form-control" id="viewAssGradePeriod"></label>
                                        </div>
                                    </div>
                                @endif
                                {{--<div class="col-md-4">
                                    <div class="form-group">
                                        <label style="display: block">Applies to <span style="font-weight: bold" id="applies_to_type"></span></label>
                                        <label class="form-control" id="viewAssAppliesTo"></label>
                                    </div>
                                </div>--}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Start Date</label>
                                        <label class="form-control" id="viewAssStartDate"></label>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">Start Time</label>
                                        <label class="form-control" id="viewAssStartTime"></label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">End Date</label>
                                        <label class="form-control" id="viewAssEndDate"></label>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">End Time</label>
                                        <label class="form-control" id="viewAssEndTime"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="exam_type">Exam Type</label>
                                        <label class="form-control" id="viewAssExamType"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <label class="form-control" id="viewAssDescription"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Image</label>
                                        <img src="" style="height: 300px" alt="my demo image" class="form-control img-thumbnail" id="viewAssImage">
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

        @can('assessments-write')
            <!-- Modal Edit Assessment -->
                <div class="modal fade" id="editAssessment" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form id="" method="post" action="{{route('update-assessment')}}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center"  style="color: black">Update Assessment</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Category</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="assessmentCategoryID" id="editAssCategory" class="form-control select2" required style="width: 100%;">
                                                    <option value="" selected hidden disabled>--select--</option>
                                                    @foreach($allCategory as $singleCategory)
                                                        <option value="{{$singleCategory->id}}" @if(old('assessmentCategoryID')==$singleCategory->id) selected @endif>{{$singleCategory->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Name</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-control" type="text" id="editAssessmentName" name="assessmentName" value="{{old("assessmentName")}}" placeholder="Assessment Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Max Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control onlyNumeric" id="editMaxPoint" name="assessmentMaxPoint" value="{{old("assessmentMaxPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Passing Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="editPassPoint" class="form-control onlyNumeric" name="assessmentPassPoint" value="{{old("assessmentPassPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Publish</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="publish" id="editPublish" class="form-control select2" style="width: 100%" required>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        {{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label" style="display: block">Count towards Overall Score</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-check-input" type="radio" name="overall" id="editOverAll1" value="1" checked>
                                                <label class="form-check-label" for="editOverAll1">Yes</label>
                                                <input class="form-check-input" type="radio" name="overall" id="editOverAll0" value="0">
                                                <label class="form-check-label" for="editOverAll0">No</label>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Grading Scale</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="grading" id="editGrading" class="form-control select2" style="width: 100%" required>
                                                    <option value="" disabled hidden>--select--</option>
                                                    <option value="grade">Grades</option>
                                                    <option value="percentage">Percentage</option>
                                                    <option value="actual_point">Actual Point</option>
                                                    <option value="manual_entry">Manual Entry</option>
                                                </select>
                                                <div id="editAllGradeDiv" hidden>
                                                    <select name="grade" id="editAllGrade" class="form-control select2" style="width: 100%">
                                                        @foreach($allGrades as $singleGrade)
                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label">Duration (in minutes)</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="editDuration" class="form-control onlyNumeric" name="duration" value="{{old("duration")}}">
                                            </div>
                                        </div>

                                        {{--@if($gradeSettings->grade_period==1)
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Grading Period</label>
                                                    <span style="color: #ff0000">*</span>
                                                    <select name="gradePeriod" id="editGradePeriod" class="form-control select2" style="width: 100%" required>
                                                        <option value="" disabled hidden>--select--</option>
                                                        @foreach($allGradePeriod as $singleGradePeriod)
                                                            <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endif--}}
                                        {{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Applies to <span style="font-weight: bold" id="edit_applies_to_type"></span></label>
                                                <label class="form-control" id="editAssAppliesTo"></label>
                                            </div>
                                        </div>--}}
                                        {{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Applies to</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="radio" name="editAppliesTo" id="editAll" value="all" checked>all
                                                <input type="radio" name="editAppliesTo" id="editClass" value="classes">class(s)
                                                <input type="radio" name="editAppliesTo" id="editSection" value="sections">section(s)
                                                <input type="radio" name="editAppliesTo" id="editSubject" value="subjects">subject(s)
                                            </div>
                                        </div>
                                        <div class="col-md-8" id="editSelectSection">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMyClassSec" name="class" style="width: 100%">
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Section</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMySection" multiple name="sections[]" style="width: 100%">
                                                            @foreach($allSections as $singleSection)
                                                                <option value="{{$singleSection->id}}">{{$singleSection->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-8" id="editSelectSubject">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMyClassSub" name="class" style="width: 100%">
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Subject</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMySubject" multiple name="subjects[]" style="width: 100%">
                                                            @foreach($allSubjects as $singleSubject)
                                                                <option value="{{$singleSubject->id}}">{{$singleSubject->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4" id="editSelectClass">
                                            <div class="form-group">
                                                <label>Select Class</label>
                                                <select class="selectpicker form-control select2" data-live-search="true" id="editMyClass" multiple name="classes[]" style="width: 100%">
                                                    @foreach($allClasses as $singleClass)
                                                        <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Start Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="editStartDate" class="form-control" name="startDate" value="{{old("startDate")}}">
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label">Start Time</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="time" id="editStartTime" class="form-control" name="startTime" value="{{old("startTime")}}">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">End Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="editEndDate" class="form-control" name="endDate" value="{{old("endDate")}}">
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label">End Time</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="time" id="editEndTime" class="form-control" name="endTime" value="{{old("endTime")}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="exam_type">Exam Type</label>
                                                <span style="color: #ff0000">*</span>
                                                <select class="form-control select2" id="editExam_type" name="exam_type" style="width: 100%" required>
                                                    <option value="" selected disabled hidden>Select Exam Type</option>
                                                    <option value="no">No Exam</option>
                                                    <option value="sitting">Sitting</option>
                                                    <option value="virtual">Virtual</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Description</label>
                                                <textarea name="description" id="editDescription" cols="20" rows="2" class="form-control">{{old("description")}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Image</label>
                                                <div class="custom-file">
                                                    <input type="file" id="editAssessmentFile" class="custom-file-input form-control" name="assessmentFile">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <img src="" style="height: 200px" alt="my demo image" class="form-control img-thumbnail" id="editAssImage">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                {{--<div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Category</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="assessmentCategoryID" id="editAssCategory" class="form-control select2-show-search" required style="width: 100%;">
                                                    <option value="" selected hidden disabled>--select--</option>
                                                    @foreach($allCategory as $singleCategory)
                                                        <option value="{{$singleCategory->id}}" @if(old('assessmentCategoryID')==$singleCategory->id) selected @endif>{{$singleCategory->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Name</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-control" type="text" id="editAssessmentName" name="assessmentName" value="{{old("assessmentName")}}" placeholder="Assessment Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Max Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control onlyNumeric" id="editMaxPoint" name="assessmentMaxPoint" value="{{old("assessmentMaxPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Passing Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="editPassPoint" class="form-control onlyNumeric" name="assessmentPassPoint" value="{{old("assessmentPassPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Publish</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="publish" id="editPublish" class="form-control select2" style="width: 100%" required>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label" style="display: block">Count towards Overall Score</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-check-input" type="radio" name="overall" id="editOverAll1" value="1" checked>
                                                <label class="form-check-label" for="editOverAll1">Yes</label>
                                                <input class="form-check-input" type="radio" name="overall" id="editOverAll0" value="0">
                                                <label class="form-check-label" for="editOverAll0">No</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Grading Scale</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="grading" id="editGrading" class="form-control select2" style="width: 100%" required>
                                                    <option value="" disabled hidden>--select--</option>
                                                    <option value="grade">Grades</option>
                                                    <option value="percentage">Percentage</option>
                                                    <option value="actual_point">Actual Point</option>
                                                    <option value="manual_entry">Manual Entry</option>
                                                </select>
                                                <div id="editAllGradeDiv" hidden>
                                                    <select name="grade" id="editAllGrade" class="form-control select2" style="width: 100%">
                                                        @foreach($allGrades as $singleGrade)
                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        @if($gradeSettings->grade_period==1)
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Grading Period</label>
                                                    <span style="color: #ff0000">*</span>
                                                    <select name="gradePeriod" id="editGradePeriod" class="form-control select2" style="width: 100%" required>
                                                        <option value="" disabled hidden>--select--</option>
                                                        @foreach($allGradePeriod as $singleGradePeriod)
                                                            <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endif
                                        --}}{{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Applies to <span style="font-weight: bold" id="edit_applies_to_type"></span></label>
                                                <label class="form-control" id="editAssAppliesTo"></label>
                                            </div>
                                        </div>--}}{{--
                                        --}}{{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Applies to</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="radio" name="editAppliesTo" id="editAll" value="all" checked>all
                                                <input type="radio" name="editAppliesTo" id="editClass" value="classes">class(s)
                                                <input type="radio" name="editAppliesTo" id="editSection" value="sections">section(s)
                                                <input type="radio" name="editAppliesTo" id="editSubject" value="subjects">subject(s)
                                            </div>
                                        </div>
                                        <div class="col-md-8" id="editSelectSection">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMyClassSec" name="class" style="width: 100%">
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Section</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMySection" multiple name="sections[]" style="width: 100%">
                                                            @foreach($allSections as $singleSection)
                                                                <option value="{{$singleSection->id}}">{{$singleSection->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-8" id="editSelectSubject">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMyClassSub" name="class" style="width: 100%">
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Subject</label>
                                                        <select class="selectpicker form-control select2" data-live-search="true" id="editMySubject" multiple name="subjects[]" style="width: 100%">
                                                            @foreach($allSubjects as $singleSubject)
                                                                <option value="{{$singleSubject->id}}">{{$singleSubject->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4" id="editSelectClass">
                                            <div class="form-group">
                                                <label>Select Class</label>
                                                <select class="selectpicker form-control select2" data-live-search="true" id="editMyClass" multiple name="classes[]" style="width: 100%">
                                                    @foreach($allClasses as $singleClass)
                                                        <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}{{--

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Start Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="editStartDate" class="form-control" name="startDate" value="{{old("startDate")}}">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">End Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="editEndDate" class="form-control" name="endDate" value="{{old("endDate")}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="exam_type">Exam Type</label>
                                                <span style="color: #ff0000">*</span>
                                                <select class="form-control select2" id="editExam_type" name="exam_type" style="width: 100%" required>
                                                    <option value="" selected disabled hidden>Select Exam Type</option>
                                                    <option value="no">No Exam</option>
                                                    <option value="sitting">Sitting</option>
                                                    <option value="virtual">Virtual</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Description</label>
                                                <textarea name="description" id="editDescription" cols="20" rows="2" class="form-control">{{old("description")}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Image</label>
                                                <div class="custom-file">
                                                    <input type="file" id="editAssessmentFile" class="custom-file-input form-control" name="assessmentFile">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <img src="" style="height: 300px" alt="my demo image" class="form-control img-thumbnail" id="editAssImage">
                                            </div>
                                        </div>

                                    </div>
                                </div>--}}
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="myassid" name="myassid" value="">
                                    <input type="submit" value="update" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- New Assessment -->
                <div class="modal fade" id="newAssessment" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form id="newAssessmentForm" method="post" action="{{route('save-assessment')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">New Assessment</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Category</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="assessmentCategoryID" id="category" class="form-control select2" required style="width: 100%;">
                                                    <option value="" selected hidden disabled>--select--</option>
                                                    @foreach($allCategory as $singleCategory)
                                                        <option value="{{$singleCategory->id}}">{{$singleCategory->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Name</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-control" type="text" id="assessmentName" name="assessmentName" value="{{old("assessmentName")}}" placeholder="Assessment Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Max Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control onlyNumeric" id="maxPoint" name="assessmentMaxPoint" value="{{old("assessmentMaxPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Passing Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="passPoint" class="form-control onlyNumeric" name="assessmentPassPoint" value="{{old("assessmentPassPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Publish</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="publish" id="publish" class="form-control select2" style="width: 100%" required>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        {{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label" style="display: block">Count towards Overall Score</label>
                                                <span style="color: #ff0000">*</span>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="overall" id="inlineRadio1" value="option1"checked>
                                                    <label class="form-check-label" for="inlineRadio1">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="overall" id="inlineRadio2" value="option1">
                                                    <label class="form-check-label" for="inlineRadio2">No</label>
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Grading Scale</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="grading" id="grading" class="form-control select2" style="width: 100%" required>
                                                    <option value="" selected disabled hidden>--select--</option>
                                                    <option value="grade">Grades</option>
                                                    <option value="percentage">Percentage</option>
                                                    <option value="actual_point">Actual Point</option>
                                                    <option value="manual_entry">Manual Entry</option>
                                                </select>
                                                <div id="pAllGrade" hidden style="padding-top: 2%">
{{--                                                    <div class="form-control">--}}
                                                        <label class="text-success form-label">Select Grading Scale</label>
                                                        <span style="color: #ff0000">*</span>
                                                        <select name="grade" id="allGrade" class="form-control select2" style="width: 100%">
                                                            @foreach($allGrades as $singleGrade)
                                                                <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                            @endforeach
                                                        </select>
{{--                                                    </div>--}}
                                                </div>
                                            </div>
                                        </div>

                                        {{--@if($gradeSettings->grade_period==1)
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="text-success form-label">Grading Period</label>
                                                    <span style="color: #ff0000">*</span>
                                                    <select name="gradePeriod" id="gradePeriodNew" class="form-control select2-show-search" style="width: 100%" required>
                                                        <option value="0" selected disabled hidden>--select--</option>
                                                        @foreach($allGradePeriod as $singleGradePeriod)
                                                            <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endif--}}
                                        {{--<div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Applies to</label>
                                                <span style="color: #ff0000">*</span>
                                                <label><input type="radio" name="appliesTo" value="all" checked><span> all</span></label>
                                                <label><input type="radio" name="appliesTo" value="classes"><span> class(s)</span></label>
                                                <label><input type="radio" name="appliesTo" value="sections"><span> section(s)</span></label>
                                                <label><input type="radio" name="appliesTo" value="subjects"><span> subject(s)</span></label>
                                            </div>
                                        </div>
                                        <div class="col-md-8" id="selectSection">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select class="selectpicker form-control select2-show-search" data-live-search="true" id="class_sec" name="class" style="width: 100%">
                                                            <option value="" selected hidden disabled>Select class</option>
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Section(s)</label>
                                                        <select class="form-control select2-show-search" data-live-search="true" id="sectionNew" name="sections[]" style="width: 100%" multiple>
                                                            @foreach($allSections as $singleSection)
                                                                <option value="{{$singleSection->id}}">{{$singleSection->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8" id="selectSubject">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Class</label>
                                                        <select class="selectpicker form-control select2-show-search" data-live-search="true" id="class_sub" name="class" style="width: 100%">
                                                            <option value="" selected hidden disabled>Select class</option>
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Select Subject(s)</label>
                                                        <select class="selectpicker form-control select2-show-search" data-live-search="true" id="subjectNew" name="subjects[]" style="width: 100%" multiple>
                                                            @foreach($allSubjects as $singleSubject)
                                                                <option value="{{$singleSubject->id}}">{{$singleSubject->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-4" id="selectClass">
                                            <div class="form-group">
                                                <label>Select Class(s)</label>
                                                <select class="selectpicker form-control select2-show-search" data-live-search="true" id="class" name="classes[]" style="width: 100%" multiple>
                                                    @foreach($allClasses as $singleClass)
                                                        <option value="{{$singleClass->id}}">{{$singleClass->code}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Start Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="startDate" class="form-control" name="startDate" value="{{old("startDate")}}">
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label">Start Time</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="time" id="startTime" class="form-control" name="startTime" value="{{old("startTime")}}">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">End Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="endDate" class="form-control" name="endDate" value="{{old("endDate")}}">
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label">End Time</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="time" id="endTime" class="form-control" name="endTime" value="{{old("endTime")}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Duration (in minutes)</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="duration" class="form-control onlyNumeric" name="duration" value="{{old("duration")}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="exam_type">Exam Type</label>
                                                <span style="color: #ff0000">*</span>
                                                <select class="form-control select2" id="exam_type" name="exam_type" style="width: 100%" required>
                                                    <option value="" selected disabled hidden>Select Exam Type</option>
                                                    <option value="no">No Exam</option>
                                                    <option value="sitting">Sitting</option>
                                                    <option value="virtual">Virtual</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="text-success form-label">Image</label>
                                                <div class="custom-file">
                                                    <input type="file" id="assessmentFile" class="custom-file-input form-control" name="assessmentFile">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="text-success form-label">Description</label>
                                                <textarea name="description" id="description" cols="20" rows="2" class="form-control">{{old("description")}}</textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="submit" value="save" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>

        //assessment start
        $(function () {
            $('#gradePeriodNew').select2({
                dropdownParent: $('#newAssessment')
            });
            $('#editExam_type, #editGradePeriod, #editGrading, #editPublish').select2({
                dropdownParent: $('#editAssessment')
            });
        });

        function updateStatus(aID) {
            $.ajax({
                method      : "post",
                url         : "{{route('update-assessment-publish')}}",
                dataType    : "json",
                data        : {
                    assessmentID    :   aID,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend assessment status changed ")
                },
                success: function (response) {
                    if(response.status==='success'){
                        console.log("Assessment status changed successfully......");
                        console.log(status);
                        if(response.publish==1){
                            $('#publish' + aID).html('Published');
                            $('#status0' + aID).prop("hidden",true);
                            $('#status1' + aID).prop("hidden",false);
                        }
                        else if(response.publish==0){
                            $('#publish' + aID).html('Unpublished');
                            $('#status0' + aID).prop("hidden",false);
                            $('#status1' + aID).prop("hidden",true);
                        }
                        else{}
                    }
                    else if(response.status==='error'){
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function deleteAssessment(aID) {
            var c=confirm("Do you want to delete?");
            if(c===true){
                $.ajax({
                    method      : "DELETE",
                    url         : "{{route('assessment-delete')}}",
                    dataType    : "json",
                    data        : {
                        assessmentID    :  aID,
                        "_token"        :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend to delete assessment")
                    },
                    success: function (response) {
                        if (response.status=="success"){
                            console.log(response.message);
                            $('#assessment' + aID).remove();
                        }
                        else {
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }
        //assessment end

        $(function() {
            // $('#ass_link').removeClass("active show");
            // $('#grd_setup_link').addClass("active show");

            $('.changeGradeSetup').change(function () {
                let grade_setup_id    =   $(this).val();
                let section_id    =   $(this).data('section');
                console.log(grade_setup_id,section_id);
                axios({
                    method  : 'patch',
                    url     : "{{route('update-section-grade-setup')}}",
                    data    :   {
                        'grade_setup_id'    :   grade_setup_id,
                        'section_id'    :   section_id,
                    },
                })
                    .then(function (response) {
                        let myresponse    =   response.data;
                        if (myresponse.status=="error"){
                            alert(myresponse.message);
                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('.retAssCls').click(function () {
                //console.log($(this).data('myass'));
                let myAssId =   $(this).data('myass');
                axios({
                    method  : 'get',
                    url     : '{{route('get-assessment-detail')}}',
                    params  : {
                        assessment_id   :   myAssId
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            $('#myassid').val(mydata.details['id']);
                            $('#editAllGrade').hide();
                            $('#editSelectSection').hide();
                            $('#editSelectSubject').hide();
                            $('#editSelectClass').hide();
                            $('#editAll').prop('checked',false);
                            $('#editClass').prop('checked',false);
                            $('#editSection').prop('checked',false);
                            $('#editSubject').prop('checked',false);
                            $('#editOverAll0').prop('checked',false);
                            $('#editOverAll1').prop('checked',false);
                            $('#editAllGradeDiv').prop('hidden',true);
                            //view start
                            $('#viewAssCategory').text(mydata.details['category']);
                            $('#viewAssName').text(mydata.details['name']);
                            $('#viewAssMax').text(mydata.details['max_point']);
                            $('#viewAssPass').text(mydata.details['pass_point']);

                            if (mydata.details['published']==1){
                                $('#viewAssPublish').text("Yes");
                            }
                            else if (mydata.details['published']==0){
                                $('#viewAssPublish').text("No");
                            }
                            else{}

                            if (mydata.details['overall_count']==1){
                                $('#viewAssOverall').text("Yes");
                            }
                            else if (mydata.details['overall_count']==0){
                                $('#viewAssOverall').text("No");
                            }
                            else{}
                            $('#viewAssGradeScale').text(mydata.details['grade_type']);
                            $('#viewAssGradePeriod').text(mydata.details['grade_period']);

                            var applies =   "";
                            $.each(mydata.allApplies,function (key,value) {
                                // console.log(value['code']);
                                if (mydata.details['applies_to']=="subjects") {
                                    applies += value['code'] + "(" + value['cls_code'] + "), ";
                                }
                                else{
                                    applies += value['code']+", ";
                                }
                            });
                            console.log(applies);

                            $('#viewAssAppliesTo').text(applies);
                            $('#editAssAppliesTo').text(applies);
                            //$('#viewAssAppliesTo').text(mydata.details['applies']);
                            $('#viewAssStartDate').text(mydata.details['start_date']);
                            $('#viewAssStartTime').text(mydata.details['start_time']);
                            $('#viewAssEndDate').text(mydata.details['end_date']);
                            $('#viewAssEndTime').text(mydata.details['end_time']);
                            $('#viewAssExamType').text(mydata.details['exam_type']);
                            $('#viewAssDescription').text(mydata.details['description']);
                            $('#viewAssImage').attr("src", mydata.details['attachment']);
                            $('#viewAssDuration').text(mydata.details['duration']);
                            if (mydata.details['applies_to']=="subjects") {
                                $('#applies_to_type').text(mydata.details['applies_to']+"(class)");
                                $('#edit_applies_to_type').text(mydata.details['applies_to']+"(class)");
                            }
                            else{
                                $('#applies_to_type').text(mydata.details['applies_to']);
                                $('#edit_applies_to_type').text(mydata.details['applies_to']);
                            }
                            //view end

                            //edit start
                            $('#editAssCategory').val(mydata.details['assessment_category_id']).change();
                            $('#editAssessmentName').val(mydata.details['name']);
                            $('#editMaxPoint').val(mydata.details['max_point']);
                            $('#editPassPoint').val(mydata.details['pass_point']);
                            $('#editPublish').val(mydata.details['published']).change();

                            $("input[name='appliesTo']:checked").val(mydata.details['overall_count']);
                            if (mydata.details['overall_count']==1){
                                $('#editOverAll1').prop('checked',true);
                            }
                            else {
                                $('#editOverAll0').prop('checked',true);
                            }

                            var selected_applies    =   [];
                            if (mydata.details['applies_to']=="subjects"){
                                $.each(mydata.allApplies,function (key,value) {
                                    selected_applies.push(value['id']);
                                });
                                $('#editMySubject').val(selected_applies).prop('selected',true).change();
                                //$('#editMySubject').val(mydata.details['applies_to_id']).change();
                                $('#editSelectSubject').show();
                                $('#editSubject').prop('checked',true);
                            }
                            else if (mydata.details['applies_to']=="sections"){
                                $.each(mydata.allApplies,function (key,value) {
                                    selected_applies.push(value['id']);
                                });
                                $('#editMySection').val(selected_applies).prop('selected',true).change();
                                // $('#editMySection').val(mydata.details['applies_to_id']).change();
                                $('#editSelectSection').show();
                                $('#editSection').prop('checked',true);
                            }
                            else if (mydata.details['applies_to']=="classes"){
                                $.each(mydata.allApplies,function (key,value) {
                                    selected_applies.push(value['id']);
                                });
                                $('#editMyClass').val(selected_applies).prop('selected',true).change();
                                // $('#editMyClass').val(mydata.details['applies_to_id']).change();
                                $('#editSelectClass').show();
                                $('#editClass').prop('checked',true);
                            }
                            else{
                                $('#editAll').prop('checked',true);
                            }

                            $('#editGrading').val(mydata.details['grade_scale_type']).change();
                            if (mydata.details['grade_scale_type']=="grade"){
                                $('#editAllGradeDiv').prop('hidden',false);
                                $('#editAllGrade').val(mydata.details['grade_scale_id']).change();
                            }
                            $('#editGradePeriod').val(mydata.details['grade_period_id']).change();
                            $('#editStartDate').val(mydata.details['start_date']);
                            $('#editStartTime').val(mydata.details['start_time']);
                            $('#editEndDate').val(mydata.details['end_date']);
                            $('#editEndTime').val(mydata.details['end_time']);
                            $('#editExam_type').val(mydata.details['exam_type']).change();
                            $('#editDescription').val(mydata.details['description']);
                            $('#editAssImage').attr("src", mydata.details['attachment']);
                            $('#editDuration').val(mydata.details['duration']);



                            //edit end
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {
                        alert('Error')
                    });

            });

            $('#grading').change(function () {
                if($(this).val()!=""){
                    $('#pAllGrade').prop('hidden',true);
                    console.log($(grading).val());
                    if($(this).val()==='grade'){
                        $('#pAllGrade').prop('hidden',false);
                    }
                }
            });

            $('#editGrading').change(function () {
                if($(this).val()!=""){
                    $('#editAllGradeDiv').prop('hidden',true);
                    if($(this).val()==='grade'){
                        $('#editAllGradeDiv').prop('hidden',false);
                    }
                }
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

        function assSortIndex(that){
            let sortIndex = $(that).val();
            let ass_id = $(that).data('ass')
            if(sortIndex>=0) {
                console.log(sortIndex)
                console.log(ass_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-sort')}}",
                    data    :   {
                        'mulIndex'    :   sortIndex,
                        'ass_id'    :   ass_id,
                    },
                })
                    .then(function (response) {
                        if(response.data.status=="success"){
                            that.style.backgroundColor = "#90EE90";
                        }
                        else if(response.data.status=="error"){
                            alert(response.data.message);
                        }
                    })
                    .catch(function (error) {

                    });
            }
        }
    </script>
@endsection
