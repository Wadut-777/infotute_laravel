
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

            @if($attempted == 0)
                <form action="{{route('post-lms-quiz-attempt')}}" method="post" id="submitForm" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="card scroll" style="margin-top: 5%">
                        <div class="card-body">
                            <h5 class="text" style="color: #8480ae">{{$quizTitle}} </h5>

                            {{--                        <p>10 Mark(s)</p>--}}

                            @foreach($questionDistribution as $singleCategoryMarkCount)
                                <span class="badge top-left" style="color: #0a0c0d; background-color: #e3f2fd">Marks : {{$singleCategoryMarkCount->mark}}</span>
                                @php $sl=0; @endphp
                                @foreach($retrieveQuizQuestion as $singleRandomQuestion)
                                    @if($singleRandomQuestion->mark == $singleCategoryMarkCount->mark)
                                        @php $sl++; @endphp
                                        @if($sl<=$singleCategoryMarkCount->required_question)
                                            {{--                                        <span class="badge  top-left" style="color: #0a0c0d; background-color: #ffebee">Required</span>--}}
                                            <p class="text" style="font-size: 15px;font-weight: bold ">{{$sl}}. {!!$singleRandomQuestion->question!!}</p>

                                            <div id="qn{{$singleRandomQuestion->id}}">
                                                @if($singleRandomQuestion->qn_type=='essay')
                                                    <div class="form-group">
                                                        <textarea class="form-control" id="" name="answers[{{$singleRandomQuestion->id}}]" cols="3" rows="5" maxlength="{{$singleRandomQuestion->max_char}}"></textarea>
                                                    </div>
                                                    <p style="color: red;font-size: 13px">Maximum Characters : {{$singleRandomQuestion->max_char}}</p>
                                                @elseif($singleRandomQuestion->qn_type=='multiple')
                                                    @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                        @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                            <br>
                                                            <input class="form-check-input " type="radio"  name="answers[{{$singleRandomQuestion->id}}]" value={{$singleAnswer->id}}>
                                                            <label class="form-check-label" for="successRadio">{{$singleAnswer->answer}}</label>
                                                            {{--                                                        <input type="radio" name="answers[{{$singleRandomQuestion->id}}]" value={{$singleAnswer->id}}> {{$singleAnswer->answer}}--}}
                                                        @endif
                                                    @endforeach
                                                @elseif($singleRandomQuestion->qn_type=='checkbox')
                                                    @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                        @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="answers[{{$singleRandomQuestion->id}}][]" value={{$singleAnswer->id}}>
                                                                <label class="form-check-label" for="defaultCheckbox">{{$singleAnswer->answer}}</label>
                                                            </div>
                                                            {{--                                                        <input type="checkbox" name="answers[{{$singleRandomQuestion->id}}][]" value={{$singleAnswer->id}}>  {{$singleAnswer->answer}}--}}
                                                        @endif
                                                    @endforeach

                                                @elseif($singleRandomQuestion->qn_type=='trueFalse')
                                                    @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                        @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="answers[{{$singleRandomQuestion->id}}]" value={{$singleAnswer->id}}>
                                                                <label class="form-check-label" for="warningRadio">{{$singleAnswer->answer}}</label>
                                                            </div>
                                                            {{--                                                        <br>--}}
                                                            {{--                                                        <input type="radio" name="answers[{{$singleRandomQuestion->id}}]" value={{$singleAnswer->id}}>  {{$singleAnswer->answer}}--}}
                                                        @endif
                                                    @endforeach
                                                @elseif($singleRandomQuestion->qn_type=='blank')
                                                    @foreach($retrieveQuizQuestionAnswersBlank as $singleAnswer)
                                                        @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                            <div class="form-group">
                                                                <input class="form-control" id="" name="answers[{{$singleRandomQuestion->id}}][{{$singleAnswer->id}}]">
                                                            </div>
                                                            {{--                                                        <br>--}}
                                                            {{--                                                        <input type="text" class="form-control" style="width: 30%" name="answers[{{$singleRandomQuestion->id}}][{{$singleAnswer->id}}]">--}}
                                                        @endif
                                                    @endforeach
                                                @elseif($singleRandomQuestion->qn_type=='document')
                                                    <div class="form-group">
                                                        <label class="form-label" for="customFileSm">Upload Your Answer </label>
                                                        <input class="form-control form-control-sm validateFile" id="customFileSm" type="file" name="answers[{{$singleRandomQuestion->id}}]"  data-size="{{$singleRandomQuestion->max_file_size}}" data-ext="{{App\Services\MyHelper::checkQuestionFileExtension($singleRandomQuestion->id)}}">
                                                    </div>

                                                    {{--                                                <input type="file" name="answers[{{$singleRandomQuestion->id}}]" class="validateFile" style="margin-top: 1%"--}}
                                                    {{--                                                       data-size="{{$singleRandomQuestion->max_file_size}}" data-ext="{{App\Services\MyHelper::checkQuestionFileExtension($singleRandomQuestion->id)}}">--}}
                                                    <div style="font-size: 14px">
                                                        Maximum File Size : <span style="color: red">{{$singleRandomQuestion->max_file_size}} MB</span><br>
                                                        Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkQuestionFileExtension($singleRandomQuestion->id)}}
                                                    </span>
                                                    </div>
                                                @endif
                                                <hr>
                                            </div>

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

                    <input type="hidden" value="{{$studentId}}" name="studentId">
                    <input type="hidden" value="{{$quizId}}" name="quizId">

                </form>

                <button class="btn btn-primary w-100 but" data-bs-toggle="modal" data-bs-target="#bootstrapBasicModal" type="">Submit</button>

            @elseif($attempted==1)
                <h3>Already Attempted</h3>
                <span style="color: blue;font-size: 15px"><a href="{{route('attempt-quiz-view',[$quizId,$studentId])}}">View my answers</a></span>
            @endif
        </div>
    </div>

    <div class="modal fade" id="bootstrapBasicModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p  style="font-weight: bold;font-size: 16px">You are about to complete your Quiz</p>
                    <p>Please confirm your submission</p>
                </div>
                <div class="modal-footer">
{{--                    <a href="{{route('quizz-done')}}">--}}
                        <button class="btn btn-sm btn-primary" type="button" id="modalOk">OK</button>
{{--                    </a>--}}
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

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




