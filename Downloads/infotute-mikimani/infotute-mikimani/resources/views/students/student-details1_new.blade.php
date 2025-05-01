@extends('layouts_new.master')
@section('title')
    Student Details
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
        [type="radio"]:disabled:checked + label:after {
            background-color: blue;
            border-color: #8273ba6b;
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
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>


                <div class="col-xl-9 mt-2">


                    @php $write    =   false; @endphp
                    @can('student-details-write')
                        @if(!in_array('student-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            @php $write    =   true; @endphp
                        @else
                            @php $write    =   false; @endphp
                        @endif
                    @else
                        @php $write    =   false; @endphp
                    @endcan

                    @include('students.student-details1_topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="tab-content">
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
                                <br><div class="box-body">
                                        <div class="col-md-12">
                                            <h4 style="font-weight: 450; background-color: #E3F2FD; padding: 1%;">Academic Details</h4>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <span class="text-nowrap" style="font-weight: bold">Roll No :</span>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <span>{{$studentDetails['id_no']}}</span>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-md-3">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <span class="text-nowrap" style="font-weight: bold">Class :</span>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <span>{{$studentDetails['class_name']}} {{--({{$studentDetails['class_code']}})--}}</span>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-md-3">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <span class="text-nowrap" style="font-weight: bold">Section :</span>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <span>{{$studentDetails['section_name']}} ({{$studentDetails['class_section']}})</span>
                                                            @can('student-section-change')
                                                                @if(!in_array('student-section-change', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <select name="section" id="sectionChange" class="form-control select2 field-disabled clsEnable" style="width: 100%" disabled>
                                                                        <option value="0" selected disabled hidden>--Select--</option>
                                                                        @foreach($allSectionOfClass as $singleSection)
                                                                            <option @if($singleSection->code==$sectionName->code) selected @endif value="{{$singleSection->id}}">{{$singleSection->code}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <span class="text-nowrap" style="font-weight: bold">Admission Type :</span>
                                                        </div>
                                                        <div class="col-md-7">
                                                            <span style="margin-left: 20%">{{$std_sess_details->admission_type}}</span>
                                                            @can('student-section-change')
                                                                @if(!in_array('student-section-change', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <select name="admission_type" id="admission_type" class="form-control select2 field-disabled clsEnable" style="width: 100%" disabled>
                                                                        <option value="0" selected disabled hidden>--Select--</option>
                                                                            <option @if($std_sess_details->admission_type=="renewal") selected @endif value="renewal">Renewal</option>
                                                                            <option @if($std_sess_details->admission_type=="new") selected @endif value="new">New</option>
                                                                    </select>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </div>
                                                @if($studentAcademic['course_name']<>null)
                                                    <div class="col-md-4">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <span style="font-weight: bold">Course :</span>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <span>{{$studentAcademic['course_name']}} ({{$studentAcademic['course_code']}})</span>
                                                                {{--@role('super_admin')
                                                                <select name="section" id="section" class="form-control select2 changeStudentSection" style="width: 100%">
                                                                    <option value="0" selected disabled hidden>--Select--</option>
                                                                    @foreach($allSectionOfClass as $singleSection)
                                                                        <option @if($singleSection->name==$sectionName->name) selected @endif value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                @endrole--}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($studentAcademic['specialization_name']<>null)
                                                    <div class="col-md-4">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <span style="font-weight: bold">Specialization :</span>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <span>{{$studentAcademic['specialization_name']}} ({{$studentAcademic['specialization_code']}})</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($studentAcademic['department_name']<>null)
                                                    <div class="col-md-4">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <span style="font-weight: bold">Department :</span>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <span>{{$studentAcademic['department_name']}} ({{$studentAcademic['department_code']}})</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-2" style="margin-top:2%;">
                                                            <span class="text-nowrap" style="font-weight: bold;">Core Subjects : </span>
                                                        </div>
                                                        <div class="col-md-10" style="margin-top:2%;">
                                                <span>
                                                    <?php $i=0?>
                                                    @foreach($coreSubjects as $singleCoreSubjects)
                                                        <?php $i++ ?>
                                                        <span class="badge badge-primary">{{$singleCoreSubjects->name}}</span>
                                                        {{--@if(count($coreSubjects)<>$i)
                                                            ,
                                                        @endif--}}
                                                    @endforeach
                                                </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-2" style="margin-top:2%;">
                                                            <span class="text-nowrap" style="font-weight: bold">Elective/MIL Subjects: </span>
                                                        </div>
                                                        <div class="col-md-10" style="margin-top:2%;">
                                                <span>

                                            @foreach($allottedElectiveSubjects as $ses)
                                                        <span @if($ses->subType=="Elective") class="badge badge-info" @elseif($ses->subType=="MIL") class="badge badge-dark" @endif>{{$ses->name}} [{{$ses->subType[0]}}]</span>
                                                    @endforeach
                                        </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="row">
                                                        <div class="col-md-2" style="margin-top:6%;">
                                                            <span class="text-nowrap" style="font-weight: bold">RFID : </span>
                                                        </div>
                                                        <div class="col-md-10" style="margin-top:5%;">
                                                            <span>{{$studentDetails['rfid']}} @if($studentDetails['rfid_2']<>null) ,{{$studentDetails['rfid_2']}} @endif</span>
                                                            {{--<input class="field-disabled clsEnable form-control rfidCls txtuppercase" type="text" value="{{$studentDetails['rfid']}}" data-user="student" onblur="fieldOnBlurFunction(this)" disabled style="font-family: bold; color: blue;">--}}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-6" style="margin-top:4%;">
                                                            <span class="text-nowrap" style="font-weight: bold;">Parent UserName : </span>
                                                        </div>
                                                        <div class="col-md-6" style="margin-top:4%;">
                                                           {{-- <span class="text-nowrap">{{$studentParent->user_name}}</span>--}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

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
            $('#home_student').removeClass("active show");
            $('#profile_student').addClass("active show");
        });

        function parentFieldOnBlurFunction(xx,parentField) {
            if ($(xx).val()!=""){
                console.log($(xx).val());
                console.log(parentField);
                var url     =   "{{route('update-parent-detail')}}";
                @if($studentParent<>null)
                $.post(url,{
                        parentId    :   '{{$studentParent->id}}',
                        parentField :   parentField,
                        parentValue :   $(xx).val(),
                        _token      :   "{{csrf_token()}}"
                    },
                    function (data) {
                        if(data.status=="success"){
                            xx.style.backgroundColor = "#90EE90";
                        }
                        else{
                            alert(data.message);
                        }
                    });
                @endif
            }
        }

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
                            studentID: '{{$singleDetail->id}}',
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
                    studentID           :   '{{$singleDetail->id}}',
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
                    studentID           :   '{{$singleDetail->id}}',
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
                console.log(xx,label_name);
                var fieldValue      =   $(xx).val();
                var fieldID         =   $(xx).data('group-id')
                $(xx).addClass('group-name-disabled')
                $.ajax({
                    method      :   "PUT",
                    url         :   "{{route('field-value-update-student')}}",
                    dataType    :   "json",
                    data        :   {
                        student_id      :   "{{$singleDetail->id}}",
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
                        xx.style.backgroundColor = "#90EE90";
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
        $("input").click(function(){
            this.style.backgroundColor  =   "Red";
        })
        /*function changeFileUpload(xx,dfid){
            console.log(xx,dfid);
            /!*let prevUndefined   =   true;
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
                            studentID: '{{$singleDetail->id}}',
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
            }*!/
        }*/

        $(function () {

            $("#select-elective").change(function(){
                if ($("#select-elective").val()==0){
                    var subjectId=0;
                }
                else{
                    var subjectId=$("#select-elective").val();
                }
                var studentId   =   "{{$singleDetail->id}}";
                var url         =   "{{route('multiple-elective-subject-allocations')}}";
                $.post(url,{
                        subjectId       :   subjectId,
                        student_id      :   studentId,
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                        if (data.status === "success") {
                            $('#msg').empty();
                            $('#msg').show();
                            $('#msg').append("Limit Exceeded for: ")
                            $.each(data.not, function(key,val) {
                                if(val!=null){
                                    console.log(val);
                                    console.log("cant allocate : "+$('#'+val).text());
                                    $('#msg').append($('#'+val).text()+",")
                                }
                            });
                        }
                        else if(data.status ==="error"){
                            console.log("Already Alloted");
                        }
                    })
            });

            $("#elective").change(function(){
                console.log($("#elective").val());
                if($("#elective").val()!=0){
                    var subjectId   =   $("#elective").val();
                    var url         =   "{{route('elective-subject-allocations')}}";
                    $.post(url,{
                            subjectId       :   subjectId,
                            student_id      :   "{{$singleDetail->id}}",
                            _token          :   "{{csrf_token()}}"
                        },
                        function (data) {
                            if (data.status === "success") {
                                console.log("Alloted");
                                if($("#elective_alloted")==null){
                                    $("#elective_alloted").append(data.subject);
                                    $(".elective"+subjectId).remove();
                                    $("#elective option[value='0']").attr('selected',true);
                                }
                                else {
                                    $("#elective_alloted").append(" , "+data.subject);
                                    $(".elective"+subjectId).remove();
                                    $("#elective option[value='0']").attr('selected',true);
                                }
                            }
                            else if(data.status ==="error"){
                                console.log("Already Alloted");
                            }
                        })
                }
            });

            //retrieve section based on class
            $("#clas").change(function(){
                //alert($("#clas").val());
                var cid     =   $("#clas").val();
                var url     =   "{{route('retrieve-section')}}";
                $.get(url,{ClasId:cid},function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });

            //section save
            $("#sectionChange").change(function(){
                if($("#section").val()!=0){
                    var r   =   confirm("This will change Student's Section. Do you want to do change it.");
                    if (r == true) {
                        var url     =   "{{route('change-student-section')}}";
                        $.post(url, {
                                student_id      :   "{{$singleDetail->id}}",
                                sess_id         :   "{{$sess_id}}",
                                section_id      :   $(this).val(),
                                _token          :   "{{csrf_token()}}"
                            },
                            function (data) {
                                if (data.status === "success") {
                                    alert(data.message);
                                }
                                else{
                                    alert(data.message);
                                }
                            });
                    }
                }
            });

            $("#admission_type").change(function(){
                if($("#section").val()!=0){
                    var r   =   confirm("This will change Student's Admission Type. Do you want to do change it.");
                    if (r == true) {
                        var url     =   "{{route('change-student-admission-type')}}";
                        $.post(url, {
                                acc_std_sess_id      :   "{{$std_sess_details->id}}",
                                admission_type      :   $(this).val(),
                                _token          :   "{{csrf_token()}}"
                            },
                            function (data) {
                                if (data.status === "success") {
                                    alert(data.message);

                                }
                            });
                    }
                }
            });

            $('.changeFileUpload').on('change',function() {
                if(confirm("Do you want to submit?")) {
                    fieldID = $(this).data('fieldid');
                    console.log(fieldID)
                    var postData = new FormData();
                    postData.append('field_value', this.files[0]);
                    postData.append('type', "file");
                    postData.append('student_id', "{{$singleDetail->id}}");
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
                        url: "{{route('field-value-update-student-file')}}",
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
    </script>
@endsection

