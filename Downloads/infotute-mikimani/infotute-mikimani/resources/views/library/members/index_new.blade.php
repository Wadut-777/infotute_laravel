@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')

    <style>

        .form-group input[type=file] {
            opacity: 1!important;
            position: relative!important;
        }

        .select2-container .select2-selection--multiple {
            box-sizing: border-box;
            cursor: pointer;
            display: block;
            min-height: 36px!important;
            user-select: none;
            -webkit-user-select: none;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            width: 100%!important;
            vertical-align: middle;
        }

        .happyReza
        {
            color: green;
        }
        .angryReza
        {
            color: red;
        }

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
          /*  margin-top: 14%;  */
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }
        .text-nowrap {
            white-space: none!important;
        }

        /*table {*/
        /*    table-layout:fixed;!important;*/
        /*}*/

        .modal .modal-body {
            overflow-y: auto;
            max-height: 350px;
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
                            <img src="{{asset("/new_UI/images/library members.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Library Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Library Members</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <h5 class="box-header" style="border-bottom: 1px solid #eae9e9">Search Member</h5>
                <div class="box-body">
                    <form method="POST" action="{{ route('view.library.member.list') }}">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-12 form-group">
                                {{--                    <label>Search By</label>--}}
                                <select class="form-control select2" name="searchBy">
                                    <option value="" disabled>Please Select Search Category</option>
                                    <option value="member_id" {{ (old('searchBy') === 'member_id') ? 'selected': '' }}>Member ID</option>
                                    <option value="member_name" {{ (old('searchBy') === 'member_name') ? 'selected': '' }}>Member Name</option>
                                    <option value="contact_number" {{ (old('searchBy') === 'contact_number') ? 'selected': '' }}>Contact Number</option>
                                    <option value="email" {{ (old('searchBy') === 'email') ? 'selected': '' }}>Email ID</option>
                                </select>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-12 form-group">
                                <select name="memberTypeFilter" id="memberTypeFilterSearch" class="form-control select2">
                                    <option value="" disabled>Please select a member type</option>
                                    <option value="students" {{ (in_array('students',[$selectedMemberType,old('memberTypeFilter')])) ? 'selected': '' }}>Student</option>
                                    <option value="teachers" {{ (in_array('teachers',[$selectedMemberType,old('memberTypeFilter')])) ? 'selected': '' }}>Teacher</option>
                                    {{--                                                            <option value="library_member_outsiders" {{ (in_array('library_member_outsiders',[$selectedMemberType,old('memberTypeFilter')])) ? 'selected': '' }}>Outsider</option>--}}
                                </select>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-12 form-group">
                                {{--                    <label>Search Term</label>--}}
                                <input type="text" name="searchTerm" value="{{ old('searchTerm') }}" placeholder="Enter search term" class="form-control">
                            </div>
                            <div class="col-xl-3 col-lg-3 col-12 form-group">
                                {{--                    <label for="test">test</label>--}}
                                {{--                    <button type="button" class="btn btn-primary btn-lg"><b>Search</b></button>--}}
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="box">
                <h5 class="box-header" style="border-bottom: 1px solid #eae9e9">Library Members List</h5>
                <div class="box-body">
                    <div class="row">
                        <div class="col-6" align="left" style="padding-bottom: 10px">
                            <form method="POST" action="{{ route('view.library.member.list') }}" id="memberTypeFilterFormSee">
                                {{ csrf_field() }}
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label" for="memberTypeFilter">Member Type</label>
                                                <select name="memberTypeFilter" id="memberTypeFilter" class="form-control select2">
                                                <option value="students" {{ ($selectedMemberType === 'students')? 'selected': '' }}>Student</option>
                                                <option value="teachers" {{ ($selectedMemberType === 'teachers')? 'selected': '' }}>Teacher</option>
                                                {{--<option value="library_member_outsiders" {{ ($selectedMemberType === 'library_member_outsiders')? 'selected': '' }}>Outsider</option>--}}
                                                </select>
                                            </div>
                                        </div>
                                        @if($selectedMemberType=="students")
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                                    <select name="clas" id="clas" required class="form-control select2">
                                                        <option value="" selected disabled hidden>Select a Class</option>
                                                        @foreach($allClasses as $singleClass)
                                                            <option value="{{$singleClass->id}}" @if($classId==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                                    <select class="form-control select2" required id="section" name="section">
                                                        <option value="" selected disabled hidden>Select a Section</option>
                                                        @foreach($allSections as $singleSec)
                                                            <option value="{{$singleSec->id}}" @if($sectionId==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-6" align="right" style="padding-bottom: 10px">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#memberRegistration">Register New Member</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th class="wd-15p">Sl No.</th>
                                <th class="wd-15p">Member ID</th>
                                <th class="wd-15p">Full Name</th>
                                <th class="wd-15p">Contact Number</th>
                                <th class="wd-15p">Email ID</th>
                                <th class="wd-15p">Membership Activation Date</th>
                                <th class="wd-15p">Membership Expiry Date</th>
                                <th class="wd-15p">Status</th>
                                <th class="wd-15p">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @switch($selectedMemberType)
                                @case('teachers')
                                {{--@foreach($teacherLMList as $teacherLM)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $teacherLM->lm_unique_id }}</td>
                                        <td>
                                            {{ $teacherLM->teacher_first_name.' '.$teacherLM->teacher_last_name }}

                                            @if($teacherLM->teacher_photo && $teacherLM->teacher_photo != 'dummy_user.png' )
                                                <a href="{{ asset('storage/teachers/photo/'.$teacherLM->teacher_photo) }}" class="tooltip-toggle pull-right" data-tooltip="view photo"><i class="glyphicon glyphicon-picture" aria-hidden="true"></i></a>
                                            @endif
                                        </td>
                                        <td>{{ $teacherLM->teacher_phone }}</td>
                                        <td>{{ $teacherLM->teacher_email }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($teacherLM->lm_activation_date)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($teacherLM->lm_expiry_date)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ $teacherLM->lm_status }}</td>
                                        <td>
                                            <a  id="libraryMemberHistory" data-bs-toggle="modal" onclick="libraryMemberHistory({{$teacherLM->lm_id}})" data-bs-target="#libraryMemberHistoryee" class="tooltip-toggle" data-tooltip="view"><i class="glyphicon glyphicon-eye-open" aria-hidden="true" style="color: #1bafec"></i></a>
                                            @if($teacherLM->lm_expiry_date < Carbon\Carbon::now())
                                                <a href="" id="editLibraryMember" data-bs-toggle="modal" onclick="editLibraryMember({{$teacherLM->lm_id}})" data-bs-target="#editLibraryMenber" class="tooltip-toggle" data-tooltip="renew"><i class="glyphicon glyphicon-refresh" style="color: #0b7ec4;font-size: 17px"></i></a>
                                            @endif
                                            @if($teacherLM->lm_status == 'active')
                                                <a href="" id="deleteCopy" data-bs-toggle="modal" onclick="deleteLibraryMember({{$teacherLM->lm_id}})" data-bs-target="#deleteLibraryMenber" class="tooltip-toggle" data-tooltip="disable"><i class="fa fa-toggle-off" aria-hidden="true" style="color: red"></i></a>
                                            @elseif($teacherLM->lm_status == 'disabled')
                                                <a href="" id="deleteCopy" data-bs-toggle="modal" onclick="enableLibraryMember({{$teacherLM->lm_id}})" data-bs-target="#deleteLibraryMenber" class="tooltip-toggle" data-tooltip="enable"><i class="fa fa-toggle-on" aria-hidden="true" style="color: green"></i></a>
                                            @endif
                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDelete({{$teacherLM->lm_id}})" style="color: red"></i></a>
                                        </td>
                                    </tr>
                                @endforeach--}}

                                @foreach($teacherLMList as $teacherLM)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $teacherLM->lm_unique_id }}</td>
                                        <td>
                                            {{ $teacherLM->first_name.' '.$teacherLM->last_name }}

                                            @if($teacherLM->photo && $teacherLM->photo != 'dummy_user.png' )
                                                <a href="{{ asset('storage/teachers/photo/'.$teacherLM->photo) }}" class="tooltip-toggle pull-right" data-tooltip="view photo"><i class="glyphicon glyphicon-picture" aria-hidden="true"></i></a>
                                            @endif
                                        </td>
                                        <td>{{ $teacherLM->phone }}</td>
                                        <td>{{ $teacherLM->email }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($teacherLM->lm_activation_date)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($teacherLM->lm_expiry_date)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ $teacherLM->lm_status }}</td>
                                        <td>
                                            <a  id="libraryMemberHistory" data-bs-toggle="modal" onclick="libraryMemberHistory({{$teacherLM->lm_id}})" data-bs-target="#libraryMemberHistoryee" class="tooltip-toggle" data-tooltip="view"><i class="glyphicon glyphicon-eye-open" aria-hidden="true" style="color: #1bafec"></i></a>
                                            @if($teacherLM->lm_expiry_date < Carbon\Carbon::now())
                                                <a href="" id="editLibraryMember" data-bs-toggle="modal" onclick="editLibraryMember({{$teacherLM->lm_id}})" data-bs-target="#editLibraryMenber" class="tooltip-toggle" data-tooltip="renew"><i class="glyphicon glyphicon-refresh" style="color: #0b7ec4;font-size: 17px"></i></a>
                                            @endif
                                            @if($teacherLM->lm_status == 'active')
                                                <a href="" id="deleteCopy" data-bs-toggle="modal" onclick="deleteLibraryMember({{$teacherLM->lm_id}})" data-bs-target="#deleteLibraryMenber" class="tooltip-toggle" data-tooltip="disable"><i class="fa fa-toggle-off" aria-hidden="true" style="color: red"></i></a>
                                            @elseif($teacherLM->lm_status == 'disabled')
                                                <a href="" id="deleteCopy" data-bs-toggle="modal" onclick="enableLibraryMember({{$teacherLM->lm_id}})" data-bs-target="#deleteLibraryMenber" class="tooltip-toggle" data-tooltip="enable"><i class="fa fa-toggle-on" aria-hidden="true" style="color: green"></i></a>
                                            @endif
                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDelete({{$teacherLM->lm_id}})" style="color: red"></i></a>
                                        </td>
                                    </tr>
                                @endforeach





                                {{--                                                        @break--}}

                                {{--                                                        @case('library_member_outsiders')--}}
                                 {{--                                                        @foreach($outsiderLMList as $outsiderLM)--}}
                                {{--                                                            <tr>--}}
                                {{--                                                                <td>{{ $loop->iteration }}</td>--}}
                                {{--                                                                <td>--}}
                                {{--                                                                    {{ $outsiderLM->lm_unique_id }}--}}
                                {{--                                                                    <br>--}}
                                {{--                                                                    @if($outsiderLM->lmo_photo && $outsiderLM->lmo_photo != 'dummy_user.png' )--}}
                                {{--                                                                        <a href="{{ asset('storage/library/member/outsider/'.$outsiderLM->lmo_photo) }}" class="btn btn-outline-warning">View Photo</a>--}}
                                {{--                                                                    @endif--}}
                                {{--                                                                </td>--}}
                                {{--                                                                <td>{{ $outsiderLM->lmo_full_name }}</td>--}}
                                {{--                                                                <td>{{ $outsiderLM->lmo_contact_number }}</td>--}}
                                {{--                                                                <td>{{ $outsiderLM->lmo_email }}</td>--}}
                                {{--                                                                <td class="text-center">{{ \Carbon\Carbon::parse($outsiderLM->lm_activation_date)->format('d-m-Y') }}</td>--}}
                                {{--                                                                <td class="text-center">{{ \Carbon\Carbon::parse($outsiderLM->lm_expiry_date)->format('d-m-Y') }}</td>--}}
                                {{--                                                                <td class="text-center">{{ $outsiderLM->lm_status }}</td>--}}
                                {{--                                                                <td>--}}
                                {{--                                                                    <a class="btn btn-outline-warning" id="libraryMemberHistory" data-toggle="modal" onclick="libraryMemberHistory({{$outsiderLM->lm_id}})" data-target="#libraryMemberHistoryee">View</a>--}}
                                {{--                                                                    @if($outsiderLM->lm_expiry_date < Carbon\Carbon::now())--}}
                                {{--                                                                        <a href="" class="btn btn-outline-info" id="editLibraryMember" data-toggle="modal" onclick="editLibraryMember({{$outsiderLM->lm_id}})" data-target="#editLibraryMenber">Renew</a>--}}
                                {{--                                                                    @endif--}}
                                {{--                                                                    @if($outsiderLM->lm_status == 'active')--}}
                                {{--                                                                        <a href="" class="btn btn-outline-danger" id="deleteCopy" data-toggle="modal" onclick="deleteLibraryMember({{$outsiderLM->lm_id}})" data-target="#deleteLibraryMenber">Disable</a>--}}
                                {{--                                                                    @elseif($outsiderLM->lm_status == 'disabled')--}}
                                {{--                                                                        <a href="" class="btn btn-outline-success" id="deleteCopy" data-toggle="modal" onclick="enableLibraryMember({{$outsiderLM->lm_id}})" data-target="#deleteLibraryMenber">Enable</a>--}}
                                {{--                                                                    @endif--}}
                                {{--                                                                </td>--}}
                                {{--                                                            </tr>--}}
                                {{--                                                        @endforeach--}}
                                 @break
                                @default
                                @foreach($studentLMList as $studentLM)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $studentLM->lm_unique_id }}</td>
                                        <td>
                                            {{ $studentLM->student_first_name.' '.$studentLM->student_last_name }}
                                            @if($studentLM->student_photo && $studentLM->student_photo != 'dummy_user.png' )
                                                <a href="{{ $studentLM->student_photo }}" class="tooltip-toggle pull-right" data-tooltip="view photo"><i class="glyphicon glyphicon-picture" aria-hidden="true"></i></a>
                                            @endif
                                        </td>
                                        <td>{{ $studentLM ->parents['mobile'] }}</td>
                                        <td>{{ $studentLM->parents['email'] }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($studentLM->lm_activation_date)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($studentLM->lm_expiry_date)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ $studentLM->lm_status }}</td>
                                        <td>
                                            <a id="libraryMemberHistory" data-bs-toggle="modal" onclick="libraryMemberHistory({{$studentLM->lm_id}})" data-bs-target="#libraryMemberHistoryee" class="tooltip-toggle" data-tooltip="view"><i class="glyphicon glyphicon-eye-open" aria-hidden="true" style="color: #1bafec"></i></a>
                                            @if($studentLM->lm_expiry_date < Carbon\Carbon::now())
                                                <a href="" id="editLibraryMember" data-bs-toggle="modal" onclick="editLibraryMember({{$studentLM->lm_id}})" data-bs-target="#editLibraryMenber" class="tooltip-toggle" data-tooltip="renew"><i class="glyphicon glyphicon-refresh" style="color: #0b7ec4;font-size: 17px"></i></a>
                                            @endif
                                            @if($studentLM->lm_status == 'active')
                                                <a href="" id="deleteCopy" data-bs-toggle="modal" onclick="deleteLibraryMember({{$studentLM->lm_id}})" data-bs-target="#deleteLibraryMenber" class="tooltip-toggle" data-tooltip="disable"><i class="fa fa-toggle-off" aria-hidden="true" style="color: red"></i></a>
                                            @elseif($studentLM->lm_status == 'disabled')
                                                <a href="" id="deleteCopy" data-bs-toggle="modal" onclick="enableLibraryMember({{$studentLM->lm_id}})" data-bs-target="#deleteLibraryMenber" class="tooltip-toggle" data-tooltip="enable"><i class="fa fa-toggle-on" aria-hidden="true" style="color: green"></i></a>
                                            @endif
                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDelete({{$studentLM->lm_id}})" style="color: red"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                @break
                            @endswitch
                            </tbody>
                        </table>
                        @php $noDataAvailable = true @endphp
                        @switch($selectedMemberType)
                            @case('teachers')
                            @if(count($teacherLMList))
                                {{ $teacherLMList->links() }}
                                @php $noDataAvailable = false @endphp
                            @endif
                            @break
                            {{--                                                    @case('library_member_outsiders')--}}
                            {{--                                                    @if(count($outsiderLMList ))--}}
                            {{--                                                        {{ $outsiderLMList->links() }}--}}

                            {{--                                                        @php $noDataAvailable = false @endphp--}}
                            {{--                                                    @endif--}}
                            {{--                                                    @break--}}
                            @default
                            @if(count($studentLMList))
                                {{--{{ $studentLMList->links() }}--}}

                                @php $noDataAvailable = false @endphp
                            @endif
                            @break
                        @endswitch

                        @if($noDataAvailable)
                            <div class="alert alert-danger text-center" role="alert">
                                No member found !!!
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- register modal-->
    <div id="memberRegistration" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="memberRegistrationTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="memberRegistrationTitle" style="color: black">Member Registration</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <form id="memberRegistrationForm" method="POST" enctype="multipart/form-data" action="{{ route('register.library.member') }}">
                    {{ csrf_field() }}
                    <div class="modal-body">
                    <div class="row" style="padding: 10px">
                        <div class="col-12">
                            <label class="switch switch-border switch-primary p-1">
                                Single
                                <input class="changeStatus" type="checkbox" id="checkSingle" name="checkSingle" data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                <span class="switch-indicator"></span>
                                <span class="switch-description"></span>
                            </label>

                        </div>
                        <div class="col-12 ui-front" id="singleMember" hidden>
                            <label class="text-success form-label" for="memberName">Single Member Name</label>
                            <input type="text" name="unique_id" value="" class="form-control" id="search" placeholder="min 4 character">
                        </div>
                        <div class="col-12" id="multiMember">
                            <label class="text-success form-label" for="memberName">Member Name</label>
                            <select name="memberName[]" id="memberName" class="form-control select2" multiple>
                                @if($type=="teachers")
                                    <optgroup label="Teacher" id="memberTeacher" >
                                        @foreach($teacherList as $teacher)
                                            <option value="teacher_{{ Hashids::encode($teacher['id'])}}"> {{ $teacher['first_name'].' '.$teacher['last_name'] }} ( {{ $teacher['id_no'] }} ) </option>
                                        @endforeach
                                    </optgroup>
                                @elseif($type=="students")
                                    <optgroup label="Student" id="memberStudent">
                                        @foreach($studentList as $student)
                                            <option value="student_{{ Hashids::encode($student['id'])}}"> {{ $student['first_name'].' '.$student['last_name'] }} ( {{ $student['class_name'].' - '.$student['section_name'] }} )[ {{$student['id_no']}} ] </option>
                                            {{--                                        <option value="student_{{ Hashids::encode($student->lm_ref_id)}}"> {{ $student->student_first_name.' '.$student->student_last_name }} ( {{ $student->class_name.' - '.$student->section_name }} )[ {{$student->unique_id}} ] </option>--}}
                                        @endforeach
                                    </optgroup>
                                @else
                                @endif
                            </select>
                            <small class="text-danger" id="errorMemberName"></small>
                            <label class="switch switch-border switch-primary p-1">
                                Check All
                                <input class="changeStatus" type="checkbox" id="checkall" value=""  name="" data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">

                                <span class="switch-indicator"></span>
                                <span class="switch-description"></span>
                            </label>
                        </div>
                        <div class="col-6">
                            <label class="text-success form-label" for="membershipExpiryDate">Membership Expiry Date</label>
                            <input type="text" id="membershipExpiryDate" name="membershipExpiryDate" class="form-control my_date_picker" required>
                      {{--      <input type="date" id="membershipExpiryDate" name="membershipExpiryDate" class="form-control" required>--}}
                            <small class="text-danger" id="errorMembershipExpiryDate"></small>
                        </div>
                        <div class="col-6">
                            <label class="text-success form-label" for="">Member Status</label>
                            <br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="membershipStatus" id="membershipStatusY" value="active" checked required>
                                <label class="form-check-label" for="membershipStatusY">Active</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="membershipStatus" id="membershipStatusN" value="disabled">
                                <label class="form-check-label" for="membershipStatusN">Disabled</label>
                            </div>
                            <small class="text-danger" id="errorMembershipStatus"></small>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer" align="right">
                                <button type="submit" id="" class="btn btn-primary">Register</button>
{{--                                <button type="button" id="submitMemberRegistrationForm" class="btn btn-primary">Register</button>--}}
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--library member history modal-->
    <div id="libraryMemberHistoryee" class="modal fade">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Library Member Book Issue History</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="row" style="padding: 10px">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light text-center">
                                <tr>
                                    {{--<th>Sl no</th>--}}
                                    <th>Book</th>
                                    <th>Book Copy ID</th>
                                    <th>Book Issue Unique ID</th>
                                    <th>Issued On</th>
                                    <th>Issued To</th>
                                    <th>Returned On</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Penalty</th>
                                    <th>Penalty Paid</th>
                                </tr>
                                </thead>
                                <tbody id="historyId">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--renew membership modal-->
    <div id="editLibraryMenber" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Renew Library Member</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('renew.member.info.by.id') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="memId" id="libMemIdEdit">
                    <div class="row mt-4">
                        <div class="col-12" style="padding-bottom: 10px">
                            <div class="row">
                                <div class="col-12">
                                    <label class="text-success form-label" for="fullName">Membership Expiry Date</label>
                                    <input type="date" id="expdate" name="expDate" class="form-control">
                                    <small class="text-danger" id="errorFullName"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



@endsection

@section('custom-script')

    <script src="{{ asset('static1/vue/axios.js') }}"></script>
    <script src="{{ asset('static1/js/jquery/jquery.chain.js') }}"></script>
    <script src="{{ asset('views/library/members/index.js') }}"></script>


    <script>
        function ajaxDelete(ID){
            let r = confirm("Do you want to delete");
            if (r == true) {
                $.ajax({
                    type  : "GET",
                    url     : "{{route('delete-member')}}",
                    dataType: "json",
                    data: {
                        member_id   :   ID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                           // $('#incident' + ID).remove();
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

        $(function () {
            $('#memberName').select2({
                dropdownParent: $('#memberRegistration')
            });

            $('#checkall').click(function() {
                if($("#checkall").is(':checked') ){
                    console.log('if');
                    $("#memberName option").prop("selected","selected");
                    $("#memberName").trigger("change");
                }else{
                    console.log('else');
                    $("#memberName").val('').change();
                }

            });

            $('#checkSingle').click(function() {
                if($("#checkSingle").is(':checked') ){
                   $('#singleMember').prop('hidden',false);
                   $('#multiMember').prop('hidden',true);
                }else{
                    $('#singleMember').prop('hidden',true);
                    $('#multiMember').prop('hidden',false);
                }

            });

            @if($selectedMemberType=="students")
                var path = "{{ route('search-students') }}";
            @elseif($selectedMemberType=="teachers")
                var path = "{{ route('search-teachers') }}";
            @endif
            $( "#search" ).autocomplete({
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
                                response(data);
                            }
                        });
                    }
                },
                select: function (event, ui) {
                    $('#search').val(ui.item.id_no);
                    console.log(ui.item);
                    return false;
                }
            });


        });


        function deleteLibraryMember(mId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Disable Library Member?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Disable!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('delete.member.info.by.id')}}",
                        dataType : "json",
                        data: {
                            memId     :   mId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="disabled") {
                                console.log("Item disabled successfully");

                                Swal.fire(
                                    'Disabled!',
                                    'Member Disabled Successfully!',
                                    'success'
                                );

                                window.location.reload();

                            }
                            else if (response.status==="issued") {
                                Swal.fire(
                                    'Error!',
                                    'Book Issued to member. Cannot Disable Member',
                                    'error'
                                );
                            }
                            else if (response.status==="penalty") {
                                Swal.fire(
                                    'Error!',
                                    'Penalty pending for member. Cannot Disable Member',
                                    'error'
                                )
                            }
                            else if (response.status==="exists") {
                                Swal.fire(
                                    'Error!',
                                    'Member does not exists',
                                    'error'
                                )
                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again.',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            });

            // $("#libMemId").val(mId);
            // $('#deleteLibraryMember').modal('show');
        }

        function libraryMemberHistory(mId)
        {
            $.ajax({
                type: 'get',
                url: '{{ route('issue.history.member.by.id')}}',
                dataType: 'JSON',
                data: { id : mId },
                success: function(data){
                    if(data.status === 'success') {

                        $('#historyId').empty();
                        $.each( data.issueHistory, function( key, value ) {
                            console.log(data.issueHistory);
                            if(value.book_return_date == null){

                            }
                            $('#historyId').append(
                                '<tr>' +
                                '<td>' + value.book_title + '</td>' +
                                '<td>' + value.book_copy_unique_id + '</td>' +
                                '<td>' + value.bim_unique_id +'</td>' +
                                '<td>' + value.book_issued_from +'</td>' +
                                '<td>' + value.book_issued_to +'</td>' +
                                '<td>' +(value.book_return_date != null? value.book_return_date : "Not Returned") +'</td>' +
                                '<td>' + value.bi_status +'</td>' +
                                '<td>' +(value.bi_return_remarks != null? value.bi_return_remarks : "--") +'</td>' +
                                '<td>' +(value.bi_penalty != null? value.bi_penalty : "--") +'</td>' +
                                '<td>' +(value.bi_penalty_paid != null? value.bi_penalty_paid : "--") +'</td>' +
                                '</tr>'
                            );
                        });

                    }
                },
                error: function(){

                }
            });
            $('#libraryMemberHistoryee').modal('show');

        }


        function editLibraryMember(mId)
        {
            $("#libMemIdEdit").val(mId);
            $('#editLibraryMemberee').modal('show');
        }

        function enableLibraryMember(mId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Enable Library Member?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Enable!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('enable.member.info.by.id')}}",
                        dataType : "json",
                        data: {
                            memId     :   mId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="enabled") {
                                console.log("Item disabled successfully");

                                Swal.fire(
                                    'Enabled!',
                                    'Member Enabled Successfully!',
                                    'success'
                                );

                                window.location.reload();

                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again.',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            });



            // $("#libMemIdE").val(mId);
            // $('#enableLibraryMember').modal('show');
        }

        $(document).ready(function () {

            $('#memberTypeFilter').on('change',function(){
                $('#memberTypeFilterFormSee').submit();
            });
            $('#section').on('change',function(){
                $('#memberTypeFilterFormSee').submit();
            });

            $("#clas").change(function () {
                var cid = $("#clas").val();
                var url = "{{route('retrieve-section')}}";

                $.get(url, {ClasId  :  cid}, function (data) {
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data.allSection, function (index, sectionObj) {
                        $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                    });
                })
            });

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
                        },
                            // { width: '3%', targets: 0 },
                            // { width: '8%', targets: 1 },
                            // { width: '5%', targets: 2 },
                            // { width: '15%', targets: 3 },
                            // { width: '3%', targets: 4 },
                            // { width: '5%', targets: 5 },
                        ],

                    });
                }
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });


    </script>
@endsection
