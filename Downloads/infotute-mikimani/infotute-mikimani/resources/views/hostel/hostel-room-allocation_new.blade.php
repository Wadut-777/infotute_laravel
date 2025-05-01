@extends('layouts_new.master')

@section('title')
    Hostel Rooms Allocation
@endsection

@section('custom-css')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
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
                            <img src="{{asset("/new_UI/images/hostel.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Hostel Room Allocation</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Hostel</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Hostel Room Allocation</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('hostel.hostel_sidemenu_new')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 be-3 border-success">
                                    <form id="myForm" action="{{route('retrieve-all-students')}}" method="post">
                                        @csrf
                                        <div class="row">
                                            @if($show==0)
                                                @include('deptclass.academic_header')
                                            @else
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="clas">Class</label>
                                                        <select id="clas" class="form-control select2" name="clas" required>
                                                            <option value="" selected disabled hidden>Select a Class</option>
                                                            @foreach($allClasses as $singleClass)
                                                                <option value="{{$singleClass->id}}" @if($clas==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="section">Section</label>
                                                        <select id="section" class="form-control select2" name="section" required>
                                                            <option value="" selected disabled hidden>Select a Section</option>
                                                            @foreach($allClassSections as $singleSection)
                                                                <option value="{{$singleSection->id}}" @if($section==$singleSection->id) selected @endif>{{$singleSection->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary" style="margin-top: 22px;">
                                                    <i class="fe fe-search mr-2">Retrieve</i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-4">
                                    <form action="{{route('search-student-hostel-room-allocation')}}" method="get">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Unique Id/Student Name</label>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" name="unique_id" value="{{--{{$unique_id}}--}}" class="typeahead form-control" id="search" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-primary" style="">Retrieve</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            @if($show==1)
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="table-responsive" style="margin-top: 4%;">
                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>Name</th>
                                                    <th>Unique Id</th>
                                                    <th>Hostel</th>
                                                    <th>Hostel Room</th>
                                                    <th>Price</th>
                                                    @can('hostel-write')<th>Assign Hostel</th>@endcan
                                                    <th>Payment History</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl=0; @endphp
                                                @foreach($allStudents as $index=>$singleStudent)
                                                    <tr>
                                                        <td>{{++$index}}</td>
                                                        <td>
                                                            <span>{{$singleStudent['first_name']}} {{$singleStudent['last_name']}}</span>
                                                            {{--<a href="{{route('single-student-hostel',$singleStudent['id'])}}">{{$singleStudent['first_name']}} {{$singleStudent['last_name']}}</a></td>--}}
                                                        <td>{{$singleStudent['id_no']}}</td>
                                                        @php $flag       =   0; @endphp
                                                        @php $hostel     =   0; @endphp
                                                        @php $hostelRoom =   0; @endphp
                                                        @foreach($allStudentsHostelRoomAllocated as $singleStudentHostelRoomAllocated)
                                                            @if($singleStudentHostelRoomAllocated->student_id==$singleStudent['id'])
                                                                @php $flag       =   $singleStudent['id']; @endphp
                                                                @php $hostel     =   $singleStudentHostelRoomAllocated->hostel_name; @endphp
                                                                @php $hostelRoom =   $singleStudentHostelRoomAllocated->room_number; @endphp
                                                                @php $RoomPrice =   $singleStudentHostelRoomAllocated->price; @endphp
                                                                @php $vacated_on = \App\models\Hostel\HostelRoomAllocation::where(['student_id' => $singleStudent['id']])->latest('created_at')->first() ;
$hostelRoom_new = \App\models\Hostel\HostelRoom::where(['id' => $vacated_on->hostel_room_id])->first();
 @endphp
                                                            @else

                                                            @endif
                                                        @endforeach
                                                        <td>
                                                            @if($flag==$singleStudent['id'])
                                                                @if($vacated_on->vacated_on == null)
                                                                    {{$hostel}}
                                                                @endif
                                                            @else

                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($flag==$singleStudent['id'])
                                                                @if($vacated_on->vacated_on == null)
                                                                {{$hostelRoom_new->room_number}}
                                                                @endif
                                                            @else

                                                            @endif

                                                        </td>
                                                        <td>
                                                            @if($flag==$singleStudent['id'])
                                                                @if($vacated_on->vacated_on == null)
                                                                {{$vacated_on->price}}
                                                                @endif
                                                            @else

                                                            @endif
                                                        </td>
                                                        @can('hostel-write')
                                                            @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <td>
                                                                    @if($FinanceModuleAccountFee <> null && $FinanceModuleAccountFee->fees_id <> null)
                                                                        @if($flag==$singleStudent['id'])

                                                                        @if($vacated_on->vacated_on == null)
                                                                                <span class="badge badge-pill badge-warning" data-bs-toggle="modal" data-bs-target="#myModalEdit" onclick="getStudentID('{{$singleStudent['id']}}','edit')">Change</span>
                                                                                <span class="badge badge-pill badge-danger" data-bs-toggle="modal" data-bs-target="#myModalVacate" onclick="getStudentID('{{$singleStudent['id']}}','new')">Vacate</span>


                                                                            @else
                                                                                @if($flag==$singleStudent['id'])
                                                                                    <span class="badge badge-pill badge-danger">vacated_on : {{$vacated_on->vacated_on}}</span>
                                                                                @else
                                                                                @endif
                                                                                <span class="badge badge-pill badge-primary" data-bs-toggle="modal" data-bs-target="#myModal" onclick="getStudentID('{{$singleStudent['id']}}','new')">ReAssign Hostel</span>
                                                                            @endif
                                                                        @else
                                                                            <span class="badge badge-pill badge-primary" data-bs-toggle="modal" data-bs-target="#myModal" onclick="getStudentID('{{$singleStudent['id']}}','new')">Assign Hostel</span>
                                                                        @endif
                                                                    @else
                                                                        <span style="color: red">Fees not Mapped</span>
                                                                    @endif
                                                                </td>
                                                            @endif
                                                        @endcan
                                                        <td>
                                                            <a class="tooltip-toggle" data-tooltip="History" href="{{route('retrieve-user-payments','unique_id='.$singleStudent['id_no'])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>
{{--                                                            <a class="tooltip-toggle" data-tooltip="History" href="{{route('single-student-hostel',$singleStudent['id'])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>--}}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($show==2)
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="table-responsive" style="margin-top: 4%;">
                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>Name</th>
                                                    <th>Unique Id</th>
                                                    <th>Hostel</th>
                                                    <th>Hostel Room</th>
                                                    <th>Price</th>
                                                    @can('hostel-write')<th>Assign Hostel</th>@endcan
                                                    <th>Payment History</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            <span>{{$allStudents['first_name']}} {{$allStudents['middle_name']}} {{$allStudents['last_name']}}</span>
                                                            {{--<a href="{{route('single-student-hostel',$singleStudent['id'])}}">{{$singleStudent['first_name']}} {{$singleStudent['last_name']}}</a></td>--}}
                                                        <td>{{$allStudents['id_no']}}</td>
                                                        @php $flag       =   0; @endphp
                                                        @php $hostel     =   0; @endphp
                                                        @php $hostelRoom =   0; @endphp
                                                        @foreach($allStudentsHostelRoomAllocated as $singleStudentHostelRoomAllocated)
                                                            @if($singleStudentHostelRoomAllocated->student_id==$allStudents['id'])
                                                                @php $flag       =   $allStudents['id']; @endphp
                                                                @php $hostel     =   $singleStudentHostelRoomAllocated->hostel_name; @endphp
                                                                @php $hostelRoom =   $singleStudentHostelRoomAllocated->room_number; @endphp
                                                                @php $RoomPrice =   $singleStudentHostelRoomAllocated->price; @endphp
                                                                @php $vacated_on = \App\models\Hostel\HostelRoomAllocation::where(['student_id' => $allStudents['id']])->first() ;
$hostelRoom_new = \App\models\Hostel\HostelRoom::where(['id' => $vacated_on->hostel_room_id])->first();
                                                                @endphp
                                                            @else

                                                            @endif
                                                        @endforeach
                                                        <td>
                                                            @if($flag==$allStudents['id'])
                                                                @if($vacated_on->vacated_on == null)
                                                                    {{$hostel}}
                                                                @endif
                                                            @else

                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($flag==$allStudents['id'])
                                                                @if($vacated_on->vacated_on == null)
                                                                    {{$hostelRoom_new->room_number}}
                                                                @endif
                                                            @else

                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($flag==$allStudents['id'])
                                                                @if($vacated_on->vacated_on == null)
                                                                    {{$vacated_on->price}}
                                                                @endif
                                                            @else

                                                            @endif
                                                        </td>
                                                        @can('hostel-write')
                                                            @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <td>
                                                                    @if($FinanceModuleAccountFee <> null && $FinanceModuleAccountFee->fees_id <> null)
                                                                    @if($flag==$allStudents['id'])
                                                                            @if($vacated_on->vacated_on == null)
                                                                                <span class="badge badge-pill badge-warning" data-bs-toggle="modal" data-bs-target="#myModalEdit" onclick="getStudentID('{{$allStudents['id']}}','edit')">Change</span>
                                                                                <span class="badge badge-pill badge-danger" data-bs-toggle="modal" data-bs-target="#myModalVacate" onclick="getStudentID('{{$allStudents['id']}}','new')">Vacate</span>


                                                                            @else
                                                                                @if($flag==$allStudents['id'])
                                                                                    <span class="badge badge-pill badge-danger">vacated_on : {{$vacated_on->vacated_on}}</span>
                                                                                @else
                                                                                @endif
                                                                                <span class="badge badge-pill badge-primary" data-bs-toggle="modal" data-bs-target="#myModal" onclick="getStudentID('{{$allStudents['id']}}','new')">ReAssign Hostel</span>
                                                                            @endif
                                                                    @else
                                                                        <span class="badge badge-pill badge-primary" data-bs-toggle="modal" data-bs-target="#myModal" onclick="getStudentID('{{$allStudents['id']}}','new')">Assign Hostel</span>
                                                                    @endif
                                                                    @else
                                                                        <span style="color: red">Fees not generated</span>
                                                                    @endif

                                                                </td>
                                                            @endif
                                                        @endcan
                                                        <td>
                                                            <a class="tooltip-toggle" data-tooltip="History" href="{{route('retrieve-user-payments','unique_id='.$allStudents['id_no'])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>
{{--                                                            <a class="tooltip-toggle" data-tooltip="History" href="{{route('single-student-hostel',$allStudents['id'])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a></td>--}}
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <form id="myForm" action="{{route('allocate-hostel-room')}}" method="post">
        @csrf
        <!-- Modal -->
            <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Allocate Hostel Room</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel : </label>
                                        <select name="hostel" id="hostel" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Hostel</option>
                                            @foreach($retrieveAllHostels as $retrieveSingleHostel)
                                                <option value="{{$retrieveSingleHostel->id}}">{{$retrieveSingleHostel->hostel_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Floor : </label>
                                        <select name="hostelFloor" id="hostelFloor" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select Floor</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel Room : </label>
                                        <select name="hostelRoom" id="hostelRoom" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Room</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Room Price</label>
                                        <select name="hostelPrice" id="hostelPrice" class="form-control">
                                            <option value="" selected="" disabled="" hidden=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <p id="capacity" hidden>
                                        <span>Capacity :</span>
                                        <span id="hostelRoomCapacity"></span>
                                        <span>Remaining :</span>
                                        <span id="hostelRoomCapacityRemaining"></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Assign Date</label>
                                        <input type="date" class="form-control" name="assign_date" {{--value="{{\Carbon\Carbon::now()->startOfmonth()->format('d-m-Y')}}"--}}>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input id="studentId" name="studentId" type="hidden" value="">
                                <button id="btnSave" type="submit" class="btn btn-primary" disabled>Add To Room</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

{{--        <form id="myForm" action="{{route('update-allocated-hostel-room')}}" method="post">--}}
        <form id="myForm" action="{{route('allocate-hostel-room')}}" method="post">
        @csrf
        <!-- Modal -->
            <div class="modal fade" id="myModalEdit" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Change Hostel Room</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel</label>
                                        <select name="hostel" id="editHostel" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Hostel</option>
                                            @foreach($retrieveAllHostels as $retrieveSingleHostel)
                                                <option value="{{$retrieveSingleHostel->id}}">{{$retrieveSingleHostel->hostel_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Floor : </label>
                                        <select name="hostelFloor" id="editHostelFloor" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select Floor</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel Room : </label>
                                        <select name="hostelRoom" id="editHostelRoom" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Room</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Room Price</label>
                                        <select name="hostelPrice" id="editHostelPrice" class="form-control">
                                            <option value="" selected="" disabled="" hidden=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <p id="editCapacity">
                                        <span>Capacity :</span>
                                        <span id="editHostelRoomCapacity"></span>
                                        <span>Remaining :</span>
                                        <span id="editHostelRoomCapacityRemaining"></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Assign Date</label>
                                        <input type="date" class="form-control" name="assign_date"  {{--value="{{\Carbon\Carbon::now()->startOfmonth()->format('d-m-Y')}}"--}}>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input id="editStudentId" name="studentId" type="hidden" value="">
                            <button id="btnUpdate" type="submit" class="btn btn-primary" disabled>Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <form id="myForm" action="{{route('vacate-hostel-room-allocation')}}" method="get">
        @csrf
        <!-- Modal -->
            <div class="modal fade" id="myModalVacate" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Vacate Room</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Vacate Date</label>
                                        <input type="date" class="form-control" name="vacate_date"  {{--value="{{\Carbon\Carbon::now()->startOfmonth()->format('d-m-Y')}}"--}}>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input id="VacateStudentId" name="studentID" type="hidden" value="">
                            <button type="submit" class="btn btn-primary">Vacate</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>


    {{--<div class="container">
        <span id="msg" style="color: green"></span>

        <div class="card">
            <div class="card-header">
                <span>Hostel Room Allocation</span>
            </div>
            <div class="card-body">
                <form id="myForm" action="{{route('retrieve-all-students')}}" method="post">
                    @csrf
                    <div class="row">
                        @if($show==0)
                            @include('deptclass.academic_header')
                        @elseif($show==1)
                            <div class="col-md-1">
                                <span>Class:</span>
                            </div>
                            <div class="col-md-3">
                                <select id="clas" name="clas" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Class</option>
                                    @foreach($allDept as $singleDept)
                                        <optgroup label="{{$singleDept->name}}">
                                            @foreach($allClasses as $singleClass)
                                                @if($singleClass->departmentid==$singleDept->id)
                                                    @if($clas==$singleClass->id)
                                                        <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                    @else
                                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                    <optgroup label="No Department">
                                        @foreach($allClasses as $singleClass)
                                            @if($singleClass->departmentid==null)
                                                @if($clas==$singleClass->id)
                                                    <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                @else
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                            @endif
                                        @endforeach
                                    </optgroup>

                                </select>
                            </div>
                            <div class="col-md-1">
                                <span>Section:</span>
                            </div>
                            <div class="col-md-3">
                                <select id="section" name="section" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Section</option>
                                    @foreach($allClassSections as $singleSection)
                                        @if($section==$singleSection->id)
                                            <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                        @else
                                            <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="col-md-4">
                            <input type="submit" value="Get" class="btn-lg btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($show==1)
            <div class="card-body" style="margin-top: 1%">
                <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                    <tr>
                        <th>sl.no</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Hostel</th>
                        <th>Hostel Room</th>
                        @can('hostel-write')<th>Assign Hostel</th>@endcan
                    </tr>
                    @php $sl=0; @endphp
                    @foreach($allStudents as $index=>$singleStudent)
                        <tr>
                            <td>{{++$index}}</td>
                            <td><a href="{{route('single-student-hostel',$singleStudent['id'])}}">{{$singleStudent['first_name']}} {{$singleStudent['last_name']}}</a></td>
                            <td>{{$singleStudent['id_no']}}</td>
                            @php $flag       =   0; @endphp
                            @php $hostel     =   0; @endphp
                            @php $hostelRoom =   0; @endphp
                            @foreach($allStudentsHostelRoomAllocated as $singleStudentHostelRoomAllocated)
                                @if($singleStudentHostelRoomAllocated->student_id==$singleStudent['id'])
                                    @php $flag       =   $singleStudent['id']; @endphp
                                    @php $hostel     =   $singleStudentHostelRoomAllocated->hostel_name; @endphp
                                    @php $hostelRoom =   $singleStudentHostelRoomAllocated->room_number; @endphp
                                @else

                                @endif
                            @endforeach
                            <td>
                                @if($flag==$singleStudent['id'])
                                    {{$hostel}}
                                @else

                                @endif
                            </td>
                            <td>
                                @if($flag==$singleStudent['id'])
                                    {{$hostelRoom}}
                                @else

                                @endif
                            </td>
                            @can('hostel-write')
                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <td>
                                        @if($flag==$singleStudent['id'])
                                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#myModalEdit" onclick="getStudentID('{{$singleStudent['id']}}','edit')">Change</button>
                                        @else
                                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#myModal" onclick="getStudentID('{{$singleStudent['id']}}','new')">Assign Hostel</button>
                                        @endif
                                    </td>
                                @endif
                            @endcan
                        </tr>
                    @endforeach

                </table>


            </div>
        @endif

    </div>--}}
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>
        $(function () {
            $('#hostel_warden').removeClass("active show");
            $('#hostel_room_allocation').addClass("active show");

        })
        function getStudentID(sID,type) {
            if(type=='new') {
                $('#studentId').val(sID);
                $('#VacateStudentId').val(sID);
                console.log("save"+sID);
            }
            else if (type=='edit'){
                $('#editStudentId').val(sID);
                console.log("edit"+sID);
                $.ajax({
                    method      :   "GET",
                    url         :   "{{route('edit-hostel-room-allocation')}}",
                    dataType    :   "json",
                    data: {
                        studentID   :   sID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before Send");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("success");
                            $('#editHostelRoom').empty();
                            $.each(response.allHostelRooms,function (index,singleHostelRoom) {
                                $('#editHostelRoom').append('<option value="'+singleHostelRoom.hrid+'">'+singleHostelRoom.hrn+' ( '+singleHostelRoom.hrt+' ) </option>')
                            });
                            $('#editHostelRoom').val(response.hostelRoomId);

                            $.each(response.allHostelFloors,function (index,singleHostelFloor) {
                                $('#editHostelFloor').append('<option value="'+singleHostelFloor.id+'">'+singleHostelFloor.floor_name+' ( Floor : '+singleHostelFloor.floor_number+' ) </option>')
                            });
                            $('#editHostelFloor').val(response.hostelFloorId);

                            $('#editHostel').val(response.hostelId);
                            $('#editHostelRoomCapacity').html(response.hostelRoomCapacity);
                            $('#editHostelRoomCapacityRemaining').html(response.hostelRoomCapacityRemaining);

                            $('#editHostelPrice').empty();

                            $('#editHostelPrice').append('<option value="'+response.retrieveGenPrice+'">General ['+response.retrieveGenPrice+']</option>');
                            $.each(response.retrieveAllPrice,function (index,Obj) {
                                $('#editHostelPrice').append('<option value="'+Obj.price+'">'+Obj.name+ '['+ Obj.price+']'+'</option>')
                            });
                            $("#editHostelPrice").change(function(){
                                $('#btnUpdate').prop('disabled',false);
                            });
                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }
                    },
                    error: function () {
                    }
                })
            }
        }

        /*function getVacatedID(sID) {
                console.log(sID);
                $.ajax({
                    method      :   "GET",
                    url         :   "{{--{{route('vacate-hostel-room-allocation')}}--}}",
                    dataType    :   "json",
                    data: {
                        studentID   :   sID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before Send");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("success");
                            /!*location.reload();*!/
                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }
                    },
                    error: function () {
                    }
                })

        }*/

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
            catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

            //retrieve room capacity an remaining capacity
            $("#hostelRoom").change(function(){
                $('#capacity').prop('hidden',false);
                var hrID     =   $("#hostelRoom").val();
                var url      =   "{{route('retrieve-hostel-room-capacity-and-remaining-capacity')}}";

                $.get(url,{
                    hostelRoomID  :   hrID
                },function (data) {
                    console.log(data.hostelRoomCapacity);
                    $('#hostelRoomCapacity').html(data.hostelRoomCapacity);
                    $('#hostelRoomCapacityRemaining').html(data.hostelRoomCapacityRemaining);
                    $('#hostelPrice').empty();

                    $('#hostelPrice').append('<option value="'+data.retrievePrice+'">General ['+data.retrievePrice+']</option>');
                    $.each(data.retrieveAllPrice,function (index,Obj) {
                        $('#hostelPrice').append('<option value="'+Obj.price+'">'+Obj.name+ '['+ Obj.price+']'+'</option>')
                    });
                    if(data.hostelRoomCapacityRemaining>0){
                        $('#btnSave').prop('disabled',false);
                    }
                })
            });

            $("#editHostelRoom").change(function(){
                var hrID     =   $("#editHostelRoom").val();
                var url      =   "{{route('retrieve-hostel-room-capacity-and-remaining-capacity')}}";
                $('#editCapacity').prop('hidden',false);
                $.get(url,{
                    hostelRoomID  :   hrID
                },function (data) {
                    $('#editHostelRoomCapacity').html(data.hostelRoomCapacity);
                    $('#editHostelRoomCapacityRemaining').html(data.hostelRoomCapacityRemaining);

                    $('#editHostelPrice').empty();

                    $('#editHostelPrice').append('<option value="'+data.retrievePrice+'">General ['+data.retrievePrice+']</option>');
                    $.each(data.retrieveAllPrice,function (index,Obj) {
                        $('#editHostelPrice').append('<option value="'+Obj.price+'">'+Obj.name+ '['+ Obj.price+']'+'</option>')
                    });

                    if(data.hostelRoomCapacityRemaining>0){
                        $('#btnUpdate').prop('disabled',false);
                    }
                })
            });

            //retrieve section based on class
            /*$("#clas").change(function(){
                //alert($("#clas").val());
                var cid     =   $("#clas").val();
                var url     =   "{{route('retrieve-section')}}";

                $.get(url,{
                    ClasId  :   cid
                },function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/

            $("#hostel").change(function(){
                $('#btnSave').prop('disabled',true);
                $('#capacity').prop('hidden',true   );
                var hid     =   $("#hostel").val();
                var url     =   "{{route('retrieve-hostel-floors')}}";

                $.get(url,{
                        hostelId  :   hid
                    },
                    function (data) {
                        $('#hostelFloor').empty();
                        $('#hostelRoom').empty();

                        $('#hostelFloor').append('<option value="" selected disabled hidden>Select Floor</option>');
                        $('#hostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                        $.each(data,function (index,hostelFloor) {
                            $('#hostelFloor').append('<option value="'+hostelFloor.id+'">'+hostelFloor.floor_name+' ( Floor '+hostelFloor.floor_number+')</option>')
                        });
                    })
            });

            //retrieve hostel room based on floor
            $("#hostelFloor").change(function(){
                //alert($("#clas").val());
                var hfid     =   $("#hostelFloor").val();
                var url     =   "{{route('retrieve-hostel-room')}}";

                $.get(url,{
                    hostelFloorID  :   hfid
                },function (data) {
                    $('#hostelRoom').empty();

                    $('#hostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#hostelRoom').append('<option value="'+sectionObj.hrid+'">'+sectionObj.hrn+' ('+sectionObj.hrt+')</option>')
                    });
                })
            });

            $("#editHostel").change(function(){
                $('#btnUpdate').prop('disabled',true);
                $('#editCapacity').prop('hidden',true);

                var hid     =   $("#editHostel").val();
                var url     =   "{{route('retrieve-hostel-floors')}}";

                $.get(url,{
                        hostelId  :   hid
                    },
                    function (data) {
                        $('#editHostelFloor').empty();
                        $('#editHostelRoom').empty();

                        $('#editHostelFloor').append('<option value="" selected disabled hidden>Select Floor</option>');
                        $('#editHostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                        $.each(data,function (index,hostelFloor) {
                            $('#editHostelFloor').append('<option value="'+hostelFloor.id+'">'+hostelFloor.floor_name+' ( Floor '+hostelFloor.floor_number+')</option>')
                        });
                    })
            });

            $("#editHostelFloor").change(function(){
                //alert($("#clas").val());
                var hfid     =   $("#editHostelFloor").val();
                var url     =   "{{route('retrieve-hostel-room')}}";

                $.get(url,{
                    hostelFloorID  :   hfid
                },function (data) {
                    $('#editHostelRoom').empty();

                    $('#editHostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#editHostelRoom').append('<option value="'+sectionObj.hrid+'">'+sectionObj.hrn+' ('+sectionObj.hrt+')</option>')
                    });
                })
            });

        });

        var path = "{{ route('search-students-application') }}";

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
                            console.log(data);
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
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });
    </script>
@endsection
