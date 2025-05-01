@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .top-right {
            position: absolute;
            top: 14px;
            right: 16px;
        }
    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h4>Add Workshop</h4>
            <div class="card">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert d-flex align-items-center alert-danger alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert d-flex align-items-center alert-success alert-dismissible fade show" role="alert">
                            {{session('success')}}
                            <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert d-flex align-items-center alert-danger alert-dismissible fade show" role="alert">
                            {{session('error')}}
                            <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <form action="{{route('post-add-lms-workshop')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">Title</label>
                            <input class="form-control" name="title" id="workTitle" type="text" value="{{old('title')}}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Attachment</label>
                            <input type="file" class="form-control" name="file_attachment" id="file">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Description</label>
                            <textarea class="form-control" name="description" id="workDescription">{{old('description')}}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Score Based</label>
                            <input class="form-check-input checkScoreEnable" type="radio" name="scoreBased" id="primaryRadio" data-type="workshop" checked data-title="yes" style="margin-left: 1%" value="yes">Yes
                            <input class="form-check-input checkScoreEnable" type="radio" name="scoreBased" id="primaryRadio" data-type="workshop" data-title="no" style="margin-left: 1%" value="no">No
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Submit Type</label>
                            <input class="form-check-input checkType" type="radio" data-type="work" data-title="online" checked style="margin-left: 1%" name="submitType" value="online"> Online
                            <input class="form-check-input checkType" type="radio" data-type="work" data-title="file" style="margin-left: 1%" name="submitType" value="file_upload"> File Upload
                        </div>
                        <div id="homeFileUpload" hidden>
                            <div class="form-group">
                                <label for="assFileSize">File Size (MB)</label>
                                <input type="text" id="workFileSize" name="fileSize" class="form-control numericData" value="{{old('fileSize')}}">
                            </div>
                            <div class="form-group">
                                <label for="assMaxAttach">Max Attachment</label>
                                <input type="text" id="workMaxAttach" name="maxAttach" class="form-control numericData" value="{{old('maxAttach')}}">
                            </div>
                            <div class="form-group">
                                <label for="fileType">Allowed File Type</label><br>
                                @foreach($allFileType as $singleFileType)
                                    <input type="checkbox" name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">{{$singleFileType->file_type}}
                                @endforeach
                            </div>
                        </div>
                        <div id="divScoreEnableHomework">
                            <div class="form-group">
                                <label class="form-label" for="exampleInputText">Max Score</label>
                                <input class="form-control numericData" name="score" id="maxScore" type="text" placeholder="" value="{{old('score')}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="exampleInputText">Grading</label>
                                <select class="form-control gradingsWork" name="gradings" id="gradings">
                                    <option value="" selected hidden>--select--</option>
                                    <option value="grades">Grades</option>
                                    <option value="rubric">Rubric</option>
                                    <option value="percentage">Percentage</option>
                                    <option value="actual_point">Actual Point</option>
                                    <option value="manual_entry">Manual Entry</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="grades" id="grades" class="form-control gradesWork allGradesWork" hidden>
                                    @foreach($allGrades as $singleGrade)
                                        <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group" id="homeOnline">
                            <label class="form-label" for="exampleTextarea1">Word Limit</label>
                            <input type="text" class="form-control" id="workWordLimit" name="wordLimit" value="{{old('wordLimit')}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Available From Date</label>
                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Available From Time</label>
                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Due Date</label>
                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Due Time</label>
                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="afterDueDate">
                            <label class="form-check-label" for="primaryRadio">Allow submit after due date</label>
                        </div>

                        <input type="hidden" name="subjectId" value="{{$sid}}">
                        <input type="hidden" name="classId" value="{{$class_id}}">
                        <input type="hidden" name="section" value="{{$secId}}">
                        <input type="hidden" name="type" value="assignment">
                        <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit">
                            Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('mobile-custom-script')
    <script>
        $(function () {

            $('.gradingsWork').change(function () {
                $('.allGradesWork').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGradesWork').prop('hidden',false);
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

            $(".numericData").keypress(function (e) {
                if ((e.which != 8) && (e.which !=	46) && (e.which < 48 || e.which > 57))
                {
                    return false;
                }
            });

        });
    </script>

@endsection
