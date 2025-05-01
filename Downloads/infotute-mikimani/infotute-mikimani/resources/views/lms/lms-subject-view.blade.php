@extends('layouts.UI.master')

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

            !* Position the tooltip *!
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
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="{{$subjectImage->image_url}}" alt="image not available" style="height: 56px;width: 100px;align-self: center">
                            @can("lms-write")
                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <i class="fa fa-edit" data-toggle="modal" data-target="#imageModal"></i>
                                @endif
                            @endcan
                        </div>
                        <div class="col-md-4">
                            <h4 class="page-title">{{$checkSubject->name}} ({{$checkSubject->code}}) <span class="coreTag">{{$checkSubject->subject_type}}</span></h4>
                        </div>
                        <div class="col-md-4">
                            <ol class="breadcrumb float-right">
                                <li class="breadcrumb-item"><a href="#">LMS</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Subject View</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            @php $user_type =   Auth::user()->user_type;    @endphp
            @if($user_type=="teacher")
                <div class="row">
                    <div class="col-12">
                        <div class="row" style="float: right;padding-right: 15px;padding-bottom: 10px">
                            <a href="https://online.infotute.com/b/signin" target="_blank" class="btn btn-info" style="color: white">Online Class</a>
                        </div>
                    </div>
                </div>
            @else
                @php
                    $link = \App\Services\MyHelper::getSectionOnlineClassLink($secId,$session)
                @endphp

                @if($link != null)
                    <div class="row">
                        <div class="col-12">
                            <div class="row" style="float: right;padding-right: 15px;padding-bottom: 10px">
                                <a href="{{$link}}" target="_blank" class="btn btn-info" style="color: white">Online Class</a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="row">
                        <div class="col-12">
                            <div class="row" style="float: right;padding-right: 15px;padding-bottom: 10px">
                                <button class="btn btn-info">Online Class (Inactive)</button>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-4 col-sm-12">
                    @include("lms.lms_flip_class")
                </div>

                <div class="col-sm-6 col-xl-8">
                    <div class="card">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="m-b-20">
                                    <div class="card-body" style="padding: 0">
                                        <div id="basicwizard" class="border pt-0" style="border: 1px solid #dee2e6">
                                            <ul class="nav nav-tabs nav-justified">
                                                <li class="nav-item"><a href="#tab1" data-toggle="tab" class="nav-link font-bold  active show"><span class="navTabFont">Discussions</span></a></li>
                                                <li class="nav-item"><a href="#tab2" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Assignment</span></a></li>
                                                <li class="nav-item"><a href="#homework" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Homework</span></a></li>
                                                <li class="nav-item"><a href="#tab3" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Quiz</span></a></li>
                                                <li class="nav-item"><a href="#tab4" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Workshop</span></a></li>
                                                <li class="nav-item"><a href="#tabStudents" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Students</span></a></li>
                                                <li class="nav-item"><a href="{{route('question-bank',[$subjectDetails->subId,$class_id])}}" class="nav-link font-bold"><span class="navTabFont">Question Bank</span></a></li>
                                                {{--                                                <li class="nav-item"><a href="{{route('question-bank',[$subjectDetails->subId,$class_id])}}" class="nav-link font-bold"><span class="navTabFont">Online Class</span></a></li>--}}
                                            </ul>
                                            <div class="tab-content card-body mt-3 b-0 mb-0">
                                                <div class="tab-pane m-t-10 fade active show" id="tab1">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">Recent Activities</span>
                                                                </div>
                                                                <div class="col-6" style="float: right">
                                                            <span style="margin-bottom: 5px;float: right">
                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newPostModal">Add Post</button>
                                                           </span>
                                                                </div>
                                                            </div>

                                                            <div class="ms-body" id="postStart">
                                                                @foreach($retrieveLMSPost as $retrieveSingleLMSPost)
                                                                    <div id="singlePost{{$retrieveSingleLMSPost->id}}">
                                                                        <div class="action-header clearfix" style="margin-top: 2%">
                                                                            <div class="float-left hidden-xs d-flex" style="margin-left: 10px">
                                                                                @php $user  =   \App\Services\MyHelper::singleUserDetail($retrieveSingleLMSPost->posted_by_id,$retrieveSingleLMSPost->posted_by); @endphp
                                                                                @php $posted_by =  $retrieveSingleLMSPost->posted_by; @endphp
                                                                                @if($posted_by=='admin'||$posted_by==="super_admin")
                                                                                    <img src="{{asset('storage/male.jpg')}}" alt="" class="avatar avatar-md brround mr-2">
                                                                                @else

                                                                                    <img @if($user['photo']) src="{{$user['photo']}}" @endif alt="" class="avatar avatar-md brround mr-2">
                                                                                @endif

                                                                                <div class="align-items-center mt-2">
                                                                                    <span style="font-weight: bold">
                                                                                        @if($posted_by=='admin'||$posted_by==="super_admin")
                                                                                            {{$posted_by}}
                                                                                        @else
                                                                                            {{$user['first_name']}} {{$user['last_name']}} ({{$posted_by}})
                                                                                        @endif
                                                                                    </span>
                                                                                    <div style="color: #b5b5b5">
                                                                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                                                        @php
                                                                                            $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPost->created_at);
                                                                                            $past = $carbondate->diffForHumans();
                                                                                        @endphp
                                                                                        <span>{{$past}}</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <ul class="ah-actions actions align-items-center mt-3">
                                                                                <li>
                                                                                    <i class="fa fa-edit" data-toggle="modal" data-target="#modalEditPost" style="color: #0a94e3;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                                </li>
                                                                                <li>
                                                                                    <i class="fa fa-trash deletePost" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                                </li>
                                                                            </ul>

                                                                            <div style="margin-top: 55px;padding-left: 17px;padding-right: 17px;">
                                                                                <span style="display: block">
                                                                                    {{$retrieveSingleLMSPost->post_message}}
                                                                                </span>
                                                                                <span>
                                                                                    @if($retrieveSingleLMSPost->file_title<>null)
                                                                                        <a target="_blank" href="{{ URL::asset("/storage/LMS/Posts/$retrieveSingleLMSPost->file_title")}}">{{$retrieveSingleLMSPost->file_title}}</a>
                                                                                    @endif
                                                                                </span>
                                                                            </div>
                                                                            <div style="margin-top: 10px;padding-left: 17px;padding-right: 17px">
                                                                                <div style="border-top: #c1c1c1 solid 1px;padding-top: 10px;">
                                                                                    <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                                    <span>Like (0)</span>
                                                                                    &emsp;<i class="fa fa-comment" aria-hidden="true"></i>
                                                                                    @php $comment_count =   App\Services\MyHelper::getCountPostComment($retrieveSingleLMSPost->id) @endphp
                                                                                    <span>Comment (
                                                                                    <span id="comment{{$retrieveSingleLMSPost->id}}">{{$comment_count}}</span>
                                                                            )</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="vscroll @if($comment_count>0) h-250 @endif" >
                                                                            <div id="post{{$retrieveSingleLMSPost->id}}">
                                                                                @foreach($retrieveLMSPostComments as $retrieveSingleLMSPostComments)
                                                                                    @if($retrieveSingleLMSPostComments->post_id==$retrieveSingleLMSPost->id)
                                                                                        @php $user_comment  =   \App\Services\MyHelper::singleUserDetail($retrieveSingleLMSPostComments->commented_by_id,$retrieveSingleLMSPostComments->commented_by); @endphp
{{--                                                                                    {{dd($user_comment)}}--}}
                                                                                        @php $comment_commented_by =  $retrieveSingleLMSPostComments->commented_by; @endphp
                                                                                        <div class="message-feed media" style="background-color: white" id="singleComment{{$retrieveSingleLMSPostComments->id}}">
                                                                                            <div class="float-left pr-2">
                                                                                                @if($comment_commented_by=='admin'||$comment_commented_by=="super_admin")
                                                                                                    <img src="{{asset('storage/male.jpg')}}" alt="" class="avatar avatar-md brround mr-2">
                                                                                                @else
{{--                                                                                                    {{dd($retrieveSingleLMSPostComments->commented_by_id)}}--}}
                                                                                                    @if($user_comment['photo'])
                                                                                                        <img src="{{$user_comment['photo']}}" alt="" class="avatar avatar-md brround mr-2">
                                                                                                    @endif
                                                                                                @endif
                                                                                            </div>
                                                                                            <div class="media-body">
                                                                                                <div class="mf-content" style="border: 1px solid #ff685c">
                                                                                                    <div class="comment-head">

                                                                                                        @if($comment_commented_by=='admin'||$comment_commented_by=="super_admin")
                                                                                                            {{$comment_commented_by}}
                                                                                                        @else
                                                                                                            {{$user_comment['first_name']}} {{$user_comment['last_name']}} ({{$comment_commented_by}})
                                                                                                        @endif
                                                                                                    </div>
                                                                                                    <span>{{$retrieveSingleLMSPostComments->comment}}</span>
                                                                                                </div>
                                                                                                <small class="mf-date">
                                                                                                    <i class="fa fa-clock-o" style="color: #fbc02d"></i>
                                                                                                    @php
                                                                                                        $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPostComments->created_at);
                                                                                                        $past = $carbondate->diffForHumans();
                                                                                                    @endphp
                                                                                                    {{$past}}
                                                                                                    <i class="fa fa-trash deleteComment" data-comment="{{$retrieveSingleLMSPostComments->id}}" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                                                </small>
                                                                                            </div>
                                                                                        </div>

                                                                                    @endif
                                                                                @endforeach
                                                                            </div>


                                                                        </div>
                                                                    </div>
                                                                    <div class="msb-reply">
                                                                        <input type="text" class="form-control mycomment" placeholder="comment.." data-post="{{$retrieveSingleLMSPost->id}}">
                                                                        {{--<textarea placeholder="What's on your mind..."></textarea>--}}
                                                                        <button class="commentBtn"><i class="fa fa-paper-plane-o"></i></button>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab2">
                                                    <div id="assignmentDiv"  >
                                                        <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                                                            <div class="col-md-6">
                                                                <span style="margin-bottom: 5px">All Assignments</span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div align="right">
                                                            <span style="margin-bottom: 5px;float: right">
                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newAssignmentModal">Add Assignment</button>
                                                           </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @foreach($allLMSAssignment as $singleAssignment)
                                                            <div class="expanel expanel-default" id="singleAssignment{{$singleAssignment->id}}">
                                                                <div class="expanel-heading clearfix">
                                                                    <span>{!! $singleAssignment->title !!}</span>
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#assignment{{$singleAssignment->id}}" aria-expanded="false" aria-controls="collapse01"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash" onclick="deleteAssignment({{$singleAssignment->id}})" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="assignment{{$singleAssignment->id}}">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#assignmentGrading{{$singleAssignment->id}}">
                                                                                        Link Assessment
                                                                                    </button>
                                                                                <!-- The Modal -->
                                                                                    <div class="modal" id="assignmentGrading{{$singleAssignment->id}}" style="margin-top: 5%">
                                                                                        <div class="modal-dialog">
                                                                                            <div class="modal-content">
                                                                                                <form action="{{route('link-assignment-assessment')}}" method="post">
                                                                                                @csrf
                                                                                                    <div class="modal-header">
                                                                                                        <h4 class="modal-title">Link Assessment For Assignment</h4>
                                                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                                                    </div>
                                                                                                    <div class="modal-body">
                                                                                                        <div class="row">
                                                                                                            <div class="col-sm-12">
                                                                                                                <div class="form-group">
                                                                                                                    <label for="">Link Assessment</label>
                                                                                                                    <select name="assessment" id="" class="form-control myselect2" style="width: 100%">
                                                                                                                        <option value="" selected hidden>--select--</option>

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

                                                                                                                    </select>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="modal-footer">
                                                                                                        <input type="hidden" name="sid" value="{{$sid}}">
                                                                                                        <input type="hidden" name="assignment" value="{{$singleAssignment->id}}">
                                                                                                        <button type="submit" class="btn btn-primary">Save/Update</button>
                                                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                                    </div>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <a href="{{route('result-lms-assignment',[$singleAssignment->id,$secId])}}" class="btn btn-primary">Result</a>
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
                                                                           </span>
                                                                        </div>
                                                                    </div>
                                                                    <form action="{{route('update-assignment')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="assTitle">Title</label>
                                                                                    <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleAssignment->title}}">
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="assDescription">Description</label>
                                                                                    <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleAssignment->description}}</textarea>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    @if($singleAssignment->score==0)
                                                                                        <div style="margin-left: 1%">
                                                                                            <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                                                        </div>
                                                                                    @else
                                                                                        <div class="row" style="margin-left: 1%">
                                                                                            <div class="col-sm-12">
                                                                                                <div class="form-group">
                                                                                                    <label>Max Score</label>
                                                                                                    <input type="text" class="form-control numeric" name="score" value="{{$singleAssignment->score}}">
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>


                                                                            <div class="col-6">
                                                                                @if($singleAssignment->online_submit==1)
                                                                                    <div class="form-group">
                                                                                        <span style="font-weight: bold;font-size: 15px;display: block">Submit Type : Online</span>
                                                                                        <label for="assWordLimit">Word Limit</label>
                                                                                        <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{$singleAssignment->word_limit}}">
                                                                                    </div>
                                                                                @elseif($singleAssignment->file_upload==1)
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <span style="font-weight: bold;font-size: 15px">Submit Type : File Upload</span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="assFileSize">File Size (MB)</label>
                                                                                                <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{$singleAssignment->file_size}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="assMaxAttach">Max Attachment</label>
                                                                                                <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{$singleAssignment->max_attachment}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Available From</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleAssignment->available_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleAssignment->available_time}}" />

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Available Till</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleAssignment->due_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleAssignment->due_time}}" />
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label>
                                                                                        <input type="checkbox" @if($singleAssignment->enable_submit_after_due==1) checked @endif name="afterDueDate">
                                                                                        <span class="">Allow submit after due date</span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>


                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="" class="form-control-label">Attachment</label>
                                                                                    @php $sl=0; @endphp
                                                                                    @foreach($allLMSAssignmentAttachment as $singleAttachment)
                                                                                        @if($singleAttachment->assignment_id==$singleAssignment->id)
                                                                                            @php $sl++; @endphp
                                                                                            <a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12" align="right">
                                                                                <input type="hidden" name="assignmentId" value="{{$singleAssignment->id}}">
                                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        {{--@foreach($allLMSAssignment as $singleAssignment)
                                                            <div id="singleAssignment{{$singleAssignment->id}}" class="col-sm-12">
                                                                <div class="row" style="background: #80bdff;">
                                                                    <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse" data-target="#1assignment{{$singleAssignment->id}}" aria-expanded="true" aria-controls="studentDetails">
                                                                        <b>{!! $singleAssignment->title !!}</b>
                                                                    </div>
                                                                    <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                                                        <button style="padding:0px" class="btn btn-link"
                                                                                data-toggle="collapse"
                                                                                data-target="#1assignment{{$singleAssignment->id}}"
                                                                                aria-expanded="true" aria-controls="studentDetails">
                                                                            <i class="fas fa-cog" style="font-size: 15px"></i>
                                                                        </button>&nbsp;&nbsp;
                                                                        <i class="fa fa-trash" style="color: red;font-size: 13px" onclick="deleteAssignment({{$singleAssignment->id}})"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse card height-auto" id="1assignment{{$singleAssignment->id}}">
                                                                    <div class="card height-auto">
                                                                        <div class="card-body">
                                                                            <div align="right" style="margin-top: 1%">

                                                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#1assignmentGrading{{$singleAssignment->id}}">
                                                                                    Link Assessment
                                                                                </button>
                                                                                <!-- The Modal -->
                                                                                <div class="modal" id="1assignmentGrading{{$singleAssignment->id}}" style="margin-top: 5%">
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
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="rol-sm-12">
                                                                                                            <div class="form-group">
                                                                                                                <label for=""></label>
                                                                                                                <select name="assessment" id="" class="form-control select2" >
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
                                                                                <label for="">Attachment</label>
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
                                                            </div>
                                                            @endforeach--}}

                                                        <div class="modal fade" id="newAssignmentModal" style="margin-top: 3%" role="dialog">
                                                            <div class="modal-dialog modal-lg">
                                                                <!-- Modal content-->
                                                                <div class="modal-content">
                                                                    <form action="{{route('save-assignment')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">New Assignment</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="assTitle">Title</label>
                                                                                        <input id="assTitle" type="text" class="form-control" name="title" value="{{old('title')}}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Attachment</label>
                                                                                        <input type="file" name="file_attachment" class="form-control" value="">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="assDescription">Description</label>
                                                                                        <textarea name="description" id="assDescription" cols="30" rows="2" class="form-control">{{old('description')}}</textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" style="padding-top: 40px">
                                                                                    <div class="form-group">
                                                                                        <label for="">Score Based</label>
                                                                                        <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="assignment" checked data-title="yes" style="margin-left: 1%" value="yes">Yes
                                                                                        <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="assignment" data-title="no" style="margin-left: 1%" value="no">No
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="divScoreEnable">
                                                                                    <div class="form-group">
                                                                                        <label for="">Max Score</label>
                                                                                        <input type="text" name="scoretot" class="form-control numericData" placeholder="Max Score" value="{{old('scoretot')}}">
                                                                                        <div class="row" style="margin-left: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="">Grading</label>
                                                                                                    <select name="gradings" id="gradings" class="form-control gradingsAss">
                                                                                                        <option value="" selected hidden>--select--</option>
                                                                                                        <option value="grades">Grades</option>
                                                                                                        <option value="rubric">Rubric</option>
                                                                                                        <option value="percentage">Percentage</option>
                                                                                                        <option value="actual_point">Actual Point</option>
                                                                                                        <option value="manual_entry">Manual Entry</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6" style="padding-top: 8%">
                                                                                                <div class="form-group">
                                                                                                    <select name="grades" id="grades" class="form-control gradesAss allGradesAss" hidden>
                                                                                                        @foreach($allGrades as $singleGrade)
                                                                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Submit Type</label>
                                                                                        <input type="radio" class="clsSubmitType checkType" data-type="assignment" data-title="online" checked style="margin-left: 1%" name="assSubmitType" value="online">Online
                                                                                        <input type="radio" class="clsSubmitType checkType" data-type="assignment" data-title="file" style="margin-left: 1%" name="assSubmitType" value="file_upload">File Upload
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="assOnline">
                                                                                    <div >
                                                                                        <div class="form-group">
                                                                                            <label for="assWordLimit">Word Limit</label>
                                                                                            <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{old('assWordLimit')}}">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="assFileUpload" hidden>
                                                                                    <div>
                                                                                        <div class="form-group">
                                                                                            <label for="assFileSize">File Size (MB)</label>
                                                                                            <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{old('assFileSize')}}">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="assMaxAttach">Max Attachment</label>
                                                                                            <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{old('assMaxAttach')}}">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="fileType">Allowed File Type</label><br>
                                                                                            @foreach($allFileType as $singleFileType)
                                                                                                <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Available From</label>
                                                                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}" />
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}" />

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Due Date</label>
                                                                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}" />
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" style="padding-top: 5%">
                                                                                    <div class="form-group">
                                                                                        <label for="">Allow Submit After Due Date</label>
                                                                                        <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                                                            <input type="hidden" name="classId" value="{{$class_id}}">
                                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    {{--<div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">All Assignments</span>
                                                                </div>
                                                                <div class="col-6" style="float: right">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddAssignment">Add Assignment</button>
                                                                           </span>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">
                                                                    Assignment 1
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse01"
                                                                                aria-expanded="false" aria-controls="collapse01"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse01">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalLinkAsssessment">Link Assessment</button>
                                                                                         <a href="{{route('get-result-lms-attempt-assignment')}}" class="btn btn-primary">Result</a>
                                                                                         <a href="{{route('get-lms-attempt-assignment')}}" class="btn btn-primary">Attempt Assignment</a>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 2
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse02"
                                                                                aria-expanded="false" aria-controls="collapse02"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse02">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 3
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse03"
                                                                                aria-expanded="false" aria-controls="collapse03"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse03">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>--}}
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="homework">
                                                    <div id="assignmentDiv"  >
                                                        <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                                                            <div class="col-md-6">
                                                                <span style="margin-bottom: 5px">All Homework</span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div align="right">
                                                            <span style="margin-bottom: 5px;float: right">
                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newHomeworkModal">Add Homework</button>
                                                           </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @foreach($allLMSHomework as $singleAssignment)
                                                            <div class="expanel expanel-default" id="singleAssignment{{$singleAssignment->id}}">
                                                                <div class="expanel-heading clearfix">
                                                                    <span>{!! $singleAssignment->title !!}</span>
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#assignment{{$singleAssignment->id}}" aria-expanded="false" aria-controls="collapse01"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash" onclick="deleteAssignment({{$singleAssignment->id}})" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="assignment{{$singleAssignment->id}}">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                    <span style="margin-bottom: 5px;float: right">
                                                                         {{--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#assignmentGrading{{$singleAssignment->id}}">
                                                                                Link Assessment
                                                                            </button>--}}
                                                                         <!-- The Modal -->
                                                                             {{--<div class="modal" id="assignmentGrading{{$singleAssignment->id}}" style="margin-top: 5%">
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
                                                                                             <div class="modal-body">
                                                                                                 <div class="row">
                                                                                                     <div class="col-sm-12">
                                                                                                         <div class="form-group">
                                                                                                             <label for="">Link Assessment</label>
                                                                                                             <select name="assessment" id="" class="form-control myselect2" style="width: 100%">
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
                                                                             </div>--}}

                                                                            <a href="{{route('result-lms-assignment',[$singleAssignment->id,$secId])}}" class="btn btn-primary">Result</a>
                                                                            <a href="{{route('attempt-lms-assignment',$singleAssignment->id)}}" class="btn btn-primary">Attempt Homework</a>
                                                                            @if($singleAssignment->status=="live")
                                                                                 @if( \App\Services\MyHelper::checkAssignmentAttempt($singleAssignment->id)==1)
                                                                                     <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                 @else
                                                                                     <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" checked data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                 @endif
                                                                             @else
                                                                                 <input type="checkbox" id="quizStatus{{$singleAssignment->id}}" class="changeStatusAssignment" name="{{$singleAssignment->status}}" value="{{$singleAssignment->id}}" data-status="{{$singleAssignment->status}}" data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                             @endif
                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <form action="{{route('update-assignment')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="assTitle">Title</label>
                                                                                    <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleAssignment->title}}">
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="assDescription">Description</label>
                                                                                    <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleAssignment->description}}</textarea>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    @if($singleAssignment->score==0)
                                                                                        <div style="margin-left: 1%">
                                                                                            <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                                                        </div>
                                                                                    @else
                                                                                        <div class="row" style="margin-left: 1%">
                                                                                            <div class="col-sm-12">
                                                                                                <div class="form-group">
                                                                                                    <label>Max Score</label>
                                                                                                    <input type="text" class="form-control numeric" name="score" value="{{$singleAssignment->score}}">
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>


                                                                            <div class="col-6">
                                                                                @if($singleAssignment->online_submit==1)
                                                                                    <div class="form-group">
                                                                                        <span style="font-weight: bold;font-size: 15px;display: block">Submit Type : Online</span>
                                                                                        <label for="assWordLimit">Word Limit</label>
                                                                                        <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{$singleAssignment->word_limit}}">
                                                                                    </div>
                                                                                @elseif($singleAssignment->file_upload==1)
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <span style="font-weight: bold;font-size: 15px">Submit Type : File Upload</span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="assFileSize">File Size (MB)</label>
                                                                                                <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{$singleAssignment->file_size}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="assMaxAttach">Max Attachment</label>
                                                                                                <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{$singleAssignment->max_attachment}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Available From</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleAssignment->available_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleAssignment->available_time}}" />

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Available Till</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleAssignment->due_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleAssignment->due_time}}" />
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label>
                                                                                        <input type="checkbox" @if($singleAssignment->enable_submit_after_due==1) checked @endif name="afterDueDate">
                                                                                        <span class="">Allow submit after due date</span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>


                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="" class="form-control-label">Attachment</label>
                                                                                    @php $sl=0; @endphp
                                                                                    @foreach($allLMSAssignmentAttachment as $singleAttachment)
                                                                                        @if($singleAttachment->assignment_id==$singleAssignment->id)
                                                                                            @php $sl++; @endphp
                                                                                            <a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12" align="right">
                                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        {{--@foreach($allLMSAssignment as $singleAssignment)
                                                            <div id="singleAssignment{{$singleAssignment->id}}" class="col-sm-12">
                                                                <div class="row" style="background: #80bdff;">
                                                                    <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse" data-target="#1assignment{{$singleAssignment->id}}" aria-expanded="true" aria-controls="studentDetails">
                                                                        <b>{!! $singleAssignment->title !!}</b>
                                                                    </div>
                                                                    <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                                                        <button style="padding:0px" class="btn btn-link"
                                                                                data-toggle="collapse"
                                                                                data-target="#1assignment{{$singleAssignment->id}}"
                                                                                aria-expanded="true" aria-controls="studentDetails">
                                                                            <i class="fas fa-cog" style="font-size: 15px"></i>
                                                                        </button>&nbsp;&nbsp;
                                                                        <i class="fa fa-trash" style="color: red;font-size: 13px" onclick="deleteAssignment({{$singleAssignment->id}})"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse card height-auto" id="1assignment{{$singleAssignment->id}}">
                                                                    <div class="card height-auto">
                                                                        <div class="card-body">
                                                                            <div align="right" style="margin-top: 1%">

                                                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#1assignmentGrading{{$singleAssignment->id}}">
                                                                                    Link Assessment
                                                                                </button>
                                                                                <!-- The Modal -->
                                                                                <div class="modal" id="1assignmentGrading{{$singleAssignment->id}}" style="margin-top: 5%">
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
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="rol-sm-12">
                                                                                                            <div class="form-group">
                                                                                                                <label for=""></label>
                                                                                                                <select name="assessment" id="" class="form-control select2" >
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
                                                                                <label for="">Attachment</label>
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
                                                            </div>
                                                            @endforeach--}}

                                                        <div class="modal fade" id="newHomeworkModal" style="margin-top: 3%" role="dialog">
                                                            <div class="modal-dialog modal-lg">
                                                                <!-- Modal content-->
                                                                <div class="modal-content">
                                                                    <form action="{{route('save-assignment')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">New Homework</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="assTitle">Title</label>
                                                                                        <input id="assTitle" type="text" class="form-control" name="title" value="{{old('title')}}">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Attachment</label>
                                                                                        <input type="file" name="file_attachment" class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="assDescription">Description</label>
                                                                                        <textarea name="description" id="assDescription" cols="30" rows="2" class="form-control">{{old('description')}}</textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" style="padding-top: 40px">
                                                                                    <div class="form-group">
                                                                                        <label for="">Score Based</label>
                                                                                        <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="homework" checked data-title="yes" style="margin-left: 1%" value="yes">Yes
                                                                                        <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="homework" data-title="no" style="margin-left: 1%" value="no">No
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="divScoreEnableHomework">
                                                                                    <div class="form-group">
                                                                                        <label for="">Max Score</label>
                                                                                        <input type="text" name="scoretot" class="form-control numericData" placeholder="Max Score" value="{{old('scoretot')}}">
                                                                                        <div class="row" style="margin-left: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="">Grading</label>
                                                                                                    <select name="gradings" id="gradings" class="form-control gradingsAss">
                                                                                                        <option value="" selected hidden>--select--</option>
                                                                                                        <option value="grades">Grades</option>
                                                                                                        <option value="rubric">Rubric</option>
                                                                                                        <option value="percentage">Percentage</option>
                                                                                                        <option value="actual_point">Actual Point</option>
                                                                                                        <option value="manual_entry">Manual Entry</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6" style="padding-top: 8%">
                                                                                                <div class="form-group">
                                                                                                    <select name="grades" id="grades" class="form-control gradesAss allGradesAss" hidden>
                                                                                                        @foreach($allGrades as $singleGrade)
                                                                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Submit Type</label>
                                                                                        <input type="radio" class="clsSubmitType checkType" data-type="homework" data-title="online" checked style="margin-left: 1%" name="assSubmitType" value="online">Online
                                                                                        <input type="radio" class="clsSubmitType checkType" data-type="homework" data-title="file" style="margin-left: 1%" name="assSubmitType" value="file_upload">File Upload
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="homeOnline">
                                                                                    <div >
                                                                                        <div class="form-group">
                                                                                            <label for="assWordLimit">Word Limit</label>
                                                                                            <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{old('assWordLimit')}}">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="homeFileUpload" hidden>
                                                                                    <div>
                                                                                        <div class="form-group">
                                                                                            <label for="assFileSize">File Size (MB)</label>
                                                                                            <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{old('assFileSize')}}">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="assMaxAttach">Max Attachment</label>
                                                                                            <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{old('assMaxAttach')}}">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="fileType">Allowed File Type</label><br>
                                                                                            @foreach($allFileType as $singleFileType)
                                                                                                <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Available From</label>
                                                                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}" />
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}" />

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Due Date</label>
                                                                                        <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}" />
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" style="padding-top: 5%">
                                                                                    <div class="form-group">
                                                                                        <label for="">Allow Submit After Due Date</label>
                                                                                        <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                                                            <input type="hidden" name="classId" value="{{$class_id}}">
                                                                            <input type="hidden" name="type" value="homework">
                                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    {{--<div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">All Assignments</span>
                                                                </div>
                                                                <div class="col-6" style="float: right">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddAssignment">Add Assignment</button>
                                                                           </span>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">
                                                                    Assignment 1
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse01"
                                                                                aria-expanded="false" aria-controls="collapse01"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse01">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalLinkAsssessment">Link Assessment</button>
                                                                                         <a href="{{route('get-result-lms-attempt-assignment')}}" class="btn btn-primary">Result</a>
                                                                                         <a href="{{route('get-lms-attempt-assignment')}}" class="btn btn-primary">Attempt Assignment</a>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 2
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse02"
                                                                                aria-expanded="false" aria-controls="collapse02"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse02">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 3
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse03"
                                                                                aria-expanded="false" aria-controls="collapse03"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse03">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>--}}
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab3">
                                                    <div id="quizDiv">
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
                                                            <div class="expanel expanel-default" id="singleQuiz{{$singleQuiz->id}}">
                                                                <div class="expanel-heading clearfix">
                                                                    <span>{!!$singleQuiz->quizTitle!!}</span>
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#1quiz{{$singleQuiz->id}}"
                                                                                aria-expanded="false" aria-controls="1quiz{{$singleQuiz->id}}"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash" onclick="deleteQuiz('{{$singleQuiz->id}}')" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse vscroll h-500" id="1quiz{{$singleQuiz->id}}">

                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                <span style="margin-bottom: 5px;float: right">

                                                                            @php $editEnable=1; @endphp
                                                                                    @if (App\Services\MyHelper::checkQuizQnGenerated($singleQuiz->id)==1)
                                                                                        @php $editEnable=0; @endphp
                                                                                    @endif
                                                                                    @if($editEnable==1)
                                                                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#quizGrading{{$singleQuiz->id}}">Link Assessment</button>
                                                                                        <!-- The Modal -->
                                                                                        <div class="modal" id="quizGrading{{$singleQuiz->id}}" style="margin-top: 5%">
                                                                                    <div class="modal-dialog">
                                                                                        <div class="modal-content">
                                                                                            <form action="{{route('link-quiz-assessment')}}" method="post" id="form
                                                                                            QuizGrading{{$singleQuiz->id}}">
                                                                                            @csrf
                                                                                                <div class="modal-header">
                                                                                                    <h4 class="modal-title">Link Assessment</h4>
                                                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-md-12">
                                                                                                            <div class="form-group">
                                                                                                                <label>Assessment</label>
                                                                                                                <select name="assessment" id="" class="form-control">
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
                                                                                                <div class="modal-footer">
                                                                                                    <input type="hidden" name="sid" value="{{$sid}}">
                                                                                                    <input type="hidden" name="quiz" value="{{$singleQuiz->id}}">
                                                                                                    <button type="submit" class="btn btn-primary">Save/Update</button>
                                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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

                                                                                    @if (App\Services\MyHelper::checkQuizAttempt($singleQuiz->id)==1)
                                                                                        <a href="{{route('quiz-result',$singleQuiz->id)}}">
                                                                                     <span class="btn btn-primary">
                                                                                          Results
                                                                                     </span>
                                                                                </a>
                                                                                    @endif
                                                                             <a href="{{route('generate-random-question',$singleQuiz->id)}}" class="btn btn-primary">Generate Random Question</a>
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
                                                                       </span>
                                                                        </div>
                                                                    </div>
                                                                    <form action="{{route('update-quiz')}}" method="post">
                                                                        @csrf
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Title</label>
                                                                                    <input type="text" name="quizTitle" id="quizTitle" class="form-control" value="{{$singleQuiz->quizTitle}}" required placeholder="Title">
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Description</label>
                                                                                    <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="2" required placeholder="Description">{{$singleQuiz->quizDescription}}</textarea>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Available From</label>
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
                                                                                    <label for="">Available Till</label>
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

                                                                            <div class="col-6">
                                                                                <label for="editScoreBased">Score Based</label>&nbsp;&nbsp;
                                                                                <select name="editScoreBased" id="editScoreBased" class="classScoreBased" data-quiz="{{$singleQuiz->id}}">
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
                                                                                                        <label for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                                                                        <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" value="{{$singleQuiz->total_score}}" required="required">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-sm-6">
                                                                                                    <div class="form-group">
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
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-sm-6">
                                                                                                    <div class="form-group">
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
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-sm-6 negate{{$singleQuiz->id}}" @if($singleQuiz->negative_score==0) hidden @endif>
                                                                                                    <div class="form-group">
                                                                                                        <label for="" class="negate">-ve Score</label>&nbsp;&nbsp;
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
                                                                                                        <label for="totalScore">Total Score</label>
                                                                                                        <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" required="required">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div class="form-group">
                                                                                                        <label for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                                                                        <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}">>
                                                                                                            <option value="1">Yes</option>
                                                                                                            <option value="0">No</option>
                                                                                                        </select>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6 negate{{$singleQuiz->id}}">
                                                                                                    <div class="form-group">
                                                                                                        <label for="negativeScore" class="negate">Negative Score</label>&nbsp;&nbsp;
                                                                                                        <input type="text" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required>/
                                                                                                        <input type="text" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-label">Question category</label>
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
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-12">
                                                                                <label for="">Question Types</label>&nbsp;&nbsp;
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
                                                                                    <span class="btn btn-primary editAddNewQuestionType" data-quiz="{{$singleQuiz->id}}">New Question Type</span>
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
                                                    @endforeach
                                                    {{--@foreach($allQuiz as $singleQuiz)
                                                        <div id="singleQuiz{{$singleQuiz->id}}" class="col-sm-12">
                                                            <div class="row" style="background: #80bdff;">
                                                                <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse" data-target="#quiz{{$singleQuiz->id}}" aria-expanded="true" aria-controls="studentDetails">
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
                                                                        <br><div align="right"><button type="submit" class="btn btn-primary">Update</button></div>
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
                                                                        <br><div align="right"><button type="submit" class="btn btn-primary">Update</button></div>

                                                                    @endif

                                                                </form>

                                                            </div>
                                                            <br>

                                                        </div>
                                                    @endforeach--}}

                                                    <!-- New Quiz Modal -->
                                                        <div class="modal fade" id="newQuizModal" role="dialog">
                                                            <div class="modal-dialog modal-lg">
                                                                <!-- Modal content-->
                                                                <div class="modal-content">
                                                                    <form action="{{route('save-new-quiz')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">New Quiz</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="quizTitle">Title</label>
                                                                                        <input type="text" name="quizTitle" id="quizTitle" class="form-control" required placeholder="Title">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="quizDescription">Description</label>
                                                                                        <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="2" required placeholder="Description"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Available From</label>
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
                                                                                        <label for="">Available Till</label>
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
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="scoreBased">Score Based</label>&nbsp;&nbsp;
                                                                                        <select name="scoreBased" id="scoreBased">
                                                                                            <option value="1">Yes</option>
                                                                                            <option value="0">No</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6" id="scoreBasedTrue">
                                                                                    <div class="form-group">
                                                                                        <div class="row" style="margin-left: 1%">
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="scoreBased">Grading</label>
                                                                                                    <select name="gradings" id="gradings" class="form-control gradings">
                                                                                                        <option value="" selected hidden>--select--</option>
                                                                                                        <option value="grades">Grades</option>
                                                                                                        <option value="rubric">Rubric</option>
                                                                                                        <option value="percentage">Percentage</option>
                                                                                                        <option value="actual_point">Actual Point</option>
                                                                                                        <option value="manual_entry">Manual Entry</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6" style="padding-top:8%">
                                                                                                <div class="form-group">
                                                                                                    <select name="grades" id="grades" class="form-control grades allGrades" hidden>
                                                                                                        @foreach($allGrades as $singleGrade)
                                                                                                            <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="totalScore">Total Score</label>
                                                                                                    <input type="text" name="totalScore" id="totalScore" class="form-control numericData" required="required" value="1">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6" style="padding-top: 8%">
                                                                                                <div class="form-group">
                                                                                                    <label for="partialScore">Partial Score</label>
                                                                                                    <select name="partialScore" id="partialScore">
                                                                                                        <option value="1">Yes</option>
                                                                                                        <option value="0">No</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="negativeMarking">Negative Based</label>
                                                                                                    <select name="negativeMarking" id="negativeMarking">
                                                                                                        <option value="1">Yes</option>
                                                                                                        <option value="0">No</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6 negate">
                                                                                                <div class="form-group">
                                                                                                    <label for="" >-ve Score</label>&nbsp;&nbsp;
                                                                                                    <input type="text" name="negativeScoreNumerator" value="1" id="negativeScoreNumerator" size="1" class="numericData" required>/
                                                                                                    <input type="text" name="negativeScoreDenominator" value="4" id="negativeScoreDenominator" size="1" class="numericData" required>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <div class="form-group">
                                                                                        <label for="questionCategory">Question Category</label><br>
                                                                                        <select name="questionCategory[]" class="form-control classQuestionCat" multiple="multiple" id="questionCategory" required style="width: 100%">
                                                                                            @foreach($allCategories as $singleCategory)
                                                                                                <option value="{{$singleCategory->id}}">{{$singleCategory->title}}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <div class="form-group">
                                                                                        <label for="">Question Types</label>&nbsp;&nbsp;&nbsp;
                                                                                        {{--<i class="fa fa-info-circle tooltip2" style="color: blue">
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
                                                                                        </i>--}}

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
                                                                                </div>

                                                                            </div>


                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                                                            <input type="hidden" name="classId" value="{{$class_id}}">
                                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{--<div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">All Quizzes</span>
                                                                </div>
                                                                <div class="col-6" style="float: right">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddQuiz">Add Quiz</button>
                                                                           </span>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">
                                                                    Quiz 1
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#quizcollapse01"
                                                                                aria-expanded="false" aria-controls="quizcollapse01"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse vscroll h-250" id="quizcollapse01">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalLinkAsssessmentQuiz">Link Assessment</button>
                                                                                         <a href="{{route('get-result-lms-quiz-list')}}" class="btn btn-primary">Result</a>
                                                                                         <a href="{{route('get-generate-random-question')}}" class="btn btn-primary">Generate Random Question</a>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available Till</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Score Based</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Assessment : assess quiz</label>
                                                                                --}}{{--<input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture"> Grade Type : percentage</label>
                                                                                    --}}{{--<input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                                </div>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> demo grade 5</label>
                                                                                --}}{{--<input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Total Score</label>
                                                                                <input type="text" class="form-control" name="score" id="score">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Negative Based</label>
                                                                                <input type="text" class="form-control" name="nbasd" id="score">
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Partial Score</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="row">
                                                                                <div class="col-4">
                                                                                    Negative Score
                                                                                </div>
                                                                                <div class="col-3">
                                                                                    <input class="form-control" name="first">
                                                                                </div>
                                                                                <div class="col-1">/</div>
                                                                                <div class="col-3">
                                                                                    <input class="form-control" name="first">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-label">Question category</label>
                                                                                <select class="form-control select2" multiple style="width: 371px">
                                                                                    <option value="Firefox">Firefox</option>
                                                                                    <option value="Chrome selected">Chrome</option>
                                                                                    <option value="Safari">Safari</option>
                                                                                    <option selected value="Opera">Opera</option>
                                                                                    <option value="Internet Explorer">Internet Explorer</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <label for="">Question Types</label>&nbsp;&nbsp;
                                                                            <i class="fa fa-info-circle tooltip2">
                                                                                  <span class="tooltiptext2">
    --}}{{--                                                                              @foreach($allCategories as $singleCategory)--}}{{--
                                                                                      --}}{{--                                                                                      <span style="font-weight: bold;font-size: 15px">category title</span>--}}{{--
                                                                                      --}}{{--                                                                                      <table class="table table-bordered table-striped table-condensed">--}}{{--
                                                                                      --}}{{--                                                                                          <th>Mark</th>--}}{{--
                                                                                      --}}{{--                                                                                          <th>No of Question</th>--}}{{--
                                                                                      --}}{{--                                                                @foreach($categoryMarkCount as $singleCategoryMarkCount)--}}{{--
                                                                                      --}}{{--                                                                    @if($singleCategoryMarkCount->catId==$singleCategory->id)--}}{{--
                                                                                      --}}{{--                                                                        <tr>--}}{{--
                                                                                      --}}{{--                                                                        <td>mark</td>--}}{{--
                                                                                      --}}{{--                                                                        <td>tomark</td>--}}{{--
                                                                                      --}}{{--                                                                    </tr>--}}{{--
                                                                                      --}}{{--                                                                    @endif--}}{{--
                                                                                      --}}{{--                                                                @endforeach--}}{{--
                                                                                      --}}{{--                                                        </table>--}}{{--
                                                                                      --}}{{--                                                        @endforeach--}}{{--
                                                        </span>
                                                                            </i>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="table-responsive">
                                                                                <table id="example" class="table table-striped table-bordered w-100">
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th class="wd-15p">Mark</th>
                                                                                        <th class="wd-15p">No of Question</th>
                                                                                        <th class="wd-20p">Select No of Question</th>
                                                                                        <th class="wd-15p">Actions</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>2</td>
                                                                                        <td>3</td>
                                                                                        <td align="center">
                                                                                            <i class="fa fa-trash" aria-hidden="true" style="color: red"></i>
                                                                                        </td>
                                                                                    </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                            <div align="right" style="padding-top: 10px;padding-bottom: 10px">
                                                                                <button type="button" class="btn btn-primary">New question type</button>
                                                                            </div>


                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 2
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse02"
                                                                                aria-expanded="false" aria-controls="collapse02"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse02">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 3
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse03"
                                                                                aria-expanded="false" aria-controls="collapse03"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse03">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>--}}
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab4">
                                                    <div id="workshopDiv">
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
                                                            <div class="expanel expanel-default" id="singleWork{{$singleWork->id}}">
                                                                <div class="expanel-heading clearfix">
                                                                    <span>{!! $singleWork->title !!}</span>
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#1work{{$singleWork->id}}" aria-expanded="false" aria-controls="workshop"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash" onclick="deleteWorkshop({{$singleWork->id}})" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse vscroll h-500" id="1work{{$singleWork->id}}">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#workGrading{{$singleWork->id}}">
                                                                            Link Assessment
                                                                        </button>
                                                                                <!-- The Modal -->
                                                                                <div class="modal" id="workGrading{{$singleWork->id}}" style="margin-top: 5%">
                                                                                    <div class="modal-dialog">
                                                                                        <div class="modal-content">
                                                                                            <form action="{{route('link-workshop-assessment')}}" method="post">
                                                                                            @csrf
                                                                                                <div class="modal-header">
                                                                                                    <h4 class="modal-title">Link Assessment</h4>
                                                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <label>Assessment</label>
                                                                                                            <select name="assessment" id="" class="form-control">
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
                                                                                                <div class="modal-footer">
                                                                                                    <input type="hidden" name="sid" value="{{$sid}}">
                                                                                                    <input type="hidden" name="workshop" value="{{$singleWork->id}}">
                                                                                                    <button type="submit" class="btn btn-primary">Save/Update</button>
                                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                                                                           </span>
                                                                        </div>
                                                                    </div>
                                                                    <form action="{{route('update-workshop')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Title</label>
                                                                                    <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleWork->title}}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Description</label>
                                                                                    <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleWork->description}}</textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    @if($singleWork->score==0)
                                                                                        <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                                                    @else
                                                                                        <label class="form-control-label" for="lecture">Max Score</label>
                                                                                        <input type="text" class="form-control numeric" name="score" value="{{$singleWork->score}}">
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Attachment</label>
                                                                                    @php $sl=0; @endphp
                                                                                    @foreach($allLMSWorkshopAttachment as $singleAttachment)
                                                                                        @if($singleAttachment->workshop_id==$singleWork->id)
                                                                                            @php $sl++; @endphp
                                                                                            <a target="_blank" href="{{url('storage/LMS/Workshop/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            @if($singleWork->online_submit==1)
                                                                                <div class="col-6">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <label class="">Submit Type : Online</label>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="">Word Limit</label>
                                                                                                <input type="text" id="wordLimit" name="wordLimit" class="form-control numericData" value="{{$singleWork->word_limit}}">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                            @if($singleWork->file_upload==1)
                                                                                <div class="col-6">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="">Submit Type : File Upload</label>

                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="maxAttach">Max Attachment</label>
                                                                                                <input type="text" id="maxAttach" name="maxAttach" class="form-control numericData" value="{{$singleWork->max_attachment}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="" for="fileSize">File Size (MB)</label>
                                                                                                <input type="text" id="fileSize" name="fileSize" class="form-control numericData" value="{{$singleWork->file_size}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label for="fileType">Allowed File Type</label><br>
                                                                                                @foreach($allFileType as $singleFileType)
                                                                                                    @php $selected=0; @endphp
                                                                                                    @foreach($allLMSWorkshopFileType as $oneFileType)
                                                                                                        @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->workshop_id==$singleWork->id))
                                                                                                            @php $selected=1; @endphp
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                    <input type="checkbox" @if($selected==1) checked @endif name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Available From</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleWork->available_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleWork->available_time}}" />

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Available Till</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleWork->due_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleWork->due_time}}" />
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <label>
                                                                                    <span>Allow Submit After Due Date</span>
                                                                                    <input type="checkbox" @if($singleWork->enable_submit_after_due==1) checked @endif name="afterDueDate">
                                                                                </label>
                                                                            </div>
                                                                        </div>


                                                                        <div class="row">
                                                                            <div class="col-12" align="right">
                                                                                <input type="hidden" name="workshopId" value="{{$singleWork->id}}">
                                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        {{--@foreach($allLMSWorkshop as $singleWork)
                                                            <div id="singleWork{{$singleWork->id}}" class="col-sm-12">
                                                                <div class="row" style="background: #80bdff;">
                                                                    <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse" data-target="#work{{$singleWork->id}}" aria-expanded="true" aria-controls="studentDetails">
                                                                        <b>{!! $singleWork->title !!}</b>
                                                                    </div>
                                                                    <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                                                        <button style="padding:0px" class="btn btn-link" data-toggle="collapse" data-target="#work{{$singleWork->id}}" aria-expanded="true" aria-controls="studentDetails">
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
                                                            </div>
                                                        @endforeach--}}
                                                    </div>
                                                    {{--<div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">All Workshop(s)</span>
                                                                </div>
                                                                <div class="col-6" style="float: right">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                               <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddWorkshop">Add Workshop</button>
                                                                           </span>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">
                                                                    Workshop 1
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#workshopcollapse01"
                                                                                aria-expanded="false" aria-controls="quizcollapse01"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse vscroll h-250" id="workshopcollapse01">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalLinkAsssessmentWorkshop">Link Assessment</button>
                                                                                         <a href="{{route('get-result-attempt-workshop-list')}}" class="btn btn-primary">Result</a>
                                                                                         <a href="{{route('get-attempt-workshop')}}" class="btn btn-primary">Attempt Workshop</a>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Attachment</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Submit Type : Online</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input class="form-control" name="limit" type="text">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Submit Type : File Upload</label>
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">File Size</label>
                                                                                <input class="form-control" name="limit" type="text">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Attachment</label>
                                                                                <input class="form-control" name="limit" type="text">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="row">
                                                                                <div class="col-12">
                                                                                    <div class="form-group">
                                                                                        <label class="form-control-label" for="description">Allowed file type</label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="custom-control custom-checkbox">
                                                                                        <input type="checkbox" class="custom-control-input" id="courseScore" name="courseScore" value="1" checked>
                                                                                        <span class="custom-control-label">csv</span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="custom-control custom-checkbox">
                                                                                        <input type="checkbox" class="custom-control-input" id="courseScore" name="courseScore" value="1" checked>
                                                                                        <span class="custom-control-label">dat</span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="custom-control custom-checkbox">
                                                                                        <input type="checkbox" class="custom-control-input" id="courseScore" name="courseScore" value="1" checked>
                                                                                        <span class="custom-control-label">docx</span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="custom-control custom-checkbox">
                                                                                        <input type="checkbox" class="custom-control-input" id="courseScore" name="courseScore" value="1" checked>
                                                                                        <span class="custom-control-label">pdf</span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="custom-control custom-checkbox">
                                                                                        <input type="checkbox" class="custom-control-input" id="courseScore" name="courseScore" value="1" checked>
                                                                                        <span class="custom-control-label">pptx</span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>


                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available Till</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow Submit After Due Date</span>
                                                                            </label>
                                                                        </div>
                                                                    </div>


                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 2
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse02"
                                                                                aria-expanded="false" aria-controls="collapse02"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse02">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="expanel expanel-default">
                                                                <div class="expanel-heading clearfix">Assignment 3
                                                                    <div class="float-right">
                                                                        <button class="btn btn-sm btn-info" type="button" data-toggle="collapse" data-target="#collapse03"
                                                                                aria-expanded="false" aria-controls="collapse03"><i class="fa fa-bars"></i></button>
                                                                        <i class="fa fa-trash tooltip--triangle" data-tooltip="delete" aria-hidden="true" style="font-size: 19px;padding-left: 8px;color: red;"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="collapse03">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                                    <span style="margin-bottom: 5px;float: right">
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Link Assessment</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Result</button>
                                                                                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddPost">Attempt Assignment</button>
                                                                                         <button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                                                            <div class="handle"></div>
                                                                                         </button>
                                                                                   </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Title</label>
                                                                                <input type="text" class="form-control" name="title" id="title">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Description</label>
                                                                                <textarea type="text" class="form-control" name="description" id="description"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Max Score</label>
                                                                                <input type="text" class="form-control" name="maxScore" id="max">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Word Limit</label>
                                                                                <input type="text" class="form-control" name="wordLimit" id="word">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                                <input type="text" class="form-control" name="avaFrom" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="avaTo" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture">Due Date</label>
                                                                                <input type="text" class="form-control datepicker" name="dueDate" id="avaFrom">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture" style="margin-top: 14px"></label>
                                                                                <input type="text" class="form-control" name="dueDate" id="avaTo">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="custom-control custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input" name="courseCheckbox" value="1">
                                                                                <span class="custom-control-label">Allow submit after due date</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Submit Type : Online</label>
                                                                                --}}{{--                                                                                    <input type="text" class="form-control" name="dueDate" id="avaTo">--}}{{--
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="form-control-label" for="lecture"> Attachment </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12" align="right">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>--}}
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tabStudents">

                                                    @foreach($myClassSections as $sinSection)
                                                        <div class="expanel">
                                                            <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">{{$sinSection->name}}
                                                                <div class="float-right">
                                                                    <button class="btn btn-sm btn-primary" type="button" data-toggle="collapse" data-target="#section{{$sinSection->id}}" aria-expanded="false" aria-controls="collapse01"><i class="fa fa-bars"></i></button>
                                                                </div>
                                                            </div>

                                                            <div class="expanel-body collapse" id="section{{$sinSection->id}}">
                                                                <div class="card-body">
                                                                    <div class="panel-group1" id="accordion1">
                                                                        <div class="table-responsive">
                                                                            <table id="tblCategory" class="table table-bordered w-100 data-table">
                                                                                <thead>
                                                                                <tr>
                                                                                    <th class="wd-15p">Sl No</th>
                                                                                    <th class="wd-15p">Name</th>
                                                                                    <th class="wd-20p">Unique ID</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                @php $sl=0; @endphp
                                                                                @foreach($sinSection->students as $singStud)
                                                                                    <tr>
                                                                                        <td>{{++$sl}}</td>
                                                                                        <td>{{$singStud['first_name']}} {{$singStud['last_name']}}</td>
                                                                                        <td>{{\App\Services\MyHelper::retrieveUniqueId("student",$singStud['id'])}}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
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

                    {{--<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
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
                                            <br><div align="right"><button type="submit" class="btn btn-primary">Update</button></div>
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
                                            <br><div align="right"><button type="submit" class="btn btn-primary">Update</button></div>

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
    <div id="assignmentDiv" hidden>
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


                    </div>--}}

                </div>
            </div>

            <!-- New Post Modal -->
            <div class="modal fade" id="newPostModal" role="dialog">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <form action="{{route('save-new-post')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h4 class="modal-title">Share Post</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label class="form-control-label" for="lecture">Share whats's on your mind</label>
                                    <textarea class="form-control" name="postMessage" id="" cols="30" rows="3" required placeholder="Share what's in your mind"></textarea>
                                </div>
                                <div class="form-group">
                                    <input type="file" class="form-control" name="postFile" value="0">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                <input type="hidden" name="classId" value="{{$class_id}}">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @can("lms-write")
                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <!-- new workshop Modal -->
                    <div class="modal fade" id="newWorkshopModal" style="margin-top: 3%" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <form action="{{route('save-workshop')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">New Workshop</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="workTitle">Title</label>
                                                    <input id="workTitle" type="text" class="form-control" name="title" value="{{old('title')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="workDescription">Description</label>
                                                    <textarea name="description" id="workDescription" cols="30" rows="2" class="form-control">{{old('description')}}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Attachment</label>
                                                    <input type="file" name="file_attachment" class="form-control" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-6" style="padding-top: 4%">
                                                <div class="form-group">
                                                    <label for="">Score Based</label>
                                                    <input type="radio" name="scoreBased" class="checkScoreEnable" checked data-type="workshop" data-title="yes" style="margin-left: 1%" value="yes">Yes
                                                    <input type="radio" name="scoreBased" class="checkScoreEnable" data-type="workshop" data-title="no" style="margin-left: 1%" value="no">No
                                                </div>
                                            </div>
                                            <div class="col-md-6 divScoreEnable" id="divScoreEnableWorkshop">
                                                <div class="form-group">
                                                    <label for="">Score</label>
                                                    <input type="text" name="score" class="form-control numericData" placeholder="Max Score" value="{{old('score')}}">

                                                    <div class="row" style="margin-left: 1%">
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="">Grading</label>
                                                                <select name="gradings" id="gradings" class="form-control gradingsWork">
                                                                    <option value="" selected hidden>--select--</option>
                                                                    <option value="grades">Grades</option>
                                                                    <option value="rubric">Rubric</option>
                                                                    <option value="percentage">Percentage</option>
                                                                    <option value="actual_point">Actual Point</option>
                                                                    <option value="manual_entry">Manual Entry</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6" style="padding-top: 8%">
                                                            <div class="form-group">
                                                                <select name="grades" id="grades" class="form-control gradesWork allGradesWork" hidden>
                                                                    @foreach($allGrades as $singleGrade)
                                                                        <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" style="padding-top: 4%">
                                                <div class="form-group">
                                                    <label for="">Submit Type</label>
                                                    <input type="radio" class="clsSubmitType checkType" data-type="work" data-title="online" checked style="margin-left: 1%" name="submitType" value="online">Online
                                                    <input type="radio" class="clsSubmitType checkType" data-type="work" data-title="file" style="margin-left: 1%" name="submitType" value="file_upload">File Upload
                                                </div>
                                            </div>
                                            <div class="col-md-6" id="workOnline">
                                                <div class="form-group">
                                                    <label for="workWordLimit">Word Limit</label>
                                                    <input type="text" id="workWordLimit" name="wordLimit" class="form-control numericData" value="{{old('wordLimit')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6" id="workFileUpload" hidden>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="workFileSize">File Size (MB)</label>
                                                            <input type="text" id="workFileSize" name="fileSize" class="form-control numericData" value="{{old('fileSize')}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="workMaxAttach">Max Attachment</label>
                                                            <input type="text" id="workMaxAttach" name="maxAttach" class="form-control numericData" value="{{old('maxAttach')}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="fileType">Allowed File Type</label><br>
                                                            @foreach($allFileType as $singleFileType)
                                                                <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Available From</label>
                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                        <div class="col-sm-6">
                                                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}" />
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}" />

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Due Date</label>
                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                        <div class="col-sm-6">
                                                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}" />
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <input type="time" class="form-control " id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" style="padding-top: 4%">
                                                <div class="form-group">
                                                    <label for="">Allow Submit After Due Date</label>
                                                    <input type="checkbox" style="margin-left: 1%" name="afterDueDate">
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                        <input type="hidden" name="classId" value="{{$class_id}}">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>

                    <!-- New Lecture Video -->
                    <div class="modal fade" id="modalNewLectureVideo" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-video')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Video</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="videoTitle">Content Title</label>
                                            <input type="text" class="form-control" name="videoTitle" value="{{old('videoTitle')}}" required id="presentationTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="videoFile">Video File</label>
                                            <input type="file" class="form-control" name="videoFile" id="videoFile" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdVideo">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Audio -->
                    <div class="modal fade" id="modalNewLectureAudio" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-audio')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Audio</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="audioTitle">Content Title</label>
                                            <input type="text" class="form-control" name="audioTitle" value="{{old('audioTitle')}}" id="presentationTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="audioFile">Audio File</label>
                                            <input type="file" class="form-control" name="audioFile" id="audioFile">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdAudio">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Presentation -->
                    <div class="modal fade" id="modalNewLecturePresentation" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-presentation')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Presentation</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="presentationTitle">Content Title</label>
                                            <input type="text" class="form-control" name="presentationTitle" value="{{old('presentationTitle')}}" id="presentationTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="presentationFile">Presentation File</label>
                                            <input type="file" class="form-control" name="presentationFile" id="presentationFile">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdPresentation">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Document -->
                    <div class="modal fade" id="modalNewLectureDocument" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-document')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Document</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="documentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="documentTitle" value="{{old('documentTitle')}}" id="contentTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="documentFile">Document File</label>
                                            <input type="file" class="form-control" name="documentFile" id="documentFile">
                                            <span style="color: #FF0000">Supported file types: pdf,doc,ppt,excel</span><br>
                                            <span style="color: #FF0000;">File name should not include file extension(pdf,doc,ppt,xlx)</span>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdDocument">
                                        <input type="hidden" name="type" value="document">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture image -->
                    <div class="modal fade" id="modalNewLectureImage" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-document')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Image</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="documentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="documentTitle" value="{{old('documentTitle')}}" id="contentTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="documentFile">Document File</label>
                                            <input type="file" class="form-control" name="documentFile" id="documentFile">
                                            <span style="color: #FF0000">Supported file types: jpg,jpeg,png</span><br>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdImage">
                                        <input type="hidden" name="type" value="image">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Lecture Text -->
                    <div class="modal fade" id="modalEditLectureText" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Edit Text</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="editContentTextTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="editContentTextTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="editContentTextDescription">Content Description</label>
                                            <textarea class="form-control" name="contentDescription" id="editContentTextDescription" cols="30" rows="5" placeholder="Enter a Description">{{old('contentDescription')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureTextId" id="lmsEditLectureTextId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Lecture Link -->
                    <div class="modal fade" id="modalEditLectureLink" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Edit Link</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="editContentTextTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="editContentLinkTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="editContentTextDescription">Content Description</label>
                                            <textarea class="form-control" name="contentDescription" id="editContentLinkDescription" cols="30" rows="2" placeholder="Enter a Description">{{old('contentDescription')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureTextId" id="lmsEditLectureLinkId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Text -->
                    <div class="modal fade" id="modalNewLectureText" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Text</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="contentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="contentTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="contentDescription">Content Description</label>
                                            <textarea class="form-control ckeditor" name="contentDescription" id="contentDescription" cols="30" rows="5" placeholder="Enter a Description">{{old('contentDescription')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="type" value="text">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureId">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture link -->
                    <div class="modal fade" id="modalNewLectureLink" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Link</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="contentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="contentTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-control">
                                            <span style="color: #FF0000"> * </span>
                                            <label for="contentDescription">Link</label>
                                            <input type="text" class="form-control" name="contentDescription" id="contentDescription" value="">
                                            <span style="">Eg: https://youtu.be/DgaVeVIWSN4</span>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="type" value="link">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdLink">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Section -->
                    <div class="modal fade" id="modalEditSection" role="dialog">
                        <div class="modal-dialog modal-lg">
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
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Section -->
                    <div class="modal fade" id="modalNewSection" role="dialog">
                        <div class="modal-dialog">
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
                                        <input type="hidden" name="classId" value="{{$class_id}}">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture -->
                    <div class="modal fade" id="modalNewLecture" role="dialog">
                        <div class="modal-dialog modal-lg">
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
                                        <textarea class="form-control ckeditor" name="lectureDescription" id="lectureDescription" cols="30" rows="2" placeholder="Enter a Description">{{old('lectureDescription')}}</textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsSectionId" id="lmsSectionId">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Lecture -->
                    <div class="modal fade" id="modalEditLecture" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-lecture')}}" method="post">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">Update Lecture</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <label for="editLectureTitle">Lecture Title</label>
                                        <input type="text" class="form-control" name="lectureTitle" value="{{old('lectureTitle')}}" id="editLectureTitle" placeholder="Enter a Title" >
                                        <label for="editLectureDescription">Description</label>
                                        <textarea class="form-control" name="lectureDescription" id="editLectureDescription" cols="30" rows="5" placeholder="Enter a Description">{{old('lectureDescription')}}</textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="editLectureId" id="editLectureId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{route('update-subject-image')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method("patch")
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Image</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="">
                                                    <input type="file" class="form-control" name="image" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="class_id" value="{{$class_id}}">
                                        <input type="hidden" name="subject_id" value="{{$sid}}">
                                        <input type="hidden" name="type" value="classSubjectImage">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan
        </div>
    </div>
@endsection

@section('custom-script')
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.9/adapters/jquery.js"></script>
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

        /*function changeStatus(that,lecId) {
            console.log(that);
            console.log(lecId);
        }*/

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

        $(function () {

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        DOM :   'lBfrtip',
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                        buttons: [
                            'excel',
                        ]
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $('.myselect2').select2();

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
                let mydatatype  =   $(this).attr("data-type");
                let mydatatitle =   $(this).attr("data-title");
                if (mydatatype === 'workshop'){
                    if (mydatatitle === 'yes') {
                        console.log(mydatatitle);
                        $('#divScoreEnableWorkshop').prop('hidden', false);
                    } else if (mydatatitle === 'no') {
                        console.log($(this).attr("data-title"));
                        $('#divScoreEnableWorkshop').prop('hidden', true);
                    }
                }
                else if (mydatatype === 'assignment'){
                    if (mydatatitle === 'yes') {
                        console.log(mydatatitle);
                        $('#divScoreEnable').prop('hidden', false);
                    } else if (mydatatitle === 'no') {
                        console.log(mydatatitle);
                        $('#divScoreEnable').prop('hidden', true);
                    }
                }
                else if(mydatatype=="homework"){
                    if (mydatatitle === 'yes') {
                        console.log(mydatatitle);
                        $('#divScoreEnableHomework').prop('hidden', false);
                    } else if (mydatatitle === 'no') {
                        console.log(mydatatitle);
                        $('#divScoreEnableHomework').prop('hidden', true);
                    }
                }
                else{}

            });

            $('.checkType').click(function () {
                let mydatatype  =   $(this).attr("data-type");
                let mydatatitle =   $(this).attr("data-title");
                if (mydatatype === 'assignment') {
                    if (mydatatitle === 'online') {
                        console.log(mydatatitle);
                        $('#assOnline').prop('hidden', false);
                        $('#assFileUpload').prop('hidden', true);
                    } else if (mydatatitle === 'file') {
                        console.log(mydatatitle);
                        $('#assOnline').prop('hidden', true);
                        $('#assFileUpload').prop('hidden', false);
                    }
                }
                else if(mydatatype === 'work') {
                    if (mydatatitle === 'online') {
                        console.log(mydatatitle);
                        $('#workOnline').prop('hidden', false);
                        $('#workFileUpload').prop('hidden', true);
                    } else if (mydatatitle === 'file') {
                        console.log($(this).attr("data-title"));
                        $('#workOnline').prop('hidden', true);
                        $('#workFileUpload').prop('hidden', false);
                    }
                }
                else if (mydatatype === 'homework') {
                    if (mydatatitle === 'online') {
                        console.log(mydatatitle);
                        $('#homeOnline').prop('hidden', false);
                        $('#homeFileUpload').prop('hidden', true);
                    } else if (mydatatitle === 'file') {
                        console.log(mydatatitle);
                        $('#homeOnline').prop('hidden', true);
                        $('#homeFileUpload').prop('hidden', false);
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


            $('.classQuestionCat').select2();

            $('#postStart').on("click",'.deleteComment',function () {
                if (confirm('Do you want to delete')){
                    let comId  = $(this).attr("data-comment");
                    let postId = $(this).attr("data-post");
                    /*console.log(comId);
                    console.log(postId);*/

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

            $('.commentBtn').click(function(){
                //let mydata      =   $(this).siblings('.mycomment');
                let mydata      =   $(this).prev().children('.mycomment');
                let mydatapost  =   $(this).prev().children('.mycomment').attr("data-post");
                console.log(mydata);
                console.log(mydatapost);

                if (mydata!="") {
                    var postId      =   mydatapost;
                    var myComment   =   mydata.val();
                    mydata.val('');
                    totCount        =   $('#comment' + postId).html();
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
                            $('#post'+postId).prepend(
                                '<div class="message-feed media" style="background-color: white" id="singleComment'+response.commentId+'">'+
                                '<div class="float-left pr-2">'+
                                '<img src="'+response.photo+'" alt="" class="avatar avatar-md brround">'+
                                '</div>'+
                                '<div class="media-body">'+
                                '<div class="mf-content" style="border: 1px solid #ff685c">'+
                                '<div class="comment-head">'+
                                '<span>'+response.name+'</span>'+
                                '</div>'+
                                '<span>'+myComment+'</span>'+
                                '</div>'+
                                '<small class="mf-date">'+
                                '<i class="fa fa-clock-o" style="color: #fbc02d"></i>'+
                                '<span>'+ response.postCommentTime +' </span>'+
                                '<i class="fa fa-trash deleteComment" data-comment="'+response.commentId+'" style="color: red;" data-post="'+postId+'"></i>'+
                                '</small>'+
                                '</div>'+
                                '</div>'
                            );

                            /*$('#post' + postId).append(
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
                            );*/

                            $('#comment' + postId).html(totCount);
                        },
                        error: function () {
                            console.log("error")
                        }
                    });
                }
                else{
                    alert('Cant be blank');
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
