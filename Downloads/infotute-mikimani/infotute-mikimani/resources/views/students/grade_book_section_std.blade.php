{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student GradeBook
@endsection
@section('custom-css')
{{--    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">--}}

    <style>

        .tab-menu-heading{
            padding:20px;
            border: 1px solid #e3ebf3;
        }
        /*table {table-layout:fixed}*/
        td {overflow:hidden; white-space:nowrap}
        th {overflow:hidden; white-space:nowrap}
        .vl {
            border-left: 3px solid #455df8;
            height: 500px;
            left: 10%;
        }
        #myTable-popup-popup{
            top: 1px!important;
        }
        table, th, td {
            border: 1px solid black;
        }
       /* .theme-success .badge-secondary-light {
            background-color: #c8ffcb;
            color: black;
        }*/
        .btn-condensed.btn-condensed {
            padding: 0 5px;
            box-shadow: none;
        }


        /* use class to have a little animation */
        .hide-col {
            width: 0px !important;
            height: 0px !important;
            display: block !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
        }
        p {
            margin-top: 0;
            margin-bottom: 0;
        }
        /* (A) TABLE WRAPPER */
        #demoDW {
            width: 100%;
            max-height: 100%;
            overflow: auto;
            font-size: 0.9vw;
        }
        #mytable{
        font-size: 0.9vw;
        }
        /* (B) STICKY HEADERS */
{{--        #mytable th {--}}
{{--            position: sticky;--}}
{{--            top: 0;--}}
{{--            z-index: 2;--}}
{{--        }--}}
        #mytable th[scope=row] {
            left: 0;
            z-index: 1;
        }

        /* (C) COSMETICS - NOT IMPORTANT */
        #mytable th{
            /*  font-size: 20px;
              padding: 10px;*/
            /*   text-align: left;*/
            /*min-width: 500px;*/
        }
        #mytable th { background: #e8e8e8;}
        #mytable td { background: #f9fafc; }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <form action="{{route('retrieve-section-grade-book')}}" method="get">
                <div class="row">
                    @if($show==0)
                        @include('deptclass.academic_header')
                        <div class="col-md-3">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label text-nowrap" for="gradePeriod">Grade Period</label>
                                <select id="gradePeriod" name="gradePeriod" required class="form-control select2" style="width: 100%">
                                    <option value="" selected disabled hidden>Select Grade Period</option>
                                    {{-- @foreach($gradePeriods as $sinGP)
                                         <option value="{{$sinGP->id}}" @if($grade_id==$sinGP->id) selected @endif>{{$sinGP->name}}</option>
                                     @endforeach--}}
                                </select>
                            </div>
                        </div>
                    @else
                        <div class="col-md-3">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                <select name="clas" id="clas" required class="form-control select2">
                                    <option value="" selected disabled hidden>Select a Class</option>
                                    @foreach($allClasses as $singleClass)
                                        <option value="{{$singleClass->id}}" @if($classId==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                <select class="form-control select2" required id="section" name="section">
                                    <option value="" selected disabled hidden>Select a Section</option>
                                    @foreach($allSections as $singleSec)
                                        <option value="{{$singleSec->id}}" @if($sectionId==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @if(count($allGradePeriod)>0)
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
                        @endif
                    @endif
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
                            <button class="btn btn-primary" style="margin-top: 7%">Retrieve</button>
                        </div>
                    </div>
                </div>
            </form>
            @if($show==1)

                <div class="col-sm-12 col-lg-12 mt-2">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="card">
                                    <div class="card-body p-6">
                                        <div class=" tab-menu-heading">
                                            <div class="tabs-menu1 ">
                                                <!-- Tabs -->
                                                <ul class="nav nav-pills" role="tablist">
                                                        <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>

                                                    @if($consolidate==1)
                                                        <li class="nav-item"><a class="nav-link" href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="active" >Consolidated</a></li>
                                                        <li class="nav-item" align="right">
                                                            <a class="nav-link" href="" id="download_image" data-bs-toggle="pill">Convert to image</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="tab-content" id="nav-tabContent">
                                            <br>
                                            @if($SectionGpResult<>null)
                                                @if($SectionGpResult->master_close == 0)
                                                    <h4 style="color: red; font-weight: bold">Master Close Required.  @if($SectionGpResult->master_close_time<>null) Last close on {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('g:i A')}} @endif </h4>
                                                @elseif($SectionGpResult->master_close == 1)
                                                    <h6 style="color: #0abd0a; font-weight: bold">Master Close Successful @if($SectionGpResult->master_close_time<>null) on {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('g:i A')}} @endif </h6>
                                                @endif
                                            @else
                                                <h4 style="color: red; font-weight: bold">Master Close Required.</h4>
                                            @endif
                                                @php $term_total    =   0;@endphp
                                                <div class="tab-pane fade show active" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                                    <div class="" style="padding: 1%">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                @if($consolidate==1)
                                                                    <div class="badge badge-pill badge-success">{{$sinGP->name}}--- @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                                                                @endif
                                                            </div>
                                                            <div class="col-3">
                                                                <div align="right">
                                                                    <a type="submit" class="btn btn-success btn-xs" href="{{route('show-student-rank',[$classId,$sectionId,$grade_id])}}">Rank</a>
                                                                    <a type="submit" class="btn btn-success btn-xs" href="{{route('show-student-rank-classwise',[$classId,$grade_id])}}">All Section Rank</a>
                                                                </div>
                                                            </div>

                                                            <div class="col-3">
                                                                <div align="right">
                                                                    <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="">
                                                           {{-- <button id="printButton" onclick="print()">Print</button>--}}
                                                            <div align="right">
                                                           <button class="btn btn-sm" onClick="doExport('#mytable', {type: 'excel'});" style="background-color: green; color: white"> EXCEL </button>
                                                            </div>

                                                            <div id="demoDW" class="table-responsive" style="height: 600px;overflow: scroll">
                                                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 clsMyTable " id="mytable">
                                                                    <thead class="text-center" style="position: sticky; top: 0; z-index: 2;">
                                                                    <tr>
                                                                        <th rowspan="3">
                                                                            <span>Roll Number<i class="fa fa-arrow-down"></i></span>
                                                                        </th>
                                                                        <th>Subject <i class="fa fa-arrow-right"></i></th>
                                                                        @foreach($studentSubjects as $sub)
                                                                            @if($assess_count  <> 0)
                                                                            <th colspan="{{count($sub->cat)+($sub->assess_count*4)}}" style="text-align: center; background-color: #e0e0f8">{{$sub->subName}} [{{$sub->subject_type}}]</th>
                                                                                <th rowspan="3">
                                                                                    <div style="">
                                                                                        <div class="col-12">
                                                                                        <span style="display:inline-block;">
                                                                                            Sub Total
                                                                                        </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            @else
                                                                                <th rowspan="3" style="text-align: center; background-color: #e0e0f8">{{$sub->subName}} [{{$sub->subject_type}}]</th>

                                                                            @endif

                                                                        @endforeach
                                                                        <th rowspan="3">
                                                                            <div style="">
                                                                                <div class="col-12">
                                                                                        <span style="display:inline-block;">
                                                                                            Grand Total
                                                                                        </span>
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th rowspan="3">
                                                                            <div style="">
                                                                                <div class="col-12">
                                                                                        <span style="display:inline-block;">
                                                                                            Term Total
                                                                                        </span>
                                                                                </div>
                                                                            </div>
                                                                        </th>

                                                                    </tr>
                                                                    <tr>
                                                                        <th>Category <i class="fa fa-arrow-right"></i></th>
                                                                        @foreach($studentSubjects as $sub)
                                                                            {{--@if(Session::get('grade_setup_categories'))--}}
                                                                            @foreach(Session::get('grade_setup_categories') as $ass_cat)
                                                                                @php $mycount    =   count($ass_cat->assess);
                                                                                    $mycount    *=  4;
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                                                @endphp
                                                                                @if($mycount>=0)
                                                                                    <th colspan="{{$mycount+1}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                                                                                @endif
                                                                            @endforeach
                                                                            {{--@endif--}}
                                                                        @endforeach

                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <span>Assessment<i class="fa fa-arrow-right"></i></span><br>
                                                                            <span>Name<i class="fa fa-arrow-down"></i></span>
                                                                        </th>
                                                                        @foreach($studentSubjects as $sub)
                                                                           {{-- @if(Session::get('grade_setup_categories'))--}}
                                                                            @foreach(Session::get('grade_setup_categories') as $ass_cat)
                                                                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                    <th style="background-color: #f8e2a1">
                                                                                        <div class="row" style="">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block; writing-mode: vertical-lr">
                                                                                                   {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                    <th style="background-color: #f8e2a1">
                                                                                        <div class="row" style="">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block; writing-mode: vertical-lr">
                                                                                                    Multiple
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                    <th style="background-color: #f8e2a1">
                                                                                        <div class="row" style="">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                                    %
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                    <th style="background-color: #f8e2a1">
                                                                                        <div class="row" style="">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block; writing-mode: vertical-lr">
                                                                                                    Score
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                    @php $count_ass++;@endphp
                                                                                @endforeach
                                                                                @if($count_ass>=0)
                                                                                    <th>
                                                                                        <div class="row" style="">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                                   Cat Total
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                @endif
                                                                            @endforeach
                                                                          {{--  @endif--}}
                                                                        @endforeach

                                                                    </tr>
                                                                    </thead>
                                                                    <tbody class="text-center">
                                                                    @foreach($allStudents as $std)
                                                                        @php $gp_sub_tot    =   0;
                                                                            $sub_max_point  =   0;

                                                                        @endphp
                                                                        <tr>
                                                                            <th scope="row" style="position: sticky">{{$std['roll_number']}}</th>
                                                                            <th scope="row" style="position: sticky">{{$std['std_full_name']}}</th>
                                                                        @foreach($studentSubjects as $sub)
                                                                            @php $cat_tot_check    =   0;
                                                                                    $term_tot_check_A   =   0;
                                                                                    $checkSubGpDetail   =   \App\Services\MyHelper::checkSubGpDetail($section_id,$sinGP->id,$sub->subId);
                                                                            @endphp
                                                                            @foreach(Session::get('grade_setup_categories') as $ass_cat)
                                                                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$std['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);
                                                                                        if ($checkSubGpDetail->overall_count==1){
                                                                                            if ($sub->subject_type=="MIL"||$sub->subject_type=="Elective"){
                                                                                                $checkEleMilApp =   \App\Services\MyHelper::checkElectiveMil($section_id,$sub->subId,$std['id']);
                                                                                                if ($checkEleMilApp){
                                                                                                    $sub_max_point  +=  $grade_check[4];
                                                                                                }
                                                                                            }
                                                                                            else{
                                                                                                $sub_max_point  +=  $grade_check[4];
                                                                                            }
                                                                                        }
                                                                                        @endphp

                                                                                    <td>
                                                                                        <div class="dvstock1">
                                                                                            <p>{{$grade_check[3]}}</p>
                                                                                            {{--                                                                                            <p class="hideme text-fade" style="">Marks Scored/Percentage</p>--}}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <p>{{$grade_check[0]}}</p>
                                                                                            {{--                                                                                            <p class="hideme text-fade" style="">Marks Scored/Percentage</p>--}}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <p>{{$grade_check[1]}}</p>
                                                                                            {{--                                                                                            <p class="hideme text-fade" style="">Assessment Contribution Weightage</p>--}}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td style="font-weight: bold">
                                                                                        <div class="dvstock3">
                                                                                            <p>{{$grade_check[5]}}</p>
{{--                                                                                            <p>{{$grade_check[2]}}</p>--}}
                                                                                           {{-- <p class="hideme text-fade" style="">Assessment Marks Contributes</p>--}}
                                                                                        </div>

                                                                                    </td>

                                                                                    @php $count_ass++;@endphp
                                                                                @endforeach
                                                                                @if($count_ass>=0)
                                                                                    @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$std['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                    @endphp
                                                                                    <td style="background-color: #dfecf0; font-weight: bold">

                                                                                       {{-- <div class="dvstock4">
                                                                                            <p>{{$cat_tot_check[3]}}</p>
                                                                                            <p class="hideme text-fade" style="">Total Marks Scores</p>
                                                                                            <hr>
                                                                                        </div>
                                                                                        <div class="dvstock5">
                                                                                            <p>{{$cat_tot_check[0]}}</p>
                                                                                            <p class="hideme text-fade" style="">Category Marks Contribution</p>
                                                                                            <hr>
                                                                                        </div>
                                                                                        <div class="dvstock6">
                                                                                            <p>{{$cat_tot_check[1]}}</p>
                                                                                            <p class="hideme text-fade" style="">Category Contribution Weightage</p>
                                                                                            <hr>
                                                                                        </div>--}}
                                                                                        <div class="dvstock7">
                                                                                            <p>{{$cat_tot_check[6]}}</p>
                                                                                          {{--  <p class="hideme text-fade" style="">Category Marks Contributes</p>--}}
                                                                                        </div>
                                                                                    </td>
                                                                                @endif
                                                                            @endforeach
                                                                            <td style="background-color: #edecec">
                                                                                @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$std['id'],$gr_setup_id);@endphp

                                                                               {{-- <p>{{$term_tot_check[3]}}</p>
                                                                                <div></div>
                                                                                <hr>
                                                                                <p>{{$term_tot_check_A}}</p>

                                                                                <hr>
                                                                                <div>{{$term_tot_check[1]}}</div>
                                                                                <hr>--}}
                                                                                <p>
                                                                                    @php $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                                    if ($checkSubGpDetail->overall_count==1){
                                                                                        $gp_sub_tot += $term_tot_check_A*($abiTrim/100);
                                                                                    }
                                                                                    @endphp
                                                                                    {{$term_tot_check[4]}}
                                                                                    {{--{{$term_tot_check[0]}}--{{$term_tot_check[1]}}--{{$term_tot_check[2]}}--{{$term_tot_check[3]}}--{{$term_tot_check[4]}}--{{$term_tot_check_A}}--{{$abiTrim}}--}}
{{--                                                                                    {{round($term_tot_check_A*($abiTrim/100))}}--}}
                                                                                </p>

                                                                            </td>
                                                                        @endforeach
                                                                        <td>
                                                                            @php
                                                                                $studentGPResult = App\models\AssessmentGradings\StudentGpResult::where([
                'gp_id' => $grade_id,
                'section_id' => $section_id,
                'std_id' => $std['id'],
                'acc_sess_id' => $selectedSessId,
            ])
                ->orderBy('position', 'ASC')
                ->first(['position','grade','std_id','total','total_secured','contribution']);
                                                                            @endphp
                                                                            @if($studentGPResult<>null){{$studentGPResult->total_secured}}/{{$studentGPResult->total}}
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @php
                                                                                $gpresult =   \App\Services\MyHelper::stdGpResult($section_id,$sinGP->id,$std['id'])
                                                                            @endphp
                                                                            {{$gpresult[4]}}
                                                                            {{--@if($sub_max_point<>0)
--}}{{--                                                                                {{$gp_sub_tot}}--{{$sub_max_point}}--}}{{--
                                                                                {{round(($gp_sub_tot/$sub_max_point)*100,2)}} %
                                                                            @endif--}}
                                                                        </td>
{{--                                                                        <th>{{round($gp_sub_tot/count($studentSubjects),2)}}</th>--}}
                                                                        </tr>
                                                                    @endforeach
                                                                    </tbody>
                                                                </table>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @if($consolidate==1)
                                                <div class="tab-pane fade" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                    <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>

                                                    <div class="table-responsive">

                                                        <div data-role="page" id="pageone">
                                                            <div data-role="main" class="ui-content">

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
                                                                            <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                                                                            @foreach($gradePeriods as $sinGP)
                                                                                @php $term_tot_check_A  =  0   ;@endphp
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        @php $count_ass++;@endphp
                                                                                    @endforeach
                                                                                    @if($count_ass>=0)
                                                                                        @php
                                                                                            $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$std['id'],$gr_setup_id);
                                                                                            $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                        @endphp
                                                                                        <td>
                                                                                            <span>{{$cat_tot_check[0]}}</span>
                                                                                        </td>
                                                                                    @endif
                                                                                @endforeach
                                                                                <td>
                                                                                    @php
                                                                                        $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$std['id'],$gr_setup_id);
                                                                                        /*if (is_numeric($term_tot_check[2])){
                                                                                            $grand_total    +=  $term_tot_check[2];
                                                                                        }*/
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
                        </div>
                    </div>
                </div>


                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                {{--<input type="checkbox"  id="chkstock1" checked>
                                <label for="chkstock1">Marks Scored/Percentage</label>
                                <input type="checkbox" id="chkstock2" checked>
                                <label for="chkstock2">Assessment Contribution Weightage</label>
                                <input type="checkbox" id="chkstock3" checked>
                                <label for="chkstock3">Assessment Marks Contributes</label>
                                <input type="checkbox"  id="chkstock4" checked>
                                <label for="chkstock4">Total Marks Scores</label>
                                <input type="checkbox" id="chkstock5" checked>
                                <label for="chkstock5">Category Marks Contribution</label>
                                <input type="checkbox" id="chkstock6" checked>
                                <label for="chkstock6">Category Contribution Weightage</label>
                                <input type="checkbox" id="chkstock7" checked>
                                <label for="chkstock7">Category Marks Contributes</label>--}}
                                @foreach($all_grade_setup_categories as $ass_cat)
                                    @foreach($ass_cat->assess as $ass)
                                        <input type="checkbox" id="{{$ass->id}}" class="chkstock8" data-ass_id="{{$ass->id}}"  checked>
                                        <label for="{{$ass->id}}">{{$ass->ass_name}}</label>
                                    @endforeach
                                @endforeach
                                <input type="checkbox" id="chkstock9" checked>
                                <label for="chkstock9">%</label>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection
@section('custom-script')
    <script  src="{{ URL::asset('/new_UI/js/academic_header.js')}}"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.esm.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.js"></script>

    <script src="{{URL::asset('new_UI/pdfmake.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/FileSaver.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/xlsx.core.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/jspdf.umd.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/tableExport.js')}}"></script>

   {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>--}}
    {{--<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>--}}
    <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
    <script>
       /* window.jsPDF = window.jspdf.jsPDF;
        var docPDF = new jsPDF();


        function print(){
            var elementHTML = document.querySelector("#mytable");
            docPDF.html(elementHTML, {
                callback: function(docPDF) {
                    docPDF.addPage({ width: 210, height: 297 });
                    docPDF.save('Marksheet.pdf');
                },
                x: 15,
                y: 15,
                width: 180,
                windowWidth: 1300
            });
        }*/

        $(document).ready(function () {
            $("#chkstock1").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock1").show();
                } else {
                    $(".dvstock1").hide();
                }
            });

            $("#chkstock2").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock2").show();
                } else {
                    $(".dvstock2").hide();
                }
            });

            $("#chkstock3").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock3").show();
                } else {
                    $(".dvstock3").hide();
                }
            });
            $("#chkstock4").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock4").show();
                } else {
                    $(".dvstock4").hide();
                }
            });

            $("#chkstock5").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock5").show();
                } else {
                    $(".dvstock5").hide();
                }
            });

            $("#chkstock6").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock6").show();
                } else {
                    $(".dvstock6").hide();
                }
            });

            $("#chkstock7").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock7").show();
                } else {
                    $(".dvstock7").hide();
                }
            });

            /*$("#chkstock8").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock8").show();
                } else {
                    $(".dvstock8").remove();
                }
            });*/

            $('.chkstock8').change(function () {
                var enable   =   false;
                var ass_id     =  $(this).data('ass_id');
                console.log(ass_id);
                if ($(this).prop("checked")){
                    console.log('checked');
                    enable   =   true;
                }
                else {
                    console.log('unchecked');
                    enable   =   false;
                }

               axios({
                    method  : 'post',
                    url     : "{{route("hide-assessment")}}",
                    data  : {
                        ass_id   :   ass_id,
                        enable  :   enable
                    },
                })

                    .then(function (response) {
                        console.log(response.data.status);
                        if(response.data.status == "success"){
                            location.reload();
                        }
                    })
                    .catch(function (error) {

                    });
            });

            $("#chkstock9").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock9").show();
                } else {
                    $(".dvstock9").hide();
                }
            });

            $(".hide").click(function () {
                $(".show").hide();
            });
        });
        $(document).ready(function() {
           /* $('.clsMyTable').DataTable( {
                dom: 'Bfrtip',
                buttons: [
                    'colvis'
                ]
            } );*/
        } );

        $(function() {
            $('#home_student').removeClass("active show");
            $('#result_card').addClass("active show");

            $("#download_image").click(function(){
                screenshot();
            });

        });
        function screenshot(){
            html2canvas(document.getElementById("nav-tabContent")).then(function(canvas){
                downloadImage(canvas.toDataURL(),"UsersInformation.png");
            });
        }

        function downloadImage(uri, filename){
            var link = document.createElement('a');
            if(typeof link.download !== 'string'){
                window.open(uri);
            }
            else{
                link.href = uri;
                link.download = filename;
                accountForFirefox(clickLink, link);
            }
        }

        function clickLink(link){
            link.click();
        }

        function accountForFirefox(click){
            var link = arguments[1];
            document.body.appendChild(link);
            click(link);
            document.body.removeChild(link);
        }
       /* $(document).ready(function() {
            $('#mytable').DataTable( {
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'print',
                        exportOptions: {
                            columns: ':visible',
                        }
                    },
                    'colvis'
                ],
                columnDefs: [ {
                    targets: -1,
                    visible: false
                } ]
            } );
        } );*/
    </script>
    <script type="text/javaScript">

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

        /**
         * @return {string}
         */
        function DoOnCellHtmlData(cell, row, col, data) {
            let result = "";
            if (data !== "") {
                const html = $.parseHTML(data);

                $.each( html, function() {
                    if ( typeof $(this).html() === 'undefined' )
                        result += $(this).text();
                    else if ( $(this).is("input") )
                        result += $('#'+$(this).attr('id')).val();
                    else if ( $(this).is("select") )
                        result += $('#'+$(this).attr('id')+" option:selected").text();
                    else if ( $(this).hasClass('no_export') !== true )
                        result += $(this).html();
                });
            }
            return result;
        }

        /**
         * @return {string}
         */
        function DoOnCsvCellData(cell, row, col, data) {
            let result = data;
            if (result !== "" && row > 0 && col === 0) {
                result = "\x1F" + data;
            }
            else if (result !== "" && row > 0 && col === 2) {
                //result = "\x1F" + data;
            }
            return result;
        }

        function DoOnXmlCellData(cell, row, col, data) {
            if (data == null || data.length === 0) {
                return data;
            }
            return data
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        /**
         * @return {number}
         */
        function DoOnXlsxCellData(cell, row, col, data) {
            let result = data;
            if (result !== "" && (row < 1 || col !== 0)) {
                if ( result === +result )
                    result = +result;
            }
            return result;
        }

        /**
         * @return {string}
         */
        function DoOnMsoNumberFormat(cell, row, col) {
            let result = "";
            if (row > 0 && col === 0)
                result = "\\@";
            else if (row > 0 && col === 2)
                result = "0"; // #issue 327: Preserve long numbers
            return result;
        }

        /*$(document).ready(function() {
            $('#mytable').DataTable( {
                dom: 'Bfrtip',
                buttons: [
                    'colvis'
                ]
            } );
        } );*/
    </script>
@endsection

