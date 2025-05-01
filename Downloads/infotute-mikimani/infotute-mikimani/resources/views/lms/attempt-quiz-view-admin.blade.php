@extends('layouts.UI.master')
@section('title')
    Quiz Result
@endsection
@section('custom-css')
    <style>
        td {
            cursor              :   pointer;
        }
        a {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        {{--<div class="page-header">
            <h4 class="page-title"></h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Tables</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Tables</li>
            </ol>
        </div>--}}
        <div class="card">
            <div class="card-header">
                <div class="card-header" style="border-bottom: 1px solid #f1f2f2">
                    <div class="card-title"  style="font-weight: bold">
                        <span>Student Name: </span>
                        {{--<span>Student ID : {{$studentId}}</span>--}}
                    </div>
                </div>
            </div>
            <div class="card-body">
                <span style="font-weight: bold;font-size: 20px">Questions</span><br>

                @foreach($questionDistribution as $singleCategoryMarkCount)
                    <span style="font-weight: bold;font-size: 15px">Mark : {{$singleCategoryMarkCount->mark}}</span><br>
                    @php $sl   =   0; @endphp
                    @foreach($retrieveQuizQuestion as $singleRandomQuestion)
                        @if($singleRandomQuestion->mark==$singleCategoryMarkCount->mark)
                            @php $sl++; @endphp
                            @if($sl<=$singleCategoryMarkCount->required_question)
                                <div id="question{{$singleRandomQuestion->id}}" style="border-top: 1px solid #f1f2f2">
                                    <div class="row">
                                        <div class="col-sm-12" style="font-size: 15px">
                                            <span style="font-size: 15px;font-weight: bold">Qn {{$sl}}.</span>
                                            <b>{!!$singleRandomQuestion->question!!}</b>
                                        </div>
                                    </div>

                                    <div class="" id="qn{{$singleRandomQuestion->id}}">
                                        @if($singleRandomQuestion->qn_type=='essay')
                                            @foreach($retrieveStudentAnswers as $singleStudentAnswer)
                                                @if($singleRandomQuestion->id==$singleStudentAnswer->qn_id)
                                                    <textarea class="form-control" disabled maxlength   ="{{$singleRandomQuestion->max_char}}" style="width: 100%;margin-top: 1%;" rows="5">{{$singleStudentAnswer->answer}}</textarea>
                                                    <p style="color: red;font-size: 13px">Maximum Characters : {{$singleRandomQuestion->max_char}}</p>
                                                @endif
                                            @endforeach

                                            <span>Give mark : </span>
                                            <input type="text" id="qnScoreTextBox{{$singleRandomQuestion->attemptQnId}}" class="onlyNumber alloteScore" size="3" value="" data-attemptQn="{{$singleRandomQuestion->attemptQnId}}">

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
                                                        <br>
                                                        @if($singleAnswer->correct==1)
                                                            <input type="radio" disabled checked> {{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                            @php $check =   1;@endphp
                                                            @php $mark  =   $singleRandomQuestion->mark; @endphp
                                                        @else
                                                            <input type="radio" disabled checked> {{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                            @php $check =   -1;@endphp
                                                            @php
                                                                $mark   =   0;
                                                                if ($retrieveQuizDetail->negative_score==1){
                                                                    $mark  =   $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator;
                                                                }
                                                            @endphp
                                                        @endif
                                                    @else
                                                        <br>
                                                        <input type="radio" disabled> {{$singleAnswer->answer}}
                                                        @if($singleAnswer->correct==1)
                                                            <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                        @endif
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
                                                        <br>
                                                        @if($singleAnswer->correct==1)
                                                            <input type="checkbox" disabled checked>  {{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                        @else
                                                            <input type="checkbox" disabled checked>  {{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                        @endif
                                                    @else
                                                        <br>
                                                        <input type="checkbox" disabled>  {{$singleAnswer->answer}}
                                                        @if($singleAnswer->correct==1)
                                                            <i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                        @endif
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
                                                            <input type="radio" checked disabled>{{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>
                                                            @php $check =   1;@endphp
                                                            @php $mark  =   $singleRandomQuestion->mark; @endphp
                                                        @else
                                                            <input type="radio" checked disabled>{{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>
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
                                                        <input type="radio" disabled>  {{$singleAnswer->answer}}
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
                                                                        <input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 50%">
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
                                                                        <input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 30%">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                    @if($correct==1)

                                                    @else
                                                        <br>
                                                        <input type="text" disabled class="form-control" value="" style="width: 30%">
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
                                            <input type="text" id="qnScoreTextBox{{$singleRandomQuestion->attemptQnId}}" class="onlyNumber alloteScore" size="3" value="" data-attemptQn="{{$singleRandomQuestion->attemptQnId}}">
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
                            @endif
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>
        $(function () {

            $('.alloteScore').keypress(function (event) {
                var score       =  $(this).val();
                var keycode = (event.keyCode ? event.keyCode : event.which);
                if(keycode === 13){
                    if ((score!=="")) {
                        var attemptId   =  $(this).attr('data-attemptQn');
                        console.log(score);
                        console.log(attemptId);

                        $.ajax({
                            url        :  "{{route('update-quiz-score')}}",
                            method     :  "post",
                            dataType   :  "json",
                            data       :  {
                                attemptId  :  attemptId,
                                mark       :  score,
                                "_token"   :   "{{ csrf_token() }}",
                            },
                            beforeSend:function () {
                                console.log('before send');
                            },
                            success:function (response) {
                                if (response.status==="success"){
                                    $('#qn-score'+attemptId).html(score);
                                }
                                else if (response.status==="greater"){
                                    alert('Mark cant be greater that max question mark.');
                                    $('#qnScoreTextBox'+attemptId).val("");
                                }
                                else if (response.status==="error"){
                                    alert('Error');
                                }
                            },
                            error:function () {
                                console.log('error in send');
                            }

                        });
                    }
                }


            });

            $(".onlyNumber").keypress(function (e) {
                //if the letter is not digit then display error and don't type anything
                if ((e.which != 8) && (e.which !=	46) && (e.which != 0) && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });

        });
    </script>

@endsection
