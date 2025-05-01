@extends('layouts_new.master')
@section('title')
    Grade Book Status
@endsection
@section('custom-css')
    <style>
    #demoDW {
    width: 100%;
    max-height: 550px;
    overflow: auto;
    }

    /* (B) STICKY HEADERS */
    #demoDT th {
    position: sticky;
    top: 0;
    z-index: 2;
    }
    #demoDT th[scope=row] {
    left: 0;
    z-index: 1;
    }

    #demoDT th { background: #e4ebff; }
    #demoDT td { background: #f9fafc; }
     </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/assesment & grading.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book Status</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grade Book Status</li>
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
                        <div class="box-body">
                            <div class="row">
                                <div class="col-9">
                                <form action="{{route('retrieve-grade-status')}}" method="get">
                                    <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                                    <select name="clas" id="clas" required class="form-control select2">
                                                        <option value="" selected disabled hidden>Select a Class</option>
                                                        @foreach($allClasses as $singleClass)
                                                            <option value="{{$singleClass->id}}" @if($clas==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                                    <select class="form-control select2" required id="sectionNew" name="section">
                                                        <option value="{{$section_id}}" selected disabled hidden>Select a Section</option>
                                                        @foreach($allSections as $singleSec)
                                                            <option value="{{$singleSec->id}}" @if($section_id==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label text-nowrap" for="gradePeriod">Grade Period</label>
                                                <select id="gradePeriod" name="gradePeriod" required class="form-control select2" style="width: 100%">
                                                    <option value="" selected disabled hidden>Select Grade Period</option>
                                                    @foreach($allGradePeriod as $singleGradePeriod)
                                                        <option value="{{$singleGradePeriod->id}}" @if($grade_id==$singleGradePeriod->id) selected @endif>{{$singleGradePeriod->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                       {{-- <div class="col-md-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label text-nowrap" for="acc_sess">Academic Session</label>
                                                <select name="mysession" id="acc_sess" class="form-control select2">
                                                    @foreach($allSession as $sinSess)
                                                        <option value="{{$sinSess->id}}" @if($selectedSessId==$sinSess->id) selected @endif>{{$sinSess->session_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-3" style="">
                                            <div class="form-group">
                                                <button class="btn btn-primary" style="margin-top: 9%">Retrieve</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                </div>

                            </div>

                            @if($show==1)
                                <div class="col-xl-12 col-lg-12 col-md-12">
                                    <div class="card">
                                        <div class="card-body p-6">
                                            <div class=" tab-menu-heading">
                                                <div class="tabs-menu1 ">
                                                    <!-- Tabs -->
                                                    <ul class="nav nav-pills" role="tablist">

                                                            {{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}
                                                           {{-- <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>--}}

                                                        @if($consolidate==1)
                                                            <li class="nav-item"><a class="nav-link" href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="active" >Consolidated</a></li>
                                                            <li class="nav-item" align="right">
                                                                <a class="nav-link" href="" id="download_image" data-bs-toggle="pill">Convert to image</a></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-content" id="nav-tabContent">
                                                    @php $term_total    =   0;@endphp
                                                    <div class="tab-pane fade show active" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                        <div class="" style="padding: 1%">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    @if($consolidate==1)
                                                                        <div class="badge badge-pill badge-success">{{$sinGP->name}}--- @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="card">
                                                                <div class="card-body p-6">
                                                                    <div class="row">
                                                                        <div class="col-4 be-2 border-success text-center">
                                                                            @php
                                                                                $gp_grades    =   \App\Services\MyHelper::getSectionGpValues($sinGP->id,$section_id);
                                                                            @endphp
                                                                            {{--<span onclick="sectionGPCalculate('{{$sinGP->id}}')" class="btn btn-primary btn-sm" style="box-shadow: none;">
                                                                            @if($gp_grades[2]=="")Close @else Reclose @endif {{$sinGP->name}}</span>--}}
                                                                            <form action="{{route('publish-student-gp')}}" method="get">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label" >Publish</label>
                                                                                    @if($gp_grades[2]<>"")
                                                                                        <span class="badge badge-pill badge-warning">Highest: {{$gp_grades[1]}}</span>
                                                                                        <span class="badge badge-pill badge-warning">Lowest: {{$gp_grades[0]}}</span>
                                                                                        <span class="badge badge-pill badge-warning">Avg: {{$gp_grades[2]}}</span>
                                                                                    @else
                                                                                        <span class="badge badge-pill badge-warning">Highest: N/A</span>
                                                                                        <span class="badge badge-pill badge-warning">Lowest: N/A</span>
                                                                                        <span class="badge badge-pill badge-warning">Avg: N/A</span>
                                                                                    @endif
                                                                                    <br>
                                                                                    <a href="{{route('download-bulk-transcript',[$section_id,$sinGP->id])}}" target="_blank" style="margin-top: 2%; font-weight: bold; font-size: medium">Download Transcript</a>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                        <div class="col-4 be-2 border-success text-center">
{{--                                                                            @if(auth()->user()->user_type==="super_admin")--}}
                                                                            @can("grade-book-entry")
                                                                                @if($publishDate<>null)
                                                                                    @if($publishDate->master_close == 0)
                                                                                        <h4 style="color: red; font-weight: bold">Master Close Required.  @if($publishDate->master_close_time<>null) Last close on {{Carbon\Carbon::parse($publishDate->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($publishDate->master_close_time)->format('g:i A')}} @endif </h4>
                                                                                    @elseif($publishDate->master_close == 1)
                                                                                        <h6 style="color: #0abd0a; font-weight: bold">Master Close Successful @if($publishDate->master_close_time<>null) on {{Carbon\Carbon::parse($publishDate->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($publishDate->master_close_time)->format('g:i A')}} @endif </h6>
                                                                                    @endif
                                                                                @else
                                                                                    <h4 style="color: red; font-weight: bold">Master Close Required.</h4>
                                                                                @endif

                                                                                <form action="{{route('master-close-gp-values')}}" method="post">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-danger btn-sm" style="color: white" onclick="return confirm('Do you want to submit?');">
                                                                                        <input type="hidden" name="section_id" value="{{$section_id}}">
                                                                                        <input type="hidden" name="gp_id" value="{{$sinGP->id}}">
                                                                                        Master Close
                                                                                    </button>
                                                                                </form>
                                                                                <form action="{{route('master-open-gp-values')}}" method="post">
                                                                                    @csrf
                                                                                    <button type="submit" class="btn btn-sm" style="color: white; background-color: #2dc12d; margin-top: 2%" onclick="return confirm('Do you want to submit?');">
                                                                                        <input type="hidden" name="section_id" value="{{$section_id}}">
                                                                                        <input type="hidden" name="gp_id" value="{{$sinGP->id}}">
                                                                                        Master Open
                                                                                    </button>
                                                                                </form>
                                                                                <br>
                                                                                <p>Close All Sections then close Class Wise</p>
                                                                                <input type="checkbox" id="classwise" name="classwise" value="classwise">
                                                                                <label for="classwise"> Enable Classwise Close</label><br>
                                                                                <input type="checkbox" name="classwise" id="classwise">
                                                                                <div id="divClasswise" hidden>
                                                                                    <form action="{{route('master-close-gp-values-classwise')}}" method="post">
                                                                                        @csrf
                                                                                        <button type="submit" class="btn btn-danger" style="color: white" onclick="return confirm('Do you want to submit?');">
                                                                                            <input type="hidden" name="class_id" value="{{$clas}}">
                                                                                            <input type="hidden" name="gp_id" value="{{$sinGP->id}}">
                                                                                            Master Close Class Wise
                                                                                        </button>
                                                                                    </form>
                                                                                </div>
                                                                            @endcan
                                                                        </div>

                                                                            <div class="col-4">
                                                                                <form action="{{route('publish-student-gp')}}" method="get">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label" >Marksheet Publish to Parents</label>
                                                                                                <input class="form-control" @if($publishDate<>null) value="{{$publishDate->published_at}}" @endif type="datetime-local" name="publish">
                                                                                                <input class="form-control" type="hidden" value="{{$section_id}}" name="section">
                                                                                                <input class="form-control" type="hidden" value="{{$sinGP->id}}" name="gp_id">
                                                                                                <input class="form-control" type="hidden" value="@if($gp_grades[2]<>""){{$gp_grades[1]}} @else N/A @endif " name="highest_grade">
                                                                                                <input class="form-control" type="hidden" value="@if($gp_grades[2]<>""){{$gp_grades[0]}} @else N/A @endif " name="lowest_grade">
                                                                                                <input class="form-control" type="hidden" value="@if($gp_grades[2]<>""){{$gp_grades[2]}} @else N/A @endif " name="avg_grade">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <button class="btn btn-primary btn-sm" style="margin-top: 14%">Submit</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                                <form action="{{route('marksheet-date-student-gp')}}" method="get">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label" >Marksheet Date</label>
                                                                                                <input class="form-control" @if($publishDate<>null) value="{{$publishDate->marksheet_date}}" @endif type="datetime-local" name="marksheet_date">
                                                                                                <input class="form-control" type="hidden" value="{{$section_id}}" name="section">
                                                                                                <input class="form-control" type="hidden" value="{{$sinGP->id}}" name="gp_id">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <button class="btn btn-primary btn-sm" style="margin-top: 14%">Submit</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                                <a type="submit" class="btn btn-success btn-sm" href="{{route('show-student-pending-fees',[$section_id,$grade_id])}}">Fees Pending</a>

                                                                                <a type="submit" class="btn btn-success btn-sm" href="{{route('show-all-student-pending-fees',$grade_id)}}">Show All</a>
                                                                            </div>


                                                            <div id="demoDW" class="table-responsive">
                                                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions" id="demoDT">
                                                                        <thead class="text-center">
                                                                        <tr>
                                                                            <th>Category <i class="fa fa-arrow-right"></i></th>
                                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                                @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                                                @endphp
                                                                                @php
                                                                                    $AssessmentCategoryClassSubjectLink  =  \App\models\AssessmentGradings\AssessmentCategoryClassSubjectLink::where([
/*  'acc_link_sub_cls_id' => $ass->id,*/
'ass_cat_id'  => $ass_cat->id,
'gr_period_id'  => $sinGP->id,
'section_id'    => $section_id
])->first(['weight','grade_scale_type']);
                                                                                @endphp
                                                                                @if($mycount>=0)
                                                                                    <th colspan="{{$mycount}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}
                                                                                        <br>
                                                                                        @if($AssessmentCategoryClassSubjectLink<>null) weight:  {{$AssessmentCategoryClassSubjectLink->weight}} @endif
                                                                                        &nbsp;&nbsp;&nbsp;
                                                                                        @if($AssessmentCategoryClassSubjectLink<>null) grade:  {{$AssessmentCategoryClassSubjectLink->grade_scale_type}} @endif
                                                                                    </th>
                                                                                @endif
                                                                            @endforeach
                                                                        </tr>
                                                                        <tr>
                                                                            <th>
                                                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                            </th>
                                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                @foreach($ass_cat->assess as $ass)

                                                                                    <th style="background-color: #f8e2a1">
                                                                                        <div class="row" {{--style="width: 157px"--}}>
                                                                                            <div class="col-6">

                                                                                                <span style="display:inline-block;">
                                                                                                    {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                                    {{--<br>
                                                                                        @if($assessment<>null) weight:  {{$assessment->weight}} @endif
                                                                                        &nbsp;&nbsp;&nbsp;
                                                                                        @if($assessment<>null) grade:  {{$assessment->grade_scale_type}} @endif--}}

                                                                                                </span>
                                                                                                <p>
                                                                                            </div>
                                                                                            <div class="col-6">
                                                                                                @php $grade_sta  =   \App\Services\MyHelper::getAssessmentGradeStatusNew($section_id,$ass->id,$sinGP->id);
  @endphp
                                                                                                @php
                                                                                                    $assessment  =  \App\models\AssessmentGradings\AssessmentClassSubjectLink::join('academic_link_subject_classes','academic_link_subject_classes.id','assessment_class_subject_links.acc_link_sub_cls_id')
            ->join('assessment_link_statuses','assessment_link_statuses.ass_link_id','assessment_class_subject_links.id')
            ->where([
            'assessment_class_subject_links.assessment_id' => $ass->id,
            'academic_link_subject_classes.display'        => 1,
            'academic_link_subject_classes.deleted_at'     => null,
            'assessment_class_subject_links.gr_period_id'  => $sinGP->id,
            'assessment_class_subject_links.deleted_at'    => null,
            'assessment_link_statuses.status'              => "closed",
            'assessment_class_subject_links.section_id'    => $section_id
            ])
            ->get(['assessment_class_subject_links.id','assessment_class_subject_links.published_by']);
                                                                                                @endphp
                                                                                                @if($assessment  !== null)

                                                                                                    @if($grade_sta == "Published")
                                                                                                        <span class="badge publishStatusbulk" data-ass="{{$ass->id}}" data-bs-toggle="modal" data-bs-target="#PublishModelNew" style="background-color: #f1a207" >Published</span>
                                                                                                        <span class="badge UnpublishStatusbulk" data-ass="{{$ass->id}}" data-gp="{{$sinGP->id}}" data-section="{{$section_id}}" style="background-color: #f1a207" >Unpublish</span>
                                                                                                        @else
                                                                                                        <span class="badge publishStatusbulk" data-bs-toggle="modal" data-ass="{{$ass->id}}" data-bs-target="#PublishModelNew" style="background-color: #f1a207" >Publish</span>
                                                                                                    @endif
                                                                                                @endif
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                    @php $count_ass++;@endphp

                                                                                @endforeach
                                                                            @endforeach

                                                                        </tr>
                                                                        </thead>
                                                                        <tbody class="text-center">
                                                                        @foreach($studentSubjects as $sub)
                                                                            <tr>
                                                                                {{--<th scope="row">{{$sub->subName}} [{{$sub->subject_type}}] <a class="tooltip-toggle" data-tooltip="View Grade Book" href="{{route('show-all-students-mark-allocation_new',[$section_id, $sub->subId, null, $sinGP->id])}}" ><i class="fa fa-location-arrow" aria-hidden="true"></i></a>--}}
                                                                                <th scope="row">{{$sub->name}} [{{$sub->subType}}] <a class="tooltip-toggle" data-tooltip="View Grade Book" href="{{route('show-all-students-mark-allocation_new',[$section_id, $sub->id, $sinGP->id])}}" ><i class="fa fa-location-arrow" aria-hidden="true"></i></a>
                                                                                    <a class="tooltip-toggle" data-tooltip="Attendance Sheet" href="{{route('students-attendance-sheet',[$section_id, $sub->id, $sinGP->id])}}" ><i class="fa fa-check-square-o" aria-hidden="true"></i></a>
                                                                                    <a class="tooltip-toggle" data-tooltip="Attendance Sheet" href="{{route('students-classwise-attendance-sheet',[$clas, $sub->id, $sinGP->id])}}" ><i class="fa fa-check" aria-hidden="true"></i></a>

                                                                                    @php
                                                                                        $subjectGPStatus  =   \App\Services\MyHelper::subjectGPStatus($section_id,$sub->id,$sinGP->id);

                                                                                    @endphp
                                                                                    @if($subjectGPStatus==1)
                                                                                        <p><span class="btn" onclick="gPCalculate('{{$section_id}}','{{$sub->id}}','{{$sinGP->id}}')">Close/Re-Close Subject</span></p>
                                                                                    @else

                                                                                    @endif

                                                                                </th>

                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        <td style="font-weight: bold">
                                                                                            @php $grade_status  =   \App\Services\MyHelper::getAssessmentGradeStatus($section_id,$sub->id,$ass->id,$sinGP->id);

$grade_status_students_count  =   \App\Services\MyHelper::getAssessmentGradeStatusStudentCount($section_id,$sub->id,$ass->id,$sinGP->id);

                                                                                            @endphp
                                                                                           {{-- @if($grade_status == "Re-open")
                                                                                                <span class="badge" style="background-color: #2eaf2e">{{$grade_status}}</span>
                                                                                            @else--}}
                                                                                            {{--@endif--}}
                                                                                            @php
                                                                                                $assessment  =  \App\models\AssessmentGradings\AssessmentClassSubjectLink::join('academic_link_subject_classes','academic_link_subject_classes.id','assessment_class_subject_links.acc_link_sub_cls_id')
->where(['assessment_class_subject_links.assessment_id' => $ass->id,'assessment_class_subject_links.gr_period_id' => $sinGP->id,'assessment_class_subject_links.section_id' => $section_id,'academic_link_subject_classes.subject_id' => $sub->id])->first(['assessment_class_subject_links.id','assessment_class_subject_links.max_point','assessment_class_subject_links.pass_point','assessment_class_subject_links.published_by','assessment_class_subject_links.published_at']);
if($assessment  !== null){
    $Linkstatus  =  \App\models\AssessmentGradings\AssessmentLinkStatus::where(['ass_link_id' => $assessment->id,])->latest()
                ->limit(1)
                ->first(['status']);
}

                                                                                            @endphp
                                                                                            @if($assessment  !== null)
                                                                                                @if($grade_status == "Published")
                                                                                                    <span  class="badge clsRecordStatus"  @if($Linkstatus  !== null) data-record="@if($Linkstatus->status  == "opened") closed  @elseif($Linkstatus->status  == "closed") opened @else closed @endif " @else data-record ="closed"  @endif data-link="{{$assessment->id}}" style="background-color: #0799d2">{{$grade_status}} {{$grade_status_students_count}}</span>
                                                                                                    <br>
                                                                                                    <span class="badge badge-pill badge-sm badge-success-light">{{Carbon\Carbon::parse($assessment->published_at)->format('d-m-Y')}},  {{Carbon\Carbon::parse($assessment->published_at)->format('g:iA')}}</span>

                                                                                                    <span class=" LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->id}}" data-record ="published"><i class="fa fa-calendar" style="color: blue"></i></span>
                                                                                                    <br>
                                                                                                    <span class="badge UnpublishStatus" data-link="{{$assessment->id}}" style="background-color: #f1a207" >Unpublish</span>
                                                                                                @elseif($grade_status == "Re-opened")
                                                                                                    <span  class="badge  clsRecordStatus"  @if($Linkstatus  !== null) data-record="@if($Linkstatus->status  == "opened") closed  @elseif($Linkstatus->status  == "closed") opened @else closed @endif " @else data-record ="closed"  @endif data-link="{{$assessment->id}}" style="background-color: #5ce83f">{{$grade_status}} {{$grade_status_students_count}}</span>
                                                                                                    @can('super-admin')

                                                                                                    <span class="fa fa-trash" style="color: red" onclick="deleteAllAssignmentValue('{{$assessment->id}}')"></span>
                                                                                                    @endcan
                                                                                                @elseif($grade_status == "Open")
                                                                                                    <span  class="badge  clsRecordStatus"  @if($Linkstatus  !== null) data-record="@if($Linkstatus->status  == "opened") closed  @elseif($Linkstatus->status  == "closed") opened @else closed @endif " @else data-record ="closed"  @endif data-link="{{$assessment->id}}" style="background-color: #5ce83f">{{$grade_status}} {{$grade_status_students_count}}</span>
                                                                                                    @can('super-admin')

                                                                                                    <span class="fa fa-trash" style="color: red" onclick="deleteAllAssignmentValue('{{$assessment->id}}')"></span>
                                                                                                    @endcan
                                                                                                @elseif($grade_status == "closed")
                                                                                                    <span  class="badge  clsRecordStatus"  @if($Linkstatus  !== null) data-record="@if($Linkstatus->status  == "opened") closed  @elseif($Linkstatus->status  == "closed") opened @else closed @endif " @else data-record ="closed"  @endif data-link="{{$assessment->id}}" style="background-color: red">{{$grade_status}} {{$grade_status_students_count}}</span>
                                                                                                    <span class="badge  LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->id}}" data-record ="published"  style="background-color: #f1a207" >Publish</span>

                                                                                                @endif
                                                                                                    <span  class="badge"   style="background-color: #ff6e24">Pass Mark:{{$assessment->pass_point}}/Max Mark:{{$assessment->max_point}}</span>
                                                                                                @endif
                                                                                        </td>
                                                                                        @php $count_ass++;@endphp
                                                                                    @endforeach
                                                                                @endforeach
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                        </div>
                                                    </div>



                                                @if($consolidate==1)
                                                    <div class="tab-pane fade" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                        <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>

                                                        <div class="table-responsive">
                                                            {{--    <table class="table table-bordered" style="width: 100%">--}}
                                                            <div data-role="page" id="pageone">
                                                                <div data-role="main" class="ui-content">
                                                                    {{--                                                                        <table data-role="table" data-mode="columntoggle" class="ui-responsive" id="myTable">--}}
                                                                    <table class="table table-bordered" style="width: 100%">
                                                                        <thead class="text-center">
                                                                        @php $i=1;@endphp
                                                                        <tr>
                                                                            <th data-priority="{{$i}}">Category <i class="fa fa-arrow-right"></i></th>
                                                                            @php $i++;@endphp
                                                                            @foreach($gradePeriods as $sinGP)
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $mycount    =   count($ass_cat->assess); @endphp
                                                                                    @if($mycount>=0)
                                                                                        <th data-priority="{{$i}}" colspan="1" style="text-align: center">{{$ass_cat->cat_name}}</th>
                                                                                        @php $i++;@endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                <th data-priority="{{$i}}" rowspan="2">Term Total</th>
                                                                                @php $i++;@endphp
                                                                            @endforeach
                                                                            <th data-priority="{{$i}}" rowspan="2">grand total</th>
                                                                            @php $i++;@endphp
                                                                        </tr>
                                                                        <tr>
                                                                            <th data-priority="{{$i}}">
                                                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                            </th>
                                                                            @php $i++;@endphp
                                                                            @foreach($gradePeriods as $sinGP)
                                                                                @php $term_total    =   0;@endphp
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        @php $i++;@endphp
                                                                                        @php $count_ass++;@endphp
                                                                                    @endforeach
                                                                                    @if($count_ass>=0)
                                                                                        <th data-priority="{{$i}}">Cat Total</th>
                                                                                        @php $i++;@endphp
                                                                                    @endif
                                                                                @endforeach
                                                                            @endforeach
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody class="text-center">
                                                                        @foreach($studentSubjects as $sub)
                                                                            @php $grand_total  =   0;@endphp
                                                                            <tr>
                                                                                <td>{{$sub->name}} [{{$sub->subType}}]</td>
                                                                                @foreach($gradePeriods as $sinGP)
                                                                                    @php $term_tot_check_A  =  0   ;@endphp
                                                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                                                        @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                        @foreach($ass_cat->assess as $ass)
                                                                                            @php $count_ass++;@endphp
                                                                                        @endforeach
                                                                                        @if($count_ass>=0)
                                                                                            @php
                                                                                                $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->id,$ass_cat->id,$sinGP->id,null,$gr_setup_id);
                                                                                                $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                            @endphp
                                                                                            <td>
                                                                                                <span>{{$cat_tot_check[0]}}</span>
                                                                                            </td>
                                                                                        @endif
                                                                                    @endforeach
                                                                                    <td>
                                                                                        @php
                                                                                            $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->id,$sinGP->id,null,$gr_setup_id);
                                                                                        @endphp
                                                                                        <span>
                                                                                                @php $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                                                $term_total =   $term_tot_check_A*($abiTrim/100);
                                                                                                $grand_total    +=  $term_tot_check_A*($abiTrim/100);
                                                                                                @endphp
                                                                                            {{$term_total}}

                                                                                            </span>
                                                                                    </td>
                                                                                @endforeach
                                                                                @if($grand_total!==0)
                                                                                    <td>
                                                                        <span>
                                                                            {{$grand_total}}
                                                                        </span>
                                                                                    </td>
                                                                                @else
                                                                                    <td class="text-center" style="background-color: lightgray">
                                                                        <span>
                                                                                X
                                                                        </span>
                                                                                    </td>
                                                                                @endif
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="PublishModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h4 class="modal-title col-12 text-center" style="color: black">Publish</h4>
                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                </button>
                                            </div>
                                            <form method="post" action="{{route('save-publish')}}">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="form-label text-success">Date</label>
                                                        <input type="datetime-local" class="form-control" name="date" required>
                                                    </div>
                                                    <label class="form-label">E.g 11/07/2023 11:23</label>
                                                </div>
                                                <div align="right" class="modal-footer">
                                                    <button type="submit" class="btn btn-primary" >Save</button>
                                                    <input type="hidden" name="link_id" id="link_id" value="">
                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="PublishModelNew" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h4 class="modal-title col-12 text-center" style="color: black">Publish</h4>
                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                </button>
                                            </div>
                                            <form method="post" action="{{route('save-publish-new')}}">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="form-label text-success">Date</label>
                                                        <input type="datetime-local" class="form-control" name="date" required>
                                                    </div>
                                                    <label class="form-label">E.g 11/07/2023 11:23</label>
                                                </div>
                                                <div align="right" class="modal-footer">
                                                    <button type="submit" class="btn btn-primary" >Save</button>
                                                    <input type="hidden" name="ass_id" id="ass_id" value="">
                                                    <input type="hidden" name="gp_id" value="{{$sinGP->id}}">
                                                    <input type="hidden" name="section_id" value="{{$section_id}}">
                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
<script>
    $('#clas').change(function () {
        var cid = $("#clas").val();
        var url = "retrieve-section";

        $.get(url, {ClasId  :  cid}, function (data) {
            $('#sectionNew').empty();
            // $('#subject').empty();
            $('#sectionNew').append('<option value="" selected disabled hidden>Select a Section</option>');
            $.each(data.allSection, function (index, sectionObj) {
                $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
            });
        })
    });

    $('#sectionNew').change(function () {
        var cid = $("#sectionNew").val();
        var url = "retrieve-section-details";

        $.get(url, {sectionId  :  cid}, function (data) {
            // $('#sectionNew').empty();
            $('#gradePeriod').empty();
            /*$.each(data.allSection, function (index, sectionObj) {
                $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
            });*/
            $('#gradePeriod').append('<option value="" selected disabled hidden>Select Grade Period</option>');
            $.each(data.grade_periods, function (index, subjectObj) {
                $('#gradePeriod').append('<option value="' + subjectObj.id + '">' + subjectObj.name +'</option>');
            });
            $('#subjectNew').empty();
            $('#subjectNew').append('<option value="" selected disabled hidden>Select Subject</option>');

            $.each(data.allSubjects, function (index, subjectObj) {
                $('#subjectNew').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>')
            });
        })
    });

    function gPCalculate(sec_id,sub_id,gp_id) {
        if (confirm('Do you want to Submit?')) {
            $.ajax({
                method: "post",
                url: "{{route('update-cat-and-gp-values')}}",
                dataType: "json",
                data: {
                    subject_id: sub_id,
                    section_id: sec_id,
                    gp_id: gp_id,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        console.log("Assessment grade save successfully......");
                        location.reload();
                    } else if (response.status == 'error') {
                        console.log('error....');
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })
        }
    }

    function sectionMasterClose(gp_id) {
        if (confirm('Do you want to Submit?')) {

            /*$.ajax({
                method: "post",
                url: "{{route('master-close-gp-values')}}",
                dataType: "json",
                data: {
                    section_id: '{{$section_id}}',
                    gp_id: gp_id,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        console.log("Master Close Section successfully......");
                        location.reload();
                    } else if (response.status == 'error') {
                        console.log('error....');
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })*/
        }
    }

    $('#classwise').click(function(){
        if($(this).is(":checked")){
            console.log("Checkbox is checked.");
            $('#divClasswise').prop('hidden',false);
        }
        else if($(this).is(":not(:checked)")){
            console.log("Checkbox is unchecked.");
            $('#divClasswise').prop('hidden',true);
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
    } catch (err) {
        console.log('catch data table error');
        console.log(err.message);
    }
    @if($show==1)
    $('.clsRecordStatus').click(function () {
        let link_id =   $(this).data('link');
        let record =   $(this).data('record');
        let status  =   null;

        if (record=="closed"){
            status  =   "close";
        }
        else if(record=="opened"){
            status  =   "re open";
        }
        console.log($(this).data('link'));
        console.log($(this).data('record'));
        if (confirm('Do you want to '+record+' the assessment?')){
            $.ajax({
                method      : "post",
                url         : "{{route('update-assessment-link-record')}}",
                dataType    : "json",
                data        : {
                    link_id    :   link_id,
                    status     : record,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend assessment status changed ")
                },
                success: function (response) {
                    if(response.status==='success'){
                        location.reload();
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

    });

    $('.UnpublishStatus').click(function () {
        let link_id =   $(this).data('link');

        console.log($(this).data('link'));

        if (confirm('Do you want to Unpublish?')){
            $.ajax({
                method      : "post",
                url         : "{{route('unpublish-assessment-link-record')}}",
                dataType    : "json",
                data        : {
                    link_id    :   link_id,
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend assessment status changed ")
                },
                success: function (response) {
                    if(response.status==='success'){
                        location.reload();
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

    });

    $('.UnpublishStatusbulk').click(function () {
        let ass_id =   $(this).data('ass');
        let gp_id =   $(this).data('gp');
        let section_id =   $(this).data('section');

        console.log(ass_id);

        if (confirm('Do you want to Unpublish?')){
            $.ajax({
                method      : "post",
                url         : "{{route('unpublish-assessment-link-record-bulk')}}",
                dataType    : "json",
                data        : {
                    ass_id        :   ass_id,
                    gp_id         :   gp_id,
                    section_id    :   section_id,
                    "_token"      :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend assessment status changed ")
                },
                success: function (response) {
                    if(response.status==='success'){
                        location.reload();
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

    });

    $('.LinkID').click(function () {
        let link_id =   $(this).data('link');
        $("#link_id").val(link_id);

    });

    function sectionGPCalculate(gp_id) {
        if(confirm('Do you want to Submit?')) {
            $.ajax({
                method: "post",
                url: "{{route('update-section-gp-values')}}",
                dataType: "json",
                data: {
                    section_id: '{{$section_id}}',
                    gp_id     : gp_id,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        console.log("GP save successfully......");
                        location.reload();
                    } else if (response.status == 'error') {
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })
        }
    }
    @endif

    function deleteAllAssignmentValue(linkId){
        console.log(linkId);
        Swal.fire({
            title: "Do you want to delete?",
            text: "You will not be able to recover this!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false,
            closeOnCancel: false
        }).then((result) => {
            if (result.isConfirmed) {
                 $.ajax({
                    method      : "DELETE",
                    url         : "{{route('delete-assessment-all-student-values')}}",
                    dataType    : "json",
                    data        : {
                        linkId    :  linkId,
                        "_token"        :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend to delete assessment")
                    },
                    success: function (response) {
                        if (response.status=="success"){
                            Swal.fire("Deleted", "success");
                            location.reload();
                        }
                        else {
                            Swal.fire("Error", response.message + " :)", "error");
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "Error in deleting :)", "error");
                    }
                })

            } else {
                Swal.fire("Cancelled", "Your data is safe :)", "error");
            }
        });

    }

    $('.publishStatusbulk').click(function () {
        var ass_id    =  $(this).data('ass');
        console.log(ass_id);

        $("#ass_id").val(ass_id);
    });
</script>
@endsection
