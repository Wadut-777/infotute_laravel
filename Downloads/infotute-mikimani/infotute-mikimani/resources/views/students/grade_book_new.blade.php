{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student Grade Book
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
{{--    <link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css">--}}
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
        }

        /* (B) STICKY HEADERS */
        #mytable th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Result card</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>
                <div class="col-xl-9 mt-2">
                    @include('students.student-details1_topbar')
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
                                                      {{--  @foreach($gradePeriods as $sinGP)
                                                            --}}{{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}{{--
                                                            <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>
                                                        @endforeach--}}

                                                        @if($consolidate==1)
                                                            <li class="nav-item"><a class="nav-link active" href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="active" >Consolidated</a></li>
                                                            <li class="nav-item" align="right">
                                                                <a class="nav-link" href="" id="download_image" data-bs-toggle="pill">Convert to image</a></li>
                                                        @endif
                                                            @if($show == 0)
                                                                @foreach($gradePeriods as $sinGP)
                                                                <form action="{{route('student-grade-book')}}" method="post" style="margin-left: 1%">
                                                                    @csrf
                                                                    <div class="form-group">
                                                                        <input type="hidden" name="student_id" value="{{$student_id}}">
                                                                        <input type="hidden" name="gp_id" value="{{$sinGP->id}}">
                                                                        <input type="hidden" name="sess_id" value="{{$sess_id}}">
                                                                        <button class="btn btn-primary" style="margin-top: 7%; ">{{$sinGP->name}}</button>
                                                                    </div>
                                                                </form>
                                                            @endforeach
                                                            @else
                                                                @foreach($AllgradePeriods as $sinGP)
                                                                    <form action="{{route('student-grade-book')}}" method="post">
                                                                        @csrf
                                                                        <div class="form-group">
                                                                            <input type="hidden" name="student_id" value="{{$student_id}}">
                                                                            <input type="hidden" name="gp_id" value="{{$sinGP->id}}">
                                                                            <input type="hidden" name="sess_id" value="{{$sess_id}}">
                                                                            <button class="btn btn-primary" style="margin-top: 7%; margin-left: 5%">{{$sinGP->name}}</button>
                                                                        </div>
                                                                    </form>
                                                                @endforeach
                                                            @endif
                                                    </ul>
                                                </div>
                                            </div>

                                            {{--<div class="tab-content" id="nav-tabContent">--}}
                                            @if($show == 1)
                                                @foreach($gradePeriods as $sinGP)
                                                    @php $term_total    =   0;@endphp
                                                    {{--<div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">--}}
                                                    <span class="badge badge-pill badge-success">{{$sinGP->name}}</span>
                                                        <div class="" style="padding: 1%">
                                                            <div class="row">
                                                                <div class="col-6">
                                                            @if($consolidate==1)
                                                                <div class="badge badge-pill badge-success">{{$sinGP->name}}--- @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                                                            @endif
                                                                </div>
                                                                <div class="col-3">
                                                                <div align="right">
                                                                <button type="button" class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                                </div>
                                                                <div class="col-3">
                                                                <div class="box-controls pull-right">
                                                                    <label class="switch switch-border switch-success p-0">
                                                                        <input type="checkbox" id="custom-switch" value="1" checked>
                                                                        <span class="switch-indicator"></span>
                                                                        <span class="switch-description"></span>
                                                                    </label>
                                                                    <span class="margin-adjustment me-1 mt-1">Show/Hide Annotation</span>
                                                                </div>
                                                                </div>
                                                            </div>


                                                            <div class="">
                                                                <div id="demoDW" class="table-responsive">
                                                                    <table class="table table-bordered" id="mytable">
                                                                        <thead class="text-center">
                                                                        <tr>
                                                                            <th>Category <i class="fa fa-arrow-right"></i></th>
                                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                                @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                                                @endphp
                                                                                @if($mycount>=0)
                                                                                    <th colspan="{{$mycount+1}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                                                                                @endif
                                                                            @endforeach
                                                                            <th rowspan="2">
                                                                                <div style="width: 168px">
                                                                                    <div class="col-12">
                                                                                        <span style="display:inline-block;">
                                                                                            Term Total
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </th>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>
                                                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                            </th>
                                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                    <th style="background-color: #f8e2a1">
                                                                                        <div class="row" style="width: 157px">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                                    {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                                </span>
                                                                                         {{--       <button class="pull-right btn btn-default btn-condensed hide-column" data-toggle="tooltip" data-placement="bottom" title="Hide Column">
                                                                                                    <i class="fa fa-eye-slash"></i>
                                                                                                </button>--}}
                                                                                                <p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                    @php $count_ass++;@endphp
                                                                                @endforeach
                                                                                @if($count_ass>=0)
                                                                                    <th>
                                                                                        <div class="row" style="width: 168px">
                                                                                            <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                            Cat Total
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </th>
                                                                                @endif
                                                                            @endforeach

                                                                        </tr>
                                                                        </thead>
                                                                        <tbody class="text-center">
                                                                        @foreach($studentSubjects as $sub)
                                                                            <tr>
                                                                                <th scope="row">{{$sub->name}} [{{$sub->subType}}]</th>
                                                                                @php $cat_tot_check    =   0;
                                                                                    $term_tot_check_A   =   0;
                                                                                @endphp
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        <td style="font-weight: bold">
                                                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->id,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp

{{--<div class="row">
    <div class="col-5 be-3 border-success text-center">
        <div class="badge badge-primary-light btn-xs" --}}{{--style="color: black"--}}{{-->{{$grade_check[0]}}</div>
    </div>
    <div class="col-3 be-3 border-success text-center">
        <div class="badge badge-danger-light btn-xs">{{$grade_check[1]}}</div>
    </div>
    <div class="col-3 text-center">
        <div class="badge badge-light btn-xs">{{$grade_check[2]}}</div></div>
</div>--}}
                                                                                            <div class="dvstock1">
                                                                                                <p>{{$grade_check[0]}}</p>
                                                                                                <p class="hideme text-fade" style="font-size: 12px;">Marks Scored/Percentage</p>
                                                                                            <hr>
                                                                                            </div>
                                                                                            <div class="dvstock2">
                                                                                                <p>{{$grade_check[1]}}</p>
                                                                                                <p class="hideme text-fade" style="font-size: 12px;">Assessment Contribution Weightage</p>
                                                                                            <hr>
                                                                                            </div>
                                                                                            <div class="dvstock3">
                                                                                                <p>{{$grade_check[2]}}</p>
                                                                                                <p class="hideme text-fade" style="font-size: 12px;">Assessment Marks Contributes</p>
                                                                                            </div>



{{--<span>/{{$ass->max_point}}</span>--}}
{{--<span style="font-size: x-small">{{$ass->ass_name}} </span>--}}
                                                                                        </td>
                                                                                        @php $count_ass++;@endphp
                                                                                    @endforeach
                                                                                    @if($count_ass>=0)
                                                                                        @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->id,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                        @endphp
                                                                                        <td style="background-color: #dfecf0; font-weight: bold">
                                                                                            {{--<div class="row">
                                                                                                <div class="col-5 be-3 border-success text-center">
                                                                                                    <div class="badge badge-primary-light btn-xs">{{$cat_tot_check[0]}}</div>
                                                                                                </div>
                                                                                                <div class="col-3 be-3 border-success text-center">
                                                                                                    <div class="badge badge-danger-light btn-xs">{{$cat_tot_check[1]}}</div>
                                                                                                </div>
                                                                                                <div class="col-3 text-center">
                                                                                                    <div class="badge badge-light btn-xs">{{$cat_tot_check[2]}}</div>
                                                                                                </div>
                                                                                            </div>--}}
                                                                                            <div class="dvstock4">
                                                                                            <p>{{$cat_tot_check[3]}}</p>
                                                                                            <p class="hideme text-fade" style="font-size: 12px;">Total Marks Scores</p>
                                                                                            <hr>
                                                                                            </div>
                                                                                            <div class="dvstock5">
                                                                                            <p>{{$cat_tot_check[0]}}</p>
                                                                                            <p class="hideme text-fade" style="font-size: 12px;">Category Marks Contribution</p>
                                                                                            <hr>
                                                                                            </div>
                                                                                            <div class="dvstock6">
                                                                                            <p>{{$cat_tot_check[1]}}</p>
                                                                                            <p class="hideme text-fade" style="font-size: 12px;">Category Contribution Weightage</p>
                                                                                            <hr>
                                                                                            </div>
                                                                                            <div class="dvstock7">
                                                                                            <p>{{$cat_tot_check[2]}}</p>
                                                                                            <p class="hideme text-fade" style="font-size: 12px;">Category Marks Contributes</p>
                                                                                            </div>
                                                                                        </td>
                                                                                    @endif
                                                                                @endforeach
                                                                                <td style="background-color: #edecec">
                                                                                    @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                                                   {{-- <div class="row">
                                                                                        <div class="col-5 be-3 @if($consolidate==1) border-success text-center @endif">
                                                                                            <div class="btn btn-primary-light btn-xs">{{$term_tot_check[0]}}</div>
                                                                                        </div>
                                                                                        @if($consolidate==1)
                                                                                            <div class="col-3 be-3 border-success text-center">
                                                                                                <div class="btn btn-danger-light btn-xs">{{$term_tot_check[1]}}</div>
                                                                                            </div>
                                                                                            <div class="col-3 text-center">
                                                                                                <div class="btn btn-light btn-xs">{{$term_tot_check[2]}}</div>
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>--}}
                                                                                    <p>{{$term_tot_check[4]}} {{--/ {{$term_tot_check[5]}}--}}</p>
                                                                                    {{--<div></div>
                                                                                    <hr>
                                                                                    <p>{{$term_tot_check_A}}</p>
--}}{{--                                                                                    <p>{{$term_tot_check[0]}}</p>--}}{{--
                                                                                    <hr>
                                                                                    <div>{{$term_tot_check[1]}}</div>
                                                                                    <hr>
                                                                                    <p>
                                                                                        @php $abiTrim  =   (float)trim($term_tot_check[1], '%')@endphp
--}}{{--                                                                                        {{$term_tot_check_A*($abiTrim/100)}}--}}{{--
                                                                                        {{dd($term_tot_check)}}
                                                                                    </p>--}}
{{--                                                                                    <p>{{$term_tot_check[2]}}</p>--}}
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    {{--</div>--}}

                                                @endforeach

                                                @if($consolidate==1)
                                                        <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                                            <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>

                                                            <div class="table-responsive">
                                                                {{--    <table class="table table-bordered" style="width: 100%">--}}
                                                                <div data-role="page" id="pageone">
                                                                    <div data-role="main" class="ui-content">
{{--                                                                        <table data-role="table" data-mode="columntoggle" class="ui-responsive" id="myTable">--}}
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
{{--                                                                                            <th data-priority="{{$i}}">{{$ass->ass_name}} [{{$ass->max_point}}]</th>--}}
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
                                                                                    <td>{{$sub->name}} [{{$sub->subType}}]</td>
                                                                                    @foreach($gradePeriods as $sinGP)
                                                                                        @php $term_tot_check_A  =  0   ;@endphp
                                                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                            @foreach($ass_cat->assess as $ass)
                                                                                                {{--<td>
                                                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id);@endphp

                                                                                                    <span style="">{{$grade_check[0]}}
                                                                                                                                                                                            /{{$ass->max_point}}
                                                                                    </span>
                                                                                                                                                                                        --}}{{--<span class="badge badge-pill badge-secondary-light" style="font-size: x-small">{{$ass->ass_name}} </span>--}}{{--
                                                                                                </td>--}}
                                                                                                @php $count_ass++;@endphp
                                                                                            @endforeach
                                                                                            @if($count_ass>=0)
                                                                                                @php
                                                                                                    $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->id,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                                    $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                                @endphp
                                                                                                <td>
                                                                                                <span>{{$cat_tot_check[0]}}</span>
                                                                                                </td>
                                                                                            @endif
                                                                                        @endforeach
                                                                                        <td>
                                                                                            @php
                                                                                                $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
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
{{--                                                                                                {{$term_tot_check_A}}--}}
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
                                            @endif
                                          {{--  </div>--}}

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--<div class="box text-dark">
                            <div class="card-body">
                                <div class=" tab-menu-heading">
                                    <div class="tabs-menu1 ">
                                        <!-- Tabs -->
                                        <ul class="nav panel-tabs">
                                            @foreach($gradePeriods as $sinGP)
                                                --}}{{--<a class="nav-item nav-link" id="nav-{{$sinGP->id}}-tab" data-toggle="tab" href="#nav-{{$sinGP->id}}" role="tab" aria-controls="nav-{{$sinGP->id}}" aria-selected="true">{{$sinGP->name}}</a>--}}{{--
                                                <li><a href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="tab">{{$sinGP->name}}</a></li>
                                            @endforeach
                                            <li><a href="#nav-conso" id="nav-conso-tab" data-bs-toggle="tab" class="active" >Consolidated</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="tab-content" id="nav-tabContent">

                                    @foreach($gradePeriods as $sinGP)
                                        @php $term_total    =   0;@endphp
                                        <div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                            <div class="" style="padding: 1%">
                                                <div class="">{{$sinGP->name}}---{{round(($sinGP->weight/$gradePeriodTotal)*100)}}%</div>
                                                <div class="">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                            <tr>
                                                                <th>Category <i class="fa fa-arrow-right"></i></th>
                                                                @foreach($all_ass_categories as $ass_cat)
                                                                    @php $mycount    =   0; @endphp
                                                                    @foreach($ass_cat->grade_period as $gp=>$count)
                                                                        @if(($gp==$sinGP->id)&&($count>0))
                                                                            @php $mycount  =   $count; @endphp
                                                                        @endif
                                                                    @endforeach
                                                                    @if($mycount>0)
                                                                        <th colspan="{{$mycount+1}}" style="text-align: center">{{$ass_cat->name}}</th>
                                                                    @endif
                                                                @endforeach
                                                                <th rowspan="2">Term Total</th>
                                                            </tr>
                                                            <tr>
                                                                <th>
                                                                    <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                                    <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                </th>
                                                                @foreach($all_ass_categories as $ass_cat)
                                                                    @php $count_ass    =   0;@endphp
                                                                    @foreach($all_assessments as $ass)
                                                                        @if(($sinGP->id==$ass->grade_period_id)&&($ass->assessment_category_id==$ass_cat->id))
                                                                            <th>{{$ass->name}} [{{$ass->max_point}}]</th>
                                                                            @php $count_ass++;@endphp
                                                                        @endif
                                                                    @endforeach
                                                                    @if($count_ass>0)
                                                                        <th>Cat Total</th>
                                                                    @endif
                                                                @endforeach

                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($studentSubjects as $sub)
                                                                <tr>
                                                                    <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                                                                    @php $count_my_ass     =   0;  @endphp
                                                                    @php $unavailable     =   0;  @endphp
                                                                    @php $term_total   =   0;@endphp
                                                                    @php $ass_point_total    =   0; @endphp
                                                                    @foreach($all_ass_categories as $ass_cat)
                                                                        @php $ass_point_tot    =   0;  @endphp

                                                                        @foreach($all_assessments as $ass)
                                                                            @if(($ass_cat->id==$ass->assessment_category_id)&&($sinGP->id==$ass->grade_period_id))
                                                                                @php $check=false; @endphp
                                                                                @php $value=null; @endphp
                                                                                @php $ass_weight=0; @endphp
                                                                                @php $ass_tot=0; @endphp
                                                                                @foreach($sub->assessments as $subAss)
                                                                                    @if(($ass->id==$subAss->ass_id)&&($subAss->grade_period_id==$sinGP->id))
                                                                                        @php $check=true; @endphp
                                                                                        @php $value=$subAss->std_score; @endphp
                                                                                        @php $ass_weight=$subAss->weight; @endphp
                                                                                        @php $ass_tot=$subAss->ass_cat_weight_tot; @endphp
                                                                                        @php $count_my_ass=1;@endphp
                                                                                    @else
                                                                                        @php $unavailable--;  @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if($check)

                                                                                    <td>
                                                                                        @if($value<>null)
                                                                                            <span>{{$value}}</span>
                                                                                            @php $ass_point    =   number_format(($ass_weight*$value)/$ass_tot,2) @endphp
                                                                                            <span> [{{$ass_point}}]</span>
                                                                                            @php $ass_point_tot    +=  $ass_point; @endphp
                                                                                        @else
                                                                                            <span>Not Submitted</span>
                                                                                        @endif
                                                                                    </td>
                                                                                @else
                                                                                    <td><span>N/A</span></td>
                                                                                @endif
                                                                                @php $cat_tot  =   0; @endphp
                                                                                @php $cat_weight  =   0; @endphp
                                                                                @foreach($sub->assessments_categories as $sub_cat)
                                                                                    @if($ass_cat->id==$sub_cat->id)
                                                                                        @php $cat_weight  =   $sub_cat->weight; @endphp
                                                                                    @endif
                                                                                    @php $cat_tot  +=   $sub_cat->weight; @endphp
                                                                                @endforeach
                                                                                @if($cat_weight>0)
                                                                                    @php $cat_total    =   number_format($cat_weight*$ass_point_tot/$cat_tot,2) @endphp
                                                                                    --}}{{--                                                                                            {{$ass_point_tot}} [{{$cat_total}}]--}}{{--
                                                                                    @php $term_total    +=   $cat_total;@endphp
                                                                                    @php $ass_point_total    +=   $ass_point_tot; @endphp
                                                                                @endif
                                                                            @endif
                                                                        @endforeach

                                                                    @endforeach
                                                                    @if($count_my_ass==1)
                                                                        <td>
                                                                            {{$ass_point_total}} [{{$cat_total}}]

                                                                        </td>
                                                                        --}}{{--                                                                            @elseif(($count_my_ass==0&&$unavailable<0))--}}{{--
                                                                        --}}{{--                                                                                <td>({{$unavailable}})dd{{$count_my_ass}}</td>--}}{{--
                                                                    @elseif(($count_my_ass==0))
                                                                        --}}{{--                                                                                <td>({{$unavailable}})dd({{$count_my_ass}})</td>--}}{{--


                                                                    @endif
                                                                    <td>
                                                                        <span>(tt){{$term_total}}</span>
                                                                        @php $gp_total    =   number_format($sinGP->weight*$term_total/$gradePeriodTotal,2) @endphp
                                                                        <span> [{{$gp_total}}]</span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @endforeach

                                    <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
                                        <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>Category <i class="fa fa-arrow-right"></i></th>
                                                    @foreach($gradePeriods as $sinGP)
                                                        @foreach($all_ass_categories as $ass_cat)
                                                            @php $mycount    =   0; @endphp
                                                            @foreach($ass_cat->grade_period as $gp=>$count)
                                                                @if(($gp==$sinGP->id)&&($count>0))
                                                                    @php $mycount  =   $count; @endphp
                                                                @endif
                                                            @endforeach
                                                            @if($mycount>0)
                                                                <th colspan="{{$mycount+1}}" style="text-align: center">{{$ass_cat->name}}</th>
                                                            @endif
                                                        @endforeach
                                                        <th rowspan="2">Term Total</th>
                                                    @endforeach
                                                    <th rowspan="2">grand total</th>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                        <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                    </th>
                                                    @foreach($gradePeriods as $sinGP)
                                                        @php $term_total    =   0;@endphp
                                                        @foreach($all_ass_categories as $ass_cat)
                                                            @php $count_ass    =   0;@endphp
                                                            @foreach($all_assessments as $ass)
                                                                @if(($sinGP->id==$ass->grade_period_id)&&($ass->assessment_category_id==$ass_cat->id))
                                                                    <th>{{$ass->name}} [{{$ass->max_point}}]</th>
                                                                    @php $count_ass++;@endphp
                                                                @endif
                                                            @endforeach
                                                            @if($count_ass>0)
                                                                <th>Cat Total</th>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($studentSubjects as $sub)
                                                    <tr>
                                                        <td>{{$sub->subName}} [{{$sub->subject_type}}]</td>
                                                        @php $grand_total  =   0; @endphp
                                                        @foreach($gradePeriods as $sinGP)
                                                            @php $term_total=0; @endphp
                                                            @php $count_my_ass     =   0;  @endphp
                                                            @foreach($all_ass_categories as $ass_cat)
                                                                @php $ass_point_tot    =   0;  @endphp

                                                                @foreach($all_assessments as $ass)
                                                                    @if(($ass_cat->id==$ass->assessment_category_id)&&($sinGP->id==$ass->grade_period_id))
                                                                        @php $check=false; @endphp
                                                                        @php $value=null; @endphp
                                                                        @php $ass_weight=0; @endphp
                                                                        @php $ass_tot=0; @endphp
                                                                        @foreach($sub->assessments as $subAss)
                                                                            @if($ass->id==$subAss->ass_id)
                                                                                @php $check=true; @endphp
                                                                                @php $value=$subAss->std_score; @endphp
                                                                                @php $ass_weight=$subAss->weight; @endphp
                                                                                @php $ass_tot=$subAss->ass_cat_weight_tot; @endphp
                                                                                @php $count_my_ass++;@endphp
                                                                            @endif
                                                                        @endforeach

                                                                        @if($check)
                                                                            <td>
                                                                                @if($value<>null)
                                                                                    <span>{{$value}}</span>
                                                                                    @php $ass_point    =   number_format(($ass_weight*$value)/$ass_tot,2) @endphp
                                                                                    <span> [{{$ass_point}}]</span>
                                                                                    @php $ass_point_tot    +=  $ass_point; @endphp
                                                                                @else
                                                                                    <span>Not Submitted</span>
                                                                                @endif
                                                                            </td>
                                                                        @else
                                                                            <td><span>N/A</span></td>
                                                                        @endif
                                                                    @endif
                                                                @endforeach


                                                            @endforeach
                                                            @if($count_my_ass>0)
                                                                <td>
                                                                    @php $cat_tot  =   0; @endphp
                                                                    @php $cat_weight  =   0; @endphp
                                                                    @foreach($sub->assessments_categories as $sub_cat)
                                                                        @if($ass_cat->id==$sub_cat->id)
                                                                            @php $cat_weight  =   $sub_cat->weight; @endphp
                                                                        @endif
                                                                        @php $cat_tot  +=   $sub_cat->weight; @endphp
                                                                    @endforeach
                                                                    @if($cat_weight>0)
                                                                        @php $cat_total    =   number_format($cat_weight*$ass_point_tot/$cat_tot,2) @endphp
                                                                        {{$ass_point_tot}} [{{$cat_total}}]
                                                                        @php $term_total    +=   $cat_total;@endphp
                                                                    @endif
                                                                </td>
                                                            @elseif($count_my_ass==0)
                                                                <td>({{$count_my_ass}})dd</td>
                                                            @endif

                                                            <td>
                                                                <span>{{$term_total}}</span>
                                                                @php $gp_total    =   number_format($sinGP->weight*$term_total/$gradePeriodTotal,2) @endphp
                                                                <span> [{{$gp_total}}]</span>
                                                                @php $grand_total  +=  $gp_total; @endphp
                                                            </td>
                                                        @endforeach
                                                        <td>{{$grand_total}}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>


                                    </div>
                                </div>
                            </div>


                        </div>--}}
                    </div>
                </div>
            </div>

            <!-- End Footer-->
            <!-- Button trigger modal -->


            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <input type="checkbox"  id="chkstock1" checked>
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
                            <label for="chkstock7">Category Marks Contributes</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('custom-script')
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.esm.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.js"></script>

    {{--<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>--}}
    <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
    <script>
        $(document).ready(function(){
            $(".switch input").on("change", function(e) {
                console.log(e.currentTarget.checked)
                const isOn = e.currentTarget.checked;

                if (isOn) {
                    $(".hideme").show();
                } else {
                    $(".hideme").hide();
                }
            });
        });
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
        });
        $(document).ready(function() {
            $('#mytable').DataTable( {
                dom: 'Bfrtip',
                buttons: [
                    'colvis'
                ]
            } );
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
    </script>

@endsection

