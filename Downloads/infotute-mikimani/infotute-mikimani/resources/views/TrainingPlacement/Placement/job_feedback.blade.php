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
                    <li class="breadcrumb-item active" aria-current="page">Feedback Questionaire</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Questionaire List</h5>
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
                                                        <th class="wd-15p">Question Type</th>
                                                        <th class="wd-15p">Question</th>
                                                        <th class="wd-15p">Option</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-15p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($question as $ques)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$ques->type}}</td>
                                                            <td width="50%">{{$ques->question}}</td>
                                                            <td align="left">
                                                                @if($ques->type == "objective")
                                                                    @php
                                                                        $x = 1;
                                                                    @endphp

                                                                    @foreach($option as $op)
                                                                        @if($op->question_id == $ques->id)
                                                                            {{$x}}.{{$op->option}}<br>
                                                                            @php
                                                                                $x++;
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach
                                                                @else
                                                                    no option
                                                                @endif
                                                            </td>
                                                            <td id="assign{{$ques->id}}">
                                                                @if(!count($assignedQuestion))
                                                                    not assigned
                                                                @else
                                                                    @php
                                                                        $x = 0;
                                                                    @endphp
                                                                    @foreach($assignedQuestion as $assign)
                                                                        @if($assign->question_id == $ques->id)
                                                                            @php
                                                                                $x++;
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach

                                                                    @if($x)
                                                                        Assigned
                                                                    @else
                                                                        not assigned
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td>

                                                                @if(!count($assignedQuestion))
                                                                    <button  class="btn btn-info add{{$ques->id}}" id="accept" onclick="status({{$ques->id}},{{$jobId}})"><i class="fa fa-plus" aria-hidden="true"></i> Add</button>
                                                                @else
                                                                    @php
                                                                        $x = 0;
                                                                    @endphp
                                                                    @foreach($assignedQuestion as $assign)
                                                                        @if($assign->question_id == $ques->id)
                                                                            @php
                                                                                $x++;
                                                                                $id = $assign->id;
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach

                                                                    @if($x)
                                                                        <button  class="btn btn-danger noadd{{$ques->id}}" id="reject" onclick="deleteQuestion({{$id}},{{$ques->id}},{{$jobId}})"><i class="fa fa-times" aria-hidden="true"></i> Delete</button>
                                                                    @else
                                                                        <button  class="btn btn-info add{{$ques->id}}" id="accept" onclick="status({{$ques->id}},{{$jobId}})"><i class="fa fa-plus" aria-hidden="true"></i> Add</button>
                                                                    @endif
                                                                @endif

                                                                <span id="noadd{{$ques->id}}"></span>
                                                                <span id="add{{$ques->id}}"></span>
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



@endsection

@section('custom-script')

    <script src="{{URL::asset('static1/js/bootstrap-tagsinput.js')}}"></script>


    <script>

        function status(aId,jid)
        {
            axios({
                method: 'post',
                url: "{{route('assign-job-feedback')}}",
                params: {
                    ques_id: aId,
                    job_id : jid
                }
            })
                .then(function (response) {

                    console.log(response.data.msg);

                    if(response.data.status == "success")
                    {
                        $('#assign' + aId).text('Assigned');
                        $('.add' + aId).remove();
                        // $('#noadd' + aId).show();
                        $('#noadd' + aId).append('<button  class="btn btn-danger noadd' + aId + '" id="reject" onclick="deleteQuestion(' + response.data.id +',' +  aId + ',' + jid + ')"><i class="fa fa-times" aria-hidden="true"></i> Delete</button>');
                    }
                    if(response.data.status == "fail")
                    {
                        console.log('fail')
                    }


                })
                .catch(function (error) {

                })


        }


        function deleteQuestion(aId,qId,tId)
        {
            // console.log(status);
            axios({
                method: 'post',
                url: "{{route('delete-job-feedback-post')}}",
                params: {
                    ques_id: aId
                }
            })
                .then(function (response) {

                    console.log(response.data.msg);

                    if(response.data.status == "success")
                    {
                        $('#assign' + qId).text('not assigned');
                        $('#add' + qId).append('<span class="add' + qId + '"><button  class="btn btn-info add' + qId + '" id="accept" onclick="status(' + qId + ',' + tId + ')"><i class="fa fa-plus" aria-hidden="true"></i> Add</button></span>\n');
                        // $('#noadd' + qId).remove();
                        $('.noadd' + qId).remove();
                    }
                    if(response.data.status == "fail")
                    {
                        console.log('fail');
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
