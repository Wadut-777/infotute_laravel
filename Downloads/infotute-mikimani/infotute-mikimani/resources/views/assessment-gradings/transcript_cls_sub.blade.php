@extends('layouts_new.master')
@section('title')
    Transcript Sections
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
                                                <form id="myForm" action="{{route('transcript_students')}}" method="post">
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
                                                        <div class="col-3">
                                                            @if($show==1)
                                                            @if($SectionGpResult<>null)
                                                                @if($SectionGpResult->master_close == 0)
                                                                    <h4 style="color: red; font-weight: bold">Master Close Required.  @if($SectionGpResult->master_close_time<>null) Last close on {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('g:i A')}} @endif </h4>
                                                                @elseif($SectionGpResult->master_close == 1)
                                                                    <h6 style="color: #0abd0a; font-weight: bold">Master Close Successful @if($SectionGpResult->master_close_time<>null) on {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('g:i A')}} @endif </h6>
                                                                @endif
                                                                @else
                                                                    <h4 style="color: red; font-weight: bold">Master Close Required.</h4>
                                                            @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                </form>
                                                @if($show==1)
                                                {{--<div class="row">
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
                                                            <option value="select" disabled selected>Select</option>
                                                            <option value="attendance">Attendance</option>
                                                            <option value="cls_teacher">Class Teacher</option>
                                                            --}}{{--@can('skills-entry')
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
                                                            @endcan--}}{{--
                                                            @foreach($skill_types as $type)
                                                                <option value="{{$type->id}}">{{$type->name}}</option>
                                                            @endforeach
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

                                                </div>--}}
                                                    <div align="right">
                                                        <a data-bs-toggle="modal" data-bs-target="#modal"><span class="btn btn-primary btn-sm"> Batch-Wise</span></a>
                                                        {{--<a href="{{route('generate-transcript-sectionwise',[$retrieveSubjectSectionID,$selectedGradePeriod])}}" target="_blank"><span class="btn btn-primary">Generate For All Sections</span></a>--}}
                                                        <a href="{{route('merge-marksheets',[$retrieveSubjectSectionID,$selectedGradePeriod])}}" target="_blank"><span class="btn btn-primary btn-sm">Merge PDF & Download</span></a>
                                                        <a href="{{route('download-bulk-transcript',[$retrieveSubjectSectionID,$selectedGradePeriod])}}" target="_blank"><span class="btn btn-primary btn-sm">Download ZIP</span></a>
                                                        @if(auth()->user()->user_type==="super_admin")
                                                        <a href="{{route('upload-s3-bulk-transcript',[$retrieveSubjectSectionID,$selectedGradePeriod])}}" target="_blank"><span class="btn btn-primary btn-sm">Upload to S3</span></a>
                                                        @endif
                                                    </div>

                                                @endif

                                                @if($show==1)
                                                    <div class="row">

                                                    <div class="col-md-12 col-lg-12">
                                                        <div class="cardabi">
                                                            <div class="box-body">
                                                                <div id="demoDW"  class="table-responsive" style="height: 600px;overflow: scroll">
                                                                    <table id="grade_book_table" class="table data-table table-bordered table-vcenter text-nowrap">
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Sl No.</th>
                                                                            <th>Roll No</th>
                                                                            <th>Unique Id</th>
                                                                            <th>Name</th>
                                                                            <th class="elementattendance" hidden>Attendance Days</th>
                                                                            <th class="elementattendance" hidden>Attendance Remark</th>
                                                                            <th class="elementcls_teacher" hidden>Class Teacher Remark</th>
                                                                            <th class="elementcls_teacher" hidden>Result</th>
                                                                            <th class="elementcls_teacher" hidden>Result Remark</th>
                                                                            <th class="elementcls_teacher" hidden>MBTI Type</th>
                                                                            @foreach($allElements as $ele)
                                                                                <th class="element{{$ele->typeId}}" hidden>{{$ele->element}}</th>
                                                                                <th class="element{{$ele->typeId}}" hidden>{{$ele->element}} Comment</th>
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

                                                                            <th>Action</th>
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

                                                                                    <td class="elementattendance" hidden>
                                                                                        <input type="text" name=""
                                                                                               id="" onblur="stdAttendance(this,'stdPresent','{{$sfn['id']}}')" value="{{$stdAttCls[0]}}" size="3">
                                                                                        @if($stdAttCls[1]<>'')
                                                                                            <span>{{$stdAttCls[1]}} %</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td class="elementattendance" hidden>
                                                                                        <input type="text" name=""
                                                                                               id="" onblur="stdAttendance(this,'stdPresentComment','{{$sfn['id']}}')" value="{{$stdAttCls[2]}}">
                                                                                    </td>
                                                                                    <td  class="elementcls_teacher" hidden>
                                                                                        <input type="text" name=""
                                                                                               id="" onblur="remarkCls(this,'clsTeacherRemark','{{$sfn['id']}}')" value="{{$stdAttCls[3]}}">
                                                                                    </td>
                                                                                    <td class="elementcls_teacher" hidden>
                                                                                        <select name=""
                                                                                                id="" onchange="remarkCls(this,'result','{{$sfn['id']}}')">
                                                                                            <option value="" disabled selected>Select</option>
                                                                                            <option  @if($stdAttCls[4]=="pass") selected @endif value="pass">Pass</option>
                                                                                            <option  @if($stdAttCls[4]=="fail") selected @endif value="fail">Fail</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td  class="elementcls_teacher" hidden>
                                                                                        <input type="text" name=""
                                                                                               id="" onblur="remarkCls(this,'resultRemark','{{$sfn['id']}}')" value="{{$stdAttCls[5]}}">
                                                                                    </td>
                                                                                    <td class="elementcls_teacher" hidden>
                                                                                        <select name=""
                                                                                                id="" onchange="remarkCls(this,'personality','{{$sfn['id']}}')">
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

                                                                                    @foreach($allElements as $ele)
                                                                                        @php
                                                                                            $mySkill = \App\Services\MyHelper::checkStdSkill($ele->id,$sfn['id'],$ele->skSecId)
                                                                                        @endphp
                                                                                        <td class="element{{$ele->typeId}}" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$ele->id}}','grade','','{{$sfn['id']}}')" value="{{$mySkill[0]}}" size="3">
                                                                                            <span>{{$mySkill[1]}}</span>
                                                                                        </td>
                                                                                        <td class="element{{$ele->typeId}}" hidden>
                                                                                            <input type="text" name=""
                                                                                                   id="" onblur="updateData(this,'category','{{$ele->id}}','comment','','{{$sfn['id']}}')" value="{{$mySkill[2]}}">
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
                                                                                    @php
                                                                                        $Section_Teacher = App\models\AcademicSession\SessionSection::join('sections','sections.id','session_sections.section_id')
                ->where([
                    'sections.deleted_at' => null,
                    'session_sections.deleted_at' => null,
                    'session_sections.section_teacher' => Auth::user()->id,
                    'sections.id' => $retrieveSubjectSectionID,
                ])->first();

            $Alt_Teacher = App\models\AcademicSession\SessionSection::join('sections','sections.id','session_sections.section_id')
                ->where([
                    'sections.deleted_at' => null,
                    'session_sections.deleted_at' => null,
                    'session_sections.alt_tea_id' => Auth::user()->id,
                    'sections.id' => $retrieveSubjectSectionID,
                ])->first();

                                                                                    $fees   =   \App\Services\MyHelper::checkStdInvoiceGp($sfn['id'],$selectedGradePeriod);
                                                                                    @endphp
                                                                                    @php
                                                                                        $id = \App\models\AssessmentGradings\StudentGpResult::where(['acc_sess_id' => $sess_id,'std_id' => $sfn['id'],'gp_id' => $selectedGradePeriod])->first();
                                                                                    @endphp
                                                                                    <td>
                                                                                        @if($stdAttCls[8]<>null)
                                                                                            @php $sub_str = str_contains($stdAttCls[8],'s3') @endphp
                                                                                            @if($sub_str)
                                                                                                <span style="color: red">S3</span>
                                                                                            @else
                                                                                                <span style="color: red">ec2</span>
                                                                                            @endif
                                                                                            <a href="{{$stdAttCls[8]}}" target="_blank"><i class="fa fa-file-pdf-o fa-lg"></i></a>
                                                                                        @if($Section_Teacher<>null || $Alt_Teacher<>null)
                                                                                                @if($fees=='paid')
                                                                                                @else
                                                                                                    <span style="color: red">Fees Pending</span>|
                                                                                                @endif
                                                                                                    <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod,1])}}" target="_blank" style="padding-left: 1%"><span>Re-generate Transcript</span></a>
                                                                                            |
                                                                                                <a href="{{route('student-marksheet-new',[$sfn['id'],$selectedGradePeriod])}}" target="_blank">Edit Marks &nbsp;&nbsp;</a>
                                                                                                <a class="tooltip-toggle" data-tooltip="Delete" onclick="deleteTranscript({{$id->id}})"><i class="glyphicon glyphicon-trash" style="color: red"></i></a>
                                                                                            @else
                                                                                                @can('grade-book-entry')
                                                                                                    @if($fees=='paid')
                                                                                                    @else
                                                                                                        <span style="color: red">Fees Pending</span>|
                                                                                                    @endif
                                                                                                    <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod,1])}}" target="_blank" style="padding-left: 1%"><span>Re-generate Transcript</span></a>
                                                                                                    |
                                                                                                    <a href="{{route('student-marksheet-new',[$sfn['id'],$selectedGradePeriod])}}" target="_blank">Edit Marks &nbsp;&nbsp;</a>

                                                                                                    <a class="tooltip-toggle" data-tooltip="Delete" onclick="deleteTranscript({{$id->id}})"><i class="glyphicon glyphicon-trash" style="color: red"></i></a>
                                                                                                @endcan
                                                                                            @endif

                                                                                        @else
                                                                                            @if($Section_Teacher<>null || $Alt_Teacher<>null)
                                                                                                @if($fees=='paid')
                                                                                                    <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod,1])}}" target="_blank"><span>Generate Transcript</span></a>
                                                                                                    |
                                                                                                @else
                                                                                                    <span style="color: red">Fees Pending</span>|
                                                                                                    <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod,1])}}" target="_blank"><span>Generate Transcript</span></a>|
                                                                                                @endif
                                                                                                <a href="{{route('student-marksheet-new',[$sfn['id'],$selectedGradePeriod])}}" target="_blank">Edit Marks</a>
                                                                                            @else
                                                                                                @can('grade-book-entry')
                                                                                                    @if($fees=='paid')
                                                                                                    <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod,1])}}" target="_blank"><span>Generate Transcript</span></a>
                                                                                                |
                                                                                                        @else
                                                                                                        <span style="color: red">Fees Pending</span>|
                                                                                                        <a href="{{route('student-marksheet_dps',[$sfn['id'],$selectedGradePeriod,1])}}" target="_blank"><span>Generate Transcript</span></a>|
                                                                                                    @endif
                                                                                                    <a href="{{route('student-marksheet-new',[$sfn['id'],$selectedGradePeriod])}}" target="_blank">Edit Marks</a>&nbsp;&nbsp;
                                                                                                @endcan
                                                                                            @endif
                                                                                        @endif

                                                                                        {{--@role('super_admin')
                                                                                            <a href="{{route('student-marksheet_dps_new',[$sfn['id'],$selectedGradePeriod])}}" target="_blank" style="padding-left: 1%"><span>Gen</span></a>
                                                                                        @endrole--}}
@php
$id = \App\models\AssessmentGradings\StudentGpResult::where(['acc_sess_id' => $sess_id,'std_id' => $sfn['id'],'gp_id' => $selectedGradePeriod])->first();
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

                                                                                                @else
                                                                                                    <a class="tooltip-toggle" data-tooltip="Not Published"><i class="glyphicon glyphicon-eye-close" style="color: #828384" disabled></i></a>
                                                                                                @endif
                                                                                            @endif
                                                                                            @if($stdAttCls[10]==0)
                                                                                                <a href="{{route('master-close-single',[$retrieveSubjectSectionID,$sfn['id'],$selectedGradePeriod])}}">Close</a>
                                                                                            @else
                                                                                                <a href="{{route('master-close-single',[$retrieveSubjectSectionID,$sfn['id'],$selectedGradePeriod])}}">Re-Close</a>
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
                                                    <div class="modal fade" id="modal" role="dialog">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">

                                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                        <h4 class="modal-title col-12 text-center" style="color: black">Generate in Batch</h4>
                                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            @for($i=1;$i<=$tot_student;$i++)
                                                                            <div class="col-md-4" style="margin-top: 1%">
                                                                                <a href="{{route('sectionwise-generate-transcript',[$retrieveSubjectSectionID,$selectedGradePeriod,$i,0])}}" target="_blank"><span class="btn btn-primary btn-sm">batch {{$i}}</span></a>
                                                                            </div>
                                                                            @endfor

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
    <script>

        @if($show==1)

        function updateData(that,type,type_id,type_type,id,std_id) {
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
            console.log(value);
            $('.elementcls_teacher').attr("hidden",true);
            $('.elementattendance').attr("hidden",true);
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

        function deleteTranscript(aID) {
            console.log(aID);
            if(confirm('Do you want to Delete?')) {
                $.ajax({
                    method: "get",
                    url: "{{route('delete-transcript')}}",
                    dataType: "json",
                    data: {
                        marksheetID: aID,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend assessment status changed ")
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            location.reload();
                        } else if (response.status === 'error') {
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        @endif
        $(function() {
            $('#ass_link').removeClass("active show");
            $('#transcript_gp').addClass("active show");

            $("input").click(function(){
                this.style.backgroundColor  =   "Red";
            })

        });
    </script>
@endsection
