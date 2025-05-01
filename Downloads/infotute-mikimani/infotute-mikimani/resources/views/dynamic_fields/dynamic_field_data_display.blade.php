@if($write)
    <div class="card-body">
        <div class="row">
            @foreach($dynamicGroup as $dg)
                <div class="col-12">
                        <h4 style="font-weight: 450; background-color: #E3F2FD; padding: 1%;" class="">{{$dg->group_name}}</h4>
                        <div class="row">
                            @php $done=0; @endphp
                            @foreach($allDynamicFields as $df)
                                @if($df->dynamic_group_id == $dg->id)
                                    @php $count=0; @endphp
                                    @foreach($details as $singleDetails)
                                        @if(($df->id==$singleDetails->dfid))
                                            <div class="col-6">
                                                <div class="row">
                                                    <div class="col-md-4" style="margin-top: 4%;">
                                                        @if($done!=$singleDetails->dfid)
                                                            <span style="font-weight: bold;">{{$df->label_name}}</span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-8" style="margin-top: 4%;">
                                                        @if(($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                            @if($singleDetails->rule_type=="date")
                                                                @php
                                                                    try {
                                                                        $myDate =   \Carbon\Carbon::parse($singleDetails->value)->format('Y-m-d');
                                                                    } catch (\Exception $e) {
                                                                        // Do something exceptional
                                                                        $myDate =   "";
                                                                    }
                                                                @endphp
                                                                <input class="field-disabled clsEnable form-control" type="date"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$myDate}}" disabled style="font-family: bold; color: blue;">
                                                                @if($myDate=="")
                                                                    <span style="color: red">Invalid Date : {{$singleDetails->value}}</span>
                                                                @endif
                                                            @elseif($singleDetails->rule_type=="email")
                                                                <input class="field-disabled clsEnable form-control" type="email"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$singleDetails->value}}" disabled style="font-family: bold; color: blue;">
                                                            @elseif($singleDetails->rule_type=="number")
                                                                <input class="field-disabled clsEnable onlyNumeric form-control" type="text"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       data-limit="{{$df->char_limit}}"
                                                                value="{{$singleDetails->value}}" disabled style="font-family: bold; color: blue;">
                                                            @elseif(($singleDetails->ftype=="textarea"))
                                                                <textarea class="field-disabled clsEnable form-control txtuppercase" data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                          onclick="fieldOnClickFunction (this)"
                                                                          onblur="fieldOnBlurFunction(this)" rows="2" style="" disabled style="font-family: bold; color: blue;">{{$singleDetails->value}}</textarea>
                                                            @elseif(($singleDetails->ftype=="file"))
                                                                @if($type=="student"||$type=="pre")
                                                                    {{--<img src="{{\Illuminate\Support\Facades\URL::asset('/storage/pre-admission/photos/'.$singleDetails->value)}}" alt="" width="200" height="200">--}}
                                                                    <a href="{{\Illuminate\Support\Facades\URL::asset('/storage/pre-admission/photos/'.$singleDetails->value)}}" target="_blank">Attachment</a>
                                                                    <div class="custom-file">
                                                                        <input type="file" id="" class="form-control custom-file-input changeFileUpload" name="{{$df->id}}" data-fieldid="{{$df->id}}">
                                                                    </div>
                                                                @elseif($type=="staff")
{{--                                                                    <img src="{{\Illuminate\Support\Facades\URL::asset('/storage/staff/photos/'.$singleDetails->value)}}" alt="" width="200" height="200">--}}
                                                                    <a href="{{\Illuminate\Support\Facades\URL::asset('/storage/staff/photos/'.$singleDetails->value)}}" target="_blank">Attachment</a>
                                                                    <div class="custom-file">
                                                                        <input type="file" id="" class="form-control custom-file-input changeFileUpload" name="{{$df->id}}" data-fieldid="{{$df->id}}">
                                                                    </div>
                                                                @elseif($type=="teacher")
{{--                                                                    <img src="{{\Illuminate\Support\Facades\URL::asset('/storage/teachers/photos/'.$singleDetails->value)}}" alt="" width="200" height="200">--}}
                                                                    <a href="{{\Illuminate\Support\Facades\URL::asset('/storage/teachers/photos/'.$singleDetails->value)}}" target="_blank">Attachment</a>
                                                                    <div class="custom-file">
                                                                        <input type="file" id="" class="form-control custom-file-input changeFileUpload" name="{{$df->id}}" data-fieldid="{{$df->id}}">
                                                                    </div>
                                                                @endif
                                                            @elseif($singleDetails->ftype=="text")
                                                                <input class="field-disabled clsEnable form-control txtuppercase" type="text"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$singleDetails->value}}" disabled style="font-family: bold; color: blue;">
                                                            @else

                                                            @endif
                                                            @php
                                                                $count=1;
                                                            @endphp
                                                        @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))

                                                            @if(($singleDetails->ftype=="radio"))
                                                                @foreach($options as $fo)
                                                                    @if(($df->id==$fo->dynamic_field_id))

                                                                        <div class="form-check-inline">
                                                                            <input class=" with-gap radio-col-success radio-check-verify field-disabled clsEnable" id="radio{{$fo->id}}" type="radio"  @if($singleDetails->foid==$fo->id) checked @endif name="{{$df->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled value="{{$fo->id}}">
                                                                            <label for="radio{{$fo->id}}" class="form-check-label">{{$fo->option_name}}</label>
                                                                        </div>

                                                                            {{--<div class="form-check-inline">

                                                                                <input class=" with-gap radio-col-success radio-check-verify field-disabled clsEnable" id="radio{{$fo->id}}" type="radio"  @if($singleDetails->foid==$fo->id) checked @endif name="{{$df->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled>
                                                                                <label for="radio{{$fo->id}}" class="form-check-label">{{$fo->option_name}}</label>

                                                                        </div>--}}

                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @elseif($singleDetails->ftype=="select")
                                                                <select class="form-control field-disabled clsEnable" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}','{{$singleDetails->foid}}')" disabled style="font-family: bold; color: blue;">
                                                                    <option value="" style="font-family: bold; color: blue;">--Select--</option>
                                                                    @foreach($options as $fo)
                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                            @if($singleDetails->foid==$fo->id)
                                                                                <option selected value="{{$fo->id}}" style="font-family: bold; color: blue;">{{$fo->option_name}}</option>
                                                                            @else
                                                                                <option value="{{$fo->id}}" style="font-family: bold; color: blue;">{{$fo->option_name}}</option>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @elseif($singleDetails->ftype=="checkbox")
                                                                @if($done!=$singleDetails->dfid)
                                                                    @foreach($options as $fo)
                                                                        @php
                                                                            $flag=0;
                                                                        @endphp
                                                                        @foreach($details as $checkDetail)
                                                                            @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                                    @if($checkDetail->foid==$fo->id)

                                                                                        <div class="form-check form-check-inline">
                                                                                            <input type="checkbox" checked  name="{{$df->id}}" class="radio-check-verify field-disabled clsEnable" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                                            <label class="form-check-label">{{$fo->option_name}}</label>
                                                                                        </div>

                                                                                        @php
                                                                                            $flag=1;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                        @if(($flag == 0)&&($df->id==$fo->dynamic_field_id))
                                                                            <div class="form-check form-check-inline">
                                                                                <input type="checkbox"name="{{$df->id}}" class="radio-check-verify field-disabled clsEnable" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                                <label class="form-check-label">{{$fo->option_name}}</label>
                                                                            </div>

                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @endif
                                                            @php
                                                                $done=$df->id;
                                                            @endphp
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                    @if($count == 0)
                                        <div class="col-6">
                                            <div class="row">
                                                <div class="col-md-4" style="margin-top:4%;">
                                                    <span class="text-wrap" style="font-weight: bold">{{$df->label_name}}:</span>
                                                </div>
                                                <div class="col-md-8" style="margin-top: 4%;">
                                                    @if($df->ftype=="text")
                                                        @if(($df->field_id!="parent_father_name")&&($df->field_id!="parent_mother_name")&&($df->field_id!="parent_email")&&($df->field_id!="parent_phone"))
                                                            @if($df->rule_type=="date")
                                                                <input class="field-disabled clsEnable form-control" type="date"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction(this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="" disabled style="font-family: bold; color: blue;">
                                                            @elseif($df->rule_type=="number")
                                                                <input class="field-disabled clsEnable form-control onlyNumeric" type="text"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction(this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="" disabled
                                                                        data-limit="{{$df->char_limit}}"
                                                                       style="font-family: bold; color: blue;">
                                                            @elseif($df->rule_type=="email")
                                                                <input class="field-disabled clsEnable form-control" type="email"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction(this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="" disabled style="font-family: bold; color: blue;">
                                                            @elseif($df->rule_type=="password")
                                                                <input class="field-disabled clsEnable form-control" type="password"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction(this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="" disabled style="font-family: bold; color: blue;">
                                                            @elseif($df->rule_type=="text")
                                                                <input class="field-disabled clsEnable form-control txtuppercase" type="text"
                                                                       data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                       onclick="fieldOnClickFunction(this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="" disabled style="font-family: bold; color: blue;">
                                                            @endif
                                                        @else
                                                            @if($studentParent<>null)
                                                                @if($df->field_id=="parent_father_name")
                                                                    <input class="field-disabled clsEnable form-control txtuppercase" data-limit="10" type="text"
                                                                           data-group-id=""
                                                                           onclick=""
                                                                           onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                           value="{{$studentParent->father_name}}" disabled style="font-family: bold; color: blue;">
                                                                @elseif($df->field_id=="parent_mother_name")
                                                                    <input class="field-disabled clsEnable form-control txtuppercase" type="text"
                                                                           data-group-id=""
                                                                           onclick=""
                                                                           onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                           value="{{$studentParent->mother_name}}" disabled style="font-family: bold; color: blue;">
                                                                @elseif($df->field_id=="parent_phone")
                                                                    <input class="field-disabled clsEnable form-control onlyNumeric" data-limit="10" type="text"
                                                                           data-group-id=""
                                                                           onclick=""
                                                                           onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                           value="{{$studentParent->mobile}}" disabled style="font-family: bold; color: blue;">
                                                                @elseif($df->field_id=="parent_email")
                                                                    <input class="field-disabled clsEnable form-control" type="email"
                                                                           data-group-id=""
                                                                           onclick=""
                                                                           onblur="parentFieldOnBlurFunction(this,'{{$df->field_id}}')"
                                                                           value="{{$studentParent->email}}" disabled style="font-family: bold; color: blue;">

                                                                @endif
                                                            @endif
                                                        @endif
                                                    @elseif($df->ftype=='textarea')
                                                        <textarea class="form-control field-disabled clsEnable txtuppercase" style="font-family: bold; color: blue;" rows="2" data-group-id="{{ $df->id }}" data-type="{{ $singleDetails->rule_type }}"
                                                                  onclick="fieldOnClickFunction(this)"
                                                                  onblur="fieldOnBlurFunction(this)" disabled style="font-family: bold; color: blue;"></textarea>
                                                    @elseif($df->ftype=='select')
                                                        <select class="form-control field-disabled clsEnable" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')" disabled style="font-family: bold; color: blue;">
                                                            <option value="" style="font-family: bold; color: blue;">--Select--</option>
                                                            @foreach($options as $fo)
                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                    <option value="{{$fo->id}}" style="font-family: bold; color: blue;">{{$fo->option_name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    @elseif($df->ftype=='radio')
                                                        @foreach($options as $fo)
                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                <div class="form-check-inline">
                                                                    <input class=" with-gap radio-col-success radio-check-verify field-disabled clsEnable" id="radio{{$fo->id}}" type="radio" name="{{$df->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled value="{{$fo->id}}">
                                                                    <label for="radio{{$fo->id}}" class="form-check-label">{{$fo->option_name}}</label>
                                                                </div>

                                                                    {{--<input class="radio-check-verify field-disabled clsEnable" type="radio" name="{{$df->id}}"  value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled>
                                                                    <label class="form-check-label">{{$fo->option_name}}</label>--}}


                                                            @endif
                                                        @endforeach
                                                    @elseif($df->ftype=='checkbox')
                                                        @foreach($options as $fo)
                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                <div class="form-check form-check-inline">
                                                                    <input type="checkbox" class="radio-check-verify field-disabled clsEnable" name="{{$df->id}}"  onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                    <label class="form-check-label">{{$fo->option_name}}</label>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @elseif($df->ftype=='file')
                                                        <div class="custom-file">
                                                            <input type="file" id="" class="form-control custom-file-input changeFileUpload" name="{{$df->id}}" data-fieldid="{{$df->id}}">
                                                            {{--                                                <input type="file" id="" class="custom-file-input changeFileUpload" name="assessmentFile" onchange="changeFileUpload(this,'{{$df->id}}')">--}}

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                @endif
                            @endforeach
                        </div>
                    <hr>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="card-body">
        <div class="row">
            @foreach($dynamicGroup as $dg)
                <div class="col-sm-6">
                    <h2 style="font-weight: 400; color: #4d4d4d;" class="">{{$dg->group_name}}</h2>
                    @php $done=0; @endphp
                    @foreach($allDynamicFields as $df)
                        @if($df->dynamic_group_id == $dg->id)
                            @php
                                $count=0;
                            @endphp
                            @foreach($details as $singleDetails)
                                @if(($df->id==$singleDetails->dfid))
                                    <div class="row">
                                        <div class="col-md-3">
                                            <b>@if($done!=$singleDetails->dfid){{$df->label_name}}@endif</b>
                                        </div>
                                        <div class="col-md-9">
                                            @if(($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                @if($singleDetails->rule_type=="date")
                                                    <span>{{$singleDetails->value}}</span>
                                                @elseif(($singleDetails->ftype=="textarea"))
                                                    <span>{{$singleDetails->value}}</span>
                                                @else
                                                    <span>{{$singleDetails->value}}</span>

                                                @endif
                                                @php
                                                    $count=1;
                                                @endphp

                                            @elseif(($singleDetails->ftype=="textarea")&&($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                <span></span>
                                                @php $count=1; @endphp

                                            @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))
                                                @if(($singleDetails->ftype=="radio"))
                                                    @foreach($options as $fo)
                                                        @if(($df->id==$fo->dynamic_field_id))
                                                            @if($singleDetails->foid==$fo->id)
                                                                <span>{{$fo->option_name}}</span>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                    @php
                                                        $count=1;
                                                    @endphp
                                                @elseif($singleDetails->ftype=="select")
                                                    @foreach($options as $fo)
                                                        @if(($df->id==$fo->dynamic_field_id))
                                                            @if($singleDetails->foid==$fo->id)
                                                                <span>{{$fo->option_name}}</span>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                    @php
                                                        $count=1;
                                                    @endphp

                                                @elseif($singleDetails->ftype=="checkbox")
                                                    @if($done!=$singleDetails->dfid)
                                                        @foreach($options as $fo)
                                                            @php
                                                                $flag=0;
                                                            @endphp
                                                            @foreach($details as $checkDetail)
                                                                @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                        @if($checkDetail->foid==$fo->id)
                                                                            <span>{{$fo->option_name}}</span>
                                                                        @endif
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    @endif
                                                    @php
                                                        $count=1;
                                                    @endphp
                                                @endif
                                                @php
                                                    $done=$df->id;
                                                @endphp
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                            @if($count == 0)
                                <div class="row">
                                    <div class="col-md-3">
                                        <b>{{$df->label_name}}</b>
                                    </div>
                                    <div class="col-md-9">
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endif
