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
        border: 2px solid #dedede;
        text-align: center;
        color: black;
        padding: 0 !important;
    }
    table, thead, tr, td {
        border: 2px solid #dedede;
        text-align: center;
        color: black;
        padding: 0 !important;
    }
    table, thead, tr, th {
        border: 2px solid #dedede;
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
                <input type="checkbox" class="enableEdit2">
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
                                <div {{--style="padding-bottom: 2%; padding-top: 1%;"--}}>
                                    <div class="row">
                                        <div class="col-2">
                                            <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 50px;">
                                        </div>
                                        <div class="col-8">
                                            <span style='text-align: center; font-family: "Times New Roman", serif;'>
                                                <span style="font-size:32px;"><strong>{{$objSettings->inst_name}}</strong></span>
                                                <p style="text-align:center; font-size:15px">
                                                    <span >MARKSHEET FOR {{$GP_Name}} EXAMINATION</span><br>
                                                    <span >SESSION: 2023-24</span>
                                                </p>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" {{--style="padding-top: 1%; padding-bottom: 1%"--}}>
                                    <div class="col-5">
                                        @php $name = strtoupper($studentDetails['std_full_name']) @endphp
                                        <h6>Name: {{$name}}</h6>
                                    </div>
                                    <div class="col-3">
                                        <h6>Class: {{$studentDetails['class_section']}}</h6>
                                    </div>
                                    <div class="col-3">
                                        <h6>Roll No: {{$studentDetails['roll_number']}}</h6>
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
                                                        <th style="background-color: #faa67f; font-weight: bold">Category <i class="fa fa-arrow-right"></i></th>
                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                            @php
                                                                $mycount    =   count($ass_cat->assess);

/*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                            @endphp
                                                            @if($mycount>=0)
                                                                @if($ass_cat->cat_name  == "Unit Test")
                                                                <th colspan="2" style="text-align: center; background-color: #e0e0f8; font-weight: bold">{{$ass_cat->cat_name}}</th>
                                                                @else

                                                                <th colspan="{{$mycount-1}}" style="text-align: center; background-color: #e0e0f8; font-weight: bold">{{$ass_cat->cat_name}}</th>

                                                                @endif
                                                            @endif

                                                                @if($ass_cat->cat_name == "Term Exam")
                                                                    <th rowspan="2" style="background-color: #a7a7ea; font-weight: bold">
                                                                <span style="display:inline-block;">
                                                                     AN[70%]
                                                                </span>
                                                                    </th>
                                                                @endif

                                                        @endforeach
                                                        <th rowspan="2" style="background-color: #a7a7ea; font-weight: bold; font-size: 12px">
                                                    <span style="display:inline-block;">
                                                        HY[30%]+AN[70%]<br>
                                                        Term Total[100]
                                                    </span>

                                                        </th>
                                                        <th rowspan="2" style="/*background-color: #ffd9ab*/ font-weight: bold">
                                                  <span style="display:inline-block;">
                                                      Grade
                                                  </span>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th style="font-weight: bold; background-color: #faa67f">
                                                            <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                            <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                        </th>
                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                            @foreach($ass_cat->assess as $ass)
                                                                @if($ass->ass_name <> "Practical/Oral T2")
                                                                <th style="background-color: #ffd9ab; font-weight: bold;">
                                                                    <div class="row" {{--style="width: 157px"--}}>
                                                                        <div class="text-wrap">
                                                                            @if(count($ass->max_point_arr)==1)
                                                                                @if($ass->ass_name == "HY %")
                                                                                    <span>
                                                                                {{$ass->ass_name}} [30%]
                                                                                </span>
                                                                                @else
                                                                                <span>
                                                                                {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                            </span>
                                                                                @endif
                                                                            @else
                                                                                <span>
                                                                                {{$ass->ass_name}}
                                                                                    {{--@foreach($ass->ass_name_arr as $maxKey=>$max)
                                                                                        {{$max}}
                                                                                        @if($maxKey+1!==count($ass->ass_name_arr))
                                                                                            /
                                                                                        @endif
                                                                                    @endforeach--}}
                                                                                [
                                                                                    @if($ass->ass_name=="Note Book")
                                                                                        5
                                                                                    @elseif($ass->ass_name=="Theory Exam")
                                                                                        80
                                                                                    @else
                                                                                        @foreach($ass->max_point_arr as $maxKey=>$max)
                                                                                            {{$max}}
                                                                                            @if($maxKey+1!==count($ass->max_point_arr))
                                                                                                /
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endif
                                                                                ]
                                                                            </span>
                                                                            @endif

                                                                        </div>
                                                                    </div>
                                                                </th>
                                                                @endif
                                                                @php $count_ass++;@endphp
                                                            @endforeach
                                                            @if($ass_cat->cat_name  == "Unit Test")
                                                                <th style="background-color: #ffd9ab; font-weight: bold;">10% of UT</th>
                                                            @endif
                                                        @endforeach

                                                    </tr>
                                                    </thead>
                                                    <tbody class="text-center" style="font-size: 10px">
                                                    @php
                                                        $term_tot =   0;
                                                        $gp_tot =   0;
                                                        $count_cal_sub =   0;
                                                    @endphp
                                                    @foreach($studentSubjects as $key=>$sub)
                                                        @if($sub->overall_count==1)
                                                            @if($sub->subName <> "Information Technology")
                                                            <tr>
                                                                @php  $subName = strtoupper($sub->subName);  @endphp
                                                                @if($sub->subject_type == "Core")
                                                                    <th scope="row" style="background-color: navy; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                                @elseif($sub->subject_type == "MIL")
                                                                    <th scope="row" style="background-color: #04bef6; color:white">  {{$subName}} [{{$sub->subject_type}}]</th>
                                                                @elseif($sub->subject_type == "Elective")
                                                                    <th scope="row" style="background-color: #fcb911; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                                @endif


                                                                @php

                                                                    $cat_tot_check    =   0;
                                                                    $term_tot_check_A   =   0;
                                                                    $studentSubjects[$key]->tot =   0;
                                                                      $count_cal_sub++;
                                                                      $cattotal    =   0;
                                                                @endphp
                                                                @foreach($all_grade_setup_categories as $ass_cat)
                                                                    @php $count_ass    =   count($ass_cat->assess);

                                                                    @endphp
                                                                    @foreach($ass_cat->assess as $ass)
                                                                            @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                            @if($ass_cat->cat_name  == "Unit Test")
                                                                                <td style="font-weight: bold; background-color:  #a1a1c8; font-size: 12px">
                                                                                    @if($grade_check[3]==0)
                                                                                         ABS
                                                                                    @else
                                                                                         {{$grade_check[3]}}
                                                                                    @endif

                                                                                </td>
                                                                            @endif
                                                                                @if($ass->ass_name <> "Practical/Oral T2")
                                                                        <td style="font-weight: bold; background-color:  #a1a1c8; font-size: 12px">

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
                                                                                @endif
                                                                    @endforeach

                                                                    @if($count_ass>=0)
                                                                        @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]


                                                                        @endphp
                                                                        @php $cattotal    =  $cattotal + $cat_tot_check[6];@endphp
                                                                    @if($ass_cat->cat_name == "Term Exam")
                                                                                <td style="background-color: #a7a7ea; font-weight: bold">
                                                                                    <p>{{$cattotal}}</p>
{{--                                                                                    <p>{{$cat_tot_check[6]}}</p>--}}
                                                                                </td>
                                                                            @endif
                                                                    @endif
                                                                @endforeach

                                                                <td style="background-color: #a7a7ea; font-weight: bold; font-size: 12px">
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
                                                                    @php $gp_tot +=   $term_tot_check[2]; @endphp
                                                                </td>
                                                                <td style="/*background-color: #ffd9ab*/font-weight: bold;">{{$term_tot_check[4]}}</td>
                                                            </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                   {{-- <tr>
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
                                        </div>
                                    </div>
                                </div>

                                <div id="demoDW" class="table-responsive" >
                                    <table class="table" {{--id="mytable"--}} {{--style="min-height: 75vh;"--}}>
                                        <thead class="text-center" style="font-size: 10px">
                                        <tr>
                                            <th style="background-color: #faa67f; font-weight: bold">Category <i class="fa fa-arrow-right"></i></th>
                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                @endphp
                                                @if($mycount>=0)
                                                    @if($ass_cat->cat_name  == "Unit Test")
                                                        <th colspan="2" style="text-align: center; background-color: #e0e0f8; font-weight: bold">{{$ass_cat->cat_name}}</th>
                                                    @else
                                                        <th colspan="{{$mycount-2}}" style="text-align: center; background-color: #e0e0f8; font-weight: bold">{{$ass_cat->cat_name}}</th>
                                                    @endif
                                                @endif
                                                @if($ass_cat->cat_name == "Term Exam")
                                                    <th rowspan="2" style="background-color: #a7a7ea; font-weight: bold">
                                                                <span style="display:inline-block;">
                                                                     AN[70%]
                                                                </span>
                                                    </th>
                                                @endif
                                            @endforeach
                                            <th rowspan="2" style="font-weight: bold"><span style="font-size: 12px">Total<br>(Theory + Practical)</span></th>
                                            <th rowspan="2" style="background-color: #a7a7ea; font-weight: bold; font-size: 12px">
                                                    <span style="display:inline-block;">
                                                        HY[30%]+AN[70%]<br>
                                                        Term Total[100]
                                                    </span>

                                            </th>
                                            <th rowspan="2" style="/*background-color: #ffd9ab*/ font-weight: bold">
                                                  <span style="display:inline-block;">
                                                      Grade
                                                  </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th style="background-color: #faa67f">
                                                <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                            </th>
                                            @foreach($all_grade_setup_categories as $ass_cat)
                                                @php $count_ass    =   count($ass_cat->assess);@endphp
                                                @foreach($ass_cat->assess as $ass)
                                                    @if($ass->ass_name <> "NB T2" && $ass->ass_name <> "SE T2")
                                                    <th style="background-color: #ffd9ab">
                                                        <div class="row" {{--style="width: 157px"--}}>
                                                            <div class="text-wrap">
                                                                @if(count($ass->max_point_arr)==1)
                                                                    @if($ass->ass_name == "HY %")
                                                                        <span>
                                                                                {{$ass->ass_name}} [30%]
                                                                                </span>
                                                                    @else
                                                                    <span>
                                                                                {{$ass->ass_name}} [{{$ass->max_point}}]
                                                                            </span>
                                                                    @endif
                                                                @else
                                                                    <span>
                                                                        @if($ass->ass_name=="Note Book")
                                                                            Practical
                                                                        @else
                                                                                {{$ass->ass_name}}
                                                                        @endif
                                                                                [
                                                                        @if($ass->ass_name=="Note Book")
                                                                            50
                                                                        @elseif($ass->ass_name=="Theory Exam")
                                                                            50
                                                                        @else
                                                                            @foreach($ass->max_point_arr as $maxKey=>$max)
                                                                                {{$max}}
                                                                                @if($maxKey+1!==count($ass->max_point_arr))
                                                                                    /
                                                                                @endif
                                                                            @endforeach
                                                                        @endif
                                                                                {{--@foreach($ass->max_point_arr as $maxKey=>$max)
                                                                            {{$max}}
                                                                            @if($maxKey+1!==count($ass->max_point_arr))
                                                                                /
                                                                            @endif
                                                                        @endforeach--}}
                                                                                ]
                                                                            </span>
                                                                @endif

                                                            </div>
                                                        </div>
                                                    </th>
                                                    @endif
                                                    @php $count_ass++;@endphp
                                                @endforeach
                                                @if($ass_cat->cat_name  == "Unit Test")
                                                    <th style="background-color: #ffd9ab">10% of UT</th>
                                                @endif
                                            @endforeach

                                        </tr>
                                        </thead>
                                        <tbody class="text-center" style="font-size: 10px">
                                        @php
                                            $term_tot =   0;
                                        @endphp
                                        @foreach($studentSubjects as $key=>$sub)
                                            @if($sub->overall_count==1)
                                                @if($sub->subName == "Information Technology")
                                                    <tr>
                                                        @php  $subName = strtoupper($sub->subName);  @endphp
                                                        @if($sub->subject_type == "Core")
                                                            <th scope="row" style="background-color: navy; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                        @elseif($sub->subject_type == "MIL")
                                                            <th scope="row" style="background-color: #04bef6; color:white">  {{$subName}} [{{$sub->subject_type}}]</th>
                                                        @elseif($sub->subject_type == "Elective")
                                                            <th scope="row" style="background-color: #fcb911; color:white"> {{$subName}} [{{$sub->subject_type}}]</th>
                                                        @endif


                                                        @php

                                                            $cat_tot_check    =   0;
                                                            $term_tot_check_A   =   0;
                                                            $studentSubjects[$key]->tot =   0;
                                                             $count_cal_sub++;
                                                               $cattotal    =   0;
                                                        @endphp
                                                        @foreach($all_grade_setup_categories as $ass_cat)
                                                            @php $count_ass    =   count($ass_cat->assess);@endphp
                                                            @php $total    =   0;@endphp
                                                            @foreach($ass_cat->assess as $ass)
                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                    @if($ass_cat->cat_name  == "Unit Test")
                                                                        <td style="font-weight: bold; background-color:  #a1a1c8; font-size: 12px">
                                                                            @if($grade_check[3]==0)
                                                                                ABS
                                                                            @else
                                                                                {{$grade_check[3]}}
                                                                            @endif

                                                                        </td>
                                                                    @endif
                                                                    @if($ass->ass_name <> "NB T2" && $ass->ass_name <> "SE T2")
                                                                <td style="font-weight: bold; background-color:  #a1a1c8; font-size: 12px">
                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp
                                                                    @if(is_numeric($grade_check[2]))
                                                                        @php $total    =  $total + $grade_check[2];@endphp
                                                                    @endif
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
                                                                    @endif

                                                                @php $count_ass++;@endphp
                                                            @endforeach
                                                            @if($count_ass>=0)
                                                                @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);
                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]
                                                                @endphp
                                                                @php $cattotal    =  $cattotal + $cat_tot_check[6];@endphp
                                                                    @if($ass_cat->cat_name == "Term Exam")
                                                                        <td style="background-color: #a7a7ea; font-weight: bold">
                                                                            <p>{{$cattotal}}</p>
                                                                        </td>
                                                                    @endif
                                                            @endif
                                                        @endforeach
                                                            <td  style="font-weight: bold">{{$total}}</td>
                                                            <td style="background-color: #a7a7ea; font-weight: bold; font-size: 12px">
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
                                                                @php $gp_tot +=   $term_tot_check[2]; @endphp
                                                        </td>
                                                        <td style="/*background-color: #ffd9ab*/font-weight: bold;">{{$term_tot_check[4]}}</td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row">
                                    <div class="col-3">
                                        <div class="table-responsive" style="padding-left: 1%; padding-right: 1%">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th style='text-align: left; font-size:11px; background-color: #faa67f'><strong>OVERALL MARKS:</strong></th>
                                                    <th style='text-align: left;font-size:11px; background-color: #faa67f'><strong>
                                                            {{$studentGpValues->total_secured}}/ {{$studentGpValues->total}}
{{--                                                            {{$gp_tot}} / {{$count_cal_sub*100}}--}}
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
                                                    <th style='text-align: left; font-size:11px; width: 70%; background-color: #faa67f'><strong>OVERALL PERCENTAGE:</strong></th>
                                                    <th style='text-align: left;font-size:11px; background-color: #faa67f'><strong>@if($studentGpValues)
                                                                {{$studentGpValues->contribution}}
{{--                                                                {{round(($gp_tot /($count_cal_sub*100))*100)}}--}}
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
                                                    <th style='text-align: left; font-size:11px; width: 67%; background-color: #faa67f'><strong>OVERALL GRADE:</strong></th>
                                                    <th style='text-align: left;font-size:11px; background-color: #faa67f'><strong>@if($studentGpValues)
                                                                {{$studentGpValues->grade}}
{{--                                                                {{\App\Services\MyHelper::getGradeValue($sinGP,round(($gp_tot /($count_cal_sub*100))*100))}}--}}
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
                                                   <th style='text-align: left; font-size:11px; width: 60%; background-color: #faa67f'><strong>OVERALL ATTENDANCE:</strong></th>
                                                    <th style='text-align: left;font-size:11px; background-color: #faa67f'><strong>    {{$stdAtt[0]}}/
                                                            @if($checkSecAtt)
                                                                {{$checkSecAtt->total_work_days}}
                                                            @else
                                                                N/A
                                                            @endif
                                                            [{{$stdAtt[1]}}%]   </strong></th>

                                                </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" style=" padding-left: 1%; padding-right: 1%; /*margin-top: 1%*/">
                                    <div class="col-5">
                                        <table>
                                            <tbody>
                                            <tr>
                                                <td colspan="2">
                                                    <strong>CO-SCHOLASTIC AREAS </strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='font-size:13px;'><strong>Subject</strong></td>
                                                <td style='font-size:13px;'><strong>Grade</strong></td>
                                            </tr>
                                            @foreach($coscholastic as $skillCat)
                                                @foreach($skillCat->elements as $skill)
                                                    <tr>
                                                        <td >{{$skill->element}}</td>
                                                        <td ><span id="cat{{$skillCat->id}}{{$skill->id}}">{{$skill->result->result_grade}}</span></td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-7">
                                        <div class="table-responsive" style="padding-left: 1%; padding-right: 1%; margin-top: 1% ">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th style='text-align: left; font-size:13px; width: 20%; background-color: #faa67f'><strong>REMARKS:</strong></th>
                                                    <th style='font-size:13px; background-color: #faa67f'>
                                                        <textarea name="" id="" class="text-center form-control field-disabled clsEnable show" style="width: 100%" rows="3" hidden onblur="remarkCls(this,'clsTeacherRemark')">{{$stdGp[4]}}</textarea>
                                                        <span class="text-center hide">{{$stdGp[4]}}</span>
                                                    </th>
                                                </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>

                                </div>



                                <div class="row" style="/*margin-top: 1%;*/ font-size: 12px; font-weight: bold">
                                    <div class="col-6"><br><br>Sign of Class Teacher<br> <span>Date: @if($studentGpValues)
                                                {{Carbon\Carbon::parse($sectionGpValues->marksheet_date)->format('d-m-Y')}}
                                            @else
                                                N/A
                                            @endif</span></div>
                                    <div class="col-6"><img src="{{asset("/new_UI/images/Principal Signature.jpeg")}}" style="width: 50px; height:40px" alt="logoo"><br>PRINCIPAL</div>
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

        $('.enableEdit2').change(function(){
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


