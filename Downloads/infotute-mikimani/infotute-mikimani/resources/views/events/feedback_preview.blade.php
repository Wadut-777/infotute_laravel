{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Event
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
                            {{--<div style="color: gray;">
                                Home&nbsp;/&nbsp;Training & Placement&nbsp;/&nbsp;Training / Feedback
                            </div>--}}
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
                        <div class="col-6" align="left"><h4>Feedback ( {{$event->title}})</h4></div>
                        <div class="col-6" align="right"></div>
                    </div>

                    <form action="{{ route('post-feedback') }}" method="post" style="padding: 10px">
                        {{@csrf_field()}}
                        @php
                            $x = 1;
                            $i = -1;
                        @endphp

                        @foreach($questions as $ques)
                            <div class="row">
                                @if($ques->question_type == "objective")
                                    <div class="col-12" style="text-align: left">
                                        {{$x}}. {{$ques->question}}
                                        @php
                                            $x++;
                                            $i++;
                                        @endphp
                                    </div>

                                    @foreach($options as $op)
                                        @if($ques->id == $op->question_id)
                                            <div class="col-3">
                                                <input type="radio" name="option[{{$i}}]" value="{{$op->id}}" required>
                                                <label for="{{$op->id}}">{{$op->option}}</label>
                                            </div>
                                        @endif
                                    @endforeach

                                @endif
                            </div>
                        @endforeach


                        @php
                            $y = 0;
                        @endphp
                        @foreach($questions as $ques)
                            <div class="row">
                                @if($ques->question_type == "descriptive")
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
                    </form>

                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>


@endsection
