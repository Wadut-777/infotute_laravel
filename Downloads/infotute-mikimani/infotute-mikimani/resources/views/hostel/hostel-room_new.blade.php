@extends('layouts_new.master')
@section('title')
    Hostel Rooms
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
                            <a href="javascript:void(0);" class="h3 author-name">Hostel Rooms</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Hostel</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Hostel Rooms</li>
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

                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    {{--<span>Hostel Rooms</span>--}}
                                </div>
                                <div class="col-md-12">
                                    @can('hostel-write')
                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div align="right">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newHostelModal" style="margin-left: 2%">
                                                    <i class="glyphicon glyphicon-edit"></i>
                                                    <div class="d-inline pt-1">Create New Hostel Room</div>
                                                </button>
                                            </div>
                                            {{--<b><span id="createNewHostelRoom" style="font-size: 15px;"><i class="fa fa-plus" style="color: #0000ff" data-toggle="modal" data-target="#newHostelModal">Create New Hostel Room</i></span></b>--}}
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            @if(count($retrieveAllHostelRooms)>0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions" id="tblHostelRoom">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>Sl.No</th>
                                            <th>Room Number</th>
                                            <th>Hostel</th>
                                            <th>Floor</th>
                                            <th>Room Type</th>
                                            <th>Room Price</th>
                                            <th>Total Beds</th>
                                            <th>Available Beds</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        @php $sl    =   0; @endphp
                                        @foreach($retrieveAllHostelRooms as $retrieveSingleHostelRooms)
                                            @php $sl++; @endphp
                                            <tr id="hostelRoom{{$retrieveSingleHostelRooms->hrID}}">
                                                <td>{{$sl}}</td>
                                                <td id="roomNumber{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->hostel_room_number}}</td>
                                                <td id="hostel{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->hostel_name}}</td>
                                                <td id="floorNameNumber{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->hfname}}  (Floor : {{$retrieveSingleHostelRooms->hfnumber}})</td>
                                                <td id="roomType{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->room_type}}</td>
                                                <td>
                                <span id="roomCost{{$retrieveSingleHostelRooms->hrID}}" style="color: green">
                                    General Cost per Bed [{{$retrieveSingleHostelRooms->price}}]
                                    @foreach($latestHostelRoomPrice as $singleHostelRoomPrice)
                                        @if($singleHostelRoomPrice->hostel_room_id==$retrieveSingleHostelRooms->hrID)
                                          <br>{{$singleHostelRoomPrice->name}} [{{$singleHostelRoomPrice->price}}]
                                        @endif
                                    @endforeach
                                </span>
                                                    @can('hostel-write')
                                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            {{--<a class="tooltip-toggle" data-tooltip="Change Price"><i class="glyphicon glyphicon-edit" style="color: blue;" data-bs-toggle="modal" data-bs-target="#myModal" onclick="editHostelRoomPrice({{$retrieveSingleHostelRooms->hrID}})"></i></a>&nbsp;--}}
                                                        @endif
                                                    @endcan
{{--                                                    <a class="tooltip-toggle" data-tooltip="Price History"><i class="glyphicon glyphicon-info-sign" style="color: red; " data-bs-toggle="modal" data-bs-target="#myPriceHistoryModal{{$retrieveSingleHostelRooms->hrID}}" onclick=""></i></a>--}}

                                                    <!-- Price  History Modal -->
                                                    {{--<div class="modal fade" id="myPriceHistoryModal{{$retrieveSingleHostelRooms->hrID}}" role="dialog">
                                                        <br><br><br>
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                    <h4 class="modal-title col-12 text-center" style="color: black">Hostel Room Price History
                                                                        <span id="message{{$retrieveSingleHostelRooms->hrID}}"></span>
                                                                    </h4>
                                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                                                            <thead>
                                                                            <tr>
                                                                                <th>Effective From</th>
                                                                                <th>Price Per Bed</th>
                                                                                <th>Actions</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            @foreach($retrieveHostelRoomPriceHistory as $retrieveSingleHostelRoomPriceHistory)
                                                                                @if($retrieveSingleHostelRoomPriceHistory->hostel_room_id==$retrieveSingleHostelRooms->hrID)
                                                                                    <tr id="singleHostelRoomPriceHistory{{$retrieveSingleHostelRoomPriceHistory->id}}">
                                                                                        @if($retrieveSingleHostelRoomPriceHistory->effective_from>now())
                                                                                            <td>
                                                                                                @can('hostel-write')
                                                                                                    <input type="date" onblur="changeDateAndPrice(this,'{{$retrieveSingleHostelRoomPriceHistory->id}}','date','{{$retrieveSingleHostelRooms->hrID}}')" value="{{date('Y-m-d', strtotime($retrieveSingleHostelRoomPriceHistory->effective_from))}}" class="field-name-disabled">
                                                                                                @else
                                                                                                    <span>{{date('Y-m-d', strtotime($retrieveSingleHostelRoomPriceHistory->effective_from))}}</span>
                                                                                                @endcan
                                                                                            </td>
                                                                                            <td>
                                                                                                @can('hostel-write')
                                                                                                    <input type="text" onblur="changeDateAndPrice(this,'{{$retrieveSingleHostelRoomPriceHistory->id}}','price','{{$retrieveSingleHostelRooms->hrID}}')" value="{{$retrieveSingleHostelRoomPriceHistory->price}}" class="field-name-disabled">
                                                                                                @else
                                                                                                    <span>{{$retrieveSingleHostelRoomPriceHistory->price}}</span>
                                                                                                @endcan
                                                                                            </td>
                                                                                            <td>
                                                                                                @can('hostel-write')
                                                                                                    <i class="fa fa-trash" style="color: red;" aria-hidden="true" onclick="deleteHostelPrice('{{$retrieveSingleHostelRoomPriceHistory->id}}','{{$retrieveSingleHostelRooms->hrID}}')"></i>
                                                                                                @endcan
                                                                                            </td>
                                                                                        @else
                                                                                            <td>{{date('d-m-Y', strtotime($retrieveSingleHostelRoomPriceHistory->effective_from))}}</td>
                                                                                            <td>{{$retrieveSingleHostelRoomPriceHistory->price}}</td>
                                                                                            <td></td>
                                                                                        @endif
                                                                                    </tr>
                                                                                @endif
                                                                            @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>--}}
                                                </td>
                                                <td id="totalBed{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->no_of_beds}}</td>
                                                <td id="availableBed{{$retrieveSingleHostelRooms->hrID}}">
                                                    @php $check=0; @endphp
                                                    @foreach($allottedHostelRoom as $allottedSingleHostelRoom)
                                                        @if($allottedSingleHostelRoom->hostel_room_id==$retrieveSingleHostelRooms->hrID)
                                                            @php $check=1; @endphp
                                                            {{$retrieveSingleHostelRooms->no_of_beds - $allottedSingleHostelRoom->alloted}}
                                                        @endif
                                                    @endforeach
                                                    @if($check==0)
                                                        {{$retrieveSingleHostelRooms->no_of_beds}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @can('hostel-write')
                                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editHostelModal"><i class="ti ti-pencil" onclick="editHostelRoom({{$retrieveSingleHostelRooms->hrID}})" style="color: #bd22bd"></i></a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteHostelRoom({{$retrieveSingleHostelRooms->hrID}})" style="color: red"></i></a>
                                                        @endif
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <input type="hidden" id="lastSlSession" value="{{$sl}}">
                                    </table>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions" id="tblHostelRoom">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th>Sl.No</th>
                                            <th>Room Number</th>
                                            <th>Hostel</th>
                                            <th>Floor</th>
                                            <th>Room Type</th>
                                            <th>Current Room Price</th>
                                            <th>Total Beds</th>
                                            <th>Available Beds</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        <tr>
                                            <td colspan="9">
                                                {!! \App\Services\MyHelper::getEmptyMessage() !!}
                                            </td>
                                            <td style="display: none"></td>
                                            <td style="display: none"></td>
                                            <td style="display: none"></td>
                                            <td style="display: none"></td>
                                            <td style="display: none"></td>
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


    {{--<div class="container">
        <span id="msg" style="color: green"></span>
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <span>Hostel Rooms</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('hostel-write')
                            @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <b><span id="createNewHostelRoom" style="font-size: 15px;"><i class="fa fa-plus" style="color: #0000ff" data-toggle="modal" data-target="#newHostelModal">Create New Hostel Room</i></span></b>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>

            <div class="card-body">
                <table width="100%" class="table table-bordered table-striped table-condensed" id="tblHostelRoom">
                    <th>Sl.No</th>
                    <th>Room Number</th>
                    <th>Hostel</th>
                    <th>Floor</th>
                    <th>Room Type</th>
                    <th>Current Room Price</th>
                    <th>Total Beds</th>
                    <th>Available Beds</th>
                    <th>Actions</th>
                    @php $sl    =   0; @endphp
                    @foreach($retrieveAllHostelRooms as $retrieveSingleHostelRooms)
                        @php $sl++; @endphp
                        <tr id="hostelRoom{{$retrieveSingleHostelRooms->hrID}}">
                            <td>{{$sl}}</td>
                            <td id="roomNumber{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->hostel_room_number}}</td>
                            <td id="hostel{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->hostel_name}}</td>
                            <td id="floorNameNumber{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->hfname}}  (Floor : {{$retrieveSingleHostelRooms->hfnumber}})</td>
                            <td id="roomType{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->room_type}}</td>
                            <td>
                                <span id="roomCost{{$retrieveSingleHostelRooms->hrID}}" style="color: green">
                                    @foreach($latestHostelRoomPrice as $singleHostelRoomPrice)
                                        @if($singleHostelRoomPrice->hostel_room_id==$retrieveSingleHostelRooms->hrID)
                                            {{$singleHostelRoomPrice->price}}
                                        @endif
                                    @endforeach
                                </span>
                                @can('hostel-write')
                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-edit" style="font-size:10px;color: blue" data-toggle="modal" data-target="#myModal" onclick="editHostelRoomPrice({{$retrieveSingleHostelRooms->hrID}})"></i>
                                    @endif
                                @endcan

                                <i class="fa fa-info" style="font-size:10px;color: red" data-toggle="modal" data-target="#myPriceHistoryModal{{$retrieveSingleHostelRooms->hrID}}" onclick=""></i>


                                <!-- Price  History Modal -->
                                <div class="modal fade" id="myPriceHistoryModal{{$retrieveSingleHostelRooms->hrID}}" role="dialog">
                                    <br><br><br>
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Hostel Room Price History
                                                    <span id="message{{$retrieveSingleHostelRooms->hrID}}"></span>
                                                </h4>
                                                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <table>
                                                    <th>Effective From</th>
                                                    <th>Price Per Bed</th>
                                                    <th>Actions</th>
                                                    @foreach($retrieveHostelRoomPriceHistory as $retrieveSingleHostelRoomPriceHistory)
                                                        @if($retrieveSingleHostelRoomPriceHistory->hostel_room_id==$retrieveSingleHostelRooms->hrID)
                                                            <tr id="singleHostelRoomPriceHistory{{$retrieveSingleHostelRoomPriceHistory->id}}">
                                                                @if($retrieveSingleHostelRoomPriceHistory->effective_from>now())
                                                                    <td>
                                                                        @can('hostel-write')
                                                                            <input type="date" onblur="changeDateAndPrice(this,'{{$retrieveSingleHostelRoomPriceHistory->id}}','date','{{$retrieveSingleHostelRooms->hrID}}')" value="{{date('Y-m-d', strtotime($retrieveSingleHostelRoomPriceHistory->effective_from))}}" class="field-name-disabled">
                                                                        @else
                                                                            <span>{{date('Y-m-d', strtotime($retrieveSingleHostelRoomPriceHistory->effective_from))}}</span>
                                                                        @endcan
                                                                    </td>
                                                                    <td>
                                                                        @can('hostel-write')
                                                                            <input type="text" onblur="changeDateAndPrice(this,'{{$retrieveSingleHostelRoomPriceHistory->id}}','price','{{$retrieveSingleHostelRooms->hrID}}')" value="{{$retrieveSingleHostelRoomPriceHistory->price}}" class="field-name-disabled">
                                                                        @else
                                                                            <span>{{$retrieveSingleHostelRoomPriceHistory->price}}</span>
                                                                        @endcan
                                                                    </td>
                                                                    <td>
                                                                        @can('hostel-write')
                                                                            <i class="fa fa-trash" style="color: red;" aria-hidden="true" onclick="deleteHostelPrice('{{$retrieveSingleHostelRoomPriceHistory->id}}','{{$retrieveSingleHostelRooms->hrID}}')"></i>
                                                                        @endcan
                                                                    </td>
                                                                @else
                                                                    <td>{{date('d-m-Y', strtotime($retrieveSingleHostelRoomPriceHistory->effective_from))}}</td>
                                                                    <td>{{$retrieveSingleHostelRoomPriceHistory->price}}</td>
                                                                    <td></td>
                                                                @endif
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td id="totalBed{{$retrieveSingleHostelRooms->hrID}}">{{$retrieveSingleHostelRooms->no_of_beds}}</td>
                            <td id="availableBed{{$retrieveSingleHostelRooms->hrID}}">
                                @php $check=0; @endphp
                                @foreach($allottedHostelRoom as $allottedSingleHostelRoom)
                                    @if($allottedSingleHostelRoom->hostel_room_id==$retrieveSingleHostelRooms->hrID)
                                        @php $check=1; @endphp
                                        {{$retrieveSingleHostelRooms->no_of_beds - $allottedSingleHostelRoom->alloted}}
                                    @endif
                                @endforeach
                                @if($check==0)
                                    {{$retrieveSingleHostelRooms->no_of_beds}}
                                @endif
                            </td>
                            <td>
                                @can('hostel-write')
                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-edit" data-toggle="modal" data-target="#editHostelModal" style="font-size:18px;color:blue" onclick="editHostelRoom({{$retrieveSingleHostelRooms->hrID}})"></i>
                                        <i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true"
                                           onclick="deleteHostelRoom({{$retrieveSingleHostelRooms->hrID}})"></i>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                    <input type="hidden" id="lastSlSession" value="{{$sl}}">
                </table>
            </div>
        </div>

    </div>--}}

    <!-- Edit Hostel Modal -->
    <div class="modal fade" id="editHostelModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('update-hostel-room')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Edit Hostel Room</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="divEditHostelRoom" class="col-sm-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Room Number</label>
                                        {{--<span id="errorEditRoomNumber" style="color: red"></span>--}}
                                        <input type="text" class="form-control" id="editRoomNumber" name="roomNumber">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel</label>
                                        {{--<span id="errorEditHostel" style="color: red"></span>--}}
                                        <select name="hostel" id="editHostel" class="form-control" style="width: 100%">
                                            <option value="" selected="" disabled="" hidden="">Select a Hostel</option>
                                            @foreach($retrieveAllHostel as $retrieveSingleHostel)
                                                <option value="{{$retrieveSingleHostel->id}}">{{$retrieveSingleHostel->hostel_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Floor gg</label>
                                        {{--<span id="errorEditHostelFloor" style="color: red"></span>--}}
                                        <select name="hostelFloor" id="editHostelFloor" class="form-control" style="width: 100%">
                                            {{--<option value="" selected="" disabled="" hidden="">Select Floor</option>--}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Room Type</label>
                                        {{--<span id="errorEditRoomType" style="color: red"></span>--}}
                                        <select name="roomType" id="editRoomType" class="form-control" style="width: 100%">
                                            <option value="" selected="" disabled="" hidden="">Select a Room Type</option>
                                            @foreach($retrieveAllRoomType as $retrieveSingleRoomType)
                                                <option value="{{$retrieveSingleRoomType->id}}">{{$retrieveSingleRoomType->room_type}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">No.of.Beds</label>
                                        {{--<span id="errorEditBeds" style="color: red"></span>--}}
                                        <input type="number" name="beds" id="editBeds" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">General Cost Per Bed</label>
                                        <input type="number" name="costPerBed" id="editCostPerBed" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <label>Name</label>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Cost per bed</label>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div id="mycol1">
                                    <div class="row" id="editCost"></div>
                                </div>
                                <div align="right">
                                    <span class="btn btn-primary btn-xs" id="newCol1">+ Add new</span>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        {{--<span id="errorEditRoomDescription" style="color: red"></span>--}}
                                        <textarea name="roomDescription" id="editRoomDescription" cols="20" rows="2" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" id="editHostelRoomID" name="hostelRoomID">
                        <input type="submit" value="Update" class="btn btn-primary" id="btnUpdateHostelRoom">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- New Hostel Modal -->
    <div class="modal fade" id="newHostelModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('save-hostel-room')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">New Hostel Room</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="divNewHostelRoom" class="col-md-12">
                            <span style="font-size: 17px"></span>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Room Number</label>
                                        {{--<span id="errorRoomNumber" style="color: red"></span>--}}
                                        <input type="text" class="form-control" id="roomNumber" name="roomNumber">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel</label>
                                        {{--<span id="errorHostel" style="color: red"></span>--}}
                                        <select name="hostel" id="hostel" class="form-control select2 w-100" style="width: 100%">
                                            <option value="" selected="" disabled="" hidden="">Select a Hostel</option>
                                            @foreach($retrieveAllHostel as $retrieveSingleHostel)
                                                <option value="{{$retrieveSingleHostel->id}}">{{$retrieveSingleHostel->hostel_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Hostel Floor</label>
                                        {{--<span id="errorHostelFloor" style="color: red"></span>--}}
                                        <select name="floorId" id="hostelFloor" class="form-control select2" style="width: 100%">
                                            <option value="" selected="" disabled="" hidden="">Select Floor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Room Type</label>
                                        {{--<span id="errorRoomType" style="color: red"></span>--}}
                                        <select name="roomType" id="roomType" class="form-control select2" style="width: 100%">
                                            <option value="" selected="" disabled="" hidden="">Select a Room Type</option>
                                            @foreach($retrieveAllRoomType as $retrieveSingleRoomType)
                                                <option value="{{$retrieveSingleRoomType->id}}">{{$retrieveSingleRoomType->room_type}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">No.of.Beds</label>
                                        {{--<span id="errorBeds" style="color: red"></span>--}}
                                        <input type="number" name="beds" id="beds" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">General Cost Per Bed</label>
                                        {{--<span id="errorCostPerBed" style="color: red"></span>--}}
                                        <input type="number" name="costPerBed" id="costPerBed" class="form-control">
                                    </div>
                                </div>
                                <div align="right">
                                    <span class="btn btn-primary btn-xs" id="newCol">+ Add new</span>
                                </div>
                                <div id="mycol">
                                    <div class="row" id="hide" hidden>
                                        <div class="col-md-2">
                                            <label>Column</label>
                                        </div>
                                        <div class="col-md-5">
                                            <label>Name</label>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Cost per bed</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        {{--<span id="errorRoomDescription" style="color: red"></span>--}}
                                        <textarea name="roomDescription" id="roomDescription" cols="20" rows="2" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="submit" value="Save" class="btn btn-primary" id="btnSaveRoom">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModal" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <form action="{{route('update-hostel-room-price')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Change Hostel Room Price</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Price</label>
                                    {{--<span id="errorHostelRoomPrice" style="color: red">Enter a price</span>--}}
                                    <input type="number" class="form-control" id="hostelRoomPrice" name="pricePerBed">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Effective Date</label>
                                    {{--<span id="errorHostelRoomPriceEffectiveDate" style="color: red">Enter Effective Date</span>--}}
                                    <input type="text" class="form-control my_date_picker" value="{{date('Y-m-d', mktime(0, 0, 0, date('m')+1, 1, date('Y')))}}" id="hostelRoomPriceEffectiveDate" name="effectiveDate">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" id="priceEditHostelRoomID" name="hostelRoomID">
                        <button id="btnPriceUpdate" type="submit" class="btn btn-primary">Change</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        $(function () {
            $('#hostel_warden').removeClass("active show");
            $('#hostel_room').addClass("active show");

            $('#hostel,#hostelFloor,#roomType').select2({
                dropdownParent: $('#newHostelModal')
            });
        });

        function changeDateAndPrice(xx,id,type,hrID) {
            console.log(hrID);
            /*console.log($(xx).val());
            console.log(id);
            console.log(type);*/
            var value   =   $(xx).val();
            if (value!=''){
                $.ajax({
                    method      :   "put",
                    url         :   "{{route('update-future-hostelroom-price')}}",
                    dataType    :   "json",
                    data: {
                        id         :  id,
                        type       :  type,
                        value      :  value,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log('Success');
                            $('#message'+hrID).fadeIn();
                            $('#message'+hrID).html('Success');
                            $('#message'+hrID).css('color', 'green');
                            $('#message'+hrID).fadeOut(5000);
                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }
                    },
                    error: function () {
                        console.log('error');
                    }
                })
            }
            else {
                console.log('cant be empty');
            }
        }

        function deleteHostelPrice(hostelRoomPriceChangeID,hrID) {
            var c   =   confirm("Do you want to delete ? ");
            if(c===true){
                console.log(hostelRoomPriceChangeID);
                $.ajax({
                    method      :   "delete",
                    url         :   "{{route('delete-hostelroom-future-price')}}",
                    dataType    :   "json",
                    data: {
                        hostelRoomPriceChangeID   :   hostelRoomPriceChangeID,
                        "_token"                  :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            $('#singleHostelRoomPriceHistory'+hostelRoomPriceChangeID).remove();
                            $('#message'+hrID).fadeIn();
                            $('#message'+hrID).html('Deleted Successfully');
                            $('#message'+hrID).css('color', 'red');
                            $('#message'+hrID).fadeOut(5000);
                        }
                        else if(response.status==="fail"){
                            console.log("fail");
                        }
                    },
                    error: function () {
                    }
                })
            }
        }

        function editHostelRoomPrice(hrID) {
            console.log(hrID);
            var hostelRoomId    =   hrID;
            $.ajax({
                method      :   "PUT",
                url         :   "{{route('edit-hostelroom')}}",
                dataType    :   "json",
                data: {
                    hostelRoomId   :   hostelRoomId,
                    "_token"       :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        $('#hostelRoomPrice').val(response.costPerBed);
                        $('#priceEditHostelRoomID').val(hrID);
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }

                },
                error: function () {
                }
            })
        }

        function editHostelRoom(hrID) {
            /*$('#divEditHostelRoom').prop('hidden',false);
            $("#divNewHostelRoom").prop('hidden',true);
            $('#createNewHostelRoom').prop('hidden',true);*/
            var hostelRoomId    =   hrID;
            $.ajax({
                method      :   "PUT",
                url         :   "{{route('edit-hostelroom')}}",
                dataType    :   "json",
                data: {
                    hostelRoomId   :   hostelRoomId,
                    "_token"       :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log("Hostel Room edit");
                        console.log(response.hostelFloorID);
                        $('#editRoomNumber').val(response.roomNumber);
                        $("#editHostel").val(response.hostelID);
                        $('#editRoomType').val(response.roomTypeID).change();
                        $('#editBeds').val(response.noOfBeds);
                        $('#editCostPerBed').val(response.costPerBed);
                        $('#editRoomDescription').val(response.description);
                        $('#editHostelRoomID').val(hrID);

                        $('#editHostelFloor').empty();
                        $('#editHostelFloor').append('<option value="" disabled hidden>Select Floor</option>');
                        $.each(response.retrieveAllHostelFloorBasedOnHostel,function (index,floorObj) {
                            $('#editHostelFloor').append('<option value="'+floorObj.id+'">'+floorObj.floor_name+'(Floor : '+floorObj.floor_number+')</option>')
                        });
                        $('#editHostelFloor').val(response.hostelFloorID).change();

                        $('#editCost').empty();
                        $.each(response.latestHostelRoomPrice,function (index,value) {
                            console.log(value.name);
                            $('#editCost').append(
                                '<div class="col-md-7">'+
                                '<input class="form-control" type="text" id="" name="name['+value.id+']" value="'+value.name+'" required>'+
                                '</div>'+
                                ' <div class="col-md-3">'+
                                ' <input class="form-control" type="number" id="" name="cost['+value.id+']" value="'+value.price+'" required>'+
                                ' </div>'+
                                '<div class="col-md-2" style="padding-left: 5%">'+
                                '</div>'
                            );
                        })

                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }

                },
                error: function () {
                }
            })
        }

        function deleteHostelRoom(hrID) {
            var c   =   confirm("Do You want to delete this Hostel Room ? ");
            if (c==true){
                console.log(hrID);
                var hostelRoomId    =   hrID;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-hostelroom')}}",
                    dataType    :   "json",
                    data: {
                        hostelRoomId   :   hostelRoomId,
                        "_token"       :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Hostel Room Deleted");
                            $('#hostelRoom'+hostelRoomId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted Hostel Room Successfully").css('color','red');
                            $("#msg").fadeOut(4000);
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

            //retrieve hostel floors based on selected hostel
            $("#hostel").change(function(){
                //alert($("#hostel").val());
                var hid  =  $("#hostel").val();
                var url  =  "{{route('retrieve-hostel-floors')}}";

                $.get(url,{
                    hostelId  :   hid
                    },function (data) {
                    $('#hostelFloor').empty();

                    $('#hostelFloor').append('<option value="" selected disabled hidden>Select Floor</option>');
                    $.each(data,function (index,floorObj) {
                        //alert(clasObj.name);
                        $('#hostelFloor').append('<option value="'+floorObj.id+'">'+floorObj.floor_name+'(Floor : '+floorObj.floor_number+')</option>')
                    });
                })
            });

            $("#editHostel").change(function(){
                //alert($("#hostel").val());
                var hid  =  $("#editHostel").val();
                var url  =  "{{route('retrieve-hostel-floors')}}";

                $.get(url,{
                    hostelId  :   hid
                },function (data) {
                    $('#editHostelFloor').empty();

                    $('#editHostelFloor').append('<option value="" selected disabled hidden>Select Floor</option>');
                    $.each(data,function (index,floorObj) {
                        //alert(clasObj.name);
                        $('#editHostelFloor').append('<option value="'+floorObj.id+'">'+floorObj.floor_name+'(Floor : '+floorObj.floor_number+')</option>')
                    });
                })
            });

            $('#errorHostelRoomPrice').fadeOut();

            $('#errorHostelRoomPriceEffectiveDate').fadeOut();

            $('#btnPriceUpdate').click(function () {
                $error  =   0;
                if(($('#hostelRoomPrice').val()=="")||($('#hostelRoomPrice').val()==0)){
                    $error  =   1;
                    $('#errorHostelRoomPrice').fadeIn();
                    $('#errorHostelRoomPrice').fadeOut(3000);
                }
                if($('#hostelRoomPriceEffectiveDate').val()==""){
                    $error  =   1;
                    $('#errorHostelRoomPriceEffectiveDate').fadeIn();
                    $('#errorHostelRoomPriceEffectiveDate').fadeOut(3000);
                }
                if($error==0){
                    var url             =   "{{route('update-hostel-room-price')}}";
                    var hrID            =   $('#priceEditHostelRoomID').val();
                    var hrPrice         =   $('#hostelRoomPrice').val();
                    var effectiveDate   =   $('#hostelRoomPriceEffectiveDate').val();

                    // console.log($('#hostelRoomPriceEffectiveDate').val());
                    $.post(url, {
                            hostelRoomID     :   hrID,
                            pricePerBed      :   hrPrice,
                            effectiveDate    :   effectiveDate,
                            _token           :   "{{csrf_token()}}"
                        },
                        function (data) {
                            // $("#btnPriceUpdate").prop('disabled',true);
                            $("#myModal").modal("hide");
                            if (data.status === "success") {
                                console.log(data.pricePerBed);
                                $('#roomCost'+hrID).html(data.pricePerBed);
                                $("#myModal").modal("hide");
                            }
                            else if (data.status === "fail") {
                                console.log("fail");
                            }
                            else if (data.status === "alreadyExist") {
                                console.log("Already Exist");
                            }
                        })
                }

            });

            $('#btnSaveRoom').click(function () {
                var error             =   0;
                var roomNumber        =   $('#roomNumber').val();
                var hostel            =   $('#hostel').val();
                var roomType          =   $('#roomType').val();
                var hostelFloor       =   $('#hostelFloor').val();
                var beds              =   $('#beds').val();
                var costPerBed        =   $('#costPerBed').val();
                var roomDescription   =   $('#roomDescription').val();
                if(roomNumber==""){
                    $('#errorRoomNumber').fadeIn();
                    $('#errorRoomNumber').html("Room Number can't be null");
                    $('#errorRoomNumber').fadeOut(5000);
                    console.log("Room Number can't be null");
                    error   =   1;
                }
                if(hostel==null){
                    $('#errorHostel').fadeIn();
                    $('#errorHostel').html("Hostel can't be null");
                    $('#errorHostel').fadeOut(5000);
                    console.log("Hostel can't be null");
                    error   =   1;
                }
                if(roomType==null){
                    $('#errorRoomType').fadeIn();
                    $('#errorRoomType').html("Room Type can't be null");
                    $('#errorRoomType').fadeOut(5000);
                    console.log("Room Type can't be null");
                    error   =   1;
                }
                if(hostelFloor==null){
                    $('#errorHostelFloor').fadeIn();
                    $('#errorHostelFloor').html("Hostel Floor can't be null");
                    $('#errorHostelFloor').fadeOut(5000);
                    console.log("Hostel Floor can't be null");
                    error   =   1;
                }
                if(beds==""){
                    $('#errorBeds').fadeIn();
                    $('#errorBeds').html("Beds can't be null");
                    $('#errorBeds').fadeOut(5000);
                    console.log("Beds can't be null");
                    error   =   1;
                }
                if(costPerBed==""){
                    $('#errorCostPerBed').fadeIn();
                    $('#errorCostPerBed').html("Cost per Bed can't be null");
                    $('#errorCostPerBed').fadeOut(5000);
                    console.log("Cost per Bed can't be null");
                    error   =   1;
                }
                if(roomDescription==""){
                    $('#errorRoomDescription').fadeIn();
                    $('#errorRoomDescription').html("Room Description can't be null");
                    $('#errorRoomDescription').fadeOut(5000);
                    console.log("Room Description can't be null");
                    error   =   1;
                }
                if(error==0){
                    console.log("good");
                    var url         =   "{{route('save-hostel-room')}}";
                    var lastSl      =   parseInt($('#lastSlSession').val())+1;
                    $.post(url, {
                            roomNumber          :   roomNumber,
                            hostel              :   hostel,
                            floorId             :   hostelFloor,
                            roomType            :   roomType,
                            beds                :   beds,
                            costPerBed          :   costPerBed,
                            roomDescription     :   roomDescription,
                            _token              :   "{{csrf_token()}}"},
                        function (data) {
                            if (data.status === "success") {
                                $("#msg").fadeIn();
                                $("#msg").html("Hostel Room Created Successfully").css('color','green');
                                $("#msg").fadeOut(4000);
                                $('#lastSlSession').val(lastSl);

                                $("#tblHostelRoom").append(
                                    '<tr id="hostelRoom'+data.hostelRoomId+'">'+
                                    '<td>'+lastSl+'</td>'+
                                    '<td id="roomNumber'+data.hostelRoomId+'">'+roomNumber+'</td>'+
                                    '<td id="hostel'+data.hostelRoomId+'">'+data.hostelName+'</td>'+
                                    '<td id="roomType'+data.hostelRoomId+'">'+data.roomTypeName+'</td>'+
                                    '<td id="roomCost'+data.hostelRoomId+'">'+
                                    '<span id="roomCost'+data.hostelRoomId+'" style="color: green">'+
                                    +costPerBed+
                                    '</span>'+
                                    '<i class="fa fa-edit" style="font-size:10px" data-bs-toggle="modal" data-bs-target="#myModal"'+
                                    'onclick="editHostelRoomPrice('+data.hostelRoomId+')"></i></td>'+
                                    '<td id="totalBed'+data.hostelRoomId+'">'+beds+'</td>'+
                                    '<td id="availableBed'+data.hostelRoomId+'"></td>'+
                                    '<td>'+
                                    '<i class="fa fa-edit" style="font-size:18px;color:blue" onclick="editHostelRoom('+data.hostelRoomId+')"></i>'+
                                    '<i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true" onclick="deleteHostelRoom('+data.hostelRoomId+')"></i>'+
                                    '</td>'+
                                    '</tr>'
                                );
                                $('#roomNumber').val("");
                                $('#beds').val("");
                                $('#costPerBed').val("");
                                $('#roomDescription').val("");
                                $('#divNewHostelRoom').prop('hidden',true);

                            }
                            if (data.status === "fail") {

                            }
                        })
                }

            });

            $('#createNewHostelRoom').click(function () {
                /*$("#divNewHostelRoom").prop('hidden',false);
                $('#createNewHostelRoom').prop('hidden',true);*/
            });

            $('#btnNewClose').click(function () {
                $("#divNewHostelRoom").prop('hidden',true);
                $('#createNewHostelRoom').prop('hidden',false);
            });

            $('#btnUpdateHostelRoom').click(function () {
                var error             =   0;
                var roomNumber        =   $('#editRoomNumber').val();
                var hostel            =   $('#editHostel').val();
                var hostelFloor       =   $('#editHostelFloor').val();
                var roomType          =   $('#editRoomType').val();
                var beds              =   $('#editBeds').val();
                // var costPerBed        =   $('#editCostPerBed').val();
                var roomDescription   =   $('#editRoomDescription').val();
                var hostelRoomID      =   $('#editHostelRoomID').val();
                if(roomNumber==""){
                    $('#errorEditRoomNumber').fadeIn();
                    $('#errorEditRoomNumber').html("Room Number can't be null");
                    $('#errorEditRoomNumber').fadeOut(5000);
                    console.log("Room Number can't be null");
                    error   =   1;
                }
                if(hostel==null){
                    $('#errorEditHostel').fadeIn();
                    $('#errorEditHostel').html("Hostel can't be null");
                    $('#errorEditHostel').fadeOut(5000);
                    console.log("Hostel can't be null");
                    error   =   1;
                }
                if(hostelFloor==null){
                    $('#errorEditHostelFloor').fadeIn();
                    $('#errorEditHostelFloor').html("Hostel Floor can't be null");
                    $('#errorEditHostelFloor').fadeOut(5000);
                    console.log("Hostel Floor can't be null");
                    error   =   1;
                }
                if(roomType==null){
                    $('#errorEditRoomType').fadeIn();
                    $('#errorEditRoomType').html("Room Type can't be null");
                    $('#errorEditRoomType').fadeOut(5000);
                    console.log("Room Type can't be null");
                    error   =   1;
                }
                if(beds==""){
                    $('#errorEditBeds').fadeIn();
                    $('#errorEditBeds').html("Beds can't be null");
                    $('#errorEditBeds').fadeOut(5000);
                    console.log("Beds can't be null");
                    error   =   1;
                }
                // if(costPerBed==""){
                //     $('#errorEditCostPerBed').fadeIn();
                //     $('#errorEditCostPerBed').html("Cost per Bed can't be null");
                //     $('#errorEditCostPerBed').fadeOut(5000);
                //     console.log("Cost per Bed can't be null");
                //     error   =   1;
                // }
                if(roomDescription==""){
                    $('#errorEditRoomDescription').fadeIn();
                    $('#errorEditRoomDescription').html("Room Description can't be null");
                    $('#errorEditRoomDescription').fadeOut(5000);
                    console.log("Room Description can't be null");
                    error   =   1;
                }
                if(error==0){
                    var url         =   "{{route('update-hostel-room')}}";
                    $.post(url, {
                            roomNumber          :   roomNumber,
                            hostelFloor         :   hostelFloor,
                            hostel              :   hostel,
                            roomType            :   roomType,
                            beds                :   beds,
                            // costPerBed          :   costPerBed,
                            roomDescription     :   roomDescription,
                            hostelRoomID        :   hostelRoomID,
                            _token              :   "{{csrf_token()}}"},
                        function (data) {
                            if (data.status === "success") {
                                console.log("updated");
                                $("#msg").fadeIn();
                                $("#msg").html("Hostel Room Updated Successfully").css('color','green');
                                $("#msg").fadeOut(4000);

                                $('#roomNumber'+hostelRoomID).html(roomNumber);
                                $('#hostel'+hostelRoomID).html(data.hostelName);
                                $('#floorNameNumber'+hostelRoomID).html(data.floorName+' (Floor : '+data.floorNumber+' )');
                                $('#roomType'+hostelRoomID).html(data.roomTypeName);
                                //$('#roomCost'+hostelRoomID).html(costPerBed);
                                $('#totalBed'+hostelRoomID).html(beds);
                            }
                            else if (data.status === "fail") {
                                console.log("fail");
                            }
                            else if (data.status === "NotExist") {
                                console.log("not exist");
                            }
                        })
                }
            })

            $('#btnEditClose').click(function () {
                $('#divEditHostelRoom').prop('hidden',true);
                $('#createNewHostelRoom').prop('hidden',false);
            });
        });

        var sl=1;
        $('#newCol').click(function () {
            $("#hide").prop('hidden',false);
            $('#mycol').append(
                '<div class="row mt-1" id="mycol'+sl+'">'+
                '<div class="col-md-2"><label>'+sl+'</label></div>'+
                '<div class="col-md-5"><input class="form-control" type="text" name="name[]" required></div>'+
                '<div class="col-md-3"><input class="form-control" type="number" value="0" name="cost[]" required></div>'+
                '<div class="col-md-2" style="padding-left: 5%" onclick="deleteRow('+sl+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
                '</div>'
            );
            sl++
        });

        $('#newCol1').click(function () {
            $('#mycol1').append(
                '<div class="row mt-1">'+
                '<div class="col-md-7"><input class="form-control" type="text" name="name[]" required></div>'+
                '<div class="col-md-3"><input class="form-control" type="number" value="0" name="cost[]" required></div>'+
                '<div class="col-md-2" style="padding-left: 5%" onclick="deleteRow('+sl+')"><span><i class="glyphicon glyphicon-trash" style="color: #ff0000"></i></span></div>'+
                '</div>'
            );
            sl++
        });
    </script>
@endsection
