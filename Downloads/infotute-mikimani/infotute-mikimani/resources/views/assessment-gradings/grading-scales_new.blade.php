@extends('layouts_new.master')
@section('title')
    Grade Books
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
            width: 250px;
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
        input 				{
            font-size:18px;
            padding:10px 10px 0px 5px;
          /*  display:block;*/
            width:40px;
            border:none;
            border-bottom:1px solid #757575;
        }
        input:focus 		{ outline:none; }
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
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grade Book</li>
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
                        {{--   <div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}
                        <div class="box-body">
                            <div id="basicwizard">
                                <div class="tab-content box-body mt-0 b-0 mb-0">
                                    <!-- tavb grd_book starts -->
                                    @can('grade-book-write')
                                        <div class="tab-pane m-t-10" id="grd_book">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group clearfix">
                                                        <form id="myForm" action="{{route('show-all-students-mark-allocation')}}" method="post">
                                                            @csrf
                                                            <div class="row">
                                                                @if($show==1)
                                                                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                                                                        <div class="col-2">
                                                                            <div class="form-group" >
                                                                                <div id="abiCourseDiv" hidden>
                                                                                    <select name="course" id="course" class="form-control select2" style="width: 100%">
                                                                                        <option value="" selected disabled>Select Course</option>
                                                                                        @foreach($allCourses as $singleCourse)
                                                                                            <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                                <input type="checkbox" name="course" id="courseCheck">
                                                                                <label for="courseCheck">Course</label>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                    @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                                                        <div class="col-3" id="abiSpecialDiv" hidden>
                                                                            <div class="form-group">
                                                                                <select name="special" id="special" class="form-control select2" style="width: 100%">
                                                                                    <option value="" selected disabled>Select Specialization</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select name="clas" id="class_sec" required class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Class</option>
                                                                                @foreach($allClasses as $singleClass)
                                                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="sectionNew" name="section" class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Section</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="subjectNew" name="subject"  class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Subject</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    {{--                                                                    @if($gradeSettings->grade_period==1)--}}
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select id="gradePeriod" name="gradePeriod" required class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Grade Period</option>

                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    {{--                                                                    @endif--}}

                                                                @else
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select name="clas" id="class_sec" required class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Class</option>
                                                                                @foreach($allClasses as $singleClass)
                                                                                    <option value="{{$singleClass->id}}" @if($singleClass->id==$retrieveClassID->id) selected @endif>{{$singleClass->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="sectionNew" name="section" class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Section</option>
                                                                                @foreach($allClassSections as $singleSection)
                                                                                    <option value="{{$singleSection->id}}" @if($singleSection->id==$retrieveSubjectSectionID) selected @endif>{{$singleSection->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="subjectNew" name="subject"  class="form-control select2" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Subjects</option>
                                                                                @foreach($allSubjects as $singleSubject)
                                                                                    <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    @if(count($allGradePeriod)>0)
                                                                        <div class="col-2">
                                                                            <div class="form-group">
                                                                                <select id="gradePeriod" name="gradePeriod" required class="form-control select2" style="width: 100%">
                                                                                    <option value="" selected disabled hidden>Select Grade Period</option>
                                                                                    @foreach($allGradePeriod as $singleGradePeriod)
                                                                                        <option value="{{$singleGradePeriod->id}}" @if($selectedGradePeriod==$singleGradePeriod->id) selected @endif>{{$singleGradePeriod->name}}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                                    @if($show==0)
                                                                    <div class="col-md-2">
                                                                        <div class="form-group">
                                                                            <select class="form-control border-success select2 checkMeAbi"  name="assessment" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Assessment</option>
                                                                                @foreach($allAssessments_new as $assessments_new)
                                                                                    @foreach($assessments_new->Assess as $assessment_new)
                                                                                        <option value="{{$assessment_new->aID}}"   @if( $ass_id==$assessment_new->aID) selected @endif >{{$assessment_new->aName}}</option>
                                                                                    @endforeach
                                                                                @endforeach
                                                                                <option value="comment" @if($RequestAss == "comment") selected @endif>Comment</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    @endif
                                                                <div class="col-1">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <button type="submit" class="btn btn-primary" style="box-shadow: none;">Search</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @if($show==0)
                                                                        <div class="col-1">
                                                                            <div class="form-group">
                                                                                <div class="input-group">
                                                                                    <button type="submit" value="all" name="button" class="btn btn-sm btn-primary" style="box-shadow: none;">Show All</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <div class="input-group">
                                                                                @if($gpClsSubLk)
                                                                                    @if($gpClsSubLk->avg_grade==null)
                                                                                        <span @if($open==1)  disabled @else onclick="gPCalculate()" @endif class="btn btn-sm btn-primary" style="box-shadow: none;">Close GP</span>
                                                                                        @if($open==1)<span style="color: red">All Assessment(s) Not Closed</span>@endif
                                                                                    @else
                                                                                        <span @if($open==1)  disabled @else onclick="gPCalculate()" @endif class="btn btn-sm btn-primary" style="box-shadow: none;">Re-Close GP</span>
                                                                                        @if($open==1)<span style="color: red">All Assessment(s) Not Closed</span>@endif
                                                                                        AVG: {{$gpClsSubLk->avg_grade}}
                                                                                        <br>
                                                                                        Highest: {{$gpClsSubLk->highest_grade}}
                                                                                        <br>
                                                                                        Lowest: {{$gpClsSubLk->lowest_grade}}
                                                                                    @endif
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                {{-- <div class="col-2">
                                                                     <div class="form-check form-check-inline">
                                                                         <input class="form-check-input clsSearchByStudent" type="checkbox" id="check1" name="searchBy" value="students">
                                                                         <label class="text-success form-label" for="check1">Search By Student</label>
                                                                     </div>
                                                                 </div>--}}
                                                            </div>
                                                        </form>
                                                        {{--<form action="" method="get" id="searchByStudent" hidden>
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="">Unique Id/Student Name</label>
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <input type="text" name="unique_id" value="" class="form-control" required>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <button class="btn btn-primary" style="">Retrieve</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>--}}
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- table starts -->
                                            @if($show==0)
                                                {{--<div class="box-controls pull-right">
                                                    <label class="switch switch-border switch-success mt-2 p-1">
                                                        <input type="checkbox" id="custom-switch" class="enableEdit" name="enable">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description"></span>
                                                    </label>
                                                    <span class="margin-adjustment me-1">Enable Remark</span>
                                                </div>--}}
                                                <form method="POST" enctype="multipart/form-data" action="{{route('assessment-value-import',[$retrieveSubjectSectionID,$subID,$selectedGradePeriod,$retrieveClassID->id,"section"])}}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <input type="file" name="file" class="form-control">
                                                            <a href="{{route('grade-book-sample',[$retrieveSubjectSectionID,$subID,$selectedGradePeriod,$retrieveClassID->id, $gr_setup_id,'sample'])}}" style="font-weight: bold">Download sample</a>
                                                        </div>
                                                        <div class="col-4">
                                                            <button type="submit" class="btn btn-success btn-sm" style="margin-top: 1%">submit</button>
                                                        </div>
                                                        <div class="col-4">
                                                            <a href="{{route('grade-book-sample',[$retrieveSubjectSectionID,$subID,$selectedGradePeriod,$retrieveClassID->id, $gr_setup_id,"data"])}}" style="font-weight: bold"><i class="fa fa-download" style="font-size:24px;color:green"></i> Download Grade Book</a>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="row">
                                                    <div class="col-md-12 col-lg-12">
                                                        <div class="cardabi">
                                                            <div class="box-body">
                                                                <div align="right">
                                                                    <a class="btn btn-success btn-sm" href="{{route('students-classwise-grade-book',[$clas, $selectedGradePeriod, $subID])}}" >All Section</a>
                                                                </div>
                                                                <div class="table-responsive">
                                                                    <table id="grade_book_table" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                                                                        <thead>
                                                                        <tr>
                                                                            <th rowspan="2">Sl No.</th>
                                                                            <th rowspan="2">Roll No</th>
                                                                            <th rowspan="2">Unique Id</th>
                                                                            <th rowspan="2">Name</th>
                                                                            @if($gradeSettings->display_over_all_score==1)
                                                                                <th hidden>Overall</th>
                                                                            @endif
                                                                            @foreach($allAssessments as $assessments)
                                                                                <th class="text-center" colspan={{count($assessments->Ass)}}>{{$assessments->name}}
                                                                                    {{--{{$assessment->aName}}
                                                                                    <div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                                                                        <span class="box-bordered bg-primary-light tooltiptext">
                                                                                                <table width="100%">
                                                                                                    <tr>
                                                                                                        <td>Assessment Name</td>
                                                                                                        <td>{{$assessment->aName}}</td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td>Assessment Category</td>
                                                                                                        <td>{{$assessment->acName}}</td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td>Max Point</td>
                                                                                                        <td>{{$assessment->max_point}}</td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td>Pass Point</td>
                                                                                                        <td>{{$assessment->pass_point}}</td>
                                                                                                    </tr>
                                                                                                </table>
                                                                                            </span>
                                                                                    </div>--}}

                                                                                </th>

                                                                                <th rowspan="2">Cat Total</th>
                                                                            @endforeach

                                                                            @if($RequestAss == "comment")
                                                                            <th>Remark</th>
                                                                            @else
                                                                                <th rowspan="2">Sub Total</th>
                                                                                <th rowspan="2">Sub Remark</th>
                                                                            @endif
                                                                        </tr>
                                                                        <tr>
                                                                            @foreach($allAssessments as $assessments)
                                                                            @foreach($assessments->Ass as $assessment)
                                                                                <th>
                                                                                    <table>
                                                                                        <tr>
                                                                                            <td style="font-size: 13px"></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td class="text-success " style="font-size: 13px">
                                                                                                <small>
                                                                                                    @if($assessment->lk_ass_name==null)
                                                                                                        {{$assessment->aName}}
                                                                                                    @else
                                                                                                        {{$assessment->lk_ass_name}}
                                                                                                    @endif
                                                                                                </small>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td style="font-size: 13px"><small>Out Of {{$assessment->max_point}}</small></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td style="font-size: 13px"><small>Pass Point {{$assessment->pass_point}}</small></td>

                                                                                        </tr>

                                                                                    </table>
                                                                                </th>
                                                                            @endforeach
                                                                            @endforeach
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @php $sl=0; @endphp
                                                                        @if($checkSubject->subject_type == "Core"||$checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL")
                                                                            @foreach($details as $key=>$sfn)
                                                                                @php $sl++; @endphp
                                                                                <tr>
                                                                                    <td>{{$sl}}</td>
                                                                                    <td>{{$sfn['roll_number']}}</td>
                                                                                    <td>{{$sfn['id_no']}}</td>
                                                                                    <td>
                                                                                        <div class="avatar">
                                                                                            <img src="{{$sfn['photo_thumbnail']}}" alt="png">
                                                                                        </div>
                                                                                        <a href="{{route('stud-grade-book',[$sfn['id'],$currentSessionId])}}">{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</a></td>
                                                                                    {{--@if($gradeSettings->display_over_all_score  ==  1)
                                                                                        @if($gradeSettings->set_up_weighted_categories==1)
                                                                                            <td hidden>
                                                                                                @php $totalGrade=0; @endphp
                                                                                                @foreach($studentOverAllScore as $studentSingleScore)
                                                                                                    @if($studentSingleScore->student_id==$sln->student_id)
                                                                                                        @php $totalGrade=$totalGrade+$studentSingleScore->value; @endphp
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                <label id="studentSecuredAndTotal{{$sfn->student_id}}"></label>
                                                                                                <label id="studentTotal{{$sfn->student_id}}"></label>
                                                                                                <div class="tooltip1">
                                                                                                    <i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                                                                                    <span class="tooltiptext">
                                                                                                                    <table style="font-size: 13px;color: #0000FF" width="100%">
                                                                                                                       <th>Category</th>
                                                                                                                       <th>Score</th>
                                                                                    @php $totalWeight=0; @endphp
                                                                                                                        @foreach($allCategory as $singleCategory)
                                                                                                                            @if($gradeSettings->score_calculation_without_grade_entry==1)
                                                                                                                                @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                            @endif
                                                                                                                            @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                                @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                                                                                    @if($gradeSettings->score_calculation_without_grade_entry==0)
                                                                                                                                        @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                                    @endif
                                                                                                                                    <tr>
                                                                                                      <td>{{$singleCategory->name}}</td>
                                                                                                      <td>
                                                                                                          <span id="percentage-student-secure{{$sfn->student_id}}-{{$singleCategory->id}}"></span>
                                                                                                          /<span id="percentage-student{{$sfn->student_id}}-{{$singleCategory->id}}"></span>
                                                                                                      </td>
                                                                                                    </tr>
                                                                                                                                    @php break; @endphp
                                                                                                                                @endif
                                                                                                                            @endforeach
                                                                                                                        @endforeach

                                                                                                                        @php $totPercentage=0 @endphp

                                                                                                                        @foreach($allCategory as $singleCategory)
                                                                                                                            @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                                @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                                                                                    @php $totPercentage     =   $totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                    <script>
                                                                                                        var cId  =  '{{$singleCategory->id}}';
                                                                                                        var sId  =  '{{$sfn->student_id}}';
                                                                                                        var per  =  '{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                                                                                                        $('#percentage-student'+sId+"-"+cId).html(per);
                                                                                                </script>
                                                                                                                                    @php $allCategoryWeightPercentage[$singleCategory->id]      =   round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                    @php $allCategoryWiseTotal[$singleCategory->id]             =   0 @endphp
                                                                                                                                    @php $allCategoryWiseAssessmentTotal[$singleCategory->id]   =   0 @endphp

                                                                                                                                    @php break; @endphp
                                                                                                                                @endif
                                                                                                                            @endforeach
                                                                                                                        @endforeach
                                                                                                        <tr>
                                                                                                           <td>Total</td>
                                                                                                           <td><label id="percentage-tot-student{{$sfn->student_id}}" style="font-weight: bold"></label>/{{$totPercentage}}</td>
                                                                                                        </tr>

                                                                                                        </table>
                                                                                                                </span>
                                                                                                </div>
                                                                                            </td>
                                                                                        @elseif($gradeSettings->set_up_weighted_categories==0)
                                                                                            <td hidden>
                                                                                                 @php $totalGrade=0; @endphp
                                                                                                 @foreach($studentOverAllScore as $studentSingleScore)
                                                                                                     @if($studentSingleScore->student_id==$sln->student_id)
                                                                                                         @php $totalGrade    =   $totalGrade+$studentSingleScore->value; @endphp
                                                                                                     @endif
                                                                                                 @endforeach
                                                                                                <label id="studentSecuredAndTotal{{$sfn->student_id}}"></label>
                                                                                                <input type="text" class="field-name-disabled" size="3" id="studentTotal1{{$sfn->student_id}}" value=""
                                                                                                       name="studentTotal1{{$sfn->student_id}}" onblur="studentManualTotal(this,'{{$sfn->student_id}}','{{$subID}}')">
                                                                                                <label id="studentTotal{{$sfn->student_id}}" hidden></label>
                                                                                                <div class="tooltip1">
                                                                                                                <span class="tooltiptext">
                                                                @php $totalWeight   =   0; @endphp
                                                                                                                    @foreach($allCategory as $singleCategory)
                                                                                                                        @if($gradeSettings->score_calculation_without_grade_entry==1)
                                                                                                                            @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                        @endif
                                                                                                                        @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                            @if($singleCategory->id==$singleSubjectAssessment->acID)

                                                                                                                                @if($gradeSettings->score_calculation_without_grade_entry==0)
                                                                                                                                    @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                                @endif

                                                                                                                                @php break; @endphp
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                    @endforeach

                                                                                                                    @php $totPercentage=0 @endphp

                                                                                                                    @foreach($allCategory as $singleCategory)
                                                                                                                        @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                            @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                                                                                @php $totPercentage     =   $totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                <script>
                                                                                        var cId  =  '{{$singleCategory->id}}';
                                                                                        var sId  =  '{{$sfn->student_id}}';
                                                                                        var per  =  '{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                                                                                </script>
                                                                                                                                @php $allCategoryWeightPercentage[$singleCategory->id]      =   round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                @php $allCategoryWiseTotal[$singleCategory->id]             =   0 @endphp
                                                                                                                                @php $allCategoryWiseAssessmentTotal[$singleCategory->id]   =   0 @endphp

                                                                                                                                @php break; @endphp
                                                                                                                            @endif
                                                                                                                        @endforeach

                                                                                                                    @endforeach
                                                            </span>
                                                                                                </div>
                                                                                            </td>
                                                                                        @endif
                                                                                    @endif--}}
                                                                                    @php
                                                                                        $count_marks_obtain_sub = 0;
                                                                                        $count_pass_marks_sub = 0;
                                                                                    @endphp
                                                                                    @foreach($allAssessments as $ass_id=>$assessments)
                                                                                        @php  @endphp
                                                                                        {{--                                                                                    @foreach($allCategoryWeightPercentage as $singleCategoryID=>$singleCategoryWeightPercentage)
                                                                                                                                                                                @if($singleCategoryID==$assessment->acID)--}}
                                                                                    @php
                                                                                        $count_marks_obtain = 0;
                                                                                        $count_pass_marks = 0;
                                                                                    @endphp
                                                                                        @foreach($assessments->Ass as $assessment)
                                                                                            @php
                                                                                                $count_pass_marks = $count_pass_marks + $assessment->max_point;
                                                                                                $count_pass_marks_sub = $count_pass_marks_sub + $assessment->max_point;
                                                                                            @endphp
                                                                                        <td>
                                                                                            @php $check =   0; @endphp
                                                                                            @php $gradeValue =   0; @endphp

                                                                                            @php
                                                                                                $stdAssValue  = \App\Services\MyHelper::getAssessmentGradeNew($retrieveSubjectSectionID,$subID,$assessment->aID,$selectedGradePeriod,$sfn['id'],null,$assessment->acID)
                                                                                            @endphp
                                                                                            {{--                                                                                        {{dd($stdAssValue)}}--}}
                                                                                            {{--@foreach($allStudentsGradeValues as $singleStudentGradeValue)
                                                                                                @if(($singleStudentGradeValue->student_id==$sfn['id'])&&($assessment->aID==$singleStudentGradeValue->assessment_id)&&($singleStudentGradeValue->subject_id==$subID)&&($assessment->ass_link_id==$singleStudentGradeValue->link_id))

                                                                                                    --}}{{--@php $singleCatTot    =   round((($singleStudentGradeValue->value/$assessment->max_point)*$singleCategoryWeightPercentage),2); @endphp

                                                                                                    @php $allCategoryWiseTotal[$singleCategoryID]   =   $allCategoryWiseTotal[$singleCategoryID]+$singleCatTot; @endphp
                                                                                                    @php $allCategoryWiseAssessmentTotal[$singleCategoryID]   =   $allCategoryWiseAssessmentTotal[$singleCategoryID]+1; @endphp--}}{{--
                                                                                                    @can("grade-book-write")
                                                                                                        @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            @if($assessment->enable==false)
                                                                                                                @php $gradeValue =   $singleStudentGradeValue->value; @endphp
                                                                                                                @if($singleStudentGradeValue->abs<>1)
                                                                                                                <input type="text" id="setGrade" name="setGrade" value="{{$singleStudentGradeValue->value}}" style="width: 4em" @if($assessment->grade_scale_type<>"manual_entry") class="onlyNumeric" @endif size="2"  onblur="setGrade(this,'{{$sfn['id']}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->ass_link_id}}')" @if(!$assessment->record_enable) disabled @endif>
                                                                                                                @else
                                                                                                                    <span>ABS</span>
                                                                                                                @endif

                                                                                                            @else
                                                                                                                <span>{{$singleStudentGradeValue->value}}</span>
                                                                                                            @endif
                                                                                                        @else
                                                                                                            <span>{{$singleStudentGradeValue->value}}</span>

                                                                                                        @endif
                                                                                                    @else
                                                                                                        <span>{{$singleStudentGradeValue->value}}</span>
                                                                                                    @endcan
                                                                                                    @php $check     =   $sfn['id']; @endphp
                                                                                                    @if($assessment->grade_scale_type<>"manual_entry")
                                                                                                        @php $percent   =   $singleStudentGradeValue->value; @endphp
    --}}{{--                                                                                                    @php $percent   =   round((($singleStudentGradeValue->value/$assessment->max_point)*100),2) @endphp--}}{{--
                                                                                                    @else
                                                                                                        @php $percent   = "N/A" @endphp
                                                                                                    @endif
                                                                                                @endif
                                                                                            @endforeach--}}
                                                                                            {{--                                                                                        @if($check!=$sfn['id'])--}}
                                                                                            @can("grade-book-write")
                                                                                                @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    @if($assessment->enable==false)
                                                                                                        @if($stdAssValue[3]<>1)
                                                                                                            @if($stdAssValue[0]<>null)
                                                                                                            @php
                                                                                                                if (is_numeric($stdAssValue[0])){
                                                                                                                $count_marks_obtain = $count_marks_obtain + $stdAssValue[0];
                                                                                                             $count_marks_obtain_sub = $count_marks_obtain_sub + $stdAssValue[0];
                                                                                                             }
 @endphp
                                                                                                            @endif
                                                                                                            <input type="text" id="setGrade" name="setGrade" value="{{$stdAssValue[0]}}" style="width: 4em" @if($assessment->grade_scale_type<>"manual_entry") class="onlyNumeric" @endif size="2" onblur="setGrade(this,'{{$sfn['id']}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->ass_link_id}}')" @if(!$assessment->record_enable) disabled @endif>

                                                                                                            {{--                                                                                                        {{$stdAssValue[4]}}--}}
                                                                                                        @else
                                                                                                            ABS
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @else
                                                                                                    <span></span>
                                                                                                @endif
                                                                                            @else
                                                                                                <span></span>
                                                                                            @endcan
                                                                                            {{--@can("grade-book-value-delete")
                                                                                                @if(!in_array('grade-book-value-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                                                                            @if($stdAssValue[0]<>"")
                                                                                                <span class="fa fa-trash"  style="color: red" onclick="deleteAssignmentValue('{{$sfn['id']}}','{{$assessment->ass_link_id}}')"></span>
                                                                                            @else
                                                                                                <span class="badge badge-pill" id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></span>
                                                                                                <label id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></label>



                                                                                                <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                            @endif
                                                                                            <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" @if($stdAssValue[4]=="") hidden @endif>Fail</span>
                                                                                            @if($stdAssValue[2]<>"")
                                                                                                Rk:{{$stdAssValue[2]}} (Cont:{{$stdAssValue[1]}})
                                                                                            @endif

                                                                                            {{--@endif
                                                                                        @endcan--}}


                                                                                            {{--                                                                                        @endif--}}
                                                                                            {{--   /{{$assessment->max_point}}--}}

                                                                                            {{--                                                                                        @if($singleStudentGradeValue->abs<>1)--}}
                                                                                            {{--@if($assessment->grade_scale_type=="grade")
                                                                                                @php $flag  =   0; @endphp
                                                                                                @foreach($allGradesAndValues as $singleGrade)
                                                                                                    @if(($assessment->grade_scale_id==$singleGrade->id)&&($check==$sfn['id']))
                                                                                                        @if(($percent>=$singleGrade->min_value)&&($percent<=$singleGrade->max_value))
                                                                                                            <span class="badge badge-pill" style="background: {{$singleGrade->hex_color_value}}" id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}">{{$singleGrade->grade_letter}}

                                                                                                                </span>

                                                                                                            <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail1</span>

                                                                                                            @php $check     =       $sfn['id']; @endphp
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if($check!=$sfn['id'])
                                                                                                    <span class="badge badge-pill" id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></span>
                                                                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}"></label>
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" hidden>Fail2</span>
                                                                                                    <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                    <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>

                                                                                                @else
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail3</span>

                                                                                                @endif
                                                                                            @endif
                                                                                                                                                                                            {{$assessment->grade_scale_type}}{{$assessment->grade_scale_id}}

                                                                                            <br>
                                                                                            @if($assessment->grade_scale_type=="percentage")
                                                                                                @if($check==$sfn['id'])
                                                                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}">{{$percent}}%</label>
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>
                                                                                                @else
                                                                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></label>
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                    <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                    <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                @endif
                                                                                            @endif
                                                                                            @if($assessment->grade_scale_type=="manual_entry")
                                                                                                @if($check==$sfn->student_id)
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn->student_id}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>
                                                                                                @else
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn->student_id}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                @endif
                                                                                            @endif
                                                                                            @if($assessment->grade_scale_type=="actual_point")
                                                                                                @if($check==$sfn['id'])
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>
                                                                                                @else
                                                                                                    <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                    <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                    <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                @endif
                                                                                            @endif
                                                                                            @if($assessment->grade_scale_type=="manual_entry")
                                                                                                @if($check==$sfn['id'])
                                                                                                @else
                                                                                                    <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                    <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                @endif
                                                                                            @endif--}}
                                                                                            {{--                                                                                        @endif--}}
                                                                                        </td>
                                                                                        {{--@endif
                                                                                    @endforeach--}}
                                                                                        @endforeach
                                                                                        <td>@if($count_marks_obtain) <span style="font-size: 15px"><strong>{{$count_marks_obtain}}/{{$count_pass_marks}}</strong></span> @endif</td>
                                                                                    @endforeach
                                                                                    @php
                                                                                        $Sub_Remark = App\models\AcademicProcess\AcademicLinkSubjectClass::join('student_subject_remarks as ssr','ssr.link_sub_id','academic_link_subject_classes.id')->where([
                      'academic_link_subject_classes.acc_session_id' => $currentSessionId,
                      'academic_link_subject_classes.subject_id' => $subID,
                      'ssr.std_id' => $sfn['id'],
                      'ssr.gp_id' => $selectedGradePeriod,
                  ])->first(['ssr.*']);
                                                                                    @endphp

                                                                                    @if($RequestAss == "comment")
                                                                                    <td {{--class="elementcls_teacher"--}}>
                                                                                        @php
                                                                                            $remark = \App\Services\MyHelper::getStdSubRemark($selectedGradePeriod,$retrieveClassID->id,$subID,$sfn['id']);
                                                                                        @endphp
                                                                                        @php
                                                                                            $GP = \App\models\AssessmentGradings\GradePeriod::where([ 'acc_session_id' => $currentSessionId, 'id' => $selectedGradePeriod])->first();
if($GP){
$Remark = \App\models\AssessmentGradings\Remark::where([ 'acc_sess_id' => $currentSessionId,  'id' => $GP->sub_remark_id])->first();
}
if($Remark){
$RemarkElement = \App\models\AssessmentGradings\RemarkElement::where(['remark_id' => $Remark->id])->get();
}
                                                                                        @endphp
                                                                                        @if($GP->sub_remark_id <> null)
                                                                                            <div class="remark{{$sfn['id']}}">
                                                                                                <select class="form-control select2" onchange="updateRemark(this,'{{$sfn['id']}}')" style="width: 100%">
                                                                                                    <option value="" disabled selected>Select</option>
                                                                                                    @foreach($RemarkElement as $rem)
                                                                                                        <option value="{{$rem->name}}"  @if($remark[0] == $rem->name) selected @endif>{{$rem->name}}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        @else
                                                                                            <input type="text" class="form-control" onblur="stdSubjectRemark(this,'{{$sfn['id']}}')" value="{{$remark[0]}}" size="50"> Rank:{{$remark[2]}} Mark:{{$remark[1]}}
                                                                                        @endif
                                                                                      {{--  <div class="hideComment{{$sfn['id']}}" hidden>
                                                                                            <input type="text" class="form-control" onblur="stdSubjectRemark(this,'{{$sfn['id']}}')" value="{{$remark[0]}}" size="50"> Rank:{{$remark[2]}} Mark:{{$remark[1]}}
                                                                                        </div>--}}
                                                                                       {{-- @if($GP->sub_remark_id <> null)
                                                                                        <input type="button" class="show btn btn-xs btn-primary" value="manual" data-id="{{$sfn['id']}}" id="manual{{$sfn['id']}}">
                                                                                        @endif--}}
                                                                                    </td>
                                                                                    @else
                                                                                        <td>
                                                                                            @if($count_marks_obtain_sub) <span style="font-size: 15px"><strong>{{$count_marks_obtain_sub}}/{{$count_pass_marks_sub}}</strong></span> @endif
                                                                                        </td>
                                                                                        <td>
                                                                                            @if($Sub_Remark){{$Sub_Remark->result}}@endif
                                                                                        </td>
                                                                                    @endif
                                                                                </tr>
                                                                            @endforeach


                                                                            {{--@elseif ($checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL")
                                                                                @foreach($details as $sfn)
                                                                                    @foreach($elective as $ele)
                                                                                        @if($sfn['id']==$ele->student_id)
                                                                                            @php $sl++; @endphp
                                                                                            <tr>
                                                                                        <td>{{$sl}}</td>
                                                                                        <td>{{$sfn['roll_number']}}</td>
                                                                                        <td>{{$sfn['id_no']}}</td>
                                                                                        <td>
                                                                                            <div class="avatar">
                                                                                                <img src="{{$sfn['photo_thumbnail']}}" alt="png">
                                                                                            </div>
                                                                                            <a href="{{route('stud-grade-book',$sfn['id'])}}">{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</a></td>
                                                                                        --}}{{--@if($gradeSettings->display_over_all_score  ==  1)
                                                                                            @if($gradeSettings->set_up_weighted_categories==1)
                                                                                                <td hidden>
                                                                                                    @php $totalGrade=0; @endphp
                                                                                                    @foreach($studentOverAllScore as $studentSingleScore)
                                                                                                        @if($studentSingleScore->student_id==$sln->student_id)
                                                                                                            @php $totalGrade=$totalGrade+$studentSingleScore->value; @endphp
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                    <label id="studentSecuredAndTotal{{$sfn->student_id}}"></label>
                                                                                                    <label id="studentTotal{{$sfn->student_id}}"></label>
                                                                                                    <div class="tooltip1">
                                                                                                        <i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                                                                                        <span class="tooltiptext">
                                                                                                                        <table style="font-size: 13px;color: #0000FF" width="100%">
                                                                                                                           <th>Category</th>
                                                                                                                           <th>Score</th>
                                                                                        @php $totalWeight=0; @endphp
                                                                                                                            @foreach($allCategory as $singleCategory)
                                                                                                                                @if($gradeSettings->score_calculation_without_grade_entry==1)
                                                                                                                                    @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                                @endif
                                                                                                                                @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                                    @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                                                                                        @if($gradeSettings->score_calculation_without_grade_entry==0)
                                                                                                                                            @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                                        @endif
                                                                                                                                        <tr>
                                                                                                          <td>{{$singleCategory->name}}</td>
                                                                                                          <td>
                                                                                                              <span id="percentage-student-secure{{$sfn->student_id}}-{{$singleCategory->id}}"></span>
                                                                                                              /<span id="percentage-student{{$sfn->student_id}}-{{$singleCategory->id}}"></span>
                                                                                                          </td>
                                                                                                        </tr>
                                                                                                                                        @php break; @endphp
                                                                                                                                    @endif
                                                                                                                                @endforeach
                                                                                                                            @endforeach

                                                                                                                            @php $totPercentage=0 @endphp

                                                                                                                            @foreach($allCategory as $singleCategory)
                                                                                                                                @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                                    @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                                                                                        @php $totPercentage     =   $totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                        <script>
                                                                                                            var cId  =  '{{$singleCategory->id}}';
                                                                                                            var sId  =  '{{$sfn->student_id}}';
                                                                                                            var per  =  '{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                                                                                                            $('#percentage-student'+sId+"-"+cId).html(per);
                                                                                                    </script>
                                                                                                                                        @php $allCategoryWeightPercentage[$singleCategory->id]      =   round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                        @php $allCategoryWiseTotal[$singleCategory->id]             =   0 @endphp
                                                                                                                                        @php $allCategoryWiseAssessmentTotal[$singleCategory->id]   =   0 @endphp

                                                                                                                                        @php break; @endphp
                                                                                                                                    @endif
                                                                                                                                @endforeach
                                                                                                                            @endforeach
                                                                                                            <tr>
                                                                                                               <td>Total</td>
                                                                                                               <td><label id="percentage-tot-student{{$sfn->student_id}}" style="font-weight: bold"></label>/{{$totPercentage}}</td>
                                                                                                            </tr>

                                                                                                            </table>
                                                                                                                    </span>
                                                                                                    </div>
                                                                                                </td>
                                                                                            @elseif($gradeSettings->set_up_weighted_categories==0)
                                                                                                <td hidden>
                                                                                                     @php $totalGrade=0; @endphp
                                                                                                     @foreach($studentOverAllScore as $studentSingleScore)
                                                                                                         @if($studentSingleScore->student_id==$sln->student_id)
                                                                                                             @php $totalGrade    =   $totalGrade+$studentSingleScore->value; @endphp
                                                                                                         @endif
                                                                                                     @endforeach
                                                                                                    <label id="studentSecuredAndTotal{{$sfn->student_id}}"></label>
                                                                                                    <input type="text" class="field-name-disabled" size="3" id="studentTotal1{{$sfn->student_id}}" value=""
                                                                                                           name="studentTotal1{{$sfn->student_id}}" onblur="studentManualTotal(this,'{{$sfn->student_id}}','{{$subID}}')">
                                                                                                    <label id="studentTotal{{$sfn->student_id}}" hidden></label>
                                                                                                    <div class="tooltip1">
                                                                                                                    <span class="tooltiptext">
                                                                    @php $totalWeight   =   0; @endphp
                                                                                                                        @foreach($allCategory as $singleCategory)
                                                                                                                            @if($gradeSettings->score_calculation_without_grade_entry==1)
                                                                                                                                @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                            @endif
                                                                                                                            @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                                @if($singleCategory->id==$singleSubjectAssessment->acID)

                                                                                                                                    @if($gradeSettings->score_calculation_without_grade_entry==0)
                                                                                                                                        @php $totalWeight   =   $totalWeight    +   $singleCategory->weight; @endphp
                                                                                                                                    @endif

                                                                                                                                    @php break; @endphp
                                                                                                                                @endif
                                                                                                                            @endforeach
                                                                                                                        @endforeach

                                                                                                                        @php $totPercentage=0 @endphp

                                                                                                                        @foreach($allCategory as $singleCategory)
                                                                                                                            @foreach($allAssessments as $singleSubjectAssessment)
                                                                                                                                @if($singleCategory->id==$singleSubjectAssessment->acID)
                                                                                                                                    @php $totPercentage     =   $totPercentage+round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                    <script>
                                                                                            var cId  =  '{{$singleCategory->id}}';
                                                                                            var sId  =  '{{$sfn->student_id}}';
                                                                                            var per  =  '{{round(($singleCategory->weight/$totalWeight)*100,2)}}';
                                                                                    </script>
                                                                                                                                    @php $allCategoryWeightPercentage[$singleCategory->id]      =   round(($singleCategory->weight/$totalWeight)*100,2) @endphp
                                                                                                                                    @php $allCategoryWiseTotal[$singleCategory->id]             =   0 @endphp
                                                                                                                                    @php $allCategoryWiseAssessmentTotal[$singleCategory->id]   =   0 @endphp

                                                                                                                                    @php break; @endphp
                                                                                                                                @endif
                                                                                                                            @endforeach

                                                                                                                        @endforeach
                                                                </span>
                                                                                                    </div>
                                                                                                </td>
                                                                                            @endif
                                                                                        @endif--}}{{--

                                                                                        @foreach($allAssessments as $assessment)
                                                                                            --}}{{--                                                                                    @foreach($allCategoryWeightPercentage as $singleCategoryID=>$singleCategoryWeightPercentage)
                                                                                                                                                                                    @if($singleCategoryID==$assessment->acID)--}}{{--
                                                                                            <td>
                                                                                                @php $check =   0; @endphp
                                                                                                @php $gradeValue =   0; @endphp
                                                                                                @foreach($allStudentsGradeValues as $singleStudentGradeValue)
                                                                                                    @if(($singleStudentGradeValue->student_id==$sfn['id'])&&($assessment->aID==$singleStudentGradeValue->assessment_id)&&($singleStudentGradeValue->subject_id==$subID)&&($assessment->ass_link_id==$singleStudentGradeValue->link_id))

                                                                                                        --}}{{--@php $singleCatTot    =   round((($singleStudentGradeValue->value/$assessment->max_point)*$singleCategoryWeightPercentage),2); @endphp

                                                                                                        @php $allCategoryWiseTotal[$singleCategoryID]   =   $allCategoryWiseTotal[$singleCategoryID]+$singleCatTot; @endphp
                                                                                                        @php $allCategoryWiseAssessmentTotal[$singleCategoryID]   =   $allCategoryWiseAssessmentTotal[$singleCategoryID]+1; @endphp--}}{{--
                                                                                                        @can("grade-book-write")
                                                                                                            @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                @if($assessment->enable==false)
                                                                                                                    @php $gradeValue =   $singleStudentGradeValue->value; @endphp
                                                                                                                    <input type="text" id="setGrade" name="setGrade" value="{{$singleStudentGradeValue->value}}" style="width: 4em" @if($assessment->grade_scale_type<>"manual_entry") class="onlyNumeric" @endif size="2"  onblur="setGrade(this,'{{$sfn['id']}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->ass_link_id}}')" @if(!$assessment->record_enable) disabled @endif>
                                                                                                                    @can("grade-book-value-delete")
                                                                                                                        @if(!in_array('grade-book-value-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                            <span class="fa fa-trash"  style="color: red" onclick="deleteAssignmentValue('{{$sfn['id']}}','{{$assessment->ass_link_id}}')"></span>
                                                                                                                        @endif
                                                                                                                    @endcan
                                                                                                                @else
                                                                                                                    <span>{{$singleStudentGradeValue->value}}</span>
                                                                                                                @endif
                                                                                                            @else
                                                                                                                <span>{{$singleStudentGradeValue->value}}</span>

                                                                                                            @endif
                                                                                                        @else
                                                                                                            <span>{{$singleStudentGradeValue->value}}</span>
                                                                                                        @endcan
                                                                                                        @php $check     =   $sfn['id']; @endphp
                                                                                                        @if($assessment->grade_scale_type<>"manual_entry")
                                                                                                            @php $percent   =   round((($singleStudentGradeValue->value/$assessment->max_point)*100),2) @endphp
                                                                                                        @else
                                                                                                            @php $percent   = "N/A" @endphp
                                                                                                        @endif
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if($check!=$sfn['id'])
                                                                                                    @can("grade-book-write")
                                                                                                        @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            @if($assessment->enable==false)
                                                                                                                <input type="text" id="setGrade" name="setGrade" value="" style="width: 4em" @if($assessment->grade_scale_type<>"manual_entry") class="onlyNumeric" @endif size="2" onblur="setGrade(this,'{{$sfn['id']}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->ass_link_id}}')" @if(!$assessment->record_enable) disabled @endif>
                                                                                                            @endif
                                                                                                        @else
                                                                                                            <span></span>
                                                                                                        @endif
                                                                                                    @else
                                                                                                        <span></span>
                                                                                                    @endcan
                                                                                                @endif
                                                                                                --}}{{--   /{{$assessment->max_point}}--}}{{--


                                                                                                @if($assessment->grade_scale_type=="grade")
                                                                                                    @php $flag  =   0; @endphp
                                                                                                    @foreach($allGradesAndValues as $singleGrade)
                                                                                                        @if(($assessment->grade_scale_id==$singleGrade->id)&&($check==$sfn['id']))
                                                                                                            @if(($percent>=$singleGrade->min_value)&&($percent<=$singleGrade->max_value))
                                                                                                                <span class="badge badge-pill" style="background: {{$singleGrade->hex_color_value}}" id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}">{{$singleGrade->grade_letter}}

                                                                                                                    </span>

                                                                                                                <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>

                                                                                                                @php $check     =       $sfn['id']; @endphp
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                    @if($check!=$sfn['id'])
                                                                                                        <span class="badge badge-pill" id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></span>
                                                                                                        --}}{{--<label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}"></label>--}}{{--
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                        <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                        <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                    @else
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>

                                                                                                    @endif
                                                                                                @endif
                                                                                                --}}{{--                                                                                                {{$assessment->grade_scale_type}}{{$assessment->grade_scale_id}}--}}{{--

                                                                                                --}}{{--<br>--}}{{--
                                                                                                @if($assessment->grade_scale_type=="percentage")
                                                                                                    @if($check==$sfn['id'])
                                                                                                        <label id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}">{{$percent}}%</label>
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>
                                                                                                    @else
                                                                                                        <label id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></label>
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                        <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                        <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                    @endif
                                                                                                @endif
                                                                                                --}}{{--@if($assessment->grade_scale_type=="manual_entry")
                                                                                                    @if($check==$sfn->student_id)
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn->student_id}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>
                                                                                                    @else
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn->student_id}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                    @endif
                                                                                                @endif--}}{{--
                                                                                                @if($assessment->grade_scale_type=="actual_point")
                                                                                                    @if($check==$sfn['id'])
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red"  @if($gradeValue>=$assessment->pass_point) hidden @endif>Fail</span>
                                                                                                    @else
                                                                                                        <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" hidden>Fail</span>
                                                                                                        <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                        <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                    @endif
                                                                                                @endif
                                                                                                @if($assessment->grade_scale_type=="manual_entry")
                                                                                                    @if($check==$sfn['id'])
                                                                                                    @else
                                                                                                        <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->ass_link_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                                        <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                                    @endif
                                                                                                @endif
                                                                                            </td>
                                                                                            --}}{{--@endif
                                                                                        @endforeach--}}{{--
                                                                                        @endforeach
                                                                                        <td>
                                                                                            <input type="text" class="form-control" onblur="stdSubjectRemark(this,'{{$sfn['id']}}')">
                                                                                        </td>
                                                                                    </tr>
                                                                                        @endif
                                                                                @endforeach
                                                                                @endforeach--}}
                                                                        @endif
                                                                        </tbody>
                                                                        <tfoot>
                                                                        <tr>
                                                                            <th ></th>
                                                                            <th ></th>
                                                                            <th ></th>
                                                                            @if($gradeSettings->display_over_all_score==1)
                                                                                <td hidden></td>
                                                                            @endif
                                                                            <td ></td>
                                                                            @foreach($allAssessments as $assessments)
                                                                                @foreach($assessments->Ass as $assessment)
                                                                                <td>
                                                                                    @if($assessment->avg_grade<>null)
                                                                                        AVG: {{$assessment->avg_grade}}
                                                                                        <br>
                                                                                        Highest: {{$assessment->highest_grade}}
                                                                                        <br>
                                                                                        Lowest: {{$assessment->lowest_grade}}
                                                                                    @endif
                                                                                    <a href="{{route('display-assessment-graph',[$assessment->aID,$retrieveClassID,$retrieveSubjectSectionID,$subID])}}"> <small>Graph</small></a>
                                                                                    <br>
                                                                                    {{$assessment->aName}} [@if($assessment->record_enable) <span style="color: green">Open</span> @else <span style="color: red">Closed</span> @endif]
                                                                                    @if($assessment->record_enable)
                                                                                        <span style="color: #ffffff;display: block;width: 65px" class="btn btn-danger btn-sm clsRecordStatus" data-record="closed" data-link="{{$assessment->ass_link_id}}">Close</span>
                                                                                        <div>
                                                                                            <button class="btn btn-success btn-sm  LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->ass_link_id}}"disabled style="margin-top: 2%" >Publish</button>
                                                                                        </div>
                                                                                        @can("grade-book-value-delete")
                                                                                            @if(!in_array('grade-book-value-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                <span class="fa fa-trash" style="color: red" onclick="deleteAllAssignmentValue('{{$assessment->ass_link_id}}')"></span>
                                                                                            @endif
                                                                                        @endcan
                                                                                    @else
                                                                                        <span style="color: #ffffff;display: block;width: 92px; background-color: #15fc15" class="btn btn-sm clsRecordStatus" data-record="opened" data-link="{{$assessment->ass_link_id}}">Re-Open</span>
                                                                                        <div>
                                                                                            @if($assessment->published_by!==null)
                                                                                                <button class="btn btn-success btn-sm  LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->ass_link_id}}" style="margin-top: 2%">Published</button>
                                                                                                <br>
                                                                                                <span class="badge badge-pill badge-sm badge-success-light">{{Carbon\Carbon::parse($assessment->published_at)->format('d-m-Y')}},  {{Carbon\Carbon::parse($assessment->published_at)->format('g:iA')}}</span>
                                                                                                <span class=" LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->ass_link_id}}" ><i class="fa fa-calendar" style="color: blue"></i></span>
                                                                                                <br>
                                                                                                <span class="badge UnpublishStatus" data-link="{{$assessment->ass_link_id}}" style="background-color: #f1a207" >Unpublish</span>
                                                                                            @else
                                                                                                <button class="btn btn-success btn-sm  LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->ass_link_id}} "style="margin-top: 2%" >Publish</button>
                                                                                            @endif
                                                                                        </div>
                                                                                    @endif
                                                                                    @if($assessment->carry_type_id !== null)
                                                                                        <br>
                                                                                        <button class="btn btn-sm btn-round clsCarry" style="background-color: #fdbf0e" data-link="{{$assessment->ass_link_id}}">generate carry forward</button>
                                                                                    @endif

                                                                                </td>
                                                                                @endforeach
                                                                                    <td></td>
                                                                            @endforeach

                                                                            @if($RequestAss == "comment")
                                                                            <td {{--class="elementcls_teacher"--}}>
                                                                                @if($gpClsSubLk)
                                                                                    AVG: {{$gpClsSubLk->avg_grade}}<br>
                                                                                    Highest: {{$gpClsSubLk->highest_grade}}<br>
                                                                                    Lowest: {{$gpClsSubLk->lowest_grade}}
                                                                                @endif
                                                                            </td>
                                                                            @else
                                                                                <td></td>
                                                                                <td></td>
                                                                            @endif
                                                                        </tr>
                                                                        </tfoot>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                        @endif
                                        <!-- table ends -->
                                        </div>
                                    @endcan

                                <!-- tavb grd_book ends -->


                                    <!-- tavb ass starts -->
                                    <div class="tab-pane m-t-10" id="ass">
                                        @can('assessments-write')
                                            <div class="row">
                                                <div class="col-md-12 mx-0 px-0" style="">
                                                    <div class="col-md-3 float-right">
                                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAssessment">Add Assessment</a>
                                                    </div>
                                                </div>
                                            </div>
                                    @endcan


                                    <!-- table starts -->
                                    {{--<div class="row">
                                        <div class="col-md-12 col-lg-12">
                                            <div class="cardabi">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table id="ass_table" class="table card-table table-vcenter text-nowrap data-table">
                                                            <thead>
                                                            <tr>
                                                                <th class="wd-15p">Sl No.</th>
                                                                <th class="wd-20p">Assessment Category</th>
                                                                <th class="wd-15p">Assessment Name</th>
                                                                <th class="wd-15p">Applied To</th>
                                                                <th class="wd-15p">Scale Type</th>
                                                                <th class="wd-15p">Count in Overall</th>
                                                                <th class="wd-15p">Status</th>
                                                                <th class="wd-15p">Actions</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @php $sl=0 @endphp
                                                            @foreach($allAssessment as $singleAssessment)
                                                                @php $sl++ @endphp

                                                                <tr id="assessment{{$singleAssessment->aID}}">
                                                                    <td>{{$sl}}</td>
                                                                    <td>{{$singleAssessment->acName}}</td>
                                                                    <td>{{$singleAssessment->aName}}</td>
                                                                    <td>
                                                                        {{$singleAssessment->applies_to}}
                                                                    </td>
                                                                    <td>{{$singleAssessment->grade_scale_type}}</td>
                                                                    <td>
                                                                        @if(($singleAssessment->overall_count)==0)
                                                                            No
                                                                        @elseif(($singleAssessment->overall_count)==1)
                                                                            yes
                                                                        @endif
                                                                    </td>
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
                                                                                    <i class="fa fa-eye-slash" style="color: #4FC3F7" id="status0{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})"></i>
                                                                                    <i class="fa fa-eye" hidden id="status1{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})" style="color: #4FC3F7"></i>
                                                                                @elseif(($singleAssessment->published)==1)
                                                                                    <i class="fa fa-eye-slash" hidden style="color: #4FC3F7" id="status0{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})"></i>
                                                                                    <i class="fa fa-eye" id="status1{{$singleAssessment->aID}}" onclick="updateStatus({{$singleAssessment->aID}})" style="color: #4FC3F7"></i>
                                                                                @endif

                                                                                <i class="fa fa-info-circle retAssCls" style="color:blue;padding-left: 7px" data-myass="{{$singleAssessment->aID}}" data-toggle="modal" data-target="#viewAssessment"></i>
                                                                                @if(!\App\Services\MyHelper::checkAssessAllotted($singleAssessment->aID))
                                                                                    <i class="fa fa-edit retAssCls" style="color:blue;padding-left: 7px" data-myass="{{$singleAssessment->aID}}" data-toggle="modal" data-target="#editAssessment"></i>
                                                                                    <i class="fa fa-trash-o" style="color:red;padding-left: 7px" onclick="deleteAssessment({{$singleAssessment->aID}})"></i>
                                                                                @endif


                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                </tr>

                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}
                                    <!-- table ends -->
                                    </div>
                                    <!-- tab ass ends -->


                                    <!-- tab grd_setup starts-->
                                    @can('grade-setup-write')
                                        {{--                                        <div class="tab-pane m-t-10" id="grd_setup">--}}
                                        {{--                                            --}}{{-- first row starts--}}
                                        {{--                                            <div class="row">--}}
                                        {{--                                                <div class="col-md-12  col-xl-6">--}}
                                        {{--                                                    <div class="card">--}}
                                        {{--                                                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}
                                        {{--                                                        <div class="card-header">--}}
                                        {{--                                                            <div class="row">--}}
                                        {{--                                                                <div class="col-md-6 col-sm-6">--}}
                                        {{--                                                                    <h3 class="card-title">Assessment Categories</h3>--}}
                                        {{--                                                                </div>--}}
                                        {{--                                                                <div class="col-md-6 col-sm-6" align="right">--}}
                                        {{--                                                                    <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#newCategoryModal">Add Category</a>--}}
                                        {{--                                                                </div>--}}
                                        {{--                                                            </div>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                        <div class="card-body" style="min-height: 460px">--}}
                                        {{--                                                            <div class="table-responsive table-wrapper-scroll-y my-custom-scrollbar" style="height: 350px">--}}
                                        {{--                                                                <table class="table card-table table-vcenter text-nowrap">--}}
                                        {{--                                                                    <thead style="text-align:center" >--}}
                                        {{--                                                                    <tr>--}}
                                        {{--                                                                        <th>Sl</th>--}}
                                        {{--                                                                        <th>Category Name</th>--}}
                                        {{--                                                                        <th>Action</th>--}}

                                        {{--                                                                    </tr>--}}
                                        {{--                                                                    </thead>--}}
                                        {{--                                                                    <tbody style="text-align:center">--}}
                                        {{--                                                                    @php $sl=0; @endphp--}}
                                        {{--                                                                    @foreach($allCategory as $singleCategory)--}}
                                        {{--                                                                        @php $sl++; @endphp--}}
                                        {{--                                                                        <tr id="category{{$singleCategory->id}}">--}}
                                        {{--                                                                            <th scope="row">{{$sl}}</th>--}}
                                        {{--                                                                            <td>--}}
                                        {{--                                                                                @can('gradings-write')--}}
                                        {{--                                                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                        <input type="text" class="field-name-disabled" value="{{$singleCategory->name}}" onblur="changeCategoryName(this,'{{$singleCategory->id}}')">--}}
                                        {{--                                                                                    @else--}}
                                        {{--                                                                                        <span>{{$singleCategory->name}}</span>--}}
                                        {{--                                                                                    @endif--}}
                                        {{--                                                                                @else--}}
                                        {{--                                                                                    <span>{{$singleCategory->name}}</span>--}}
                                        {{--                                                                                @endcan--}}
                                        {{--                                                                            </td>--}}
                                        {{--                                                                            <td>--}}
                                        {{--                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                    @can('gradings-write')--}}
                                        {{--                                                                                        @if(!\App\Services\MyHelper::checkAssessCategory($singleCategory->id))--}}
                                        {{--                                                                                            <i class="fa fa-trash-o" style="color: red;" aria-hidden="true" onclick="deleteCategory({{$singleCategory->id}})"></i>--}}
                                        {{--                                                                                        @endif--}}
                                        {{--                                                                                    @endcan--}}
                                        {{--                                                                                @endif--}}
                                        {{--                                                                            </td>--}}
                                        {{--                                                                        </tr>--}}
                                        {{--                                                                    @endforeach--}}
                                        {{--                                                                    </tbody>--}}
                                        {{--                                                                </table>--}}
                                        {{--                                                            </div>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                    </div>--}}
                                        {{--                                                </div>--}}


                                        {{--                                                <!-- div2 -->--}}
                                        {{--                                                <div class="col-md-12  col-xl-6">--}}
                                        {{--                                                    <div class="card">--}}
                                        {{--                                                        <div class="card-status bg-red br-tr-7 br-tl-7"></div>--}}
                                        {{--                                                        <div class="card-header">--}}
                                        {{--                                                            <h3 class="card-title">Grading Scales</h3>--}}
                                        {{--                                                        </div>--}}


                                        {{--                                                        <div class="card-body" style="min-height: 460px" >--}}

                                        {{--                                                            <div id="basicwizard" class="border pt-0">--}}
                                        {{--                                                                <ul class="nav nav-tabs nav-justified">--}}
                                        {{--                                                                    <li class="nav-item"><a href="#grade" data-toggle="tab" class="nav-link font-bold active show">Grade</a></li>--}}
                                        {{--                                                                    <li class="nav-item"><a href="#percentage" data-toggle="tab" class="nav-link font-bold">Percentage</a></li>--}}
                                        {{--                                                                    <li class="nav-item"><a href="#actual" data-toggle="tab" class="nav-link font-bold">Actual Points</a></li>--}}
                                        {{--                                                                    <li class="nav-item"><a href="#manual" data-toggle="tab" class="nav-link font-bold">Manual Entry</a></li>--}}
                                        {{--                                                                </ul>--}}
                                        {{--                                                                <div class="tab-content card-body mt-3 b-0 mb-0">--}}
                                        {{--                                                                    --}}{{-- grade starts--}}
                                        {{--                                                                    <div class="tab-pane m-t-10 fade active show" id="grade">--}}
                                        {{--                                                                        <div class="row">--}}
                                        {{--                                                                            <div class="col-md-12 col-lg-12">--}}
                                        {{--                                                                                <div class="row">--}}
                                        {{--                                                                                    <div class="col-sm-12"  style="text-align:right">--}}
                                        {{--                                                                                        <i class="fa fa-plus" aria-hidden="true" data-toggle="modal" data-target="#newGradeModal" style="color: red"> Add Grade </i>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                </div>--}}

                                        {{--                                                                                <div class="card-body">--}}
                                        {{--                                                                                    <div class="table-responsive table-wrapper-scroll-y my-custom-scrollbar" >--}}
                                        {{--                                                                                        <table class="table card-table table-vcenter text-nowrap">--}}
                                        {{--                                                                                            <thead style="text-align:center" >--}}
                                        {{--                                                                                            <tr>--}}
                                        {{--                                                                                                <th>Sl</th>--}}
                                        {{--                                                                                                <th>Name</th>--}}
                                        {{--                                                                                                <th>Action</th>--}}
                                        {{--                                                                                            </tr>--}}
                                        {{--                                                                                            </thead>--}}
                                        {{--                                                                                            <tbody style="text-align:center">--}}
                                        {{--                                                                                            @php $sl=0; @endphp--}}
                                        {{--                                                                                            @foreach($allGrades as $singleGrade)--}}
                                        {{--                                                                                                @php $sl++; @endphp--}}
                                        {{--                                                                                                <tr id="grade{{$singleGrade->id}}">--}}
                                        {{--                                                                                                    <th scope="row">{{$sl}}</th>--}}
                                        {{--                                                                                                    <td>--}}
                                        {{--                                                                                                        @can('gradings-write')--}}
                                        {{--                                                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                                                <input type="text" value="{{$singleGrade->name}}" class="field-name-disabled" onblur="updateGradeName(this,'{{$singleGrade->id}}')">--}}
                                        {{--                                                                                                            @else--}}
                                        {{--                                                                                                                <span>{{$singleGrade->name}}</span>--}}
                                        {{--                                                                                                            @endif--}}
                                        {{--                                                                                                        @else--}}
                                        {{--                                                                                                            <span>{{$singleGrade->name}}</span>--}}
                                        {{--                                                                                                        @endcan--}}
                                        {{--                                                                                                    </td>--}}
                                        {{--                                                                                                    <td>--}}
                                        {{--                                                                                                        <i class="fa fa-eye" data-toggle="modal" data-target="#gradeViewModal" onclick="viewGrade({{$singleGrade->id}})"></i>--}}
                                        {{--                                                                                                        @can('gradings-write')--}}
                                        {{--                                                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                                                @if(!\App\Services\MyHelper::checkAssessGrade($singleGrade->id))--}}
                                        {{--                                                                                                                    <i class="fa fa-pencil" style="color: #0b7ec4" data-toggle="modal" data-target="#gradeEditModal" aria-hidden="true" onclick="editGrade({{$singleGrade->id}})"></i>--}}
                                        {{--                                                                                                                    <i class="fa fa-trash-o" style="color: red" aria-hidden="true" onclick="deleteGrade({{$singleGrade->id}})"></i>--}}
                                        {{--                                                                                                                @endif--}}
                                        {{--                                                                                                            @endif--}}
                                        {{--                                                                                                        @endcan--}}
                                        {{--                                                                                                    </td>--}}
                                        {{--                                                                                                </tr>--}}
                                        {{--                                                                                            @endforeach--}}
                                        {{--                                                                                            </tbody>--}}
                                        {{--                                                                                        </table>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                </div>--}}
                                        {{--                                                                            </div>--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                    --}}{{-- grade ends   --}}


                                        {{--                                                                    --}}{{-- percentage start --}}
                                        {{--                                                                    <div class="tab-pane m-t-10 fade" id="percentage">--}}
                                        {{--                                                                        <div class="row">--}}
                                        {{--                                                                            <div class="col-md-12 col-lg-12">--}}
                                        {{--                                                                                <div class="card-body">--}}
                                        {{--                                                                                    <p>This type enables entering obtained score/points and will display that actual score/points.  </p>--}}

                                        {{--                                                                                </div>--}}
                                        {{--                                                                            </div>--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                    --}}{{--  percentage ends --}}


                                        {{--                                                                    --}}{{-- actual points start--}}
                                        {{--                                                                    <div class="tab-pane m-t-10 fade" id="actual">--}}
                                        {{--                                                                        <div class="row">--}}
                                        {{--                                                                            <div class="col-md-12 col-lg-12">--}}
                                        {{--                                                                                <p>This type enables entering obtained score/points and will display that actual score/points.</p>--}}
                                        {{--                                                                            </div>--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                    --}}{{-- actual points end--}}

                                        {{--                                                                    --}}{{-- manual entry start--}}
                                        {{--                                                                    <div class="tab-pane m-t-10 fade" id="manual">--}}
                                        {{--                                                                        <div class="row">--}}
                                        {{--                                                                            <div class="col-md-12 col-lg-12">--}}
                                        {{--                                                                                <p>This type enables entering user-defined score, points or any word in Grade Book.--}}
                                        {{--                                                                                    <b>Note:</b> Make sure that, manual entry score is not considered in overall/final score calculation.</p>--}}
                                        {{--                                                                            </div>--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                    --}}{{-- manual entry end--}}


                                        {{--                                                                </div>--}}
                                        {{--                                                            </div>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                    </div>--}}
                                        {{--                                                </div>--}}
                                        {{--                                            </div>--}}
                                        {{--                                            --}}{{-- first row ends--}}


                                        {{--                                            --}}{{-- second row starts--}}
                                        {{--                                            <div class="row">--}}
                                        {{--                                                <div class="col-md-12  col-xl-6">--}}
                                        {{--                                                    <div class="card">--}}
                                        {{--                                                        <div class="card-status bg-green br-tr-7 br-tl-7"></div>--}}
                                        {{--                                                        <div class="card-header">--}}
                                        {{--                                                            <h3 class="card-title">Weighted Subjects & Category Settings</h3>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                        <div class="card-body" style="min-height: 300px">--}}

                                        {{--                                                            <div class="col-md-12">--}}
                                        {{--                                                                <div class="row">--}}
                                        {{--                                                                    <div class="col-sm-6">--}}
                                        {{--                                                                        <p style="font-size: 14px">Set-up weighted categories?--}}
                                        {{--                                                                            <span class="tooltip1"><i class="fa fa-info-circle tooltip1" style="color: red" aria-hidden="true"></i>--}}
                                        {{--                                                                                    <span class="tooltiptext">--}}
                                        {{--                                                                                    <span style="display: block"><b>If Yes</b>: Overall scores will be calculated based on Assessment category weightage.</span>--}}
                                        {{--                                                                                    <span style="display: block"><b>If No</b>: Overall scores need to be entered manually from grade-book.</span>--}}
                                        {{--                                                                                    </span>--}}
                                        {{--                                                                                </span>--}}
                                        {{--                                                                        </p>--}}
                                        {{--                                                                    </div>--}}

                                        {{--                                                                    <div class="col-sm-6">--}}
                                        {{--                                                                        <div class="form-group" style="margin-top: 0;">--}}
                                        {{--                                                                            @can('gradings-write')--}}
                                        {{--                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                    <div class="form-check-inline">--}}
                                        {{--                                                                                        <label for="">--}}
                                        {{--                                                                                            <input type="radio" name="weightedCategory" value="yes" @if($retrieveGradeSettings->set_up_weighted_categories==1) checked @endif>Yes--}}
                                        {{--                                                                                        </label>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                    <div class="form-check-inline">--}}
                                        {{--                                                                                        <label for="">--}}
                                        {{--                                                                                            <input type="radio" name="weightedCategory" value="no"  @if($retrieveGradeSettings->set_up_weighted_categories==0) checked @endif>No--}}
                                        {{--                                                                                        </label>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                @else--}}
                                        {{--                                                                                    <span>@if($retrieveGradeSettings->set_up_weighted_categories==1) Yes @else No @endif</span>--}}
                                        {{--                                                                                @endif--}}
                                        {{--                                                                            @else--}}
                                        {{--                                                                                <span>@if($retrieveGradeSettings->set_up_weighted_categories==1) Yes @else No @endif</span>--}}
                                        {{--                                                                            @endcan--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                </div>--}}

                                        {{--                                                                <div class="row">--}}
                                        {{--                                                                    <div class="col-sm-6">--}}
                                        {{--                                                                        <p style="font-size: 14px">Display overall score?--}}
                                        {{--                                                                            <span class="tooltip1"><i class="fa fa-info-circle" style="color: red" aria-hidden="true"></i>--}}
                                        {{--                                                                                    <span class="tooltiptext">--}}
                                        {{--                                                                                        <span style="display: block"><b>If Yes</b>: Overall scores will be calculated based on Assessment category weightage.</span>--}}
                                        {{--                                                                                        <span style="display: block"><b>If No</b>: Overall scores need to be entered manually from grade-book.</span>--}}
                                        {{--                                                                                    </span>--}}
                                        {{--                                                                                </span>--}}
                                        {{--                                                                        </p>--}}
                                        {{--                                                                    </div>--}}

                                        {{--                                                                    <div class="col-sm-6">--}}
                                        {{--                                                                        <div class="form-group" style="margin-top: 0px;">--}}
                                        {{--                                                                            @can('gradings-write')--}}
                                        {{--                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                    <div class="form-check-inline">--}}
                                        {{--                                                                                        <label class="form-check-label" for="">--}}
                                        {{--                                                                                            <input type="radio" name="overallScore" value="yes" @if($retrieveGradeSettings->display_over_all_score==1) checked @endif>Yes--}}
                                        {{--                                                                                        </label>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                    <div class="form-check-inline">--}}
                                        {{--                                                                                        <label class="form-check-label" for="">--}}
                                        {{--                                                                                            <input type="radio" name="overallScore" value="no" @if($retrieveGradeSettings->display_over_all_score==0) checked @endif>No--}}
                                        {{--                                                                                        </label>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                @else--}}
                                        {{--                                                                                    <span>@if($retrieveGradeSettings->display_over_all_score==0) Yes @else No  @endif</span>--}}
                                        {{--                                                                                @endcan--}}
                                        {{--                                                                            @else--}}
                                        {{--                                                                                <span>@if($retrieveGradeSettings->display_over_all_score==0) Yes @else No  @endif</span>--}}
                                        {{--                                                                            @endcan--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                </div>--}}

                                        {{--                                                                <div id="weightedCategory" @if($retrieveGradeSettings->set_up_weighted_categories==0) hidden @endif>--}}

                                        {{--                                                                    <div class="row">--}}
                                        {{--                                                                        <div class="col-sm-6"><p style="font-size: 14px">Consider overall score calculation for categories without grade entry? </p>--}}
                                        {{--                                                                        </div>--}}

                                        {{--                                                                        <div class="col-sm-6">--}}
                                        {{--                                                                            <div class="form-group" style="margin-top: 0px;">--}}
                                        {{--                                                                                @can('grading-write')--}}
                                        {{--                                                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                        <div class="form-check-inline">--}}
                                        {{--                                                                                            <label class="form-check-label" for="">--}}
                                        {{--                                                                                                <input type="radio" name="overallScoreWithoutGrade" value="yes" @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) checked @endif>Yes--}}
                                        {{--                                                                                            </label>--}}
                                        {{--                                                                                        </div>--}}
                                        {{--                                                                                        <div class="form-check-inline">--}}
                                        {{--                                                                                            <label class="form-check-label" for="">--}}
                                        {{--                                                                                                <input type="radio" name="overallScoreWithoutGrade" value="no" @if($retrieveGradeSettings->score_calculation_without_grade_entry==0) checked @endif>No--}}
                                        {{--                                                                                            </label>--}}
                                        {{--                                                                                        </div>--}}
                                        {{--                                                                                    @else--}}
                                        {{--                                                                                        <span> @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) Yes @else No @endif</span>--}}
                                        {{--                                                                                    @endif--}}
                                        {{--                                                                                @else--}}
                                        {{--                                                                                    <span> @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) Yes @else No @endif</span>--}}
                                        {{--                                                                                @endcan--}}
                                        {{--                                                                            </div>--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}

                                        {{--                                                                    <div class="row">--}}
                                        {{--                                                                        <div class="col-sm-6">--}}
                                        {{--                                                                            <p style="font-size: 14px">Overall score grading scale</p>--}}
                                        {{--                                                                        </div>--}}

                                        {{--                                                                        <div class="col-sm-6">--}}
                                        {{--                                                                            @can('gradings-write')--}}
                                        {{--                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                    <select class="form-control" data-placeholder="Select" style="width:231px" onchange="overAllScoreGrading(this)">--}}
                                        {{--                                                                                        <option @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null)) value="" selected @else value="0" @endif>Percentage</option>--}}
                                        {{--                                                                                        @foreach($allGrades as $singleGrade)--}}
                                        {{--                                                                                            <option value="{{$singleGrade->id}}" @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id)) selected @endif>Grade - {{$singleGrade->name}}</option>--}}
                                        {{--                                                                                        @endforeach--}}
                                        {{--                                                                                    </select>--}}
                                        {{--                                                                                @else--}}
                                        {{--                                                                                    @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))--}}
                                        {{--                                                                                        <span>Percentage</span>--}}
                                        {{--                                                                                    @endif--}}
                                        {{--                                                                                    @foreach($allGrades as $singleGrade)--}}
                                        {{--                                                                                        @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))--}}
                                        {{--                                                                                            Grade - {{$singleGrade->name}}--}}
                                        {{--                                                                                        @endif--}}
                                        {{--                                                                                    @endforeach--}}
                                        {{--                                                                                @endif--}}
                                        {{--                                                                            @else--}}
                                        {{--                                                                                @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))--}}
                                        {{--                                                                                    <span>Percentage</span>--}}
                                        {{--                                                                                @endif--}}
                                        {{--                                                                                @foreach($allGrades as $singleGrade)--}}
                                        {{--                                                                                    @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))--}}
                                        {{--                                                                                        Grade - {{$singleGrade->name}}--}}
                                        {{--                                                                                    @endif--}}
                                        {{--                                                                                @endforeach--}}
                                        {{--                                                                            @endcan--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}

                                        {{--                                                                    <div class="row">--}}
                                        {{--                                                                        <div class="col-sm-5">--}}
                                        {{--                                                                            <a href="{{route("manage-weights")}}">--}}
                                        {{--                                                                                <i class="fa fa-cog" aria-hidden="true">--}}
                                        {{--                                                                                    Manage Weights--}}
                                        {{--                                                                                </i>--}}
                                        {{--                                                                            </a>--}}
                                        {{--                                                                        </div>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                </div>--}}
                                        {{--                                                            </div>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                    </div>--}}
                                        {{--                                                </div>--}}


                                        {{--                                                <!-- div2 -->--}}
                                        {{--                                                <div class="col-md-12  col-xl-6">--}}
                                        {{--                                                    <div class="card">--}}
                                        {{--                                                        <div class="card-status bg-yellow br-tr-7 br-tl-7"></div>--}}
                                        {{--                                                        <div class="card-header">--}}
                                        {{--                                                            <h3 class="card-title">Transcript & Grade Book Display</h3>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                        <div class="card-body" style="min-height: 300px">--}}
                                        {{--                                                            <div class="row">--}}
                                        {{--                                                                <div class="col-md-6 col-sm-6">--}}
                                        {{--                                                                    <p style="font-size: 14px">Display to Student & Parents? </p>--}}
                                        {{--                                                                </div>--}}
                                        {{--                                                                <div class="col-md-6 col-sm-6">--}}
                                        {{--                                                                    <div class="form-group">--}}
                                        {{--                                                                        @can('gradings-write')--}}
                                        {{--                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                <div class="form-check-inline">--}}
                                        {{--                                                                                    <label class="form-check-label" for="">--}}
                                        {{--                                                                                        <input type="radio" class="form-check-input" id="" name="GradeBookDisplay" value="yes" style="margin-top: 11px;" @if($retrieveGradeSettings->grade_book_display==1) checked @endif>Yes--}}
                                        {{--                                                                                    </label>--}}
                                        {{--                                                                                </div>--}}
                                        {{--                                                                                <div class="form-check-inline">--}}
                                        {{--                                                                                    <label class="form-check-label" for="">--}}
                                        {{--                                                                                        <input type="radio" class="form-check-input" id="" name="GradeBookDisplay" value="no" @if($retrieveGradeSettings->grade_book_display==0) checked @endif>No--}}
                                        {{--                                                                                    </label>--}}
                                        {{--                                                                                </div>--}}
                                        {{--                                                                            @else--}}
                                        {{--                                                                                @if($retrieveGradeSettings->grade_book_display==1)--}}
                                        {{--                                                                                    <span>Yes</span>--}}
                                        {{--                                                                                @else--}}
                                        {{--                                                                                    <span>No</span>--}}
                                        {{--                                                                                @endif--}}
                                        {{--                                                                            @endif--}}
                                        {{--                                                                        @endcan--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                </div>--}}
                                        {{--                                                            </div>--}}


                                        {{--                                                        </div>--}}
                                        {{--                                                    </div>--}}
                                        {{--                                                </div>--}}
                                        {{--                                            </div>--}}
                                        {{--                                            --}}{{-- second row ends--}}

                                        {{--                                            --}}{{-- third row starts --}}
                                        {{--                                            <div class="row">--}}
                                        {{--                                                <div class="col-md-12  col-xl-6">--}}
                                        {{--                                                    <div class="card">--}}
                                        {{--                                                        <div class="card-status bg-cyan br-tr-7 br-tl-7"></div>--}}
                                        {{--                                                        <div class="card-header">--}}
                                        {{--                                                            <h3 class="card-title">Grading Periods</h3>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                        <div class="card-body" style="min-height: 400px">--}}
                                        {{--                                                            <div class="col-md-12">--}}
                                        {{--                                                                <div class="row">--}}
                                        {{--                                                                    <div class="col-sm-6"> <p style="font-size: 14px">Set-up grading periods? </p>--}}
                                        {{--                                                                    </div>--}}

                                        {{--                                                                    <div class="col-sm-6">--}}
                                        {{--                                                                        @if($checkAssessment==0)--}}
                                        {{--                                                                            @can('gradings-write')--}}
                                        {{--                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        {{--                                                                                    <div class="form-group" style="margin-top: 0px;">--}}
                                        {{--                                                                                        <div class="form-check-inline">--}}
                                        {{--                                                                                            <label class="form-check-label" for="check1">--}}
                                        {{--                                                                                                <input type="radio" class="form-check-input" id="check1" name="gradePeriod" value="yes" style="margin-top: 11px;" @if($retrieveGradeSettings->grade_period==1) checked @endif>Yes--}}
                                        {{--                                                                                            </label>--}}
                                        {{--                                                                                        </div>--}}
                                        {{--                                                                                        <div class="form-check-inline">--}}
                                        {{--                                                                                            <label class="form-check-label" for="check2">--}}
                                        {{--                                                                                                <input type="radio" class="form-check-input" id="check2" name="gradePeriod" value="no" @if($retrieveGradeSettings->grade_period==0) checked @endif>No--}}
                                        {{--                                                                                            </label>--}}
                                        {{--                                                                                        </div>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                @endif--}}
                                        {{--                                                                            @endcan--}}
                                        {{--                                                                        @else--}}
                                        {{--                                                                            @if($retrieveGradeSettings->grade_period==1)--}}
                                        {{--                                                                                <span>Yes</span>--}}
                                        {{--                                                                            @else--}}
                                        {{--                                                                                <span>No</span>--}}
                                        {{--                                                                            @endif--}}
                                        {{--                                                                            <div><span style="color: red">This setting's can't be updated when any Assessment Exist.</span></div>--}}
                                        {{--                                                                        @endif--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                </div>--}}

                                        {{--                                                                <div class="row" id="commonGradePeriodDiv" @if(($retrieveGradeSettings->grade_period==1)) @elseif(($retrieveGradeSettings->grade_period==0)&&($checkAssessment==0)) hidden @endif>--}}
                                        {{--                                                                    <div class="col-sm-12">--}}
                                        {{--                                                                        <a href="{{route("grading-periods")}}">--}}
                                        {{--                                                                            <i class="fa fa-cog" aria-hidden="true">Manage Grading Periods</i>--}}
                                        {{--                                                                        </a>--}}
                                        {{--                                                                    </div>--}}
                                        {{--                                                                </div>--}}
                                        {{--                                                            </div>--}}

                                        {{--                                                        </div>--}}
                                        {{--                                                    </div>--}}
                                        {{--                                                </div>--}}


                                        {{--                                                <!-- div2 -->--}}

                                        {{--                                            </div>--}}
                                        {{--                                            --}}{{-- third row ends --}}
                                        {{--                                        </div>--}}
                                    @endcan
                                <!-- tab grd_setup ends -->

                                    <!-- tab cls_sub_ass starts-->
                                    {{--<div class="tab-pane m-t-10" id="cls_sub_ass">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group clearfix">
                                                    <form id="myForm" action="{{route('retrieve-cls-subject-assess')}}" method="post">
                                                        @csrf
                                                        <div class="row">
                                                            @if($show==1)
                                                                @if(Session::get('acc_structure')->inst_academic_course=="true")
                                                                    <div class="col-2">
                                                                        <div class="form-group" >
                                                                            <div id="abiCourseDiv" hidden>
                                                                                <select name="course" id="course" class="form-control select2-show-search" style="width: 100%">
                                                                                    <option value="" selected disabled>Select Course</option>
                                                                                    @foreach($allCourses as $singleCourse)
                                                                                        <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                            <input type="checkbox" name="course" id="courseCheck">
                                                                            <label for="courseCheck">Course</label>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                                                    <div class="col-2" id="abiSpecialDiv" hidden>
                                                                        <div class="form-group">
                                                                            <select name="special" id="special" class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled>Select Specialization</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select name="clas" id="clas_ass" required class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Class</option>
                                                                            @foreach($allClasses as $singleClass)
                                                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                --}}{{--<div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="section" name="section" class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Section</option>
                                                                        </select>
                                                                    </div>
                                                                </div>--}}{{--
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="subject_ass" name="subject"  class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Subject</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                @if($gradeSettings->grade_period==1)
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select id="gradePeriod" name="gradePeriod" required class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Grade Period</option>
                                                                                @foreach($allGradePeriod as $singleGradePeriod)
                                                                                    <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                @endif

                                                            @else
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select name="clas" id="clas" required class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Class</option>
                                                                            @foreach($allClasses as $singleClass)
                                                                                <option value="{{$singleClass->id}}" @if($singleClass->id==$retrieveClassID->id) selected @endif>{{$singleClass->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                --}}{{--<div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="section" name="section" class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Section</option>
                                                                            @foreach($allClassSections as $singleSection)
                                                                                <option value="{{$singleSection->id}}" @if($singleSection->id==$retrieveSubjectSectionID) selected @endif>{{$singleSection->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>--}}{{--
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="subject" name="subject"  class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Subject</option>
                                                                            @foreach($allSubjects as $singleSubject)
                                                                                <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                @if($gradeSettings->grade_period==1)
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select id="gradePeriod" name="gradePeriod" required class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Grade Period</option>
                                                                                @foreach($allGradePeriod as $singleGradePeriod)
                                                                                    <option value="{{$singleGradePeriod->id}}" @if($selectedGradePeriod==$singleGradePeriod->id) selected @endif>{{$singleGradePeriod->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endif
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <div class="input-group">
                                                                        <button type="submit" class="btn btn-primary" style="box-shadow: none;">Search</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grade View Modal -->
            <div class="modal fade" id="gradeViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">View Grade</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="grade_name_view">Grade Name</label>
                                <span id="grade_name_view" class="form-control"></span>
                            </div>
                            <table style="width:100%;text-align: center" id="table-grade-view" class="table">
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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

        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>

        function overAllScoreGrading(xx) {
            let type_id =   $(xx).val();
            console.log("--"+type_id+"--");
            if((type_id!=='')&&(type_id!==null)){
                $.ajax({
                    url         : '{{route('update-grade-settings')}}',
                    method      : 'get',
                    dataType    : "json",
                    data        : {
                        typeID      : type_id,
                        "_token"    : "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send to update grade settings")
                    },
                    success: function (response) {
                        if (response.status === "success") {
                            console.log("Success after update grade settings");
                        }
                        else if (response.status === "error") {
                            console.log("error in update grade settings");
                        }
                    },
                    error: function () {
                        console.log('error in update grade settings');
                    }
                });
            }
        }

        function updateGradeName(xx,gid) {
            console.log($(xx).val());
            console.log(gid);
            $.ajax({
                url         : '{{route('update-grade-name')}}',
                method      : 'post',
                dataType    : "json",
                data: {
                    gradeId     : gid,
                    grade_name  : $(xx).val(),
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to update grade name")
                },
                success: function (response) {
                    if (response.status === "success") {
                        console.log("Success after update grade name");
                    }
                    else if (response.status === "error") {
                        console.log("error in update grade name");
                    }
                },
                error: function () {
                    console.log('error in update grade name');
                }
            });
        }

        function changeCategoryName(xx,cid) {
            console.log( $(xx).val());
            console.log(cid);
            $.ajax({
                url         : '{{route('update-category-name')}}',
                method      : 'post',
                dataType    : "json",
                data        : {
                    categoryId      :   cid,
                    category_name   :   $(xx).val(),
                    "_token"        :   "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to update category name")
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("Success after update category name");
                    }
                    else if(response.status==="error"){
                        console.log("error in update category name");
                    }
                },
                error: function () {
                    console.log('error in update category name');
                }
            });

        }

        function deleteRow(sl) {
            console.log(sl);
            if (confirm("Do you want to remove ?")){
                $('#grade_value'+sl).remove();
            }
        }

        function viewGrade(gId) {
            console.log(gId);
            $.ajax({
                url         : '{{route('get-grading')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    gradeId     : gId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        console.log("Success after grade view");
                        $("#grade_name_view").html(response.gradeName);
                        $('#table-grade-view').html('');;
                        $('#table-grade-view').append(
                            '<th>Min(%)</th><th></th><th>Max(%)</th><th></th><th>Grade Letter</th><th>Grade Point</th><th>Color</th><th></th>'
                        );
                        $.each(response.allGradeValues, function( index, value ) {
                            //console.log(value.grade_letter);
                            $('#table-grade-view').append(
                                '<tr>'+
                                '<td><span>'+value.min_value+'</span></td>'+
                                '<td>to</td>'+
                                '<td><span>'+value.max_value+'</span></td>'+
                                '<td>=</td>'+
                                '<td><span>'+value.grade_letter+'</span></td>'+
                                '<td><span>'+value.grade_point+'</span></td>'+
                                '<td><span style="background-color: '+value.hex_color_value+'" class="badge"></span></td>'+
                                '<td></td>'+
                                '</tr>'
                            );
                        });
                    }
                    else if(response.status==="error"){
                        console.log("error in view edit");
                    }
                },
                error: function () {
                    console.log('error in view edit')
                }
            });
        }

        function editGrade(gId) {
            //$('#table-grade-div').hide();
            console.log(gId);
            $.ajax({
                url         : '{{route('get-grading')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    gradeId     : gId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        console.log("Success after view edit");
                        $("#grade_name").val(response.gradeName);
                        $("#grade_id").val(response.grade_id);
                        $('#table-grade-edit').html('');
                        $('#table-grade-edit').append(
                            '<th>Min(%)</th><th></th><th>Max(%)</th><th></th><th>Grade Letter</th><th>Grade Point</th><th>Color</th><th></th>'
                        );

                        $.each(response.allGradeValues, function( index, value ) {
                            //console.log(value.grade_letter);
                            $('#table-grade-edit').append(
                                '<tr>'+
                                '<td><input type="text" name="min_val'+value.id+'" value="'+value.min_value+'" size="5"></td>'+
                                '<td>to</td>'+
                                '<td><input type="text" name="max_val'+value.id+'" value="'+value.max_value+'" size="5"> </td>'+
                                '<td>=</td>'+
                                '<td><input type="text" name="grade_letter'+value.id+'" value="'+value.grade_letter+'" size="5"> </td>'+
                                '<td><input type="text" name="grade_point'+value.id+'" value="'+value.grade_point+'" size="5"> </td>'+
                                '<td><input type="color" name="hex_color_value'+value.id+'" value="'+value.hex_color_value+'"></td>'+
                                '<td></td>'+
                                '</tr>'
                            );
                        });

                        //$('#table-grade-edit-div').show();
                    }
                    else if(response.status==="error"){
                        console.log("error in view edit");
                    }
                },
                error: function () {
                    console.log('error in view edit')
                }
            });
        }

        function deleteCategory(cId) {
            console.log(cId);
            var c=confirm("Do you want to delete this Category ? Deleting this Category will remove all its assessments & marks allocated to student(s).")
            if(c===true){
                $.ajax({
                    url         : '{{route('delete-category')}}',
                    method      : 'POST',
                    dataType    : "json",
                    data        : {
                        categoryId  :   cId,
                        "_token"    :   "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send to delete")
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            console.log("Success after Delete");
                            $('#category'+cId).remove();
                        }
                        else if(response.status==="error"){
                            console.log("error in Delete");
                        }
                    },
                    error: function () {
                        console.log('error in Delete')
                    }
                });

            }
        }

        function deleteGrade(gId) {
            console.log(gId);
            var c=confirm("Do you want to delete this Grade ?");
            if(c===true){
                $.ajax({
                    url         : '{{route('delete-grade')}}',
                    method      : 'POST',
                    dataType    : "json",
                    data        : {
                        gradeId: gId,
                        "_token": "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send to delete")
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Success after Delete");
                            $('#grade'+gId).remove();
                        }
                        else if(response.status=="error"){
                            console.log("error in Delete");
                        }
                    },
                    error: function () {
                        console.log('error in Delete')
                    }
                });
            }
        }

        //assessment start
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

        function deleteAssignmentValue(std,linkId){
            console.log(std,linkId);
            var c=confirm("Do you want to delete?");
            if(c===true){
                $.ajax({
                    method      : "DELETE",
                    url         : "{{route('delete-assessment-student-value')}}",
                    dataType    : "json",
                    data        : {
                        std    :  std,
                        linkId    :  linkId,
                        "_token"        :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend to delete assessment")
                    },
                    success: function (response) {
                        if (response.status=="success"){
                            console.log(response.message);
                            location.reload();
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

        function deleteAllAssignmentValue(linkId){
            console.log(linkId);
            var c=confirm("Do you want to delete?");
            if(c===true){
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
                            console.log(response.message);
                            location.reload();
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

        @if($show==0)
        $(document).ready(function() {
            /*$('#grade_book_table').DataTable( {
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            } );*/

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
                if (confirm('Do you want to '+status+' the assessment?')){
                    $.ajax({
                        method      : "post",
                        url         : "{{route('update-assessment-link-record')}}",
                        dataType    : "json",
                        data        : {
                            link_id    :   link_id,
                            status     : record,
                            sec_id: {{$section_id}},
                            gp_id: {{$selectedGradePeriod}},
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

            $('.clsCarry').click(function () {
                let link_id =   $(this).data('link');
                if (confirm('Do you want to carry ?')){
                    $.ajax({
                        method      : "post",
                        url         : "{{route('carry-assessment-link-record')}}",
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

            $('.LinkID').click(function () {
                let link_id =   $(this).data('link');
                $("#link_id").val(link_id);

            });
        } );

        //grade book start
        function studentManualTotal(xx,studentID,subjectID) {
            // console.log(studentID);
            // console.log(subjectID);
            // console.log($(xx).val());
            var subTotal        =   $(xx).val();
            if(subTotal>=0){
                $.ajax({
                    method      :   "post",
                    url         :   "{{route('manual-student-assessment-total')}}",
                    dataType    :   "json",
                    data:{
                        studentID    :   studentID,
                        subjectID    :   subjectID,
                        subTotal     :   subTotal,
                        "_token"     :   "{{ csrf_token() }}",
                    },
                    beforeSend:function () {
                        console.log("before send to update manual student subject total");
                    },
                    success:function (response) {
                        if(response.status==='success'){
                            console.log("Update manual student subject total successfully......");
                        }
                        else if(response.status==='fail'){
                            console.log('fail....');
                        }
                    },
                    error:function () {
                        console.log("error to update manual student subject total");
                    }
                })
            }
            else if(value===""){
                alert('Grade cant be null');
            }
        }

        function setGrade(xx,sID,max,pass,type,typeID,aID,ass_lk_id) {
            /*if (confirm("Do yo want to set point ?")){*/
            var maximum     =   parseInt(max);

            if ((type=="grade")||(type=="percentage")||(type=="actual_point")) {
                var value       =   $(xx).val() ;
                console.log(value);
                if (value >= 0) {
                    console.log('value>0');
                    if (value > maximum) {
                        console.log('value>max');
                        console.log(value);
                        console.log(maximum);
                        alert("Greater then max value");
                        $(xx).val("");
                    } else {
                        if ((type == "grade") || (type == "percentage") || (type == "actual_point")) {
                            var percent = Math.round((($(xx).val() / max) * 100), 2);
                            console.log(percent, ass_lk_id);

                            $.ajax({
                                method: "post",
                                url: "{{route('update-student-grade')}}",
                                dataType: "json",
                                data: {
                                    // assessmentID    :   aID,
                                    sec_id: {{$section_id}},
                                    gp_id: {{$selectedGradePeriod}},
                                    ass_lk_id: ass_lk_id,
                                    studentID: sID,
                                    gradeValue: value,
                                    gradeType: type,
                                    gradeID: typeID,
                                    percent: percent,
                                    /* subject_id      :   "{{$subID}}",*/
                                    "_token": "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before send to update student grade");
                                },
                                success: function (response) {
                                    if (response.status == 'success') {
                                        console.log('aaaa');
                                        console.log(xx);
                                        xx.style.backgroundColor = "#90EE90";
                                        if (response.gradeType == "grade") {
                                            console.log("Grade success");
                                            $('#gradeLetter' + aID + sID).html(response.gradeLetter);
                                            $('#gradeLetter' + aID + sID).css("background-color", response.gradeColor);
                                            if (response.result == "fail") {
                                                $('#result' + aID + sID).prop('hidden', false);
                                            } else {
                                                $('#result' + aID + sID).prop('hidden', true);
                                            }
                                        } else if (response.gradeType == "percentage") {
                                            console.log("Percentage success");
                                            console.log(percent);
                                            console.log('gradeLetter' + aID + sID);
                                            $('#gradeLetter' + aID + sID).html(percent + "%");
                                            if (response.result == "fail") {
                                                $('#result' + aID + sID).prop('hidden', false);
                                            } else {
                                                $('#result' + aID + sID).prop('hidden', true);
                                            }
                                        } else if (response.gradeType == "actual_point") {
                                            console.log("Actual Point success");
                                            if (response.result == "fail") {
                                                $('#result' + aID + sID).prop('hidden', false);
                                            } else {
                                                $('#result' + aID + sID).prop('hidden', true);
                                            }
                                        } else {
                                            console.log("Other");
                                        }
                                        console.log("Assessment grade save successfully......");
                                    } else if (response.status == 'fail') {
                                        console.log('error....');
                                    }
                                },
                                error: function () {
                                    console.log("error in update student grade");
                                }
                            })
                        }
                    }
                } else if (value == "") {
                    alert('Grade cant be null');
                } else {
                    console.log('inside else');
                    $(xx).val("");
                }
            }
            else if(type == "manual_entry"){
                var value       =   $(xx).val() ;
                $.ajax({
                    method: "post",
                    url: "{{route('update-student-grade')}}",
                    dataType: "json",
                    data: {
                        // assessmentID    :   aID,
                        ass_lk_id: ass_lk_id,
                        studentID: sID,
                        gradeValue: value,
                        gradeType: type,
                        gradeID: typeID,
                        percent: percent,
                        /* subject_id      :   "{{$subID}}",*/
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before send to update student grade");
                    },
                    success: function (response) {
                        if (response.status == 'success') {
                            if (response.gradeType == "manual_entry") {
                                console.log("Actual Point success");
                                if (response.result == "fail") {
                                    $('#result' + aID + sID).prop('hidden', false);
                                } else {
                                    $('#result' + aID + sID).prop('hidden', true);
                                }
                            } else {
                                console.log("Other");
                            }
                            console.log("Assessment grade save successfully......");
                        } else if (response.status == 'fail') {
                            console.log('error....');
                        }
                    },
                    error: function () {
                        console.log("error in update student grade");
                    }
                })
            }
            else{

            }
            /*}*/
        }
        //grade book end

        function clsAbs(that,sID,ass_lk_id){
            let isChecked = $(that).is(':checked');
            let status =    0;
            if(isChecked){
                status  =   1;
            }
            console.log(isChecked,sID,ass_lk_id)

            $.ajax({
                method: "post",
                url: "{{route('update-student-grade-abs')}}",
                dataType: "json",
                data: {
                    ass_lk_id: ass_lk_id,
                    studentID: sID,
                    abs     :   status,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        if (response.gradeType == "grade") {
                            console.log("Grade success");
                            $('#gradeLetter' + aID + sID).html(response.gradeLetter);
                            $('#gradeLetter' + aID + sID).css("background-color", response.gradeColor);
                            if (response.result == "fail") {
                                $('#result' + aID + sID).prop('hidden', false);
                            } else {
                                $('#result' + aID + sID).prop('hidden', true);
                            }
                        } else if (response.gradeType == "percentage") {
                            console.log("Percentage success");
                            console.log(percent);
                            console.log('gradeLetter' + aID + sID);
                            $('#gradeLetter' + aID + sID).html(percent + "%");
                            if (response.result == "fail") {
                                $('#result' + aID + sID).prop('hidden', false);
                            } else {
                                $('#result' + aID + sID).prop('hidden', true);
                            }
                        } else if (response.gradeType == "actual_point") {
                            console.log("Actual Point success");
                            if (response.result == "fail") {
                                $('#result' + aID + sID).prop('hidden', false);
                            } else {
                                $('#result' + aID + sID).prop('hidden', true);
                            }
                        } else {
                            console.log("Other");
                        }
                        console.log("Assessment grade save successfully......");
                    } else if (response.status == 'fail') {
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })

        }

        function stdSubjectRemark(that,sID){
            let remark = $(that).val();
            console.log(sID)
            $.ajax({
                method: "post",
                url: "{{route('update-student-grade-remark')}}",
                dataType: "json",
                data: {
                    class_id: '{{$retrieveClassID->id}}',
                    subject_id: '{{$subID}}',
                    gp_id: '{{$selectedGradePeriod}}',
                    student_id: sID,
                    remark: remark,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before send to update student grade");
                },
                success: function (response) {
                    if (response.status == 'success') {
                        that.style.backgroundColor = "#90EE90";
                        console.log("Assessment grade save successfully......");
                    } else if (response.status == 'fail') {
                        console.log('error....');
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })

        }

        function gPCalculate() {
            if(confirm('Do you want to Submit?')) {
                $.ajax({
                    method: "post",
                    url: "{{route('update-cat-and-gp-values')}}",
                    dataType: "json",
                    data: {
                        subject_id: '{{$subID}}',
                        section_id: '{{$retrieveSubjectSectionID}}',
                        gp_id     : '{{$selectedGradePeriod}}',
                        linked_assessment_categories: '@php echo json_encode($linked_assessment_categories) @endphp',
                        allAssessments              : '@php echo json_encode($allAssessments) @endphp',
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

        function updateRemark(that,sID) {
            console.log(that);
            let remark    =   $(that).val();
            $.ajax({
                url         : '{{route('update-sub-remark')}}',
                method      : 'patch',
                dataType    : "json",
                data        : {
                    class_id: '{{$retrieveClassID->id}}',
                    subject_id: '{{$subID}}',
                    gp_id: '{{$selectedGradePeriod}}',
                    student_id: sID,
                    remark: remark,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                },
                error: function () {
                    console.log('error in view edit')
                }
            });
        }

        @endif

        $(function() {

            /*$('.select2').select2();*/

            $('#ass').removeClass("active show");
            $('#ass_link').removeClass("active show");
            $('#grd_book').addClass("active show");
            $('#grd_book_link').addClass("active show");

            $("input[name='gradePeriod']:radio").change(function(){
                if($(this).val() == 'yes'){
                    console.log('yes');
                    $('#commonGradePeriodDiv').prop('hidden',false);
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                    $('#commonGradePeriodDiv').prop('hidden',true);
                }
                var url     =   '{{route('change-grade-period')}}';
                $.post(url,{
                        gradePeriodValue         :   $(this).val(),
                        _token                   :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });
            });

            $("input[name='weightedCategory']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                    $('#weightedCategory').prop('hidden',false);
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                    $('#weightedCategory').prop('hidden',true);
                }
                var url     =   '{{route('change-weightedCategory')}}';
                $.post(url,{
                        weightedCategoryValue   :   $(this).val(),
                        _token                  :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $("input[name='overallScore']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                }
                var url         =   '{{route('change-overallScore')}}';
                $.post(url,{
                        overallScore      :   $(this).val(),
                        _token            :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $("input[name='overallScoreWithoutGrade']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                }
                var url     =   '{{route('change-overallScoreWithoutGrade')}}';
                $.post(url,{
                        overallScoreWithoutGrade    :   $(this).val(),
                        _token                      :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $("input[name='GradeBookDisplay']:radio").change(function(){

                if($(this).val() == 'yes'){
                    console.log('yes');
                }
                else if($(this).val() == 'no'){
                    console.log('no');
                }
                var url     =       '{{route('change-GradeBookDisplay')}}';
                $.post(url,{
                        gradeBookDisplay     :   $(this).val(),
                        _token               :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                        }
                    });

            });

            $('#grades').click(function () {
                $("#gradeScale").prop('hidden',false);
            });



            var sl=3;
            $('#addNewGradeValue').click(function () {
                console.log(sl);
                $('#table-grade').append(
                    '<tr id="grade_value'+sl+'">'+
                    '<td><input type="text" name="min_val'+sl+'" size="3" class="grade-text-box"></td>'+
                    '<td>to</td>'+
                    '<td><input type="text" name="max_val'+sl+'" size="3" class="grade-text-box"> </td>'+
                    '<td>=</td>'+
                    '<td><input type="text" name="grade_letter'+sl+'" size="3" class="grade-text-box"> </td>'+
                    '<td><input type="text" name="grade_point'+sl+'" size="3" class="grade-text-box"> </td>'+
                    '<td><input type="color" name="color'+sl+'" class=""></td>'+
                    '<td><i class="fa fa-times" aria-hidden="true" style="color: red" id="remove'+sl+'" onclick="deleteRow('+sl+')"</td>'+
                    '</tr>'
                );
                sl++
            });

            $('#addNewGrade').click(function () {
                $('#table-grade-div').show();
                $('#table-grade-edit-div').hide();
            });

            $('#closeNewGrade').click(function () {
                $('#table-grade-div').hide();
            });

            $('#closeEditGrade').click(function () {
                $('#table-grade-edit-div').hide();
            });

            $('#addNewCategory').click(function () {
                $('#category_name_div').show();
            });

            $('#closeCategory').click(function () {
                $('#category_name_div').hide();
            });

            //assessment start
            $('#allGrade').hide();
            $('#selectSection').hide();
            $('#selectSubject').hide();
            $('#selectClass').hide();

            //edit start
            $('#editAllGrade').hide();
            $('#editSelectSection').hide();
            $('#editSelectSubject').hide();
            $('#editSelectClass').hide();
            //edit end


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


            $('#showNewAssessment').click(function () {
                $("#newAssessment").prop('hidden',false);
            });

            $('#closeNewAssessment').click(function () {
                $("#newAssessment").prop('hidden',true);
            });

            $('input[name="appliesTo"]').change(function(){
                if ($(this).is(':checked')){
                    if($(this).val()=="sections"){
                        $('#selectSubject').hide();
                        $('#selectSection').show();
                        $('#selectClass').hide();
                    }
                    else if($(this).val()=="subjects"){
                        $('#selectSubject').show();
                        $('#selectClass').hide();
                        $('#selectSection').hide();
                    }
                    else if($(this).val()=="classes"){
                        $('#selectClass').show();
                        $('#selectSection').hide();
                        $('#selectSubject').hide();
                    }
                    else{
                        $('#selectSubject').hide();
                        $('#selectSection').hide();
                        $('#selectClass').hide();
                    }
                }
            });

            $('input[name="editAppliesTo"]').change(function(){
                if ($(this).is(':checked')){
                    $('#editSelectSubject').hide();
                    $('#editSelectSection').hide();
                    $('#editSelectClass').hide();
                    if($(this).val()=="section"){
                        $('#editSelectSection').show();
                    }
                    else if($(this).val()=="subject"){
                        $('#editSelectSubject').show();
                    }
                    else if($(this).val()=="class"){
                        $('#editSelectClass').show();
                    }
                    else{
                    }
                }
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
                            $('#viewAssEndDate').text(mydata.details['end_date']);
                            $('#viewAssExamType').text(mydata.details['exam_type']);
                            $('#viewAssDescription').text(mydata.details['description']);
                            $('#viewAssImage').attr("src", mydata.details['attachment']);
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
                            $('#editEndDate').val(mydata.details['end_date']);
                            $('#editExam_type').val(mydata.details['exam_type']).change();
                            $('#editDescription').val(mydata.details['description']);
                            $('#editAssImage').attr("src", mydata.details['attachment']);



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

            $("input").click(function(){
                this.style.backgroundColor  =   "Red";
            })

            //assessment end

            //grade book start

            //grade book end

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

            $('#class_sec').change(function () {
                var cid = $("#class_sec").val();
                var url = "retrieve-section_new";

                $.get(url, {ClasId  :  cid}, function (data) {
                    $('#sectionNew').empty();
                    // $('#subject').empty();
                    $('#sectionNew').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSectionNew, function (index, sectionObj) {
                        $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });

                    // $.each(data.classSubjects, function (index, subjectObj) {
                    //     $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    // });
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

            $('#editMyClassSec').change(function () {
                var cid = $("#editMyClassSec").val();
                var url = "retrieve-section_new";

                $.get(url, {ClasId  :  cid}, function (data) {
                    $('#editMySection').empty();
                    // $('#subject').empty();
                    $.each(data.allSectionNew, function (index, sectionObj) {
                        $('#editMySection').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
                    });
                    // $.each(data.classSubjects, function (index, subjectObj) {
                    //     $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    // });
                })
            });

            $('#editMyClassSub').change(function () {
                var cid = $("#editMyClassSub").val();
                var url = "retrieve-section-details";

                $.get(url, {ClasId  :  cid}, function (data) {
                    // $('#sectionNew').empty();
                    $('#editMySubject').empty();
                    /*$.each(data.allSection, function (index, sectionObj) {
                        $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
                    });*/
                    $.each(data.allSubjects, function (index, subjectObj) {
                        $('#editMySubject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    });
                })
            });

            $("#clas_ass").change(function () {
                var cid = $("#clas_ass").val();
                var url = "retrieve-section-details";

                $.get(url, {ClasId  :  cid}, function (data) {
                    // $('#section').empty();
                    $('#subject_ass').empty();
                    // $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject_ass').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    /*$.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });*/
                    $.each(data.allSubjects, function (index, subjectObj) {
                        $('#subject_ass').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    });
                })
            });

            $('.clsSearchByStudent').click(function () {
                if($(this).is(':checked')){
                    $('#searchByStudent').prop('hidden',false)
                }
                else{
                    $('#searchByStudent').prop('hidden',true)
                }
            });

        });

        $('.checkMeAbi').change(function () {
            let myVal   =   $(this).val();
            console.log(myVal);

        });

        $('.show').click(function(){
            var id  =   $(this).data('id');
            console.log($(this).val());
            if($(this).val()==='manual') {
                $('.remark'+id).attr("hidden", true);
                $('.hideComment'+id).attr("hidden", false);
                $('#manual'+id).val('dropdown');
            }
            else if($(this).val()==='dropdown')
            {
                $('.remark'+id).attr("hidden", false);
                $('.hideComment'+id).attr("hidden", true);
                $('#manual'+id).val('manual');
            }

        });

        $(document).ready(function() {

            $('input:text').bind("keydown", function(e) {
                var n = $("input:text").length;
                if (e.which == 9)
                { //Enter key
                    e.preventDefault(); //to skip default behavior of the enter key
                    var nextIndex = $('input:text').index(this) + 1;
                    if(nextIndex < n){
                        console.log('if');
                        console.log(n);
                        $('input:text')[nextIndex].focus();
                    }
                    else
                    {
                        console.log('else');
                        $('input:text')[nextIndex-1].blur();
                        $('#btnSubmit').click();
                    }
                }
            });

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

    </script>
@endsection
