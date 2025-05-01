@extends('layouts_new.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <style>

        .tag {
            font-size: 12px;
            padding: 1px 7px;
        }
        .bootstrap-tagsinput .tag {
            margin-right: 2px;
            color: white;
            margin-top: 6px;
        }

        .bootstrap-tagsinput {
            background-color: #fff;
            border: 1px solid #e3ebf3;
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0);
            display: block;
            padding: 4px 6px;
            color: #555;
            vertical-align: middle;
            border-radius: 4px;
            max-width: 100%;
            line-height: 28px;
            cursor: text;
        }

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }
/*
        .modal{
            margin-top: 14%;
            !*padding: 20px;*!
            !*width: 90%;*!
        }*/
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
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
                            <a href="javascript:void(0);" class="h3 author-name">Training & Placement Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Training & Placement Management</a></li>
                                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('get-manage-placement')}}">Manage Placement</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Job Applicants</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Applicant List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div style="margin-bottom: 10px">
{{--                                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#addJobPost">Add Job Post</button>--}}
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                    <thead class="bg-secondary" style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-15p">Student Name</th>
                                                        <th class="wd-15p">Email</th>
                                                        <th class="wd-15p">Phone</th>
                                                        <th class="wd-15p">Class</th>
                                                        <th class="wd-15p">Resume</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-15p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($jobApplicant as $app)
                                                        <tr>
                                                            @php
                                                                $std = App\Services\MyHelper::getUserDetail('student',$app->student_id);
                                                                $detail = App\Services\MyHelper::singleUserDetail($app->student_id,'student')
                                                            @endphp
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td id="tName{{$app->id}}">{{$detail['first_name']}} {{$detail['last_name']}}</td>
                                                            <td id="tName{{$app->id}}">{{$detail['email']}}</td>
                                                            <td id="tName{{$app->id}}">{{$detail['phone']}}</td>
                                                            <td id="tName{{$app->id}}">{{$detail['class']}}</td>
                                                            <td>
                                                                <a class="tooltip--triangle" href="\.\storage\Students\resume\{{$app->file}}" data-tooltip="download resume" download >
                                                                    <i class="fa fa-download" style="color: #129abb"></i>
                                                                </a>&nbsp;
{{--                                                                <a href="http://example.com/files/myfile.pdf" target="_blank" download>Download</a>--}}
{{--                                                                <a class="btn btn-primary" href=public\storage\students\resume\{{$app->file}}" download>--}}
{{--                                                                    Download--}}
{{--                                                                </a>--}}
{{--                                                                <img src="\public\storage\students\resume\{{$app->file}}" target="_blank">--}}
                                                            </td>
                                                            <td id="job{{$app->id}}">{{$app->job_status}}</td>
                                                            <td>
                                                                <a class="tooltip--triangle" data-tooltip="applicant details" onclick="details({{$app->id}})" data-toggle="modal" data-target="#detailsModal">
                                                                    <i class="fa fa-user" style="color: #129abb"></i>
                                                                </a>&nbsp;
{{--                                                                <button class="btn btn-info" onclick="details({{$app->id}})" data-toggle="modal" data-target="#detailsModal">Details</button>--}}
                                                                <a class="tooltip--triangle" data-tooltip="view feedback" id="deletePub" data-toggle="modal" onclick="feedback({{$app->student_id}})" data-target="#feedbackModal">
                                                                    <i class="fa fa-wechat" style="color: #c41fe0"></i>
                                                                </a>&nbsp;
{{--                                                                <button  class="btn btn-primary" id="deletePub" data-toggle="modal" onclick="feedback({{$app->student_id}})" data-target="#feedbackModal">view feedback</button>--}}
                                                                @if($app->interview_status == "accepted")
                                                                    <a href="{{route('get-applicant-interview',$app->id)}}" class="tooltip--triangle" data-tooltip="interview details">
                                                                        <i class="mdi mdi-account-multiple" style="font-size: 17px;color: #f7970b;"></i>
                                                                    </a>&nbsp;
                                                                @endif
                                                                <a class="tooltip--triangle" data-tooltip="accept applicant" id="accept" onclick="status({{$app->id}},'accepted')">
                                                                    <i class="fa fa-check" aria-hidden="true" style="color: green"></i>
                                                                </a>&nbsp;
                                                                <a class="tooltip--triangle" data-tooltip="reject applicant" id="reject" onclick="status({{$app->id}},'rejected')">
                                                                    <i class="fa fa-times" aria-hidden="true" style="color: red"></i>
                                                                </a>&nbsp;
{{--                                                                <button  class="btn btn-info" id="accept" onclick="status({{$app->id}},'accepted')"><i class="fa fa-check" aria-hidden="true"></i></button>--}}
{{--                                                                <button  class="btn btn-danger" id="reject" onclick="status({{$app->id}},'rejected')"><i class="fa fa-times" aria-hidden="true"></i></button>--}}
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
    </div>


    <!--student details-->
    <div id="detailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Student Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('post-enroll-training') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="trainingId" id="tId">

                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Student Name</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="sfname"></span>&nbsp;<span id="slname"></span></div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Email</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="semail"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Phone</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="sphone"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Department</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="sDept"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Section</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="sSection"></span></div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <!--feedback-->
    <div id="feedbackModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Feedback</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('post-enroll-training') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="trainingId" id="tId" >
                    <div id="feed">

                    </div>

                </form>
            </div>
        </div>
    </div>


@endsection

@section('custom-script')

    <script src="{{URL::asset('static1/js/bootstrap-tagsinput.js')}}"></script>


    <script>

        function feedback(sId)
        {
            let id = sId;
            axios({
                method: 'get',
                url: "{{route('display-job-feedback')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#feed').empty();

                    var i = 1;

                    $.each(response.data.feedbackObj, function (index, speObj) {
                        $('#feed').append('<div class="row">' +
                            '<div class="col-12">' +
                            '<p>' + i + '.&nbsp;' + speObj.question + '</p>' +
                            '<p style="padding-left: 18px">'+ speObj.option + '</p>' +
                            '</div>' +
                            '</div>' +
                            '<div style="border: 0;border-top: 1px solid #e3ebf3;padding-bottom: 10px">' +
                            '</div>'
                        );
                        i++;
                    });

                    $.each(response.data.feedbackDes, function (index, speObj) {
                        $('#feed').append('<div class="row">' +
                            '<div class="col-12">' +
                            '<p>' + i + '.&nbsp;' + speObj.question + '</p>' +
                            '<p style="padding-left: 18px">'+ speObj.description + '</p>' +
                            '</div>' +
                            '</div>' +
                            '<div style="border: 0;border-top: 1px solid #e3ebf3;padding-bottom: 10px">' +
                            '</div>'
                        );
                        i++;
                    });

                })
                .catch(function (error) {

                })
        }


        function details(aId)
        {

            let id = aId;
            axios({
                method: 'get',
                url: "{{route('get-all-job-applicants-detail-ajax')}}",
                params: {
                    id : id
                },
            })
                .then(function (response) {

                    console.log(response.data);

                    $("#tId").val(id);
                    $('#sfname').text(response.data.first_name);
                    $('#slname').text(response.data.last_name);
                    $('#semail').text(response.data.email);
                    $('#sphone').text(response.data.phone);
                    $('#sDept').text(response.data.dept);
                    $('#sSection').text(response.data.section);
                    $('#sClass').text(response.data.class);
                    // $('#mtrainer').text(response.data.trainer);
                    // $('#mroom').text(response.data.training.room_number);
                    // $('#mdescription').text(response.data.training.description);
                    $('#detailsModal').modal('show');

                })

        }

        function status(aId,status)
        {
            console.log(status,aId);
            axios({
                method: 'post',
                url: "{{route('job-applicants-action-ajax-post')}}",
                params: {
                    apply_id: aId,
                    status : status
                },
            })
                .then(function (response) {

                    console.log(response.data.status);

                    if(response.data.status == "success")
                    {
                        if(response.data.job_stat == "accepted")
                        {
                            $('#job' + aId).text('accepted');
                        }
                        if(response.data.job_stat == "rejected")
                        {
                            $('#job' + aId).text('rejected');
                        }
                    }
                    if(response.data.status == "fail")
                    {
                        console.log('fail')
                    }

                })
                .catch(function (error) {

                })


        }


        function statusAll(tId,status)
        {
            console.log(status);
            axios({
                method: 'post',
                url: "{{route('ajax-accept-reject-all-applicant')}}",
                params: {
                    status : status,
                    training_id : tId
                },
            })
                .then(function (response) {

                    console.log(response.data.status);

                    if(response.data.status == "success")
                    {
                        window.location.reload();
                    }
                    if(response.data.status == "fail")
                    {
                        console.log('fail')
                    }


                })
                .catch(function (error) {

                })


        }



        $(document).ready(function () {

            $(function () {
                $('[data-toggle="datepicker"]').datepicker({
                    autoHide: true,
                    zIndex: 2048,
                });
            });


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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });

    </script>
@endsection
