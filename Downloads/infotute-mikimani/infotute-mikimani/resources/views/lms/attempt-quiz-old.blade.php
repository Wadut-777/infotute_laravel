@extends('layouts.master1')

@section('title')
    Quiz
@endsection

@section('custom-style')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        a {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .nav-link{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <br><br>
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="container h-100 d-flex justify-content-center">
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{session('success')}}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container h-100 d-flex justify-content-center">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{session('error')}}
                </div>
            </div>
        @endif

        <h1>Student ID : {{$studentId}}</h1>

        @if($attempted==0)

            <span style="font-weight: bold;font-size: 20px">Questions : </span><br>

            <form action="{{route('submit-quiz')}}" method="post" id="submitForm" enctype="multipart/form-data">
                {{ csrf_field() }}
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
                                            <textarea class="form-control" name="answers[{{$singleRandomQuestion->id}}]" id="" style="width: 100%;margin-top: 1%;" rows="5" maxlength="{{$singleRandomQuestion->max_char}}"></textarea>
                                            <p style="color: red;font-size: 13px">Maximum Characters : {{$singleRandomQuestion->max_char}}</p>
                                        @elseif($singleRandomQuestion->qn_type=='multiple')
                                            @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                    <br>
                                                    <input type="radio" name="answers[{{$singleRandomQuestion->id}}]" value={{$singleAnswer->id}}> {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='checkbox')
                                            @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                    <br>
                                                    <input type="checkbox" name="answers[{{$singleRandomQuestion->id}}][]" value={{$singleAnswer->id}}>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach

                                        @elseif($singleRandomQuestion->qn_type=='trueFalse')
                                            @foreach($retrieveQuizQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                    <br>
                                                    <input type="radio" name="answers[{{$singleRandomQuestion->id}}]" value={{$singleAnswer->id}}>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='blank')
                                            @foreach($retrieveQuizQuestionAnswersBlank as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->id)
                                                    <br>
                                                    <input type="text" class="form-control" style="width: 30%" name="answers[{{$singleRandomQuestion->id}}][{{$singleAnswer->id}}]">
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='document')
                                            <input type="file" name="answers[{{$singleRandomQuestion->id}}]" class="validateFile" style="margin-top: 1%"
                                            data-size="{{$singleRandomQuestion->max_file_size}}" data-ext="{{App\Services\MyHelper::checkQuestionFileExtension($singleRandomQuestion->id)}}">
                                            Maximum File Size : <span style="color: red">{{$singleRandomQuestion->max_file_size}} MB</span>
                                            Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkQuestionFileExtension($singleRandomQuestion->id) }}
                                            </span>
                                        @endif


                                    </div>
                                    <br>
                                </div>
                            @endif
                        @endif
                    @endforeach
                @endforeach

                <div align="center">
                    <input type="hidden" name="studentId" value="{{$studentId}}">
                    <input type="hidden" name="quizId" value="{{$quizId}}">
                    <button class="btn btn-success btn-lg" id="btnSubmit">Submit</button>
                </div>
            </form>
            <br><br>

        @elseif($attempted==1)
            <h3>Already Attempted</h3>
            <span style="color: blue;font-size: 15px"><a href="{{route('attempt-quiz-view',[$quizId,$studentId])}}">View my answers</a></span>
        @endif


    </div>
@endsection



@section('custom-script')
    <script>
        $(document).ready(function () {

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
