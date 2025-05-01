{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Edit Notice
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>

    </style>
    <script src="https://cloud.tinymce.com/stable/tinymce.min.js"></script>
    <script>tinymce.init({ selector:'textarea' });</script>--}}
@endsection
{{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
@section('main-content')
    @include('layouts.messages')
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        Update Notice
                    </div>
                    <div class="card-body">
                        <form action="{{route("update-notice",$retrieveNotice->id)}}" method="post">
                            @csrf
                            <table>
                                <tr>
                                    <th>Title</th>
                                    <th><input type="text" name="title" value="{{$retrieveNotice->title}}" class="form-control"></th>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <th><textarea name="description" id="" cols="30" rows="10" class="form-control">
                                {{$retrieveNotice->description}}
                            </textarea></th>
                                </tr>
                                <tr>
                                    <th>Publish To : </th>
                                    <th>
                                        @if($retrieveNotice->students==1)
                                            <input type="checkbox" name="publish[]" value="students" checked>Students
                                        @else
                                            <input type="checkbox" name="publish[]" value="students">Students
                                        @endif

                                        @if($retrieveNotice->teachers==1)
                                            <input type="checkbox" name="publish[]" value="teachers" checked>Teachers
                                        @else
                                            <input type="checkbox" name="publish[]" value="teachers">Teachers
                                        @endif

                                        @if($retrieveNotice->parents==1)
                                            <input type="checkbox" name="publish[]" value="parents" checked>Parents
                                        @else
                                            <input type="checkbox" name="publish[]" value="parents">Parents
                                        @endif

                                        <input type="checkbox" name="publish[]" value="null" hidden checked>

                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>
                                        <input type="submit" value="update" class="btn btn-primary">
                                    </th>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('custom-script')
@endsection
