@extends('layouts_new.master')
@section('title')
    Leave Settings
@endsection
@section('style')
    <style>
        #teacher, #student, #staff {
            display: none;
        }

        .dropdown-form, .dropdown-options {
            width: 500px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #e2e2e2;
            box-shadow: 0 0 15px #000;
        }

        select {
            padding: 5px;
            border-radius: 4px;
            font-size: 16px;
        }

        .dropdown-options {
            font-family: Arial;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="card top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Leave Setting</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">leave setting</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            @can('leave-setting-write')
                                @if(!in_array('leave-setting-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newLeave" data-deptid="">Add Leave</button>
                                    </div>
                                @endif
                            @endcan
                            <div class="table-responsive">
                                <table id="table" class="table data-table table-striped table-bordered dataTable no-footer">
                                    <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Min Days</th>
                                        <th>Max Days</th>
                                        <th>Type</th>
                                        <th>Type Name</th>
                                        <th>Leave Type</th>
                                        <th>Verify By</th>
                                        <th>Re-Verify for Students/ Verify By for Others</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl=0;@endphp
                                    @foreach($newleave as $key=>$leave)
                                    @php $sl++; @endphp
                                    <tr id="leave{{$leave->leave_id}}">
                                        <td>{{$sl}}</td>
                                        <td>{{$leave->min}}</td>
                                        <td>{{$leave->max}}</td>
                                        <td>{{$leave->type}}</td>
                                        <td>
                                            @if($leave->type=='class')
                                                {{$leave->class_name}}
                                            @elseif($leave->type=='category')
                                                {{\App\Services\MyHelper::categoryName($leave->type_id)}}
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                            $Leave = \App\models\Hrms\Leave::where(['id' => $leave->leave_id])->first();
                                            @endphp
                                            @if($Leave) {{$Leave->leave_name}} @endif
                                        </td>
                                        <td>
                                            @if($leave->cls_sub_teacher_verify=="sub")
                                                <span>Subject Teacher</span>
                                            @elseif($leave->cls_sub_teacher_verify=="cls")
                                                <span>Class Teacher</span>
                                            @elseif($leave->cls_sub_teacher_verify=="hod")
                                                <span>HOD</span>
                                            @else
                                                <span></span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($leave->verify_by_id<>null)
                                                {{\App\Services\MyHelper::getUserDetail($leave->user_type,$leave->user_id
    )}}[{{$leave->user_type}}]     {{$leave->level}}
                                            @endif
                                        </td>
                                        <td>
                                            @can('leave-setting-write')
                                                @if(!in_array('leave-setting-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editnewLeave"><i class="ti-pencil" onclick="editLeave({{$leave->leave_id}})" aria-hidden="true" style="color: #bd22bd"></i></a>
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteLeave({{$leave->leave_id}})" style="color: red"></i></a>
                                                @endif
                                            @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal fade" id="newLeave" tabindex="-1" role="dialog"  aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Leave</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <form action="{{route('save-leave_setting')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="text-success form-label">Min Day(s)</label>
                                            <input type="text" name="min" class="form-control onlyNumeric">
                                        </div>
                                        <div class="col-6">
                                            <label class="text-success form-label">Max Day(s)</label>
                                            <input type="text" name="max" class="form-control onlyNumeric">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="dropdown-form" style="margin-top: 3%">
                                                <label class="text-success form-label">Select Type</label>
                                                <select class="form-select select2 gradingsAss" name="type" id="UserType" style="width: 100%">
                                                    <option value="">Select an option</option>
                                                    <option value="teacher" @if(old("type")=="teacher") selected @endif>Teacher</option>
                                                    <option value="class" @if(old("type")=="class") selected @endif>Class</option>
                                                    <option value="staff" @if(old("type")=="staff") selected @endif>Staff</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-6 allteacher" style="margin-top: 1.5%" hidden>
                                            <label class="text-success form-label">Select Category</label>
                                            <select name="tea_cat[]" class="form-control select2" style="width: 100%">
                                                @foreach($teacher_category as $tea)
                                                    <option value="{{$tea->id}}">{{$tea->category_type}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6 allstaff" style="margin-top: 1.5%" hidden>
                                            <label class="text-success form-label">Select Category</label>
                                            <select name="staff_cat[]" class="form-control select2" style="width: 100%">
                                                @foreach($staff_category as $staff)
                                                    <option value="{{$staff->id}}">{{$staff->category_type}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6 allstudent" style="margin-top: 1.5%" hidden>
                                            <label class="text-success form-label">Verify by</label>
                                            <select class="form-select select2" name="cls_sub_teacher_verify" aria-label="Default select example" style="width: 100%">
                                                {{--                                                                    <option selected>Select</option>--}}
                                                @if($manageAttendance->subject_wise==1)
                                                    <option value="sub" selected>Subject Teacher</option>
                                                @else
                                                    <option value="cls" selected>Class Teacher</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-6 allstudent" hidden>
                                            <label class="text-success form-label">Select</label>
                                            <select class="form-select select2 Class" aria-label="Default select example" name="select" style="width: 100%">
                                                <option selected>Select</option>
                                                <option value="all_class">All class</option>
                                                <option value="select_class">Select Class</option>
                                            </select>
                                        </div>
                                        <div class="col-6  allclass" hidden>
                                            <label class="text-success form-label">Class</label>
                                            <select class="form-select select2" name="type_id[]" aria-label="Default select example" multiple style="width: 100%">
                                                @php $sl=0; @endphp
                                                @foreach($allClass as $key=>$class)
                                                    @foreach($sessionClass as $key=>$singleSessClass)
                                                        @if($class->id==$singleSessClass->class_id)
                                                            @php $sl++; @endphp
                                                            <option value="{{$class->id}}">{{$class->name}}</option>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="allteacher" id="mycol" hidden>
                                        <div class="row" >
                                            <div class="col-3" style="margin-top: 1.5%">
                                                <label class="text-success form-label" >Level</label>
                                                <input type="text" name="" value="l1" class="form-control" readonly>
                                            </div>
                                            <div class="col-3" style="margin-top: 5%">
                                                <span id="newCol" style="color: blue; font-weight: bold">+ new level</span>
                                            </div>
                                        </div>
                                        <div class="row" id="mycoll">
                                            <div class="col-1"></div>
                                            {{--<div class="col-3 allteacher" style="margin-top: 1.5%" hidden>
                                                <label class="text-success form-label">Verify by</label>
                                                <select name="user_type[l1][]" class="form-control select2" style="width: 100%">
                                                    <option value="" >Select</option>
                                                    <option value="hod" >HOD</option>
                                                </select>
                                            </div>--}}
                                            <div class="col-4 ui-front" style="margin-top: 1.5%">
                                                <label class="text-success form-label" id="lblVerify">Verify By Unique_id</label>
                                                <input type="text" name="level[l1][]" {{--id="search"--}} class="form-control search">
                                            </div>
                                            <div class="col-3" style="margin-top: 1.5%">
                                                <label class="text-success form-label" id="leaveType">Leave Type</label>
                                                <select class="form-select select2 Class" aria-label="Default select example" name="leaveType[l1][]" style="width: 100%">
                                                    @foreach($allLeave as $leave)
                                                        <option value="{{$leave->id}}">{{$leave->leave_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div align="right">
                                            <span id="newColl">+ Add new</span>
                                        </div>
                                    </div>
                                    <div class="allstaff" id="mycol_staff" hidden>
                                        <div class="row" >
                                            <div class="col-3" style="margin-top: 1.5%">
                                                <label class="text-success form-label" >Level</label>
                                                <input type="text" name="" value="l1" class="form-control" readonly>
                                            </div>
                                            <div class="col-3" style="margin-top: 5%">
                                                <span id="newCol_staff" style="color: blue; font-weight: bold">+ new level</span>
                                            </div>
                                        </div>
                                        <div class="row" id="mycoll_staff">
                                            <div class="col-1"></div>
                                            <div class="col-3 ui-front" style="margin-top: 1.5%">
                                                <label class="text-success form-label" id="lblVerify">Verify By Unique_id</label>
                                                <input type="text" name="level_staff[l1][]" class="form-control search">
                                            </div>
                                            <div class="col-3" style="margin-top: 1.5%">
                                                <label class="text-success form-label" id="leaveType">Leave Type</label>
                                                <select class="form-select select2 Class" aria-label="Default select example" name="leaveType_staff[l1][]" style="width: 100%">
                                                    @foreach($allLeave as $leave)
                                                        <option value="{{$leave->id}}">{{$leave->leave_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div align="right">
                                            <span id="newColl_staff">+ Add new</span>
                                        </div>
                                    </div>
                                    <div class="allstudent"  hidden>
                                        <div  id="mycol_student">
                                            <div class="row" >
                                                <div class="col-1"></div>
                                                <div class="col-4 ui-front" style="margin-top: 1.5%">
                                                    <label class="text-success form-label" id="lblVerify">Verify By Unique_id</label>
                                                    <input type="text" name="id[]" class="form-control search">
                                                </div>
                                                <div class="col-4" style="margin-top: 1.5%">
                                                    <label class="text-success form-label" >Level</label>
                                                    <input type="text" name="level_student[]" value="l1" class="form-control" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <span id="newCol_student">+ Add new</span>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Save</button>
                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="editnewLeave" tabindex="-1" role="dialog"  aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Edit Leave</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <form action="{{route('update-leave_setting')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="text-success form-label">Min</label>
                                            <input type="text" id="editMin" name="min" class="form-control">
                                        </div>
                                        <div class="col-6">
                                            <label class="text-success form-label">Max</label>
                                            <input type="text" name="max" id="max" class="form-control">
                                        </div>
                                    </div>
                                    {{--<div class="row">
                                        <div class="col-6">
                                            <div class="dropdown-form" style="margin-top: 3%">
                                                <label class="text-success form-label">Select Type</label>
                                                <select class="form-select select2 gradingsAss" name="type" id="type" style="width: 100%">
                                                    <option>Select an option</option>
                                                    <option value="teacher" @if(old("type")=="teacher") selected @endif>Teacher</option>
                                                    <option value="student" @if(old("type")=="student") selected @endif>Student</option>
                                                    <option value="staff" @if(old("type")=="staff") selected @endif>Staff</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown-options">
                                        <div class="allteacher" hidden>
                                            --}}{{--<div class="col-6">
                                                <label class="text-success form-label">User_id</label>
                                                <input type="text" name="id" class="form-control">
                                            </div>--}}{{--
                                        </div>
                                        <div class="allstudent" hidden>
                                            <div class="row mt-2">
                                                <div class="col-6">
                                                    <label class="text-success form-label">Verify by teacher</label>
                                                    <select class="form-select select2" name="cls_sub_teacher_verify" aria-label="Default select example" id="cls_sub_teacher_verify" style="width: 100%">
                                                        <option selected>Select</option>
                                                        <option value="cls">class</option>
                                                        <option value="sub">subject</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="text-success form-label">Select</label>
                                                    <select class="form-select select2 Class" aria-label="Default select example" name="select" id="select" style="width: 100%">
                                                        <option selected>Select</option>
                                                        <option value="all_class">All class</option>
                                                        <option value="select_class">Select Class</option>
                                                    </select>
                                                </div>
                                                <div class="col-6 allclass" hidden>
                                                    <label class="text-success form-label">Class</label>
                                                    <select class="form-select select2" name="type_id[]" id="type_id" aria-label="Default select example" multiple style="width: 100%">
                                                        @php $sl=0; @endphp
                                                        @foreach($allClass as $key=>$class)
                                                            @foreach($sessionClass as $key=>$singleSessClass)
                                                                @if($class->id==$singleSessClass->class_id)
                                                                    @php $sl++; @endphp
                                                                    <option value="{{$class->id}}">{{$class->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="allstaff" hidden>
                                            --}}{{-- <div class="col-6">
                                                 <label class="text-success form-label">User_id</label>
                                                 <input type="text" name="id" class="form-control">
                                             </div>--}}{{--
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">User_id</label>
                                        <input type="text" name="id" id="verify_by_id" class="form-control">
                                    </div>--}}
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" id="editLeaveID" name="editLeaveID">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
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
<script>


    $('.gradingsAss').change(function () {
        $('.allteacher').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='teacher'){
                $('.allteacher').prop('hidden',false);
                $('.allclass').prop('hidden',true);
                $('#lblVerify').text('Reverify By Unique_id (If any)');
            }
        }
    });
    $('.gradingsAss').change(function () {
        $('.allstudent').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='class'){
                $('.allstudent').prop('hidden',false);
                $('#lblVerify').text('Reverify By Unique_id (If any)');
            }
        }
    });
    $('.gradingsAss').change(function () {
        $('.allstaff').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='staff'){
                $('.allstaff').prop('hidden',false);
                $('#lblVerify').text('Verify By Unique_id');
                $('.allclass').prop('hidden',true);
            }
        }
    });
    $('.Class').change(function () {
        $('.allclass').prop('hidden',true);
        if($(this).val()!==""){
            console.log($(this).val());
            if($(this).val()==='select_class'){
                $('.allclass').prop('hidden',false);
            }
        }
    });

    function editLeave(lId) {
        let leaveId    =   lId;
        $.ajax({
            method      :   "get",
            url         :   "{{route('retrieve-leave_setting')}}",
            dataType    :   "json",
            data: {
                leaveId   :   leaveId,
                "_token"   :   "{{ csrf_token() }}",
            },
            beforeSend: function () {
                console.log("beforeSend");
            },
            success: function (response) {
                $('#editMin').val(response.min);
                $('#max').val(response.max);
            //    $('#editLeaveID').val(response.editLeaveID);
                /*$('#type').val(response.type).change();
                $('#type_id').val(response.type_id);
                $('#select').val(response.select).change();
                $('#cls_sub_teacher_verify').val(response.cls_sub_teacher_verify).change();
                $('#verify_by_id').val(response.verify_by_id);*/

               $('#editLeaveID').val(lId);


            },
            error: function () {
            }
        })
    }

    function ajaxDeleteLeave(ID){
        let r = confirm("Do you want to delete");
        if (r == true) {
            $.ajax({
                type  : "GET",
                url     : "{{route('delete-leave')}}",
                dataType: "json",
                data: {
                    leave_id   :   ID,
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend")
                },
                success: function (response) {
                    if (response.status==="success"){
                        $('#leave' + ID).remove();
                        alert(response.message);
                    }
                    else if (response.status==="error"){
                        alert(response.message);
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }
    }

    var path = "{{ route('search-unique-id-teachers') }}";
    $( ".search" ).autocomplete({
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
            $('.search').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    var sl=2;
    var subsl=1;
    var level=1;

    $('#newCol').click(function () {
        $('#mycol').append(
            '<div id="mycol'+sl+'"> '+
            '<div class="row"> '+
            '<div class="col-3">'+
           ' <label class="text-success form-label">Level</label>'+
            '<input type="text" name="" value="l'+sl+'" class="form-control" readonly>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 4%" onclick="deleteRow('+sl+')">' +
            '<span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span>' +
            '</div>'+
            '</div>'+
            '<div class="row" id="mycoll'+sl+''+subsl+'"> '+
            '<div class="col-1"></div>'+
            // '<div class="col-3 allteacher" style="margin-top: 1.5%">'+
            // '<label class="text-success form-label">Verify by</label>'+
            // '<select name="user_type[l'+sl+'][]" class="form-control select2" style="width: 100%">'+
            // '<option value="" >Select</option>'+
            // '<option value="hod" >HOD</option>'+
            // '</select>'+
            // '</div>'+
            '<div class="col-4 ui-front" style="margin-top: 1.5%">' +
            '<label class="text-success form-label" id="lblVerify'+sl+'">Reverify By Unique_id</label>' +
            '<input type="number" name="level[l'+sl+'][]" class="form-control onlyNumeric">' +
            '</div>'+
            '<div class="col-3" style="margin-top: 1.5%">'+
            '<label class="text-success form-label" id="leaveType'+sl+'">Leave Type</label>'+
            '<select class="form-select select2 Class" aria-label="Default select example" name="leaveType[l'+sl+'][]" style="width: 100%">'+
            @foreach($allLeave as $leave)
                '<option value="{{$leave->id}}">{{$leave->leave_name}}</option>'+
            @endforeach
                '</select>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 6%" onclick="deleteRow2('+sl+''+subsl+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
            '</div>'+
            '<div align="right">'+
            '<span onclick="newColl('+sl+''+subsl+')">+ Add new</span>'+
            '</div>'+
            '</div>'+
            '</div>'
        );
        sl++
        subsl++
        level++
    });

    var sl_staff=2;
    var subsl_staff=1;
    var level_staff=1;
    $('#newCol_staff').click(function () {
        $('#mycol_staff').append(
            '<div id="mycol_staff'+sl_staff+'"> '+
            '<div class="row"> '+
            '<div class="col-3">'+
           ' <label class="text-success form-label">Level</label>'+
            '<input type="text" name="" value="l'+sl_staff+'" class="form-control" readonly>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 4%" onclick="deleteRow_staff('+sl_staff+')">' +
            '<span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span>' +
            '</div>'+
            '</div>'+
            '<div class="row" id="mycoll_staff'+sl_staff+''+subsl_staff+'"> '+
            '<div class="col-1"></div>'+
            '<div class="col-3 ui-front" style="margin-top: 1.5%"><label class="text-success form-label" id="lblVerify'+sl_staff+'">Reverify By Unique_id</label><input type="number" name="level_staff[l'+sl_staff+'][]" class="form-control onlyNumeric"></div>'+
            '<div class="col-3" style="margin-top: 1.5%">'+
            '<label class="text-success form-label" id="leaveType'+sl_staff+'">Leave Type</label>'+
            '<select class="form-select select2 Class" aria-label="Default select example" name="leaveType_staff[l'+sl_staff+'][]" style="width: 100%">'+
            @foreach($allLeave as $leave)
                '<option value="{{$leave->id}}">{{$leave->leave_name}}</option>'+
            @endforeach
                '</select>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 4%" onclick="deleteRow2_staff('+sl_staff+''+subsl_staff+')">' +
            '<span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span>' +
            '</div>'+
            '</div>'+
            '<div align="right">'+
            '<span onclick="newColl_staff('+sl_staff+''+subsl_staff+')">+ Add new</span>'+
            '</div>'+
            '</div>'
        );
        sl_staff++
        subsl_staff++
        level_staff++
    });

    var sl_student=2;
    var subsl_student=1;
    var level_student=1;
    $('#newCol_student').click(function () {
        $('#mycol_student').append(
            '<div class="row" id="mycol_student'+sl_student+'"> '+
            '<div class="col-1"></div>'+
            '<div class="col-4 ui-front" style="margin-top: 1.5%"><label class="text-success form-label" id="lblVerify'+sl_student+'">Reverify By Unique_id</label><input type="number" name="id[]" class="form-control onlyNumeric"></div>'+
            '<div class="col-4">'+
            ' <label class="text-success form-label" style="margin-top: 1.5%">Level</label>'+
            '<input type="text" name="level_student[]" value="l'+sl_student+'" class="form-control" readonly>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 4%" onclick="deleteRow_student('+sl_student+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
            '</div>'
        );
        sl_student++
        subsl_student++
        level_student++
    });

    var sll=2;
    var subsll=2;

    $('#newColl').click(function () {
        $('#mycoll').append(
            '<div id="mycoll'+sll+''+subsll+'"> '+
            '<div class="row"> '+
            '<div class="col-1"></div>'+
            // '<div class="col-3 allteacher" style="margin-top: 1.5%">'+
            // '<label class="text-success form-label">Verify by</label>'+
            // '<select name="user_type[l1][]" class="form-control select2" style="width: 100%">'+
            // '<option value="" >Select</option>'+
            // '<option value="hod" >HOD</option>'+
            // '</select>'+
            // '</div>'+
            '<div class="col-4 ui-front" style="margin-top: 1.5%">' +
            '<label class="text-success form-label" id="lblVerify'+sl+'">Reverify By Unique_id</label>' +
            '<input type="number" name="level[l1][]" class="form-control onlyNumeric">' +
            '</div>'+
            '<div class="col-3" style="margin-top: 1.5%">'+
            '<label class="text-success form-label" id="leaveType'+sl+'">Leave Type</label>'+
            '<select class="form-select select2 Class" aria-label="Default select example" name="leaveType[l1][]" style="width: 100%">'+
            @foreach($allLeave as $leave)
                '<option value="{{$leave->id}}">{{$leave->leave_name}}</option>'+
            @endforeach
                '</select>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 6%" onclick="deleteRow2('+sll+''+subsll+')">' +
            '<span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span>' +
            '</div>'+
            '</div>'+
            '</div>'
        );
        sll++
        subsll++
    });

    var sll_staff=2;
    var subsll_staff=2;
    $('#newColl_staff').click(function () {
        $('#mycoll_staff').append(
            '<div class="row" id="mycoll_staff'+sll_staff+''+subsll_staff+'"> '+
            '<div class="col-1"></div>'+
            '<div class="col-3 ui-front" style="margin-top: 1.5%"><label class="text-success form-label" id="lblVerify'+sl_staff+'">Reverify By Unique_id</label><input type="number" name="level_staff[l1][]" class="form-control onlyNumeric"></div>'+
            '<div class="col-3" style="margin-top: 1.5%">'+
            '<label class="text-success form-label" id="leaveType'+sl_staff+'">Leave Type</label>'+
            '<select class="form-select select2 Class" aria-label="Default select example" name="leaveType_staff[l1][]" style="width: 100%">'+
            @foreach($allLeave as $leave)
                '<option value="{{$leave->id}}">{{$leave->leave_name}}</option>'+
            @endforeach
                '</select>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 4%" onclick="deleteRow2_staff('+sll_staff+''+subsll_staff+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
            '</div>'+
            '</div>'
        );
        sll_staff++
        subsll_staff++
    });

    function deleteRow(sl){
        console.log(sl);
        if(confirm("Do you want to delete ? ")){
            $('#mycol'+sl).remove();
        }
    }

    function deleteRow_staff(sl){
        console.log(sl);
        if(confirm("Do you want to delete ? ")){
            $('#mycol_staff'+sl).remove();
        }
    }

    function deleteRow_student(sl){
        console.log(sl);
        if(confirm("Do you want to delete ? ")){
            $('#mycol_student'+sl).remove();
        }
    }

    function newColl(sub){
        console.log(sub);
        $('#mycoll'+sub).append(
            '<div class="row" id="mycoll'+sub+'"> '+
            '<div class="col-1"></div>'+
            // '<div class="col-3 allteacher" style="margin-top: 1.5%">'+
            // '<label class="text-success form-label">Verify by</label>'+
            // '<select name="user_type[l'+level+'][]" class="form-control select2" style="width: 100%">'+
            // '<option value="" >Select</option>'+
            // '<option value="hod" >HOD</option>'+
            // '</select>'+
            // '</div>'+
            '<div class="col-4 ui-front" style="margin-top: 1.5%"><label class="text-success form-label" id="lblVerify'+sub+'">Reverify By Unique_id</label><input type="number" name="level[l'+level+'][]" class="form-control onlyNumeric"></div>'+
            '<div class="col-3" style="margin-top: 1.5%">'+
            '<label class="text-success form-label" id="leaveType'+sub+'">Leave Type</label>'+
            '<select class="form-select select2 Class" aria-label="Default select example" name="leaveType[l'+level+'][]" style="width: 100%">'+
            @foreach($allLeave as $leave)
                '<option value="{{$leave->id}}">{{$leave->leave_name}}</option>'+
            @endforeach
                '</select>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 6%" onclick="deleteRow2('+sub+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
            '</div>'+
            '</div>'
        );

    }

    function newColl_staff(sub){
        console.log(sub);
        $('#mycoll_staff'+sub).append(
            '<div class="row" id="mycoll_staff'+sub+'"> '+
            '<div class="col-1"></div>'+
            '<div class="col-3 ui-front" style="margin-top: 1.5%"><label class="text-success form-label" id="lblVerify'+sub+'">Reverify By Unique_id</label><input type="number" name="level_staff[l'+level_staff+'][]" class="form-control onlyNumeric"></div>'+
            '<div class="col-3" style="margin-top: 1.5%">'+
            '<label class="text-success form-label" id="leaveType'+sub+'">Leave Type</label>'+
            '<select class="form-select select2 Class" aria-label="Default select example" name="leaveType_staff[l'+level_staff+'][]" style="width: 100%">'+
            @foreach($allLeave as $leave)
                '<option value="{{$leave->id}}">{{$leave->leave_name}}</option>'+
            @endforeach
                '</select>'+
            '</div>'+
            '<div class="col-md-2" style="margin-top: 4%" onclick="deleteRow2_staff('+sub+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
            '</div>'+
            '</div>'
        );

    }

    function deleteRow2(sll){
        console.log(sll);
        if(confirm("Do you want to delete ? ")){
            $('#mycoll'+sll).remove();
        }
    }

    function deleteRow2_staff(sll){
        console.log(sll);
        if(confirm("Do you want to delete ? ")){
            $('#mycoll_staff'+sll).remove();
        }
    }

    $(".onlyNumeric").keypress(function (e) {
        if ((e.which != 8) && (e.which !=	46) && (e.which < 48 || e.which > 57)) {
            return false;
        }
    });

    $(function () {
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

    })
</script>
@endsection







