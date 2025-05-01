{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student GradeBook
@endsection
@section('custom-css')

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
                            @include('students.student_rank_classwise_navbar')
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
                                              {{--  <div class="box">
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

                                                <div align="right">
                                                    <button id="btn" class="btn" style="background-color: green; color: white; margin-bottom: 5%">Print</button>
                                                </div>
                                                <div align="center">
                                                    <div class="page page-2" style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black">
                                                         <span style="font-size:25px;"><strong>{{$objSettings->inst_name}}</strong>
                        </span>
                                                        @php
                                                            $class = \App\models\Clas::where(['id' => $classId])->first();
                                                            $section = \App\models\Section::where(['classid' => $class->id])->get();
                                                        @endphp
                                                        <h4>{{$class->name}}</h4>
                                                        @foreach($section as $sec)
                                                           <span style="font-size: 14px"><strong>{{$sec->name}}</strong></span>
                                                        @endforeach
                                                        <div align="left">
                                                        @foreach($gradeValues as $student)
                                                            @if($student->stu)
                                                                <div>
                                                                    <br>
                                                                    <span class="badge badge-lg badge-success">{{$student->grade_letter}}({{$student->min_value}}-{{$student->max_value}}) &nbsp;[{{count($student->stu)}}]</span></div><br>
                                                                @foreach($student->stu as $std)
                                                                    <span style="margin-left: 2%">{{$std['roll_number']}}</span>
                                                                @endforeach

                                                            @endif
                                                        @endforeach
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

    </div>
@endsection
@section('custom-script')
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
    <script>
        $('#ass_link').removeClass("active show");
        $('#rank_rollno_classwise').addClass("active show");

        let page = document.getElementsByClassName('page');

        btn.addEventListener('click', function(){
            console.log('aaaa');
            html2PDF(page, {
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
            });
        });
    </script>
@endsection

