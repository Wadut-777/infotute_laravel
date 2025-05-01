@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>


    </style>
@endsection
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">

            {{--            <div class="alert custom-alert-3 alert-primary alert-dismissible fade show" role="alert">--}}
            {{--                <svg width="24" height="24" viewBox="0 0 16 16" class="bi bi-check-circle" fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
            {{--                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>--}}
            {{--                    <path fill-rule="evenodd" d="M10.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.236.236 0 0 1 .02-.022z"/>--}}
            {{--                </svg>--}}
            {{--                <div class="alert-text" style="margin-top: 2%">--}}
            {{--                    <h6>Post Added Successfully!</h6>--}}
            {{--                </div>--}}
            {{--                <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close" style="margin-top: 3%"></button>--}}
            {{--            </div>--}}
            <h3>Add Post!</h3>
            <div class="card user-data-card">
                <div class="card-body">
                    <form action="{{route('post-lms-add-post')}}" method="post">
                        @csrf()
                        <div class="form-group mb-3">
                            <textarea class="form-control" id="bio" name="postMessage" cols="30" rows="10" placeholder="Share what you've been up to"></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <input type="file" class="form-control" name="postFile">
                        </div>
                        <input type="hidden" name="subjectId" value="{{$sid}}">
                        <input type="hidden" name="classId" value="{{$cid}}">

                        {{--                        <label style="font-size: 15px">Share with</label>--}}
                        {{--                        <!-- Default checkbox -->--}}
                        {{--                        <div class="form-check">--}}
                        {{--                            <input class="form-check-input" type="checkbox" value="" id="defaultCheckbox">--}}
                        {{--                            <label class="form-check-label" for="defaultCheckbox"> Teacher </label>--}}
                        {{--                        </div>--}}
                        {{--                        <!-- Checked checkbox -->--}}
                        {{--                        <div class="form-check">--}}
                        {{--                            <input class="form-check-input" type="checkbox" value="" id="checkedCheckbox" checked>--}}
                        {{--                            <label class="form-check-label" for="checkedCheckbox">Students</label>--}}

                        {{--                            <div class="form-check">--}}
                        {{--                                <input class="form-check-input form-check-success" type="radio" name="exampleRadio" id="successRadio" checked>--}}
                        {{--                                <label class="form-check-label" for="successRadio">All Students</label>--}}
                        {{--                            </div>--}}

                        {{--                            <!-- Warning Radio -->--}}
                        {{--                            <div class="form-check">--}}
                        {{--                                <input class="form-check-input form-check-warning" type="radio" name="exampleRadio" id="warningRadio">--}}
                        {{--                                <label class="form-check-label" for="warningRadio">Selected Students</label>--}}
                        {{--                            </div>--}}

                        {{--                            <div class="form-group">--}}
                        {{--                                <label class="form-label" for="multipleSelect">Multiple select</label>--}}
                        {{--                                <select class="form-select" id="multipleSelect" name="" multiple aria-label="multiple select example">--}}
                        {{--                                    <option value="1" selected>4</option>--}}
                        {{--                                    <option value="2">Akki</option>--}}
                        {{--                                    <option value="3">Pari</option>--}}
                        {{--                                    <option value="4">Abi</option>--}}
                        {{--                                    <option value="4">Max</option>--}}
                        {{--                                    <option value="4">Tom</option>--}}
                        {{--                                    <option value="4">Elle</option>--}}
                        {{--                                </select>--}}
                        {{--                            </div>--}}

                        {{--                        </div>--}}

                        {{--                        <!-- Success Radio -->--}}


                        {{--                        <label style="font-size: 15px; margin-top: 10%">Notify</label>--}}
                        {{--                        <!-- Default checkbox -->--}}
                        {{--                        <div class="form-check">--}}
                        {{--                            <input class="form-check-input" type="checkbox" value="" id="defaultCheckbox">--}}
                        {{--                            <label class="form-check-label" for="defaultCheckbox"> Notify students by email </label>--}}
                        {{--                        </div>--}}
                        <div style="margin-top: 10%">

                            <button class="btn btn-sm btn-primary" type="submit">Post </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



