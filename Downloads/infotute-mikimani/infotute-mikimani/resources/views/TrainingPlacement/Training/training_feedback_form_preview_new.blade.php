@extends('layouts_new.master')
@section('custom-head')
    <title>Training & Placement Management</title>
@endsection
@section('custom-css')

    <style>

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
        }
        .form-group {
            padding-left: 15px;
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
                                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('get-training')}}">Manage Training</a></li>
                                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('build-training-questionaire',$training->id)}}">Build Questionaire</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Preview</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
              <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Feedback ( {{$training->training}})</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div style="margin-bottom: 10px">
                                            </div>

                                            @php
                                                $x = 1;
                                                $i = -1;
                                            @endphp

                                            @foreach($questions as $ques)
                                                <div class="row" style="padding-bottom: 5px">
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

                                                                <div class="col-3" style="padding-left: 27px;">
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
