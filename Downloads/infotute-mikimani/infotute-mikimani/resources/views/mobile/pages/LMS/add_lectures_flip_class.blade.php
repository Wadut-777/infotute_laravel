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
            <h4>Add Lecture</h4>
            <div class="card">
                <div class="card-body">
                    <form action="{{route('post-lms-add-lecture')}}" method="post">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">Lecture Title</label>
                            <input class="form-control" name="lectureTitle" id="lectureTitle" type="text" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">Description</label>
                            <textarea class="form-control" name="lectureDescription" id="lectureDescription" required cols="3" rows="5" placeholder=""></textarea>
                        </div>
                        <input type="hidden" name="subjectId" value="{{$sid}}">
                        <input type="hidden" name="lmsSectionId" value="{{$sbsecid}}">
                        <input type="hidden" name="classId" value="{{$cid}}">
                        <input type="hidden" name="section" value="{{$secId}}">
                        <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit">
                            Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection




