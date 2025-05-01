@foreach($dynamicGroup as $dg)
    @foreach($dynamicFieldGroupLinks as $dynamicFieldGroupLink)
        @if($dynamicFieldGroupLink->fk_dynamic_groups_id === $dg->id)
            <center><label id="errorMsg"></label></center>
            <label><u><b>{{$dg->group_name}}</b></u></label>

            @php $noDynamicFieldAvailable = true @endphp
            @foreach($dynamicField as $df)

                @php


                    $required=false;
                    if($df->validator_name=="required"){
                        $required=true;
                    }

                @endphp

                @if($dg->id==$df->dynamic_group_id)


                    @php $noDynamicFieldAvailable = false @endphp

                    @if(($df->field_type == "text")&&($df->rule_type=="text"))

                        <div class="form-group">

                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="text" class="form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="text" class="form-control" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif
                        </div>

                    @elseif(($df->field_type == "text")&&($df->rule_type=="number"))

                        <div class="form-group">
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}"  >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="text" class="form-control" id="No{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif
                        </div>
                    @elseif(($df->field_type == "text")&&($df->rule_type=="password"))

                        <div class="form-group">
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="password" class="form-control" id="pass{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif
                        </div>

                    @elseif(($df->field_type == "text")&&($df->rule_type=="date"))

                        <div class="form-group">
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="date" class="form-control" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif
                        </div>

                    @elseif(($df->field_type == "text")&&($df->rule_type=="email"))

                        <div class="form-group">
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" >
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                                <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}">
                            @endif
                        </div>

                    @elseif($df->field_type == "textarea")

                        <div class="form-group">
                            <label>{{$df->label_name}}</label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <textarea rows="4" cols="50" class="form-control" name="{{$df->id}}" id="textarea{{$df->id}}" value="{{ old($df->id) }}"></textarea>
                        </div>

                    @elseif($df->field_type == "select")

                        <div class="form-group">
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
                        </div>

                    @elseif($df->field_type == "radio")

                        <div class="form-group">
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
                        </div>

                    @elseif($df->field_type == "checkbox")

                        <div class="form-group">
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
                        </div>

                    @elseif($df->field_type == "file")

                        <div class="form-group">
                            <label>{{$df->label_name}} <span id="viewFile{{ $df->id }}"></span></label>
                            @if($required)
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000">★</label></sup>
                            @else
                                <sup><label id="label-star{{ $df->id }}" style="color:#FF0000"></label></sup>
                            @endif
                            <input type="file" class="form-control" id="{{$df->id}}" name="{{$df->id}}">
                        </div>

                    @endif

                @endif

            @endforeach

            @if($noDynamicFieldAvailable)

                <div class="col-sm-12">
                    <div class="alert alert-danger text-center">
                        No Field available for this group
                    </div>
                </div>

            @endif
        @endif
    @endforeach
@endforeach
