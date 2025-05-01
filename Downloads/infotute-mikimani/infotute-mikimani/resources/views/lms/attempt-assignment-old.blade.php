@extends('layouts.master1')

@section('title')
    Attempt Assignment
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}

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
    <br><br>
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="container h-100 d-flex justify-content-center">
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{session('success')}}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container h-100 d-flex justify-content-center">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{session('error')}}
                </div>
            </div>
        @endif

        <h1>Student ID : {{$studentId}}</h1>

        @if($attempted==0)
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
            {{--<span style="color: blue;font-size: 15px"><a href="{{route('attempt-quiz-view',[$quizId,$studentId])}}">View my answers</a></span>--}}
        @endif


    </div>
@endsection



@section('custom-script')
    <script>
        $(document).ready(function () {
            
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