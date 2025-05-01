@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .icon-bar {
            position: fixed;
            top: 75%;
            transform: translateX(700%);
        }
        .list-group-item {
            border-bottom: 1px solid rgba(0,0,0,.125)!important;
        }
        a {
            color: inherit;
        }
    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h4>{{$title}}</h4>
            @foreach($retrieveLectures as $retrieveSingleLectures)
                <div class="card" style="border-radius: 2%; margin-top: 5%" id="lecture{{$retrieveSingleLectures->id}}">
                    <div class="card-header" style="background-color: #1a237e">
                        <h4 class="text-white" style="text-align: left"> Lecture : {{$retrieveSingleLectures->title}}</h4>
                    </div>

                    <div class="card-body">
                        <div class="card-content">
                            <p style="text-align: justify">{{$retrieveSingleLectures->description}}</p>
                            @if(Auth::user()->user_type == 'teacher')
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row" style="margin-bottom: 15px">
                                            <div class="col-4">
                                                <div class="form-check form-switch">
                                                    <input type="checkbox" id="{{$retrieveSingleLectures->id}}" class="changeStatus form-check-input" name="{{$retrieveSingleLectures->status}}" value="{{$retrieveSingleLectures->id}}" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif>
                                                    @if($retrieveSingleLectures->status == "live")
                                                        <label class="form-check-label" for="flexSwitchCheckDefault"><span id="statusLebel{{$retrieveSingleLectures->id}}">live</span></label>
                                                    @else
                                                        <label class="form-check-label" for="flexSwitchCheckDefault"><span id="statusLebel{{$retrieveSingleLectures->id}}">Draft</span></label>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-8">
                                                <div class="d-flex flex-wrap circle-btn-wrapper" style="float: right">
                                                    <a class="btn btn-circle btn-info" href="{{route('get-add-lecture-file-mobile',[$retrieveSingleLectures->id,$sid,$class_id,$secId,$subSecid])}}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                                        </svg>
                                                    </a>&nbsp;
                                                    <a class="btn btn-circle btn-danger" href="#" onclick="deleteLecture({{$retrieveSingleLectures->id}})">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                                    </a>&nbsp;
                                                    <a class="btn btn-circle btn-primary" href="{{route('get-edit-flip-session-mobile',[$retrieveSingleLectures->id,$sid,$class_id,$secId,$subSecid])}}">
                                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <ul class="list-group">
                                @foreach($retrieveLecturesVideos as $retrieveSingleLecturesVideos)
                                    @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)

                                        <li class="list-group-item" id="videoList{{$retrieveSingleLecturesVideos->id}}">
                                            <a href="{{route("get-lms-student-player",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-play-btn" viewBox="0 0 16 16">
                                                    <path d="M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814l-3.5-2.5z"/>
                                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm15 0a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                                </svg> {{$retrieveSingleLecturesVideos->title}}
                                            </a>
                                            <span style="float: right" @if(Auth::user()->user_type !== 'teacher') hidden @endif><i class="fa fa-times" aria-hidden="true" onclick="deleteDoc({{$retrieveSingleLecturesVideos->id}},'video')"></i></span>
                                        </li>

                                    @endif
                                @endforeach
                                @foreach($retrieveLecturesAudios as $retrieveSingleLecturesAudios)
                                    @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)

                                        <li class="list-group-item" id="audioList{{$retrieveSingleLecturesAudios->id}}">
                                            <a href="{{route("get-lms-student-player",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-headset" viewBox="0 0 16 16">
                                                    <path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5z"/>
                                                </svg> {{$retrieveSingleLecturesAudios->title}}
                                            </a>
                                            <span style="float: right" @if(Auth::user()->user_type !== 'teacher') hidden @endif><i class="fa fa-times" aria-hidden="true" onclick="deleteDoc({{$retrieveSingleLecturesAudios->id}},'audio')"></i></span>
                                        </li>
                                    @endif
                                @endforeach
                                {{--@foreach($retrieveLecturesPresentations as $retrieveSingleLecturesPresentation)
                                    @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                        <li class="list-group-item" id="pptList{{$retrieveSingleLecturesPresentation->id}}">
                                            <a href="{{route("get-lms-student-player",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20cft" fill="currentColor" class="bi bi-display" viewBox="0 0 16 16">
                                                    <path d="M0 4s0-2 2-2h12s2 0 2 2v6s0 2-2 2h-4c0 .667.083 1.167.25 1.5H11a.5.5 0 0 1 0 1H5a.5.5 0 0 1 0-1h.75c.167-.333.25-.833.25-1.5H2s-2 0-2-2V4zm1.398-.855a.758.758 0 0 0-.254.302A1.46 1.46 0 0 0 1 4.01V10c0 .325.078.502.145.602.07.105.17.188.302.254a1.464 1.464 0 0 0 .538.143L2.01 11H14c.325 0 .502-.078.602-.145a.758.758 0 0 0 .254-.302 1.464 1.464 0 0 0 .143-.538L15 9.99V4c0-.325-.078-.502-.145-.602a.757.757 0 0 0-.302-.254A1.46 1.46 0 0 0 13.99 3H2c-.325 0-.502.078-.602.145z"/>
                                                </svg> {{$retrieveSingleLecturesPresentation->title}}
                                            </a>
                                            <span style="float: right" @if(Auth::user()->user_type !== 'teacher') hidden @endif><i class="fa fa-times" aria-hidden="true" onclick="deleteDoc({{$retrieveSingleLecturesPresentation->id}},'ppt')"></i></span>

                                        </li>
                                    @endif
                                @endforeach--}}
                                @foreach($retrieveLecturesDocs as $retrieveSingleLecturesDoc)
                                    @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                        <li class="list-group-item" id="docList{{$retrieveSingleLecturesDoc->id}}">
                                            <a href="{{route("get-lms-student-player",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}">
                                                @if($retrieveSingleLecturesDoc->original_document_type=="image")
                                                    <i class="fa fa-picture-o"></i>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16">
                                                        <path d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z"/>
                                                        <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z"/>
                                                        <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z"/>
                                                    </svg>
                                                @endif{{$retrieveSingleLecturesDoc->title}}
                                            </a>
                                            <span style="float: right" @if(Auth::user()->user_type !== 'teacher') hidden @endif><i class="fa fa-times" aria-hidden="true" onclick="deleteDoc({{$retrieveSingleLecturesDoc->id}},'doc')"></i></span>
                                        </li>
                                    @endif
                                @endforeach
                                @foreach($retrieveLecturesTexts as $retrieveSingleLecturesText)
                                    @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                        <li class="list-group-item" id="textList{{$retrieveSingleLecturesText->id}}">
                                            <a href="{{route("get-lms-student-player",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-file-text" viewBox="0 0 16 16">
                                                    <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5zM5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1H5z"/>
                                                    <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
                                                </svg> {{$retrieveSingleLecturesText->title}}
                                            </a>
                                            <span style="float: right" @if(Auth::user()->user_type !== 'teacher') hidden @endif><i class="fa fa-times" aria-hidden="true" onclick="deleteDoc({{$retrieveSingleLecturesText->id}},'text')"></i></span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach

            @if(Auth::user()->user_type == 'teacher')
                <div class="icon-bar">
                    <a class="btn btn-circle btn-primary" href="{{route('get-lms-add-lecture',[$subSecid,$sid,$class_id,$secId])}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{--delete documents--}}
    <div class="modal fade" id="deleteAttachments" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p  style="font-weight: bold;font-size: 16px">Are you sure?</p>
                    <p>Delete file</p>
                    <input type="hidden" name="docId" id="docId">
                    <input type="hidden" name="type" id="type">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" type="button" id="deleteFile">OK</button>
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{--delete lecture--}}
    <div class="modal fade" id="deleteLecture" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="width: 86%; margin-left: 7%;">
                <div class="modal-body">
                    <p style="font-weight: bold;font-size: 16px">Are you sure?</p>
                    <p>Delete Lecture</p>
                    <input type="hidden" name="lecId" id="lecId">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" type="button" id="deleteLectureButoon">OK</button>
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('mobile-custom-script')
    <script>
        $(function () {

            $('.changeStatus').change(function () {
                console.log($(this).val());
                var id = $(this).val();
                //console.log($(this).attr("data-status"));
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

                var url = "{{route('update-lecture-status')}}";
                $.post(url,{
                    lectureId   :   $(this).val(),
                    status      :   statusChangeTo,
                    _token      :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        if(statusChangeTo === "draft")
                        {
                            console.log('drafttt');
                            $('#statusLebel' + id).text('draft');
                        }

                        if(statusChangeTo === "live")
                        {
                            console.log('liveee');
                            $('#statusLebel' + id).text('live');
                        }
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert("Error.")
                    }
                    else if(data.status==="fail"){
                        alert("Fail.")
                    }
                });

            });

        });

        $('#deleteLectureButoon').on('click',function()
        {
            $('#deleteLecture').modal('hide');
            console.log($('#lecId').val());
            var lecId = $('#lecId').val();
            $.ajax({
                method   : "DELETE",
                url      : "{{route('delete-lms-lecture')}}",
                dataType : "json",
                data: {
                    lectureId   : lecId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    $('#lecture'+lecId).remove();
                },
                error: function () {
                    console.log("error")
                }
            })


        });

        $('#deleteFile').on('click',function()
        {
            $('#deleteAttachments').modal('hide');
            console.log($('#docId').val());
            console.log($('#type').val());
            var docId = $('#docId').val();
            var type = $('#type').val();
            $.ajax({
                method   : "DELETE",
                url      : "{{route('post-delete-lecture-file-mobile')}}",
                dataType : "json",
                data: {
                    fileId   : docId,
                    type : type,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    if(response.type === "video")
                    {
                        $('#videoList'+docId).remove();
                    }
                    if(response.type === "audio")
                    {
                        $('#audioList'+docId).remove();
                    }
                    if(response.type === "ppt")
                    {
                        $('#pptList'+docId).remove();
                    }
                    if(response.type === "doc")
                    {
                        $('#docList'+docId).remove();
                    }
                    if(response.type === "text")
                    {
                        $('#textList'+docId).remove();
                    }

                    $('#lecture'+lecId).remove();
                },
                error: function () {
                    console.log("error")
                }
            })
        });

        //delete attachment
        function deleteDoc(id,type)
        {
            $('#deleteAttachments').modal('show');
            $('#docId').val(id);
            $('#type').val(type);
        }

        //delete lecture
        function deleteLecture(id)
        {
            console.log(id);
            $('#deleteLecture').modal('show');
            $('#lecId').val(id);
        }
    </script>
@endsection




