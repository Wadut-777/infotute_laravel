@extends('layouts_new.master')
@section('title')
    LMS Question Bank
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
        .dropbtn {
            background-color: #4CAF50;
            color: white;
            padding: 16px;
            font-size: 16px;
            border: none;
            cursor: pointer;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {background-color: #f1f1f1}

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown:hover .dropbtn {
            background-color: #3e8e41;
        }
    </style>
    <script src={{asset('ckeditor/ckeditor.js')}}></script>
    <script src={{asset('ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image')}}></script>
    <script type="text/x-mathjax-config">MathJax.Hub.Config({tex2jax: {inlineMath: [['\\(','\\)']]}});</script>
    <script>
        var cdn_Mathjax = "{{URL::asset('/ckeditor/plugins/mathjax/MathJax-2.7.4/MathJax.js')}}?config=TeX-AMS_HTML";
    </script>

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">

            @if (session()->has('no_of_success'))
                <div class="alert alert-success alert-dismissible">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="alert" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                   Insert Successfully Row: {{ session()->get('no_of_success') }}
                </div>
                @if(session()->get('data_insert_fail_report') != null)
                    <div class="alert alert-danger alert-dismissible">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="alert" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                    Please Check Row No.: {{ session()->get('data_insert_fail_report') }}
                    </div>
                @endif
            @endif
                <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                    <div class="row">
                        <div class="col-7">
                            <div class="author-thumb" style="float: left; margin-right: 10px;">
                                <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                            </div>
                            <div class="author-content" >
                                <a href="javascript:void(0);" class="h3 author-name">Question Bank</a>
                                <div class="country">INFOTUTE |  School Management System</div>
                            </div>

                        </div>
                        <div class="col-5">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">LMS</a></li>
                                        <li class="breadcrumb-item" aria-current="page"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Dashboard</a></li>
                                        <li class="breadcrumb-item" aria-current="page"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Subject</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Question bank</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>


            <div class="row">

                <div class="col-sm-12 col-xl-12">
                    <div class="card">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="m-b-20">
                                    <div class="card-body" style="padding: 0">
                                        <div id="basicwizard" class="border pt-0" style="border: 1px solid #dee2e6">
                                            <div class="box-header bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                                <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1" role="tablist">
                                                    <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#tab1" role="tab"><span class="hidden-sm-up"><i class="ion-home"></i></span> <span class="hidden-xs-down">Questions</span></a> </li>
                                                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab2" role="tab"><span class="hidden-sm-up"><i class="ion-person"></i></span> <span class="hidden-xs-down">Categories</a> </li>
                                                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab3" role="tab"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down">Import</span></a> </li>
                                                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#tab4" role="tab"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down">Export</span></a> </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content card-body mt-3 b-0 mb-0">
                                                <div class="tab-pane m-t-10 fade active show" id="tab1">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">Questions</span>
                                                                </div>
                                                                <div class="col-6" style="float: right">
                                                                    <span style="margin-bottom: 5px;float: right">
                                                                    <div class="dropdown">
                                                                     <button class="dropbtn">Add Question</button>
                                                                        <div class="dropdown-content">
                                                                         <a class="questionType" data-bs-toggle="modal" data-bs-target="#myQuestionModal" data-content="multipleChoice" style="padding: 12px 20px;">Multiple Choice</a>
                                                                           <a class="questionType" data-bs-toggle="modal" data-bs-target="#myQuestionModal" data-content="checkbox" style="padding: 12px 20px;">Checkbox</a>
                                                                            <a class="questionType" data-bs-toggle="modal" data-bs-target="#myQuestionModal" data-content="trueFalse" style="padding: 12px 20px;">True/False</a>
                                                                            <a class="questionType" data-bs-toggle="modal" data-bs-target="#myQuestionModal" data-content="fillBlank" style="padding: 12px 20px;">Fill in the Blanks</a>
                                                                            <a class="questionType" data-bs-toggle="modal" data-bs-target="#myQuestionModal" data-content="essay" style="padding: 12px 20px;">Essay</a>
                                                                            <a class="questionType" data-bs-toggle="modal" data-bs-target="#myQuestionModal" data-content="document" style="padding: 12px 20px;">Upload Document</a>
                                                                        </div>
                                                                    </div>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="row" style="padding: 20px">
                                                                <div class="col-12">
                                                                    <ul class="list-group">
                                                                        <li class="listunorder" style="padding-bottom: 5px">
                                                                            Multiple choice types of questions can have only one option as a correct answer and hence the user can select only one option while attempting this type of questions.
                                                                        </li>
                                                                        <li class="listunorder" style="padding-bottom: 5px">
                                                                            Checkbox type of question can have multiple options as correct answers and hence the user can select multiple options while attempting this type of questions.
                                                                        </li>
                                                                        <li class="listunorder" style="padding-bottom: 5px">
                                                                            The System cannot automatically mark(grade) the answers as correct or incorrect for Essay and file upload types of questions and hence the answers for these types of questions cannot be auto-reviewed. Admin manually needs to review, mark(grade) the answers and assign the scores.
                                                                        </li>
                                                                        <li class="listunorder" style="padding-bottom: 5px">
                                                                            Adding a new question and/or deleting an existing question is not allowed, when the quiz is in "Live" mode or at least one user has attempted the quiz and the same restriction is applied with options add and/or delete.
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="panel-group1" id="accCategory">
                                                                        <div class="myadmin-dd dd" id="nestable8">
                                                                        @foreach($allCategories as $singleCategory)
                                                                            <div class="col-12">
                                                                                <!-- Default box -->
                                                                                <div class="box" style="margin-bottom: 0px">
                                                                                    <div class="box-body p-0">
                                                                                        <ol class="dd-list">
                                                                                            <li class="dd-item dd-collapsed" data-id="cat{{$singleCategory->id}}">
                                                                                                <div class="dd-handle bg-success-light"> {{$singleCategory->title}}
                                                                                                   </div>
                                                                                                <ol class="dd-list" style="padding-left: 10px">
                                                                                                    <li class="dd-item" data-id="cat{{$singleCategory->id}}">
                                                                                                        <div class="dd-handle">
                                                                                                            @foreach($lmsQuestions as $lmsSingleQuestion)
                                                                                                                @if($singleCategory->id==$lmsSingleQuestion->qbCategory_id)
                                                                                                                    <div class="panel mb-4 " id="question{{$lmsSingleQuestion->id}}">
                                                                                                                        <div class="panel-heading bg-secondary-light" role="tab" id="headingOne">

                                                                                                                            <div class="row p-2" id="headingOne">
                                                                                                                                <div class="col">
                                                                                                                            <span class="cus-style_math" style="padding: 0; font-size: 12px;">

                                                                                                                                {!!$lmsSingleQuestion->question!!} ({{$lmsSingleQuestion->qn_type}})
                                                                                                                            </span>
                                                                                                                                </div>

                                                                                                                                <div class="col col-sm-1">
                                                                                                                                    <div style="float:right; ">
                                                                                                                                        <i class="glyphicon glyphicon-chevron-down"  data-parent="#accordion" href="#qn{{$lmsSingleQuestion->id}}" data-bs-toggle="collapse" style="color: #ff685c;font-size: 17px;"></i>
                                                                                                                                        &nbsp;<i class="glyphicon glyphicon-trash" data-tooltip="delete section" style="color: red;font-size: 17px;" onclick="deleteQuestion('{{$lmsSingleQuestion->id}}')"></i>
                                                                                                                                    </div>
                                                                                                                                </div>
                                                                                                                            </div>



                                                                                                                        </div>
                                                                                                                        <div id="qn{{$lmsSingleQuestion->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                                                                                                            <form action="{{route('update-question')}}" method="post">
                                                                                                                                @csrf
                                                                                                                                <div class="panel-body">
                                                                                                                                    <div class="row">
                                                                                                                                        <div class="col-6">
                                                                                                                                            <div class="form-group">
                                                                                                                                                <label class="text-success form-label">Category</label>
                                                                                                                                                <select name="questionCategory" id="questionCategory{{$lmsSingleQuestion->id}}" class="form-control" required style="border:1px solid #e3ebf3">
                                                                                                                                                    <option value="" selected hidden>Select Category</option>
                                                                                                                                                    @foreach($allCategories as $singleCategories)
                                                                                                                                                        <option value="{{$singleCategories->id}}" @if($singleCategories->id==$lmsSingleQuestion->qbCategory_id) selected @endif>{{$singleCategories->title}}</option>
                                                                                                                                                    @endforeach
                                                                                                                                                </select>

                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                        <div class="col-6">
                                                                                                                                            <div class="form-group">
                                                                                                                                                <label class="text-success form-label">Marks</label>
                                                                                                                                                <input type="text" name="qnMark" id="qnMark{{$lmsSingleQuestion->id}}" class="form-control numericData" required value="{{$lmsSingleQuestion->mark}}">
                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                    <div class="row">
                                                                                                                                        <div class="col-6">
                                                                                                                                            <div class="form-group">
                                                                                                                                                <label class="text-success form-label">Question</label>
                                                                                                                                                <textarea name="questionTitle" required class="form-control ckeditor" id="questionTitle{{$lmsSingleQuestion->id}}" cols="25" rows="2">{{$lmsSingleQuestion->question}}</textarea>
                                                                                                                                                 {{--<span>
                                                                                                                                                 @php
                                                                                                                                                   $question = $lmsSingleQuestion->question;
                                                                                                                                                   $c_q = str_replace(' ', '\,', $question);
                                                                                                                                                   $c_q = str_replace('<p>', '', $c_q);
                                                                                                                                                    $c_q = str_replace('</p>', '', $c_q);
                                                                                                                                                @endphp
                                                                                                                                                \[\mathsf{ {!!$c_q!!} }\]
                                                                                                                                                 {!!$question = $lmsSingleQuestion->question;!!}
                                                                                                                                                 </span>--}}
                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                        <div class="col-6">
                                                                                                                                            <div class="form-group">
                                                                                                                                                <label class="text-success form-label">Description</label>
                                                                                                                                                <textarea name="questionDescription" required class="form-control ckeditor" id="questionDescription{{$lmsSingleQuestion->id}}" cols="25" rows="2">{{$lmsSingleQuestion->description}}</textarea>
                                                                                                                                                {{-- <span>
                                                                                                                                                 @php
                                                                                                                                                   $description = $lmsSingleQuestion->description;
                                                                                                                                                   $c_description = str_replace(' ', '\,', $description);
                                                                                                                                                @endphp
                                                                                                                                                \[\mathsf{ {!!$c_description!!} }\]
                                                                                                                                                 {!!$lmsSingleQuestion->description!!}
                                                                                                                                                 </span>--}}
                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                    <div class="row">
                                                                                                                                        <div class="col-12">
                                                                                                                                            <div class="form-group">
                                                                                                                                                <input type="hidden" name="questionType1" id="questionType1{{$lmsSingleQuestion->id}}" value="{{$lmsSingleQuestion->qn_type}}">
                                                                                                                                                @if($lmsSingleQuestion->qn_type=="multiple")
                                                                                                                                                    <div id="divMultiple1">
                                                                                                                                                        <label class="text-success form-label">Answer</label>
                                                                                                                                                        <table id="answerMultiple{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                                                                                                                            @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                                                @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                                    <tr id="multiSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                                                                                                                        <td>
                                                                                                                                                                            @if($lmsSingleAnswers->correct==1)
                                                                                                                                                                                <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="radio" name="multipleCorrect{{$lmsSingleAnswers->qn_id}}" checked value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                                <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>                                                                                                                          @else
                                                                                                                                                                                <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="radio" name="multipleCorrect{{$lmsSingleAnswers->qn_id}}" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                                <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>                                                                                                                                  @endif
                                                                                                                                                                        </td>
                                                                                                                                                                        <td>
                                                                                                                                                                            <input type="text" class="form-control mathjax_append" value="{{$lmsSingleAnswers->answer}}" name="answerMultiple[{{$lmsSingleAnswers->id}}]">
                                                                                                                                                                            <span class="material-input"></span>
                                                                                                                                                                        </td>

                                                                                                                                                                        <td>
                                                                                                                                                                            <i class="glyphicon glyphicon-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="multiple" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                                                                                                                        </td>
                                                                                                                                                                    </tr>
                                                                                                                                                                @endif
                                                                                                                                                            @endforeach
                                                                                                                                                        </table>
                                                                                                                                                        <i style="margin-left: 13%;color: blue" class="glyphicon glyphicon-plus editAddMultipleOption" data-content="{{$lmsSingleQuestion->id}}">Add Option</i>
                                                                                                                                                    </div>
                                                                                                                                                @elseif($lmsSingleQuestion->qn_type=="checkbox")
                                                                                                                                                    <div id="divCheck1">
                                                                                                                                                        <label class="text-success form-label">Answer</label>
                                                                                                                                                        <table id="answerCheckbox{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                                                                                                                            @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                                                @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                                    <tr id="checkSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                                                                                                                        <td>
                                                                                                                                                                            @if($lmsSingleAnswers->correct==1)
                                                                                                                                                                                <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="checkbox" name="checkboxCorrect{{$lmsSingleQuestion->id}}[]" checked value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                                <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>
                                                                                                                                                                            @else
                                                                                                                                                                                <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="checkbox" name="checkboxCorrect{{$lmsSingleQuestion->id}}[]" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                                <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>
                                                                                                                                                                            @endif
                                                                                                                                                                        </td>
                                                                                                                                                                        <td>
                                                                                                                                                                            <input type="text" class="form-control mathjax_append" name="answerCheckbox[{{$lmsSingleAnswers->id}}]" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                            <span class="material-input"></span>
                                                                                                                                                                        </td>
                                                                                                                                                                        <td>
                                                                                                                                                                            <i class="glyphicon glyphicon-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="check" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                                                                                                                        </td>
                                                                                                                                                                    </tr>
                                                                                                                                                                @endif
                                                                                                                                                            @endforeach

                                                                                                                                                        </table>
                                                                                                                                                        <i style="margin-left: 13%;color: blue" class="glyphicon glyphicon-plus editAddCheckboxOption" data-content="{{$lmsSingleQuestion->id}}">Add Option</i>
                                                                                                                                                    </div>
                                                                                                                                                @elseif($lmsSingleQuestion->qn_type=="trueFalse")
                                                                                                                                                    <div id="divTrueFalse1">
                                                                                                                                                        <label class="text-success form-label">Answer</label>
                                                                                                                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                                @if($lmsSingleAnswers->correct==1)
                                                                                                                                                                    <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" style="margin-left: 10%" type="radio" name="trueFalseCorrectUpdate" checked value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                    <label class="form-check-label" for="{{$lmsSingleAnswers->id}}">{{$lmsSingleAnswers->answer}}</label>
                                                                                                                                                                @else
                                                                                                                                                                    <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" style="margin-left: 10%" type="radio" name="trueFalseCorrectUpdate" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                    <label class="form-check-label" for="{{$lmsSingleAnswers->id}}">{{$lmsSingleAnswers->answer}}</label>

                                                                                                                                                                @endif
                                                                                                                                                            @endif
                                                                                                                                                        @endforeach
                                                                                                                                                    </div>
                                                                                                                                                @elseif($lmsSingleQuestion->qn_type=="blank")
                                                                                                                                                    <div id="blank1">
                                                                                                                                                        <label class="text-success form-label">Answer</label>
                                                                                                                                                        <table id="answerBlank{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                                                                                                                            @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                                                @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                                    <tr id="blankSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                                                                                                                        <td>
                                                                                                                                                                            <input type="text" class="form-control mathjax_append" name="answerBlank[{{$lmsSingleAnswers->id}}]" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                                            <span class="material-input"></span>
                                                                                                                                                                        </td>
                                                                                                                                                                        <td>
                                                                                                                                                                            <i class="glyphicon glyphicon-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="blank" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                                                                                                                        </td>
                                                                                                                                                                    </tr>
                                                                                                                                                                @endif
                                                                                                                                                            @endforeach
                                                                                                                                                        </table>
                                                                                                                                                        <i style="margin-left: 10%;margin-top: 1%;color: blue" class="glyphicon glyphicon-plus editAddBlankOption" data-content="{{$lmsSingleQuestion->id}}">Add Blank</i>
                                                                                                                                                    </div>
                                                                                                                                                @elseif($lmsSingleQuestion->qn_type=="essay")
                                                                                                                                                    <div id="essay1">
                                                                                                                                                        <table id="" style="margin-left: 10%" width="30%">
                                                                                                                                                            <tr>
                                                                                                                                                                <td><label for="">Max. character</label></td>
                                                                                                                                                                <td><input type="text" class="form-control numericData" name="maxChar" value="{{$lmsSingleQuestion->max_char}}" placeholder="Maximum allowed chars.."></td>
                                                                                                                                                            </tr>
                                                                                                                                                        </table>
                                                                                                                                                    </div>
                                                                                                                                                @elseif($lmsSingleQuestion->qn_type=="document")
                                                                                                                                                    <div id="document1">
                                                                                                                                                        <table id="" style="margin-left: 10%" width="50%">
                                                                                                                                                            <tr>
                                                                                                                                                                <td>Max. File Size</td>
                                                                                                                                                                <td><input type="text" class="form-control numericData" name="maxFileSize" value="{{$lmsSingleQuestion->max_file_size}}" placeholder="Maximum allowed file size (in MB)"></td>
                                                                                                                                                            </tr>
                                                                                                                                                            <tr>
                                                                                                                                                                <td>Allowed File Type</td>
                                                                                                                                                                <td>
                                                                                                                                                                    @foreach($allFileType as $singleFileType)
                                                                                                                                                                        @php $check=0; @endphp
                                                                                                                                                                        @foreach($lmsQuestionSelectedFileType as $singleQuestionSelectedFileType)
                                                                                                                                                                            @if(($lmsSingleQuestion->id==$singleQuestionSelectedFileType->qn_id)&&($singleFileType->id==$singleQuestionSelectedFileType->file_type_id))
                                                                                                                                                                                @php $check=$singleFileType->id; @endphp
                                                                                                                                                                            @endif
                                                                                                                                                                        @endforeach

                                                                                                                                                                        @if($check===$singleFileType->id)
                                                                                                                                                                            <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'" type="checkbox" name="fileType[]" checked value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                                                                                                                            <label class="form-check-label" for="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'">
                                                                                                                                                                                {{$singleFileType->file_type}}
                                                                                                                                                                            </label>                                                                                                                    @else
                                                                                                                                                                            <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'" type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                                                                                                                            <label class="form-check-label" for="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'">{{$singleFileType->file_type}}</label>
                                                                                                                                                                        @endif
                                                                                                                                                                    @endforeach
                                                                                                                                                                </td>
                                                                                                                                                            </tr>
                                                                                                                                                        </table>
                                                                                                                                                    </div>
                                                                                                                                                @endif
                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                    <div class="row">
                                                                                                                                        <div class="col-12" align="right">
                                                                                                                                            <input type="hidden" value="0" name="edit" id="edit{{$lmsSingleQuestion->id}}">
                                                                                                                                            <input type="hidden" value="{{$lmsSingleQuestion->id}}" name="qnId">
                                                                                                                                            <input type="submit" class="btn btn-success" value="Update">
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                </div>
                                                                                                                            </form>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        </div>
                                                                                                    </li>
                                                                                                </ol>
                                                                                            </li>
                                                                                        </ol>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            {{--<div class="panel panel-default mb-4">
                                                                                <div class="panel-heading">
                                                                                    <a class="collapse-indicator-plus" data-bs-toggle="collapse" data-parent="#accCategory" href="#cat{{$singleCategory->id}}" aria-expanded="false" style="color: white">
                                                                                        <div class="row bg-success p-1">
                                                                                            <div class="col-6">
                                                                                    <h4 class="panel-title1 ">
                                                                                        {{$singleCategory->title}}
                                                                                    </h4>
                                                                                            </div>
                                                                                            <div align="right" class="col-6">
                                                                                                <i class="fa fa-chevron-down"  data-parent="#accCategory" href="#cat{{$singleCategory->id}}" data-bs-toggle="collapse"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        </a>
                                                                                </div>
                                                                                <div id="cat{{$singleCategory->id}}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                                    <div class="panel-body">

                                                                                            @foreach($lmsQuestions as $lmsSingleQuestion)
                                                                                                @if($singleCategory->id==$lmsSingleQuestion->qbCategory_id)
                                                                                                    <div class="panel mb-4 " id="question{{$lmsSingleQuestion->id}}">
                                                                                                        <div class="panel-heading bg-secondary-light" role="tab" id="headingOne">

                                                                                                                    <div class="row p-2" id="headingOne">
                                                                                                                        <div class="col">
                                                                                                                            <span class="cus-style_math" style="padding: 0; font-size: 12px;">
                                                                                                                                 --}}{{--@php
                                                                                                                                   $question = $lmsSingleQuestion->question;
                                                                                                                                   $c_q = str_replace(' ', '\,', $question);
                                                                                                                                @endphp
                                                                                                                                 \[\mathsf{ {!!$c_q!!} ({{$lmsSingleQuestion->qn_type}}) }\]--}}{{--
                                                                                                                                 {!!$lmsSingleQuestion->question!!} ({{$lmsSingleQuestion->qn_type}})
                                                                                                                            </span>
                                                                                                                          </div>

                                                                                                                          <div class="col col-sm-1">
                                                                                                                            <div style="float:right; ">
                                                                                                                                <i class="fa fa-chevron-down"  data-parent="#accordion" href="#qn{{$lmsSingleQuestion->id}}" data-bs-toggle="collapse" style="color: #ff685c;font-size: 17px;"></i>
                                                                                                                                &nbsp;<i class="fa fa-trash" data-tooltip="delete section" style="color: red;font-size: 17px;" onclick="deleteQuestion('{{$lmsSingleQuestion->id}}')"></i>
                                                                                                                            </div>
                                                                                                                          </div>
                                                                                                                    </div>



                                                                                                        </div>
                                                                                                        <div id="qn{{$lmsSingleQuestion->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                                                                                            <form action="{{route('update-question')}}" method="post">
                                                                                                                @csrf
                                                                                                                <div class="panel-body">
                                                                                                                <div class="row">
                                                                                                                    <div class="col-6">
                                                                                                                        <div class="form-group">
                                                                                                                            <label class="form-label">Category</label>
                                                                                                                            <select name="questionCategory" id="questionCategory{{$lmsSingleQuestion->id}}" class="form-control" required style="border:1px solid #e3ebf3">
                                                                                                                                <option value="" selected hidden>Select Category</option>
                                                                                                                                @foreach($allCategories as $singleCategories)
                                                                                                                                    <option value="{{$singleCategories->id}}" @if($singleCategories->id==$lmsSingleQuestion->qbCategory_id) selected @endif>{{$singleCategories->title}}</option>
                                                                                                                                @endforeach
                                                                                                                            </select>

                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                    <div class="col-6">
                                                                                                                        <div class="form-group">
                                                                                                                            <label class="form-label">Marks</label>
                                                                                                                            <input type="text" name="qnMark" id="qnMark{{$lmsSingleQuestion->id}}" class="form-control numericData" required value="{{$lmsSingleQuestion->mark}}">
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="row">
                                                                                                                    <div class="col-6">
                                                                                                                        <div class="form-group">
                                                                                                                            <label class="form-label">Question</label>
                                                                                                                            <textarea name="questionTitle" required class="form-control ckeditor" id="questionTitle{{$lmsSingleQuestion->id}}" cols="25" rows="2">{{$lmsSingleQuestion->question}}</textarea>
                                                                                                                             <span>
                                                                                                                                 @php
                                                                                                                                   $question = $lmsSingleQuestion->question;
                                                                                                                                   $c_q = str_replace(' ', '\,', $question);
                                                                                                                                   $c_q = str_replace('<p>', '', $c_q);
                                                                                                                                    $c_q = str_replace('</p>', '', $c_q);
                                                                                                                                @endphp
                                                                                                                                \[\mathsf{ {!!$c_q!!} }\]
                                                                                                                                 {!!$question = $lmsSingleQuestion->question;!!}
                                                                                                                             </span>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                    <div class="col-6">
                                                                                                                        <div class="form-group">
                                                                                                                            <label class="form-label">Description</label>
                                                                                                                            <textarea name="questionDescription" required class="form-control ckeditor" id="questionDescription{{$lmsSingleQuestion->id}}" cols="25" rows="2">{{$lmsSingleQuestion->description}}</textarea>
                                                                                                                             <span>
                                                                                                                                 @php
                                                                                                                                   $description = $lmsSingleQuestion->description;
                                                                                                                                   $c_description = str_replace(' ', '\,', $description);
                                                                                                                                @endphp
                                                                                                                                \[\mathsf{ {!!$c_description!!} }\]
                                                                                                                                 {!!$lmsSingleQuestion->description!!}
                                                                                                                             </span>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="row">
                                                                                                                    <div class="col-12">
                                                                                                                        <div class="form-group">
                                                                                                                            <input type="hidden" name="questionType1" id="questionType1{{$lmsSingleQuestion->id}}" value="{{$lmsSingleQuestion->qn_type}}">
                                                                                                                            @if($lmsSingleQuestion->qn_type=="multiple")
                                                                                                                                <div id="divMultiple1">
                                                                                                                                    <label class="form-label">Answer</label>
                                                                                                                                    <table id="answerMultiple{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                                                                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                <tr id="multiSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                                                                                                    <td>
                                                                                                                                                        @if($lmsSingleAnswers->correct==1)
                                                                                                                                                            <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="radio" name="multipleCorrect{{$lmsSingleAnswers->qn_id}}" checked value="{{$lmsSingleAnswers->answer}}">
                              <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>                                                                                                                          @else
                                                                                                                                                            <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="radio" name="multipleCorrect{{$lmsSingleAnswers->qn_id}}" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                            <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>                                                                                                                                  @endif
                                                                                                                                                    </td>
                                                                                                                                                    <td>
                                                                                                                                                        <input type="text" class="form-control mathjax_append" value="{{$lmsSingleAnswers->answer}}" name="answerMultiple[{{$lmsSingleAnswers->id}}]">
                                                                                                                                                        <span class="material-input"></span>
                                                                                                                                                    </td>

                                                                                                                                                    <td>
                                                                                                                                                        <i class="fa fa-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="multiple" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                                                                                                    </td>
                                                                                                                                                </tr>
                                                                                                                                            @endif
                                                                                                                                        @endforeach
                                                                                                                                    </table>
                                                                                                                                    <i style="margin-left: 13%;color: blue" class="fa fa-plus editAddMultipleOption" data-content="{{$lmsSingleQuestion->id}}">Add Option</i>
                                                                                                                                </div>
                                                                                                                            @elseif($lmsSingleQuestion->qn_type=="checkbox")
                                                                                                                                <div id="divCheck1">
                                                                                                                                    <label class="form-label">Answer</label>
                                                                                                                                    <table id="answerCheckbox{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                                                                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                <tr id="checkSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                                                                                                    <td>
                                                                                                                                                        @if($lmsSingleAnswers->correct==1)
                                                                                                                                                            <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="checkbox" name="checkboxCorrect{{$lmsSingleQuestion->id}}[]" checked value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                            <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>
                                                                                                                                                        @else
                                                                                                                                                            <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" type="checkbox" name="checkboxCorrect{{$lmsSingleQuestion->id}}[]" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                            <label class="form-check-label" for="{{$lmsSingleAnswers->id}}"></label>
                                                                                                                                                        @endif
                                                                                                                                                    </td>
                                                                                                                                                    <td>
                                                                                                                                                        <input type="text" class="form-control mathjax_append" name="answerCheckbox[{{$lmsSingleAnswers->id}}]" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                        <span class="material-input"></span>
                                                                                                                                                    </td>
                                                                                                                                                    <td>
                                                                                                                                                        <i class="fa fa-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="check" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                                                                                                    </td>
                                                                                                                                                </tr>
                                                                                                                                            @endif
                                                                                                                                        @endforeach

                                                                                                                                    </table>
                                                                                                                                    <i style="margin-left: 13%;color: blue" class="fa fa-plus editAddCheckboxOption" data-content="{{$lmsSingleQuestion->id}}">Add Option</i>
                                                                                                                                </div>
                                                                                                                            @elseif($lmsSingleQuestion->qn_type=="trueFalse")
                                                                                                                                <div id="divTrueFalse1">
                                                                                                                                    <label class="form-label">Answer</label>
                                                                                                                                    @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                        @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                            @if($lmsSingleAnswers->correct==1)
                                                                                                                                                <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" style="margin-left: 10%" type="radio" name="trueFalseCorrectUpdate" checked value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                            <label class="form-check-label" for="{{$lmsSingleAnswers->id}}">{{$lmsSingleAnswers->answer}}</label>
                                                                                                                                            @else
                                                                                                                                                <input class="form-check-input filled-in chk-col-primary" id="{{$lmsSingleAnswers->id}}" style="margin-left: 10%" type="radio" name="trueFalseCorrectUpdate" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                            <label class="form-check-label" for="{{$lmsSingleAnswers->id}}">{{$lmsSingleAnswers->answer}}</label>

                                                                                                                                            @endif
                                                                                                                                        @endif
                                                                                                                                    @endforeach
                                                                                                                                </div>
                                                                                                                            @elseif($lmsSingleQuestion->qn_type=="blank")
                                                                                                                                <div id="blank1">
                                                                                                                                    <label class="form-label">Answer</label>
                                                                                                                                    <table id="answerBlank{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                                                                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                                                                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                                                                                                <tr id="blankSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                                                                                                    <td>
                                                                                                                                                        <input type="text" class="form-control mathjax_append" name="answerBlank[{{$lmsSingleAnswers->id}}]" value="{{$lmsSingleAnswers->answer}}">
                                                                                                                                                        <span class="material-input"></span>
                                                                                                                                                    </td>
                                                                                                                                                    <td>
                                                                                                                                                        <i class="fa fa-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="blank" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                                                                                                    </td>
                                                                                                                                                </tr>
                                                                                                                                            @endif
                                                                                                                                        @endforeach
                                                                                                                                    </table>
                                                                                                                                    <i style="margin-left: 10%;margin-top: 1%;color: blue" class="fa fa-plus editAddBlankOption" data-content="{{$lmsSingleQuestion->id}}">Add Blank</i>
                                                                                                                                </div>
                                                                                                                            @elseif($lmsSingleQuestion->qn_type=="essay")
                                                                                                                                <div id="essay1">
                                                                                                                                    <table id="" style="margin-left: 10%" width="30%">
                                                                                                                                        <tr>
                                                                                                                                            <td><label for="">Max. character</label></td>
                                                                                                                                            <td><input type="text" class="form-control numericData" name="maxChar" value="{{$lmsSingleQuestion->max_char}}" placeholder="Maximum allowed chars.."></td>
                                                                                                                                        </tr>
                                                                                                                                    </table>
                                                                                                                                </div>
                                                                                                                            @elseif($lmsSingleQuestion->qn_type=="document")
                                                                                                                                <div id="document1">
                                                                                                                                    <table id="" style="margin-left: 10%" width="50%">
                                                                                                                                        <tr>
                                                                                                                                            <td>Max. File Size</td>
                                                                                                                                            <td><input type="text" class="form-control numericData" name="maxFileSize" value="{{$lmsSingleQuestion->max_file_size}}" placeholder="Maximum allowed file size (in MB)"></td>
                                                                                                                                        </tr>
                                                                                                                                        <tr>
                                                                                                                                            <td>Allowed File Type</td>
                                                                                                                                            <td>
                                                                                                                                                @foreach($allFileType as $singleFileType)
                                                                                                                                                    @php $check=0; @endphp
                                                                                                                                                    @foreach($lmsQuestionSelectedFileType as $singleQuestionSelectedFileType)
                                                                                                                                                        @if(($lmsSingleQuestion->id==$singleQuestionSelectedFileType->qn_id)&&($singleFileType->id==$singleQuestionSelectedFileType->file_type_id))
                                                                                                                                                            @php $check=$singleFileType->id; @endphp
                                                                                                                                                        @endif
                                                                                                                                                    @endforeach

                                                                                                                                                    @if($check===$singleFileType->id)
                                                                                                                                                        <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'" type="checkbox" name="fileType[]" checked value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                               <label class="form-check-label" for="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'">
                                   {{$singleFileType->file_type}}
                               </label>                                                                                                                    @else
                                                                                                                                                        <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'" type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                                                                                                        <label class="form-check-label" for="'{{$singleFileType->id}}','{{$lmsSingleAnswers->id}}'">{{$singleFileType->file_type}}</label>
                                                                                                                                                    @endif
                                                                                                                                                @endforeach
                                                                                                                                            </td>
                                                                                                                                        </tr>
                                                                                                                                    </table>
                                                                                                                                </div>
                                                                                                                            @endif
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="row">
                                                                                                                    <div class="col-12" align="right">
                                                                                                                        <input type="hidden" value="0" name="edit" id="edit{{$lmsSingleQuestion->id}}">
                                                                                                                        <input type="hidden" value="{{$lmsSingleQuestion->id}}" name="qnId">
                                                                                                                        <button type="submit" class="btn btn-success">Update</button>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            </form>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endforeach

                                                                                    </div>
                                                                                </div>
                                                                            </div>--}}
                                                                        @endforeach
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab2">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">Categories</span>
                                                                </div>
                                                                <div class="col-6">
                                                                    <span style="margin-bottom: 5px; margin-left: 78%">
                                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">Add Category</button>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="table-responsive">
                                                                    <table id="tblCategory" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                                        <thead class="bg-secondary" style="text-align: center">
                                                                        <tr>
                                                                            <th class="wd-15p">Sl No</th>
                                                                            <th class="wd-15p">Name</th>
                                                                            <th class="wd-20p">Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody  style="text-align: center">
                                                                        @php $sl=0; @endphp
                                                                        @foreach($allCategories as $singleCategories)
                                                                            <tr id="category{{$singleCategories->id}}">
                                                                                <td>{{++$sl}}</td>
                                                                                <td>{{$singleCategories->title}}</td>
                                                                                <td align="center">
                                                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#myModalEdit"><i class="ti ti-pencil editCategory" data-content="{{$singleCategories->id}}" style="color: #bd22bd"></i></a>&nbsp;&nbsp;
                                                                                    <a class="tooltip-toggle" data-tooltip="Delete" ><i class="glyphicon glyphicon-trash deleteCategory" data-content="{{$singleCategories->id}}" style="color: red;"></i></a>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab3">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">Import</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="padding: 20px;margin: auto;">
                                                            <div class="card" style="width: 30rem; padding:5px; margin-left: 35%">
                                                                <div class="card-header" style="font-size:18px">
                                                                    <b>Import Question</b>
                                                                </div>
                                                                <form action="{{ route('import_question_bank') }}" method="post" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div style="padding-top: 10px; padding-bottom: 10px;">
                                                                        <input class="form-control" type="file" name="excel_file" id="excel_file">
                                                                    </div>
                                                                    <select name="qbCategory_id" id="qbCategory_id" class="form-control" required>
                                                                        <option value="" selected hidden>Select Category</option>
                                                                        @foreach($allCategories as $singleCategories)
                                                                            <option value="{{$singleCategories->id}}">{{$singleCategories->title}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <div style="padding-top: 10px; padding-bottom:20px; text-align:center">
                                                                        <button type="submit" class="btn btn-primary" style="width: 100%">Import</button>
                                                                    </div>
                                                                </form>
                                                                <div style="font-size: 13px; text-align:center;">
                                                                    <span style="padding-right:5px;"><a href="{{ route('download_excel_file') }}">Download Sample Excel File</a> </span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane m-t-10 fade" id="tab4">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                                    <span style="margin-bottom: 5px">Export</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="row" style="padding: 20px;margin: auto;">
                                                            <div class="card" style="width: 30rem; padding:5px; margin-left: 35%">
                                                                <div class="card-header" style="font-size:18px">
                                                                    <b>Export Question</b>
                                                                </div>
                                                                <form action="{{ route('export_question_bank') }}" method="get" enctype="multipart/form-data">
                                                                    <select name="exportCategory" id="exportCategory" class="form-control" required>
                                                                        <option value="" selected hidden>Select Category</option>
                                                                        @foreach($allCategories as $singleCategories)
                                                                            <option value="{{$singleCategories->id}}">{{$singleCategories->title}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <div style="padding-top: 10px; padding-bottom:20px; text-align:center">
                                                                        <button type="submit" class="btn btn-primary" style="width: 100%">Export</button>
                                                                    </div>
                                                                </form>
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




            {{--<nav class="navbar navbar-expand-sm bg-secondary navbar-dark">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <h4><a class="nav-link" data-content="question">Questions</a></h4>
                    </li>
                    <li class="nav-item">
                        <h4><a class="nav-link" data-content="category">Categories</a></h4>
                    </li>
                    <li class="nav-item">
                        <h4><a class="nav-link" data-content="import">Import</a></h4>
                    </li>
                    <li class="nav-item">
                        <h4><a class="nav-link" data-content="export">Export</a></h4>
                    </li>
                </ul>
            </nav>


            <div id="questionDiv">
                <div class="row" style="margin-top: 1%;margin-bottom: 1%">
                    <div class="col-md-6">
                        <span style="font-weight: bold;font-size: 15px">Questions</span>
                    </div>
                    <div class="col-md-6">
                        <div align="right">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">Add Question</button>
                            <ul class="dropdown-menu">
                                <li><a class="questionType" data-toggle="modal" data-target="#myQuestionModal" data-content="multipleChoice">Multiple Choice</a></li>
                                <li><a class="questionType" data-toggle="modal" data-target="#myQuestionModal" data-content="checkbox">Checkbox</a></li>
                                <li><a class="questionType" data-toggle="modal" data-target="#myQuestionModal" data-content="trueFalse">True/False</a></li>
                                <li><a class="questionType" data-toggle="modal" data-target="#myQuestionModal" data-content="fillBlank">Fill in the Blanks</a></li>
                                <li><a class="questionType" data-toggle="modal" data-target="#myQuestionModal" data-content="essay">Essay</a></li>
                                <li><a class="questionType" data-toggle="modal" data-target="#myQuestionModal" data-content="document">Upload Document</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <hr>
                <ul>
                    <li>Multiple choice types of questions can have only one option as a correct answer and hence the user can select only one option while attempting this type of questions.</li>
                    <li>Checkbox type of question can have multiple options as correct answers and hence the user can select multiple options while attempting this type of questions.</li>
                    <li>The System cannot automatically mark(grade) the answers as correct or incorrect for Essay and file upload types of questions and hence the answers for these types of questions cannot be auto-reviewed. Admin manually needs to review, mark(grade) the answers and assign the scores.</li>
                    <li>Adding a new question and/or deleting an existing question is not allowed, when the quiz is in "Live" mode or at least one user has attempted the quiz and the same restriction is applied with options add and/or delete.</li>
                </ul>

                --}}{{--@foreach($allCategories as $singleCategory)
                    <div class="form-control btn btn-primary" style="font-size: 15px;margin-bottom: 1%;padding-bottom: 4%"
                         data-toggle="collapse"
                         data-target="#1cat{{$singleCategory->id}}"
                         aria-expanded="true" aria-controls="CategoryQuestions"
                    >{{$singleCategory->title}}</div>
                    <div class="collapse" id="1cat{{$singleCategory->id}}">
                        @foreach($lmsQuestions as $lmsSingleQuestion)
                            @if($singleCategory->id==$lmsSingleQuestion->qbCategory_id)
                                <div id="question{{$lmsSingleQuestion->id}}" >
                                    <div class="row" style="background: #80bdff;">
                                        <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse"
                                             data-target="#1qn{{$lmsSingleQuestion->id}}"
                                             aria-expanded="true" aria-controls="studentDetails">
                                            <b>{!!$lmsSingleQuestion->question!!}</b>
                                        </div>
                                        <div class="col-sm-3" align="right" style="padding-right: 5%;size: 20px;padding-top: 1%;">
                                            <button style="padding:0px" class="btn btn-link"
                                                    data-toggle="collapse"
                                                    data-target="#qn{{$lmsSingleQuestion->id}}"
                                                    aria-expanded="true" aria-controls="studentDetails">
                                                <i class="fas fa-cog" style="font-size: 15px"></i>
                                            </button>&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red;font-size: 13px" onclick="deleteQuestion('{{$lmsSingleQuestion->id}}')"></i>
                                        </div>
                                    </div>

                                    <div class="collapse" id="1qn{{$lmsSingleQuestion->id}}">
                                        <form action="{{route('update-question')}}" method="post">
                                            @csrf
                                            <label for="questionCategory">Category</label>
                                            <select name="questionCategory" id="questionCategory" class="form-control" required>
                                                <option value="" selected hidden>Select Category</option>
                                                @foreach($allCategories as $singleCategories)
                                                    @if($singleCategories->id==$lmsSingleQuestion->qbCategory_id)
                                                        <option value="{{$singleCategories->id}}" selected>{{$singleCategories->title}}</option>
                                                    @else
                                                        <option value="{{$singleCategories->id}}">{{$singleCategories->title}}</option>
                                                    @endif
                                                @endforeach
                                            </select>

                                            <br>
                                            <label for="questionTitle">Question</label><br>
                                            <textarea name="questionTitle" required class="form-control ckeditor" id="questionTitle" cols="25" rows="3">{{$lmsSingleQuestion->question}}</textarea>
                                            <br><label for="questionDescription">Description</label><br>
                                            <textarea name="questionDescription" required class="form-control ckeditor" id="questionDescription" cols="25" rows="5">{{$lmsSingleQuestion->description}}</textarea>
                                            <br>

                                            <table id="" style="margin-left: 10%" width="30%">
                                                <tr>
                                                    <td><label for="qnMark">Mark</label></td>
                                                    <td><input type="number" name="qnMark" id="qnMark" class="form-control" required value="{{$lmsSingleQuestion->mark}}"></td>
                                                </tr>
                                            </table>

                                            <input type="hidden" name="questionType1" id="questionType1" value="{{$lmsSingleQuestion->qn_type}}">
                                            @if($lmsSingleQuestion->qn_type=="multiple")
                                                <div id="divMultiple1">
                                                    <br>Answers
                                                    <table id="answerMultiple{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                <tr id="multiSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                    <td>
                                                                        @if($lmsSingleAnswers->correct==1)
                                                                            <input type="radio" name="multipleCorrect{{$lmsSingleQuestion->id}}" checked>
                                                                        @else
                                                                            <input type="radio" name="multipleCorrect{{$lmsSingleQuestion->id}}">
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control" value="{{$lmsSingleAnswers->answer}}" name="answerMultiple[{{$lmsSingleAnswers->id}}]">
                                                                    </td>
                                                                    <td>
                                                                        <i class="fa fa-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="multiple" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </table>

                                                    <i style="margin-left: 13%;color: blue" class="fa fa-plus editAddMultipleOption" data-content="{{$lmsSingleQuestion->id}}">Add Option</i>

                                                </div>
                                            @elseif($lmsSingleQuestion->qn_type=="checkbox")
                                                <div id="divCheck1">
                                                    Checkbox
                                                    <br>Answers
                                                    <table id="answerCheckbox{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                <tr id="checkSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                    <td>
                                                                        @if($lmsSingleAnswers->correct==1)
                                                                            <input type="checkbox" name="checkboxCorrect{{$lmsSingleQuestion->id}}" checked>
                                                                        @else
                                                                            <input type="checkbox" name="checkboxCorrect{{$lmsSingleQuestion->id}}">
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control" name="answerCheckbox[{{$lmsSingleAnswers->id}}]" value="{{$lmsSingleAnswers->answer}}">
                                                                    </td>
                                                                    <td>
                                                                        <i class="fa fa-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="check" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach

                                                    </table>

                                                    <i style="margin-left: 13%;color: blue" class="fa fa-plus editAddCheckboxOption" data-content="{{$lmsSingleQuestion->id}}">Add Option</i>
                                                </div>

                                            @elseif($lmsSingleQuestion->qn_type=="trueFalse")
                                                <div id="divTrueFalse1">
                                                    <span style="font-size: 17px">Answer</span>
                                                    <br>
                                                    @foreach($lmsAnswers as $lmsSingleAnswers)
                                                        @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                            @if($lmsSingleAnswers->correct==1)
                                                                <input style="margin-left: 10%" type="radio" name="trueFalseCorrect{{$lmsSingleQuestion->id}}" checked>
                                                                <span style="font-size: 15px">{{$lmsSingleAnswers->answer}}</span>
                                                            @else
                                                                <input style="margin-left: 10%" type="radio" name="trueFalseCorrect{{$lmsSingleQuestion->id}}">
                                                                <span style="font-size: 15px">{{$lmsSingleAnswers->answer}}</span>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>

                                            @elseif($lmsSingleQuestion->qn_type=="blank")
                                                <div id="blank1">
                                                    <span style="font-size: 17px">Answer</span>
                                                    <br>
                                                    <table id="answerBlank{{$lmsSingleQuestion->id}}" style="margin-left: 10%" width="50%">
                                                        @foreach($lmsAnswers as $lmsSingleAnswers)
                                                            @if($lmsSingleAnswers->qn_id==$lmsSingleQuestion->id)
                                                                <tr id="blankSingleAnswer{{$lmsSingleAnswers->id}}">
                                                                    <td>
                                                                        <input type="text" class="form-control" name="answerBlank[{{$lmsSingleAnswers->id}}]" value="{{$lmsSingleAnswers->answer}}">
                                                                    </td>
                                                                    <td>
                                                                        <i class="fa fa-trash deleteOptionPermanent" data-content="{{$lmsSingleAnswers->id}}" data-title="blank" style="color: red;font-size: 15px;margin-left: 40%"></i>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </table>

                                                    <i style="margin-left: 10%;margin-top: 1%;color: blue" class="fa fa-plus editAddBlankOption" data-content="{{$lmsSingleQuestion->id}}">Add Blank</i>
                                                </div>

                                            @elseif($lmsSingleQuestion->qn_type=="essay")
                                                <div id="essay1">
                                                    <table id="" style="margin-left: 10%" width="30%">
                                                        <tr>
                                                            <td><label for="">Max. character</label></td>
                                                            <td><input type="number" class="form-control" name="maxChar" value="{{$lmsSingleQuestion->max_char}}" placeholder="Maximum allowed chars.."></td>
                                                        </tr>
                                                    </table>
                                                </div>

                                            @elseif($lmsSingleQuestion->qn_type=="document")
                                                <div id="document1">
                                                    <table id="" style="margin-left: 10%" width="50%">
                                                        <tr>
                                                            <td>Max. File Size</td>
                                                            <td><input type="number" class="form-control" name="maxFileSize" value="{{$lmsSingleQuestion->max_file_size}}" placeholder="Maximum allowed file size (in MB)"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Allowed File Type</td>
                                                            <td>
                                                                @foreach($allFileType as $singleFileType)
                                                                    @php $check=0; @endphp
                                                                    @foreach($lmsQuestionSelectedFileType as $singleQuestionSelectedFileType)
                                                                        @if(($lmsSingleQuestion->id==$singleQuestionSelectedFileType->qn_id)&&($singleFileType->id==$singleQuestionSelectedFileType->file_type_id))
                                                                            @php $check=$singleFileType->id; @endphp
                                                                        @endif
                                                                    @endforeach

                                                                    @if($check===$singleFileType->id)
                                                                        <input type="checkbox" name="fileType[]" checked value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                                    @else
                                                                        <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif
                                            <input type="hidden" value="0" name="edit" id="edit{{$lmsSingleQuestion->id}}">
                                            <input type="hidden" value="{{$lmsSingleQuestion->id}}" name="qnId">
                                            <div align="right"><button type="submit" class="btn btn-primary">Update</button></div>
                                        </form>

                                    </div>
                                    <br>

                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach--}}{{--

            </div>
            <div id="categoryDiv" hidden>
                <div class="row" style="margin-top: 1%;margin-bottom: 1%">
                    <div class="col-md-6">
                        <span style="font-weight: bold;font-size: 15px">Categories</span>
                    </div>
                    <div class="col-md-6">
                        <div align="right">
                            <button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add Category</button>
                        </div>
                    </div>
                </div>

                <table width="50%" class="table">
                    <tr><th>sl.no</th>
                        <th>Name</th>
                        <th>Actions</th></tr>
                    @php $sl=0; @endphp
                    @foreach($allCategories as $singleCategories)
                        @php $sl++; @endphp
                        <tr id="category{{$singleCategories->id}}">
                            <td>{{$sl}}</td>
                            <td>{{$singleCategories->title}}</td>
                            <td>
                                <i class="fa fa-edit editCategory" data-toggle="modal" data-target="#myModalEdit" data-content="{{$singleCategories->id}}" style="color: #0000FF"></i>&nbsp;&nbsp;
                                <i class="fa fa-trash deleteCategory" data-content="{{$singleCategories->id}}" style="color: red;"></i>
                            </td>
                        </tr>
                    @endforeach
                </table>



            </div>
            <div id="importDiv" hidden>
                Import
            </div>
            <div id="exportDiv" hidden>
                Export
            </div>--}}

            <!-- New Question Modal -->
            <div class="modal fade" id="myQuestionModal" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{route('save-lms-question')}}" method="post" id="formQuestion">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" id="qnType"  style="color: black">Add Question</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="questionCategory">Category</label>
                                        <select name="questionCategory" id="questionCategory" class="form-control" required>
                                            <option value="" selected hidden>Select Category</option>
                                            @foreach($allCategories as $singleCategories)
                                                <option value="{{$singleCategories->id}}">{{$singleCategories->title}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="qnMark">Mark</label>
                                        <input type="text" name="qnMark" id="qnMark" class="form-control numericData" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="questionTitle">Question</label><br>
                                        <textarea name="questionTitle" required class="form-control ckeditor" id="questionTitle" cols="25" rows="2">{{old('questionTitle')}}</textarea>

                                        <div align="right">
                                            <span class="btn btn-secondary" onclick="openMathEditor()">Math Editor</span>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="questionDescription">Description</label><br>
                                        <textarea name="questionDescription" required class="form-control ckeditor" id="questionDescription" cols="25" rows="2">{{old('questionDescription')}}</textarea>

                                    </div>
                                    <div class="col-md-12">
                                        <input type="hidden" name="questionType" id="questionType">
                                        <div id="divMultiple" hidden>
                                            Multiple
                                            <br>Answers
                                            <table id="answerMultiple" style="margin-left: 10%" width="50%">
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input id="radio1" class="form-check-input filled-in chk-col-primary" type="radio" name="multipleCorrect" onclick="selectOption(this)">
                                                        <label class="form-check-label" for="radio1"></label>
                                                        </div>
                                                        {{--<label class="custom-control" style="margin-left: 14px">
                                                            <input type="radio" class="custom-control-input clsCorrect" name="mulCorrect[]">
                                                            <input type="hidden" name="multipleCorrect[]" value="0">
                                                            <span class="custom-control-label"></span>
                                                        </label>--}}
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control mathjax_append" name="answerMultiple[]">
                                                        <span class="material-input"></span>
                                                        {{--<input type="text" class="form-control" name="answerMultiple[]" onblur="selectOption(this)">--}}
                                                    </td>
                                                    <td></td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                        <input class="form-check-input filled-in chk-col-primary" id="radio2" type="radio" name="multipleCorrect" onclick="selectOption(this)">
                                                        <label class="form-check-label" for="radio2"></label>
                                                        </div>
                                                        {{--<label class="custom-control" style="margin-left: 14px">
                                                            <input type="radio" class="custom-control-input clsCorrect" name="mulCorrect[]">
                                                            <input type="hidden" name="multipleCorrect[]" value="0">
                                                            <span class="custom-control-label"></span>
                                                        </label>--}}
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control mathjax_append" name="answerMultiple[]">
                                                        <span class="material-input"></span>
                                                        {{--<input type="text" class="form-control" name="answerMultiple[]" onblur="selectOption(this)">--}}
                                                    </td>
                                                    <td>

                                                    </td>
                                                </tr>
                                            </table>

                                            <i style="margin-left: 13%;color: blue" class="glyphicon glyphicon-plus addOption">Add Option</i>


                                        </div>
                                        <div id="divCheck" hidden>
                                            Checkbox
                                            <br>Answers
                                            <table id="answerCheckbox" style="margin-left: 10%" width="50%">
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                        <input class="form-check-input filled-in chk-col-primary" id="check1" type="checkbox" name="checkboxCorrect[]" onclick="selectOption(this)">
                                                        <label class="form-check-label" for="check1"></label>
                                                        </div>

                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control mathjax_append" name="answerCheckbox[]">
                                                        <span class="material-input"></span>
                                                        {{--<input type="text" class="form-control" name="answerCheckbox[]" onblur="selectOption(this)">--}}
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                        <input class="form-check-input filled-in chk-col-primary" id="check2" type="checkbox" name="checkboxCorrect[]" onclick="selectOption(this)">
                                                            <label class="form-check-label" for="check2"></label>
                                                        </div>

                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control mathjax_append" name="answerCheckbox[]">
                                                        <span class="material-input"></span>
                                                        {{--<input type="text" class="form-control" name="answerCheckbox[]" onblur="selectOption(this)">--}}
                                                    </td>
                                                    <td>

                                                    </td>
                                                </tr>
                                            </table>

                                            <i style="margin-left: 13%;color: blue" class="glyphicon glyphicon-plus addCheckboxOption">Add Option</i>
                                        </div>
                                        <div id="divTrueFalse" hidden>
                                            <span style="font-size: 17px">Answer</span>
                                            <br>
                                            <input class="form-check-input filled-in chk-col-primary" id="radio3" style="margin-left: 10%" type="radio" name="trueFalseCorrect" value="true" checked>
                                            <label class="form-check-label" for="radio3">True</label>

                                            <input class="form-check-input filled-in chk-col-primary" id="radio4" style="margin-left: 5%" type="radio" name="trueFalseCorrect" value="false">
                                            <label class="form-check-label" for="radio4">False</label>
                                        </div>
                                        <div id="blank" hidden>
                                            <ul>
                                                <li>Use the keyword [blank] to add blank in question.</li>
                                                <li>For multiple blanks, 1st blank will be mapped with 1st answer, 2nd blank will be mapped with 2nd answer and so on.</li>
                                                <li>Answer(s) you specify for this question is/are case insensitive.</li>
                                            </ul>
                                            <span style="font-size: 15px;font-weight: bold">Answer</span>
                                            <table id="answerBlank" style="margin-left: 10%" width="50%">
                                                <tr>
                                                    <td>
                                                        <input type="text" class="form-control mathjax_append" name="answerBlank[]" id="answerMultiple1">
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </table>

                                            <i style="margin-left: 10%;margin-top: 1%;color: blue" class="glyphicon glyphicon-plus addBlankOption">Add Blank</i>
                                        </div>
                                        <div id="essay" hidden>
                                            <table id="" style="margin-left: 10%" width="50%">
                                                <tr>
                                                    <td>Max. character </td>
                                                    <td><input type="text" class="form-control numericData" name="maxChar" placeholder="Maximum allowed chars.."></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div id="document" hidden>
                                            <div class="form-group">
                                                <label class="text-success form-label">Max. File Size</label>
                                                <input type="text" class="form-control numericData" name="maxFileSize" placeholder="Maximum allowed file size (in MB)">
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label">Allowed File Type</label>
                                                <div class="row">
                                                    @foreach($allFileType as $singleFileType)
                                                        <div class="col-2">
                                                            {{--<div class="custom-controls-stacked">
                                                                <label class="custom-control custom-checkbox">
                                                                    <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                    <span class="">{{$singleFileType->file_type}}</span>
                                                                </label>
                                                            </div>--}}

                                                            <div class="form-check-inline">
                                                                <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}}','{{$singleFileType->file_type}}'" type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                <label for="'{{$singleFileType->id}}','{{$singleFileType->file_type}}'" class="form-check-label">
                                                                    {{$singleFileType->file_type}}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            {{--<table id="" class="w-100">
                                                <tr>
                                                    <td>Max. File Size</td>
                                                    <td><input type="number" class="form-control" name="maxFileSize" placeholder="Maximum allowed file size (in MB)"></td>
                                                </tr>
                                                <tr>
                                                    <td>Allowed File Type</td>
                                                    <td>
                                                        @foreach($allFileType as $singleFileType)
                                                            <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                                        @endforeach
                                                    </td>
                                                </tr>
                                            </table>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Category Modal -->
            <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <form action="{{route('save-lms-question-bank-category')}}" method="post">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" style="color: black">Add Category</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label" for="catName">Name</label>
                                    <input type="text" value="{{old('catName')}}" class="form-control" name="catName" id="catName" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label" for="catDescription">Description</label>
                                    <textarea name="catDescription" required class="form-control" id="catDescription" cols="30" rows="3">{{old('catDescription')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="subjectId" value="{{$subId}}">
                                <input type="hidden" name="classId" value="{{$class_id}}">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Category Modal -->
            <div class="modal fade" id="myModalEdit" role="dialog">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <form action="{{route('update-lms-question-bank-category')}}" method="post">
                            <input name="_method" type="hidden" value="PUT">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" style="color: black">Update Category</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label" for="editCatName">Name</label>
                                    <input type="text" value="{{old('catName')}}" class="form-control" name="catName" id="editCatName" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label" for="editCatDescription">Description</label>
                                    <textarea name="catDescription" required class="form-control" id="editCatDescription" cols="30" rows="3">{{old('catDescription')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="categoryId" id="categoryId" value="">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection



@section('custom-script')


<script async src="{{asset('math_editor/js/tex-chtml.js')}}"></script>
<script async src="{{asset('new_UI/js/expand_collapse.js')}}"></script>

<script>




        function selectOption(that) {
            console.log($(that).val());
            var optionValue=$(that).closest('td').next('td').find('input').val();
            console.log(optionValue);
            $(that).val(optionValue);
            //console.log($(that).parent().prev().children('input').val());
            //$(that).parent().prev().children('input').val($(that).val())
        }

        function deleteQuestion(qid) {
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
                            url      : "{{route('delete-lms-question-bank-question')}}",
                            dataType : "json",
                            data: {
                                questionId  :  qid,
                                "_token"    :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    Swal.fire("Deleted!", "Question has been deleted.", "success");
                                    $('#question'+qid).remove();
                                }
                                else if (response.status==="fail"){
                                    Swal.fire("Error", response.message+" :)", "error");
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

        function deleteMultipleOption(mulSl) {
            var c = confirm('Do you want to delete');
            if (c===true){
                console.log(mulSl);
                $('#option'+mulSl).remove();
            }
        }

        function deleteEditMultipleOption(editMulSl,multiTableId) {
            var c = confirm('Do you want to delete');
            if (c===true){
                console.log(editMulSl);
                $('#editMultipleOption'+editMulSl).remove();

                var checkEdit   =   $('#edit'+multiTableId).val();
                checkEdit--;
                $('#edit'+multiTableId).val(checkEdit);
            }
        }

        function deleteEditBlankOption(editBlankSl,blankTableId) {
            var c = confirm('Do you want to delete');
            if (c===true){
                console.log(editBlankSl);
                $('#editBlankOption'+editBlankSl).remove();

                var checkEdit   =   $('#edit'+blankTableId).val();
                checkEdit--;
                $('#edit'+blankTableId).val(checkEdit);
            }
        }

        function deleteEditCheckOption(editCheckSl,checkTableId) {
            var c = confirm('Do you want to delete');
            if (c===true){
                console.log(editCheckSl);
                $('#editCheckboxOption'+editCheckSl).remove();

                var checkEdit   =   $('#edit'+checkTableId).val();
                checkEdit--;
                $('#edit'+checkTableId).val(checkEdit);
            }
        }

        function deleteCheckboxOption(checkSl) {
            var c = confirm('Do you want to delete');
            if (c===true){
                console.log(checkSl);
                $('#optionCheckbox'+checkSl).remove();
            }
        }

        function deleteBlankOption(blankSl) {
            var c = confirm('Do you want to delete');
            if (c===true){
                console.log(blankSl);
                $('#optionBlank'+blankSl).remove();
            }
        }

        function openMathEditor() {
            window.open("{{route('math_editor')}}", "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=200,left=50,width=800,height=600");
        }


        $(function () {

            $(document).on('keyup', '.mathjax_append', function(){
            //$(".mathjax_append").keyup(function(){
                var data = null;
                data = $( this ).val();
                str = data.replace(/\s/g, "\\;");
                $(this).next().empty();
                $(this).next().append('<div style="max-width: 100%;">\\['+str+'\\]</div>');

                MathJax.typesetPromise()

            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
            /*$('#questionDiv').prop('hidden',false);*/
            /*$('#categoryDiv').prop('hidden',true);
            $('#importDiv').prop('hidden',true);
            $('#exportDiv').prop('hidden',true);*/

            $('.deleteOptionPermanent').click(function () {
                var ansId       =  $(this).attr('data-content');
                var answerType  =  $(this).attr('data-title');
                console.log(answerType);
                console.log(ansId);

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
                                url      : "{{route('delete-lms-answer')}}",
                                dataType : "json",
                                data: {
                                    answerId  :  ansId,
                                    "_token"  :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        Swal.fire("Deleted!", "Answer has been deleted.", "success");
                                        if (answerType==="multiple"){
                                            console.log('m');
                                            $('#multiSingleAnswer'+ansId).remove();
                                        }
                                        else if (answerType==="check"){
                                            console.log('c');
                                            $('#checkSingleAnswer'+ansId).remove();
                                        }
                                        else if (answerType==="blank"){
                                            console.log('b');
                                            $('#blankSingleAnswer'+ansId).remove();
                                        }
                                    }
                                    else if (response.status==="fail"){
                                        Swal.fire("Error", response.message+" :)", "error");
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
            });


            var sl  =   2;
            $('.addOption').click(function () {
                sl++;
                 $('#answerMultiple').append(
                     '<tr id="option'+sl+'">'+
                     '<td>'+
                     '<div class="form-check">'+
                     '<input class="form-check-input filled-in chk-col-primary" id="'+sl+'" type="radio" name="multipleCorrect" onclick="selectOption(this)">'+
                     '<label class="form-check-label" for="'+sl+'"> '+
                     '</label>'+
                     '</div>'+
                     '</td>'+
                     '<td>'+
                     '<input type="text" name="answerMultiple[]" class="form-control mathjax_append" required>'+
                     '<span class="material-input"></span>'+
                     '</td>'+
                     '<td>'+
                     '<i class="glyphicon glyphicon-trash deleteOption" data-content="'+sl+'" onclick="deleteMultipleOption('+sl+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
                     '</td>'+
                     '</tr>'
                 );
            });

            var slEditMultipleOption  =   0;
            $('.editAddMultipleOption').click(function () {
                slEditMultipleOption++;
                var multiTableId    =   $(this).attr('data-content');

                var checkEdit   =   $('#edit'+multiTableId).val();
                checkEdit++;
                $('#edit'+multiTableId).val(checkEdit);

                console.log(multiTableId);

                $('#answerMultiple'+multiTableId).append(
                    '<tr id="editMultipleOption'+slEditMultipleOption+'">'+
                    '<td>'+
                    '<div class="form-check">'+
                    '<input id="" class="form-check-input filled-in chk-col-primary" type="radio" name="multipleCorrect'+multiTableId+'" onclick="selectOption(this)">'+
                    '<label class="form-check-label" for="">'+
                    '</label>'+
                    '</div>'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" name="editAnswerMultiple[]" class="form-control mathjax_append" required>'+
                    '<span class="material-input"></span>'+
                    '</td>'+
                    '<td>'+
                    '<i class="glyphicon glyphicon-trash deleteOption" data-content="'+slEditMultipleOption+'" onclick="deleteEditMultipleOption('+slEditMultipleOption+','+multiTableId+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });

            var slEditCheckOption  =   0;
            $('.editAddCheckboxOption').click(function () {
                slEditCheckOption++;
                var checkTableId    =   $(this).attr('data-content');

                var checkEdit   =   $('#edit'+checkTableId).val();
                checkEdit++;
                $('#edit'+checkTableId).val(checkEdit);

                console.log(checkTableId);

                $('#answerCheckbox'+checkTableId).append(
                    '<tr id="editCheckboxOption'+slEditCheckOption+'">'+
                    '<td>'+
                    '<input id="" class="form-check-input filled-in chk-col-primary" type="checkbox" name="checkboxCorrect'+checkTableId+'[]" onclick="selectOption(this)">' +
                    '<label class="form-check-label" for="" >'+
                    '</label>'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" name="editAnswerCheck[]" class="form-control mathjax_append" required>'+
                    '<span class="material-input"></span>'+
                    '</td>'+
                    '<td>'+
                    '<i class="glyphicon glyphicon-trash deleteOption" data-content="'+slEditCheckOption+'" onclick="deleteEditCheckOption('+slEditCheckOption+','+checkTableId+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });


            var slEditBlankOption  =   0;
            $('.editAddBlankOption').click(function () {
                slEditBlankOption++;
                var blankTableId    =   $(this).attr('data-content');

                var checkEdit   =   $('#edit'+blankTableId).val();
                checkEdit++;
                $('#edit'+blankTableId).val(checkEdit);

                console.log(blankTableId);

                $('#answerBlank'+blankTableId).append(
                    '<tr id="editBlankOption'+slEditBlankOption+'">'+
                    '<td>'+
                    '<input type="text" name="editAnswerBlank[]" class="form-control mathjax_append" required>'+
                    '<span class="material-input"></span>'+
                    '</td>'+
                    '<td>'+
                    '<i class="glyphicon glyphicon-trash deleteOption" data-content="'+sl+'" onclick="deleteEditBlankOption('+slEditBlankOption+','+blankTableId+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
                    '</td>'+
                    '</tr>'
                );

            });

            var slCheckbox  =   2;
            $('.addCheckboxOption').click(function () {
                slCheckbox++;
                $('#answerCheckbox').append(
                    '<tr id="optionCheckbox'+slCheckbox+'">'+
                    '<td>' +
                    '<div class="form-check">'+
                    '<input class="form-check-input filled-in chk-col-primary" id="'+slCheckbox+'" type="checkbox" name="checkboxCorrect[]" onblur="selectOption(this)">' +
                    '<label class="form-check-label" for="'+slCheckbox+'">'+
                    '</label>'+
                    '</div>'+
                    '</td>' +
                    '<td>' +
                    '<input type="text" class="form-control mathjax_append" name="answerCheckbox[]" >' +
                    '<span class="material-input"></span>'+
                    '</td>' +
                    '<td>' +
                    '<i class="glyphicon glyphicon-trash deleteOption" data-content="'+slCheckbox+'" onclick="deleteCheckboxOption('+slCheckbox+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
                    '</td>' +
                    '</tr>'
                );
            });

            var slBlank =   1;
            $('.addBlankOption').click(function () {
                slBlank++;
                $('#answerBlank').append(
                    '<tr id="optionBlank'+slBlank+'">'+
                    '<td>'+
                    '<input type="text" class="form-control mathjax_append" name="answerBlank[]" id="">'+
                    '<span class="material-input"></span>'+
                    '</td>'+
                    '<td>' +
                    '<i class="glyphicon glyphicon-trash deleteOption" data-content="'+slCheckbox+'" onclick="deleteBlankOption('+slBlank+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });


            $('.deleteOption').click(function () {
                console.log($(this).attr('data-content'));
            });

            $('.questionType').click(function () {
                console.log($(this).attr('data-content'));
                var qnType  =   $(this).attr('data-content');
                if (qnType==="multipleChoice"){
                    $('#qnType').text("Multiple Choice Type Question");
                    $('#questionType').val("multiple");


                    $('#divMultiple').prop('hidden',false);
                    $('#divCheck').prop('hidden',true);
                    $('#divTrueFalse').prop('hidden',true);
                    $('#blank').prop('hidden',true);
                    $('#essay').prop('hidden',true);
                    $('#document').prop('hidden',true);

                    $("[name='answerMultiple[]']").prop("required", true);
                    $("[name='answerCheckbox[]']").prop("required", false);
                    $("[name='answerBlank[]']").prop("required", false);

                }
                else if(qnType==="checkbox"){
                    $('#qnType').text("Checkbox Type Question");
                    $('#questionType').val("checkbox");

                    $('#divMultiple').prop('hidden',true);
                    $('#divCheck').prop('hidden',false);
                    $('#divTrueFalse').prop('hidden',true);
                    $('#blank').prop('hidden',true);
                    $('#essay').prop('hidden',true);
                    $('#document').prop('hidden',true);

                    $("[name='answerMultiple[]']").prop("required", false);
                    $("[name='answerCheckbox[]']").prop("required", true);
                    $("[name='answerBlank[]']").prop("required", false);
                }
                else if(qnType==="trueFalse"){
                    $('#qnType').text("True/False Type Question");
                    $('#questionType').val("trueFalse");

                    $('#divMultiple').prop('hidden',true);
                    $('#divCheck').prop('hidden',true);
                    $('#divTrueFalse').prop('hidden',false);
                    $('#blank').prop('hidden',true);
                    $('#essay').prop('hidden',true);
                    $('#document').prop('hidden',true);

                    $("[name='answerMultiple[]']").prop("required", false);
                    $("[name='answerCheckbox[]']").prop("required", false);
                    $("[name='answerBlank[]']").prop("required", false);
                }
                else if(qnType==="fillBlank"){
                    $('#qnType').text("Fill in the Blank Question");
                    $('#questionType').val("blank");

                    $('#divMultiple').prop('hidden',true);
                    $('#divCheck').prop('hidden',true);
                    $('#divTrueFalse').prop('hidden',true);
                    $('#blank').prop('hidden',false);
                    $('#essay').prop('hidden',true);
                    $('#document').prop('hidden',true);

                    $("[name='answerMultiple[]']").prop("required", false);
                    $("[name='answerCheckbox[]']").prop("required", false);
                    $("[name='answerBlank[]']").prop("required", true);
                }
                else if(qnType==="essay"){
                    $('#qnType').text("Essay Type Question");
                    $('#questionType').val("essay");

                    $('#divMultiple').prop('hidden',true);
                    $('#divCheck').prop('hidden',true);
                    $('#divTrueFalse').prop('hidden',true);
                    $('#blank').prop('hidden',true);
                    $('#essay').prop('hidden',false);
                    $('#document').prop('hidden',true);

                    $("[name='answerMultiple[]']").prop("required", false);
                    $("[name='answerCheckbox[]']").prop("required", false);
                    $("[name='answerBlank[]']").prop("required", false);
                }
                else if(qnType==="document"){
                    $('#qnType').text("Document Upload Type Question");
                    $('#questionType').val("document");

                    $('#divMultiple').prop('hidden',true);
                    $('#divCheck').prop('hidden',true);
                    $('#divTrueFalse').prop('hidden',true);
                    $('#blank').prop('hidden',true);
                    $('#essay').prop('hidden',true);
                    $('#document').prop('hidden',false);

                    $("[name='answerMultiple[]']").prop("required", false);
                    $("[name='answerCheckbox[]']").prop("required", false);
                    $("[name='answerBlank[]']").prop("required", false);
                }

            });

            $('.deleteCategory').click(function () {
                var catId   =   $(this).attr('data-content');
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
                                url      : "{{route('delete-lms-question-bank-category')}}",
                                dataType : "json",
                                data: {
                                    categoryId  :  catId,
                                    "_token"    :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        Swal.fire("Deleted!", "Category has been deleted.", "success");
                                        $('#category'+catId).remove();
                                    }
                                    else {
                                        //console.log("error");
                                        Swal.fire("Error", response.message+" :)", "error");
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
            });

            $('.editCategory').click(function () {
                console.log($(this).attr('data-content'));
                var catId   =   $(this).attr('data-content');
                $.ajax({
                    method   : "GET",
                    url      : "{{route('retrieve-lms-question-bank-category-details')}}",
                    dataType : "json",
                    data: {
                        categoryId  :  catId,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#editCatName').val(response.retrieveCategoryDetails.title);
                            $('#editCatDescription').val(response.retrieveCategoryDetails.description);
                            $('#categoryId').val(response.retrieveCategoryDetails.id);
                        }
                        else {
                            console.log("error");
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            });

            $('.nav-link').click(function () {
                if($(this).attr("data-content")==='question'){
                    console.log($(this).attr("data-content"));
                    $('#questionDiv').prop('hidden',false);
                    $('#categoryDiv').prop('hidden',true);
                    $('#importDiv').prop('hidden',true);
                    $('#exportDiv').prop('hidden',true);
                }else if ($(this).attr("data-content")==='category'){
                    console.log($(this).attr("data-content"));
                    $('#questionDiv').prop('hidden',true);
                    $('#categoryDiv').prop('hidden',false);
                    $('#importDiv').prop('hidden',true);
                    $('#exportDiv').prop('hidden',true);
                }else if ($(this).attr("data-content")==='import'){
                    console.log($(this).attr("data-content"));
                    $('#questionDiv').prop('hidden',true);
                    $('#categoryDiv').prop('hidden',true);
                    $('#importDiv').prop('hidden',false);
                    $('#exportDiv').prop('hidden',true);
                }else if ($(this).attr("data-content")==='export'){
                    console.log($(this).attr("data-content"));
                    $('#questionDiv').prop('hidden',true);
                    $('#categoryDiv').prop('hidden',true);
                    $('#importDiv').prop('hidden',true);
                    $('#exportDiv').prop('hidden',false);
                }

            });

            $('#answerMultiple').on('change','.clsCorrect',function () {
                if ($(this).is(':checked')){
                    $(this).parent().find('input[type=hidden]').val(1);
                    $(this).val(0);
                    console.log('checked');
                }
                else{
                    $(this).parent().find('input[type=hidden]').val(0);
                    //$(this).val("asasasasasahsag-aadjhj");
                    console.log('unchecked');
                }

            });

        });
        $(function (){
            $(".numericData").keypress(function (e) {
                if ((e.which != 8) && (e.which !=	46) && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });
        });

    </script>
@endsection
