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
        padding: 0 !important;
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
                <div {{--class="col-lg-10"--}}>
                    <div align="center" style="padding-right: 1%; padding-left: 1%">
                        <br>
                        <div class="page{{$studentDetails['id']}}" style="width: 206mm; height: 295mm; border: 2px solid  black;">
                            <div align="center">
                               {{-- <div class="row">
                                    <div class="col-6">
                                        <div align="left">
                                        <h6><b>FORM NO. 30</b></h6>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div align="right">
                                            <h6><b>HSLC-2023</b></h6>
                                        </div>
                                    </div>
                                </div>--}}
                                <div style="padding-top: 0.3%;">
                                    <div class="row">
                                        <div class="col-1" style="margin-left: 2%">
                                            <img  @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 70px;">
                                        </div>
                                        <div class="col-10">
                                            <span style='text-align: center; font-family: "Times New Roman", serif;'>
                                                <span style="font-size:30px;"><strong>CRESCENT ACADEMY</strong></span>
                                               <br> <span style="font-size:20px;"><strong>UMA CHARAN BARUAH PATH, K.K BARUAH PATH</strong></span>
                                               <br> <span style="font-size:20px;"><strong>TARAJAN, JORHAT 785001</strong></span>
                                                <div class="row">
                                                    <div class="col-3">
                                                        {{--<h6><b>SL NO. : 23456</b></h6>--}}
                                                    </div>
                                                    <div class="col-6">
                                                        <h6><b>MARKS-SHEET </b></h6>
                                                    </div>
                                                    <div class="col-3">
                                                        <h6><b>Date:  @if($studentGpValues)
                                                                    {{--{{\Carbon\Carbon::parse($studentGpValues->publish_date)->format('d-m-Y')}}--}}
                                                                    {{Carbon\Carbon::parse($sectionGpValues->marksheet_date)->format('d-m-Y')}}
                                                                @else
                                                                    N/A
                                                                @endif</b></h6>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 4%">
                                    <div class="col-7" style="margin-left: 5%">
                                        <div align="left">
                                            <div class="row">
                                                <div class="col-6">
                                                    <h6><i style="font-family: Gabriola, Times, serif; font-weight: 500; font-size: 20px">Student Name <br>Father's Name{{--<br>Mother's Name--}} <br>Roll No.<br>Class-Section</i><span style="font-size: 13px"></span></h6>
                                                </div>
                                                <div class="col-6">
                                                    <span style="font-size: 13px"><b>{{$studentDetails['std_full_name']}} <br> {{$studentDetails['father_name']}} {{--<br> {{$studentDetails['mother_name']}}--}} <br> {{$studentDetails['roll_number']}} <br> {{$studentDetails['class_section']}} </b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <img src="{{$studentDetails['photo']}}" alt="" width="115" height="100" >
                                        <table>
                                            <tr>
                                                <th>{{$studentDetails['std_full_name']}}</th>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div align="left" style="margin-left: 5%; margin-top: 3%">
                                    <h6><i style="font-family: Gabriola, Times, serif; font-weight: 500; font-size: 20px">has secured marks as detailed below in the {{$GP_Name}} Examination,2023-24</i></h6>
                                </div>
                                @php $term_total    =   0;@endphp
                                <div class="tab-pane">
                                    <div class="" style="padding-left: 1%;  padding-right: 1%; margin-top: 4%">
                                        <div id="demoDW" class="table-responsive" >
                                            <table class="table" {{--id="mytable"--}} {{--style="min-height: 75vh;"--}}>
                                                <thead class="text-center">
                                               {{-- <tr>
                                                    <th>Category <i class="fa fa-arrow-right"></i></th>
                                                    @foreach($all_grade_setup_categories as $ass_cat)
                                                        @php $mycount    =   count($ass_cat->assess);
                                                                                    /*$myAssessCount  =   \App\Services\MyHelper::checkTermAssessment($ass_cat->id,$sinGP->id)*/
                                                        @endphp
                                                        @if($mycount>=0)
                                                            <th colspan="{{$mycount}}" style="text-align: center; background-color: #e0e0f8">{{$ass_cat->cat_name}}</th>
                                                        @endif
                                                    @endforeach
                                                </tr>--}}
                                                <tr>
                                                    <th>
                                                        <span>Subjects <i class="fa fa-arrow-down"></i> / </span>
                                                        <span>Assessment<i class="fa fa-arrow-right"></i></span>
                                                    </th>

                                                    <th style="background-color: #a7a7ea; width: 7%">
                                                    <span style="display:inline-block;">
                                                        FULL MARKS
                                                    </span>

                                                    </th>
                                                    <th style="background-color: #a7a7ea; width: 7%">
                                                        <span style="display:inline-block;">PASS MARKS</span>
                                                    </th>
                                                    <th style="background-color: #a7a7ea; width: 7%">
                                                        <span style="display:inline-block;">MARKS OBTAINED</span>
                                                    </th>
                                                    {{--<th style="background-color: #a7a7ea; width: 15%">
                                                        <span style="display:inline-block;">REMARKS</span>
                                                    </th>--}}
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                @php
                                                    $term_tot =   0;
                                                    $gp_tot =   0;
                                                     $count_cal_sub =   0;
                                                @endphp
                                                @php $ass_count = 0; @endphp
                                                @foreach($studentSubjects as $key=>$sub)
                                                    @if($sub->overall_count==1 && $sub->values->consider==1)
                                                        @php
                                                            $GpClsSubLk =   App\models\AssessmentGradings\GradePeriodClassSubjectLink::join('academic_link_subject_classes as alsc','alsc.id','grade_period_class_subject_links.acc_link_sub_cls_id')
                            ->where([
                                'grade_period_class_subject_links.gr_period_id' => $gp_id,
                                'grade_period_class_subject_links.section_id' => $section_id,
                                'alsc.subject_id' => $sub->subId,
                            ])->first(['grade_period_class_subject_links.pass_mark','grade_period_class_subject_links.total_mark']);
 $forth = \App\models\AcademicSession\SessionClass::where(['class_id' => $cls_id])->first();

                                                        @endphp
                                                        <tr>
                                                            @if($sub->subject_type == "Core")
                                                                <th scope="row" style="background-color: navy; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]

                                                                            <br>
                                                                            {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        <div class="row" style="width: 157px">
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
                                                                                @endforeach
                                                                            @endforeach--}}
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                        </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            @elseif($sub->subject_type == "MIL")
                                                                <th scope="row" style="background-color: #04bef6; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]

                                                                            <br>
                                                                            {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        <div class="row" style="width: 157px">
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
                                                                                @endforeach
                                                                            @endforeach--}}
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                        </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            @elseif($sub->subject_type == "Elective")

                                                                <th scope="row" style="background-color:  #fc119e; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]

                                                                            <br>
                                                                            {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        <div class="row" style="width: 157px">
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
                                                                                @endforeach
                                                                            @endforeach--}}
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                        </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            @elseif($forth->fourth <> null)
                                                                <th scope="row" style="background-color:#fcb911; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]

                                                                            <br>
                                                                            {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        <div class="row" style="width: 157px">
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
                                                                                @endforeach
                                                                            @endforeach--}}
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                        </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>


                                                            @endif
                                                            <td>
                                                                <br>
                                                                {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                    @foreach($ass_cat->assess as $ass)
                                                                        {{$ass->max_point}}<br>
                                                                    @endforeach
                                                                @endforeach
                                                                {{$GpClsSubLk->total_mark}}--}}
                                                                @foreach($sub->allAss as $ass)
                                                                    <div class="row" style="width: 157px">
                                                                        <div class="text-wrap">
                                                                        <span>
                                                                                {{$ass->max_point}}
                                                                        </span>
                                                                        </div>
                                                                    </div>

                                                                @endforeach
                                                                <div class="row" style="width: 157px">
                                                                    <div class="text-wrap">
                                                                        <strong>{{$sub->values->total}}</strong>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <br>

                                                                @foreach($sub->allAss as $ass)
                                                                    @php $ass_count = $ass_count+ $ass->pass_point; @endphp
                                                                    <div class="row" style="width: 157px">
                                                                        <div class="text-wrap">
                                                                        <span>
                                                                                {{$ass->pass_point}}
                                                                        </span>
                                                                        </div>
                                                                    </div>
                                                                  {{--  @php $ass_count++ @endphp--}}
                                                                @endforeach

                                                            </td>
                                                            <td {{--style="background-color: #a7a7ea"--}}>
                                                                <br>
                                                                @foreach($sub->allAss as $ass)

                                                                    <div class="row" style="width: 157px">
                                                                        <div class="text-wrap">
                                                                        <span>
                                                                            @if($ass->key == 1)
                                                                                ABS
                                                                            @else
                                                                                {{$ass->mark_secured}}
                                                                            @endif

                                                                        </span>
                                                                        </div>
                                                                    </div>

                                                                @endforeach
                                                                <div class="row" style="width: 157px">
                                                                    <div class="text-wrap">
                                                                        <strong>{{$sub->values->contribution}}</strong>
                                                                    </div>
                                                                </div>
                                                                {{--                                                        @php--}}

                                                                {{--                                                            $cat_tot_check    =   0;--}}
                                                                {{--                                                            $term_tot_check_A   =   0;--}}
                                                                {{--                                                            $studentSubjects[$key]->tot =   0;--}}
                                                                {{--                                                              $count_cal_sub++;--}}
                                                                {{--                                                        @endphp--}}
                                                                {{--                                                        @foreach($all_grade_setup_categories as $ass_cat)--}}
                                                                {{--                                                            @php $count_ass    =   count($ass_cat->assess);@endphp--}}
                                                                {{--                                                            @foreach($ass_cat->assess as $ass)--}}
                                                                {{--                                                                    @php $total    =   0;@endphp--}}
                                                                {{--                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp--}}

                                                                {{--                                                                    {{$grade_check[2]}}<br>--}}

                                                                {{--                                                                @php $count_ass++;@endphp--}}
                                                                {{--                                                                @endforeach--}}
                                                                {{--                                                                @if($count_ass>=0)--}}
                                                                {{--                                                                @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);--}}
                                                                {{--                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]--}}
                                                                {{--                                                                @endphp--}}

                                                                {{--                                                                @endif--}}
                                                                {{--                                                                @php $total    =  $total + $grade_check[2];@endphp--}}
                                                                {{--                                                            @endforeach--}}
                                                                {{--{{$total}}--}}
                                                                {{--                                                            @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp--}}

                                                                {{--                                                            @php--}}
                                                                {{--                                                                $abiTrim  =   (float)trim($term_tot_check[1], '%');--}}
                                                                {{--                                                                $term_tot   +=   $term_tot_check_A*($abiTrim/100);--}}

                                                                {{--                                                                /*$studentSubjects[$key]->tot =   $term_tot_check_A*($abiTrim/100);*/--}}
                                                                {{--                                                            @endphp--}}

                                                                {{--                                                            {{$term_tot_check[2]}}--}}


                                                            </td>

                                                            {{-- @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                          <td>{{$term_tot_check[4]}}</td>--}}
                                                           {{-- <td>
                                                                <br><br>
                                                                @if($sub->values->grade<>".")
                                                                    <strong>{{$sub->values->grade}}</strong>
                                                                @endif
                                                                --}}{{--                                                            {{$sub->values->result}}--}}{{--

                                                            </td>--}}

                                                        </tr>
                                                    @endif
                                                @endforeach
                                                @foreach($studentSubjects as $key=>$sub)
                                                    @if($sub->overall_count==1 && $sub->values->consider==0)
                                                        @php
                                                            $GpClsSubLk =   App\models\AssessmentGradings\GradePeriodClassSubjectLink::join('academic_link_subject_classes as alsc','alsc.id','grade_period_class_subject_links.acc_link_sub_cls_id')
                            ->where([
                                'grade_period_class_subject_links.gr_period_id' => $gp_id,
                                'grade_period_class_subject_links.section_id' => $section_id,
                                'alsc.subject_id' => $sub->subId,
                            ])->first(['grade_period_class_subject_links.pass_mark','grade_period_class_subject_links.total_mark']);

                                                        $forth = \App\models\AcademicSession\SessionClass::where(['class_id' => $cls_id])->first();

                                                        @endphp
                                                        <tr>
                                                            @if($sub->subject_type == "Core")
                                                                <th scope="row" style="background-color: navy; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]
                                                                            <br>
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                                    @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                                </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            @elseif($sub->subject_type == "MIL")
                                                                <th scope="row" style="background-color: #04bef6; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]

                                                                            <br>
                                                                            {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        <div class="row" style="width: 157px">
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
                                                                                @endforeach
                                                                            @endforeach--}}
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                        </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            @elseif($sub->subject_type == "Elective")

                                                                <th scope="row" style="background-color: #fcb911; color:white">
                                                                    <div class="row" style="">
                                                                        <div class="text-wrap">
                                                                            {{$sub->subName}} [{{$sub->subject_type}}]

                                                                            <br>
                                                                            {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                @foreach($ass_cat->assess as $ass)
                                                                                        <div class="row" style="width: 157px">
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
                                                                                @endforeach
                                                                            @endforeach--}}
                                                                            @foreach($sub->allAss as $ass)
                                                                                <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                        {{$ass->lkAssName}}
                                                                                    @else
                                                                                        {{$ass->assName}}
                                                                                    @endif
                                                                        </span>
                                                                                <br>
                                                                            @endforeach
                                                                            <span>TOTAL</span>
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            @elseif($forth->fourth <> null)
                                                                    <th scope="row" style="background-color: #fc119e; color:white">
                                                                        <div class="row" style="">
                                                                            <div class="text-wrap">
                                                                                {{$sub->subName}} [{{$sub->subject_type}}]

                                                                                <br>
                                                                                {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                                    @foreach($ass_cat->assess as $ass)
                                                                                            <div class="row" style="width: 157px">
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
                                                                                    @endforeach
                                                                                @endforeach--}}
                                                                                @foreach($sub->allAss as $ass)
                                                                                    <span style="font-size: 11px">
                                                                            @if($ass->lkAssName<>null)
                                                                                            {{$ass->lkAssName}}
                                                                                        @else
                                                                                            {{$ass->assName}}
                                                                                        @endif
                                                                        </span>
                                                                                    <br>
                                                                                @endforeach
                                                                                <span>TOTAL</span>
                                                                            </div>
                                                                        </div>
                                                                    </th>


                                                            @endif
                                                            <td>
                                                                <br>
                                                                {{--@foreach($all_grade_setup_categories as $ass_cat)
                                                                    @foreach($ass_cat->assess as $ass)
                                                                        {{$ass->max_point}}<br>
                                                                    @endforeach
                                                                @endforeach
                                                                {{$GpClsSubLk->total_mark}}--}}
                                                                @foreach($sub->allAss as $ass)
                                                                    <div class="row" style="width: 157px">
                                                                        <div class="text-wrap">
                                                                        <span>
                                                                                {{$ass->max_point}}
                                                                        </span>
                                                                        </div>
                                                                    </div>

                                                                @endforeach
                                                                <div class="row" style="width: 157px">
                                                                    <div class="text-wrap">
                                                                        <span><b>{{$sub->values->total}}</b></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <br>
                                                                @foreach($sub->allAss as $ass)
                                                                    @php $ass_count = $ass_count+ $ass->pass_point; @endphp
                                                                    <div class="row" style="width: 157px">
                                                                        <div class="text-wrap">
                                                                        <span>
                                                                                {{$ass->pass_point}}
                                                                        </span>
                                                                        </div>
                                                                    </div>

                                                                @endforeach

                                                            </td>
                                                            <td {{--style="background-color: #a7a7ea"--}}>
                                                                <br>
                                                                @foreach($sub->allAss as $ass)
                                                                    <div class="row" style="width: 157px">
                                                                        <div class="text-wrap">
                                                                        <span>
                                                                            @if($ass->key == 1)
                                                                                ABS
                                                                            @else
                                                                                {{$ass->mark_secured}}
                                                                            @endif
                                                                        </span>
                                                                        </div>
                                                                    </div>

                                                                @endforeach
                                                                <div class="row" style="width: 157px">
                                                                    <div class="text-wrap">
                                                                        <span><b>{{$sub->values->contribution}}</b></span>
                                                                    </div>
                                                                </div>
                                                                {{--                                                        @php--}}

                                                                {{--                                                            $cat_tot_check    =   0;--}}
                                                                {{--                                                            $term_tot_check_A   =   0;--}}
                                                                {{--                                                            $studentSubjects[$key]->tot =   0;--}}
                                                                {{--                                                              $count_cal_sub++;--}}
                                                                {{--                                                        @endphp--}}
                                                                {{--                                                        @foreach($all_grade_setup_categories as $ass_cat)--}}
                                                                {{--                                                            @php $count_ass    =   count($ass_cat->assess);@endphp--}}
                                                                {{--                                                            @foreach($ass_cat->assess as $ass)--}}
                                                                {{--                                                                    @php $total    =   0;@endphp--}}
                                                                {{--                                                                    @php $grade_check  =   \App\Services\MyHelper::getAssessmentGrade($section_id,$sub->subId,$ass->id,$sinGP->id,$studentDetails['id'],$gr_setup_id,$ass_cat->id,$ass_cat->id);@endphp--}}

                                                                {{--                                                                    {{$grade_check[2]}}<br>--}}

                                                                {{--                                                                @php $count_ass++;@endphp--}}
                                                                {{--                                                                @endforeach--}}
                                                                {{--                                                                @if($count_ass>=0)--}}
                                                                {{--                                                                @php $cat_tot_check  =   \App\Services\MyHelper::getAssCategoryGrade($section_id,$sub->subId,$ass_cat->id,$sinGP->id,$studentDetails['id'],$gr_setup_id);--}}
                                                                {{--                                                                                        $term_tot_check_A   +=  (float)$cat_tot_check[2]--}}
                                                                {{--                                                                @endphp--}}

                                                                {{--                                                                @endif--}}
                                                                {{--                                                                @php $total    =  $total + $grade_check[2];@endphp--}}
                                                                {{--                                                            @endforeach--}}
                                                                {{--{{$total}}--}}
                                                                {{--                                                            @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp--}}

                                                                {{--                                                            @php--}}
                                                                {{--                                                                $abiTrim  =   (float)trim($term_tot_check[1], '%');--}}
                                                                {{--                                                                $term_tot   +=   $term_tot_check_A*($abiTrim/100);--}}

                                                                {{--                                                                /*$studentSubjects[$key]->tot =   $term_tot_check_A*($abiTrim/100);*/--}}
                                                                {{--                                                            @endphp--}}

                                                                {{--                                                            {{$term_tot_check[2]}}--}}


                                                            </td>

                                                            {{-- @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$studentDetails['id'],$gr_setup_id);@endphp
                                                          <td>{{$term_tot_check[4]}}</td>--}}
                                                        {{--    <td>
                                                                <br><br>
                                                                @if($sub->values->grade<>".")
                                                                    <strong>{{$sub->values->grade}}</strong>
                                                                @endif
                                                                --}}{{--                                                            {{$sub->values->result}}--}}{{--
                                                               --}}{{-- <span>Forth</span>--}}{{--

                                                            </td>--}}

                                                        </tr>
                                                    @endif
                                                @endforeach
                                                <tr>
                                                    <th>Grand Total</th>
                                                    <td colspan="1" style='text-align: center;font-size:13px;'><span style="font-size:13px;"><strong>
                                                        @if($studentGpValues)
                                                            {{--{{$studentGpValues->total_secured}}/--}}
                                                                    {{$studentGpValues->total}}
                                                                @else
                                                                    N/A
                                                                @endif
                                                        </strong></span></td>

                                                    <td style='text-align: center;font-size:13px;'><span style="font-size:13px;"><strong><!--Percentage-->
                                                               {{-- {{$ass_count}}--}}
                                                        {{--@if($studentGpValues)
                                                                    {{$studentGpValues->contribution}}%
                                                                @else
                                                                    N/A
                                                                @endif--}}
                                                        </strong></span></td>
                                                    <td>
                                                        <strong>

                                                            @if($studentGpValues)
                                                                {{$studentGpValues->total_secured}}<br>
                                                                {{--{{$studentGpValues->grade}}--}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </strong>
                                                    </td>
                                                    {{--<td>
                                                        <strong>
                                                            Rank:
                                                            @if($studentGpValues)
                                                                {{$studentGpValues->position}}
                                                            @else
                                                                N/A
                                                            @endif
                                                            <br>
                                                            Cls Avg : {{$secGp[0]}}%
                                                        </strong>

                                                    </td>--}}
                                                </tr>
                                                <tr>
                                                    <th> Division :</th>
                                                    <th colspan="3">
                                                        @if($studentGpValues->grade=="*" || $studentGpValues->grade=="Distinction")
                                                            1st ({{$studentGpValues->grade}})
                                                        @else
                                                            {{$studentGpValues->grade}}
                                                        @endif
                                                    </th>
                                                </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4">
                                       {{-- <div align="left" style="margin-left: 2%">
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>Distinction </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>500 & above</b></div>
                                            </div>
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>Letter Marks </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>80% & above</b></div>
                                            </div>
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>STAR Marks </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>450-509</b></div>
                                            </div>
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>1st Division </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>360 & above</b></div>
                                            </div>
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>2nd Division </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>270-359</b></div>
                                            </div>
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>3rd Division </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>180-269</b></div>
                                            </div>
                                            <div class="row" style="font-size: 13px">
                                                <div class="col-5"><b>F </b></div>
                                                <div class="col-1">:</div>
                                                <div class="col-5"><b>Fail</b></div>
                                            </div>
                                        </div>--}}
                                    </div>
                                    <div class="col-2"></div>
                                    <div class="col-5" style="margin-top: 9%">
                                        {{--<h6><i style="font-family: Gabriola, Times, serif; font-weight: 500; font-size: 22px">(Nayan Jyoti Sarmah) </i></h6>--}}
                                        <h6 style="font-size: 13px"><b>Examination Management<br> Crescent Academy <br> Jorhat 785001</b></h6>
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


