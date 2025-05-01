@extends('layouts_new.master')
@section('title')
    Link Class Subject Assessments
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
                    <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        {{-- <div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}
                        <div class="box-body">
                            <div id="basicwizard">

                                <!-- tab cls_sub_ass starts-->
                                <div class="tab-pane m-t-10" id="cls_sub_ass">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group clearfix">
                                                <form id="myForm" action="{{route('retrieve-cls-subject-assess')}}" method="post">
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
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select required id="subject" name="subject"  class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Subject</option>
                                                                    </select>
                                                                </div>
                                                            </div>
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
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <select required id="subject" name="subject"  class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select Subject</option>
                                                                        @foreach($allClassSubjects as $singleSubject)
                                                                            <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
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
                                                        @if($show==1 && $consolidate==1)
                                                            <div class="col-md-2 border-left border-success">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="">Grade Period Weightage (%)</label>
                                                                    <input type="text" class="form-control onlyNumeric gradePeriodWeightage" data-limit="3" value="{{$sectionGradePeriodWeightage}}" @if($selectedGp->enable==0) disabled @endif>
                                                                </div>

                                                            </div>
                                                        @endif
                                                    </div>
                                                </form>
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
                                                    @if(auth()->user()->user_type==="super_admin")
                                                        <div align="right">
                                                                <a class="btn btn-success btn-sm" href="{{route('show-all-students-mark-allocation_new',[$retrieveSubjectSectionID, $subID, $selectedGradePeriod])}}">view gradeBook</a>

                                                                {{--<i class="glyphicon glyphicon-trash deleteClsBulk" data-sub="{{$subID}}" data-sec="{{$retrieveSubjectSectionID}}" data-cls="{{$clsID}}" data-ass="{{$selectedGradePeriod}}" style="color: red; margin-left: 2%"></i>--}}


                                                            <form action="{{route('delete-assessment-cls-sub-link-bulk')}}" method="post">
                                                                @csrf
                                                                <div class="form-group">
                                                                    <input type="hidden" name="class_id" value="{{$clsID}}">
                                                                    <input type="hidden" name="gp_id" value="{{$selectedGradePeriod}}">
                                                                    <input type="hidden" name="section_id" value="{{$retrieveSubjectSectionID}}">
                                                                    <input type="hidden" name="sub_id" value="{{$subID}}">

                                                                    <button class="nav-item btn btn-sm" style="background-color: red; color: white"> Delete </button>

                                                                </div>
                                                            </form>
                                                        </div>
                                                    @endif
                                                    @if($selectedGp->enable==0)
                                                        <h1><span style="color: red">Grade Period is disabled. Need to enable it first for any change.</span></h1>
                                                    @endif

                                                    <div class="row">
                                                        <div class="col-4">
                                                            <form id="myForm" action="{{route('save-cls-subject-assess')}}" method="post">
                                                                @csrf
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label" for="">Assessments</label>
                                                                            <select name="assessments[]" id="assessments" required class="form-control select2" style="width: 100%" multiple>
                                                                                <option value="" disabled hidden>Select Assessments</option>
                                                                                @foreach($assessments as $ass)
                                                                                    <option value="{{$ass->ass_id}}">{{$ass->ass_name}} [{{$ass->cat_name}}]</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        @if($selectedGp->enable==1)
                                                                            <input type="submit" class="btn btn-primary" value="save/update" style="margin-top: 3%">
                                                                        @endif
                                                                        <input type="hidden" name="clas" value="{{$clsID}}">
                                                                        <input type="hidden" name="subject" value="{{$subID}}">
                                                                        <input type="hidden" name="gradePeriod" value="{{$selectedGradePeriod}}">
                                                                        <input type="hidden" name="section" value="{{$retrieveSubjectSectionID}}">
                                                                    </div>
                                                                </div>
                                                            </form>

                                                        </div>
                                                        <div class="col-2">
                                                            <span class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#copySettingsModal">Copy Settings</span>
                                                        </div>
                                                        <div class="col-2">
                                                            <label for="">Decimal pt(0,1,2)</label>
                                                            <input type="text" class="onlyNumeric" onblur="subRoundIndex(this,'{{$gpClsSubLk->id}}')" data-limit="2" data-sublink="{{$gpClsSubLk->id}}" value="{{$gpClsSubLk->decimal}}" size="2" data-type="round" @if($selectedGp->enable==0) disabled @endif>
                                                            <br>
                                                            <label for="">Total Mark</label>
                                                            <input type="text" class="onlyNumeric" onblur="subRoundIndex(this,'{{$gpClsSubLk->id}}')" data-type="total" data-limit="3" data-sublink="{{$gpClsSubLk->id}}" value="{{$gpClsSubLk->total_mark}}" size="2" @if($selectedGp->enable==0) disabled @endif>
                                                            <br>
                                                            <label for="">Pass Mark</label>
                                                            <input type="text" class="onlyNumeric " data-type="pass" data-limit="2" onblur="subRoundIndex(this,'{{$gpClsSubLk->id}}')" data-sublink="{{$gpClsSubLk->id}}" value="{{$gpClsSubLk->pass_mark}}" size="2" @if($selectedGp->enable==0) disabled @endif>
                                                            {{--<div class="form-group">
                                                                <input type="checkbox" name="" id="mandatory_pass" class="selectClsGpOverall" @if($gpClsSubLk->mandatory_pass==1) checked @endif data-type="mandatory_pass" data-linkid="{{$gpClsSubLk->id}}">
                                                                <label for="mandatory_pass">Mandatory Pass</label>
                                                            </div>--}}
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label for="">Grading</label>
                                                            <select name="gradingGp" id="gradingGp" class="form-control select2 selectClsGp" style="width: 100%" data-type="grade_scale_type" data-linkid="{{$gpClsSubLk->id}}">
                                                                <option value="" selected disabled hidden>--select--</option>
                                                                <option value="grade" @if($gpClsSubLk->grade_scale_type=="grade") selected @endif>Grades</option>
                                                                <option value="percentage" @if($gpClsSubLk->grade_scale_type=="percentage") selected @endif>Percentage</option>
                                                                <option value="actual_point" @if($gpClsSubLk->grade_scale_type=="actual_point") selected @endif>Actual Point</option>
                                                                <option value="manual_entry" @if($gpClsSubLk->grade_scale_type=="manual_entry") selected @endif>Manual Entry</option>
                                                            </select>
                                                            <div id="gpAllGrade{{$gpClsSubLk->id}}" @if($gpClsSubLk->grade_scale_type!=="grade") hidden @endif style="padding-top: 2%">
                                                                <label class="text-success form-label">Select Grading Scale</label>
                                                                <span style="color: #ff0000">*</span>
                                                                <select name="grade" id="" class="form-control select2 selectClsGp" style="width: 100%" data-type="grade_scale_type_id" data-linkid="{{$gpClsSubLk->id}}">
                                                                    <option value="" selected disabled hidden>--select--</option>
                                                                    @foreach($allGrades as $singleGrade)
                                                                        <option value="{{$singleGrade->id}}" @if($singleGrade->id==$gpClsSubLk->grade_scale_id) selected @endif>{{$singleGrade->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-2">
                                                            <div class="form-group">
                                                                <input type="checkbox" name="" id="sub" class="selectClsGpOverall" @if($gpClsSubLk->overall_count==1) checked @endif data-type="overall_count" data-linkid="{{$gpClsSubLk->id}}">
                                                                <label for="sub">Consider in OverAll Calculation</label>
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="checkbox" name="" id="subDisplay" class="selectClsGpOverall" @if($gpClsSubLk->display==1) checked @endif data-type="display" data-linkid="{{$gpClsSubLk->id}}">
                                                                <label for="subDisplay">Display on Marksheet</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="accordion" id="accordionExample">
                                                        @php $categAbi  =  ""; @endphp
                                                        {{--@foreach($linked_assessment_categories as $key=>$cat)
                                                            @php
                                                                if ($categAbi<>""){
                                                                    $categAbi  +=   $cat->weight;
                                                                }
                                                                else{
                                                                     $categAbi  =   $cat->weight;
                                                                }
                                                            @endphp
                                                        @endforeach--}}
                                                        @foreach($linked_assessment_categories as $key=>$cat)
                                                            @php $categ[$cat->id]  =   0; @endphp
                                                            <div class="box-header" id="heading{{$key}}">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <h5 class="mb-0">
                                                                            <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$key}}" aria-expanded="true" aria-controls="collapse{{$key}}">
                                                                                {{$cat->name}}
                                                                            </button>

                                                                        </h5>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <input type="text" class=" form-control onlyNumeric" onblur="assCatWeight(this,'{{$cat->id}}')" data-limit="3" data-asscat="{{$cat->id}}" value="{{$cat->weight}}" @if($selectedGp->enable==0) disabled @endif>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <span>%</span>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label for="">Grading</label>
                                                                        <select name="gradingCat" id="gradingCat" class="form-control select2 selectClsCat" style="width: 100%" data-type="grade_scale_type" data-linkid="{{$cat->cat_link_id}}">
                                                                            <option value="" selected disabled hidden>--select--</option>
                                                                            <option value="grade" @if($cat->grade_scale_type=="grade") selected @endif>Grades</option>
                                                                            <option value="percentage" @if($cat->grade_scale_type=="percentage") selected @endif>Percentage</option>
                                                                            <option value="actual_point" @if($cat->grade_scale_type=="actual_point") selected @endif>Actual Point</option>
                                                                            <option value="manual_entry" @if($cat->grade_scale_type=="manual_entry") selected @endif>Manual Entry</option>
                                                                        </select>
                                                                        <div id="catAllGrade{{$cat->cat_link_id}}" @if($cat->grade_scale_type!=="grade") hidden @endif style="padding-top: 2%">
                                                                            <label class="text-success form-label">Select Grading Scale</label>
                                                                            <span style="color: #ff0000">*</span>
                                                                            <select name="grade" id="" class="form-control select2 selectClsCat" style="width: 100%" data-type="grade_scale_type_id" data-linkid="{{$cat->cat_link_id}}">
                                                                                <option value="" selected disabled hidden>--select--</option>
                                                                                @foreach($allGrades as $singleGrade)
                                                                                    <option value="{{$singleGrade->id}}" @if($singleGrade->id==$cat->grade_scale_id) selected @endif>{{$singleGrade->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <label for="">Decimal pt(0,1,2)</label>
                                                                        <input type="text" name="" id="" class="form-control onlyNumeric" onblur="assCatRound(this)" data-limit="3" data-asscat="{{$cat->id}}" value="{{$cat->decimal}}" @if($selectedGp->enable==0) disabled @endif>
                                                                    </div>


                                                                </div>
                                                            </div>

                                                            <div id="collapse{{$key}}" class="collapse show" aria-labelledby="heading{{$key}}" data-parent="#accordionExample">
                                                                <div class="box-body">
                                                                    <table class="table table-bordered">
                                                                        <thead class="bg-secondary">
                                                                        <tr>
                                                                            <th scope="col">#</th>
                                                                            <th scope="col">Assessment</th>
                                                                            <th scope="col">Max Point</th>
                                                                            <th scope="col">Pass Point</th>
                                                                            {{--                                                                                <th scope="col">Overall Count</th>--}}
                                                                            <th scope="col">Grade Scale</th>
                                                                            <th scope="col">Exam Type</th>
                                                                            <th scope="col">Weight (%)</th>
                                                                            <th scope="col">Display</th>
                                                                            <th scope="col">Multiply Index</th>
                                                                            <th scope="col">Decimal pt(0,1,2)</th>
                                                                            <th scope="col">CarryForward From</th>
                                                                            <th scope="col">Sort</th>
                                                                            <th scope="col">Action(s)</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        {{--@foreach($linked_assessments as $ass)
                                                                            @if($ass->cat_id==$cat->id)
                                                                                @if(array_key_exists($cat->id,$categ))
                                                                                    @php $categ[$cat->id]  +=  $ass->weight; @endphp
                                                                                @endif
                                                                            @endif
                                                                        @endforeach--}}

                                                                        @php $sl = 0;@endphp
                                                                        @foreach($linked_assessments as $ass)
                                                                            @if($ass->cat_id==$cat->id)
                                                                                <tr id="ass{{$ass->ass_link_id}}">
                                                                                    <th scope="row">{{++$sl}}</th>
                                                                                    <td>
                                                                                        <input type="text" name="" id="" @if($ass->lk_ass_name==null) value="{{$ass->ass_name}}" @else value="{{$ass->lk_ass_name}}" @endif class="form-control " onblur="pointCls(this)" size="7" data-type="ass_name" data-linkid="{{$ass->ass_link_id}}" @if($selectedGp->enable==0) disabled @endif>
                                                                                        <span>{{$ass->ass_name}}</span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" name="" id="" value="{{$ass->max_point}}" class="onlyNumeric" onblur="pointCls(this)" size="5" data-type="max_point" data-linkid="{{$ass->ass_link_id}}" @if($selectedGp->enable==0) disabled @endif>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" name="" id="" value="{{$ass->pass_point}}" class="onlyNumeric" onblur="pointCls(this)" size="5" data-type="pass_point" data-linkid="{{$ass->ass_link_id}}" @if($selectedGp->enable==0) disabled @endif>
                                                                                    </td>
                                                                                    {{-- <td>
                                                                                         <input type="checkbox" name="" id="" @if($ass->overall_count==1) checked @endif>
                                                                                     </td>--}}
                                                                                    <td>
                                                                                        <select name="grading" id="grading" class="form-control select2 selectCls" style="width: 100%" data-type="grade_scale_type" data-linkid="{{$ass->ass_link_id}}">
                                                                                            <option value="" selected disabled hidden>--select--</option>
                                                                                            <option value="grade" @if($ass->grade_scale_type=="grade") selected @endif>Grades</option>
                                                                                            <option value="percentage" @if($ass->grade_scale_type=="percentage") selected @endif>Percentage</option>
                                                                                            <option value="actual_point" @if($ass->grade_scale_type=="actual_point") selected @endif>Actual Point</option>
                                                                                            <option value="manual_entry" @if($ass->grade_scale_type=="manual_entry") selected @endif>Manual Entry</option>
                                                                                        </select>
                                                                                        <div id="pAllGrade{{$ass->ass_link_id}}" @if($ass->grade_scale_type!=="grade") hidden @endif style="padding-top: 2%">
                                                                                            <label class="text-success form-label">Select Grading Scale</label>
                                                                                            <span style="color: #ff0000">*</span>
                                                                                            <select name="grade" id="" class="form-control select2 selectCls" style="width: 100%" data-type="grade_scale_type_id" data-linkid="{{$ass->ass_link_id}}">
                                                                                                <option value="" selected disabled hidden>--select--</option>
                                                                                                @foreach($allGrades as $singleGrade)
                                                                                                    <option value="{{$singleGrade->id}}" @if($singleGrade->id==$ass->grade_scale_id) selected @endif>{{$singleGrade->name}}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <select class="form-control select2 selectCls" id="exam_type" name="exam_type" style="width: 100%" data-type="exam_type" data-linkid="{{$ass->ass_link_id}}">
                                                                                            <option value="" selected disabled hidden>Select Exam Type</option>
                                                                                            <option value="no" @if($ass->exam_type=="no") selected @endif>No Exam</option>
                                                                                            <option value="sitting" @if($ass->exam_type=="sitting") selected @endif>Sitting</option>
                                                                                            <option value="virtual" @if($ass->exam_type=="virtual") selected @endif>Virtual</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td><input type="text" class="onlyNumeric" onblur="assWeight(this)" data-limit="3" data-asslink="{{$ass->ass_link_id}}" value="{{$ass->weight}}" size="5" @if($selectedGp->enable==0) disabled @endif></td>
                                                                                    <td>
                                                                                        <input type="checkbox" class="custom-control-input assDisplay" name="display" id="dis{{$ass->ass_link_id}}" data-asslink="{{$ass->ass_link_id}}" @if($ass->display==1) checked @endif>
                                                                                        <label for="dis{{$ass->ass_link_id}}" class="text-success form-label"></label>
                                                                                    </td>
                                                                                    <td><input type="text" class="onlyNumeric" onblur="assMulIndex(this)" data-limit="4" data-asslink="{{$ass->ass_link_id}}" value="{{$ass->mul_index}}" size="5" @if($selectedGp->enable==0) disabled @endif></td>
                                                                                    <td><input type="text" class="onlyNumeric" onblur="assRoundIndex(this)" data-limit="2" data-asslink="{{$ass->ass_link_id}}" value="{{$ass->round}}" size="5" @if($selectedGp->enable==0) disabled @endif></td>
                                                                                    {{--                                                                                        <td>--}}
                                                                                    {{--                                                                                            @if($categ[$cat->id]>0)--}}
                                                                                    {{--                                                                                                <span>{{round(($ass->weight/$categ[$cat->id])*100,2)}} %</span>--}}
                                                                                    {{--                                                                                            @endif--}}
                                                                                    {{--                                                                                        </td>--}}
                                                                                    <td>
                                                                                        @if($ass->carry_type==null)
                                                                                        <span class="btn btn-primary assLink" data-bs-toggle="modal" data-bs-target="#exampleModal" data-ass="{{$ass->ass_link_id}}">Carry</span>
                                                                                        @else

                                                                                            <p style="font-weight: bolder">
                                                                                                @if($ass->carry_type=="ass")
                                                                                                    Assessment
                                                                                                @elseif($ass->carry_type=="cat")
                                                                                                    Category
                                                                                                @elseif($ass->carry_type=="gp")
                                                                                                    Grade Period
                                                                                                @else
                                                                                                @endif
                                                                                            </p>
                                                                                            {{\App\Services\MyHelper::getCarryDetail($ass->carry_type,$ass->carry_type_id)}}- {{$ass->carry_weight}} %
                                                                                            <i class="fa fa-repeat assLink" aria-hidden="true" data-bs-toggle="modal" data-bs-target="#exampleModal" data-ass="{{$ass->ass_link_id}}"></i>


                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="onlyNumeric" onblur="assSortIndex(this)"  data-limit="4" data-asslink="{{$ass->ass_link_id}}" value="{{$ass->sorting}}" size="5" @if($selectedGp->enable==0) disabled @endif>
                                                                                    </td>
                                                                                    <td><i class="glyphicon glyphicon-trash deleteCls" data-ass="{{$ass->ass_link_id}}" style="color: red"></i>
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                <span style="font-weight: bold">
                                                    Note: <br>
                                                    Weightage =0 ;if assessment, category, term is not opt for calculations.<br>
                                                    Weightage = 1 to 100 ;if percentage of assessment, category, term is opt for calculations.<br>
                                                    Multiply Index 1,2,3..... ; if assessment mark need to multiply with certain number<br>
                                                </span>

                                                        @if($selectedGp->enable==1)
                                                        <!-- Modal -->
                                                            <div class="modal fade" id="copySettingsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form id="myForm" action="{{route('copy-subject-settings')}}" method="post">
                                                                            @csrf
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="exampleModalLabel">Copy Settings</h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">

                                                                                <div class="row">
                                                                                    <div class="col-md-12">
                                                                                        <span>Copy Settings of Subject <span style="font-weight: bolder ">{{$data_names[0]->Name}}</span> of Class-Section <span style="font-weight: bolder ">{{$data_names[1]->name}} - {{$data_names[2]->name}}</span></span>
                                                                                    </div>
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="">To Subjects</label>
                                                                                            <select name="copySubjects[]" id="copySubjects" required class="form-control select2" style="width: 100%" multiple>
                                                                                                <option value="" disabled hidden>Select Subject(s)</option>
                                                                                                @foreach($allClassSubjects as $singleSubject)
                                                                                                    <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) disabled @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="">Of Sections</label>
                                                                                            <select name="copySections[]" id="copySections" required class="form-control select2" style="width: 100%" multiple>
                                                                                                <option value="" disabled hidden>Select Section(s)</option>
                                                                                                @foreach($allClassSections as $singleSection)
                                                                                                    <option value="{{$singleSection->id}}" >{{$singleSection->name}}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <input type="hidden" name="clas" value="{{$clsID}}">
                                                                                        <input type="hidden" name="subject" value="{{$subID}}">
                                                                                        <input type="hidden" name="gradePeriod" value="{{$selectedGradePeriod}}">
                                                                                        <input type="hidden" name="section" value="{{$retrieveSubjectSectionID}}">
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="submit" class="btn btn-primary">Submit</button>
                                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif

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
        @if($show==1)
            @if($selectedGp->enable==1)
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('assessment-link-carryforward')}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Carry Forward</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="">Carry Type</label>
                                            <select name="carry_type" id="carry_type" class="form-control">
                                                <option value="" disabled selected>Select</option>
                                                <option value="ass">Assessment</option>
                                                <option value="cat">Category</option>
                                                <option value="gp">Grade Period</option>
                                            </select>
                                        </div>
                                        <div class="col-6" id="all_gp_div" hidden>
                                            <label for="">Grade Period</label>
                                            <select name="all_gp" id="all_gp" class="form-control">
                                                <option value="" disabled selected>Select</option>
                                                @foreach($allGradePeriod as $gp)
                                                    <option value="{{$gp->id}}">{{$gp->name}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        <div class="col-6" id="all_cat_div" hidden>
                                            <label for="">Category</label>
                                            <select name="all_cat" id="all_cat" class="form-control">
                                                <option value="" disabled selected>Select</option>
                                                @foreach($grade_period_cat as $cat)
                                                    <option value="{{$cat->id}}">{{$cat->name}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        <div class="col-6" id="all_ass_div" hidden>
                                            <label for="">Assessment</label>
                                            <select name="all_ass" id="all_ass" class="form-control">
                                                <option value="" disabled selected>Select</option>
                                                @foreach($grade_period_ass as $ass)
                                                    <option value="{{$ass->id}}">{{$ass->name}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        <div class="col-6">
                                            <label for="">Weightage(%)</label>
                                            <input name="weight" type="text" value="100" class="form-control onlyNumeric" data-limit="3">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer" align="right">
                                    <input type="hidden" id="ass_link_id" name="ass_link_id" value="">
                                    <input type="hidden" name="class_id" value="{{$retrieveClassID->id}}">
                                    <input type="hidden" name="section_id" value="{{$retrieveSubjectSectionID}}">
                                    <input type="hidden" name="sub_id" value="{{$subID}}">
                                    <input type="hidden" name="gp_id" value="{{$selectedGradePeriod}}">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endif



    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>
        @if($show==1)
        function subRoundIndex(that,sID) {
            let rIndex = $(that).val();
            let sublink_id = sID;
            if(rIndex>=0) {
                console.log(sID)
                console.log($(that).data('type'))
                axios({
                    method  : 'patch',
                    url     : "{{route('update-sub-round')}}",
                    data    :   {
                        'rIndex'    :   rIndex,
                        'sublink_id'    :   sublink_id,
                        'sec_id'    : {{$retrieveSubjectSectionID}},
                        'gp_id'    : {{$selectedGradePeriod}},
                        'type'          :   $(that).data('type')
                    },
                })
                    .then(function (response) {
                        if(response.data.status=="success"){
                            /* console.log(this)*/
                            that.style.backgroundColor = "#90EE90";
                            /*alert('aaaa');*/
                        }
                        else if(response.data.status=="error"){
                            alert(response.data.message);
                        }
                    })
                    .catch(function (error) {

                    });
            }
        }

        function assCatWeight(that,sID){
            let weight = $(that).val();
            let asscat_id = sID;
            if(weight>=0) {
                console.log(weight)
                console.log(asscat_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-cat-weight')}}",
                    data    :   {
                        'weight'    :   weight,
                        'asscat_id'    :   asscat_id,
                        'section_id'    :   '{{$retrieveSubjectSectionID}}',
                        'grade_period_id'    :   '{{$selectedGradePeriod}}',
                        'acc_cls_sub_link_id'  :   "{{$acc_cls_sub_link_id}}"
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

        function pointCls(that){
            console.log($(that).val(),$(that).data('type'),$(that).data('linkid'));
            axios({
                method  : 'patch',
                url     : "{{route('update-ass-link-detail')}}",
                data    :   {
                    'link_id'    :   $(that).data('linkid'),
                    'value'    :   $(that).val(),
                    'type'      :   $(that).data('type'),
                    'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                    'gp_id'       :   '{{$selectedGradePeriod}}'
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

        function assWeight(that){
            let weight = $(that).val();
            let asslink_id = $(that).data('asslink')
            if(weight>=0) {
                console.log(weight)
                console.log(asslink_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-weight')}}",
                    data    :   {
                        'weight'    :   weight,
                        'asslink_id'    :   asslink_id,
                        'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                        'gp_id'       :   '{{$selectedGradePeriod}}'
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

        function assMulIndex(that){
            let mulIndex = $(that).val();
            let asslink_id = $(that).data('asslink')
            if(mulIndex>=0) {
                console.log(mulIndex)
                console.log(asslink_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-mul-index')}}",
                    data    :   {
                        'mulIndex'    :   mulIndex,
                        'asslink_id'    :   asslink_id,
                        'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                        'gp_id'       :   '{{$selectedGradePeriod}}'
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

        function assRoundIndex(that){
            let rIndex = $(that).val();
            let asslink_id = $(that).data('asslink')
            if(rIndex>=0) {
                console.log(rIndex)
                console.log(asslink_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-round')}}",
                    data    :   {
                        'rIndex'    :   rIndex,
                        'asslink_id'    :   asslink_id,
                        'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                        'gp_id'       :   '{{$selectedGradePeriod}}'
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

        function assSortIndex(that){
            let sortIndex = $(that).val();
            let asslink_id = $(that).data('asslink')
            if(sortIndex>=0) {
                console.log(sortIndex)
                console.log(asslink_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-sort-index')}}",
                    data    :   {
                        'mulIndex'    :   sortIndex,
                        'asslink_id'    :   asslink_id,
                        'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                        'gp_id'       :   '{{$selectedGradePeriod}}'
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

        function assCatRound(that){
            let round = $(that).val();
            let asscat_id = $(that).data('asscat')
            if(round>=0) {
                console.log(round)
                console.log(asscat_id)
                axios({
                    method  : 'patch',
                    url     : "{{route('update-ass-cat-round')}}",
                    data    :   {
                        'round'    :   round,
                        'asscat_id'    :   asscat_id,
                        'section_id'    :   '{{$retrieveSubjectSectionID}}',
                        'grade_period_id'    :   '{{$selectedGradePeriod}}',
                        'acc_cls_sub_link_id'  :   "{{$acc_cls_sub_link_id}}"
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

        @endif

        $(function() {
            $('#ass_link').removeClass("active show");
            $('#cls_sub_ass_link').addClass("active show");
            @if($show==1)
                @if($selectedGp->enable==1)
                /*$('.assWeight').blur(function () {
                let weight = $(this).val();
                let asslink_id = $(this).data('asslink')
                if(weight>=0) {
                    console.log(weight)
                    console.log(asslink_id)
                    axios({
                        method  : 'patch',
                        url     : "{{route('update-ass-weight')}}",
                        data    :   {
                            'weight'    :   weight,
                            'asslink_id'    :   asslink_id,
                        },
                    })
                        .then(function (response) {

                        })
                        .catch(function (error) {

                        });
                }
            });*/

                /*$('.assMulIndex').blur(function () {
                    let mulIndex = $(this).val();
                    let asslink_id = $(this).data('asslink')
                    if(mulIndex>=0) {
                        console.log(mulIndex)
                        console.log(asslink_id)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-ass-mul-index')}}",
                            data    :   {
                                'mulIndex'    :   mulIndex,
                                'asslink_id'    :   asslink_id,
                            },
                        })
                            .then(function (response) {

                            })
                            .catch(function (error) {

                            });
                    }
                });*/

                /*$('.assSortIndex').blur(function () {
                    let sortIndex = $(this).val();
                    let asslink_id = $(this).data('asslink')
                    if(sortIndex>=0) {
                        console.log(sortIndex)
                        console.log(asslink_id)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-ass-sort-index')}}",
                            data    :   {
                                'mulIndex'    :   sortIndex,
                                'asslink_id'    :   asslink_id,
                            },
                        })
                            .then(function (response) {

                            })
                            .catch(function (error) {

                            });
                    }
                });*/

                /*$('.assRoundIndex').blur(function () {
                    let rIndex = $(this).val();
                    let asslink_id = $(this).data('asslink')
                    if(rIndex>=0) {
                        console.log(rIndex)
                        console.log(asslink_id)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-ass-round')}}",
                            data    :   {
                                'rIndex'    :   rIndex,
                                'asslink_id'    :   asslink_id,
                            },
                        })
                            .then(function (response) {

                            })
                            .catch(function (error) {

                            });
                    }
                });*/

              /*  function subRoundIndex(that,sID) {
                    let rIndex = $(that).val();
                    let sublink_id = sID;
                    if(rIndex>=0) {
                        console.log(this)
                        console.log(sublink_id)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-sub-round')}}",
                            data    :   {
                                'rIndex'    :   rIndex,
                                'sublink_id'    :   sublink_id,
                                'type'          :   $(that).data('type')
                            },
                        })
                            .then(function (response) {
                                if(response.data.status=="success"){
                                    console.log(this)
                                    this.style.backgroundColor = "#90EE90";
                                    alert('aaaa');
                                }
                                else if(response.data.status=="error"){
                                    alert(response.data.message);
                                }
                            })
                            .catch(function (error) {

                            });
                    }
                }*/

                $('.assDisplay').click(function () {
                    let disValue =  "";
                    if($(this).prop("checked") == true) {
                        disValue    =   1;
                    }
                    else{
                        disValue    =   0;
                    }

                    let asslink_id = $(this).data('asslink')

                    console.log(disValue)
                    console.log(asslink_id)
                    axios({
                        method  : 'patch',
                        url     : "{{route('update-ass-display-index')}}",
                        data    :   {
                            'disValue'    :   disValue,
                            'asslink_id'    :   asslink_id,
                            'sec_id'    : {{$retrieveSubjectSectionID}},
                            'gp_id'    : {{$selectedGradePeriod}},
                        },
                    })
                        .then(function (response) {

                        })
                        .catch(function (error) {

                        });

                });

                /*$('.assCatWeight').blur(function () {
                    let weight = $(this).val();
                    let asscat_id = $(this).data('asscat')
                    if(weight>=0) {
                        console.log(weight)
                        console.log(asscat_id)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-ass-cat-weight')}}",
                            data    :   {
                                'weight'    :   weight,
                                'asscat_id'    :   asscat_id,
                                'section_id'    :   '{{$retrieveSubjectSectionID}}',
                                'grade_period_id'    :   '{{$selectedGradePeriod}}',
                                'acc_cls_sub_link_id'  :   "{{$acc_cls_sub_link_id}}"
                            },
                        })
                            .then(function (response) {
                                if(response.data.status=="success"){
                                  /!*  this.style.backgroundColor = "#90EE90";
                                    alert('aaaa');*!/
                                    console.log(this)


                                }
                                else if(response.data.status=="error"){
                                    alert(response.data.message);
                                }
                            })
                            .catch(function (error) {

                            });
                    }
                });*/

                /*$('.assCatRound').blur(function () {
                    let round = $(this).val();
                    let asscat_id = $(this).data('asscat')
                    if(round>=0) {
                        console.log(round)
                        console.log(asscat_id)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-ass-cat-round')}}",
                            data    :   {
                                'round'    :   round,
                                'asscat_id'    :   asscat_id,
                                'section_id'    :   '{{$retrieveSubjectSectionID}}',
                                'grade_period_id'    :   '{{$selectedGradePeriod}}',
                                'acc_cls_sub_link_id'  :   "{{$acc_cls_sub_link_id}}"
                            },
                        })
                            .then(function (response) {

                            })
                            .catch(function (error) {

                            });
                    }
                });*/

                $('.gradePeriodWeightage').blur(function () {
                    let weight = $(this).val();
                    if(weight>=0) {
                        console.log(weight)
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-grade-period-section-weight')}}",
                            data    :   {
                                'weight'                :   weight,
                                'section_id'            :   '{{$retrieveSubjectSectionID}}',
                                'grade_period_id'       :   '{{$selectedGradePeriod}}',
                                'acc_cls_sub_link_id'   :   "{{$acc_cls_sub_link_id}}"
                            },
                        })
                            .then(function (response) {
                                let myResponse =    response.data;
                                if(myResponse.status=="error"){
                                    alert(myResponse.message);
                                }
                            })
                            .catch(function (error) {

                            });
                    }
                });

                $('.deleteCls').click(function () {
                    let ass_link_id   =   $(this).data('ass');
                    if (confirm('Do you want to delete?')   == true ){
                        console.log(ass_link_id)
                        axios({
                            method  : 'delete',
                            url     : "{{route('delete-assessment-cls-sub-link')}}",
                            data    :   {
                                'ass_link_id'                :   ass_link_id,
                                'sec_id'    : {{$retrieveSubjectSectionID}},
                                'gp_id'    : {{$selectedGradePeriod}},
                            },
                        })
                            .then(function (response) {
                                let myResponse =    response.data;
                                if(myResponse.status=="error"){
                                    alert(myResponse.message);
                                }
                                else if(myResponse.status=="success"){
                                    $('#ass'+ass_link_id).remove();
                                    // location.reload();
                                    //window.location=window.location;

                                }
                            })
                            .catch(function (error) {
                            });
                    }
                });

           /*     $('.deleteClsBulk').click(function () {
                    let sub_id        =   $(this).data('sub');
                    let section_id    =   $(this).data('sec');
                    let class_id    =   $(this).data('cls');
                    let gp_id   =   $(this).data('ass');
                    if (confirm('Do you want to delete?')   == true ){
                        console.log(sub_id,section_id,class_id,gp_id)
                        axios({
                            method  : 'delete',
                            url     : "{{route('delete-assessment-cls-sub-link-bulk')}}",
                            data    :   {
                                'sub_id'                    :   sub_id,
                                'section_id'                :   section_id,
                                'class_id'                  :   class_id,
                                'gp_id'                     :   gp_id,
                            },
                        })
                            .then(function (response) {
                                let myResponse =    response.data;
                                if(myResponse.status=="error"){
                                    alert(myResponse.message);
                                }
                                else if(myResponse.status=="success"){
                                   // $('#ass'+ass_link_id).remove();
                                    alert(myResponse.message);
                                   //  location.reload();
                                    //window.location=window.location;

                                }
                            })
                            .catch(function (error) {
                            });
                    }
                });*/

                /*$('.pointCls').blur(function () {
                    console.log($(this).val(),$(this).data('type'),$(this).data('linkid'));
                    axios({
                        method  : 'patch',
                        url     : "{{route('update-ass-link-detail')}}",
                        data    :   {
                            'link_id'    :   $(this).data('linkid'),
                            'value'    :   $(this).val(),
                            'type'      :   $(this).data('type'),
                        },
                    })
                        .then(function (response) {
                            if(response.data.status=="error"){
                                alert(response.data.message)
                            }

                        })
                        .catch(function (error) {

                        });

                });*/

                $('.selectCls').change(function () {
                    console.log($(this).val(),$(this).data('type'),$(this).data('linkid'));
                    if ($(this).val()=="grade"||$(this).data('type')=="grade_scale_type_id"){
                        $('#pAllGrade'+$(this).data('linkid')).prop('hidden',false);
                    }
                    else{
                        $('#pAllGrade'+$(this).data('linkid')).prop('hidden',true);
                    }
                    axios({
                        method  : 'patch',
                        url     : "{{route('update-ass-link-detail')}}",
                        data    :   {
                            'link_id'    :   $(this).data('linkid'),
                            'value'    :   $(this).val(),
                            'type'      :   $(this).data('type'),
                            'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                            'gp_id'       :   '{{$selectedGradePeriod}}'
                        },
                    })
                        .then(function (response) {
                            if(response.data.status=="error"){
                                alert(response.data.message)
                            }

                        })
                        .catch(function (error) {

                        });

                })

                $('.selectClsCat').change(function () {
                    console.log($(this).val(), $(this).data('type'), $(this).data('linkid'));
                    if ($(this).val() == "grade" || $(this).data('type') == "grade_scale_type_id") {
                        $('#catAllGrade' + $(this).data('linkid')).prop('hidden', false);
                    } else {
                        $('#catAllGrade' + $(this).data('linkid')).prop('hidden', true);
                    }
                    axios({
                        method: 'patch',
                        url: "{{route('update-cat-link-detail')}}",
                        data: {
                            'link_id': $(this).data('linkid'),
                            'value': $(this).val(),
                            'type': $(this).data('type'),
                            'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                            'gp_id'       :   '{{$selectedGradePeriod}}'
                        },
                    })
                        .then(function (response) {
                            if (response.data.status == "error") {
                                alert(response.data.message)
                            }

                        })
                        .catch(function (error) {

                        });
                })

                $('.selectClsGp').change(function () {
                    console.log($(this).val(), $(this).data('type'), $(this).data('linkid'));
                    if ($(this).val() == "grade" || $(this).data('type') == "grade_scale_type_id") {
                        $('#gpAllGrade' + $(this).data('linkid')).prop('hidden', false);
                    } else {
                        $('#gpAllGrade' + $(this).data('linkid')).prop('hidden', true);
                    }
                    axios({
                        method: 'patch',
                        url: "{{route('update-gp-link-detail')}}",
                        data: {
                            'link_id': $(this).data('linkid'),
                            'value': $(this).val(),
                            'type': $(this).data('type'),
                            'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                            'gp_id'       :   '{{$selectedGradePeriod}}'
                        },
                    })
                        .then(function (response) {
                            if(response.data.status=="success"){
                                alert(response.data.message);
                            }
                            else if(response.data.status=="error"){
                                alert(response.data.message);
                            }

                        })
                        .catch(function (error) {

                        });
                })

                $('.selectClsGpOverall').click(function () {
                    const isChecked = $(this).is(":checked");
                    console.log(isChecked, $(this).data('type'), $(this).data('linkid'));
                    axios({
                        method: 'patch',
                        url: "{{route('update-gp-link-detail')}}",
                        data: {
                            'link_id': $(this).data('linkid'),
                            'value': isChecked,
                            'type': $(this).data('type'),
                            'sec_id'            :   '{{$retrieveSubjectSectionID}}',
                            'gp_id'       :   '{{$selectedGradePeriod}}'
                        },
                    })
                        .then(function (response) {
                            if (response.data.status == "error") {
                                alert(response.data.message)
                            }

                        })
                        .catch(function (error) {

                        });
                })

                $('#carry_type').change(function () {
                    let myval  =   $(this).val();
                    if (myval=="gp"){
                        $('#all_gp_div').prop('hidden',false);
                        $('#all_cat_div').prop('hidden',true);
                        $('#all_ass_div').prop('hidden',true);
                    }
                    else if(myval=="cat"){
                        $('#all_gp_div').prop('hidden',false);
                        $('#all_cat_div').prop('hidden',false);
                        $('#all_ass_div').prop('hidden',true)
                    }
                    else if(myval=="ass"){
                        $('#all_gp_div').prop('hidden',false);
                        $('#all_cat_div').prop('hidden',false);
                        $('#all_ass_div').prop('hidden',false);
                    }
                    else{
                        $('#all_gp_div').prop('hidden',true);
                        $('#all_cat_div').prop('hidden',true);
                        $('#all_ass_div').prop('hidden',true);
                    }
                })

                $('.assLink').click(function () {
                    $('#ass_link_id').val($(this).data('ass'));
                });
                @endif

            @endif

                $("input").click(function(){
                    this.style.backgroundColor  =   "Red";
                })
        });

    </script>
@endsection
