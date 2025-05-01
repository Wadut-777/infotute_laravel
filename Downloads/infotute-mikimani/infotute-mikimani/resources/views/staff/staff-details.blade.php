@extends('layouts.UI.master')
@section('title')
    Staff Details
@endsection
@section('custom-css')
    <style>
        .red {
            color: red;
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
                <h4 class="page-title">Profile</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Staff</a></li>
                    <li class="breadcrumb-item"><a href="#">Applications</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('staff.side_profile_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="card" style="height: 97%">
                        @php $write    =   false; @endphp
                        @can('staff-details-write')
                            @if(!in_array('staff-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                @php $write    =   true; @endphp
                            @else
                                @php $write    =   false; @endphp
                            @endif
                        @else
                            @php $write    =   false; @endphp
                        @endcan
                        <div class="row border-top p-4">
                            <div class="col-md-6">
                                <span style="font-weight: bold">RFID : </span>
                                @if($write)
                                    <input class="field-disabled clsEnable form-control rfidCls" type="text" value="{{$staffDetails['rfid']}}" data-user="staff" disabled>
                                @else
                                    <span>{{$staffDetails['rfid']}}</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if($write)
                                    <label class="custom-switch" style="margin-left:70%">
                                        <span class="custom-switch-description">Edit Data </span> &nbsp;
                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input enableEdit">
                                        <span class="custom-switch-indicator"></span>
                                    </label>
                                @endif
                            </div>





                            @include('dynamic_fields.dynamic_field_data_display')

                        </div>
                    </div>
                </div>
            </div>

            <!-- End Footer-->
        </div>
    </div>
@endsection

@section('custom-script')
    @include('rfid.rfid-update-js')
    <script>

        function changeSelectBoxOptions(xx,dfid){
            if($(xx).val()!=""){
                console.log($(xx).val());
                console.log(dfid);
                var url     =   "{{route('change-select-box-option-user')}}";
                $.post(url,{
                        dynamicFieldID  :   dfid,
                        fieldOption     :   $(xx).val(),
                        userID          :   '{{$singleDetail->id}}',
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-check-box-option-user')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    userID           :   '{{$singleDetail->id}}',
                    _token              :   "{{csrf_token()}}"
                },
                function (data) {

                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url     =   "{{route('change-radio-option-user')}}";
            $.post(url,{
                    dynamicFieldID      :   dfid,
                    fieldOption         :   $(xx).val(),
                    userID              :   '{{$singleDetail->id}}',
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
                    url         :   "{{route('field-value-update-user')}}",
                    dataType    :   "json",
                    data        :   {
                        user_id         :   "{{$singleDetail->id}}",
                        field_id        :   fieldID,
                        field_value     :   fieldValue,
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successful");
                        console.log(response);
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html(label_name+" Update Successful");
                        $("#message").fadeOut(3000);
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }
        }

        $(function () {

        });
    </script>
@endsection
