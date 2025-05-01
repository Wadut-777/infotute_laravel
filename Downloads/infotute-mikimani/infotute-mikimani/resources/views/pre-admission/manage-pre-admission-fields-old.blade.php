{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Student management
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">--}}
    <style>
        .main-panel {
            box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 3px 1px -2px rgba(0, 0, 0, 0.12), 0 1px 5px 0 rgba(0, 0, 0, 0.2);
            font-family: Roboto, sans-serif;
            height: 100%;
            width: 100%;
            background-color: white;
        }

        .group-panel {
            border: 1px solid lightblue;
            box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 3px 1px -2px rgba(0, 0, 0, 0.12), 0 1px 5px 0 rgba(0, 0, 0, 0.2);
            font-family: Roboto, sans-serif;
            background-color: white;
            border-radius: 2px;
            margin-bottom: 10px;

        }

        .group-label {
            border-bottom: 1px solid lightgray;
            padding: 7px 0px 7px 0px;
        }

        #sortGroup {
            padding: 0px 44px 0px 44px;
        }

        .predefined-field {
            margin: 0px 22px 3px 22px;
            border: 1px solid lightgray;
        }

        .scroll-container {
            padding-top: 10px;
            height: 100%;
            width: 100%;
            overflow: auto;
        }

        a {
            text-decoration: none;
        }

        .btn .btn-link {
            padding: 0px;
        }

        .group-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
    </style>
@endsection
@section('main-content')
    <input type="text" id="groupId" hidden value="{{ $groupType->id }}">
    <div style="height: 100%;width: 100%;padding: 0px;">
        <div style="height: 93%;width: 100%;">
            <div class="row" style="height: 100%;margin-bottom: 0px;">
                <div class="col-sm-3" style="padding-left: 33px">
                    <div class="row">
                        <div class="col-sm-12">
                            <div style="padding: 5px 0px 5px 0px;">Drag these fields to Form group</div>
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
                    <br>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="btn btn-primary" style="width: 100%" onclick="addGroup()">
                                Add New Group
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-9 scroll-container">
                    <div id="customFieldHeading" style="margin-top: -2px;padding-bottom: 8px;padding-top: 0px;padding-left: 44px">Form groups</div>
                    <div id="sortGroup">
                        @foreach($dynamicGroup as $dg)
                            <div id="groupPanel{{ $dg->id }}" class="row group-panel" data-index="{{$dg->id}}" data-position="{{$dg->position}}">
                                <div class="col-sm-12" style="padding: 0px;">
                                    <div id="accordion">
                                        <div class="card" style="border: 1px solid white">
                                            <div class="card-header" id="headingOne">
                                                @if($dg->deletable == "yes")
                                                    <div class="row">
                                                        <div class="col-sm-10">
                                                            <input class="group-name-disabled"
                                                                   data-group-id="{{ $dg->id }}" type="text"
                                                                   onclick="groupNameOnClickFunction(this)"
                                                                   onblur="groupNameOnBlurFunction(this)"
                                                                   value="{{ $dg->group_name }}">
                                                        </div>
                                                        <div class="col-sm-2" align="right" style="padding-right: 15px">
                                                            <span style="padding-right: 7px">
                                                                <button style="padding:0px" class="btn btn-link"
                                                                        data-toggle="collapse"
                                                                        data-target="#group{{ $dg->id }}"
                                                                        aria-expanded="true"
                                                                        aria-controls="studentDetails">
                                                                    <div id="pp" style="font-size: 18px;">
                                                                        <i class="fas fa-cog"></i>
                                                                    </div>
                                                                </button>
                                                            </span>
                                                            <span style="color:red;padding-left: 7px">
                                                                <i class="fas fa-trash"
                                                                   onclick=ajaxDeleteGroup("groupPanel{{ $dg->id }}","{{ $dg->id }}")></i>
                                                            </span>
                                                        </div>

                                                    </div>
                                                @else
                                                    <div class="row">
                                                        <div class="col-sm-11" style="padding-left: 11px">
                                                            {{ $dg->group_name }}
                                                        </div>
                                                        <div class="col-sm-1" align="right" style="padding-right: 15px">
                                                            <button style="padding:0px" class="btn btn-link"
                                                                    data-toggle="collapse"
                                                                    data-target="#group{{ $dg->id }}"
                                                                    aria-expanded="true" aria-controls="studentDetails">
                                                                <div id="pp" style="font-size: 18px;">
                                                                    <i class="fas fa-cog"></i>
                                                                </div>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="group{{ $dg->id }}" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">
                                                <div class="card-body">
                                                    <div id="accordion" class="sort-field" style="min-height:44px">
                                                        <input class="mygpid" type="text" value="{{ $dg->id }}" hidden>
                                                        @foreach($dynamicField as $df)
                                                            @if($df->dynamic_group_id == $dg->id)
                                                                @if(($df->field_type == "text"))
                                                                    <div id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}" class="card draggableFields1"    style="width:100%;height:auto">
                                                                        <div class="card-header" id="headingOne">
                                                                            <div class="row">
                                                                                <div class="col-sm-11">
                                                                                    <button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="true" aria-controls="draggableSelectField">
                                                                                        <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>

                                                                                        @if($df->validator_name=="required")
                                                                                            <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                        @else
                                                                                            <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                        @endif
                                                                                    </button>
                                                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                                </div>
                                                                                <div class="col-sm-1" align="right" style="padding-right: 15px">
                                                                                    <span style="padding-right: 7px">
                                                                                          <button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="true" aria-controls="draggableSelectField">
                                                                                                 <div id="pp" style="font-size: 18px;">
                                                                                                     <i class="fas fa-cog"></i>
                                                                                                 </div>
                                                                                          </button>
                                                                                    </span>
                                                                                    <span style="color: red;padding-left: 7px">
                                                                                        @if($df->deletable == "yes")
                                                                                            <i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                        @endif
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div id="field{{ $dg->id }}{{ $df->id }}"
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
                                                                                                    <label for="exampleInputEmail1">Field type</label>
                                                                                                    <select class="form-control"
                                                                                                            data-field-id="{{ $df->id }}"
                                                                                                            onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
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
                                                                                        <?php $mapped=0 ?>
                                                                                        <div id="mapDone{{$df->id}}">
                                                                                            Map to SIS : <label id="studentDF{{$df->id}}"></label>
                                                                                            @foreach($studentSelectedDynamicField as $sdf)
                                                                                                @if($sdf->id==$df->map_to_student)
                                                                                                    {{ $sdf->label_name}}
                                                                                                    <?php $mapped=1 ?>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div id="mapNotDone{{$df->id}}">
                                                                                            @if($mapped==0)
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                    <option value="0">--Select--</option>
                                                                                                    @foreach($studentDynamicField as $sdf)
                                                                                                        <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @endif
                                                                                        </div>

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
                                                                                                                            <label class="custom-control-label" for="selectRuleType{{ $fr->id }}{{$df->id}}">{{ $fr->rule_type }}</label>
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
                                                                                        <div class="row enable-option" hidden>
                                                                                            <div class="col-sm">
                                                                                                <div class="row">
                                                                                                    <div class="col-sm">Create Options</div>
                                                                                                    <div class="col-sm" align="right">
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
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @elseif($df->field_type == "select")
                                                                    <div id="fieldPanel{{ $dg->id }}{{ $df->id }}"
                                                                         data-index="{{$df->id}}"
                                                                         data-position="{{$df->position}}"
                                                                         class="card draggableFields1"
                                                                         style="width:100%;height:auto">
                                                                        <div class="card-header" id="headingOne">
                                                                            <div class="row">

                                                                                <div class="col-sm-11">

                                                                                    <button class="btn btn-link"
                                                                                            style="padding:0px"
                                                                                            data-toggle="collapse"
                                                                                            data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                <div class="col-sm-1" align="right"
                                                                                     style="padding-right: 15px">
                                                                <span style="padding-right: 7px">
                                                                  <button class="btn btn-link" style="padding:0px"
                                                                          data-toggle="collapse"
                                                                          data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                               onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                        @endif
                                                               </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div id="field{{ $dg->id }}{{ $df->id }}"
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
                                                                                                            onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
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
                                                                                        <?php $mapped=0 ?>
                                                                                        <div id="mapDone{{$df->id}}">
                                                                                            Map to SIS : <label id="studentDF{{$df->id}}"></label>
                                                                                            @foreach($studentSelectedDynamicField as $sdf)
                                                                                                @if($sdf->id==$df->map_to_student)
                                                                                                    {{ $sdf->label_name}}
                                                                                                    <?php $mapped=1 ?>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div id="mapNotDone{{$df->id}}">
                                                                                            @if($mapped==0)
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                    <option value="0">--Select--</option>
                                                                                                    @foreach($studentDynamicField as $sdf)
                                                                                                        <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @endif
                                                                                        </div>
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
                                                                    <div id="fieldPanel{{ $dg->id }}{{ $df->id }}"
                                                                         data-index="{{$df->id}}"
                                                                         data-position="{{$dg->position}}"
                                                                         class="card draggableFields1"
                                                                         style="width:100%;height:auto">
                                                                        <div class="card-header" id="headingOne">
                                                                            <div class="row">
                                                                                <div class="col-sm-11"
                                                                                     id="labelf{{ $df->id }}">
                                                                                    <button class="btn btn-link"
                                                                                            style="padding:0px"
                                                                                            data-toggle="collapse"
                                                                                            data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                <div class="col-sm-1" align="right"
                                                                                     style="padding-right: 15px">
                                                                                            <span style="padding-right: 7px">
                                                                                                <button class="btn btn-link"
                                                                                                        style="padding:0px"
                                                                                                        data-toggle="collapse"
                                                                                                        data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                               onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                        @endif
                                                                                        </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div id="field{{ $dg->id }}{{ $df->id }}"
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
                                                                                                            onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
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
                                                                                        <?php $mapped=0 ?>
                                                                                        <div id="mapDone{{$df->id}}">
                                                                                            Map to SIS : <label id="studentDF{{$df->id}}"></label>
                                                                                            @foreach($studentSelectedDynamicField as $sdf)
                                                                                                @if($sdf->id==$df->map_to_student)
                                                                                                    {{ $sdf->label_name}}
                                                                                                    <?php $mapped=1 ?>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div id="mapNotDone{{$df->id}}">
                                                                                            @if($mapped==0)
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                    <option value="0">--Select--</option>
                                                                                                    @foreach($studentDynamicField as $sdf)
                                                                                                        <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @endif
                                                                                        </div>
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
                                                                    <div id="fieldPanel{{ $dg->id }}{{ $df->id }}"
                                                                         data-index="{{$df->id}}"
                                                                         data-position="{{$df->position}}"
                                                                         class="card draggableFields1"
                                                                         style="width:100%;height:auto">
                                                                        <div class="card-header" id="headingOne">
                                                                            <div class="row">
                                                                                <div class="col-sm-11">
                                                                                    <button class="btn btn-link"
                                                                                            style="padding:0px"
                                                                                            data-toggle="collapse"
                                                                                            data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                <div class="col-sm-1" align="right"
                                                                                     style="padding-right: 15px">


                                                                <span style="padding-right: 7px">
                                                                                                <button class="btn btn-link"
                                                                                                        style="padding:0px"
                                                                                                        data-toggle="collapse"
                                                                                                        data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                               onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                        @endif
                                                                                        </span>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div id="field{{ $dg->id }}{{ $df->id }}"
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
                                                                                                            onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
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
                                                                                        <?php $mapped=0 ?>
                                                                                        <div id="mapDone{{$df->id}}">
                                                                                            Map to SIS : <label id="studentDF{{$df->id}}"></label>
                                                                                            @foreach($studentSelectedDynamicField as $sdf)
                                                                                                @if($sdf->id==$df->map_to_student)
                                                                                                    {{ $sdf->label_name}}
                                                                                                    <?php $mapped=1 ?>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div id="mapNotDone{{$df->id}}">
                                                                                            @if($mapped==0)
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                    <option value="0">--Select--</option>
                                                                                                    @foreach($studentDynamicField as $sdf)
                                                                                                        <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @endif
                                                                                        </div>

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
                                                                    <div id="fieldPanel{{ $dg->id }}{{ $df->id }}"
                                                                         data-index="{{$df->id}}"
                                                                         data-position="{{$df->position}}"
                                                                         class="card draggableFields1"
                                                                         style="width:100%;height:auto">
                                                                        <div class="card-header" id="headingOne">
                                                                            <div class="row">
                                                                                <div class="col-sm-11"
                                                                                     id="labelf{{ $df->id }}">
                                                                                    <button class="btn btn-link"
                                                                                            style="padding:0px"
                                                                                            data-toggle="collapse"
                                                                                            data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                <div class="col-sm-1" align="right"
                                                                                     style="padding-right: 15px">
                                                                                            <span style="padding-right: 7px">
                                                                                                <button class="btn btn-link"
                                                                                                        style="padding:0px"
                                                                                                        data-toggle="collapse"
                                                                                                        data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                               onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                        @endif
                                                                                        </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div id="field{{ $dg->id }}{{ $df->id }}"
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
                                                                                                            onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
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
                                                                                        <?php $mapped=0 ?>
                                                                                        <div id="mapDone{{$df->id}}">
                                                                                            Map to SIS : <label id="studentDF{{$df->id}}"></label>
                                                                                            @foreach($studentSelectedDynamicField as $sdf)
                                                                                                @if($sdf->id==$df->map_to_student)
                                                                                                    {{ $sdf->label_name}}
                                                                                                    <?php $mapped=1 ?>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div id="mapNotDone{{$df->id}}">
                                                                                            @if($mapped==0)
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                    <option value="0">--Select--</option>
                                                                                                    @foreach($studentDynamicField as $sdf)
                                                                                                        <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @endif
                                                                                        </div>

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
                                                                    <div id="fieldPanel{{ $dg->id }}{{ $df->id }}"
                                                                         data-index="{{$df->id}}"
                                                                         data-position="{{$df->position}}"
                                                                         class="card draggableFields1"
                                                                         style="width:100%;height:auto">
                                                                        <div class="card-header" id="headingOne">
                                                                            <div class="row">
                                                                                <div class="col-sm-11">
                                                                                    <button class="btn btn-link"
                                                                                            style="padding:0px"
                                                                                            data-toggle="collapse"
                                                                                            data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                <div class="col-sm-1" align="right"
                                                                                     style="padding-right: 15px">
                                                                <span style="padding-right: 7px">
                                                                <button class="btn btn-link" style="padding:0px"
                                                                        data-toggle="collapse"
                                                                        data-target="#field{{ $dg->id }}{{ $df->id }}"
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
                                                                                               onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i>
                                                                                        @endif
                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div id="field{{ $dg->id }}{{ $df->id }}"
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
                                                                                                    <label for="exampleInputEmail1">Field type</label>
                                                                                                    <select class="form-control"
                                                                                                            data-field-id="{{ $df->id }}"
                                                                                                            onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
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
                                                                                        <?php $mapped=0 ?>
                                                                                        <div id="mapDone{{$df->id}}">
                                                                                            Map to SIS : <label id="studentDF{{$df->id}}"></label>
                                                                                            @foreach($studentSelectedDynamicField as $sdf)
                                                                                                @if($sdf->id==$df->map_to_student)
                                                                                                    {{ $sdf->label_name}}
                                                                                                    <?php $mapped=1 ?>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div id="mapNotDone{{$df->id}}">
                                                                                            @if($mapped==0)
                                                                                                <select class="form-control"
                                                                                                        data-field-id="{{ $df->id }}"
                                                                                                        onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                    <option value="0">--Select--</option>
                                                                                                    @foreach($studentDynamicField as $sdf)
                                                                                                        <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            @endif
                                                                                        </div>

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
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script
            src="https://code.jquery.com/jquery-3.3.1.js"
            integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60="
            crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>--}}
    <script>
        var countId = 100;

        var tTextId
        var tSelectId
        var tTextareaId
        var tCheckboxId
        var tRadioId
        var tFileId

        var rTextId
        var rPasswordId
        var rNumberId
        var rDateId
        var rSelectId

        var vRequired
        var vOptional


        @foreach($fieldType as $xx)
                @if($xx->field_type == "text")
            tTextId = {{$xx->id}}
                @elseif($xx->field_type == "select")
            tSelectId = {{$xx->id}}
                @elseif($xx->field_type == "textarea")
            tTextareaId = {{$xx->id}}
                @elseif($xx->field_type == "checkbox")
            tCheckboxId = {{$xx->id}}
                @elseif($xx->field_type == "radio")
            tRadioId = {{$xx->id}}
                @elseif($xx->field_type == "file")
            tFileId = {{$xx->id}}
                @endif
                @endforeach

        @foreach($fieldRule as $xx)
                @if($xx->rule_type == "text")
            rTextId = {{$xx->id}}
                @elseif($xx->rule_type=="password")
            rPasswordId = {{$xx->id}}
                @elseif($xx->rule_type == "number")
            rNumberId = {{$xx->id}}
                @elseif($xx->rule_type == "date")
            rDateId = {{$xx->id}}
                @elseif($xx->rule_type == "select")
            rSelectId = {{$xx->id}}
                @endif
                @endforeach

        @foreach($fieldValidation as $xx)
                @if($xx->validator_name == "required")
            vRequired = {{$xx->id}}
                @elseif($xx->validator_name == "optional")
            vOptional = {{$xx->id}}
                @endif
        @endforeach

        function groupNameOnClickFunction(xx) {
            console.log($(xx).data('group-id'))
            $(xx).addClass('group-name-disabled')
        }

        function groupNameOnBlurFunction(xx) {
            var inputValue = $(xx).val();
            var groupId = $(xx).data('group-id')
            console.log()
            $(xx).addClass('group-name-disabled')
            var url1     =   '{{route('dynamic-group-name-change',":id")}}';
                url1     =   url1.replace(':id', groupId);
            $.ajax({
                method: "PUT",
                url: url1,
                dataType: "json",
                data: {
                    group_name: inputValue,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("group name updated successfully");
                    console.log(response);

                },
                error: function () {

                }
            })
        }

        function labelNameOnInputFunction(that, lid) {
            console.log($(that).val())
            //$('#'+lid).text($(that).val())
        }

        function labelNameOnBlurFunction(that, fid) {
            var inputValue = $(that).val();
            var fId = $(that).data('field-id')
            console.log(inputValue)
            console.log(fid)
            $(that).addClass('label-name-disabled')
            var url1     =   '{{route('dynamic-label-name-change',":id")}}';
                url1     =   url1.replace(':id', fid);
            $.ajax({
                method: "PUT",
                url: url1,
                dataType: "json",
                data: {
                    label_name: inputValue,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("label name updated successfully");

                    $("#label-field" + fid).html(inputValue);
                    $("#label" + fid).html("");
                    $("#label" + fid).fadeIn();
                    $("#label" + fid).html("Label name updated successfully");
                    $("#label" + fid).fadeOut(3000);
                    console.log(response);

                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function getFieldValidationValue(dfid, xx) {
            console.log(dfid + " ----- " + xx)
            $.ajax({
                method: "PUT",
                url: "{{route('dynamic-validation-type-change')}}",
                dataType: "json",
                data: {
                    validation_type: xx,
                    dField: dfid,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before");
                },
                success: function (response) {
                    console.log("Field validation updated successfully");

                    if (xx == 1) {
                        $("#label-star" + dfid).html("★");
                    }
                    else {
                        $("#label-star" + dfid).html("");
                    }


                    $("#label" + dfid).html("");
                    $("#label" + dfid).fadeIn();
                    $("#label" + dfid).html("Field validation updated successfully");
                    $("#label" + dfid).fadeOut(3000);

                    /*$('#' + xx).find('.enable-radio').prop('hidden', true)
                $('#' + xx).find('.enable-option').prop('hidden', false)*/
                },
                error: function () {
                    console.log("error");
                }
            })

        }

        function getFieldRuleValue(dfid, xx) {
            console.log(xx);
            console.log(dfid);
            $.ajax({
                method: "PUT",
                url: "{{route('dynamic-rule-type-change')}}",
                dataType: "json",
                data: {
                    rule_type: xx,
                    dField: dfid,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before");
                },
                success: function (response) {
                    console.log("Field rule updated successfully");


                    $("#label" + dfid).html("");
                    $("#label" + dfid).fadeIn();
                    $("#label" + dfid).html("Field rule updated successfully");
                    $("#label" + dfid).fadeOut(3000);

                    $('#' + xx).find('.enable-radio').prop('hidden', true)
                    $('#' + xx).find('.enable-option').prop('hidden', false)
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        function mapToStudent(val, dfID, divId) {
            var tempVal = $(val).val().split('_')[1];
            var sDFid = $(val).val().split('_')[0];
            var tempFId = $(val).data('field-id');
            //var dfid = xx;
            if(sDFid!=0){
                console.log(sDFid + " ----- " + dfID )
                console.log(tempVal);

                $.ajax({
                    method: "PUT",
                    url: "{{route('map-to-student')}}",
                    dataType: "json",
                    data: {
                        studentDF: sDFid,
                        preAdmissionDF:dfID,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before map");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("success in map");
                            $('#mapNotDone'+dfID).hide();
                            $('.SIS'+sDFid).remove();
                            $('#studentDF'+dfID).html(tempVal);

                            $("#label" + dfID).html("Successfully Mapped");
                            $("#label" + dfID).fadeIn();
                            $("#label" + dfID).fadeOut(3000);
                        }
                        else if(response.status=="error"){
                            $("#label" + dfID).html(response.message);
                            $("#label" + dfID).fadeIn();
                            $("#label" + dfID).fadeOut(3000);
                        }


                        //$(".SIS"+sDFid).empty();
                    },
                    error: function () {
                        console.log(error);
                    }
                })
            }

        }

        function getFieldTypeValue(val, xx, divId) {
            var tempVal = $(val).val().split('_')[1];
            var tempId = $(val).val().split('_')[0];
            var tempFId = $(val).data('field-id');
            var dfid = xx;
            console.log(tempId + " ----- " + tempVal + " --- " + dfid + " --- " + divId);

            var url1     =   '{{route('dynamic-field-type-change',[":id",":tid"])}}';
                url1     =   url1.replace(':id', dfid);
                url1     =   url1.replace(':tid', tempId);

            if (tempVal == 'select' || tempVal == 'radio' || tempVal == 'checkbox') {
                $.ajax({
                    method: "PUT",
                    url: url1,
                    dataType: "json",
                    data: {
                        field_type: tempId,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before");
                    },
                    success: function (response) {
                        console.log("Field type updated to select/ radio/ checkbox");

                        $("#label" + dfid).html("");
                        $("#label" + dfid).fadeIn();

                        if (tempVal == 'select') {
                            //$("#label-field"+dfid).html("Select");
                            $("#label" + dfid).html("Field type updated to select");
                        }
                        else if (tempVal == 'radio') {
                            //$("#label-field"+dfid).html("Radio");
                            $("#label" + dfid).html("Field type updated to radio");
                        }
                        else {
                            //$("#label-field"+dfid).html("Checkbox");
                            $("#label" + dfid).html("Field type updated to checkbox");
                        }


                        $("#label" + dfid).fadeOut(3000);

                        console.log(response);
                        $('#fieldPanel' + divId).find('.enable-radio').prop('hidden', true)
                        $('#fieldPanel' + divId).find('.enable-option').prop('hidden', false)
                    },
                    error: function () {
                        console.log("error");
                    }
                })

            } else if (tempVal == 'textarea') {
                $.ajax({
                    method: "PUT",
                    url: url1,
                    dataType: "json",
                    data: {
                        field_type: tempId,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before....To textarea");
                    },
                    success: function (response) {
                        console.log("Field type updated to textarea");

                        //$("#label-field"+dfid).html("Text Area");
                        $("#label" + dfid).html("");
                        $("#label" + dfid).fadeIn();
                        $("#label" + dfid).html("Field type updated to textarea");
                        $("#label" + dfid).fadeOut(3000);

                        $('#fieldPanel' + divId).find('.enable-radio').prop('hidden', true)
                        $('#fieldPanel' + divId).find('.enable-option').prop('hidden', true)
                    },
                    error: function () {
                        console.log("error....To textarea");
                    }
                })

            }
            else if (tempVal == 'file') {
                $.ajax({
                    method: "PUT",
                    url: url1,
                    dataType: "json",
                    data: {
                        field_type: tempId,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before....To file");
                    },
                    success: function (response) {
                        console.log("Field type updated to file");

                        //$("#label-field"+dfid).html("File");
                        $("#label" + dfid).html("");
                        $("#label" + dfid).fadeIn();
                        $("#label" + dfid).html("Field type updated to file");
                        $("#label" + dfid).fadeOut(3000);

                        $('#fieldPanel' + divId).find('.enable-radio').prop('hidden', true)
                        $('#fieldPanel' + divId).find('.enable-option').prop('hidden', true)
                    },
                    error: function () {
                        console.log("error....To file");
                    }
                })

            }
            else if (tempVal == 'text') {
                $.ajax({
                    method: "PUT",
                    url: url1,
                    dataType: "json",
                    data: {
                        field_type: tempId,
                        field_name:tempVal,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before....To text");
                    },
                    success: function (response) {
                        console.log("Field type updated to text");

                        //$("#label-field"+dfid).html("Text Field");
                        $("#label" + dfid).html("");
                        $("#label" + dfid).fadeIn();
                        $("#label" + dfid).html("Field type updated to text");
                        $("#label" + dfid).fadeOut(3000);

                        $('#fieldPanel' + divId).find('.enable-radio').prop('hidden', false)
                        $('#fieldPanel' + divId).find('.enable-option').prop('hidden', true)
                    },
                    error: function () {
                        console.log("error....To text");
                    }
                })
            }
            else {

            }
        }

        function createOption(that, dfId) {
            var Options = $(that).val();

            Options = Options.split(",");

            var fid = $(that).data('field-id')
            for (option in Options) {
                console.log(Options[option])
            }
            //console.log(inputValue[1])
            console.log(dfId)
            $(that).addClass('label-name-disabled');
            var url     =   '{{ route("dynamic-options", ":id")}}';
                url     =   url.replace(':id', dfId);
            $.ajax({
                method      : "PUT",
                url         : url,
                dataType    : "json",
                data: {
                    option_names  :  Options,
                    "_token"      :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("Options Updated Successfully");


                    $("#label" + dfId).html("");
                    $("#label" + dfId).fadeIn();
                    $("#label" + dfId).html("Options Updated Successfully");
                    $("#label" + dfId).fadeOut(3000);

                    console.log(response);

                },
                error: function () {
                    console.log("error")
                }
            })


            // $('#'+id).find('.option-panel').append('<input type="text" class="form-control" placeholder="Option name">')
        }

        /*function deleteField(id){
        $('#'+id).remove();
    }*/


        $("#sortGroup").sortable({
            opacity: 0.5,
            update: function (event, ui) {
                var pos = $(this).sortable('toArray').toString();
                console.log(pos);

                saveNewGroupPositions(pos);
            }
        });

        function saveNewGroupPositions(pos) {

            $.ajax({
                url: '{{route('sort-dynamic-groups1')}}',
                method: 'POST',
                dataType: "json",
                data: {
                    pos: pos,
                    "_token": "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send")

                },
                success: function (response) {
                    console.log("Success");
                    console.log(response);

                },
                error: function () {
                    console.log('error in Sorting Groups')

                    $('#groupPanel' + countId).slideDown(300)
                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                }
            });
        }


        /*$("#sortGroup").sortable({
        opacity:0.5,
        update: function (event, ui) {
            var p=$(this).sortable('toArray').toString();
            console.log(p);

            /!*$(this).children().each(function (index) {
                if ($(this).attr('data-position') != (index+1)) {
                    $(this).attr('data-position', (index+1)).addClass('updated1');
                }
            });

            saveNewGroupPositions();*!/
        }
    });
    function saveNewGroupPositions() {
        var positions = [];
        $('.updated1').each(function () {
            positions.push([$(this).attr('data-index'), $(this).attr('data-position')]);
            $(this).removeClass('updated');
        });

        $.ajax({
            url: 'sort-dynamic-groups',
            method: 'POST',
            dataType: "json",
            data: {
                update: 1,
                positions: positions,
                "_token": "{{ csrf_token() }}"
            },
            beforeSend: function () {
                console.log("Before Send")

            },
            success: function (response) {
                console.log("Success");
                console.log(response);

            },
            error: function () {
                console.log('error in Sorting Groups')


                $('#groupPanel' + countId).slideDown(300)
                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


            }
        });
    }*/



        /*$(".sort-field").sortable({
            opacity:0.5,
            update: function (event, ui) {

                var pos=$(this).sortable('toArray').toString();
                console.log(pos);

                saveNewPositions(pos);
            }
        });


        function saveNewPositions(pos) {


            $.ajax({
                url: 'sort-dynamic-fields1',
                method: 'POST',
                dataType: "json",
                data: {

                    pos: pos,
                    "_token": "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send sorting fields")

                },
                success: function (response) {
                    console.log("Success");
                    console.log(response);

                },
                error: function () {
                    console.log('error in Sorting fields')


                    $('#groupPanel' + countId).slideDown(300)
                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                }
            });
        }
*/

        var flag = true

        $(".sort-field").sortable({
            //axis: "y",
            opacity: 0.5,

            update: function (event, ui) {
                console.log("second Update")
                /*var pos=$(this).sortable('toArray').toString();
                console.log(pos);*/

                if (flag == true) {
                    $(this).children().each(function (index) {
                        //console.log("index : " + index)
                        if (index == 0) {
                        } else {
                            if ($(this).attr('data-position') != (index)) {
                                $(this).attr('data-position', (index)).addClass('updated');
                            }
                        }
                    });
                    saveNewFieldPositions();
                    flag=false
                }
            },

            receive: function (event, ui) {
                console.log("second receive")
                // var pos=$(this).sortable('toArray').toString();
                console.log("in received");
                if (flag == false) {

                    $(this).children().each(function (index) {
                        //console.log("index : " + index)
                        if (index == 0) {
                        } else {
                            if ($(this).attr('data-position') != (index)) {
                                $(this).attr('data-position', (index)).addClass('updated');
                            }
                        }
                    });

                }
                // if (flag == true) {
                //     saveNewFieldPositions();
                // }
            }
        });


        function saveNewFieldPositions() {
            var positions = [];
            $('.updated').each(function () {
                positions.push([$(this).attr('data-index'), $(this).attr('data-position')]);
                //console.log($(this).attr('data-index'))
                $(this).removeClass('updated');

            });
            //console.log(positions);

            $.ajax({
                url: '{{route('sort-dynamic-fields1')}}',
                method: 'POST',
                dataType: "json",
                data: {
                    update: 1,
                    positions: positions,
                    "_token": "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    console.log("Before Send to sort")
                },
                success: function (response) {
                    console.log("Success after sort");
                    //console.log(response);
                    flag=true

                },
                error: function () {
                    console.log('error in Sorting')

                    $('#groupPanel' + countId).slideDown(300)
                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                }
            });
        }

        $(".sort-field").disableSelection();
        $(".draggableFields").draggable({
            connectToSortable   : ".sort-field",
            helper              : 'clone',
            revert              : "invalid",
            start: function (event, ui) {
                console.log("before short")
                flag=false;
            },
            stop: function (event, ui) {
                $(this).attr('style', 'width:100%;height:auto')
                flag=false;
                console.log("qwertyuiop")
            }

        })
        var qq = 0
        $(".sort-field").droppable({
            tolerance: 'intersect',
            drop: function (ev, ui) {

                var txt = $(ui.draggable).find('span').text();
                //console.log(txt);
                var dg = $(this).find('.mygpid').val();
                //console.log(dg)
                qq++
                if (txt == 'Text field') {
                    //var tgpid = $(this).find('.mygpid').val();
                    //console.log(tgpid+"  Dsddsfsdfs")
                    if (qq == 1) {
                        console.log(txt);
                        console.log(dg);
                        $.ajax({
                            method: "POST",
                            url: "{{route('save-new-dynamic-field')}}",
                            dataType: "json",
                            data: {
                                label_name      :   "New field",
                                dynamic_group   :   dg,
                                field_rule      :   rTextId,
                                field_type      :   tTextId,
                                field_validation:   vRequired,
                                "_token": "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")

                            },
                            success: function (response) {
                                console.log(response.fid)
                                console.log('dynamic text box created')

                                $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                $(ui.draggable).attr('data-index', +response.fid)
                                $(ui.draggable).attr('style', 'width:100%;height:auto')
                                $(ui.draggable).html('<div class="card draggableFields1" data-position="null" data-index=' + response.fid + ' style="width:100%;height:auto">' +
                                    '<div class="card-header" id="headingOne">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-11">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                    '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                    '</button>' +
                                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                    '</div>' +
                                    '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                    '<span style="padding-right: 7px">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<div id="pp" style="font-size: 18px;">' +
                                    '<i class="fas fa-cog"></i>' +
                                    '</div>' +
                                    '</button>' +
                                    '</span>' +
                                    '<span style="color: red;padding-left: 7px">' +
                                    '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                    '</span>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                    '<div class="card-body">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Label name</label>' +
                                    '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Field type</label>' +
                                        {{--<select  class="form-control" data-field-id="{{ $df->id }}" onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>--}}
                                            '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                    '@foreach($fieldType as $ft)' +
                                    '@if($ft->field_type == "text")' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                    '@else' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" >' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Validation</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '@foreach($fieldValidation as $fv)' +
                                    '@if($fv->validator_name == "required")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +

                                    '</br>'+
                                    '<div id="mapDone'+response.fid +'">'+
                                    'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                    '</div>'+
                                    '<div id="mapNotDone'+response.fid +'">'+
                                    '<select class="form-control"'+
                                    'data-field-id="'+response.fid +'"'+
                                    'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                    '<option value="0">--Select--</option>'+
                                    '@foreach($studentDynamicField as $sdf)'+
                                    '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                    '@endforeach'+
                                    '</select>'+
                                    '</div>'+

                                    '</div>' +
                                    '<div class="col-sm">' +
                                    '<div class="row enable-radio">' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Rules</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '<div class="row enable_radio">' +
                                    '<div class="col-sm-12">' +

                                    '@foreach($fieldRule as $fr)' +
                                    '@if($fr->rule_type == "text")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" name="select_rule_type' + response.fid + '" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +


                                    {{--/* '@foreach($fieldRule as $fr)' +--}}
                                {{--'@if($fr->rule_type == "text")' +--}}
                                {{--'<div class="custom-control custom-radio">' +--}}
                                {{--'<input type="radio" checked="checked" name="select_field_type' + countId + '" id="selectFieldType' + countId + '{{ $fr->id }}"  value="{{ $fr->id }}" class="custom-control-input">' +--}}
                                {{--'<label class="custom-control-label" for="selectFieldType' + countId + '{{ $fr->id }}">{{ $fr->rule_type }}</label>' +--}}
                                {{--'</div>' +--}}
                                {{--'@elseif($fr->rule_type == "password")' +--}}
                                {{--'<div class="custom-control custom-radio" >' +--}}
                                {{--'<input type="radio" disabled name="select_field_type' + countId + '"  id="selectFieldType' + countId + '{{ $fr->id }}"  value="{{ $fr->id }}" class="custom-control-input">' +--}}
                                {{--'<label class="custom-control-label" for="selectFieldType' + countId + '{{ $fr->id }}">{{ $fr->rule_type }}</label>' +--}}
                                {{--'</div>' +--}}
                                {{--'@else' +--}}
                                {{--'<div class="custom-control custom-radio">' +--}}
                                {{--'<input type="radio" name="select_field_type' + countId + '"  id="selectFieldType' + countId + '{{ $fr->id }}"  value="{{ $fr->id }}" class="custom-control-input">' +--}}
                                {{--'<label class="custom-control-label" for="selectFieldType' + countId + '{{ $fr->id }}">{{ $fr->rule_type }}</label>' +--}}
                                {{--'</div>' +--}}
                                {{--'@endif' +--}}
                                {{--'@endforeach' + */--}}
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row enable-option" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">' +
                                    'Create Options' +
                                    '</div>' +
                                    '<div class="col-sm" align="right">' +
                                    '<div onclick=createOption("field' + countId + '")>    </div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                    '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>')
                                console.log("xxxxxxxxxxxxx")
                                if(flag==false) {
                                    saveNewFieldPositions();
                                    flag = true
                                }
                                console.log("xxxxxxxxxxxxx")
                            },
                            error: function () {
                                console.log('error in creating text box')
                                $('#groupPanel' + countId).slideDown(300)
                                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                            }
                        })
                    } else {
                        qq = 0;
                    }
                }

                if (txt == 'Select field') {
                    if (qq == 1) {
                        console.log(txt);
                        console.log(dg);
                        $.ajax({
                            method: "POST",
                            url: "{{route('save-new-dynamic-field')}}",
                            dataType: "json",
                            data: {
                                label_name: "New field",
                                dynamic_group: dg,
                                //field_rule: tSelectId,
                                field_type: tSelectId,
                                field_validation: vRequired,
                                "_token": "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")

                            },
                            success: function (response) {
                                console.log('dynamic Select Field created')
                                $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                $(ui.draggable).attr('data-index', +response.fid)
                                $(ui.draggable).attr('style', 'width:100%;height:auto')
                                $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                    '<div class="card-header" id="headingOne">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-11">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                    '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                    '</button>' +
                                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                    '</div>' +
                                    '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                    '<span style="padding-right: 7px">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<div id="pp" style="font-size: 18px;">' +
                                    '<i class="fas fa-cog"></i>' +
                                    '</div>' +
                                    '</button>' +
                                    '</span>' +
                                    '<span style="color: red;padding-left: 7px">' +
                                    '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                    '</span>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                    '<div class="card-body">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Label name</label>' +
                                    '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Field type</label>' +
                                    '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                    '@foreach($fieldType as $ft) @if($ft->field_type == "select")' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                    '@else' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" >' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Validation</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '@foreach($fieldValidation as $fv)' +
                                    '@if($fv->validator_name == "required")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +

                                    '</br>'+
                                    '<div id="mapDone'+response.fid +'">'+
                                    'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                    '</div>'+
                                    '<div id="mapNotDone'+response.fid +'">'+
                                    '<select class="form-control"'+
                                    'data-field-id="'+response.fid +'"'+
                                    'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                    '<option value="0">--Select--</option>'+
                                    '@foreach($studentDynamicField as $sdf)'+
                                    '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                    '@endforeach'+
                                    '</select>'+
                                    '</div>'+

                                    '</div>' +
                                    '<div class="col-sm">' +
                                    '<div class="row enable-radio" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Rules</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '<div class="row enable_radio">' +
                                    '<div class="col-sm-12">' +
                                    '@foreach($fieldRule as $fr)' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row enable-option" >' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">' +
                                    'Create Options' +
                                    '</div>' +
                                    '<div class="col-sm" align="right">' +
                                    '<div onclick=createOption("field' + countId + '")>    </div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                    '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>')

                                if(flag==false) {
                                    saveNewFieldPositions();
                                    flag = true
                                }
                            },
                            error: function () {
                                console.log('error in creating Select Field')
                                $('#groupPanel' + countId).slideDown(300)
                                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                            }
                        })
                    } else {
                        qq = 0;
                    }
                }
                if (txt == 'Text area') {
                    if (qq == 1) {

                        console.log(txt);
                        console.log(dg);
                        $.ajax({
                            method: "POST",
                            url: "{{route('save-new-dynamic-field')}}",
                            dataType: "json",
                            data: {
                                label_name: "New field",
                                dynamic_group: dg,
                                //field_rule: tSelectId,
                                field_type: tTextareaId,
                                field_validation: vRequired,
                                "_token": "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")

                            },
                            success: function (response) {
                                console.log('dynamic Text Area created')

                                $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                $(ui.draggable).attr('data-index', +response.fid)
                                $(ui.draggable).attr('style', 'width:100%;height:auto')
                                $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                    '<div class="card-header" id="headingOne">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-11">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                    '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                    '</button>' +
                                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                    '</div>' +
                                    '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                    '<span style="padding-right: 7px">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<div id="pp" style="font-size: 18px;">' +
                                    '<i class="fas fa-cog"></i>' +
                                    '</div>' +
                                    '</button>' +
                                    '</span>' +
                                    '<span style="color: red;padding-left: 7px">' +
                                    '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                    '</span>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                    '<div class="card-body">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Label name</label>' +
                                    '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Field type</label>' +
                                    '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                    '@foreach($fieldType as $ft) @if($ft->field_type == "textarea")' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                    '@else' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" >' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Validation</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '@foreach($fieldValidation as $fv)' +
                                    '@if($fv->validator_name == "required")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +

                                    '</br>'+
                                    '<div id="mapDone'+response.fid +'">'+
                                    'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                    '</div>'+
                                    '<div id="mapNotDone'+response.fid +'">'+
                                    '<select class="form-control"'+
                                    'data-field-id="'+response.fid +'"'+
                                    'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                    '<option value="0">--Select--</option>'+
                                    '@foreach($studentDynamicField as $sdf)'+
                                    '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                    '@endforeach'+
                                    '</select>'+
                                    '</div>'+

                                    '</div>' +
                                    '<div class="col-sm">' +
                                    '<div class="row enable-radio" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Rules</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '<div class="row enable_radio">' +
                                    '<div class="col-sm-12">' +
                                    '@foreach($fieldRule as $fr)' +

                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +

                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row enable-option" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">' +
                                    'Create Options' +
                                    '</div>' +
                                    '<div class="col-sm" align="right">' +
                                    '<div onclick=createOption("field' + countId + '")>    </div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                    '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>')
                                if(flag==false) {
                                    saveNewFieldPositions();
                                    flag = true
                                }
                            },
                            error: function () {
                                console.log('error in creating Text Area')
                                $('#groupPanel' + countId).slideDown(300)
                                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                            }
                        })
                    } else {
                        qq = 0;
                    }
                }
                if (txt == 'File') {
                    if (qq == 1) {

                        console.log(txt);
                        console.log(dg);
                        $.ajax({
                            method: "POST",
                            url: "{{route('save-new-dynamic-field')}}",
                            dataType: "json",
                            data: {
                                label_name: "New field",
                                dynamic_group: dg,
                                //field_rule: tSelectId,
                                field_type: tFileId,
                                field_validation: vRequired,
                                "_token": "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")

                            },
                            success: function (response) {
                                console.log('dynamic File created')

                                $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                $(ui.draggable).attr('data-index', +response.fid)
                                $(ui.draggable).attr('style', 'width:100%;height:auto')
                                $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                    '<div class="card-header" id="headingOne">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-11">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                    '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                    '</button>' +
                                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                    '</div>' +
                                    '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                    '<span style="padding-right: 7px">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<div id="pp" style="font-size: 18px;">' +
                                    '<i class="fas fa-cog"></i>' +
                                    '</div>' +
                                    '</button>' +
                                    '</span>' +
                                    '<span style="color: red;padding-left: 7px">' +
                                    '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                    '</span>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                    '<div class="card-body">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Label name</label>' +
                                    '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Field type</label>' +
                                    '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                    '@foreach($fieldType as $ft) @if($ft->field_type == "file")' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                    '@else' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" >' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Validation</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '@foreach($fieldValidation as $fv)' +
                                    '@if($fv->validator_name == "required")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +

                                    '</br>'+
                                    '<div id="mapDone'+response.fid +'">'+
                                    'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                    '</div>'+
                                    '<div id="mapNotDone'+response.fid +'">'+
                                    '<select class="form-control"'+
                                    'data-field-id="'+response.fid +'"'+
                                    'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                    '<option value="0">--Select--</option>'+
                                    '@foreach($studentDynamicField as $sdf)'+
                                    '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                    '@endforeach'+
                                    '</select>'+
                                    '</div>'+

                                    '</div>' +
                                    '<div class="col-sm">' +
                                    '<div class="row enable-radio" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Rules</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '<div class="row enable_radio">' +
                                    '<div class="col-sm-12">' +
                                    '@foreach($fieldRule as $fr)' +

                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +

                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row enable-option" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">' +
                                    'Create Options' +
                                    '</div>' +
                                    '<div class="col-sm" align="right">' +
                                    '<div onclick=createOption("field' + countId + '")>    </div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                    '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>')
                                if(flag==false) {
                                    saveNewFieldPositions();
                                    flag = true
                                }
                            },
                            error: function () {
                                console.log('error in creating File')
                                $('#groupPanel' + countId).slideDown(300)
                                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                            }
                        })
                    } else {
                        qq = 0;
                    }
                }

                if (txt == 'Check box') {
                    if (qq == 1) {

                        console.log(txt);
                        console.log(dg);
                        $.ajax({
                            method: "POST",
                            url: "{{route('save-new-dynamic-field')}}",
                            dataType: "json",
                            data: {
                                label_name: "New field",
                                dynamic_group: dg,
                                //field_rule: tSelectId,
                                field_type: tCheckboxId,
                                field_validation: vRequired,
                                "_token": "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")

                            },
                            success: function (response) {
                                console.log('dynamic Check Box created')

                                $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                $(ui.draggable).attr('data-index', +response.fid)
                                $(ui.draggable).attr('style', 'width:100%;height:auto')
                                $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                    '<div class="card-header" id="headingOne">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-11">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                    '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                    '</button>' +
                                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                    '</div>' +
                                    '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                    '<span style="padding-right: 7px">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<div id="pp" style="font-size: 18px;">' +
                                    '<i class="fas fa-cog"></i>' +
                                    '</div>' +
                                    '</button>' +
                                    '</span>' +
                                    '<span style="color: red;padding-left: 7px">' +
                                    '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                    '</span>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                    '<div class="card-body">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Label name</label>' +
                                    '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Field type</label>' +
                                    '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                    '@foreach($fieldType as $ft) @if($ft->field_type == "checkbox")' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                    '@else' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" >' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Validation</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '@foreach($fieldValidation as $fv)' +
                                    '@if($fv->validator_name == "required")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +

                                    '</br>'+
                                    '<div id="mapDone'+response.fid +'">'+
                                    'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                    '</div>'+
                                    '<div id="mapNotDone'+response.fid +'">'+
                                    '<select class="form-control"'+
                                    'data-field-id="'+response.fid +'"'+
                                    'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                    '<option value="0">--Select--</option>'+
                                    '@foreach($studentDynamicField as $sdf)'+
                                    '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                    '@endforeach'+
                                    '</select>'+
                                    '</div>'+

                                    '</div>' +
                                    '<div class="col-sm">' +
                                    '<div class="row enable-radio" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Rules</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '<div class="row enable_radio">' +
                                    '<div class="col-sm-12">' +
                                    '@foreach($fieldRule as $fr)' +

                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +

                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row enable-option" >' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">' +
                                    'Create Options' +
                                    '</div>' +
                                    '<div class="col-sm" align="right">' +
                                    '<div onclick=createOption("field' + countId + '")>    </div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                    '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>')
                                if(flag==false) {
                                    saveNewFieldPositions();
                                    flag = true
                                }
                            },
                            error: function () {
                                console.log('error in creating Check Box')
                                $('#groupPanel' + countId).slideDown(300)
                                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                            }
                        })
                    } else {
                        qq = 0;
                    }
                }

                if (txt == 'Radio button') {
                    if (qq == 1) {

                        console.log(txt);
                        console.log(dg);
                        $.ajax({
                            method: "POST",
                            url: "{{route('save-new-dynamic-field')}}",
                            dataType: "json",
                            data: {
                                label_name: "New field",
                                dynamic_group: dg,
                                //field_rule: tSelectId,
                                field_type: tRadioId,
                                field_validation: vRequired,
                                "_token": "{{ csrf_token() }}"
                            },
                            beforeSend: function () {
                                console.log("Before Send")

                            },
                            success: function (response) {
                                console.log('dynamic Radio Box created')

                                $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                $(ui.draggable).attr('data-index', +response.fid)
                                $(ui.draggable).attr('style', 'width:100%;height:auto')
                                $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                    '<div class="card-header" id="headingOne">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-11">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                    '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                    '</button>' +
                                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                    '</div>' +
                                    '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                    '<span style="padding-right: 7px">' +
                                    '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                    '<div id="pp" style="font-size: 18px;">' +
                                    '<i class="fas fa-cog"></i>' +
                                    '</div>' +
                                    '</button>' +
                                    '</span>' +
                                    '<span style="color: red;padding-left: 7px">' +

                                    '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                    '</span>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                    '<div class="card-body">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Label name</label>' +
                                    '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-sm-6">' +
                                    '<div class="row">' +
                                    '<div class="col-sm-12">' +
                                    '<div class="form-group">' +
                                    '<label for="exampleInputEmail1">Field type</label>' +
                                    '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                    '@foreach($fieldType as $ft) @if($ft->field_type == "radio")' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                    '@else' +
                                    '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</select>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" >' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Validation</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '@foreach($fieldValidation as $fv)' +
                                    '@if($fv->validator_name == "required")' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@else' +
                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                    '</div>' +
                                    '@endif' +
                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +

                                    '</br>'+
                                    '<div id="mapDone'+response.fid +'">'+
                                    'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                    '</div>'+
                                    '<div id="mapNotDone'+response.fid +'">'+
                                    '<select class="form-control"'+
                                    'data-field-id="'+response.fid +'"'+
                                    'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                    '<option value="0">--Select--</option>'+
                                    '@foreach($studentDynamicField as $sdf)'+
                                    '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                    '@endforeach'+
                                    '</select>'+
                                    '</div>'+

                                    '</div>' +
                                    '<div class="col-sm">' +
                                    '<div class="row enable-radio" hidden>' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">Rules</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                    '<div class="row enable_radio">' +
                                    '<div class="col-sm-12">' +
                                    '@foreach($fieldRule as $fr)' +

                                    '<div class="custom-control custom-radio">' +
                                    '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                    '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                    '</div>' +

                                    '@endforeach' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row enable-option" >' +
                                    '<div class="col-sm">' +
                                    '<div class="row">' +
                                    '<div class="col-sm">' +
                                    'Create Options' +
                                    '</div>' +
                                    '<div class="col-sm" align="right">' +
                                    '<div onclick=createOption("field' + countId + '")>    </div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="row">' +
                                    '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                    '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>')

                                if(flag==false) {
                                    saveNewFieldPositions();
                                    flag = true
                                }

                            },
                            error: function () {
                                console.log('error in creating Check Box')


                                $('#groupPanel' + countId).slideDown(300)
                                setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                            }
                        })
                    } else {
                        qq = 0;
                    }
                }

                // {#$(ui.draggable).find('.collapse').attr('id','field'+countId)#}
                // {#$(ui.draggable).find('.radio-class').attr('name','radio'+countId)#}
                // {#$(ui.draggable).find('.radio-class').attr('checked').attr()#}
                // {#$(ui.draggable).attr('style', '')#}
                // {#$(this).find('.collapsible-header').attr('style', '')#}
                // {#$(this).find('.collapsible-body').prop("hidden", false);#}
                countId++;
            }

        });

        countId++;


        /*$("#sortGroup").sortable();
    $(".sort-field").sortable();
    $(".sort-field").disableSelection();
    $(".draggableFields").draggable({
        connectToSortable: ".sort-field",
        helper: 'clone',
        revert: "invalid",
        stop: function (event, ui) {
            $(this).attr('style', 'width:100%;height:auto')
        }

    })

    $(".sort-field").droppable({
        activeClass: "active",
        hoverClass: "hover",
        tolerance:'touch',
        drop: function (ev, ui) {
            let txt=$(ui.draggable).find('span').text();
            console.log(txt);
            let dg=$(this).find('.mygpid').val();
            console.log(dg)
            countId++;

            $.ajax({
                method : "PUT",
                url : "save-new-dynamic-field/"+dg+"/",
                dataType: "json",
                data:{
                    field_name:txt,

                },
                beforeSend: function() {
                    console.log("before..")
                },
                success : function (response) {
                    console.log("Dynamic field saved successfully");
                    console.log(response);

                },
                error:function () {
                    console.log("error..")
                }
            })

        },




    });*/

        function deleteGroup(groupIdPanelId) {
            $('#' + groupIdPanelId).slideUp(200, function () {
                $(this).remove()
            });
        }

        function ajaxDeleteGroup(groupIdPanelId, gpid) {

            var r = confirm("Do you want to delete");
            if (r == true) {
                var url1     =   '{{ route("delete-dynamic-group", ":id")}}';
                    url1     =   url1.replace(':id', gpid);
                $.ajax({
                    method: "DELETE",
                    url: url1,
                    dataType: "json",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        console.log("group deleted successfully");
                        $('#' + groupIdPanelId).slideUp(200, function () {
                            $(this).remove()
                        });
                    },
                    error: function () {
                        console.log("error")
                        $('#groupPanel' + countId).slideDown(300)
                        setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                    }
                })
            }
        }

        function deleteField(fieldPanelId) {
            console.log(fieldPanelId)

            $('#' + fieldPanelId).slideUp(200, function () {
                $(this).remove()
            });
        }

        function ajaxDeleteField(fieldPanelId, fid) {
            console.log(fid)
            console.log(fieldPanelId)


            var r = confirm("Do you want to delete");
            if (r == true) {
                var url1     =   '{{ route("delete-dynamic-field", ":id")}}';
                    url1     =   url1.replace(':id', fid);
                $.ajax({
                    method: "DELETE",
                    url: url1,
                    dataType: "json",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {

                    },
                    success: function (response) {
                        console.log("Field deleted successfully");
                        $('#' + fieldPanelId).slideUp(200, function () {
                            $(this).remove()
                        });
                    },
                    error: function () {
                        console.log("Error");
                    }
                })

            } else {

            }


        }

        function addGroup() {
            $.ajax({
                method: "POST",
                url: "{{route('save-new-dynamic-group')}}",
                dataType: "json",
                data: {
                    group_name: 'New group',
                    group_type: $('#groupId').val(),
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    $('#loader').show()
                    console.log("beforeSend")
                },
                success: function (response) {
                    $('#loader').hide()
                    console.log(response.id)
                    addGroupFunc(response.id);
                },
                error: function () {
                    $('#sortGroup').prepend('' +
                        '<div id="groupPanel' + countId + '" class="row group-panel" style="display:none">' +
                        '<div class="col-sm-12">' +
                        '<div id="accordion">' +
                        '<div class="card" style="border:none">' +
                        '<div class="card-header" id="headingOne" style="border:none" >' +
                        '<div class="row">' +
                        '<div class="col-sm-11">' +
                        '<button style="padding:0px" class="btn btn-link" data-toggle="collapse" data-target="#group' + countId + '" aria-expanded="true" aria-controls="studentDetails">' +
                        '<div id="pp" style="font-size: 18px;color:red"><span style="font-weight:bold">ERROR : </span><span style="font-size:14px">Group cannot be created</span> </div>' +
                        '</button>' +
                        '</div>' +
                        '<div class="col-sm-1" align="right" style="color:red">' +
                        '<i class="fas fa-trash" onclick=deleteGroup("groupPanel' + countId + '")></i>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '')
                    $('#groupPanel' + countId).slideDown(300)
                    setTimeout("$('#groupPanel'+countId).slideUp(1000)", 2000);


                }
            })
        }


        function addGroupFunc(gpid) {


            $('#sortGroup').prepend('' +
                '<div id="groupPanel' + gpid + '" class="row group-panel" style="display:none">' +
                '<div class="col-sm-12">' +
                '<div id="accordion">' +
                '<div class="card">' +
                '<div class="card-header" id="headingOne">' +
                '<div class="row">' +
                '<div class="col-sm-11">' +
                /*'<button style="padding:0px" class="btn btn-link" data-toggle="collapse" data-target="#group' + gpid + '" aria-expanded="true" aria-controls="studentDetails">' +
            '<div id="pp" style="font-size: 18px">' +
            '<input class="group-name" type="text" value="New Group" disabled="disabled" >' +
            '</div>' +
            '</button>' +*/
                '<input class="group-name-disabled" data-group-id="' + gpid + '" type="text" onclick="groupNameOnClickFunction(this)" onblur="groupNameOnBlurFunction(this)" value="New Group">' +
                '</div>' +
                '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                // '<i class="fas fa-trash" onclick=ajaxDeleteGroup("groupPanel' + gpid + '","' + gpid + '")></i>' +

                '<span style="padding-right: 7px">' +
                '<button style="padding:0px" class="btn btn-link" data-toggle="collapse" data-target="#group' + gpid + '" aria-expanded="true" aria-controls="studentDetails">' +
                '<div id="pp" style="font-size: 18px;">' +
                '<i class="fas fa-cog"></i>' +
                '</div>' +
                '</button>' +
                '</span>' +
                '<span style="color:red;padding-left: 7px">' +
                '<i class="fas fa-trash" onclick=ajaxDeleteGroup("groupPanel' + gpid + '","' + gpid + '")></i>' +
                '</span>' +


                '</div>' +
                '</div>' +
                '</div>' +
                '<div id="group' + gpid + '" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">' +
                '<div class="card-body">' +
                '<div id="accordion" class="sort-field" style="min-height:44px">' +
                '<input class="mygpid" type="text" value="' + gpid + '" hidden>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '')
            $('#groupPanel' + gpid).slideDown(300)

            $("#sortGroup").sortable();
            var flag = true
            $(".sort-field").sortable({

                axis: "y",
                opacity: 0.5,
                update: function (event, ui) {

                    /*var pos=$(this).sortable('toArray').toString();
                    console.log(pos);*/
                    if (flag == true) {
                        $(this).children().each(function (index) {
                            console.log("index : " + index)
                            if (index == 0) {
                            }

                            else {
                                if ($(this).attr('data-position') != (index)) {
                                    $(this).attr('data-position', (index)).addClass('updated');
                                }
                            }
                        });

                        saveNewFieldPositionsFirst();
                        flag = false
                    }
                },
                receive: function (event, ui) {
                    console.log("second")
                    // var pos=$(this).sortable('toArray').toString();
                    console.log("in received");
                    if (flag == false) {

                        $(this).children().each(function (index) {
                            console.log("index : " + index)
                            if (index == 0) {
                            } else {
                                if ($(this).attr('data-position') != (index)) {
                                    $(this).attr('data-position', (index)).addClass('updated');
                                }
                            }
                        });

                    }
                    // if (flag == true) {
                    //     saveNewFieldPositions();
                    // }
                }
            });

            function saveNewFieldPositionsFirst() {
                var positions = [];
                $('.updated').each(function () {
                    positions.push([$(this).attr('data-index'), $(this).attr('data-position')]);
                    //console.log($(this).attr('data-index'))
                    $(this).removeClass('updated');

                });
                //console.log(positions);

                $.ajax({
                    url: '{{route('sort-dynamic-fields1')}}',
                    method: 'POST',
                    dataType: "json",
                    data: {
                        update: 1,
                        positions: positions,
                        "_token": "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        console.log("Before Send to sort")
                    },
                    success: function (response) {
                        console.log("Success after sort");
                        //console.log(response);
                        //flag=true

                    },
                    error: function () {
                        console.log('error in Sorting')

                        $('#groupPanel' + countId).slideDown(300)
                        setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);
                    }
                });
            }


            $(".sort-field").disableSelection();
            $(".draggableFields").draggable({
                connectToSortable: ".sort-field",
                helper: 'clone',
                revert: "invalid",
                start: function (event, ui) {
                    console.log("before short")
                    flag=false;
                },
                stop: function (event, ui) {
                    $(this).attr('style', 'width:100%;height:auto')
                    flag=false;
                }

            })
            var qq = 0
            $(".sort-field").droppable({
                accept: ".draggableFields",
                tolerance: 'intersect',
                drop: function (ev, ui) {

                    var txt = $(ui.draggable).find('span').text();
                    console.log(txt);

                    var dg = $(this).find('.mygpid').val();
                    console.log(dg)

                    qq++
                    if (txt == 'Text field') {
                        var tgpid = $(this).find('.mygpid').val();
                        //console.log(tgpid+"  Dsddsfsdfs")
                        if (qq == 1) {
                            $.ajax({
                                method: "POST",
                                url: "{{route('save-new-dynamic-field')}}",
                                dataType: "json",
                                data: {
                                    label_name: "New field",
                                    dynamic_group: tgpid,
                                    field_rule: rTextId,
                                    field_type: tTextId,
                                    field_validation: vRequired,
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send &&&&&")

                                },
                                success: function (response) {
                                    console.log('dynamic text box created')
                                    console.log(response.fid)
                                    $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                    $(ui.draggable).attr('data-index', +response.fid)
                                    $(ui.draggable).attr('style', 'width:100%;height:auto')
                                    $(ui.draggable).html('<div class="card draggableFields11" data-index=' + response.fid + ' data-position=0 style="width:100%;height:auto">' +
                                        '<div class="card-header" id="headingOne">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-11">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                        '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                        '</div>' +
                                        '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                        '<span style="padding-right: 7px">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<div id="pp" style="font-size: 18px;">' +
                                        '<i class="fas fa-cog"></i>' +
                                        '</div>' +
                                        '</button>' +
                                        '</span>' +
                                        '<span style="color: red;padding-left: 7px">' +
                                        '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                        '</span>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                        '<div class="card-body">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Label name</label>' +
                                        '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Field type</label>' +
                                            {{--<select  class="form-control" data-field-id="{{ $df->id }}" onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>--}}
                                                '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                        '@foreach($fieldType as $ft)' +
                                        '@if($ft->field_type == "text")' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                        '@else' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</select>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" >' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Validation</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '@foreach($fieldValidation as $fv)' +
                                        '@if($fv->validator_name == "required")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +

                                        '</br>'+
                                        '<div id="mapDone'+response.fid +'">'+
                                        'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                        '</div>'+
                                        '<div id="mapNotDone'+response.fid +'">'+
                                        '<select class="form-control"'+
                                        'data-field-id="'+response.fid +'"'+
                                        'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                        '<option value="0">--Select--</option>'+
                                        '@foreach($studentDynamicField as $sdf)'+
                                        '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'+

                                        '</div>' +
                                        '<div class="col-sm">' +
                                        '<div class="row enable-radio">' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Rules</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '<div class="row enable_radio">' +
                                        '<div class="col-sm-12">' +
                                        '@foreach($fieldRule as $fr)' +
                                        '@if($fr->rule_type == "text")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" name="select_rule_type' + response.fid + '" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row enable-option" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">' +
                                        'Create Options' +
                                        '</div>' +
                                        '<div class="col-sm" align="right">' +
                                        '<div onclick=createOption("field' + countId + '")>    </div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                        '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>')
                                    console.log("xxxxxxxxxxxxx")
                                    if(flag==false) {
                                        saveNewFieldPositions();
                                        flag = true
                                    }
                                    console.log("xxxxxxxxxxxxx")
                                },
                                error: function () {
                                    console.log('error in creating text box')

                                    $('#groupPanel' + countId).slideDown(300)
                                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                                }
                            })
                        } else {
                            qq = 0;
                        }


                    }

                    if (txt == 'Select field') {
                        if (qq == 1) {

                            console.log(txt);
                            console.log(dg);
                            $.ajax({
                                method: "POST",
                                url: "{{route('save-new-dynamic-field')}}",
                                dataType: "json",
                                data: {
                                    label_name: "New field",
                                    dynamic_group: dg,
                                    //field_rule: tSelectId,
                                    field_type: tSelectId,
                                    field_validation: vRequired,
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")

                                },
                                success: function (response) {
                                    console.log('dynamic Select Field created')
                                    $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                    $(ui.draggable).attr('data-index', +response.fid)
                                    $(ui.draggable).attr('style', 'width:100%;height:auto')
                                    $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                        '<div class="card-header" id="headingOne">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-11">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                        '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                        '</div>' +
                                        '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                        '<span style="padding-right: 7px">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<div id="pp" style="font-size: 18px;">' +
                                        '<i class="fas fa-cog"></i>' +
                                        '</div>' +
                                        '</button>' +
                                        '</span>' +
                                        '<span style="color: red;padding-left: 7px">' +
                                        '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                        '</span>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                        '<div class="card-body">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Label name</label>' +
                                        '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Field type</label>' +
                                        '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                        '@foreach($fieldType as $ft) @if($ft->field_type == "select")' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                        '@else' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</select>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" >' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Validation</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '@foreach($fieldValidation as $fv)' +
                                        '@if($fv->validator_name == "required")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +

                                        '</br>'+
                                        '<div id="mapDone'+response.fid +'">'+
                                        'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                        '</div>'+
                                        '<div id="mapNotDone'+response.fid +'">'+
                                        '<select class="form-control"'+
                                        'data-field-id="'+response.fid +'"'+
                                        'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                        '<option value="0">--Select--</option>'+
                                        '@foreach($studentDynamicField as $sdf)'+
                                        '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'+

                                        '</div>' +
                                        '<div class="col-sm">' +
                                        '<div class="row enable-radio" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Rules</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '<div class="row enable_radio">' +
                                        '<div class="col-sm-12">' +
                                        '@foreach($fieldRule as $fr)' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row enable-option" >' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">' +
                                        'Create Options' +
                                        '</div>' +
                                        '<div class="col-sm" align="right">' +
                                        '<div onclick=createOption("field' + countId + '")>    </div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                        '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>')

                                    console.log("xxxxxxxxxxxxx")
                                    if(flag==false) {
                                        saveNewFieldPositions();
                                        flag = true
                                    }
                                    console.log("xxxxxxxxxxxxx")


                                },
                                error: function () {
                                    console.log('error in creating Select Field')


                                    $('#groupPanel' + countId).slideDown(300)
                                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                                }
                            })
                        } else {
                            qq = 0;
                        }
                    }


                    if (txt == 'Text area') {
                        if (qq == 1) {

                            console.log(txt);
                            console.log(dg);
                            $.ajax({
                                method: "POST",
                                url: "{{route('save-new-dynamic-field')}}",
                                dataType: "json",
                                data: {
                                    label_name: "New field",
                                    dynamic_group: dg,
                                    //field_rule: tSelectId,
                                    field_type: tTextareaId,
                                    field_validation: vRequired,
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")

                                },
                                success: function (response) {
                                    console.log('dynamic Text Area created')

                                    $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                    $(ui.draggable).attr('data-index', +response.fid)
                                    $(ui.draggable).attr('style', 'width:100%;height:auto')
                                    $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                        '<div class="card-header" id="headingOne">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-11">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                        '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                        '</div>' +
                                        '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                        '<span style="padding-right: 7px">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<div id="pp" style="font-size: 18px;">' +
                                        '<i class="fas fa-cog"></i>' +
                                        '</div>' +
                                        '</button>' +
                                        '</span>' +
                                        '<span style="color: red;padding-left: 7px">' +
                                        '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                        '</span>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                        '<div class="card-body">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Label name</label>' +
                                        '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Field type</label>' +
                                        '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                        '@foreach($fieldType as $ft) @if($ft->field_type == "textarea")' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                        '@else' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</select>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" >' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Validation</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '@foreach($fieldValidation as $fv)' +
                                        '@if($fv->validator_name == "required")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +

                                        '</br>'+
                                        '<div id="mapDone'+response.fid +'">'+
                                        'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                        '</div>'+
                                        '<div id="mapNotDone'+response.fid +'">'+
                                        '<select class="form-control"'+
                                        'data-field-id="'+response.fid +'"'+
                                        'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                        '<option value="0">--Select--</option>'+
                                        '@foreach($studentDynamicField as $sdf)'+
                                        '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'+

                                        '</div>' +
                                        '<div class="col-sm">' +
                                        '<div class="row enable-radio" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Rules</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '<div class="row enable_radio">' +
                                        '<div class="col-sm-12">' +
                                        '@foreach($fieldRule as $fr)' +

                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +

                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row enable-option" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">' +
                                        'Create Options' +
                                        '</div>' +
                                        '<div class="col-sm" align="right">' +
                                        '<div onclick=createOption("field' + countId + '")>    </div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                        '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>')
                                    console.log("xxxxxxxxxxxxx")
                                    if(flag==false) {
                                        saveNewFieldPositions();
                                        flag = true
                                    }
                                    console.log("xxxxxxxxxxxxx")

                                },
                                error: function () {
                                    console.log('error in creating Text Area')


                                    $('#groupPanel' + countId).slideDown(300)
                                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                                }
                            })
                        } else {
                            qq = 0;
                        }
                    }


                    if (txt == 'File') {
                        if (qq == 1) {

                            console.log(txt);
                            console.log(dg);
                            $.ajax({
                                method: "POST",
                                url: "{{route('save-new-dynamic-field')}}",
                                dataType: "json",
                                data: {
                                    label_name: "New field",
                                    dynamic_group: dg,
                                    //field_rule: tSelectId,
                                    field_type: tTextareaId,
                                    field_validation: vRequired,
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")

                                },
                                success: function (response) {
                                    console.log('dynamic Text Area created')

                                    $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                    $(ui.draggable).attr('data-index', +response.fid)
                                    $(ui.draggable).attr('style', 'width:100%;height:auto')
                                    $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                        '<div class="card-header" id="headingOne">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-11">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                        '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                        '</div>' +
                                        '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                        '<span style="padding-right: 7px">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<div id="pp" style="font-size: 18px;">' +
                                        '<i class="fas fa-cog"></i>' +
                                        '</div>' +
                                        '</button>' +
                                        '</span>' +
                                        '<span style="color: red;padding-left: 7px">' +
                                        '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                        '</span>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                        '<div class="card-body">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Label name</label>' +
                                        '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Field type</label>' +
                                        '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                        '@foreach($fieldType as $ft) @if($ft->field_type == "file")' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                        '@else' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</select>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" >' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Validation</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '@foreach($fieldValidation as $fv)' +
                                        '@if($fv->validator_name == "required")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +

                                        '</br>'+
                                        '<div id="mapDone'+response.fid +'">'+
                                        'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                        '</div>'+
                                        '<div id="mapNotDone'+response.fid +'">'+
                                        '<select class="form-control"'+
                                        'data-field-id="'+response.fid +'"'+
                                        'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                        '<option value="0">--Select--</option>'+
                                        '@foreach($studentDynamicField as $sdf)'+
                                        '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'+

                                        '</div>' +
                                        '<div class="col-sm">' +
                                        '<div class="row enable-radio" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Rules</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '<div class="row enable_radio">' +
                                        '<div class="col-sm-12">' +
                                        '@foreach($fieldRule as $fr)' +

                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +

                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row enable-option" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">' +
                                        'Create Options' +
                                        '</div>' +
                                        '<div class="col-sm" align="right">' +
                                        '<div onclick=createOption("field' + countId + '")>    </div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                        '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>')
                                    console.log("xxxxxxxxxxxxx")
                                    if(flag==false) {
                                        saveNewFieldPositions();
                                        flag = true
                                    }
                                    console.log("xxxxxxxxxxxxx")

                                },
                                error: function () {
                                    console.log('error in creating Text Area')


                                    $('#groupPanel' + countId).slideDown(300)
                                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                                }
                            })
                        } else {
                            qq = 0;
                        }
                    }


                    if (txt == 'Check box') {
                        if (qq == 1) {

                            console.log(txt);
                            console.log(dg);
                            $.ajax({
                                method: "POST",
                                url: "{{route('save-new-dynamic-field')}}",
                                dataType: "json",
                                data: {
                                    label_name: "New field",
                                    dynamic_group: dg,
                                    //field_rule: tSelectId,
                                    field_type: tCheckboxId,
                                    field_validation: vRequired,
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")

                                },
                                success: function (response) {
                                    console.log('dynamic Check Box created')

                                    $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                    $(ui.draggable).attr('data-index', +response.fid)
                                    $(ui.draggable).attr('style', 'width:100%;height:auto')
                                    $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                        '<div class="card-header" id="headingOne">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-11">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                        '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                        '</div>' +
                                        '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                        '<span style="padding-right: 7px">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<div id="pp" style="font-size: 18px;">' +
                                        '<i class="fas fa-cog"></i>' +
                                        '</div>' +
                                        '</button>' +
                                        '</span>' +
                                        '<span style="color: red;padding-left: 7px">' +
                                        '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                        '</span>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                        '<div class="card-body">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Label name</label>' +
                                        '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Field type</label>' +
                                        '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                        '@foreach($fieldType as $ft) @if($ft->field_type == "checkbox")' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                        '@else' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</select>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" >' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Validation</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '@foreach($fieldValidation as $fv)' +
                                        '@if($fv->validator_name == "required")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +

                                        '</br>'+
                                        '<div id="mapDone'+response.fid +'">'+
                                        'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                        '</div>'+
                                        '<div id="mapNotDone'+response.fid +'">'+
                                        '<select class="form-control"'+
                                        'data-field-id="'+response.fid +'"'+
                                        'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                        '<option value="0">--Select--</option>'+
                                        '@foreach($studentDynamicField as $sdf)'+
                                        '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'+

                                        '</div>' +
                                        '<div class="col-sm">' +
                                        '<div class="row enable-radio" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Rules</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '<div class="row enable_radio">' +
                                        '<div class="col-sm-12">' +
                                        '@foreach($fieldRule as $fr)' +

                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +

                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row enable-option" >' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">' +
                                        'Create Options' +
                                        '</div>' +
                                        '<div class="col-sm" align="right">' +
                                        '<div onclick=createOption("field' + countId + '")>    </div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                        '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>')

                                    console.log("xxxxxxxxxxxxx")
                                    if(flag==false) {
                                        saveNewFieldPositions();
                                        flag = true
                                    }
                                    console.log("xxxxxxxxxxxxx")
                                },
                                error: function () {
                                    console.log('error in creating Check Box')


                                    $('#groupPanel' + countId).slideDown(300)
                                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                                }
                            })
                        } else {
                            qq = 0;
                        }
                    }

                    if (txt == 'Radio button') {
                        if (qq == 1) {

                            console.log(txt);
                            console.log(dg);
                            $.ajax({
                                method: "POST",
                                url: "{{route('save-new-dynamic-field')}}",
                                dataType: "json",
                                data: {
                                    label_name: "New field",
                                    dynamic_group: dg,
                                    //field_rule: tSelectId,
                                    field_type: tRadioId,
                                    field_validation: vRequired,
                                    "_token": "{{ csrf_token() }}"
                                },
                                beforeSend: function () {
                                    console.log("Before Send")

                                },
                                success: function (response) {
                                    console.log('dynamic Radio Box created')

                                    $(ui.draggable).attr('id', 'fieldPanel' + countId)
                                    $(ui.draggable).attr('data-index', +response.fid)
                                    $(ui.draggable).attr('style', 'width:100%;height:auto')
                                    $(ui.draggable).html('<div class="card draggableFields1" style="width:100%;height:auto">' +
                                        '<div class="card-header" id="headingOne">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-11">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<label id="label-field' + response.fid + '">' + response.label_name + '</label>' +
                                        '<sup><label id="label-star' + response.fid + '" style="color:red;">★</label></sup>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label id="label' + response.fid + '" style="color:#00008B"></label>' +
                                        '</div>' +
                                        '<div class="col-sm-1" align="right" style="padding-right: 15px">' +
                                        '<span style="padding-right: 7px">' +
                                        '<button class="btn btn-link" style="padding:0px" data-toggle="collapse" data-target="#field' + countId + '" aria-expanded="true" aria-controls="draggableSelectField">' +
                                        '<div id="pp" style="font-size: 18px;">' +
                                        '<i class="fas fa-cog"></i>' +
                                        '</div>' +
                                        '</button>' +
                                        '</span>' +
                                        '<span style="color: red;padding-left: 7px">' +

                                        '<i class="fas fa-trash" onclick=ajaxDeleteField("fieldPanel' + countId + '",' + response.fid + ')></i>' +
                                        '</span>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div id="field' + countId + '" class="collapse hide" aria-labelledby="headingOne" data-parent="#accordion">' +
                                        '<div class="card-body">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Label name</label>' +
                                        '<input type="text" value="' + response.label_name + '" onblur="labelNameOnBlurFunction(this,' + response.fid + ')" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Label name">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                        '<div class="row">' +
                                        '<div class="col-sm-12">' +
                                        '<div class="form-group">' +
                                        '<label for="exampleInputEmail1">Field type</label>' +
                                        '<select  class="form-control" onchange=getFieldTypeValue(this,"' + response.fid + '","' + countId + '")>' +
                                        '@foreach($fieldType as $ft) @if($ft->field_type == "radio")' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}" selected>{{ $ft->field_type }}</option>' +
                                        '@else' +
                                        '<option value="{{ $ft->id }}_{{ $ft->field_type}}">{{ $ft->field_type }}</option>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</select>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" >' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Validation</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '@foreach($fieldValidation as $fv)' +
                                        '@if($fv->validator_name == "required")' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input checked type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@else' +
                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectValidatorName{{ $fv->id }}' + response.fid + '" name="select_validator_name' + response.fid + '" onchange="getFieldValidationValue(' + response.fid + ',{{$fv->id}})" value="{{ $fv->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectValidatorName{{ $fv->id }}' + response.fid + '">{{ $fv->validator_name }}</label>' +
                                        '</div>' +
                                        '@endif' +
                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +

                                        '</br>'+
                                        '<div id="mapDone'+response.fid +'">'+
                                        'Map to SIS : <label id="studentDF'+response.fid +'"></label>'+
                                        '</div>'+
                                        '<div id="mapNotDone'+response.fid +'">'+
                                        '<select class="form-control"'+
                                        'data-field-id="'+response.fid +'"'+
                                        'onchange=mapToStudent(this,"'+response.fid +'","'+response.fid +'")>'+
                                        '<option value="0">--Select--</option>'+
                                        '@foreach($studentDynamicField as $sdf)'+
                                        '<option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>'+
                                        '@endforeach'+
                                        '</select>'+
                                        '</div>'+

                                        '</div>' +
                                        '<div class="col-sm">' +
                                        '<div class="row enable-radio" hidden>' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">Rules</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm" style="border: 1px solid lightgray;padding: 5px">' +
                                        '<div class="row enable_radio">' +
                                        '<div class="col-sm-12">' +
                                        '@foreach($fieldRule as $fr)' +

                                        '<div class="custom-control custom-radio">' +
                                        '<input  type="radio" id="selectRuleType{{ $fr->id }}' + response.fid + '" name="select_rule_type' + response.fid + '" onchange="getFieldRuleValue(' + response.fid + ',{{$fr->id}})" value="{{ $fr->id }}" class="custom-control-input">' +
                                        '<label class="custom-control-label" for="selectRuleType{{ $fr->id }}' + response.fid + '">{{ $fr->rule_type }}</label>' +
                                        '</div>' +

                                        '@endforeach' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row enable-option" >' +
                                        '<div class="col-sm">' +
                                        '<div class="row">' +
                                        '<div class="col-sm">' +
                                        'Create Options' +
                                        '</div>' +
                                        '<div class="col-sm" align="right">' +
                                        '<div onclick=createOption("field' + countId + '")>    </div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div class="row">' +
                                        '<div class="col-sm option-panel" style="border: 1px solid lightgray">' +
                                        '<input type="text" onblur="createOption(this,' + response.fid + ')" class="form-control" placeholder="Option1, Option2, Option3">' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '<div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>' +
                                        '</div>')
                                    console.log("xxxxxxxxxxxxx")
                                    if(flag==false) {
                                        saveNewFieldPositions();
                                        flag = true
                                    }
                                    console.log("xxxxxxxxxxxxx")
                                },
                                error: function () {
                                    console.log('error in creating Check Box')


                                    $('#groupPanel' + countId).slideDown(300)
                                    setTimeout("$('#groupPanel'+countId).slideUp(300)", 2000);


                                }
                            })
                        } else {
                            qq = 0;
                        }
                    }

                    // {#$(ui.draggable).find('.collapse').attr('id','field'+countId)#}
                    // {#$(ui.draggable).find('.radio-class').attr('name','radio'+countId)#}
                    // {#$(ui.draggable).find('.radio-class').attr('checked').attr()#}
                    // {#$(ui.draggable).attr('style', '')#}
                    // {#$(this).find('.collapsible-header').attr('style', '')#}
                    // {#$(this).find('.collapsible-body').prop("hidden", false);#}
                    countId++;
                }

            });

            countId++;
        }
    </script>
@endsection
