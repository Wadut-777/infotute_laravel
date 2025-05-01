@extends('layouts_new.master')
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('teachers.side_profile_menu_new')
                </div>

                <div class="col-xl-9 mt-2">
                    @include('teachers.teacher-topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="card" >

                            <div class="row p-4">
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
                                @if(\Illuminate\Support\Facades\Auth::user()->user_type=="teacher"&&\Illuminate\Support\Facades\Auth::user()->user_id==$singleDetail->id)
                                    @php $write    =   true; @endphp
                                @endif


                                @if($write)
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
                                @endif
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <span style="font-weight: bold;">RFID : </span>
                                            @if($write)
                                                <span>{{$teacherDetails['rfid']}} @if($teacherDetails['rfid_2']<>null),{{$teacherDetails['rfid_2']}}@endif</span>
{{--                                                <input class="field-disabled clsEnable form-control rfidCls txtuppercase" type="text" value="{{$teacherDetails['rfid']}}" data-user="staff" disabled>--}}
                                            @else
                                                <span>{{$teacherDetails['rfid']}}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <span style="font-weight: bold;">Designation : </span>
                                            @foreach($details as $detail)
                                                @if($detail->label_name=="Designation")
                                                    <input class="field-disabled clsEnable form-control txtuppercase" type="text" value="{{$detail->value}}" data-user="" disabled>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <span style="font-weight: bold;">Role : </span>
                                            <input class="field-disabled clsEnable form-control txtuppercase" type="text" value="{{$type}}" data-user="" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <span style="font-weight: bold;">Class Teacher for : </span>
                                            @if($sectionss!=null)
                                                @foreach($sectionss as $section)
                                                    <span class="badge badge-pill badge-secondary" type="text" value="" data-user="" disabled>{{$section}}</span>
                                                @endforeach
                                            @else
                                                <span class="badge badge-pill badge-secondary" type="text" value="" data-user="" disabled>N/A</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <span style="font-weight: bold;">Exp in Year : </span>
                                            <input class="field-disabled clsEnable form-control" type="text" value="" data-user="" disabled>
                                        </div>
                                        <div class="col-md-6"></div>
                                    </div>
                                </div>

                                @include('dynamic_fields.dynamic_field_data_display')

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Footer-->
        </div>
        <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
    </div>
@endsection

@section('custom-script')

    @include('rfid.rfid-update-js')
    <script>
        $(function() {
            $('#home').removeClass("active show");
            $('#profile_teacher').addClass("active show");
        })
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
                        xx.style.backgroundColor = "#90EE90";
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
            $('.changeFileUpload').on('change',function() {
                if(confirm("Do you want to submit?")) {
                    fieldID = $(this).data('fieldid');
                    console.log(fieldID)
                    var postData = new FormData();
                    postData.append('field_value', this.files[0]);
                    postData.append('type', "file");
                    postData.append('teacher_id', "{{$singleDetail->id}}");
                    postData.append('field_id', fieldID);
                    postData.append('_token', $('#token').val());
                    {{--                "_token"        :   "{{ csrf_token() }}",--}}
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type: "POST",
                        url: "{{route('field-value-update-teacher-file')}}",
                        // dataType    :   "json",
                        enctype: 'multipart/form-data',
                        cache: false,
                        contentType: false,
                        processData: false,
                        /*data        :   {
                            'field_value':this.files[0],
                            'type':"file",
                            'student_id':"{{$singleDetail->id}}",
                        'field_id':fieldID,
                        // '_method':'PUT',
                        '_token': "{{ csrf_token() }}",
                    },*/
                        data: postData,
                        /*data        :   {
                            student_id      :   "{{$singleDetail->id}}",
                        field_id        :   fieldID,
                        field_value     :   this.files[0],
                        type            :   "file",
                        "_token"        :   "{{ csrf_token() }}",
                    },*/
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            var myData = response;
                            if (myData.status == "success") {
                                console.log("successfully");
                                alert(myData.message);
                                location.reload();
                                console.log(myData.message);
                            } else {
                                alert(myData.message);
                                console.log(myData.message);
                            }

                        },
                        error: function () {
                            console.log("error");
                        }
                    })
                }

            });
        });

        $("input").click(function(){
            this.style.backgroundColor  =   "Red";
        })
    </script>
@endsection

