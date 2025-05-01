@extends('layouts_new.master')
@section('title')
    Grade Setups
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 500px;
            background-color: white;
            color: #000000;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }

        .my-custom-scrollbar {
            position: relative;
            height: 200px;
            overflow: auto;
        }
        .table-wrapper-scroll-y {
            display: block;
        }

        .grade-text-box{
            border-radius: 4px !important; padding: 10px !important; height: 32px !important; width: 53px;border-color: #d0d7dd !important;color: #555 !important;
        }

        .text-box{
            border-radius: 4px !important; padding: 10px !important; height: 32px !important;border-color: #d0d7dd !important;color: #555 !important;
        }

        .my-full-width{
            width: 100%!important;
        }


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
                            <a href="javascript:void(0);" class="h3 author-name">Grade Setup</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">grade-setup</li>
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
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                            @include('assessment-gradings.grading_navbar_new')
                        <div class="box-body pt-0">
                            <div id="basicwizard">
{{--                                <div class="card-status bg-blue br-tr-7 br-tl-7"></div>--}}

                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <h2>Class Grade Period Transcripts</h2>
                                        <div class="table-responsive">
                                            <table id="gradeSetupTable" class="table data-table table-striped table-bordered dataTable no-footer">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th class=""><span>Sl No.</span></th>
                                                    <th class=""><span>Class</span></th>
                                                    <th class=""><span>Transcript</span></th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl = 0; @endphp
                                                @foreach($allClass as $singleClass)

                                                    <tr>
                                                        <td><span>{{ ++$sl }}</span></td>

                                                        <td><span>{{$singleClass->name}}( {{$singleClass->code}} )</span></td>
                                                        <td>

                                                            <select name="" id="" class="form-control" onchange="updateClsGpTranscript(this,'{{$singleClass->id}}')">
                                                                @php
                                                                    $value    =   $singleClass->trans;
                                                                @endphp
                                                                @include('assessment-gradings.transcript-list')
                                                            </select>
                                                        </td>
                                                    </tr>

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

@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}" type="text/javascript"></script>
    <script>

        function updateClsGpTranscript(xx,clsId) {
            var transcript  =   $(xx).val();
            var url     =   '{{route('update-cls-grade-period-transcript')}}';
            $.post(url,{
                    transcript   :   transcript,
                    gpID      :   '{{$gp_id}}',
                    clsID      :   clsId,
                    _token    :   "{{csrf_token()}}"},
                function (data){
                    if(data.status==="success"){
                        console.log("success");
                    }
                    else if(data.status==="error"){
                        console.log("error");
                        alert(response.message);
                    }
                });

        }
        $(function() {
            $('#ass_link').removeClass("active show");
            $('#grd_setup_link').addClass("active show");



            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

        });
    </script>
@endsection
