{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Training & Placement Management
@endsection

@section('custom-style')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>

        .card{

            border-radius: 0 0 2px 2px;
            background-color: white;
            border-top: 1px solid rgba(160,160,160,0.2);
            position: relative;
            padding: 15px;
            -webkit-box-shadow: 0 2px 2px 0 rgba(0,0,0,0.14), 0 3px 1px -2px rgba(0,0,0,0.12), 0 1px 5px 0 rgba(0,0,0,0.2);
            box-shadow: 0 2px 2px 0 rgba(0,0,0,0.14), 0 3px 1px -2px rgba(0,0,0,0.12), 0 1px 5px 0 rgba(0,0,0,0.2);
        }

        .card-body{
            color: #263238;
        }


        #masudStar{
            color: #EF5350;
            font-size: 20px;
        }
        .h-100 {
            height: 25px !important;
        }

        .happyReza{
            font-size: 13px;
            color: #00C853;
        }
        .angryReza{
            font-size: 13px;
            color: #EF5350;
        }

    </style>
@endsection
@section('main-content')

    <div style="width: 100%;padding: 0px;">
        <div style="height: 7%;width: 100%;box-shadow: 0px 1px 9px 2px #00000030;background-color: white">
            <div class="row">
                <div class="col-sm-12" style="padding: 11px 22px 11px 22px">
                    <div class="row">
                        <div class="col-sm-6" align="left">
                            <div style="color: gray;">
                                Home&nbsp;/&nbsp;Training & Placement&nbsp;/&nbsp;Placement / Feedback
                            </div>
                        </div>
                        <div class="col-sm-6" align="right">
                            <div>
                                <div class="dropdown show">
                                    {{--<a class=" dropdown-toggle" href="#" role="button" id="dropdownMenuLink"--}}
                                    {{--data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
                                    {{--Student management--}}
                                    {{--</a>--}}

                                    {{--<div class="dropdown-menu" aria-labelledby="dropdownMenuLink">--}}
                                    {{--<a class="dropdown-item" href="#">Action</a>--}}
                                    {{--<a class="dropdown-item" href="#">Another action</a>--}}
                                    {{--<a class="dropdown-item" href="#">Something else here</a>--}}
                                    {{--</div>--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="row">
        <br>
        <div class="col-12" align="center">
            @if(count($errors)>0)
                <div class="alert alert-danger col-sm-8 text-center" align="left">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>
                                <strong>{{$error}} </strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success col-sm-8 text-center" align="left" style="margin-top: 13px">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                    {{session('success')}}
                </div>
            @endif
            @if(session('fail'))
                <div class="alert alert-danger col-sm-8 text-center" align="left" style="margin-top: 13px">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                    {{session('fail')}}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6" align="left"><h4>Feedback ( {{$job}})</h4></div>
                        <div class="col-6" align="right">
                            {{--                            <button class="btn" type="button" style="background-color: #9C27B0; color: white" data-toggle="modal" data-target="#addAuthor">--}}
                            {{--                                My Enrolled Training(s)--}}
                            {{--                            </button>--}}
                        </div>
                    </div>

                    <form action="{{ route('post-feedback') }}" method="post" style="padding: 10px">
                        {{@csrf_field()}}
                        @php
                            $x = 1;
                            $i = -1;
                        @endphp

                        @foreach($questions as $ques)
                            <div class="row">
                                @if($ques->type == "objective")
                                    <div class="col-12" style="text-align: left">
                                        {{$x}}. {{$ques->question}}
                                        @php
                                            $x++;
                                            $i++;
                                        @endphp
                                    </div>
                                    {{--                                <div class="col-12">--}}

                                    @foreach($options as $op)

                                        @if($ques->id == $op->question_id)

                                            <div class="col-3">
                                                <input type="radio" name="option[{{$i}}]" value="{{$op->id}}" required>
                                                <label for="{{$op->id}}">{{$op->option}}</label>
                                            </div>

                                        @endif
                                    @endforeach

                                    {{--                                </div>--}}
                                @endif
                            </div>
                        @endforeach


                        @php
                            $y = 0;
                        @endphp
                        @foreach($questions as $ques)
                            <div class="row">
                                @if($ques->type == "descriptive")
                                    <div class="col-12" style="text-align: left">
                                        {{$x}}. {{$ques->question}}
                                        <textarea class="form-control" name="ques[{{$y}}]" required></textarea>
                                        @php
                                            $x++;
                                            $y++;
                                        @endphp
                                    </div>

                                @endif
                            </div>
                        @endforeach

{{--                        <div class="row" style="padding-top: 10px">--}}
{{--                            <div class="col-12" style="text-align: center">--}}
{{--                                <button type="submit" class="btn btn-success">Submit</button>&emsp;--}}
{{--                                <button type="reset" class="btn btn-danger">Reset</button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </form>

                </div>
            </div>
        </div>





        <!-- Modal for add new training -->
        <div class="modal fade" id="addAuthor" role="dialog" style="margin-top: 50px">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #00BCD4; color: white!important;">
                        <h5 class="modal-title">My Training</h5>
                        <button type="button" class="close" data-dismiss="modal" style="align-content: right">&times;</button>
                    </div>
                    <form action="{{ route('post-training') }}" method="post" style="padding: 10px">
                        {{ csrf_field() }}


                    </form>
                </div>
            </div>
        </div>


        {{--training details--}}
        <div class="modal fade" id="inviteModal" role="dialog" style="margin-top: 50px">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #00BCD4; color: white!important;">
                        <h5 class="modal-title">Training Details</h5>
                        <button type="button" class="close" data-dismiss="modal" style="align-content: right">&times;</button>
                    </div>
                    <form action="{{ route('post-enroll-training') }}" method="post" style="padding: 10px">
                        {{ csrf_field() }}

                        <input type="hidden" name="trainingId" id="tId" >

                        <div class="row">
                            <div class="col-12">
                                <p><span style="font-weight: bold">Training :</span> <span id="mtraining"></span></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <p><span style="font-weight: bold">Starts From :</span> <span id="mstartsfrom"></span></p>
                            </div>
                            <div class="col-6">
                                <p><span style="font-weight: bold">Starts To :</span> <span id="mstartsto"></span></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <p><span style="font-weight: bold">Eligibility Criteria :</span> <span id="meligible"></span></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <p><span style="font-weight: bold">Applicable From :</span> <span id="mappfrom"></span></p>
                            </div>
                            <div class="col-6">
                                <p><span style="font-weight: bold">Applicable To :</span> <span id="mappto"></span></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <p><span style="font-weight: bold">Trainer :</span> <span id="mtrainer"></span></p>
                            </div>
                            <div class="col-6">
                                <p><span style="font-weight: bold">Room No :</span> <span id="mroom"></span></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <p><span style="font-weight: bold">Description :</span> <span id="mdescription"></span></p>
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

    </div>
@endsection

@section('custom-script')

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>


    <script>

        function author(aId)
        {
            $("#authId").val(aId);
            $("#name").val($("#tName"+aId).text());
            $("#stDate").val($("#sdate"+aId).text());
            $("#trainer").val($("#train"+aId).text());
            $("#status").val($("#aStatus"+aId).text());
            $('#editAuthor').modal('show');
        }

        function inviteStd(aId)
        {
            let id = aId;
            axios({
                method: 'get',
                url: "{{route('get-training-detail-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $("#tId").val(id);
                    $('#mtraining').text(response.data.training.training);
                    $('#mstartsfrom').text(response.data.training.start_date);
                    $('#mstartsto').text(response.data.training.end_date);
                    $('#meligible').text(response.data.training.eligibility_criteria);
                    $('#mappfrom').text(response.data.training.apply_start_date);
                    $('#mappto').text(response.data.training.apply_end_date);
                    $('#mtrainer').text(response.data.trainer);
                    $('#mroom').text(response.data.training.room_number);
                    $('#mdescription').text(response.data.training.description);
                    $('#inviteStd').modal('show');
                })
                .catch(function (error) {

                })
        }


        function deleteAuthor(aId)
        {
            $("#delTrainingId").val(aId);
            $('#deleteTraining').modal('show');
        }


        $(document).ready(function () {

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



    </script>




@endsection
