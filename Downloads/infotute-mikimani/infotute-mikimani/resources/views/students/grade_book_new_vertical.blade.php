{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student GradeBook
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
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
            max-height: 500px;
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
                                                        @foreach($gradePeriods as $sinGP)
                                                            <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>
                                                        @endforeach
                                                        @if($consolidate==1)
                                                            <li class="nav-item"><a class="nav-link active" href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="active" >Consolidated</a></li>
                                                            <li class="nav-item" align="right">
                                                                <a class="nav-link" href="" id="download_image" data-bs-toggle="pill">Convert to image</a></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-content" id="nav-tabContent">

                                                @foreach($gradePeriods as $sinGP)
                                                    @php $term_total    =   0;@endphp
                                                    <div class="tab-pane fade" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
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
                                                                            <th>Subject <i class="fa fa-arrow-right"></i></th>
                                                                            @foreach($studentSubjects as $sub)
                                                                                <th colspan="{{count($sub->cat)+$sub->assess_count}}" style="text-align: center; background-color: #e0e0f8">{{$sub->subName}} [{{$sub->subject_type}}]</th>
                                                                                <th rowspan="3">
                                                                                    <div style="width: 168px">
                                                                                        <div class="col-12">
                                                                                        <span style="display:inline-block;">
                                                                                            Sub Total
                                                                                        </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            @endforeach
                                                                            <th rowspan="3">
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
                                                                            <th>Category <i class="fa fa-arrow-right"></i></th>
                                                                            @foreach($studentSubjects as $sub)
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                                                    @endphp
                                                                                    @if($mycount>=0)
                                                                                        <th colspan="{{$mycount+1}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                                                                                    @endif
                                                                                @endforeach
                                                                            @endforeach

                                                                        </tr>
                                                                        <tr>
                                                                            <th>
                                                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                                            </th>
                                                                            @foreach($studentSubjects as $sub)
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        <th style="background-color: #f8e2a1">
                                                                                            <div class="row" style="width: 157px">
                                                                                                <div class="col-12">
                                                                                                <span style="display:inline-block;">
                                                                                                    {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                                </span>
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
                                                                            @endforeach

                                                                        </tr>
                                                                        </thead>
                                                                        <tbody class="text-center">
                                                                        <th></th>
                                                                        @foreach($studentSubjects as $sub)
                                                                                @php $cat_tot_check    =   0;
                                                                                    $term_tot_check_A   =   0;
                                                                                @endphp
                                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                        <td style="font-weight: bold">
                                                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp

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

                                                                                        </td>
                                                                                        @php $count_ass++;@endphp
                                                                                    @endforeach
                                                                                    @if($count_ass>=0)
                                                                                        @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                        @endphp
                                                                                        <th style="background-color: #dfecf0; font-weight: bold">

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
                                                                                        </th>
                                                                                    @endif
                                                                                @endforeach
                                                                                <th style="background-color: #edecec">
                                                                                    @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp

                                                                                    <p>{{$term_tot_check[3]}}</p>
                                                                                    <div></div>
                                                                                    <hr>
                                                                                    <p>{{$term_tot_check_A}}</p>

                                                                                    <hr>
                                                                                    <div>{{$term_tot_check[1]}}</div>
                                                                                    <hr>
                                                                                    <p>
                                                                                        @php $abiTrim  =   (float)trim($term_tot_check[1], '%')@endphp
                                                                                        {{$term_tot_check_A*($abiTrim/100)}}
                                                                                    </p>

                                                                                </th>
                                                                        @endforeach
                                                                        <th></th>
                                                                        </tbody>
                                                                    </table>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                @endforeach


                                                @if($consolidate==1)
                                                        <div class="tab-pane fade show active" id="nav-conso" role="tabpanel" aria-labelledby="nav-conso-tab">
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
                                                                                                    $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                                    $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                                                @endphp
                                                                                                <td>
                                                                                                <span>{{$cat_tot_check[0]}}</span>
                                                                                                </td>
                                                                                            @endif
                                                                                        @endforeach
                                                                                        <td>
                                                                                            @php
                                                                                                $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);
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


    <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
    <script>
        $(document).ready(function(){
            $(".switch input").on("change", function(e) {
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

