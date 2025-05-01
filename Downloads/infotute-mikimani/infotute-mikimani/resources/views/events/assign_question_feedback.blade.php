@extends('layouts.UI.master')
@section('custom-head')
    <title>Event Management</title>
@endsection
@section('custom-css')

    <style>
        .card-title
        {
            margin-bottom: 5px;
        }
        .rheaGap
        {
            padding: 7px;
        }
        .wholeSpace
        {
            padding: 10px;
        }

        .dropdown-menu
        {
            transform: translate3d(-36px,40px,0px)!important;
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Event Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Event Management</a></li>
                    <li class="breadcrumb-item" aria-current="page">Event</li>
                    <li class="breadcrumb-item active" aria-current="page">Feedback</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h4 class="card-header" style="border-bottom: 1px solid #eae9e9;padding-top: 20px">Feedback Question List</h4>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-12" align="right">
                                        <div class="btn-group mt-2 mb-2" style="padding-right: 20px">
                                            {{--<button type="button" class="btn btn-primary">Preview</button>--}}
                                            {{--<ul class="dropdown-menu" role="menu">
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'all'])}}">All</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'expected'])}}">Expected</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'confirmed'])}}">Confirmed</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'rejected'])}}">Rejected</a></li>
                                            </ul>--}}
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-bordered w-100">
                                                    <thead>
                                                    <tr>
                                                        <th class="wd-15p">Sl</th>
                                                        <th class="wd-15p">Question Type</th>
                                                        <th class="wd-15p">Question</th>
                                                        <th class="wd-20p">Option</th>
                                                        <th class="wd-25p">Status</th>
                                                        <th class="wd-10p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    @php
                                                        $i = 1;
                                                    @endphp

                                                    @foreach($question as $ques)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$ques->question_type}}</td>
                                                            <td width="50%">{{$ques->question}}</td>
                                                            <td>
                                                                @if($ques->question_type == "objective")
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
                                                                    <button  class="btn btn-info add{{$ques->id}}" id="accept" onclick="status({{$ques->id}},{{$event_id}})"><i class="fa fa-plus" aria-hidden="true"></i> Add</button>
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
                                                                        <button  class="btn btn-danger noadd{{$ques->id}}" id="reject" onclick="deleteQuestion({{$id}},{{$ques->id}},{{$event_id}})"><i class="fa fa-times" aria-hidden="true"></i> Delete</button>
                                                                    @else
                                                                        <button  class="btn btn-info add{{$ques->id}}" id="accept" onclick="status({{$ques->id}},{{$event_id}})"><i class="fa fa-plus" aria-hidden="true"></i> Add</button>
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

<script>
        function status(aId,eid)
        {
            axios({
                method: 'post',
                url: "{{route('post-assign-question')}}",
                params: {
                    ques_id: aId,
                    event_id : eid
                }
            })
                .then(function (response) {

                    console.log(response.data.msg);

                    if(response.data.status == "success")
                    {
                        $('#assign' + aId).text('Assigned');
                        $('.add' + aId).remove();
                        // $('#noadd' + aId).show();
                        $('#noadd' + aId).append('<button  class="btn btn-danger noadd' + aId + '" id="reject" onclick="deleteQuestion(' + response.data.id +',' +  aId + ',' + eid + ')"><i class="fa fa-times" aria-hidden="true"></i> Delete</button>');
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
                url: "{{route('post-delete-question')}}",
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
        $( document ).ready(function() {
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
