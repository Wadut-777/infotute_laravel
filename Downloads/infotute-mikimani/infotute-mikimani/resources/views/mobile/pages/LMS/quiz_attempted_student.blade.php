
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
                    {{--                            <h5 class="text" style="color: #8480ae">{{$quizTitle}} </h5>--}}

                    {{--                        <p>10 Mark(s)</p>--}}

                    @foreach($questionDistribution as $singleCategoryMarkCount)
                        <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">Marks : {{$singleCategoryMarkCount->mark}}</span>
                        @php $sl=0; @endphp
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
                                                    @endif
                                                @endforeach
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
                                                                {{--                                                                        <input type="radio" disabled checked> {{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>--}}
                                                                @php $check =   1;@endphp
                                                                @php $mark  =   $singleRandomQuestion->mark; @endphp
                                                            @else
                                                                <div class="form-group">
                                                                    <input class="form-check-input " type="radio" disabled checked>
                                                                    <label class="form-check-label" for="successRadio">{{$singleAnswer->answer}}</label> <i class="fa fa-times" style="color: red;padding-left: 1%"></i>
                                                                </div>
                                                                {{--                                                                        <input type="radio" disabled checked> {{$singleAnswer->answer}}<i class="fa fa-times" style="color: red;padding-left: 1%"></i>--}}
                                                                @php $check =   -1;@endphp
                                                                @php $mark  =   $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator; @endphp
                                                            @endif
                                                        @else
                                                            <div class="form-group">
                                                                <input class="form-check-input " type="radio" disabled>
                                                                <label class="form-check-label" for="successRadio">{{$singleAnswer->answer}}</label>
                                                            </div>
                                                            {{--                                                            <input type="radio" disabled> {{$singleAnswer->answer}}--}}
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
                                                            @if($singleAnswer->correct==1)
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" disabled checked>
                                                                    <label class="form-check-label" for="defaultCheckbox">{{$singleAnswer->answer}}</label>
                                                                </div>
                                                                {{--                                                                <input type="checkbox" disabled checked>  {{$singleAnswer->answer}}<i class="fa fa-check" style="color: green;padding-left: 1%"></i>--}}
                                                            @else
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" disabled checked>
                                                                    <label class="form-check-label" for="defaultCheckbox">{{$singleAnswer->answer}}</label>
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
                                                            {{--                                                            @if($singleAnswer->correct==1)--}}
                                                            {{--                                                                <i class="fa fa-check" style="color: green;padding-left: 1%"></i>--}}
                                                            {{--                                                            @endif--}}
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
                                                                @php $mark  =  - $retrieveQuizDetail->negative_point_numerator/$retrieveQuizDetail->negative_point_denomenator; @endphp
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
                                                                @php $correct = 1; @endphp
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
                                                            {{--<br>
                                                            @if($singleAnswer->answer==$singleStudentAnswer->answer)
                                                                <i class="fa fa-check" style="color: green;padding-left: 1%"></i><input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 30%">
                                                            @else
                                                                <i class="fa fa-times" style="color: red;padding-left: 1%"></i><input type="text" disabled class="form-control" value="{{$singleStudentAnswer->answer}}" style="width: 30%">
                                                            @endif--}}
                                                        @else
                                                            <br>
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
                                                <p>Maximum File Size : {{$singleRandomQuestion->max_file_size}} MB</p>
                                            @endif
                                        </div>
                                        <span style="font-size: 15px;font-weight: bold;">
                                @if($singleRandomQuestion->marks_obtained<0)
                                                Marks Deducted : <span style="color: red">{{$singleRandomQuestion->marks_obtained}}</span>
                                            @else
                                                Marks Secured : <span style="color: green;">{{$singleRandomQuestion->marks_obtained}}</span>
                                            @endif
                            </span>
                                    </div>
                                    <hr>
                                @endif

                            @endif
                        @endforeach
                    @endforeach




                    {{--                        <span class="badge  top-left" style="color: #0a0c0d; background-color: #ffebee">Required</span>--}}
                    {{--                        <p class="text" style="font-size: 15px;font-weight: bold ">Which of the following is not a type of cash flows shown in cash flow statement ?</p>--}}


                    {{--                        <div class="form-check">--}}
                    {{--                            <input class="form-check-input" type="radio" name="exampleRadio" id="warningRadio">--}}
                    {{--                            <label class="form-check-label" for="warningRadio">Ledger</label>--}}
                    {{--                        </div>--}}

                    {{--                        <div class="form-check">--}}
                    {{--                            <input class="form-check-input" type="radio" name="exampleRadio" id="successRadio" checked>--}}
                    {{--                            <label class="form-check-label" for="successRadio">Investing Cash Flow</label>--}}
                    {{--                        </div>--}}
                    {{--                        <div class="form-check">--}}
                    {{--                            <input class="form-check-input " type="radio" name="exampleRadio" id="successRadio" checked>--}}
                    {{--                            <label class="form-check-label" for="successRadio">Operating Cash Flow</label>--}}
                    {{--                        </div>--}}

                    {{--                        <div class="form-check">--}}
                    {{--                            <input class="form-check-input" type="radio" name="exampleRadio" id="secondaryRadio">--}}
                    {{--                            <label class="form-check-label" for="secondaryRadio">Journal</label>--}}
                    {{--                        </div>--}}

                    {{--                        <hr>--}}

                    {{--                        <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">2 of 5</span>--}}
                    {{--                        <p>10 Mark(s)</p>--}}
                    {{--                        <span class="badge  top-left" style="color: #0a0c0d; background-color: #ffebee">Required</span>--}}

                    {{--                        <p class="text" style="font-size: 15px;font-weight: bold ">Which of the following is not a type of cash flows shown in cash flow statement ?</p>--}}


                    {{--                        <!-- Default checkbox -->--}}
                    {{--                        <div class="form-check">--}}
                    {{--                            <input class="form-check-input" type="checkbox" value="" id="defaultCheckbox">--}}
                    {{--                            <label class="form-check-label" for="defaultCheckbox"> Investing Cash Flow</label>--}}
                    {{--                        </div>--}}
                    {{--                        <!-- Checked checkbox -->--}}
                    {{--                        <div class="form-check">--}}
                    {{--                            <input class="form-check-input" type="checkbox" value="" id="checkedCheckbox" checked>--}}
                    {{--                            <label class="form-check-label" for="checkedCheckbox">Operating Cash Flow</label>--}}
                    {{--                        </div>--}}



                    {{--                        <hr>--}}

                    {{--                        <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">3 of 5</span>--}}
                    {{--                        <p>10 Mark(s)</p>--}}
                    {{--                        <span class="badge  top-left" style="color: #0a0c0d; background-color: #ffebee">Required</span>--}}
                    {{--                        <p class="text" style="font-size: 15px;font-weight: bold ">Which of the following is not a type of cash flows shown in cash flow statement ?</p>--}}


                    {{--                        <div class="form-group">--}}
                    {{--                            <textarea class="form-control" id="exampleTextarea1" name="" cols="3" rows="5" placeholder="Write your answer..."></textarea>--}}
                    {{--                        </div>--}}

                    {{--                        <hr>--}}

                    {{--                        <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">4 of 5</span>--}}
                    {{--                        <p>10 Mark(s)</p>--}}
                    {{--                        <span class="badge  top-left" style="color: #0a0c0d; background-color: #ffebee">Required</span>--}}
                    {{--                        <p class="text" style="font-size: 15px;font-weight: bold ">Which of the following is not a type of cash flows shown in cash flow statement ?</p>--}}


                    {{--                        <div class="form-group">--}}
                    {{--                            <label class="form-label" for="customFileSm">Upload Your Answer </label>--}}
                    {{--                            <input class="form-control form-control-sm" id="customFileSm" type="file">--}}
                    {{--                        </div>--}}

                    {{--                        <hr>--}}

                    {{--                        <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">5 of 5</span>--}}
                    {{--                        <p>10 Mark(s)</p>--}}
                    {{--                        <span class="badge  top-left" style="color: #0a0c0d; background-color: #ffebee">Required</span>--}}
                    {{--                        <p class="text" style="font-size: 15px;font-weight: bold ">A branch of accounting that generates reports and information for the use of internal management for decision making purpose is known as</p>--}}
                    {{--                        <input class="form-control" id="exampleInputText" type="text" placeholder="Write your answer..." style="border: none;border-bottom: 1px solid #ced4da;border-radius: 0px">--}}
                </div>
            </div>

            {{--            <input type="hidden" value="{{$studentId}}" name="studentId">--}}
            {{--            <input type="hidden" value="{{$quizId}}" name="quizId">--}}

            {{--                </form>--}}

            {{--            <button class="btn btn-primary w-100 but" data-bs-toggle="modal" data-bs-target="#bootstrapBasicModal" type="">Submit</button>--}}

            {{--            @elseif($attempted==1)--}}
            {{--                <h3>Already Attempted</h3>--}}
            {{--                <span style="color: blue;font-size: 15px"><a href="{{route('attempt-quiz-view',[$quizId,$studentId])}}">View my answers</a></span>--}}
            {{--            @endif--}}
        </div>
    </div>

    {{--    <div class="modal fade" id="bootstrapBasicModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">--}}
    {{--        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">--}}
    {{--            <div class="modal-content" style="width: 86%; margin-left: 7%;">--}}
    {{--                <div class="modal-body">--}}
    {{--                    <p  style="font-weight: bold;font-size: 16px">You are about to complete your Quiz</p>--}}
    {{--                    <p>Please confirm your submission</p>--}}
    {{--                </div>--}}
    {{--                <div class="modal-footer">--}}
    {{--                    --}}{{--                    <a href="{{route('quizz-done')}}">--}}
    {{--                    <button class="btn btn-sm btn-primary" type="button" id="modalOk">OK</button>--}}
    {{--                    --}}{{--                    </a>--}}
    {{--                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

@endsection


@section('mobile-custom-script')
    <script>
        $(function () {

            $(".validateFile").change(function () {
                var fileName    =   $(this).val();
                var fileSize    =   $(this).attr("data-size")*1024*1024;
                var fileExt     =   $(this).attr("data-ext");

                var fileSizeUpload      =   this.files[0].size;
                var fileExtensionUpload =   fileName .replace(/^.*\./, '');

                if(fileExt.includes(fileExtensionUpload)){
                    if (fileSize>fileSizeUpload){
                    }
                    else {
                        alert('File size is greater.');
                        $(this).val("");
                    }
                }
                else {
                    alert('File extension not supported.');
                    $(this).val("");
                }
            });

            $('#btnSubmit').click(function () {
                $('#bootstrapBasicModal').modal('show');
                // if(c===true)
                // {
                //     $("#myForm").submit();
                // }
            });

            $('#modalOk').click(function () {
                $("#submitForm").submit();
            });



            $(".validateFile").change(function () {
                var fileName    =   $(this).val();
                var fileSize    =   $(this).attr("data-size")*1024*1024;
                var fileExt     =   $(this).attr("data-ext");

                var fileSizeUpload      =   this.files[0].size;
                var fileExtensionUpload =   fileName .replace(/^.*\./, '');

                if(fileExt.includes(fileExtensionUpload)){
                    if (fileSize>fileSizeUpload){
                    }
                    else {
                        alert('File size is greater.');
                        $(this).val("");
                    }
                }
                else {
                    alert('File extension not supported.');
                    $(this).val("");
                }
            });

        });

    </script>
@endsection




