@extends('layouts_new.master')
@section('title')
    Transcript Class Subject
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
            #demoDW {
            width: 100%;
            max-height: 500px;
            overflow: auto;
        }

        /* (B) STICKY HEADERS */
        #grade_book_table th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
        #grade_book_table th[scope=row] {
            left: 0;
            z-index: 1;
        }
        #grade_book_table th { background: #e4ebff; }
        #grade_book_table td { background: #f9fafc; }
    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Link Class Subject Assessment </a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Link Class Subject Assessment</li>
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
                                <div class="tab-pane m-t-10" id="cls_sub_ass">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group clearfix">
                                                <form id="myForm" action="{{route('retrieve-CoScholastic_Attendance')}}" method="get">
                                                    @csrf
                                                    <div class="row">
                                                        @if($show==0)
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
                                                                <div class="col-2" id="abiSpecialDiv" hidden>
                                                                    <div class="form-group">
                                                                        <select name="special" id="special" class="form-control select2" style="width: 100%">
                                                                            <option value="" selected disabled>Select Specialization</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select name="clas" id="clas" required class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Class</option>
                                                                        @foreach($allClasses as $singleClass)
                                                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select required id="section" name="section" class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Section</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                           {{-- <div class="col-2">
                                                                <div class="form-group">
                                                                    <select required id="subject" name="subject"  class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Subject</option>
                                                                    </select>
                                                                </div>
                                                            </div>--}}
                                                            {{--                                                                @if($gradeSettings->grade_period==1)--}}
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select id="gradePeriod" name="gradePeriod" required class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Grade Period</option>
                                                                        {{--@foreach($allGradePeriod as $singleGradePeriod)
                                                                            <option value="{{$singleGradePeriod->id}}">{{$singleGradePeriod->name}}</option>
                                                                        @endforeach--}}
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            {{--                                                                @endif--}}

                                                        @else
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select name="clas" id="clas" required class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Class</option>
                                                                        @foreach($allClasses as $singleClass)
                                                                            <option value="{{$singleClass->id}}" @if($singleClass->id==$retrieveClassID->id) selected @endif>{{$singleClass->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select required id="section" name="section" class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Section</option>
                                                                        @foreach($allClassSections as $singleSection)
                                                                            <option value="{{$singleSection->id}}" @if($singleSection->id==$retrieveSubjectSectionID) selected @endif>{{$singleSection->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            {{--<div class="col-2">
                                                                <div class="form-group">
                                                                    <select required id="subject" name="subject"  class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Subject</option>
                                                                        @foreach($allClassSubjects as $singleSubject)
                                                                            <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>--}}
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select id="gradePeriod" name="gradePeriod" @if(count($allGradePeriod)>0) required @endif class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Grade Period</option>
                                                                        @foreach($allGradePeriod as $singleGradePeriod)
                                                                            <option value="{{$singleGradePeriod->id}}" @if($selectedGradePeriod==$singleGradePeriod->id) selected @endif>{{$singleGradePeriod->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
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
                                                @if($show==1)
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        Total working days:
                                                        <input type="text" name="sec_working-days" class="form-control onlyNumeric" onblur="clsAttendance(this,'total')" @if($checkSecAtt) value="{{$checkSecAtt->total_work_days}}" @endif>
                                                    </div>
                                                    <div class="col-md-2">
                                                        Section Avg(%):
                                                        <input type="text" name="sec_working-days" class="form-control onlyNumeric" onblur="clsAttendance(this,'secAvg')" @if($checkSecAtt) value="{{$checkSecAtt->sec_avg_percentage}}" @endif>
                                                    </div>
                                                    <div class="col-md-2">
                                                        Type :
                                                        <select name="" id="" class="form-control" onchange="changeType(this)">
                                                            {{--<option value="select" disabled selected>Select</option>--}}
                                                            <option value="attendance">Attendance</option>
                                                            <option value="cls_teacher">Class Teacher</option>
                                                            {{--@can('skills-entry')
                                                                @if(!in_array('skills-entry', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <option value="skills">Skills</option>
                                                                @endif
                                                            @endcan
                                                            @can('coscholastic-entry')
                                                                @if(!in_array('coscholastic-entry', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <option value="coscholastic">CoScholastic</option>
                                                                @endif
                                                            @endcan
                                                            @can('discipline-entry')
                                                                @if(!in_array('discipline-entry', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <option value="discipline">Discipline</option>
                                                                @endif
                                                            @endcan--}}
                                                            @foreach($skill_types as $type)
                                                                <option value="{{$type->id}}">{{$type->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2 selectbox" hidden>
                                                        Element :
                                                        <select name="" id="AllElement" class="form-control" onchange="changeElement(this)">

                                                        </select>
                                                    </div>
                                                    <div class="col-md-2" style="margin-left: 5%; margin-top: 2%">
                                                        <a class="btn btn-success btn-sm" href="{{route('transcript_students-classwise',[$clas, $selectedGradePeriod])}}" >All Section</a>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <form action="{{route('import-coscholastic',[$retrieveSubjectSectionID,$selectedGradePeriod])}}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <a href="" style="font-weight: bold">Download sample</a>
                                                            <input type="file" name="file" class="form-control">
                                                            <div class="col-4">
                                                                <button type="submit" class="btn btn-success btn-sm" style="margin-top: 1%">submit</button>
                                                                <a href="{{route('export-coscholastic',[$retrieveSubjectSectionID,$selectedGradePeriod,"section"])}}">Export</a>
                                                            </div>
                                                        </form>
                                                    </div>

                                                </div>
                                                    <div align="right">
                                                        <a href="{{route('generate-transcript-sectionwise',[$retrieveSubjectSectionID,$selectedGradePeriod])}}" target="_blank">Generate For All Sections</a>
                                                    </div>

                                                @endif

                                                @if($show==1)
                                                    <div class="row">
                                                    <div class="col-md-12 col-lg-12">
                                                        <div class="cardabi">
                                                            <div class="box-body">
                                                                <div align="right">
                                                                    <button class="btn btn-sm" onClick="doExport('#grade_book_table', {type: 'excel'});" style="background-color: green; color: white"> EXCEL </button>
                                                                </div>
                                                                <div  class="table-responsive" style="height: 600px;overflow: scroll">
                                                                    <table id="grade_book_table" class="table data-table table-bordered table-vcenter text-nowrap">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Sl No.</th>
                                                                            <th>Roll No</th>
                                                                            <th>Unique Id</th>
                                                                            <th>Name</th>
                                                                            <th class="elementattendance" colspan="2">Attendance Days</th>
                                                                            <th class="elementattendance" colspan="2" >Attendance Remark</th>
                                                                            <th class="elementcls_teacher" hidden>Class Teacher Remark</th>
                                                                            <th class="elementcls_teacher" hidden>Result</th>
                                                                            <th class="elementcls_teacher" hidden>Result Remark</th>
                                                                            <th class="elementcls_teacher" hidden>MBTI Type</th>
                                                                            @foreach($allElements as $ele)
                                                                                <th class="element{{$ele->skId}} ele{{$ele->id}}" hidden>{{$ele->element}}</th>
                                                                                <th class="element{{$ele->skId}} ele{{$ele->id}}" hidden>{{$ele->element}} Comment</th>
                                                                            @endforeach
                                                                            {{--@can('skills-entry')
                                                                                @if(!in_array('skills-entry', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    @foreach($skillsElements as $sk)
                                                                                        <th class="skills" hidden>{{$sk->element}}</th>
                                                                                        <th class="skills" hidden>{{$sk->element}} Comment</th>
                                                                                    @endforeach
                                                                                @endif
                                                                            @endcan
                                                                            @can('coscholastic-entry')
                                                                                @if(!in_array('coscholastic-entry', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    @foreach($coElements as $co)
                                                                                        <th class="coscholastic" hidden>{{$co->element}}</th>
                                                                                        <th class="coscholastic" hidden>{{$co->element}} Comment</th>
                                                                                    @endforeach
                                                                                @endif
                                                                            @endcan

                                                                            @can('discipline-entry')
                                                                                @if(!in_array('discipline-entry', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    @foreach($disciplineElements as $dis)
                                                                                        <th class="discipline" hidden>{{$dis->element}}</th>
                                                                                        <th class="discipline" hidden>{{$dis->element}} Comment</th>
                                                                                    @endforeach
                                                                                @endif
                                                                            @endcan--}}

                                                                           {{-- <th>Action</th>--}}

                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @php $sl=0; @endphp
                                                                            @foreach($details as $key=>$sfn)
                                                                                @php $sl++; @endphp
                                                                                <tr>
                                                                                    <td>{{$sl}}</td>
                                                                                    <td>{{$sfn['roll_number']}}</td>
                                                                                    <td>{{$sfn['id_no']}}</td>
                                                                                    <th scope="row">
                                                                                        <div class="avatar">
                                                                                            <img src="{{$sfn['photo_thumbnail']}}" alt="png">
                                                                                        </div>
                                                                                        <a href="{{route('stud-grade-book',[$sfn['id'],$sess_id])}}">{{\App\Services\MyHelper::getUserDetail("student",$sfn['id'])}}</a></th>
                                                                                    @php
                                                                                        $stdAttCls    =   \App\Services\MyHelper::attendanceAndClsTeacher($selectedGradePeriod,$sfn['id'],$retrieveSubjectSectionID);
                                                                                    @endphp

                                                                                    <td class="elementattendance" >
                                                                                        <input type="text" name=""
                                                                                               id="" onblur="stdAttendance(this,'stdPresent','{{$sfn['id']}}')" value="{{$stdAttCls[0]}}" size="3"> @if($stdAttCls[1]<>'')
                                                                                            <span>{{$stdAttCls[1]}} %</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td class="elementattendance" >
                                                                                        {{$stdAttCls[0]}}
                                                                                    </td>
                                                                                    <td class="elementattendance" >
                                                                                        @php
                                                                                            $Remark  = "";
                                                                                                $GP = \App\models\AssessmentGradings\GradePeriod::where([ 'acc_session_id' => $sess_id, 'id' => $selectedGradePeriod])->first();
    if($GP->attend_remark_id <> null){
    $Remark = \App\models\AssessmentGradings\Remark::where([ 'acc_sess_id' => $sess_id,  'id' => $GP->attend_remark_id])->first();
    }
    if($Remark){
    $RemarkElement = \App\models\AssessmentGradings\RemarkElement::where(['remark_id' => $Remark->id])->get();
    }
                                                                                        @endphp
                                                                                        @if($GP->attend_remark_id <> null)
                                                                                            <div class="remark{{$sfn['id']}}">
                                                                                                <select class="form-control select2" onchange="updateRemark(this,'{{$sfn['id']}}')" style="width: 100%">
                                                                                                    <option value="" disabled selected>Select</option>
                                                                                                    @foreach($RemarkElement as $rem)
                                                                                                        <option value="{{$rem->name}}" @if($stdAttCls[2] == $rem->name) selected @endif >{{$rem->name}}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        @else
                                                                                        <input type="text" name=""
                                                                                               id="" onblur="stdAttendance(this,'stdPresentComment','{{$sfn['id']}}')" value="{{$stdAttCls[2]}}">
                                                                                        @endif
                                                                                        <div class="hideComment{{$sfn['id']}}" hidden>
                                                                                            <input type="text" name="" class=""
                                                                                               id="" onblur="stdAttendance(this,'stdPresentComment','{{$sfn['id']}}')" value="{{$stdAttCls[2]}}">
                                                                                        </div>
                                                                                        @if($GP->attend_remark_id <> null)
                                                                                        <input type="button" class="show btn btn-xs btn-primary" value="manual" data-id="{{$sfn['id']}}" id="manual{{$sfn['id']}}">
                                                                                        @endif
                                                                                    </td>
                                                                                    <td class="elementattendance" >
                                                                                        {{$stdAttCls[2]}}
                                                                                    </td>
                                                                                    <td  class="elementcls_teacher" hidden>
                                                                                        @php
                                                                                            $Remarkcls_teaRemark = "";
                                                                                                $cls_teaGPRemark = \App\models\AssessmentGradings\GradePeriod::where([ 'acc_session_id' => $sess_id, 'id' => $selectedGradePeriod])->first();
    if($cls_teaGPRemark->cls_tea_remark_id <> null){
    $Remarkcls_teaRemark = \App\models\AssessmentGradings\Remark::where([ 'acc_sess_id' => $sess_id,  'id' => $cls_teaGPRemark->cls_tea_remark_id])->first();
    }
    if($Remarkcls_teaRemark){
    $RemarkElementcls_teaRemark = \App\models\AssessmentGradings\RemarkElement::where(['remark_id' => $Remarkcls_teaRemark->id])->get();
    }
                                                                                        @endphp
                                                                                        @if($cls_teaGPRemark->cls_tea_remark_id <> null)
                                                                                            <div class="remarkclsTea{{$sfn['id']}}">
                                                                                                <select class="form-control select2" onchange="updateRemarkclsTea(this,'clsTea','{{$sfn['id']}}')" style="width: 100%" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                                    <option value="" disabled selected>Select</option>
                                                                                                    @foreach($RemarkElementcls_teaRemark as $rem)
                                                                                                        <option value="{{$rem->name}}" @if($stdAttCls[3] == $rem->name) selected @endif >{{$rem->name}}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        @else
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="remarkCls(this,'clsTeacherRemark','{{$sfn['id']}}')" value="{{$stdAttCls[3]}}" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                        @endif
                                                                                        <div class="hideCommentclsTea{{$sfn['id']}}" hidden @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="remarkCls(this,'clsTeacherRemark','{{$sfn['id']}}')" value="{{$stdAttCls[3]}}" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                        </div>
                                                                                        @if($cls_teaGPRemark->cls_tea_remark_id <> null)
                                                                                        <input type="button" class="showclsTea btn btn-xs btn-primary" value="manual" data-id="{{$sfn['id']}}" id="manualclsTea{{$sfn['id']}}">
                                                                                        @endif

                                                                                    </td>
                                                                                    <td class="elementcls_teacher" hidden>
                                                                                        <select name=""
                                                                                                id="" onchange="remarkCls(this,'result','{{$sfn['id']}}')" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                            <option value="" disabled selected>Select</option>
                                                                                            <option  @if($stdAttCls[4]=="pass") selected @endif value="pass">Pass</option>
                                                                                            <option  @if($stdAttCls[4]=="fail") selected @endif value="fail">Fail</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td  class="elementcls_teacher" hidden>
                                                                                        @php
                                                                                            $RemarkResultRemark = "";
                                                                                                $ResultGPRemark = \App\models\AssessmentGradings\GradePeriod::where([ 'acc_session_id' => $sess_id, 'id' => $selectedGradePeriod])->first();
    if($ResultGPRemark->gp_remark_id <> null){
    $RemarkResultRemark = \App\models\AssessmentGradings\Remark::where([ 'acc_sess_id' => $sess_id,  'id' => $ResultGPRemark->gp_remark_id])->first();
    }
    if($RemarkResultRemark){
    $RemarkElementResultRemark = \App\models\AssessmentGradings\RemarkElement::where(['remark_id' => $RemarkResultRemark->id])->get();
    }
                                                                                        @endphp
                                                                                        @if($ResultGPRemark->gp_remark_id <> null)
                                                                                            <div class="remarkResult{{$sfn['id']}}">
                                                                                                <select class="form-control select2" onchange="updateRemarkclsTea(this,'result','{{$sfn['id']}}')" style="width: 100%" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                                    <option value="" disabled selected>Select</option>
                                                                                                    @foreach($RemarkElementResultRemark as $rem)
                                                                                                        <option value="{{$rem->name}}" @if($stdAttCls[5] == $rem->name) selected @endif >{{$rem->name}}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        @else
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="remarkCls(this,'resultRemark','{{$sfn['id']}}')" value="{{$stdAttCls[5]}}" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                        @endif
                                                                                        <div class="hideCommentResult{{$sfn['id']}}" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="remarkCls(this,'resultRemark','{{$sfn['id']}}')" value="{{$stdAttCls[5]}}" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                        </div>
                                                                                        @if($ResultGPRemark->gp_remark_id <> null)
                                                                                        <input type="button" class="showResult btn btn-xs btn-primary" value="manual" data-id="{{$sfn['id']}}" id="manualResult{{$sfn['id']}}">
                                                                                        @endif

                                                                                    </td>
                                                                                    <td class="elementcls_teacher" hidden>
                                                                                        <select name=""
                                                                                                id="" onchange="remarkCls(this,'personality','{{$sfn['id']}}')" @if($cls_teaGPRemark->gp_remark_grade_id <> null) disabled @endif>
                                                                                            <option value="" disabled selected>Select</option>
                                                                                            <option @if($stdAttCls[7]=="ISTJ") selected @endif value="ISTJ">ISTJ</option>
                                                                                            <option @if($stdAttCls[7]=="ISFJ") selected @endif value="ISFJ">ISFJ</option>
                                                                                            <option @if($stdAttCls[7]=="INFJ") selected @endif value="INFJ">INFJ</option>
                                                                                            <option @if($stdAttCls[7]=="INTJ") selected @endif value="INTJ">INTJ</option>
                                                                                            <option @if($stdAttCls[7]=="ISTP") selected @endif value="ISTP">ISTP</option>
                                                                                            <option @if($stdAttCls[7]=="ISFP") selected @endif value="ISFP">ISFP</option>
                                                                                            <option @if($stdAttCls[7]=="INFP") selected @endif value="INFP">INFP</option>
                                                                                            <option @if($stdAttCls[7]=="INTP") selected @endif value="INTP">INTP</option>
                                                                                            <option @if($stdAttCls[7]=="ESTP") selected @endif value="ESTP">ESTP</option>
                                                                                            <option @if($stdAttCls[7]=="ESFP") selected @endif value="ESFP">ESFP</option>
                                                                                            <option @if($stdAttCls[7]=="ENFP") selected @endif value="ENFP">ENFP</option>
                                                                                            <option @if($stdAttCls[7]=="ENTP") selected @endif value="ENTP">ENTP</option>
                                                                                            <option @if($stdAttCls[7]=="ESTJ") selected @endif value="ESTJ">ESTJ</option>
                                                                                            <option @if($stdAttCls[7]=="ESFJ") selected @endif value="ESFJ">ESFJ</option>
                                                                                            <option @if($stdAttCls[7]=="ENFJ") selected @endif value="ENFJ">ENFJ</option>
                                                                                            <option @if($stdAttCls[7]=="ENTJ") selected @endif value="ENTJ">ENTJ</option>
                                                                                        </select>
                                                                                    </td>

                                                                                    @foreach($allElements as $key_ele=>$ele)
                                                                                        @php
                                                                                            $mySkill = \App\Services\MyHelper::checkStdSkill($ele->id,$sfn['id'],$ele->skSecId)
                                                                                        @endphp
                                                                                       {{-- @php
                                                                                            $RemarkcoRemark = "";
                                                                                                $GPcoRemark = \App\models\AssessmentGradings\GradePeriod::where([ 'acc_session_id' => $sess_id, 'id' => $selectedGradePeriod])->first();
    if($GPcoRemark->co_remark_id <> null){
    $RemarkcoRemark = \App\models\AssessmentGradings\Remark::where([ 'acc_sess_id' => $sess_id,  'id' => $GPcoRemark->co_remark_id])->first();
    }
    if($RemarkcoRemark){
    $RemarkElementcoRemark = \App\models\AssessmentGradings\RemarkElement::where(['remark_id' => $RemarkcoRemark->id])->get();
    }
                                                                                        @endphp--}}
                                                                                    @php
                                                                                        $RemarkElementcoRemark = \App\Services\MyHelper::getRemark($ele->id);
                                                                                    @endphp
                                                                                        <td class="element{{$ele->skId}} ele{{$ele->id}}" hidden>
                                                                                            @if($mySkill[3] <> 1)
                                                                                            <input type="text" name="" class="coScholasticRemark{{$sfn['id']}}{{$ele->id}}" id="" onblur="updateData(this,'category','{{$ele->id}}','grade','','{{$sfn['id']}}','{{$ele->skSecId}}')" value="{{$mySkill[0]}}" size="3">
                                                                                            <span>{{$mySkill[1]}}</span>
                                                                                                @if($mySkill[0]<>"")
                                                                                                    <span class="glyphicon glyphicon-trash"  style="color: red" onclick="deleteValue('{{$ele->skSecId}}','{{$sfn['id']}}','{{$ele->id}}')"></span>
                                                                                                @else
                                                                                                    <input type="checkbox" class="custom-control-input" onclick="clsAbs(this,'{{$ele->skSecId}}','{{$sfn['id']}}','{{$ele->id}}')" id="abs{{$ele->skSecId}}{{$sfn['id']}}{{$ele->id}}">
                                                                                                    <label for="abs{{$ele->skSecId}}{{$sfn['id']}}{{$ele->id}}" class="text-success form-label">ABS</label>
                                                                                                @endif
                                                                                            @else
                                                                                                ABS
                                                                                                <span class="glyphicon glyphicon-trash"  style="color: red" onclick="deleteValue('{{$ele->skSecId}}','{{$sfn['id']}}','{{$ele->id}}')"></span>
                                                                                            @endif

                                                                                        </td>
                                                                                        <td class="element{{$ele->skId}} ele{{$ele->id}}" hidden>
                                                                                            <div  class="coScholasticRemark{{$sfn['id']}}{{$ele->id}}">
                                                                                            @if($mySkill[3] <> 1)
                                                                                            @if($ele->remark_id <> null)
                                                                                                <div class="remarkcoScholastic{{$sfn['id']}}{{$ele->id}}">
                                                                                                    <select class="form-control select2" onchange="updateRemarkcoScholastic(this,'{{$ele->id}}','{{$sfn['id']}}','{{$ele->skSecId}}')" style="width: 100%">
                                                                                                        <option value="" disabled selected>Select</option>
                                                                                                        @foreach($RemarkElementcoRemark as $rem)
                                                                                                            <option value="{{$rem->name}}" @if($mySkill[2] == $rem->name ) selected @endif>{{$rem->name}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            @else
                                                                                                <input type="text" name=""
                                                                                                       id="" onblur="updateData(this,'category','{{$ele->id}}','comment','','{{$sfn['id']}}','{{$ele->skSecId}}')" value="{{$mySkill[2]}}">
                                                                                            @endif


                                                                                            <div class="hideCommentcoScholastic{{$sfn['id']}}{{$ele->id}}"  hidden>
                                                                                                <input type="text" name=""
                                                                                                       id="" onblur="updateData(this,'category','{{$ele->id}}','comment','','{{$sfn['id']}}','{{$ele->skSecId}}')" value="{{$mySkill[2]}}">
                                                                                            </div>
                                                                                                @if($ele->remark_id <> null)
                                                                                                    <input type="button" class="showcoScholastic btn btn-xs btn-primary" value="manual" data-id="{{$sfn['id']}}" data-element="{{$ele->id}}" id="manualcoScholastic{{$sfn['id']}}{{$ele->id}}">
                                                                                                @endif
                                                                                            @else
                                                                                                ABS
                                                                                            @endif
                                                                                            </div>
                                                                                            @if($mySkill[2]<>"")
                                                                                                <span class="glyphicon glyphicon-trash"  style="color: red" onclick="deleteValue('{{$ele->skSecId}}','{{$sfn['id']}}','{{$ele->id}}')"></span>
                                                                                            @endif
                                                                                        </td>
                                                                                    @endforeach
                                                                                    {{--@foreach($skillsElements as $skill)
                                                                                        @php
                                                                                            $mySkill = \App\Services\MyHelper::checkStdSkill($skill->id,$sfn['id'])
                                                                                        @endphp
                                                                                        <td class="skills" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$skill->id}}','grade','','{{$sfn['id']}}')" value="{{$mySkill[0]}}" size="3">
                                                                                            <span>{{$mySkill[1]}}</span>
                                                                                        </td>
                                                                                        <td class="skills" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$skill->id}}','comment','','{{$sfn['id']}}')" value="{{$mySkill[2]}}">
                                                                                        </td>
                                                                                    @endforeach

                                                                                    @foreach($coElements as $co)
                                                                                        @php
                                                                                            $mySkill = \App\Services\MyHelper::checkStdSkill($co->id,$sfn['id'])
                                                                                        @endphp
                                                                                        <td class="coscholastic" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$co->id}}','grade','','{{$sfn['id']}}')" value="{{$mySkill[0]}}" size="3">
                                                                                            <span>{{$mySkill[1]}}</span>
                                                                                        </td>
                                                                                        <td class="coscholastic" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$co->id}}','comment','','{{$sfn['id']}}')" value="{{$mySkill[2]}}">
                                                                                        </td>
                                                                                    @endforeach

                                                                                    @foreach($disciplineElements as $dis)
                                                                                        @php
                                                                                            $mySkill = \App\Services\MyHelper::checkStdSkill($dis->id,$sfn['id'])
                                                                                        @endphp
                                                                                        <td class="discipline" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$dis->id}}','grade','','{{$sfn['id']}}')" value="{{$mySkill[0]}}" size="3">
                                                                                            <span>{{$mySkill[1]}}</span>
                                                                                        </td>
                                                                                        <td class="discipline" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$dis->id}}','comment','','{{$sfn['id']}}')" value="{{$mySkill[2]}}">
                                                                                        </td>
                                                                                    @endforeach--}}
                                                                                    {{--<td>
                                                                                        @if($stdAttCls[8]<>null)
                                                                                            <a href="{{asset("/storage/transcripts/".$stdAttCls[8])}}" target="_blank"><i class="fa fa-file-pdf-o fa-lg"></i></a>
                                                                                            <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod])}}" target="_blank" style="padding-left: 1%"><span>Re-generate Transcript</span></a>
                                                                                        @else
                                                                                            <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod])}}" target="_blank"><span>Generate Transcript</span></a>
                                                                                        @endif
@php
$id = \App\models\AssessmentGradings\StudentGpResult::where(['std_id' => $sfn['id']])->first();
    @endphp
                                                                                            @if($id <> null)
                                                                                            @if($id->publish_date <> null)

                                                                                                @if($id->publish == 1)
                                                                                                    <a class="tooltip-toggle" data-tooltip="Unpublished"><i class="glyphicon glyphicon-eye-close" hidden style="color: #1bafec" id="status0{{$id->id}}" onclick="updateStatus({{$id->id}})"></i></a>
                                                                                                    <a class="tooltip-toggle" data-tooltip="Published"><i class="glyphicon glyphicon-eye-open"  id="status1{{$id->id}}" onclick="updateStatus({{$id->id}})" style="color: #1bafec"></i></a>
                                                                                                @elseif($id->publish == 0)
                                                                                                    <a class="tooltip-toggle" data-tooltip="UnPublished"><i class="glyphicon glyphicon-eye-close"  id="status0{{$id->id}}" onclick="updateStatus({{$id->id}})" style="color: #1bafec"></i></a>
                                                                                                    <a class="tooltip-toggle" data-tooltip="Published"><i class="glyphicon glyphicon-eye-open" hidden id="status1{{$id->id}}" onclick="updateStatus({{$id->id}})" style="color: #1bafec"></i></a>
                                                                                                @endif

                                                                                            @endif
                                                                                            @endif
                                                                                    </td>--}}
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                        <tfoot>
                                                                        <tr>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            @php
                                                                                $Section_Teacher = App\models\AcademicSession\SessionSection::join('sections','sections.id','session_sections.section_id')
        ->where([
            'sections.deleted_at' => null,
            'session_sections.deleted_at' => null,
            'session_sections.acc_session_id' => $sess_id,
            'session_sections.section_teacher' => Auth::user()->id,
            'sections.id' => $retrieveSubjectSectionID,
        ])->first();

    $Alt_Teacher = App\models\AcademicSession\SessionSection::join('sections','sections.id','session_sections.section_id')
        ->where([
            'sections.deleted_at' => null,
            'session_sections.deleted_at' => null,
            'session_sections.acc_session_id' => $sess_id,
            'session_sections.alt_tea_id' => Auth::user()->id,
            'sections.id' => $retrieveSubjectSectionID,
        ])->first();
                                                                            @endphp
                                                                            @foreach($allElements as $ele)
                                                                                @if($Section_Teacher<>null || $Alt_Teacher<>null)
                                                                                <td colspan="2"  class="element{{$ele->skId}} ele{{$ele->id}}" hidden><span class="fa fa-trash" style="color: red" onclick="deleteAllValue('{{$ele->skSecId}}','{{$ele->id}}')"></span></td>
                                                                                {{--<td class="element{{$ele->skId}}" hidden><span class="fa fa-trash" style="color: red" onclick="deleteAllValue('{{$ele->skSecId}}','{{$ele->id}}')"></span></td>--}}
                                                                        @else
                                                                            @can('grade-book-entry')
                                                                                        <td colspan="2"  class="element{{$ele->skId}} ele{{$ele->id}}" hidden><span class="fa fa-trash" style="color: red" onclick="deleteAllValue('{{$ele->skSecId}}','{{$ele->id}}')"></span></td>
                                                                                        {{--<td class="element{{$ele->skId}}" hidden><span class="fa fa-trash" style="color: red" onclick="deleteAllValue('{{$ele->skSecId}}','{{$ele->id}}')"></span></td>--}}
                                                                            @endcan
                                                                        @endif
                                                                        @endforeach
                                                                            <td>
                                                                                Total working days:<span> @if($checkSecAtt) {{$checkSecAtt->total_work_days}} @endif</span>
                                                                                Section Avg(%):<span> @if($checkSecAtt) {{$checkSecAtt->sec_avg_percentage}} @endif</span>
                                                                            </td>
                                                                        </tr>
                                                                        </tfoot>
                                                                    </table>
                                                                </div>
                                                            </div>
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
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script src="{{URL::asset('new_UI/pdfmake.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/FileSaver.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/xlsx.core.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/jspdf.umd.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/tableExport.js')}}"></script>
    <script>

        @if($show==1)

        function doExport(selector, params) {
            const options = {

                tableName: 'Table name'
            };

            jQuery.extend(true, options, params);

            $(selector).tableExport(options);
        }

        function DoOnBeforeSaveToFile (data, fileName, type, charset, encoding) {
            alert ( "onBeforeSaveToFile: " + fileName );
        }

        function DoOnAfterSaveToFile (data, fileName, type, charset, encoding) {
            alert ( "onAfterSaveToFile: " + fileName );
        }

        function updateData(that,type,type_id,type_type,id,std_id,skSecId) {
            let value   =   $(that).val();
            console.log(value,type,type_id);
            if (value!=="" && value!==null) {
                $.ajax({
                    method: "patch",
                    url: "{{route('update-transcript-data')}}",
                    dataType: "json",
                    data: {
                        std_id: std_id,
                        sec_id: '{{$retrieveSubjectSectionID}}',
                        gp_id: '{{$selectedGradePeriod}}',
                        type: type,
                        type_type: type_type,
                        type_id: type_id,
                        value: value,
                        skSecId : skSecId,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend to delete assessment")
                    },
                    success: function (response) {
                        if (response.status == "success") {
                            console.log(response.message);
                            that.style.backgroundColor = "#90EE90";
                            if(type=="category") {
                                if (type_type === "grade") {
                                    $('#' + id).text(response.data);
                                } else {
                                    console.log('other');
                                }
                            }
                            else{
                                console.log('other2');
                            }
                        } else {
                            alert(response.message);
                            $(that).val("");
                        }
                    },
                    error: function () {
                        console.log("error")

                    }
                })
            }
        }

        function updateRemarkcoScholastic(that,type_id,std_id,skSecId) {
            let value   =   $(that).val();
            console.log(value);
            if (value!=="" && value!==null) {
                $.ajax({
                    method: "patch",
                    url: "{{route('update-coscholastic-remark')}}",
                    dataType: "json",
                    data: {
                        std_id: std_id,
                        sec_id: '{{$retrieveSubjectSectionID}}',
                        gp_id: '{{$selectedGradePeriod}}',
                        type_id: type_id,
                        value: value,
                        skSecId: skSecId,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend to delete assessment")
                    },
                    success: function (response) {
                        if (response.status == "success") {
                            console.log(response.message);
                            that.style.backgroundColor = "#90EE90";
                            if(type=="category") {
                                if (type_type === "grade") {
                                    $('#' + id).text(response.data);
                                } else {
                                    console.log('other');
                                }
                            }
                            else{
                                console.log('other2');
                            }
                        } else {
                            alert(response.message);
                            $(that).val("");
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function remarkCls(that,type,std_id){
            let value   =   $(that).val();
            console.log(value);
            if (value!=="") {
                if (value !== "" && value !== null) {
                    $.ajax({
                        method: "patch",
                        url: "{{route('update-marksheet-remark')}}",
                        dataType: "json",
                        data: {
                            std_id: std_id,
                            sec_id: '{{$retrieveSubjectSectionID}}',
                            gp_id: '{{$selectedGradePeriod}}',
                            type: type,
                            value: value,
                            "_token": "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend to delete assessment")
                        },
                        success: function (response) {
                            if (response.status == "success") {
                                console.log(response.message);
                                that.style.backgroundColor = "#90EE90";

                            } else {
                                alert(response.message);
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })
                }
            }
        }

        function stdAttendance(that,type,std_id) {
            let value    =   $(that).val();
            console.log(value,type);
            if (value!=="") {
                $.ajax({
                    method: "patch",
                    url: "{{route('update-std-gp-attendance')}}",
                    dataType: "json",
                    data: {
                        std_id: std_id,
                        sec_id: '{{$retrieveSubjectSectionID}}',
                        gp_id: '{{$selectedGradePeriod}}',
                        type: type,
                        value: value,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend to delete assessment")
                    },
                    success: function (response) {
                        if (response.status == "success") {
                            console.log(response.message);
                            that.style.backgroundColor = "#90EE90";


                        } else {
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }

        }

        function clsAttendance(that,type) {
            let value    =   $(that).val();
            console.log(value,type);
            if (value!=="") {
                axios({
                    method: 'patch',
                    url: "{{route('update-section-gp-attendance')}}",
                    data: {
                        'value': value,
                        'type': type,
                        'section_id': '{{$retrieveSubjectSectionID}}',
                        'gp_id': '{{$selectedGradePeriod}}',
                    },
                })
                    .then(function (response) {
                        let myresponse = response.data;
                        if (myresponse.status   ==  "success"){
                            that.style.backgroundColor = "#90EE90";
                        }
                        if (myresponse.status == "error") {
                            alert(myresponse.message);
                        }
                    })
                    .catch(function (error) {

                    });
            }
        }

        function changeType(that) {
            let value   =   $(that).val();
            console.log('hh');
            $('.elementcls_teacher').attr("hidden",true);
            $('.elementattendance').attr("hidden",true);
            if(value !== 'attendance' &&  value !== 'cls_teacher') {
                $('.selectbox').attr("hidden", false);
            }
            else{
                $('.selectbox').attr("hidden", true);
            }
            @foreach($skill_types as $type)
                $(".element"+'{{$type->id}}').attr("hidden",true);
            @endforeach
            /*$('.discipline').attr("hidden",true);
            $('.coscholastic').attr("hidden",true);
            $('.skills').attr("hidden",true);
            if(value=="discipline"){
                $('.discipline').attr("hidden",false);
            }
            else if(value=="coscholastic"){
                $('.coscholastic').attr("hidden",false);
            }
            else if(value=="skills"){
                $('.skills').attr("hidden",false);
            }
            else if(value=="cls_teacher"){
                $('.cls_teacher').attr("hidden",false);
            }
            else if(value=="attendance"){
                $('.attendance').attr("hidden",false);
            }*/
            $(".element"+value).attr("hidden",false);
            $.ajax({
                method      : "get",
                url         : "{{route('retrieve-element')}}",
                dataType    : "json",
                data        : {
                    value    :   value,
                    sec_id: '{{$retrieveSubjectSectionID}}',
                    gp_id: '{{$selectedGradePeriod}}',
                    "_token"        :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend assessment status changed ")
                },
                success: function (response) {
                    if(response.status==='success'){
                        console.log("Assessment status changed successfully......");
                        $('#AllElement').empty();
                        $('#AllElement').append('<option value="">Select</option>')
                        $.each(response.allskillElements,function (index,Obj) {
                            $('#AllElement').append('<option value="'+Obj.id+'">'+Obj.element+'</option>')
                        });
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

        function changeElement(that) {
            let value   =   $(that).val();
            console.log("value");
            $('.elementcls_teacher').attr("hidden",true);
            $('.elementattendance').attr("hidden",true);
            @foreach($skill_types as $type)
                $(".element"+'{{$type->id}}').attr("hidden",true);
            @endforeach
            $(".ele"+value).attr("hidden",false);

        }

        function updateStatus(aID) {
            console.log(aID);
            $.ajax({
                method      : "post",
                url         : "{{route('update-marksheet-publish')}}",
                dataType    : "json",
                data        : {
                    marksheetID    :   aID,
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
                            /*$('#publish' + aID).html('Published');*/
                            $('#status0' + aID).prop("hidden",true);
                            $('#status1' + aID).prop("hidden",false);
                        }
                        else if(response.publish==0){
                            /*$('#publish' + aID).html('Unpublished');*/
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

        function deleteValue(skSecId,std,eleId){
            console.log(skSecId,std,eleId);
            var c=confirm("Do you want to delete?");
            if(c===true){
                $.ajax({
                    method      : "DELETE",
                    url         : "{{route('delete-coscholastic-student-value')}}",
                    dataType    : "json",
                    data        : {
                        std    :  std,
                        eleId    :  eleId,
                        skSecId    :  skSecId,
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

        function clsAbs(that,skSecId,std,eleId){
            console.log(skSecId,std,eleId);
            let isChecked = $(that).is(':checked');
            let status =    0;
            if(isChecked){
                status  =   1;
            }
            $.ajax({
                method      : "post",
                url         : "{{route('abs-coscholastic-student-value')}}",
                dataType    : "json",
                data        : {
                    std    :  std,
                    eleId    :  eleId,
                    skSecId    :  skSecId,
                    abs     :   status,
                    "_token"        :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend")
                },
                success: function (response) {
                    if (response.status=="success"){
                        $('.coScholasticRemark'+std+eleId).attr("hidden", true);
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

        function deleteAllValue(skSecId,eleId){
            console.log(skSecId,eleId);
            var c=confirm("Do you want to delete?");
            if(c===true){
                $.ajax({
                    method      : "DELETE",
                    url         : "{{route('delete-all-coscholastic-student-value')}}",
                    dataType    : "json",
                    data        : {
                        eleId    :  eleId,
                        skSecId    :  skSecId,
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

        $('.show').click(function(){
            var id  =   $(this).data('id');
            console.log(id);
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

        $('.showclsTea').click(function(){
            var id  =   $(this).data('id');
            console.log(id);
            if($(this).val()==='manual') {
                $('.remarkclsTea'+id).attr("hidden", true);
                $('.hideCommentclsTea'+id).attr("hidden", false);
                $('#manualclsTea'+id).val('dropdown');
            }
            else if($(this).val()==='dropdown')
            {
                $('.remarkclsTea'+id).attr("hidden", false);
                $('.hideCommentclsTea'+id).attr("hidden", true);
                $('#manualclsTea'+id).val('manual');
            }

        });

        $('.showResult').click(function(){
            var id  =   $(this).data('id');
            console.log(id);
            if($(this).val()==='manual') {
                $('.remarkResult'+id).attr("hidden", true);
                $('.hideCommentResult'+id).attr("hidden", false);
                $('#manualResult'+id).val('dropdown');
            }
            else if($(this).val()==='dropdown')
            {
                $('.remarkResult'+id).attr("hidden", false);
                $('.hideCommentResult'+id).attr("hidden", true);
                $('#manualResult'+id).val('manual');
            }

        });

        $('.showcoScholastic').click(function(){
            var id  =   $(this).data('id');
            var element  =   $(this).data('element');
            console.log($(this).val());
            if($(this).val()==='manual') {
                $('.remarkcoScholastic'+id+element).attr("hidden", true);
                $('.hideCommentcoScholastic'+id+element).attr("hidden", false);
                $('#manualcoScholastic'+id+element).val('dropdown');
            }
            else if($(this).val()==='dropdown')
            {
                $('.remarkcoScholastic'+id+element).attr("hidden", false);
                $('.hideCommentcoScholastic'+id+element).attr("hidden", true);
                $('#manualcoScholastic'+id+element).val('manual');
            }

        });

        function updateRemark(that,std_id) {
            console.log(that);
            let value    =   $(that).val();
            $.ajax({
                url         : '{{route('update-attendance-remark')}}',
                method      : 'patch',
                dataType    : "json",
                data        : {
                    std_id: std_id,
                    sec_id: '{{$retrieveSubjectSectionID}}',
                    gp_id: '{{$selectedGradePeriod}}',
                    value: value,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    alert(response.message)
                },
                error: function () {
                    console.log('error in view edit')
                }
            });
        }

        function updateRemarkclsTea(that,type,std_id) {
            let value   =   $(that).val();
            console.log(value);
            if (value!=="") {
                if (value !== "" && value !== null) {
                    $.ajax({
                        method: "patch",
                        url: "{{route('update-clsTea-remark')}}",
                        dataType: "json",
                        data: {
                            std_id: std_id,
                            sec_id: '{{$retrieveSubjectSectionID}}',
                            gp_id: '{{$selectedGradePeriod}}',
                            value: value,
                            type: type,
                            "_token": "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend to delete assessment")
                        },
                        success: function (response) {
                            if (response.status == "success") {
                                console.log(response.message);
                                that.style.backgroundColor = "#90EE90";

                            } else {
                                alert(response.message);
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })
                }
            }
        }

        @endif
        $(function() {
            $('#ass_link').removeClass("active show");
            $('#CoScholastic_Attendance').addClass("active show");

            $("input").click(function(){
                this.style.backgroundColor  =   "Red";
            })

            $('input[type="textbox"]').keyup(function(e) {
                if(e.keyCode == 13) {
                    $(this).next().focus();
                }
            });

           /* try {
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
                        dom: '<B>lfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            }
            catch (err){
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }*/

        });

    </script>
@endsection
