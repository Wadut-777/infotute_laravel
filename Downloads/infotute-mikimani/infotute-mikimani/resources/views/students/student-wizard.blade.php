@extends('layouts_new.master')
@section('title')
    Student Wizard
@endsection
@section('custom-css')
    <style>
        wizard-content .wizard , .steps , ul , li {
            margin-bottom: 1% !important;
        }
    </style>
@endsection

@section('main-content')
    <div class="container-fluid">
    <section class="content">
    <div class="box">
        <div class="box-header with-border">
            <h4 class="box-title">Student Wizard</h4>
        </div>
        <!-- /.box-header -->
        <div class="box-body wizard-content">
            <form id="myForm" action="{{route('Save-New-Student')}}" class="tab-wizard wizard-circl" method="post" enctype="multipart/form-data">
                @csrf
                @php
                    $sl =0;
                @endphp
                <h6>Class Section</h6>
                <section id="section{{$sl}}">
                    <div class="row">
                        @include('deptclass.academic_header')
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="text-success form-label">RFID</label>
                                <input type="text" class="form-control" name="rfid" value="{{old('rfid')}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="admission_type" class="text-success form-label">Admission Type</label>
                                <span style="color: #FF0000">*</span>
                                <select name="admission_type" id="admission_type" class="form-control select2" required style="width: 100%">
                                    <option value="" selected hidden>Select</option>
                                    <option value="new" @if(old('admission_type')=="new") selected @endif>New</option>
                                    <option value="renewal" @if(old('admission_type')=="renewal") selected @endif>Renewal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>
                @foreach($dynamicGroup as $dgIndex=>$dg)
                    @php $sl++; @endphp
                    <h6 style="margin-bottom: 1%">{{$dg->group_name}}</h6>
                    <section id="sectionsssss{{$sl}}">
                        <div id="section{{$sl}}">
                            <div class="row" id="dgdetails{{$dg->id}}" style="margin-top: 2%">
                                @foreach($dynamicField as $dfIndex=>$df)
                                    @if($dg->id==$df->dynamic_group_id)
                                        @php $field_per_row = 3; @endphp
                                        @if($dg->field_qty<>null)
                                            @php $field_per_row = 12/$dg->field_qty; @endphp
                                        @endif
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
                                                            <input type="text" class="form-control" id="{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}" data-limit="{{$df->char_limit}}">
                                                        @elseif($df->rule_type=="number")
                                                            @php $my_field_id  =  $df->field_id;  @endphp
                                                            @php $otp_valid    =  false;  @endphp
                                                            @if($my_field_id=="parent_phone")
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
                                                            <input type="text" class="form-control my_date_picker" id="date{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" placeholder="dd-mm-yyyy" @if($required) required @endif>
                                                        @elseif($df->rule_type=="email")
                                                            <input type="email" class="form-control" id="email{{$df->id}}" name="{{$df->id}}" value="{{ old($df->id) }}" @if($required) required @endif placeholder="{{$df->label_name}}">
                                                        @else
                                                            <span style="color: #FF0000">Other</span>
                                                        @endif
                                                    @elseif($df->field_type == "textarea")
                                                        <textarea rows="2" class="form-control" name="{{$df->id}}" id="textarea{{$df->id}}" @if($required) required @endif>{{ old($df->id) }}</textarea>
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
                                    @endif
                                @endforeach
                                <div id="dg{{$dgIndex}}">

                                </div>
                                @if($dgIndex==4)
                                    <div align="right">
                                        <span class="btnNew1" onclick="btnNew()">+ New</span>
                                    </div>
                                @else
                                @endif
                                {{--<div align="right">
                                    <button type="button" onclick="sendDynamicGroup('{{$dg->id}}')" class="btn btn-primary">Save</button>
                                </div>--}}
                            </div>
                        </div>
                    </section>
                @endforeach


                {{--<!-- Step 1 -->
                <h6>Client Information</h6>
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="firstName5" class="form-label">First Name :</label>
                                <input type="text" class="form-control" id="firstName5">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lastName1" class="form-label">Last Name :</label>
                                <input type="text" class="form-control" id="lastName1">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="emailAddress1" class="form-label">Email Address :</label>
                                <input type="email" class="form-control" id="emailAddress1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phoneNumber1" class="form-label">Phone Number :</label>
                                <input type="tel" class="form-control" id="phoneNumber1">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addressline1" class="form-label">Address Line 1 :</label>
                                <input type="text" class="form-control" id="addressline1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addressline2" class="form-label">Address Line 2 :</label>
                                <input type="text" class="form-control" id="addressline2">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location3" class="form-label">Select City :</label>
                                <select class="form-select" id="location3" name="location">
                                    <option value="">Select City</option>
                                    <option value="Amsterdam">India</option>
                                    <option value="Berlin">USA</option>
                                    <option value="Frankfurt">Dubai</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date1" class="form-label">Date of Birth :</label>
                                <input type="date" class="form-control" id="date1">
                            </div>
                        </div>
                    </div>
                </section>
                <!- - Step 2 -->
                <h6>Account Setup</h6>
                <section>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="url123" class="form-label">URL :</label>
                                <input type="url" class="form-control" id="url123" placeholder="http://">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="username123" class="form-label">Username :</label>
                                <input type="text" class="form-control" id="username123">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="password123" class="form-label">Password :</label>
                                <input type="password" class="form-control" id="password123">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">User Group :</label>
                                <div class="c-inputs-stacked">
                                    <input name="group123" type="radio" id="radio_123" value="1">
                                    <label for="radio_123" class="d-block">Sales Person</label>
                                    <input name="group456" type="radio" id="radio_456" value="1">
                                    <label for="radio_456">Customer</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Communications :</label>
                                <div class="c-inputs-stacked">
                                    <input type="checkbox" id="checkbox_123">
                                    <label for="checkbox_123" class="d-block">Email</label>
                                    <input type="checkbox" id="checkbox_234">
                                    <label for="checkbox_234" class="d-block">SMS</label>
                                    <input type="checkbox" id="checkbox_345">
                                    <label for="checkbox_345" class="d-block">Phone</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Step 3 -->
                <h6>Billing Setup</h6>
                <section>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="int123" class="form-label">Cardholder Name :</label>
                                <input type="text" class="form-control" id="int123">
                            </div>
                            <div class="form-group">
                                <label for="int234" class="form-label">Card Number :</label>
                                <input type="text" class="form-control" id="int234" placeholder="" value="23124567854356">
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-4">
                                        <label for="intType1" class="form-label">Exp Month :</label>
                                        <select class="form-select" id="intType1" data-placeholder="Exp Month" name="intType1">
                                            <option value="">Select</option>
                                            <option value="01">01</option>
                                            <option value="02">02</option>
                                            <option value="03">03</option>
                                            <option value="04" selected="">04</option>
                                            <option value="05">05</option>
                                            <option value="06">06</option>
                                            <option value="07">07</option>
                                            <option value="08">08</option>
                                            <option value="09">09</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label for="intType1" class="form-label">Exp Year :</label>
                                        <select class="form-select" id="intType12" data-placeholder="Exp Year" name="intType12">
                                            <option value="">Select</option>
                                            <option value="2018">2018</option>
                                            <option value="2019">2019</option>
                                            <option value="2020">2020</option>
                                            <option value="2021" selected="">2021</option>
                                            <option value="2022">2022</option>
                                            <option value="2023">2023</option>
                                            <option value="2024">2024</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label for="intType1" class="form-label">CVV :</label>
                                        <input type="number" class="form-control" name="billing_card_cvv" placeholder="" value="450" >
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="Location1" class="form-label">Location :</label>
                                <select class="form-select" id="Location1" name="location">
                                    <option value="">Select City</option>
                                    <option value="India">India</option>
                                    <option value="USA">USA</option>
                                    <option value="Dubai">Dubai</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addressline12" class="form-label">Address Line 1 :</label>
                                <input type="text" class="form-control" id="addressline12">
                            </div>

                            <div class="form-group">
                                <label for="addressline13" class="form-label">Address Line 1 :</label>
                                <input type="text" class="form-control" id="addressline13">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Delivery Type :</label>
                                <div class="c-inputs-stacked">
                                    <input name="group1" type="radio" id="radio_1" value="1">
                                    <label for="radio_1" class="d-block">Standart Delevery</label>
                                    <input name="group1" type="radio" id="radio_2" value="1">
                                    <label for="radio_2">Fast Delevery</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Step 4 -->
                <h6>Confirmation</h6>
                <section>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="decisions1" class="form-label">Comments</label>
                                <textarea name="decisions" id="decisions1" rows="4" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <div class="c-inputs-stacked">
                                    <input type="checkbox" id="checkbox_1">
                                    <label for="checkbox_1" class="d-block">Click here to indicate that you have read and agree to the terms presented in the Terms and Conditions agreement</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>--}}
            </form>
        </div>
        <!-- /.box-body -->
    </div>
    </section>
    </div>

@endsection
@section('custom-script')
   {{-- <script  src="{{asset('new_UI/steps.js')}}"></script>--}}
    <script  src="{{asset('new_UI/assets/vendor_components/jquery-steps-master/build/jquery.steps.js')}}"></script>
    <script  src="{{asset('new_UI/assets/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js')}}"></script>
   <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
   <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script>

        function sendDynamicGroup(dgid) {
            console.log(dgid);
            $.ajax({
                method  :  "post",
                url     :  "{{route('validate-dynamic-group')}}",
                dataType:  "json",
                data: {

                    dgid           :  dgid,
                    "_token"         :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log(response);
                    if (response.status==="success"){
                        alert(response.message);
                    }
                    else{
                        alert($.each(response.error,function (k,v) {
                            v;
                        }));
                        $(xx).val('');
                    }
                },
                error: function () {
                }
            })
        }

        function btnNew(){
            console.log('aa');
            $('#dg4').append(
                '<div class="row">'+
                '<div class="col-4">'+
                '<div class="form-group">'+
                '<label for="" class="text-success form-label">Full Name</label>'+
                '<input type="text" class="form-control ">'+
                '</div>'+
                '</div>'+
                '<div class="col-4">'+
                '<div class="form-group">'+
                '<label for="" class="text-success form-label">Class</label>'+
                '<select class="form-control select2" style="width: 100%">'+
                '<option>KG-1</option>'+
                '</select>'+
                '</div>'+
                '</div>'+
                '<div class="col-4">'+
                '<div class="form-group">'+
                '<label for="" class="text-success form-label">Section</label>'+
                '<select class="form-control select2" style="width: 100%">'+
                '<option>KG-1</option>'+
                '</select>'+
                '</div>'+
                '</div>'+
                '</div>'
            );
        }

        $('.btnNew').click(function () {
            console.log('aa');
            $('#dg4').append(
            '<div class="row">'+
                '<div class="col-3">'+
                '<div class="form-group">'+
                '<label for="">Full Name</label>'+
            '<input type="text">'+
                '</div>'+
                '</div>'+
                '<div class="col-3">'+
                '<div class="form-group">'+
                '<label for="">Full Name</label>'+
            '<input type="text">'+
                '</div>'+
                '</div>'+
                '<div class="col-3">'+
                '<div class="form-group">'+
                '<label for="">Full Name</label>'+
            '<input type="text">'+
                '</div>'+
                '</div>'+
                '</div>'
            );
        });

        var form = $(".validation-wizard").show();

        $(".tab-wizard").steps({
            headerTag: "h6"
            , bodyTag: "section"
            , transitionEffect: "none"
            , titleTemplate: '<span class="step">#index#</span> #title#'
            , labels: {
                finish: "Submit"
            }
            , onStepChanging: function (event, currentIndex, newIndex) {
                console.log('aaaa');
                alert(currentIndex);

                //var x = $("#myForm").serializeArray();
                var length = document.getElementById("myForm").elements.length;
                var section =   document.getElementById('section'+currentIndex).children[0].value;
                /*$.each(x, function(i, field) {
                    $("#output").append(field.name + ":"
                        + field.value + " ");
                    console.log(i);
                    console.log(field);
                });*/
                // console.log(x);
                // console.log(length);
                console.log(section)


                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")))

            }
            , onFinished: function (event, currentIndex) {
                Swal.fire({
                    title: "Do you want to Submit?",
                    text: "",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Yes, Submit !",
                    cancelButtonText: "No !",
                    closeOnConfirm: false,
                    closeOnCancel: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $( "#myForm" ).submit();
                    } else {
                        Swal.fire("Cancelled", "You have cancelled the submit", "error");
                    }
                });

            }
        });




        $(".validation-wizard").steps({
            headerTag: "h6"
            , bodyTag: "section"
            , transitionEffect: "none"
            , titleTemplate: '<span class="step">#index#</span> #title#'
            , labels: {
                finish: "Submit"
            }
            , onStepChanging: function (event, currentIndex, newIndex) {
                console.log('aaa');
                alert(currentIndex);
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())

            }
            , onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            }
            , onFinished: function (event, currentIndex) {
                swal("Your Form Submitted!", "Sed dignissim lacinia nunc. Curabitur tortor. Pellentesque nibh. Aenean quam. In scelerisque sem at dolor. Maecenas mattis. Sed convallis tristique sem. Proin ut ligula vel nunc egestas porttitor.");
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]"
            , errorClass: "text-danger"
            , successClass: "text-success"
            , highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            }
            , unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            }
            , errorPlacement: function (error, element) {
                error.insertAfter(element)
            }
            , rules: {
                email: {
                    email: !0
                }
            }
        })
    </script>

@endsection


