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
                <div class="page{{$studentDetails['id']}} page-1" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
                    <div class="text-center" style="break-after:page; padding-top: 4%">
                        <div class="row">
                            <div class="col-2">
                                <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 80px;">
                            </div>
                            <div class="col-8">
                        <span style="font-size:20px; color: rgba(21,76,32,1)"><strong style="font-size:42px; ">THE SCHOLAR SCHOOL</strong></span><br>
                                <span><strong style="font-size: 16px">(Under the Aegis of Human Welfare Foundation, New Delhi)</strong><br><strong style="font-size: 15px; color:blue">Satgaon, Ambari, Guwahati, Assam, Pin-781171</strong><br>
                                <strong style="font-size: 12px; color:blue">Mail: scholarschoolguwahati@gmail.com, Web: www.thescholarschool.in</strong><br>
                                <strong style="font-size: 15px">Affiliated to CBSE, New Delhi</strong><br>
                                <strong style="font-size: 15px">Affiliation No. 230319</strong></span><br>

                            </div>
                            <div class="col-2">
                                {{--<img  src="{{asset('new_UI/images/CBSE_LOGO.png')}}" style="width: 80px;">--}}
                                <img  src="{{asset('new_UI/images/vision.jpeg')}}" style="width: 90px; height: 60px">
                            </div>
                        </div>

                        <div class="container-fluid d-flex align-items-center mb-1 py-2" id="home">
                            <div class="container" style="margin-top: 12%">
                                <div class="row align-items-center">
                                   {{-- <div class="col-lg-6 px-5 pl-lg-0 pb-1 pb-lg-0">
                                        <img src="{{$studentDetails['photo']}}" alt="" width="130" height="140">
                                    </div>--}}
                                    <div class="col-lg-12 px-5 pl-lg-0 pb-1 pb-lg-0">

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div align="center" style="margin-top: 15%">
                            <div class="col-lg-8 text-center text-lg-left">
                                <span style=' font-size:30px; margin-top: 5%'>
                                    <strong>STUDENT PROFILE</strong>
                                </span>
                            </div>

                        </div>
                        <div class="row" style="margin-top: 10%;">
                            <div align="right" class="col-4">
                                <img src="{{$studentDetails['photo']}}" alt="" width="150" height="160">
                            </div>
                            <div class="col-8">
                                <div class="row">
                                    {{--<div class="col-4">
                                        <h5>Name of the Student: &nbsp;</h5>
                                    </div>--}}
                                    <div align="left" class="col-12">
                                        <h4>{{$studentDetails['std_full_name']}}</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div align="left" class="col-12">
                                        <h6>Class: &nbsp;{{$studentDetails['class_name']}} &nbsp;&nbsp;Section: &nbsp;{{$studentDetails['section_name']}} &nbsp;&nbsp; Roll No: &nbsp;&nbsp;&nbsp;&nbsp;{{$studentDetails['roll_number']}}</h6>
                                    </div>
                                   {{-- <div align="left" class="col-5">
                                        <h6></h6>
                                    </div>--}}
                                </div>
                                <div class="row">
                                    <div align="left" class="col-12">
                                        <h6>Date of Birth: &nbsp; {{$studentDetails['dob_formated']}} </h6>
                                    </div>
                                    {{--<div align="left" class="col-6">
                                        <h6></h6>
                                    </div>--}}
                                </div>
                                <div class="row">
                                    <div align="left" class="col-12">
                                        <h6>Mother's Name: &nbsp; {{$studentDetails['mother_name']}}</h6>
                                    </div>
                                    {{--<div align="left" class="col-6">
                                        <h6></h6>
                                    </div>--}}
                                </div>
                                <div class="row">
                                    <div align="left" class="col-12">
                                        <h6>Father's Name: &nbsp; {{$studentDetails['father_name']}}</h6>
                                    </div>
                                   {{-- <div align="left" class="col-6">
                                        <h6></h6>
                                    </div>--}}
                                </div>
                                <div class="row">
                                    <div align="left" class="col-12">
                                        <h6>Session: &nbsp; 2024-25</h6>
                                    </div>
                                    {{--<div align="left" class="col-6">
                                        <h6></h6>
                                    </div>--}}
                                </div>
                            </div>
                        </div>

                        {{--<div align="left" style="margin-top: 10%; margin-left: 4%">
                            <h3>ATTENDANCE:</h3>
                        </div>--}}

                        {{--<div class="table-responsive" style="padding: 1%">
                            <table class="table">
                                <thead>
                                <tr style="">
                                    <th style='text-align: left; font-size:13px;background-color:  #72a5ef'></th>
                                    @foreach($all_grade_setup_categories as $ass_cat)
                                        @php $count_ass    =   count($ass_cat->assess);@endphp
                                        @foreach($ass_cat->assess as $ass)
                                            @if($count_ass>=0)
                                                <th colspan="{{$count_ass}}" style='text-align: left;font-size:15px;background-color:  #72a5ef'>{{$ass->ass_name}}</th>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </tr>
                                </thead>

                                <tbody>
                                <tr>
                                    <th style='text-align: left; font-size:15px;background-color: #a7c7f5'>Total Attendance of the Student</th>
                                    @foreach($all_grade_setup_categories as $ass_cat)
                                        @foreach($ass_cat->assess as $ass)
                                            <td style='text-align: left;font-size:15px;background-color:  #a7c7f5'></td>
                                        @endforeach
                                    @endforeach
                                    </tr>
                                <tr>
                                    <th style='text-align: left; font-size:15px;background-color: #a7c7f5'>Total Working Day</th>
                                    @foreach($all_grade_setup_categories as $ass_cat)
                                        @foreach($ass_cat->assess as $ass)
                                            <td style='text-align: left;font-size:15px;background-color:  #a7c7f5'></td>
                                        @endforeach
                                    @endforeach
                                </tr>
                                </tbody>
                            </table>
                        </div>--}}

                    </div>
                </div>
                <p>..........................................page break.............................................</p>
            </div>
            <div align="center">
                <div {{--class="col-lg-10"--}}>
                <div align="center" style="padding-right: 1%; padding-left: 1%">
                    <br>
                    <div class="page{{$studentDetails['id']}} page-2" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
                        <div align="center" style="break-after:page; /*height: 141vh*/">
                            <div style="padding-bottom: 3.5%; padding-top: 1.5%;">
                                <div class="row">
                                    <div class="col-2">
                                        <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 80px;">
                                    </div>
                                    <div class="col-8">
                                        <span style="font-size:20px; color: rgba(21,76,32,1)"><strong style="font-size:42px; ">THE SCHOLAR SCHOOL</strong></span><br>
                                        <span><strong style="font-size: 16px">(Under the Aegis of Human Welfare Foundation, New Delhi)</strong><br><strong style="font-size: 15px; color:blue">Satgaon, Ambari, Guwahati, Assam, Pin-781171</strong><br>
                                <strong style="font-size: 12px; color:blue">Mail: scholarschoolguwahati@gmail.com, Web: www.thescholarschool.in</strong><br>
                                <strong style="font-size: 15px">Affiliated to CBSE, New Delhi</strong><br>
                                <strong style="font-size: 15px">Affiliation No. 230319</strong></span><br>

                                    </div>
                                    <div class="col-2">
                                        <img  src="{{asset('new_UI/images/CBSE_LOGO.png')}}" style="width: 80px;">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive" style="padding: 1%">
                                <table class="table">
                                    <thead  style="padding: 1%">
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
                                    </thead>
                                </table>
                            </div>
                            @php $term_total    =   0;@endphp
                            <div class="tab-pane">
                                <div class="" style="padding: 1%">

                                    <div class="">
                                        <div id="demoDW" class="table-responsive" >
                                            <table class="table" {{--id="mytable"--}} {{--style="min-height: 75vh;"--}}>
                                                <thead class="text-center">
                                                <tr>
                                                    <th style="background-color: #e0e0f8">Category <i class="fa fa-arrow-right"></i></th>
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
                                                    <th rowspan="2" style="background-color: #9cf683">
                                                  <span style="display:inline-block;">
                                                      Grade
                                                  </span>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th style="background-color: #e0e0f8">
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
                                                        <td style="background-color: #a7a7ea">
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
                                                        <td style="background-color: #9cf683">{{$term_tot_check[4]}}</td>
                                                    </tr>
                                                @endforeach
                                                {{--<tr>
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
                                        </div>
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="table-responsive" style="padding-left: 1%; padding-right: 1%">
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            <th style='text-align: center; font-size:11px; background-color: #faa67f'><strong>CLASS AVG:</strong></th>

                                                            <th style='text-align: center;font-size:11px; background-color: #faa67f'><strong>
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
                                                <div class="table-responsive" style="padding-left: 1%; padding-right: 1%">
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            <th style='text-align: left; font-size:11px; width: 60%; background-color: #faa67f'><strong>STD AVG:</strong></th>
                                                            <th style='text-align: left;font-size:11px; background-color: #faa67f'><strong>@if($studentGpValues)
                                                                        {{$studentGpValues->contribution}}

                                                                        {{--                                                                {{round(($studentGpValues->total_secured /($count_cal_sub*100))*100)}}--}}
                                                                        %
                                                                    @else
                                                                        N/A
                                                                    @endif</strong></th>
                                                        </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="table-responsive" style="padding-left: 1%; padding-right: 1%">
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            <th style='text-align: left; font-size:11px; width: 67%; background-color: #faa67f'><strong>GRADE:</strong></th>
                                                            <th style='text-align: left;font-size:11px; background-color: #faa67f'><strong>@if($studentGpValues)
                                                                        {{$studentGpValues->grade}}

                                                                        {{--                                                                {{\App\Services\MyHelper::getGradeValue($sinGP,round(($studentGpValues->total_secured /($count_cal_sub*100))*100))}}--}}
                                                                    @else
                                                                        N/A
                                                                    @endif</strong></th>
                                                        </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="table-responsive" style="padding-left: 1%; padding-right: 1%">
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            <th style='text-align: left; font-size:11px; width: 60%; background-color: #faa67f'><strong>RANK:</strong></th>
                                                            <th style='text-align: left;font-size:11px; background-color: #faa67f'>
                                                                <strong>
                                                                    @if($studentGpValues)
                                                                        {{$studentGpValues->position}}
                                                                    @else
                                                                        N/A
                                                                    @endif</strong>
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
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page{{$studentDetails['id']}} page-3" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
                    <div align="center" style="break-after:page; /*height: 141vh*/">
                        <div class="box">
                            <div align="center" class="box-body"{{-- style="margin-top: 5%;"--}}>
                                <canvas id="myChart2{{$studentDetails['id']}}" height="500px" style="width: 100%"></canvas>
                            </div>
                        </div>

                        <div class="box">
                            <div align="center" class="box-body" style="margin-top: 2%;">
                                <canvas id="myChart3{{$studentDetails['id']}}" height="130px" style="width: 100%"></canvas>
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
                                <canvas id="myChart4{{$studentDetails['id']}}" height="130px" style="width: 100%"></canvas>
                            </div>
                        </div>

                        <div style="padding: 1%">
                            <div align="left" class="box-body" style="border: 2px solid black; margin-top: 2%;">
                                <p style='font-size:14px;'><strong>REMARKS OF TEACHER FOR ATTENDANCE:&nbsp;</strong></p><br>
                                <textarea name="" id="" class="text-center form-control field-disabled clsEnable" style="width: 100%" rows="2" disabled onblur="stdAttendance(this,'stdPresentComment')">{{$stdAtt[2]}}</textarea>
                            </div>
                        </div>
                    </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                   {{-- <div class="page page-4" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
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
                                                --}}{{--                                                    <td style='font-size:15px;'><h5 style="background-color: yellow">{{$skillCat->name}}</h5></td>--}}{{--
                                                <td >{{$skill->element}}</td>
                                                <td ><input type="text" class="text-center form-control field-disabled clsEnable show" name="" id="" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled>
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
                                                --}}{{--                                                    <td style='font-size:15px;'><h5 style="background-color: yellow">{{$skillCat->name}}</h5></td>--}}{{--
                                                <td >{{$skill->element}}</td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skillCat->id}}{{$skill->id}}')" disabled></td>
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
                                        --}}{{-- <span>PASS</span>--}}{{--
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
                    </div>--}}
                    <div class="page{{$studentDetails['id']}} page-4" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
                        <div align="center" style="break-after:page; /*height: 141vh*/">
                            <div class="table-responsive" style="margin-top: 5%; padding: 1%">
                                @php $allSkillscountt = 0; @endphp
                                @foreach($allSkills as $skills)
                                    @if($allSkillscountt < 3)
                                        @php $allSkillscountt++; @endphp
                                    @php $mycount    =   count($skills->elements); @endphp
                                    <b>{{$skills->type}}</b>
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th colspan="4">
                                                <p style='font-size:13px;'><strong>{{$skills->name}}</strong></p>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th style='font-size:13px; width: 35%'><strong>Subject</strong></th>
                                            <th style="width: 60px;font-size:13px">
                                                <strong>Marks(5)</strong>
                                            </th>
                                            <th style='font-size:13px;'><strong>Grade</strong></th>
                                            <th style='font-size:13px; width: 500px;'><strong>DESCRIPTIVE INDICATORS (REMARKS)</strong></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($skills->elements as $skill)
                                            @if($skill->result->result_grade <> "")
                                            <tr>
                                                <td >{{$skill->element}}</td>
                                                <td ><input type="text" class="text-center form-control field-disabled clsEnable show" name="" id="" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skills->id}}{{$skill->id}}')" disabled></td>
                                                <td ><input type="text" class="text-center form-control" value="{{$skill->result->result_grade}}" id="cat{{$skills->id}}{{$skill->id}}" disabled></td>
                                                <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden style="font-size:12px;">
                                                    <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                        </tbody>
                                    </table>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <p>..........................................page break.............................................</p>
                    <br>

                    <div class="page{{$studentDetails['id']}} page-5" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
                        <div align="center" style="break-after:page; /*height: 141vh*/">
                            <div class="table-responsive" style="margin-top: 5%; padding: 1%">
                                @php $allSkillscountt = 0; @endphp
                                @foreach($allSkills as $skills)
                                    @php $allSkillscountt++; @endphp
                                @if($allSkillscountt > 3)
                                        @php $mycount    =   count($skills->elements); @endphp
                                        <b>{{$skills->type}}</b>
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th colspan="4">
                                                    <p style='font-size:13px;'><strong>{{$skills->name}}</strong></p>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style='font-size:13px; width: 35%'><strong>Subject</strong></th>
                                                <th style="width: 60px;font-size:13px">
                                                    <strong>Marks(5)</strong>
                                                </th>
                                                <th style='font-size:13px;'><strong>Grade</strong></th>
                                                <th style='font-size:13px; width: 500px;'><strong>DESCRIPTIVE INDICATORS (REMARKS)</strong></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($skills->elements as $skill)
                                                @if($skill->result->result_grade <> "")
                                                <tr>
                                                    <td >{{$skill->element}}</td>
                                                    <td ><input type="text" class="text-center form-control field-disabled clsEnable show" name="" id="" value="{{$skill->result->result}}" onblur="updateData(this,'category','{{$skill->id}}','grade','cat{{$skills->id}}{{$skill->id}}')" disabled>
                                                    </td>
                                                    <td ><input type="text" class="text-center form-control" value="{{$skill->result->result_grade}}" id="cat{{$skills->id}}{{$skill->id}}" disabled></td>
                                                    <td ><input type="text" name="" id="" class="text-center form-control field-disabled clsEnable show" value="{{$skill->result->comment}}" onblur="updateData(this,'category','{{$skill->id}}','comment')" hidden style="font-size:12px;">
                                                        <span class="text-center hide"  style="font-size:12px;">{{$skill->result->comment}}</span>
                                                    </td>
                                                </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                @endforeach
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
                                            {{--<select name="" id="" class="text-center form-control field-disabled clsEnable" onchange="remarkCls(this,'result')" disabled >
                                                <option value="" disabled selected>Select</option>
                                                <option @if($stdGp[5]=="pass") selected @endif value="pass">PASS</option>
                                                <option @if($stdGp[5]=="fail") selected @endif value="fail">FAIL</option>
                                            </select>--}}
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
                                    <span style="font-size: 10px"><strong>Grading scales for Scholastic Areas Grades are awanled on a 9 point grading scale as follows</strong></span>
                                    <div class="table-responsive" style="margin-top: 6%">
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
                                    <span style="font-size: 10px"><strong>Co-Scholastic Areas : (5 point grading scale, A to E)</strong></span>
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
                                                    <strong>D</strong><br>
                                                    <strong>E</strong><br>
                                                </td>
                                                <td style='font-size:13px;'>
                                                    <strong>Outstanding</strong><br>
                                                    <strong>Very Good</strong><br>
                                                    <strong>Good</strong><br>
                                                    <strong>Average</strong><br>
                                                    <strong>Bad</strong><br>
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

                   {{-- <div class="page page-5" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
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
                            <table class="table" --}}{{--style=" height: 100vh"--}}{{-->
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

                    <div class="page page-6" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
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
                            <table class="table" --}}{{--style=" height: 120vh"--}}{{-->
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

                    <div class="page page-7" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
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
                            <table class="table" --}}{{--style="height: 130vh"--}}{{-->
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

                    <div class="page page-8" style="width: 210mm; height: 297mm; border: 35px solid rgba(21,76,32,1);">
                    <div align="center" style="  /*height: 141vh*/">
                        <div align="center" class="box-body" --}}{{--style="padding-top: 20%"--}}{{-->
                            <canvas id="myChart" height="1000px" style="width: 100%"></canvas>
                            <br><br><br><br>
                        </div>
                    </div>
                    </div>--}}
                    {{--<p>..........................................page break.............................................</p>--}}

                </div>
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
    // var labels2 =  ['English','General Science',"Mathematics",'Social Science','Assamese',"Computer Science",'Subject 7','Subject 8'];
    // var users2 =  [40,50,30,94,59,72,75,44];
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
    var ctx2{{$studentDetails['id']}} = document.getElementById('myChart2'+'{{$studentDetails['id']}}').getContext('2d');
    const myChart2{{$studentDetails['id']}} = new Chart(
        ctx2{{$studentDetails['id']}},
        config2{{$studentDetails['id']}},
    );

    //3
    var labels3{{$studentDetails['id']}} =  ['Class Average','Student Percentage'];
    var users3{{$studentDetails['id']}} =  [{{$secGp[0]}},{{$stdGp[0]}}];
    const data3{{$studentDetails['id']}} = {
        labels: labels3{{$studentDetails['id']}},
        datasets: [{
            label: 'Grade',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users3{{$studentDetails['id']}},
        }]
    };
    const config3{{$studentDetails['id']}} = {
        type: 'bar',
        data: data3{{$studentDetails['id']}},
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
    const myChart3{{$studentDetails['id']}} = new Chart(
        document.getElementById('myChart3'+'{{$studentDetails['id']}}'),
        config3{{$studentDetails['id']}}
    );


    //4 attendance
    var labels4{{$studentDetails['id']}} =  ['Class Average','Student Percentage'];
    var users4{{$studentDetails['id']}} =  ['{{$secAtt[1]}}',{{$stdAtt[1]}}];
    const data4{{$studentDetails['id']}} = {
        labels: labels4{{$studentDetails['id']}},
        datasets: [{
            label: 'Attendance',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: users4{{$studentDetails['id']}},
        }]
    };
    const config4{{$studentDetails['id']}} = {
        type: 'bar',
        data: data4{{$studentDetails['id']}},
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
    const myChart4{{$studentDetails['id']}} = new Chart(
        document.getElementById('myChart4'+'{{$studentDetails['id']}}'),
        config4{{$studentDetails['id']}}
    );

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


