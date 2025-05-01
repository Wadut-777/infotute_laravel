@extends('layouts.master1')

@section('title')
    LMS Subject View
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">--}}
    <style>

        .fontColor {
            color: white;
        }

        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .pointer{
            cursor              :   pointer;
        }

        .tooltip2 {
            position: relative;
            display: inline-block;
        }

        .tooltip2 .tooltiptext2 {
            visibility: hidden;
            width: 200px;
            background-color: navajowhite;
            color: black;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
            top: -5px;
            left: 105%;
        }

        .tooltip2:hover .tooltiptext2 {
            visibility: visible;
        }

        /*@media (min-width: 1200px) {
            .container {
                width: 1000px;
            }
        }*/
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')

        <div class="card-header" style="margin-bottom: 1%;margin-top: 1%">
            {{--<h3>{{$subjectDetails->subName}} ({{$subjectDetails->className}} - {{$subjectDetails->secName}})   {{$subjectDetails->subType}}</h3>--}}
        </div>

        <div class="row">
            <div class="col-sm-5">
                <div class="card height-auto">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span>Flip Class</span>
                    </div>
                    <div class="card-body height-auto">

                        @foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                            <div class="panel panel-default" id="lmsSection{{$retrieveSingleSubjectSections->id}}">

                                <div class="row">
                                    <div class="col-sm-9" style="padding-left: 5%;font-size: 15px">
                                        <b>Section</b><span> : {{$retrieveSingleSubjectSections->title}}</span>
                                    </div>
                                    <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 2%">
                                <span><i class="fa fa-edit" style="color: blue;font-size: 13px"
                                         data-toggle="modal" data-target="#modalEditSection" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"
                                    ></i></span>&nbsp;&nbsp;
                                        <span><i class="fa fa-trash" style="color: red;font-size: 13px"
                                                 onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i></span>
                                    </div>
                                </div>

                                <div style="padding-left: 2%;font-size: 15px"><span>{{$retrieveSingleSubjectSections->objective}}</span></div>
                                @foreach($retrieveLectures as $retrieveSingleLectures)
                                    @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                        <div id="lecture{{$retrieveSingleLectures->id}}">
                                            <hr>
                                            <div class="row">
                                                <div class="col-sm-6" style="padding-left: 5%;font-size: 15px">
                                                    Lecture : {{$retrieveSingleLectures->title}}
                                                </div>
                                                <div class="col-sm-6" align="right" style="padding-right: 5%;size: 20px">
                                                    @if($retrieveSingleLectures->status=="live")
                                                        {{--<input type="checkbox" checked onclick="changeStatus(this,'{{$retrieveSingleLectures->id}}')">--}}
                                                        <input type="checkbox" id="{{$retrieveSingleLectures->id}}" class="changeStatus" name="{{$retrieveSingleLectures->status}}"
                                                               value="{{$retrieveSingleLectures->id}}" data-status="{{$retrieveSingleLectures->status}}" checked data-toggle="toggle"
                                                               data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                    @else
                                                        <input type="checkbox" id="{{$retrieveSingleLectures->id}}" class="changeStatus" name="{{$retrieveSingleLectures->status}}"
                                                               value="{{$retrieveSingleLectures->id}}" data-status="{{$retrieveSingleLectures->status}}" data-toggle="toggle"
                                                               data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                        {{--<input type="checkbox" class="changeStatus" data-toggle="toggle" onclick="changeStatus('{{$retrieveSingleSubjectSections->id}}')" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">--}}
                                                    @endif
                                                    &nbsp;&nbsp;
                                                    <button style="padding:0px" class="btn btn-link"
                                                            data-toggle="collapse"
                                                            data-target="#lectureDetail{{$retrieveSingleLectures->id}}"
                                                            aria-expanded="true" aria-controls="studentDetails">
                                                        <i class="fas fa-cog" style="font-size: 15px"></i>
                                                    </button>&nbsp;&nbsp;
                                                    <span><i class="fa fa-edit" style="color: blue;font-size: 13px"
                                                             data-toggle="modal" data-target="#modalEditLecture" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"
                                                        ></i></span>&nbsp;&nbsp;
                                                    <span><i class="fa fa-trash" style="color: red;font-size: 13px"
                                                             onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></span>
                                                </div>

                                            </div>
                                            <div class="collapse" id="lectureDetail{{$retrieveSingleLectures->id}}" style="padding-left: 5%">
                                                {{$retrieveSingleLectures->description}}<br><br>

                                                @foreach($retrieveLecturesTexts as $retrieveSingleLecturesText)
                                                    @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                        <div class="row" style="padding-left: 5%" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                            <div class="col-sm-10">
                                                                <span class="far fa-file-alt"></span>&nbsp;&nbsp;&nbsp;{{$retrieveSingleLecturesText->title}}
                                                            </div>
                                                            <div class="col-sm-2">
                                                    <span><i class="fa fa-edit" style="color: blue;font-size: 10px"
                                                             data-toggle="modal" data-target="#modalEditLectureText" onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"
                                                        ></i></span>&nbsp;&nbsp;
                                                                <span><i class="fa fa-trash" style="color: red;font-size: 10px"
                                                                         onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i></span>
                                                            </div>
                                                        </div>

                                                    @endif
                                                @endforeach

                                                @foreach($retrieveLecturesDocs as $retrieveSingleLecturesDoc)
                                                    @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                        <div class="row" style="padding-left: 5%" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                            <div class="col-sm-10">
                                                                <span class="fa fa-book"></span>&nbsp;&nbsp;&nbsp;{{$retrieveSingleLecturesDoc->title}}
                                                            </div>
                                                            <div class="col-sm-2">
                                                                {{--<span><i class="fa fa-edit" style="color: blue;font-size: 10px" data-toggle="modal" data-target="#modalEditLectureDoc"
                                                                         onclick="retrieveLectureDocDetails('{{$retrieveSingleLecturesDoc->id}}')"></i></span>&nbsp;&nbsp;--}}
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><i class="fa fa-trash" style="color: red;font-size: 10px"
                                                                                                                         onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i></span>
                                                            </div>
                                                        </div>

                                                    @endif
                                                @endforeach

                                                @foreach($retrieveLecturesPresentations as $retrieveSingleLecturesPresentation)
                                                    @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                        <div class="row" style="padding-left: 5%" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                            <div class="col-sm-10">
                                                                <span class="fa fa-desktop"></span>&nbsp;&nbsp;&nbsp;{{$retrieveSingleLecturesPresentation->title}}
                                                            </div>
                                                            <div class="col-sm-2">
                                                                {{--<span><i class="fa fa-edit" style="color: blue;font-size: 10px" data-toggle="modal" data-target="#modalEditLectureDoc"
                                                                         onclick="retrieveLecturePresentationDetails('{{$retrieveSingleLecturesPresentation->id}}')"></i></span>&nbsp;&nbsp;--}}
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><i class="fa fa-trash" style="color: red;font-size: 10px"
                                                                                                                         onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i></span>
                                                            </div>
                                                        </div>

                                                    @endif
                                                @endforeach

                                                @foreach($retrieveLecturesAudios as $retrieveSingleLecturesAudios)
                                                    @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                        <div class="row" style="padding-left: 5%" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                            <div class="col-sm-10">
                                                                <span class="fa fa-headphones"></span>&nbsp;&nbsp;&nbsp;{{$retrieveSingleLecturesAudios->title}}
                                                            </div>
                                                            <div class="col-sm-2">
                                                                {{--<span><i class="fa fa-edit" style="color: blue;font-size: 10px" data-toggle="modal" data-target="#modalEditLectureDoc"
                                                                         onclick="retrieveLecturePresentationDetails('{{$retrieveSingleLecturesAudios->id}}')"></i></span>&nbsp;&nbsp;--}}
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><i class="fa fa-trash" style="color: red;font-size: 10px"
                                                                                                                         onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i></span>
                                                            </div>
                                                        </div>

                                                    @endif
                                                @endforeach

                                                @foreach($retrieveLecturesVideos as $retrieveSingleLecturesVideos)
                                                    @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                        <div class="row" style="padding-left: 5%" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                            <div class="col-sm-10">
                                                                <span class="fa fa-play"></span>&nbsp;&nbsp;&nbsp;{{$retrieveSingleLecturesVideos->title}}
                                                            </div>
                                                            <div class="col-sm-2">
                                                                {{--<span><i class="fa fa-edit" style="color: blue;font-size: 10px" data-toggle="modal" data-target="#modalEditLectureDoc"
                                                                         onclick="retrieveLecturePresentationDetails('{{$retrieveSingleLecturesVideos->id}}')"></i></span>&nbsp;&nbsp;--}}
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><i class="fa fa-trash" style="color: red;font-size: 10px"
                                                                                                                         onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i></span>
                                                            </div>
                                                        </div>

                                                    @endif
                                                @endforeach

                                                <br><br>

                                                <div style="padding-left: 5%">
                                                    <div class="row">

                                                        <div class="col">
                                                            <div class="row">
                                                        <span class="fa fa-play fa-3x text-center" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                              data-toggle="modal" data-target="#modalNewLectureVideo"> </span>
                                                            </div>
                                                            <div class="row">
                                                                <span class="text-center">Video</span>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row text-center">
                                                        <span class="fa fa-headphones fa-3x text-center" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                              data-toggle="modal" data-target="#modalNewLectureAudio"> </span>
                                                            </div>
                                                            <div class="row text-center">
                                                                <span class="text-center">Audio</span>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row text-center">
                                                        <span class="fa fa-book fa-3x text-center" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                              data-toggle="modal" data-target="#modalNewLectureDocument"> </span>
                                                            </div>
                                                            <div class="row text-center">
                                                                <span class="text-center">Document</span>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row text-center">
                                                        <span class="fa fa-desktop fa-3x text-center" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                              data-toggle="modal" data-target="#modalNewLecturePresentation"> </span>
                                                            </div>
                                                            <div class="row text-center">
                                                                <span class="text-center">Presentation</span>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="row text-center">
                                                        <span class="far fa-file-alt fa-3x text-center" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                              data-toggle="modal" data-target="#modalNewLectureText"> </span>
                                                            </div>
                                                            <div class="row text-center">
                                                                <span class="text-center">Text</span>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <br>

                                            </div>
                                        </div>

                                    @endif
                                @endforeach


                                <hr>
                                <i class="fa fa-plus pointer" style="font-size: 14px;padding-left:2%;padding-bottom: 2%" data-toggle="modal" data-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')">   Add New Lecture </i>
                            </div>
                        @endforeach


                        <div class="panel panel-default">
                            <br>
                            <i class="fa fa-plus pointer" style="font-size: 14px;padding-left: 2%" data-toggle="modal" data-target="#modalNewSection">   Add New Section </i>
                            <br><br>
                        </div>



                    </div>
                </div>



            </div>


            <div class="col-sm-7">
                <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <span class="nav-link pointer fontColor check dis" data-content="discussion" style="font-size: 15px;color: white">Discussions</span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link pointer fontColor check ass" data-content="assignment" style="font-size: 15px;color: white">Assignment</span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link pointer fontColor check quiz" data-content="quiz" style="font-size: 15px;color: white">Quiz</span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link pointer fontColor check work" data-content="workshop" style="font-size: 15px;color: white">Workshop</span>
                        </li>
                        <li class="nav-item">
                            <span ><a class="nav-link pointer" style="font-size: 15px;color: white" href="{{route('question-bank',$subjectDetails->subId)}}">Question Bank</a></span>
                        </li>
                    </ul>
                </nav>

                <div id="discussionDiv" >
                    <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                        <div class="col-md-6">
                            <span style="font-weight: bold;font-size: 15px">Recent Activities</span>
                        </div>
                        <div class="col-md-6">
                            <div align="right">
                                <span class="btn btn-primary" data-toggle="modal" data-target="#newPostModal">New Post</span>
                            </div>
                        </div>
                    </div>

                    @foreach($retrieveLMSPost as $retrieveSingleLMSPost)
                        <div class="card-deck" id="singlePost{{$retrieveSingleLMSPost->id}}">
                            <div class="card border border-secondary">
                                {{--<div class="card-header" style="background-color:#1f6fb2"></div>--}}

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-10">
                                            <span style="font-weight: bold;padding-left: 2%">
                                            @if($retrieveSingleLMSPost->posted_by=='admin')
                                                    Admin
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-sm-2">
                                            <i class="fa fa-edit" style="color: blue;" data-post="{{$retrieveSingleLMSPost->id}}"></i>&nbsp;&nbsp;
                                            <i class="fa fa-trash deletePost" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                        </div>
                                    </div>
                                    @php
                                        $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPost->created_at);
                                        $past = $carbondate->diffForHumans();
                                    @endphp
                                    {{$past}}
                                    <p class="card-text">
                                        {{$retrieveSingleLMSPost->post_message}}
                                    </p>
                                    @if($retrieveSingleLMSPost->file_title<>null)
                                        <a target="_blank" href="{{ URL::asset("/storage/LMS/Posts/$retrieveSingleLMSPost->file_title")}}">{{$retrieveSingleLMSPost->file_title}}</a>
                                    @endif
                                    <hr>
                                    <span class="btn btn-primary">Like (0)</span>
                                    <span class="btn btn-primary">Comment (
                                        <span id="comment{{$retrieveSingleLMSPost->id}}">
                                            {{App\Services\MyHelper::getCountPostComment($retrieveSingleLMSPost->id)}}
                                        </span>
                                        )</span><br>
                                    <hr>
                                    <div style="margin-left: 5%;margin-right: 2%" id="post{{$retrieveSingleLMSPost->id}}">

                                        @foreach($retrieveLMSPostComments as $retrieveSingleLMSPostComments)
                                            @if($retrieveSingleLMSPostComments->post_id==$retrieveSingleLMSPost->id)
                                                <div id="singleComment{{$retrieveSingleLMSPostComments->id}}">
                                                    <div class="row">
                                                        <div class="col-sm-10">
                                                            <span style="font-weight: bold;padding-left: 2%">
                                                                @if($retrieveSingleLMSPostComments->commented_by=="admin")
                                                                    Admin
                                                                @endif
                                                            </span> <span>
                                                        @php
                                                            $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPostComments->created_at);
                                                            $past = $carbondate->diffForHumans();
                                                        @endphp
                                                                {{$past}}
                                                    </span>
                                                        </div>
                                                        <div class="col-sm-2">
                                                            <i class="fa fa-edit" style="color: blue;"></i>&nbsp;&nbsp;
                                                            <i class="fa fa-trash deleteComment" style="color: red;" data-comment="{{$retrieveSingleLMSPostComments->id}}" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                        </div>

                                                    </div>
                                                    <span>{{$retrieveSingleLMSPostComments->comment}}</span>
                                                    <hr>
                                                </div>
                                            @endif
                                        @endforeach



                                    </div>
                                    <div class="row" style="margin-left: 5%;margin-right: 2%">
                                        <input type="text" class="form-control comment" placeholder="comment.." data-post="{{$retrieveSingleLMSPost->id}}">
                                    </div>
                                </div>
                                {{--<div class="card-footer" style="background-color:#1f6fb2">
                                </div>--}}
                            </div>
                        </div>
                        <br>
                    @endforeach

                </div>
                <div id="quizDiv" hidden>
                    <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                        <div class="col-md-6">
                            <span style="font-weight: bold;font-size: 15px">All Quizzes</span>
                        </div>
                        <div class="col-md-6">
                            <div align="right">
                                <span class="btn btn-primary" data-toggle="modal" data-target="#newQuizModal">New Quiz</span>
                            </div>
                        </div>
                    </div>

                    @foreach($allQuiz as $singleQuiz)
                        <div id="singleQuiz{{$singleQuiz->id}}" class="col-sm-12">
                            <div class="row" style="background: #80bdff;">
                                <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse"
                                     data-target="#quiz{{$singleQuiz->id}}"
                                     aria-expanded="true" aria-controls="studentDetails">
                                    <b>{!!$singleQuiz->quizTitle!!}</b>
                                </div>
                                <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                    <button style="padding:0px" class="btn btn-link"
                                            data-toggle="collapse"
                                            data-target="#quiz{{$singleQuiz->id}}"
                                            aria-expanded="true" aria-controls="studentDetails">
                                        <i class="fas fa-cog" style="font-size: 15px"></i>
                                    </button>&nbsp;&nbsp;
                                    <i class="fa fa-trash" style="color: red;font-size: 13px" onclick="deleteQuiz('{{$singleQuiz->id}}')"></i>
                                </div>
                            </div>

                            <div class="collapse" id="quiz{{$singleQuiz->id}}">

                                <div align="right" style="padding-right: 5%;size: 20px">

                                    @php $editEnable=1; @endphp
                                    @if (App\Services\MyHelper::checkQuizQnGenerated($singleQuiz->id)==1)
                                        @php $editEnable=0; @endphp
                                    @endif
                                    @if($editEnable==1)
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#quizGrading{{$singleQuiz->id}}">
                                            Link Assessment
                                        </button>
                                        <!-- The Modal -->
                                        <div class="modal" id="quizGrading{{$singleQuiz->id}}" style="margin-top: 5%">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{route('link-quiz-assessment')}}" method="post">
                                                    @csrf
                                                    <!-- Modal Header -->
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Link Assessment</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <!-- Modal body -->
                                                        <div class="modal-body" align="left" style="margin-left: 5%">
                                                            <div class="row">
                                                                <div class="rol-sm-6">
                                                                    <span>Assessment : </span>
                                                                </div>
                                                                <div class="rol-sm-6">
                                                                    <select name="assessment" id="" class="form-control" style="margin-left: 2%">
                                                                        <option value="" selected hidden>--select--</option>

                                                                        @foreach($assessmentSectionSubject as $singleAssess)
                                                                            @php $check =   0; @endphp
                                                                            @foreach($checkLinkAssessment as $singleLink)
                                                                                @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleQuiz->id)&&($singleLink->type=="quiz"))
                                                                                    @php $check=1; @endphp
                                                                                    @break
                                                                                @elseif($singleAssess->assId==$singleLink->assessment_id)
                                                                                    @php $check=2; @endphp
                                                                                    @break
                                                                                @else

                                                                                @endif
                                                                            @endforeach
                                                                            @if($check==1)
                                                                                <option selected value="{{$singleAssess->assId}}">{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                            @elseif($check==2)
                                                                                <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                            @else
                                                                                @if($singleAssess->max_point==$singleQuiz->total_score)
                                                                                    <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                @else
                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Quiz Score are not same. ]</option>
                                                                                @endif
                                                                            @endif
                                                                        @endforeach

                                                                        @foreach($assessmentAll as $singleAssess)
                                                                            @php $check =   0; @endphp
                                                                            @foreach($checkLinkAssessment as $singleLink)
                                                                                @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleQuiz->id)&&($singleLink->type=="quiz"))
                                                                                    @php $check=1; @endphp
                                                                                    @break
                                                                                @elseif($singleAssess->assId==$singleLink->assessment_id)
                                                                                    @php $check=2; @endphp
                                                                                    @break
                                                                                @else

                                                                                @endif
                                                                            @endforeach
                                                                            @if($check==1)
                                                                                <option value="{{$singleAssess->assId}}" selected>{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                            @elseif($check==2)
                                                                                <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                            @else
                                                                                @if($singleAssess->max_point==$singleQuiz->total_score)
                                                                                    <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                @else
                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Quiz Score are not same. ]</option>
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Modal footer -->
                                                        <div class="modal-footer">
                                                            <input type="hidden" name="quiz" value="{{$singleQuiz->id}}">
                                                            <button type="submit" class="btn btn-primary">Save/Update</button>
                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <button type="button" disabled class="btn btn-primary" data-toggle="modal" data-target="#quizGrading{{$singleQuiz->id}}">
                                            Link Assessment
                                        </button>
                                    @endif



                                    @php $editEnable=1; @endphp
                                    @if (App\Services\MyHelper::checkQuizQnGenerated($singleQuiz->id)==1)
                                        @php $editEnable=0; @endphp
                                    @endif

                                    @if (App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                        <a href="{{route('quiz-result',$singleQuiz->id)}}">
                                             <span class="btn btn-primary">
                                                  Results
                                             </span>
                                        </a>
                                    @endif

                                    @if($singleQuiz->status=="live")
                                        @if( \App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                            <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                                   value="{{$singleQuiz->id}}" disabled data-status="{{$singleQuiz->status}}" checked data-toggle="toggle"
                                                   data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                        @else
                                            <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                                   value="{{$singleQuiz->id}}" data-status="{{$singleQuiz->status}}" checked data-toggle="toggle"
                                                   data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                        @endif
                                    @else
                                        <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                               value="{{$singleQuiz->id}}" data-status="{{$singleQuiz->status}}" data-toggle="toggle"
                                               data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                    @endif

                                    <a href="{{route('generate-random-question',$singleQuiz->id)}}"><span class="btn btn-primary" style="margin-top: 1%">Generate Random Question</span></a>
                                </div>
                                <form action="{{route('update-quiz')}}" method="post">
                                    @csrf
                                    @if($editEnable==1)
                                        <label for="quizTitle">Title</label>
                                        <input type="text" name="quizTitle" id="quizTitle" class="form-control" value="{{$singleQuiz->quizTitle}}" required placeholder="Title">
                                        <label for="quizDescription">Description</label>
                                        <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="5" required placeholder="Description">{{$singleQuiz->quizDescription}}</textarea>

                                        <label for="">Available From</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{$singleQuiz->available_date}}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{$singleQuiz->available_time}}" />

                                            </div>
                                        </div>
                                        <label for="">Available Till</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{$singleQuiz->till_date}}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{$singleQuiz->till_time}}" />
                                            </div>
                                        </div>


                                        <label for="editScoreBased">Score Based</label>&nbsp;&nbsp;
                                        <select name="editScoreBased" id="editScoreBased" class="classScoreBased" data-quiz="{{$singleQuiz->id}}">
                                            @if($singleQuiz->score_based==1)
                                                <option value="1" selected>Yes</option>
                                                <option value="0">No</option>
                                            @elseif($singleQuiz->score_based==0)
                                                <option value="1">Yes</option>
                                                <option value="0" selected>No</option>
                                            @endif

                                        </select>
                                        <br>
                                        @if($singleQuiz->score_based==1)
                                            <div id="scoreBasedTrue{{$singleQuiz->id}}">
                                                @if($singleQuiz->assessment_id<>null)
                                                    <div> <span style="font-size: 12px;font-weight: bold">Assessment : {{\App\Services\MyHelper::findAssessment($singleQuiz->assessment_id)}}</span></div>                                @endif
                                                <div class="row" style="margin-left: 1%">
                                                    <div class="col-sm-3">
                                                        <span style="font-size: 12px;font-weight: bold">Grade Type : {{$singleQuiz->grade_scale_type}}</span>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        @if($singleQuiz->grade_scale_type=="grades")
                                                            <span style="font-size: 12px;font-weight: bold">{{\App\Services\MyHelper::gradeName($singleQuiz->grade_scale_id)}}</span>
                                                        @endif
                                                    </div>

                                                </div>


                                                <label for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" value="{{$singleQuiz->total_score}}" required="required">
                                                <br>
                                                <label for="editPartialMarking{{$singleQuiz->id}}">Partial Score</label>&nbsp;&nbsp;
                                                <select name="editPartialMarking" id="editPartialMarking{{$singleQuiz->id}}" class="" data-quiz="{{$singleQuiz->id}}">
                                                    @if($singleQuiz->partial_score==1)
                                                        <option value="1" selected>Yes</option>
                                                        <option value="0">No</option>
                                                    @elseif($singleQuiz->partial_score==0)
                                                        <option value="1">Yes</option>
                                                        <option value="0" selected>No</option>
                                                    @endif
                                                </select>
                                                <br>
                                                <label for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}">
                                                    @if($singleQuiz->negative_score==1)
                                                        <option value="1" selected>Yes</option>
                                                        <option value="0">No</option>
                                                    @elseif($singleQuiz->negative_score==0)
                                                        <option value="1">Yes</option>
                                                        <option value="0" selected>No</option>
                                                    @endif
                                                </select>
                                                <br>

                                                @if($singleQuiz->negative_score==1)
                                                    <div class="negate{{$singleQuiz->id}}">
                                                        <label for="" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                        <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required>/
                                                        <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required>
                                                    </div>
                                                @elseif($singleQuiz->negative_score==0)
                                                    <div class="negate{{$singleQuiz->id}}" hidden>
                                                        <label for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                        <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required>/
                                                        <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required>
                                                    </div>
                                                @endif

                                            </div>
                                        @elseif($singleQuiz->score_based==0)
                                            <div id="scoreBasedTrue{{$singleQuiz->id}}" hidden>
                                                <label for="totalScore">Total Score</label>
                                                <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" required="required">
                                                <br>
                                                <label for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}">>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                                <br>
                                                <div class="negate{{$singleQuiz->id}}">
                                                    <label for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                    <input type="text" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required>/
                                                    <input type="text" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required>
                                                </div>
                                            </div>
                                        @endif
                                        <br>
                                        <label for="questionCategory">Question Category</label><br>
                                        <select name="questionCategory[]" class="form-control classQuestionCat" multiple="multiple" id="questionCategory{{$singleQuiz->id}}" required style="width: 100%">
                                            @foreach($allCategories as $singleCategory)
                                                @php $check =   0; @endphp
                                                @foreach($quizSelectedCategory as $singleQuizSelectedCategory)
                                                    @if(($singleQuizSelectedCategory->quiz_category_id==$singleCategory->id)&&($singleQuiz->id==$singleQuizSelectedCategory->quiz_id))
                                                        @php $check =  1; @endphp
                                                    @endif
                                                @endforeach
                                                @if($check==1)
                                                    <option value="{{$singleCategory->id}}" selected>{{$singleCategory->title}}</option>
                                                @elseif($check==0)
                                                    <option value="{{$singleCategory->id}}">{{$singleCategory->title}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <br><label for="">Question Types</label>&nbsp;&nbsp;

                                        <i class="fa fa-info-circle tooltip2" style="color: blue">
                                                    <span class="tooltiptext2">
                                                        @foreach($allCategories as $singleCategory)
                                                            <span style="font-weight: bold;font-size: 15px">{{$singleCategory->title}}</span>
                                                            <table class="table table-bordered table-striped table-condensed">
                                                            <th>Mark</th>
                                                            <th>No of Question</th>
                                                                @foreach($categoryMarkCount as $singleCategoryMarkCount)
                                                                    @if($singleCategoryMarkCount->catId==$singleCategory->id)
                                                                        <tr>
                                                                        <td>{{$singleCategoryMarkCount->mark}}</td>
                                                                        <td>{{$singleCategoryMarkCount->totMark}}</td>
                                                                    </tr>
                                                                    @endif
                                                                @endforeach
                                                        </table>
                                                        @endforeach
                                                    </span>
                                        </i>

                                        <table width="100%" class="table table-bordered" id="tableQuestionType{{$singleQuiz->id}}">
                                            <th>Mark</th>
                                            <th>No of Question</th>
                                            <th>Select No of Question</th>
                                            <th>Actions</th>

                                            @foreach($quizQuestionDistribution as $singleQuestionDistribution)
                                                @if($singleQuestionDistribution->quiz_id==$singleQuiz->id)
                                                    <tr id="qnDis{{$singleQuestionDistribution->id}}">
                                                        <td><input type="text" name="mark[]" class="numericData" value="{{$singleQuestionDistribution->mark}}" required></td>
                                                        <td><input type="text" name="noOfQuestion[]" class="numericData" value="{{$singleQuestionDistribution->required_question}}" required></td>
                                                        <td><input type="text" name="selectQuestion[]" class="numericData" value="{{$singleQuestionDistribution->total_question}}" required></td>
                                                        <td><i class="fa fa-trash" style="color: red" onclick="deleteQnDisPermanent('{{$singleQuestionDistribution->id}}','{{$singleQuiz->id}}')"></i></td>
                                                    </tr>
                                                @endif
                                            @endforeach

                                        </table>
                                        <div align="right">
                                            <span class="btn btn-primary editAddNewQuestionType" data-quiz="{{$singleQuiz->id}}">New Question Type</span>
                                        </div>
                                        <input type="hidden" name="quizId" value="{{$singleQuiz->id}}">
                                        <br><div align="right"><button type="submit" class="btn btn-success">Update</button></div>
                                    @else

                                        <label for="quizTitle">Title</label>
                                        <input type="text" name="quizTitle" id="quizTitle" class="form-control" value="{{$singleQuiz->quizTitle}}" required placeholder="Title" disabled>
                                        <label for="quizDescription">Description</label>
                                        <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="5" required placeholder="Description" disabled>{{$singleQuiz->quizDescription}}</textarea>

                                        <label for="">Available From</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{$singleQuiz->available_date}}" disabled/>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{$singleQuiz->available_time}}" disabled/>

                                            </div>
                                        </div>
                                        <label for="">Available Till</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{$singleQuiz->till_date}}" disabled/>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{$singleQuiz->till_time}}" disabled/>
                                            </div>
                                        </div>

                                        <label for="editScoreBased">Score Based</label>&nbsp;&nbsp;
                                        <select name="editScoreBased" id="editScoreBased" class="classScoreBased" data-quiz="{{$singleQuiz->id}}" disabled>
                                            @if($singleQuiz->score_based==1)
                                                <option value="1" selected>Yes</option>
                                                <option value="0">No</option>
                                            @elseif($singleQuiz->score_based==0)
                                                <option value="1">Yes</option>
                                                <option value="0" selected>No</option>
                                            @endif

                                        </select>
                                        <br>
                                        @if($singleQuiz->score_based==1)
                                            <div id="scoreBasedTrue{{$singleQuiz->id}}">
                                                @if($singleQuiz->assessment_id<>null)
                                                    <div> <span style="font-size: 12px;font-weight: bold">Assessment : {{\App\Services\MyHelper::findAssessment($singleQuiz->assessment_id)}}</span></div>                                @endif
                                                <div class="row" style="margin-left: 1%">
                                                    <div class="col-sm-3">
                                                        <span style="font-size: 12px;font-weight: bold">Grade Type : {{$singleQuiz->grade_scale_type}}</span>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        @if($singleQuiz->grade_scale_type=="grades")
                                                            <span style="font-size: 12px;font-weight: bold">{{\App\Services\MyHelper::gradeName($singleQuiz->grade_scale_id)}}</span>
                                                        @endif
                                                    </div>

                                                </div>
                                                <label for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" value="{{$singleQuiz->total_score}}" required="required" disabled>
                                                <br>
                                                <label for="editPartialMarking{{$singleQuiz->id}}">Partial Score</label>&nbsp;&nbsp;
                                                <select name="editPartialMarking" id="editPartialMarking{{$singleQuiz->id}}" class="" data-quiz="{{$singleQuiz->id}}" disabled>
                                                    @if($singleQuiz->partial_score==1)
                                                        <option value="1" selected>Yes</option>
                                                        <option value="0">No</option>
                                                    @elseif($singleQuiz->partial_score==0)
                                                        <option value="1">Yes</option>
                                                        <option value="0" selected>No</option>
                                                    @endif
                                                </select>
                                                <br>
                                                <label for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}" disabled>
                                                    @if($singleQuiz->negative_score==1)
                                                        <option value="1" selected>Yes</option>
                                                        <option value="0">No</option>
                                                    @elseif($singleQuiz->negative_score==0)
                                                        <option value="1">Yes</option>
                                                        <option value="0" selected>No</option>
                                                    @endif
                                                </select>
                                                <br>

                                                @if($singleQuiz->negative_score==1)
                                                    <div class="negate{{$singleQuiz->id}}">
                                                        <label for="" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                        <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>/
                                                        <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>
                                                    </div>
                                                @elseif($singleQuiz->negative_score==0)
                                                    <div class="negate{{$singleQuiz->id}}" hidden>
                                                        <label for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                        <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>/
                                                        <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>
                                                    </div>
                                                @endif

                                            </div>
                                        @elseif($singleQuiz->score_based==0)
                                            <div id="scoreBasedTrue{{$singleQuiz->id}}" hidden>
                                                <label for="totalScore">Total Score</label>
                                                <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" required="required" disabled>
                                                <br>
                                                <label for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}" disabled>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                                <br>
                                                <div class="negate{{$singleQuiz->id}}">
                                                    <label for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                    <input type="text" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>/
                                                    <input type="text" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>
                                                </div>
                                            </div>
                                        @endif
                                        <br>
                                        <label for="questionCategory">Question Category</label><br>
                                        <select name="questionCategory[]" class="form-control classQuestionCat" multiple="multiple" id="questionCategory{{$singleQuiz->id}}" required style="width: 100%" disabled>
                                            @foreach($allCategories as $singleCategory)
                                                @php $check =   0; @endphp
                                                @foreach($quizSelectedCategory as $singleQuizSelectedCategory)
                                                    @if(($singleQuizSelectedCategory->quiz_category_id==$singleCategory->id)&&($singleQuiz->id==$singleQuizSelectedCategory->quiz_id))
                                                        @php $check =  1; @endphp
                                                    @endif
                                                @endforeach
                                                @if($check==1)
                                                    <option value="{{$singleCategory->id}}" selected>{{$singleCategory->title}}</option>
                                                @elseif($check==0)
                                                    <option value="{{$singleCategory->id}}">{{$singleCategory->title}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <br><label for="">Question Types</label>&nbsp;&nbsp;

                                        <i class="fa fa-info-circle tooltip2" style="color: blue">
                                                    <span class="tooltiptext2">
                                                        @foreach($allCategories as $singleCategory)
                                                            <span style="font-weight: bold;font-size: 15px">{{$singleCategory->title}}</span>
                                                            <table class="table table-bordered table-striped table-condensed">
                                                            <th>Mark</th>
                                                            <th>No of Question</th>
                                                                @foreach($categoryMarkCount as $singleCategoryMarkCount)
                                                                    @if($singleCategoryMarkCount->catId==$singleCategory->id)
                                                                        <tr>
                                                                        <td>{{$singleCategoryMarkCount->mark}}</td>
                                                                        <td>{{$singleCategoryMarkCount->totMark}}</td>
                                                                    </tr>
                                                                    @endif
                                                                @endforeach
                                                        </table>
                                                        @endforeach
                                                    </span>
                                        </i>

                                        <table width="100%" class="table table-bordered" id="tableQuestionType{{$singleQuiz->id}}">
                                            <th>Mark</th>
                                            <th>No of Question</th>
                                            <th>Select No of Question</th>
                                            <th>Actions</th>

                                            @foreach($quizQuestionDistribution as $singleQuestionDistribution)
                                                @if($singleQuestionDistribution->quiz_id==$singleQuiz->id)
                                                    <tr id="qnDis{{$singleQuestionDistribution->id}}">
                                                        <td><input type="text" name="mark[]" class="numericData" value="{{$singleQuestionDistribution->mark}}" required disabled></td>
                                                        <td><input type="text" name="noOfQuestion[]" class="numericData" value="{{$singleQuestionDistribution->required_question}}" required disabled></td>
                                                        <td><input type="text" name="selectQuestion[]" class="numericData" value="{{$singleQuestionDistribution->total_question}}" required disabled></td>
                                                        <td>
                                                            <i class="fa fa-trash" style="color: red" onclick="deleteQnDisPermanent('{{$singleQuestionDistribution->id}}','{{$singleQuiz->id}}')"></i>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach

                                        </table>
                                        <div align="right">
                                            <span class="btn btn-primary editAddNewQuestionType" data-quiz="{{$singleQuiz->id}}">New Question Type</span>
                                        </div>
                                        <input type="hidden" name="quizId" value="{{$singleQuiz->id}}">
                                        <br><div align="right"><button type="submit" class="btn btn-success">Update</button></div>

                                    @endif

                                </form>

                            </div>
                            <br>

                        </div>

                @endforeach



                <!-- New Quiz Modal -->
                    <div class="modal fade" id="newQuizModal" role="dialog">
                        <div class="modal-dialog"><br><br><br><br>
                            <!-- Modal content-->
                            <div class="modal-content">
                                <form action="{{route('save-new-quiz')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">New Quiz</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <label for="quizTitle">Title</label>
                                        <input type="text" name="quizTitle" id="quizTitle" class="form-control" required placeholder="Title">
                                        <label for="quizDescription">Description</label>
                                        <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="5" required placeholder="Description"></textarea>

                                        <label for="">Available From</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{old('availableFromDate')}}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{old('availableFromTime')}}" />

                                            </div>
                                        </div>
                                        <label for="">Available Till</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{old('availableTillDate')}}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{old('availableTillTime')}}" />
                                            </div>
                                        </div>

                                        <label for="scoreBased">Score Based</label>&nbsp;&nbsp;
                                        <select name="scoreBased" id="scoreBased">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                        <br>
                                        <div id="scoreBasedTrue">
                                            <div class="row" style="margin-left: 1%">
                                                <div class="col-sm-2"><span style="font-size: 12px;font-weight: bold">Grading</span></div>
                                                <div class="col-sm-4">
                                                    <select name="gradings" id="gradings" class="form-control gradings">
                                                        <option value="" selected hidden>--select--</option>
                                                        <option value="grades">Grades</option>
                                                        <option value="rubric">Rubric</option>
                                                        <option value="percentage">Percentage</option>
                                                        <option value="actual_point">Actual Point</option>
                                                        <option value="manual_entry">Manual Entry</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-4">
                                                    <select name="grades" id="grades" class="form-control grades allGrades" hidden>
                                                        @foreach($allGrades as $singleGrade)
                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row" style="margin-left: 1%">
                                                <div class="col-sm-2">
                                                    <label for="totalScore">Total Score</label>
                                                </div>
                                                <div class="col-sm-4">
                                                    <input type="text" name="totalScore" id="totalScore" class="form-control numericData" required="required" value="1">
                                                </div>
                                            </div>
                                            <br>
                                            <label for="partialScore">Partial Score</label>&nbsp;&nbsp;
                                            <select name="partialScore" id="partialScore">
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                            <br>
                                            <label for="negativeMarking">Negative Based</label>&nbsp;&nbsp;
                                            <select name="negativeMarking" id="negativeMarking">
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                            <br>
                                            <div class="negate">
                                                <label for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                <input type="text" name="negativeScoreNumerator" value="1" id="negativeScoreNumerator" size="4" class="numericData" required>/
                                                <input type="text" name="negativeScoreDenominator" value="4" id="negativeScoreDenominator" size="4" class="numericData" required>
                                            </div>
                                        </div>
                                        <br>
                                        <label for="questionCategory">Question Category</label><br>
                                        <select name="questionCategory[]" class="form-control classQuestionCat" multiple="multiple" id="questionCategory" required style="width: 100%">
                                            @foreach($allCategories as $singleCategory)
                                                <option value="{{$singleCategory->id}}">{{$singleCategory->title}}</option>
                                            @endforeach
                                        </select>

                                        <br><label for="">Question Types</label>&nbsp;&nbsp;&nbsp;

                                        <i class="fa fa-info-circle tooltip2" style="color: blue">
                                            <span class="tooltiptext2">
                                                @foreach($allCategories as $singleCategory)
                                                    <span style="font-weight: bold;font-size: 15px">{{$singleCategory->title}}</span>
                                                    <table class="table table-bordered table-striped table-condensed">
                                                    <th>Mark</th>
                                                    <th>No of Question</th>
                                                        @foreach($categoryMarkCount as $singleCategoryMarkCount)
                                                            @if($singleCategoryMarkCount->catId==$singleCategory->id)
                                                                <tr>
                                                                    <td>{{$singleCategoryMarkCount->mark}}</td>
                                                                    <td>{{$singleCategoryMarkCount->totMark}}</td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                </table>
                                                @endforeach
                                            </span>
                                        </i>

                                        <div class="table-responsive">
                                            <table width="50%" class="table table-bordered" id="tableQuestionType">
                                                <th>Mark</th>
                                                <th>No of Question</th>
                                                <th>Select No of Question</th>
                                                <th>Actions</th>
                                                <tr>
                                                    <td>
                                                            <input type="text" name="mark[]" class="numericData" required>

                                                    </td>
                                                    <td><input type="text" name="noOfQuestion[]" class="numericData" required></td>
                                                    <td><input type="text" name="selectQuestion[]" class="numericData" required></td>
                                                    <td></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div align="right">
                                            <span class="btn btn-primary addNewQuestionType">New Question Type</span>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="assignmentDiv" hidden >
                    <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                        <div class="col-md-6">
                            <span style="font-weight: bold;font-size: 15px">All Assignment(s)</span>
                        </div>
                        <div class="col-md-6">
                            <div align="right">
                                <span class="btn btn-primary" style="font-weight: bold" data-toggle="modal" data-target="#newAssignmentModal">New Assignment</span>
                            </div>
                        </div>
                    </div>

                    @foreach($allLMSAssignment as $singleAssignment)
                        <div id="singleAssignment{{$singleAssignment->id}}" class="col-sm-12">
                            <div class="row" style="background: #80bdff;">
                                <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse"
                                     data-target="#assignment{{$singleAssignment->id}}"
                                     aria-expanded="true" aria-controls="studentDetails">
                                    <b>{!! $singleAssignment->title !!}</b>
                                </div>
                                <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                    <button style="padding:0px" class="btn btn-link"
                                            data-toggle="collapse"
                                            data-target="#assignment{{$singleAssignment->id}}"
                                            aria-expanded="true" aria-controls="studentDetails">
                                        <i class="fas fa-cog" style="font-size: 15px"></i>
                                    </button>&nbsp;&nbsp;
                                    <i class="fa fa-trash" style="color: red;font-size: 13px" onclick="deleteAssignment({{$singleAssignment->id}})"></i>
                                </div>
                            </div>

                            <div class="collapse card height-auto" id="assignment{{$singleAssignment->id}}">
                                <div class="card height-auto">
                                    <div class="card-body">
                                        <div align="right" style="margin-top: 1%">

                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#assignmentGrading{{$singleAssignment->id}}">
                                                Link Assessment
                                            </button>
                                            <!-- The Modal -->
                                            <div class="modal" id="assignmentGrading{{$singleAssignment->id}}" style="margin-top: 5%">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{route('link-assignment-assessment')}}" method="post">
                                                        @csrf
                                                        <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Link Assessment</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <!-- Modal body -->
                                                            <div class="modal-body" align="left" style="margin-left: 5%">
                                                                <div class="row">
                                                                    <div class="rol-sm-6">
                                                                        <span>Assessment : </span>
                                                                    </div>
                                                                    <div class="rol-sm-6">
                                                                        <select name="assessment" id="" class="form-control" style="margin-left: 2%">
                                                                            <option value="" selected hidden>--select--</option>

                                                                            @foreach($assessmentSectionSubject as $singleAssess)
                                                                                @php $check=0; @endphp
                                                                                @foreach($checkLinkAssessment as $singleLink)
                                                                                    @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleAssignment->id)&&($singleLink->type=='assignment'))
                                                                                        @php $check=1; @endphp
                                                                                        @break
                                                                                    @elseif($singleAssess->assId==$singleLink->assessment_id)
                                                                                        @php $check=2; @endphp
                                                                                        @break
                                                                                    @else

                                                                                    @endif
                                                                                @endforeach
                                                                                @if($check==1)
                                                                                    <option selected value="{{$singleAssess->assId}}">{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                                @elseif($check==2)
                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                                @else
                                                                                    @if($singleAssess->max_point==$singleAssignment->score)
                                                                                        <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                    @else
                                                                                        <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Assignment Score are not same. ]</option>
                                                                                    @endif
                                                                                @endif
                                                                            @endforeach

                                                                            @foreach($assessmentAll as $singleAssess)
                                                                                @php $check=0; @endphp
                                                                                @foreach($checkLinkAssessment as $singleLink)
                                                                                    @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleAssignment->id)&&($singleLink->type=='assignment'))
                                                                                        @php $check=1; @endphp
                                                                                        @break
                                                                                    @elseif($singleAssess->assId==$singleLink->assessment_id)
                                                                                        @php $check=2; @endphp
                                                                                        @break
                                                                                    @else

                                                                                    @endif
                                                                                @endforeach
                                                                                @if($check==1)
                                                                                    <option value="{{$singleAssess->assId}}" selected>{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                                @elseif($check==2)
                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                                @else
                                                                                    @if($singleAssess->max_point==$singleAssignment->score)
                                                                                        <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                    @else
                                                                                        <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Assignment Score are not same. ]</option>
                                                                                    @endif
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">
                                                                <input type="hidden" name="assignment" value="{{$singleAssignment->id}}">
                                                                <button type="submit" class="btn btn-primary">Save/Update</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>

                                            <a href="{{route('result-lms-assignment',$singleAssignment->id)}}" class="btn btn-primary">Result</a>
                                            <a href="{{route('attempt-lms-assignment',$singleAssignment->id)}}" class="btn btn-primary">Attempt Assignment</a>
                                            @if($singleAssignment->status=="live")
                                                @if( \App\Services\MyHelper::checkAssignmentAttempt($singleAssignment->id)==1)
                                                    <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                @else
                                                    <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                @endif

                                            @else
                                                <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                            @endif
                                        </div>
                                        <form action="{{route('update-assignment')}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <label for="assTitle">Title</label>
                                            <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleAssignment->title}}">
                                            <label for="assDescription">Description</label>
                                            <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleAssignment->description}}</textarea>
                                            <label for="">Attachment</label>
                                            <br>
                                            @if($singleAssignment->score==0)
                                                <div style="margin-left: 1%">
                                                    <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                </div>
                                            @else
                                                <div class="row" style="margin-left: 1%">
                                                    <div class="col-sm-3">
                                                        <span style="font-weight: bold;font-size: 12px">Max Score</span>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control numeric" name="score" value="{{$singleAssignment->score}}">
                                                    </div>
                                                </div>
                                            @endif
                                            @php $sl=0; @endphp
                                            @foreach($allLMSAssignmentAttachment as $singleAttachment)
                                                @if($singleAttachment->assignment_id==$singleAssignment->id)
                                                    @php $sl++; @endphp
                                                    <a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                @endif
                                            @endforeach
                                            <br>


                                            @if($singleAssignment->online_submit==1)
                                                <span style="font-weight: bold;font-size: 15px">Submit Type : Online</span>
                                                <br><label for="assWordLimit">Word Limit</label>
                                                <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{$singleAssignment->word_limit}}">
                                            @elseif($singleAssignment->file_upload==1)
                                                <span style="font-weight: bold;font-size: 15px">Submit Type : File Upload</span>
                                                <br>
                                                <label for="assFileSize">File Size (MB)</label>
                                                <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{$singleAssignment->file_size}}">
                                                <label for="assMaxAttach">Max Attachment</label>
                                                <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{$singleAssignment->max_attachment}}">
                                                <label for="fileType">Allowed File Type</label><br>
                                                @foreach($allFileType as $singleFileType)
                                                    @php $selected=0; @endphp
                                                    @foreach($allLMSAssignmentFileType as $oneFileType)
                                                        @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->assignment_id==$singleAssignment->id))
                                                            @php $selected=1; @endphp
                                                        @endif
                                                    @endforeach
                                                    @if($selected==1)
                                                        <input type="checkbox" checked name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                    @else
                                                        <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                    @endif
                                                @endforeach
                                            @endif
                                            <br>


                                            <label for="">Available From</label>
                                            <br>
                                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                <div class="col-sm-6">
                                                    <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleAssignment->available_date}}" />
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleAssignment->available_time}}" />

                                                </div>
                                            </div>
                                            <label for="">Due Date</label>
                                            <br>
                                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                <div class="col-sm-6">
                                                    <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleAssignment->due_date}}" />
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleAssignment->due_time}}" />
                                                </div>
                                            </div>
                                            <label for="">Allow Submit After Due Date</label>
                                            @if($singleAssignment->enable_submit_after_due==1)
                                                <input type="checkbox" style="margin-left: 1%" checked name="afterDueDate">
                                            @else
                                                <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                                            @endif

                                            <br>

                                            <div align="right">
                                                <input type="hidden" name="assignmentId" value="{{$singleAssignment->id}}">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                            <br>

                        </div>
                @endforeach



                <!-- Modal -->
                    <div class="modal fade" id="newAssignmentModal" style="margin-top: 3%" role="dialog">
                        <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                                <form action="{{route('save-assignment')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">New Assignment</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <label for="assTitle">Title</label>
                                        <input id="assTitle" type="text" class="form-control" name="title" value="{{old('title')}}">
                                        <label for="assDescription">Description</label>
                                        <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{old('description')}}</textarea>
                                        <label for="">Attachment</label>
                                        <input type="file" name="file_attachment" class="form-control" value="">
                                        <label for="">Score Based</label>
                                        <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="assignment" checked data-title="yes" style="margin-left: 1%" value="yes">Yes
                                        <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="assignment" data-title="no" style="margin-left: 1%" value="no">No
                                        <div id="divScoreEnable">
                                            <input type="text" name="scoretot" class="form-control numericData" placeholder="Max Score" value="{{old('scoretot')}}">

                                            <div class="row" style="margin-left: 1%">
                                                <div class="col-sm-2"><span style="font-size: 12px;font-weight: bold">Grading</span></div>
                                                <div class="col-sm-4">
                                                    <select name="gradings" id="gradings" class="form-control gradingsAss">
                                                        <option value="" selected hidden>--select--</option>
                                                        <option value="grades">Grades</option>
                                                        <option value="rubric">Rubric</option>
                                                        <option value="percentage">Percentage</option>
                                                        <option value="actual_point">Actual Point</option>
                                                        <option value="manual_entry">Manual Entry</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-4">
                                                    <select name="grades" id="grades" class="form-control gradesAss allGradesAss" hidden>
                                                        @foreach($allGrades as $singleGrade)
                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                        </div>
                                        <div>
                                            <label for="">Submit Type</label>
                                            <input type="radio" class="clsSubmitType checkType" data-type="assignment" data-title="online" checked style="margin-left: 1%" name="assSubmitType" value="online">Online
                                            <input type="radio" class="clsSubmitType checkType" data-type="assignment" data-title="file" style="margin-left: 1%" name="assSubmitType" value="file_upload">File Upload
                                        </div>
                                        <div id="assOnline">
                                            <label for="assWordLimit">Word Limit</label>
                                            <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{old('assWordLimit')}}">
                                        </div>
                                        <div id="assFileUpload" hidden>
                                            <label for="assFileSize">File Size (MB)</label>
                                            <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{old('assFileSize')}}">
                                            <label for="assMaxAttach">Max Attachment</label>
                                            <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{old('assMaxAttach')}}">
                                            <label for="fileType">Allowed File Type</label><br>
                                            @foreach($allFileType as $singleFileType)
                                                <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                            @endforeach
                                        </div>
                                        <label for="">Available From</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}" />

                                            </div>
                                        </div>
                                        <label for="">Due Date</label>
                                        <br>
                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                            <div class="col-sm-6">
                                                <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}" />
                                            </div>
                                        </div>
                                        <label for="">Allow Submit After Due Date</label>
                                        <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                                        <br>


                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>

                </div>
                <div id="workshopDiv" hidden  >
                    <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                        <div class="col-md-6">
                            <span style="font-weight: bold;font-size: 15px">All Workshop(s)</span>
                        </div>
                        <div class="col-md-6">
                            <div align="right">
                                <span class="btn btn-primary" style="font-weight: bold" data-toggle="modal" data-target="#newWorkshopModal">New Workshop</span>
                            </div>
                        </div>
                    </div>


                    @foreach($allLMSWorkshop as $singleWork)
                        <div id="singleWork{{$singleWork->id}}" class="col-sm-12">
                            <div class="row" style="background: #80bdff;">
                                <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse"
                                     data-target="#work{{$singleWork->id}}"
                                     aria-expanded="true" aria-controls="studentDetails">
                                    <b>{!! $singleWork->title !!}</b>
                                </div>
                                <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                    <button style="padding:0px" class="btn btn-link"
                                            data-toggle="collapse"
                                            data-target="#work{{$singleWork->id}}"
                                            aria-expanded="true" aria-controls="studentDetails">
                                        <i class="fas fa-cog" style="font-size: 15px"></i>
                                    </button>
                                    <i class="fa fa-trash" style="color: red;font-size: 13px;margin-left: 2%" onclick="deleteWorkshop({{$singleWork->id}})"></i>
                                </div>
                            </div>

                            <div class="collapse" id="work{{$singleWork->id}}">
                                <div align="right" style="margin-top: 1%">

                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#workGrading{{$singleWork->id}}">
                                        Link Assessment
                                    </button>
                                    <!-- The Modal -->
                                    <div class="modal" id="workGrading{{$singleWork->id}}" style="margin-top: 5%">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{route('link-workshop-assessment')}}" method="post">
                                                @csrf
                                                <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Link Assessment</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>

                                                    <!-- Modal body -->
                                                    <div class="modal-body" align="left" style="margin-left: 5%">
                                                        <div class="row">
                                                            <div class="rol-sm-6">
                                                                <span>Assessment : </span>
                                                            </div>
                                                            <div class="rol-sm-6">
                                                                <select name="assessment" id="" class="form-control" style="margin-left: 2%">
                                                                    <option value="" hidden>--select--</option>

                                                                    @foreach($assessmentSectionSubject as $singleAssess)
                                                                        @php $check =   0; @endphp
                                                                        @foreach($checkLinkAssessment as $singleLink)
                                                                            @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleWork->id)&&($singleLink->type=='workshop'))
                                                                                @php $check =   1; @endphp
                                                                                @break
                                                                            @elseif($singleAssess->assId==$singleLink->assessment_id)
                                                                                @php $check =   2; @endphp
                                                                                @break
                                                                            @else

                                                                            @endif
                                                                        @endforeach
                                                                        @if($check==1)
                                                                                <option selected value="{{$singleAssess->assId}}">{{$singleAssess->name}}
                                                                                    [ Assessment Already Linked. ]</option>
                                                                        @elseif($check==2)
                                                                                <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                        @else
                                                                                @if($singleAssess->max_point==$singleWork->score)
                                                                                    <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                @else
                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Workshop Score are not same. ]</option>
                                                                                @endif
                                                                        @endif
                                                                    @endforeach

                                                                    @foreach($assessmentAll as $singleAssess)
                                                                        @php $check =   0; @endphp
                                                                        @foreach($checkLinkAssessment as $singleLink)
                                                                            @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleWork->id)&&($singleLink->type=='workshop'))
                                                                                @php $check =   1; @endphp
                                                                                @break
                                                                            @elseif(($singleAssess->assId==$singleLink->assessment_id)&&($check!=1))
                                                                                @php $check =   2; @endphp
                                                                                @break
                                                                            @else

                                                                            @endif
                                                                        @endforeach
                                                                            @if($check==1)
                                                                                <option value="{{$singleAssess->assId}}" selected>{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                            @elseif($check==2)
                                                                                <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                            @else
                                                                                @if($singleAssess->max_point==$singleWork->score)
                                                                                    <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                @else
                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Workshop Score are not same. ]</option>
                                                                                @endif
                                                                            @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Modal footer -->
                                                    <div class="modal-footer">
                                                        <input type="hidden" name="sid" value="{{$sid}}">
                                                        <input type="hidden" name="workshop" value="{{$singleWork->id}}">
                                                        <button type="submit" class="btn btn-primary">Save/Update</button>
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>

                                    <a href="{{route('result-lms-workshop',$singleWork->id)}}" class="btn btn-primary">Result</a>
                                    <a href="{{route('attempt-lms-workshop',$singleWork->id)}}" class="btn btn-primary">Attempt Workshop</a>
                                    @if($singleWork->status=="live")
                                        @if( \App\Services\MyHelper::checkWorkshopAttempt($singleWork->id)==1)
                                            <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleWork->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                        @else
                                            <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}" value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                        @endif

                                    @else
                                        <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}" value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                    @endif
                                </div>
                                <form action="{{route('update-workshop')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <label for="assTitle">Title</label>
                                    <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleWork->title}}">
                                    <label for="assDescription">Description</label>
                                    <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleWork->description}}</textarea>
                                    @if($singleWork->score==0)
                                        <div style="margin-left: 1%">
                                            <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                        </div>
                                    @else
                                        <div class="row" style="margin-left: 1%">
                                            <div class="col-sm-3">
                                                <span style="font-weight: bold;font-size: 12px">Max Score</span>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control numeric" name="score" value="{{$singleWork->score}}">
                                            </div>
                                        </div>
                                    @endif
                                    <label for="">Attachment</label>
                                    <br>
                                    @php $sl=0; @endphp
                                    @foreach($allLMSWorkshopAttachment as $singleAttachment)
                                        @if($singleAttachment->workshop_id==$singleWork->id)
                                            @php $sl++; @endphp
                                            <a target="_blank" href="{{url('storage/LMS/Workshop/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                        @endif
                                    @endforeach
                                    <br>

                                    @if($singleWork->online_submit==1)
                                        <span style="font-weight: bold;font-size: 15px">Submit Type : Online</span>
                                        <br><label for="wordLimit">Word Limit</label>
                                        <input type="text" id="wordLimit" name="wordLimit" class="form-control numericData" value="{{$singleWork->word_limit}}">
                                    @endif
                                    @if($singleWork->file_upload==1)
                                        <span style="font-weight: bold;font-size: 15px">Submit Type : File Upload</span>
                                        <br>
                                        <label for="fileSize">File Size (MB)</label>
                                        <input type="text" id="fileSize" name="fileSize" class="form-control numericData" value="{{$singleWork->file_size}}">
                                        <label for="maxAttach">Max Attachment</label>
                                        <input type="text" id="maxAttach" name="maxAttach" class="form-control numericData" value="{{$singleWork->max_attachment}}">
                                        <label for="fileType">Allowed File Type</label><br>
                                        @foreach($allFileType as $singleFileType)
                                            @php $selected=0; @endphp
                                            @foreach($allLMSWorkshopFileType as $oneFileType)
                                                @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->workshop_id==$singleWork->id))
                                                    @php $selected=1; @endphp
                                                @endif
                                            @endforeach
                                            @if($selected==1)
                                                <input type="checkbox" checked name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                            @else
                                                <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                            @endif
                                        @endforeach
                                    @endif
                                    <br>


                                    <label for="">Available From</label>
                                    <br>
                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                        <div class="col-sm-6">
                                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleWork->available_date}}" />
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleWork->available_time}}" />

                                        </div>
                                    </div>
                                    <label for="">Due Date</label>
                                    <br>
                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                        <div class="col-sm-6">
                                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleWork->due_date}}" />
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleWork->due_time}}" />
                                        </div>
                                    </div>
                                    <label for="">Allow Submit After Due Date</label>
                                    @if($singleWork->enable_submit_after_due==1)
                                        <input type="checkbox" style="margin-left: 1%" checked name="afterDueDate">
                                    @else
                                        <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                                    @endif

                                    <br>

                                    <div align="right">
                                        <input type="hidden" name="workshopId" value="{{$singleWork->id}}">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                            <br>

                        </div>
                @endforeach


                </div>

            </div>
        </div>

            <!-- New Post Modal -->
            <div class="modal fade" id="newPostModal" role="dialog">
                <div class="modal-dialog"><br><br><br><br>
                    <!-- Modal content-->
                    <div class="modal-content">
                        <form action="{{route('save-new-post')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">New Post</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <textarea class="form-control" name="postMessage" id="" cols="30" rows="5" required placeholder="Share what's in your mind"></textarea>
                                <br><input type="file" class="form-control" name="postFile" value="0">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- new workshop Modal -->
            <div class="modal fade" id="newWorkshopModal" style="margin-top: 3%" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <form action="{{route('save-workshop')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header" style="background-color: dodgerblue;color: white">
                            <h4 class="modal-title">New Workshop</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <label for="workTitle">Title</label>
                            <input id="workTitle" type="text" class="form-control" name="title" value="{{old('title')}}">
                            <label for="workDescription">Description</label>
                            <textarea name="description" id="workDescription" cols="30" rows="3" class="form-control">{{old('description')}}</textarea>
                            <label for="">Attachment</label>
                            <input type="file" name="file_attachment" class="form-control" value="">
                            <label for="">Score Based</label>
                            <input type="radio" name="scoreBased" class="checkScoreEnable" checked data-type="workshop" data-title="yes" style="margin-left: 1%" value="yes">Yes
                            <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="workshop" data-title="no" style="margin-left: 1%" value="no">No
                            <div id="divScoreEnableWorkshop" class="divScoreEnable">
                                <input type="text" name="score" class="form-control numericData" placeholder="Max Score" value="{{old('score')}}">

                                <div class="row" style="margin-left: 1%">
                                    <div class="col-sm-2"><span style="font-size: 12px;font-weight: bold">Grading</span></div>
                                    <div class="col-sm-4">
                                        <select name="gradings" id="gradings" class="form-control gradingsWork">
                                            <option value="" selected hidden>--select--</option>
                                            <option value="grades">Grades</option>
                                            <option value="rubric">Rubric</option>
                                            <option value="percentage">Percentage</option>
                                            <option value="actual_point">Actual Point</option>
                                            <option value="manual_entry">Manual Entry</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <select name="grades" id="grades" class="form-control gradesWork allGradesWork" hidden>
                                            @foreach($allGrades as $singleGrade)
                                                <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                            </div>
                            <div>
                                <label for="">Submit Type</label>
                                <input type="radio" class="clsSubmitType checkType" data-type="work" data-title="online" checked style="margin-left: 1%" name="submitType" value="online">Online
                                <input type="radio" class="clsSubmitType checkType" data-type="work" data-title="file" style="margin-left: 1%" name="submitType" value="file_upload">File Upload
                            </div>
                            <div id="workOnline">
                                <label for="workWordLimit">Word Limit</label>
                                <input type="text" id="workWordLimit" name="wordLimit" class="form-control numericData" value="{{old('wordLimit')}}">
                            </div>
                            <div id="workFileUpload" hidden>
                                <label for="workFileSize">File Size (MB)</label>
                                <input type="text" id="workFileSize" name="fileSize" class="form-control numericData" value="{{old('fileSize')}}">
                                <label for="workMaxAttach">Max Attachment</label>
                                <input type="text" id="workMaxAttach" name="maxAttach" class="form-control numericData" value="{{old('maxAttach')}}">
                                <label for="fileType">Allowed File Type</label><br>
                                @foreach($allFileType as $singleFileType)
                                    <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                @endforeach
                            </div>
                            <label for="">Available From</label>
                            <br>
                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                <div class="col-sm-6">
                                    <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}" />
                                </div>
                                <div class="col-sm-6">
                                    <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}" />

                                </div>
                            </div>
                            <label for="">Due Date</label>
                            <br>
                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                <div class="col-sm-6">
                                    <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}" />
                                </div>
                                <div class="col-sm-6">
                                    <input type="time" class="form-control " id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}" />
                                </div>
                            </div>
                            <label for="">Allow Submit After Due Date</label>
                            <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                            <br>


                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

            <!-- New Lecture Video -->
            <div class="modal fade" id="modalNewLectureVideo" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-lecture-video')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Video</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="videoTitle">Content Title</label>
                                <input type="text" class="form-control" name="videoTitle" value="{{old('videoTitle')}}" id="presentationTitle"
                                       placeholder="Enter a Title" >
                                <label for="videoFile">Content Description</label>
                                <input type="file" class="form-control" name="videoFile" id="videoFile">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsLectureId" id="lmsLectureIdVideo">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Lecture Audio -->
            <div class="modal fade" id="modalNewLectureAudio" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-lecture-audio')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Audio</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="audioTitle">Content Title</label>
                                <input type="text" class="form-control" name="audioTitle" value="{{old('audioTitle')}}" id="presentationTitle"
                                       placeholder="Enter a Title" >
                                <label for="audioFile">Content Description</label>
                                <input type="file" class="form-control" name="audioFile" id="audioFile">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsLectureId" id="lmsLectureIdAudio">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Lecture Presentation -->
            <div class="modal fade" id="modalNewLecturePresentation" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-lecture-presentation')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Presentation</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="presentationTitle">Content Title</label>
                                <input type="text" class="form-control" name="presentationTitle" value="{{old('presentationTitle')}}" id="presentationTitle"
                                       placeholder="Enter a Title" >
                                <label for="presentationFile">Content Description</label>
                                <input type="file" class="form-control" name="presentationFile" id="presentationFile">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsLectureId" id="lmsLectureIdPresentation">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Lecture Document -->
            <div class="modal fade" id="modalNewLectureDocument" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-lecture-document')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Document</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="documentTitle">Content Title</label>
                                <input type="text" class="form-control" name="documentTitle" value="{{old('documentTitle')}}" id="contentTitle"
                                       placeholder="Enter a Title" >
                                <label for="documentFile">Content Description</label>
                                <input type="file" class="form-control" name="documentFile" id="documentFile">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsLectureId" id="lmsLectureIdDocument">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Lecture Text -->
            <div class="modal fade" id="modalEditLectureText" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-update-lecture-text')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Edit Text</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="editContentTextTitle">Content Title</label>
                                <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="editContentTextTitle" placeholder="Enter a Title" >
                                <label for="editContentTextDescription">Content Description</label>
                                <textarea class="form-control" name="contentDescription" id="editContentTextDescription" cols="30" rows="5" placeholder="Enter a Description" >
                                        {{old('contentDescription')}}
                                    </textarea>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsLectureTextId" id="lmsEditLectureTextId">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Lecture Text -->
            <div class="modal fade" id="modalNewLectureText" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-lecture-text')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Text</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="contentTitle">Content Title</label>
                                <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="contentTitle" placeholder="Enter a Title" >
                                <label for="contentDescription">Content Description</label>
                                <textarea class="form-control" name="contentDescription" id="contentDescription" cols="30" rows="5" placeholder="Enter a Description" >
                                        {{old('contentDescription')}}
                                    </textarea>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsLectureId" id="lmsLectureId">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Section -->
            <div class="modal fade" id="modalEditSection" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-update-section')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Section</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="editSectionTitle">Section Title</label>
                                <input type="text" class="form-control" name="sectionTitle" id="editSectionTitle" placeholder="Enter a Title" required>
                                <label for="editSectionObjective">What will Student be able to do at the end of this section?</label>
                                <input type="text" class="form-control" name="sectionObjective" id="editSectionObjective" required placeholder="Enter a Learning Objective">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="editSectionId" id="editSectionId" value="">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Section -->
            <div class="modal fade" id="modalNewSection" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-section')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Section</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="sectionTitle">Section Title</label>
                                <input type="text" class="form-control" name="sectionTitle" id="sectionTitle" placeholder="Enter a Title" required>
                                <label for="sectionObjective">What will Student be able to do at the end of this section?</label>
                                <input type="text" class="form-control" name="sectionObjective" id="sectionObjective" required placeholder="Enter a Learning Objective">
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Lecture -->
            <div class="modal fade" id="modalNewLecture" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-save-lecture')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Lecture</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="sectionTitle">Lecture Title</label>
                                <input type="text" class="form-control" name="lectureTitle" value="{{old('lectureTitle')}}" id="lectureTitle" placeholder="Enter a Title" >
                                <label for="lectureDescription">Description</label>
                                <textarea class="form-control" name="lectureDescription" id="lectureDescription" cols="30" rows="5" placeholder="Enter a Description" >
                                        {{old('lectureDescription')}}
                                    </textarea>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="lmsSectionId" id="lmsSectionId">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Lecture -->
            <div class="modal fade" id="modalEditLecture" role="dialog">
                <div class="modal-dialog modal-sm">
                    <br><br><br><br>
                    <div class="modal-content">
                        <form action="{{route('lms-update-lecture')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Add Lecture</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <label for="editLectureTitle">Lecture Title</label>
                                <input type="text" class="form-control" name="lectureTitle" value="{{old('lectureTitle')}}" id="editLectureTitle" placeholder="Enter a Title" >
                                <label for="editLectureDescription">Description</label>
                                <textarea class="form-control" name="lectureDescription" id="editLectureDescription" cols="30" rows="5" placeholder="Enter a Description" >
                                        {{old('lectureDescription')}}
                                    </textarea>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="editLectureId" id="editLectureId">
                                <button type="submit" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

    </div>
@endsection

@section('custom-script')
    <script>

        function deleteWorkshop(workId) {
            swal({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-workshop')}}",
                            dataType : "json",
                            data: {
                                work_Id   :  workId,
                                "_token"  :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before");
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    swal("Deleted!", "Workshop has been deleted.", "success");
                                    $('#singleWork'+workId).remove();
                                }
                                else if (response.status==="error"){
                                    swal("Error", response.message+" :) ", "error");
                                }
                            },
                            error: function () {
                                swal("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        swal("Cancelled", "Your data is safe :)", "error");
                    }
                });
        }

        function deleteAssignment(assignmentId) {
            swal({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-assignment')}}",
                            dataType : "json",
                            data: {
                                assignment_Id   :  assignmentId,
                                "_token"        :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before");
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    swal("Deleted!", "Assignment has been deleted.", "success");
                                    $('#singleAssignment'+assignmentId).remove();
                                }
                                else if (response.status==="error"){
                                    swal("Error", response.message+" :) ", "error");
                                }
                            },
                            error: function () {
                                swal("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        swal("Cancelled", "Your data is safe :)", "error");
                    }
                });
        }

        function deleteQuiz(quizId) {
            swal({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-quiz')}}",
                            dataType : "json",
                            data: {
                                quizId     :  quizId,
                                "_token"   :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before");
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    swal("Deleted!", "Quiz has been deleted.", "success");
                                    $('#quiz'+quizId).remove();
                                }
                                else if (response.status==="cantDelete"){
                                    swal("Error", "Question(s) Already Assigned for this Quiz :)", "error");
                                }
                                else if (response.status==="fail"){
                                    swal("Error", "Error in deleting the Quiz :)", "error");
                                }
                            },
                            error: function () {
                                swal("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        swal("Cancelled", "Your data is safe :)", "error");
                    }
                });
        }

        function deleteQnDisPermanent(qnDisId,quizId) {

            swal({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-quiz-qn-distribution')}}",
                            dataType : "json",
                            data: {
                                qnDistributionId  :  qnDisId,
                                quizId            :  quizId,
                                "_token"          :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    swal("Deleted!", "Question Distribution has been deleted.", "success");
                                    $('#qnDis'+qnDisId).remove();
                                }
                                else if (response.status==="onlyOne"){
                                    swal("Error", "One Distribution is required :)", "error");
                                }
                                else if (response.status==="QuestionAlreadySelected"){
                                    swal("Error", "Question Already Selected for this Quiz :)", "error");
                                }
                                else {
                                    swal("Error", "Error in deleting :)", "error");
                                }
                            },
                            error: function () {
                                swal("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        swal("Cancelled", "Your data is safe :)", "error");
                    }
                });

        }

        function editDeleteQuestionType(slQTedit) {
            var c = confirm('Do you want to delete ? ');
            if(c==true){
                $('#qtedit'+slQTedit).remove();
            }

        }

        function deleteQuestionType(slQT) {
            var c = confirm('Do you want to delete ? ');
            if (c==true){
                $('#qt'+slQT).remove();
            }
        }

        function deleteLectureVideo(lecVidId) {
            console.log(lecVidId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-video')}}",
                    dataType : "json",
                    data: {
                        lecVideoId  :  lecVidId,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#Lecturevideo'+lecVidId).remove();
                        }
                        else {
                            console.log("error");
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLectureAudio(lecAudId) {
            console.log(lecAudId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-audio')}}",
                    dataType : "json",
                    data: {
                        lecAudioId  :  lecAudId,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LectureAudio'+lecAudId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLecturePresentation(lecPreId) {
            console.log(lecPreId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-presentation')}}",
                    dataType : "json",
                    data: {
                        lecPresentationId  :  lecPreId,
                        "_token"           :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LecturePresentation'+lecPreId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLectureDoc(lecDocId) {
            console.log(lecDocId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-doc')}}",
                    dataType : "json",
                    data: {
                        lectureDocId  :  lecDocId,
                        "_token"      :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LectureDocument'+lecDocId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLectureText(lecTextId) {
            console.log(lecTextId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-text')}}",
                    dataType : "json",
                    data: {
                        lectureTextId  :  lecTextId,
                        "_token"       :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LectureText'+lecTextId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function retrieveLectureTextDetails(lecTextId) {
            console.log(lecTextId);

            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-lms-lecture-text-detail')}}",
                dataType : "json",
                data: {
                    lecTextId   : lecTextId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    $('#editContentTextTitle').val(response.retrieveLectureTextDetail.title);
                    $('#editContentTextDescription').val(response.retrieveLectureTextDetail.body);
                    $('#lmsEditLectureTextId').val(response.retrieveLectureTextDetail.id);
                },
                error: function () {
                    console.log("error")
                }
            })

            $('#lmsLectureTextId').val(lecTextId);
        }

        function setLectureID(lecId) {
            console.log(lecId);
            $('#lmsLectureId').val(lecId);
            $('#lmsLectureIdDocument').val(lecId);
            $('#lmsLectureIdPresentation').val(lecId);
            $('#lmsLectureIdAudio').val(lecId);
            $('#lmsLectureIdVideo').val(lecId);
        }

        /*function changeStatus(that,lecId) {
            console.log(that);
            console.log(lecId);
        }*/

        function deleteSection(secId) {
            var c = confirm('Do you want to delete ? ');
            if (c===true){
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-section')}}",
                    dataType : "json",
                    data: {
                        sectionId   : secId,
                        "_token"    : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        console.log("success");
                        $('#lmsSection'+secId).remove();
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLecture(lecId) {
            var c = confirm('Do you want to delete ? ');
            if (c===true){
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture')}}",
                    dataType : "json",
                    data: {
                        lectureId   : lecId,
                        "_token"    : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        console.log("success");
                        $('#lecture'+lecId).remove();
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function retrieveLectureDetails(lecId) {
            console.log(lecId);
            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-lms-lecture-detail')}}",
                dataType : "json",
                data: {
                    lectureId   : lecId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    $('#editLectureTitle').val(response.lectureDetail.title);
                    $('#editLectureDescription').val(response.lectureDetail.description);
                    $('#editLectureId').val(response.lectureDetail.id);
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function retrieveSectionDetails(secId) {
            console.log(secId);
            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-lms-section-detail')}}",
                dataType : "json",
                data: {
                    sectionId   : secId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    $('#editSectionTitle').val(response.sectionDetail.title);
                    $('#editSectionObjective').val(response.sectionDetail.objective);
                    $('#editSectionId').val(response.sectionDetail.id);
                },
                error: function () {
                    console.log("error")
                }
            });
        }

        function setSectionID(sId) {
            console.log(sId);
            $('#lmsSectionId').val(sId);
        }

        $(document).ready(function () {

            $('.gradingsWork').change(function () {
                $('.allGradesWork').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGradesWork').prop('hidden',false);
                    }
                }
            });

            $('.gradingsAss').change(function () {
                $('.allGradesAss').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGradesAss').prop('hidden',false);
                    }
                }
            });

            $('.gradings').change(function () {
                $('.allGrades').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGrades').prop('hidden',false);
                    }
                }
            });

            $('.checkScoreEnable').click(function () {
                if ($(this).attr("data-type") === 'workshop'){
                    if ($(this).attr("data-title") === 'yes') {
                        console.log($(this).attr("data-title"));
                        $('#divScoreEnableWorkshop').prop('hidden', false);
                    } else if ($(this).attr("data-title") === 'no') {
                        console.log($(this).attr("data-title"));
                        $('#divScoreEnableWorkshop').prop('hidden', true);
                    }
                }
                else if ($(this).attr("data-type") === 'assignment'){
                    if ($(this).attr("data-title") === 'yes') {
                        console.log($(this).attr("data-title"));
                        $('#divScoreEnable').prop('hidden', false);
                    } else if ($(this).attr("data-title") === 'no') {
                        console.log($(this).attr("data-title"));
                        $('#divScoreEnable').prop('hidden', true);
                    }
                }

            });

            $('.checkType').click(function () {
                if ($(this).attr("data-type") === 'assignment') {
                    if ($(this).attr("data-title") === 'online') {
                        console.log($(this).attr("data-title"));
                        $('#assOnline').prop('hidden', false);
                        $('#assFileUpload').prop('hidden', true);
                    } else if ($(this).attr("data-title") === 'file') {
                        console.log($(this).attr("data-title"));
                        $('#assOnline').prop('hidden', true);
                        $('#assFileUpload').prop('hidden', false);
                    }
                }
                else if($(this).attr("data-type") === 'work') {
                    if ($(this).attr("data-title") === 'online') {
                        console.log($(this).attr("data-title"));
                        $('#workOnline').prop('hidden', false);
                        $('#workFileUpload').prop('hidden', true);
                    } else if ($(this).attr("data-title") === 'file') {
                        console.log($(this).attr("data-title"));
                        $('#workOnline').prop('hidden', true);
                        $('#workFileUpload').prop('hidden', false);
                    }
                }

            });


            var slQTedit = 0;
            $('.editAddNewQuestionType').click(function () {
                console.log($(this).attr('data-quiz'));
                var quizID  =   $(this).attr('data-quiz');
                slQTedit++;
                $('#tableQuestionType'+quizID).append(
                    '<tr id="qtedit'+slQTedit+'">'+
                    '<td><input type="text" name="mark[]" class="numericData" required></td>'+
                    '<td><input type="text" name="noOfQuestion[]" class="numericData" required></td>'+
                    '<td><input type="text" name="selectQuestion[]" class="numericData" required></td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="editDeleteQuestionType('+slQTedit+')" ></i>'+
                    '</td>'+
                    '</tr>'
                );
            });


            $('.classScoreBased').change(function () {
                var quizId  =   $(this).attr('data-quiz');
                var check   =   $(this).val();
                console.log(quizId);
                console.log(check);
                if (check==1){
                    $('#scoreBasedTrue'+quizId).prop('hidden',false);
                    $('#editTotalScore'+quizId).prop("required", true);

                    $('.negate'+quizId).prop('hidden',false)
                    $('#editTotalScore'+quizId).val(1);
                    $('#editNegativeMarking'+quizId).val(1);

                    $('#negativeScoreNumerator'+quizId).val(1);
                    $('#negativeScoreDenominator'+quizId).val(4);
                }
                else if (check==0){
                    $('#scoreBasedTrue'+quizId).prop('hidden',true);
                    $('#editTotalScore'+quizId).prop("required", false);
                    $('#editTotalScore'+quizId).val(0);
                    $('#negativeScoreNumerator'+quizId).val(0);
                    $('#negativeScoreDenominator'+quizId).val(0);

                    $('#editNegativeMarking'+quizId).val(0)
                }

            });

            $('.classNegativeMarking').change(function () {
                var quizId  =   $(this).attr('data-quiz');
                var check   =   $(this).val();
                console.log(quizId);
                console.log(check);
                if (check==1){
                    $('.negate'+quizId).prop('hidden',false);
                    $('#negativeScoreNumerator'+quizId).prop("required", true);
                    $('#negativeScoreDenominator'+quizId).prop("required", true);

                    $('#negativeScoreNumerator'+quizId).val(1);
                    $('#negativeScoreDenominator'+quizId).val(4);
                }
                else if (check==0){
                    $('.negate'+quizId).prop('hidden',true);
                    $('#negativeScoreNumerator'+quizId).prop("required", false);
                    $('#negativeScoreDenominator'+quizId).prop("required", false);

                    $('#negativeScoreNumerator'+quizId).val(0);
                    $('#negativeScoreDenominator'+quizId).val(0);
                }
            });

            $('#negativeMarking').change(function () {
                var check   =   $(this).val();
                if (check==1){
                    $('.negate').show();
                    $("[name='negativeScoreNumerator']").prop("required", true);
                    $("[name='negativeScoreDenominator']").prop("required", true);

                    $('#negativeScoreNumerator').val(1);
                    $('#negativeScoreDenominator').val(4);
                }
                else if (check==0){
                    $('.negate').hide();
                    $("[name='negativeScoreNumerator']").prop("required", false);
                    $("[name='negativeScoreDenominator']").prop("required", false);

                    $('#negativeScoreNumerator').val(0);
                    $('#negativeScoreDenominator').val(0);
                }
            });

            $('#scoreBased').change(function () {
                var check   =   $(this).val();
                console.log(check);
                if (check==1){
                    $('#scoreBasedTrue').show();
                    $("[name='totalScore']").prop("required", true);

                    $('#negativeMarking').val(1);
                    $('.negate').show();
                    $('#totalScore').val(1);

                    $('#negativeScoreNumerator').val(1);
                    $('#negativeScoreDenominator').val(4);
                }
                else if (check==0){
                    $('#scoreBasedTrue').hide();
                    $("[name='totalScore']").prop("required", false);
                    $('#totalScore').val(0);
                    $('#negativeScoreNumerator').val(0);
                    $('#negativeScoreDenominator').val(0);

                    $('#negativeMarking').val(0)
                }
            });

            var slQT = 1;
            $('.addNewQuestionType').click(function () {
                slQT++;
                $('#tableQuestionType').append(
                    '<tr id="qt'+slQT+'">'+
                    '<td><input type="text" name="mark[]" class="numericData" required></td>'+
                    '<td><input type="text" name="noOfQuestion[]" class="numericData" required></td>'+
                    '<td><input type="text" name="selectQuestion[]" class="numericData" required></td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="deleteQuestionType('+slQT+')" ></i>'+
                    '</td>'+
                    '</tr>'
                );
            });


            $('.classQuestionCat').select2();

            $('.deleteComment').click(function () {
                var c = confirm('Do you want to delete');
                if (c===true){
                    var comId  = $(this).attr("data-comment");
                    var postId = $(this).attr("data-post");
                    console.log($(this).attr("data-comment"));
                    console.log($(this).attr("data-post"));

                    totCount = $('#comment' + postId).html();
                    totCount--;

                    $.ajax({
                        method   : "delete",
                        url      : "{{route('delete-lms-post-comment')}}",
                        dataType : "json",
                        data: {
                            commentId  : comId,
                            "_token"   : "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("before")
                        },
                        success: function (response) {
                            if (response.status=="success"){
                                $('#comment' + postId).html(totCount);
                                $('#singleComment'+comId).remove();
                            }
                            else if(response.status=="fail"){
                                console.log('fail');
                            }


                        },
                        error: function () {
                            console.log("error")
                        }
                    });

                }
            });

            $('.deletePost').click(function () {
                var c = confirm('Do you want to delete');
                if (c===true){
                    var postId = $(this).attr("data-post");
                    console.log($(this).attr("data-post"));

                    $.ajax({
                        method   : "delete",
                        url      : "{{route('delete-lms-post')}}",
                        dataType : "json",
                        data: {
                            postId    :  postId,
                            "_token"  :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("before")
                        },
                        success: function (response) {
                            if (response.status=="success"){
                                $('#singlePost'+postId).remove();
                            }
                            else if(response.status=="fail"){
                                console.log('fail');
                            }


                        },
                        error: function () {
                            console.log("error")
                        }
                    });

                }
            });

            $('.comment').keypress(function(event){
                var keycode = (event.keyCode ? event.keyCode : event.which);
                if(keycode == 13){
                    if ($(this).val()!="") {
                        var postId = $(this).attr("data-post");
                        var myComment = $(this).val();
                        console.log($(this).attr("data-post"));
                        console.log($(this).val());
                        $(this).val('');
                        totCount = $('#comment' + postId).html();
                        totCount++;

                        $.ajax({
                            method   : "post",
                            url      : "{{route('save-lms-post-comment')}}",
                            dataType : "json",
                            data: {
                                postId    : postId,
                                myComment : myComment,
                                "_token"  : "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                $('#post' + postId).append(
                                    '<div id="singleComment"'+response.commentId+'>'+
                                    '<div class="row">'+
                                    '<div class="col-sm-10">'+
                                    '<span style="font-weight: bold;padding-left: 2%">'+
                                    'Admin'+
                                    '</span> <span>'+ response.postCommentTime +' </span>'+
                                    '</div>'+
                                    '<div class="col-sm-2">'+
                                    '<i class="fa fa-edit" style="color: blue;"></i>&nbsp;&nbsp;'+
                                    '<i class="fa fa-trash deleteComment" style="color: red;" data-comment="'+response.commentId+'" data-post="'+postId+'"></i>'+
                                    '</div>'+
                                    '</div>'+
                                    '<span>'+myComment+'</span>'+
                                    '<hr>'+
                                    '</div>'
                                );

                                $('#comment' + postId).html(totCount);
                            },
                            error: function () {
                                console.log("error")
                            }
                        });
                    }


                    /*alert('You pressed a "enter" key in textbox');*/
                }
                event.stopPropagation();
            });

            $('.changeStatusWork').change(function () {
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url             =   "{{route('update-lms-work-status')}}";
                var lmsWorkshopId   =   $(this).val();
                $.post(url,{
                    workshopId   :   lmsWorkshopId,
                    status       :   statusChangeTo,
                    _token       :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert(data.message);
                    }
                });

            });

            $('.changeStatusAssignment').change(function () {
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url              =   "{{route('update-lms-assignment-status')}}";
                var lmsAssignmentId  =   $(this).val();
                $.post(url,{
                    assignmentId :   lmsAssignmentId,
                    status       :   statusChangeTo,
                    _token       :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert(data.message);
                    }
                    /*else if(data.status==="fail"){
                        //$('#quizStatus'+quizId).prop('checked',true).change();
                        //$('#quizStatus'+quizId).bootstrapToggle('off');
                        $('#quizStatus'+quizId).prop('checked', true);
                    }*/
                });

            });

            $('.changeStatusQuiz').change(function () {
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url     =   "{{route('update-quiz-status')}}";
                var quizId  =   $(this).val();
                $.post(url,{
                    quizId    :   quizId,
                    status    :   statusChangeTo,
                    _token    :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert(data.message);
                    }
                    /*else if(data.status==="fail"){
                        //$('#quizStatus'+quizId).prop('checked',true).change();
                        //$('#quizStatus'+quizId).bootstrapToggle('off');
                        $('#quizStatus'+quizId).prop('checked', true);
                    }*/
                });

            });

            $('.changeStatus').change(function () {
                //console.log($(this).val());
                //console.log($(this).attr("data-status"));
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url = "{{route('update-lecture-status')}}";
                $.post(url,{
                    lectureId   :   $(this).val(),
                    status      :   statusChangeTo,
                    _token      :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert("Error.")
                    }
                    else if(data.status==="fail"){
                        alert("Fail.")
                    }
                });

            });

            $('.nav-link').click(function () {
                $('.check').removeClass("fontColor");
                if ($(this).attr("data-content") === 'discussion') {
                    $('.dis').addClass("fontColor");
                    console.log($(this).attr("data-content"));
                    $('#discussionDiv').prop('hidden', false);
                    $('#quizDiv').prop('hidden', true);
                    $('#assignmentDiv').prop('hidden', true);
                    $('#workshopDiv').prop('hidden', true);
                } else if ($(this).attr("data-content") === 'quiz') {
                    $('.quiz').addClass("fontColor");
                    console.log($(this).attr("data-content"));
                    $('#discussionDiv').prop('hidden', true);
                    $('#quizDiv').prop('hidden', false);
                    $('#assignmentDiv').prop('hidden', true);
                    $('#workshopDiv').prop('hidden', true);
                }
                else if ($(this).attr("data-content") === 'assignment'){
                    $('.ass').addClass("fontColor");
                    $('#assignmentDiv').prop('hidden', false);
                    $('#discussionDiv').prop('hidden', true);
                    $('#quizDiv').prop('hidden', true);
                    $('#workshopDiv').prop('hidden', true);
                }
                else if ($(this).attr("data-content") === 'workshop'){
                    $('.work').addClass("fontColor");
                    $('#workshopDiv').prop('hidden', false);
                    $('#discussionDiv').prop('hidden', true);
                    $('#quizDiv').prop('hidden', true);
                    $('#assignmentDiv').prop('hidden', true);
                }
            });

            $(".numericData").keypress(function (e) {
                if ((e.which != 8) && (e.which !=	46) && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });

        });

    </script>
@endsection
