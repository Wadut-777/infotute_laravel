@extends('layouts_new.master')

@section('title')
    LMS Subject View
@endsection

@section('custom-css')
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

            /*Position the tooltip*/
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
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }

        .cardTop{
            border-bottom: 1px solid #6772e4;
            background: #6772e4;
            color: white;
            border-top-right-radius: 10px!important;
            border-top-left-radius: 10px!important;
        }
        .coreTag
        {
            background-color: #5ed84f;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            padding-bottom: 3px;
            color: white;
        }
        .modak{
            margin-top: 14%;
            padding: 20px;
            width: 90%;
        }
        .example h3 > small {
            font-weight: 200;
            font-size: 0.75em;
            color: #939aa5;
        }

        .example .btn-toggle {
            top: 50%;
            transform: translateY(-50%);
        }
        .btn-toggle {
            margin: 0 4rem;
            padding: 0;
            position: relative;
            border: none;
            height: 1.5rem;
            width: 4rem;
            border-radius: 1.5rem;
            color: #6b7381;
            background: #ec2d38;
        }
        .btn-toggle:focus,
        .btn-toggle.focus,
        .btn-toggle:focus.active,
        .btn-toggle.focus.active {
            outline: none;
        }
        .btn-toggle:before,
        .btn-toggle:after {
            line-height: 1.5rem;
            width: 4rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: absolute;
            bottom: 0;
            transition: opacity 0.25s;
        }
        .btn-toggle > .handle {
            position: absolute;
            top: 0.1875rem;
            left: 0.1875rem;
            width: 1.125rem;
            height: 1.125rem;
            border-radius: 1.125rem;
            background: #fff;
            transition: left 0.25s;
        }

        .btn-toggle.active > .handle {
            left: 1.6875rem;
            transition: left 0.25s;
        }
        .btn-toggle.active:before {
            opacity: 0.5;
        }
        .btn-toggle.active:after {
            opacity: 1;
        }
        .btn-toggle.btn-sm:before,
        .btn-toggle.btn-sm:after {
            line-height: -0.5rem;
            color: #fff;
            letter-spacing: 0.75px;
            left: 1.4125rem;
            width: 40px;
        }
        .btn-toggle.btn-sm:before {
            text-align: right;
        }
        .btn-toggle.btn-sm:after {
            text-align: left;
            opacity: 0;
        }
        .btn-toggle.btn-sm.active:before {
            opacity: 0;
        }
        .btn-toggle.btn-sm.active:after {
            opacity: 1;
        }
        .btn-toggle.btn-xs:before,
        .btn-toggle.btn-xs:after {
            display: none;
        }
        .btn-toggle:before,
        .btn-toggle:after {
            color: #6b7381;
        }
        .btn-toggle.active {
            background-color: green;
        }
        .btn-toggle.btn-sm {
            margin: 0 0.5rem;
            padding: 0;
            position: relative;
            border: none;
            height: 1.5rem;
            width: 3rem;
            border-radius: 1.5rem;
        }
        .btn-toggle.btn-sm:before,
        .btn-toggle.btn-sm:after {
            line-height: 1.5rem;
            width: 0.5rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.55rem;
            text-transform: lowercase;
            letter-spacing: 2px;
            position: absolute;
            bottom: 0;
            transition: opacity 0.25s;
        }
        .btn-toggle.btn-sm:before {
            content: 'Draft';
            left: -0.5rem;
        }
        .btn-toggle.btn-sm:after {
            content: 'Live';
            right: -0.5rem;
            opacity: 0.5;
        }
        .btn-toggle.btn-sm > .handle {
            position: absolute;
            top: 0.1875rem;
            left: 0.1875rem;
            width: 1.125rem;
            height: 1.125rem;
            border-radius: 1.125rem;
            background: #fff;
            transition: left 0.25s;
        }
        .btn-toggle.btn-sm.active {
            transition: background-color 0.25s;
        }
        .btn-toggle.btn-sm.active > .handle {
            left: 1.6875rem;
            transition: left 0.25s;
        }
        .btn-toggle.btn-sm.active:before {
            opacity: 0.5;
        }
        .btn-toggle.btn-sm.active:after {
            opacity: 1;
        }
        .btn-toggle.btn-sm.btn-sm:before,
        .btn-toggle.btn-sm.btn-sm:after {
            line-height: -0.5rem;
            color: #fff;
            letter-spacing: 0.75px;
            left: 0.4125rem;
            width: 40px;
        }
        .btn-toggle.btn-sm.btn-sm:before {
            text-align: right;
        }
        .btn-toggle.btn-sm.btn-sm:after {
            text-align: left;
            opacity: 0;
        }
        .btn-toggle.btn-sm.btn-sm.active:before {
            opacity: 0;
        }
        .btn-toggle.btn-sm.btn-sm.active:after {
            opacity: 1;
        }


        .action-header {
            position: relative;
            background: #f8f9fa;
            padding: 15px 13px 15px 17px;
        }

        .message-feed {
            padding: 0px;
            padding-top: 10px;
        }

        .comment-head
        {
            font-weight: bold;
            color: #495057;
            padding-bottom: 5px;
        }
        .msb-reply {
            box-shadow: 0 0px 0px -5px #fff;
            position: relative;
            background: #ffffff;
            margin-top: 20px;
        }

        .message-feed:not(.right) .mf-content {
            background: white;
            color: #868686;
            box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 3px 1px -2px rgba(0, 0, 0, 0.2), 0 1px 5px 0 rgba(0, 0, 0, 0.12);
        }
        .toggle.ios, .toggle-on.ios, .toggle-off.ios { border-radius: 20px; }
        .toggle.ios .toggle-handle { border-radius: 20px; }

        .navTabFont{
            font-size: 10px;
        }
        .switch-indicator{
            background-color: #fa500d;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left;">
                            <img src="{{$subjectImage->image_url}}" alt="image not available" class="img-fluid me-1 " style="margin-left: 10px; width: 63px;">
                            @can("lms-write")
                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <i class="fa fa-edit" data-bs-toggle="modal" data-bs-target="#imageModal"></i>
                                @endif
                            @endcan
                        </div>
                        <div class="author-content" >
                            <h4 class="page-title">{{$checkSubject->name}} ({{$checkSubject->code}})
                                <span @if($checkSubject->subject_type=="Core") class="badge badge-pill badge-success"  @elseif($checkSubject->subject_type=="Elective") class="badge badge-pill badge-warning" @else class="badge badge-pill badge-primary"  @endif>{{$checkSubject->subject_type}}</span>

                                {{--<span @if {{$checkSubject->subject_type=='Core'}} class="coreTag">{{$checkSubject->subject_type}}</span>--}}
                            </h4>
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
                                    <li class="breadcrumb-item active" aria-current="page">Subject View</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div id="quizDiv">
                <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                    <div class="col-md-12 col-lg-4 col-xl-4 col-sm-12">
                        @include("lms.lms_flip_class_new")
                    </div>
                    <div class="col-12 col-lg-8 col-xl-8">
                        <div class="box">
                            @include('lms.lms-topbar')
                            <div class="box-header without-border">
                                <span style="font-weight: bold;font-size: 15px">All Quizzes</span>
                                <span style="margin-bottom: 5px;float: right">
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newQuizModal">New Quiz</button>
                                </span>
                            </div>
                            <div class="box-body pt-0">
                                <div class="myadmin-dd dd" id="nestable3">
                            @foreach($allQuiz as $singleQuiz)
                                <div class="col-12">
                                    <!-- Default box -->
                                    <div class="box" style="margin-bottom: 0px">
                                        <div class="box-body p-0">
                                            <ol class="dd-list">
                                                <li class="dd-item dd-collapsed" data-id="singleQuiz{{$singleQuiz->id}}">
                                                    <div class="dd-handle bg-success-light"> {!!$singleQuiz->quizTitle!!}
                                                        <a class="text-danger p-1 pull-right"><i class="glyphicon glyphicon-trash"  onclick="deleteQuiz('{{$singleQuiz->id}}')"></i></a></div>
                                                    <ol class="dd-list" style="padding-left: 10px">
                                                        <li class="dd-item" data-id="singleQuiz{{$singleQuiz->id}}">
                                                            <div class="dd-handle">
                                                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                                                    <div class="d-flex flex-column flex-sm-row my-1">
                                                                <span style="margin-bottom: 5px;float: right">

                                                                    @php $editEnable=1; @endphp
                                                                    @if (App\Services\MyHelper::checkQuizQnGenerated($singleQuiz->id)==1)
                                                                        @php $editEnable=0; @endphp
                                                                    @endif
                                                                    @if($editEnable==1)
                                                                        <a type="button" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1" data-bs-toggle="modal" data-bs-target="#quizGrading{{$singleQuiz->id}}">Link Assessment</a>
                                                                        <!-- The Modal -->
                                                                        <div class="modal" id="quizGrading{{$singleQuiz->id}}" style="margin-top: 5%">
                                                                            <div class="modal-dialog">
                                                                                <div class="modal-content">
                                                                                    <form action="{{route('link-quiz-assessment')}}" method="post" id="formQuizGrading{{$singleQuiz->id}}">
                                                                                        @csrf
                                                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                                            <h4 class="modal-title col-12 text-center" style="color: black">Link Assessment</h4>
                                                                                            <a type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                                            </a>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <div class="row">
                                                                                                <div class="col-md-12">
                                                                                                    <div class="form-group">
                                                                                                                <label>Assessment</label>
                                                                                                        <select name="assessment" id="" class="form-control select2" style="width: 100%">
                                                                                                            <option value="" selected hidden>--select--</option>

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
                                                                                        </div>
                                                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                                            <div class="modal-footer">
                                                                                                <input type="hidden" name="sid" value="{{$sid}}">
                                                                                                <input type="hidden" name="quiz" value="{{$singleQuiz->id}}">
                                                                                                <input type="submit" class="btn btn-primary" value="Save/Update">
                                                                                                <a type="button" class="btn btn-default" data-bs-dismiss="modal">Close</a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <a type="button" disabled class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1" data-bs-toggle="modal" data-bs-target="#quizGrading{{$singleQuiz->id}}">Link Assessment</a>
                                                                    @endif

                                                                    @if (App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                                                        <a href="{{route('quiz-result',$singleQuiz->id)}}">
                                                                            <span class="btn btn-primary btn-sm">
                                                                                Results
                                                                            </span>
                                                                        </a>
                                                                    @endif
                                                                    <a href="{{route('generate-random-question',$singleQuiz->id)}}" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1">Generate Random Question</a>
                                                                    @if($singleQuiz->status=="live")
                                                                        @if( \App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                                                            <label class="switch switch-border switch-primary mx-2">
                                                                                <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                                                                       value="{{$singleQuiz->id}}" disabled data-status="{{$singleQuiz->status}}" checked data-bs-toggle="toggle"
                                                                                       data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                <span class="switch-indicator"></span>
                                                                                <span class="switch-description"></span>
                                                                            </label>
                                                                        @else
                                                                            <label class="switch switch-border switch-primary mx-2">
                                                                                <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                                                                       value="{{$singleQuiz->id}}" data-status="{{$singleQuiz->status}}" checked data-bs-toggle="toggle"
                                                                                       data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                <span class="switch-indicator"></span>
                                                                                <span class="switch-description"></span>
                                                                            </label>
                                                                        @endif
                                                                    @else
                                                                        <label class="switch switch-border switch-primary mx-2">
                                                                            <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}" value="{{$singleQuiz->id}}" data-status="{{$singleQuiz->status}}" data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                            <span class="switch-indicator"></span>
                                                                            <span class="switch-description"></span>
                                                                        </label>
                                                                    @endif
                                                                </span>
                                                                    </div>
                                                                </div>
                                                                <form action="{{route('update-quiz')}}" method="post">
                                                                    @csrf
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Title</label>
                                                                                <input type="text" name="quizTitle" id="quizTitle" class="form-control" value="{{$singleQuiz->quizTitle}}" required placeholder="Title">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Description</label>
                                                                                <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="2" required placeholder="Description">{{$singleQuiz->quizDescription}}</textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available From</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{$singleQuiz->available_date}}" />
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{$singleQuiz->available_time}}" />
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available Till</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{$singleQuiz->till_date}}" />
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{$singleQuiz->till_time}}" />
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="duration{{$singleQuiz->id}}">Duration (in minutes)</label>&nbsp;&nbsp;
                                                                                <input type="text" name="duration" id="duration{{$singleQuiz->id}}" class="form-control onlyNumeric" required placeholder="Duration in minutes" value="{{$singleQuiz->duration}}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <input class="form-check-input filled-in chk-col-primary" id="allowQuizAfterDueDate{{$singleQuiz->id}}" type="checkbox" name="afterDueDate" @if($singleQuiz->enable_submit_after_due==1) checked @endif>
                                                                            <label class="text-success form-label" for="allowQuizAfterDueDate{{$singleQuiz->id}}">Allow Submit After Due Date
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <label class="text-success form-label" for="editScoreBased">Score Based</label>&nbsp;&nbsp;
                                                                            <select name="editScoreBased" id="editScoreBased" class="classScoreBased select2" data-quiz="{{$singleQuiz->id}}">
                                                                                <option value="1" @if($singleQuiz->score_based==1) selected @endif>Yes</option>
                                                                                <option value="0" @if($singleQuiz->score_based==0) selected @endif>No</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                @if($singleQuiz->score_based==1)
                                                                                    <div id="scoreBasedTrue{{$singleQuiz->id}}">
                                                                                        <div class="row">
                                                                                            @if($singleQuiz->assessment_id<>null)
                                                                                                <div class="col-sm-12">
                                                                                                    <span style="font-size: 12px;font-weight: bold">Assessment : {{\App\Services\MyHelper::findAssessment($singleQuiz->assessment_id)}}</span>
                                                                                                </div>
                                                                                            @endif
                                                                                            <div class="col-sm-12">
                                                                                                <div class="form-group">
                                                                                                    <label>Grade Type : {{$singleQuiz->grade_scale_type}}</label>
                                                                                                    @if($singleQuiz->grade_scale_type=="grades")
                                                                                                        <span style="font-size: 12px;font-weight: bold">{{\App\Services\MyHelper::gradeName($singleQuiz->grade_scale_id)}}</span>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                                                                    <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" value="{{$singleQuiz->total_score}}" required="required">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editPartialMarking{{$singleQuiz->id}}">Partial Score</label>&nbsp;&nbsp;
                                                                                                    <select name="editPartialMarking" id="editPartialMarking{{$singleQuiz->id}}" class="select2" data-quiz="{{$singleQuiz->id}}">
                                                                                                        @if($singleQuiz->partial_score==1)
                                                                                                            <option value="1" selected>Yes</option>
                                                                                                            <option value="0">No</option>
                                                                                                        @elseif($singleQuiz->partial_score==0)
                                                                                                            <option value="1">Yes</option>
                                                                                                            <option value="0" selected>No</option>
                                                                                                        @endif
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                                                                    <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking select2" data-quiz="{{$singleQuiz->id}}">
                                                                                                        @if($singleQuiz->negative_score==1)
                                                                                                            <option value="1" selected>Yes</option>
                                                                                                            <option value="0">No</option>
                                                                                                        @elseif($singleQuiz->negative_score==0)
                                                                                                            <option value="1">Yes</option>
                                                                                                            <option value="0" selected>No</option>
                                                                                                        @endif
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6 negate{{$singleQuiz->id}}" @if($singleQuiz->negative_score==0) hidden @endif>
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="" class="negate">-ve Score</label>&nbsp;&nbsp;
                                                                                                    <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="1" class="numericData" required>/
                                                                                                    <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="1" class="numericData" required>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @elseif($singleQuiz->score_based==0)
                                                                                    <div id="scoreBasedTrue{{$singleQuiz->id}}" hidden>
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                                                                    <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                                                                    <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking select2" data-quiz="{{$singleQuiz->id}}">>
                                                                                                        <option value="1">Yes</option>
                                                                                                        <option value="0">No</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 negate{{$singleQuiz->id}}">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                                                                    <input type="text" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData">/
                                                                                                    <input type="text" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label">Question category</label>
                                                                                <select name="questionCategory[]" class="form-control select2 w-100 classQuestionCat" multiple="multiple" id="questionCategory{{$singleQuiz->id}}" style="width: 100%;" required >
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
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <label class="text-success form-label" for="">Question Types</label>&nbsp;&nbsp;
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <div class="table-responsive">
                                                                                <table width="100%" class="table table-bordered" id="tableQuestionType{{$singleQuiz->id}}">
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th>Mark</th>
                                                                                        <th>No of Question</th>
                                                                                        <th>Select No of Question</th>
                                                                                        <th>Actions</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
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
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                            <div align="right" style="padding-top: 10px;padding-bottom: 10px">
                                                                                <span class="btn btn-primary btn-sm editAddNewQuestionType" data-quiz="{{$singleQuiz->id}}">New Question Type</span>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12" align="right">
                                                                            @if($editEnable==1)
                                                                                <input type="hidden" name="quizId" value="{{$singleQuiz->id}}">
                                                                                <input type="submit" class="btn btn-primary" value="Update">
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </li>
                                                    </ol>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>

                                {{--<div class="expanel expanel-default mt-2" id="singleQuiz{{$singleQuiz->id}}">
                                    <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                        <div>
                                            <span class="fs-5"> {!!$singleQuiz->quizTitle!!} </span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <a class="text-white p-1" type="button" data-bs-toggle="collapse" data-bs-target="#quiz{{$singleQuiz->id}}" aria-expanded="false" aria-controls="1quiz{{$singleQuiz->id}}"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                            <a class="text-white p-1"><i class="glyphicon glyphicon-trash"  onclick="deleteQuiz('{{$singleQuiz->id}}')"></i></a>
                                        </div>
                                    </div>
                                    <div class="collapse" id="quiz{{$singleQuiz->id}}">
                                        <div class="border border-light p-3">
                                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                                <div class="d-flex flex-column flex-sm-row my-1">
                                                    <span style="margin-bottom: 5px;float: right">

                                                        @php $editEnable=1; @endphp
                                                        @if (App\Services\MyHelper::checkQuizQnGenerated($singleQuiz->id)==1)
                                                            @php $editEnable=0; @endphp
                                                        @endif
                                                        @if($editEnable==1)
                                                            <button type="button" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1" data-bs-toggle="modal" data-bs-target="#quizGrading{{$singleQuiz->id}}">Link Assessment</button>
                                                            <!-- The Modal -->
                                                            <div class="modal" id="quizGrading{{$singleQuiz->id}}" style="margin-top: 5%">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form action="{{route('link-quiz-assessment')}}" method="post" id="formQuizGrading{{$singleQuiz->id}}">
                                                                            @csrf
                                                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                                <h4 class="modal-title col-12 text-center" style="color: black">Link Assessment</h4>
                                                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                                </button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="row">
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                                    <label>Assessment</label>
                                                                                            <select name="assessment" id="" class="form-control select2">
                                                                                                <option value="" selected hidden>--select--</option>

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
                                                                            </div>
                                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                                <div class="modal-footer">
                                                                                    <input type="hidden" name="sid" value="{{$sid}}">
                                                                                    <input type="hidden" name="quiz" value="{{$singleQuiz->id}}">
                                                                                    <button type="submit" class="btn btn-primary">Save/Update</button>
                                                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <button type="button" disabled class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1" data-bs-toggle="modal" data-bs-target="#quizGrading{{$singleQuiz->id}}">Link Assessment</button>
                                                        @endif

                                                        @if (App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                                            <a href="{{route('quiz-result',$singleQuiz->id)}}">
                                                                <span class="btn btn-primary btn-sm">
                                                                    Results
                                                                </span>
                                                            </a>
                                                        @endif
                                                        <a href="{{route('generate-random-question',$singleQuiz->id)}}" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1">Generate Random Question</a>
                                                        @if($singleQuiz->status=="live")
                                                            @if( \App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                                                <label class="switch switch-border switch-primary mx-2">
                                                                    <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                                                           value="{{$singleQuiz->id}}" disabled data-status="{{$singleQuiz->status}}" checked data-bs-toggle="toggle"
                                                                           data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                    <span class="switch-indicator"></span>
                                                                    <span class="switch-description"></span>
                                                                </label>
                                                            @else
                                                                <label class="switch switch-border switch-primary mx-2">
                                                                    <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}"
                                                                           value="{{$singleQuiz->id}}" data-status="{{$singleQuiz->status}}" checked data-bs-toggle="toggle"
                                                                           data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                    <span class="switch-indicator"></span>
                                                                    <span class="switch-description"></span>
                                                                </label>
                                                            @endif
                                                        @else
                                                            <label class="switch switch-border switch-primary mx-2">
                                                                <input type="checkbox" id="quizStatus{{$singleQuiz->id}}" class="changeStatusQuiz" name="{{$singleQuiz->status}}" value="{{$singleQuiz->id}}" data-status="{{$singleQuiz->status}}" data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                <span class="switch-indicator"></span>
                                                                <span class="switch-description"></span>
                                                            </label>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                            <form action="{{route('update-quiz')}}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="lecture">Title</label>
                                                            <input type="text" name="quizTitle" id="quizTitle" class="form-control" value="{{$singleQuiz->quizTitle}}" required placeholder="Title">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="lecture">Description</label>
                                                            <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="2" required placeholder="Description">{{$singleQuiz->quizDescription}}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="">Available From</label>
                                                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                <div class="col-sm-6">
                                                                    <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{$singleQuiz->available_date}}" />
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{$singleQuiz->available_time}}" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="">Available Till</label>
                                                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                <div class="col-sm-6">
                                                                    <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{$singleQuiz->till_date}}" />
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{$singleQuiz->till_time}}" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="duration{{$singleQuiz->id}}">Duration (in minutes)</label>&nbsp;&nbsp;
                                                            <input type="text" name="duration" id="duration{{$singleQuiz->id}}" class="form-control onlyNumeric" required placeholder="Duration in minutes" value="{{$singleQuiz->duration}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <input class="form-check-input filled-in chk-col-primary" id="allowQuizAfterDueDate{{$singleQuiz->id}}" type="checkbox" name="afterDueDate" @if($singleQuiz->enable_submit_after_due==1) checked @endif>
                                                        <label class="text-success form-label" for="allowQuizAfterDueDate{{$singleQuiz->id}}">Allow Submit After Due Date
                                                        </label>
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="text-success form-label" for="editScoreBased">Score Based</label>&nbsp;&nbsp;
                                                        <select name="editScoreBased" id="editScoreBased" class="classScoreBased select2" data-quiz="{{$singleQuiz->id}}">
                                                            <option value="1" @if($singleQuiz->score_based==1) selected @endif>Yes</option>
                                                            <option value="0" @if($singleQuiz->score_based==0) selected @endif>No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            @if($singleQuiz->score_based==1)
                                                                <div id="scoreBasedTrue{{$singleQuiz->id}}">
                                                                    <div class="row">
                                                                        @if($singleQuiz->assessment_id<>null)
                                                                            <div class="col-sm-12">
                                                                                <span style="font-size: 12px;font-weight: bold">Assessment : {{\App\Services\MyHelper::findAssessment($singleQuiz->assessment_id)}}</span>
                                                                            </div>
                                                                        @endif
                                                                        <div class="col-sm-12">
                                                                            <div class="form-group">
                                                                                <label>Grade Type : {{$singleQuiz->grade_scale_type}}</label>
                                                                                @if($singleQuiz->grade_scale_type=="grades")
                                                                                    <span style="font-size: 12px;font-weight: bold">{{\App\Services\MyHelper::gradeName($singleQuiz->grade_scale_id)}}</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                                                <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" value="{{$singleQuiz->total_score}}" required="required">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="editPartialMarking{{$singleQuiz->id}}">Partial Score</label>&nbsp;&nbsp;
                                                                                <select name="editPartialMarking" id="editPartialMarking{{$singleQuiz->id}}" class="select2" data-quiz="{{$singleQuiz->id}}">
                                                                                    @if($singleQuiz->partial_score==1)
                                                                                        <option value="1" selected>Yes</option>
                                                                                        <option value="0">No</option>
                                                                                    @elseif($singleQuiz->partial_score==0)
                                                                                        <option value="1">Yes</option>
                                                                                        <option value="0" selected>No</option>
                                                                                    @endif
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                                                <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking select2" data-quiz="{{$singleQuiz->id}}">
                                                                                    @if($singleQuiz->negative_score==1)
                                                                                        <option value="1" selected>Yes</option>
                                                                                        <option value="0">No</option>
                                                                                    @elseif($singleQuiz->negative_score==0)
                                                                                        <option value="1">Yes</option>
                                                                                        <option value="0" selected>No</option>
                                                                                    @endif
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-6 negate{{$singleQuiz->id}}" @if($singleQuiz->negative_score==0) hidden @endif>
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="" class="negate">-ve Score</label>&nbsp;&nbsp;
                                                                                <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="1" class="numericData" required>/
                                                                                <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="1" class="numericData" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @elseif($singleQuiz->score_based==0)
                                                                <div id="scoreBasedTrue{{$singleQuiz->id}}" hidden>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                                                <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                                                <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking select2" data-quiz="{{$singleQuiz->id}}">>
                                                                                    <option value="1">Yes</option>
                                                                                    <option value="0">No</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 negate{{$singleQuiz->id}}">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                                                <input type="text" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData">/
                                                                                <input type="text" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label class="text-success form-label">Question category</label>
                                                            <select name="questionCategory[]" class="form-control select2 w-100 classQuestionCat" multiple="multiple" id="questionCategory{{$singleQuiz->id}}" style="width: 100%;" required >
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
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="text-success form-label" for="">Question Types</label>&nbsp;&nbsp;
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="table-responsive">
                                                            <table width="100%" class="table table-bordered" id="tableQuestionType{{$singleQuiz->id}}">
                                                                <thead>
                                                                <tr>
                                                                    <th>Mark</th>
                                                                    <th>No of Question</th>
                                                                    <th>Select No of Question</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div align="right" style="padding-top: 10px;padding-bottom: 10px">
                                                            <span class="btn btn-primary btn-sm editAddNewQuestionType" data-quiz="{{$singleQuiz->id}}">New Question Type</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12" align="right">
                                                        @if($editEnable==1)
                                                            <input type="hidden" name="quizId" value="{{$singleQuiz->id}}">
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>--}}
                            @endforeach
                        </div>
                                <?php echo $allQuiz->links(); ?>
                            </div>
                        </div>
                    </div>

    <!-- New Quiz Modal -->
    <div class="modal fade" id="newQuizModal" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <form action="{{route('save-new-quiz')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">New Quiz</h4>
                        <a type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </a>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="quizTitle">Title</label>
                                    <input type="text" name="quizTitle" id="quizTitle" class="form-control" required placeholder="Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="quizDescription">Description</label>
                                    <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="2" required placeholder="Description"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Available From</label>
                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                        <div class="col-sm-6">
                                            <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{old('availableFromDate')}}" />
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{old('availableFromTime')}}" />

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Available Till</label>
                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                        <div class="col-sm-6">
                                            <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{old('availableTillDate')}}" />
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{old('availableTillTime')}}" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="duration">Duration (in minutes)</label>&nbsp;&nbsp;
                                    <input type="text" name="duration" id="duration" class="form-control" required placeholder="Duration in minutes">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input class="form-check-input filled-in chk-col-primary" id="allowQuizAfterDueDate" type="checkbox" name="afterDueDate">
                                    <label class="text-success form-label" for="allowQuizAfterDueDate">Allow Submit After Due Date
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-success form-label" for="scoreBased">Score Based</label>&nbsp;&nbsp;
                                    <select class="form-control select2" name="scoreBased" id="scoreBased">
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12" id="scoreBasedTrue">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="scoreBased">Grading</label>
                                                <select name="gradings" id="gradings" class="form-control gradings select2">
                                                    <option value="" selected hidden>--select--</option>
                                                    <option value="grades">Grades</option>
                                                    <option value="rubric">Rubric</option>
                                                    <option value="percentage">Percentage</option>
                                                    <option value="actual_point">Actual Point</option>
                                                    <option value="manual_entry">Manual Entry</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6" style="padding-top: 3.5%" >
                                            <div class="form-group">
                                                <select name="grades" id="grades" class="form-control grades allGrades" hidden>
                                                    @foreach($allGrades as $singleGrade)
                                                        <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="totalScore">Total Score</label>
                                                <input type="text" name="totalScore" id="totalScore" class="form-control numericData" required="required" value="1">
                                            </div>
                                        </div>
                                        <div class="col-sm-3" >
                                            <div class="form-group">
                                                <label class="text-success form-label" for="partialScore">Partial Score</label>
                                                <select class="form-control select2" name="partialScore" id="partialScore">
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="negativeMarking">Negative Based</label>
                                                <select class="form-control select2" name="negativeMarking" id="negativeMarking">
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 ">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="" >-ve Score</label>&nbsp;&nbsp;
                                                <div class="form-group">
                                                    <input type="text" name="negativeScoreNumerator" value="1" id="negativeScoreNumerator" size="6" class="numericData" required>/
                                                    <input type="text" name="negativeScoreDenominator" value="4" id="negativeScoreDenominator" size="6" class="numericData" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label" for="questionCategory">Question Category</label>
                                    <select name="questionCategory[]" class="form-control select2 w-100 classQuestionCat" multiple="multiple" id="questionCategory" required style="width: 100%">
                                        @foreach($allCategories as $singleCategory)
                                            <option value="{{$singleCategory->id}}">{{$singleCategory->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Question Types</label>&nbsp;&nbsp;&nbsp;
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
                                        <span class="btn btn-primary btn-sm addNewQuestionType">New Question Type</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                            <input type="hidden" name="classId" value="{{$class_id}}">
                            <input type="hidden" name="sectionId" value="{{$secId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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
@endsection
@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.7/js/tether.min.js"></script>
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

        mjx-container[jax="CHTML"][display="true"]{
            text-align: left !important;
            font-size: 100% !important;
        }
        mjx-math{
            white-space: normal !important;
        }
        .TEX-I::before{
            padding-top: 15px !important;
        }
        mjx-container.MathJax {
            pointer-events: none;
        }

    </style>
    <script src={{asset('ckeditor/ckeditor.js')}}></script>
    <script src={{asset('ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image')}}></script>
    <script type="text/x-mathjax-config">MathJax.Hub.Config({tex2jax: {inlineMath: [['\\(','\\)']]}});</script>
    <script>
        var cdn_Mathjax = "{{URL::asset('/ckeditor/plugins/mathjax/MathJax-2.7.4/MathJax.js')}}?config=TeX-AMS_HTML";
    </script>
    <script async src="{{asset('math_editor/js/tex-chtml.js')}}"></script>
    <script async src="{{asset('new_UI/js/expand_collapse.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.9/adapters/jquery.js"></script>
    <script>

        /*   $(document).click(function(e) {
               if (!$(e.target).is('.panel-body')) {
                   $('.collapse').collapse('hide');
               }
           });*/

        function deleteQuiz(quizId) {
            Swal.fire({
                title               :   "Are you sure?",
                text                :   "You will not be able to recover this!",
                type                :   "warning",
                showCancelButton    :   true,
                confirmButtonClass  :   "btn-danger",
                confirmButtonText   :   "Yes, delete it!",
                cancelButtonText    :   "No, cancel plx!",
                closeOnConfirm      :   false,
                closeOnCancel       :   false
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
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
                                Swal.fire("Deleted!", "Quiz has been deleted.", "success");
                                $('#singleQuiz'+quizId).remove();
                            }
                            else if (response.status==="cantDelete"){
                                Swal.fire("Error", "Question(s) Already Assigned for this Quiz :)", "error");
                            }
                            else if (response.status==="fail"){
                                Swal.fire("Error", "Error in deleting the Quiz :)", "error");
                            }
                            else if (response.status==="error"){
                                Swal.fire("Error", response.message+"+ :)", "error");
                            }
                            else{

                            }
                        },
                        error: function () {
                            Swal.fire("Error", "Error in deleting :)", "error");
                        }
                    });
                } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
                }
            });
        }

        function deleteQnDisPermanent(qnDisId,quizId) {

            Swal.fire({
                title               :   "Are you sure?",
                text                :   "You will not be able to recover this!",
                type                :   "warning",
                showCancelButton    :   true,
                confirmButtonClass  :   "btn-danger",
                confirmButtonText   :   "Yes, delete it!",
                cancelButtonText    :   "No, cancel plx!",
                closeOnConfirm      :   false,
                closeOnCancel       :   false
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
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
                                Swal.fire("Deleted!", "Question Distribution has been deleted.", "success");
                                $('#qnDis'+qnDisId).remove();
                            }
                            else if (response.status==="onlyOne"){
                                Swal.fire("Error", "One Distribution is required :)", "error");
                            }
                            else if (response.status==="QuestionAlreadySelected"){
                                Swal.fire("Error", "Question Already Selected for this Quiz :)", "error");
                            }
                            else {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        },
                        error: function () {
                            Swal.fire("Error", "Error in deleting :)", "error");
                        }
                    });
                } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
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
                    if(response.retrieveLectureTextDetail.type=="text") {
                        CKEDITOR.replace('editContentTextDescription');
                        $('#editContentTextTitle').val(response.retrieveLectureTextDetail.title);
                        $('#editContentTextDescription').val(response.retrieveLectureTextDetail.body);
                        $('#lmsEditLectureTextId').val(response.retrieveLectureTextDetail.id);
                    }
                    else if(response.retrieveLectureTextDetail.type=="link"){
                        $('#editContentLinkTitle').val(response.retrieveLectureTextDetail.title);
                        $('#editContentLinkDescription').val(response.retrieveLectureTextDetail.body);
                        $('#lmsEditLectureLinkId').val(response.retrieveLectureTextDetail.id);
                    }
                    else{}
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
            $('#lmsLectureIdLink').val(lecId);
            $('#lmsLectureIdDocument').val(lecId);
            $('#lmsLectureIdPresentation').val(lecId);
            $('#lmsLectureIdAudio').val(lecId);
            $('#lmsLectureIdVideo').val(lecId);
            $('#lmsLectureIdImage').val(lecId);
        }

        function deleteSection(secId) {
            var c = confirm('Do you want to delete ?');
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
            var c = confirm('Do you want to delete ?');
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
            //$('#editLectureDescription').ckeditor();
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
                    CKEDITOR.replace( 'editLectureDescription' );
                    $('#editLectureTitle').val(response.lectureDetail.title);
                    $('#editLectureDescription').val(response.lectureDetail.description);
                    $('#editLectureId').val(response.lectureDetail.id);
                    $('#LectureStartDateId').val(response.lectureDetail.id);
                    $('#LectureCompleteDateId').val(response.lectureDetail.id);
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
                    $('#editSectionStartDate').val(response.sectionDetail.schedule_start_date);
                    $('#editSectionEndDate').val(response.sectionDetail.schedule_end_date);
                    $('#StartDateId').val(response.sectionDetail.id);
                    $('#CompleteDateId').val(response.sectionDetail.id);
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

        $(function () {
            $('#lms-discussion').removeClass("active show");
            $('#lms-quiz').addClass("active show");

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
                    $('.negate').prop("hidden", false);
                    $("[name='negativeScoreNumerator']").prop("required", true);
                    $("[name='negativeScoreDenominator']").prop("required", true);

                    $('#negativeScoreNumerator').val(1);
                    $('#negativeScoreDenominator').val(4);
                }
                else if (check==0){
                    $('.negate').prop("hidden", true);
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
                }
                else if ($(this).attr("data-content") === 'quiz') {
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
