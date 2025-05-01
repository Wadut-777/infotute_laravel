@extends('layouts_new.master')

@section('title')
    Pre-Admission Dynamic Form
@endsection

@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/new_UI/css/mobile_verification.css')}}">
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
        .switch-indicator{
            background-color: #fa500d;
        }
    </style>
@endsection
@section('main-content')
    {{--<input type="text" id="groupId" hidden value="{{ $groupType->id }}">--}}
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Manage Pre-Admission</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Manage Pre-Admission</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Fields</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            @include('dynamic_fields.dynamic_field_new')

        </div>
    </div>
@endsection

@section('custom-script')
    @include('dynamic_fields.dynamic_field_js')

@endsection
