@extends('layouts_new.master')
@section('custom-head')
    <title>LMS || APEX INFOTUTE</title>
@endsection

@section('custom-css')
    <style>

        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }

        .cardTop{
            //border-bottom: 1px solid #ff685c;
            //background: #ff685c;
            color: #000000;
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
    </style>
@endsection


@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left;">
                            <img src="{{$subjectImage->image_url}}" alt="image not available" class="img-fluid me-1 w-50" style="margin-left: 10px; width: 63px;">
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
                                    <li class="breadcrumb-item"><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subject View</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-4 col-xl-4 col-sm-12">
                    @include('lms.lms_flip_class_new')
{{--                    @include('lms.student.lms_student_flip_class')--}}
                </div>
                <div class="col-12 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="m-b-20">
                                    <div class="card-body" style="padding: 0">
                                        <div id="basicwizard" class="border pt-0" style="border: 1px solid #dee2e6">
                                         <div class="box-header with-border">
                                                <ul class="nav nav-pills justify-content-center" role="tablist">
                                                    <li class="nav-item"> <a class="nav-link active" id="lms-discussion" data-bs-toggle="" href="{{route('lms-discussion',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Discussions</span></a> </li>
                                                    <li class="nav-item"> <a class="nav-link" id="lms-assignment" data-bs-toggle="" href="{{route('lms-assignment',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Assignment</span></a> </li>
                                                    <li class="nav-item"> <a class="nav-link" id="lms-homework" data-bs-toggle="" href="{{route('lms-homework',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Homework</span></a> </li>
                                                    <li class="nav-item"> <a class="nav-link" id="lms-quiz" data-bs-toggle="" href="{{route('lms-quiz',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Quiz</span></a> </li>
                                                    <li class="nav-item"> <a class="nav-link" id="lms-workshop" data-bs-toggle="" href="{{route('lms-workshop',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Workshop</span></a> </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content card-body mt-3 b-0 mb-0">
                                                <div class="tab-pane m-t-10 fade" id="tab1">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">Recent Activities</span>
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
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <li>
                                                                                            <i class="fa fa-edit" data-bs-toggle="modal" data-bs-target="#modalEditPost" style="color: #0a94e3;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                                        </li>
                                                                                        <li>
                                                                                            <i class="fa fa-trash deletePost" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                                        </li>
                                                                                    @endif
                                                                                @endcan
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
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <i class="fa fa-trash deleteComment" data-comment="{{$retrieveSingleLMSPostComments->id}}" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                                                        @endif
                                                                                                    @endcan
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
                                                        </div>
                                                        @foreach($allLMSAssignment as $singleAssignment)
                                                            <div class="mt-3" id="singleAssignment{{$singleAssignment->id}}">
                                                                <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                                    <div>
                                                                        <span class="fs-5"> {!! $singleAssignment->title !!} </span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <a class="text-white p-1" type="button" data-bs-toggle="collapse" data-bs-target="#assignment{{$singleAssignment->id}}" aria-expanded="false" aria-controls="collapse01"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse" id="assignment{{$singleAssignment->id}}">
                                                                    <div class="row mt-2">
                                                                        <div class="col-12" style="float: right">
                                                                            <span style="float: right">
                                                                                <a href="{{route('attempt-lms-assignment',$singleAssignment->id)}}" class="btn btn-primary">Attempt Assignment</a>
                                                                           </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="assTitle">Title</label>
                                                                                <input id="assTitle" disabled type="text" class="form-control" name="title" value="{{$singleAssignment->title}}">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="assDescription">Description</label>
                                                                                <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control" disabled>{{$singleAssignment->description}}</textarea>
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
                                                                                                <label class="text-success form-label">Max Score</label>
                                                                                                <input type="text" class="form-control numeric" name="score" value="{{$singleAssignment->score}}" disabled>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            @if($singleAssignment->online_submit==1)
                                                                                <div class="form-group">
                                                                                    <span class="text-success" style="font-weight: bold;font-size: 15px;display: block">Submit Type : Online</span>
                                                                                    <label class="text-success form-label" for="assWordLimit">Word Limit</label>
                                                                                    <input type="text" id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{$singleAssignment->word_limit}}" disabled>
                                                                                </div>
                                                                            @elseif($singleAssignment->file_upload==1)
                                                                                <div class="row">
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <span class="text-success" style="font-weight: bold;font-size: 15px">Submit Type : File Upload</span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="assFileSize">File Size (MB)</label>
                                                                                            <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{$singleAssignment->file_size}}" disabled>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label"  for="assMaxAttach">Max Attachment</label>
                                                                                            <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{$singleAssignment->max_attachment}}" disabled>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="fileType">Allowed File Type</label><br>
                                                                                            @foreach($allFileType as $singleFileType)
                                                                                                @php $selected=0; @endphp
                                                                                                @foreach($allLMSAssignmentFileType as $oneFileType)
                                                                                                    @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->assignment_id==$singleAssignment->id))
                                                                                                        @php $selected=1; @endphp
                                                                                                    @endif
                                                                                                @endforeach

                                                                                                    <input type="checkbox" id="'{{$singleAssignment->id}}','{{$singleFileType->id}}'" class="form-check-input filled-in chk-col-primary" @if($selected==1) checked @endif name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%" disabled>
                                                                                                <label class="form-check-label" for="'{{$singleAssignment->id}}','{{$singleFileType->id}}'">{{$singleFileType->file_type}}</label>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available From</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleAssignment->available_date}}" disabled/>
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleAssignment->available_time}}" disabled/>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available Till</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleAssignment->due_date}}" disabled/>
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleAssignment->due_time}}" disabled/>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            <div class="form-group">

                                                                                    <input class="form-check-input filled-in chk-col-primary" id="allowassignment'{{$singleAssignment->id}}'" type="checkbox" @if($singleAssignment->enable_submit_after_due==1) checked @endif name="afterDueDate" disabled>
                                                                                <label class="form-check-label" for="allowassignment'{{$singleAssignment->id}}'">
                                                                                  Allow submit after due date
                                                                                </label>
                                                                            </div>
                                                                        </div>


                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label for="" class="text-success form-label">Attachment</label>
                                                                                @php $sl=0; @endphp
                                                                                @foreach($allLMSAssignmentAttachment as $singleAttachment)
                                                                                    @if($singleAttachment->assignment_id==$singleAssignment->id)
                                                                                        @php $sl++; @endphp
                                                                                        <a target="_blank" href="{{url('storage/LMS/Assignment/original/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                                    @endif
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab3">
                                                    <div id="quizDiv">
                                                        <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                                                            <div class="col-md-6">
                                                                <span style="font-weight: bold;font-size: 15px">All Quizzes</span>
                                                            </div>
                                                        </div>
                                                        @foreach($allQuiz as $singleQuiz)
                                                            <div class="mt-3" id="singleQuiz{{$singleQuiz->id}}">
                                                                <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                                    <div>
                                                                        <span class="fs-5"> {!!$singleQuiz->quizTitle!!} </span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <a class="text-white p-1" type="button" data-bs-toggle="collapse" data-bs-target="#quiz{{$singleQuiz->id}}" aria-expanded="false" aria-controls="1quiz{{$singleQuiz->id}}"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                                    </div>
                                                                </div>
                                                                <div class="expanel-body collapse" id="quiz{{$singleQuiz->id}}">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                            <span style="margin-top: 2%;float: right">
                                                                                <a href="{{route("attempt-quiz-test",$singleQuiz->id)}}" class="btn btn-primary">Attempt Quiz</a>
                                                                            </span>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Title</label>
                                                                                <input type="text" name="quizTitle" id="quizTitle" class="form-control" value="{{$singleQuiz->quizTitle}}" required placeholder="Title" disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Description</label>
                                                                                <textarea class="form-control" name="quizDescription" id="quizDescription" cols="30" rows="2" required placeholder="Description" disabled>{{$singleQuiz->quizDescription}}</textarea>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available From</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableFromDate" required name="availableFromDate" value="{{$singleQuiz->available_date}}" disabled/>
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableFromTime" required name="availableFromTime" value="{{$singleQuiz->available_time}}" disabled/>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available Till</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableToDate" required name="availableTillDate" value="{{$singleQuiz->till_date}}" disabled/>
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableToTime" required name="availableTillTime" value="{{$singleQuiz->till_time}}" disabled/>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            <label class="text-success form-label" for="editScoreBased">Score Based</label>&nbsp;&nbsp;
                                                                            <select name="editScoreBased" id="editScoreBased" class="classScoreBased" data-quiz="{{$singleQuiz->id}}" disabled>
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
                                                                                                    <label class="text-success form-label">Grade Type : {{$singleQuiz->grade_scale_type}}</label>
                                                                                                    @if($singleQuiz->grade_scale_type=="grades")
                                                                                                        <span style="font-size: 12px;font-weight: bold">{{\App\Services\MyHelper::gradeName($singleQuiz->grade_scale_id)}}</span>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editTotalScore{{$singleQuiz->id}}">Total Score</label>
                                                                                                    <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" value="{{$singleQuiz->total_score}}" required="required" disabled>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editPartialMarking{{$singleQuiz->id}}">Partial Score</label>&nbsp;&nbsp;
                                                                                                    <select name="editPartialMarking" id="editPartialMarking{{$singleQuiz->id}}" class="" data-quiz="{{$singleQuiz->id}}" disabled>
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
                                                                                                    <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}" disabled>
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
                                                                                                    <label for="" class="negate text-success form-label">-ve Score</label>&nbsp;&nbsp;
                                                                                                    <input type="text" value="{{$singleQuiz->negative_point_numerator}}" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="1" class="numericData" required disabled>/
                                                                                                    <input type="text" value="{{$singleQuiz->negative_point_denomenator}}" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="1" class="numericData" required disabled>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>


                                                                                    </div>
                                                                                @elseif($singleQuiz->score_based==0)
                                                                                    <div id="scoreBasedTrue{{$singleQuiz->id}}" hidden>
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="totalScore">Total Score</label>
                                                                                                    <input type="text" name="totalScore" id="editTotalScore{{$singleQuiz->id}}" class="form-control numericData" required="required" disabled>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="text-success form-label" for="editNegativeMarking">Negative Based</label>&nbsp;&nbsp;
                                                                                                    <select name="editNegativeMarking" id="editNegativeMarking{{$singleQuiz->id}}" class="classNegativeMarking" data-quiz="{{$singleQuiz->id}}" disabled>
                                                                                                        <option value="1">Yes</option>
                                                                                                        <option value="0">No</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 negate{{$singleQuiz->id}}">
                                                                                                <div class="form-group">
                                                                                                    <label for="negativeScore" class="negate text-success form-label">Negative Score</label>&nbsp;&nbsp;
                                                                                                    <input type="text" name="negativeScoreNumerator" id="negativeScoreNumerator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>/
                                                                                                    <input type="text" name="negativeScoreDenominator" id="negativeScoreDenominator{{$singleQuiz->id}}" size="4" class="numericData" required disabled>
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
                                                                                <select name="questionCategory[]" class="form-control classQuestionCat myselect2" multiple="multiple" id="questionCategory{{$singleQuiz->id}}" required style="width: 100%">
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
                                                                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="tableQuestionType{{$singleQuiz->id}}">
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th>Mark</th>
                                                                                        <th>No of Question</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    @foreach($quizQuestionDistribution as $singleQuestionDistribution)
                                                                                        @if($singleQuestionDistribution->quiz_id==$singleQuiz->id)
                                                                                            <tr id="qnDis{{$singleQuestionDistribution->id}}">
                                                                                                <td><input type="text" name="mark[]" class="numericData" value="{{$singleQuestionDistribution->mark}}" required disabled></td>
                                                                                                <td><input type="text" name="noOfQuestion[]" class="numericData" value="{{$singleQuestionDistribution->required_question}}" required disabled></td>
                                                                                            </tr>
                                                                                        @endif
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
                                                <div class="tab-pane m-t-10 fade" id="tab4">
                                                    <div id="workshopDiv">
                                                        <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                                                            <div class="col-md-6">
                                                                <span style="font-weight: bold;font-size: 15px">All Workshop(s)</span>
                                                            </div>
                                                        </div>
                                                        @foreach($allLMSWorkshop as $singleWork)
                                                            <div class="expanel expanel-default mt-2" id="singleWork{{$singleWork->id}}">
                                                                <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                                    <div>
                                                                        <span class="fs-5"> {!! $singleWork->title !!} </span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <a class="text-white p-1" type="button" data-bs-toggle="collapse" data-bs-target="#work{{$singleWork->id}}" aria-expanded="false" aria-controls="workshop"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse" id="work{{$singleWork->id}}">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                            <div style="float: right; margin-top: 2%">
                                                                                <a href="{{route('attempt-lms-workshop',$singleWork->id)}}" class="btn btn-primary">Attempt Workshop</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Title</label>
                                                                                <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleWork->title}}" disabled>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Description</label>
                                                                                <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control" disabled>{{$singleWork->description}}</textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                @if($singleWork->score==0)
                                                                                    <span class="text-success form-label" style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                                                @else
                                                                                    <label class="text-success form-label" for="lecture">Max Score</label>
                                                                                    <input type="text" class="form-control numeric" name="score" value="{{$singleWork->score}}" disabled>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Attachment</label>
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
                                                                                        <label class="text-success form-label">Submit Type : Online</label>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label">Word Limit</label>
                                                                                            <input type="text" id="wordLimit" name="wordLimit" class="form-control numericData" value="{{$singleWork->word_limit}}" disabled>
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
                                                                                            <label class="text-success form-label">Submit Type : File Upload</label>

                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="maxAttach">Max Attachment</label>
                                                                                            <input type="text" id="maxAttach" name="maxAttach" class="form-control numericData" value="{{$singleWork->max_attachment}}" disabled>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="fileSize">File Size (MB)</label>
                                                                                            <input type="text" id="fileSize" name="fileSize" class="form-control numericData" value="{{$singleWork->file_size}}" disabled>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="fileType">Allowed File Type</label><br>
                                                                                            @foreach($allFileType as $singleFileType)
                                                                                                @php $selected=0; @endphp
                                                                                                @foreach($allLMSWorkshopFileType as $oneFileType)
                                                                                                    @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->workshop_id==$singleWork->id))
                                                                                                        @php $selected=1; @endphp
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                <input id="'{{$singleFileType->id}}'" class="form-check-input filled-in chk-col-primary" type="checkbox" @if($selected==1) checked @endif name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%" disabled>
   <label for="'{{$singleFileType->id}}'" class="form-check-label">
       {{$singleFileType->file_type}}
   </label>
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
                                                                                <label class="text-success form-label" for="lecture">Available From</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleWork->available_date}}" disabled/>
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleWork->available_time}}" disabled/>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="lecture">Available Till</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleWork->due_date}}" disabled/>
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleWork->due_time}}" disabled/>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-6">

                                                                                <input class="form-check-input filled-in chk-col-primary" id="allowWorkshop'{{$singleFileType->id}}''{{$singleAssignment->id}}'" type="checkbox" @if($singleWork->enable_submit_after_due==1) checked @endif name="afterDueDate" disabled>
                                                                            <label for="allowWorkshop'{{$singleFileType->id}}''{{$singleAssignment->id}}'" class="text-success form-label form-check-label">
                                                                                Allow Submit After Due Date
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="homework">
                                                    <div id="assignmentDiv"  >
                                                        <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                                                            <div class="col-md-6">
                                                                <span style="margin-bottom: 5px">All Homework</span>
                                                            </div>
                                                        </div>
                                                        @foreach($allLMSHomework as $singleAssignment)
                                                            <div class="expanel expanel-default mt-2" id="singleAssignment{{$singleAssignment->id}}">
                                                                <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                                    <div>
                                                                        <span class="fs-5"> {!! $singleAssignment->title !!} </span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <a class="text-white p-1" type="button" data-bs-toggle="collapse" data-bs-target="#assignment{{$singleAssignment->id}}" aria-expanded="false" aria-controls="collapse01"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse" id="assignment{{$singleAssignment->id}}">
                                                                    <div class="row">
                                                                        <div class="col-12" style="float: right">
                                                                    <span style="margin-top: 1%;float: right">
                                                                            <a href="{{route('attempt-lms-assignment',$singleAssignment->id)}}" class="btn btn-primary">Attempt Homework</a>
                                                                   </span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="assTitle">Title</label>
                                                                                <input id="assTitle" disabled type="text" class="form-control" name="title" value="{{$singleAssignment->title}}">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="assDescription">Description</label>
                                                                                <textarea disabled name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleAssignment->description}}</textarea>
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
                                                                                                <label class="text-success form-label">Max Score</label>
                                                                                                <input type="text" disabled class="form-control numeric" name="score" value="{{$singleAssignment->score}}">
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>


                                                                        <div class="col-6">
                                                                            @if($singleAssignment->online_submit==1)
                                                                                <div class="form-group">
                                                                                    <span class="text-success form-label" style="font-weight: bold;font-size: 15px;display: block">Submit Type : Online</span>
                                                                                    <label class="text-success form-label" for="assWordLimit">Word Limit</label>
                                                                                    <input type="text" disabled id="assWordLimit" name="assWordLimit" class="form-control numericData" value="{{$singleAssignment->word_limit}}">
                                                                                </div>
                                                                            @elseif($singleAssignment->file_upload==1)
                                                                                <div class="row">
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <span class="text-success form-label" style="font-weight: bold;font-size: 15px">Submit Type : File Upload</span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="assFileSize">File Size (MB)</label>
                                                                                            <input type="text" disabled id="assFileSize" name="assFileSize" class="form-control numericData" value="{{$singleAssignment->file_size}}">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="assMaxAttach">Max Attachment</label>
                                                                                            <input type="text" disabled id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{$singleAssignment->max_attachment}}">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label class="text-success form-label" for="fileType">Allowed File Type</label><br>
                                                                                            @foreach($allFileType as $singleFileType)
                                                                                                @php $selected=0; @endphp
                                                                                                @foreach($allLMSAssignmentFileType as $oneFileType)
                                                                                                    @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->assignment_id==$singleAssignment->id))
                                                                                                        @php $selected=1; @endphp
                                                                                                    @endif
                                                                                                @endforeach
                                                                                                @if($selected==1)
                                                                                                    <input class="form-check-input filled-in chk-col-primary" type="checkbox" id="'{{$singleFileType->id}}','{{$singleAssignment->id}}'" disabled checked name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                                                    <label class="form-check-label" for="'{{$singleFileType->id}}','{{$singleAssignment->id}}'">{{$singleFileType->file_type}}</label>
                                                                                                {{--@else
                                                                                                    <input type="checkbox" disabled name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}--}}
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available From</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" disabled class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleAssignment->available_date}}" />
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" disabled class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleAssignment->available_time}}" />

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Available Till</label>
                                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                    <div class="col-sm-6">
                                                                                        <input type="date" disabled class="form-control" id="availableToDate" name="availableToDate" value="{{$singleAssignment->due_date}}" />
                                                                                    </div>
                                                                                    <div class="col-sm-6">
                                                                                        <input type="time" disabled class="form-control" id="availableToTime" name="availableToTime" value="{{$singleAssignment->due_time}}" />
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                    <input class="form-check-input filled-in chk-col-primary" id="allowhomework'{{$singleFileType->id}}''{{$singleAssignment->id}}'" type="checkbox" disabled @if($singleAssignment->enable_submit_after_due==1) checked @endif name="afterDueDate">
                                                                                    <label class="text-success form-label form-check-label" for="allowhomework'{{$singleFileType->id}}''{{$singleAssignment->id}}'">Allow submit after due date</label>
                                                                            </div>
                                                                        </div>


                                                                        <div class="col-6">
                                                                            <div class="form-group">
                                                                                <label for="" class="text-success form-label">Attachment</label>
                                                                                @php $sl=0; @endphp
                                                                                @foreach($allLMSAssignmentAttachment as $singleAttachment)
                                                                                    @if($singleAttachment->assignment_id==$singleAssignment->id)
                                                                                        @php $sl++; @endphp
                                                                                        <a target="_blank" href="{{url('storage/LMS/Assignment/original/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                                    @endif
                                                                                @endforeach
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
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $(function(){
            $('.myselect2').select2();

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
        });
    </script>
@endsection
