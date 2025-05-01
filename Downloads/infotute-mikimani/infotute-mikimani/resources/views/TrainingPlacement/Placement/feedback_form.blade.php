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
                    <li class="breadcrumb-item" aria-current="page"><a href="#">Job Post</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Feedback</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Feedback ({{$job}})</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <form action="{{ route('post-feedback-form') }}" method="post" style="padding: 10px">
                                                {{@csrf_field()}}
                                                @php
                                                    $x = 1;
                                                    $i = -1;
                                                @endphp

                                                @foreach($questions as $ques)
                                                    <div class="row" style="padding-bottom: 10px">
                                                        @if($ques->type == "objective")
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
                                                                        <input type="radio" name="option['op{{$i}}'][ans]" value="{{$op->id}}" required>
                                                                        <input type="hidden" name="option['op{{$i}}'][ques]" value="{{$ques->id}}">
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
                                                    <div class="row" style="padding-bottom: 10px">
                                                        @if($ques->type == "descriptive")
                                                            <div class="col-12" style="text-align: left">
                                                                {{$x}}. {{$ques->question}}
                                                                <textarea class="form-control" name="ans[ans{{$y}}][fed]" required></textarea>
                                                                <input type="hidden" name="ans[ans{{$y}}][ques]" value="{{$ques->id}}">
                                                                @php
                                                                    $x++;
                                                                    $y++;
                                                                @endphp
                                                            </div>

                                                        @endif
                                                    </div>
                                                @endforeach

                                                <div class="row" style="padding-top: 10px">
                                                    <div class="col-12" style="text-align: center">
                                                        <button type="submit" class="btn btn-success">Submit</button>&emsp;
                                                        <button type="reset" class="btn btn-danger">Reset</button>
                                                    </div>
                                                </div>
                                            </form>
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

@endsection
