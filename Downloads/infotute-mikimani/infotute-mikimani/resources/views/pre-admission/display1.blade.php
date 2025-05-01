{{--@extends("pre-admission.index")--}}
@extends('layouts.master')

@section('title')
    Form
@endsection

@section('custom-style')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
        <div class="container col-5">
            @include('layouts.messages')

            <form id="myForm" action="{{route('Save-New-Pre-Admission')}}" method="post" enctype="multipart/form-data">
                {{ csrf_field() }}

                <label class="alert alert-danger col-sm-12">Static Fields</label></br>
                {{--<label>Department:</label>--}}
                {{--<select class="form-control" name="department" id="department" value="{{ 'department' }}">--}}
                {{--<option value="">--Select--</option>--}}
                {{--<option value="0">No Department</option>--}}
                {{--@foreach($allDept as $dept)--}}
                {{--<option value="{{$dept->id}}">{{$dept->name}}</option>--}}
                {{--@endforeach--}}

                {{--</select>--}}
                <label>Class:</label>

                <select name="clas" id="clas" class="form-control">
                    <option value="" selected disabled hidden>Select a Class</option>
                    @foreach($allDept as $singleDept)
                        <optgroup label="{{$singleDept->name}}">
                            @foreach($allClasses as $singleClass)
                                @if($singleClass->departmentid==$singleDept->id)
                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                @endif
                            @endforeach
                        </optgroup>
                    @endforeach
                    <optgroup label="No Department">
                        @foreach($allClasses as $singleClass)
                            @if($singleClass->departmentid==null)
                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                            @endif
                        @endforeach
                    </optgroup>
                </select>

                {{--<select class="form-control" id="clas" name="clas">--}}
                {{--<option value="">--Select--</option>--}}
                {{--</select>--}}
                <label >Section:</label>
                <select class="form-control" id="section" name="section">
                    <option value="" selected disabled hidden>Select a Section</option>
                </select>


                @foreach($dynamicGroup as $dg)
                    <center><label id="errorMsg"></label></center>
                    <label class="alert alert-danger col-sm-12">{{$dg->group_name}}</label></br>
                    @foreach($dynamicField as $df)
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

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="number")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}"  >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="password")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="date")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "text")&&($df->rule_type=="email")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif

                            <br/>
                        @elseif(($df->field_type == "textarea")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <textarea rows="4" cols="50" class="form-control" name="{{$df->id}}" id="textarea{{$df->id}}" value="{{ old($df->id) }}"></textarea>
                            <br/>
                        @elseif(($df->field_type == "select")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required>
                                @foreach($fieldOptions as $fo)
                                    @if($df->id==$fo->dynamic_field_id)
                                        <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                    @endif
                                @endforeach

                            </select>
                            <br/>
                        @elseif(($df->field_type == "radio")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            @foreach($fieldOptions as $fo)
                                @if($df->id==$fo->dynamic_field_id)
                                    <input type="radio"  name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}">{{$fo->option_name}}
                                @endif
                            @endforeach
                            {{--<input type="radio"  name="{{$df->id}}" class="radio-check-verify" value="" checked hidden>--}}

                            <br/>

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
                            <br/>
                        @elseif(($df->field_type == "file")&&($dg->id==$df->dynamic_group_id))
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <input type="file" class="form-control" id="{{$df->id}}" name="{{$df->id}}">
                            <br/>
                        @endif
                    @endforeach
                @endforeach
                <input type="submit" value="Save" id="btnsave" class="form-control btn btn-success">
            </form>
        </div>
@endsection

@section('custom-script')
    <script>
        $(document).ready(function(){
            //retrieve class based on department
            $("#department").change(function(){
                //alert($("#department").val());
                var did=$("#department").val();
                var url="{{route('retrieve-class')}}";

                if ($("#department").val()==""){
                    $('#clas').empty();
                    $('#section').empty();
                }

                $.get(url,{DepartmentId:did},function (data) {
                    $('#clas').empty();
                    $('#section').empty();



                    $('#clas').append('<option value=>--Select--</option>');
                    $('#section').append('<option value=>--Select--</option>');
                    $.each(data,function (index,clasObj) {
                        //alert(clasObj.name);
                        $('#clas').append('<option value="'+clasObj.id+'">'+clasObj.name+'</option>')
                    });
                })
            });

            //retrieve section based on class
            $("#clas").change(function(){
                //alert($("#clas").val());
                var cid=$("#clas").val();
                var url="{{route('retrieve-section')}}";


                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        //alert(clasObj.name);
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });
        });

    </script>
@endsection
