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
                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('get-manage-placement')}}">Manage Placement</a></li>
                    <li class="breadcrumb-item " aria-current="page"><a href="#">Job Applicants</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Interview Details</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Applicant Interview Details</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div style="margin-bottom: 10px">
                                                {{--                                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#addJobPost">Add Job Post</button>--}}
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped data-table display text-nowrap w-100">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-15p">Interview Title</th>
                                                        <th class="wd-15p">Date & Time</th>
                                                        <th class="wd-15p">Venue</th>
                                                        <th class="wd-15p">Description</th>
                                                        <th class="wd-15p">Interview Remarks</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-15p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($interview as $app)
                                                        <tr>

                                                            <td>{{ $loop->iteration }}</td>
                                                            <td id="tName{{$app->id}}">{{$app->title}}</td>
                                                            <td id="tName{{$app->id}}">{{$app->date}}&nbsp;{{$app->time}}</td>
                                                            <td id="tName{{$app->id}}">{{$app->venue}}</td>
                                                            <td>{{$app->description}}</td>
                                                            <td id="job{{$app->id}}">
                                                                @foreach($studentInterview as $int)
                                                                    @if($app->id == $int->interview_id)
                                                                        {{$int->interview_status}}
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                @foreach($studentInterview as $int)
                                                                    @if($app->id == $int->interview_id)
                                                                        {{$int->note}}
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                {{--<button class="btn btn-info" onclick="details({{$app->id}})" data-toggle="modal" data-target="#detailsModal">Details</button>--}}
                                                                @if($app->interview_status == "accepted")
                                                                    <a href="{{route('get-applicant-interview',$app->id)}}"><button  class="btn btn-warning">Interview Details</button></a>
                                                                @endif
                                                                <button  class="btn btn-info" id="accept" data-toggle="modal" onclick="pass({{$app->id}})" data-target="#AcceptModal"><i class="fa fa-check" aria-hidden="true"></i></button>
                                                                <button  class="btn btn-danger" id="reject" data-toggle="modal" onclick="fail({{$app->id}})" data-target="#FailModal"><i class="fa fa-times" aria-hidden="true"></i></button>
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


    <!--interview fail-->
    <div id="FailModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Fail Interview</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('post-pass-interview') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="interviewId" class="interviewId">
                    <input type="hidden" name="studentId" value="{{$applicant->student_id}}">
                    <input type="hidden" name="interviewStatus" id="interviewStatus" value="fail">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-control-label">Notes ( Optional )</label>
                                <input type="text" class="form-control" name="notes" id="notes">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Fail</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!--interview accept-->
    <div id="AcceptModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Pass Interview</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('post-pass-interview') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="interviewId" class="interviewId">
                    <input type="hidden" name="studentId" value="{{$applicant->student_id}}">
                    <input type="hidden" name="interviewStatus" id="interviewStatus" value="pass">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-control-label">Notes ( Optional )</label>
                                <input type="text" class="form-control" name="notes" id="notes">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Pass</button>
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

        function pass(aId)
        {
            $('.interviewId').val(aId);
            $('#AcceptModal').modal('show');
        }

        function fail(aId)
        {
            $('.interviewId').val(aId);
            $('#FailModal').modal('show');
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
