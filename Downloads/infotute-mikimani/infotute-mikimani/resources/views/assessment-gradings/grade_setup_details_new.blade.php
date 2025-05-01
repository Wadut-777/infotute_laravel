@extends('layouts_new.master')
@section('title')
    Grade Setups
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
                            <a href="javascript:void(0);" class="h3 author-name">grade-setup</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="" >Assessment & Grading</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("grade-setup")}}">grade-setup</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">grade-setup-details</li>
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
                        <div class="box-body">
                            <div id="basicwizard">

                                <!-- tab cls_sub_ass starts-->
                                <div class="tab-pane m-t-10" id="cls_sub_ass">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group clearfix">
                                                @can('grade-setup-write')
                                                    <div class="tab-pane m-t-10" id="grd_setup">
                                                        {{-- first row starts--}}
                                                        <div class="row">
                                                            <div class="col-12 col-xl-6">
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header without-border pt-0 b-0">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-sm-6">
                                                                                <h3 class="box-title">Assessment Categories</h3>
                                                                            </div>
                                                                            <div class="col-md-6 col-sm-6" align="right">
                                                                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newCategoryModal" style="margin-top: 4%;">Add Category</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="box-body pt-0">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                                <thead class="bg-secondary" style="text-align:center" >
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
                                                            <div class="col-12 col-xl-6">
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header without-border pt-0 b-0">
                                                                        <h3 class="box-title">Grading Scales</h3>
                                                                    </div>


                                                                    <div class="box-body pt-0" >

                                                                        <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                                                            <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                                                                <li class=" nav-item"> <a href="#grade" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Grade</a> </li>
                                                                                <li class="nav-item"> <a href="#percentage" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Percentage</a> </li>
                                                                                <li class="nav-item"> <a href="#actual" class="nav-link" data-bs-toggle="tab" aria-expanded="true">Actual Points</a> </li>
                                                                                <li class="nav-item"> <a href="#manual" class="nav-link" data-bs-toggle="tab" aria-expanded="true">Manual Entry</a> </li>
                                                                            </ul>
                                                                        </div>

                                                                        <div class="tab-content">
                                                                            {{-- grade starts--}}
                                                                            <div class="tab-pane mt-10 fade active show" id="grade">
                                                                                <div class="row">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12"  style="text-align:right">
                                                                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newGradeModal">
                                                                                                <i class="fs-6" data-feather="plus"></i>
                                                                                                <div class="d-inline pt-1">Add Grade</div>
                                                                                            </button>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="box-body pt-0">
                                                                                        <div class="table-responsive" >
                                                                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                                                <thead class="bg-secondary" style="text-align:center" >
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
                                                                                                                    <input type="text" name="update_grade_name" class="field-name-disabled" data-id="{{ $singleGrade->id }}" onblur="updateGradeName(this,'{{$singleGrade->id}}')"  value="{{$singleGrade->name}}">
                                                                                                                @else
                                                                                                                    <span>{{$singleGrade->name}}</span>
                                                                                                                @endif
                                                                                                            @else
                                                                                                                <span>{{$singleGrade->name}}</span>
                                                                                                            @endcan
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" data-bs-toggle="modal" data-bs-target="#gradeViewModal" onclick="viewGrade({{$singleGrade->id}})"style="color: #1bafec"></i></a>
                                                                                                            @can('gradings-write')
                                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                    @if(!\App\Services\MyHelper::checkAssessGrade($singleGrade->id))
                                                                                                                        <i class="fa fa-pencil" style="color: #0b7ec4" data-bs-toggle="modal" data-bs-target="#gradeEditModal" aria-hidden="true" onclick="editGrade({{$singleGrade->id}})"></i>
                                                                                                                    @php
                                                                                                                    $Check = \App\Services\MyHelper::checkGradeScaleDelete($singleGrade->id);
                                                                                                                        @endphp
                                                                                                                    @if($Check == false)
                                                                                                                        <i class="fa fa-trash-o" style="color: red" aria-hidden="true" onclick="deleteGrade({{$singleGrade->id}})"></i>
                                                                                                                        @endif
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
                                                                            {{-- grade ends   --}}


                                                                            {{-- percentage start --}}
                                                                            <div class="tab-pane m-t-10 fade" id="percentage">
                                                                                <div class="row">
                                                                                    <div class="col-md-12 col-lg-12">
                                                                                        <div class="box-body">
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
                                                        {{-- first row ends--}}


                                                        {{-- second row starts--}}
                                                        <div class="row">
                                                            <div class="col-12 col-xl-6">
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header">
                                                                        <h3 class="box-title">Weighted Subjects & Category Settings</h3>
                                                                    </div>
                                                                    <div class="box-body">

                                                                        <div class="col-md-12">
                                                                            <div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <p style="font-size: 14px">Set-up weighted categories?
                                                                                        <span class="tooltip1"><i class="fa fa-info-circle tooltip1" style="color: red" aria-hidden="true"></i>
                                                                                    <span class="box-bordered bg-primary-light tooltiptext" style="border-color: blue">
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
                                                                                                <div class="form-check form-check-inline">
                                                                                                    <input class="form-check-input" type="radio" name="weightedCategory" id="inlineRadio1" value="yes"  @if($retrieveGradeSettings->set_up_weighted_categories==1) checked @endif>
                                                                                                    <label class="form-check-label" for="inlineRadio1">Yes</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline">
                                                                                                    <input class="form-check-input" type="radio" name="weightedCategory" id="inlineRadio2" value="no"  @if($retrieveGradeSettings->set_up_weighted_categories==0) checked @endif>
                                                                                                    <label class="form-check-label" for="inlineRadio2">No</label>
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

                                                                            {{--<div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <p style="font-size: 14px">Display overall score?
                                                                                        <span class="tooltip1"><i class="fa fa-info-circle" style="color: red" aria-hidden="true"></i>
                                                                                    <span class="box-bordered bg-primary-light tooltiptext tooltiptext" style="border-color: blue">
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
                                                                                                <div class="form-check form-check-inline">
                                                                                                    <input class="form-check-input" type="radio" name="overallScore" id="inlineRadio3" value="yes" @if($retrieveGradeSettings->display_over_all_score==1) checked @endif>
                                                                                                    <label class="form-check-label" for="inlineRadio3">Yes</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline">
                                                                                                    <input class="form-check-input" type="radio" name="overallScore" id="inlineRadio4" value="no"  @if($retrieveGradeSettings->display_over_all_score==0) checked @endif>
                                                                                                    <label class="form-check-label" for="inlineRadio4">No</label>
                                                                                                </div>
                                                                                            @else
                                                                                                <span>@if($retrieveGradeSettings->display_over_all_score==0) Yes @else No  @endif</span>
                                                                                            @endcan
                                                                                        @else
                                                                                            <span>@if($retrieveGradeSettings->display_over_all_score==0) Yes @else No  @endif</span>
                                                                                        @endcan
                                                                                    </div>
                                                                                </div>
                                                                            </div>--}}

                                                                            <div id="weightedCategory" @if($retrieveGradeSettings->set_up_weighted_categories==0) hidden @endif>

                                                                                <div class="row">
                                                                                    <div class="col-sm-6"><p style="font-size: 14px">Consider overall score calculation for categories without grade entry? </p>
                                                                                    </div>

                                                                                    <div class="col-sm-6">
                                                                                        <div class="form-group" style="margin-top: 0px;">
                                                                                            @can('grading-write')
                                                                                                @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <div class="form-check form-check-inline">
                                                                                                        <input class="form-check-input" type="radio" name="overallScoreWithoutGrade" id="inlineRadio5" value="yes" @if($retrieveGradeSettings->score_calculation_without_grade_entry==1) checked @endif>
                                                                                                        <label class="form-check-label" for="inlineRadio5">Yes</label>
                                                                                                    </div>
                                                                                                    <div class="form-check form-check-inline">
                                                                                                        <input class="form-check-input" type="radio" name="overallScoreWithoutGrade" id="inlineRadio6" value="no"  @if($retrieveGradeSettings->score_calculation_without_grade_entry==0) checked @endif>
                                                                                                        <label class="form-check-label" for="inlineRadio6">No</label>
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
                                                                                                <select class="form-control select2" {{--data-placeholder="Select"--}} onchange="overAllScoreGrading(this)">
                                                                                                    <option @if(($retrieveGradeSettings->over_all_score_type=='percentage')&&($retrieveGradeSettings->type_id==null)) value="" selected @else value="0" @endif>Percentage</option>
                                                                                                    <option @if(($retrieveGradeSettings->over_all_score_type=='actual')&&($retrieveGradeSettings->type_id==null)) value="" selected @else value="-1" @endif>Actual Point</option>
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
                                                            <div class="col-12 col-xl-6">
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header">
                                                                        <h3 class="box-title">Transcript & Grade Book Display</h3>
                                                                    </div>
                                                                    <div class="box-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-sm-6">
                                                                                <p style="font-size: 14px">Display to Student & Parents? </p>
                                                                            </div>
                                                                            <div class="col-md-6 col-sm-6">
                                                                                <div class="form-group">
                                                                                    @can('gradings-write')
                                                                                        @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="GradeBookDisplay" id="inlineRadio7" value="yes" @if($retrieveGradeSettings->grade_book_display==1) checked @endif>
                                                                                                <label class="form-check-label" for="inlineRadio7">Yes</label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" type="radio" name="GradeBookDisplay" id="inlineRadio8" value="no" @if($retrieveGradeSettings->grade_book_display==0) checked @endif>
                                                                                                <label class="form-check-label" for="inlineRadio8">No</label>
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
                                                            <div class="col-12 col-xl-6">
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header">
                                                                        <h3 class="box-title">Grading Periods</h3>
                                                                    </div>
                                                                    <div class="box-body" style="min-height: 400px">
                                                                        <div class="col-md-12">
                                                                            <div class="row">
                                                                                <div class="col-sm-6"> <p style="font-size: 14px">Set-up grading periods? </p>
                                                                                </div>

                                                                                <div class="col-sm-6">
                                                                                    @if($checkAssessment==0)
                                                                                        @can('gradings-write')
                                                                                            @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                <div class="form-group" style="margin-top: 0px;">
                                                                                                    <div class="form-check form-check-inline">
                                                                                                        <input class="form-check-input" type="radio" name="gradePeriod" id="inlineRadio9" value="yes"  @if($retrieveGradeSettings->grade_period==1) checked @endif>
                                                                                                        <label class="form-check-label" for="inlineRadio9">Yes</label>
                                                                                                    </div>
                                                                                                    <div class="form-check form-check-inline">
                                                                                                        <input class="form-check-input" type="radio" name="gradePeriod" id="inlineRadio10" value="no"  @if($retrieveGradeSettings->grade_period==0) checked @endif>
                                                                                                        <label class="form-check-label" for="inlineRadio10">No</label>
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
                                                            <div class="col-12 col-xl-6">
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header">
                                                                        <h3 class="box-title">Co Scholastic & Skills</h3>
                                                                    </div>
                                                                    <div class="box-body" style="min-height: 400px">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-sm-12"  style="text-align:right">
                                                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newSkillModal">
                                                                                        <i class="fs-6" data-feather="plus"></i>
                                                                                        <div class="d-inline pt-1">Add Category</div>
                                                                                    </button>

                                                                                </div>
                                                                            </div>

                                                                            <div class="box-body pt-0">
                                                                                <div class="table-responsive" >
                                                                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                                        <thead class="bg-secondary" style="text-align:center" >
                                                                                        <tr>
                                                                                            <th>Sl</th>
                                                                                            <th>Name</th>
                                                                                            <th>Type</th>
                                                                                            <th>Action</th>
                                                                                        </tr>
                                                                                        </thead>
                                                                                        <tbody style="text-align:center">
                                                                                        @php $sl=0; @endphp
                                                                                        @foreach($skills as $singleSkill)
                                                                                            @php $sl++; @endphp
                                                                                            <tr id="skill{{$singleSkill->id}}">
                                                                                                <th scope="row">{{$sl}}</th>
                                                                                                <td>
                                                                                                    @can('gradings-write')
                                                                                                        @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <input type="text" value="{{$singleSkill->name}}" class="field-name-disabled" {{--onblur="updateGradeName(this,'{{$singleSkill->id}}')"--}}>
                                                                                                        @else
                                                                                                            <span>{{$singleSkill->name}}</span>
                                                                                                        @endif
                                                                                                    @else
                                                                                                        <span>{{$singleSkill->name}}</span>
                                                                                                    @endcan
                                                                                                </td>
                                                                                                <td>
                                                                                                    <span>{{$singleSkill->type}}</span>
                                                                                                </td>
                                                                                                <td>

                                                                                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" data-bs-toggle="modal" data-bs-target="#CategoryViewModal" onclick="viewCategory({{$singleSkill->id}})"style="color: #1bafec"></i></a>
                                                                                                    {{--@can('gradings-write')
                                                                                                        @if(!in_array('gradings-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            @if(!\App\Services\MyHelper::checkAssessGrade($singleSkill->id))
                                                                                                                <i class="fa fa-pencil" style="color: #0b7ec4" data-bs-toggle="modal" data-bs-target="#CategoryEditModal" aria-hidden="true" onclick="editCategory({{$singleSkill->id}}, {{Hashids::decode($gr_setup_id)[0]}})"></i>
                                                                                                                <i class="fa fa-trash-o" style="color: red" aria-hidden="true" onclick="deleteGrade({{$singleSkill->id}})"></i>
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endcan--}}
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                        </tbody>
                                                                                    </table>
                                                                                    Assign To Class: <a href="{{route('assign-skills-class-gp',[$gr_setup_id])}}" class="tooltip-toggle" data-tooltip="Class"><i class="glyphicon glyphicon-user" style="color: #1bafec"></i></a>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <div class="box">
                                                                    <div class="box bt-3 border-info"></div>
                                                                    <div class="box-header">
                                                                        <h3 class="box-title">Co Scholistic Types</h3>
                                                                    </div>
                                                                    <div class="box-body" style="min-height: 400px">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-sm-12"  style="text-align:right">
                                                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newTypeModal">
                                                                                        <i class="fs-6" data-feather="plus"></i>
                                                                                        <div class="d-inline pt-1">New Type</div>
                                                                                    </button>

                                                                                </div>
                                                                            </div>

                                                                            <div class="box-body pt-0">
                                                                                <div class="table-responsive" >
                                                                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                                        <thead class="bg-secondary" style="text-align:center" >
                                                                                        <tr>
                                                                                            <th>Sl</th>
                                                                                            <th>Name</th>
                                                                                            <th>Action</th>
                                                                                        </tr>
                                                                                        </thead>
                                                                                        <tbody style="text-align:center">
                                                                                        @php $sl=0; @endphp
                                                                                        @foreach($skill_types as $type)
                                                                                            <tr>
                                                                                                <td>{{++$sl}}</td>
                                                                                                <td>{{$type->name}}</td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                        </tbody>
                                                                                    </table>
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
        @can('grade-setup-write')
            <!-- New Category Modal -->
                <div class="modal fade" id="newCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('save-category')}}" method="post">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Assessment Category</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label  class="text-success form-label" for="category_name">Name</label>
                                        <input type="text" placeholder="Category Name" id="category_name" name="category_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
                                        <input type="submit" value="Save" class="btn btn-primary">
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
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
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Add New Grade</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div id="table-grade-div">
                                        <div class="row">
                                            <div class="col-sm-6 col-sm-6">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Grade Scale Name</label>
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
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
                                        <input type="submit" value="Save" class="btn btn-primary">
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newSkillModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="{{route("save-grade-setup-skills")}}" method="post">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Add New Category</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div id="table-skill-div">
                                        <div class="row">
                                            <div class="col-sm-4 col-sm-4">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Category Name</label>
                                                    <input class="form-control text-box" type="text" placeholder="Grading Scale Name" name="skill_name" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 col-sm-4">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Type</label>
                                                    <select class="form-control" name="skill_type" id="" required>
                                                        <option value="" selected disabled>Select</option>
                                                        @foreach($skill_types as $type)
                                                            <option value="{{$type->id}}">{{$type->name}}</option>
                                                        @endforeach
                                                        {{--<option value="coscholastic">Co-Scholaristic</option>
                                                        <option value="discipline">Discipline</option>
                                                        <option value="skills">Skills</option>--}}
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 col-sm-4">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Max Point</label>
                                                    <input class="form-control text-box onlyNumeric" type="text" placeholder="Max point" name="max" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 col-sm-4">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Min Element</label>
                                                    <input class="form-control text-box onlyNumeric" type="text" placeholder="Min Element" name="min_element" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 col-sm-4">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Max Element</label>
                                                    <input class="form-control text-box onlyNumeric" type="text" placeholder="Max Element" name="max_element" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table style="width:100%;text-align: center" id="table-skills" class="table">
                                                <tr>
                                                    <th>Element</th><th>Max Point</th><th>Grade Scale</th><th>Remark</th><th>Actions</th>
                                                </tr>
                                                <tr>
                                                    <td><input type="text" name="element[]" value="" class="form-control" required></td>
                                                    <td><input type="text" name="maxes[]" value="" class="form-control onlyNumeric" required size="5"></td>
                                                    <td>

                                                        <select class="form-control" name="grade[]" id="" required>
                                                            <option value="" selected disabled>Select</option>
                                                            @foreach($allGrades as $singleGrade)
                                                                <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                            @endforeach
                                                        </select>

                                                    </td>
                                                    <td>

                                                        <select class="form-control" name="remark[]" id="">
                                                            <option value="">Select</option>
                                                            @foreach($remark as $rmk)
                                                                <option value="{{$rmk->id}}">{{$rmk->name}}</option>
                                                            @endforeach
                                                        </select>

                                                    </td>
                                                    <td></td>
                                                </tr>

                                            </table>
                                            <div align="right">
                                                <label id="addNewSkills" style="margin-top: 1%" class="btn btn-primary"> + Add</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
                                        <input type="submit" value="Save" class="btn btn-primary">
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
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
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title  col-12 text-center" id="exampleModalLabel" style="color: black">Edit Grade</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="table-grade-edit-div">
                                <div class="form-group">
                                    <label  class="text-success form-label" for="grade_name">Grade Name</label>
                                    <input type="text" class="form-control" placeholder="Grading Scale Name" id="grade_name" name="grade_name">
                                </div>
                                <table style="width:100%;text-align: center" id="table-grade-edit" class="table">
                                </table>
                                <div align="right">
                                    <label id="addNewGradeValue2" class="btn btn-primary"> + Add</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="text" hidden name="grade_id" value="" id="grade_id">
                                <input type="submit" value="Update" class="btn btn-primary">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                        </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newTypeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route("save-grade-setup-scholistic-type")}}" method="post">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Add New Type</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div id="table-skill-div">
                                        <div class="row">
                                            <div class="col-sm-12 col-sm-12">
                                                <div class="form-group">
                                                    <label  class="text-success form-label" for="">Type Name</label>
                                                    <input class="form-control text-box" type="text" placeholder="Type Name" name="type_name" required>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
                                        <input type="submit" value="Save" class="btn btn-primary">
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        </div>
    @endcan

    <!-- Grade View Modal -->
        <div class="modal fade" id="gradeViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Grade</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label" for="grade_name_view">Grade Name</label>
                            <span id="grade_name_view" class="form-control"></span>
                        </div>
                        <table style="width:100%;text-align: center" id="table-grade-view" class="table">
                        </table>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="CategoryViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Category</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label" for="skill_name_view">Category Name</label>
                            <span id="skill_name_view" class="form-control"></span>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="min_element">Min Element</label>
                                    <span id="min_element" class="form-control"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="max_element">Max Element</label>
                                    <span id="max_element" class="form-control"></span>
                                </div>
                            </div>
                        </div>
                        <table style="width:100%;text-align: center" id="table-skill-view" class="table">
                        </table>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="CategoryEditModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form action="{{route("update-grade-setup-skills")}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Update New Category</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="table-skill-div">
                                <div class="row">
                                    <div class="col-sm-4 col-sm-4">
                                        <div class="form-group">
                                            <label  class="text-success form-label" for="">Category Name</label>
                                            <input class="form-control text-box" type="text" id="skill_name_edit"  name="skill_name" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-sm-4">
                                        <div class="form-group">
                                            <label  class="text-success form-label" for="">Type</label>
                                            <select class="form-control" name="skill_type" id="skill_type_edit" required>
                                                <option value="" selected disabled>Select</option>
                                                <option value="coscholastic">Co-Scholaristic</option>
                                                <option value="discipline">Discipline</option>
                                                <option value="skills">Skills</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-sm-4">
                                        <div class="form-group">
                                            <label  class="text-success form-label" for="">Max Point</label>
                                            <input class="form-control text-box onlyNumeric" type="text" name="max" id="max_edit" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table style="width:100%;text-align: center" id="table-skill-edit" class="table">
                                        <tr>
                                            <th>Element</th><th>Max Point</th><th>Grade Scale</th><th>Actions</th>
                                        </tr>
                                        <tr>

                                            <td></td>
                                        </tr>

                                    </table>
                                    <select name="grade[]" id="Grade_edit" class="form-control" required>
                                        <option value="" selected disabled hidden>Select</option>

                                    </select>

                                    <div align="right">
                                        <label id="addNewSkills" style="margin-top: 1%" class="btn btn-primary"> + Add</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="gr_setup_id" value="{{$gr_setup_id}}">
                                <input type="hidden" name="CategoryId" id="CategoryId" value="">
                                <input type="submit" value="Save" class="btn btn-primary">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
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
        function deleteRow1(slll) {
            console.log(slll);
            if (confirm("Do you want to remove ?")){
                $('#grade_value_edit'+slll).remove();
            }
        }

        function deleteSkill(sl) {
            console.log(sl);
            if (confirm("Do you want to remove ?")){
                $('#skill'+sl).remove();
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

        function viewCategory(CId) {
            console.log(CId);
            $.ajax({
                url         : '{{route('get-category')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    CategoryId     : CId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        $("#skill_name_view").html(response.skillName);
                        $("#max_element").html(response.max_element);
                        $("#min_element").html(response.min_element);
                        $('#table-skill-view').html('');
                        $('#table-skill-view').append(
                            '<th>Element</th> <th>Grade Scale</th>'
                        );
                        $.each(response.allSkillElement, function( index, value ) {
                            console.log(value.element);
                            $('#table-skill-view').append(
                                '<tr>'+
                                '<td><span>'+value.element+'</span></td>'+
                                 '<td><span>'+value.name+'</span></td>'+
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

        function editCategory(CId, GId) {
            console.log(GId);
            $.ajax({
                url         : '{{route('edit-category')}}',
                method      : 'get',
                dataType    : "json",
                data        : {
                    CategoryId     : CId,
                    GradeId       : GId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        $("#CategoryId").val(response.skill_id);
                        $("#skill_name_edit").val(response.skillName);
                        $("#max_edit").val(response.skillMax);
                       /* $("#skill_type_edit").empty();*/

                        /*if (response.skillType === "Co-Scholaristic"){
                            $('#skill_type_edit').append(
                            '<option value="coscholastic">' + response.skillType + '</option>'
                            )
                        }
                        else if (response.skillType === "Discipline"){
                            $('#skill_type_edit').append(
                            '<option value="discipline">' + response.skillType + '</option>'
                            )
                        }
                        else if (response.skillType === "Skills"){
                            $('#skill_type_edit').append(
                            '<option value="skills">' + response.skillType + '</option>'
                            )
                        }*/



                        $('#table-skill-edit').html('');
                        $('#table-skill-edit').append(
                        '<th>Element</th><th>Max Point</th><th>Grade Scale</th><th>Actions</th>'
                        );
                        $.each(response.allSkillElement, function( index, value ) {
                            console.log(value.element);
                            $('#table-skill-edit').append(
                                '<tr>'+
                                '<td>' +
                                '<input type="text" name="element[]" value="'+value.element+'" class="form-control" required>' +
                                '</td>' +
                                '<td>' +
                                '<input type="text" name="maxes[]" value="'+value.max+'" class="form-control onlyNumeric" required size="5">' +
                                '</td>' +
                                '<td>'+
                                '</tr>'
                                );
                            $('#Grade_edit').empty();
                            $.each(response.gradeName,function (index,gradeObj) {
                                console.log(gradeObj.id === value.id)
                                /*if (gradeObj.id === value.id) {*/
                                    $('#Grade_edit').append('<option value="' + gradeObj.id + '">' + gradeObj.name + '</option>')
                               /* }*/
                            });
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

            var sll=3;
            $('#addNewGradeValue').click(function () {
                console.log(sll);
                $('#table-grade').append(
                    '<tr id="grade_value'+sll+'">'+
                    '<td><input type="text" name="min_val'+sll+'" size="3" class="grade-text-box"></td>'+
                    '<td>to</td>'+
                    '<td><input type="text" name="max_val'+sll+'" size="3" class="grade-text-box"> </td>'+
                    '<td>=</td>'+
                    '<td><input type="text" name="grade_letter'+sll+'" size="3" class="grade-text-box"> </td>'+
                    '<td><input type="text" name="grade_point'+sll+'" size="3" class="grade-text-box"> </td>'+
                    '<td><input type="color" name="color'+sll+'" class=""></td>'+
                    '<td><i class="fa fa-times" aria-hidden="true" style="color: red" id="remove'+sll+'" onclick="deleteRow('+sll+')"</td>'+
                    '</tr>'
                );
                sll++
            });

            var slll=3;
            $('#addNewGradeValue2').click(function () {
                $('#table-grade-edit').append(
                    '<tr id="grade_value_edit'+slll+'">'+
                    '<td><input type="text" name="min_val" size="5" ></td>'+
                    '<td>to</td>'+
                    '<td><input type="text" name="max_val" size="5" > </td>'+
                    '<td>=</td>'+
                    '<td><input type="text" name="grade_letter" size="5" > </td>'+
                    '<td><input type="text" name="grade_point" size="5" > </td>'+
                    '<td><input type="color" name="hex_color_value" class=""></td>'+
                    '<td><i class="fa fa-times" aria-hidden="true" style="color: red" id="remove'+slll+'" onclick="deleteRow1('+slll+')"</td>'+
                    '</tr>'
                );
                slll++
            });

            var sl=2;
            $('#addNewSkills').click(function () {
                console.log(sl);
                $('#table-skills').append(
                    '<tr id="skill'+sl+'">'+
                    '<td><input type="text" name="element[]" value="" class="form-control" required></td>'+
                    '<td><input type="text" name="maxes[]" value="" class="form-control onlyNumeric" required size="5"></td>'+
                    '<td>'+
                    '<select class="form-control" name="grade[]" id="" required>'+
                    '<option value="" selected disabled>Select</option>'+
                    '@foreach($allGrades as $singleGrade)'+
                    '<option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>'+
                    '@endforeach'+
                    '</select>'+
                    '</td>'+
                    '<td>'+
                    '<select class="form-control" name="remark[]" id="">'+
                    '<option value="">Select</option>'+
                    '@foreach($remark as $rmk)'+
                    '<option value="{{$rmk->id}}">{{$rmk->name}}</option>'+
                    '@endforeach'+
                    '</select>'+
                    '</td>'+
                    '<td><i class="fa fa-times" aria-hidden="true" style="color: red" id="removeSkill'+sl+'" onclick="deleteSkill('+sl+')"</td>'+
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

        function updateGradeName(Id) {
            var gradeName = $(Id).val();
            var gradeId         =   $(Id).data('id')
            $.ajax({
                url         : '{{route('update-grade-name')}}',
                method      : 'post',
                dataType    : "json",
                data        : {
                    gradeName     : gradeName,
                    gradeId        :   gradeId,
                    "_token"    : "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to view edit")
                },
                success: function (response) {
                    if(response.status  === "success"){
                        console.log("Success after grade view");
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
    </script>
@endsection
