<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MARKSHEET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="{{URL::asset('new_UI/marksheet.css')}}" rel="stylesheet">
    <style>

      table {

        width: 100%;
        font-size: 12px;
        text-align: center;
        color: black;

    }
        table, tbody, tr, td {
        border: 1px solid black;
        text-align: center;
        color: black;
        padding: 0 !important;
    }
    table, thead, tr, td {
        border: 1px solid black;
        text-align: center;
        color: black;
        padding: 0 !important;
    }
    table, thead, tr, th {
        border: 1px solid black;
        color: black;
        padding: 4.5px !important;
    }

    .switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}
        canvas {
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
        }

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.form-control:disabled, .form-control[readonly] {
    background-color: #fff;
    border: none;
    opacity: 1;
}
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js "></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
</head>
<body>
<div align="center">
    <button id="btn{{$studentDetails['id']}}" class="btn" style="background-color: green; color: white">Generate</button>
</div>
<div class="content-area">
    <div class="container-fluid">
        <div style="margin-left: 90%; margin-top: 2%">
            <label class="switch">
                <input type="checkbox" class="enableEdit">
                <span class="slider round"></span>
            </label>
            <span class="margin-adjustment me-1">Edit Data</span>
        </div>
        <div class="row" id="page{{$studentDetails['id']}}" align="top" style="">
            <div align="center">
                <div {{--class="col-lg-10"--}}>
                    <div align="center" style="padding-right: 1%; padding-left: 1%">
                        <br>
                        <div class="page{{$studentDetails['id']}}" style="height: 206mm; width: 297mm; border: 2px solid rgba(21,76,32,1);">
                            <div align="center" style="break-after:page; /*height: 141vh*/">
                                <div>
                                    <div class="row">
                                        <div class="col-2">
                                            {{--<img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 50px;">--}}

                                        </div>
                                        <div class="col-8">
                                            <img src="{{asset('new_UI/images/redrose_logo.jpeg')}}" style="width: 50px;">
                                            <span style='text-align: center; font-family: "Times New Roman", serif;'>
                                                <span style="font-size:32px; color: purple;"><strong>{{$objSettings->inst_name}}</strong></span>
                                                <br>

                                                    <span style="color: purple; font-weight: bold">
                                                        <b>MARKSHEET</b> {{--FOR {{$GP_Name}} EXAMINATION--}}</span>

                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="padding-top: 1%; padding-bottom: 1%; font-weight: bold">
                                    <div class="col-5">
                                        <h6>Name: {{$studentDetails['std_full_name']}}</h6>
                                    </div>
                                    <div class="col-2">
                                        <h6>Class: {{$studentDetails['class_section']}}</h6>
                                    </div>
                                    <div class="col-2">
                                        <h6>Roll No: {{$studentDetails['roll_number']}}</h6>
                                    </div>
                                    <div class="col-3">
                                        <h6>SESSION: 2024-25</h6>
                                    </div>
                                </div>
                                @php $term_total    =   0;@endphp
                                <div class="tab-pane">
                                    <div class="" style="padding-left: 1%; padding-right: 1%;">
                                        <div class="">
                                            <div id="demoDW" class="table-responsive" >
                                                <table class="table" {{--id="mytable"--}} {{--style="min-height: 75vh;"--}}>
                                                    <thead class="text-center" style="font-size: 10px">
                                                    <tr>
                                                        <th rowspan="3" style="background-color: #faa67f; font-weight: bold; font-size: 15px; width: 15%">
                                                            <span>Subjects <i class="fa fa-arrow-down"></i></span>
                                                        </th>
                                                        <th style="background-color: #faa67f; font-weight: bold; font-size: 15px"> FA I </th>
                                                        <th colspan="3" style="background-color: #faa67f; font-weight: bold; font-size: 15px"> SA I </th>
                                                        <th style="background-color: #faa67f; font-weight: bold; font-size: 15px"> FA II</th>
                                                        <th colspan="3" style="background-color: #faa67f; font-weight: bold; font-size: 15px"> SA II </th>
                                                        <th colspan="6" style="background-color: #faa67f; font-weight: bold; font-size: 15px">
                                                            <span>Evaluation of the Year <i class="fa fa-arrow-down"></i></span>
                                                        </th>
                                                        <th rowspan="3" style="background-color: #a7a7ea; font-weight: bold; font-size: 13px">
                                                    <span style="display:inline-block;">
                                                        Term Total
                                                    </span>

                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th style="background-color: #e0e0f8; font-weight: bold; font-size: 9px">
                                                            <span>Full Marks-50 </span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Full Marks</span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Pass Marks</span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Marks Obtained</span>
                                                        </th>
                                                        <th style="background-color: #e0e0f8; font-weight: bold; font-size: 9px">
                                                            <span>Full Marks-50 </span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Full Marks</span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Pass Marks</span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Marks Obtained</span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Marks</span>
                                                        </th>
                                                        <th rowspan="2" style="background-color: #faa67f; font-weight: bold; font-size: 11px">
                                                            <span>Pass Marks </span>
                                                        </th>
                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                            @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                            @endphp
                                                            @if($mycount>=0)
                                                                <th colspan="{{$mycount}}" style="text-align: center; background-color: #e0e0f8; font-weight: bold;">{{$ass_cat->cat_name}}</th>
                                                            @endif
                                                        @endforeach
                                                    </tr>
                                                    <tr>
                                                        <th style="background-color: #ffd9ab">Marks Obtained</th>
                                                        <th style="background-color: #ffd9ab">Marks Obtained</th>
                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                            @if($ass_cat->cat_name == "Formative")
                                                                <th colspan="2" style="background-color: #ffd9ab">

                                                                        <div class="row" {{--style="width: 157px"--}}>
                                                                            <div class="text-wrap">
                                                                                 <span>
                                                                                    20% of FA-I + 20% of FA-II
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                </th>
                                                            @else
                                                                @foreach($ass_cat->assess as $ass)
                                                                    <th style="background-color: #ffd9ab">
                                                                        <div class="row" {{--style="width: 157px"--}}>
                                                                            <div class="text-wrap">
                                                                                @if(count($ass->max_point_arr)==1)
                                                                                    <span>
                                                                                    {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                                </span>
                                                                                @else
                                                                                    <span>
                                                                                {{$ass->ass_name}}
                                                                                [
                                                                                @foreach($ass->max_point_arr as $maxKey=>$max)
                                                                                            {{$max}}
                                                                                            @if($maxKey+1!==count($ass->max_point_arr))
                                                                                                /
                                                                                            @endif
                                                                                        @endforeach
                                                                                ]
                                                                            </span>
                                                                                @endif

                                                                            </div>
                                                                        </div>
                                                                    </th>

                                                                    @php $count_ass++;@endphp
                                                                @endforeach
                                                            @endif

                                                        @endforeach
                                                    </tr>
                                                    </thead>
                                                    <tbody class="text-center" style="font-size: 10px">
                                                    @php
                                                        $term_tot =   0;
                                                        $gp_tot =   0;
                                                        $count_cal_sub =   0;
                                                        $tot_sub_FA =   0;
                                                        $tot_sub_SA1 =   0;
                                                        $tot_sub_SA2 =   0;
                                                    @endphp
                                                    @foreach($studentSubjects as $key=>$sub)
                                                        @if($sub->overall_count==1)
                                                            <tr>
@php  $subName = strtoupper($sub->subName);  @endphp
                                                                @if($sub->subject_type == "Core")
                                                                    <th scope="row" style="background-color: navy; color:white"> {{$subName}}</th>
                                                                @elseif($sub->subject_type == "MIL")
                                                                    <th scope="row" style="background-color: #04bef6; color:white">  {{$subName}}</th>
                                                                @elseif($sub->subject_type == "Elective")
                                                                    <th scope="row" style="background-color: #fcb911; color:white"> {{$subName}}</th>
                                                                @endif
                                                                @php
                                                                    $FA1_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Formative Assessment-I"])->first(['id']);
$ass_category_FA1  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id])->first();
$FA1_Ass_id = \App\models\AssessmentGradings\Assessment::where(['name' => 'Formative Assessment-I'])->first();
                                                                        $grade_check2  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$FA1_Ass_id->id,$FA1_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category_FA1->id);
                                                                    @endphp
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    @if($grade_check2[6]==1)
                                                                        ABS
                                                                    @else
                                                                        @if($grade_check2[5] >= 20)
                                                                            {{$grade_check2[5]}}
                                                                        @else
                                                                            <span style="color:red;"> {{$grade_check2[5]}}</span>
                                                                        @endif

                                                                    @endif
                                                                </th>
                                                                <th style="font-weight: bold; font-size: 13px">100</th>
                                                                <th style="font-weight: bold; font-size: 13px">40</th>
                                                                @php
                                                                    $SA1_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Summative Assessment-I"])->first(['id']);
$ass_category_SA1  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id])->first();
$SA1_Ass_id = \App\models\AssessmentGradings\Assessment::where(['name' => 'Summative Assesment-I'])->first();
                                                                        $grade_check3  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$SA1_Ass_id->id,$SA1_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category_SA1->id);
                                                                @endphp
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    @if($grade_check3[6]==1)
                                                                        ABS
                                                                    @else
                                                                        @if($grade_check3[5] >= 40)
                                                                            {{$grade_check3[5]}}
                                                                        @else
                                                                            <span style="color:red;"> {{$grade_check3[5]}}</span>
                                                                        @endif
                                                                    @endif
                                                                </th>
                                                                @php
                                                                    $FA2_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Formative Assessment-II"])->first(['id']);
$ass_category_FA2  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id])->first();
$FA2_Ass_id = \App\models\AssessmentGradings\Assessment::where(['name' => 'Formative Assessment-II'])->first();
                                                                        $grade_check4  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$FA2_Ass_id->id,$FA2_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category_FA2->id);
                                                                @endphp
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    @if($grade_check4[6]==1)
                                                                        ABS
                                                                    @else
                                                                        @if($grade_check4[5] >= 20)
                                                                            {{$grade_check4[5]}}
                                                                        @else
                                                                            <span style="color:red;"> {{$grade_check4[5]}}</span>
                                                                        @endif
                                                                    @endif
                                                                </th>
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    <span>100</span>
                                                                </th>
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    <span>40</span>
                                                                </th>
                                                                @php
                                                                    $SA2_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Summative Assessment-II"])->first(['id']);
$ass_category_SA2  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id])->first();
$SA2_Ass_id = \App\models\AssessmentGradings\Assessment::where(['name' => 'Summative Assessment-II'])->first();
                                                                        $grade_check5  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$SA2_Ass_id->id,$SA2_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category_SA2->id);
                                                                @endphp
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    @if($grade_check5[6]==1)
                                                                        ABS
                                                                    @else
                                                                        @if($grade_check5[5] >= 40)
                                                                            {{$grade_check5[5]}}
                                                                        @else
                                                                            <span style="color:red;"> {{$grade_check5[5]}}</span>
                                                                        @endif
                                                                    @endif
                                                                </th>
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    <span>100</span>
                                                                </th>
                                                                <th style="font-weight: bold; font-size: 13px">
                                                                    <span>40</span>
                                                                </th>

                                                                @php

                                                                    $cat_tot_check    =   0;
                                                                    $term_tot_check_A   =   0;
                                                                    $studentSubjects[$key]->tot =   0;
                                                                    $count_cal_sub++;
                                                                    $Formative   =   0;
                                                                @endphp
                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                    @if($ass_cat->cat_name == "Formative")
                                                                        <th colspan="2" style="font-weight: bold; background-color:  #a1a1c8; font-size: 13px">
                                                                        @foreach($ass_cat->assess as $ass)
                                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);
$Formative += (float)$grade_check[2] ;

@endphp
                                                                                @php $tot_sub_FA += (float)$grade_check[2] @endphp
                                                                        @endforeach
                                                                            @if($Formative)
                                                                                {{$Formative}}
                                                                            @else
                                                                                N/A
                                                                            @endif
                                                                        </th>
                                                                    @else
                                                                    @php $count_ass    =   count($ass_cat->assess);@endphp
                                                                    @foreach($ass_cat->assess as $ass)
                                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                        @if($ass->ass_name == "30% of SA-I")
                                                                            @php $tot_sub_SA1 += (float)$grade_check[2] @endphp
                                                                            @elseif($ass->ass_name == "50% of SA-II")
                                                                                @php $tot_sub_SA2 += (float)$grade_check[2] @endphp
                                                                            @endif
                                                                        <th style="font-weight: bold; background-color:  #a1a1c8; font-size: 13px">
                                                                            @if($grade_check[6]==1)
                                                                                    ABS
                                                                                @else
                                                                                    {{$grade_check[2]}}
                                                                                @endif

                                                                        </th>
                                                                        @php $count_ass++;@endphp
                                                                    @endforeach
                                                                    @if($count_ass>=0)
                                                                        @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                        @endphp

                                                                    @endif
                                                                    @endif
                                                                @endforeach

                                                                <th style="background-color: #a7a7ea; font-weight: bold; font-size: 13px">
                                                                    @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp

                                                                        @php
                                                                            $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                            $term_tot   +=   $term_tot_check_A*($abiTrim/100);

                                                                            /*$studentSubjects[$key]->tot =   $term_tot_check_A*($abiTrim/100);*/
                                                                        @endphp
                                                                      @if(is_numeric($term_tot_check))
                                                                        {{--@php $gp_tot +=   $term_tot_check[2]; @endphp--}}
                                                                        @endif

                                                                        {{$term_tot_check[2]}}

                                                                </th>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                    <tr>
                                                        <th scope="row"> TOTAL</th>
                                                        @php
                                                            $FA1GpValues =                                                                                                                  App\models\AssessmentGradings\StudentGpResult::where([
                                                                           'gp_id' => $FA1_gpname->id,
                                                                           'std_id' => $studentDetails['id'],
                                                                           'section_id' => $section_id,
                                                                       ])->first();
                                                            $FA2GpValues =                                                                                                                  App\models\AssessmentGradings\StudentGpResult::where([
                                                                           'gp_id' => $FA2_gpname->id,
                                                                           'std_id' => $studentDetails['id'],
                                                                           'section_id' => $section_id,
                                                                       ])->first();
                                                            $SA1GpValues =                                                                                                                  App\models\AssessmentGradings\StudentGpResult::where([
                                                                           'gp_id' => $SA1_gpname->id,
                                                                           'std_id' => $studentDetails['id'],
                                                                           'section_id' => $section_id,
                                                                       ])->first();
                                                             $SA2GpValues =                                                                                                                  App\models\AssessmentGradings\StudentGpResult::where([
                                                                           'gp_id' => $SA2_gpname->id,
                                                                           'std_id' => $studentDetails['id'],
                                                                           'section_id' => $section_id,
                                                                       ])->first();
                                                        @endphp
                                                        <th class="text-center" style="font-weight: bold; font-size: 13px">
                                                            @if($FA1GpValues)
                                                                {{$FA1GpValues->total_secured}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </th>
                                                        <th class="text-center" style="font-weight: bold; font-size: 13px">
                                                            @if($SA1GpValues)
                                                                {{$SA1GpValues->total}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </th>
                                                        <th scope="row"> </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">
                                                            @if($SA1GpValues)
                                                                {{$SA1GpValues->total_secured}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">
                                                            @if($FA2GpValues)
                                                                {{$FA2GpValues->total_secured}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">
                                                            @if($SA2GpValues)
                                                                {{$SA2GpValues->total}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </th>
                                                        <th scope="row"> </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">
                                                            @if($SA2GpValues)
                                                                {{$SA2GpValues->total_secured}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </th>
                                                        <th scope="row"> </th>
                                                        <th scope="row"> </th>
                                                        <th colspan="2" scope="row" style="font-weight: bold; font-size: 13px">{{$tot_sub_FA}} </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">{{$tot_sub_SA1}} </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">{{$tot_sub_SA2}} </th>
                                                        <th scope="row" style="font-weight: bold; font-size: 13px">@if($studentGpValues) {{$studentGpValues->total_secured}}
                                                            @else N/A @endif
                                                        </th>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive" style="padding-left: 1%; padding-right: 1%;">
                                    <table class="table" style="padding: 0 !important">
                                        <tbody class="text-center">
                                        <tr>
                                            <th rowspan="2">CO-SCHOLASTIC AREAS</th>
                                            @foreach($allSkills as $skills)
                                                @foreach($skills->elements as $skill)
                                                    @if($skill->element == "Work Experience" || $skill->element == "Literacy & Cultural Activity")
                                                        <th>{{$skill->element}}</th>
                                                        <th>{{$skill->result->result_grade}}</th>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                            {{--<th>fgdfgdg</th>
                                            <th>[]</th>
                                            <th>kjujkk</th>
                                            <th>[]</th>--}}
                                            <th>
                                                <strong>
                                                    @if($studentGpValues)
                                                        {{$studentGpValues->contribution}}%
                                                    @else
                                                        N/A
                                                    @endif
                                                </strong>
                                            </th>
                                        </tr>
                                        <tr>
                                            @foreach($allSkills as $skills)
                                                @foreach($skills->elements as $skill)
                                                    @if($skill->element == "Scouts / Guide / Games / Sports Activity" || $skill->element == "General Conduct")
                                                        <th>{{$skill->element}}</th>
                                                        <th>{{$skill->result->result_grade}}</th>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th>No. of Instructional Days</th>
                                            <th>{{$secAtt[0]}}</th>
                                            <th>No of Days Present</th>
                                            <th>{{$stdAtt[0]}}</th>
                                            <th></th>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>


                                <div class="row">
                                    <div class="table-responsive" style="padding-left: 1%; padding-right: 1%;">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                              {{--  <th rowspan="2" >Remarks</th>
                                                <th rowspan="2" style="width: 20%"></th>--}}
                                                <th colspan="2">Remarks : {{$stdGp[4]}}</th>
                                                <th>Rank: @if($studentGpValues) {{$studentGpValues->position}} @else N/A @endif</th>

                                            </tr>
                                            <tr>
                                                <th >Promoted to / Detained in Class</th>
                                                <th style="width: 12%">
                                                    @if($studentGpValues)
                                                        @if($studentGpValues->contribution >= 40)
                                                            @if($studentDetails['class_name'] == "LKG")
                                                                UKG
                                                            @elseif($studentDetails['class_name'] == "UKG")
                                                                Class One
                                                            @elseif($studentDetails['class_name'] == "Class One")
                                                                Class Two
                                                            @elseif($studentDetails['class_name'] == "Class Two")
                                                                Class Three
                                                            @elseif($studentDetails['class_name'] == "Class Three")
                                                                Class Four
                                                            @elseif($studentDetails['class_name'] == "Class Four")
                                                                Class Five
                                                            @elseif($studentDetails['class_name'] == "Class Five")
                                                                Class Six
                                                            @elseif($studentDetails['class_name'] == "Class Six")
                                                                Class Seven
                                                            @elseif($studentDetails['class_name'] == "Class Seven")
                                                                Class Eight
                                                            @elseif($studentDetails['class_name'] == "Class Eight")
                                                                Class Nine
                                                            @endif
                                                        @else
                                                        @endif
                                                    @else

                                                    @endif
                                                </th>
                                                @php $student_limit =   \App\Services\MyHelper::getStudentAssigned('section',$section_id) @endphp
                                                <th>Out of : {{$student_limit}}</th>
                                            </tr>
                                            <tr>
                                                {{--<th>Signature of Class Teacher</th>
                                                <th>
                                                    @if($Signature <> null)
                                                        <img src="{{asset("/storage/teachers/photos/".$Signature)}}" style="width: 85px; height: 23px">
                                                    @endif
                                                </th>--}}
                                                <th>Signature of Class Teacher</th>
                                                <th colspan="2">
                                                    @if($Signature <> null)
                                                        <img src="{{asset("/storage/teachers/photos/".$Signature)}}" style="width: 85px; height: 23px">
                                                    @endif
                                                </th>

                                            </tr>
                                            <tr>
                                                {{--<th>Signature of Principal</th>
                                                <th><img  src="{{asset('new_UI/images/Redrose_Principal_Signarure.jpeg')}}" style="width: 85px; height: 23px"></th>--}}
                                                <th>Signature of Principal</th>
                                                <th colspan="2"><img  src="{{asset('new_UI/images/Redrose_Principal_Signarure.jpeg')}}" style="width: 85px; height: 23px"></th>

                                            </tr>
                                            <tr>
                                                {{--<th>Signature of Parents / Guardian</th>
                                                <th></th>--}}
                                                <th>Signature of Parents / Guardian</th>
                                                <th colspan="2"></th>

                                            </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <p>..........................................page break.............................................</p>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<script type="text/javascript">

    window.jsPDF = window.jspdf.jsPDF;
    const pages{{$studentDetails['id']}} = document.getElementsByClassName('page'+'{{$studentDetails['id']}}');
    function loadFrame{{$studentDetails['id']}}() {
        console.log({{$studentDetails['id']}})
        $('#btn'+'{{$studentDetails['id']}}').attr('disabled', true);
        $('#btn'+'{{$studentDetails['id']}}').text('Generating');

        html2PDF(pages{{$studentDetails['id']}}, {
            jsPDF: {unit: 'pt', format: 'a4', orientation: 'Landscape'},
            margin: {top: 10, right: 15, bottom: 10, left: 15,},
            imageQuality: 1,
            html2canvas: {
                dpi: 150,
                scale:2,
                letterRendering: true,
                useCORS: true
            },
            autoResize: true,
            imageType: 'image/jpeg',
            output: './pdf/generate.pdf'
        })
            .then(function (pdfAsString{{$studentDetails['id']}}) {

                // The PDF has been converted to a Data URI string and passed to this function.
                // Use pdfAsString however you like (send as email, etc)!
                const blob{{$studentDetails['id']}} = pdfAsString{{$studentDetails['id']}}.output('blob');
                console.log(blob{{$studentDetails['id']}});
                const url{{$studentDetails['id']}} = URL.createObjectURL(blob{{$studentDetails['id']}});
                const a{{$studentDetails['id']}} = document.createElement('a');
                var reader{{$studentDetails['id']}} = new FileReader()
                reader{{$studentDetails['id']}}.readAsDataURL(blob{{$studentDetails['id']}})
                reader{{$studentDetails['id']}}.onloadend = function () {
                    var base64data{{$studentDetails['id']}} = reader{{$studentDetails['id']}}.result

                    console.log('a1');
                    //    var arr = pdfAsString.split(',');
                    //  pdfAsString= arr[1];

                    var data{{$studentDetails['id']}} = new FormData();
                    data{{$studentDetails['id']}}.append("std_id" , '{{$studentDetails['id']}}');
                    data{{$studentDetails['id']}}.append("sec_id" , '{{$section_id}}');
                    data{{$studentDetails['id']}}.append("gp_id" , '{{$sinGP->id}}');
                    data{{$studentDetails['id']}}.append("data" , base64data{{$studentDetails['id']}});
                    var xhr{{$studentDetails['id']}} = new XMLHttpRequest();
                    xhr{{$studentDetails['id']}}.open( 'post', '{{route('save-marksheet')}}', true ); //Post the Data URI to php Script to save to server
                    xhr{{$studentDetails['id']}}.setRequestHeader('x-csrf-token', '{{ csrf_token() }}');


                    xhr{{$studentDetails['id']}}.onreadystatechange = function() {
                        if (this.readyState == 4 && this.status == 200) {
                            var pdf =   a{{$studentDetails['id']}}.download;
                            $('#btn'+'{{$studentDetails['id']}}').attr('disabled', false);
                            $('#btn'+'{{$studentDetails['id']}}').html('Generated');
                            // alert('Transcript Generated');
                            a{{$studentDetails['id']}}.href = url{{$studentDetails['id']}};
                            a{{$studentDetails['id']}}.download = '{{$studentDetails['std_full_name'].'_'.$studentDetails['id_no']}}.pdf'; // Specify the desired file name here
                            document.body.appendChild(a{{$studentDetails['id']}});
                            a{{$studentDetails['id']}}.click();
                            document.body.removeChild(a{{$studentDetails['id']}});
                            URL.revokeObjectURL(url{{$studentDetails['id']}});
                        }
                        else if (this.readyState == 4 && this.status == 500) {
                            alert("Failed to generate Transcript. "+this.status);
                        }
                        else if (this.readyState == 4 && this.status == 400) {
                            alert("Failed to generate Transcript. "+this.status);
                        }
                    };
                    xhr{{$studentDetails['id']}}.send(data{{$studentDetails['id']}});

                    /*if(xhr.readyState === 4){
                        res = JSON.parse(this.responseText);
                        console.log(res);
                    }*/
                    console.log('a2');
                    $.ajax({
                        url         : '{{route('save-marksheet')}}',
                        method      : 'post',
                        dataType    : "json",
                        data        : {
                            Data :  data{{$studentDetails['id']}},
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



            })
    };
    window.onload = setTimeout(loadFrame{{$studentDetails['id']}}, 30000  );

    /*window.onload = setTimeout(closeTab,  300000  );
    function closeTab() {
        window.close();
    }*/

    btn{{$studentDetails['id']}}.addEventListener('click', function(){
        console.log({{$studentDetails['id']}})
        $("#btn"+'{{$studentDetails['id']}}').attr('disabled', true);
        $("#btn"+'{{$studentDetails['id']}}').text('Generating');

        html2PDF(pages{{$studentDetails['id']}}, {
            jsPDF: {unit: 'pt', format: 'a4', orientation: 'Landscape'},
            margin: {top: 10, right: 15, bottom: 10, left: 15,},
            imageQuality: 1,
            html2canvas: {
                dpi: 150,
                scale:2,
                letterRendering: true,
                useCORS: true
            },
            autoResize: true,
            imageType: 'image/jpeg',
            output: './pdf/generate.pdf'
        })
            .then(function (pdfAsString) {
                // The PDF has been converted to a Data URI string and passed to this function.
                // Use pdfAsString however you like (send as email, etc)!
                const blob = pdfAsString.output('blob');
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                var reader = new FileReader()
                reader.readAsDataURL(blob)
                reader.onloadend = function () {
                    var base64data = reader.result
                    // console.log(base64data)


                    console.log('a1');
                    //    var arr = pdfAsString.split(',');
                    //  pdfAsString= arr[1];

                    var data = new FormData();
                    data.append("std_id" , '{{$studentDetails['id']}}');
                    data.append("sec_id" , '{{$section_id}}');
                    data.append("gp_id" , '{{$sinGP->id}}');
                    data.append("data" , base64data);
                    var xhr = new XMLHttpRequest();
                    xhr.open( 'post', '{{route('save-marksheet')}}', true ); //Post the Data URI to php Script to save to server
                    xhr.setRequestHeader('x-csrf-token', '{{ csrf_token() }}');


                    xhr.onreadystatechange = function() {
                        if (this.readyState == 4 && this.status == 200) {
                            var pdf =   a.download;
                            $('#btn'+'{{$studentDetails['id']}}').attr('disabled', false);
                            $('#btn'+'{{$studentDetails['id']}}').html('Generated');
                            alert('Transcript Generated');
                            a.href = url;
                            a.download = '{{$studentDetails['std_full_name'].'_'.$studentDetails['id_no']}}.pdf'; // Specify the desired file name here
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            URL.revokeObjectURL(url);
                        }
                        else if (this.readyState == 4 && this.status == 500) {
                            alert("Failed to generate Transcript. "+this.status);
                        }
                        else if (this.readyState == 4 && this.status == 400) {
                            alert("Failed to generate Transcript. "+this.status);
                        }
                    };
                    xhr.send(data);

                    /*if(xhr.readyState === 4){
                        res = JSON.parse(this.responseText);
                        console.log(res);
                    }*/
                    console.log('a2');
                    $.ajax({
                        url         : '{{route('save-marksheet')}}',
                        method      : 'post',
                        dataType    : "json",
                        data        : {
                            Data :  data,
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



            })



    });


    function updateData(that,type,type_id,type_type,id) {
        let value   =   $(that).val();
        console.log(value,type,type_id);
        if (value!=="" && value!==null) {
            /*if(type=="category"&&type_type=="grade"){
                if (!Number.isInteger(value)){
                    alert('Please enter number');
                }
            }*/
            $.ajax({
                method: "patch",
                url: "{{route('update-transcript-data')}}",
                dataType: "json",
                data: {
                    std_id: '{{$studentDetails['id']}}',
                    sec_id: '{{$section_id}}',
                    gp_id: '{{$sinGP->id}}',
                    type: type,
                    type_type: type_type,
                    type_id: type_id,
                    value: value,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend to delete assessment")
                },
                success: function (response) {
                    if (response.status == "success") {
                        console.log(response.message);
                        if(type=="category") {
                            if (type_type === "grade") {
                                $('#' + id).text(response.data);
                            } else {
                                console.log('other');
                            }
                        }
                        else{
                            console.log('other2');
                        }
                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }
    }

    function remarkCls(that,type){
        let value   =   $(that).val();
        console.log(value);
        if (value!=="" && value!==null) {
            $.ajax({
                method: "patch",
                url: "{{route('update-marksheet-remark')}}",
                dataType: "json",
                data: {
                    std_id: '{{$studentDetails['id']}}',
                    sec_id: '{{$section_id}}',
                    gp_id: '{{$sinGP->id}}',
                    type: type,
                    value: value,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend to delete assessment")
                },
                success: function (response) {
                    if (response.status == "success") {
                        console.log(response.message);

                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }
    }

    function stdAttendance(that,type) {
        let value    =   $(that).val();
        console.log(value,type);
        $.ajax({
            method: "patch",
            url: "{{route('update-std-gp-attendance')}}",
            dataType: "json",
            data: {
                std_id: '{{$studentDetails['id']}}',
                sec_id: '{{$section_id}}',
                gp_id: '{{$sinGP->id}}',
                type: type,
                value: value,
                "_token": "{{ csrf_token() }}",
            },
            beforeSend: function () {
                console.log("beforeSend to delete assessment")
            },
            success: function (response) {
                if (response.status == "success") {
                    console.log(response.message);

                } else {
                    alert(response.message);
                }
            },
            error: function () {
                console.log("error")
            }
        })

    }

    $('.enableEdit').change(function(){
        console.log('aa');
        if ($(this).is(':checked')) {
            $('.enableEdit').prop('checked', true);
            $('.clsEnable').prop('hidden',false);
            $('.clsEnable').prop('disabled',false);
            $('.clsEnable').removeClass('field-disabled');
            $('.hide').hide();
            $('.show').show();
        }
        else{
            $('.enableEdit').prop('checked', false);
            $('.clsEnable').prop('hidden',true);
            $('.clsEnable').prop('disabled',true);
            $('.clsEnable').addClass('field-disabled');
            $('.hide').show();
            $('.show').hide();
        }
    });
</script>
