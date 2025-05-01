{{--@extends("pre-admission.index")--}}
@extends('layouts.master')

@section('title')
    Create Notice
@endsection

@section('custom-style')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>

    </style>
    <script src="https://cloud.tinymce.com/stable/tinymce.min.js"></script>
    <script>tinymce.init({ selector:'textarea' });</script>

@endsection
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
@section('main-content')
    <br><br>
    <div class="container">
        <div class="col-sm-8">
            <br><br>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{route("save-notice")}}" method="post">
                @csrf
                <table>
                    <tr>
                        <th>Title</th>
                        <th><input type="text" name="title" class="form-control" value="{{old('title')}}"></th>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <th><textarea name="description" id="" cols="30" rows="10" class="form-control">{{old('description')}}</textarea></th>
                    </tr>
                    <tr>
                        <th>Publish To : </th>
                        <th>
                            <input type="checkbox" name="publish[]" value="students">Students
                            <input type="checkbox" name="publish[]" value="teachers">Teachers
                            <input type="checkbox" name="publish[]" value="parents">Parents
                            <input type="checkbox" name="publish[]" value="null" hidden checked>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                        <th>
                            <input type="submit" value="save" class="btn btn-primary">
                        </th>
                    </tr>
                </table>
            </form>
        </div>
        <div class="col-sm-4">

        </div>
    </div>
@endsection

@section('custom-script')
@endsection