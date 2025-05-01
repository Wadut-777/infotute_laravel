@extends('layouts.master1')

@section('title')
    LMS Question Bank
@endsection

@section('custom-style')
{{--    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}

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
        /*@media (min-width: 1200px) {
            .container {
                width: 1000px;
            }
        }*/
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')

        <nav class="navbar navbar-expand-sm bg-secondary navbar-dark">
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

            @foreach($allCategories as $singleCategory)
                <div class="form-control btn btn-primary" style="font-size: 15px;margin-bottom: 1%;padding-bottom: 4%"
                      data-toggle="collapse"
                      data-target="#cat{{$singleCategory->id}}"
                      aria-expanded="true" aria-controls="CategoryQuestions"
                >{{$singleCategory->title}}</div>
                <div class="collapse" id="cat{{$singleCategory->id}}">
                    @foreach($lmsQuestions as $lmsSingleQuestion)
                    @if($singleCategory->id==$lmsSingleQuestion->qbCategory_id)
                        <div id="question{{$lmsSingleQuestion->id}}" >
                            <div class="row" style="background: #80bdff;">
                                <div class="col-sm-9" style="padding-left: 5%;font-size: 15px" data-toggle="collapse"
                                     data-target="#qn{{$lmsSingleQuestion->id}}"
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

                            <div class="collapse" id="qn{{$lmsSingleQuestion->id}}">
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
            @endforeach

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
        </div>

        <!-- New Question Modal -->
        <div class="modal fade" id="myQuestionModal" role="dialog">
            <div class="modal-dialog modal-lg">
                <br><br><br><br>
                <div class="modal-content">
                    <form action="{{route('save-lms-question')}}" method="post" id="formQuestion">
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title" id="qnType">Add Question</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <label for="questionCategory">Category</label>
                            <select name="questionCategory" id="questionCategory" class="form-control" required>
                                <option value="" selected hidden>Select Category</option>
                                @foreach($allCategories as $singleCategories)
                                    <option value="{{$singleCategories->id}}">{{$singleCategories->title}}</option>
                                @endforeach
                            </select>
                            <br>
                            <label for="questionTitle">Question</label><br>
                            <textarea name="questionTitle" required class="form-control ckeditor" id="questionTitle" cols="25" rows="3">{{old('questionTitle')}}</textarea>
                            <br><label for="questionDescription">Description</label><br>
                            <textarea name="questionDescription" required class="form-control ckeditor" id="questionDescription" cols="25" rows="5">{{old('questionDescription')}}</textarea>
                            <br>
                            <label for="qnMark">Mark</label>
                            <input type="number" name="qnMark" id="qnMark" class="form-control" required>
                            <input type="hidden" name="questionType" id="questionType">
                            <div id="divMultiple" hidden>
                                Multiple
                                <br>Answers
                                <table id="answerMultiple" style="margin-left: 10%" width="50%">
                                    <tr>
                                        <td>
                                            <input type="radio" name="multipleCorrect" checked>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="answerMultiple[]" onblur="selectOption(this)">
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="radio" name="multipleCorrect">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="answerMultiple[]" onblur="selectOption(this)">
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                </table>

                                <i style="margin-left: 13%;color: blue" class="fa fa-plus addOption">Add Option</i>


                            </div>
                            <div id="divCheck" hidden>
                                Checkbox
                                <br>Answers
                                <table id="answerCheckbox" style="margin-left: 10%" width="50%">
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="checkboxCorrect[]" checked>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="answerCheckbox[]" onblur="selectOption(this)">
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="checkboxCorrect[]">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="answerCheckbox[]" onblur="selectOption(this)">
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                </table>

                                <i style="margin-left: 13%;color: blue" class="fa fa-plus addCheckboxOption">Add Option</i>
                            </div>
                            <div id="divTrueFalse" hidden>
                                <span style="font-size: 17px">Answer</span>
                                <br>
                                <input style="margin-left: 10%" type="radio" name="trueFalseCorrect" value="true" checked> <span style="font-size: 15px">True</span>
                                <input style="margin-left: 5%" type="radio" name="trueFalseCorrect" value="false"> <span style="font-size: 15px">False</span>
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
                                            <input type="text" class="form-control" name="answerBlank[]" id="answerMultiple1">
                                        </td>
                                        <td></td>
                                    </tr>
                                </table>

                                <i style="margin-left: 10%;margin-top: 1%;color: blue" class="fa fa-plus addBlankOption">Add Blank</i>
                            </div>
                            <div id="essay" hidden>
                                <table id="" style="margin-left: 10%" width="50%">
                                    <tr>
                                        <td>Max. character </td>
                                        <td><input type="number" class="form-control" name="maxChar" placeholder="Maximum allowed chars.."></td>
                                    </tr>
                                </table>
                            </div>
                            <div id="document" hidden>
                                <table id="" style="margin-left: 10%" width="50%">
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
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- New Category Modal -->
        <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog modal-sm">
                <br><br><br>
                <div class="modal-content">
                    <form action="{{route('save-lms-question-bank-category')}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title">Add Category</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p><label for="catName">Name</label><input type="text" value="{{old('catName')}}" class="form-control" name="catName" id="catName" required></p>
                            <p><label for="catDescription">Description</label>
                                <textarea name="catDescription" required class="form-control" id="catDescription" cols="30" rows="10">{{old('catDescription')}}</textarea>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="subjectId" value="{{$subId}}">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Edit Category Modal -->
        <div class="modal fade" id="myModalEdit" role="dialog">
            <div class="modal-dialog modal-sm">
                <br><br><br>
                <div class="modal-content">
                    <form action="{{route('update-lms-question-bank-category')}}" method="post">
                        <input name="_method" type="hidden" value="PUT">
                        @csrf
                        <div class="modal-header">
                            <h4 class="modal-title">Update Category</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p><label for="editCatName">Name</label><input type="text" value="{{old('catName')}}" class="form-control" name="catName" id="editCatName" required></p>
                            <p><label for="editCatDescription">Description</label><textarea name="catDescription" required class="form-control" id="editCatDescription" cols="30" rows="10">
                                        {{old('catDescription')}}
                                    </textarea>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="categoryId" id="categoryId" value="">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection



@section('custom-script')
    {{--<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>--}}


    <script>

        function selectOption(that) {
            console.log($(that).val());
            console.log($(that).parent().prev().children('input').val());
            $(that).parent().prev().children('input').val($(that).val())
        }

        function deleteQuestion(qid) {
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
                                    swal("Deleted!", "Question has been deleted.", "success");
                                    $('#question'+qid).remove();
                                }
                                else if (response.status==="fail"){
                                    swal("Error", response.message+" :)", "error");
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


        $(document).ready(function () {
            /*$('#questionDiv').prop('hidden',false);*/
            /*$('#categoryDiv').prop('hidden',true);
            $('#importDiv').prop('hidden',true);
            $('#exportDiv').prop('hidden',true);*/

            $('.deleteOptionPermanent').click(function () {
                var ansId       =  $(this).attr('data-content');
                var answerType  =  $(this).attr('data-title');
                console.log(answerType);
                console.log(ansId);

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
                                        swal("Deleted!", "Answer has been deleted.", "success");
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
                                        swal("Error", response.message+" :)", "error");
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
            });


            var sl  =   2;
            $('.addOption').click(function () {
                sl++;
                 $('#answerMultiple').append(
                     '<tr id="option'+sl+'">'+
                     '<td>'+
                     '<input type="radio" name="multipleCorrect">'+
                     '</td>'+
                     '<td>'+
                     '<input type="text" name="answerMultiple[]" onblur="selectOption(this)" class="form-control" required>'+
                     '</td>'+
                     '<td>'+
                     '<i class="fa fa-trash deleteOption" data-content="'+sl+'" onclick="deleteMultipleOption('+sl+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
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
                    '<input type="radio" name="multipleCorrect'+multiTableId+'">'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" name="editAnswerMultiple[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash deleteOption" data-content="'+slEditMultipleOption+'" onclick="deleteEditMultipleOption('+slEditMultipleOption+','+multiTableId+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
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
                    '<input type="checkbox" name="checkboxCorrect">' +
                    '</td>'+
                    '<td>'+
                    '<input type="text" name="editAnswerCheck[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash deleteOption" data-content="'+slEditCheckOption+'" onclick="deleteEditCheckOption('+slEditCheckOption+','+checkTableId+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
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
                    '<input type="text" name="editAnswerBlank[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash deleteOption" data-content="'+sl+'" onclick="deleteEditBlankOption('+slEditBlankOption+','+blankTableId+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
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
                    '<input type="checkbox" name="checkboxCorrect[]">' +
                    '</td>' +
                    '<td>' +
                    '<input type="text" class="form-control" name="answerCheckbox[]" onblur="selectOption(this)">' +
                    '</td>' +
                    '<td>' +
                    '<i class="fa fa-trash deleteOption" data-content="'+slCheckbox+'" onclick="deleteCheckboxOption('+slCheckbox+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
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
                    '<input type="text" class="form-control" name="answerBlank[]" id="">'+
                    '</td>'+
                    '<td>' +
                    '<i class="fa fa-trash deleteOption" data-content="'+slCheckbox+'" onclick="deleteBlankOption('+slBlank+')" style="color: red;font-size: 15px;margin-left: 40%"></i>'+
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
                                        swal("Deleted!", "Category has been deleted.", "success");
                                        $('#category'+catId).remove();
                                    }
                                    else {
                                        console.log("error");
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

        });

    </script>
@endsection
