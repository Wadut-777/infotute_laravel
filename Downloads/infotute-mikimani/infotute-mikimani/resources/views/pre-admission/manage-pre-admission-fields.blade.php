@extends('layouts.UI.master')

@section('title')
    Pre-Admission Dynamic Form
@endsection

@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .my-custom-scrollbar {
            position: relative;
            height: 510px;
            overflow: auto;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .draggableFieldsClass{
            background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;
        }
    </style>
@endsection
@section('main-content')
    {{--<input type="text" id="groupId" hidden value="{{ $groupType->id }}">--}}
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Manage Pre-Admission</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Manage Pre-Admission</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fields</li>
                </ol>
            </div>

            @include('dynamic_fields.dynamic_field')

        </div>
    </div>
@endsection

@section('custom-script')
    @include('dynamic_fields.dynamic_field_js')

@endsection
