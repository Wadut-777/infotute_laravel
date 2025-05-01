@extends('layouts_new.master')
@section('title')
    Compose Email
@endsection
@section('custom-css')
{{--<link href="{{URL::asset('new_UI/css/jquery.magicsearch.css')}}" rel="stylesheet"/>--}}
<style>
    #gif{
    display: none;
    position: fixed;
    width: 100%;
    top: 30%;
    left: 50%;
    z-index: 999;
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
                            <a href="javascript:void(0);" class="h3 author-name">Compose Email</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Messaging</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Compose Email</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            {{--@include('messaging.msg_usage_new')--}}

            <div class="row">
                <div class="col-lg-2 col-md-12 col-sm-12">
                    @include('messaging.msg_side_menu_new')
                </div>
                <img src="/new_UI/images/load.gif" id="gif" style="display: block; margin: 0 auto; width: 100px; visibility: hidden;">
                <div class="col-lg-10 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-body" style="text-align: center">
                            <div class="row" id="myDIV">
                                <div class="col-md-4">
                                    <div class="col-4 " style="margin-left: 30%">
                                        <a href="#" class="box pull-up">
                                            <button type="button" id="smss" class="btnclick btn btn-outline-primary" data-bs-toggle="tab">SMS</button>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="col-4" style="margin-left: 30%">
                                        <a href="#" class="box pull-up">
                                            <button type="button" id="mail" class="btnclick  btn btn-outline-primary" data-bs-toggle="tab">Email</button>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="col-6" style="margin-left: 30%">
                                        <a href="#" class="box pull-up">
                                            <button type="button" id="pushh" class="btnclick btn btn-outline-primary" data-bs-toggle="tab">Push Notification</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="sms_form" hidden>
                                <div class="card-header">
                                    <h3 class="card-title">Write new message</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{route("send-sms")}}" method="post" id="submitForm">
                                        @csrf
                                        @include('messaging.publish_new')
                                        {{--<div class="form-group">
                                            <div class="row align-items-center">
                                                <div class="col-sm-2">
                                                    <label><span style="color: #FF0000">*</span> Publish Type</label>
                                                </div>
                                                <div class="col-sm-10">
                                                    @if(Session::get('acc_structure')->inst_academic_department=="true")
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <label><input type="radio" class="form-check-input" name="pub_type" value="departments"><span>Departments</span></label>
                                                            </label>
                                                        </div>
                                                    @endif
                                                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <label><input type="radio" class="form-check-input" name="pub_type" value="courses"><span>Courses</span></label>
                                                            </label>
                                                        </div>
                                                    @endif
                                                    @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                                        <div class="form-check-inline">
                                                            <label class="form-check-label">
                                                                <label><input type="radio" class="form-check-input" name="pub_type" value="specializations"><span>Specializations</span></label>
                                                            </label>
                                                        </div>
                                                    @endif
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label">
                                                            <label><input type="radio" class="form-check-input" name="pub_type" value="class_sections"><span>Class-Sections</span></label>
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label">
                                                            <label><input type="radio" class="form-check-input" name="pub_type" value="all" checked><span>All</span></label>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-2">
                                                </div>
                                                <div class="col-sm-10">
                                                    @if(Session::get('acc_structure')->inst_academic_department=="true")
                                                        <div class="form-group" id="divDepartment" hidden>
                                                            <label for="" class="form-control-label">Department</label>
                                                            <select name="departments[]" id="department" class="form-control select2" multiple style="width: 100%">
                                                                @foreach($allDepartments as $dept)
                                                                    <option value="{{$dept->id}}">{{$dept->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                                                        <div class="form-group" id="divCourse" hidden>
                                                            <label for="" class="form-control-label">Course</label>
                                                            <select name="courses[]" id="course" class="form-control select2" multiple style="width: 100%">
                                                                @foreach($allCourses as $crs)
                                                                    <option value="{{$crs->id}}">{{$crs->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                    @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                                        <div class="form-group" id="divSpecialization" hidden>
                                                            <label for="" class="form-control-label">Specialization</label>
                                                            <select name="specializations[]" id="specialization" class="form-control select2" multiple style="width: 100%">
                                                                @foreach($allSpecialization as $spec)
                                                                    <option value="{{$spec->id}}">{{$spec->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                    <div class="form-group" id="divClassSection" hidden>
                                                        <label for="" class="form-control-label">Class-Section</label>
                                                        <select name="class_sections[]" id="class_section" class="form-control select2" multiple style="width: 100%">
                                                            @foreach($allClasses as $cls)
                                                                <option value="{{$cls->id}}">{{$cls->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row align-items-center">
                                                <label class="col-sm-2"><span style="color: #FF0000">*</span> Publish To</label>
                                                <div class="col-sm-10">
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label" for="check1">
                                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="students"><span>Students</span></label>
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label" for="check1">
                                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="teachers"><span>Teachers</span></label>
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label" for="check1">
                                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="parents"><span>Parents</span></label>
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label" for="check1">
                                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="staffs"><span>Staffs</span></label>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="form-group" id="custom_number">
                                            <div class="row align-items-center">
                                                <label class="col-sm-2">Custom numbers</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" name="custom_sms">
                                                    <span style="font-size: 10px;font-style: italic;"> Please provide comma ( , ) for multiple contact numbers.
                                                Ex :- 9865732159, 8965471236</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row align-items-center">
                                                <label class="col-sm-2">Template</label>
                                                <div class="col-sm-10">
                                                    <select name="sms_template" id="sms_template" class="form-control select2" style="width: 100%">
                                                        <option value="" selected disabled hidden>Select template</option>
                                                        @foreach($custom_sms_templates as $template)
                                                            <option value="{{$template->id}}" data-template="{{$template->template}}">{{$template->title}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row ">
                                                <label class="col-sm-2"><span style="color: #FF0000">*</span> Message</label>
                                                <div class="col-sm-10">
                                                    <textarea rows="3" class="form-control" name="message" id="message"></textarea>
                                                    <span id="characters" style="color: #FF0000">0</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="submit" id="sendSmsBtn" class="btn btn-primary btn-space" onclick="return confirm('Do you want to submit?')"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="mail_form" hidden>
                                <div class="card-header">
                                    <h3 class="card-title">Compose new email</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{route("send-email")}}" method="post" id="submitFormemail">
                                        @csrf
                                        @include('messaging.publish_email')
                                        <div class="form-group" id="custom_email">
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
                                                        <input class="form-control" type="file" id="formFile" name="attachment">
                                                        <span class="input-group-text bg-success text-white">Browser</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="submit" id="sendSmsBtnemail" class="btn btn-primary btn-space" {{--onclick="confirm('Do you want to send?')"--}}><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="push_notification" hidden>
                                <div class="card-header">
                                    <h3 class="card-title">New Push Message</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{route("send-sms")}}" method="post" id="submitFormpush">
                                        @csrf
                                        @include('messaging.publish_push_notification')
                                        <div class="form-group">
                                            <div class="row align-items-center">
                                                <label class="col-sm-2">Template</label>
                                                <div class="col-sm-10">
                                                    <select name="sms_template" id="sms_template_push" class="form-control select2" style="width: 100%">
                                                        <option value="" selected disabled hidden>Select template</option>
                                                        @foreach($custom_sms_templates as $template)
                                                            <option value="{{$template->id}}" data-template="{{$template->template}}">{{$template->title}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row ">
                                                <label class="col-sm-2"><span style="color: #FF0000">*</span> Message</label>
                                                <div class="col-sm-10">
                                                    <textarea rows="3" class="form-control" name="message" id="message_push"></textarea>
                                                    <span id="charactersPush" style="color: #FF0000">0</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button id="sendSmsBtnpush" type="submit" class="btn btn-primary btn-space" {{--onclick="return confirm('Do you want to submit?')"--}}><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Send</button>
                                            <input type="hidden" name="type" value="push">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    @include('messaging.publish_js')
   {{-- <script src="{{URL::asset('new_UI/js/jquery.magicsearch.js')}}"></script>--}}
    <script>
        function updateCount() {
            let cs = $(this).val().length;
            $('#characters').text(cs);
        }
        function updateCountPush() {
            let cs = $(this).val().length;
            $('#charactersPush').text(cs);
        }
        $(function (){
            $('#view').removeClass("active show");
            $('#create').addClass("active show");

            $('#message').keyup(updateCount);
            $('#message').keydown(updateCount);
            $('#message_push').keyup(updateCountPush);
            $('#message_push').keydown(updateCountPush);
        })

        $(document).ready(function(){
            $("#smss").click(function(){
                $(".mail_form").attr('hidden',true);
                $(".sms_form").attr('hidden',false);
                $(".push_notification").attr('hidden',true);
            });

            $("#mail").click(function(){
                $(".mail_form").attr('hidden',false);
                $(".sms_form").attr('hidden',true);
                $(".push_notification").attr('hidden',true);
            });
            $("#pushh").click(function(){
                $(".sms_form").attr('hidden',true);
                $(".mail_form").attr('hidden',true);
                $(".push_notification").attr('hidden',false);
            });
        });
    </script>
    <script>
        // Add active class to the current button (highlight it)
        $(document).ready(function(){
            $('.btnclick').click(function(){
                $('.btnclick').removeClass('active').addClass('inactive');
                $(this).removeClass('inactive').addClass('active');
            });

            $('#sms_template').change(function () {
                $('#message').val("");
                let template    =   $(this).find(':selected').data('template');
                // $('#message').text(template);
                $('#message').val(template);
                console.log(template);
            });

            $('#sms_template_push').change(function () {
                $('#message_push').val("");
                let template    =   $(this).find(':selected').data('template');
                // $('#message').text(template);
                $('#message_push').val(template);
                console.log(template);
            });

            $('#submitForm').submit(function (event) {
                if(confirm('Do you want to submit?')){
                    $('#sendSmsBtn').prop('disabled', true).text("Submitting");
                    $('#gif').css('visibility', 'visible');
                    return true
                }
                else{
                    event.preventDefault();
                    return  false;
                }
            });

            $('#submitFormemail').submit(function (event) {
                if(confirm('Do you want to submit?')){
                    $('#sendSmsBtnemail').prop('disabled', true).text("Submitting");
                    $('#gif').css('visibility', 'visible');
                    return true
                }
                else{
                    event.preventDefault();
                    return  false;
                }
            });

            $('#submitFormpush').submit(function (event) {
                if(confirm('Do you want to submit?')){
                    $('#sendSmsBtnpush').prop('disabled', true).text("Submitting");
                    $('#gif').css('visibility', 'visible');
                    return true
                }
                else{
                    event.preventDefault();
                    return  false;
                }
            });

        })


        var path = "{{ route('dashboard-search') }}";

        $( "#searchUser" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#searchUser').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        var path = "{{ route('dashboard-search') }}";

        $( "#searchUser_email" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#searchUser_email').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        var path = "{{ route('dashboard-search') }}";

        $( "#searchUser_push" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#searchUser_push').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

      /*  $(function() {
            var dataSource = [
                {id: 1, firstName: 'Tim', lastName: 'Cook'},
                {id: 2, firstName: 'Eric', lastName: 'Baker'},
                {id: 3, firstName: 'Victor', lastName: 'Brown'},
                {id: 4, firstName: 'Lisa', lastName: 'White'},
                {id: 5, firstName: 'Oliver', lastName: 'Bull'},
                {id: 6, firstName: 'Zade', lastName: 'Stock'},
                {id: 7, firstName: 'David', lastName: 'Reed'},
                {id: 8, firstName: 'George', lastName: 'Hand'},
                {id: 9, firstName: 'Tony', lastName: 'Well'},
                {id: 10, firstName: 'Bruce', lastName: 'Wayne'},
            ];
            $('#basic').magicsearch({
                dataSource: dataSource,
                fields: ['firstName', 'lastName'],
                id: 'id',
                format: '%firstName% · %lastName%',
                multiple: true,
                multiField: 'firstName',
                multiStyle: {
                    space: 5,
                    width: 80
                }
            });
            $('#set-btn').click(function() {
                $('#basic').trigger('set', { id: '3,4' });
            });
        });*/
    </script>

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


