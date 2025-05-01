{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student GradeBook
@endsection
@section('custom-css')
{{--    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">--}}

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
            max-height: 100%;
            overflow: auto;
            font-size: 0.9vw;
        }
        #mytable{
        font-size: 0.9vw;
        }
        /* (B) STICKY HEADERS */
{{--        #mytable th {--}}
{{--            position: sticky;--}}
{{--            top: 0;--}}
{{--            z-index: 2;--}}
{{--        }--}}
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
                            <a href="javascript:void(0);" class="h3 author-name">Student Rank</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("gradings")}}" >Assessment & Grading</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Section Grade Book</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Student Rank</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="card">
                            @include('students.student_rank_navbar')
                            <div class="card-body p-6">
                                <div class=" tab-menu-heading">
                                    <div class="tabs-menu1 ">
                                        <!-- Tabs -->
                                        <ul class="nav nav-pills" role="tablist">
                                            <li class="nav-item"><a class="nav-link" href="#nav-{{$sinGP->id}}" id="nav-{{$sinGP->id}}-tab" data-bs-toggle="pill">{{$sinGP->name}}</a></li>

                                            @if($consolidate==1)
                                                <li class="nav-item"><a class="nav-link" href="#nav-conso" id="nav-conso-tab" data-bs-toggle="pill" class="active" >Consolidated</a></li>
                                                <li class="nav-item" align="right">
                                                    <a class="nav-link" href="" id="download_image" data-bs-toggle="pill">Convert to image</a></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="tab-content" id="nav-tabContent">
                                    @php $term_total    =   0;@endphp
                                    <div class="tab-pane fade show active" id="nav-{{$sinGP->id}}" role="tabpanel" aria-labelledby="nav-{{$sinGP->name}}-tab">
                                        <div class="" style="padding: 1%">
                                            <div class="row">
                                                <div class="col-6">
                                                    @if($consolidate==1)
                                                        <div class="badge badge-pill badge-success">{{$sinGP->name}}--- @if($gradePeriodTotal>0){{round(($sinGP->weight/$gradePeriodTotal)*100)}}% @endif</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="">
                                                {{--<div class="box">
                                                    <div class="row">
                                                        @foreach($gradeValues as $student)
                                                            @if($student->stu)

                                                                <div class="col-2">
                                                                    <h6 style="margin-left: 2%"><b>{{$student->grade_letter}} : {{count($student->stu)}}</b></h6>
                                                                </div>

                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>--}}
                                                <br>
                                                @if($SectionGpResult<>null)
                                                    @if($SectionGpResult->master_close == 0)
                                                        <h4 style="color: red; font-weight: bold">Master Close Required.  @if($SectionGpResult->master_close_time<>null) Last close on {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('g:i A')}} @endif </h4>
                                                    @elseif($SectionGpResult->master_close == 1)
                                                        <h6 style="color: #0abd0a; font-weight: bold">Master Close Successful @if($SectionGpResult->master_close_time<>null) on {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('d, M , Y')}} at {{Carbon\Carbon::parse($SectionGpResult->master_close_time)->format('g:i A')}} @endif </h6>
                                                    @endif
                                                @else
                                                    <h4 style="color: red; font-weight: bold">Master Close Required.</h4>
                                                @endif
                                                <div align="right">
                                                    <button class="btn btn-sm" onClick="doExport('#mytable', {type: 'excel'});" style="background-color: green; color: white"> EXCEL </button>
                                                </div>
                                                        <div id="demoDW" class="table-responsive" style="/*height: 600px;overflow: scroll;*/ margin-top: 2%; margin-bottom: 2%">
                                                            <table class="table  table-bordered table-hover nowrap margin-top-10 w-p100 clsMyTable " id="mytable">
                                                                <thead class="text-center" style="position: sticky; top: 0; z-index: 2;">
                                                                <tr>
                                                                    <th>Roll Number <i class="fa fa-arrow-down"></i></th>
                                                                    <th>Position <i class="fa fa-arrow-down"></i></th>
                                                                    <th>Subject <i class="fa fa-arrow-right"></i>
                                                                        <br> Student Name <i class="fa fa-arrow-down"></i>
                                                                    </th>
                                                                    @foreach($studentSubjects as $sub)
                                                                        @if($assess_count  <> 0)
                                                                            @php $type = substr($sub->subject_type, 0, 1); @endphp
                                                                            <th style="text-align: center; background-color: #e0e0f8">{{$sub->code}} [{{$type}}]</th>
                                                                        @endif
                                                                    @endforeach
                                                                    <th>Total</th>
                                                                    <th>Percentage</th>
                                                                    <th>Grade</th>
                                                                </tr>

                                                                </thead>
                                                                <tbody class="text-center">
                                                                @foreach($gradeValues as $student)
                                                                    @if($student->stu)
                                                                        <tr>
                                                                            <td> <span class="badge badge-lg badge-success">{{$student->grade_letter}} ({{$student->min_value}}-{{$student->max_value}}) &nbsp;[{{count($student->stu)}}]</span></td>
                                                                        </tr>

                                                                @foreach($student->stu as $std)

                                                                    @php $gp_sub_tot    =   0;
                                                                  $sub_max_point  =   0;
                                                                    @endphp
                                                                    <tr>
                                                                        <th scope="row" style="position: sticky">{{$std->student['roll_number']}}</th>
                                                                        <th scope="row" style="position: sticky">{{$std->position}}</th>
                                                                        <th scope="row" style="position: sticky">{{$std->student['std_full_name']}}</th>
                                                                        @foreach($studentSubjects as $sub)
                                                                            @php $cat_tot_check    =   0;
                                                                          $term_tot_check_A   =   0;
                                                                          $checkSubGpDetail   =   \App\Services\MyHelper::checkSubGpDetail($section_id,$sinGP->id,$sub->subId);
                                                                            @endphp

                                                                            <td style="background-color: #edecec">
                                                                                @php $term_tot_check  =   \App\Services\MyHelper::getAssTermGrade($section_id,$sub->subId,$sinGP->id,$std->student['id'],$gr_setup_id);@endphp

                                                                                <p>
                                                                                    @php $abiTrim  =   (float)trim($term_tot_check[1], '%');
                                                                          if ($checkSubGpDetail->overall_count==1){
                                                                              $gp_sub_tot += $term_tot_check_A*($abiTrim/100);
                                                                          }
                                                                                    @endphp
                                                                                    {{$term_tot_check[4]}}
                                                                                </p>

                                                                            </td>
                                                                        @endforeach
                                                                        <td>{{$std->total_secured}}/{{$std->total}}</td>
                                                                        <td>{{$std->contribution}}%</td>
                                                                        <td>{{$std->grade}}</td>
                                                                    </tr>

                                                                @endforeach
                                                                    @endif
                                                                @endforeach
                                                                </tbody>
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
            </div>
        </div>

    </div>
@endsection
@section('custom-script')
    <script  src="{{ URL::asset('/new_UI/js/academic_header.js')}}"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.esm.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.js"></script>

    <script src="{{URL::asset('new_UI/pdfmake.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/FileSaver.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/xlsx.core.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/jspdf.umd.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/tableExport.js')}}"></script>
    <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
    <script>
        $('#ass_link').removeClass("active show");
        $('#grd_setup_link').addClass("active show");

        function doExport(selector, params) {
            const options = {

                tableName: 'Table name'
            };

            jQuery.extend(true, options, params);

            $(selector).tableExport(options);
        }
    </script>
@endsection

