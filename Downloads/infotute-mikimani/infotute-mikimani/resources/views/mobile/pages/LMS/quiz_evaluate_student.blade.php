
@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>

        .top-clock{
            position: absolute;
            top: 10px;
            right: 16px;
        }

        .top-right-timer {
            position: absolute;
            margin-top: 20%;
            right: 16px;
            font-size: 19px;
            /*color: #D50000; red*/
            color: #00C853;
            font-family: 'Times New Roman', serif;
        }


        .but{
            margin-top: 5%;
        }


        .time-remaining{
            margin-top: 14%;
        }

        .scroll{
            height:500px;
            overflow-y: scroll;
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            {{--            <div class="card">--}}
            {{--                <div class="card-body">--}}
            {{--                    <h5 class="time-remaining">Time Remaining :</h5>--}}
            {{--                </div>--}}

            {{--                <lottie-player src="https://assets6.lottiefiles.com/packages/lf20_ErTwR9.json"  class="top-clock" background="transparent"  speed="0.2"  style="width: 70px; height: 50px;"  loop autoplay></lottie-player>--}}
            {{--                <h4 id="demo" class="top-right-timer"></h4>--}}

            {{--            </div>--}}

            {{--            @if($attempted == 0)--}}
            {{--                <form action="{{route('post-lms-quiz-attempt')}}" method="post" id="submitForm" enctype="multipart/form-data">--}}
            {{--                    {{ csrf_field() }}--}}
            <div class="card scroll" style="margin-top: 5%">
                <div class="card-body">

                    @foreach($questionDistribution as $singleCategoryMarkCount)
                        <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">Marks : {{$singleCategoryMarkCount->mark}}</span>
                        @php $sl   =   0; @endphp
                        @foreach($retrieveQuizQuestion as $singleRandomQuestion)
                            @if($singleRandomQuestion->mark==$singleCategoryMarkCount->mark)
                                @php $sl++; @endphp
                                @if($sl<=$singleCategoryMarkCount->required_question)
                                    <div id="question{{$singleRandomQuestion->id}}">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <p class="text" style="font-size: 15px;font-weight: bold ">{{$sl}}. {!!$singleRandomQuestion->question!!}</p>
                                            </div>
                                        </div>

                                        <div class="" id="qn{{$singleRandomQuestion->id}}">
                                            @if($singleRandomQuestion->qn_type=='essay')
                                                @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                    @if($singleRandomQuestion->id==$singleStudentAnswer->qn_id)
                                                        <div class="form-group">
                                                            <textarea class="form-control" disabled maxlength ="{{$singleRandomQuestion->max_char}}" cols="3" rows="5">{{$singleStudentAnswer->answer}}</textarea>
                                                            {{--                                                                <textarea class="form-control" disabled maxlength ="{{$singleRandomQuestion->max_char}}" style="width: 100%;margin-top: 1%;" rows="5">{{$singleStudentAnswer->answer}}</textarea>--}}
                                                            <p style="color: red;font-size: 13px">Maximum Characters : {{$singleRandomQuestion->max_char}}</p>
                                                        </div>

                                                        {{--                                                        <textarea class="form-control" disabled maxlength   ="{{$singleRandomQuestion->max_char}}" style="width: 100%;margin-top: 1%;" rows="5">{{$singleStudentAnswer->answer}}</textarea>--}}
                                                        {{--                                                        <p style="color: red;font-size: 13px">Maximum Characters : {{$singleRandomQuestion->max_char}}</p>--}}
                                                    @endif
                                                @endforeach

                                                <span>Give mark : </span>
                                                <input type="text" id="qnScoreTextBox{{$singleRandomQuestion->attemptQnId}}" class="onlyNumber alloteScore form-control" size="3" value="" data-attemptQn="{{$singleRandomQuestion->attemptQnId}}">

                                            @elseif($singleRandomQuestion->qn_type=='multiple')
                                                @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                    @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                        @php $correct   =   0; @endphp
                                                        @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                            @if(($singleRandomQuestion->id==$singleStudentAnswer->qn_id)&&($singleStudentAnswer->answer_id==$singleAnswer->id))
                                                                @php $correct   =   1; @endphp
                                                            @endif
                                                        @endforeach
                                                        @if($correct==1)
                                                            @if($singleAnswer->correct==1)
                                                                <div class="form-group">
                                                                    <input class="form-check-input " type="radio" disabled checked>
                                                                    <label class="form-check-label" for="successRadio">{{$singleAnswer->answer}}</label> <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                <input type="radio" disabled checked> {{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>--}}
                                                                @php $check =   1;@endphp
                                                                @php $mark  =   $singleRandomQuestion->mark; @endphp
                                                            @else
                                                                <div class="form-group">
                                                                    <input class="form-check-input " type="radio" disabled checked>
                                                                    <label class="form-check-label" for="successRadio">{{$singleAnswer->answer}}</label> <i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                <input type="radio" disabled checked> {{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>--}}
                                                                @php $check =   -1;@endphp
                                                                @php
                                                                    $mark   =   0;
                                                                    if ($retrieveQuizDetail->negative_score==1){
                                                                    $mark  =   $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator;
                                                                }
                                                                @endphp
                                                            @endif
                                                        @else
                                                            <div class="form-group">
                                                                <input class="form-check-input " type="radio" disabled>
                                                                <label class="form-check-label" for="successRadio">{{$singleAnswer->answer}}</label>
                                                                @if($singleAnswer->correct==1)
                                                                    <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                                @endif
                                                            </div>
                                                            {{--                                                            <input type="radio" disabled> {{$singleAnswer->answer}}--}}

                                                        @endif
                                                    @endif
                                                @endforeach
                                            @elseif($singleRandomQuestion->qn_type=='checkbox')
                                                @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                    @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                        @php $correct   =   0; @endphp
                                                        @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                            @if(($singleRandomQuestion->id==$singleStudentAnswer->qn_id)&&($singleStudentAnswer->answer_id==$singleAnswer->id))
                                                                @php $correct   =   1; @endphp
                                                            @endif
                                                        @endforeach
                                                        @if($correct==1)
                                                            @if($singleAnswer->correct==1)
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" disabled checked>
                                                                    <label class="form-check-label" for="defaultCheckbox">{{$singleAnswer->answer}}</label>
                                                                    <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                <input type="checkbox" disabled checked>  {{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>--}}
                                                            @else
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" disabled checked>
                                                                    <label class="form-check-label" for="defaultCheckbox">{{$singleAnswer->answer}}</label>
                                                                    <i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                <input type="checkbox" disabled checked>  {{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>--}}
                                                            @endif
                                                        @else
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" disabled>
                                                                <label class="form-check-label" for="defaultCheckbox">{{$singleAnswer->answer}}</label>
                                                                @if($singleAnswer->correct==1)
                                                                    <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                                @endif
                                                            </div>
                                                            {{--                                                            <input type="checkbox" disabled>  {{$singleAnswer->answer}}--}}

                                                        @endif
                                                    @endif
                                                @endforeach

                                            @elseif($singleRandomQuestion->qn_type=='trueFalse')

                                                @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                    @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                        @php $correct   =   0; @endphp
                                                        @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                            @if(($singleRandomQuestion->id==$singleStudentAnswer->qn_id)&&($singleStudentAnswer->answer_id==$singleAnswer->id))
                                                                @php $correct   =   1; @endphp
                                                            @endif
                                                        @endforeach
                                                        @if($correct==1)
                                                            <br>
                                                            @if($singleAnswer->correct==1)
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" checked disabled>
                                                                    <label class="form-check-label" for="warningRadio">{{$singleAnswer->answer}}</label> <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                <input type="radio" checked disabled>{{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>--}}
                                                                @php $check =   1;@endphp
                                                                @php $mark  =   $singleRandomQuestion->mark; @endphp
                                                            @else
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" checked disabled>
                                                                    <label class="form-check-label" for="warningRadio">{{$singleAnswer->answer}}</label> <i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                <input type="radio" checked disabled>{{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>--}}
                                                                @php $check =   -1;@endphp
                                                                @php
                                                                    $mark   =   0;
                                                                    if ($retrieveQuizDetail->negative_score==1){
                                                                        $mark  =  - $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator;
                                                                    }
                                                                @endphp
                                                            @endif
                                                        @else
                                                            <br>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" disabled>
                                                                <label class="form-check-label" for="warningRadio">{{$singleAnswer->answer}}</label>
                                                            </div>
                                                            {{--                                                            <input type="radio" disabled>  {{$singleAnswer->answer}}--}}
                                                        @endif
                                                    @endif
                                                @endforeach

                                            @elseif($singleRandomQuestion->qn_type=='blank')
                                                @foreach($retrieveQuizQuestionAnswersBlank as $singleAnswer)
                                                    @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                        @php $correct   =   0; @endphp
                                                        @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                            @if(($singleRandomQuestion->id==$singleStudentAnswer->qn_id)&&($singleStudentAnswer->answer_id==$singleAnswer->id))
                                                                @php $correct   =   1; @endphp
                                                                <br>
                                                                @if($singleAnswer->answer==$singleStudentAnswer->answer)

                                                                    <div class="col-auto">
                                                                        <div class="input-group mb-2">
                                                                            <div class="input-group-prepend">
                                                                                <div class="input-group-text">
                                                                                    <i class="fa fa-check" style="color: green;"></i>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control" id="" value="{{$singleStudentAnswer->answer}}" disabled>
                                                                            </div>
                                                                            {{--                                                                            <input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 50%">--}}
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="col-auto">
                                                                        <div class="input-group mb-2">
                                                                            <div class="input-group-prepend">
                                                                                <div class="input-group-text">
                                                                                    <i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" class="form-control" id="" value="{{$singleStudentAnswer->answer}}">
                                                                            </div>
                                                                            {{--                                                                            <input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 30%">--}}
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                        @if($correct==1)

                                                        @else
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" id="" value="" disabled>
                                                            </div>
{{--                                                            <input type="text" disabled class="form-control" value="" style="width: 30%">--}}
                                                        @endif
                                                    @endif
                                                @endforeach
                                            @elseif($singleRandomQuestion->qn_type=='document')
                                                @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                    @if($singleRandomQuestion->id==$singleStudentAnswer->qn_id)
                                                        <h3><a target="_blank" href="{{ url('storage/LMS/Quiz/'.$singleStudentAnswer->answer) }}">Answer</a></h3>
                                                    @endif
                                                @endforeach

                                                <span>Give mark : </span>
                                                <input type="text" id="qnScoreTextBox{{$singleRandomQuestion->attemptQnId}}" class="onlyNumber alloteScore form-control" size="3" value="" data-attemptQn="{{$singleRandomQuestion->attemptQnId}}">
                                                <p>Maximum File Size : {{$singleRandomQuestion->max_file_size}} MB</p>
                                            @endif
                                        </div>
                                        <span style="font-size: 15px;font-weight: bold;">
                                        @if($singleRandomQuestion->marks_obtained<0)
                                                Marks Deducted : <span style="color: red">{{$singleRandomQuestion->marks_obtained}}</span>
                                            @else
                                                Marks Secured : <span style="color: green;" id="qn-score{{$singleRandomQuestion->attemptQnId}}">{{$singleRandomQuestion->marks_obtained}}</span>
                                            @endif
                                    </span>
                                    </div>
                                    <hr>
                                @endif
                            @endif
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    </div>

@endsection


@section('mobile-custom-script')
    <script>
        $(document).ready(function() {
            $(function () {

                $('.alloteScore').keyup(function (event) {
                    var score = $(this).val();
                    var keycode = (event.keyCode ? event.keyCode : event.which);
                    console.log(keycode);
                    // if(keycode === 13)
                    // {
                    if (score !== "") {
                        var attemptId = $(this).attr('data-attemptqn');
                        console.log(score);
                        console.log(attemptId);
                        $.ajax({
                            url: "{{route('update-quiz-score')}}",
                            method: "post",
                            dataType: "json",
                            data: {
                                attemptId: attemptId,
                                mark: score,
                                "_token": "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log('before send');
                            },
                            success: function (response) {
                                if (response.status === "success") {
                                    $('#qn-score' + attemptId).html(score);
                                } else if (response.status === "greater") {
                                    alert('Mark cant be greater that max question mark.');
                                    $('#qnScoreTextBox' + attemptId).val("");
                                } else if (response.status === "error") {
                                    alert('Error');
                                }
                            },
                            error: function () {
                                console.log('error in send');
                            }

                        });
                        // }
                    }


                });

                $(".onlyNumber").keypress(function (e) {
                    //if the letter is not digit then display error and don't type anything
                    if ((e.which != 8) && (e.which != 46) && (e.which != 0) && (e.which < 48 || e.which > 57)) {
                        return false;
                    }
                });

            });
        });
    </script>
@endsection




