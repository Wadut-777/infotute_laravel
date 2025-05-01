@extends('layouts.UI.master')
@section('title')
    Pre-Admission Details
@endsection
@section('custom-css')
    <style>
        .red {
            color: red;
        }
        .enr {

        }
        .enr1 {
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Pre Admission Details</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Application Status</span>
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


                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-4">
                            <span class="card-title">Applicant Details</span>
                        </div>
                        <div class="col-md-4">
                            <span>Application No : <span style="font-weight: bold">{{$singleDetail->pre_admission_no}}</span></span>
                        </div>
                        <div class="col-md-4">
                            <label class="custom-switch float-right">
                                <span class="custom-switch-description">Edit Data </span>
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input enableEdit">
                                <span class="custom-switch-indicator"></span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <span>
                                <b>Course(s) Applied : </b>
                                @foreach($myAdm as $adm)
                                    <span class="badge badge-pill badge-secondary">{{$adm}}</span>
                                @endforeach
                            </span>
                        </div>
                        <div class="col-md-4">
                            <span>Enrolled:
                                @if($singleDetail->section_id<>null)
                                    @foreach($acaSections as $sinSec)
                                        @if($sinSec->secId==$singleDetail->section_id)
                                            <span style="font-weight: bold">{{$sinSec->secName}}[ {{$sinSec->acaCode}} ]</span>
                                        @endif
                                    @endforeach
                                @endif</span>
                        </div>
                        <div class="col-md-4">
                            <span>Points Secured : <span style="font-weight: bold">{{$singleDetail->points_secured}}</span></span>
                        </div>
                    </div>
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
                                                                <input class="form-control field-disabled clsEnable" type="date"
                                                                       data-group-id="{{ $df->id }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$singleDetails->value}}" disabled>
                                                            @elseif($singleDetails->rule_type=="email")
                                                                <input class="form-control  field-disabled clsEnable" type="email"
                                                                       data-group-id="{{ $df->id }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$singleDetails->value}}" disabled>
                                                            @elseif($singleDetails->rule_type=="number")
                                                                <input class="form-control field-disabled clsEnable onlyNumeric" type="text"
                                                                       data-group-id="{{ $df->id }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$singleDetails->value}}" disabled>
                                                            @elseif(($singleDetails->ftype=="textarea"))
                                                                <textarea class="form-control field-disabled clsEnable" data-group-id="{{ $df->id }}"
                                                                          onclick="fieldOnClickFunction (this)"
                                                                          onblur="fieldOnBlurFunction(this)" rows="2" style="width: 100%" disabled>{{$singleDetails->value}}</textarea>
                                                            @elseif(($singleDetails->ftype=="file"))
                                                                <img src="{{\Illuminate\Support\Facades\URL::asset('/storage/pre-admission/photos/'.$singleDetails->value)}}" alt="" width="200" height="200">
                                                            @elseif($singleDetails->ftype=="text")
                                                                <input class="form-control field-disabled clsEnable" type="text"
                                                                       data-group-id="{{ $df->id }}"
                                                                       onclick="fieldOnClickFunction (this)"
                                                                       onblur="fieldOnBlurFunction(this)"
                                                                       value="{{$singleDetails->value}}" disabled>
                                                            @else

                                                            @endif
                                                            @php
                                                                $count=1;
                                                            @endphp
                                                        @elseif(($singleDetails->foid!=null)&&($df->dynamic_group_id == $dg->id))

                                                            @if(($singleDetails->ftype=="radio"))
                                                                @foreach($options as $fo)
                                                                    @if(($df->id==$fo->dynamic_field_id))
                                                                        @if($singleDetails->foid==$fo->id)
                                                                            <label>
                                                                                <input type="radio" checked  name="{{$df->id}}" class="radio-check-verify field-disabled clsEnable" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled>{{$fo->option_name}}</label>
                                                                        @else
                                                                            <label>
                                                                                <input type="radio" name="{{$df->id}}" class="radio-check-verify field-disabled clsEnable" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled>{{$fo->option_name}}</label>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $count=1;
                                                                @endphp
                                                            @elseif($singleDetails->ftype=="select")
                                                                <select class="form-control field-disabled clsEnable" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')" disabled>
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
                                                                                        <label>
                                                                                            <input type="checkbox" checked  name="{{$df->id}}" class="form-control  radio-check-verify field-disabled clsEnable" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                                            <span>{{$fo->option_name}}</span>
                                                                                        </label>
                                                                                        @php
                                                                                            $flag=1;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                        @if(($flag == 0)&&($df->id==$fo->dynamic_field_id))
                                                                            <label>
                                                                                <input type="checkbox" name="{{$df->id}}" class="form-control radio-check-verify field-disabled clsEnable" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                                <span>{{$fo->option_name}}</span>
                                                                            </label>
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
                                                <br>
                                            @endif
                                        @endforeach

                                        @if($count == 0)
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <b>{{$df->label_name}}</b>
                                                </div>
                                                <div class="col-md-9">
                                                    @if($df->ftype=="text")
                                                        @if($df->rule_type=="date")
                                                            <input class="form-control field-disabled clsEnable" type="date"
                                                                   data-group-id="{{ $df->id }}"
                                                                   onclick="fieldOnClickFunction(this)"
                                                                   onblur="fieldOnBlurFunction(this)"
                                                                   value="" disabled>
                                                        @elseif($df->rule_type=="number")
                                                            <input class="form-control field-disabled clsEnable" type="number"
                                                                   data-group-id="{{ $df->id }}"
                                                                   onclick="fieldOnClickFunction(this)"
                                                                   onblur="fieldOnBlurFunction(this)"
                                                                   value="" disabled>
                                                        @elseif($df->rule_type=="email")
                                                            <input class="form-control field-disabled clsEnable" type="email"
                                                                   data-group-id="{{ $df->id }}"
                                                                   onclick="fieldOnClickFunction(this)"
                                                                   onblur="fieldOnBlurFunction(this)"
                                                                   value="" disabled>
                                                        @elseif($df->rule_type=="password")
                                                            <input class="form-control field-disabled clsEnable" type="password"
                                                                   data-group-id="{{ $df->id }}"
                                                                   onclick="fieldOnClickFunction(this)"
                                                                   onblur="fieldOnBlurFunction(this)"
                                                                   value="" disabled>
                                                        @elseif($df->rule_type=="text")
                                                            <input class="form-control field-disabled clsEnable" type="text"
                                                                   data-group-id="{{ $df->id }}"
                                                                   onclick="fieldOnClickFunction(this)"
                                                                   onblur="fieldOnBlurFunction(this)"
                                                                   value="" disabled>
                                                        @endif
                                                    @elseif($df->ftype=='textarea')
                                                        <textarea class="form-control form-control field-disabled clsEnable" style="width:100%" rows="2" data-group-id="{{ $df->id }}"
                                                                  onclick="fieldOnClickFunction(this)"
                                                                  onblur="fieldOnBlurFunction(this)" disabled></textarea>
                                                    @elseif($df->ftype=='select')
                                                        <select class="form-control field-disabled clsEnable" id="select{{$df->id}}" name="{{$df->id}}" required onchange="changeSelectBoxOptions(this,'{{$df->id}}')" disabled>
                                                            <option value="">--Select--</option>
                                                            @foreach($options as $fo)
                                                                @if(($df->id==$fo->dynamic_field_id))
                                                                    <option value="{{$fo->id}}">{{$fo->option_name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    @elseif($df->ftype=='radio')
                                                        @foreach($options as $fo)
                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                <label>
                                                                    <input type="radio" name="{{$df->id}}" class="radio-check-verify field-disabled clsEnable" value="{{$fo->id}}" onchange="changeRadioOptions(this,'{{$df->id}}')" disabled>
                                                                    <span>{{$fo->option_name}}</span>
                                                                </label>
                                                            @endif
                                                        @endforeach
                                                    @elseif($df->ftype=='checkbox')
                                                        @foreach($options as $fo)
                                                            @if(($df->id==$fo->dynamic_field_id))
                                                                <label>
                                                                    <input type="checkbox" name="{{$df->id}}" class="radio-check-verify field-disabled clsEnable" onchange="changeCheckBoxOptions(this,'{{$df->id}}')" value="{{$fo->id}}" disabled>
                                                                    <span>{{$fo->option_name}}</span>
                                                                </label>
                                                            @endif
                                                        @endforeach
                                                    @elseif($df->ftype=='file')
                                                        <input type="file" class="form-control form-option">
                                                    @endif
                                                </div>
                                            </div>

                                        @endif

                                    @endif
                                @endforeach

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h4>Previous Academic Details</h4></div>
                <div class="card-body">
                    <div class="table-responsive " style="border-color: #f5f5f5">
                        <table class="table card-table table-vcenter text-nowrap" style="padding-left: 10px;padding-right: 10px">
                            <thead>
                            <tr>
                                <th><b>sl</b></th>
                                <th><b>Examination Passed</b></th>
                                <th ><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Board/University</b></th>
                                <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Year of Passing</b></th>
                                <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Percentage</b></th>
                                <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Institution</b></th>
                                <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Attachment</b></th>
                            </tr>
                            </thead>
                            <tbody >
                            @foreach($applicant_academic_details as $key=>$sinAca)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td scope="row">{{$sinAca->academic_name}}</td>
                                    <td style="text-align: center" >{{$sinAca->board_university}}</td>
                                    <td style="text-align: center" >{{\Carbon\Carbon::parse($sinAca->passing_year)->format('Y')}}</td>
                                    <td style="text-align: center" >{{$sinAca->percentage}}</td>
                                    <td style="text-align: center" >{{$sinAca->institute}}</td>
                                    <td style="text-align: center" >
                                        <img src="{{URL::asset('/storage/pre-admission/prev-academic/'.$sinAca->image)}}" alt="" style="height:190px;width: 300px;">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h4>Services</h4></div>
                <div class="card-body">
                    @foreach($allServices as $sinSer)
                        <label for="">
                            <input type="checkbox" @if($sinSer->selected) checked @endif disabled>
                            <span>{{$sinSer->service}}</span>
                        </label>

                    @endforeach
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h4>Extra Curriculum</h4></div>
                <div class="card-body">
                    <div class="table-responsive " style="border-color: #f5f5f5">
                        <table id="tableExtra" class="table card-table table-vcenter text-nowrap" style="padding-left: 10px;padding-right: 10px">
                            <thead>
                            <tr>
                                <th></th>
                                <th><b>Name</b></th>
                                <th><b>Description</b></th>
                                <th><b>Attachment</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($extraActivities as $key=>$sinExtra)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>
                                        <span>{{$sinExtra->activity_name}}</span>
                                    </td>
                                    <td>
                                        <textarea style="width: 100%;height: 190px" class="field-disabled" disabled>{{$sinExtra->description}}</textarea>
                                    <td>
                                        <img src="{{URL::asset('/storage/pre-admission/extra-activities/'.$sinExtra->image)}}" alt="" style="height:190px;width: 300px;">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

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
                            <h4 class="modal-title">Enroll to Section</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            Section:
                            <select class="form-control field-disabled" name="section" id="section">
                                <option value="">--Select--</option>
                                @foreach($acaSections as $sinSec)
                                    <option value="{{$sinSec->secId}}">{{$sinSec->secName}}[ {{$sinSec->acaCode}} ]</option>
                                @endforeach

                            </select>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="saveAsStudent" data-dismiss="modal">Enroll</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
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
            //$(xx).addClass('field-disabled')
        }

        function fieldOnBlurFunction(xx) {
            console.log($(xx).val())
            var fieldValue  =   $(xx).val();
            var fieldID     =   $(xx).data('group-id')
            /*$(xx).addClass('field-disabled')*/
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

        $(function () {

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
                if($("#section").val()!==""){
                    var url = "{{route('change-application-status',$singleDetail->id)}}";
                    $.post(url,{
                            status      :   "Enrol",
                            section_id  :   $("#section").val(),
                            _token      :   "{{csrf_token()}}"},
                        function (data){
                            //alert('done')
                            if(data.status==="success"){
                                alert('Status Change to Enrol');
                                location.reload();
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



        });

    </script>
@endsection
