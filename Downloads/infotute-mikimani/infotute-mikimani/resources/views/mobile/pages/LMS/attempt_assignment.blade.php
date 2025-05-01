
@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .but{
            margin-top: 5%;
        }

        .scroll{
            height:500px;
            overflow-y: scroll;
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h5>Questions</h5>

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

            @if($attempted==0)
                <form action="{{route('post-lms-student-attempt-assignment')}}" id="myForm" method="post" enctype="multipart/form-data">
                    @csrf()
                    <div class="card scroll" style="margin-top: 5%">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-4 col-sm-4 col-md-4">
                                    <b>Title</b>
                                </div>
                                <div class="col-8 col-sm-8 col-md-8">
                                    {{$assignment->title}}
                                </div>
                                {{--                                <div class="col-4 col-sm-4 col-md-4">--}}
                                <b>Description</b>
                                {{--                                </div>--}}
                                <div>
                                    {{$assignment->description}}
                                </div>
                                <div class="col-4 col-sm-4 col-md-4">
                                    <b>Attachment</b>
                                </div>
                                <div class="col-8 col-sm-8 col-md-8">
                                    @php $sl    =   0; @endphp
                                    @foreach($assignmentAttachment as $singleAttachment)
                                        @php $sl++; @endphp
                                        <span><a href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}" download>Attachment {{$sl}}</a></span>
                                    @endforeach
                                </div>

                                @if($assignment->file_upload==1)
                                    <div class="col-4 col-sm-4 col-md-4">
                                        <b>File upload</b>
                                    </div>
                                    <div class="col-8 col-sm-8 col-md-8">
                                        @for($i=0;$i<$assignment->max_attachment;$i++)
                                            <input type="file" name="fileUpload[]" class="validateFile" style="margin-top: 1%" data-size="{{$assignment->file_size}}" data-ext="{{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id)}}">
                                        @endfor
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4">
                                        <b>Maximum File Size</b>
                                    </div>
                                    <div class="col-8 col-sm-8 col-md-8">
                                        {{$assignment->file_size}} MB
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4">
                                        <b>Acceptable File Types</b>
                                    </div>
                                    <div class="col-8 col-sm-8 col-md-8">
                                        <span style="color: red">{{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}</span>
                                    </div>
                                @endif
                                @if($assignment->online_submit==1)
                                    <b>Online</b>
                                    <div>
                                        <textarea name="onlineEdit" class="form-control" maxlength="{{$assignment->word_limit}}"></textarea>
                                        <span>Character limit : {{$assignment->word_limit}}</span>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                    <input type="hidden" name="assignmentId" value="{{$assignmentId}}">
{{--                    <input type="hidden" name="type" value="assignment">--}}
                    {{--                <input type="button" id="btnSubmit" value="submit" class="btn btn-success">--}}
                    <button class="btn btn-primary w-100 but" id="btnSubmit" type="button">Submit</button>
                    {{--                <button class="btn btn-primary w-100 but" id="btnSubmit" data-bs-toggle="modal" data-bs-target="#bootstrapBasicModal" type="button">Submit</button>--}}
                </form>

                @elseif($attempted == 1)
                <div class="card scroll" style="margin-top: 5%">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4 col-sm-4 col-md-4">
                                <b>Title</b>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8">
                                {{$assignment->title}}
                            </div>
                            <b>Description</b>
                            <div>
                                {{$assignment->description}}
                            </div>
                            <div class="col-4 col-sm-4 col-md-4">
                                <b>Attachment</b>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8">
                                @php $sl    =   0; @endphp
                                @foreach($assignmentAttachment as $singleAttachment)
                                    @php $sl++; @endphp
                                    <span><a href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}" download>Attachment {{$sl}}</a></span>
                                @endforeach
                            </div>

                            @if($assignment->file_upload==1)
                                <div class="col-4 col-sm-4 col-md-4">
                                    <b>Uploaded File</b>
                                </div>
                                <div class="col-8 col-sm-8 col-md-8">
                                    @php $sl    =   0; @endphp
                                    @foreach($retrieveUpload as $singleUpload)
                                        @if($singleUpload->file==1)
                                            @php $sl++; @endphp
                                            <div><a href="{{url('storage/LMS/Assignment/'.$singleUpload->attachment)}}" download>Attachment {{$sl}}</a></div>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="col-4 col-sm-4 col-md-4">
                                    <b>Maximum File Size</b>
                                </div>
                                <div class="col-8 col-sm-8 col-md-8">
                                    {{$assignment->file_size}} MB
                                </div>
                                <div class="col-4 col-sm-4 col-md-4">
                                    <b>Acceptable File Types</b>
                                </div>
                                <div class="col-8 col-sm-8 col-md-8">
                                    <span style="color: red">{{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}</span>
                                </div>
                            @endif
                            @if($assignment->online_submit==1)
                                <b>Online</b>
                                <div>
                                    @foreach($retrieveUpload as $singleUpload)
                                        @if($singleUpload->file==0)
                                            <div>{{$singleUpload->attachment}}</div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            <div class="col-5 col-sm-5 col-md-5">
                                <b>Marks Scored</b>
                            </div>
                            <div class="col-7 col-sm-7 col-md-7">
                                {{$retrieveScore}}/{{$assignment->score}}
                            </div>
                        </div>

                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="bootstrapBasicModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p  style="font-weight: bold;font-size: 16px">You are about to complete your assignment</p>
                    <p>Please confirm your submission</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" type="button" id="modalOk">OK</button>
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('mobile-custom-script')
    <script>
        $(function () {

            $('#btnSubmit').click(function () {
                $('#bootstrapBasicModal').modal('show');
                // if(c===true)
                // {
                //     $("#myForm").submit();
                // }
            });

            $('#modalOk').click(function () {
                $("#myForm").submit();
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




