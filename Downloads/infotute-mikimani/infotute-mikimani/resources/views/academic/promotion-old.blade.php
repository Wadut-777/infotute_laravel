@extends('layouts.master1')
@section('title')
    Promotion
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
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

                        {{--<nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Home</a>
                                <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Profile</a>
                                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">Contact</a>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">Home</div>
                            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">Profile</div>
                            <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">Contact</div>
                        </div>--}}

                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                @foreach($gradePeriods as $sinGP)
                                    <a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>
                                @endforeach
                                <a class="nav-item nav-link active" id="nav-conso-tab" data-toggle="tab" href="#nav-conso" role="tab" aria-controls="nav-conso" aria-selected="false">Consolidate</a>
                            </div>
                        </nav>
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

                        {{--@if(count($students)>0)
                            <h1 style="color: #FF0000;margin-top: 2%">To Verify Upper tables</h1>

                        @foreach($students as $sinStud)
                                <div><span style="color: #0000cc;font-weight: bold">{{$sinStud->roll_no}}</span></div>
                                <div>
                                    @if($enableGradePeriod==1)
                                        <div>
                                            @foreach($gradePeriods as $singlePeriod)
                                                <div>
                                                    <div style="margin-top: 1%"><h5>{{ $singlePeriod->name }}</h5></div>

                                                    <div class="">
                                                        <table class="" width="100%" border="1" style="text-align: center">
                                                            <thead>
                                                                <tr>
                                                                    <th>sl</th>
                                                                    <th>Subject(s)</th>
                                                                    <th>Type</th>
                                                                    <th>Assessment(s)[ score ]</th>
                                                                    --}}{{--<th>Score</th>--}}{{--
                                                                    <th>Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($classSubjects as $indexA=>$subject)
                                                                @php $countAssess =   0;  @endphp
                                                                @php $totAssess =   0;  @endphp
                                                                <tr>
                                                                    <td>{{ $indexA+1 }}</td>
                                                                    <td style="padding-left: 1%" align="left">{{ $subject->subId }}--{{ $subject->subName }}</td>
                                                                    <td style="padding-left: 1%" align="left">{{ $subject->subject_type }}</td>
                                                                    <td style="padding-left: 1%" align="left">
                                                                        @foreach($allAssessments as $index=>$assessment)
                                                                            <p>
                                                                                @php $check     =   false; @endphp
                                                                                @php $check1    =   false; @endphp
                                                                                @php $myVal="N/A"; @endphp
                                                                                @if($singlePeriod->id===$assessment->grade_period_id)
                                                                                    @php $check1   =   true; @endphp
                                                                                    @foreach($studentAssessmentValues as $k=>$stuAssess)
                                                                                        @if($stuAssess['student_id']===$sinStud->sId)
                                                                                            @foreach($stuAssess['ass_value'] as $k=>$sinAss)
                                                                                                @if($sinAss->assId===$assessment->assId)
                                                                                                    @php $check=true; @endphp
                                                                                                    @php $myVal=$sinAss->assValue; @endphp
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endforeach
                                                                                    @if($check)
                                                                                        @php $countAssess++;  @endphp
                                                                                        @php $totAssess +=  $myVal;  @endphp
                                                                                        <span>{{ $assessment->assName }}</span>
                                                                                        <span style="font-weight: bold;color: #0000cc">[ {{$myVal}} ]</span>
                                                                                    @else
                                                                                        @if($check1)
                                                                                            @php $countAssess++;  @endphp
                                                                                            <span>{{ $assessment->assName }}</span>
                                                                                            <span style="font-weight: bold;color: #FF0000">[ {{$myVal}} ]</span>
                                                                                        @endif
                                                                                    @endif
                                                                                @endif
                                                                            </p>
                                                                        @endforeach
                                                                        @foreach($classAssessments as $index=>$assessment)
                                                                            <p>
                                                                                @php $check     =   false; @endphp
                                                                                @php $check1    =   false; @endphp
                                                                                @php $myVal="N/A"; @endphp
                                                                                @if($singlePeriod->id===$assessment->grade_period_id)
                                                                                    @php $check1   =   true; @endphp
                                                                                    @foreach($studentAssessmentValues as $k=>$stuAssess)
                                                                                        @if($stuAssess['student_id']===$sinStud->sId)
                                                                                            @foreach($stuAssess['ass_value'] as $k=>$sinAss)
                                                                                                @if($sinAss->assId===$assessment->assId)
                                                                                                    @php $check=true; @endphp
                                                                                                    @php $myVal=$sinAss->assValue; @endphp
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endforeach
                                                                                    @if($check)
                                                                                        @php $countAssess++;  @endphp
                                                                                        @php $totAssess +=  $myVal;  @endphp
                                                                                        <span>{{ $assessment->assName }}</span>
                                                                                        <span style="font-weight: bold;color: #0000cc">[ {{$myVal}} ]</span>
                                                                                    @else
                                                                                        @if($check1)
                                                                                            @php $countAssess++;  @endphp
                                                                                            <span>{{ $assessment->assName }}</span>
                                                                                            <span style="font-weight: bold;color: #FF0000">[ {{$myVal}} ]</span>
                                                                                        @endif
                                                                                    @endif
                                                                                @endif
                                                                                --}}{{--@if($singlePeriod->id===$assessment->grade_period_id)
                                                                                    <span>
                                                                                        {{ $assessment->assId }}--{{ $assessment->assName }}
                                                                                    </span>
                                                                                @endif--}}{{--
                                                                            </p>
                                                                        @endforeach
                                                                        @foreach($sectionAssessments as $index=>$assessment)
                                                                            <p>
                                                                                @php $check     =   false; @endphp
                                                                                @php $check1    =   false; @endphp
                                                                                @php $myVal="N/A"; @endphp
                                                                                @if($singlePeriod->id===$assessment->grade_period_id)
                                                                                    @php $check1   =   true; @endphp
                                                                                    @foreach($studentAssessmentValues as $k=>$stuAssess)
                                                                                        @if($stuAssess['student_id']===$sinStud->sId)
                                                                                            @foreach($stuAssess['ass_value'] as $k=>$sinAss)
                                                                                                @if($sinAss->assId===$assessment->assId)
                                                                                                    @php $check=true; @endphp
                                                                                                    @php $myVal=$sinAss->assValue; @endphp
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endforeach
                                                                                    @if($check)
                                                                                        @php $countAssess++;  @endphp
                                                                                        @php $totAssess +=  $myVal;  @endphp
                                                                                        <span>{{ $assessment->assName }}</span>
                                                                                        <span style="font-weight: bold;color: #0000cc">[ {{$myVal}} ]</span>
                                                                                    @else
                                                                                        @if($check1)
                                                                                            @php $countAssess++;  @endphp
                                                                                            <span>{{ $assessment->assName }}</span>
                                                                                            <span style="font-weight: bold;color: #FF0000">[ {{$myVal}} ]</span>
                                                                                        @endif
                                                                                    @endif
                                                                                @endif
                                                                                --}}{{--@if($singlePeriod->id===$assessment->grade_period_id)
                                                                                    <span>
                                                                                        {{ $assessment->assId }}--{{ $assessment->assName }}
                                                                                    </span>
                                                                                @endif--}}{{--
                                                                            </p>
                                                                        @endforeach
                                                                        @foreach($subjectCoreAssessments as $index=>$assessment)
                                                                            <p>
                                                                                @php $check     =   false; @endphp
                                                                                @php $check1    =   false; @endphp
                                                                                @php $myVal="N/A"; @endphp
                                                                                @if(($singlePeriod->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                    @php $check1   =   true; @endphp
                                                                                    @foreach($studentAssessmentValues as $k=>$stuAssess)
                                                                                        @if($stuAssess['student_id']===$sinStud->sId)
                                                                                            @foreach($stuAssess['ass_value'] as $k=>$sinAss)
                                                                                                @if($sinAss->assId===$assessment->assId)
                                                                                                    @php $check=true; @endphp
                                                                                                    @php $myVal=$sinAss->assValue; @endphp
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endforeach
                                                                                        @if($check)
                                                                                            @php $countAssess++;  @endphp
                                                                                            @php $totAssess +=  $myVal;  @endphp
                                                                                            <span>{{ $assessment->assName }}</span>
                                                                                            <span style="font-weight: bold;color: #0000cc">[ {{$myVal}} ]</span>
                                                                                        @else
                                                                                            @if($check1)
                                                                                                @php $countAssess++;  @endphp
                                                                                                <span>{{ $assessment->assName }}</span>
                                                                                                <span style="font-weight: bold;color: #FF0000">[ {{$myVal}} ]</span>
                                                                                            @endif
                                                                                        @endif
                                                                                @endif

                                                                                --}}{{--@if(($singlePeriod->id===$assessment->grade_period_id)&&($subject->subId===$assessment->subject_id))
                                                                                    <span>
                                                                                        {{ $assessment->assId }}--{{ $assessment->assName }}
                                                                                    </span>
                                                                                @endif--}}{{--
                                                                            </p>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        <span style="font-weight: bold">
                                                                            @if(($totAssess<>0)&&($countAssess<>0))
                                                                                {{$totAssess/$countAssess}}
                                                                            @else
                                                                                0
                                                                            @endif
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            --}}{{--elective subjects--}}{{--
                                                            @foreach($studentElectiveSubjects as $index=>$single)
                                                                @if($single['student_id']===$sinStud->sId)
                                                                    @foreach($single['subjects'] as $index=>$subject)
                                                                        @php $countAssess =   0;  @endphp
                                                                        @php $totAssess =   0;  @endphp
                                                                        <tr>
                                                                            <td>{{ $indexA+1 }}</td>
                                                                            <td style="padding-left: 1%" align="left">{{ $subject['sub']->subId }}--{{ $subject['sub']->subName }}</td>
                                                                            <td style="padding-left: 1%" align="left">{{ $subject['sub']->subject_type }}</td>
                                                                            <td style="padding-left: 1%" align="left">
                                                                                @foreach($subject['assess'] as $index=>$assessment)
                                                                                    <p>
                                                                                        @php $check     =   false; @endphp
                                                                                        @php $check1    =   false; @endphp
                                                                                        @php $myVal="N/A"; @endphp
                                                                                        @if($singlePeriod->id===$assessment->grade_period_id)
                                                                                            @php $check1   =   true; @endphp
                                                                                            @foreach($studentAssessmentValues as $k=>$stuAssess)
                                                                                                @if($stuAssess['student_id']===$sinStud->sId)
                                                                                                    @foreach($stuAssess['ass_value'] as $k=>$sinAss)
                                                                                                        @if($sinAss->assId===$assessment->assId)
                                                                                                            @php $check=true; @endphp
                                                                                                            @php $myVal=$sinAss->assValue; @endphp
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                @endif
                                                                                            @endforeach
                                                                                            @if($check)
                                                                                                @php $countAssess++;  @endphp
                                                                                                @php $totAssess +=  $myVal;  @endphp
                                                                                                <span>{{ $assessment->assName }}</span>
                                                                                                <span style="font-weight: bold;color: #0000cc">[ {{$myVal}} ]</span>
                                                                                            @else
                                                                                                @if($check1)
                                                                                                    <span>{{ $assessment->assName }}</span>
                                                                                                    <span style="font-weight: bold;color: #FF0000">[ {{$myVal}} ]</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                        --}}{{--@if($singlePeriod->id===$assessment->grade_period_id)
                                                                                            <span>
                                                                                                {{ $assessment->assId }}--{{ $assessment->assName }}
                                                                                            </span>
                                                                                        @endif--}}{{--
                                                                                    </p>
                                                                                @endforeach

                                                                            </td>
                                                                            --}}{{--<td style="padding-left: 2%" align="left">--}}{{--
                                                                            --}}{{--</td>--}}{{--
                                                                            <td>
                                                                                <span style="font-weight: bold">
                                                                                    @if(($totAssess<>0)&&($countAssess<>0))
                                                                                        {{$totAssess/$countAssess}}
                                                                                    @else
                                                                                        0
                                                                                    @endif
                                                                                </span>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif
                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            @endforeach

                                            <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                                            <div class="">
                                                <table class="" width="100%" border="1" style="text-align: center">
                                                    <thead>
                                                    <tr>
                                                        <th>sl</th>
                                                        <th>Subject(s)</th>
                                                        @foreach($gradePeriods as $singlePeriod)
                                                            <th v-for="singlePeriod in gradePeriod">
                                                                <span>{{ $singlePeriod->name }}( {{ round(($singlePeriod->weight/$gradePeriodTotal)*100) }} % )</span>
                                                            </th>
                                                        @endforeach
                                                        <th>Consolidated Score</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($classSubjects as $indexA=>$subject)
                                                        <tr>
                                                            <td>{{ $indexA+1 }}</td>
                                                            <td style="padding-left: 1%" align="left">{{ $subject->subName }}</td>
                                                            @foreach($gradePeriods as $singlePeriod)
                                                                <td>

                                                                </td>
                                                            @endforeach
                                                            --}}{{--<td v-for="singlePeriod in gradePeriod">
                                    <span v-if="((((singlePeriod.weight/gradePeriodTotal)*100)/100)*(getSubjectTotalScore(subject.id,singlePeriod.id))).toFixed(2)==='0.00'">
                                    </span>
                                                                <span v-else>
                                       @{{ ((((singlePeriod.weight/gradePeriodTotal)*100)/100)*(getSubjectTotalScore(subject.id,singlePeriod.id))).toFixed(2) }}
                                    </span>
                                                            </td>--}}{{--
                                                            <td>
                                                                @{{ getConScore(subject.id) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    @foreach($studentElectiveSubjects as $index=>$single)
                                                        @if($single['student_id']===$sinStud->sId)
                                                            @foreach($single['subjects'] as $index=>$subject)
                                                                <tr>
                                                                    <td>{{ $indexA+1 }}</td>
                                                                    <td style="padding-left: 1%" align="left">{{ $subject['sub']->subName }}</td>
                                                                    @foreach($gradePeriods as $singlePeriod)
                                                                        <td>

                                                                        </td>
                                                                    @endforeach
                                                                    <td>
                                                                        @{{ getConScore(subject.id) }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    @endforeach


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div>
                                            <div style="margin-top: 1%"><h5>Grading Period</h5></div>
                                            <div class="">
                                                <table class="" width="100%" border="1" style="text-align: center">
                                                    <thead>
                                                    <tr>
                                                        <th>sl</th>
                                                        <th>Subject(s)</th>
                                                        <th>Code</th>
                                                        <th>Credit/hr</th>
                                                        <th>Type</th>
                                                        <th>Assessment(s)</th>
                                                        <th>Score</th>
                                                        <th>Total</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="(subject,indexA) in allStudentSubjects">
                                                        <td>@{{ indexA+1 }}</td>
                                                        <td>@{{ subject.id }}--@{{ subject.name }}</td>
                                                        <td>@{{ subject.code }}</td>
                                                        <td>@{{ subject.credit }}</td>
                                                        <td>@{{ subject.subject_type }}</td>
                                                        <td style="padding-left: 2%" align="left">
                                                            <p v-for="(assessment,index) in allAssessments">@{{ assessment['id'] }}--@{{ assessment['name'] }}</p>

                                                            <p v-for="(subAss,index) in subjectAssessments">
                                                                <span v-if="subject.id===subAss.type_id">@{{ subAss['assessment_id'] }}--@{{ subAss['assName'] }}</span>
                                                            </p>
                                                            <p v-for="(secAss,index) in sectionAssessments">
                                                                <span v-if="subject.id===secAss.subId">@{{ secAss['assessment_id'] }}--@{{ secAss['assName'] }}</span>
                                                            </p>
                                                        </td>
                                                        <td style="padding-left: 2%" align="left">

                                                            <p v-for="(assessment,index) in allAssessments">
                                                                <span style="font-weight: bold">@{{ assScore(assessment['id']) }}</span>
                                                            </p>


                                                            --}}{{--<p v-for="(assessment,index) in allAssessments" :set="check=0">
                                                                <span v-for="sc in assessmentScore" >
                                                                    <span v-if="sc.assessment_id===assessment['id']" :set="check=assessment['id']">
                                                                    --}}{{----}}{{--<span v-if="sc.assessment_id===assessment['id']" :set="{check:1}" :statement="totNo++">--}}{{----}}{{--
                                                                        <span :set="tot=totGrade(parseInt(tot),parseInt(sc.value))">
                                                                        --}}{{----}}{{--<span :set="tot=parseInt(tot)+parseInt(sc.value)" >--}}{{----}}{{--
                                                                                @{{ assessment['id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                                        </span>
                                                                    </span>
                                                                </span>
                                                                <span v-if="check===0">N/A</span>
                                                            </p>--}}{{--


                                                            <p v-for="(subAss,index) in subjectAssessments">
                                    <span v-if="subAss['type_id']===subject.id">
                                        <span style="font-weight: bold">@{{ assScore(subAss['assessment_id']) }}</span>

                                        --}}{{--<span v-for="sc in assessmentScore">
                                            <span v-if="sc.assessment_id===subAss['assessment_id']" :set="check=1">
                                                <span :set="tot=parseInt(tot)+parseInt(sc.value)">
                                                    @{{ subAss['assessment_id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                </span>
                                            </span>
                                        </span>
                                        <span v-if="check===0">N/A</span>--}}{{--
                                    </span>
                                                            </p>

                                                            --}}{{--<p v-for="(subAss,index) in subjectAssessments" :set="check=0">
                                                                <span v-if="subAss['type_id']===subject.id">
                                                                    <span v-for="sc in assessmentScore">
                                                                        <span v-if="sc.assessment_id===subAss['assessment_id']" :set="check=1">
                                                                        <span v-if="sc.assessment_id===subAss['assessment_id']" :set="check=1" :statement="totNo++">
                                                                            <span :set="tot=parseInt(tot)+parseInt(sc.value)">
                                                                                @{{ subAss['assessment_id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                                            </span>
                                                                        </span>
                                                                    </span>
                                                                    <span v-if="check === 0">N/A</span>
                                                                </span>
                                                            </p>--}}{{--


                                                            <p v-for="(secAss,index) in sectionAssessments">
                                    <span v-if="secAss['subId']===subject.id">
                                        <span style="font-weight: bold">@{{ assScore(secAss['assessment_id']) }}</span>
                                    </span>
                                                            </p>


                                                            --}}{{--<p v-for="(secAss,index) in sectionAssessments" :set="check=0">
                                                                <span v-if="secAss['subId']===subject.id">
                                                                    <span v-for="sc in assessmentScore">
                                                                        <span v-if="sc.assessment_id===secAss['assessment_id']" :set="check=1">
                                                                        --}}{{----}}{{----}}{{----}}{{--<span v-if="sc.assessment_id===secAss['assessment_id']" :set="check=1" :statement="totNo++">--}}{{----}}{{----}}{{----}}{{--
                                                                            <span :set="tot=parseInt(tot)+parseInt(sc.value)">
                                                                                @{{ secAss['assessment_id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                                            </span>
                                                                        </span>
                                                                    </span>
                                                                    <span v-if="check===0">N/A</span>
                                                                </span>
                                                            </p>--}}{{--

                                                        </td>

                                                        <td>--}}{{--@{{ tot }}--@{{ totNo }}--
                                @{{ (tot/totNo).toFixed(2) }}--}}{{--

                                                            <span style="font-weight: bold">@{{ getSubjectTotalScore(subject.id,null) }}</span>

                                                        </td>
                                                    </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div>No Students For This Section</div>
                        @endif--}}

                    </div>
                </div>
            </div>
        @endif

        {{--<!-- Modal -->
        <div class="modal fade" id="mySessionModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="post" action="{{route('save-session')}}">
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title">New Session</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="sessname">Name</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="sessname" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="startdate">Start Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="startdate" name="start_date" required class="form-control datepicker" value="{{old('start_date')}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="enddate">End Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="enddate" name="end_date" required class="form-control datepicker" value="{{old('end_date')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" value="Save" class="btn btn-success">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="myEditSessionModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="post" action="{{route('update-session')}}">
                        @method('PUT')
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Session</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="sessnameedit">Name</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="sessnameedit" name="session_name" required class="form-control" value="{{old('session_name')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="startdateedit">Start Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="startdateedit" name="start_date" required class="form-control datepicker" value="{{old('start_date')}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="enddateedit">End Date</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="enddateedit" name="end_date" required class="form-control datepicker" value="{{old('end_date')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="session_id" id="session_id" value="">
                            <input type="submit" value="Update" class="btn btn-success">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>--}}

    </div>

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
                var url = "retrieve-section";

                $.get(url, {ClasId  :  cid}, function (data) {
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
