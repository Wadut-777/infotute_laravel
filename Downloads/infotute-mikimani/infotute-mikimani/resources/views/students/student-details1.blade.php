@extends('layouts.UI.master')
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
                                @include('students.side_profile_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="card">

                        <div class="row border-top p-4">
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
                            @if($write)
                                <label class="custom-switch" style="margin-left:87%">
                                    <span class="custom-switch-description">Edit Data </span> &nbsp;
                                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input enableEdit">
                                    <span class="custom-switch-indicator"></span>
                                </label>
                            @endif
                            <div class="col-md-12 card-body">
                                <h2 style="font-weight: 400; color: #467fcf;">Academic Details</h2>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <span class="text-nowrap" style="font-weight: bold">Roll No :</span>
                                            </div>
                                            <div class="col-md-9">
                                                <span>{{$studentDetails['id_no']}}</span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <span class="text-nowrap" style="font-weight: bold">Class :</span>
                                            </div>
                                            <div class="col-md-9">
                                                <span>{{$studentAcademic['class_name']}} ({{$studentAcademic['class_code']}})</span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <span class="text-nowrap" style="font-weight: bold">Section :</span>
                                            </div>
                                            <div class="col-md-9">
                                                <span>{{$studentAcademic['section_name']}} ({{$studentAcademic['section_code']}})</span>
                                                @role('super_admin')
                                                    <select name="section" id="section" class="form-control select2 changeStudentSection" style="width: 100%">
                                                        <option value="0" selected disabled hidden>--Select--</option>
                                                        @foreach($allSectionOfClass as $singleSection)
                                                            <option @if($singleSection->name==$sectionName->name) selected @endif value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                                        @endforeach
                                                    </select>
                                                @endrole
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
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($studentAcademic['specialization_name']<>null)
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <span style="font-weight: bold">Specialization :</span>
                                                </div>
                                                <div class="col-md-9">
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
                                            <div class="col-md-10">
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
                                            <div class="col-md-10">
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
                                            <div class="col-md-2" style="margin-top:3%;">
                                                <span class="text-nowrap" style="font-weight: bold">RFID : </span>
                                            </div>
                                            <div class="col-md-10">
                                                <input class="field-disabled clsEnable form-control rfidCls" type="text" value="{{$studentDetails['rfid']}}" data-user="student" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span class="text-nowrap" style="font-weight: bold;">Parent UserName : </span>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="text-nowrap">{{$studentParent->user_name}}</span>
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

            <!-- End Footer-->
        </div>
    </div>
@endsection
@section('custom-script')
    @include('rfid.rfid-update-js')
    <script>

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
            $("#section").change(function(){
                if($("#section").val()!=0){
                    var r   =   confirm("This will change Student's Section. Do you want to do change it.");
                    if (r == true) {
                        var url     =   "{{route('change-student-section')}}";
                        $.post(url, {
                                student_id      :   "{{$singleDetail->id}}",
                                section_id      :   $("#section").val(),
                                _token          :   "{{csrf_token()}}"
                            },
                            function (data) {
                                if (data.status === "success") {
                                    alert('Section Changed')
                                    location.reload();
                                }
                                else if(data.status==="error"){
                                     alert(data.message);
                                }
                                else{}
                            });
                    }
                }
            });

            $('.changeFileUpload').on('change',function() {
                fieldID =   $(this).data('fieldid');
                console.log(fieldID)
                var postData=new FormData();
                postData.append('field_value',this.files[0]);
                postData.append('type',"file");
                postData.append('student_id',"{{$singleDetail->id}}");
                postData.append('field_id',fieldID);
                /*$.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });*/
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    method      :   "PUT",
                    url         :   "{{route('field-value-update-student-file')}}",
                    dataType    :   "json",
                    // enctype     : 'multipart/form-data',
                    contentType: false,
                    processData: false,
                    data        :   postData,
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
                        var myData  =   response;
                        if (myData.status=="success") {
                            console.log("successfully");
                            console.log(myData.message);
                        }
                        else {
                            console.log(myData.message);
                        }

                    },
                    error: function () {
                        console.log("error");
                    }
                })

            });
        });
    </script>
@endsection
