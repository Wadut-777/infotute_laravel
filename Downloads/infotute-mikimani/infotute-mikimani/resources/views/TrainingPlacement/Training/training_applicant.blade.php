@extends('layouts.UI.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <style>

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
            margin-top: 14%;
            /*padding: 20px;*/
            /*width: 90%;*/
        }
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
        <div class="container">
            <div class="page-header">
                <h4 class="page-title">Training & Placement Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Training & Placement Management</a></li>
                    <li class="breadcrumb-item " aria-current="page"><a href="{{route('get-training')}}">Manage Training</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Applicants</li>
                </ol>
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
                                                <button type="button" class="btn btn-outline-success" onclick="statusAll({{$trainingId}},'accepted')"><i class="fa fa-check" aria-hidden="true"></i> Enroll All</button>&emsp;
                                                <button type="button" class="btn btn-outline-danger" onclick="statusAll({{$trainingId}},'rejected')"><i class="fa fa-times" aria-hidden="true"></i> Reject All</button>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped data-table display text-nowrap w-100">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-15p">Student Name</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-20p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($allApplicant as $app)
                                                        <tr>
                                                            @php
                                                                $std = App\Services\MyHelper::getUserDetail('student',$app->student_id);
                                                            @endphp
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td id="tName{{$app->id}}">{{$std}}</td>
                                                            <td id="enr{{$app->id}}">
                                                                @if($app->enroll_status == "accepted")
                                                                    enrolled
                                                                @elseif($app->enroll_status == "rejected")
                                                                    not enrolled
                                                                @else
                                                                    {{$app->enroll_status}}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $st = 0;
                                                                @endphp
                                                                @foreach($feedback as $feed)
                                                                    @if($feed->student_id == $app->student_id)
                                                                        <button  class="btn btn-warning" id="deletePub" data-toggle="modal" onclick="feedback({{$app->student_id}})" data-target="#feedbackModal">view feedback</button>
                                                                        @php
                                                                            $st = 1;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                                @if($st != 1)
                                                                    <button  class="btn btn-info" id="accept" onclick="status({{$app->id}},'accepted')"><i class="fa fa-check" aria-hidden="true"></i></button>
                                                                    <button  class="btn btn-danger" id="reject" onclick="status({{$app->id}},'rejected')"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                                @endif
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

                    <input type="hidden" name="trainingId" id="tId">
                    <div id="feed">

                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection

@section('custom-script')

    <script>


        function feedback(sId)
        {
            let id = sId;
            axios({
                method: 'get',
                url: "{{route('get-student-feedback')}}",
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
                            '<p style="padding-left: 18px">'+ speObj.feedback + '</p>' +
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


        function status(aId,status)
        {
            console.log(status);
            axios({
                method: 'post',
                url: "{{route('ajax-accept-reject-applicant')}}",
                params: {
                    apply_id: aId,
                    status : status
                },
            })
                .then(function (response) {

                    console.log(response.data.status);

                    if(response.data.status == "success")
                    {
                        if(response.data.enrollstatus == "accepted")
                        {
                            $('#enr' + aId).text('enrolled');
                        }
                        if(response.data.enrollstatus == "rejected")
                        {
                            $('#enr' + aId).text('not enrolled');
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
