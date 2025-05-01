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
            <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                <div class="col-md-12 col-lg-4 col-xl-4 col-sm-12">
                    @include("lms.lms_flip_class_new")
                </div>
                <div class="col-12 col-lg-8 col-xl-8">
                    <div class="box">
                        @include('lms.lms-topbar')
                        <div class="box-header without-border">
                            <span style="margin-bottom: 5px">Recent Activities</span>
                            <span style="margin-bottom: 5px;float: right">
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newPostModal">Add Post</button>
            </span>
                        </div>
                        <div class="box-body p-0" id="postStart">
                            <div class="media-list media-list-hover action-header clearfix">
                                @foreach($retrieveLMSPost as $retrieveSingleLMSPost)
                                    <div class="media" id="singlePost{{$retrieveSingleLMSPost->id}}">
                                        <a class="avatar avatar-lg status-success" href="#">
                                            @php $user  =   \App\Services\MyHelper::singleUserDetail($retrieveSingleLMSPost->posted_by_id,$retrieveSingleLMSPost->posted_by); @endphp
                                            @php $posted_by =  $retrieveSingleLMSPost->posted_by; @endphp
                                            @if($posted_by=='admin'||$posted_by==="super_admin")
                                                <img src="{{asset('storage/male.jpg')}}" alt="" class="bg-success-light">
                                            @else

                                                <img @if($user['photo']) src="{{$user['photo_thumbnail']}}" @endif alt="" class="bg-success-light">
                                            @endif
                                        </a>
                                        <div class="media-body">
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <i class="fa fa-edit" data-bs-toggle="modal" data-bs-target="#modalEditPost" style="color: #0a94e3;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                <i class="fa fa-trash deletePost" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                            </div>
                                            <p class="fs-16">
                                                <a class="hover-primary">
                                                    <strong>@if($posted_by=='admin'||$posted_by==="super_admin")
                                                            {{$posted_by}}
                                                        @else
                                                            {{$user['first_name']}} {{$user['last_name']}} ({{$posted_by}})
                                                        @endif</strong></a>
                                            </p>
                                            @php
                                                $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPost->created_at);
                                                $past = $carbondate->diffForHumans();
                                            @endphp
                                            <i class="fa fa-clock-o" aria-hidden="true"></i>
                                            <span>{{$past}}</span>
                                            <p>{{$retrieveSingleLMSPost->post_message}}</p>
                                            <span>
                                                                                    @if($retrieveSingleLMSPost->file_title<>null)
                                                    <a target="_blank" href="{{ URL::asset("/storage/LMS/Posts/$retrieveSingleLMSPost->file_title")}}">{{$retrieveSingleLMSPost->file_title}}</a>
                                                @endif
                                                                                </span>
                                            @php $comment_count =   App\Services\MyHelper::getCountPostComment($retrieveSingleLMSPost->id) @endphp

                                            <div @if($comment_count>0) class="inner-user-div3" @endif{{--class="vscroll @if($comment_count>0) h-250 @endif"--}} >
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
                                                                                <a>{{$comment_commented_by}}</a>
                                                                            @else
                                                                                <a>{{$user_comment['first_name']}} {{$user_comment['last_name']}} ({{$comment_commented_by}})</a>
                                                                            @endif
                                                                            <time class="float-end text-fade mf-date" style="margin-right: 1%">
                                                                                <i class="fa fa-clock-o" style="color: #fbc02d"></i>
                                                                                @php
                                                                                    $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPostComments->created_at);
                                                                                    $past = $carbondate->diffForHumans();
                                                                                @endphp
                                                                                {{$past}}
                                                                                <i class="fa fa-trash deleteComment" data-comment="{{$retrieveSingleLMSPostComments->id}}" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                                            </time>

                                                                        </div>
                                                                        <span>{{$retrieveSingleLMSPostComments->comment}}</span>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                        @endif
                                                    @endforeach
                                                </div>

                                                <div class="msb-reply">
                                                    <form class="publisher bt-1 border-fade">
                                                        <input class="publisher-input mycomment" type="text" placeholder="Add Your Comment">
                                                        <a class="commentBtn" data-post="{{$retrieveSingleLMSPost->id}}" style="float: right"><i class="fa fa-paper-plane-o"></i></a>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="gap-items-4 mt-10">
                                                <a>
                                                    <i class="fa fa-thumbs-up" aria-hidden="true"></i>0
                                                </a>
                                                <a class="text-fade hover-light" id="comment{{$retrieveSingleLMSPost->id}}">
                                                    &emsp;<i class="fa fa-comment me-1"></i> {{$comment_count}}
                                                </a>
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

        <!-- New Post Modal -->
        <div class="modal fade" id="newPostModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <form action="{{route('save-new-post')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center"  style="color: black">Share Post</h4>
                            <a type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </a>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <span style="color: #FF0000">*</span>
                                <label class="text-success form-label" for="lecture">Share whats's on your mind</label>
                                <textarea class="form-control" name="postMessage" id="" cols="30" rows="3" required placeholder="Share what's in your mind"></textarea>
                            </div>
                            <div class="form-group">
                                <input type="file" class="form-control" name="postFile" value="0">
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                <input type="hidden" name="classId" value="{{$class_id}}">
                                <input type="hidden" name="sectionId" value="{{$secId}}">
                                <input type="submit" class="btn btn-primary" value="save">
                                <a type="button" class="btn btn-default" data-bs-dismiss="modal">Close</a>
                            </div>
                        </div>
                    </form>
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
                    console.log(response.sectionDetail.schedule_start_date);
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
                let mydata      =   $(this).siblings('.mycomment');
                // let mydata      =   $(this).prev().children('.mycomment');
                let mydatapost  =   $(this).data("post");
                console.log(mydata.val());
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

{{--  <div class="ms-body" id="postStart">
            @foreach($retrieveLMSPost as $retrieveSingleLMSPost)
                <div id="singlePost{{$retrieveSingleLMSPost->id}}">
                    <div class="action-header clearfix" style="margin-top: 5%">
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

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <i class="fa fa-edit" data-bs-toggle="modal" data-bs-target="#modalEditPost" style="color: #0a94e3;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                            <i class="fa fa-trash deletePost" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                        </div>

                        <div style="">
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
                    <div @if($comment_count>0) class="inner-user-div3" @endif class="vscroll @if($comment_count>0) h-250 @endif" >
                        <div id="post{{$retrieveSingleLMSPost->id}}">
                            @foreach($retrieveLMSPostComments as $retrieveSingleLMSPostComments)
                                @if($retrieveSingleLMSPostComments->post_id==$retrieveSingleLMSPost->id)
                                    @php $user_comment  =   \App\Services\MyHelper::singleUserDetail($retrieveSingleLMSPostComments->commented_by_id,$retrieveSingleLMSPostComments->commented_by); @endphp
                                                                                                                        {{dd($user_comment)}}
                                    @php $comment_commented_by =  $retrieveSingleLMSPostComments->commented_by; @endphp
                                    <div class="message-feed media" style="background-color: white" id="singleComment{{$retrieveSingleLMSPostComments->id}}">
                                        <div class="float-left pr-2">
                                            @if($comment_commented_by=='admin'||$comment_commented_by=="super_admin")
                                                <img src="{{asset('storage/male.jpg')}}" alt="" class="avatar avatar-md brround mr-2">
                                            @else
                                                                                                                                                    {{dd($retrieveSingleLMSPostComments->commented_by_id)}}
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
                    <input type="text" class="form-control mycomment" placeholder="comment.." >
                    <textarea placeholder="What's on your mind..."></textarea>
                    <button class="commentBtn" data-post="{{$retrieveSingleLMSPost->id}}" style="float: right"><i class="fa fa-paper-plane-o"></i></button>
                </div>
            @endforeach
        </div>--}}

