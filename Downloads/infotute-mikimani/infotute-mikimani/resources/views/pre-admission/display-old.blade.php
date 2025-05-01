@extends('layouts.master1')
{{--@extends('layouts.UI.master')--}}
@section('title')
    Pre-Admission Form
@endsection
@section('custom-style')
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <div class="card">
            <div class="card-header">
                <span>Pre Admission Form</span>
            </div>
            <div class="card-body">
                <form id="myForm" action="{{route('Save-New-Pre-Admission')}}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row">
                        @include('deptclass.academic_header')
                    </div>
                    @foreach($dynamicGroup as $dg)
                        <label class="alert alert-danger col-sm-12">{{$dg->group_name}}</label>
                        <div class="row">
                            @foreach($dynamicField as $df)
                                @if($dg->id==$df->dynamic_group_id)
                                    @php $field_per_row  =   3; @endphp
                                    @if($dg->field_qty<>null)
                                        @php $field_per_row  =   12/$dg->field_qty; @endphp
                                    @endif
                                    <div class="col-md-{{$field_per_row}}">
                                        <div class="form-group">
                                            @php
                                                $required=false;
                                                if($df->validator_name=="required"){
                                                    $required=true;
                                                }
                                            @endphp
                                            @if(($df->field_type == "text")&&($df->rule_type=="text")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                    <input type="text" class="form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                    <input type="text" class="form-control" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @endif
                                            @elseif(($df->field_type == "text")&&($df->rule_type=="number")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                    <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}"  >
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                    <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @endif
                                            @elseif(($df->field_type == "text")&&($df->rule_type=="password")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                    <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                    <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @endif
                                            @elseif(($df->field_type == "text")&&($df->rule_type=="date")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                    <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                    <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @endif
                                            @elseif(($df->field_type == "text")&&($df->rule_type=="email")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                    <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                    <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                                                @endif
                                            @elseif(($df->field_type == "textarea")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                @endif
                                                <textarea rows="4" cols="50" class="form-control" name="{{$df->id}}" id="textarea{{$df->id}}" value="{{ old($df->id) }}"></textarea>
                                            @elseif(($df->field_type == "select")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                @endif
                                                <select class="form-control select2" id="select{{$df->id}}" name="{{$df->id}}" required>
                                                    @foreach($fieldOptions as $fo)
                                                        @if($df->id==$fo->dynamic_field_id)
                                                            <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            @elseif(($df->field_type == "radio")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                @endif
                                                @foreach($fieldOptions as $fo)
                                                    @if($df->id==$fo->dynamic_field_id)
                                                        <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}">{{$fo->option_name}}
                                                    @endif
                                                @endforeach
                                                {{--<input type="radio"  name="{{$df->id}}" class="radio-check-verify" value="" checked hidden>--}}
                                            @elseif(($df->field_type == "checkbox")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                @endif
                                                @foreach($fieldOptions as $fo)
                                                    @if($df->id==$fo->dynamic_field_id)
                                                        <input type="checkbox" name="{{$df->id}}[]" class="radio-check-verify" value="{{$fo->id}}">{{$fo->option_name}}
                                                    @endif
                                                @endforeach
                                                {{--<input type="checkbox" name="{{$df->id}}[]" class="radio-check-verify" value="" checked hidden>--}}
                                            @elseif(($df->field_type == "file")&&($dg->id==$df->dynamic_group_id))
                                                <label>{{$df->label_name}}</label>
                                                @if($required)
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                @else
                                                    <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                @endif
                                                <input type="file" class="form-control" id="{{$df->id}}" name="{{$df->id}}">
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                    {{--<input type="submit" value="Save" id="btnsave" class="btn btn-success">--}}
                    <button type="submit" class="btn btn-primary" id="btnsave">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>
        $(function(){

        });

    </script>
@endsection
