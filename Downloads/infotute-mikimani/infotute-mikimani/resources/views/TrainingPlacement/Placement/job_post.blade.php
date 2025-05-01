@extends('layouts.UI.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <link rel="stylesheet" href="{{URL::asset('static1/css/bootstrap-tagsinput.css')}}">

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
                    <li class="breadcrumb-item active" aria-current="page">Job Post</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Job Post List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped data-table display text-nowrap w-100">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-15p">Unique ID</th>
                                                        <th class="wd-15p">Title</th>
                                                        {{--                                                        <th class="wd-15p">Qualification</th>--}}
                                                        <th class="wd-15p">Status</th>
                                                        <th>Interview Status</th>
                                                        <th class="wd-15p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php
                                                        $sl=0;
                                                        $stat = 'not applied';
                                                    @endphp
                                                    @foreach($jobPost as $job)
                                                        <tr id="job{{$job->id}}">

                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{$job->unique_id}}</td>
                                                            <td id="jName{{$job->id}}">{{$job->job_title}}</td>
                                                            @php
                                                                $stat = "not applied";
                                                            @endphp
                                                            <td>
                                                                @if(!count($jobStatus))
                                                                    not applied
                                                                @endif
                                                                @foreach($jobStatus as $status)
                                                                    @if($status->job_id == $job->id)
                                                                        @php
                                                                            $id = $status->id;
                                                                            $stat = $status->job_status;
                                                                        @endphp
                                                                        {{$status->job_status}}
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td id="stat{{$job->id}}">
                                                                @foreach($jobStatus as $status)
                                                                    @if($status->job_id == $job->id)
                                                                        {{$status->interview_status}}
                                                                        @php
                                                                            $intstat = $status->interview_status;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                <a class="tooltip--triangle" data-tooltip="view" data-toggle="modal" onclick="viewJobDetail({{$job->id}})" data-target="#jobDetailsModal">
                                                                    <i class="fa fa-eye" style="color: #129abb"></i>
                                                                </a>&nbsp;
                                                                @if($stat == "accepted")
                                                                    <a class="tooltip--triangle" data-tooltip="interview details" id="scheduleJobInterview" data-toggle="modal" onclick="jobScheduleDetail({{$job->id}})" data-target="#interviewDetail">
                                                                        <i class="mdi mdi-account-multiple" style="color: #ff685c;font-size: 17px"></i>
                                                                    </a>&nbsp;

                                                                    <a href="{{route('job-feedback-get',$job->id)}}" class="tooltip--triangle" data-tooltip="feedback">
                                                                        <i class="fa fa-wechat" style="color: #ff9800"></i>
                                                                    </a>&nbsp;

                                                                @endif

                                                                @if($stat == "not applied")
                                                                    <a class="tooltip--triangle" data-tooltip="apply" id="invite" data-toggle="modal" onclick="inviteStd({{$job->id}})" data-target="#inviteModal">
                                                                        <i class="mdi mdi-account-check" style="color: #4caf50;font-size: 19px"></i>
                                                                    </a>&nbsp;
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

    <!--job post details-->
    <div id="jobDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Job Details</h6>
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
                                <div class="col-4 head" align="left">Job Title</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mjobDe"></span></div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Unique ID</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="muniqueId"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Qualification</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mqualification"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Salary Range</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="msalary"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Key Skills</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="mkeyskills"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Description</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mdescription"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Location</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mlocation"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Applicable For</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mapplicablefor"></span></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!--interview schedule details-->
    <div id="interviewDetail" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Interview Schedule Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="job" style="text-align: center"></div>

                <div id="detail" style="padding-left: 27px;padding-right: 27px;"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal">Okay</button>
                    {{--                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>--}}
                </div>
            </div>
        </div>
    </div>


    <!--apply -->
    <div id="inviteModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Apply</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('post-apply-job-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="jobId" id="authId" >

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label" for="eligibleType">Upload Resume</label>
                                <input type="file" class="form-control" name="resume" id="resume" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Apply</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>




@endsection

@section('custom-script')

    <script src="{{URL::asset('static1/js/bootstrap-tagsinput.js')}}"></script>


    <script>

        function inviteStd(jId)
        {
            $("#authId").val(jId);
            $('#inviteModal').modal('show');
        }

        function jobScheduleDetail(jId,aId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('interview-detail-get')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#job').empty();
                    $('#detail').empty();

                    $("#appId").val(aId);


                    $('#job').append(
                        '<div class="row" style="padding: 10px">' +
                        '<div class="col-12">' +
                        '<div class="form-group">' +
                        '<p><span style="font-weight: bold">Job Title :</span>&nbsp;'+ response.data.jobTitle +'</p>' +
                        '</div>' +
                        '</div>' +
                        '</div>'
                    );


                    $.each(response.data.interview, function (index, speObj) {


                        $('#detail').append(

                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Interview Title :</span> ' + speObj.title+'</p>' +
                            '</div>' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Date :</span>' + speObj.date+ '</p>' +
                            '</div>' +
                            '</div>' +
                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Time :</span>' + speObj.time+ '</p>' +
                            '</div>' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Venue :</span>' + speObj.venue + '</p>' +
                            '</div>' +
                            '</div>' +
                            '<div class="col-12">' +
                            '<p><span style="font-weight: bold">Description :</span>' + speObj.description+ '</p>' +
                            '</div>' +
                            '</div>' +
                            '<hr>'
                        );
                    });


                    $('#inviteStd').modal('show');
                })
                .catch(function (error) {

                })
        }


        function jobScheduleDetailAccept(jId,aId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('interview-ajax-get')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#jobTitle').empty();
                    $('#details').empty();


                    $('#jobTitle').append(
                        '<div class="row" style="padding: 10px">' +
                        '<div class="col-12">' +
                        '<div class="form-group">' +
                        '<p><span style="font-weight: bold">Job Title :</span>&nbsp;'+ response.data.jobTitle +'</p>' +
                        '</div>' +
                        '</div>' +
                        '</div>'
                    );


                    $.each(response.data.interview, function (index, speObj) {


                        $('#details').append(

                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Interview Title :</span> ' + speObj.title+'</p>' +
                            '</div>' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Date :</span>' + speObj.date+ '</p>' +
                            '</div>' +
                            '</div>' +
                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Time :</span>' + speObj.time+ '</p>' +
                            '</div>' +
                            '<div class="col-6">' +
                            '<p><span style="font-weight: bold">Venue :</span>' + speObj.venue + '</p>' +
                            '</div>' +
                            '</div>' +
                            '<div class="col-12">' +
                            '<p><span style="font-weight: bold">Description :</span>' + speObj.description+ '</p>' +
                            '</div>' +
                            '</div>'
                        );

                        $.each(response.data.round, function (index, roundObj) {

                            if(roundObj.interview_id === speObj.id)
                            {
                                $('#details').append(

                                    '<div class="row" style="padding: 10px">' +
                                    '<div class="col-6">' +
                                    '<p><span style="font-weight: bold">Interview Status :</span> ' + roundObj.interview_status+'</p>' +
                                    '</div>' +
                                    '</div>' +
                                    '<hr>'
                                )
                            }

                        });

                    });


                    $('#inviteStd').modal('show');
                })
                .catch(function (error) {

                })
        }


        function viewJobDetail(jId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('get-job-detail-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#mjobDe').text();
                    $('#muniqueId').text();
                    $('#mqualification').text();
                    $('#msalary').text();
                    $('#mkeyskills').text();
                    $('#mdescription').text();
                    $('#mlocation').text();
                    $('#mapplicablefor').empty();

                    $("#tId").val(id);
                    $('#mjobDe').text(response.data.jobPost.job_title);
                    $('#muniqueId').text(response.data.jobPost.unique_id);
                    $('#mqualification').text(response.data.jobPost.qualification);
                    $('#msalary').text(response.data.jobPost.salary_range);
                    $('#mkeyskills').text(response.data.jobPost.key_skills);
                    $('#mdescription').text(response.data.jobPost.description);
                    $('#mlocation').text(response.data.jobPost.location);
                    $('#mapplicablefor').empty();
                    $.each(response.data.details, function (index, speObj) {
                        if(speObj.eligible_type === "dept")
                        {
                            $('#mapplicablefor').append('Department : ' + speObj.department+ "<br>");
                        }
                        if(speObj.eligible_type === "class")
                        {
                            $('#mapplicablefor').append('Department : ' + speObj.department + '&emsp;Class : ' + speObj.class + "<br>");
                        }
                        if(speObj.eligible_type === "section")
                        {
                            $('#mapplicablefor').append('Department : ' + speObj.department + 'Class : ' + speObj.class + 'Section : ' + speObj.section + "<br>");
                        }

                    });
                    // $('#mapplicablefor').text(response.data.trainer);
                    $('#jobDetailsModal').modal('show');

                })
                .catch(function (error) {

                })
        }

        function editJobPost(jId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('get-job-detail-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $("#jobId").val(id);
                    $('#jobTitleEdit').val(response.data.jobPost.job_title);
                    $('#jobQualificationEdit').val(response.data.jobPost.qualification);
                    $('#salaryEdit').val(response.data.jobPost.salary_range);
                    $('#jobDescriptionEdit').val(response.data.jobPost.description);
                    $('#jobLocationEdit').val(response.data.jobPost.location);
                    $('#skillsEdit').tagsinput('add', response.data.jobPost.key_skills);
                    $('#editJobPostModal').modal('show');
                })
                .catch(function (error) {

                })
        }

        function applicableFor(jId)
        {
            $("#job_Id").val(jId);
            $('#applicaleForModal').modal('show');
        }


        $('#rem').hide();

        var i = 1;

        $("#add").click(function(){

            ++i;

            $("#objective").append(
                '<span class="iid">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Title</label>' +
                '<input type="text" name="inttitle[]" id="intitle" class="form-control">' +
                '</div>' +
                '</div>' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Date</label>' +
                '<input type="text" data-toggle="datepicker" class="form-control datepicker" name="intDate[]" id="intDate">' +
                '</div>' +
                '</div>' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Time</label>' +
                ' <input class="form-control" name="intTime[]" id="tpBasic" placeholder="Set time" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="col-6">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Location</label>' +
                '<input type="text" class="form-control" name="intLocation[]" id="intLocation">' +
                '</div>' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-12">' +
                '<div class="form-group">' +
                '<label class="form-control-label">Description</label>' +
                '<input type="text" name="des[]" id="des" class="form-control">' +
                '</div>' +
                '</div>' +
                '</div>' +
                '<hr>' +
                '</span>'
            );
            $('#rem').show();
        });


        $(document).on('click','.remove', function(){
            if ( i > 1 ) {
                // $(this).parent('.remove').remove();
                $('#objective span:last').remove();
                $('#label' + i).remove();
                i--;
            }
            else
            {
                false;
            }
        });


        function jobScheduleDetail(jId)
        {
            let id = jId;
            axios({
                method: 'get',
                url: "{{route('interview-detail-get')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#job').empty();
                    $('#detail').empty();

                    $('#job').append(
                        '<div class="row" style="padding: 10px">' +
                        '<div class="col-12">' +
                        '<div class="form-group">' +
                        '<p><span style="font-weight: bold">Job Title :</span>&nbsp;'+ response.data.jobTitle +'</p>' +
                        '</div>' +
                        '</div>' +
                        '</div>'
                    );


                    $.each(response.data.interview, function (index, speObj) {
                        $('#detail').append(
                            '<div style="padding-bottom: 10px">' +
                            '<div style="border: 1px solid #9c9797;padding-bottom: 10px">' +
                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-md-5 head" align="left">Interview Title</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-5" align="left">'+ speObj.title+'</div>' +
                            '</div>'+
                            // '<span style="font-weight: bold">Interview Title :</span> ' + speObj.title+
                            '</div>' +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-3 head" align="left">Date</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-8" align="left">'+ speObj.date +'</div>' +
                            '</div>'+
                            '</div>'+
                            // '<span style="font-weight: bold">Date :</span>' + speObj.date +
                            '</div>' +
                            '<div class="row" style="padding: 10px">' +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-5 head" align="left">Time</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-5" align="left">'+ speObj.time +'</div>' +
                            '</div>'+
                            '</div>'+
                            // '<span style="font-weight: bold">Time :</span>' + speObj.time +
                            '<div class="col-6">' +
                            '<div class="row">' +
                            '<div class="col-3 head" align="left">Venue</div>' +
                            '<div class="col-1" align="left">:</div>' +
                            '<div class="col-8" align="left">'+ speObj.venue +'</div>' +
                            '</div>'+
                            '</div>'+
                            // '<span style="font-weight: bold">Venue :</span>' + speObj.venue +
                            '</div>' +
                            '<div class="row" style="padding:10px">' +
                            '<div class="col-12">' +
                            '<div class="row">' +
                            '<div class="col-3 head" align="left">Description</div>' +
                            '<div class="col-2" align="left">:</div>' +
                            '<div class="col-8" align="left">'+ speObj.description +'</div>' +
                            '</div>'+
                            // '<span style="font-weight: bold">Description :</span>' + speObj.description+
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>'
                        );
                    });


                    $('#inviteStd').modal('show');
                })
                .catch(function (error) {

                })
        }

        function jobSchedule(jId)
        {
            // $("#objective").html("");
            console.log($("#jName"+jId).text());
            $("#jobmodalId").val(jId);
            $("#jTitles").text($("#jName"+jId).text());
            $('#scheduleInterview').modal('show');
        }


        $('#eligibleType').change(function(){

            if($('#eligibleType').val() === "dept")
            {
                $('#eli').show();
                $('#clsrow').hide();
                $('#sectionrow').hide();
            }
            if($('#eligibleType').val() === "class")
            {
                $('#eli').show();
                $('#clsrow').show();
                $('#sectionrow').hide();
            }
            if($('#eligibleType').val() === "section")
            {
                $('#eli').show();
                $('#clsrow').show();
                $('#sectionrow').show();
            }
        });



        $(document).ready(function () {

            $(function() {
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
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $('#eli').hide();
            $('#clsrow').hide();
            $('#sectionrow').hide();



            $('#dept').change(function () {
                /*console.log($('#department').val());*/
                let dept_id = $('#dept').val();
                axios({
                    method: 'get',
                    url: "{{route('get-class-ajax')}}",
                    params: {
                        dept_id: dept_id,
                    },
                })
                    .then(function (response) {

                        $('#cls').empty();

                        $('#cls').append('<option value="" hidden disabled selected>Select Class</option>');
                        $.each(response.data, function (index, speObj) {
                            $('#cls').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });



            $('#cls').change(function () {
                /*console.log($('#department').val());*/
                let cls_id = $('#cls').val();
                axios({
                    method: 'get',
                    url: "{{route('get-section-ajax')}}",
                    params: {
                        cls_id: cls_id,
                    },
                })
                    .then(function (response) {

                        $('#section').empty();

                        $('#section').append('<option value="" hidden disabled selected>Select section</option>');
                        $.each(response.data, function (index, speObj) {
                            $('#section').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    })
            });
        });


        function deleteJob(jId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Job Post! you will not be able to recover this job post",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('delete-job-post')}}",
                        dataType : "json",
                        data: {
                            jobId     :   jId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#job' + jId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Training Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="failed") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            })
        }

    </script>
@endsection
