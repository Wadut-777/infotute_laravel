@extends('layouts.UI.master')
@section('title')
    Student Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Form</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header">
                    <span>Student Form</span>
                </div>
                <form id="myForm" action="{{route('Save-New-Student')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            @include('deptclass.academic_header')
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>RFID</label>
                                    <input type="text" class="form-control" name="rfid">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="admission_type" class="col-form-label">Admission Type</label>
                                    <span style="color: #FF0000">*</span>
                                    <select name="admission_type" id="admission_type" class="form-control" required>
                                        <option value="" selected hidden>Select</option>
                                        <option value="new">New</option>
                                        <option value="renewal">Renewal</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @include('dynamic_fields.dynamic_field_form')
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
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
@endsection
