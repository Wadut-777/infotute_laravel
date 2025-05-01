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
            <h4>Add Lecture File</h4>
            <div class="card">
                <div class="card-body">
                    <form action="{{route('post-add-lecture-file-mobile')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">Content Title</label>
                            <input class="form-control" name="fileTitle" id="fileTitle" type="text" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">File Type</label>
                            <select class="form-control" name="type" id="type" required>
                                <option selected disabled>select type</option>
                                <option value="video">Video</option>
                                <option value="audio">Audio</option>
                                <option value="document">Document</option>
                                <option value="image">Image</option>
                                <option value="link">Video Link</option>
                                <option value="text">Text</option>
                            </select>
                        </div>

                        <div class="form-group" id="upload">
                            <label class="form-label" for="exampleTextarea1">Upload File</label>
                            <input type="file" class="form-control" name="file" id="file">
                        </div>
                        <div class="form-group" id="textdoc">
                            <label class="form-label" for="exampleTextarea1">Content Description</label>
                            <textarea class="form-control" name="description" id="description"></textarea>
{{--                            <input type="text" class="form-control" name="description" id="description">--}}
                        </div>
                        <div class="form-group" id="mylink">
                            <label class="form-label" for="exampleTextarea1">Link</label>
                            <input type="text" class="form-control" name="description" id="description">
                        </div>
                        <input type="hidden" name="subjectId" value="{{$sid}}">
                        <input type="hidden" name="lmsSectionId" value="{{$subSecid}}">
                        <input type="hidden" name="classId" value="{{$class_id}}">
                        <input type="hidden" name="section" value="{{$secId}}">
                        <input type="hidden" name="lmsLectureId" value="{{$lectureId}}">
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
        $(document).ready(function() {
            $('#upload').hide();
            $('#textdoc').hide();
            $('#mylink').hide();

            $('#type').on('change',function()
            {
                if($('#type').val() == 'text')
                {
                    $('#upload').hide();
                    $('#textdoc').show();
                    $('#mylink').hide();
                }
                else if($('#type').val() == 'link')
                {
                    $('#upload').hide();
                    $('#textdoc').hide();
                    $('#mylink').show();
                }
                else
                {
                    $('#upload').show();
                    $('#textdoc').hide();
                    $('#mylink').hide();
                }
            });

        });
    </script>

@endsection




