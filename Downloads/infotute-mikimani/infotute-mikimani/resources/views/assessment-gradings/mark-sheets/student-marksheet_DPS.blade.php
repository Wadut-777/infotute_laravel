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
    <button id="btn" class="btn" style="background-color: green; color: white">Generate</button>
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
        <div class="row" id="page" align="top" style="">
            <div align="center">
                <div class="page page-1" style="width: 210mm; height: 297mm; background: rgba(21,76,32,1);">
                    <div class="text-center" style="break-after:page; background-color: rgba(21,76,32,1);padding-top: 4%">
                        <div class="row">
                            <div class="col-2">
                                <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 108px;">
                            </div>
                            <div class="col-8">
                        <span style="font-size:20px; color: white"><strong style="font-size:42px; ">{{$objSettings->inst_name}}</strong>
                        </span>
                            </div>
                            <div class="col-2">
                                <img  src="{{asset('new_UI/images/CBSE_LOGO.png')}}" style="width: 80px;">
                            </div>
                        </div>
                        <p style='text-align: center; font-size:20px; color: white; padding-left: 2%; padding-right: 2%'>
                            <span><strong>“Under the aegis of the Delhi Public School Society, New Delhi” Borbheti Naamghar Road, Rowriahjan, Opposite Haroocharai Tea Estate, P.O. Chariangia, P.S. Pulibor, Jorhat, Assam - 785006, AFF. NO.: 230177</strong></span>
                        </p>
                        <p style='text-align: center; font-size:16px; color: white'>
                            <span><strong>Ph : +91 7575950950 / +91 7575960960, Email : info@dpsjorhat.in, Website : www.dpsjorhat.in</strong></span>
                        </p>

                        <div class="container-fluid d-flex align-items-center mb-1 py-2" id="home" style="/*min-height: 90vh;*/ /*padding-bottom: 0 !important;*/">
                            <div class="container" style="margin-top: 30%">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 px-5 pl-lg-0 pb-1 pb-lg-0">
                                        <img src="{{$studentDetails['photo']}}" alt="" width="240" height="240" style="border-radius: 50%">
                                    </div>
                                    <div class="col-lg-7 text-center text-lg-left">
                                        {{--  <h1 class="display-3 text-uppercase text-primary mb-2" style="-webkit-text-stroke: 2px #ffffff;">
                                              {{$studentDetails['std_full_name']}}<br>
                                              CLASS:  {{$studentDetails['class_section']}}
                                          </h1>--}}
                                        <h2 class="font-weight-lighter text-white">
                                            {{$studentDetails['std_full_name']}}<br>
                                            <span style="font-size:24px;">CLASS:  {{$studentDetails['class_section']}}</span>
                                            <br>
                                            <span style="font-size:20px;">ADMN. NO:&nbsp;{{$studentDetails['admission_no']}}</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <span style="font-size:20px;">ROLL NO:&nbsp;{{$studentDetails['roll_number']}}</span>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--<strong style="font-size:22px; color: white; margin-bottom: 5%"> Delhi Public School, Borbheti Naamghar Road, Rowriahjan, Opposite Haroocharai Tea Estate, P.O. Chariangia, P.S. Pulibor, Jorhat, Assam - 785006</strong>--}}
                    </div>
                </div>
                <p>..........................................page break.............................................</p>
            </div>
            <div align="center">
                <div {{--class="col-lg-10"--}}>
                <div align="center" style="padding-right: 1%; padding-left: 1%">
                    <br>
                    <div class="page page-2" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                        <div align="center" style="break-after:page; /*height: 141vh*/">
                            <div style="padding-bottom: 3.5%; padding-top: 1.5%;">
                                <div class="row">
                                    <div class="col-2">
                                        <img  src="{{asset('new_UI/images/CBSE_LOGO.png')}}" style="width: 70px;">
                                    </div>
                                    <div class="col-8">
                        <span style='text-align: center; font-family: "Times New Roman", serif;font-size:13px;'>
                            <span style="font-size:32px;"><strong>{{$objSettings->inst_name}}</strong></span>
                        </span>
                                    </div>
                                    <div class="col-2">
                                        <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 108px;">
                                    </div>
                                </div>
                                <div class="col-10">
                        <span style='text-align: center; font-size:13px;'>
                            <span style="font-size:15px;"><strong>“Under the aegis of the Delhi Public School Society, New Delhi” <br>Borbheti Naamghar Road, Rowriahjan, Opposite Haroocharai Tea Estate, P.O. Chariangia, P.S. Pulibor, Jorhat, Assam - 785006, <br>AFF. NO.: 230177</strong></span>
                        </span><br>

                                    <span style='text-align: center; font-size:13px;'>
                            <span style="font-size:12px;"><strong>Ph : +91 7575950950 / +91 7575960960, Email : info@dpsjorhat.in, Website : www.dpsjorhat.in</strong></span>
                        </span><br>

                                    <span style='text-align: center; font-size:13px;'>
                            <span style="font-size:16px;"><u><strong>MARKS STATEMENT (Session 2023 - 2024)</strong></u></span>
                        </span>
                                </div>
                            </div>

                            <div class="table-responsive" style="padding: 1%">
                                <table class="table">
                                    <thead  style="padding: 1%">
                                    <tr>
                                        <th style='text-align: left; font-size:13px;'><strong>STUDENT NAME:&nbsp;</strong>{{$studentDetails['std_full_name']}}</th>
                                        <th style='text-align: left;font-size:13px;'><strong>ADMN. NO:&nbsp;</strong>{{$studentDetails['admission_no']}}<strong>&nbsp;</strong></th>
                                        <th style='text-align: left; font-size:13px;'><strong>CLASS:&nbsp;</strong>{{$ClassCode}}</th>
                                    </tr>
                                    <tr>
                                        <th style='text-align: left; font-size:13px;'><strong>FATHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['father_name']}}</th>
                                        <th style='text-align: left;font-size:13px;'><strong>BLOOD GROUP:</strong>{{$studentDetails['blood_group']}}</th>
                                        <th style='text-align: left; font-size:13px;'><strong>SECTION:&nbsp;</strong>@if($sectionCode == "section A") A @elseif($sectionCode == "section B") B @elseif($sectionCode == "section C") C @elseif($sectionCode == "section D") D @endif</th>
                                    </tr>
                                    <tr>
                                        <th style='text-align: left; font-size:13px;'><strong>MOTHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['mother_name']}}</th>
                                        <th style='text-align: left; font-size:13px;'><strong>DATE OF BIRTH:&nbsp;</strong>{{$studentDetails['dob_formated']}}</th>
                                        <th style='text-align: left;font-size:13px;'><strong>ROLL NO:&nbsp;</strong>{{$studentDetails['roll_number']}}</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                            @php $term_total    =   0;@endphp
                            <div class="tab-pane">
                                <div class="" style="padding: 1%">

                                    <div class="">
                                        <div id="demoDW" {{--class="table-responsive"--}} >
                                            <table class="table" {{--id="mytable"--}} {{--style="min-height: 75vh;"--}}>
                                                <thead class="text-center">
                                                <tr>
                                                    <th>Category <i class="fa fa-arrow-right"></i></th>
                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                        @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                        @endphp
                                                        @if($mycount>=0)
                                                            <th colspan="{{$mycount}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                                                        @endif
                                                    @endforeach

                                                    <th rowspan="2" style="background-color: #a7a7ea">
                                                    <span style="display:inline-block;">
                                                        Term Total
                                                    </span>

                                                    </th>
                                                    <th rowspan="2" style="/*background-color: #ffd9ab*/">
                                                  <span style="display:inline-block;">
                                                      Grade
                                                  </span>
                                                    </th>
                                                    @php
                                                        $gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'id' => $gp_id])->first();
                                                    @endphp
                                                    @if($gpname->name == "ANNUAL EXAM")
                                                    <th rowspan="2" >
                                                    <span style="display:inline-block;">
                                                        HY[50%]
                                                    </span>
                                                    </th>
                                                    <th rowspan="2" >
                                                    <span style="display:inline-block;">
                                                        AN[50%]
                                                    </span>

                                                    </th>
                                                    <th rowspan="2" >
                                                    <span style="display:inline-block;">
                                                        HY[50%]+AN[50%]
                                                    </span>
                                                    </th>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <th>
                                                        <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                        <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                    </th>
                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                        @php $count_ass    =   count($ass_cat->assess);@endphp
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
                                                                                <br>[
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
                                                        {{--@if($count_ass>=0)
                                                            <th>
                                                                <div class="row" style="width: 168px">
                                                                    <div class="col-12">
                                                                        <span style="display:inline-block;">
                                                                            Cat Total
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </th>
                                                        @endif--}}
                                                    @endforeach

                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                @php
                                                    $term_tot =   0;
                                                @endphp
                                                @foreach($studentSubjects as $key=>$sub)

                                                    <tr>

                                                        @if($sub->subject_type == "Core")
                                                            <th scope="row" style="background-color: navy; color:white"> {{$sub->subName}} [{{$sub->subject_type}}]</th>
                                                        @elseif($sub->subject_type == "MIL")
                                                            <th scope="row" style="background-color: #04bef6; color:white">  {{$sub->subName}} [{{$sub->subject_type}}]</th>
                                                        @elseif($sub->subject_type == "Elective")
                                                            <th scope="row" style="background-color: #fcb911; color:white"> {{$sub->subName}} [{{$sub->subject_type}}]</th>
                                                        @endif


                                                        @php

                                                            $cat_tot_check    =   0;
                                                            $term_tot_check_A   =   0;
                                                            $studentSubjects[$key]->tot =   0;
                                                        @endphp
                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                            @foreach($ass_cat->assess as $ass)
                                                                <td style="font-weight: bold; background-color:  #a1a1c8">
                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                    {{--<p>{{$grade_check[2]}}</p>--}}
                                                                    <p>
                                                                        @if($grade_check[6]==1)
                                                                            ABS
                                                                        @else
                                                                            {{$grade_check[2]}}
                                                                        @endif
                                                                    </p>
                                                                    {{--<div class="dvstock1">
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
                                                                    </div>--}}
                                                                </td>
                                                                @php $count_ass++;@endphp
                                                            @endforeach
                                                            @if($count_ass>=0)
                                                                @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                @endphp

                                                            @endif

                                                        @endforeach
                                                        <td style="background-color: #a7a7ea; font-weight: bold">
                                                            @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                            {{--<p>{{$term_tot_check[3]}}</p>
                                                            <div></div>
                                                            <hr>
                                                            <p>{{$term_tot_check_A}}</p>
                                                            <hr>
                                                            <div>{{$term_tot_check[1]}}</div>
                                                            <hr>--}}
                                                            <p>
                                                                {{--                                                            {{$term_tot_check[0]}}--{{$term_tot_check[1]}}--{{$term_tot_check[2]}}--{{$term_tot_check[3]}}--{{$term_tot_check[4]}}----}}
                                                                @php
                                                                    $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                    $term_tot   +=   $term_tot_check_A*($abiTrim/100);

                                                                    /*$studentSubjects[$key]->tot =   $term_tot_check_A*($abiTrim/100);*/
                                                                @endphp
                                                                {{--                                                            {{$term_tot_check_A*($abiTrim/100)}}--}}
                                                                {{$term_tot_check[2]}}

                                                            </p>
                                                        </td>
                                                        <td style="/*background-color: #ffd9ab*/ font-weight: bold">{{$term_tot_check[4]}}</td>
                                                            @php
                                                                $Hy_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "HALF YEARLY"])->first(['id']);
                                                                $An_gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'name' => "ANNUAL EXAM"])->first();
                                                                $gpname = \App\models\AssessmentGradings\GradePeriod::where(['acc_session_id' => $sess_id, 'id' => $gp_id])->first();
                                                                $link_sub = \App\models\AcademicProcess\AcademicLinkSubjectClass::where(['acc_session_id' => $sess_id,'subject_id' => $sub->subId,'class_id'  =>  $classid,])->first(['id']);
                                                                    $HY = \App\models\AssessmentGradings\StudentSubjectRemark::where(['link_sub_id' => $link_sub->id,'gp_id' => $Hy_gpname->id,'std_id' => $std_id,])->first();
                                                                    $AN = \App\models\AssessmentGradings\StudentSubjectRemark::where(['link_sub_id' => $link_sub->id,'gp_id' => $An_gpname->id,'std_id' => $std_id,])->first();
                                                            @endphp
                                                            @if($gpname->name == "ANNUAL EXAM")
                                                            <td style="font-weight: bold">
                                                                @if($HY<>null)
                                                                    @php $HYround = round($HY->contribution * 0.5) @endphp
                                                                    {{$HYround}}
                                                                @endif
                                                            </td>
                                                            <td style="font-weight: bold">
                                                                @if($AN<>null)
                                                                    @php $ANround = round($AN->contribution * 0.5) @endphp
                                                                    {{$ANround}}
                                                                @endif
                                                            </td>
                                                            @php $TotHy = $HYround + $ANround @endphp
                                                            <td style="font-weight: bold">{{$TotHy}}</td>

                                                            @endif
                                                    </tr>
                                                @endforeach
                                              {{--  <tr>
                                                    <td></td>
                                                    <td colspan="1" style='text-align: center;font-size:13px;'><span style="font-size:13px;"><strong>CLASS AVG:
                                                        @if($sectionGpValues)
                                                                    {{$sectionGpValues->avg_grade}}%
                                                                @else
                                                                    N/A
                                                                @endif
                                                        </strong></span></td>

                                                    <td style='text-align: center;font-size:13px;'><span style="font-size:13px;"><strong>STD AVG:
                                                        @if($studentGpValues)
                                                                    {{$studentGpValues->contribution}}%
                                                                @else
                                                                    N/A
                                                                @endif
                                                        </strong></span></td>
                                                    <td>
                                                        <strong>
                                                            Grade

                                                            @if($studentGpValues)
                                                                {{$studentGpValues->grade}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <strong>
                                                            Rank:
                                                            @if($studentGpValues)
                                                                {{$studentGpValues->position}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </strong>

                                                    </td>
                                                </tr>--}}
                                                </tbody>
                                            </table>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div {{--class="table-responsive"--}} style="padding-left: 1%; padding-right: 1%">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th style='text-align: center; font-size:11px; background-color: #7ab6ff'><strong>CLASS AVG</strong></th>

                                                                <th style='text-align: center;font-size:11px; background-color: #7ab6ff'><strong>
                                                                        @if($sectionGpValues)
                                                                            {{$sectionGpValues->avg_grade}}%
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </strong></th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div {{--class="table-responsive"--}} style="padding-left: 1%; padding-right: 1%">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th style='text-align: left; font-size:11px; width: 70%; background-color: #7ab6ff'><strong>STD AVG</strong></th>
                                                                <th style='text-align: left;font-size:11px; background-color: #7ab6ff'><strong>
                                                                        @if($studentGpValues)
                                                                            {{$studentGpValues->contribution}}%
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </strong>
                                                                </th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div {{--class="table-responsive"--}} style="padding-left: 1%; padding-right: 1%">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th style='text-align: left; font-size:11px; width: 67%; background-color: #7ab6ff'><strong>GRADE</strong></th>
                                                                <th style='text-align: left;font-size:11px; background-color: #7ab6ff'><strong>
                                                                        @if($studentGpValues)
                                                                            {{$studentGpValues->grade}}
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </strong>
                                                                </th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div {{--class="table-responsive"--}} style="padding-left: 1%; padding-right: 1%">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th style='text-align: left; font-size:11px; width: 60%; background-color: #7ab6ff'><strong>RANK</strong></th>
                                                                <th style='text-align: left;font-size:11px; background-color: #7ab6ff'><strong>
                                                                        @if($studentGpValues)
                                                                            {{$studentGpValues->position}}
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </strong>
                                                                </th>
                                                            </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page page-3" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                    <div align="center" style="break-after:page; /*height: 141vh*/">
                        <div class="box">
                            <div align="center" class="box-body"{{-- style="margin-top: 5%;"--}}>
                                <canvas id="myChart2" height="500px" style="width: 100%"></canvas>
                            </div>
                        </div>

                        <div class="box">
                            <div align="center" class="box-body" style="margin-top: 5%;">
                                <canvas id="myChart3" height="130px" style="width: 100%"></canvas>
                            </div>
                        </div>

                        <div class="table-responsive" style="padding: 1%">
                            <table class="table">
                                <tbody>
                                <tr>
                                    <td style='font-size:13px;'><span style="font-size:14px;"><strong>ATTENDANCE</strong></span></td>
                                    <td style='font-size:13px;'><span style="font-size:14px;"><strong>TOTAL PRESENT DAYS:
                                            <input type="text" class="text-center form-control field-disabled clsEnable" value="{{$stdAtt[0]}}" disabled style="" onblur="stdAttendance(this,'stdPresent')">
                                            </strong></span></td>
                                    <td style='font-size:13px;'><span style="font-size:14px;"><strong>TOTAL WORKING DAYS:
                                                <br>@if($checkSecAtt)
                                                    {{$checkSecAtt->total_work_days}}
                                                @else
                                                    N/A
                                                @endif
                                    </strong></span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="box">
                            <div align="center" class="box-body" style="margin-top: 5%;">
                                <canvas id="myChart4" height="130px" style="width: 100%"></canvas>
                            </div>
                        </div>

                        <div style="padding: 1%">
                            <div align="left" class="box-body" style="border: 2px solid black; margin-top: 5%;">
                                <p style='font-size:14px;'><strong>REMARKS OF TEACHER FOR ATTENDANCE:&nbsp;</strong></p><br>
                                <textarea name="" id="" class="text-center form-control field-disabled clsEnable" style="width: 100%" rows="2" disabled onblur="stdAttendance(this,'stdPresentComment')">{{$stdAtt[2]}}</textarea>
                            </div>
                        </div>
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page page-4" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                    <div align="center" style="break-after:page; /*height: 141vh*/">
                        <div class="row" style="margin-top: 5%; padding: 1%">
                            <div class="col-6">
                                <table>
                                    <tbody>
                                    <tr>
                                        <td colspan="4">
                                            <p style='font-size:13px;'><strong>CO-SCHOLASTIC AREAS </strong><br>(on a 5 point (A-E) grading scale)</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style='font-size:13px;'><strong>Subject</strong></td>
                                        <td style="width: 60px;font-size:13px">
                                            <strong>Marks</strong><br>
                                            <strong>(5)</strong>
                                        </td>
                                        <td style='font-size:13px;'><strong>Grade</strong></td>
                                        <td style='font-size:13px; width: 500px;'><strong>DESCRIPTIVE INDICATORS (REMARKS)</strong></td>
                                    </tr>
                                    @foreach($coscholastic as $skillCat)
                                        @foreach($skillCat->elements as $skill)
                                            <tr>
                                                {{--                                                    <td style='font-size:15px;'><h5 style="background-color: yellow">{{$skillCat->name}}</h5></td>--}}
                                                <td >{{$skill->element}}</td>
                                                <td ><input type="text" class="text-center form-control field-disabled clsEnable show" name="" id="" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled style="font-size:13px;">
                                                </td>
                                                <td ><span id="cat{{$skillCat->id}}{{$skill->id}}">{{$skill->result->result_grade}}</span></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden style="font-size:12px;">
                                                    <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                    <tr>
                                        <td colspan="4">
                                            <p style='font-size:13px;'><strong>DISCIPLINE</strong><br>(on a 5 point (A-E) grading scale)</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style='font-size:13px;'><strong>Subject</strong></td>
                                        <td>
                                            <strong>Marks</strong><br>
                                            <strong>(5)</strong>
                                        </td>
                                        <td style='font-size:13px;'><strong>Grade</strong></td>
                                    </tr>
                                    @foreach($discipline as $skillCat)
                                        @foreach($skillCat->elements as $skill)
                                            <tr>
                                                {{--                                                    <td style='font-size:15px;'><h5 style="background-color: yellow">{{$skillCat->name}}</h5></td>--}}
                                                <td >{{$skill->element}}</td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled style="font-size:13px;"></td>
                                                <td ><span id="cat{{$skillCat->id}}{{$skill->id}}">{{$skill->result->result_grade}}</span></td>
                                                <td >
                                                    <input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden style="font-size:12px;">
                                                    <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-6" style="margin-top: 3%;">
                                <div align="center" class="box-body">
                                    <canvas id="myChart5" height="500px" style="width: 100%"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="padding: 1%">
                            <table class="table">
                                <tbody>
                                <tr>
                                    <td><span style="font-size:15px;"><strong>Class Teacher's Remark</strong></span></td>
                                </tr>
                                <tr>
                                    <td colspan="2" style='font-size:14px;'>
                                        <textarea name="" id="" class="text-center form-control field-disabled clsEnable show" style="width: 100%" rows="2" hidden onblur="remarkCls(this,'clsTeacherRemark')">{{$stdGp[4]}}</textarea>
                                        <span class="text-center hide">{{$stdGp[4]}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="font-size:15px;"><strong>RESULT</strong></span><br>
                                        {{-- <span>PASS</span>--}}
                                        <select name="" id="" class="text-center form-control field-disabled clsEnable" onchange="remarkCls(this,'result')" disabled >
                                            <option value="" disabled selected>Select</option>
                                            <option @if($stdGp[5]=="pass") selected @endif value="pass">PASS</option>
                                            <option @if($stdGp[5]=="fail") selected @endif value="fail">FAIL</option>
                                        </select>
                                    </td>
                                    <td>
                                        <p><span style="font-size:15px;"><strong>
                                        <textarea name="" id="" class="text-center form-control field-disabled clsEnable show" style="width: 100%" rows="2" hidden onblur="remarkCls(this,'resultRemark')">{{$stdGp[3]}}</textarea>
                                        <span class="text-center hide" >{{$stdGp[3]}}</span>

                                            </strong></span></p>
                                        <p style='font-size:13px;'><br></p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row" style="margin-top: 6%;">
                            <div class="col-4">Sign of Class Teacher </div>
                            <div class="col-4">Sign of Exam Coordinator</div>
                            <div class="col-4">PRINCIPAL</div>
                        </div>

                        <div class="row" style="margin-top: 5%; padding: 1%">
                            <div class="col-8">
                                <span style="font-size: 10px"><strong>Grading scales for Scholastic Areas Grades are awanled on a 8 point grading scale as follows</strong></span>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <td style='font-size:13px;'><strong>MARKS RANGE</strong></td>
                                            <td style='font-size:13px;'><strong>GRADE</strong></td>
                                            <td style='font-size:13px;'><strong>MARKS RANGE</strong></td>
                                            <td style='font-size:13px;'><strong>GRADE</strong></td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td style='font-size:13px;'>
                                                <strong>91 - 100</strong><br>
                                                <strong>81 - 90</strong><br>
                                                <strong>71 - 80</strong><br>
                                                <strong>61 - 70</strong><br>

                                            </td>
                                            <td style='font-size:13px;'>
                                                <strong>A1</strong><br>
                                                <strong>A2</strong><br>
                                                <strong>B1</strong><br>
                                                <strong>B2</strong><br>
                                            </td>
                                            <td style='font-size:13px;'>
                                                <strong>51 - 60</strong><br>
                                                <strong>41 - 50</strong><br>
                                                <strong>33 - 40</strong><br>
                                                <strong>32 & Below</strong><br>
                                            </td>
                                            <td style='font-size:13px;'>
                                                <strong>C1</strong><br>
                                                <strong>C2</strong><br>
                                                <strong>D</strong><br>
                                                <strong>E (Needs Improvement)</strong><br>
                                            </td>
                                        </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-4" >
                                <span style="font-size: 10px"><strong>Co-Scholastic Areas : (3 point grading scale, A to C)</strong></span>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <td style='font-size:13px;'><strong>GRADE</strong></td>
                                            <td style='font-size:13px;'><strong>REMARKS</strong></td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td style='font-size:13px;'>
                                                <strong>A</strong><br>
                                                <strong>B</strong><br>
                                                <strong>C</strong><br>
                                            </td>
                                            <td style='font-size:13px;'>
                                                <strong>Outstanding</strong><br>
                                                <strong>Very Good</strong><br>
                                                <strong>Good</strong><br>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page page-5" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                    <div align="center" style="break-after:page;/*height: 141vh*/">
                        <h2 style="margin-top: 5%;"><strong> SKILLS REPORT</strong></h2>
                        <div class="table-responsive" style="padding: 1%">
                            <table class="table">
                                <tbody>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>STUDENT NAME:&nbsp;</strong>{{$studentDetails['std_full_name']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>ADMN. NO:&nbsp;</strong>{{$studentDetails['admission_no']}}<strong>&nbsp;</strong></th>
                                    <th style='text-align: left; font-size:13px;'><strong>CLASS:&nbsp;</strong>{{$studentDetails['class_section']}}</th>
                                </tr>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>FATHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['father_name']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>BLOOD GROUP:</strong>{{$studentDetails['blood_group']}}</th>
                                    <th style='text-align: left; font-size:13px;'><strong>SECTION:&nbsp;</strong>{{$studentDetails['class_section']}}</th>
                                </tr>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>MOTHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['mother_name']}}</th>
                                    <th style='text-align: left; font-size:13px;'><strong>DATE OF BIRTH:&nbsp;</strong>{{$studentDetails['dob_formated']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>ROLL NO:&nbsp;</strong>{{$studentDetails['roll_number']}}</th>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="table-responsive" style="padding: 1%;">
                            <table class="table" {{--style=" height: 100vh"--}}>
                                <thead>
                                <tr>
                                    <td style="font-size:15px;  width: 150px;"><strong>Categories</strong></td>
                                    <td style="font-size:15px; width: 150px;"><strong>Skill</strong></td>
                                    <td style="font-size:15px;"><strong>Marks (5)</strong></td>
                                    <td style="font-size:15px;"><strong>Grade</strong></td>
                                    <td style="font-size:15px; width: 900px;"><strong>Descriptive Indicators</strong></td>
                                </tr>
                                </thead>

                                <tbody>
                                @php $mycountelement = 0; @endphp
                                @foreach($skills as $skillCat)
                                    @php $mycount    =   count($skillCat->elements); @endphp
                                    @if($mycountelement < 3)
                                        @php $mycountelement++; @endphp
                                        <tr>
                                            <td rowspan="{{$mycount+1}}" ><b>{{$skillCat->name}}</b></td>
                                        </tr>
                                        @foreach($skillCat->elements as $skill)
                                            <tr>
                                                <td ><b>{{$skill->element}}</b></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled></td>
                                                <td ><span class="form-control" style="border: none" id="cat{{$skillCat->id}}{{$skill->id}}">{{$skill->result->result_grade}}</span></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden>
                                                    <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                </td>
                                            </tr>

                                        @endforeach
                                    @endif
                                @endforeach

                                </tbody>
                            </table>
                        </div >
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page page-6" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                    <div align="center" style="break-after:page; /*height: 141vh*/">
                        <div class="table-responsive" style="padding: 1%; margin-top: 5%">
                            <table class="table">
                                <tbody>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>STUDENT NAME:&nbsp;</strong>{{$studentDetails['std_full_name']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>ADMN. NO:&nbsp;</strong>{{$studentDetails['admission_no']}}<strong>&nbsp;</strong></th>
                                    <th style='text-align: left; font-size:13px;'><strong>CLASS:&nbsp;</strong>{{$studentDetails['class_section']}}</th>
                                </tr>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>FATHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['father_name']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>BLOOD GROUP:</strong>{{$studentDetails['blood_group']}}</th>
                                    <th style='text-align: left; font-size:13px;'><strong>SECTION:&nbsp;</strong>{{$studentDetails['class_section']}}</th>
                                </tr>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>MOTHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['mother_name']}}</th>
                                    <th style='text-align: left; font-size:13px;'><strong>DATE OF BIRTH:&nbsp;</strong>{{$studentDetails['dob_formated']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>ROLL NO:&nbsp;</strong>{{$studentDetails['roll_number']}}</th>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive" style="padding: 1%;">
                            <table class="table" {{--style=" height: 120vh"--}}>
                                <thead>
                                <tr>
                                    <td style="font-size:15px;  width: 150px;"><strong>Categories</strong></td>
                                    <td style="font-size:15px; width: 150px;"><strong>Skill</strong></td>
                                    <td style="font-size:15px;"><strong>Marks (5)</strong></td>
                                    <td style="font-size:15px;"><strong>Grade</strong></td>
                                    <td style="font-size:15px; width: 900px;"><strong>Descriptive Indicators</strong></td>
                                </tr>
                                </thead>
                                <tbody>
                                @php $mycountelement = 0; @endphp
                                @foreach($skills as $skillCat)
                                    @php $mycountelement++; @endphp
                                    @if($mycountelement > 3 && $mycountelement < 7)
                                        @php $mycount    =   count($skillCat->elements); @endphp
                                        <td rowspan="{{$mycount+1}}" ><b>{{$skillCat->name}}</b></td>

                                        @foreach($skillCat->elements as $skill)
                                            <tr>
                                                <td ><b>{{$skill->element}}</b></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled></td>
                                                <td ><span class="form-control" style="border: none" id="cat{{$skillCat->id}}{{$skill->id}}">{{$skill->result->result_grade}}</span></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden>
                                                    <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                </td>
                                            </tr>

                                        @endforeach
                                    @endif
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page page-7" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                    <div align="center" style="break-after:page; /*height: 141vh*/">
                        <div class="table-responsive" style="padding: 1%; margin-top: 5%">
                            <table class="table">
                                <tbody>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>STUDENT NAME:&nbsp;</strong>{{$studentDetails['std_full_name']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>ADMN. NO:&nbsp;</strong>{{$studentDetails['admission_no']}}<strong>&nbsp;</strong></th>
                                    <th style='text-align: left; font-size:13px;'><strong>CLASS:&nbsp;</strong>{{$studentDetails['class_section']}}</th>
                                </tr>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>FATHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['father_name']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>BLOOD GROUP:</strong>{{$studentDetails['blood_group']}}</th>
                                    <th style='text-align: left; font-size:13px;'><strong>SECTION:&nbsp;</strong>{{$studentDetails['class_section']}}</th>
                                </tr>
                                <tr>
                                    <th style='text-align: left; font-size:13px;'><strong>MOTHER&rsquo;S NAME:&nbsp;</strong>{{$studentDetails['mother_name']}}</th>
                                    <th style='text-align: left; font-size:13px;'><strong>DATE OF BIRTH:&nbsp;</strong>{{$studentDetails['dob_formated']}}</th>
                                    <th style='text-align: left;font-size:13px;'><strong>ROLL NO:&nbsp;</strong>{{$studentDetails['roll_number']}}</th>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive" style="padding: 1%;">
                            <table class="table" {{--style="height: 130vh"--}}>
                                <thead>
                                <tr>
                                    <td style="font-size:15px;  width: 150px;"><strong>Categories</strong></td>
                                    <td style="font-size:15px; width: 150px;"><strong>Skill</strong></td>
                                    <td style="font-size:15px;"><strong>Marks (5)</strong></td>
                                    <td style="font-size:15px;"><strong>Grade</strong></td>
                                    <td style="font-size:15px; width: 900px;"><strong>Descriptive Indicators</strong></td>
                                </tr>
                                </thead>
                                <tbody>
                                @php $mycountelement = 0; @endphp
                                @foreach($skills as $skillCat)
                                    @php $mycountelement++; @endphp
                                    @if($mycountelement > 6 && $mycountelement < 9)
                                        @php $mycount    =   count($skillCat->elements); @endphp
                                        <td rowspan="{{$mycount+1}}" ><b>{{$skillCat->name}}</b></td>

                                        @foreach($skillCat->elements as $skill)
                                            <tr>
                                                <td ><b>{{$skill->element}}</b></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled></td>
                                                <td ><span class="form-control" style="border: none" id="cat{{$skillCat->id}}{{$skill->id}}">{{$skill->result->result_grade}}</span></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden>
                                                    <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                </td>
                                            </tr>

                                        @endforeach
                                    @endif
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page page-8" style="width: 210mm; height: 297mm; border: 2px solid rgba(21,76,32,1);">
                    <div align="center" style="  /*height: 141vh*/">
                        <div align="center" class="box-body" {{--style="padding-top: 20%"--}}>
                            <canvas id="myChart" height="1000px" style="width: 100%"></canvas>
                            <br><br><br><br>
                        </div>
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>

                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    function loadFrame() {
        $('#btn').attr('disabled', true);
        $('#btn').text('Generating');

        html2PDF(pages, {
            jsPDF: {unit: 'pt', format: 'a4', orientation: 'Portrait'},
            margin: {top: 15, right: 15, bottom: 15, left: 15,},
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
                            $('#btn').attr('disabled', false);
                            $('#btn').html('Generated');
                            // alert('Transcript Generated');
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
    };
    window.onload = setTimeout(loadFrame, 30000  );

    window.onload = setTimeout(closeTab,  300000  );
    function closeTab() {
        window.close();
    }

    window.jsPDF = window.jspdf.jsPDF;
   const pages = document.getElementsByClassName('page');
   // var width = doc.internal.pageSize.getWidth();
   // var height = doc.internal.pageSize.getHeight();

   btn.addEventListener('click', function(){
       $('#btn').attr('disabled', true);
       $('#btn').text('Generating');

       html2PDF(pages, {
           jsPDF: {unit: 'pt', format: 'a4',},
           margin: {top: 15, right: 15, bottom: 15, left: 15,},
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
                       $('#btn').attr('disabled', false);
                       $('#btn').html('Generated');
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


   /*btn.addEventListener('click', function(){
       html2PDF(pages, {
           jsPDF: {
               format: 'a4',
           },
           imageType: 'image/jpeg',
           output: 'generated.pdf', // You can keep this as 'generated.pdf'
       }).then(function(pdf) {
           // Convert PDF blob to FormData
           const formData = new FormData();
           formData.append('pdf', pdf.output('blob'), 'generated.pdf'); // 'pdf' is the form field name

           // Send the PDF to the server
           fetch('/save-marksheet', {
               method: 'POST',
               body: formData,
           })
               .then(response => {
                   if (response.ok) {
                       // Trigger a download link from the server response (server-side renamed)
                       const a = document.createElement('a');
                       a.href = '/path/to/renamed/{{$studentDetails['std_full_name'].'_'.$studentDetails['id_no']}}.pdf'; // Update with the actual server path
                       a.download = '{{$studentDetails['std_full_name'].'_'.$studentDetails['id_no']}}.pdf'; // Specify the desired file name here
                       document.body.appendChild(a);
                       a.click();
                       document.body.removeChild(a);
                   }
               })
               .catch(error => {
                   console.error('Error sending PDF to the server:', error);
               });
       });
   });*/


   function getPDF(){

        html2canvas(document.querySelector('#printTable')).then((canvas) => {
            let base64image = canvas.toDataURL('pdf/png');
            let pdf = new jsPDF('p', 'px', [420, 2480]);
            pdf.addImage(base64image, 'PNG', 15, 15, 381 , 1110);
            pdf.addPage();
            pdf.save('marksheet.pdf');
            //  console.log(base64image);
        });

    }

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

    /* $('#printButton').click(function(event) {
         // get size of report page
         var reportPageHeight = $('#printTable').innerHeight();
         var reportPageWidth = $('#printTable').innerWidth();

         // create a new canvas object that we will populate with all other canvas objects
         var pdfCanvas = $('<canvas />').attr({
             id: "canvaspdf",
             width: reportPageWidth,
             height: reportPageHeight
         });

         // keep track canvas position
         var pdfctx = $(pdfCanvas)[0].getContext('2d');
         var pdfctxX = 0;
         var pdfctxY = 0;
         var buffer = 100;

         // for each chart.js chart
         $("canvas").each(function(index) {
             // get the chart height/width
             var canvasHeight = $(this).innerHeight();
             var canvasWidth = $(this).innerWidth();

             // draw the chart into the new canvas
             pdfctx.drawImage($(this)[0], pdfctxX, pdfctxY, canvasWidth, canvasHeight);
             pdfctxX += canvasWidth + buffer;

             // our report page is in a grid pattern so replicate that in the new canvas
             if (index % 2 === 1) {
                 pdfctxX = 0;
                 pdfctxY += canvasHeight + buffer;
             }
         });

         // create new pdf and add our new canvas as an image
         var pdf = new jsPDF('l', 'pt', [reportPageWidth, reportPageHeight]);
         pdf.addImage($(pdfCanvas)[0], 'PNG', 0, 0);

         // download the pdf
         pdf.save('filename.pdf');
     });*/

    /*window.jsPDF = window.jspdf.jsPDF;
    var docPDF = new jsPDF();
    function print(){
        var elementHTML = document.querySelector("#printTable");
        docPDF.html(elementHTML, {
            callback: function(docPDF) {
                docPDF.save('HTML Linuxhint web page.pdf');
            },
            x: 0,
            y: 0,
            width: 100,
            windowWidth: 650
        });
    }*/


    /*var labels =  ['Literacy','Numeracy',"ICT Capability",'Critical and Creative thinking(Cat1)','Critical and Creative thinking(Cat1)',"Ethical understanding",'Problem Solving','Creative Thinking(Cat2)'];
    var users =  [4,5,3,4,5,2,5,4];*/
        @php
            $phplabel1 =   [];
            $phpusers1  =   [];
                foreach($skills as $skillCat){
                    foreach($skillCat->elements as $skill){
                        $phplabel1[]  =  $skill->element;
                        $phpusers1[]  =  $skill->result->result;
                    }
                }
        @endphp
    var labels1 =  @php echo json_encode($phplabel1) @endphp;
    var users1 =  @php echo json_encode($phpusers1) @endphp;
    const data1 = {
        labels: labels1,
        datasets: [{
            label: 'Skills  ',
            //backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users1,
        }],
        /*options: {
            chartArea: {
                backgroundColor: 'rgba(25, 85, 85, 0.4)'
            }
        }*/
    };
    const config = {
        type: 'radar',
        data: data1,
        options: {
            responsive: false,
            indexAxis: 'y',
            scale: {
                min: 0,
                max: 5,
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
        }

    };
    const myChart = new Chart(
        document.getElementById('myChart'),
        config
    );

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

    var labels2 =  @php echo json_encode($phplabel2) @endphp;
    var users2 =  @php echo json_encode($phpusers2) @endphp;
    // var labels2 =  ['English','General Science',"Mathematics",'Social Science','Assamese',"Computer Science",'Subject 7','Subject 8'];
    // var users2 =  [40,50,30,94,59,72,75,44];
    const data2 = {
        labels: labels2,
        datasets: [{
            label: 'Subjects',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users2,
        }]
    };
    const config2 = {

        type: 'bar',

        data: data2,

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
            /*animation: {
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
            }*/

        },


    };
    var ctx2 = document.getElementById('myChart2').getContext('2d');
    const myChart2 = new Chart(
        ctx2,
        config2,
    );

    //3
    var labels3 =  ['Class Average','Student Percentage'];
    var users3 =  [{{$secGp[0]}},{{$stdGp[0]}}];
    const data3 = {
        labels: labels3,
        datasets: [{
            label: 'Grade',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users3,
        }]
    };
    const config3 = {
        type: 'bar',
        data: data3,
        options: {
            responsive: false,
            indexAxis: 'y',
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
        }
    };
    const myChart3 = new Chart(
        document.getElementById('myChart3'),
        config3
    );


    //4 attendance
    var labels4 =  ['Class Average','Student Percentage'];
    var users4 =  ['{{$secAtt[1]}}',{{$stdAtt[1]}}];
    const data4 = {
        labels: labels4,
        datasets: [{
            label: 'Attendance',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users4,
        }]
    };
    const config4 = {
        type: 'bar',
        data: data4,
        options: {
            responsive: false,
            indexAxis: 'y',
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
        }

    };
    const myChart4 = new Chart(
        document.getElementById('myChart4'),
        config4
    );

    //5 coscholastic & discipline
        @php
            $phplabel5 =   [];
            $phpusers5  =   [];
            $phpcolor5  =   ['#0074D9','#85144b','#F012BE','#3D9970','#AAAAAA','#FF4136'];
                foreach($coscholastic as $co){
                    foreach($co->elements as $sinEle){
                        $phplabel5[]  =  $sinEle->element;
                        $phpusers5[]  =  $sinEle->result->result;
                    }
                }
                foreach($discipline as $co){
                    foreach($co->elements as $sinEle){
                        $phplabel5[]  =  $sinEle->element;
                        $phpusers5[]  =  $sinEle->result->result;
                    }
                }
        @endphp
    var labels5 =  @php echo json_encode($phplabel5) @endphp;
    var users5 =  @php echo json_encode($phpusers5) @endphp;
    var colors5 =  @php echo json_encode($phpcolor5) @endphp;
    const data5 = {
        labels: labels5,
        datasets: [{
            label: 'Coscholastic & Discipline  ',
            backgroundColor: colors5,
            // borderColor: 'rgb(255, 99, 132)',
            data: users5,
        }]
    };
    const config5 = {
        type: 'doughnut',
        data: data5,
        options: {

            responsive: false,
            indexAxis: 'y',
            scale: {
                min: 0,
                max: 5,
                callback: function (value) { if (Number.isInteger(value)) { return value; } },
                stepSize: 1
            },
            scales: {

            },

        },
        plugins: [{
            beforeInit: function(chart, options) {
                console.log('yolo');
            },
            datalabels: {
                formatter: (value) => {
                    console.log('aa');
                    return value + '%';
                },
            },
        }],

    };

    /*Chart.Chart.pluginService.register({
        beforeDraw: function(chart) {
            if (chart.config.centerText.display !== null &&
                typeof chart.config.centerText.display !== 'undefined' &&
                chart.config.centerText.display) {
                drawTotals(chart);
            }
        },
    });*/

    /*function drawTotals(chart) {

        var width = chart.chart.width,
            height = chart.chart.height,
            ctx = chart.chart.ctx;

        ctx.restore();
        var fontSize = (height / 114).toFixed(2);
        ctx.font = fontSize + "em sans-serif";
        ctx.textBaseline = "middle";

        var text = chart.config.centerText.text,
            textX = Math.round((width - ctx.measureText(text).width) / 2),
            textY = height / 2;

        ctx.fillText(text, textX, textY);
        ctx.save();
    }*/
    const myChart5 = new Chart(
        document.getElementById('myChart5'),
        config5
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


