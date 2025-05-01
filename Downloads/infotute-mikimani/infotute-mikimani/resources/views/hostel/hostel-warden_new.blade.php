{{--@extends('layouts.UI.master')--}}
@extends('layouts_new.master')
@section('title')
    Hostel Warden
@endsection
@section('custom-css')
    <style>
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
                            <a href="javascript:void(0);" class="h3 author-name">Hostel Warden</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Hostel</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Hostel Warden</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-12">
                    <div class="box">
                        <div class="box-body">
                            <div class="inner-all">
                                @include('hostel.hostel_sidemenu_new')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12">
                    <h3><span id="message" style="color: green"></span></h3>
                    <div class="box">
                       {{-- <div class="card-header">
                            <span class="card-title">Hostels Warden</span>
                        </div>--}}
                        <div class="box-body">
                            @if(count($allHostels)>0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>Sl No</th>
                                            <th>Hostel Name</th>
                                            <th>Warden Type</th>
                                            <th>Warden</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        @php $sl    =   0;@endphp
                                        @foreach($allHostels as $singleHostels)
                                            @php $sl++;@endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td>{{$singleHostels->hostel_name}}</td>
                                                <td>
                                                    {{ucwords($singleHostels->warden_type)}}
                                                    @can('hostel-write')
                                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="tooltip-toggle" data-tooltip="Manage" data-bs-toggle="modal" data-bs-target="#hostelWardenTypeChangeModal{{$singleHostels->id}}"><i class="ti ti-pencil" style="margin-left: 4%; color: #bd22bd"></i></a>

                                                            <div class="modal fade" id="hostelWardenTypeChangeModal{{$singleHostels->id}}" role="dialog" style="margin-top: 4%">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                            <h4 class="modal-title col-12 text-center" style="color: black">Manage Hostel Warden Type</h4>
                                                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                            </button>
                                                                        </div>
                                                                        <form action="{{route('update-hostel-warden-type')}}" method="post">
                                                                            @csrf
                                                                            <div class="modal-body">
                                                                                {{--<select name="" id="" class="form-control" onchange="wardenTypeChange(this,'{{$singleHostels->id}}')">--}}
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label">Warden Type</label>
                                                                                    <select name="wardenType" id="manageHostelWarden{{$singleHostels->id}}" class="form-control manageHostelWarden" style="width: 100%">
                                                                                        @if($singleHostels->warden_type=="hostel")
                                                                                            <option value="hostel" selected>Hostel</option>
                                                                                            <option value="floor">Floor</option>
                                                                                            <option value="room">Room</option>
                                                                                        @elseif($singleHostels->warden_type=="floor")
                                                                                            <option value="hostel">Hostel</option>
                                                                                            <option value="floor" selected>Floor</option>
                                                                                            <option value="room">Room</option>
                                                                                        @elseif($singleHostels->warden_type=="room")
                                                                                            <option value="hostel">Hostel</option>
                                                                                            <option value="floor">Floor</option>
                                                                                            <option value="room" selected>Room</option>
                                                                                        @else
                                                                                            <option value="hostel">Hostel</option>
                                                                                            <option value="floor">Floor</option>
                                                                                            <option value="room">Room</option>
                                                                                        @endif
                                                                                    </select>

                                                                                </div>
                                                                                <input type="hidden" name="hostelID" value="{{$singleHostels->id}}">

                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="submit" class="btn btn-primary">Save</button>
                                                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        @endif
                                                    @endcan
                                                </td>
                                                <td>
                                            <span class="badge badge-pill badge-primary" data-bs-toggle="modal" data-bs-target="#hostelFloorModal{{$singleHostels->id}}">
                                                @can('hostel-write')
                                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        Assign Warden
                                                    @else
                                                        Warden
                                                    @endif
                                                @else
                                                    Warden
                                                @endcan
                                            </span>

                                                @can('hostel-write')
                                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <!-- Assign Modal -->
                                                            <div class="modal fade" id="hostelFloorModal{{$singleHostels->id}}" role="dialog" style="margin-top: 4%">

                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                            <h4 class="modal-title col-12 text-center" style="color: black">Manage Hostel Warden</h4>
                                                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            @if($singleHostels->warden_type=="hostel")
                                                                                <label class="text-success form-label">Select a Warden For Entire Hostel:</label>
                                                                                @php $check=0 @endphp
                                                                                <div class="form-group">
                                                                                    <select name="" id="assignWarden" class="form-select select2" onchange="wardenAllocation(this,'hostel','{{$singleHostels->id}}')" style="width: 100%" aria-label="Default select example">
                                                                                        <option value="" selected="" disabled="" hidden="">Select Warden</option>
                                                                                        @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                            @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                    @foreach($hostelWardenAllocation as $singleAll)
                                                                                                        @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID)&&($singleAll->warden_type=="teacher"))
                                                                                                            @php $check=1 @endphp

                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                    @if($check==1)
                                                                                                        <option data-user="teacher" value="{{$singleTeachersFirstName->teacher_ID}}" selected>{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}} [teacher]</option>
                                                                                                        @php $check=0 @endphp
                                                                                                    @else
                                                                                                        <option data-user="teacher" value="{{$singleTeachersFirstName->teacher_ID}}" >{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]</option>
                                                                                                    @endif
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endforeach
                                                                                        @foreach($staff as $single_staff)
                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$single_staff['id'])&&($singleAll->warden_type=="staff"))
                                                                                                    @php $check=1 @endphp

                                                                                                @endif
                                                                                            @endforeach
                                                                                                @if($check==1)
                                                                                                    <option data-user="staff" value="{{$single_staff['id']}}" selected>{{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]</option>
                                                                                                    @php $check=0 @endphp
                                                                                                @else
                                                                                                    <option data-user="staff" value="{{$single_staff['id']}}" >{{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]</option>
                                                                                                @endif
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            @elseif($singleHostels->warden_type=="floor")
                                                                                <table style="width: 100%">
                                                                                    <th>Floor</th>
                                                                                    <th></th>
                                                                                    @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                                        @if($retrieveSingleHostelFloors->hostel_id==$singleHostels->id)
                                                                                            <tr>
                                                                                                <td>{{$retrieveSingleHostelFloors->floor_name}} (Floor-{{$retrieveSingleHostelFloors->floor_number}})</td>
                                                                                                <td>
                                                                                                    @php $check=0 @endphp
                                                                                                    <select name="" id="assignWarden" class="form-control select2" onchange="wardenAllocation(this,'floor','{{$retrieveSingleHostelFloors->id}}')" style="width: 100%">
                                                                                                        <option value="" selected="" disabled="" hidden="">Select Warden</option>
                                                                                                        @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                                            @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                                @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                                    @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                        @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID)&&($singleAll->warden_type=="teacher"))
                                                                                                                            @php $check=1 @endphp

                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @if($check==1)
                                                                                                                        <option data-user="teacher" value="{{$singleTeachersFirstName->teacher_ID}}" selected>{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]</option>
                                                                                                                        @php $check=0 @endphp
                                                                                                                    @else
                                                                                                                        <option data-user="teacher" value="{{$singleTeachersFirstName->teacher_ID}}">{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]</option>
                                                                                                                    @endif
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        @endforeach
                                                                                                        @foreach($staff as $single_staff)
                                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$single_staff['id'])&&($singleAll->warden_type=="staff"))
                                                                                                                    @php $check=1 @endphp

                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                            @if($check==1)
                                                                                                                <option data-user="staff" value="{{$single_staff['id']}}" selected>{{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]</option>
                                                                                                                @php $check=0 @endphp
                                                                                                            @else
                                                                                                                <option data-user="staff" value="{{$single_staff['id']}}" >{{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]</option>
                                                                                                            @endif
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </table>
                                                                            @elseif($singleHostels->warden_type=="room")
                                                                                <table style="width: 100%">
                                                                                    <th>Room</th>
                                                                                    <th></th>
                                                                                    @foreach($hostelFloorRoom as $singleHostelFloorRoom)
                                                                                        @if($singleHostelFloorRoom->hostel_id==$singleHostels->id)
                                                                                            <tr>
                                                                                                <td>{{$singleHostelFloorRoom->room_number}}</td>
                                                                                                <td>
                                                                                                    @php $check=0 @endphp
                                                                                                    <select name="" id="assignWarden" class="form-control select2" onchange="wardenAllocation(this,'room','{{$singleHostelFloorRoom->id}}')" style="width: 100%">
                                                                                                        <option value="" selected="" disabled="" hidden="">Select Warden</option>
                                                                                                        @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                                            @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                                @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                                    @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                        @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID)&&($singleAll->warden_type=="teacher"))
                                                                                                                            @php $check=1 @endphp

                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @if($check==1)
                                                                                                                        <option data-user="teacher" value="{{$singleTeachersFirstName->teacher_ID}}" selected>{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]</option>
                                                                                                                        @php $check=0 @endphp
                                                                                                                    @else
                                                                                                                        <option data-user="teacher" value="{{$singleTeachersFirstName->teacher_ID}}">{{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]</option>
                                                                                                                    @endif


                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        @endforeach
                                                                                                        @foreach($staff as $single_staff)
                                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$single_staff['id'])&&($singleAll->warden_type=="staff"))
                                                                                                                    @php $check=1 @endphp

                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                            @if($check==1)
                                                                                                                <option data-user="staff" value="{{$single_staff['id']}}" selected>{{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]</option>
                                                                                                                @php $check=0 @endphp
                                                                                                            @else
                                                                                                                <option data-user="staff" value="{{$single_staff['id']}}" >{{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]</option>
                                                                                                            @endif
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </table>
                                                                            @endif
                                                                        </div>
                                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    @else
                                                        <!-- view Model-->
                                                            <div class="modal fade" id="hostelFloorModal{{$singleHostels->id}}" role="dialog" style="margin-top: 3%">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                            <h4 class="modal-title">Hostel Warden</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            @if($singleHostels->warden_type=="hostel")
                                                                                @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                    @foreach($teachersLastName as $singleTeachersLastName)
                                                                                        @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID)&&($singleAll->warden_type=="teacher"))
                                                                                                    {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]
                                                                                                @endif
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endforeach
                                                                                @endforeach
                                                                                    @foreach($staff as $single_staff)
                                                                                        @foreach($hostelWardenAllocation as $singleAll)
                                                                                            @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$single_staff['id'])&&($singleAll->warden_type=="staff"))
                                                                                                {{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endforeach
                                                                            @elseif($singleHostels->warden_type=="floor")
                                                                                <table width="100%">
                                                                                    <th>Floor</th>
                                                                                    <th></th>
                                                                                    @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                                        @if($retrieveSingleHostelFloors->hostel_id==$singleHostels->id)
                                                                                            <tr>
                                                                                                <td>{{$retrieveSingleHostelFloors->floor_name}} (Floor-{{$retrieveSingleHostelFloors->floor_number}})</td>
                                                                                                <td>
                                                                                                    @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                                        @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                            @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                                @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                    @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID)&&($singleAll->warden_type=="teacher"))
                                                                                                                        {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]

                                                                                                                    @endif
                                                                                                                @endforeach

                                                                                                            @endif
                                                                                                        @endforeach
                                                                                                    @endforeach
                                                                                                        @foreach($staff as $single_staff)
                                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$single_staff['id'])&&($singleAll->warden_type=="staff"))
                                                                                                                    {{$single_staff['first_name']}} {{$single_staff['last_name']}} [staff]
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        @endforeach
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </table>
                                                                            @elseif($singleHostels->warden_type=="room")
                                                                                <table width="100%">
                                                                                    <th>Room</th>
                                                                                    <th></th>
                                                                                    @foreach($hostelFloorRoom as $singleHostelFloorRoom)
                                                                                        @if($singleHostelFloorRoom->hostel_id==$singleHostels->id)
                                                                                            <tr>
                                                                                                <td>{{$singleHostelFloorRoom->room_number}}</td>
                                                                                                <td>

                                                                                                    @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                                        @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                            @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                                @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                    @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID)&&($singleAll->warden_type=="teacher"))
                                                                                                                        {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}  [teacher]

                                                                                                                    @endif
                                                                                                                @endforeach
                                                                                                            @endif
                                                                                                        @endforeach
                                                                                                    @endforeach
                                                                                                        @foreach($staff as $single_staff)
                                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$single_staff['id'])&&($singleAll->warden_type=="staff"))
                                                                                                                    {{$single_staff['first_name']}} {{$single_staff['last_name']}}  [staff]
                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        @endforeach
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </table>
                                                                            @endif
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    @endif

                                                @else
                                                    <!-- view Model-->
                                                        <div class="modal fade" id="hostelFloorModal{{$singleHostels->id}}" role="dialog" style="margin-top: 3%">
                                                            <div class="modal-dialog">
                                                                <!-- Modal content-->
                                                                <div class="modal-content">
                                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                        <h4 class="modal-title">Hostel Warden</h4>
                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        @if($singleHostels->warden_type=="hostel")
                                                                            @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                @foreach($teachersLastName as $singleTeachersLastName)
                                                                                    @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                        @foreach($hostelWardenAllocation as $singleAll)
                                                                                            @if(($singleAll->type=="hostel")&&($singleAll->type_id==$singleHostels->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endif
                                                                                @endforeach
                                                                            @endforeach
                                                                        @elseif($singleHostels->warden_type=="floor")
                                                                            <table width="100%">
                                                                                <th>Floor</th>
                                                                                <th></th>
                                                                                @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                                    @if($retrieveSingleHostelFloors->hostel_id==$singleHostels->id)
                                                                                        <tr>
                                                                                            <td>{{$retrieveSingleHostelFloors->floor_name}} (Floor-{{$retrieveSingleHostelFloors->floor_number}})</td>
                                                                                            <td>
                                                                                                @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                                    @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                        @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                @if(($singleAll->type=="floor")&&($singleAll->type_id==$retrieveSingleHostelFloors->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                                    {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}

                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                @endforeach
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endif
                                                                                @endforeach
                                                                            </table>
                                                                        @elseif($singleHostels->warden_type=="room")
                                                                            <table width="100%">
                                                                                <th>Room</th>
                                                                                <th></th>
                                                                                @foreach($hostelFloorRoom as $singleHostelFloorRoom)
                                                                                    @if($singleHostelFloorRoom->hostel_id==$singleHostels->id)
                                                                                        <tr>
                                                                                            <td>{{$singleHostelFloorRoom->room_number}}</td>
                                                                                            <td>

                                                                                                @foreach($teachersFirstName as $singleTeachersFirstName)
                                                                                                    @foreach($teachersLastName as $singleTeachersLastName)
                                                                                                        @if($singleTeachersFirstName->teacher_ID==$singleTeachersLastName->teacher_ID)
                                                                                                            @foreach($hostelWardenAllocation as $singleAll)
                                                                                                                @if(($singleAll->type=="room")&&($singleAll->type_id==$singleHostelFloorRoom->id)&&($singleAll->warden_id==$singleTeachersLastName->teacher_ID))
                                                                                                                    {{$singleTeachersFirstName->value}} {{$singleTeachersLastName->value}}

                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                @endforeach
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endif
                                                                                @endforeach
                                                                            </table>
                                                                        @endif
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endcan

                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>Sl No</th>
                                            <th>Hostel Name</th>
                                            <th>Warden Type</th>
                                            <th>Warden</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        <tr>
                                            <td colspan="4">
                                                {!! \App\Services\MyHelper::getEmptyMessage() !!}
                                            </td>
                                            <td style="display: none"></td>
                                            <td style="display: none"></td>
                                            <td style="display: none"></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $(function () {
                $('#hostel_room1').removeClass("active show");
                $('#hostel_warden').addClass("active show");

                {{--$('#manageHostelWarden').select2({--}}
                {{--    dropdownParent: $('#hostelWardenTypeChangeModal{{$singleHostels->id}}')--}}
                {{--});--}}

                {{--$('#assignWarden').select2({--}}
                {{--    dropdownParent: $('#hostelFloorModal{{$singleHostels->id}}')--}}
                {{--});--}}

        });

        function wardenAllocation(xx,type,id) {
            console.log($(xx).find(':selected').data('user'));
            //console.log(type);
            //console.log(id);
            let user_type    =   $(xx).find(':selected').data('user')
            let wardenID    =   $(xx).val();
            console.log(wardenID);
            if(wardenID!=null){
                $.ajax({
                    method    :   "put",
                    url       :   "{{route('assign-warden')}}",
                    dataType  :   "json",
                    data: {
                        type        :  type,
                        typeID      :  id,
                        wardenID    :  wardenID,
                        wardenType  :  user_type,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            console.log('Success');
                            alert('Warden Allocation Successful.')
                        }
                        else if(response.status==="error"){
                            console.log(response.message);
                        }
                    },
                    error: function () {
                        console.log('error');
                    }
                })
            }
        }

        function hostelWardenAllocation(hID) {
            $.ajax({
                method    :   "put",
                url       :   "{{route('allocate-warden')}}",
                dataType  :   "json",
                data: {
                    hostelID  :  hID,
                    "_token"  :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log('Success');
                    }
                    else if(response.status==="fail"){
                        console.log("fail");
                    }
                },
                error: function () {
                    console.log('error');
                }
            })
        }

        function wardenTypeChange(xx,hID) {
            console.log(hID);
            console.log($(xx).val());
            var wardenType   =   $(xx).val();
            $.ajax({
                method      :   "put",
                url         :   "{{route('update-hostel-warden-type')}}",
                dataType    :   "json",
                data: {
                    hostelID   :  hID,
                    wardenType :  wardenType,
                    "_token"   :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log('Success');
                        $('#message').fadeIn();
                        $('#message').html('Success');
                        $('#message').css('color', 'green');
                        $('#message').fadeOut(5000);
                    }
                    else if(response.status==="fail"){
                        console.log("fail");
                    }
                },
                error: function () {
                    console.log('error');
                }
            })
        }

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
        })
    </script>

@endsection
