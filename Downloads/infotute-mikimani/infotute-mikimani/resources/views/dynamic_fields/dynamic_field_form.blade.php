@foreach($dynamicGroup as $dg)
    {{-- <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
         <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">

             <li class="nav-item"> <a href="dg{{$dg->id}}" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-book" aria-hidden="true"></i>{{$dg->group_name}}</a></li>
         </ul>
     </div>--}}
    <div class="box bg-secondary-light col-md-12 col-lg-12" id="dg{{$dg->id}}" style="border-radius: 0px">
        <div{{-- class="expanel expanel"--}}>
            <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                <div class="expanel-heading">
                    <div class="ribbon ribbon-primary" style="width: 100%">{{$dg->group_name}}</div>
                </div>
            </div>

            {{-- <div class="expanel-heading" style="background-color: #4baff9; padding: 0.5%; color: white">
                 <h4 class="expanel-title" style="font-weight: 400">{{$dg->group_name}}</h4>
             </div>--}}
            <div class="box-body">
                <div class="row" id="dgdetails{{$dg->id}}" style="margin-top: 2%">

                    @if($dg->field_qty<>null && $dg->field_qty>4)
                        <div class="table-responsive">
                        <table class="table">
                    @endif
                            @php $dg_df_sl =   0;  @endphp
                            @foreach($dynamicField as $df)
                                @if($dg->id==$df->dynamic_group_id)
                                    @php $field_per_row = 3; @endphp
                                    @if($dg->field_qty<>null)

                                        @if($dg->field_qty<=4)
                                            @php $field_per_row = 12/$dg->field_qty; @endphp
                                            <div class="col-sm-{{$field_per_row}} col-md-{{$field_per_row}}">
                                                <div class="form-group">
                                                    @php
                                                        $required=false;
                                                        if($df->validator_name=="required")
                                                        {
                                                            $required=true;
                                                        }
                                                    @endphp
                                                    @if($dg->id==$df->dynamic_group_id)
                                                        <label class="text-success form-label">{{$df->label_name}}
                                                            @if($required)
                                                                <sup><span id="label-star{{ $df->id }}" style="color:#FF0000">★</span></sup>
                                                            @endif
                                                        </label>
                                                        @if($df->field_type == "text")
                                                            @if($df->rule_type=="text")
                                                                @php $my_field_id  =  $df->field_id;  @endphp




                                                                @if($my_field_id=="pre_first_name" && Session::get('pre_first_name'))
                                                                    <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{Session::get('pre_first_name')}}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}" hidden>
                                                                    <input type="text" class="txtuppercase form-control" id="" name="" value="{{Session::get('pre_first_name')}}" readonly="readonly">
                                                                @elseif($my_field_id=="pre_last_name" && Session::get('pre_last_name'))
                                                                    <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{Session::get('pre_last_name')}}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}" hidden>
                                                                    <input type="text" class="txtuppercase form-control" id="" name="" value="{{Session::get('pre_last_name')}}" readonly="readonly">
                                                                @else
                                                                    @if($dynamic_adm_enable)
{{--                                                                        {{$df->id}}--{{$dynamic_adm_no_id}}--}}
                                                                        @if($df->id==$dynamic_adm_no_id)
                                                                            <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ $dynamic_adm_no }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                                            <input type="hidden" name="adm_no_id" value="{{$df->id}}">
                                                                        @else
                                                                            <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                                        @endif
                                                                    @else
                                                                        @if($dynamic_sl_enable)
                                                                            @if($df->id == $dynamic_sl_no_id)
                                                                                <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ $dynamic_sl_no }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                                            @else
                                                                                <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                                            @endif
                                                                        @else
                                                                            <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                                        @endif



                                                                    @endif


                                                                @endif



                                                            @elseif($df->rule_type=="number")
                                                                @php $my_field_id  =  $df->field_id;  @endphp
                                                                @php $otp_valid    =  false;  @endphp
                                                                @if($my_field_id=="pre_parent_phone")
                                                                    @if(Session::get('parent_mobile'))
                                                                        @php $otp_valid    =  true;  @endphp
                                                                    @endif
                                                                @endif

                                                                @if(!$otp_valid)
                                                                    @php $my_field_id_check  =  false;  @endphp
                                                                    @if($df->otp_validation==1)
                                                                        @php $my_field_id_check  =  true;  @endphp
                                                                    @endif
                                                                    {{--@if($my_field_id=="pre_phone")
                                                                        @php $my_field_id_check  =  true;  @endphp
                                                                    @elseif($my_field_id=="student_phone")
                                                                        @php $my_field_id_check  =  true;  @endphp
                                                                    @elseif($my_field_id=="teacher_phone")
                                                                        @php $my_field_id_check  =  true;  @endphp
                                                                    @elseif($my_field_id=="staff_phone")
                                                                        @php $my_field_id_check  =  true;  @endphp
                                                                    @elseif($my_field_id=="parent_phone")
                                                                        @php $my_field_id_check  =  true;  @endphp
                                                                    @else
                                                                    @endif--}}
                                                                    <span class="phone{{$df->id}}">
                                                        <input type="text" class="form-control onlyNumeric" data-limit="{{$df->char_limit}}" @if($my_field_id_check) data-limit="10" @endif id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                        @if($my_field_id_check)
                                                                            <div class="row" style="padding-top: 5px;">
                                                                <div class="col-3">
                                                                    <a class="btn btn-primary otpCss" onclick="otpButton('{{$df->id}}','{{$dg->id}}');" style="font-size: 8px;padding: 1px 6px;color: white">Send OTP</a>
                                                                </div>
                                                                <div class="col-6">
                                                                    <input class="form-control onlyNumeric" data-limit="4" id="otp{{$df->id}}" name="otp[{{$df->id}}]" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px" @if($required) required @endif>
                                                                    <span class="otpinputResult{{$df->id}}"></span>
                                                                </div>
                                                                <div class="col-3">
                                                                    <a class="btn btn-primary otpCss" onclick="verifyOtpButton({{$df->id}});" style="font-size: 8px;padding: 1px 6px;color: white">Verify</a>
                                                                </div>
                                                            </div>
                                                                        @endif
                                                    </span>
                                                                    <span class="otpinput{{$df->id}}"></span>

                                                                @else
                                                                    <span class="otpinput{{$df->id}}">{{Session::get('parent_mobile')}}<i class="fa fa-check" aria-hidden="true" style="color: green"></i></span>
                                                                    <input type="text" class="form-control onlyNumeric" @if($my_field_id_check) data-limit="10" @endif id="No{{$df->id}}" name="{{$df->id}}" value="{{Session::get('parent_mobile')}}" @if($required) required @endif hidden>
                                                                    <input class="form-control onlyNumeric" data-limit="4" id="otp{{$df->id}}" name="otp[{{$df->id}}]" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px" value="{{Session::get('parent_mobile_otp')}}" hidden>
                                                                @endif

                                                            @elseif($df->rule_type=="password")
                                                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">

                                                            @elseif($df->rule_type=="date")
                                                                @php $my_field_id  =  $df->field_id;  @endphp
                                                                @if($my_field_id=="pre_dob" && Session::get('pre_dob'))
                                                                    <input type="text" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{Session::get('pre_dob')}}" placeholder="dd-mm-yyyy" @if($required) required @endif hidden>
                                                                    <input type="text" class="form-control" id="" name="" value="{{Session::get('pre_dob')}}" readonly="readonly">
                                                                @else
                                                                    <input type="text" class="form-control my_date_picker" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" placeholder="dd-mm-yyyy" @if($required) required @endif>
                                                                @endif
                                                            @elseif($df->rule_type=="email")
                                                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                            @else
                                                                <span style="color: #FF0000">Other</span>
                                                            @endif
                                                        @elseif($df->field_type == "textarea")
                                                            <textarea rows="2" class="txtuppercase form-control" name="{{$df->id}}" id="textarea{{$df->id}}" @if($required) required @endif>{{ old($df->id) }}</textarea>
                                                        @elseif($df->field_type == "select")
                                                            <select class="form-control select2" id="select{{$df->id}}" name="{{$df->id}}" @if($required) required @endif style="width: 100%">
                                                                <option value="">select</option>
                                                                @foreach($fieldOptions as $fo)
                                                                    @if($df->id==$fo->dynamic_field_id)
                                                                        <option value="{{$fo->id}}" @if($df->id==$fo->id) selected @endif @if(old($df->id)==$fo->id) selected @endif>{{$fo->option_name}}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        @elseif($df->field_type == "radio")
                                                            @foreach($fieldOptions as $fo)
                                                                @if($df->id==$fo->dynamic_field_id)
                                                                    <div class="form-check-inline">
                                                                        <input type="radio" name="{{$df->id}}" id="dfro{{$fo->id}}" class="with-gap radio-col-success" value="{{$fo->id}}" @if($df->id==$fo->id) checked @endif @if(old($df->id)==$fo->id) checked @endif>
                                                                        <label class="text-success form-label" for="dfro{{$fo->id}}">
                                                                            {{$fo->option_name}}
                                                                        </label>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        @elseif($df->field_type == "checkbox")
                                                            @foreach($fieldOptions as $fo)
                                                                @if($df->id==$fo->dynamic_field_id)
                                                                    <div class="form-check-inline">
                                                                        <label class="form-check-label" for="dfch{{$fo->id}}">
                                                                            <input type="checkbox" name="{{$df->id}}[]" id="dfch{{$fo->id}}" class="with-gap radio-col-success" value="{{$fo->id}}" @if($df->id==$fo->id) checked @endif {{ (is_array(old($df->id)) && in_array($fo->id, old($df->id))) ? ' checked' : '' }}>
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
                                        @else

                                            @php $dg_df_sl++;  @endphp
                                            @if(fmod($dg_df_sl, $dg->field_qty)==1)
                                                <tr>
                                            @endif
                                                    <td>
{{--                                                        {{$dg_df_sl}}--{{$dg->field_qty}}--}}
                                                        <div class="form-group">
                                                            @php
                                                                $required=false;
                                                                if($df->validator_name=="required")
                                                                {
                                                                    $required=true;
                                                                }
                                                            @endphp
                                                            @if($dg->id==$df->dynamic_group_id)




                                                                <label class="text-success form-label">{{$df->label_name}}
                                                                    @if($required)
                                                                        <sup><span id="label-star{{ $df->id }}" style="color:#FF0000">★</span></sup>
                                                                    @endif
                                                                </label>
                                                                @if($df->field_type == "text")
                                                                    @if($df->rule_type=="text")
                                                                        @php $my_field_id  =  $df->field_id;  @endphp
                                                                        @if($my_field_id=="pre_first_name" && Session::get('pre_first_name'))
                                                                            <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{Session::get('pre_first_name')}}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}" hidden>
                                                                            <input type="text" class="txtuppercase form-control" id="" name="" value="{{Session::get('pre_first_name')}}" readonly="readonly">
                                                                        @elseif($my_field_id=="pre_last_name" && Session::get('pre_last_name'))
                                                                            <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{Session::get('pre_last_name')}}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}" hidden>
                                                                            <input type="text" class="txtuppercase form-control" id="" name="" value="{{Session::get('pre_last_name')}}" readonly="readonly">
                                                                        @else
                                                                            <input type="text" class="txtuppercase form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                                        @endif

                                                                    @elseif($df->rule_type=="number")
                                                                        @php $my_field_id  =  $df->field_id;  @endphp
                                                                        @php $otp_valid    =  false;  @endphp
                                                                        @if($my_field_id=="pre_parent_phone")
                                                                            @if(Session::get('parent_mobile'))
                                                                                @php $otp_valid    =  true;  @endphp
                                                                            @endif
                                                                        @endif

                                                                        @if(!$otp_valid)
                                                                            @php $my_field_id_check  =  false;  @endphp
                                                                            @if($df->otp_validation==1)
                                                                                @php $my_field_id_check  =  true;  @endphp
                                                                            @endif

                                                                            <span class="phone{{$df->id}}">
                                                        <input type="text" class="form-control onlyNumeric" data-limit="{{$df->char_limit}}" @if($my_field_id_check) data-limit="10" @endif id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                        @if($my_field_id_check)
                                                                                    <div class="row" style="padding-top: 5px;">
                                                                <div class="col-3">
                                                                    <a class="btn btn-primary otpCss" onclick="otpButton('{{$df->id}}','{{$dg->id}}');" style="font-size: 8px;padding: 1px 6px;color: white">Send OTP</a>
                                                                </div>
                                                                <div class="col-6">
                                                                    <input class="form-control onlyNumeric" data-limit="4" id="otp{{$df->id}}" name="otp[{{$df->id}}]" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px" @if($required) required @endif>
                                                                    <span class="otpinputResult{{$df->id}}"></span>
                                                                </div>
                                                                <div class="col-3">
                                                                    <a class="btn btn-primary otpCss" onclick="verifyOtpButton({{$df->id}});" style="font-size: 8px;padding: 1px 6px;color: white">Verify</a>
                                                                </div>
                                                            </div>
                                                                                @endif
                                                    </span>
                                                                            <span class="otpinput{{$df->id}}"></span>

                                                                        @else
                                                                            <span class="otpinput{{$df->id}}">{{Session::get('parent_mobile')}}<i class="fa fa-check" aria-hidden="true" style="color: green"></i></span>
                                                                            <input type="text" class="form-control onlyNumeric" @if($my_field_id_check) data-limit="10" @endif id="No{{$df->id}}" name="{{$df->id}}" value="{{Session::get('parent_mobile')}}" @if($required) required @endif hidden>
                                                                            <input class="form-control onlyNumeric" data-limit="4" id="otp{{$df->id}}" name="otp[{{$df->id}}]" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px" value="{{Session::get('parent_mobile_otp')}}" hidden>
                                                                        @endif

                                                                    @elseif($df->rule_type=="password")
                                                                        <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                                    @elseif($df->rule_type=="date")
                                                                        @php $my_field_id  =  $df->field_id;  @endphp
                                                                        @if($my_field_id=="pre_dob" && Session::get('pre_dob'))
                                                                            <input type="text" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{Session::get('pre_dob')}}" placeholder="dd-mm-yyyy" @if($required) required @endif hidden>
                                                                            <input type="text" class="form-control" id="" name="" value="{{Session::get('pre_dob')}}" readonly="readonly">
                                                                        @else
                                                                            <input type="text" class="form-control my_date_picker" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" placeholder="dd-mm-yyyy" @if($required) required @endif>
                                                                        @endif
                                                                    @elseif($df->rule_type=="email")
                                                                        <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                                    @else
                                                                        <span style="color: #FF0000">Other</span>
                                                                    @endif
                                                                @elseif($df->field_type == "textarea")
                                                                    <textarea rows="2" class="txtuppercase form-control" name="{{$df->id}}" id="textarea{{$df->id}}" @if($required) required @endif>{{ old($df->id) }}</textarea>
                                                                @elseif($df->field_type == "select")
                                                                    <select class="form-control select2" id="select{{$df->id}}" name="{{$df->id}}" @if($required) required @endif style="width: 100%">
                                                                        <option value="">select</option>
                                                                        @foreach($fieldOptions as $fo)
                                                                            @if($df->id==$fo->dynamic_field_id)
                                                                                <option value="{{$fo->id}}" @if($df->id==$fo->id) selected @endif @if(old($df->id)==$fo->id) selected @endif>{{$fo->option_name}}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                @elseif($df->field_type == "radio")
                                                                    @foreach($fieldOptions as $fo)
                                                                        @if($df->id==$fo->dynamic_field_id)
                                                                            <div class="form-check-inline">
                                                                                <input type="radio" name="{{$df->id}}" id="dfro{{$fo->id}}" class="with-gap radio-col-success" value="{{$fo->id}}" @if($df->id==$fo->id) checked @endif @if(old($df->id)==$fo->id) checked @endif>
                                                                                <label class="text-success form-label" for="dfro{{$fo->id}}">
                                                                                    {{$fo->option_name}}
                                                                                </label>
                                                                            </div>
                                                                        @endif
                                                                    @endforeach
                                                                @elseif($df->field_type == "checkbox")
                                                                    @foreach($fieldOptions as $fo)
                                                                        @if($df->id==$fo->dynamic_field_id)
                                                                            <div class="form-check-inline">
                                                                                <label class="form-check-label" for="dfch{{$fo->id}}">
                                                                                    <input type="checkbox" name="{{$df->id}}[]" id="dfch{{$fo->id}}" class="with-gap radio-col-success" value="{{$fo->id}}" @if($df->id==$fo->id) checked @endif {{ (is_array(old($df->id)) && in_array($fo->id, old($df->id))) ? ' checked' : '' }}>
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
                                                    </td>
                                            @if(fmod($dg_df_sl, $dg->field_qty)==0)
                                                </tr>
                                            @endif

                                        @endif
                                    @endif
                                @endif
                            @endforeach
                    @if($dg->field_qty<>null && $dg->field_qty>4)
                        </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endforeach
