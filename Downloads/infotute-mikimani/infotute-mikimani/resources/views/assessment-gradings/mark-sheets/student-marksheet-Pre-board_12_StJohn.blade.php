<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MARKSHEET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="{{URL::asset('new_UI/marksheet.css')}}" rel="stylesheet">
    <style>
      table {
        width: 100%;
        font-size: 11px;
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
        padding: 6px !important;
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
.footer {
   position: fixed;
   bottom: 0;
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
    <button id="btn{{$studentDetails['id']}}" class="btn{{$studentDetails['id']}}" style="background-color: green; color: white">Generate</button>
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
                <div align="center" style="padding-right: 1%; padding-left: 1%">
                    <div class="page{{$studentDetails['id']}} page-2" style="width: 210mm; height: 300mm; border: 2px solid rgb(12,14,101);">
                        <div align="center" style="break-after:page; /*height: 141vh*/">
                            <div class="row" style="padding-left: 1%; padding-right: 1%; padding-top: 1%; ">
                                <div class="col-2">
                                    <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 100px;">
                                </div>
                                <div class="col-8" style="margin: 0">
                                    <div style="color: rgb(12,14,101); font-family: 'Source Serif Pro Semibold'"><strong style="font-size:25px; ">ST. JOHN'S H.S. SCHOOL</strong></div>
                                    <div><strong style="font-size: 12px">Beside NH-27, Barama, Baksa (B.T.R), Assam-781346</strong>
                                        <div>
                                            <strong style="font-size: 12px;">Estd.:1985 :: School Registration No. 03R/806,</strong>
                                            <strong style="font-size: 12px;">UDISE CODE:18240303508</strong>
                                        </div>

                                    <div style="font-size: 11px; font-weight: bold">(A Renowned English Medium School affiliated to SEBA & AHSEC)</div>

                                </div>
                                </div>
                                <div class="col-2">
                                    <img  src="{{asset('new_UI/images/QR.png')}}" style="width: 100px;">
                                </div>
                            </div>
                            <div>
                                <strong style="font-size:12px "> <i class="fa fa-phone-square"></i> 8876281051/9678943319, <i class="fa fa-envelope"></i> info@stjohnshsschoolbarama.com,</strong>
                                <strong style="font-size: 12px;"><i class="fa fa-globe"></i> <a> www.stjohnshsschoolbarama.com</a> </strong>
                            </div>
                            <hr style="margin: 0">
                            <div align="left" class="row" style="padding-left: 1%; @if($tot_sub <= 6 ) padding: 0.5%; @endif @if($val == 0 ) padding: 0.5%; @endif">
                                <div class="col-6">
                                    <span style="text-align: left; @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif "><strong>STUDENT NAME:&nbsp; {{$studentDetails['std_full_name']}}</strong></span>
                                </div>
                                <div class="col-4">
                                    <span style='text-align: left; @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'><strong>CLASS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;{{$studentDetails['class_section']}}</strong></span>
                                </div>
                                <div class="col-2">
                                    <span style='text-align: left; @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'><strong>ROLL NO &nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;{{$studentDetails['roll_number']}}</strong></span>
                                </div>
                            </div>
                            <div align="left" class="row" style="padding-left: 1%; @if($tot_sub <= 6 ) padding: 0.5%; @endif @if($val == 0 ) padding: 0.5%; @endif">
                                <div class="col-6">
                                    <span style='text-align: left; @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'><strong>FATHER&rsquo;S NAME:&nbsp;{{$studentDetails['father_name']}}</strong></span>
                                </div>
                                <div class="col-4">
                                    <span style='text-align: left;@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'><strong>ADMN. NO:&nbsp;{{$studentDetails['admission_no']}}</strong></span>
                                </div>
                                <div class="col-2">
                                    <span style='text-align: left;@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'><strong>UNIQUE ID:&nbsp;{{$studentDetails['id_no']}}</strong></span>
                                </div>
                            </div>

                            @php $term_total    =   0;@endphp
                            <div class="tab-pane">
                                <div class="" style="padding-left: 1%;padding-right: 1%;padding-bottom: 0.5%;">
                                    <div id="demoDW" class="table-responsive" >
                                        <table class="table" {{--id="mytable"--}} {{--style="min-height: 75vh;"--}} style="@if($tot_sub == 13) font-size: 9px @elseif($tot_sub == 12 ) font-size: 9px @elseif($tot_sub == 14 ) font-size: 8.5px @elseif($tot_sub == 11 ) font-size: 10px @elseif($tot_sub == 10 ) font-size: 10px @elseif($tot_sub == 9 ) font-size: 11px @elseif($tot_sub == 8 ) font-size: 11px @elseif($tot_sub < 8 ) font-size: 12px @endif">
                                            <thead class="text-center">
                                            <tr>
                                                <th class="text-center" colspan="2" style="background-color: #e0e0f8">CATEGORY <i class="fa fa-arrow-right"></i></th>
                                                <th style="text-align: center; background-color: #e0e0f8"> UNIT TEST-1<br>(50 Marks)</th>
                                                <th colspan="4" style="text-align: center; background-color: #e0e0f8">HALF YEARLY EXAM</th>
                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                    @php $mycount    =   count($ass_cat->assess); @endphp

                                                    @if($mycount>=0)
                                                        @if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")

                                                            <th style="background-color: #e0e0f8">UNIT TEST-2<br>(50 Marks)</th>
                                                        @endif
                                                    @endif
                                                @endforeach
                                                <th colspan="3" style="text-align: center; background-color: #e0e0f8">PRE-BOARD<br>(100 Marks)</th>
                                                <th class="text-center">
                                                    <span style="display:inline-block;">
                                                        PROMOTION <br>(X+Y+Z=100%)
                                                    </span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th class="text-center"  colspan="2" style="background-color: #e0e0f8">
                                                    <span>SUBJECTS <i class="fa fa-arrow-down"></i> / </span>
                                                    <span>ASSESSMENT<i class="fa fa-arrow-right"></i></span>
                                                </th>
                                                <th style="background-color: #ffd9ab">UT-I</th>
                                                <th style="background-color: #ffd9ab">TH</th>
                                                <th style="background-color: #ffd9ab">IA</th>
                                                <th style="background-color: #ffd9ab">OMR</th>
                                                <th style="background-color: #ffd9ab">TOTAL</th>
                                                <th style="background-color: #ffd9ab">UT-II</th>
                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                    @php $count_ass    =   count($ass_cat->assess);@endphp

                                                    @foreach($ass_cat->assess as $ass)
                                                        @if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")
                                                        <th class="text-center" style="background-color: #ffd9ab">
                                                            <div class="row" {{--style="width: 157px"--}}>
                                                                <div class="text-wrap">
                                                                    @if(count($ass->max_point_arr)==1)
                                                                        <span>
                                                                                {{$ass->ass_name}} {{--[{{$ass->max_point}}]--}}
                                                                            </span>
                                                                    @else
                                                                        <span>
                                                                            @if($ass->ass_name == "TH")
                                                                                THEORY
                                                                            @else
                                                                                {{$ass->ass_name}}
                                                                               {{-- <br>[
                                                                                @foreach($ass->max_point_arr as $maxKey=>$max)
                                                                                {{$max}}
                                                                                @if($maxKey+1!==count($ass->max_point_arr))
                                                                                    /
                                                                                @endif
                                                                            @endforeach
                                                                                ]--}}
                                                                            @endif
                                                                            </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </th>
                                                        @endif
                                                        @php $count_ass++;@endphp
                                                    @endforeach
                                                @endforeach
                                                <th style="background-color: #ffd9ab">TOTAL</th>
                                                <th class="text-center" {{--rowspan="2"--}} >
                                                    <span style="display:inline-block;">
                                                         GRAND TOTAL
                                                    </span>
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody class="text-center">
                                            @php
                                                $term_tot =   0;
                                            @endphp
                                            @foreach($studentSubjects as $key=>$sub)
                                                <tr>
                                                    @php $subName = strtoupper($sub->subName); @endphp
                                                    @if($sub->subject_type == "Core")
                                                        <th scope="row" colspan="2" style="background-color: #9090ef; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                    @elseif($sub->subject_type == "MIL")
                                                        <th scope="row" colspan="2" style="background-color: #04bef6; color:white">  {{$subName}} [{{$sub->subject_type}}]</th>
                                                    @elseif($sub->subject_type == "Elective")
                                                        @if($subName=="BIOLOGY_ELE" || $sub->code=="BIO_ELE")
                                                            <th rowspan="2" style="background-color: @if($sub->values)@if($sub->values->consider==1)#fcb911 @else #ff8080 @endif @endif; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                            <th scope="row" style="background-color: #fcb911; color:white"> Botany</th>
                                                        @else
                                                            <th scope="row" colspan="2" style="background-color: @if($sub->values->consider==1)#fcb911 @else #ff8080 @endif; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                        @endif
                                                    @endif

                                                    <th style="font-weight: bold; background-color: #d4a4f3">
                                                        @php
                                                              $UT1_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Unit Test 1"])->first(['id']);
                                                              $UT2_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Unit Test-2"])->first(['id']);
                                                              $HY_grade_setup = \App\models\AssessmentGradings\GradeSetup::where(['acc_session_id' => $sess_id, 'name' => "SJHSS AY24-25_XI-XII"])->first(['id']);
                                                              $HY_gpname = \App\models\AssessmentGradings\GradePeriod::where(['gr_setup_id' => $HY_grade_setup->id, 'acc_session_id' => $sess_id, 'name' => "Half Yearly"])->first(['id']);

                                                              $ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id])->first();

  $Hy_ass_category_Botany  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id,'name' => "Botany", 'acc_session_id' => $sess_id])->first();
                                                               $Hy_ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id,'name' => "Term Exam", 'acc_session_id' => $sess_id])->first();
                                                                  $Ass_id = \App\models\AssessmentGradings\Assessment::where([/*'assessment_category_id' => $ass_category->id, */'name' => 'UT-1'])->first();
                                                                  $Ass_id_UT2 = \App\models\AssessmentGradings\Assessment::where(['name' => 'UT-2'])->first();
                                                                  $HYAss_id = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $Hy_ass_category->id])->get();
                                                                  $HYAss_id_Botany = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $Hy_ass_category_Botany->id])->get();

                                                                  $grade_check2  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$Ass_id->id,$UT1_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category->id);
                                                                  $grade_checkUT2  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$Ass_id_UT2->id,$UT2_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category->id);

                                                        @endphp
                                                        @if($grade_check2[6]==1)
                                                            ABS
                                                        @else
                                                            {{--  {{$grade_check[2]}}--}}
                                                            {{$grade_check2[5]}}
                                                        @endif
                                                        @if($subName=="BIOLOGY_ELE"  || $sub->code=="BIO_ELE")
                                                        @php
                                                            $UT1_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Unit Test 1"])->first(['id']);

                                                                $ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id, 'name' => "Botany"])->first();
                                                                $Ass_id = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $ass_category->id, 'name' => 'UT-1'])->first();
                                                                $grade_check2  =   \App\Services\MyHelper::getAssessmentGradeNew2($section_id,$sub->subId,$Ass_id->id,$UT1_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category->id);
                                                        @endphp
                                                            @if($grade_check2[6]==1)
                                                                ABS
                                                            @else
                                                                {{--  {{$grade_check[2]}}--}}
                                                                {{$grade_check2[5]}}
                                                            @endif
                                                        @endif
                                                    </th>
                                                    @if($subName=="BIOLOGY_ELE"  || $sub->code=="BIO_ELE")
                                                        @foreach($HYAss_id_Botany as  $ass)
                                                            @if($ass->name <> "UT-1" && $ass->name <> "UT-2")
                                                            @php
                                                                $grade_check3  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$HY_gpname->id,$studentDetails['id'],$gr_setup_id,$Hy_ass_category_Botany->id); @endphp

                                                            <th class="text-center" style="font-weight: bold; background-color: #c0f3a4">
                                                                @if($grade_check3[6]==1)
                                                                    ABS
                                                                @else
                                                                    {{$grade_check3[5]}}
                                                                @endif

                                                            </th>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                    @if($subName<>"BIOLOGY_ELE"  || $sub->code<>"BIO_ELE")
                                                    @foreach($HYAss_id as  $ass)
                                                       @php
                                                         $grade_check3  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$HY_gpname->id,$studentDetails['id'],$gr_setup_id,$Hy_ass_category->id); @endphp

                                                        <th class="text-center" style="font-weight: bold; background-color: #c0f3a4">
                                                            @if($grade_check3[6]==1)
                                                                ABS
                                                            @else
                                                                {{$grade_check3[5]}}
                                                            @endif

                                                        </th>
                                                    @endforeach
                                                    @endif
                                                    <th class="text-center" style="font-weight: bold; background-color: #c0f3a4">
                                                        @if($subName<>"BIOLOGY_ELE"  || $sub->code<>"BIO_ELE")
                                                        @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$HY_gpname->id,$studentDetails['id'],$gr_setup_id);
                                                        @endphp
                                                            <span>
                                                                 <strong>{{$term_tot_check[4]}}</strong>
                                                        </span>
                                                        @endif
                                                    @if($subName=="BIOLOGY_ELE"  || $sub->code=="BIO_ELE")
                                                                @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$Hy_ass_category_Botany->id,$HY_gpname->id,$studentDetails['id'],$gr_setup_id);
                                                                @endphp
                                                                <span>
                                                                 <strong>{{$cat_tot_check[2]}}</strong>
                                                        </span>
                                                        @endif
                                                    </th>
                                                    <th class="text-center">
                                                        @if($grade_checkUT2[6]==1)
                                                            ABS
                                                        @else
                                                            {{$grade_checkUT2[5]}}
                                                        @endif
                                                        @if($subName=="BIOLOGY_ELE"  || $sub->code=="BIO_ELE")
                                                            @php
                                                                $UT2_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Unit Test-2"])->first(['id']);

                                                                    $ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id, 'name' => "Botany"])->first();
                                                                    $Ass_id = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $ass_category->id, 'name' => 'UT-2'])->first();
                                                                    $grade_check2  =   \App\Services\MyHelper::getAssessmentGradeNew2($section_id,$sub->subId,$Ass_id->id,$UT2_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category->id);
                                                            @endphp
                                                            @if($grade_check2[6]==1)
                                                                ABS
                                                            @else
                                                                {{$grade_check2[5]}}
                                                            @endif
                                                        @endif
                                                    </th>
                                                    @php
                                                        $cat_tot_check    =   0;
                                                        $term_tot_check_A   =   0;
                                                        $studentSubjects[$key]->tot =   0;
                                                    @endphp
                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                        @php $count_ass    =   count($ass_cat->assess);@endphp

                                                        @foreach($ass_cat->assess as $ass)
                                                            {{--@if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")--}}
                                                            @if($subName<>"BIOLOGY_ELE"  || $sub->code<>"BIO_ELE")
                                                                @if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")
                                                                <th class="text-center" style="font-weight: bold; background-color:  #a1a1c8">
                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp

                                                                        @if($grade_check[6]==1)
                                                                            ABS
                                                                        @else
                                                                            {{--  {{$grade_check[2]}}--}}
                                                                            {{$grade_check[5]}}
                                                                    @endif
                                                                </th>
                                                                @endif
                                                                @elseif($ass_cat->cat_name == "Botany")
                                                                    <th class="text-center" style="font-weight: bold; background-color:  #a1a1c8">
                                                                        @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp

                                                                        @if($grade_check[6]==1)
                                                                            ABS
                                                                        @else
                                                                            {{--  {{$grade_check[2]}}--}}
                                                                            {{$grade_check[5]}}
                                                                        @endif
                                                                    </th>

                                                                @endif
                                                            {{--@endif--}}
                                                            @php $count_ass++;@endphp
                                                        @endforeach
                                                        @if($count_ass>=0)
                                                            @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2];
@endphp
                                                        @endif

                                                    @endforeach


                                                    @if($subName<>"BIOLOGY_ELE"  || $sub->code<>"BIO_ELE")
                                                        @if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")
                                                            <th class="text-center" style="font-weight: bold; background-color:  #a1a1c8">
                                                                @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                                <span style="font-size: 13px;">
                                                            <strong>
                                                                {{$term_tot_check[4]}}
                                                                 </strong>
                                                        </span>
                                                            </th>
                                                            @endif
                                                            @endif
                                                    @if($subName=="BIOLOGY_ELE"  || $sub->code=="BIO_ELE")
                                                        <th scope="row" style="font-weight: bold; background-color:  #a1a1c8">
                                                            @foreach($all_grade_setup_categories as $ass_cat)

                                                                @php
                                                                    $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                @endphp
                                                                @if($ass_cat->cat_name == "Botany")
                                                                    {{$cat_tot_check[2]}}
                                                                @endif

                                                            @endforeach
                                                        </th>
                                                    @endif
                                                    <td class="text-center" >
                                                        {{--@php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                        @php
                                                                $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                $term_tot   +=   $term_tot_check_A*($abiTrim/100);

                                                                /*$studentSubjects[$key]->tot =   $term_tot_check_A*($abiTrim/100);*/
                                                            @endphp
                                                        {{$term_tot_check[2]}}--}}

                                                    </td>
                                                    {{--<td class="text-center" style="/*background-color: #ffd9ab*/">{{$term_tot_check[4]}}</td>--}}
                                                </tr>
                                                @if($subName=="BIOLOGY_ELE"  || $sub->code=="BIO_ELE")
                                                    <tr>
                                                        <th scope="row" style="background-color: #fcb911; color:white"> Zoology</th>
                                                        <th style="font-weight: bold; background-color: #d4a4f3">
                                                        @php
                                                            $UT1_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Unit Test 1"])->first(['id']);

                                                                        $ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id, 'name' => "Zoology"])->first();
                                                                        $Ass_id = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $ass_category->id, 'name' => 'UT-1'])->first();
                                                               $HY_gpname = \App\models\AssessmentGradings\GradePeriod::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id, 'name' => "Half Yearly"])->first(['id']);

                                                                $Hy_ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id,'name' => "Zoology", 'acc_session_id' => $sess_id])->first();
                                                                    $HYAss_id = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $Hy_ass_category->id])->get();

                                                                    $grade_check2  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$Ass_id->id,$UT1_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category->id);
                                                        @endphp

                                                            @if($grade_check2[6]==1)
                                                                ABS
                                                            @else
                                                                {{--  {{$grade_check[2]}}--}}
                                                                {{$grade_check2[5]}}
                                                            @endif
                                                        </th>
                                                        @foreach($HYAss_id as  $ass)
                                                            @if($ass->name <> "UT-1" && $ass->name <> "UT-2")
                                                            @php $grade_check3  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$HY_gpname->id,$studentDetails['id'],$gr_setup_id,$Hy_ass_category->id); @endphp
                                                            <th class="text-center" style="font-weight: bold; background-color: #c0f3a4">
                                                                @if($grade_check3[6]==1)
                                                                    ABS
                                                                @else
                                                                    {{$grade_check3[5]}}
                                                                @endif

                                                            </th>
                                                            @endif
                                                        @endforeach
                                                        <th class="text-center" style="font-weight: bold; background-color: #c0f3a4">
                                                            @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$Hy_ass_category->id,$HY_gpname->id,$studentDetails['id'],$gr_setup_id);
                                                            @endphp
                                                            <span>
                                                                 <strong>{{$cat_tot_check[2]}}</strong>
                                                        </span>
                                                        </th>
                                                        <th scope="row">
                                                            @php
                                                                $UT2_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "Unit Test-2"])->first(['id']);

                                                                            $ass_category  = \App\models\AssessmentGradings\Category::where(['gr_setup_id' => $gr_setup_id, 'acc_session_id' => $sess_id, 'name' => "Zoology"])->first();
                                                                            $Ass_id_UT2 = \App\models\AssessmentGradings\Assessment::where(['assessment_category_id' => $ass_category->id, 'name' => 'UT-2'])->first();

                                                                        $grade_checkUT2  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$Ass_id_UT2->id,$UT2_gpname->id,$studentDetails['id'],$gr_setup_id,$ass_category->id);
                                                            @endphp

                                                            @if($grade_checkUT2[6]==1)
                                                                ABS
                                                            @else
                                                                {{--  {{$grade_check[2]}}--}}
                                                                {{$grade_checkUT2[5]}}
                                                            @endif
                                                        </th>

                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                @foreach($ass_cat->assess as $ass)
                                                                    @if($ass_cat->cat_name == "Zoology")
                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                    <th scope="row" style="font-weight: bold; background-color:  #a1a1c8">
                                                                        @if($grade_check[6]==1)
                                                                            ABS
                                                                        @else
                                                                            {{--  {{$grade_check[2]}}--}}
                                                                            {{$grade_check[5]}}
                                                                        @endif
                                                                    </th>
                                                                @endif
                                                                @endforeach
                                                                @endforeach



                                                        <th scope="row" style="background-color:  #a1a1c8"">
                                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                                @php
                                                                    $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                @endphp
                                                                @if($ass_cat->cat_name == "Zoology")
                                                                    <strong>{{$cat_tot_check[2]}}</strong>
                                                                @endif
                                                            @endforeach
                                                        </th>
                                                        <th scope="row"> </th>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            <tr>
                                                <th colspan="2" style="background-color: #e0e0f8">TOTAL</th>
                                               @php
                                                    $UTGpValues = App\models\AssessmentGradings\StudentGpResult::where([
                                                                   'gp_id' => $UT1_gpname->id,
                                                                   'std_id' => $studentDetails['id'],
                                                                   'section_id' => $section_id,
                                                               ])->first();
                                                @endphp
                                                <th class="text-center" style="background-color: #ffd9ab">@if($UTGpValues)
                                                        {{$UTGpValues->total_secured}}/{{$UTGpValues->total}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </th>
                                                @php
                                                    $HYGpValues = App\models\AssessmentGradings\StudentGpResult::where([
                                                                   'gp_id' => $HY_gpname->id,
                                                                   'std_id' => $studentDetails['id'],
                                                                   'section_id' => $section_id,
                                                               ])->first();
                                                @endphp
                                                <th class="text-center" colspan="4"  style="background-color: #ffd9ab">
                                                    @if($HYGpValues)
                                                        {{$HYGpValues->total_secured}}/{{$HYGpValues->total}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </th>
                                                <td class="text-center" style='text-align: center;font-size:11px;'></td>
                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                    @php $mycount    =   count($ass_cat->assess);
                                                    @endphp
                                                    @if($mycount>=0)
                                                        @if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")
                                                        <th colspan="3" style="text-align: center; background-color: #ffd9ab">@if($studentGpValues)
                                                                {{$studentGpValues->total_secured}}/{{$studentGpValues->total}}
                                                            @else
                                                                N/A
                                                            @endif</th>
                                                        @endif
                                                    @endif
                                                @endforeach
                                                <td class="text-center" colspan="1" style='text-align: center;font-size:11px;'></td>
                                            </tr>
                                            <tr>
                                                <th colspan="2" style="background-color: #e0e0f8">PERCENTAGE</th>
                                                @php
                                                    $UTGpValues = App\models\AssessmentGradings\StudentGpResult::where([
                                                                   'gp_id' => $UT1_gpname->id,
                                                                   'std_id' => $studentDetails['id'],
                                                                   'section_id' => $section_id,
                                                               ])->first();
                                                @endphp
                                                <th class="text-center" style="background-color: #ffd9ab">@if($UTGpValues)
                                                        {{$UTGpValues->contribution}}%
                                                    @else
                                                        N/A
                                                    @endif
                                                </th>
                                                @php
                                                    $HYGpValues = App\models\AssessmentGradings\StudentGpResult::where([
                                                                   'gp_id' => $HY_gpname->id,
                                                                   'std_id' => $studentDetails['id'],
                                                                   'section_id' => $section_id,
                                                               ])->first();
                                                @endphp
                                                <th class="text-center" colspan="4"  style="background-color: #ffd9ab">
                                                    @if($HYGpValues)
                                                        {{$HYGpValues->contribution}}%
                                                    @else
                                                        N/A
                                                    @endif
                                                </th>
                                                <td class="text-center"></td>
                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                    @php $mycount    =   count($ass_cat->assess);
                                                    @endphp
                                                    @if($mycount>=0)
                                                        @if($ass_cat->cat_name <>"Botany" && $ass_cat->cat_name <>"Zoology")
                                                            <th colspan="3" style="text-align: center; background-color: #ffd9ab">@if($studentGpValues)
                                                                    {{$studentGpValues->contribution}}%
                                                                @else
                                                                    N/A
                                                                @endif</th>
                                                        @endif
                                                    @endif
                                                @endforeach
                                                <td class="text-center" style='text-align: center;font-size:11px;'><span style="font-size:11px;"><strong></strong></span></td>
                                               {{-- <td class="text-center">
                                                    <strong>
                                                        @if($studentGpValues)
                                                            {{$studentGpValues->grade}}
                                                        @else
                                                            N/A
                                                        @endif
                                                    </strong>
                                                </td>--}}
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="box-body" style="border: 1px solid black; @if($val == 0 ) padding:1%; @endif">
                                        <span class="text-center" style="width: 70%; font-weight: bold;  font-size:11px" >NOTE: X(20% of sum of UT 1st and UT 2nd)+Y(30%of Half Yearly)+Z(50% of Annual) = Total 100% {{--<br> Computer Science theory comprises 70 marks and practical comprises 30 marks--}}</span>
                                    </div>
                                </div>
                            </div>
                            @if($tot_sub <= 6 ) <br> @endif
                            <div class="row" style="@if($tot_sub <= 8 ) margin-top: 2% @endif">
                                <div class="col-6">
                                    <div class="table-responsive" style="padding-left: 1%">
                                        @foreach($allSkills as $skills)
                                            <table class="table" style=" @if($val == 0 )  min-height: 29vh; @else min-height: 25vh; @endif ">
                                                <thead>
                                                <tr>
                                                    <th style='background-color: #e0e0f8; @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'>GRADED SUBJECTS</th>
                                                    <th style='background-color: #e0e0f8; @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif'>GRADES</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($skills->elements as $skill)
                                                    <tr>
                                                        <td class="text-center" style="font-weight: bold">{{$skill->element}}</td>
                                                        <td class="text-center" style="font-weight: bold">{{--{{$skill->result->result_grade}}--}}A</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        @endforeach
                                    </div>
                                    <div class="table-responsive" style="padding-left: 1%; @if($val == 0 ) padding: 0.5%; @endif">
                                        <table class="table">
                                            <tbody>
                                            <tr>
                                                <td colspan="2" style="background-color: #ffd9ab"><span style="@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif"><strong>ACADEMIC PROGRESS</strong></span></td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #9090ef; width: 67%"><span style="@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif"><strong>MARKS OBTAINED</strong></span></td>
                                                <td style="background-color: #9090ef"><span style="@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif"><strong>PERCENTAGE</strong></span></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center" style="font-weight: bold">
                                                    @if($studentGpValues)
                                                        {{$studentGpValues->total_secured}}/{{$studentGpValues->total}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td class="text-center" style="font-weight: bold">
                                                    @if($studentGpValues)
                                                        {{$studentGpValues->contribution}}%
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="table-responsive" style="padding-left: 1%; @if($val == 0 ) padding: 0.5%; @endif">
                                        <table class="table">
                                            <tbody>
                                            <tr>
                                                <td colspan="2" style="background-color: #ffd9ab"><span style=" @if($tot_sub > 10) font-size: 10px @else font-size:12px @endif"><strong>ATTENDANCE</strong></span></td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #9090ef; width: 67%"><span style="@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif"><strong>NO OF DAYS PRESENT</strong></span></td>
                                                <td style="background-color: #9090ef"><span style="@if($tot_sub > 10) font-size: 10px @else font-size:12px @endif"><strong>PERCENTAGE</strong></span></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center" style="font-weight: bold">{{$stdAtt[0]}}/{{$secAtt[0]}}</td>
                                                <td class="text-center" style="font-weight: bold">
                                                    @if($stdAtt[1]<>'')
                                                        {{$stdAtt[1]}} %
                                                    @endif
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="box-body" style="border: 1px solid black; min-height: 5.5vh; /*margin-top: 2%;*/  margin-left: 2%;">
                                       {{-- <textarea class="text-center form-control field-disabled clsEnable" style="width: 100%; color: #0e0e82;  font-weight: bold; font-size:12px;" rows="2" disabled onblur="stdAttendance(this,'stdPresentComment')">REMARKS : {{$stdAtt[2]}}</textarea>--}}
                                        <span class="text-center" style="color: #0e0e82;  font-weight: bold; font-size:12px;" >REMARKS : {{$stdGp[4]}}</span>
                                    </div>
                                </div>
                                <div class="col-6" style="padding-right: 2%">
                                    <div class="box" style="border: 1px solid black; padding-right: 1%">
                                        <div align="center" class="box-body" >
                                            <canvas id="myChart2{{$studentDetails['id']}}" @if($val == 0 )  height="320px @else height="300px @endif  style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="box-body text-center" style="border: 2px solid #15bfa6; margin-top: 1%;  margin-right: 2%; background-color: #c1fcf2">
                                        <strong style="font-size:15px; color: #039a83" >RANK : @if($studentGpValues)
                                                <i class="fa fa-trophy"></i> {{$studentGpValues->position}}
                                            @else
                                                N/A
                                            @endif
                                        </strong>
                                    </div>
                                    <div class="table-responsive" style="padding-right: 1%; margin-top: 1%">
                                        <table class="table" style="min-height: 6vh;">
                                            <tbody>
                                            <tr>
                                                <td><span style="font-size:11px; color: #00c100"><strong>PROMOTED TO</strong></span></td>
                                                <td><span style="font-size:11px; color: #00c100"><strong>CLASS : N/A</strong></span></td>
                                            </tr>
                                            <tr>
                                                <td><span style="font-size:11px; color: red"><strong>DETAINED IN</strong></span></td>
                                                <td><span style="font-size:11px; color: red"><strong>CLASS : N/A</strong></span></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @if($tot_sub == 10 ) <br> @elseif($tot_sub == 9) <br> @elseif($tot_sub == 8) <br> @elseif($tot_sub < 8 &&  $tot_sub >=6) <br><br> @elseif($tot_sub < 6) <br><br><br> @endif
                            <div class="row" style="/*margin-top: 2%;*/ @if($tot_sub == 13 ) font-size: 10px; @elseif($tot_sub == 12 ) font-size: 10px; @elseif($tot_sub == 14 ) font-size: 10px;  @else font-size: 11px; @endif font-weight: bold;">
                                <div class="col-4">
                                    <div align="left" style="margin-left: 7%; font-size: 12px">
                                        <br>Date : @if($sectionGpValues)
                                            {{Carbon\Carbon::parse($sectionGpValues->marksheet_date)->format('d-m-Y')}}
                                        @else
                                            N/A
                                        @endif
                                    </div>
                                </div>
                                <div class="col-4">
                                    @if($Signature <> null)
                                    <img src="{{asset("/storage/teachers/photos/".$Signature)}}" style="width: 80px; height: 33px">
                                    @endif
                                    <br> CLASS TEACHER
                                </div>
                                <div class="col-4">
                                    <img  src="{{asset('new_UI/images/Principal_Signarure.png')}}" style="width: 80px;">
                                    <br>  PRINCIPAL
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
<script type="text/javascript">
    window.jsPDF = window.jspdf.jsPDF;
    const pages{{$studentDetails['id']}} = document.getElementsByClassName('page'+'{{$studentDetails['id']}}');
    function loadFrame{{$studentDetails['id']}}() {
        console.log({{$studentDetails['id']}})
        $('#btn'+'{{$studentDetails['id']}}').attr('disabled', true);
        $('#btn'+'{{$studentDetails['id']}}').text('Generating');

        html2PDF(pages{{$studentDetails['id']}}, {
            jsPDF: {unit: 'pt', format: 'a4', orientation: 'Portrait'},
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


    // var width = doc.internal.pageSize.getWidth();
    // var height = doc.internal.pageSize.getHeight();

    btn{{$studentDetails['id']}}.addEventListener('click', function(){
        console.log({{$studentDetails['id']}})
        $("#btn"+'{{$studentDetails['id']}}').attr('disabled', true);
        $("#btn"+'{{$studentDetails['id']}}').text('Generating');

        html2PDF(pages{{$studentDetails['id']}}, {
            jsPDF: {unit: 'pt', format: 'a4',},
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


    //2
        @php
            $phplabel2 =   [];
            $phpusers2  =   [];
            foreach($studentSubjects as $key=>$sub){
                    $phplabel2[]  =  $sub->subName;
                    if ($sub->values){
                        $phpusers2[]  =  $sub->values->value;
                    }
                    else{
                        $phpusers2[]  =  0;
                    }
            }
        @endphp

    var labels2{{$studentDetails['id']}} =  @php echo json_encode($phplabel2) @endphp;
    var users2{{$studentDetails['id']}} =  @php echo json_encode($phpusers2) @endphp;

    const data2{{$studentDetails['id']}} = {
        labels: labels2{{$studentDetails['id']}},
        datasets: [{
            label: 'Subjects',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users2{{$studentDetails['id']}},
        }]
    };
    const config2{{$studentDetails['id']}} = {

        type: 'bar',

        data: data2{{$studentDetails['id']}},

        options: {
            responsive: false,
            indexAxis: 'x',
            scale: {
                min: 0,
                max: 100,
                callback: function (value) { if (Number.isInteger(value)) { return value; } },
                stepSize: 1
            },
            scales: {
                xAxes: [{
                    display: true,
                    scaleLabel: {
                        display: true,
                        labelString: 'Month',
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        stepSize: 1
                    }
                }],
                yAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        steps: 10,
                        stepValue: 5,
                        min: 0,
                        max: 5,
                        precision: 0,
                        stepSize: 1
                    }
                }]
            },
            tooltips: {
                enabled: true
            },
            hover: {
                animationDuration: 1
            },

        },


    };
    var ctx2{{$studentDetails['id']}} = document.getElementById('myChart2'+'{{$studentDetails['id']}}').getContext('2d');
    const myChart2{{$studentDetails['id']}} = new Chart(
        ctx2{{$studentDetails['id']}},
        config2{{$studentDetails['id']}},
    );

    /*var myData = {
        labels: ["Javascript", "Java", "Python", "PHP", "C++", "TypeScript", "Linux Shell","C","Ruby on Rails"],
        datasets: [{
            label: "Hey, baby!",
            fill: false,
            backgroundColor: ['#ff0000', '#ff4000', '#ff8000', '#ffbf00', '#ffbf00', '#ffff00', '#bfff00', '#80ff00', '#40ff00', '#00ff00'],
            borderColor: 'black',
            data: [85, 60,70, 50, 18, 20, 45, 30, 20],
        }]
    };
    // Options define for display value on top of bars
    var myoption = {
        tooltips: {
            enabled: true
        },
        hover: {
            animationDuration: 1
        },
        animation: {
            duration: 1,
            onComplete: function () {
                var chartInstance = this.chart,
                    ctx = chartInstance.ctx;
                ctx.textAlign = 'center';
                ctx.fillStyle = "rgba(0, 0, 0, 1)";
                ctx.textBaseline = 'bottom';
                // Loop through each data in the datasets
                this.data.datasets.forEach(function (dataset, i) {
                    var meta = chartInstance.controller.getDatasetMeta(i);
                    meta.data.forEach(function (bar, index) {
                        var data = dataset.data[index];
                        ctx.fillText(data, bar._model.x, bar._model.y - 5);
                    });
                });
            }
        }
    };
    var ctx = document.getElementById('my_Chart').getContext('2d');
    var myChart11 = new Chart(ctx, {
        type: 'bar',        // Define chart type
        data: myData,    	// Chart data
        options: myoption 	// Chart Options [This is optional paramenter use to add some extra things in the chart].
    });*/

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

</body>
</html>


