@extends('layouts_new.master')
@section('title')
    {{$retrieveTemplate->type}} Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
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
                            <img src="{{asset("/new_UI/images/form.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">{{$retrieveTemplate->type}} Form</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
             <div class="card">
                <form id="myForm" action="{{route('save-student-template-dynamic-form')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">

                        <div class="overlay overlay-none">
                            <div class="row">
                                <div class="col-1">
                                        <img class="rounded-circle bg-info-light avatar avatar-xl" src="{{$studentDetails['photo_thumbnail']}}" alt="User Avatar">
                                    </div>
                                <div class="col-8">
                                    <h4 class="widget-user" style="font-size: 1.2vw;">{{$studentDetails['first_name']}} {{$studentDetails['last_name']}}</h4>
                                    <h6 class="widget-user-desc" style="font-size: 1vw;">{{$studentDetails['class_name']}} ({{$studentDetails['section_name']}})</h6>
                                </div>
                            </div>
                        </div>

                        @if(count($details)>0)
                            @php
                                $url =    route('template-get');
                                $domain =   $_SERVER['REQUEST_SCHEME']."://".$_SERVER['SERVER_NAME']."/api/";
                                $width  =   $retrieveTemplate->width  ;
                                $height  =   $retrieveTemplate->height;
                                $combine    =   "?url=".$domain."&temp_type=student&temp_id=$temp_id&user_id=$user_id_hash&width=$width&height=$height"
                            @endphp
                        <div class="row" align="center">
                                <a href="{{route('single-template')}}{{$combine}}" class="btn btn-sm" target="_blank" style="background-color: green; color: white; width: 10%; margin-left: 50%">Generate</a>
                        </div>
                            @php $write    =   true; @endphp
                            <div class="col-12 mb-4">
                                <div class="box-controls pull-right">
                                    <label class="switch switch-border switch-success mt-2 p-1">
                                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                        <span class="switch-indicator"></span>
                                        <span class="switch-description"></span>
                                    </label>
                                    <span class="margin-adjustment me-1">Edit Data</span>
                                </div>
                            </div>
                            @include('dynamic_fields.dynamic_field_data_display')
                        @else
                            @include('dynamic_fields.dynamic_field_form')
                        @endif

                    </div>
                    @if(count($details)==0)
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-primary" id="btnsave" onclick="return confirm('Do you want to submit?')">Submit</button>
                                <input type="hidden" name="unique_id" value="{{$unique_id}}">
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script>

        function changeSelectBoxOptions(xx,dfid,prevVal){
            let prevUndefined   =   true;
            if (prevVal){
                //console.log(prevVal);
                prevUndefined   =   false;
            }
            else {
                //console.log('not');
                prevUndefined   =   true;
            }
            let myVal   =   $(xx).val();
            if (prevVal!==myVal) {
                //console.log(prevUndefined);
                let abiDoIt =   false;
                if ((!prevUndefined)){
                    abiDoIt =   true;
                }
                if ((prevUndefined)&&(myVal!=="")){
                    abiDoIt =   true;
                }
                if (abiDoIt){
                    //console.log(myVal,dfid);
                    var url = "{{route('change-select-box-option-student')}}";
                    $.post(url, {
                            dynamicFieldID: dfid,
                            fieldOption: myVal,
                            studentID: '{{$user_id}}',
                            _token: "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status == "'success") {
                                alert(data.message);
                                //console.log(data.message);
                            } else {
                                //console.log(data.message);
                                alert(data.message)
                            }
                        });
                }
            }
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-check-box-option-student')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    studentID           :   '{{$user_id}}',
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {

                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-radio-option-student')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    studentID           :   '{{$user_id}}',
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {
                    if(data.status==="success"){
                        alert('success')
                    }
                });
        }

        function fieldOnClickFunction(xx,label_name) {
            $(xx).addClass('group-name-disabled')
        }

        function fieldOnBlurFunction(xx,label_name) {
            if ($(xx).val()!=""){
                var fieldValue      =   $(xx).val();
                var fieldID         =   $(xx).data('group-id')
                $(xx).addClass('group-name-disabled')
                $.ajax({
                    method      :   "PUT",
                    url         :   "{{route('field-value-update-student')}}",
                    dataType    :   "json",
                    data        :   {
                        student_id      :   "{{$user_id}}",
                        field_id        :   fieldID,
                        field_value     :   fieldValue,
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successfully");
                        console.log(response);
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html(label_name+" Update Successfull");
                        $("#message").fadeOut(3000);
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }
        }

        $(document).ready(function(){

        });

    </script>
@endsection
