{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')
@section('title')
    Pre-Admission Detail
@endsection
@section('custom-style')
    <style>
        .red {
            color: red;
        }
        .enr {

        }
        .enr1 {
        }
        .group-name-disabled {
            border: none;
            padding-left: 7px;
        }
    </style>
@endsection
@section('main-content')
    <br>
    <div class="container fluid">
        <div class="card">
            <div class="card-header">
                <span style="font-weight: bold">Application Status</span>
            </div>
            <div class="card-body">
                <div style="padding-left: 10px">
                    <div class="tabbable">
                        @if($singleDetail->status==="Pending")
                            <span class="red check pen">Pending</span> >
                        @else
                            <span class="check pen">Pending</span> >
                        @endif

                        @if($singleDetail->status==="Accepted")
                            <span class="red check acc">Accepted</span> >
                        @else
                            <span class="check acc">Accepted</span> >
                        @endif

                        @if($singleDetail->status==="Admission Offered")
                            <span class="red check adm">Admission Offered</span> >
                        @else
                            <span class="check adm">Admission Offered</span> >
                        @endif

                        @if($singleDetail->status==="Enrol")
                            <span class="red check enr">Enrol</span>
                        @else
                            @if($singleDetail->status==="Admission Offered")
                                <span class="check enrollNo enr" hidden>Enrol</span>
                                <span class="check enrollYes enr" data-toggle="modal" data-target="#myModal">Enrol</span>
                            @else
                                <span class="check enrollNo enr">Enrol</span>
                                <span class="check enrollYes enr" hidden data-toggle="modal" data-target="#myModal">Enrol</span>
                            @endif
                        @endif

                        {{--@if($singleDetail->status==="Pending")
                            <label class="red" id="pen">Pending</label>>
                        @else
                            <label id="pen">Pending</label>>
                        @endif

                        @if($singleDetail->status==="Accepted")
                            <label class="red" id="acc">Accepted</label>>
                        @else
                            <label id="acc">Accepted</label>>
                        @endif

                        @if($singleDetail->status==="Admission Offered")
                            <label class="red" id="adm">Admission Offered</label>>

                        @else
                            <label id="adm">Admission Offered</label>>
                        @endif

                        @if($singleDetail->status==="Enrol")
                            <label class="red" id="enr">Enrol</label>
                        @else

                            <label id="enr" class="enr">Enrol</label>
                            <label id="enr" class="enr1" data-toggle="modal" hidden data-target="#myModal">Enrol</label>
                            @if($singleDetail->status==="Admission Offered")
                                <script>
                                    $(".enr").hide();
                                    // $(".enr1").show();
                                    $(".enr1").prop('hidden', false);
                                </script>
                            @endif
                        @endif--}}
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <span style="font-weight: bold">Applicant Details</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="well">
                            <div style="padding-left: 40px">
                                <div class="alert alert-danger" hidden id="errorMessageDiv">
                                    <ul>
                                        <li id="errorMessage"></li>
                                    </ul>
                                </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div>
                                    <table>
                                        <tr>
                                            <td>Application No</td>
                                            <td>:</td>
                                            <td>{{$singleDetail->pre_admission_no}}</td>
                                        </tr>
                                        <tr>
                                            <td>Class</td>
                                            <td>:</td>
                                            <td>{{$className->name}}</td>
                                        </tr>
                                        <tr>
                                            <td>Section</td>
                                            <td>:</td>
                                            <td>{{$sectionName->name}}</td>
                                        </tr>
                                    </table>
                                    @foreach($dynamicGroup as $dg)
                                        <table>
                                            <tr>
                                                <td><b>{{$dg->group_name}}</b></td><td></td><td></td>
                                            </tr>
                                            @php $done=0; @endphp
                                            @foreach($allDynamicFields as $df)
                                                @if($df->dynamic_group_id == $dg->id)
                                                    @php
                                                        $count=0;
                                                    @endphp
                                                    @foreach($details as $singleDetails)
                                                        @if(($df->id==$singleDetails->dfid))
                                                            <tr>
                                                                @if($done!=$singleDetails->dfid)
                                                                    <td>{{$df->label_name}}</td>
                                                                    <td>:</td>
                                                                @endif
                                                                @if(($singleDetails->foid==null)&&($df->dynamic_group_id == $dg->id))
                                                                    @if($singleDetails->rule_type=="date")
                                                                        <td>
                                                                            <input class="group-name-disabled" type="date"
                                                                                   data-group-id="{{ $df->id }}"
                                                                                   onclick="fieldOnClickFunction (this)"
                                                                                   onblur="fieldOnBlurFunction(this)"
                                                                                   value="{{$singleDetails->value}}">
                                                                        </td>
                                                                    @elseif(($singleDetails->ftype=="textarea"))
                                                                        <td>
                                                                    <textarea class="group-name-disabled" data-group-id="{{ $df->id }}"
                                                                              onclick="fieldOnClickFunction (this)"
                                                                              onblur="fieldOnBlurFunction(this)" rows="4" cols="50">
                                                                    {{$singleDetails->value}}
                                                                    </textarea>
                                                                        </td>
                                                                    @else
                                                                        <td>
                                                                            <input class="group-name-disabled" type="text"
                                                                                   data-group-id="{{ $df->id }}"
                                                                                   onclick="fieldOnClickFunction (this)"
                                                                                   onblur="fieldOnBlurFunction(this)"
                                                                                   value="{{$singleDetails->value}}">
                                                                        </td>
                                                                    @endif
                                                                    @php
                                                                        $count=1;
                                                                    @endphp
                                                                @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))

                                                                    @if(($singleDetails->ftype=="radio"))
                                                                        <td>
                                                                            @foreach($options as $fo)
                                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                                    @if($singleDetails->foid==$fo->id)
                                                                                        <input type="radio" checked  name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" >{{$fo->option_name}}
                                                                                    @else
                                                                                        <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')">{{$fo->option_name}}
                                                                                    @endif
                                                                                @endif
                                                                            @endforeach
                                                                        </td>
                                                                        @php
                                                                            $count=1;
                                                                        @endphp
                                                                    @elseif($singleDetails->ftype=="select")
                                                                        <td>
                                                                            <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')">
                                                                                <option value="">--Select--</option>
                                                                                @foreach($options as $fo)
                                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                                        @if($singleDetails->foid==$fo->id)
                                                                                            <option selected value="{{$fo->id}}" >{{$fo->option_name}}</option>
                                                                                        @else
                                                                                            <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                                        @endif
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                        </td>
                                                                        @php
                                                                            $count=1;
                                                                        @endphp
                                                                    @elseif($singleDetails->ftype=="checkbox")
                                                                        @if($done!=$singleDetails->dfid)
                                                                            <td>
                                                                                @foreach($options as $fo)
                                                                                    @php
                                                                                        $flag=0;
                                                                                    @endphp
                                                                                    @foreach($details as $checkDetail)
                                                                                        @if($checkDetail->dfid==$fo->dynamic_field_id)
                                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                                @if($checkDetail->foid==$fo->id)
                                                                                                    <input type="checkbox" checked  name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                                                    @php
                                                                                                        $flag=1;
                                                                                                    @endphp
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    @endforeach
                                                                                    @if(($flag == 0)&&($df->id==$fo->dynamic_field_id))
                                                                                        <input type="checkbox" name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                                    @endif
                                                                                @endforeach
                                                                            </td>
                                                                        @endif
                                                                        @php
                                                                            $count=1;
                                                                        @endphp
                                                                    @endif
                                                                    @php
                                                                        $done=$df->id;
                                                                    @endphp
                                                                @endif
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                    @if($count == 0)
                                                        <tr>
                                                            <td>{{$df->label_name}}</td>
                                                            <td>:</td>
                                                            @if($df->ftype=="text")
                                                                <td>
                                                                    <input class="group-name-disabled" type="text"
                                                                           data-group-id="{{ $df->id }}"
                                                                           onclick="fieldOnClickFunction(this)"
                                                                           onblur="fieldOnBlurFunction(this)"
                                                                           value="">
                                                                </td>
                                                            @elseif($df->ftype=='textarea')
                                                                <td>
                                                        <textarea class="form-control" cols="3" rows="3" data-group-id="{{ $df->id }}"
                                                                  onclick="fieldOnClickFunction(this)"
                                                                  onblur="fieldOnBlurFunction(this)"></textarea>
                                                                </td>
                                                            @elseif($df->ftype=='select')
                                                                <td>
                                                                    <select class="form-control" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')">
                                                                        <option value="">--Select--</option>
                                                                        @foreach($options as $fo)
                                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                                <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                            @elseif($df->ftype=='radio')
                                                                <td>
                                                                    @foreach($options as $fo)
                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                            <input type="radio" name="{{$df->id}}" class="radio-check-verify" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')">{{$fo->option_name}}
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                            @elseif($df->ftype=='checkbox')
                                                                <td>
                                                                    @foreach($options as $fo)
                                                                        @if(($df->id==$fo->dynamic_field_id))
                                                                            <input type="checkbox" name="{{$df->id}}" class="radio-check-verify" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}">{{$fo->option_name}}
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                            @elseif($df->ftype=='file')
                                                                <td>
                                                                    <input type="file" class="form-option">
                                                                </td>
                                                            @endif
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </table>
                                    @endforeach
                                    <div class="media">
                                        Profile Picture:  &emsp; <img src="" width="150px" height="150px">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="myModal" role="dialog">

            <div class="modal-dialog">
                <br><br><br>
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Do you want to change the Section?</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        Section:
                        <select class="form-control group-name-disabled" name="section" id="section" value="">
                            {{--<option value="0">--Select--</option>--}}
                            @foreach($allSectionOfClass as $singleSection)
                                @if($singleSection->name==$sectionName->name)
                                    <option selected value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                @else
                                    <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                @endif
                            @endforeach
                        </select>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="saveAsStudent" data-dismiss="modal">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script>

        function changeSelectBoxOptions(xx,dfid){
            if($(xx).val()!=""){
                console.log($(xx).val());
                console.log(dfid);
                var url = "{{route('change-select-box-option')}}";
                $.post(url,{
                        dynamicFieldID  :   dfid,
                        fieldOption     :   $(xx).val(),
                        preAdmissionID  :   '{{$singleDetail->id}}',
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-check-box-option')}}";
            $.post(url,{
                    dynamicFieldID   :  dfid,
                    fieldOption      :  $(xx).val(),
                    preAdmissionID   :  '{{$singleDetail->id}}',
                    _token           :  "{{csrf_token()}}"
                },
                function (data) {
                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-radio-option')}}";
            $.post(url,{
                    dynamicFieldID   :  dfid,
                    fieldOption      :  $(xx).val(),
                    preAdmissionID   :  '{{$singleDetail->id}}',
                    _token           :  "{{csrf_token()}}"
                },
                function (data) {
                    //alert('done')
                    if(data.status==="success"){

                    }
                    else if(data.status==="Error-After-Enrol"){
                        alert("Status cant be change once Enrol.")
                    }
                });
        }

        function fieldOnClickFunction(xx) {
            //console.log({{$singleDetail->id}});
            //console.log($(xx).data('group-id'))
            $(xx).addClass('group-name-disabled')
        }

        function fieldOnBlurFunction(xx) {
            console.log($(xx).val())
            var fieldValue  =   $(xx).val();
            var fieldID     =   $(xx).data('group-id')
            $(xx).addClass('group-name-disabled')
            $.ajax({
                method    :  "PUT",
                url       :  "{{route('field-value-update')}}",
                dataType  :  "json",
                data: {
                    pre_admission_id   :    "{{$singleDetail->id}}",
                    field_id           :    fieldID,
                    field_value        :    fieldValue,
                    "_token"           :    "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("successfully");
                    //console.log(response);

                    jQuery.each(response.errors, function(key, value){
                        console.log(value);
                        $('#errorMessage').html('');
                        $('#errorMessage').html(value);
                        $('#errorMessageDiv').fadeIn();
                        $('#errorMessageDiv').fadeOut(3000);
                    });
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        $(document).ready(function () {

            $('.check').click(function () {
                console.log($(this).text());
                var admissionStatus =   $(this).text();

                    var url = "{{route('change-application-status',$singleDetail->id)}}";
                    $.post(url, {
                        status  :  admissionStatus,
                        _token  :  "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {
                            alert('Status Changed to ' + admissionStatus);
                            $('.check').removeClass("red");
                            //$(this).addClass("red");
                            if (admissionStatus==="Admission Offered"){
                                console.log('Admission Offered');
                                $('.enrollYes').attr('hidden',false);
                                $('.enrollNo').attr('hidden',true);
                                $('.adm').addClass('red');
                            }
                            else {
                                if (admissionStatus==="Pending"){
                                    console.log('Pending');
                                    $('.pen').addClass('red');
                                }
                                else if(admissionStatus==="Accepted"){
                                    console.log('Accepted');
                                    $('.acc').addClass('red');
                                }
                                /*else if(admissionStatus==="Enrol"){
                                    console.log('Enrol');
                                    $('.enr').addClass('red');
                                }*/
                                $('.enrollYes').attr('hidden',true);
                                $('.enrollNo').attr('hidden',false);
                            }
                        }
                        else if (data.status === "error") {
                            alert("Status cant be Directly change to Admission Offered.")
                        }
                        else if (data.status === "Error-After-Enrol") {
                            alert("Status cant be change once Enrol.")
                        }
                        else if (data.status === "Error-direct-Enrol") {
                            alert("Status cant be Directly change to Enrol.")
                        }
                    });
            });

            $('#saveAsStudent').click(function () {
                //console.log($("#section").val());
                if($("#section").val()!=0){
                    var url = "{{route('change-application-status',$singleDetail->id)}}";
                    $.post(url,{
                            status      :   "Enrol",
                            section_id  :   $("#section").val(),
                            _token      :   "{{csrf_token()}}"},
                        function (data){
                            //alert('done')
                            if(data.status==="success"){
                                alert('Status Change to Enrol');
                                $('.check').removeClass("red");
                                console.log('Enrol');
                                $('.enr').addClass('red');
                                $('.enrollYes').attr('hidden',true);
                                $('.enrollNo').attr('hidden',false);
                            }
                            else if(data.status==="error"){
                                alert("Status cant be Directly change to Enol.")
                            }
                        });
                }
            });

            /*$('#pen').click(function () {
                //alert("{{$singleDetail->id}}");
                var url = "{{route('change-application-status',$singleDetail->id)}}";
                $.post(url,{
                    status  :   "Pending",
                    _token  :   "{{csrf_token()}}"
                },function (data) {
                    if(data.status==="success"){
                        $("#enr").show();
                        $(".enr1").hide();
                        alert('Status Change to Pending')
                        $("#sta").html("Status: Pending");

                        $("#pen").addClass("red");

                        $("#acc").removeClass("red");
                        $("#adm").removeClass("red");
                        $("#enr").removeClass("red");
                    }
                    else if(data.status==="Error-After-Enrol"){
                        alert("Status cant be change once Enrol.")
                    }
                });
            });

            $('#acc').click(function () {
                //alert('Accept');
                var url = "{{route('change-application-status',$singleDetail->id)}}";
                $.post(url,{
                    status  :   "Accepted",
                    _token  :   "{{csrf_token()}}"
                },function (data) {
                    if(data.status==="success"){
                        $("#enr").show();
                        $(".enr1").hide();
                        alert('Status Changed to Accepted')
                        $("#sta").html("Status: Accepted");
                        $("#acc").addClass("red");

                        $("#pen").removeClass("red");
                        $("#adm").removeClass("red");
                        $("#enr").removeClass("red");
                    }
                    else if(data.status==="Error-After-Enrol"){
                        alert("Status cant be change once Enrol.")
                    }
                });
            });

            $('#adm').click(function () {
                //alert('Admission Offered');
                var url = "{{route('change-application-status',$singleDetail->id)}}";
                $.post(url,{
                    status   :  "Admission Offered",
                    _token   :  "{{csrf_token()}}"
                },function (data) {
                    if(data.status==="success"){
                        $("#enr").hide();
                        $(".enr1").show();

                        alert('Status Changed To Admission Offered')
                        $("#sta").html("Status: Admission Offered");
                        $("#adm").addClass("red");

                        $("#pen").removeClass("red");
                        $("#acc").removeClass("red");
                        $("#enr").removeClass("red");
                    }
                    else if(data.status==="error"){
                        alert("Status cant be Directly change to Admission Offered.")
                    }
                    else if(data.status==="Error-After-Enrol"){
                        alert("Status cant be change once Enrol.")
                    }
                });
            });

            $('#enr').click(function () {
                var url = "{{route('change-application-status',$singleDetail->id)}}";
                $.post(url,{
                    status  :   "Enrol",
                    _token  :   "{{csrf_token()}}"
                },function (data) {
                    if(data.status==="success"){
                        alert('Status Change to Enrol')
                        $("#sta").html("Status: Enrol");
                        $("#enr").addClass("red");

                        $("#pen").removeClass("red");
                        $("#acc").removeClass("red");
                        $("#adm").removeClass("red");
                    }
                    else if(data.status==="error"){
                        alert("Status cant be Directly change to Enol.")
                    }
                });
            });*/

        });

    </script>
@endsection
