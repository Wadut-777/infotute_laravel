@extends('layouts_new.master')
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
        .timeline:before, .timeline:after {
            content: " ";
            display: none;
        }
        .timeline {
            width: 100%;
            height: 40px;
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
        }

        .timeline .events {
            position: relative;
            background-color: #606060;
            height: 2px;
            width: 100%;
            border-radius: 4px;
            margin: 1em 0;
        }

        .timeline .events ol {
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .timeline .events ul {
            list-style: none;
        }

        .timeline .events ul li {
            display: inline-block;
            width: 24.65%;
            margin: 0;
            padding: 0;
        }

        .timeline .events ul li a {
            font-family: 'Arapey', sans-serif;
            font-style: italic;
            font-size: 15px;
           /* color: #606060;*/
            text-decoration: none;
            position: relative;
            top: -32px;
        }

        .timeline .events ul li a:after {
            content: '';
            position: absolute;
            bottom: -25px;
            left: 50%;
            right: auto;
            height: 20px;
            width: 20px;
            border-radius: 50%;
            border: 3px solid #606060;
            background-color: #fff;
            transition: 0.3s ease;
            transform: translateX(-50%);
        }

        .timeline .events ul li a:hover::after {
            background-color: #194693;
            border-color: #194693;
        }

        .timeline .events ul li a.selected:after {
            background-color: #4fce2d;
            border-color: #194693;
        }

        .events-content {
            width: 100%;
            height: 100px;
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: left;
        }

        .events-content li {
            display: none;
            list-style: none;
        }

        .events-content li.selected {
            display: initial;
        }

        .events-content li h2 {
            font-family: 'Frank Ruhl Libre', serif;
            font-weight: 500;
            color: #919191;
            font-size: 2.5em;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Pre Admission Details</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("pre-admission-form")}}">Pre Admission</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Profile</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Pre Admission Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Application Status</span>
                </div>
                <div class="card-body">
                    <div style="padding-left: 10px">
                        <div class="tabbable">
                        <div class="timeline">
                            <div class="events">
                                <ol>
                                    <ul>
                                        <li>
                                            <a @if($singleDetail->status==="Pending")  class="selected red check pen" @else class="check pen" @endif>Pending</a>
                                        </li>
                                        <li>
                                            <a @if($singleDetail->status==="Accepted")  class="selected red check acc" @else class="check acc" @endif>Accepted</a>
                                        </li>
                                        <li>
                                            <a @if($singleDetail->status==="Admission Offered")  class="selected red check adm" @else class="check adm" @endif>Admission Offered</a>
                                        </li>
                                        <li>
                                            @if($invoices_tot<>0)
                                                @if($invoices_tot_paid==$invoices_tot)
                                                    @if($singleDetail->status==="Enrol")
                                                        <a class="selected red enr">Enrol</a>
                                                    @else
                                                        <a class="enrollNo enr" @if($singleDetail->status==="Admission Offered") hidden @endif>Enrol</a>
                                                        <a class="enrollYes enr" @if($singleDetail->status==="Admission Offered") @else hidden @endif data-bs-toggle="modal" data-bs-target="#myModal">Enrol</a>
                                                    @endif
                                                @else
                                                @endif
                                            @else
                                                @if($singleDetail->status==="Enrol")
                                                    <a class="selected red enr">Enrol</a>
                                                @else
                                                    <a class="enrollNo enr" @if($singleDetail->status==="Admission Offered") hidden @endif>Enrol</a>
                                                    <a class="enrollYes enr" @if($singleDetail->status==="Admission Offered") @else hidden @endif data-bs-toggle="modal" data-bs-target="#myModal">Enrol</a>
                                                @endif
                                            @endif

                                        </li>
                                        <li>
                                            @if($invoices_tot<>0)
                                                @if($invoices_tot_paid==$invoices_tot)
                                                    <span>Fees Paid Rs.{{$invoices_tot_paid}}</span>
                                                @else
                                                    <span>Fees Paid Rs.{{$invoices_tot_paid}} / Rs.{{$invoices_tot}}</span>
                                                @endif
                                            @else

                                            @endif
                                        </li>
                                    </ul>
                                </ol>
                            </div>
                        </div>
                        </div>
                        {{--<div class="tabbable">
--}}{{--                            @if($singleDetail->status==="Pending")--}}{{--
                                <span @if($singleDetail->status==="Pending") class="red check pen" @else class="check pen" @endif>Pending</span> >
                            --}}{{--@else
                                <span class="check pen">Pending</span> >
                            @endif--}}{{--

--}}{{--                            @if($singleDetail->status==="Accepted")--}}{{--
                                <span @if($singleDetail->status==="Accepted") class="red check acc" @else class="check acc" @endif>Accepted</span> >
                            --}}{{--@else
                                <span class="check acc">Accepted</span> >
                            @endif--}}{{--

--}}{{--                            @if($singleDetail->status==="Admission Offered")--}}{{--
                                <span @if($singleDetail->status==="Admission Offered") class="red check adm" @else class="check adm" @endif>Admission Offered</span> >
                            --}}{{--@else
                                <span class="check adm">Admission Offered</span> >
                            @endif--}}{{--

                            @if($singleDetail->status==="Enrol")
                                <span class="red enr">Enrol</span>
                            @else
--}}{{--                                @if($singleDetail->status==="Admission Offered")--}}{{--
                                    <span class="enrollNo enr" @if($singleDetail->status==="Admission Offered") hidden @endif>Enrol</span>
                                    <span class="enrollYes enr" @if($singleDetail->status==="Admission Offered") @else hidden @endif data-toggle="modal" data-target="#myModal">Enrol</span>
--}}{{--                                @else--}}{{--
--}}{{--                                    <span class="check enrollNo enr">Enrol</span>--}}{{--
--}}{{--                                    <span class="check enrollYes enr" hidden data-toggle="modal" data-target="#myModal">Enrol</span>--}}{{--
--}}{{--                                @endif--}}{{--
                            @endif


                        </div>--}}
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-header">
                    <div class="row">
                        <div class="col-md-4">
                            <span class="">Applicant Details</span>
                        </div>
                        <div class="col-md-4">
                            <span>Application No : <span style="font-weight: bold">{{$singleDetail->pre_admission_no}}</span></span>
                        </div>
                        @php $write    =   false; @endphp
                        @can('pre-admission-details-write')
                            @if(!in_array('pre-admission-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                @php $write    =   true; @endphp
                            @else
                                @php $write    =   false; @endphp
                            @endif
                        @else
                            @php $write    =   false; @endphp
                        @endcan
                        @if($write)
                            <div class="col-md-4">
                                <div class="box-controls pull-right">
                                    <label class="switch switch-border switch-success mt-2 p-1">
                                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                        <span class="switch-indicator"></span>
                                        <span class="switch-description"></span>
                                    </label>
                                    <span class="margin-adjustment me-1">Edit Data</span>
                                </div>
                            </div>
                        @endif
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


                        @include('dynamic_fields.dynamic_field_data_display')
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

                            <input id="ser{{$sinSer->id}}" type="checkbox" @if($sinSer->selected) checked @endif disabled>
                        <label for="ser{{$sinSer->id}}">
                            {{$sinSer->service}}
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
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Enroll to Section (Class)</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="section">
                                    Section
                                </label>
                                <select class="form-control select2" name="section" id="section">
                                    <option value="" hidden disabled selected>--Select--</option>
                                    @foreach($acaSections as $sinSec)
                                        <option value="{{$sinSec->secId}}">{{$sinSec->secName}} [{{$sinSec->acaName}}]</option>
                                    @endforeach

                                </select>
                            </div>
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
                        else if(data.status==="fail"){
                            alert(data.message)
                        }
                        else{
                            console.log('else')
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
                            else{
                                alert(data.message);
                            }
                        });
                }
            });



        });

    </script>
@endsection
