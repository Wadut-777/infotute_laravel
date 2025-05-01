@extends('layouts.UI.master')
@section('title')
    Student Form
@endsection
@section('custom-css')
    <style>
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
                        </div>
                        @foreach($dynamicGroup as $dg)
                            <div class="col-md-12 col-lg-12">
                                <div class="expanel expanel">
                                    <div class="expanel-heading" style="background-color: #E3F2FD">
                                        <h3 class="expanel-title">{{$dg->group_name}}</h3>
                                    </div>
                                    <div class="expanel-body">
                                        <div class="row">
                                            @foreach($dynamicField as $df)
                                                @if($dg->id==$df->dynamic_group_id)
                                                    @php $field_per_row  =   3; @endphp
                                                    @if($dg->field_qty<>null)
                                                        @php $field_per_row  =   12/$dg->field_qty; @endphp
                                                    @endif
                                                    <div class="col-sm-{{$field_per_row}} col-md-{{$field_per_row}}">
                                                        <div class="form-group">
                                                            @php
                                                                $required=false;
                                                                if($df->validator_name=="required"){
                                                                    $required=true;
                                                                }
                                                            @endphp
                                                            @if($dg->id==$df->dynamic_group_id)
                                                                <label class="form-label">{{$df->label_name}}
                                                                    @if($required)
                                                                        <sup><span id="label-star{{ $df->id }}" style="color:#FF0000">★</span></sup>
                                                                    @endif
                                                                </label>
                                                                @if($df->field_type == "text")
                                                                    @if($df->rule_type=="text")
                                                                        <input type="text" class="form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                                    @elseif($df->rule_type=="number")
                                                                        <input type="text" class="form-control onlyNumeric" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif>
                                                                    @elseif($df->rule_type=="password")
                                                                        <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif>
                                                                    @elseif($df->rule_type=="date")
                                                                        <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif>
                                                                    @elseif($df->rule_type=="email")
                                                                        <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif>
                                                                    @else
                                                                        <span style="color: #FF0000">Other</span>
                                                                    @endif
                                                                @elseif($df->field_type == "textarea")
                                                                    <textarea rows="4" cols="50" class="form-control" name="{{$df->id}}" id="textarea{{$df->id}}" @if($required) required @endif>{{ old($df->id) }}</textarea>
                                                                @elseif($df->field_type == "select")
                                                                    <select class="form-control select2" id="select{{$df->id}}" name="{{$df->id}}" @if($required) required @endif>>
                                                                        @foreach($fieldOptions as $fo)
                                                                            @if($df->id==$fo->dynamic_field_id)
                                                                                <option value="{{$fo->id}}" @if($df->id==$fo->id) selected @endif>{{$fo->option_name}}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                @elseif($df->field_type == "radio")
                                                                    @foreach($fieldOptions as $fo)
                                                                        @if($df->id==$fo->dynamic_field_id)
                                                                            <div class="form-check-inline">
                                                                                <label class="form-check-label" for="dfro{{$fo->id}}">
                                                                                    <input type="radio" name="{{$df->id}}" id="dfro{{$fo->id}}" class="radio-check-verify" value="{{$fo->id}}" @if($df->id==$fo->id) selected @endif>
                                                                                    <span>{{$fo->option_name}}</span>
                                                                                </label>
                                                                            </div>
                                                                        @endif
                                                                    @endforeach
                                                                @elseif($df->field_type == "checkbox")
                                                                    @foreach($fieldOptions as $fo)
                                                                        @if($df->id==$fo->dynamic_field_id)
                                                                            <div class="form-check-inline">
                                                                                <label class="form-check-label" for="dfch{{$fo->id}}">
                                                                                    <input type="checkbox" name="{{$df->id}}[]" id="dfch{{$fo->id}}" class="radio-check-verify" value="{{$fo->id}}">
                                                                                    <span>{{$fo->option_name}}</span>
                                                                                </label>
                                                                            </div>
                                                                        @endif
                                                                    @endforeach
                                                                @elseif($df->field_type == "file")
                                                                    <div class="">
                                                                        <input type="file" class="form-control" id="{{$df->id}}" name="{{$df->id}}" @if($required) required @endif>
                                                                    </div>
                                                                @else
                                                                    <span style="color: #FF0000">Other</span>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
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
@endsection
