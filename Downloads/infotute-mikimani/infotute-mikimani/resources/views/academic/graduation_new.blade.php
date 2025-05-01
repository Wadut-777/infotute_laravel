@extends('layouts_new.master')
@section('title')
    Graduation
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
                            <a href="javascript:void(0);" class="h3 author-name">Graduation</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('academic-session')}}">Go Back to Menu</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Graduation</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                @if($check==0)
                    <div class="card-body">
                        <form action="{{route('retrieve-session-classes')}}" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="sessFrom">Session(s)</label>
                                        <select name="sessFrom[]" id="sessFrom" class="form-control select2" multiple required style="width: 100%">
                                            @foreach($allSessions as $key=>$sinSess)
                                                <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="checkbox" name="course" id="courseCheck">
                                        <label class="text-success form-label" for="courseCheck">Course</label>
                                        <div id="abiCourseDiv" hidden>
                                            <select name="course" id="course" style="width: 100%" class="form-control select2" style="width: 100%">
                                                <option value="" selected disabled hidden>Select a Course</option>
                                                @foreach($allCourses as $singleCourse)
                                                    <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" id="abiSpecialDiv" hidden>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="special">Specialization</label>
                                        <select name="special" id="special" class="form-control select2" style="width: 100%">
                                            <option value="" selected disabled hidden>Select a Specialization</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                        <select name="clas[]" id="clas" required class="form-control select2" multiple style="width: 100%">
                                            <option value="" disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary" style="float: right">
                                        <i class="fe fe-search mr-2"></i>Retrieve</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @elseif($check==1)

                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-12"><span class="card-title">Select Class(s) to Graduate</span></div>
                            </div>
                            <div class="justify-content-end"><a href="{{route('graduation')}}">back</a></div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <form action="{{route('retrieve-graduate-students')}}" method="get">
                                    @csrf
                                    <table class="table table-bordered">
                                        <col>
                                        <colgroup span="2"></colgroup>
                                        <colgroup span="2"></colgroup>
                                        <tr>
                                            <td rowspan="2">Session</td>
                                            <th colspan="{{$clsCount}}" scope="colgroup">Class/Year/Semester</th>
                                        </tr>
                                        <tr>
                                            @foreach($findCls as $sinCls)
                                                <th scope="col">{{$sinCls->name}}</th>
                                            @endforeach
                                        </tr>
                                        @foreach($findSessions as $sinSess)
                                            <tr>
                                                <th scope="row">{{$sinSess->session_name}}</th>
                                                @foreach($findCls as $sinCls)
                                                    <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox" name="sess[{{$sinSess->id}}][]" id="inlineCheckbox1" value="{{$sinCls->id}}">
                                                            <label class="form-check-label" for="inlineCheckbox1">{{$sinCls->name}}</label>
                                                        </div>


                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </table>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-secondary" style="float: right">
                                                <i class="fe fe-search mr-2"></i>Retrieve</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                @elseif($check==2)
                        <div class="card-header">
                            @php $myEnd =   end($classDetails);@endphp
                            @foreach($classDetails as $cls)
                                <span class="card-title badge">{{$cls->name}}</span>
                                @if($myEnd['id']!==$cls['id'])
                                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                @endif
                            @endforeach
                        </div>
                        <div class="card-body">

                            @foreach($sessions as $kSess=>$sinSession)
                                <div class="panel panel-default mb-4">
                                    <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2 ">
                                        <h4 class="panel-title1">
                                            <span class="fs-4">{{$sinSession['session_name']}}</span>
                                        </h4>
                                        <div>
                                            <a class="text-white p-1" data-bs-toggle="collapse" data-parent="#accordion" href="#sess{{$sinSession['session_id']}}" aria-expanded="false">
                                            <i class="glyphicon glyphicon-chevron-down"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div id="sess{{$sinSession['session_id']}}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-12">

                                                    @foreach($sinSession['classes'] as $kCls=>$sinCls)
                                                        <div class="expanel">
                                                            <div class="d-flex flex-row justify-content-between bg-primary-light rounded-3 align-items-center p-1 px-2">
                                                                <span>
                                                                    {{$sinCls['class_name']}}
                                                                    @if($myEnd['id']===$sinCls['class_id'])
                                                                        <span style="color: #0000cc;">(Final)</span>
                                                                    @endif
                                                                </span>
                                                                <div>
                                                                    <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#cls{{$sinCls['class_id']}}" aria-expanded="false" aria-controls="collapse01">
                                                                        <i class="fa fa-caret-down"></i>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="expanel-body collapse" id="cls{{$sinCls['class_id']}}">
                                                                <div class="card-body">
                                                                    <div class="panel-group1" id="accordion1">

                                                                        @foreach($sinCls['sections'] as $kSes=>$sinSec)
                                                                            <div class="panel panel-default mb-4">
                                                                                <div class="panel-heading1">
                                                                                    <div class="d-flex flex-row justify-content-between bg-primary-light rounded-3 align-items-center p-1 px-2">
                                                                                        <span style="color: #6b6f80">
                                                                                            {{$sinSec['section_name']}}
                                                                                        </span>
                                                                                        <div class="float-right">
                                                                                            <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#sec{{$sinSec['section_id']}}"
                                                                                                    aria-expanded="false" aria-controls="newcollapse01">
                                                                                                <i class="fa fa-caret-down"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="sec{{$sinSec['section_id']}}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                                    <div class="panel-body">
                                                                                        <div class="panel panel-primary">
                                                                                            <div class=" tab-menu-heading">
                                                                                                <div class="tabs-menu1 ">
                                                                                                    <!-- Tabs -->
                                                                                                    <ul class="nav panel-tabs list-inline">

                                                                                                        @foreach($sinSession['grade_period'] as $sinGP)
                                                                                                            <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" data-bs-toggle="tab">{{$sinGP->name}}</a></li>
                                                                                                        @endforeach

                                                                                                        <li class="nav-item"><a class="nav-link active" href="#nav-conso-sec{{$sinSec['section_id']}}" data-bs-toggle="tab">Consolidated</a></li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="panel-body tabs-menu-body">

                                                                                                <div class="tab-content" id="nav-tabContent">

                                                                                                    @foreach($sinSession['grade_period'] as $sinGP)
                                                                                                        <div class="tab-pane fade" id="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                                                                            <div class="">
                                                                                                                <div class="card-header">{{$sinGP->name}}---{{round(($sinGP->weight/$sinSession['grade_period_tot'])*100)}}%</div>
                                                                                                                <div class="">
                                                                                                                    <div class="table-responsive">
                                                                                                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                                                                                                            <colgroup span="2"></colgroup>
                                                                                                                            <colgroup span="2"></colgroup>
                                                                                                                            <tr>
                                                                                                                                <td rowspan="2"><span style="font-weight: bolder">Students</span></td>
                                                                                                                                @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                                    @foreach($sinSub->terms as $k=>$sinTerm)
                                                                                                                                        @if($k===$sinGP->id)
                                                                                                                                            @php $mySpan    =   $sinTerm;@endphp
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                    @foreach($sinSec['section_assessments'] as $k=>$sinAss)
                                                                                                                                        @if($sinAss->grade_period_id===$sinGP->id)
                                                                                                                                            @php $mySpan++;@endphp
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                    @if($mySpan<>0)
                                                                                                                                        <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                                                                                                    @endif
                                                                                                                                @endforeach

                                                                                                                                @foreach($sinSec['elective_subjects'] as $sinSub)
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
                                                                                                                                @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                                    @foreach($sinCls['core_assessments'] as $index=>$assessment)
                                                                                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                    @foreach($sinSec['section_assessments'] as $index=>$assessment)
                                                                                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                    {{--@foreach($sectionAssessments as $index=>$assessment)
                                                                                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                    @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                                                                                        @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                                        @endif
                                                                                                                                    @endforeach--}}
                                                                                                                                @endforeach
                                                                                                                                @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                                    @foreach($sinSec['elective_assessments'] as $index=>$assessment)
                                                                                                                                        @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                @endforeach
                                                                                                                            </tr>
                                                                                                                            @foreach($sinSec['students'] as $sinStud)
                                                                                                                                <tr>
                                                                                                                                    @php $assCount  =   0; @endphp
                                                                                                                                    @php $assTot    =   0; @endphp
                                                                                                                                    <th scope="row">{{$sinStud->roll_no}}</th>
                                                                                                                                    @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                                        @foreach($sinCls['core_assessments'] as $index=>$assessment)
                                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                                <td scope="col">
                                                                                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,$assessment->applies_to,$sinSub->subId)@endphp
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
                                                                                                                                        @foreach($sinSec['section_assessments'] as $index=>$assessment)
                                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                                <td scope="col">
                                                                                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,$assessment->applies_to,$sinSub->subId)@endphp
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
                                                                                                                                        {{--@foreach($sectionAssessments as $index=>$assessment)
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
                                                                                                                                        @endforeach--}}
                                                                                                                                    @endforeach
                                                                                                                                    @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                                        @foreach($sinSec['elective_assessments'] as $index=>$assessment)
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

                                                                                                    <div class="tab-pane fade show active" id="nav-conso-sec{{$sinSec['section_id']}}" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                                                                        <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                                                                                                        <div class="table-responsive">
                                                                                                            <form action="{{route("final-graduate-students")}}" method="post">
                                                                                                                @csrf
                                                                                                                <table class="table table-bordered" style="text-align: center">
                                                                                                                    <thead class="bg-primary" style="text-align:center">
                                                                                                                    <tr>
                                                                                                                        <th>Students</th>
                                                                                                                        @foreach($sinSession['grade_period'] as $singlePeriod)
                                                                                                                            <th>
                                                                                                                                <span>{{ $singlePeriod->name }}( {{ round(($singlePeriod->weight/$sinSession['grade_period_tot'])*100) }} % )</span>
                                                                                                                            </th>
                                                                                                                        @endforeach
                                                                                                                        <th>Consolidated Score</th>
                                                                                                                        <th>Result</th>

                                                                                                                        @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                            <th>Graduate</th>
                                                                                                                        @endif

                                                                                                                        <th>Comment</th>
                                                                                                                    </tr>
                                                                                                                    </thead>
                                                                                                                    <tbody>
                                                                                                                    @foreach($sinSec['students'] as $sinStud)
                                                                                                                        <tr>
                                                                                                                            <td>{{$sinStud->roll_no}}</td>
                                                                                                                            @php $totScore  =   0; @endphp
                                                                                                                            @php $gpCount   =   0; @endphp
                                                                                                                            @foreach($sinSession['grade_period'] as $sinGP)
                                                                                                                                @php $gpCount++; @endphp
                                                                                                                                <td>
                                                                                                                                    @php $assCount  =   0; @endphp
                                                                                                                                    @php $assTot    =   0; @endphp
                                                                                                                                    @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                                        @foreach($sinCls['core_assessments'] as $index=>$assessment)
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
                                                                                                                                        {{--@foreach($classAssessments as $index=>$assessment)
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
                                                                                                                                        @endforeach--}}
                                                                                                                                    @endforeach
                                                                                                                                    @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                                        @foreach($sinSec['elective_assessments'] as $index=>$assessment)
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
                                                                                                                                            @php $score  =   round(round(($assTot/$assCount),2)*(round(($sinGP->weight/$sinSession['grade_period_tot'])*100)/100),2); @endphp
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
                                                                                                                <span>
                                                                                                                    @if($sinStud->retain===null)

                                                                                                                    @elseif(($sinStud->retain===1)&&($sinStud->graduate===0))
                                                                                                                        Fail
                                                                                                                    @elseif(($sinStud->retain===0)&&($sinStud->graduate===1))
                                                                                                                        Graduate
                                                                                                                    @elseif($sinStud->retain===0)
                                                                                                                        pass
                                                                                                                    @endif
                                                                                                                </span>
                                                                                                                            </td>
                                                                                                                            @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                                <td>
                                                                                                                                    @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                                        @if($sinStud->graduate===null)
                                                                                                                                            <input type="checkbox" name="studentGraduate[{{$sinStud->studSessId}}]">
                                                                                                                                        @endif

                                                                                                                                    @endif
                                                                                                                                </td>
                                                                                                                            @endif
                                                                                                                            <td>
                                                                                                                                @if(($sinStud->retain===0)||($sinStud->retain===1))
                                                                                                                                    <span>{{$sinStud->comment}}</span>
                                                                                                                                @elseif($sinStud->graduate===null)
                                                                                                                                    <textarea name="studentComment[{{$sinStud->studSessId}}]" id="" cols="10" rows="2" style="width: 100%">{{$sinStud->comment}}</textarea>
                                                                                                                                @else
                                                                                                                                @endif
                                                                                                                            </td>
                                                                                                                        </tr>
                                                                                                                    @endforeach
                                                                                                                    </tbody>
                                                                                                                </table>
                                                                                                                <div align="right" style="margin-top: 1%">
                                                                                                                    @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                        <button class="btn-primary" onclick="return confirm('Are you sure you want to submit?')">Graduate</button>
                                                                                                                    @endif
                                                                                                                </div>
                                                                                                            </form>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>


                                                                                </div>
                                                                            </div>
                                                                        @endforeach

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach



                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            {{--<div>
                                <div class="accordion" id="accordionExample">
                                    @foreach($sessions as $kSess=>$sinSession)
                                        <div class="card">
                                            <div class="card-header" id="headingOne">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#sess{{$sinSession['session_id']}}" aria-expanded="true" aria-controls="collapseOne">
                                                        <span>{{$sinSession['session_name']}}</span>
                                                    </button>
                                                </h2>
                                            </div>

                                            <div id="sess{{$sinSession['session_id']}}" class="collapse" aria-labelledby="headingOne">
                                                <div class="card-body">
                                                    @foreach($sinSession['classes'] as $kCls=>$sinCls)
                                                        <div class="card">
                                                            <div class="card-header" id="headingTwo">
                                                                <h2 class="mb-0">
                                                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#cls{{$sinCls['class_id']}}" aria-expanded="false" aria-controls="collapseTwo">
                                                                    <span>{{$sinCls['class_name']}}
                                                                        @if($myEnd['id']===$sinCls['class_id'])
                                                                            <span style="color: #0000cc;">(Final)</span>
                                                                        @endif
                                                                    </span>
                                                                    </button>
                                                                </h2>
                                                            </div>
                                                            <div id="cls{{$sinCls['class_id']}}" class="collapse" aria-labelledby="headingTwo">
                                                                <div class="card-body">
                                                                    @foreach($sinCls['sections'] as $kSes=>$sinSec)
                                                                        <div class="card">
                                                                            <div class="card-header" id="headingThree">
                                                                                <h2 class="mb-0">
                                                                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#sec{{$sinSec['section_id']}}" aria-expanded="false" aria-controls="collapseThree">
                                                                                        <span>{{$sinSec['section_name']}}</span>
                                                                                    </button>
                                                                                </h2>
                                                                            </div>
                                                                            <div id="sec{{$sinSec['section_id']}}" class="collapse" aria-labelledby="headingThree">
                                                                                <div class="card-body">
                                                                                    <nav>
                                                                                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                                                                            @foreach($sinSession['grade_period'] as $sinGP)
                                                                                                <a class="nav-item nav-link" id="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" role="tab" aria-controls="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" aria-selected="true">{{$sinGP->name}}</a>
                                                                                            @endforeach
                                                                                            <a class="nav-item nav-link active" id="nav-conso-sec{{$sinSec['section_id']}}-tab" data-toggle="tab" href="#nav-conso-sec{{$sinSec['section_id']}}" role="tab" aria-controls="nav-conso-sec{{$sinSec['section_id']}}" aria-selected="false">Consolidate</a>
                                                                                        </div>
                                                                                    </nav>

                                                                                    <div class="tab-content" id="nav-tabContent">

                                                                                        @foreach($sinSession['grade_period'] as $sinGP)
                                                                                            <div class="tab-pane fade" id="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                                                                <div class="card">
                                                                                                    <div class="card-header">{{$sinGP->name}}---{{round(($sinGP->weight/$sinSession['grade_period_tot'])*100)}}%</div>
                                                                                                    <div class="card-body">
                                                                                                        <div class="table-responsive">
                                                                                                            <table class="table table-bordered">
                                                                                                                <colgroup span="2"></colgroup>
                                                                                                                <colgroup span="2"></colgroup>
                                                                                                                <tr>
                                                                                                                    <td rowspan="2"><span style="font-weight: bolder">Students</span></td>
                                                                                                                    @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                        @foreach($sinSub->terms as $k=>$sinTerm)
                                                                                                                            @if($k===$sinGP->id)
                                                                                                                                @php $mySpan    =   $sinTerm;@endphp
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                        @foreach($sinSec['section_assessments'] as $k=>$sinAss)
                                                                                                                            @if($sinAss->grade_period_id===$sinGP->id)
                                                                                                                                @php $mySpan++;@endphp
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                        @if($mySpan<>0)
                                                                                                                            <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                                                                                        @endif
                                                                                                                    @endforeach

                                                                                                                    @foreach($sinSec['elective_subjects'] as $sinSub)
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
                                                                                                                    @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                        @foreach($sinCls['core_assessments'] as $index=>$assessment)
                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                <th scope="col">{{$assessment->assName}}</th>
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                        @foreach($sinSec['section_assessments'] as $index=>$assessment)
                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                <th scope="col">{{$assessment->assName}}</th>
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                        --}}{{--@foreach($sectionAssessments as $index=>$assessment)
                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                <th scope="col">{{$assessment->assName}}</th>
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                        @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                                                                            @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                                                                <th scope="col">{{$assessment->assName}}</th>
                                                                                                                            @endif
                                                                                                                        @endforeach--}}{{--
                                                                                                                    @endforeach
                                                                                                                    @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                        @foreach($sinSec['elective_assessments'] as $index=>$assessment)
                                                                                                                            @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                                                                                <th scope="col">{{$assessment->assName}}</th>
                                                                                                                            @endif
                                                                                                                        @endforeach
                                                                                                                    @endforeach
                                                                                                                </tr>
                                                                                                                @foreach($sinSec['students'] as $sinStud)
                                                                                                                    <tr>
                                                                                                                        @php $assCount  =   0; @endphp
                                                                                                                        @php $assTot    =   0; @endphp
                                                                                                                        <th scope="row">{{$sinStud->roll_no}}</th>
                                                                                                                        @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                            @foreach($sinCls['core_assessments'] as $index=>$assessment)
                                                                                                                                @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                    <td scope="col">
                                                                                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,$assessment->applies_to,$sinSub->subId)@endphp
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
                                                                                                                            @foreach($sinSec['section_assessments'] as $index=>$assessment)
                                                                                                                                @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                    <td scope="col">
                                                                                                                                        @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,$assessment->applies_to,$sinSub->subId)@endphp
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
                                                                                                                            --}}{{--@foreach($sectionAssessments as $index=>$assessment)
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
                                                                                                                            @endforeach--}}{{--
                                                                                                                        @endforeach
                                                                                                                        @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                            @foreach($sinSec['elective_assessments'] as $index=>$assessment)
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

                                                                                        <div class="tab-pane fade show active" id="nav-conso-sec{{$sinSec['section_id']}}" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                                                            <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                                                                                            <div class="">
                                                                                                <form action="{{route("final-graduate-students")}}" method="post">
                                                                                                    @csrf
                                                                                                    <table class="" width="100%" border="1" style="text-align: center">
                                                                                                        <thead>
                                                                                                        <tr>
                                                                                                            <th>Students</th>
                                                                                                            @foreach($sinSession['grade_period'] as $singlePeriod)
                                                                                                                <th>
                                                                                                                    <span>{{ $singlePeriod->name }}( {{ round(($singlePeriod->weight/$sinSession['grade_period_tot'])*100) }} % )</span>
                                                                                                                </th>
                                                                                                            @endforeach
                                                                                                            <th>Consolidated Score</th>
                                                                                                            <th>Result</th>

                                                                                                            @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                <th>Graduate</th>
                                                                                                            @endif

                                                                                                            <th>Comment</th>
                                                                                                        </tr>
                                                                                                        </thead>
                                                                                                        <tbody>
                                                                                                        @foreach($sinSec['students'] as $sinStud)
                                                                                                            <tr>
                                                                                                                <td>{{$sinStud->roll_no}}</td>
                                                                                                                @php $totScore  =   0; @endphp
                                                                                                                @php $gpCount   =   0; @endphp
                                                                                                                @foreach($sinSession['grade_period'] as $sinGP)
                                                                                                                    @php $gpCount++; @endphp
                                                                                                                    <td>
                                                                                                                        @php $assCount  =   0; @endphp
                                                                                                                        @php $assTot    =   0; @endphp
                                                                                                                        @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                            @foreach($sinCls['core_assessments'] as $index=>$assessment)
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
                                                                                                                            --}}{{--@foreach($classAssessments as $index=>$assessment)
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
                                                                                                                            @endforeach--}}{{--
                                                                                                                        @endforeach
                                                                                                                        @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                            @foreach($sinSec['elective_assessments'] as $index=>$assessment)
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
                                                                                                                                @php $score  =   round(round(($assTot/$assCount),2)*(round(($sinGP->weight/$sinSession['grade_period_tot'])*100)/100),2); @endphp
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
                                                                                                                <span>
                                                                                                                    @if($sinStud->retain===null)

                                                                                                                    @elseif(($sinStud->retain===1)&&($sinStud->graduate===0))
                                                                                                                        Fail
                                                                                                                    @elseif(($sinStud->retain===0)&&($sinStud->graduate===1))
                                                                                                                        Graduate
                                                                                                                    @elseif($sinStud->retain===0)
                                                                                                                        pass
                                                                                                                    @endif
                                                                                                                </span>
                                                                                                                </td>
                                                                                                                @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                    <td>
                                                                                                                        @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                            @if($sinStud->graduate===null)
                                                                                                                                <input type="checkbox" name="studentGraduate[{{$sinStud->studSessId}}]">
                                                                                                                            @endif

                                                                                                                        @endif
                                                                                                                    </td>
                                                                                                                @endif
                                                                                                                <td>
                                                                                                                    @if(($sinStud->retain===0)||($sinStud->retain===1))
                                                                                                                        <span>{{$sinStud->comment}}</span>
                                                                                                                    @elseif($sinStud->graduate===null)
                                                                                                                        <textarea name="studentComment[{{$sinStud->studSessId}}]" id="" cols="10" rows="2" style="width: 100%">{{$sinStud->comment}}</textarea>
                                                                                                                    @else
                                                                                                                    @endif
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        @endforeach
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                    <div align="right" style="margin-top: 1%">
                                                                                                        @if($myEnd['id']===$sinCls['class_id'])
                                                                                                            <button class="btn-primary" onclick="return confirm('Are you sure you want to submit?')">Graduate</button>
                                                                                                        @endif
                                                                                                    </div>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>--}}

                        </div>
                @else
                @endif
            </div>


        </div>
    </div>

    {{--<div class="container-fluid">
        <div class="col-sm-12">
            @if($check==0)
                <div class="card-body">
                    <form action="{{route('retrieve-session-classes')}}" method="get">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="sessFrom">Session(s)</label>
                                    <select name="sessFrom[]" id="sessFrom" class="form-control select2" multiple required>
                                        @foreach($allSessions as $key=>$sinSess)
                                            <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="checkbox" name="course" id="courseCheck">
                                    <label for="courseCheck">Course</label>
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
                            <div class="col-md-3" id="abiSpecialDiv" hidden>
                                <div class="form-group">
                                    <label for="special">Specialization</label>
                                    <select name="special" id="special" class="form-control select2" style="width: 100%">
                                        <option value="" selected disabled hidden>Select a Specialization</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label for="clas">Class</label>
                                    <select name="clas[]" id="clas" required class="form-control select2" multiple>
                                        <option value="" disabled hidden>Select a Class</option>
                                        @foreach($allClasses as $singleClass)
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button class="btn-primary">Retrieve</button>
                            </div>
                        </div>
                    </form>
                </div>
            @elseif($check==1)
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6"><span>Select Class(s) to Graduate</span></div>
                            <div class="col-md-6" align="right"><a href="{{route('graduation')}}">back</a></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <form action="{{route('retrieve-graduate-students')}}" method="get">
                                @csrf
                                <table class="table table-bordered">
                                    <col>
                                    <colgroup span="2"></colgroup>
                                    <colgroup span="2"></colgroup>
                                    <tr>
                                        <td rowspan="2">Session</td>
                                        <th colspan="{{$clsCount}}" scope="colgroup">Class/Year/Semester</th>
                                    </tr>
                                    <tr>
                                        @foreach($findCls as $sinCls)
                                            <th scope="col">{{$sinCls->name}}</th>
                                        @endforeach
                                    </tr>
                                    @foreach($findSessions as $sinSess)
                                        <tr>
                                            <th scope="row">{{$sinSess->session_name}}</th>
                                            @foreach($findCls as $sinCls)
                                                <td>
                                                    <label>
                                                        <input type="checkbox" name="sess[{{$sinSess->id}}][]" value="{{$sinCls->id}}">
                                                        <span>{{$sinCls->name}}</span>
                                                    </label>

                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </table>
                                <div align="right">
                                    <button>Search</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            @elseif($check==2)
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6"><span>Graduate</span></div>
                            <div class="col-md-6" align="right"></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-body">
                            @php $myEnd =   end($classDetails);@endphp
                            @foreach($classDetails as $cls)
                                <span>{{$cls->name}}</span>
                                @if($myEnd['id']!==$cls['id'])
                                    <span>-></span>
                                @endif
                            @endforeach
                        </div>
                        <div>
                            <div class="accordion" id="accordionExample">
                                @foreach($sessions as $kSess=>$sinSession)
                                    <div class="card">
                                        <div class="card-header" id="headingOne">
                                            <h2 class="mb-0">
                                                <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#sess{{$sinSession['session_id']}}" aria-expanded="true" aria-controls="collapseOne">
                                                    <span>{{$sinSession['session_name']}}</span>
                                                </button>
                                            </h2>
                                        </div>

                                        <div id="sess{{$sinSession['session_id']}}" class="collapse" aria-labelledby="headingOne">
                                            <div class="card-body">
                                                @foreach($sinSession['classes'] as $kCls=>$sinCls)
                                                    <div class="card">
                                                        <div class="card-header" id="headingTwo">
                                                            <h2 class="mb-0">
                                                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#cls{{$sinCls['class_id']}}" aria-expanded="false" aria-controls="collapseTwo">
                                                                    <span>{{$sinCls['class_name']}}
                                                                        @if($myEnd['id']===$sinCls['class_id'])
                                                                            <span style="color: #0000cc;">(Final)</span>
                                                                        @endif
                                                                    </span>
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div id="cls{{$sinCls['class_id']}}" class="collapse" aria-labelledby="headingTwo">
                                                            <div class="card-body">
                                                                @foreach($sinCls['sections'] as $kSes=>$sinSec)
                                                                    <div class="card">
                                                                        <div class="card-header" id="headingThree">
                                                                            <h2 class="mb-0">
                                                                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#sec{{$sinSec['section_id']}}" aria-expanded="false" aria-controls="collapseThree">
                                                                                    <span>{{$sinSec['section_name']}}</span>
                                                                                </button>
                                                                            </h2>
                                                                        </div>
                                                                        <div id="sec{{$sinSec['section_id']}}" class="collapse" aria-labelledby="headingThree">
                                                                            <div class="card-body">
                                                                                <nav>
                                                                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                                                                        @foreach($sinSession['grade_period'] as $sinGP)
                                                                                            <a class="nav-item nav-link" id="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" role="tab" aria-controls="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" aria-selected="true">{{$sinGP->name}}</a>
                                                                                        @endforeach
                                                                                        <a class="nav-item nav-link active" id="nav-conso-sec{{$sinSec['section_id']}}-tab" data-toggle="tab" href="#nav-conso-sec{{$sinSec['section_id']}}" role="tab" aria-controls="nav-conso-sec{{$sinSec['section_id']}}" aria-selected="false">Consolidate</a>
                                                                                    </div>
                                                                                </nav>

                                                                                <div class="tab-content" id="nav-tabContent">

                                                                                    @foreach($sinSession['grade_period'] as $sinGP)
                                                                                        <div class="tab-pane fade" id="nav-{{$sinGP->id}}-sec{{$sinSec['section_id']}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                                                            <div class="card">
                                                                                                <div class="card-header">{{$sinGP->name}}---{{round(($sinGP->weight/$sinSession['grade_period_tot'])*100)}}%</div>
                                                                                                <div class="card-body">
                                                                                                    <div class="table-responsive">
                                                                                                        <table class="table table-bordered">
                                                                                                            <colgroup span="2"></colgroup>
                                                                                                            <colgroup span="2"></colgroup>
                                                                                                            <tr>
                                                                                                                <td rowspan="2"><span style="font-weight: bolder">Students</span></td>
                                                                                                                @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                    @foreach($sinSub->terms as $k=>$sinTerm)
                                                                                                                        @if($k===$sinGP->id)
                                                                                                                            @php $mySpan    =   $sinTerm;@endphp
                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @foreach($sinSec['section_assessments'] as $k=>$sinAss)
                                                                                                                        @if($sinAss->grade_period_id===$sinGP->id)
                                                                                                                            @php $mySpan++;@endphp
                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @if($mySpan<>0)
                                                                                                                        <th colspan="{{$mySpan}}" scope="colgroup">{{$sinSub->subName}}[ {{$sinSub->subject_type}} ]</th>
                                                                                                                    @endif
                                                                                                                @endforeach

                                                                                                                @foreach($sinSec['elective_subjects'] as $sinSub)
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
                                                                                                                @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                    @foreach($sinCls['core_assessments'] as $index=>$assessment)
                                                                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @foreach($sinSec['section_assessments'] as $index=>$assessment)
                                                                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    --}}{{--@foreach($sectionAssessments as $index=>$assessment)
                                                                                                                        @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                                                                        @if(($sinGP->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                        @endif
                                                                                                                    @endforeach--}}{{--
                                                                                                                @endforeach
                                                                                                                @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                    @foreach($sinSec['elective_assessments'] as $index=>$assessment)
                                                                                                                        @if(($sinGP->id===$assessment->grade_period_id)&&($sinSub->subId===$assessment->subject_id))
                                                                                                                            <th scope="col">{{$assessment->assName}}</th>
                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                @endforeach
                                                                                                            </tr>
                                                                                                            @foreach($sinSec['students'] as $sinStud)
                                                                                                                <tr>
                                                                                                                    @php $assCount  =   0; @endphp
                                                                                                                    @php $assTot    =   0; @endphp
                                                                                                                    <th scope="row">{{$sinStud->roll_no}}</th>
                                                                                                                    @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                        @foreach($sinCls['core_assessments'] as $index=>$assessment)
                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                <td scope="col">
                                                                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,$assessment->applies_to,$sinSub->subId)@endphp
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
                                                                                                                        @foreach($sinSec['section_assessments'] as $index=>$assessment)
                                                                                                                            @if($sinGP->id===$assessment->grade_period_id)
                                                                                                                                <td scope="col">
                                                                                                                                    @php $assValue  =   \App\Services\MyHelper::getStudAssGrade($sinStud->sId,$assessment->assId,$assessment->applies_to,$sinSub->subId)@endphp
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
                                                                                                                        --}}{{--@foreach($sectionAssessments as $index=>$assessment)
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
                                                                                                                        @endforeach--}}{{--
                                                                                                                    @endforeach
                                                                                                                    @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                        @foreach($sinSec['elective_assessments'] as $index=>$assessment)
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

                                                                                    <div class="tab-pane fade show active" id="nav-conso-sec{{$sinSec['section_id']}}" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                                                        <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                                                                                        <div class="">
                                                                                            <form action="{{route("final-graduate-students")}}" method="post">
                                                                                                @csrf
                                                                                                <table class="" width="100%" border="1" style="text-align: center">
                                                                                                    <thead>
                                                                                                    <tr>
                                                                                                        <th>Students</th>
                                                                                                        @foreach($sinSession['grade_period'] as $singlePeriod)
                                                                                                            <th>
                                                                                                                <span>{{ $singlePeriod->name }}( {{ round(($singlePeriod->weight/$sinSession['grade_period_tot'])*100) }} % )</span>
                                                                                                            </th>
                                                                                                        @endforeach
                                                                                                        <th>Consolidated Score</th>
                                                                                                        <th>Result</th>

                                                                                                        @if($myEnd['id']===$sinCls['class_id'])
                                                                                                            <th>Graduate</th>
                                                                                                        @endif

                                                                                                        <th>Comment</th>
                                                                                                    </tr>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                    @foreach($sinSec['students'] as $sinStud)
                                                                                                        <tr>
                                                                                                            <td>{{$sinStud->roll_no}}</td>
                                                                                                            @php $totScore  =   0; @endphp
                                                                                                            @php $gpCount   =   0; @endphp
                                                                                                            @foreach($sinSession['grade_period'] as $sinGP)
                                                                                                                @php $gpCount++; @endphp
                                                                                                                <td>
                                                                                                                    @php $assCount  =   0; @endphp
                                                                                                                    @php $assTot    =   0; @endphp
                                                                                                                    @foreach($sinCls['core_subjects'] as $sinSub)
                                                                                                                        @foreach($sinCls['core_assessments'] as $index=>$assessment)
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
                                                                                                                        --}}{{--@foreach($classAssessments as $index=>$assessment)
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
                                                                                                                        @endforeach--}}{{--
                                                                                                                    @endforeach
                                                                                                                    @foreach($sinSec['elective_subjects'] as $sinSub)
                                                                                                                        @foreach($sinSec['elective_assessments'] as $index=>$assessment)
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
                                                                                                                            @php $score  =   round(round(($assTot/$assCount),2)*(round(($sinGP->weight/$sinSession['grade_period_tot'])*100)/100),2); @endphp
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
                                                                                                                <span>
                                                                                                                    @if($sinStud->retain===null)

                                                                                                                    @elseif(($sinStud->retain===1)&&($sinStud->graduate===0))
                                                                                                                        Fail
                                                                                                                    @elseif(($sinStud->retain===0)&&($sinStud->graduate===1))
                                                                                                                        Graduate
                                                                                                                    @elseif($sinStud->retain===0)
                                                                                                                        pass
                                                                                                                    @endif
                                                                                                                </span>
                                                                                                            </td>
                                                                                                            @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                <td>
                                                                                                                    @if($myEnd['id']===$sinCls['class_id'])
                                                                                                                        @if($sinStud->graduate===null)
                                                                                                                            <input type="checkbox" name="studentGraduate[{{$sinStud->studSessId}}]">
                                                                                                                        @endif

                                                                                                                    @endif
                                                                                                                </td>
                                                                                                            @endif
                                                                                                            <td>
                                                                                                                @if(($sinStud->retain===0)||($sinStud->retain===1))
                                                                                                                    <span>{{$sinStud->comment}}</span>
                                                                                                                @elseif($sinStud->graduate===null)
                                                                                                                    <textarea name="studentComment[{{$sinStud->studSessId}}]" id="" cols="10" rows="2" style="width: 100%">{{$sinStud->comment}}</textarea>
                                                                                                                @else
                                                                                                                @endif
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    @endforeach
                                                                                                    </tbody>
                                                                                                </table>
                                                                                                <div align="right" style="margin-top: 1%">
                                                                                                    @if($myEnd['id']===$sinCls['class_id'])
                                                                                                        <button class="btn-primary" onclick="return confirm('Are you sure you want to submit?')">Graduate</button>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </form>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @else
            @endif
        </div>
    </div>--}}

@endsection

@section('custom-script')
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
                        /*$('#section').empty();*/
                        $('#clas').append('<option value="" hidden disabled>Select Class</option>');
                        /*$('#section').append('<option value="" selected disabled hidden>Select a Section</option>');*/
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
                        /*$('#section').empty();*/
                        $('#clas').append('<option value="" hidden disabled>Select Class</option>');
                        /*$('#section').append('<option value="" selected disabled hidden>Select a Section</option>');*/
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {
                    });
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
                            /*$('#section').empty();*/
                            $('#clas').append('<option value="" hidden disabled>Select Class</option>');
                            /*$('#section').append('<option value="" hidden disabled selected>Select Section</option>');*/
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
