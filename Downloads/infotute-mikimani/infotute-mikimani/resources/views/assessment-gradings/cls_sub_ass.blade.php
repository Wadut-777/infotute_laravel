@extends('layouts.UI.master')
@section('title')
    Link Class Subject Assessment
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
                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                        <div class="card-body">
                            <div id="basicwizard" class="border pt-0">
                                @include('assessment-gradings.grading_navbar')
                                <div class=" card-body mt-3 b-0 mb-0">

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
                                                                                <select name="course" id="course" class="form-control select2-show-search" style="width: 100%">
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
                                                                            <select name="special" id="special" class="form-control select2-show-search" style="width: 100%">
                                                                                <option value="" selected disabled>Select Specialization</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select name="clas" id="clas" required class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Class</option>
                                                                            @foreach($allClasses as $singleClass)
                                                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="section" name="section" class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Section</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="subject" name="subject"  class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Subject</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
{{--                                                                @if($gradeSettings->grade_period==1)--}}
                                                                <div class="col-2">
                                                                        <div class="form-group">
                                                                            <select id="gradePeriod" name="gradePeriod" required class="form-control select2-show-search" style="width: 100%">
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
                                                                        <select name="clas" id="clas" required class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Class</option>
                                                                            @foreach($allClasses as $singleClass)
                                                                                <option value="{{$singleClass->id}}" @if($singleClass->id==$retrieveClassID->id) selected @endif>{{$singleClass->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="section" name="section" class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Section</option>
                                                                            @foreach($allClassSections as $singleSection)
                                                                                <option value="{{$singleSection->id}}" @if($singleSection->id==$retrieveSubjectSectionID) selected @endif>{{$singleSection->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select required id="subject" name="subject"  class="form-control select2-show-search" style="width: 100%">
                                                                            <option value="" selected disabled hidden>Select Subject</option>
                                                                            @foreach($allClassSubjects as $singleSubject)
                                                                                <option value="{{$singleSubject->id}}" @if($singleSubject->id==$subID) selected @endif>{{$singleSubject->name}} [{{$singleSubject->subType}}]</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2">
                                                                    <div class="form-group">
                                                                        <select id="gradePeriod" name="gradePeriod" @if(count($allGradePeriod)>0) required @endif class="form-control select2-show-search" style="width: 100%">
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
                                                                @if($show==1)
                                                                    @if($sectionGradePeriodWeightage<>null)
                                                                        <div class="col-md-2 border-left">
                                                                            <div class="form-group">
                                                                                <label for="">Grade Period Weightage</label>
                                                                                <input type="text" class="onlyNumeric gradePeriodWeightage" data-limit="3" value="{{$sectionGradePeriodWeightage}}">
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                        </div>
                                                    </form>
                                                    @if($show==1)
                                                        <form id="myForm" action="{{route('save-cls-subject-assess')}}" method="post">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="">Assessments</label>
                                                                        <select name="assessments[]" id="assessments" required class="form-control select2-show-search" style="width: 100%" multiple>
                                                                            <option value="" disabled hidden>Select Assessments</option>
                                                                            @foreach($assessments as $ass)
                                                                                <option value="{{$ass->ass_id}}">{{$ass->ass_name}} [{{$ass->cat_name}}]</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input type="submit" class="btn btn-primary" value="save/update" style="margin-top: 3%">
                                                                    <input type="hidden" name="clas" value="{{$clsID}}">
                                                                    <input type="hidden" name="subject" value="{{$subID}}">
                                                                    <input type="hidden" name="gradePeriod" value="{{$selectedGradePeriod}}">
                                                                    <input type="hidden" name="section" value="{{$retrieveSubjectSectionID}}">
                                                                </div>
                                                            </div>
                                                        </form>
                                                        <div class="accordion" id="accordionExample">
                                                            @foreach($linked_assessment_categories as $key=>$cat)
                                                                <div class="card">
                                                                    <div class="card-header" id="heading{{$key}}">
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <h5 class="mb-0">
                                                                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse{{$key}}" aria-expanded="true" aria-controls="collapse{{$key}}">
                                                                                        {{$cat->name}}
                                                                                    </button>

                                                                                </h5>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <input type="text" class="onlyNumeric assCatWeight" data-limit="3" data-asscat="{{$cat->id}}" value="{{$cat->weight}}">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                %
                                                                            </div>

                                                                        </div>
                                                                    </div>

                                                                    <div id="collapse{{$key}}" class="collapse show" aria-labelledby="heading{{$key}}" data-parent="#accordionExample">
                                                                        <div class="card-body">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                <tr>
                                                                                    <th scope="col">#</th>
                                                                                    <th scope="col">Assessment</th>
                                                                                    <th scope="col">Weight</th>
                                                                                    <th scope="col">%</th>
                                                                                    <th scope="col">Action(s)</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                @php $sl = 0;@endphp
                                                                                @foreach($linked_assessments as $ass)
                                                                                    @if($ass->cat_id==$cat->id)
                                                                                        <tr id="ass{{$ass->ass_link_id}}">
                                                                                            <th scope="row">{{++$sl}}</th>
                                                                                            <td>{{$ass->ass_name}}</td>
                                                                                            <td><input type="text" class="onlyNumeric assWeight" data-limit="3" data-asslink="{{$ass->ass_link_id}}" value="{{$ass->weight}}"></td>
                                                                                            <td></td>
                                                                                            <td><i class="fa fa-trash deleteCls" data-ass="{{$ass->ass_link_id}}" style="color: red"></i></td>
                                                                                        </tr>
                                                                                    @endif
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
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
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>
        $(function() {
            $('#ass_link').removeClass("active show");
            $('#cls_sub_ass_link').addClass("active show");
            @if($show==1)
                $('.assWeight').blur(function () {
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
                });

                $('.assCatWeight').blur(function () {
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

                            })
                            .catch(function (error) {

                            });
                    }
                });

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
                    if (confirm('Do you want to delete?')){
                        console.log(ass_link_id)
                        axios({
                            method  : 'delete',
                            url     : "{{route('delete-assessment-cls-sub-link')}}",
                            data    :   {
                                'ass_link_id'                :   ass_link_id,
                            },
                        })
                            .then(function (response) {
                                let myResponse =    response.data;
                                if(myResponse.status=="error"){
                                    alert(myResponse.message);
                                }
                                else if(myResponse.status=="success"){
                                    location.reload();
                                }
                            })
                            .catch(function (error) {
                            });
                    }
                });
            @endif
        });
    </script>
@endsection
