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
                        @include('lms.student.lms-topbar')
                        <div class="box-header without-border">
                            <span style="margin-bottom: 5px">Recent Activities</span>
                        </div>
                        <div class="box-body pt-0">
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
            </div>

        </div>

    </div>
@endsection
@section('custom-script')
   <script>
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
