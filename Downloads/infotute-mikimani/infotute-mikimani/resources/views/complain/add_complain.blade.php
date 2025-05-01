@extends('layouts.UI.master')
@section('custom-head')
    <title>Complain</title>
@endsection
@section('custom-css')
    <style>
        .modal{
            margin-top: 14%;
            padding: 20px;
            width: 90%;
        }
        .form-control {
            display: block;
            width: 100%;
            height: calc(2.25rem + 2px);
            padding: .375rem .75rem;
            font-size: 15px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
    </style>
@endsection

@section('main-content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card height-auto" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">Add Complain</span>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{route('add-complain-post')}}" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>User Type</label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <select class="form-control" name="user_type" id="user_type">
                                            <option selected>--Select User Type--</option>
                                            <option value="parent">Parents</option>
                                            <option value="staff">Staff</option>
                                            <option value="student">Student</option>
                                            <option value="teacher">Teacher</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 stdClass">
                                    <div class="form-group">
                                        <input type="checkbox" name="course" id="courseCheck">
                                        <label for="courseCheck">Course</label>
                                        <div id="abiCourseDiv" hidden>
                                            <select name="course" id="course" class="form-control select2">
                                                <option value="" selected disabled hidden>Select a Course</option>
                                                @foreach($allCourses as $singleCourse)
                                                    <option value="{{$singleCourse->id}}">{{$singleCourse->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row stdClass">
                                <div class="col-md-6" id="abiSpecialDiv" hidden>
                                    <label for="special">Specialization</label>
                                    <select name="special" id="special" class="form-control select2">
                                        <option value="" selected disabled hidden>Select a Specialization</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label for="clas">Class</label>
                                        <select name="clas" id="clas" class="form-control select2">
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 stdClass">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label for="section">Section</label>
                                        <select class="form-control select2" id="section" name="section">
                                            <option value="" selected disabled hidden>Select a Section</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label>User</label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <select class="form-control" name="user" id="againstUser">
                                            <option value="" selected disabled hidden>Select a User</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Complain Category</label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <select class="form-control" name="complainCat">
                                            <option value="" selected>--select complain category--</option>
                                            @foreach($complainCategory as $cat)
                                                <option value="{{$cat->id}}">{{$cat->complain_category}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Title</label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <input type="text" class="form-control" name="title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Attachment</label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <input type="file" class="form-control" name="file">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Description</label>
                                    <div class="form-group" style="border: 1px solid #b3b2b2;border-radius: 5px">
                                        <textarea type="text" class="form-control" name="description"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div align="center">
                                <button class="btn btn-success" type="submit" style="margin-top: 1%;font-size: 15px">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('custom-script')


    <script>
        $(function() {

            $('#course').change(function () {
                let course_id = $('#course').val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-base-class')}}",
                    params  : {
                        course_id  :  course_id,
                    },
                })
                    .then(function (response) {
                        $('#special').empty();
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        if (response.data.spe === 1) {
                            $('#abiSpecialDiv').prop('hidden', false);
                            $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                            $.each(response.data.allSpecial, function (index, speObj) {
                                $('#special').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                            });
                        } else {
                            $('#abiSpecialDiv').prop('hidden', true);
                        }
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {

                    });
            });

            $('#special').change(function () {
                let special_id = $('#special').val();
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-base-class')}}",
                    params  : {
                        special_id  :  special_id,
                    },
                })
                    .then(function (response) {
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });
                    })
                    .catch(function (error) {
                    });
            });

            $("#clas").change(function () {
                var cid = $("#clas").val();
                var url = "{{route('retrieve-section-complain')}}";

                $.get(url, {ClasId  :  cid}, function(data) {
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

            $('#courseCheck').on('change', function () {
                if (this.checked) {
                    $('#abiCourseDiv').prop('hidden', false);
                } else {
                    axios({
                        method  : 'get',
                        url     : "{{route('retrieve-base-class')}}",
                        params  : {
                            type: "school"
                        },
                    })
                        .then(function (response) {
                            /*console.log(response.data.allSpe);*/
                            $('#clas').empty();
                            $('#section').empty();
                            $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                            $('#section').append('<option value="" hidden disabled selected>Select Section</option>');
                            $.each(response.data.allClass, function (index, clsObj) {
                                $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                            });
                        })
                        .catch(function (error) {

                        });

                    $('#abiCourseDiv').prop('hidden', true);
                    $('#abiSpecialDiv').prop('hidden', true);
                }
            });

            $("#section").change(function () {
                var sid = $("#section").val();
                var type = $('#user_type').find(":selected").val();
                var url = "{{route('display-section-complain')}}";

                $.get(url, {SecId  :  sid}, function (data) {

                    $('#againstUser').empty();
                    $('#againstUser').append('<option value="" selected disabled hidden>Select a User</option>');

                    if(type == "student"){

                        $.each(data.details, function (index, userObj) {
                            $('#againstUser').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });
                    }
                    else if(type == "parent"){
                        $.each(data.details, function (index, userObj) {
                            $('#againstUser').append('<option value="' + userObj.parents.id + '">' + userObj.parents.father_name + ',' + userObj.parents.mother_name + '(' + userObj.first_name + ' ' + userObj.last_name + ')' + '</option>')
                        });
                    }

                })
            });

        });


        $(document).ready(function () {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $('.stdClass').hide();
            $('#stdSection').hide();

            $('#user_type').on('change', function() {



                if($('#user_type').find(":selected").val() == 'student') {
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUser').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#user_type').find(":selected").val() == 'parent'){
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUser').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#user_type').find(":selected").val() == 'teacher' || $('#user_type').find(":selected").val() == 'staff'){
                    $('.stdClass').hide();
                    $('#stdSection').hide();

                    var type = $('#user_type').find(":selected").val();
                    var url = "{{route('get-teacher',":type")}}";
                    url = url.replace(":type", type);

                    $.get(url, function (data) {

                        $('#againstUser').empty();
                        $('#againstUser').append('<option value="" selected disabled hidden>Select a User</option>');

                        $.each(data, function (index, userObj) {
                            $('#againstUser').append('<option value="' + userObj.id + '">' + userObj.first_name + ' ' + userObj.last_name + '</option>')
                        });

                    })
                }
            });
        });
    </script>
@endsection
