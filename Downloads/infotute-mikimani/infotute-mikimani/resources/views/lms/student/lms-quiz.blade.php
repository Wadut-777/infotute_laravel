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
                            <span style="margin-bottom: 5px">All Quiz</span>
                        </div>
                        <div class="box-body pt-0">
                        <div id="quizDiv">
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
                            <?php echo $allQuiz->links(); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <script>
        $(function () {
            $('#lms-discussion').removeClass("active show");
            $('#lms-quiz').addClass("active show");
        });
    </script>
@endsection
@section('custom-script')
   <script>
       $(function () {
           $('#lms-discussion').removeClass("active show");
           $('#lms-quiz').addClass("active show");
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
