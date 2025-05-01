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
                        <div class="box-body">
                            <div id="basicwizard">
                                <div class="tab-content box-body mt-0 b-0 mb-0">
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
                                                                                <option value="" selected disabled hidden>Select Subjectsssss</option>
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
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <button type="submit" class="btn btn-primary" style="box-shadow: none;">Search</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @if($show==0)
                                                                    <div class="col-2">
                                                                        <div class="form-group">
                                                                            <div class="input-group">
                                                                                @if($gpClsSubLk)
                                                                                    @if($gpClsSubLk->avg_grade==null)
                                                                                       {{-- <span @if($open==1)  disabled @else onclick="gPCalculate()" @endif class="btn btn-primary" style="box-shadow: none;">Close GP</span>
                                                                                        @if($open==1)<span style="color: red">All Assessment(s) Not Closed</span>@endif--}}
                                                                                    @else
                                                                                       {{-- <span @if($open==1)  disabled @else onclick="gPCalculate()" @endif class="btn btn-primary" style="box-shadow: none;">Re-Close GP</span>--}}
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
                                            <!-- tavb grd_book starts -->
                                            <form method="POST" enctype="multipart/form-data" action="{{route('assessment-value-import',[$retrieveSubjectSectionID,$subID,$selectedGradePeriod,$retrieveClassID->id,"classwise"])}}">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-4">
                                                        <input type="file" name="file" class="form-control">
                                                        <a href="{{route('grade-book-sample',[$retrieveSubjectSectionID,$subID,$selectedGradePeriod,$retrieveClassID->id, $gr_setup_id,'sample_classwise_data'])}}" style="font-weight: bold">Download sample</a>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="submit" class="btn btn-success btn-sm" style="margin-top: 1%">submit</button>
                                                    </div>
                                                    <div class="col-3">
                                                        <h3 class="text-success">{{$className}}</h3>
                                                    </div>
                                                    <div class="col-3">
                                                        <a href="{{route('grade-book-sample',[$retrieveSubjectSectionID,$subID,$selectedGradePeriod,$retrieveClassID->id, $gr_setup_id,"classwise_data"])}}" style="font-weight: bold"><i class="fa fa-download" style="font-size:24px;color:green"></i> Download Grade Book</a>
                                                    </div>
                                                </div>
                                            </form>

                                            <div align="right">
                                                <a class="btn btn-success btn-sm" href="{{route('students-classwise-grade-book',[$clas, $selectedGradePeriod, $subID])}}" >All Section</a>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="grade_book_table" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                                                    <thead>
                                                    <tr>
                                                        <th>Sl No.</th>
                                                        <th>Roll No</th>
                                                        <th>Unique Id</th>
                                                        <th>Name</th>
                                                        @if($gradeSettings->display_over_all_score==1)
                                                            <th hidden>Overall</th>
                                                        @endif
                                                        @foreach($allAssessments as $assessment)
                                                            <th>{{$assessment->acName}}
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
                                                        <th>Sub Total</th>
                                                        <th>Sub Remark</th>
                                                        <th>Remark</th>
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
                                                                    <a href="{{route('stud-grade-book',[$sfn['id'],$sess_id])}}">{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</a></td>
                                                                @foreach($allAssessments as $ass_id=>$assessment)
                                                                    <td>
                                                                        @php $check =   0; @endphp
                                                                        @php $gradeValue =   0; @endphp

                                                                        @php
                                                                            $stdAssValue  = \App\Services\MyHelper::getAssessmentGradeNewClasswise($subID,$assessment->aID,$selectedGradePeriod,$sfn['id'],null,$assessment->acID)
                                                                        @endphp

                                                                        @can("grade-book-write")
                                                                            @if(!in_array('grade-book-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                @if($assessment->enable==false)
                                                                                    @if($stdAssValue[3]<>1)
                                                                                        <input type="text" id="setGradeNew" name="setGradeNew" value="{{$stdAssValue[0]}}" style="width: 4em" @if($assessment->grade_scale_type<>"manual_entry") class="onlyNumeric" @endif size="2" onblur="setGradeNew(this,'{{$sfn['id']}}','{{$assessment->max_point}}','{{$assessment->pass_point}}','{{$assessment->grade_scale_type}}','{{$assessment->grade_scale_id}}','{{$assessment->aID}}','{{$assessment->aName}}','{{$selectedGradePeriod}}','{{$subID}}','{{$clas}}','{{$gr_setup_id}}')" @if(!$assessment->record_enable) disabled @endif>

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
                                                                        @can("grade-book-value-delete")
                                                                            @if(!in_array('grade-book-value-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                @if($stdAssValue[0]<>"")
                                                                                    <span class="fa fa-trash"  style="color: red" onclick="deleteAssignmentValue('{{$sfn['id']}}','{{$assessment->aName}}','{{$selectedGradePeriod}}','{{$subID}}','{{$clas}}','{{$gr_setup_id}}')"></span>
                                                                                @else
                                                                                    <span class="badge badge-pill" id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></span>
                                                                                    <label id="gradeLetter{{$assessment->aID}}{{$sfn['id']}}"></label>



                                                                                    <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$sfn['id']}}','{{$assessment->aName}}','{{$selectedGradePeriod}}','{{$subID}}','{{$clas}}','{{$gr_setup_id}}')" name="course" id="abs{{$assessment->aID}}{{$sfn['id']}}">
                                                                                    <label for="abs{{$assessment->aID}}{{$sfn['id']}}" class="text-success form-label">ABS</label>
                                                                                @endif
                                                                                <span id="result{{$assessment->aID}}{{$sfn['id']}}" class="badge badge-pill" style="background: red" @if($stdAssValue[4]=="") hidden @endif>Fail</span>
                                                                                @if($stdAssValue[2]<>"")
                                                                                    Rk:{{$stdAssValue[2]}} (Cont:{{$stdAssValue[1]}})
                                                                                @endif

                                                                            @endif
                                                                        @endcan
                                                                    </td>
                                                                @endforeach
                                                                @php
                                                                    $Sub_Remark = App\models\AcademicProcess\AcademicLinkSubjectClass::join('student_subject_remarks as ssr','ssr.link_sub_id','academic_link_subject_classes.id')->where([
  'academic_link_subject_classes.subject_id' => $subID,
  'ssr.std_id' => $sfn['id'],
  'ssr.gp_id' => $selectedGradePeriod,
])->first();
                                                                @endphp
                                                                <td>
                                                                    @if($Sub_Remark){{$Sub_Remark->contribution}}
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($Sub_Remark){{$Sub_Remark->result}}@endif
                                                                </td>
                                                                <td>
                                                                    @php
                                                                        $remark = \App\Services\MyHelper::getStdSubRemark($selectedGradePeriod,$retrieveClassID->id,$subID,$sfn['id'])
                                                                    @endphp
                                                                    <input type="text" id="remark" class="form-control" onblur="stdSubjectRemark(this,'{{$sfn['id']}}')" value="{{$remark[0]}}" size="50"> Rank:{{$remark[2]}} Mark:{{$remark[1]}}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                    </tbody>
                                                    <tfoot>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        @if($gradeSettings->display_over_all_score==1)
                                                            <td hidden></td>
                                                        @endif
                                                        <td></td>
                                                        @foreach($allAssessments as $assessment)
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
                                                               {{-- {{$assessment->aName}} [@if($assessment->record_enable) <span style="color: green">Open</span> @else <span style="color: red">Closed</span> @endif]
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
                                                                        @else
                                                                            <button class="btn btn-success btn-sm  LinkID" data-bs-toggle="modal" data-bs-target="#PublishModel" data-link="{{$assessment->ass_link_id}} "style="margin-top: 2%" >Publish</button>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                                @if($assessment->carry_type_id !== null)
                                                                    <br>
                                                                    <button class="btn btn-sm btn-round clsCarry" style="background-color: #fdbf0e" data-link="{{$assessment->ass_link_id}}">generate carry forward</button>
                                                                @endif
--}}
                                                            </td>
                                                        @endforeach
                                                        <td>
                                                            @if($gpClsSubLk)
                                                                AVG: {{$gpClsSubLk->avg_grade}}<br>
                                                                Highest: {{$gpClsSubLk->highest_grade}}<br>
                                                                Lowest: {{$gpClsSubLk->lowest_grade}}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- tavb grd_book ends -->

                                            @endcan
                                </div>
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

        function deleteAssignmentValue(std,ass_lk_id,gp_id,subID,clas,gr_setup_id){
            console.log(std,ass_lk_id);
            var c=confirm("Do you want to delete?");
            if(c===true){
                $.ajax({
                    method      : "DELETE",
                    url         : "{{route('delete-assessment-student-value-new')}}",
                    dataType    : "json",
                    data        : {
                        studentID    :  std,
                        ass_lk_id    :  ass_lk_id,
                        gp_id    :  gp_id,
                        subID    :  subID,
                        clas    :  clas,
                        gr_setup_id    :  gr_setup_id,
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

        function setGradeNew(xx,sID,max,pass,type,typeID,aID,ass_lk_id,gp_id,subID,clas,gr_setup_id) {
            console.log('aaaaaa');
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
                                url: "{{route('update-student-grade-new')}}",
                                dataType: "json",
                                data: {
                                    // assessmentID    :   aID,
                                    ass_lk_id: ass_lk_id,
                                    subID: subID,
                                    clas: clas,
                                    gp_id: gp_id,
                                    gr_setup_id: gr_setup_id,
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
                                    console.log(response.status);
                                    if (response.status == 'success') {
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
                                    else if (response.status == 'error'){
                                        alert("Assessment not link for this section");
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
                        url: "{{route('update-student-grade-new')}}",
                        dataType: "json",
                        data: {
                            // assessmentID    :   aID,
                            ass_lk_id: ass_lk_id,
                            subID: subID,
                            clas: clas,
                            gp_id: gp_id,
                            gr_setup_id: gr_setup_id,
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
                            else if (response.status == 'error'){
                                alert("Assessment not link for this section");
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

        function clsAbs(that,sID,ass_lk_id,gp_id,subID,clas,gr_setup_id){
            let isChecked = $(that).is(':checked');
            let status =    0;
            if(isChecked){
                status  =   1;
            }
            console.log(isChecked,sID,ass_lk_id)

            $.ajax({
                method: "post",
                url: "{{route('update-student-grade-abs-new')}}",
                dataType: "json",
                data: {
                    ass_lk_id: ass_lk_id,
                    gp_id: gp_id,
                    subID: subID,
                    clas: clas,
                    gr_setup_id: gr_setup_id,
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
                    else if (response.status == 'error'){
                        alert("Assessment not link for this section");
                    }
                },
                error: function () {
                    console.log("error in update student grade");
                }
            })

        }

        function stdSubjectRemark(that,sID,gr_setup_id){
            let remark = $(that).val();
            console.log(sID)
            $.ajax({
                method: "post",
                url: "{{route('update-student-grade-remark-new')}}",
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
    </script>
@endsection
