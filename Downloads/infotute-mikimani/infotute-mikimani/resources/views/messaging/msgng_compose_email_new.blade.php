@extends('layouts_new.master')
@section('title')
    Compose Email
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-auto">
                    <h4 class="page-title">Compose Email</h4>
                </div>
                <div class="col-auto">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Compose Email</li>
                        </ol>
                    </nav>
                </div>
            </div>

            @include('messaging.msg_usage_new')

            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12">
                    <div class="card">
                        @include('messaging.msg_side_menu_new')
                    </div>
                </div>
                <div class="col-lg-9 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Compose new email</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{route("send-email")}}" method="post" enctype="multipart/form-data">
                                @csrf

                                @include('messaging.publish_new')

                                <div class="form-group">
                                    <div class="row align-items-center">
                                        <label class="col-sm-2">Custom email</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="custom_emails">
                                            <span style="font-size: 10px;font-style: italic;"> Please provide comma ( , ) for multiple emails.
                                                Ex :- sample1@gmail.com, sample2@gmail.com</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-sm-2"><span style="color: #FF0000">*</span> Subject</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="subject" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-sm-2"><span style="color: #FF0000">*</span> Message</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" name="message" rows="2" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-2">
                                        <div class="form-group">
                                            <label class="form-label"> Attachment </label>
                                        </div>
                                    </div>
                                    <div class="col-10">
                                        <div class="form-group">
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="file" id="formFile">
                                                <span class="input-group-text bg-success text-white">Browser</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-primary btn-space" onclick="confirm('Do you want to send?')"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    @include('messaging.publish_js')
    {{--<script>
        $(function () {

            $('.classSectionStudents').change(function () {
                $('#students').empty();
                let classes =   $(this).val();
                //console.log(classes);
                axios({
                    method  : 'get',
                    url     : '{{route("retrieve-classes-students")}}',
                    params  : {
                        classes  :  classes,
                    },
                })
                    .then(function (response) {
                        $.each(response.data.students, function (index, obj) {
                            $('#students').append('<option value="' + obj.id + '">' + obj.first_name +' '+obj.last_name+'</option>');
                        });
                    })
                    .catch(function (error) {
                    });
            });

            $('.checkAll').change(function () {
                let myCheckType =   $(this).val();
                console.log(myCheckType);
                if ($(this).prop('checked')) {
                    if (myCheckType == "staffs") {
                        $('#staffs option').each(function() {
                            $(this).prop('selected',true).trigger('change');
                        });
                    } else if (myCheckType == "teachers") {
                        $('#teachers option').each(function() {
                            $(this).prop('selected',true).trigger('change');
                        });
                    } else if (myCheckType == "students") {
                        $('#students option').each(function() {
                            $(this).prop('selected',true).trigger('change');
                        });
                    } else {
                    }
                }
                else{
                    if (myCheckType == "staffs") {
                        $('#staffs option').each(function() {
                            $(this).prop('selected',false).trigger('change');
                        });
                    } else if (myCheckType == "teachers") {
                        $('#teachers option').each(function() {
                            $(this).prop('selected', false).trigger('change');
                        });
                    } else if (myCheckType == "students") {
                        $('#students option').each(function() {
                            $(this).prop('selected', false).trigger('change');
                        });
                    } else {
                    }
                }
            });

            let count = 0;
            $('.myPublishType').change(function () {
                let myPubType   =   $('input[type=radio][name=pub_type]:checked').val();
                console.log(myPubType);
                if (myPubType!=="all") {
                    let myPubTo = $(this).val();
                    if ($(this).prop('checked')) {
                        if (myPubTo == "staffs") {
                            $('#divStaff').prop('hidden', false);
                        } else if (myPubTo == "teachers") {
                            $('#divTeacher').prop('hidden', false);
                        } else if (myPubTo == "students" || myPubTo == "parents") {
                            $('#divStudent').prop('hidden', false);
                            count++;
                        } else {
                        }
                    } else {
                        if (myPubTo == "staffs") {
                            $('#divStaff').prop('hidden', true);
                        } else if (myPubTo == "teachers") {
                            $('#divTeacher').prop('hidden', true);
                        } else if (myPubTo == "students" || myPubTo == "parents") {
                            count--;
                            if (count==0) {
                                $('#divStudent').prop('hidden', true);
                            }
                        } else {
                        }
                    }
                }
            });

            $('input[type=radio][name=pub_type]').change(function() {
                $('#divDepartment').prop('hidden',true);
                $('#divSpecialization').prop('hidden',true);
                $('#divCourse').prop('hidden',true);
                $('#divClassSection').prop('hidden',true);

                $('.myPublishType').prop( "checked", false);

                if (this.value == "departments") {
                    $('#divDepartment').prop('hidden',false);
                }
                else if (this.value == "courses") {
                    $('#divCourse').prop('hidden',false);
                }
                else if (this.value == "specializations") {
                    $('#divSpecialization').prop('hidden',false);
                }
                else if (this.value == "class_sections") {
                    $('#divClassSection').prop('hidden',false);
                }
                else if (this.value == "all") {
                    $('#divStaff').prop('hidden', true);
                    $('#divTeacher').prop('hidden', true);
                    $('#divStudent').prop('hidden', true);
                }
                else {
                    alert("other");
                }
            });
        })
    </script>--}}
@endsection


