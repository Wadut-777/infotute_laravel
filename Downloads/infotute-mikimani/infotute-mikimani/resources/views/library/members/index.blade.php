@extends('layouts.UI.master')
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
            margin-top: 14%;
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

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Library Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Library Members</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Search Member</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <form method="POST" action="{{ route('view.library.member.list') }}">
                                                {{ csrf_field() }}
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-3 col-12 form-group">
                                                        {{--                    <label>Search By</label>--}}
                                                        <select class="form-control" name="searchBy">
                                                            <option value="" disabled>Please Select Search Category</option>
                                                            <option value="member_id" {{ (old('searchBy') === 'member_id') ? 'selected': '' }}>Member ID</option>
                                                            <option value="member_name" {{ (old('searchBy') === 'member_name') ? 'selected': '' }}>Member Name</option>
                                                            <option value="contact_number" {{ (old('searchBy') === 'contact_number') ? 'selected': '' }}>Contact Number</option>
                                                            <option value="email" {{ (old('searchBy') === 'email') ? 'selected': '' }}>Email ID</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-12 form-group">
                                                        <select name="memberTypeFilter" id="memberTypeFilterSearch" class="form-control">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Library Members List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-6" align="left" style="padding-bottom: 10px">
                                                    <form method="POST" action="{{ route('view.library.member.list') }}" id="memberTypeFilterFormSee">
                                                        {{ csrf_field() }}
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-3">
                                                                    <label for="memberTypeFilter">Member Type</label>
                                                                </div>
                                                                <div class="col-3">
                                                                    <select name="memberTypeFilter" id="memberTypeFilter" class="form-control">
                                                                        <option value="students" {{ ($selectedMemberType === 'students')? 'selected': '' }}>Student</option>
                                                                        <option value="teachers" {{ ($selectedMemberType === 'teachers')? 'selected': '' }}>Teacher</option>
                                                                        {{--                                                                        <option value="library_member_outsiders" {{ ($selectedMemberType === 'library_member_outsiders')? 'selected': '' }}>Outsider</option>--}}
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-6" align="right" style="padding-bottom: 10px">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#memberRegistration">Register New Member</button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped display w-100 data-table">
                                                    <thead style="text-align: center">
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

                                                        @foreach($teacherLMList as $teacherLM)
                                                            <tr>
                                                                <td>{{ $loop->iteration }}</td>
                                                                <td>{{ $teacherLM->lm_unique_id }}</td>
                                                                <td>
                                                                    {{ $teacherLM->teacher_first_name.' '.$teacherLM->teacher_last_name }}
                                                                    <br>
                                                                    @if($teacherLM->teacher_photo && $teacherLM->teacher_photo != 'dummy_user.png' )
                                                                        <a href="{{ asset('storage/teachers/photo/'.$teacherLM->teacher_photo) }}" class="tooltip--triangle" data-tooltip="view photo"><i class="fa fa-picture-o" aria-hidden="true"></i></a>
                                                                    @endif
                                                                </td>
                                                                <td>{{ $teacherLM->teacher_phone }}</td>
                                                                <td>{{ $teacherLM->teacher_email }}</td>
                                                                <td class="text-center">{{ \Carbon\Carbon::parse($teacherLM->lm_activation_date)->format('d-m-Y') }}</td>
                                                                <td class="text-center">{{ \Carbon\Carbon::parse($teacherLM->lm_expiry_date)->format('d-m-Y') }}</td>
                                                                <td class="text-center">{{ $teacherLM->lm_status }}</td>
                                                                <td>
                                                                    <a  id="libraryMemberHistory" data-toggle="modal" onclick="libraryMemberHistory({{$teacherLM->lm_id}})" data-target="#libraryMemberHistoryee" class="tooltip--triangle" data-tooltip="view"><i class="fa fa-eye " aria-hidden="true" style="color: #fdb901"></i></a>
                                                                    @if($teacherLM->lm_expiry_date < Carbon\Carbon::now())
                                                                        <a href="" id="editLibraryMember" data-toggle="modal" onclick="editLibraryMember({{$teacherLM->lm_id}})" data-target="#editLibraryMenber" class="tooltip--triangle" data-tooltip="renew"><i class="mdi mdi-autorenew" style="color: #0b7ec4;font-size: 17px"></i></a>
                                                                    @endif
                                                                    @if($teacherLM->lm_status == 'active')
                                                                        <a href="" id="deleteCopy" data-toggle="modal" onclick="deleteLibraryMember({{$teacherLM->lm_id}})" data-target="#deleteLibraryMenber" class="tooltip--triangle" data-tooltip="disable"><i class="fa fa-toggle-off" aria-hidden="true" style="color: red"></i></a>
                                                                    @elseif($teacherLM->lm_status == 'disabled')
                                                                        <a href="" id="deleteCopy" data-toggle="modal" onclick="enableLibraryMember({{$teacherLM->lm_id}})" data-target="#deleteLibraryMenber" class="tooltip--triangle" data-tooltip="enable"><i class="fa fa-toggle-on" aria-hidden="true" style="color: green"></i></a>
                                                                    @endif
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
                                                                    {{ $studentLM->student_first_name.' '.$studentLM->student_last_name }} <br>
                                                                    @if($studentLM->student_photo && $studentLM->student_photo != 'dummy_user.png' )
                                                                        <a href="{{ $studentLM->student_photo }}" class="tooltip--triangle" data-tooltip="view photo"><i class="fa fa-picture-o" aria-hidden="true"></i></a>
                                                                    @endif
                                                                </td>
                                                                <td>{{ $studentLM ->student_phone }}</td>
                                                                <td>{{ $studentLM->student_email }}</td>
                                                                <td class="text-center">{{ \Carbon\Carbon::parse($studentLM->lm_activation_date)->format('d-m-Y') }}</td>
                                                                <td class="text-center">{{ \Carbon\Carbon::parse($studentLM->lm_expiry_date)->format('d-m-Y') }}</td>
                                                                <td class="text-center">{{ $studentLM->lm_status }}</td>
                                                                <td>
                                                                    <a id="libraryMemberHistory" data-toggle="modal" onclick="libraryMemberHistory({{$studentLM->lm_id}})" data-target="#libraryMemberHistoryee" class="tooltip--triangle" data-tooltip="view"><i class="fa fa-eye" aria-hidden="true" style="color: #fdb901"></i></a>
                                                                    @if($studentLM->lm_expiry_date < Carbon\Carbon::now())
                                                                        <a href="" id="editLibraryMember" data-toggle="modal" onclick="editLibraryMember({{$studentLM->lm_id}})" data-target="#editLibraryMenber" class="tooltip--triangle" data-tooltip="renew"><i class="mdi mdi-autorenew" style="color: #0b7ec4;font-size: 17px"></i></a>
                                                                    @endif
                                                                    @if($studentLM->lm_status == 'active')
                                                                        <a href="" id="deleteCopy" data-toggle="modal" onclick="deleteLibraryMember({{$studentLM->lm_id}})" data-target="#deleteLibraryMenber" class="tooltip--triangle" data-tooltip="disable"><i class="fa fa-toggle-off" aria-hidden="true" style="color: red"></i></a>
                                                                    @elseif($studentLM->lm_status == 'disabled')
                                                                        <a href="" id="deleteCopy" data-toggle="modal" onclick="enableLibraryMember({{$studentLM->lm_id}})" data-target="#deleteLibraryMenber" class="tooltip--triangle" data-tooltip="enable"><i class="fa fa-toggle-on" aria-hidden="true" style="color: green"></i></a>
                                                                    @endif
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
                                                        {{ $studentLMList->links() }}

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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- register modal-->
    <div id="memberRegistration" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="memberRegistrationTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="memberRegistrationTitle">Member Registration</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="memberRegistrationForm" method="POST" enctype="multipart/form-data" action="{{ route('register.library.member') }}">
                    {{ csrf_field() }}
                    <div class="row" style="padding: 10px">
                        <div class="col-12">
                            <label for="memberName">Member Name</label>
                            <select name="memberName[]" id="memberName" class="form-control select2" multiple>
                                <optgroup label="Teacher" id="memberTeacher" >
                                    @foreach($teacherList as $teacher)
                                        <option value="teacher_{{ Hashids::encode($teacher->id)}}"> {{ $teacher->teacher_first_name.' '.$teacher->teacher_last_name }} ( {{ $teacher->unique_id }} ) </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Student" id="memberStudent">
                                    @foreach($studentList as $student)
                                        <option value="student_{{ Hashids::encode($student->lm_ref_id)}}"> {{ $student->student_first_name.' '.$student->student_last_name }} ( {{ $student->class_name.' - '.$student->section_name }} )[ {{$student->unique_id}} ] </option>
                                    @endforeach
                                </optgroup>
                            </select>
                            <small class="text-danger" id="errorMemberName"></small>
                        </div>
                        <div class="col-6">
                            <label for="membershipExpiryDate">Membership Expiry Date</label>
                            <input type="date" id="membershipExpiryDate" name="membershipExpiryDate" class="form-control" required>
                            <small class="text-danger" id="errorMembershipExpiryDate"></small>
                        </div>
                        <div class="col-6">
                            <label for="">Member Status</label>
                            <br>
                            <label class="radio-inline">
                                <input type="radio" name="membershipStatus" id="membershipStatusY" value="active" checked required> Active
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="membershipStatus" id="membershipStatusN" value="disabled" required> Disabled
                            </label>
                            <small class="text-danger" id="errorMembershipStatus"></small>
                        </div>
                        <div class="col-12">
                            <div class="modal-footer" align="right">
                                <button type="button" id="submitMemberRegistrationForm" class="btn btn-primary">Register</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--library member history modal-->
    <div id="libraryMemberHistoryee" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Library Member Book Issue History</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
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
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Renew Library Member</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('renew.member.info.by.id') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="memId" id="libMemIdEdit">
                    <div class="row mt-4">
                        <div class="col-12" style="padding-bottom: 10px">
                            <div class="row">
                                <div class="col-6">
                                    <label for="fullName">Membership Expiry Date</label>
                                    <input type="date" id="expdate" name="expDate" style="height: 35px" class="form-control">
                                    <small class="text-danger" id="errorFullName"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger" >Update</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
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
