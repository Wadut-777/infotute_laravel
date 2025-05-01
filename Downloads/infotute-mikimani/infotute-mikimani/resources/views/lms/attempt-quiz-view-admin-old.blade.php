@extends('layouts.master1')
@section('title')
    Quiz
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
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
        @include('layouts.messages')

        <div class="card">
            <div class="card-header">
                <h4>Student ID : {{$studentId}}</h4>
            </div>
            <div class="card-body">
                <span style="font-weight: bold;font-size: 20px">Questions : </span><br>

                @foreach($questionDistribution as $singleCategoryMarkCount)
                    <span style="font-weight: bold;font-size: 15px">Mark : {{$singleCategoryMarkCount->mark}}</span><br>
                    @php $sl=0; @endphp
                    @foreach($retrieveQuizQuestion as $singleRandomQuestion)
                        @if($singleRandomQuestion->mark==$singleCategoryMarkCount->mark)
                            @php $sl++; @endphp
                            @if($sl<=$singleCategoryMarkCount->required_question)
                                <div id="question{{$singleRandomQuestion->id}}" >
                                    <div class="row" style="background: #80bdff;">
                                        <div class="col-sm-12" style="padding-left: 5%;font-size: 15px">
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

                                            {{--<form action="{{route('update-quiz-score')}}" method="post">
                                                @csrf
                                                <span>Give mark : </span>
                                                <input type="text" class="onlyNumber" size="3">
                                                <input type="hidden" name="studentId" value="{{$studentId}}">
                                                <input type="hidden" name="quizId" value="{{$quizId}}">
                                                <input type="hidden" name="qnId" value="{{$singleRandomQuestion->id}}">
                                                <span class="btn btn-primary" type="submit" style="margin-left: 1%">Save</span>
                                            </form>--}}
                                        @elseif($singleRandomQuestion->qn_type=='multiple')
                                            {{--@php $mark  =   0; @endphp--}}
                                            {{--@php $check =   0;@endphp--}}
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
                                                            @php $mark  =   $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator; @endphp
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
                                            {{--@if($check==1)--}}
                                            {{--<p style="color: #0000FF;">Mark(s) Secured : {{$mark}}</p>--}}
                                            {{--@elseif($check==-1)--}}
                                            {{--<p style="color: #0000FF;">Mark(s) Deducted : {{$mark}}</p>--}}
                                            {{--@elseif($check==0)--}}
                                            {{--<p style="color: #0000FF;">Mark(s) Secured : {{$mark}}</p>--}}
                                            {{--@endif--}}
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
                                            {{--@php $mark  =   0; @endphp--}}
                                            {{--@php $check =   0;@endphp--}}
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
                                                            @php $mark  =  - $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator; @endphp
                                                        @endif
                                                    @else
                                                        <br>
                                                        <input type="radio" disabled>  {{$singleAnswer->answer}}
                                                    @endif
                                                @endif
                                            @endforeach
                                            {{--@if($check==1)--}}
                                            {{--<p style="color: #0000FF;">Mark(s) Secured : {{$mark}}</p>--}}
                                            {{--@elseif($check==-1)--}}
                                            {{--<p style="color: #0000FF;">Mark(s) Deducted : {{$mark}}</p>--}}
                                            {{--@elseif($check==0)--}}
                                            {{--<p style="color: #0000FF;">Mark(s) Secured : {{$mark}}</p>--}}
                                            {{--@endif--}}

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
                                                        {{--<br>
                                                        @if($singleAnswer->answer==$singleStudentAnswer->answer)
                                                            <i class="fa fa-check" style="color: green;padding-left: 1%"></i><input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 30%">
                                                        @else
                                                            <i class="fa fa-times" style="color: red;padding-left: 1%"></i><input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 30%">
                                                        @endif--}}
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
        $(document).ready(function () {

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
                    //display error message
                    // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                    return false;
                }
            });

        });
    </script>

@endsection
