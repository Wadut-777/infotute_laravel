{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Library management
@endsection

@section('custom-style')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>
        .card{
            padding-bottom: 0!important;
        }
        h1,h2,h3,h4,h5,h6{
            margin: 0!important;
        }
        .card-header{
            box-shadow: 0px 5px 10px 0px rgba(229, 229, 229, 0.75)!important;
        }
        .ui-sortable-handle{
            padding-bottom: 10px!important;
        }
    </style>
@endsection
@section('main-content')

    <div style="width: 100%;padding: 0px;">
        <div style="height: 7%;width: 100%;box-shadow: 0px 1px 9px 2px #00000030;background-color: white">
            <div class="row">
                <div class="col-sm-12" style="padding: 11px 22px 11px 22px">
                    <div class="row">
                        <div class="col-sm-6" align="left">
                            <div style="color: gray;">
                                Home&nbsp;/&nbsp;Library&nbsp;/&nbsp;Manage Book Category&nbsp;/&nbsp;Custom Field Group
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="row">
        <br>
        <div class="col-12 text-center" align="center">
            @if(count($errors)>0)
                <div class="alert alert-danger col-sm-8" align="left">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>
                                <strong>{{$error}} </strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success col-sm-8" align="left" style="margin-top: 13px">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                    {{session('success')}}
                </div>
            @endif
            @if(session('fail'))
                <div class="alert alert-danger col-sm-8" align="left" style="margin-top: 13px">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                    {{session('fail')}}
                </div>
            @endif

            <div class="row text-left">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h5>Field Type </h5>
                            <small class="text-danger">(Drag these field to Fields Group)</small>
                            <div id="accordion">
                                <div class="card draggableFields" style="width:100%;height:auto">
                                    <div class="card-header" id="headingOne">
                                        <div class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse"
                                                    data-target="#draggableTextField" aria-expanded="true"
                                                    aria-controls="draggableTextField">
                                                <label><i class="fas fa-font"></i>&nbsp;&nbsp;&nbsp;<span>Text field</span></label>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card draggableFields" style="width:100%;height:auto">
                                    <div class="card-header" id="headingOne">
                                        <div class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse"
                                                    data-target="#draggableTextField" aria-expanded="true"
                                                    aria-controls="draggableTextField">
                                                <label><i class="fas fa-align-left"></i>&nbsp;&nbsp;&nbsp;<span>Text area</span></label>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card draggableFields" style="width:100%;height:auto">
                                    <div class="card-header" id="headingOne">
                                        <div class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse"
                                                    data-target="#draggableTextField" aria-expanded="true"
                                                    aria-controls="draggableTextField">
                                                <label><i class="fas fa-list-ul"></i>&nbsp;&nbsp;&nbsp;<span>Select field</span></label>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="card draggableFields" style="width:100%;height:auto">
                                    <div class="card-header" id="headingOne">
                                        <div class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse"
                                                    data-target="#draggableTextField" aria-expanded="true"
                                                    aria-controls="draggableTextField">
                                                <label><i class="far fa-check-square"></i>&nbsp;&nbsp;&nbsp;<span>Check box</span></label>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card draggableFields" style="width:100%;:100%;:100%;height:auto">
                                    <div class="card-header" id="headingOne">
                                        <div class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse"
                                                    data-target="#draggableTextField" aria-expanded="true"
                                                    aria-controls="draggableTextField">
                                                <label><i class="far fa-dot-circle"></i>&nbsp;&nbsp;&nbsp;<span>Radio button</span></label>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card draggableFields" style="width:100%;height:auto">
                                    <div class="card-header" id="headingOne">
                                        <div class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse"
                                                    data-target="#draggableTextField" aria-expanded="true"
                                                    aria-controls="draggableTextField">
                                                <label><i class="far fa-file"></i>&nbsp;&nbsp;&nbsp;<span>File</span></label>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">


                    <div id="sortGroup">

                        <div id="groupPanel{{ $dynamicGroup->id }}" class="row group-panel" data-index="{{$dynamicGroup->id}}"
                             data-position="{{$dynamicGroup->position}}">
                            <div class="col-sm-12" style="padding: 0px;">
                                <div id="accordion">
                                    <div class="card" style="border: 1px solid white">
                                        <div class="card-header" id="headingOne">
                                            @if($dynamicGroup->deletable == "yes")
                                                <div class="row">
                                                    <div class="col-sm-9" style="padding-left: 11px">
                                                        <h5>{{ $dynamicGroup->group_name }}</h5>
                                                    </div>
                                                    <div class="col-sm-3" align="right" style="padding-right: 15px">
                                                        <button style="padding:0px" class="btn btn-link"
                                                                data-toggle="collapse"
                                                                data-target="#group{{ $dynamicGroup->id }}"
                                                                aria-expanded="true" aria-controls="studentDetails">
                                                            <div id="pp" style="font-size: 18px;">
                                                                <i class="fas fa-cog"></i>
                                                            </div>
                                                        </button>
                                                    </div>


                                                </div>
                                            @else
                                                <div class="row">

                                                    <div class="col-sm-10">

                                                        <h5>{{ $dynamicGroup->group_name }}</h5>

                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div id="group{{ $dynamicGroup->id }}" class="collapse show"
                                             aria-labelledby="headingOne" data-parent="#accordion">
                                            <div class="card-body">
                                                <div id="accordion" class="sort-field" style="min-height:44px">
                                                    <input class="mygpid" type="text" value="{{ $dynamicGroup->id }}" hidden>
                                                    @foreach($dynamicField as $df)
                                                        @if($df->dynamic_group_id == $dynamicGroup->id)
                                                            {{--@if($df->deletable == "no")
                                                <div class="card draggableFields1" style="width:100%;height:auto;margin-bottom: -2px">
                                                    <div class="card-header" id="headingOne">
                                                        <div class="row">
                                                            <div class="col-sm-11" style="padding-left: 11px">
                                                                {{ $df->label_name }}
                                                            </div>
                                                            <div class="col-sm-1" align="right" style="padding-right: 15px">
                                                                <button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}" aria-expanded="true" aria-controls="draggableSelectField">
                                                                    <div id="pp" style="font-size: 18px;">
                                                                        <i class="fas fa-cog"></i>
                                                                    </div>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="field{{ $dynamicGroup->id }}{{ $df->id }}" class="collapse " aria-labelledby="headingOne" data-parent="#accordion">
                                                        <div class="card-body">
                                                            <div class="row justify-content-center">
                                                                <div class="col-sm-4">
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <spn>Field type : </spn>{{ $df->field_type }}
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <spn>Field rule : </spn>{{ $df->field_rule }}
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <spn>Field validation : </spn>{{ $df->field_validation }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else--}}
                                                            @if(($df->field_type == "text")) {{--&& ($df->rule_type == "text"))--}}
                                                            {{--@if($df->rule_type == "text")--}}
                                                            <div id="fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                 data-index="{{$df->id}}"
                                                                 data-position="{{$df->position}}"
                                                                 class="card draggableFields1"
                                                                 style="width:100%;height:auto">
                                                                <div class="card-header" id="headingOne">
                                                                    <div class="row">
                                                                        <div class="col-sm-9">
                                                                            <button class="btn btn-link"
                                                                                    style="padding:0px"
                                                                                    data-toggle="collapse"
                                                                                    data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                    aria-expanded="true"
                                                                                    aria-controls="draggableSelectField">

                                                                                <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>

                                                                                @if($df->validator_name=="required")
                                                                                    <sup><label id="label-star{{ $df->id }}"
                                                                                                style="color:#FF0000">★</label></sup>
                                                                                @else
                                                                                    <sup><label id="label-star{{ $df->id }}"
                                                                                                style="color:#FF0000"></label></sup>
                                                                                @endif


                                                                            </button>
                                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label
                                                                                    id="label{{ $df->id }}"
                                                                                    style="color:#00008B"></label>
                                                                        </div>
                                                                        <div class="col-sm-3" align="right"
                                                                             style="padding-right: 15px">
                                                                <span style="padding-right: 7px">
                                                                      <button class="btn btn-link" style="padding:0px"
                                                                              data-toggle="collapse"
                                                                              data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                              aria-expanded="true"
                                                                              aria-controls="draggableSelectField">
                                                                             <div id="pp" style="font-size: 18px;">
                                                                                 <i class="fas fa-cog"></i>
                                                                             </div>
                                                                      </button>
                                                                </span>
                                                                            <span style="color: red;padding-left: 7px">
                                                                       @if($df->deletable == "yes")<i
                                                                                        class="fas fa-trash"
                                                                                        onclick=ajaxDeleteField("fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                @endif

                                                                </span>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <div id="field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                     class="collapse hide"
                                                                     aria-labelledby="headingOne"
                                                                     data-parent="#accordion">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-6">
                                                                                <div class="row">
                                                                                    <div class="col-sm-12">
                                                                                        <div class="form-group">
                                                                                            <label for="exampleInputEmail1">Label
                                                                                                name</label>
                                                                                            <input type="text"
                                                                                                   data-field-id="{{ $df->id }}"
                                                                                                   oninput="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                                   onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                                   value="{{ $df->label_name }}"
                                                                                                   class="form-control"
                                                                                                   id="exampleInputEmail1"
                                                                                                   aria-describedby="emailHelp"
                                                                                                   placeholder="Label name">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <div class="row">
                                                                                    <div class="col-sm-12">
                                                                                        <div class="form-group">
                                                                                            <label for="exampleInputEmail1">Field
                                                                                                type</label>
                                                                                            <select class="form-control"
                                                                                                    data-field-id="{{ $df->id }}"
                                                                                                    onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dynamicGroup->id}}{{$df->id}}")>
                                                                                                @foreach($fieldType as $ft)
                                                                                                    @if($ft->field_type == "text")
                                                                                                        <option value="{{ $ft->id }}_{{ $ft->field_type}}"
                                                                                                                selected>{{ $ft->field_type }}</option>
                                                                                                    @else
                                                                                                        <option value="{{ $ft-> id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-sm">
                                                                                <div class="row">
                                                                                    <div class="col-sm">Validation
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-sm"
                                                                                         style="border: 1px solid lightgray;padding: 5px">
                                                                                        @foreach($fieldValidation as $fv)
                                                                                            @if($df->field_validation_id == $fv->id)
                                                                                                <div class="custom-control custom-radio">
                                                                                                    <input checked
                                                                                                           type="radio"
                                                                                                           id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                           name="select_validator_name{{$df->id}}"
                                                                                                           onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                           value="{{ $fv->id }}"
                                                                                                           class="custom-control-input">
                                                                                                    <label class="custom-control-label"
                                                                                                           for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                </div>
                                                                                            @else
                                                                                                <div class="custom-control custom-radio">
                                                                                                    <input type="radio"
                                                                                                           id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                           name="select_validator_name{{$df->id}}"
                                                                                                           onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                           value="{{ $fv->id }}"
                                                                                                           class="custom-control-input">
                                                                                                    <label class="custom-control-label"
                                                                                                           for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                </div>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </div>
                                                                                </div>
                                                                                <br>

                                                                            </div>

                                                                            <div class="col-sm">
                                                                                <div class="row enable-radio">
                                                                                    <div class="col-sm">
                                                                                        <div class="row">
                                                                                            <div class="col-sm">
                                                                                                Rules
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            <div class="col-sm"
                                                                                                 style="border: 1px solid lightgray;padding: 5px">
                                                                                                <div class="row enable_radio">
                                                                                                    <div class="col-sm-12">
                                                                                                        @foreach($fieldRule as $fr)
                                                                                                            @if($df->field_rule_id == $fr->id)
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input checked
                                                                                                                           type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                                           onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                                           name="select_rule_type{{$df->id}}"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @else
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                                           name="select_rule_type{{$df->id}}"
                                                                                                                           onchange="getFieldRuleValue({{$df->id}},{{$fr->id}})"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @endif
                                                                                                        @endforeach
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row enable-option"
                                                                                     hidden>
                                                                                    <div class="col-sm">
                                                                                        <div class="row">
                                                                                            <div class="col-sm">
                                                                                                Create Options
                                                                                            </div>
                                                                                            <div class="col-sm"
                                                                                                 align="right">
                                                                                                <div onclick=createOption("field+countId+")></div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            {{$a=null}}
                                                                                            @foreach($fieldOptions as $fo)

                                                                                                @if($fo->dynamic_field_id == $df->id)
                                                                                                    @php $a.=$fo->option_name."," @endphp

                                                                                                @endif

                                                                                            @endforeach
                                                                                            @php $a=rtrim($a,", "); @endphp
                                                                                            <div class="col-sm option-panel"
                                                                                                 style="border: 1px solid lightgray">
                                                                                                <input type="text"
                                                                                                       value="{{$a}}"
                                                                                                       class="form-control"
                                                                                                       onblur="createOption(this,{{ $df->id }})"
                                                                                                       placeholder="Option1, Option2, Option3">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{--@elseif($df->rule_type == "password")

                                                @elseif($df->rule_type == "number")

                                                @elseif($df->rule_type == "date")

                                                @elseif($df->rule_type == "email")
                                                @endif--}}

                                                            @elseif($df->field_type == "select")
                                                                <div id="fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                     data-index="{{$df->id}}"
                                                                     data-position="{{$df->position}}"
                                                                     class="card draggableFields1"
                                                                     style="width:100%;height:auto">
                                                                    <div class="card-header" id="headingOne">
                                                                        <div class="row">

                                                                            <div class="col-sm-9">

                                                                                <button class="btn btn-link"
                                                                                        style="padding:0px"
                                                                                        data-toggle="collapse"
                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                        aria-expanded="true"
                                                                                        aria-controls="draggableSelectField">
                                                                                    <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>

                                                                                    @if($df->validator_name=="required")
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000">★</label></sup>
                                                                                    @else
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000"></label></sup>
                                                                                    @endif
                                                                                </button>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label
                                                                                        id="label{{ $df->id }}"
                                                                                        style="color:#00008B"></label>
                                                                            </div>
                                                                            <div class="col-sm-3" align="right"
                                                                                 style="padding-right: 15px">
                                                                <span style="padding-right: 7px">
                                                                  <button class="btn btn-link" style="padding:0px"
                                                                          data-toggle="collapse"
                                                                          data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                          aria-expanded="true"
                                                                          aria-controls="draggableSelectField">
                                                                     <div id="pp" style="font-size: 18px;">
                                                                        <i class="fas fa-cog"></i>
                                                                     </div>
                                                                 </button>
                                                               </span>
                                                                                <span style="color: red;padding-left: 7px">
                                                                                        @if($df->deletable == "yes")
                                                                                        <i class="fas fa-trash"
                                                                                           onclick=ajaxDeleteField("fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                    @endif
                                                               </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div id="field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                         class="collapse hide"
                                                                         aria-labelledby="headingOne"
                                                                         data-parent="#accordion">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Label
                                                                                                    name</label>
                                                                                                <input type="text"
                                                                                                       class="form-control"
                                                                                                       value="{{ $df->label_name }}"
                                                                                                       onblur="labelNameOnBlurFunction(this,{{ $df->id }})"
                                                                                                       id="exampleInputEmail1"
                                                                                                       aria-describedby="emailHelp"
                                                                                                       placeholder="Label name">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Field
                                                                                                    type</label>
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dynamicGroup->id}}{{$df->id}}")>
                                                                                                    @foreach($fieldType as $ft)
                                                                                                        @if($ft->field_type == "select")
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}"
                                                                                                                    selected>{{ $ft->field_type }}</option>
                                                                                                        @else
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-sm">
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            Validation
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-sm"
                                                                                             style="border: 1px solid lightgray;padding: 5px">
                                                                                            @foreach($fieldValidation as $fv)
                                                                                                @if($df->field_validation_id == $fv->id)
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input checked
                                                                                                               type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                    <br>
                                                                                </div>
                                                                                <div class="col-sm">
                                                                                    <div class="row enable-radio"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Rules
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm"
                                                                                                     style="border: 1px solid lightgray;padding: 5px">
                                                                                                    <div class="row enable_radio">
                                                                                                        <div class="col-sm-12">
                                                                                                            @foreach($fieldRule as $fr)
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                                           name="select_rule_type{{$df->id}}"
                                                                                                                           onchange="getFieldRuleValue('{{$df->id}}','{{$fr->id}}')"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @endforeach
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row enable-option">
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Create Options
                                                                                                </div>
                                                                                                <div class="col-sm"
                                                                                                     align="right">
                                                                                                    <div onclick=createOption("field+countId+")></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                {{$a=null}}
                                                                                                @foreach($fieldOptions as $fo)

                                                                                                    @if($fo->dynamic_field_id == $df->id)
                                                                                                        @php $a.=$fo->option_name."," @endphp

                                                                                                    @endif

                                                                                                @endforeach
                                                                                                @php $a=rtrim($a,", "); @endphp
                                                                                                <div class="col-sm option-panel"
                                                                                                     style="border: 1px solid lightgray">
                                                                                                    <input type="text"
                                                                                                           value="{{$a}}"
                                                                                                           onblur="createOption(this,{{ $df->id }})"
                                                                                                           class="form-control"
                                                                                                           placeholder="Option1, Option2, Option3">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            @elseif($df->field_type == "textarea")
                                                                <div id="fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                     data-index="{{$df->id}}"
                                                                     data-position="{{$dynamicGroup->position}}"
                                                                     class="card draggableFields1"
                                                                     style="width:100%;height:auto">
                                                                    <div class="card-header" id="headingOne">
                                                                        <div class="row">
                                                                            <div class="col-sm-9"
                                                                                 id="labelf{{ $df->id }}">
                                                                                <button class="btn btn-link"
                                                                                        style="padding:0px"
                                                                                        data-toggle="collapse"
                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                        aria-expanded="true"
                                                                                        aria-controls="draggableSelectField">
                                                                                    <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                    @if($df->validator_name=="required")
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000">★</label></sup>
                                                                                    @else
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000"></label></sup>
                                                                                    @endif
                                                                                </button>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label
                                                                                        id="label{{ $df->id }}"
                                                                                        style="color:#00008B"></label>
                                                                            </div>
                                                                            <div class="col-sm-3" align="right"
                                                                                 style="padding-right: 15px">
                                                                                            <span style="padding-right: 7px">
                                                                                                <button class="btn btn-link"
                                                                                                        style="padding:0px"
                                                                                                        data-toggle="collapse"
                                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                                        aria-expanded="true"
                                                                                                        aria-controls="draggableSelectField">
                                                                                                    <div id="pp"
                                                                                                         style="font-size: 18px;">
                                                                                                        <i class="fas fa-cog"></i>
                                                                                                    </div>
                                                                                                </button>
                                                                                            </span>
                                                                                <span style="color: red;padding-left: 7px">
                                                                                        @if($df->deletable == "yes")
                                                                                        <i class="fas fa-trash"
                                                                                           onclick=ajaxDeleteField("fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                    @endif
                                                                                        </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div id="field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                         class="collapse hide"
                                                                         aria-labelledby="headingOne"
                                                                         data-parent="#accordion">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Label
                                                                                                    name</label>
                                                                                                <input type="text"
                                                                                                       class="form-control"
                                                                                                       id="exampleInputEmail1"
                                                                                                       onblur="labelNameOnBlurFunction(this,{{ $df->id }})"
                                                                                                       value="{{$df->label_name}}"
                                                                                                       aria-describedby="emailHelp"
                                                                                                       placeholder="Label name">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Field
                                                                                                    type</label>
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dynamicGroup->id}}{{$df->id}}")>
                                                                                                    @foreach($fieldType as $ft)
                                                                                                        @if($ft->field_type == "textarea")
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}"
                                                                                                                    selected>{{ $ft->field_type }}</option>
                                                                                                        @else
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-sm">
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            Validation
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-sm"
                                                                                             style="border: 1px solid lightgray;padding: 5px">
                                                                                            @foreach($fieldValidation as $fv)
                                                                                                @if($df->field_validation_id == $fv->id)
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input checked
                                                                                                               type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>

                                                                                    <br>

                                                                                </div>
                                                                                <div class="col-sm">
                                                                                    <div class="row enable-radio"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Rules
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm"
                                                                                                     style="border: 1px solid lightgray;padding: 5px">
                                                                                                    <div class="row enable_radio">
                                                                                                        <div class="col-sm-12">
                                                                                                            @foreach($fieldRule as $fr)
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                                           name="select_rule_type{{$df->id}}"
                                                                                                                           onchange="getFieldRuleValue('{{$df->id}}','{{$fr->id}}')"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @endforeach

                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row enable-option"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Create Options
                                                                                                </div>
                                                                                                <div class="col-sm"
                                                                                                     align="right">
                                                                                                    <div onclick=createOption("field+countId+")></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm option-panel"
                                                                                                     style="border: 1px solid lightgray">
                                                                                                    <input type="text"
                                                                                                           class="form-control"
                                                                                                           placeholder="Option name">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @elseif($df->field_type == "checkbox")
                                                                <div id="fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                     data-index="{{$df->id}}"
                                                                     data-position="{{$df->position}}"
                                                                     class="card draggableFields1"
                                                                     style="width:100%;height:auto">
                                                                    <div class="card-header" id="headingOne">
                                                                        <div class="row">
                                                                            <div class="col-sm-9">
                                                                                <button class="btn btn-link"
                                                                                        style="padding:0px"
                                                                                        data-toggle="collapse"
                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                        aria-expanded="true"
                                                                                        aria-controls="draggableSelectField">
                                                                                    <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                    @if($df->validator_name=="required")
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000">★</label></sup>
                                                                                    @else
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000"></label></sup>
                                                                                    @endif
                                                                                </button>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label
                                                                                        id="label{{ $df->id }}"
                                                                                        style="color:#00008B"></label>
                                                                            </div>
                                                                            <div class="col-sm-3" align="right"
                                                                                 style="padding-right: 15px">


                                                                <span style="padding-right: 7px">
                                                                                                <button class="btn btn-link"
                                                                                                        style="padding:0px"
                                                                                                        data-toggle="collapse"
                                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                                        aria-expanded="true"
                                                                                                        aria-controls="draggableSelectField">
                                                                                                    <div id="pp"
                                                                                                         style="font-size: 18px;">
                                                                                                        <i class="fas fa-cog"></i>
                                                                                                    </div>
                                                                                                </button>
                                                                                            </span>
                                                                                <span style="color: red;padding-left: 7px">
                                                                                        @if($df->deletable == "yes")
                                                                                        <i class="fas fa-trash"
                                                                                           onclick=ajaxDeleteField("fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                    @endif
                                                                                        </span>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div id="field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                         class="collapse hide"
                                                                         aria-labelledby="headingOne"
                                                                         data-parent="#accordion">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Label
                                                                                                    name</label>
                                                                                                <input type="text"
                                                                                                       class="form-control"
                                                                                                       id="exampleInputEmail1"
                                                                                                       onblur="labelNameOnBlurFunction(this,{{ $df->id }})"
                                                                                                       value=" {{ $df->label_name }}"
                                                                                                       aria-describedby="emailHelp"
                                                                                                       placeholder="Label name">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Field
                                                                                                    type</label>
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dynamicGroup->id}}{{$df->id}}")>
                                                                                                    @foreach($fieldType as $ft)
                                                                                                        @if($ft->field_type == "checkbox")
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}"
                                                                                                                    selected>{{ $ft->field_type }}</option>
                                                                                                        @else
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-sm">
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            Validation
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-sm"
                                                                                             style="border: 1px solid lightgray;padding: 5px">
                                                                                            @foreach($fieldValidation as $fv)
                                                                                                @if($df->field_validation_id == $fv->id)
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input checked
                                                                                                               type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                    <br>

                                                                                </div>
                                                                                <div class="col-sm">
                                                                                    <div class="row enable-radio"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Rules
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm"
                                                                                                     style="border: 1px solid lightgray;padding: 5px">
                                                                                                    <div class="row enable_radio">
                                                                                                        <div class="col-sm-12">
                                                                                                            @foreach($fieldRule as $fr)
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                                           name="select_rule_type{{$df->id}}"
                                                                                                                           onchange="getFieldRuleValue('{{$df->id}}','{{$fr->id}}')"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @endforeach
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row enable-option">
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Create Options
                                                                                                </div>
                                                                                                <div class="col-sm"
                                                                                                     align="right">
                                                                                                    <div onclick=createOption("field+countId+")></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                {{$a=null}}
                                                                                                @foreach($fieldOptions as $fo)

                                                                                                    @if($fo->dynamic_field_id == $df->id)
                                                                                                        @php $a.=$fo->option_name."," @endphp

                                                                                                    @endif

                                                                                                @endforeach
                                                                                                @php $a=rtrim($a,", "); @endphp
                                                                                                <div class="col-sm option-panel"
                                                                                                     style="border: 1px solid lightgray">
                                                                                                    <input type="text"
                                                                                                           value="{{$a}}"
                                                                                                           class="form-control"
                                                                                                           onblur="createOption(this,{{ $df->id }})"
                                                                                                           placeholder="Option1, Option2, Option3">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            @elseif($df->field_type == "file")
                                                                <div id="fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                     data-index="{{$df->id}}"
                                                                     data-position="{{$df->position}}"
                                                                     class="card draggableFields1"
                                                                     style="width:100%;height:auto">
                                                                    <div class="card-header" id="headingOne">
                                                                        <div class="row">
                                                                            <div class="col-sm-9"
                                                                                 id="labelf{{ $df->id }}">
                                                                                <button class="btn btn-link"
                                                                                        style="padding:0px"
                                                                                        data-toggle="collapse"
                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                        aria-expanded="true"
                                                                                        aria-controls="draggableSelectField">
                                                                                    <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                    @if($df->validator_name=="required")
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000">★</label></sup>
                                                                                    @else
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000"></label></sup>
                                                                                    @endif
                                                                                </button>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label
                                                                                        id="label{{ $df->id }}"
                                                                                        style="color:#00008B"></label>
                                                                            </div>
                                                                            <div class="col-sm-3" align="right"
                                                                                 style="padding-right: 15px">
                                                                                            <span style="padding-right: 7px">
                                                                                                <button class="btn btn-link"
                                                                                                        style="padding:0px"
                                                                                                        data-toggle="collapse"
                                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                                        aria-expanded="true"
                                                                                                        aria-controls="draggableSelectField">
                                                                                                    <div id="pp"
                                                                                                         style="font-size: 18px;">
                                                                                                        <i class="fas fa-cog"></i>
                                                                                                    </div>
                                                                                                </button>
                                                                                            </span>
                                                                                <span style="color: red;padding-left: 7px">
                                                                                        @if($df->deletable == "yes")
                                                                                        <i class="fas fa-trash"
                                                                                           onclick=ajaxDeleteField("fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                    @endif
                                                                                        </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div id="field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                         class="collapse hide"
                                                                         aria-labelledby="headingOne"
                                                                         data-parent="#accordion">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Label
                                                                                                    name</label>
                                                                                                <input type="text"
                                                                                                       class="form-control"
                                                                                                       id="exampleInputEmail1"
                                                                                                       onblur="labelNameOnBlurFunction(this,{{ $df->id }})"
                                                                                                       value="{{$df->label_name}}"
                                                                                                       aria-describedby="emailHelp"
                                                                                                       placeholder="Label name">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Field
                                                                                                    type</label>
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dynamicGroup->id}}{{$df->id}}")>
                                                                                                    @foreach($fieldType as $ft)
                                                                                                        @if($ft->field_type == "file")
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}"
                                                                                                                    selected>{{ $ft->field_type }}</option>
                                                                                                        @else
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-sm">
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            Validation
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-sm"
                                                                                             style="border: 1px solid lightgray;padding: 5px">
                                                                                            @foreach($fieldValidation as $fv)
                                                                                                @if($df->field_validation_id == $fv->id)
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input checked
                                                                                                               type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                    <br>

                                                                                </div>
                                                                                <div class="col-sm">
                                                                                    <div class="row enable-radio"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Rules
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm"
                                                                                                     style="border: 1px solid lightgray;padding: 5px">
                                                                                                    <div class="row enable_radio">
                                                                                                        <div class="col-sm-12">
                                                                                                            @foreach($fieldRule as $fr)
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                                           name="select_rule_type{{$df->id}}"
                                                                                                                           onchange="getFieldRuleValue('{{$df->id}}','{{$fr->id}}')"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @endforeach

                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row enable-option"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Create Options
                                                                                                </div>
                                                                                                <div class="col-sm"
                                                                                                     align="right">
                                                                                                    <div onclick=createOption("field+countId+")></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm option-panel"
                                                                                                     style="border: 1px solid lightgray">
                                                                                                    <input type="text"
                                                                                                           class="form-control"
                                                                                                           placeholder="Option name">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            @elseif($df->field_type == "radio")
                                                                <div id="fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                     data-index="{{$df->id}}"
                                                                     data-position="{{$df->position}}"
                                                                     class="card draggableFields1"
                                                                     style="width:100%;height:auto">
                                                                    <div class="card-header" id="headingOne">
                                                                        <div class="row">
                                                                            <div class="col-sm-9">
                                                                                <button class="btn btn-link"
                                                                                        style="padding:0px"
                                                                                        data-toggle="collapse"
                                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                                        aria-expanded="true"
                                                                                        aria-controls="draggableSelectField">
                                                                                    <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                    @if($df->validator_name=="required")
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000">★</label></sup>
                                                                                    @else
                                                                                        <sup><label id="label-star{{ $df->id }}"
                                                                                                    style="color:#FF0000"></label></sup>
                                                                                    @endif
                                                                                </button>
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label
                                                                                        id="label{{ $df->id }}"
                                                                                        style="color:#00008B"></label>
                                                                            </div>
                                                                            <div class="col-sm-3" align="right"
                                                                                 style="padding-right: 15px">
                                                                <span style="padding-right: 7px">
                                                                <button class="btn btn-link" style="padding:0px"
                                                                        data-toggle="collapse"
                                                                        data-target="#field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                        aria-expanded="true"
                                                                        aria-controls="draggableSelectField">
                                                                    <div id="pp" style="font-size: 18px;">
                                                                        <i class="fas fa-cog"></i>
                                                                    </div>
                                                                </button>
                                                                    </span>
                                                                                <span style="color: red;padding-left: 7px">
                                                                                        @if($df->deletable == "yes")
                                                                                        <i class="fas fa-trash"
                                                                                           onclick=ajaxDeleteField("fieldPanel{{ $dynamicGroup->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                    @endif
                                                                    </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div id="field{{ $dynamicGroup->id }}{{ $df->id }}"
                                                                         class="collapse hide"
                                                                         aria-labelledby="headingOne"
                                                                         data-parent="#accordion">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Label
                                                                                                    name</label>
                                                                                                <input type="text"
                                                                                                       class="form-control"
                                                                                                       onblur="labelNameOnBlurFunction(this,{{ $df->id }})"
                                                                                                       id="exampleInputEmail1"
                                                                                                       aria-describedby="emailHelp"
                                                                                                       value=" {{ $df->label_name }}"
                                                                                                       placeholder="Label name">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-6">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-12">
                                                                                            <div class="form-group">
                                                                                                <label for="exampleInputEmail1">Field
                                                                                                    type</label>
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dynamicGroup->id}}{{$df->id}}")>
                                                                                                    @foreach($fieldType as $ft)
                                                                                                        @if($ft->field_type == "radio")
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}"
                                                                                                                    selected>{{ $ft->field_type }}</option>
                                                                                                        @else
                                                                                                            <option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-sm">
                                                                                    <div class="row">
                                                                                        <div class="col-sm">
                                                                                            Validation
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-sm"
                                                                                             style="border: 1px solid lightgray;padding: 5px">
                                                                                            @foreach($fieldValidation as $fv)
                                                                                                @if($df->field_validation_id == $fv->id)
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input checked
                                                                                                               type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @else
                                                                                                    <div class="custom-control custom-radio">
                                                                                                        <input type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <label class="custom-control-label"
                                                                                                               for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</label>
                                                                                                    </div>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                    <br>

                                                                                </div>
                                                                                <div class="col-sm">
                                                                                    <div class="row enable-radio"
                                                                                         hidden>
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Rules
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-sm"
                                                                                                     style="border: 1px solid lightgray;padding: 5px">
                                                                                                    <div class="row enable_radio">
                                                                                                        <div class="col-sm-12">
                                                                                                            @foreach($fieldRule as $fr)
                                                                                                                <div class="custom-control custom-radio">
                                                                                                                    <input type="radio"
                                                                                                                           id="selectRuleType{{ $fr->id }}'+response.fid+'"
                                                                                                                           name="select_rule_type'+response.fid+'"
                                                                                                                           onchange="getFieldRuleValue(this,{{$fr->id}})"
                                                                                                                           value="{{ $fr->id }}"
                                                                                                                           class="custom-control-input">
                                                                                                                    <label class="custom-control-label"
                                                                                                                           for="selectRuleType{{ $fr->id }}'+response.fid+'">{{ $fr->rule_type }}</label>
                                                                                                                </div>
                                                                                                            @endforeach
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row enable-option">
                                                                                        <div class="col-sm">
                                                                                            <div class="row">
                                                                                                <div class="col-sm">
                                                                                                    Create Options
                                                                                                </div>
                                                                                                <div class="col-sm"
                                                                                                     align="right">
                                                                                                    <div onclick=createOption({{$df->id}})></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                {{$a=null}}
                                                                                                @foreach($fieldOptions as $fo)

                                                                                                    @if($fo->dynamic_field_id == $df->id)
                                                                                                        @php $a.=$fo->option_name."," @endphp

                                                                                                    @endif

                                                                                                @endforeach
                                                                                                @php $a=rtrim($a,", "); @endphp
                                                                                                <div class="col-sm option-panel"
                                                                                                     style="border: 1px solid lightgray">
                                                                                                    <input type="text"
                                                                                                           value="{{$a}}"
                                                                                                           class="form-control"
                                                                                                           onblur="createOption(this,{{ $df->id }})"
                                                                                                           placeholder="Option1, Option2, Option3">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                {{--@endif--}}
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('custom-script')

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>

    @include('library.books.category.field_group_script')




@endsection