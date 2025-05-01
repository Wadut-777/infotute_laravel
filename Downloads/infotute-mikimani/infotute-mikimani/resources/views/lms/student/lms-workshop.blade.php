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
                            <span style="font-weight: bold;font-size: 15px">All Workshop(s)</span>
                        </div>
                        <div class="box-body pt-0">
                            <div id="workshopDiv">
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
                            <?php echo $allLMSWorkshop->links(); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <script>
        $(function () {
            $('#lms-discussion').removeClass("active show");
            $('#lms-workshop').addClass("active show");
        });
    </script>
@endsection

@section('custom-script')
   <script>
       $(function () {
           $('#lms-discussion').removeClass("active show");
           $('#lms-workshop').addClass("active show");
       });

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
