@extends('layouts.UI.master')
@section('title')
    Grade Setup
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
                        <div class="card-body">
                            <div id="basicwizard" class="border pt-0">
                                @include('assessment-gradings.grading_navbar')
                                <div class=" card-body mt-3 b-0 mb-0">

                                    <!-- tab cls_sub_ass starts-->
                                    <div class="tab-pane m-t-10" id="cls_sub_ass">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group clearfix">
                                                    @can('grade-setup-write')
                                                        <div class="tab-pane m-t-10" id="grd_setup">
                                                            {{-- first row starts--}}
                                                            <div class="row">
                                                                <div class="col-md-12  col-xl-6">
                                                                    <div class="card">
                                                                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                                                                        <div class="card-header">
                                                                            <div class="row">
                                                                                <div class="col-md-6 col-sm-6">
                                                                                    <h3 class="card-title">Assessment Categories</h3>
                                                                                </div>
                                                                                <div class="col-md-6 col-sm-6" align="right">
                                                                                    <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#newCategoryModal">Add Category</a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="card-body" style="min-height: 460px">
                                                                            <div class="table-responsive table-wrapper-scroll-y my-custom-scrollbar" style="height: 350px">
                                                                                <table class="table card-table table-vcenter text-nowrap">
                                                                                    <thead style="text-align:center" >
                                                                                    <tr>
                                                                                        <th>Sl</th>
                                                                                        <th>Category Name</th>
                                                                                        <th>Action</th>

                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align:center">
                                                                                    @php $sl=0; @endphp
                                                                                    @foreach($allCategory as $singleCategory)
                                                                                        @php $sl++; @endphp
                                                                                        <tr id="category{{$singleCategory->id}}">
                                                                                            <th scope="row">{{$sl}}</th>
                                                                                            <td>
                                                                                                @can('gradings-write')
                                                                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                        <input type="text" class="field-name-disabled" value="{{$singleCategory->name}}" onblur="changeCategoryName(this,'{{$singleCategory->id}}')">
                                                                                                    @else
                                                                                                        <span>{{$singleCategory->name}}</span>
                                                                                                    @endif
                                                                                                @else
                                                                                                    <span>{{$singleCategory->name}}</span>
                                                                                                @endcan
                                                                                            </td>
                                                                                            <td>
                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    @can('gradings-write')
                                                                                                        @if(!\App\Services\MyHelper::checkAssessCategory($singleCategory->id))
                                                                                                            <i class="fa fa-trash-o" style="color: red;" aria-hidden="true" onclick="deleteCategory({{$singleCategory->id}})"></i>
                                                                                                        @endif
                                                                                                    @endcan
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


                                                                <!-- div2 -->
                                                                <div class="col-md-12  col-xl-6">
                                                                    <div class="card">
                                                                        <div class="card-status bg-red br-tr-7 br-tl-7"></div>
                                                                        <div class="card-header">
                                                                            <h3 class="card-title">Grading Scales</h3>
                                                                        </div>


                                                                        <div class="card-body" style="min-height: 460px" >

                                                                            <div id="basicwizard" class="border pt-0">
                                                                                <ul class="nav nav-tabs nav-justified">
                                                                                    <li class="nav-item"><a href="#grade" data-toggle="tab" class="nav-link font-bold active show">Grade</a></li>
                                                                                    <li class="nav-item"><a href="#percentage" data-toggle="tab" class="nav-link font-bold">Percentage</a></li>
                                                                                    <li class="nav-item"><a href="#actual" data-toggle="tab" class="nav-link font-bold">Actual Points</a></li>
                                                                                    <li class="nav-item"><a href="#manual" data-toggle="tab" class="nav-link font-bold">Manual Entry</a></li>
                                                                                </ul>
                                                                                <div class="tab-content card-body mt-3 b-0 mb-0">
                                                                                    {{-- grade starts--}}
                                                                                    <div class="tab-pane m-t-10 fade active show" id="grade">
                                                                                        <div class="row">
                                                                                            <div class="col-md-12 col-lg-12">
                                                                                                <div class="row">
                                                                                                    <div class="col-sm-12"  style="text-align:right">
                                                                                                        <i class="fa fa-plus" aria-hidden="true" data-toggle="modal" data-target="#newGradeModal" style="color: red"> Add Grade </i>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="card-body">
                                                                                                    <div class="table-responsive table-wrapper-scroll-y my-custom-scrollbar" >
                                                                                                        <table class="table card-table table-vcenter text-nowrap">
                                                                                                            <thead style="text-align:center" >
                                                                                                            <tr>
                                                                                                                <th>Sl</th>
                                                                                                                <th>Name</th>
                                                                                                                <th>Action</th>
                                                                                                            </tr>
                                                                                                            </thead>
                                                                                                            <tbody style="text-align:center">
                                                                                                            @php $sl=0; @endphp
                                                                                                            @foreach($allGrades as $singleGrade)
                                                                                                                @php $sl++; @endphp
                                                                                                                <tr id="grade{{$singleGrade->id}}">
                                                                                                                    <th scope="row">{{$sl}}</th>
                                                                                                                    <td>
                                                                                                                        @can('gradings-write')
                                                                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                <input type="text" value="{{$singleGrade->name}}" class="field-name-disabled" onblur="updateGradeName(this,'{{$singleGrade->id}}')">
                                                                                                                            @else
                                                                                                                                <span>{{$singleGrade->name}}</span>
                                                                                                                            @endif
                                                                                                                        @else
                                                                                                                            <span>{{$singleGrade->name}}</span>
                                                                                                                        @endcan
                                                                                                                    </td>
                                                                                                                    <td>
                                                                                                                        <i class="fa fa-eye" data-toggle="modal" data-target="#gradeViewModal" onclick="viewGrade({{$singleGrade->id}})"></i>
                                                                                                                        @can('gradings-write')
                                                                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                @if(!\App\Services\MyHelper::checkAssessGrade($singleGrade->id))
                                                                                                                                    <i class="fa fa-pencil" style="color: #0b7ec4" data-toggle="modal" data-target="#gradeEditModal" aria-hidden="true" onclick="editGrade({{$singleGrade->id}})"></i>
                                                                                                                                    <i class="fa fa-trash-o" style="color: red" aria-hidden="true" onclick="deleteGrade({{$singleGrade->id}})"></i>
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
                                                                                    </div>
                                                                                    {{-- grade ends   --}}


                                                                                    {{-- percentage start --}}
                                                                                    <div class="tab-pane m-t-10 fade" id="percentage">
                                                                                        <div class="row">
                                                                                            <div class="col-md-12 col-lg-12">
                                                                                                <div class="card-body">
                                                                                                    <p>This type enables entering obtained score/points and will display that actual score/points.  </p>

                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    {{--  percentage ends --}}


                                                                                    {{-- actual points start--}}
                                                                                    <div class="tab-pane m-t-10 fade" id="actual">
                                                                                        <div class="row">
                                                                                            <div class="col-md-12 col-lg-12">
                                                                                                <p>This type enables entering obtained score/points and will display that actual score/points.</p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    {{-- actual points end--}}

                                                                                    {{-- manual entry start--}}
                                                                                    <div class="tab-pane m-t-10 fade" id="manual">
                                                                                        <div class="row">
                                                                                            <div class="col-md-12 col-lg-12">
                                                                                                <p>This type enables entering user-defined score, points or any word in Grade Book.
                                                                                                    <b>Note:</b> Make sure that, manual entry score is not considered in overall/final score calculation.</p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    {{-- manual entry end--}}


                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- first row ends--}}


                                                            {{-- second row starts--}}
                                                            <div class="row">
                                                                <div class="col-md-12  col-xl-6">
                                                                    <div class="card">
                                                                        <div class="card-status bg-green br-tr-7 br-tl-7"></div>
                                                                        <div class="card-header">
                                                                            <h3 class="card-title">Weighted Subjects & Category Settings</h3>
                                                                        </div>
                                                                        <div class="card-body" style="min-height: 300px">

                                                                            <div class="col-md-12">
                                                                                <div class="row">
                                                                                    <div class="col-sm-6">
                                                                                        <p style="font-size: 14px">Set-up weighted categories?
                                                                                            <span class="tooltip1"><i class="fa fa-info-circle tooltip1" style="color: red" aria-hidden="true"></i>
                                                                                    <span class="tooltiptext">
                                                                                    <span style="display: block"><b>If Yes</b>: Overall scores will be calculated based on Assessment category weightage.</span>
                                                                                    <span style="display: block"><b>If No</b>: Overall scores need to be entered manually from grade-book.</span>
                                                                                    </span>
                                                                                </span>
                                                                                        </p>
                                                                                    </div>

                                                                                    <div class="col-sm-6">
                                                                                        <div class="form-group" style="margin-top: 0;">
                                                                                            @can('gradings-write')
                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <div class="form-check-inline">
                                                                                                        <label for="">
                                                                                                            <input type="radio" name="weightedCategory" value="yes" @if($retrieveGradeSettings->set_up_weighted_categories==1) checked @endif>Yes
                                                                                                        </label>
                                                                                                    </div>
                                                                                                    <div class="form-check-inline">
                                                                                                        <label for="">
                                                                                                            <input type="radio" name="weightedCategory" value="no"  @if($retrieveGradeSettings->set_up_weighted_categories==0) checked @endif>No
                                                                                                        </label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <span>@if($retrieveGradeSettings->set_up_weighted_categories==1) Yes @else No @endif</span>
                                                                                                @endif
                                                                                            @else
                                                                                                <span>@if($retrieveGradeSettings->set_up_weighted_categories==1) Yes @else No @endif</span>
                                                                                            @endcan
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="row">
                                                                                    <div class="col-sm-6">
                                                                                        <p style="font-size: 14px">Display overall score?
                                                                                            <span class="tooltip1"><i class="fa fa-info-circle" style="color: red" aria-hidden="true"></i>
                                                                                    <span class="tooltiptext">
                                                                                        <span style="display: block"><b>If Yes</b>: Overall scores will be calculated based on Assessment category weightage.</span>
                                                                                        <span style="display: block"><b>If No</b>: Overall scores need to be entered manually from grade-book.</span>
                                                                                    </span>
                                                                                </span>
                                                                                        </p>
                                                                                    </div>

                                                                                    <div class="col-sm-6">
                                                                                        <div class="form-group" style="margin-top: 0px;">
                                                                                            @can('gradings-write')
                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <div class="form-check-inline">
                                                                                                        <label class="form-check-label" for="">
                                                                                                            <input type="radio" name="overallScore" value="yes" @if($retrieveGradeSettings->display_over_all_score==1) checked @endif>Yes
                                                                                                        </label>
                                                                                                    </div>
                                                                                                    <div class="form-check-inline">
                                                                                                        <label class="form-check-label" for="">
                                                                                                            <input type="radio" name="overallScore" value="no" @if($retrieveGradeSettings->display_over_all_score==0) checked @endif>No
                                                                                                        </label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <span>@if($retrieveGradeSettings->display_over_all_score==0) Yes @else No  @endif</span>
                                                                                                @endcan
                                                                                            @else
                                                                                                <span>@if($retrieveGradeSettings->display_over_all_score==0) Yes @else No  @endif</span>
                                                                                            @endcan
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div id="weightedCategory" @if($retrieveGradeSettings->set_up_weighted_categories==0) hidden @endif>

                                                                                    <div class="row">
                                                                                        <div class="col-sm-6"><p style="font-size: 14px">Consider overall score calculation for categories without grade entry? </p>
                                                                                        </div>

                                                                                        <div class="col-sm-6">
                                                                                            <div class="form-group" style="margin-top: 0px;">
                                                                                                @can('grading-write')
                                                                                                    @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                        <div class="form-check-inline">
                                                                                                            <label class="form-check-label" for="">
                                                                                                                <input type="radio" name="overallScoreWithoutGrade" value="yes" @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) checked @endif>Yes
                                                                                                            </label>
                                                                                                        </div>
                                                                                                        <div class="form-check-inline">
                                                                                                            <label class="form-check-label" for="">
                                                                                                                <input type="radio" name="overallScoreWithoutGrade" value="no" @if($retrieveGradeSettings->score_calculation_without_grade_entry==0) checked @endif>No
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    @else
                                                                                                        <span> @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) Yes @else No @endif</span>
                                                                                                    @endif
                                                                                                @else
                                                                                                    <span> @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) Yes @else No @endif</span>
                                                                                                @endcan
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="row">
                                                                                        <div class="col-sm-6">
                                                                                            <p style="font-size: 14px">Overall score grading scale</p>
                                                                                        </div>

                                                                                        <div class="col-sm-6">
                                                                                            @can('gradings-write')
                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <select class="form-control" data-placeholder="Select" style="width:231px" onchange="overAllScoreGrading(this)">
                                                                                                        <option @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null)) value="" selected @else value="0" @endif>Percentage</option>
                                                                                                        @foreach($allGrades as $singleGrade)
                                                                                                            <option value="{{$singleGrade->id}}" @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id)) selected @endif>Grade - {{$singleGrade->name}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @else
                                                                                                    @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                                                                        <span>Percentage</span>
                                                                                                    @endif
                                                                                                    @foreach($allGrades as $singleGrade)
                                                                                                        @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                                                                            Grade - {{$singleGrade->name}}
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                @endif
                                                                                            @else
                                                                                                @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null))
                                                                                                    <span>Percentage</span>
                                                                                                @endif
                                                                                                @foreach($allGrades as $singleGrade)
                                                                                                    @if(($retrieveGradeSettings->over_all_score_type=='grade')&&($retrieveGradeSettings->type_id==$singleGrade->id))
                                                                                                        Grade - {{$singleGrade->name}}
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            @endcan
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="row">
                                                                                        <div class="col-sm-5">
                                                                                            <a href="{{route("manage-weights",[$gr_setup_id])}}">
                                                                                                <i class="fa fa-cog" aria-hidden="true">
                                                                                                    Manage Weights
                                                                                                </i>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                                <!-- div2 -->
                                                                <div class="col-md-12  col-xl-6">
                                                                    <div class="card">
                                                                        <div class="card-status bg-yellow br-tr-7 br-tl-7"></div>
                                                                        <div class="card-header">
                                                                            <h3 class="card-title">Transcript & Grade Book Display</h3>
                                                                        </div>
                                                                        <div class="card-body" style="min-height: 300px">
                                                                            <div class="row">
                                                                                <div class="col-md-6 col-sm-6">
                                                                                    <p style="font-size: 14px">Display to Student & Parents? </p>
                                                                                </div>
                                                                                <div class="col-md-6 col-sm-6">
                                                                                    <div class="form-group">
                                                                                        @can('gradings-write')
                                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                <div class="form-check-inline">
                                                                                                    <label class="form-check-label" for="">
                                                                                                        <input type="radio" class="form-check-input" id="" name="GradeBookDisplay" value="yes" style="margin-top: 11px;" @if($retrieveGradeSettings->grade_book_display==1) checked @endif>Yes
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="form-check-inline">
                                                                                                    <label class="form-check-label" for="">
                                                                                                        <input type="radio" class="form-check-input" id="" name="GradeBookDisplay" value="no" @if($retrieveGradeSettings->grade_book_display==0) checked @endif>No
                                                                                                    </label>
                                                                                                </div>
                                                                                            @else
                                                                                                @if($retrieveGradeSettings->grade_book_display==1)
                                                                                                    <span>Yes</span>
                                                                                                @else
                                                                                                    <span>No</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endcan
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- second row ends--}}

                                                            {{-- third row starts --}}
                                                            <div class="row">
                                                                <div class="col-md-12  col-xl-6">
                                                                    <div class="card">
                                                                        <div class="card-status bg-cyan br-tr-7 br-tl-7"></div>
                                                                        <div class="card-header">
                                                                            <h3 class="card-title">Grading Periods</h3>
                                                                        </div>
                                                                        <div class="card-body" style="min-height: 400px">
                                                                            <div class="col-md-12">
                                                                                <div class="row">
                                                                                    <div class="col-sm-6"> <p style="font-size: 14px">Set-up grading periods? </p>
                                                                                    </div>

                                                                                    <div class="col-sm-6">
                                                                                        @if($checkAssessment==0)
                                                                                            @can('gradings-write')
                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <div class="form-group" style="margin-top: 0px;">
                                                                                                        <div class="form-check-inline">
                                                                                                            <label class="form-check-label" for="check1">
                                                                                                                <input type="radio" class="form-check-input" id="check1" name="gradePeriod" value="yes" style="margin-top: 11px;" @if($retrieveGradeSettings->grade_period==1) checked @endif>Yes
                                                                                                            </label>
                                                                                                        </div>
                                                                                                        <div class="form-check-inline">
                                                                                                            <label class="form-check-label" for="check2">
                                                                                                                <input type="radio" class="form-check-input" id="check2" name="gradePeriod" value="no" @if($retrieveGradeSettings->grade_period==0) checked @endif>No
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endcan
                                                                                        @else
                                                                                            @if($retrieveGradeSettings->grade_period==1)
                                                                                                <span>Yes</span>
                                                                                            @else
                                                                                                <span>No</span>
                                                                                            @endif
                                                                                            <div><span style="color: red">This setting's can't be updated when any Assessment Exist.</span></div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="row" id="commonGradePeriodDiv" @if(($retrieveGradeSettings->grade_period==1)) @elseif(($retrieveGradeSettings->grade_period==0)&&($checkAssessment==0)) hidden @endif>
                                                                                    <div class="col-sm-12">
                                                                                        <a href="{{route("grading-periods",[$gr_setup_id])}}">
                                                                                            <i class="fa fa-cog" aria-hidden="true">Manage Grading Periods</i>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>


                                                                <!-- div2 -->

                                                            </div>
                                                            {{-- third row ends --}}
                                                        </div>
                                                    @endcan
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
        @can('grade-setup-write')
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
                                    <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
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
                                    <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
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
        @endcan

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
                        'gr_setup_id'           :   '{{$gr_setup_id}}',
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

        $(function() {
            $('#ass_link').removeClass("active show");
            $('#grd_setup_link').addClass("active show");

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
                        'weightedCategoryValue' :   $(this).val(),
                        'gr_setup_id'           :   '{{$gr_setup_id}}',
                        '_token'                :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                            alert(data.message);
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
                        'gr_setup_id'           :   '{{$gr_setup_id}}',
                        _token                      :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                            alert(data.message);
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
                        'gr_setup_id'           :   '{{$gr_setup_id}}',
                        _token               :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                            alert(data.message);
                        }
                    });

            });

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
                        'gr_setup_id'           :   '{{$gr_setup_id}}',
                        _token                   :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                            alert(data.message);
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
                        'gr_setup_id'           :   '{{$gr_setup_id}}',
                        _token            :   "{{csrf_token()}}"},
                    function (data){
                        if(data.status==="success"){
                            console.log("success");
                        }
                        else if(data.status==="error"){
                            console.log("error");
                            alert(data.message);
                        }
                    });

            });

        });
    </script>
@endsection
