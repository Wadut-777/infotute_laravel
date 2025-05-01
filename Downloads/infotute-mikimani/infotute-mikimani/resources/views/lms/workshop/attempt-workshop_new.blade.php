@extends('layouts_new.master')
@section('title')
    Attempt Workshop
@endsection
@section('custom-style')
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
                <h4 class="page-title">Attempt Workshop</h4>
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
        <div class="card">
            <div class="card-header">
                <h4 class="text-success">Student Name : {{$student_details['first_name']}} {{$student_details['last_name']}}</h4>
                {{--<h4>Student ID : {{$studentId}}</h4>--}}
            </div>
            <div class="card-body">
                @if($attempted==0)
                    <form action="{{route('student-attempt-workshop')}}" id="myForm" method="post" enctype="multipart/form-data">
                        @csrf()
                        <span style="font-weight: bold;font-size: 15px">Title</span>
                        <span>{{$workshop->title}}</span><br>
                        <span style="font-weight: bold;font-size: 15px">Description</span>
                        <span>{{$workshop->description}}</span><br>
                        <span style="font-weight: bold;font-size: 15px">Attachment</span>
                        @php $sl    =   0; @endphp
                        @foreach($workshopAttachment as $singleAttachment)
                            @php $sl++; @endphp
                            <br><a target="_blank" href="{{url('storage/LMS/Workshop/original/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                        @endforeach
                        @if($workshop->file_upload==1)
                            @for($i=0;$i<$workshop->max_attachment;$i++)
                                <input type="file" name="fileUpload[]" class="validateFile" style="margin-top: 1%"
                                       data-size="{{$workshop->file_size}}" data-ext="{{App\Services\MyHelper::checkWorkshopFileExtension($workshopId)}}">
                            @endfor

                            Maximum File Size : <span style="color: red">{{$workshop->file_size}} MB</span><br>
                            Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkWorkshopFileExtension($workshopId) }}
                                            </span><br>

                        @endif
                        @if($workshop->online_submit==1)
                            <textarea name="onlineEdit" class="form-control" maxlength="{{$workshop->word_limit}}"></textarea>
                            <span>Character limit : {{$workshop->word_limit}}</span>
                        @endif
                        <br>
                        <div align="right">
                        <input type="hidden" name="workshopId" value="{{$workshopId}}">
                        <input type="button" id="btnSubmit" value="submit" class="btn btn-success">
                        </div>
                    </form>

                @elseif($attempted==1)
                    <h3 style="color: blue">Already Attempted</h3>
                    <h4>Max Mark : {{$workshop->score}}</h4>
                    <h4>Mark Secured : {{$retrieveScore}}</h4>
                    <span style="font-weight: bold;font-size: 15px">Title : </span>
                    <span>{{$workshop->title}}</span><br>
                    <span style="font-weight: bold;font-size: 15px">Description</span>
                    <span>{{$workshop->description}}</span><br>
                    <span style="font-weight: bold;font-size: 15px">Attachment</span>
                    @php $sl    =   0; @endphp
                    @foreach($workshopAttachment as $singleAttachment)
                        @php $sl++; @endphp
                        <br><a target="_blank" href="{{url('storage/LMS/Workshop/original/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                    @endforeach
                    @if($workshop->file_upload==1)
                        <div>
                            <span style="font-weight: bold;font-size: 15px">Uploaded Files : </span>
                            @php $sl    =   0; @endphp
                            @foreach($retrieveUpload as $singleUpload)
                                @if($singleUpload->file==1)
                                    @php $sl++; @endphp
                                    <br><a target="_blank" href="{{url('storage/LMS/Workshop/original/'.$singleUpload->attachment)}}">Attachment {{$sl}}</a>
                                @endif
                            @endforeach
                            <br>Maximum File Size : <span style="color: red">{{$workshop->file_size}} MB</span><br>
                            Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkWorkshopFileExtension($workshop->id) }}
                                            </span><br>
                        </div>
                    @endif

                    @if($workshop->online_submit==1)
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
        </div>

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
