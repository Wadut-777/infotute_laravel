@extends('layouts_new.master')
@section('title')
    Graphs
@endsection
@section('custom-css')
    <style>

    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/assesment & grading.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grade Book</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- BASIC WIZARD -->
                <div class="col-xl-12">
                    <div class="box">
                    @include('assessment-gradings.grading_navbar_new')
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                     {{--   <div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}

                    </div>
                </div>
            </div>
            <div id="chartContainer" style="height: 370px; width: 100%;"></div>


        </div>
    </div>

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script type="text/javascript" src="https://canvasjs.com/assets/script/jquery-1.11.1.min.js"></script>
    <script type="text/javascript" src="https://cdn.canvasjs.com/jquery.canvasjs.min.js"></script>
    <script>

        window.onload = function () {

//Better to construct options first and then pass it as a parameter
            var options = {
                animationEnabled: true,
                title: {
                    text: "{{$section->code}}--{{$subject->name}}",
                    fontColor: "Peru"
                },
                axisY: {
                    tickThickness: 0,
                    lineThickness: 0,
                    valueFormatString: " ",
                    includeZero: true,
                    gridThickness: 0
                },
                axisX: {
                    tickThickness: 0,
                    lineThickness: 0,
                    labelFontSize: 18,
                    labelFontColor: "Peru"
                },
                data: [{
                    indexLabelFontSize: 26,
                    toolTipContent: "<span style=\"color:#62C9C3\">{indexLabel}:</span> <span style=\"color:#CD853F\"><strong>{y}</strong></span>",
                    indexLabelPlacement: "inside",
                    indexLabelFontColor: "white",
                    indexLabelFontWeight: 600,
                    indexLabelFontFamily: "Verdana",
                    color: "#62C9C3",
                    type: "bar",
                    dataPoints: [
                        @foreach($allStudentsGradeValues as $grade)
                        { y: {{$grade->value}}, label: "{{$grade->value}}%", indexLabel: "{{\App\Services\MyHelper::getUserDetail('student',$grade->student_id)}}" },
                        /*{ y: 25, label: "25%", indexLabel: "Dining" },
                        { y: 33, label: "33%", indexLabel: "Entertainment" },
                        { y: 36, label: "36%", indexLabel: "News" },
                        { y: 42, label: "42%", indexLabel: "Music" },
                        { y: 49, label: "49%", indexLabel: "Social Networking" },
                        { y: 50, label: "50%", indexLabel: "Maps/ Search" },
                        { y: 55, label: "55%", indexLabel: "Weather" },
                        { y: 61, label: "61%", indexLabel: "Games" }*/
                        @endforeach
                    ]
                }]
            };

            $("#chartContainer").CanvasJSChart(options);
        }
        $(document).ready(function() {

        } );




    </script>

@endsection
