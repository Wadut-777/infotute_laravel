@extends('layouts.UI.master')
@section('title')
    Teacher Details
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
                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                    <li class="breadcrumb-item"><a href="#">Applications</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('teachers.side_profile_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="card" style="height: 97%">

                        <div class="row border-top p-4">
                            @php $write    =   false; @endphp
                            @can('teacher-details-write')
                                @if(!in_array('teacher-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    @php $write    =   true; @endphp
                                @else
                                    @php $write    =   false; @endphp
                                @endif
                            @else
                                @php $write    =   false; @endphp
                            @endcan

                            @if($write)
                                <label class="custom-switch" style="margin-left:87%">
                                    <span class="custom-switch-description">Edit Data </span> &nbsp;
                                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input enableEdit">
                                    <span class="custom-switch-indicator"></span>
                                </label>
                            @endif



                            <div class="col-md-2">
                                <span style="font-weight: bold">RFID : </span>
                            </div>
                            <div class="col-md-5">
                                @if($write)
                                    <input class="field-disabled clsEnable form-control rfidCls" type="text" value="{{$teacherDetails['rfid']}}" data-user="teacher" disabled>
                                @else
                                    <span>{{$teacherDetails['rfid']}}</span>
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
                var url = "{{route('change-select-box-option-teacher')}}";
                $.post(url,{
                        dynamicFieldID:dfid,
                        fieldOption:$(xx).val(),
                        teacherID:"{{$singleDetail->id}}",
                        _token:"{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }

        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-check-box-option-teacher')}}";
            $.post(url,{
                    dynamicFieldID:dfid,
                    fieldOption:$(xx).val(),
                    teacherID:"{{$singleDetail->id}}",
                    _token:"{{csrf_token()}}"
                },
                function (data) {

                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-radio-option-teacher')}}";
            $.post(url,{
                    dynamicFieldID:dfid,
                    fieldOption:$(xx).val(),
                    teacherID:"{{$singleDetail->id}}",
                    _token:"{{csrf_token()}}"
                },
                function (data) {
                    //alert('done')
                    if(data.status==="success") {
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
            console.log({{$singleDetail->id}})
            console.log($(xx).data('group-id'))
            var fieldValue = $(xx).val();
            var fieldID = $(xx).data('group-id')
            $(xx).addClass('group-name-disabled')
            $.ajax({
                method: "PUT",
                url: "{{route('teacher-field-value-update')}}",
                dataType: "json",
                data: {
                    teacher_id:"{{$singleDetail->id}}",
                    field_id:fieldID,
                    field_value: fieldValue,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){

                    }
                    else{
                        alert(response.message)
                    }
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        $(function () {

        });
    </script>
@endsection

