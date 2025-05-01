@extends('layouts.UI.master')
@section('title')
    Teacher Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }
        .radio-check-verify {

        }
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Wizard</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header">
                    <span>Teacher Form</span>
                </div>
                <form id="myForm" action="{{route('Save-New-Teacher')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @include('dynamic_fields.dynamic_field_form')

                        @include('dynamic_fields.dynamic_field_form_rfid')

                    </div>
                    <div class="card-footer text-right">
                        {{--@if(!$demo)--}}
                        <button type="submit" class="btn btn-primary" id="btnsave" onclick="confirm('Do you want to submit?')">Submit</button>
                        {{--@endif--}}
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script>
        $(document).ready(function(){

        });
    </script>
@endsection
