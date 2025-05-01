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
            <h4>Edit Assignment</h4>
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
                    <form action="{{route('post-edit-assignment')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">Title</label>
                            <input class="form-control" name="title" id="title" type="text" value="{{$allLMSHomework->title}}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Description</label>
                            <textarea class="form-control" name="description" id="assDescription">{{$allLMSHomework->description}}</textarea>
                        </div>

                        <div class="">
                            @if($allLMSHomework->score == 0)
                                Score Based : No
                            @else
                                <div class="form-group">
                                    <label class="form-label" for="exampleInputText">Max Score</label>
                                    <input class="form-control numericData" name="scoretot" id="maxScore" type="text" placeholder="" value="{{$allLMSHomework->score}}">
                                </div>
                            @endif
                        </div>
                        <div>
                            @if($allLMSHomework->online_submit == 1)
                                Submit Type : Online
                                <div class="form-group" id="homeOnline">
                                    <label class="form-label" for="exampleTextarea1">Word Limit</label>
                                    <input type="text" class="form-control" id="assWordLimit" name="assWordLimit" value="{{$allLMSHomework->word_limit}}">
                                </div>
                            @elseif($allLMSHomework->file_upload==1)
                                <div class="form-group">
                                    <label for="assFileSize">File Size (MB)</label>
                                    <input type="text" id="assFileSize" name="assFileSize" class="form-control numericData" value="{{$allLMSHomework->file_size}}">
                                </div>
                                <div class="form-group">
                                    <label for="assMaxAttach">Max Attachment</label>
                                    <input type="text" id="assMaxAttach" name="assMaxAttach" class="form-control numericData" value="{{$allLMSHomework->max_attachment}}">
                                </div>
                                <div class="form-group">
                                    <label for="fileType">Allowed File Type</label><br>
                                    @foreach($allFileType as $singleFileType)
                                        @php $selected=0; @endphp
                                        @foreach($allLMSAssignmentFileType as $oneFileType)
                                            @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->assignment_id==$allLMSHomework->id))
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
                            @endif
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Available From Date</label>
                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$allLMSHomework->available_date}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Available From Time</label>
                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$allLMSHomework->available_time}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Due Date</label>
                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$allLMSHomework->due_date}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Due Time</label>
                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$allLMSHomework->due_time}}">
                        </div>

                        <div class="form-group">
                            <label for="" class="form-label">Attachment : </label>
                            @php $sl=0; @endphp
                            @foreach($allLMSAssignmentAttachment as $singleAttachment)
                                @if($singleAttachment->assignment_id==$allLMSHomework->id)
                                    @php $sl++; @endphp
                                    <a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                @endif
                            @endforeach
                        </div>


                        <div class="form-check">
                            <input class="form-check-input" @if($allLMSHomework->enable_submit_after_due==1) checked @endif name="afterDueDate">
                            <label class="form-check-label" for="primaryRadio">Allow submit after due date</label>
                        </div>

                        <input type="hidden" name="subjectId" value="{{$sid}}">
                        <input type="hidden" name="classId" value="{{$class_id}}">
                        <input type="hidden" name="section" value="{{$secId}}">
                        <input type="hidden" name="assignmentId" value="{{$allLMSHomework->id}}">
                        <input type="hidden" name="type" value="homework">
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
    </script>

@endsection




