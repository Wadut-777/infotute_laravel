@extends('layouts.UI.master')
@section('title')
    Grade Book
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
            <div class="page-header">
                <h4 class="page-title">Manage Assessment</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Assessment & Grading</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Manage Assessment</li>
                </ol>
            </div>
            <div class="row">
                <!-- BASIC WIZARD -->
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                        <div class="card-body">
                            <div id="basicwizard" class="border pt-0">
                                @include('assessment-gradings.grading_navbar')
                                <div class="tab-content card-body mt-3 b-0 mb-0">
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
                                                                            <select name="clas" id="clas" required class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Class</option>
                                                                                @foreach($allClasses as $singleClass)
                                                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="section" name="section" class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Section</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="subject" name="subject"  class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Subject</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
{{--                                                                    @if($gradeSettings->grade_period==1)--}}
                                                                        <div class="col-2">
                                                                            <div class="form-group">
                                                                                <select id="gradePeriod" name="gradePeriod" required class="form-control select2-show-search" style="width: 100%">
                                                                                    <option value="" selected disabled hidden>Select Grade Period</option>

                                                                                </select>
                                                                            </div>
                                                                        </div>
{{--                                                                    @endif--}}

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
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select required id="section" name="section" class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled hidden>Select Section</option>
                                                                                @foreach($allClassSections as $singleSection)
                                                                                    <option value="{{$singleSection->id}}" @if($singleSection->id==$retrieveSubjectSectionID) selected @endif>{{$singleSection->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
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
                                                                    @if(count($allGradePeriod)>0)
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


                                            <!-- table starts -->
                                            @if($show==0)
                                                <div class="row">
                                                    <div class="col-md-12 col-lg-12">
                                                        <div class="cardabi">
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table id="grade_book_table" class="table card-table table-vcenter text-nowrap data-table">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Sl No.</th>
                                                                            <th>Name</th>
                                                                            @if($gradeSettings->display_over_all_score==1)
                                                                                <th hidden>Overall</th>
                                                                            @endif
                                                                            @foreach($allAssessments as $assessment)
                                                                                <th>
                                                                                    {{$assessment->aName}}
                                                                                    <div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                                                                        <span class="tooltiptext">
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
                                                                                    </div>
                                                                                </th>
                                                                            @endforeach
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @php $sl   =   0; @endphp
                                                                        @foreach($studentFirstName as $sfn)

                                                                            @php $sl++; @endphp
                                                                            <tr>
                                                                                <td>{{$sl}}</td>
                                                                                <td><a href="{{route('stud-grade-book',$sfn->student_id)}}">{{\App\Services\MyHelper::getUserDetail("student",$sfn->student_id)}}</a></td>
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

                                                                                @foreach($allAssessments as $assessment)
{{--                                                                                    @foreach($allCategoryWeightPercentage as $singleCategoryID=>$singleCategoryWeightPercentage)
                                                                                        @if($singleCategoryID==$assessment->acID)--}}
                                                                                            <td>
                                                                                                @php $check =   0; @endphp
                                                                                                @foreach($allStudentsGradeValues as $singleStudentGradeValue)
                                                                                                    @if(($singleStudentGradeValue->student_id==$sfn->student_id)&&($assessment->aID==$singleStudentGradeValue->assessment_id)&&($singleStudentGradeValue->subject_id==$subID)&&($assessment->ass_link_id==$singleStudentGradeValue->link_id))

                                                                                                        {{--@php $singleCatTot    =   round((($singleStudentGradeValue->value/$assessment->max_point)*$singleCategoryWeightPercentage),2); @endphp

                                                                                                        @php $allCategoryWiseTotal[$singleCategoryID]   =   $allCategoryWiseTotal[$singleCategoryID]+$singleCatTot; @endphp
                                                                                                        @php $allCategoryWiseAssessmentTotal[$singleCategoryID]   =   $allCategoryWiseAssessmentTotal[$singleCategoryID]+1; @endphp--}}
                                                                                                        @can("grade-book-write")
                                                                                                            @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                @if($assessment->enable==false)
                                                                                                                    <input type="text" id="setGrade" name="setGrade" value="{{$singleStudentGradeValue->value}}" style="width: 4em" class="onlyNumeric" size="2" onblur="setGrade(this,'{{$sfn->student_id}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->ass_link_id}}')">
                                                                                                                @else
                                                                                                                    <span>{{$singleStudentGradeValue->value}}</span>
                                                                                                                @endif
                                                                                                            @else
                                                                                                                <span>{{$singleStudentGradeValue->value}}</span>

                                                                                                            @endif
                                                                                                        @else
                                                                                                            <span>{{$singleStudentGradeValue->value}}</span>
                                                                                                        @endcan
                                                                                                        @php $check     =   $sfn->student_id; @endphp
                                                                                                        @php $percent   =   round((($singleStudentGradeValue->value/$assessment->max_point)*100),2) @endphp
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if($check!=$sfn->student_id)
                                                                                                    @can("grade-book-write")
                                                                                                        @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            @if($assessment->enable==false)
                                                                                                                <input type="text" id="setGrade" name="setGrade" value="" style="width: 4em" class="onlyNumeric" size="2" onblur="setGrade(this,'{{$sfn->student_id}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->ass_link_id}}')">
                                                                                                            @endif
                                                                                                        @else
                                                                                                            <span></span>
                                                                                                        @endif
                                                                                                    @else
                                                                                                        <span></span>
                                                                                                    @endcan
                                                                                                @endif
                                                                                                /{{$assessment->max_point}}


                                                                                                @if($assessment->grade_scale_type=="grade")
                                                                                                    @php $flag  =   0; @endphp
                                                                                                    @foreach($allGradesAndValues as $singleGrade)
                                                                                                        @if(($assessment->grade_scale_id==$singleGrade->id)&&($check==$sfn->student_id))
                                                                                                            @if(($percent>=$singleGrade->min_value)&&($percent<=$singleGrade->max_value))
                                                                                                                <span style="background: {{$singleGrade->hex_color_value}}" id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}">{{$singleGrade->grade_letter}}</span>
                                                                                                                @php $check     =       $sfn->student_id; @endphp
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                    @if($check!=$sfn->student_id)
                                                                                                        <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}"></label>
                                                                                                    @endif
                                                                                                @endif


                                                                                                @if($assessment->grade_scale_type=="percentage")
                                                                                                    @if($check==$sfn->student_id)
                                                                                                        <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}">{{$percent}}%</label>
                                                                                                    @else
                                                                                                        <label id="gradeLetter{{$assessment->aID}}{{$sfn->student_id}}"></label>
                                                                                                    @endif
                                                                                                @endif
                                                                                            </td>
                                                                                    {{--@endif
                                                                                @endforeach--}}
                                                                                @endforeach
                                                                            </tr>

                                                                        @endforeach

                                                                        </tbody>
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
                                                        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#newAssessment">Add Assessment</a>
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

            <!-- Modal View Assessment -->
            {{--<div class="modal fade" id="viewAssessment" role="dialog" style="margin-top: 4%">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">View Assessment</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <label class="form-control" id="viewAssCategory"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <label class="form-control" id="viewAssName"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Max Point</label>
                                        <label class="form-control" id="viewAssMax"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Passing Point</label>
                                        <label class="form-control" id="viewAssPass"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Publish</label>
                                        <label class="form-control" id="viewAssPublish"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label style="display: block">Count towards Overall Score</label>
                                        <label class="form-control" id="viewAssOverall"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Grading Scale</label>
                                        <label class="form-control" id="viewAssGradeScale"></label>
                                    </div>
                                </div>

                                @if($gradeSettings->grade_period==1)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Grading Period</label>
                                            <label class="form-control" id="viewAssGradePeriod"></label>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label style="display: block">Applies to <span style="font-weight: bold" id="applies_to_type"></span></label>
                                        <label class="form-control" id="viewAssAppliesTo"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <label class="form-control" id="viewAssStartDate"></label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <label class="form-control" id="viewAssEndDate"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exam_type">Exam Type</label>
                                        <label class="form-control" id="viewAssExamType"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <label class="form-control" id="viewAssDescription"></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Image</label>
                                        <img src="" style="height: 300px" alt="my demo image" class="form-control img-thumbnail" id="viewAssImage">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>--}}

        {{--@can('assessments-write')
            <!-- Modal Edit Assessment -->
                <div class="modal fade" id="editAssessment" role="dialog" style="margin-top: 4%">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form id="" method="post" action="{{'update-assessment'}}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h4 class="modal-title">Update Assessment</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Category</label>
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
                                                <label>Name</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-control" type="text" id="editAssessmentName" name="assessmentName" value="{{old("assessmentName")}}" placeholder="Assessment Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Max Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control onlyNumeric" id="editMaxPoint" name="assessmentMaxPoint" value="{{old("assessmentMaxPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Passing Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="editPassPoint" class="form-control onlyNumeric" name="assessmentPassPoint" value="{{old("assessmentPassPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Publish</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="publish" id="editPublish" class="form-control select2" style="width: 100%" required>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Count towards Overall Score</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="radio" name="overall" id="editOverAll1" value="1" checked> Yes
                                                <input type="radio" name="overall" id="editOverAll0" value="0"> No
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Grading Scale</label>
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
                                                    <label>Grading Period</label>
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
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Applies to <span style="font-weight: bold" id="edit_applies_to_type"></span></label>
                                                <label class="form-control" id="editAssAppliesTo"></label>
                                            </div>
                                        </div>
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
                                                <label>Start Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="editStartDate" class="form-control" name="startDate" value="{{old("startDate")}}">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>End Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="editEndDate" class="form-control" name="endDate" value="{{old("endDate")}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exam_type">Exam Type</label>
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
                                                <label>Description</label>
                                                <textarea name="description" id="editDescription" cols="20" rows="2" class="form-control">{{old("description")}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Image</label>
                                                <div class="custom-file">
                                                    <input type="file" id="editAssessmentFile" class="custom-file-input" name="assessmentFile">
                                                    <label class="custom-file-label">Choose file</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <img src="" style="height: 300px" alt="my demo image" class="form-control img-thumbnail" id="editAssImage">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" id="myassid" name="myassid" value="">
                                    <input type="submit" value="update" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- New Assessment -->
                <div class="modal fade" id="newAssessment" role="dialog" style="margin-top: 4%">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form id="newAssessmentForm" method="post" action="{{'save-assessment'}}" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header">
                                    <h4 class="modal-title">New Assessment</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Category</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="assessmentCategoryID" id="category" class="form-control select2-show-search" required style="width: 100%;">
                                                    <option value="" selected hidden disabled>--select--</option>
                                                    @foreach($allCategory as $singleCategory)
                                                        <option value="{{$singleCategory->id}}">{{$singleCategory->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Name</label>
                                                <span style="color: #ff0000">*</span>
                                                <input class="form-control" type="text" id="assessmentName" name="assessmentName" value="{{old("assessmentName")}}" placeholder="Assessment Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Max Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" class="form-control onlyNumeric" id="maxPoint" name="assessmentMaxPoint" value="{{old("assessmentMaxPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Passing Point</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="text" id="passPoint" class="form-control onlyNumeric" name="assessmentPassPoint" value="{{old("assessmentPassPoint")}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Publish</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="publish" id="publish" class="form-control select2-show-search" style="width: 100%" required>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label style="display: block">Count towards Overall Score</label>
                                                <span style="color: #ff0000">*</span>
                                                <label><input type="radio" name="overall" value="1" checked><span> Yes</span></label>
                                                <label><input type="radio" name="overall" value="0"><span> No</span></label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Grading Scale</label>
                                                <span style="color: #ff0000">*</span>
                                                <select name="grading" id="grading" class="form-control select2-show-search" style="width: 100%" required>
                                                    <option value="" selected disabled hidden>--select--</option>
                                                    <option value="grade">Grades</option>
                                                    <option value="percentage">Percentage</option>
                                                    <option value="actual_point">Actual Point</option>
                                                    <option value="manual_entry">Manual Entry</option>
                                                </select>
                                                <div id="pAllGrade" hidden>
                                                    <select name="grade" id="allGrade" class="form-control select2" style="width: 100%">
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
                                                    <label>Grading Period</label>
                                                    <span style="color: #ff0000">*</span>
                                                    <select name="gradePeriod" id="gradePeriodNew" class="form-control select2-show-search" style="width: 100%" required>
                                                        <option value="0" selected disabled hidden>--select--</option>
                                                        @foreach($allGradePeriod as $singleGradePeriod)
                                                            <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endif
                                        --}}{{--<div class="col-md-4">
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
                                        </div>--}}{{--

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Start Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="startDate" class="form-control" name="startDate" value="{{old("startDate")}}">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>End Date</label>
                                                <span style="color: #ff0000">*</span>
                                                <input type="date" id="endDate" class="form-control" name="endDate" value="{{old("endDate")}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exam_type">Exam Type</label>
                                                <span style="color: #ff0000">*</span>
                                                <select class="form-control select2-show-search" id="exam_type" name="exam_type" style="width: 100%" required>
                                                    <option value="" selected disabled hidden>Select Exam Type</option>
                                                    <option value="no">No Exam</option>
                                                    <option value="sitting">Sitting</option>
                                                    <option value="virtual">Virtual</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Image</label>
                                                <div class="custom-file">
                                                    <input type="file" id="assessmentFile" class="custom-file-input" name="assessmentFile">
                                                    <label class="custom-file-label">Choose file</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Description</label>
                                                <textarea name="description" id="description" cols="20" rows="2" class="form-control">{{old("description")}}</textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="submit" value="save" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        @endcan--}}

        {{--@can('grade-setup-write')
            <!-- New Category Modal -->
                <div class="modal fade" id="newCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('save-category')}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">New Assessment Category</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="category_name">Name</label>
                                        <input type="text" placeholder="Category Name" id="category_name" name="category_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="submit" value="Save" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- New Grade Modal -->
                <div class="modal fade" id="newGradeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="{{route("save-grade-scale")}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Add New Grade</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div id="table-grade-div">
                                        <div class="row">
                                            <div class="col-sm-6 col-sm-6">
                                                <div class="form-group">
                                                    <label for="">Grade Scale Name</label>
                                                    <input class="form-control text-box" type="text" placeholder="Grading Scale Name" name="grade_name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table style="width:100%;text-align: center" id="table-grade" class="table">
                                                <tr>
                                                    <th>Min(%)</th><th></th><th>Max(%)</th><th></th><th>Letter</th><th>Point</th><th>Color</th><th>Actions</th>
                                                </tr>
                                                <tr>
                                                    <td><input type="text" name="min_val1" size="3" value="90" class="grade-text-box onlyNumeric"></td>
                                                    <td>to</td>
                                                    <td><input type="text" name="max_val1" size="3" value="100" class="grade-text-box onlyNumeric"> </td>
                                                    <td>=</td>
                                                    <td><input type="text" name="grade_letter1" size="3" value="A" class="grade-text-box"> </td>
                                                    <td><input type="text" name="grade_point1" size="3" value="10" class="grade-text-box onlyNumeric"> </td>
                                                    <td><input type="color" name="color1" value="#00FF00" class=""></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td><input type="text" name="min_val2" size="3" value="80" class="grade-text-box onlyNumeric"></td>
                                                    <td>to</td>
                                                    <td><input type="text" name="max_val2" size="3" value="89" class="grade-text-box onlyNumeric"> </td>
                                                    <td>=</td>
                                                    <td><input type="text" name="grade_letter2" size="3" value="B" class="grade-text-box"> </td>
                                                    <td><input type="text" name="grade_point2" size="3" value="9" class="grade-text-box onlyNumeric"> </td>
                                                    <td><input type="color" name="color2" value="#0000FF" class=""></td>
                                                    <td></td>
                                                </tr>
                                            </table>
                                            <div align="right">
                                                <label id="addNewGradeValue" style="margin-top: 1%" class="btn btn-primary"> + Add</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="submit" value="Save" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Grade Edit Modal -->
                <div class="modal fade" id="gradeEditModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="{{route("edit-grade-scale")}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Grade</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div id="table-grade-edit-div">
                                        <div class="form-group">
                                            <label for="grade_name">Grade Name</label>
                                            <input type="text" class="form-control" placeholder="Grading Scale Name" id="grade_name" name="grade_name">
                                        </div>
                                        <table style="width:100%;text-align: center" id="table-grade-edit" class="table">
                                        </table>
                                        <div align="right">
                                            <label id="addNewGradeValue" class="btn btn-primary"> + Add</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="text" hidden name="grade_id" value="" id="grade_id">
                                    <input type="submit" value="Update" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        @endcan--}}

        <!-- Grade View Modal -->
            <div class="modal fade" id="gradeViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">View Grade</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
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
        //assessment end

        @if($show==0)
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
                var value       =   parseInt($(xx).val()) ;
                var maximum     =   parseInt(max);
                //console.log(sID,max,pass,type,typeID,aID,value);
                if (value>=0){
                    console.log('value>0');
                    if (value>max){
                        console.log('value>max');
                        console.log(value);
                        console.log(maximum);
                        alert("Greater then max value");
                        $(xx).val("");
                    }
                    else{
                        if ((type=="grade")||(type=="percentage")||(type=="actual_point")){
                            var percent=Math.round((($(xx).val()/max)*100),2);
                            console.log(percent,ass_lk_id);

                            $.ajax({
                                method      :   "post",
                                url         :   "{{route('update-student-grade')}}",
                                dataType    :   "json",
                                data        :   {
                                    // assessmentID    :   aID,
                                    ass_lk_id       :   ass_lk_id,
                                    studentID       :   sID,
                                    gradeValue      :   value,
                                    gradeType       :   type,
                                    gradeID         :   typeID,
                                    percent         :   percent,
                                   /* subject_id      :   "{{$subID}}",*/
                                    "_token"        :   "{{ csrf_token() }}",
                                },
                                beforeSend:function () {
                                    console.log("before send to update student grade");
                                },
                                success:function (response) {
                                    if(response.status=='success'){
                                        if(response.gradeType=="grade"){
                                            console.log("Grade success");
                                            $('#gradeLetter'+aID+sID).html(response.gradeLetter);
                                            $('#gradeLetter'+aID+sID).css("background-color",response.gradeColor);
                                        }
                                        else if(response.gradeType=="percentage"){
                                            console.log("Percentage success");
                                            console.log(percent);
                                            console.log('gradeLetter'+aID+sID);
                                            $('#gradeLetter'+aID+sID).html(percent+"%");
                                        }
                                        else if(response.gradeType=="actual_point"){
                                            console.log("Actual Point success");
                                        }
                                        else{
                                            console.log("Other");
                                        }
                                        console.log("Assessment grade save successfully......");
                                    }
                                    else if(response.status=='fail'){
                                        console.log('error....');
                                    }
                                },
                                error:function () {
                                    console.log("error in update student grade");
                                }
                            })
                        }
                    }
                }
                else if(value==""){
                    alert('Grade cant be null');
                }
                else {
                    console.log('inside else');
                    $(xx).val("");
                }
            /*}*/
        }
        //grade book end
        @endif

        $(function() {

            /*$('.select2').select2();*/

            $('#ass').removeClass("active show");
            $('#ass_link').removeClass("active show");
            $('#grd_book').addClass("active show");
            $('#grd_book_link').addClass("active show");
            /*var mytype  =   '{{$type}}';
            $('#ass').removeClass("active show");
            $('#ass_link').removeClass("active show");
            $('#grd_book').removeClass("active show");
            $('#grd_book_link').removeClass("active show");
            $('#grd_setup').removeClass("active show");
            $('#grd_setup_link').removeClass("active show");
            if (mytype=="grd_book"){
                $('#grd_book').addClass("active show");
                $('#grd_book_link').addClass("active show");
            }
            else if (mytype=="grd_setup"){
                $('#grd_setup').addClass("active show");
                $('#grd_setup_link').addClass("active show");
            }
            else if (mytype=="ass"){
                $('#ass').addClass("active show");
                $('#ass_link').addClass("active show");
            }
            else{

            }*/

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

            /*$('#table-grade-div').hide();
            $('#table-grade-edit-div').hide();
            $('#category_name_div').hide();*/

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

            /*$("#newAssessmentForm").submit(function() {
                console.log("aa");
                var errors=[];
                var check =0;
                if($("#category").val()==0){
                    //console.log('Please Select Category');
                    errors[check]="Please Select Category";
                    check++;
                    alert('Please Select Category');
                    return false;
                }
                if($("#gradePeriod").val()==0){
                    // console.log('Please Select Grade Period');
                    errors[check]   =   'Please Select Grade Period';
                    check++;
                    alert('Please Select Grade Period');
                    return false;
                }
                if($("#assessmentName").val()==""){
                    // console.log('Assessment Name');
                    errors[check]   =   'Enter Assessment Name';
                    check++;
                    alert('Enter Assessment Name');
                    return false;
                }
                if($("#maxPoint").val()<=0){
                    // console.log('max cant be null or negative');
                    errors[check]   =   'Maximum Point cant be a null or negative';
                    check++;
                    alert('Maximum Point cant be a null or negative');
                    return false;
                }
                if($("#passPoint").val()<=0){
                    // console.log('pass point cant be null or negative');
                    errors[check]   =   'Pass point cant be null or negative';
                    check++;
                    alert('Pass point cant be null or negative');
                    return false;
                }
                if((parseInt($("#maxPoint").val()))<(parseInt($("#passPoint").val()))){
                    // console.log('pass point should be less then or equal to max point');
                    errors[check]   =   'Pass point should be less then or equal to max point';
                    check++;
                    alert('Pass point should be less then or equal to max point');
                    return false;
                }
                // console.log($('input[name="appliesTo"]').val());
                if(($("#grading").val())==""){
                    // console.log('please choose grading');
                    errors[check]   =   'Please choose grading';
                    check++;
                    alert('Please choose grading');
                    return false;
                }
                if(($("#exam_type").val())==""){
                    // console.log('please choose exam type');
                    errors[check]   =   'Please choose exam type';
                    check++;
                    alert('Please choose exam type');
                    return false;
                }
                if(($("#startDate").val())==""){
                    // console.log('please choose start date');
                    errors[check]   =   'Select start date';
                    check++;
                    alert('Select start date');
                    return false;
                }
                if(($("#endDate").val())==""){
                    // console.log('please choose end date');
                    errors[check]   =   'Select end date';
                    check++;
                    alert('Select end date');
                    return false;
                }
                if($("input[name='appliesTo']:checked").val()=="section"){
                    if(($("#section").val())==""){
                        // console.log('please select section');
                        errors[check]   =   'Select a section';
                        check++;
                        alert('Select a section');
                        return false;
                    }
                }
                if($("input[name='appliesTo']:checked").val()=="subject"){
                    if(($("#subject").val())==""){
                        // console.log('please select subject');
                        errors[check]   =   'Select a subject';
                        check++;
                        alert('Select a subject');
                        return false;
                    }
                }


                if(check==0){
                    console.log("no error");
                    var apply    =  "";
                    var subjects =  [];
                    var sections =  [];
                    if($("input[name='appliesTo']:checked").val()=="all"){
                        apply="all";
                    }
                    else if($("input[name='appliesTo']:checked").val()=="subject"){
                        apply="subject";
                    }
                    else if($("input[name='appliesTo']:checked").val()=="section"){
                        apply = "section";
                    }
                    //return true;
                    var url = "{{route('save-assessment')}}";
                    var assessmentCategoryID   =  $("#category").val();
                    var assessmentName         =  $("#assessmentName").val();
                    var gradePeriod            =  $("#gradePeriod").val();
                    var assessmentMaxPoint     =  $("#maxPoint").val();
                    var assessmentPassPoint    =  $("#passPoint").val();
                    var publish                =  $("#publish").val();
                    var overAll                =  $("input[name='overall']:checked").val();
                    var grading                =  $("#grading").val();
                    var gradingID              =  0;

                    if($("#grading").val()=="Grades"){
                        gradingID=$("#allGrade").val();
                    }
                    else if($("#grading").val()=="Rubric"){
                        gradingID=0;
                    }
                    else {
                        gradingID=0;
                    }

                    var appliesTo            =  apply;

                    if($("input[name='appliesTo']:checked").val()=="subject"){
                        subjects= $('#subject').val();
                        sections=0;
                    }
                    else if($("input[name='appliesTo']:checked").val()=="section"){
                        sections=$('#section').val();
                        subjects=0;
                    }


                    var description          =  $("#description").val();
                    var startDate            =  $("#startDate").val();
                    var endDate              =  $("#endDate").val();
                    var attachment           =  "demo.jpg";
                    $.post(url, {
                            assessmentCategoryID  :   assessmentCategoryID ,
                            assessmentName        :   assessmentName,
                            assessmentMaxPoint    :   assessmentMaxPoint,
                            assessmentPassPoint   :   assessmentPassPoint,
                            publish               :   publish,
                            overAll               :   overAll,
                            gradePeriod           :   gradePeriod,
                            grading               :   grading,

                            gradingID             :   gradingID,

                            appliesTo             :   appliesTo,

                            subjects              :   subjects,
                            sections              :   sections,

                            description           :   description,
                            startDate             :   startDate,
                            endDate               :   endDate,
                            attachment            :   attachment,
                            exam_type             :   $("#exam_type").val(),

                            _token: "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                            } else {
                            }
                        })
                    return true;
                }
                return false;
            });*/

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
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid}, function (data) {
                    $('#sectionNew').empty();
                    // $('#subject').empty();
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
                    });
                    // $.each(data.classSubjects, function (index, subjectObj) {
                    //     $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    // });
                })
            });

            $('#class_sub').change(function () {
                var cid = $("#class_sub").val();
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid}, function (data) {
                    // $('#sectionNew').empty();
                    $('#subjectNew').empty();
                    /*$.each(data.allSection, function (index, sectionObj) {
                        $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
                    });*/
                    $.each(data.classSubjects, function (index, subjectObj) {
                        $('#subjectNew').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    });
                })
            });

            $('#editMyClassSec').change(function () {
                var cid = $("#editMyClassSec").val();
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid}, function (data) {
                    $('#editMySection').empty();
                    // $('#subject').empty();
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#editMySection').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
                    });
                    // $.each(data.classSubjects, function (index, subjectObj) {
                    //     $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    // });
                })
            });

            $('#editMyClassSub').change(function () {
                var cid = $("#editMyClassSub").val();
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid}, function (data) {
                    // $('#sectionNew').empty();
                    $('#editMySubject').empty();
                    /*$.each(data.allSection, function (index, sectionObj) {
                        $('#sectionNew').append('<option value="' + sectionObj.id + '">' + sectionObj.code + '</option>')
                    });*/
                    $.each(data.classSubjects, function (index, subjectObj) {
                        $('#editMySubject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    });
                })
            });

            $("#clas_ass").change(function () {
                var cid = $("#clas_ass").val();
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid}, function (data) {
                    // $('#section').empty();
                    $('#subject_ass').empty();
                    // $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject_ass').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    /*$.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });*/
                    $.each(data.classSubjects, function (index, subjectObj) {
                        $('#subject_ass').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
                    });
                })
            });

        });
    </script>
@endsection
