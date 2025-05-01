@extends('layouts_new.master')

@section('title')
    LMS Subject View
@endsection

@section('custom-css')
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
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
        <div class="row">
            <div class="col-7">
                <div class="author-thumb" style="float: left; margin-right: 10px;">
                    <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                </div>
                <div class="author-content" >
                    <a href="javascript:void(0);" class="h3 author-name">Generate Random Question</a>
                    <div class="country">INFOTUTE |  School Management System</div>
                </div>

            </div>
            <div class="col-5">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">LMS</a></li>
                            <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Dashboard</a></li>
                            <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Subject View</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Generate Random Question</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="box">
    <div class="container">
        <div class="box-header without-border mt-0">
            <span style="font-weight: bold">Category :</span>

            @foreach($category as $singleCategory)
                <span class="btn btn-primary">{{$singleCategory->title}}</span>
            @endforeach
        </div>
        <div class="box-body pt-0">
            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                <thead class="bg-secondary" style="text-align: center">
                <th>Mark</th>
                <th>No of Question(s) Required</th>
                <th>Retrieve no of Question(s)</th>
                </thead>
                <tbody style="text-align: center;">
                @foreach($questionDistribution as $singleCategoryMarkCount)
                        <tr>
                            <td>{{$singleCategoryMarkCount->mark}}</td>
                            <td>{{$singleCategoryMarkCount->required_question}}</td>
                            <td>{{$singleCategoryMarkCount->total_question}}</td>
                        </tr>
                @endforeach
                </tbody>
            </table>



            @if($selectedQn==0)
                <span style="font-weight: bold;font-size: 20px">Generate Questions : </span><br>
                <span style="font-weight: bold;font-size: 10px">Note : Shuffle and click Save</span>
                <form action="{{route('save-quiz-questions')}}" method="post">
                    @csrf
                    <div align="center">
                        <a href="{{route('generate-random-question',$quizId)}}"><span class="btn btn-primary">Shuffle Questions</span></a>
                    </div>
                    @php $quizQn    =   array(); @endphp



                    @foreach($questionDistribution as $singleCategoryMarkCount)
                        <span style="font-weight: bold;font-size: 15px">Mark : {{$singleCategoryMarkCount->mark}}</span><br>
                        @php $sl=0; @endphp
                        @foreach($retrieveRandomQuestion as $singleRandomQuestion)
                            @if($singleRandomQuestion->mark==$singleCategoryMarkCount->mark)
                                @php $sl++; @endphp
                                @if($sl<=$singleCategoryMarkCount->total_question)
                                    @php $quizQn[]    =   $singleRandomQuestion->qn_id; @endphp
                                <div id="question{{$singleRandomQuestion->qn_id}}" >
                                    <div class="row" style="background: #80bdff;">
                                        <div class="col-sm-11" style="padding-left: 5%;font-size: 15px" data-bs-toggle="collapse"
                                             data-bs-target="#qn{{$singleRandomQuestion->qn_id}}"
                                             aria-expanded="true" aria-controls="studentDetails">
                                            <span style="color: blue">
                                                @if($singleRandomQuestion->qn_type=='essay')
                                                    Question Type : Essay
                                                @elseif($singleRandomQuestion->qn_type=='multiple')
                                                    Question Type : Single Correct Answer
                                                @elseif($singleRandomQuestion->qn_type=='checkbox')
                                                    Question Type : Multiple Correct Answers
                                                @elseif($singleRandomQuestion->qn_type=='trueFalse')
                                                    Question Type : True or False
                                                @elseif($singleRandomQuestion->qn_type=='blank')
                                                    Question Type : Fill the blank(s)
                                                @elseif($singleRandomQuestion->qn_type=='document')
                                                    Question Type : Document Upload
                                                @endif
                                            </span>

                                            <br>
                                            <span style="font-size: 15px;font-weight: bold">Qn {{$sl}}. </span>
                                            <b>{!!$singleRandomQuestion->question!!}</b>
                                        </div>
                                        <div class="col-sm-1" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                            <span style="padding:0px" class="btn btn-link"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#qn{{$singleRandomQuestion->qn_id}}"
                                                    aria-expanded="true" aria-controls="studentDetails">
                                                <i class="fa fa-cog" style="font-size: 15px"></i>
                                            </span>&nbsp;&nbsp;
                                        </div>
                                    </div>

                                    <div class="collapse" id="qn{{$singleRandomQuestion->qn_id}}">
                                        @if($singleRandomQuestion->qn_type=='essay')
                                            <p>Maximum Character : {{$singleRandomQuestion->max_char}}</p>
                                        @elseif($singleRandomQuestion->qn_type=='multiple')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                        <input type="radio" @if($singleAnswer->correct==1) checked @endif disabled>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='checkbox')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    <input type="checkbox" @if($singleAnswer->correct==1) checked @endif disabled>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach

                                        @elseif($singleRandomQuestion->qn_type=='trueFalse')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    <input type="radio" @if($singleAnswer->correct==1) checked @endif disabled>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='blank')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='document')
                                            <p>Maximum File Size : {{$singleRandomQuestion->max_file_size}} MB</p>
                                        @endif
                                    </div>
                                    <br>
                                </div>
                            @endif
                            @endif
                        @endforeach
                    @endforeach


                    <div align="center">
                        <input type="hidden" name="quizQn" value="{{implode(',',$quizQn)}}">
                        <input type="hidden" name="quizId" value="{{$quizId}}">
                        @if($questionCount<=$retrieveRandomQuestion->count())
                            <button class="btn btn-primary">Save</button>
                        @else
                            <span style="color: #ff0000">Sufficient Questions not found from Question Bank</span>
                        @endif
                    </div>
                </form>
            @elseif($selectedQn==1)
                <span style="font-weight: bold;font-size: 20px">Generated Questions : </span><br>
                @foreach($questionDistribution as $singleCategoryMarkCount)
                    <span style="font-weight: bold;font-size: 15px">Mark : {{$singleCategoryMarkCount->mark}}</span><br>
                    @php $sl=0; @endphp
                    @foreach($retrieveRandomQuestion as $singleRandomQuestion)
                        @if($singleRandomQuestion->mark==$singleCategoryMarkCount->mark)
                            @php $sl++; @endphp
                                <div id="question{{$singleRandomQuestion->qn_id}}" >
                                    <div class="row" style="background: #80bdff;">
                                        <div class="col-sm-11" style="padding-left: 5%;font-size: 15px" data-bs-toggle="collapse"
                                             data-bs-target="#qn{{$singleRandomQuestion->qn_id}}"
                                             aria-expanded="true" aria-controls="studentDetails">
                                            <span style="color: blue">
                                                @if($singleRandomQuestion->qn_type=='essay')
                                                    Question Type : Essay
                                                @elseif($singleRandomQuestion->qn_type=='multiple')
                                                    Question Type : Single Correct Answer
                                                @elseif($singleRandomQuestion->qn_type=='checkbox')
                                                    Question Type : Multiple Correct Answers
                                                @elseif($singleRandomQuestion->qn_type=='trueFalse')
                                                    Question Type : True or False
                                                @elseif($singleRandomQuestion->qn_type=='blank')
                                                    Question Type : Fill the blank(s)
                                                @elseif($singleRandomQuestion->qn_type=='document')
                                                    Question Type : Document Upload
                                                @endif
                                            </span>

                                            <br>
                                            <span style="font-size: 15px;font-weight: bold">Qn {{$sl}}.</span>
                                            <b>{!!$singleRandomQuestion->question!!}</b>
                                        </div>
                                        <div class="col-sm-1" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                            <span style="padding:0px" class="btn btn-link"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#qn{{$singleRandomQuestion->qn_id}}"
                                                    aria-expanded="true" aria-controls="studentDetails">
                                                <i class="fa fa-cog" style="font-size: 15px"></i>
                                            </span>&nbsp;&nbsp;
                                        </div>
                                    </div>

                                    <div class="collapse" id="qn{{$singleRandomQuestion->qn_id}}">
                                        @if($singleRandomQuestion->qn_type=='essay')
                                            <p>Maximum Character : {{$singleRandomQuestion->max_char}}</p>
                                        @elseif($singleRandomQuestion->qn_type=='multiple')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    <input type="radio" @if($singleAnswer->correct==1) checked @endif disabled>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='checkbox')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    <input type="checkbox" @if($singleAnswer->correct==1) checked @endif disabled>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach

                                        @elseif($singleRandomQuestion->qn_type=='trueFalse')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    <input type="radio" @if($singleAnswer->correct==1) checked @endif disabled>  {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='blank')
                                            @foreach($retrieveRandomQuestionAnswers as $singleAnswer)
                                                @if($singleAnswer->qn_id==$singleRandomQuestion->qn_id)
                                                    <br>
                                                    {{$singleAnswer->answer}}
                                                @endif
                                            @endforeach
                                        @elseif($singleRandomQuestion->qn_type=='document')
                                            <p>Maximum File Size : {{$singleRandomQuestion->max_file_size}} MB</p>
                                        @endif
                                    </div>
                                    <br>
                                </div>
                        @endif
                    @endforeach
                @endforeach
                <div align="center">
                    <a href="{{route('attempt-quiz-test',$quizId)}}" target="_blank"><span class="btn btn-primary">Take a Test</span></a>
                </div>

            @endif



    </div>
    </div>
    </div>
        </div>
    </div>
@endsection



@section('custom-script')


@endsection
