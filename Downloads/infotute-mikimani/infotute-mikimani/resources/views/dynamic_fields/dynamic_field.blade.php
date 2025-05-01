<div class="row">

    <div class="col-xl-3 col-lg-5 col-md-12">
        <div>
            <button type="button" class="btn btn-primary" style="width: 100%; box-shadow: none" onclick="addGroup()">Add New Group</button>
        </div>
        <div class="card" style="padding:30px;margin-top: 3%">
            <div class="card-body">
                <div class="inner-all">
                    <h5>Drag these fields to Form group</h5>
                    <div class="row">
                        <div class="col-sm-5 draggableFields" style="background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;">
                            <i class="fa fa-font" aria-hidden="true" style="margin-left: 30px;font-size: 24px;margin-top: 18px;"></i><br>
                            <span style="margin-left:15px;font-size:12px">Text field</span>
                        </div>
                        <div class="col-sm-2" style="background-color:#white;"></div>
                        <div class="col-sm-5 draggableFields" style="background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;">
                            <i class="fa fa-credit-card" aria-hidden="true" style="margin-left: 30px;font-size: 24px;margin-top: 18px;"></i><br>
                            <span style="margin-left:19px;font-size:12px">Text area</span>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 2%">
                        <div class="col-sm-5 draggableFields" style="background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;">
                            <i class="fa fa-dot-circle-o" aria-hidden="true" style="margin-left: 30px;font-size: 24px;margin-top: 18px;"></i><br>
                            <span style="margin-left:7px;font-size:12px">Radio button</span>
                        </div>
                        <div class="col-sm-2" style="background-color:#white;"></div>
                        <div class="col-sm-5 draggableFields" style="background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;">
                            <i class="fa fa-align-justify" aria-hidden="true" style="margin-left: 30px;font-size: 24px;margin-top: 18px;"></i><br>
                            <span style="margin-left:10px;font-size:12px">Select field</span>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 2%">
                        <div class="col-sm-5 draggableFields" style="background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;">
                            <i class="fa fa-check-square-o" aria-hidden="true" style="margin-left: 30px;font-size: 24px;margin-top: 18px;"></i><br>
                            <span style="margin-left:17px;font-size:12px">Check box</span>
                        </div>
                        <div class="col-sm-2" style="background-color:#white;"></div>
                        <div class="col-sm-5 draggableFields" style="background-color:#E3F2FD; width:100px;height:83px;border-radius:10px;">
                            <i class="fa fa-file-o" aria-hidden="true" style="margin-left: 30px;font-size: 24px;margin-top: 18px;"></i><br>
                            <span style="margin-left:29px;font-size:12px">File</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-9 col-lg-7 col-md-12">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="row">

                            <div class="col-md-8 card-title">Form group</div>
                            <div class="col-md-6" align="right">
                                @if($formType=="pre")
                                    @php $myFormType         =   "Display-Pre-Admission" ;@endphp
                                    @php $myCheckDataExist   =   "pre-admission" ;@endphp
                                @elseif($formType=="student")
                                    @php $myFormType   =   "Display-Student-Form" ;@endphp
                                    @php $myCheckDataExist   =   "student" ;@endphp
                                @elseif($formType=="teacher")
                                    @php $myFormType   =   "Display-Teacher-Form" ;@endphp
                                    @php $myCheckDataExist   =   "teacher" ;@endphp
                                @elseif($formType=="staff")
                                    @php $myFormType   =   "display-staff-form" ;@endphp
                                    @php $myCheckDataExist   =   "staff" ;@endphp
                                @else
                                @endif
                                <a href="{{route($myFormType)}}" target="_blank" class="btn btn-primary" ><i class="fa fa-eye"> Preview</i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body my-custom-scrollbar">
                        <div class="row">
                            <div class="col-md-12" id="sortGroup">

                                @foreach($dynamicGroup as $dg)

                                    <div class="expanel group-panel" id="groupPanel{{ $dg->id }}" data-index="{{$dg->id}}" data-position="{{$dg->position}}">
                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #9ce8ff">
                                            <input class="field-disabled" data-group-id="{{ $dg->id }}" type="text" onclick="groupNameOnClickFunction(this)" onblur="groupNameOnBlurFunction(this)" value="{{ $dg->group_name }}">
                                            <div class="float-right">
                                                <label class="custom-switch">
                                                    <span class="custom-switch-description"></span> &nbsp;
                                                    <input type="checkbox" name="custom-switch-checkbox" @if($dg->status=="active") checked @endif class="custom-switch-input dyGroupStatus" data-group-id="{{ $dg->id }}">
                                                    <span class="custom-switch-indicator"></span>
                                                </label>   &nbsp;   &nbsp;
                                                @if($dg->deletable !== "no")
                                                    <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteGroup("groupPanel{{ $dg->id }}","{{ $dg->id }}")></i></button>
                                                @endif
                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#group{{ $dg->id }}" aria-expanded="false" aria-controls="collapse01"><i class="fa fa-bars"></i></button>
                                            </div>
                                        </div>

                                        <div class="expanel-body collapse" id="group{{ $dg->id }}">
                                            <div class="card-body" style="padding-top: 0px;">
                                                <div class="form-group">
                                                    <label>Fields per row</label>
                                                    <input type="text" class="form-control onlyNumeric onlyNumericCls" onblur="updateFieldsPerRow(this)" data-group-id="{{ $dg->id }}" placeholder="fields per row" value="{{$dg->field_qty}}" style="width: 200px">
                                                </div>
                                                <div id="accordion" class="sort-field" style="min-height:44px">

                                                    <input class="mygpid" type="text" value="{{ $dg->id }}" hidden>
                                                    @foreach($dynamicField as $df)
                                                        @if($df->dynamic_group_id == $dg->id)
                                                            @php $dataExist  =   \App\Services\MyHelper::checkDataExist($df->id,$myCheckDataExist) @endphp
                                                            @if(($df->field_type == "text"))
                                                                <div class="panel panel-default mb-4" id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}">
                                                                    <div class="panel-heading1">
                                                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">
                                                                                        <span style="color: #6b6f80">
                                                                                            <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                            @if($df->validator_name=="required")
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                            @else
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                            @endif
                                                                                        </span>
                                                                            <label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                            <div class="float-right">
                                                                                <label class="custom-switch">
                                                                                    <span class="custom-switch-description"></span> &nbsp;
                                                                                    <input type="checkbox" name="custom-switch-checkbox" @if($df->status=="active") checked @endif class="custom-switch-input dyFieldStatus" data-field-id="{{$df->id}}">
                                                                                    <span class="custom-switch-indicator"></span>
                                                                                </label>   &nbsp;
                                                                                @if($df->deletable !== "no")
                                                                                    @if(!$dataExist)
                                                                                        <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i></button>
                                                                                    @endif
                                                                                @endif
                                                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="false" aria-controls="newcollapse01"><i class="fa fa-bars"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div id="field{{ $dg->id }}{{ $df->id }}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                        <div class="panel-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Label name</label>
                                                                                        <input type="text" data-field-id="{{ $df->id }}"
                                                                                               onclick="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                               onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                               value="{{ $df->label_name }}"
                                                                                               class="form-control"
                                                                                               id="exampleInputEmail1"
                                                                                               aria-describedby="emailHelp"
                                                                                               placeholder="Label name">
                                                                                        <span>@if($df->field_id<>null) Field ID : {{ $df->field_id }} @endif </span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">

                                                                                        <label class="form-label">Field Type</label>
                                                                                        <select class="form-control custom-select select2-show-search" style="width: 400px" data-field-id="{{ $df->id }}" @if(!$dataExist) onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}","{{$df->field_type}}") @else disabled @endif>
                                                                                            @foreach($fieldType as $ft)
                                                                                                <option value="{{ $ft->id }}_{{ $ft->field_type}}" @if($ft->field_type == "text") selected  @endif>{{ $ft->field_type }}</option>
                                                                                            @endforeach
                                                                                        </select>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Validation</label>
                                                                                        <div class="form-group"  style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldValidation as $fv)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input @if($df->field_validation_id == $fv->id) checked @endif
                                                                                                        type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <span class="custom-control-label"
                                                                                                              for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</span>
                                                                                                    </label>
                                                                                                @endforeach

                                                                                            </div>
                                                                                        </div>

                                                                                        @if($mymap==1)
                                                                                            <?php $mapped=0 ?>
                                                                                            <div id="mapDone{{$df->id}}">
                                                                                                <span>Map to SIS : </span> <span id="studentDF{{$df->id}}"></span>
                                                                                                @foreach($studentSelectedDynamicField as $sdf)
                                                                                                    @if($sdf->id==$df->map_to_student)
                                                                                                        {{ $sdf->label_name}}
                                                                                                        <?php $mapped=1 ?>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </div>
                                                                                            <div id="mapNotDone{{$df->id}}">
                                                                                                @if($mapped==0)
                                                                                                    <select class="form-control custom-select select2-show-search"
                                                                                                            data-field-id="{{ $df->id }}" style="width: 403px"
                                                                                                            onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                        <option value="0">--Select--</option>
                                                                                                        @foreach($studentDynamicField as $sdf)
                                                                                                            <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @endif
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group enable-radio">
                                                                                        <label class="form-label">Rules</label>
                                                                                        <div class="form-group " style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldRule as $fr)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            @if($df->field_rule_id == $fr->id) checked @endif
                                                                                                        type="radio"
                                                                                                            id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                            @if(!$dataExist)
                                                                                                            onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                            @else
                                                                                                            disabled
                                                                                                            @endif
                                                                                                            name="select_rule_type{{$df->id}}"
                                                                                                            value="{{ $fr->id }}"
                                                                                                            class="custom-control-input">
                                                                                                        <span class="custom-control-label">{{ $fr->rule_type }}</span>
                                                                                                    </label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group enable-option" hidden>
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
                                                                <div class="panel panel-default mb-4" id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}">
                                                                    <div class="panel-heading1">
                                                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">
                                                                                        <span style="color: #6b6f80">
                                                                                            <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                            @if($df->validator_name=="required")
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                            @else
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                            @endif
                                                                                        </span>
                                                                            <label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                            <div class="float-right">
                                                                                <label class="custom-switch">
                                                                                    <span class="custom-switch-description"></span> &nbsp;
                                                                                    <input type="checkbox" name="custom-switch-checkbox" @if($df->status=="active") checked @endif class="custom-switch-input dyFieldStatus" data-field-id="{{$df->id}}">
                                                                                    <span class="custom-switch-indicator"></span>
                                                                                </label>   &nbsp;
                                                                                @if($df->deletable !== "no")
                                                                                    @if(!$dataExist)
                                                                                        <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i></button>
                                                                                    @endif
                                                                                @endif
                                                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="false" aria-controls="newcollapse01"><i class="fa fa-bars"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div id="field{{ $dg->id }}{{ $df->id }}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                        <div class="panel-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Label name</label>
                                                                                        <input type="text" data-field-id="{{ $df->id }}"
                                                                                               onclick="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                               onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                               value="{{ $df->label_name }}"
                                                                                               class="form-control"
                                                                                               id="exampleInputEmail1"
                                                                                               aria-describedby="emailHelp"
                                                                                               placeholder="Label name">
                                                                                        <span>@if($df->field_id<>null) Field ID : {{ $df->field_id }} @endif </span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Field Type</label>
                                                                                        <select class="form-control custom-select select2-show-search" style="width: 400px" data-field-id="{{ $df->id }}" @if(!$dataExist) onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}","{{$df->field_type}}") @else disabled @endif>
                                                                                            @foreach($fieldType as $ft)
                                                                                                <option value="{{ $ft->id }}_{{ $ft->field_type}}" @if($ft->field_type == "select") selected  @endif>{{ $ft->field_type }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Validation</label>
                                                                                        <div class="form-group"  style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldValidation as $fv)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input @if($df->field_validation_id == $fv->id) checked @endif
                                                                                                        type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <span class="custom-control-label"
                                                                                                              for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</span>
                                                                                                    </label>
                                                                                                @endforeach

                                                                                            </div>
                                                                                        </div>
                                                                                        @if($mymap==1)
                                                                                            <?php $mapped=0 ?>
                                                                                            <div id="mapDone{{$df->id}}">
                                                                                                <span>Map to SIS : </span> <span id="studentDF{{$df->id}}"></span>
                                                                                                @foreach($studentSelectedDynamicField as $sdf)
                                                                                                    @if($sdf->id==$df->map_to_student)
                                                                                                        {{ $sdf->label_name}}
                                                                                                        <?php $mapped=1 ?>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </div>
                                                                                            <div id="mapNotDone{{$df->id}}">
                                                                                                @if($mapped==0)
                                                                                                    <select class="form-control custom-select select2-show-search"
                                                                                                            data-field-id="{{ $df->id }}" style="width: 403px"
                                                                                                            onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                        <option value="0">--Select--</option>
                                                                                                        @foreach($studentDynamicField as $sdf)
                                                                                                            <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @endif
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group enable-radio" hidden>
                                                                                        <label class="form-label">Rules</label>
                                                                                        <div class="form-group " style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldRule as $fr)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            @if($df->field_rule_id == $fr->id) checked @endif
                                                                                                        type="radio"
                                                                                                            id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                            onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                            name="select_rule_type{{$df->id}}"
                                                                                                            value="{{ $fr->id }}"
                                                                                                            class="custom-control-input">
                                                                                                        <span class="custom-control-label">{{ $fr->rule_type }}</span>
                                                                                                    </label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group enable-option">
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
                                                                                                           @if(!$dataExist)
                                                                                                           onblur="createOption(this,{{ $df->id }})"
                                                                                                           @else
                                                                                                           disabled
                                                                                                           @endif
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

                                                            @elseif($df->field_type == "textarea")
                                                                <div class="panel panel-default mb-4" id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}">
                                                                    <div class="panel-heading1">
                                                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">
                                                                                        <span style="color: #6b6f80">
                                                                                            <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                            @if($df->validator_name=="required")
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                            @else
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                            @endif
                                                                                        </span>
                                                                            <label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                            <div class="float-right">
                                                                                <label class="custom-switch">
                                                                                    <span class="custom-switch-description"></span> &nbsp;
                                                                                    <input type="checkbox" name="custom-switch-checkbox" @if($df->status=="active") checked @endif class="custom-switch-input dyFieldStatus" data-field-id="{{$df->id}}">
                                                                                    <span class="custom-switch-indicator"></span>
                                                                                </label>   &nbsp;
                                                                                @if($df->deletable !== "no")
                                                                                    @if(!$dataExist)
                                                                                        <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i></button>
                                                                                    @endif
                                                                                @endif
                                                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="false" aria-controls="newcollapse01"><i class="fa fa-bars"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div id="field{{ $dg->id }}{{ $df->id }}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                        <div class="panel-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Label name</label>
                                                                                        <input type="text" data-field-id="{{ $df->id }}"
                                                                                               onclick="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                               onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                               value="{{ $df->label_name }}"
                                                                                               class="form-control"
                                                                                               id="exampleInputEmail1"
                                                                                               aria-describedby="emailHelp"
                                                                                               placeholder="Label name">
                                                                                        <span>@if($df->field_id<>null) Field ID : {{ $df->field_id }} @endif </span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Field Type</label>
                                                                                        <select class="form-control custom-select select2-show-search" style="width: 400px" data-field-id="{{ $df->id }}" @if(!$dataExist) onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}","{{$df->field_type}}") @else disabled @endif>
                                                                                            @foreach($fieldType as $ft)
                                                                                                <option value="{{ $ft->id }}_{{ $ft->field_type}}" @if($ft->field_type == "textarea") selected  @endif>{{ $ft->field_type }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Validation</label>
                                                                                        <div class="form-group"  style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldValidation as $fv)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input @if($df->field_validation_id == $fv->id) checked @endif
                                                                                                        type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <span class="custom-control-label"
                                                                                                              for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</span>
                                                                                                    </label>
                                                                                                @endforeach

                                                                                            </div>
                                                                                        </div>
                                                                                        @if($mymap==1)
                                                                                            <?php $mapped=0 ?>
                                                                                            <div id="mapDone{{$df->id}}">
                                                                                                <span>Map to SIS : </span> <span id="studentDF{{$df->id}}"></span>
                                                                                                @foreach($studentSelectedDynamicField as $sdf)
                                                                                                    @if($sdf->id==$df->map_to_student)
                                                                                                        {{ $sdf->label_name}}
                                                                                                        <?php $mapped=1 ?>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </div>
                                                                                            <div id="mapNotDone{{$df->id}}">
                                                                                                @if($mapped==0)
                                                                                                    <select class="form-control custom-select select2-show-search"
                                                                                                            data-field-id="{{ $df->id }}" style="width: 403px"
                                                                                                            onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                        <option value="0">--Select--</option>
                                                                                                        @foreach($studentDynamicField as $sdf)
                                                                                                            <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @endif
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group enable-radio" hidden>
                                                                                        <label class="form-label">Rules</label>
                                                                                        <div class="form-group " style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldRule as $fr)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            @if($df->field_rule_id == $fr->id) checked @endif
                                                                                                        type="radio"
                                                                                                            id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                            onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                            name="select_rule_type{{$df->id}}"
                                                                                                            value="{{ $fr->id }}"
                                                                                                            class="custom-control-input">
                                                                                                        <span class="custom-control-label">{{ $fr->rule_type }}</span>
                                                                                                    </label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group enable-option" hidden>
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

                                                            @elseif($df->field_type == "checkbox")
                                                                <div class="panel panel-default mb-4" id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}">
                                                                    <div class="panel-heading1">
                                                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">
                                                                                        <span style="color: #6b6f80">
                                                                                            <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                            @if($df->validator_name=="required")
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                            @else
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                            @endif
                                                                                        </span>
                                                                            <label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                            <div class="float-right">
                                                                                <label class="custom-switch">
                                                                                    <span class="custom-switch-description"></span> &nbsp;
                                                                                    <input type="checkbox" name="custom-switch-checkbox" @if($df->status=="active") checked @endif class="custom-switch-input dyFieldStatus" data-field-id="{{$df->id}}">
                                                                                    <span class="custom-switch-indicator"></span>
                                                                                </label>   &nbsp;
                                                                                @if($df->deletable !== "no")
                                                                                    @if(!$dataExist)
                                                                                        <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i></button>
                                                                                    @endif
                                                                                @endif
                                                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="false" aria-controls="newcollapse01"><i class="fa fa-bars"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div id="field{{ $dg->id }}{{ $df->id }}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                        <div class="panel-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Label name</label>
                                                                                        <input type="text" data-field-id="{{ $df->id }}"
                                                                                               onclick="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                               onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                               value="{{ $df->label_name }}"
                                                                                               class="form-control"
                                                                                               id="exampleInputEmail1"
                                                                                               aria-describedby="emailHelp"
                                                                                               placeholder="Label name">
                                                                                        <span>@if($df->field_id<>null) Field ID : {{ $df->field_id }} @endif </span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Field Type</label>
                                                                                        {{--                                                                                                    <select class="form-control select2" style="width: 400px;" data-field-id="{{ $df->id }}">--}}
                                                                                        <select class="form-control select2" style="width: 400px;" data-field-id="{{ $df->id }}" @if(!$dataExist) onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}","{{$df->field_type}}") @else disabled @endif>
                                                                                            @foreach($fieldType as $ft)
                                                                                                <option value="{{ $ft->id }}_{{ $ft->field_type}}" @if($ft->field_type == "checkbox")  selected @endif>{{ $ft->field_type }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Validation</label>
                                                                                        <div class="form-group"  style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldValidation as $fv)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input @if($df->field_validation_id == $fv->id) checked @endif
                                                                                                        type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <span class="custom-control-label"
                                                                                                              for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</span>
                                                                                                    </label>
                                                                                                @endforeach

                                                                                            </div>
                                                                                        </div>
                                                                                        @if($mymap==1)
                                                                                            <?php $mapped=0 ?>
                                                                                            <div id="mapDone{{$df->id}}">
                                                                                                <span>Map to SIS : </span> <span id="studentDF{{$df->id}}"></span>
                                                                                                @foreach($studentSelectedDynamicField as $sdf)
                                                                                                    @if($sdf->id==$df->map_to_student)
                                                                                                        {{ $sdf->label_name}}
                                                                                                        <?php $mapped=1 ?>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </div>
                                                                                            <div id="mapNotDone{{$df->id}}">
                                                                                                @if($mapped==0)
                                                                                                    <select class="form-control custom-select select2-show-search"
                                                                                                            data-field-id="{{ $df->id }}" style="width: 403px"
                                                                                                            onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                        <option value="0">--Select--</option>
                                                                                                        @foreach($studentDynamicField as $sdf)
                                                                                                            <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @endif
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group enable-radio" hidden>
                                                                                        <label class="form-label">Rules</label>
                                                                                        <div class="form-group " style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldRule as $fr)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            @if($df->field_rule_id == $fr->id) checked @endif
                                                                                                        type="radio"
                                                                                                            id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                            onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                            name="select_rule_type{{$df->id}}"
                                                                                                            value="{{ $fr->id }}"
                                                                                                            class="custom-control-input">
                                                                                                        <span class="custom-control-label">{{ $fr->rule_type }}</span>
                                                                                                    </label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group enable-option" >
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

                                                            @elseif($df->field_type == "file")
                                                                <div class="panel panel-default mb-4" id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}">
                                                                    <div class="panel-heading1">
                                                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">
                                                                                        <span style="color: #6b6f80">
                                                                                            <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                            @if($df->validator_name=="required")
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                            @else
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                            @endif
                                                                                        </span>
                                                                            <label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                            <div class="float-right">
                                                                                <label class="custom-switch">
                                                                                    <span class="custom-switch-description"></span> &nbsp;
                                                                                    <input type="checkbox" name="custom-switch-checkbox" @if($df->status=="active") checked @endif class="custom-switch-input dyFieldStatus" data-field-id="{{$df->id}}">
                                                                                    <span class="custom-switch-indicator"></span>
                                                                                </label>   &nbsp;
                                                                                @if($df->deletable !== "no")
                                                                                    @if(!$dataExist)
                                                                                        <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i></button>
                                                                                    @endif
                                                                                @endif
                                                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="false" aria-controls="newcollapse01"><i class="fa fa-bars"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div id="field{{ $dg->id }}{{ $df->id }}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                        <div class="panel-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Label name</label>
                                                                                        <input type="text" data-field-id="{{ $df->id }}"
                                                                                               onclick="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                               onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                               value="{{ $df->label_name }}"
                                                                                               class="form-control"
                                                                                               id="exampleInputEmail1"
                                                                                               aria-describedby="emailHelp"
                                                                                               placeholder="Label name">
                                                                                        <span>@if($df->field_id<>null) Field ID : {{ $df->field_id }} @endif </span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Field Type</label>
                                                                                        <select class="form-control custom-select select2-show-search" style="width: 400px" data-field-id="{{ $df->id }}" @if(!$dataExist) onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}","{{$df->field_type}}") @else disabled @endif>
                                                                                            @foreach($fieldType as $ft)
                                                                                                <option value="{{ $ft->id }}_{{ $ft->field_type}}" @if($ft->field_type == "file") selected  @endif>{{ $ft->field_type }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Validation</label>
                                                                                        <div class="form-group"  style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldValidation as $fv)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input @if($df->field_validation_id == $fv->id) checked @endif
                                                                                                        type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <span class="custom-control-label"
                                                                                                              for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</span>
                                                                                                    </label>
                                                                                                @endforeach

                                                                                            </div>
                                                                                        </div>
                                                                                        @if($mymap==1)
                                                                                            <?php $mapped=0 ?>
                                                                                            <div id="mapDone{{$df->id}}">
                                                                                                <span>Map to SIS : </span> <span id="studentDF{{$df->id}}"></span>
                                                                                                @foreach($studentSelectedDynamicField as $sdf)
                                                                                                    @if($sdf->id==$df->map_to_student)
                                                                                                        {{ $sdf->label_name}}
                                                                                                        <?php $mapped=1 ?>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </div>
                                                                                            <div id="mapNotDone{{$df->id}}">
                                                                                                @if($mapped==0)
                                                                                                    <select class="form-control custom-select select2-show-search"
                                                                                                            data-field-id="{{ $df->id }}" style="width: 403px"
                                                                                                            onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                        <option value="0">--Select--</option>
                                                                                                        @foreach($studentDynamicField as $sdf)
                                                                                                            <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @endif
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group enable-radio" hidden>
                                                                                        <label class="form-label">Rules</label>
                                                                                        <div class="form-group " style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldRule as $fr)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            @if($df->field_rule_id == $fr->id) checked @endif
                                                                                                        type="radio"
                                                                                                            id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                            onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                            name="select_rule_type{{$df->id}}"
                                                                                                            value="{{ $fr->id }}"
                                                                                                            class="custom-control-input">
                                                                                                        <span class="custom-control-label">{{ $fr->rule_type }}</span>
                                                                                                    </label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group enable-option"  hidden>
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

                                                            @elseif($df->field_type == "radio")
                                                                <div class="panel panel-default mb-4" id="fieldPanel{{ $dg->id }}{{ $df->id }}" data-index="{{$df->id}}" data-position="{{$df->position}}">
                                                                    <div class="panel-heading1">
                                                                        <div class="expanel-heading clearfix align-items-center" style="background-color: #E3F2FD">
                                                                                        <span style="color: #6b6f80">
                                                                                            <label id="label-field{{ $df->id }}">{{$df->label_name}}</label>
                                                                                            @if($df->validator_name=="required")
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                                                                            @else
                                                                                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                                                                            @endif
                                                                                        </span>
                                                                            <label id="label{{ $df->id }}" style="color:#00008B"></label>
                                                                            <div class="float-right">
                                                                                <label class="custom-switch">
                                                                                    <span class="custom-switch-description"></span> &nbsp;
                                                                                    <input type="checkbox" name="custom-switch-checkbox" @if($df->status=="active") checked @endif class="custom-switch-input dyFieldStatus" data-field-id="{{$df->id}}">
                                                                                    <span class="custom-switch-indicator"></span>
                                                                                </label>   &nbsp;
                                                                                @if($df->deletable !== "no")
                                                                                    @if(!$dataExist)
                                                                                        <button class="btn btn-sm btn-primary" type="button"><i class="fa fa-trash-o" onclick=ajaxDeleteField("fieldPanel{{ $dg->id }}{{ $df->id }}","{{ $df->id }}")></i></button>
                                                                                    @endif
                                                                                @endif
                                                                                <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#field{{ $dg->id }}{{ $df->id }}" aria-expanded="false" aria-controls="newcollapse01"><i class="fa fa-bars"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div id="field{{ $dg->id }}{{ $df->id }}" class="panel-collapse collapse" role="tabpanel" aria-expanded="false">
                                                                        <div class="panel-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Label name</label>
                                                                                        <input type="text" data-field-id="{{ $df->id }}"
                                                                                               onclick="labelNameOnInputFunction(this, 'label{{ $df->id }}')"
                                                                                               onblur="labelNameOnBlurFunction(this,'{{ $df->id }}')"
                                                                                               value="{{ $df->label_name }}"
                                                                                               class="form-control"
                                                                                               id="exampleInputEmail1"
                                                                                               aria-describedby="emailHelp"
                                                                                               placeholder="Label name">
                                                                                        <span>@if($df->field_id<>null) Field ID : {{ $df->field_id }} @endif </span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Field Type</label>
                                                                                        <select class="form-control custom-select select2-show-search" style="width: 400px" data-field-id="{{ $df->id }}" @if(!$dataExist) onchange=getFieldTypeValue(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}","{{$df->field_type}}") @else disabled @endif>
                                                                                            @foreach($fieldType as $ft)
                                                                                                <option value="{{ $ft->id }}_{{ $ft->field_type}}" @if($ft->field_type == "radio") selected  @endif>{{ $ft->field_type }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label class="form-label">Validation</label>
                                                                                        <div class="form-group"  style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldValidation as $fv)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input @if($df->field_validation_id == $fv->id) checked @endif
                                                                                                        type="radio"
                                                                                                               id="selectValidatorName{{ $fv->id }}{{$df->id}}"
                                                                                                               name="select_validator_name{{$df->id}}"
                                                                                                               onchange="getFieldValidationValue('{{$df->id}}','{{$fv->id}}')"
                                                                                                               value="{{ $fv->id }}"
                                                                                                               class="custom-control-input">
                                                                                                        <span class="custom-control-label"
                                                                                                              for="selectValidatorName{{ $fv->id }}{{$df->id}}">{{ $fv->validator_name }}</span>
                                                                                                    </label>
                                                                                                @endforeach

                                                                                            </div>
                                                                                        </div>
                                                                                        @if($mymap==1)
                                                                                            <?php $mapped=0 ?>
                                                                                            <div id="mapDone{{$df->id}}">
                                                                                                <span>Map to SIS : </span> <span id="studentDF{{$df->id}}"></span>
                                                                                                @foreach($studentSelectedDynamicField as $sdf)
                                                                                                    @if($sdf->id==$df->map_to_student)
                                                                                                        {{ $sdf->label_name}}
                                                                                                        <?php $mapped=1 ?>
                                                                                                    @endif
                                                                                                @endforeach
                                                                                            </div>
                                                                                            <div id="mapNotDone{{$df->id}}">
                                                                                                @if($mapped==0)
                                                                                                    <select class="form-control custom-select select2-show-search"
                                                                                                            data-field-id="{{ $df->id }}" style="width: 403px"
                                                                                                            onchange=mapToStudent(this,"{{$df->id}}","{{$dg->id}}{{$df->id}}")>
                                                                                                        <option value="0">--Select--</option>
                                                                                                        @foreach($studentDynamicField as $sdf)
                                                                                                            <option class="SIS{{$sdf->id}}" value="{{ $sdf-> id }}_{{ $sdf->label_name}}">{{ $sdf->label_name }}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                @endif
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-6 col-md-6">
                                                                                    <div class="form-group enable-radio" hidden>
                                                                                        <label class="form-label">Rules</label>
                                                                                        <div class="form-group " style="border: 1px solid #6b6f802e;border-radius: 4px; padding:4px;">
                                                                                            <div class="custom-controls-stacked">
                                                                                                @foreach($fieldRule as $fr)
                                                                                                    <label class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            @if($df->field_rule_id == $fr->id) checked @endif
                                                                                                        type="radio"
                                                                                                            id="selectRuleType{{ $fr->id }}{{$df->id}}"
                                                                                                            onchange="getFieldRuleValue({{$df->id}} ,{{$fr->id}})"
                                                                                                            name="select_rule_type{{$df->id}}"
                                                                                                            value="{{ $fr->id }}"
                                                                                                            class="custom-control-input">
                                                                                                        <span class="custom-control-label">{{ $fr->rule_type }}</span>
                                                                                                    </label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group enable-option">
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
                                                                                                           @if(!$dataExist)
                                                                                                           onblur="createOption(this,{{ $df->id }})"
                                                                                                           @else
                                                                                                           disabled
                                                                                                           @endif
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

                                                            @endif
                                                        @endif
                                                    @endforeach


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
        </div>
    </div>

</div>
