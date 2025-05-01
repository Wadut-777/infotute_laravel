@extends('layouts.UI.master')
@section('custom-head')
    <title>Complain Management</title>
@endsection
@section('custom-css')
    <style>
        .modal{
            margin-top: 14%;
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container">
            <div class="page-header">
                <h4 class="page-title">Complain Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Complain Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">All Complains</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">All Complains</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div style="margin-bottom: 10px">
                                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#largeModal">Add Complain</button>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped data-table display data-table text-nowrap w-100">
                                                    <thead style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl No.</th>
                                                        <th class="wd-15p">Unique ID</th>
                                                        <th class="wd-15p">Complain Category</th>
                                                        <th class="wd-15p">Title</th>
                                                        <th class="wd-15p">Status</th>
                                                        <th class="wd-20p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($allComplain as $complain)
                                                        <tr>
                                                            <td class="index">{{++$sl}}</td>
                                                            <td>{{$complain->unique_id}}</td>
                                                            <td>{{$complain->complain_category}}</td>
                                                            <td style="width: 25px">

                                                                {{$complain->title}}
                                                                @if($complain->complain_reference_id != null)
                                                                    <span class="tag tag-red">Reopened</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($complain->complain_status == 0)
                                                                    Pending
                                                                @elseif($complain->complain_status == 1)
                                                                    Closed
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span id="barss{{$complain->id}}"
                                                                      @if($complain->status == 0) hidden @endif>
                                                                    <a class="tooltip--triangle" data-tooltip="View Details" href="{{route('complain-details',$complain->id)}}"><i class="fa fa-eye" style="color: #4FC3F7"></i></a>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- add complain -->
    <div id="largeModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add Complain</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form method="post" action="{{route('add-complain-post')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body pd-20">
                        <p style="color: red">All fields marked with * are mandatory</p>
                        <p id="lbl" hidden style="color: red;margin-left: 1%;"></p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">User Type</label>
                                    <select class="form-control" name="user_type" id="user_type" required>
                                        <option selected disabled hidden>--Select User Type--</option>
                                        <option value="parents">Parents</option>
                                        <option value="staffs">Staff</option>
                                        <option value="students">Student</option>
                                        <option value="teachers">Teacher</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 stdClass">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="checkbox" name="course" id="courseCheck">
                                            <label for="courseCheck">Course</label>
                                        </div>
                                        <div class="col-md-12">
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
                                <span style="color: #FF0000"> * </span><label>User</label>
                                <div class="form-group">
                                    <select class="form-control" name="user" id="againstUser" required>
                                        <option value="" selected disabled hidden>Select a User</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <span style="color: #FF0000"> * </span><label>Complain Category</label>
                                <div class="form-group">
                                    <select class="form-control" name="complainCat" required>
                                        <option value="" selected>--select complain category--</option>
                                        @foreach($complainCategory as $cat)
                                            <option value="{{$cat->id}}">{{$cat->complain_category}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span style="color: #FF0000"> * </span><label>Title</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Attachment</label>
                                <div class="form-group"  style="border: 1px solid #e3ebf3;border-radius: 5px">
                                    <input type="file" class="form-control" name="file">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <span style="color: #FF0000"> * </span><label>Description</label>
                                <div class="form-group">
                                    <textarea type="text" class="form-control" name="description" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')

    <script src="{{URL::asset('vendor/sweetalert/sweetalert.all.js')}}"></script>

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

                    var url = "{{route('retrieve-base-class')}}";

                    $.get(url, {type  :  "school"}, function (data) {

                        /*console.log(response.data.allSpe);*/
                        $('#clas').empty();
                        $('#section').empty();
                        $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                        $('#section').append('<option value="" hidden disabled selected>Select Section</option>');
                        $.each(response.data.allClass, function (index, clsObj) {
                            $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                        });

                        $('#abiCourseDiv').prop('hidden', true);
                        $('#abiSpecialDiv').prop('hidden', true);
                    });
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


                if($('#user_type').find(":selected").val() == 'students') {
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUser').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#user_type').find(":selected").val() == 'parents'){
                    $('#special').empty();
                    $('#section').empty();
                    $('#againstUser').empty();

                    $('.stdClass').show();
                    $('#stdSection').show();
                    // $('#clas').selectmenu('refresh',true);
                }
                else if($('#user_type').find(":selected").val() == 'teachers' || $('#user_type').find(":selected").val() == 'staffs'){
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
