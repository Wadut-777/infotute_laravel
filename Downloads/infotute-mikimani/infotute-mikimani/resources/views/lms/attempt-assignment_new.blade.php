@extends('layouts_new.master')
@section('title')
    Attempt Assignment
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
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="row justify-content-between">
            <div class="col-auto">
                <h4 class="page-title">Attempt Assignment</h4>
            </div>

            <div class="col-auto">
                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">LMS</a></li>
                        <li class="breadcrumb-item"><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="">Subject View</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Attempt Assignment</li>
                    </ol>
                </nav>
            </div>
        </div>

 <h4 class="text-success">Student : {{$student_details['first_name']}} {{$student_details['last_name']}} {{--({{$studentId}})--}}</h4>
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        @if($attempted==0)
                            <form action="{{route('student-attempt-assignment')}}" id="myForm" method="post" enctype="multipart/form-data">
                                @csrf()
                                <div class="row">
                                    <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">Title</span></div>
                                    <div class="col-1">:</div>
                                    <div class="col-9">{{$assignment->title}}</div>
                                </div>
                                <div class="row">
                                    <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">Description</span></div>
                                    <div class="col-1">:</div>
                                    <div class="col-9"><span>{{$assignment->description}}</span></div>
                                </div>
                                <div class="row">
                                    <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">Attachment</span></div>
                                    <div class="col-1">:</div>
                                    <div class="col-9">
                                        @php $sl    =   0; @endphp
                                        @foreach($assignmentAttachment as $singleAttachment)
                                            @php $sl++; @endphp
                                            <span><a target="_blank" href="{{url('storage/LMS/Assignment/original/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a></span>
                                        @endforeach
                                    </div>
                                </div>
                                @if($assignment->file_upload==1)
                                    <div class="row">
                                        <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">File upload</span></div>
                                        <div class="col-1">:</div>
                                        <div class="col-9">
                                            @for($i=0;$i<$assignment->max_attachment;$i++)
                                                <input type="file" name="fileUpload[]" class="validateFile" style="margin-top: 1%" data-size="{{$assignment->file_size}}" data-ext="{{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id)}}">
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">Maximum File Size</span></div>
                                        <div class="col-1">:</div>
l                                     </div>
                                    <div class="row">
                                        <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">Acceptable File Types</span></div>
                                        <div class="col-1">:</div>
                                        <div class="col-9"><span style="color: red">{{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}</span></div>
                                    </div>
                                @endif
                                @if($assignment->online_submit==1)
                                    <div class="row">
                                        <div class="col-2" style="font-weight: bold"><span style="font-weight: bold;font-size: 15px">Online</span></div>
                                        <div class="col-1">:</div>
                                        <div class="col-9">
                                            <textarea name="onlineEdit" class="form-control" maxlength="{{$assignment->word_limit}}"></textarea>
                                            <span>Character limit : {{$assignment->word_limit}}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-12" align="right">
                                        <input type="hidden" name="assignmentId" value="{{$assignmentId}}">
                                        <input type="button" id="btnSubmit" value="submit" class="btn btn-success">
                                    </div>
                                </div>
                            </form>
                        @elseif($attempted==1)
                            <div class="row">
                                <div class="col-12" style="font-weight: bold; color: red;padding-bottom: 5px">Already Attempted</div>
                            </div>

                            <div class="row">
                                <div class="col-2" style="font-weight: bold">Max Marks</div>
                                <div class="col-1">:</div>
                                <div class="col-9">{{$assignment->score}}</div>
                            </div>

                            <div class="row">
                                <div class="col-2" style="font-weight: bold">Marks Secured</div>
                                <div class="col-1">:</div>
                                <div class="col-9">{{$retrieveScore}}</div>
                            </div>

                            <div class="row">
                                <div class="col-2"  style="font-weight: bold">Title</div>
                                <div class="col-1">:</div>
                                <div class="col-9">{{$assignment->title}}</div>
                            </div>

                            <div class="row">
                                <div class="col-2" style="font-weight: bold">Description</div>
                                <div class="col-1">:</div>
                                <div class="col-9">{{$assignment->description}}</div>
                            </div>

                            <div class="row">
                                <div class="col-2" style="font-weight: bold">Attachment </div>
                                <div class="col-1">:</div>
                                <div class="col-9">
                                    @php $sl    =   0; @endphp
                                    @foreach($assignmentAttachment as $singleAttachment)
                                        @php $sl++; @endphp
                                        <span><a target="_blank" href="{{url('storage/LMS/Assignment/original/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a></span>
                                    @endforeach
                                </div>
                            </div>
                            @if($assignment->file_upload==1)
                                <div class="row">
                                    <div class="col-2" style="font-weight: bold">Uploaded Files</div>
                                    <div class="col-1">:</div>
                                    <div class="col-9">
                                        @php $sl    =   0; @endphp
                                        @foreach($retrieveUpload as $singleUpload)
                                            @if($singleUpload->file==1)
                                                @php $sl++; @endphp
                                                <span><a target="_blank" href="{{url('storage/LMS/Assignment/attempt/original/'.$singleUpload->attachment)}}">Attachment {{$sl}}</a></span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-2" style="font-weight: bold">Maximum File Size</div>
                                    <div class="col-1">:</div>
                                    <div class="col-9"><span style="color: red">{{$assignment->file_size}} MB</span></div>
                                </div>

                                <div class="row">
                                    <div class="col-2" style="font-weight: bold">Acceptable File Types</div>
                                    <div class="col-1">:</div>
                                    <div class="col-9">
                                    <span style="color: red">
                                        {{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}
                                    </span>
                                    </div>
                                </div>
                            @endif
                            @if($assignment->online_submit==1)
                                <div class="row">
                                    <div class="col-2" style="font-weight: bold">Online</div>
                                    <div class="col-1">:</div>
                                    <div class="col-9">
                                        @foreach($retrieveUpload as $singleUpload)
                                            @if($singleUpload->file==0)
                                                <span style="font-size: 12px">{{$singleUpload->attachment}}</span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{--@if($attempted==0)
            <form action="{{route('student-attempt-assignment')}}" id="myForm" method="post" enctype="multipart/form-data">
                @csrf()
                <span style="font-weight: bold;font-size: 15px">Title</span>
                <span>{{$assignment->title}}</span><br>
                <span style="font-weight: bold;font-size: 15px">Description</span>
                <span>{{$assignment->description}}</span><br>
                <span style="font-weight: bold;font-size: 15px">Attachment</span>
                @php $sl    =   0; @endphp
                @foreach($assignmentAttachment as $singleAttachment)
                    @php $sl++; @endphp
                    <br><a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                @endforeach
                @if($assignment->file_upload==1)
                    @for($i=0;$i<$assignment->max_attachment;$i++)
                        <input type="file" name="fileUpload[]" class="validateFile" style="margin-top: 1%"
                               data-size="{{$assignment->file_size}}" data-ext="{{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id)}}">
                    @endfor

                    Maximum File Size : <span style="color: red">{{$assignment->file_size}} MB</span><br>
                    Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}
                                            </span><br>

                @endif
                @if($assignment->online_submit==1)
                    <textarea name="onlineEdit" class="form-control" maxlength="{{$assignment->word_limit}}"></textarea>
                    <span>Character limit : {{$assignment->word_limit}}</span>
                @endif
                <br>
                <input type="hidden" name="assignmentId" value="{{$assignmentId}}">
                <input type="button" id="btnSubmit" value="submit" class="btn btn-success">
            </form>
        @elseif($attempted==1)
            <h3 style="color: blue">Already Attempted</h3>
            <h4>Max Mark : {{$assignment->score}}</h4>
            <h4>Mark Secured : {{$retrieveScore}}</h4>
            <span style="font-weight: bold;font-size: 15px">Title : </span>
            <span>{{$assignment->title}}</span><br>
            <span style="font-weight: bold;font-size: 15px">Description</span>
            <span>{{$assignment->description}}</span><br>
            <span style="font-weight: bold;font-size: 15px">Attachment</span>
            @php $sl    =   0; @endphp
            @foreach($assignmentAttachment as $singleAttachment)
                @php $sl++; @endphp
                <br><a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
            @endforeach
            @if($assignment->file_upload==1)
                <div>
                    <span style="font-weight: bold;font-size: 15px">Uploaded Files : </span>
                    @php $sl    =   0; @endphp
                    @foreach($retrieveUpload as $singleUpload)
                        @if($singleUpload->file==1)
                            @php $sl++; @endphp
                            <br><a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleUpload->attachment)}}">Attachment {{$sl}}</a>
                        @endif
                    @endforeach
                    <br>Maximum File Size : <span style="color: red">{{$assignment->file_size}} MB</span><br>
                    Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}
                                            </span><br>
                </div>
            @endif

            @if($assignment->online_submit==1)
                <div>
                    <span style="font-weight: bold;font-size: 15px">Online : </span>
                    @foreach($retrieveUpload as $singleUpload)
                        @if($singleUpload->file==0)
                            <br><span style="font-size: 12px">{{$singleUpload->attachment}}</span>
                        @endif
                    @endforeach
                </div>
            @endif
        @endif--}}


    </div>
@endsection



@section('custom-script')
    <script>
        $(function () {

            $('#btnSubmit').click(function () {
                var c = confirm('One submit cant be change');
                if (c===true){
                    $("#myForm").submit();
                }
            });

            $(".validateFile").change(function () {
                var fileName    =   $(this).val();
                var fileSize    =   $(this).attr("data-size")*1024*1024;
                var fileExt     =   $(this).attr("data-ext");

                var fileSizeUpload      =   this.files[0].size;
                var fileExtensionUpload =   fileName .replace(/^.*\./, '');

                if(fileExt.includes(fileExtensionUpload)){
                    if (fileSize>fileSizeUpload){
                    }
                    else {
                        alert('File size is greater.');
                        $(this).val("");
                    }
                }
                else {
                    alert('File extension not supported.');
                    $(this).val("");
                }
            });

        });

    </script>

@endsection
