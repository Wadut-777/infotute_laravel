@extends('layouts.UI.master')
@section('title')
    Staff Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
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
                    <span>Staff Form</span>
                </div>
                <form id="myForm" action="{{route('save-new-staff')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @include('dynamic_fields.dynamic_field_form')

                        @include('dynamic_fields.dynamic_field_form_rfid')
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary" id="btnsave" onclick="confirm('Do you want to submit?')">Submit</button>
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
