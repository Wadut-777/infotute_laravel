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
            <h4>Edit Lecture</h4>
            <div class="card">
                <div class="card-body">
                    <form action="{{route('post-edit-flip-session-mobile')}}" method="post">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">Lecture Title</label>
                            <input class="form-control" name="lectureTitle" id="lectureTitle" value="{{$retrieveLectures->title}}" type="text" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Description</label>
                            <textarea class="form-control" name="lectureDescription" id="lectureDescription" required cols="3" rows="5" placeholder="">{{$retrieveLectures->description}}</textarea>
                        </div>

                        <input type="hidden" name="subjectId" value="{{$sid}}">
                        <input type="hidden" name="lmsSessionId" value="{{$id}}">
                        <input type="hidden" name="classId" value="{{$cid}}">
                        <input type="hidden" name="section" value="{{$secId}}">
                        <input type="hidden" name="subSecId" value="{{$subSecId}}">
                        <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection




