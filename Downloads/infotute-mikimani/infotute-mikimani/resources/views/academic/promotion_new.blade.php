@extends('layouts_new.master')
@section('title')
    Promotion
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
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
                            <a href="javascript:void(0);" class="h3 author-name">Promotion</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('academic-session')}}">Go Back to Menu</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Promotion</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            @if($check==0)
                <div class="row">
                    <div class="col-sm-12" style="">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{route('retrieve-promotion-section')}}" method="get">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label">Session From </label><br>
                                                <select name="sessFrom" id="sessFrom" class="form-control select2" required data-placeholder="Select" style="width: 100%">
                                                    <option value="" selected hidden>select session</option>
                                                    @foreach($allSessions as $key=>$sinSess)
                                                        <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label">Session To</label><br>
                                                <select name="sessTo" id="sessTo" class="form-control select2" required data-placeholder="Select" style="width: 100%">
                                                    <option value="" selected hidden>select session</option>
                                                    @foreach($allSessions as $key=>$sinSess)
                                                        <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <p style="font-size: 14px;font-weight: bold">Promote Section</p>

                                    <div class="row">
                                        @include('deptclass.academic_header')
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-secondary" style="float: right">
                                                <i class="fe fe-search mr-2"></i>Search</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($check==1)
                <div class="row">
                    <div class="col-xl-3 col-lg-5 col-md-12">
                        <div class="card">
                                <div class="card-header">
                                    <div class="card-title"> Promote To Section</div>
                                </div>
                                <div class="card-body">
                                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                                        <div class="form-group">
                                            <div class="">
                                                <label class="">
                                                    <input type="checkbox" name="course" id="courseCheck" class="">
                                                    <span class="">Course</span>
                                                </label>
                                            </div>
                                            <div id="abiCourseDiv" hidden>
                                                {{--<select name="course" id="course" style="width: 100%" class="form-control select2" data-placeholder="Select">--}}
                                                <select name="course" id="course" class="form-control select2" data-placeholder="Select" style="width: 100%">
                                                    <option value="" selected disabled hidden>Select a Course</option>
                                                    @foreach($allCourses as $singleCourse)
                                                        <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="form-group" id="abiSpecialDiv" hidden>
                                        <label class="form-label"> <span style="color: red">*</span> Specialization</label>
                                        <select name="special" id="special" style="width: 100%" class="form-control select2">
                                            <option value="" selected disabled hidden>Select a Specialization</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label"><span style="color: red">*</span> Class</label>
                                        <select name="clas" id="clas" required class="form-control select2" data-placeholder="Select">
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label"><span style="color: red">*</span> Section</label>
                                        <select class="form-control select2" required id="section" name="section" data-placeholder="Select">
                                            <option value="" selected disabled hidden>Select a Section</option>
                                        </select>
                                    </div>

                                    {{--<div class="form-footer">
                                        <button type="submit" class="btn btn-primary btn-block">Get</button>
                                    </div>--}}
                                </div>
                            </div>
                    </div>


                    <div class="col-xl-9 col-lg-7 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title" style="font-size: 16px;margin-top: 20px;">
                                    <span>Promote Section <span style="color: #30cc0e;font-weight: bold">{{$sectionName}}({{$className}})</span> from Session <span style="color: #30cc0e;font-weight: bold">{{$sessFromName}}</span> to Session <span style="color: #30cc0e;font-weight: bold">{{$sessToName}}</span></span>
                                </h3>
                            </div>
                            <div class="card-body p-6">
                                <div class=" tab-menu-heading">
                                    <div class="tabs-menu1 ">
                                        <!-- Tabs -->
                                        <ul class="nav nav-pills" role="tablist">
                                            @foreach($gradePeriods as $sinGP)
                                                {{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}
                                                <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>
                                            @endforeach
                                            <li class="nav-item"><a href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="nav-link active" >Consolidated</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="tab-content" id="nav-tabContent">

                                    @foreach($gradePeriods as $sinGP)
                                        <div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                            <div class="card">
                                                <div class="card-header">{{$sinGP->name}}---{{round(($sinGP->weight/$gradePeriodTotal)*100)}}%</div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                            <colgroup span="2"></colgroup>
                                                            <colgroup span="2"></colgroup>
                                                            <thead class="bg-secondary" style="text-align:center" >
                                                            <tr>
                                                                <td rowspan="2"><span style="font-weight: bolder">Students</span></td>
                                                                @foreach($classSubjects as $sinSub)
                                                                    @foreach($sinSub->terms as $k=>$sinTerm)
                                                                        @if($k===$sinGP->id)
                                                                            @php $mySpan    =   $sinTerm;@endphp
                                                                        @endif
                                                                    @endforeach
                                                                    @if($mySpan<>0)
                                                                        <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                                    @endif
                                                                @endforeach
                                                                @foreach($allElectiveSubjects as $sinSub)
                                                                    @foreach($sinSub->terms as $k=>$sinTerm)
                                                                        @if($k===$sinGP->id)
                                                                            @php $mySpan    =   $sinTerm;@endphp
                                                                        @endif
                                                                    @endforeach
                                                                    @if($mySpan<>0)
                                                                        <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                                    @endif
                                                                @endforeach
                                                                <td rowspan="2"><span style="font-weight: bolder">OverAll</span></td>
                                                            </tr>
                                                            </thead>
                                                            <tr>
                                                                @foreach($classSubjects as $sinSub)
                                                                    @foreach($allAssessments as $index=>$assessment)
                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach($classAssessments as $index=>$assessment)
                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach($sectionAssessments as $index=>$assessment)
                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                        @endif
                                                                    @endforeach
                                                                    @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                        @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                                @foreach($allElectiveSubjects as $sinSub)
                                                                    @foreach($allElectiveSubjectsAssessments as $index=>$assessment)
                                                                        @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                            </tr>
                                                            @foreach($students as $sinStud)
                                                                <tr>
                                                                    @php $assCount  =   0; @endphp
                                                                    @php $assTot    =   0; @endphp
                                                                    <th scope="row">{{$sinStud->roll_no}}</th>
                                                                    @foreach($classSubjects as $sinSub)
                                                                        @foreach($allAssessments as $index=>$assessment)
                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                <td scope="col">
                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'all',$sinSub->subId)@endphp
                                                                                    @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                        @php $assCount++; @endphp
                                                                                        @if(is_numeric($assValue))
                                                                                            @php $assTot    +=   $assValue; @endphp
                                                                                        @endif
                                                                                    @endif
                                                                                    {{$assValue}}
                                                                                </td>
                                                                            @endif
                                                                        @endforeach
                                                                        @foreach($classAssessments as $index=>$assessment)
                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                <td scope="col">
                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'class',$sinSub->subId)@endphp
                                                                                    @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                        @php $assCount++; @endphp
                                                                                        @if(is_numeric($assValue))
                                                                                            @php $assTot    +=   $assValue; @endphp
                                                                                        @endif
                                                                                    @endif
                                                                                    {{$assValue}}
                                                                                </td>
                                                                            @endif
                                                                        @endforeach
                                                                        @foreach($sectionAssessments as $index=>$assessment)
                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                <td scope="col">
                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'section',$sinSub->subId)@endphp
                                                                                    @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                        @php $assCount++; @endphp
                                                                                        @if(is_numeric($assValue))
                                                                                            @php $assTot    +=   $assValue; @endphp
                                                                                        @endif
                                                                                    @endif
                                                                                    {{$assValue}}
                                                                                </td>
                                                                            @endif
                                                                        @endforeach
                                                                        @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                            @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                <td scope="col">
                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'core',$sinSub->subId)@endphp
                                                                                    @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                        @php $assCount++; @endphp
                                                                                        @if(is_numeric($assValue))
                                                                                            @php $assTot    +=   $assValue; @endphp
                                                                                        @endif
                                                                                    @endif
                                                                                    {{$assValue}}
                                                                                </td>
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                    @foreach($allElectiveSubjects as $sinSub)
                                                                        @foreach($allElectiveSubjectsAssessments as $index=>$assessment)
                                                                            @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                                <td scope="col">
                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'elective',$sinSub->subId)@endphp
                                                                                    @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                        @php $assCount++; @endphp
                                                                                        @if(is_numeric($assValue))
                                                                                            @php $assTot    +=   $assValue; @endphp
                                                                                        @endif
                                                                                    @endif
                                                                                    {{$assValue}}
                                                                                </td>
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                    <td>
                                                            <span style="font-weight: bold">
                                                                @if($assTot<>0||$assCount<>0)
                                                                    {{round(($assTot/$assCount),2)}}
                                                                @else
                                                                    0
                                                                @endif
                                                            </span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @endforeach

                                    <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                        <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                                        <div class="">
                                            <form action="{{route('final-promote-student')}}" method="post">
                                                @csrf
                                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions" style="text-align: center">
                                                    <thead class="bg-secondary" style="text-align:center" >
                                                    <tr>
                                                        <th>sl</th>
                                                        <th>Students</th>
                                                        @foreach($gradePeriods as $singlePeriod)
                                                            <th>
                                                                <span>{{ $singlePeriod->name }}( {{ round(($singlePeriod->weight/$gradePeriodTotal)*100) }} % )</span>
                                                            </th>
                                                        @endforeach
                                                        <th>Consolidated Score</th>
                                                        <th>Promote To</th>
                                                        <th>Retain</th>
                                                        <th>Comment</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($students as $std_key=>$sinStud)
                                                        <tr>
                                                            <td>{{++$std_key}}</td>
                                                            <td>
                                                                <span>{{$sinStud->details['first_name']}}</span>
                                                                <span>{{$sinStud->details['middle_name']}}</span>
                                                                <span>{{$sinStud->details['last_name']}}</span>
{{--                                                                <span>{{$sinStud->details['id_no']}}</span>--}}
                                                            </td>
                                                            @php $totScore  =   0; @endphp
                                                            @php $gpCount   =   0; @endphp
                                                            @foreach($gradePeriods as $sinGP)
                                                                @php $gpCount++; @endphp
                                                                <td>
                                                                    @php $assCount  =   0; @endphp
                                                                    @php $assTot    =   0; @endphp
                                                                    @foreach($classSubjects as $sinSub)
                                                                        @foreach($allAssessments as $index=>$assessment)
                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'all',$sinSub->subId)@endphp
                                                                                @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                    @php $assCount++; @endphp
                                                                                    @if(is_numeric($assValue))
                                                                                        @php $assTot    +=   $assValue; @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                        @foreach($classAssessments as $index=>$assessment)
                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'class',$sinSub->subId)@endphp
                                                                                @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                    @php $assCount++; @endphp
                                                                                    @if(is_numeric($assValue))
                                                                                        @php $assTot    +=   $assValue; @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                        @foreach($sectionAssessments as $index=>$assessment)
                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'section',$sinSub->subId)@endphp
                                                                                @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                    @php $assCount++; @endphp
                                                                                    @if(is_numeric($assValue))
                                                                                        @php $assTot    +=   $assValue; @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                        @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                            @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'core',$sinSub->subId)@endphp
                                                                                @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                    @php $assCount++; @endphp
                                                                                    @if(is_numeric($assValue))
                                                                                        @php $assTot    +=   $assValue; @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                    @foreach($allElectiveSubjects as $sinSub)
                                                                        @foreach($allElectiveSubjectsAssessments as $index=>$assessment)
                                                                            @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                                @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'elective',$sinSub->subId)@endphp
                                                                                @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                    @php $assCount++; @endphp
                                                                                    @if(is_numeric($assValue))
                                                                                        @php $assTot    +=   $assValue; @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    @endforeach
                                                                    <span>
                                                                    @if($assTot<>0||$assCount<>0)
                                                                            @php $score  =   round(round(($assTot/$assCount),2)*(round(($sinGP->weight/$gradePeriodTotal)*100)/100),2); @endphp
                                                                            @php $totScore  +=  $score; @endphp
                                                                            {{$score}}
                                                                        @else
                                                                            0
                                                                        @endif
                                                                </span>
                                                                </td>
                                                            @endforeach
                                                            <td>
                                                                @if($gpCount>0)
                                                                    <span style="font-weight: bold">{{$totScore/$gpCount}}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <select name="studentSection[{{$sinStud->sId}}]" id="" class="studentSection" required>
                                                                    <option value=""></option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" name="studentRetain[{{$sinStud->sId}}]" id="{{$sinStud->sId}}" value="option1">
                                                                    <label class="form-check-label" for="{{$sinStud->sId}}"></label>
                                                                </div>

                                                            <td>
                                                                <textarea name="studentComment[{{$sinStud->sId}}]" id="" cols="10" rows="2" style="width: 100%"></textarea>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                                <div align="right" style="margin-top: 1%">
                                                    <input type="hidden" name="sessionFrom" value="{{$sessFromId}}">
                                                    <input type="hidden" name="sessionTo" value="{{$sessToId}}">
                                                    <button class="btn btn-primary" onclick="return confirm('Are you sure you want to submit?')">Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>


    {{--<div class="container-fluid">
        <div class="col-sm-12" style="margin-top: 1%">
            <div class="card">
                <div class="card-body">
                    @if($check==0)
                        <form action="{{route('retrieve-promotion-section')}}" method="get">
                            <div class="row card-body">
                                <div class="col-md-2">
                                    <label for="sessFrom">Session From</label>
                                </div>
                                <div class="col-md-3">
                                    <select name="sessFrom" id="sessFrom" class="form-control select2" required>
                                        <option value="" selected hidden>select session</option>
                                        @foreach($allSessions as $key=>$sinSess)
                                            <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="sessTo">Session To</label>
                                </div>
                                <div class="col-md-3">
                                    <select name="sessTo" id="sessTo" class="form-control select2" required>
                                        <option value="" selected hidden>select session</option>
                                        @foreach($allSessions as $key=>$sinSess)
                                            <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row card-body" style="margin-top: 1%">
                                <div class="col-md-3">
                                    <span>Promote Section</span>
                                </div>
                                <div class="col-md-9">
                                    <div class="row">
                                        @include('deptclass.academic_header')
                                        <div class="col-md-3">
                                            <button class="btn-primary">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-10">
                                    <span>Promote Section <span style="color: #30cc0e;font-weight: bold">{{$sectionName}}({{$className}})</span> from Session <span style="color: #30cc0e;font-weight: bold">{{$sessFromName}}</span> to Session <span style="color: #30cc0e;font-weight: bold">{{$sessToName}}</span></span>
                                </div>
                                <div class="col-md-2" align="right">
                                    <a href="{{route('promotion')}}" class="btn btn-primary">back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" style="margin-top: 1%">
                            <div class="row">
                                <div class="col-md-3">
                                    <span>Promote To Section</span>
                                </div>
                                <div class="col-md-9">
                                    <div class="row">
                                        @include('deptclass.academic_header')
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($check==1)
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6"><span>Promotion</span></div>
                            <div class="col-md-6" align="right">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class=" tab-menu-heading">
                            <div class="tabs-menu1 ">
                                <!-- Tabs -->
                                <ul class="nav panel-tabs">
                                    @foreach($gradePeriods as $sinGP)
                                        --}}{{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}{{--
                                        <li><a href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-toggle="tab">{{$sinGP->name}}</a></li>
                                    @endforeach
                                    <li><a href="#nav-conso" id="nav-conso-tab" data-toggle="tab" class="active" >Consolidated</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-content" id="nav-tabContent">

                            @foreach($gradePeriods as $sinGP)
                                <div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                    <div class="card">
                                        <div class="card-header">{{$sinGP->name}}---{{round(($sinGP->weight/$gradePeriodTotal)*100)}}%</div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <colgroup span="2"></colgroup>
                                                    <colgroup span="2"></colgroup>
                                                    <tr>
                                                        <td rowspan="2"><span style="font-weight: bolder">Students</span></td>
                                                        @foreach($classSubjects as $sinSub)
                                                            @foreach($sinSub->terms as $k=>$sinTerm)
                                                                @if($k===$sinGP->id)
                                                                    @php $mySpan    =   $sinTerm;@endphp
                                                                @endif
                                                            @endforeach
                                                            @if($mySpan<>0)
                                                                <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                            @endif
                                                        @endforeach
                                                        @foreach($allElectiveSubjects as $sinSub)
                                                            @foreach($sinSub->terms as $k=>$sinTerm)
                                                                @if($k===$sinGP->id)
                                                                    @php $mySpan    =   $sinTerm;@endphp
                                                                @endif
                                                            @endforeach
                                                            @if($mySpan<>0)
                                                                <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                            @endif
                                                        @endforeach
                                                        <td rowspan="2"><span style="font-weight: bolder">OverAll</span></td>
                                                    </tr>
                                                    <tr>
                                                        @foreach($classSubjects as $sinSub)
                                                            @foreach($allAssessments as $index=>$assessment)
                                                                @if($sinGP->id===$assessment->grade_period_id)
                                                                    <th scope="col">{{$assessment->assName}}</th>
                                                                @endif
                                                            @endforeach
                                                            @foreach($classAssessments as $index=>$assessment)
                                                                @if($sinGP->id===$assessment->grade_period_id)
                                                                    <th scope="col">{{$assessment->assName}}</th>
                                                                @endif
                                                            @endforeach
                                                            @foreach($sectionAssessments as $index=>$assessment)
                                                                @if($sinGP->id===$assessment->grade_period_id)
                                                                    <th scope="col">{{$assessment->assName}}</th>
                                                                @endif
                                                            @endforeach
                                                            @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                    <th scope="col">{{$assessment->assName}}</th>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                        @foreach($allElectiveSubjects as $sinSub)
                                                            @foreach($allElectiveSubjectsAssessments as $index=>$assessment)
                                                                @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                    <th scope="col">{{$assessment->assName}}</th>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    </tr>
                                                    @foreach($students as $sinStud)
                                                        <tr>
                                                            @php $assCount  =   0; @endphp
                                                            @php $assTot    =   0; @endphp
                                                            <th scope="row">{{$sinStud->roll_no}}</th>
                                                            @foreach($classSubjects as $sinSub)
                                                                @foreach($allAssessments as $index=>$assessment)
                                                                    @if($sinGP->id===$assessment->grade_period_id)
                                                                        <td scope="col">
                                                                            @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'all',$sinSub->subId)@endphp
                                                                            @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                @php $assCount++; @endphp
                                                                                @if(is_numeric($assValue))
                                                                                    @php $assTot    +=   $assValue; @endphp
                                                                                @endif
                                                                            @endif
                                                                            {{$assValue}}
                                                                        </td>
                                                                    @endif
                                                                @endforeach
                                                                @foreach($classAssessments as $index=>$assessment)
                                                                    @if($sinGP->id===$assessment->grade_period_id)
                                                                        <td scope="col">
                                                                            @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'class',$sinSub->subId)@endphp
                                                                            @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                @php $assCount++; @endphp
                                                                                @if(is_numeric($assValue))
                                                                                    @php $assTot    +=   $assValue; @endphp
                                                                                @endif
                                                                            @endif
                                                                            {{$assValue}}
                                                                        </td>
                                                                    @endif
                                                                @endforeach
                                                                @foreach($sectionAssessments as $index=>$assessment)
                                                                    @if($sinGP->id===$assessment->grade_period_id)
                                                                        <td scope="col">
                                                                            @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'section',$sinSub->subId)@endphp
                                                                            @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                @php $assCount++; @endphp
                                                                                @if(is_numeric($assValue))
                                                                                    @php $assTot    +=   $assValue; @endphp
                                                                                @endif
                                                                            @endif
                                                                            {{$assValue}}
                                                                        </td>
                                                                    @endif
                                                                @endforeach
                                                                @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                    @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                        <td scope="col">
                                                                            @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'core',$sinSub->subId)@endphp
                                                                            @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                @php $assCount++; @endphp
                                                                                @if(is_numeric($assValue))
                                                                                    @php $assTot    +=   $assValue; @endphp
                                                                                @endif
                                                                            @endif
                                                                            {{$assValue}}
                                                                        </td>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            @foreach($allElectiveSubjects as $sinSub)
                                                                @foreach($allElectiveSubjectsAssessments as $index=>$assessment)
                                                                    @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                        <td scope="col">
                                                                            @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'elective',$sinSub->subId)@endphp
                                                                            @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                                @php $assCount++; @endphp
                                                                                @if(is_numeric($assValue))
                                                                                    @php $assTot    +=   $assValue; @endphp
                                                                                @endif
                                                                            @endif
                                                                            {{$assValue}}
                                                                        </td>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            <td>
                                                            <span style="font-weight: bold">
                                                                @if($assTot<>0||$assCount<>0)
                                                                    {{round(($assTot/$assCount),2)}}
                                                                @else
                                                                    0
                                                                @endif
                                                            </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endforeach

                            <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                                <div class="">
                                    <form action="{{route('final-promote-student')}}" method="post">
                                        @csrf
                                        <table class="" width="100%" border="1" style="text-align: center">
                                            <thead>
                                            <tr>
                                                <th>Students</th>
                                                @foreach($gradePeriods as $singlePeriod)
                                                    <th>
                                                        <span>{{ $singlePeriod->name }}( {{ round(($singlePeriod->weight/$gradePeriodTotal)*100) }} % )</span>
                                                    </th>
                                                @endforeach
                                                <th>Consolidated Score</th>
                                                <th>Promote To</th>
                                                <th>Retain</th>
                                                <th>Comment</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($students as $sinStud)
                                                <tr>
                                                    <td>{{$sinStud->roll_no}}</td>
                                                    @php $totScore  =   0; @endphp
                                                    @php $gpCount   =   0; @endphp
                                                    @foreach($gradePeriods as $sinGP)
                                                        @php $gpCount++; @endphp
                                                        <td>
                                                            @php $assCount  =   0; @endphp
                                                            @php $assTot    =   0; @endphp
                                                            @foreach($classSubjects as $sinSub)
                                                                @foreach($allAssessments as $index=>$assessment)
                                                                    @if($sinGP->id===$assessment->grade_period_id)
                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'all',$sinSub->subId)@endphp
                                                                        @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                            @php $assCount++; @endphp
                                                                            @if(is_numeric($assValue))
                                                                                @php $assTot    +=   $assValue; @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @foreach($classAssessments as $index=>$assessment)
                                                                    @if($sinGP->id===$assessment->grade_period_id)
                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'class',$sinSub->subId)@endphp
                                                                        @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                            @php $assCount++; @endphp
                                                                            @if(is_numeric($assValue))
                                                                                @php $assTot    +=   $assValue; @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @foreach($sectionAssessments as $index=>$assessment)
                                                                    @if($sinGP->id===$assessment->grade_period_id)
                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'section',$sinSub->subId)@endphp
                                                                        @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                            @php $assCount++; @endphp
                                                                            @if(is_numeric($assValue))
                                                                                @php $assTot    +=   $assValue; @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                    @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'core',$sinSub->subId)@endphp
                                                                        @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                            @php $assCount++; @endphp
                                                                            @if(is_numeric($assValue))
                                                                                @php $assTot    +=   $assValue; @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            @foreach($allElectiveSubjects as $sinSub)
                                                                @foreach($allElectiveSubjectsAssessments as $index=>$assessment)
                                                                    @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,'elective',$sinSub->subId)@endphp
                                                                        @if((is_numeric($assValue))||($assValue=="N/A"))
                                                                            @php $assCount++; @endphp
                                                                            @if(is_numeric($assValue))
                                                                                @php $assTot    +=   $assValue; @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            <span>
                                                                    @if($assTot<>0||$assCount<>0)
                                                                    @php $score  =   round(round(($assTot/$assCount),2)*(round(($sinGP->weight/$gradePeriodTotal)*100)/100),2); @endphp
                                                                    @php $totScore  +=  $score; @endphp
                                                                    {{$score}}
                                                                @else
                                                                    0
                                                                @endif
                                                                </span>
                                                        </td>
                                                    @endforeach
                                                    <td>
                                                        <span style="font-weight: bold">{{$totScore/$gpCount}}</span>
                                                    </td>
                                                    <td>
                                                        <select name="studentSection[{{$sinStud->sId}}]" id="" class="studentSection" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </td>
                                                    <td><input type="checkbox" name="studentRetain[{{$sinStud->sId}}]"></td>
                                                    <td>
                                                        <textarea name="studentComment[{{$sinStud->sId}}]" id="" cols="10" rows="2" style="width: 100%"></textarea>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        <div align="right" style="margin-top: 1%">
                                            <input type="hidden" name="sessionFrom" value="{{$sessFromId}}">
                                            <input type="hidden" name="sessionTo" value="{{$sessToId}}">
                                            <button class="btn-primary" onclick="return confirm('Are you sure you want to submit?')">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endif

    </div>--}}

@endsection

@section('custom-script')
    {{--<script src="{{asset('static1/js/academic_header.js')}}"></script>--}}
    <script>

        $(function() {

            $('#course').change(function () {
                let course_id = $('#course').val();
                axios({
                    method  : 'get',
                    url     : "retrieve-base-class",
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
                    url     : "retrieve-base-class",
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
                var sess_id = $("#sessFrom").val();
                {{--var session_id = "{{$sessTo}}";--}}
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid, sess_id  :  sess_id}, function (data) {
                    console.log(cid);
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                    $('.studentSection').empty();
                    $('.studentSection').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('.studentSection').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            $("#section").change(function () {
                var sid = $("#section").val();
                $('.studentSection').val(sid).attr("selected","selected");
            });

            $('#courseCheck').on('change', function () {
                if (this.checked) {
                    $('#abiCourseDiv').prop('hidden', false);
                } else {
                    axios({
                        method  : 'get',
                        url     : "retrieve-base-class",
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

        });

    </script>
@endsection
