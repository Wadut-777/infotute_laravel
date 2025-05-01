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
            <h4>Edit Section</h4>
            <div class="card">
                <div class="card-body">
                    <form action="{{route('post-lms-edit-section')}}" method="post">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="exampleInputText">Section Title</label>
                            <input class="form-control" name="sectionTitle" id="sectionTitle" type="text" value="{{$subSection->title}}" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="exampleTextarea1">What will Student be able to do at the end of this section?</label>
                            <textarea class="form-control" name="sectionObjective" id="sectionObjective" required cols="3" rows="5" placeholder="">{{$subSection->objective}}</textarea>
                        </div>
                        <input type="hidden" name="editSectionId" value="{{$subSection->id}}">
                        <input type="hidden" name="sId" value="{{$sId}}">
                        <input type="hidden" name="classId" value="{{$clas}}">
                        <input type="hidden" name="section" value="{{$section}}">
                        <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection




