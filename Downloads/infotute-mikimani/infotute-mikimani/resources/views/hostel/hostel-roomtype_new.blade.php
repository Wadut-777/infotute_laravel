@extends('layouts_new.master')
@section('title')
    Hostel
@endsection

@section('custom-style')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        i{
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
                            <a href="javascript:void(0);" class="h3 author-name">Hostel</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Hostel</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Hostel</li>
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
                            @include('hostel.hostel_sidemenu_new')
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row" >
                                <div class="col-sm-12">
                                    @can('hostel-write')
                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addHostelRoomType">
                                        <i class="glyphicon glyphicon-edit"></i>
                                        <div class="d-inline pt-1">Add New Hostel</div>
                                    </button>
                                    </div>
                                        @endif
                                    @endcan
                                    @if(count($retrieveAllHostels)>0)
                                        <div class="table-responsive">

                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Address</th>
                                                    <th>Floor Management</th>
                                                    <th>Capacity</th>
                                                    <th>Available</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($retrieveAllHostels as $retrieveSingleHostels)
                                                        @php $sl++; @endphp
                                                        <tr id="hostel{{$retrieveSingleHostels->id}}">
                                                            <td>{{$sl}}</td>
                                                            <td id="hostelName{{$retrieveSingleHostels->id}}">{{$retrieveSingleHostels->hostel_name}}</td>
                                                            <td id="hostelType{{$retrieveSingleHostels->id}}">{{ucwords($retrieveSingleHostels->type)}}</td>
                                                            <td id="hostelAddress{{$retrieveSingleHostels->id}}">{{$retrieveSingleHostels->address}}</td>
                                                            <td>
                                                        <span class="badge badge-pill badge-primary" style="margin-left: 15%;" data-bs-toggle="modal" data-bs-target="#hostelFloorModal{{$retrieveSingleHostels->id}}">
                                                            @can('hostel-write')
                                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    Manage
                                                                @else
                                                                    View
                                                                @endif
                                                            @else
                                                                View
                                                            @endcan
                                                        </span>
                                                                <!-- Modal -->
                                                                <div class="modal fade" id="hostelFloorModal{{$retrieveSingleHostels->id}}" role="dialog">
                                                                    <div class="modal-dialog">
                                                                        <!-- Modal content-->
                                                                        <div class="modal-content"  style="border-radius: 1%;">
                                                                            <div class="modal-header bg-primary-light">
                                                                                <h5 class="modal-title col-12 text-center" id="example-Modal6"  style="color: black">Manage Hostel Floor</h5>
                                                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                                </button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                @can('hostel-write')
                                                                                    <form action="{{route('save-new-hostel-floor')}}" method="post">
                                                                                        @csrf
                                                                                        <div class="row">
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="recipient-name" class="text-success form-label">Floor Number:</label>
                                                                                                    <input type="number" name="floor_number" class="form-control" required>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="recipient-name" class="text-success form-label">Floor Name:</label>
                                                                                                    <input type="text" name="floor_name" class="form-control" required>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <input type="hidden" name="hostelId" value="{{$retrieveSingleHostels->id}}">
                                                                                        <div align="right" style="margin-top: 4px">
                                                                                            <button type="submit" class="badge badge-info">Save</button>
                                                                                        </div>
                                                                                    </form>
                                                                                @endcan
                                                                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" style="margin-top: 4px">
                                                                                    <th>Floor Number</th>
                                                                                    <th>Floor Name</th>
                                                                                    <th>Action</th>
                                                                                    @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                                        @if($retrieveSingleHostelFloors->hostel_id==$retrieveSingleHostels->id)
                                                                                            <tr id="floor{{$retrieveSingleHostelFloors->id}}">
                                                                                                <td>{{$retrieveSingleHostelFloors->floor_number}}</td>
                                                                                                <td>{{$retrieveSingleHostelFloors->floor_name}}</td>
                                                                                                <td>
                                                                                                    @can('hostel-write')
                                                                                                        <a class="custom-btn delete full-screen btn"><i data-feather="trash-2"  data-floor="{{$retrieveSingleHostelFloors->id}}" ></i></a>
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </table>
                                                                            </div>
                                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                @php $totCapacity   =  0; @endphp
                                                                @foreach($hostelRoomCapacity as $singleHostelRoomCapacity)
                                                                    @if($retrieveSingleHostels->id==$singleHostelRoomCapacity->hostel_id)
                                                                        @php $totCapacity   =  $singleHostelRoomCapacity->tot_beds; @endphp
                                                                        {{$singleHostelRoomCapacity->tot_beds}}
                                                                        @php $totCapacity   =  $singleHostelRoomCapacity->tot_beds; @endphp
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                @php $check =   0; @endphp
                                                                @foreach($hostelRoomAvailable as $singleHostelRoomAvailable)
                                                                    @if($singleHostelRoomAvailable->hostel_id==$retrieveSingleHostels->id)
                                                                        @php $check =   1; @endphp
                                                                        {{$totCapacity - $singleHostelRoomAvailable->totAlloted}}
                                                                    @endif
                                                                @endforeach
                                                                @if($check==0)
                                                                    {{$totCapacity}}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @can('hostel-write')
                                                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editHostelRoomType"><i class="ti-pencil" onclick="editHostel({{$retrieveSingleHostels->id}})" style="color: #bd22bd"></i></a>&nbsp;
                                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteHostel({{$retrieveSingleHostels->id}})" style="color: red"></i></a>
                                                                    @endif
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
                                                    <th>Sl</th>
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Address</th>
                                                    <th>Floor Management</th>
                                                    <th>Capacity</th>
                                                    <th>Available</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <body>
                                                <tr>
                                                    <td colspan="8">
                                                        {!! \App\Services\MyHelper::getEmptyMessage() !!}
                                                    </td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                    <td style="display: none"></td>
                                                </tr>
                                                </body>
                                            </table>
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



    <!-- Add New Hostel Modal -->
    <div class="modal fade" id="addHostelRoomType" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
                <form method="post" action="{{route('save-hostel')}}">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Add New Hostel</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="text-success form-label">Name</label>
                                    <input type="text" name="hostelName" class="form-control" value="{{old('hostelName')}}" style="height: 39px;">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Type</label><br>
                                    <select class="form-control select2" id="addnewHostel" name="hostelType" data-placeholder="Select" style="width: 100%">
                                        <option value="">Select</option>
                                        <option value="boys" @if(old('hostelType')=="boys") selected @endif>Boys</option>
                                        <option value="girls" @if(old('hostelType')=="girls") selected @endif>Girls</option>
                                        <option value="combine" @if(old('hostelType')=="combine") selected @endif>Combine</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Address</label>
                                    <textarea rows="3" type="text" name="hostelAddress" class="form-control" placeholder="Home Address">{{old('hostelAddress')}}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea rows="3" type="text" name="hostelDescription" class="form-control" placeholder="Home Address">{{old('hostelDescription')}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Save</button>
                        <button class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editHostelRoomType" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
                <form method="post" action="{{route('update-hostel')}}">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Edit New Hostel</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Name</label>
                                        <input type="text" id="editHostelName" name="hostelName" class="form-control" style="height: 39px;">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Type</label><br>
                                        <select class="form-control select2" id="editHostelType" name="hostelType" data-placeholder="Select" style="width: 100%">
                                            <option value="" selected>Select</option>
                                            <option value="boys">Boys</option>
                                            <option value="girls">Girls</option>
                                            <option value="combine">Combine</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Address</label>
                                        <textarea rows="3" id="editHostelAddress" name="hostelAddress" type="text" class="form-control" placeholder="Home Address"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea rows="3" id="editHostelDescription" name="hostelDescription" type="text" class="form-control" placeholder="Home Address"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" id="editHostelID" name="editHostelID">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="manageHostelFloor" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="example-Modal6" style="color: black">Manage Hostel Floor</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="text-success form-label">Floor Number:</label>
                                    <input type="number" id="" class="form-control" style="height: 39px;">
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="recipient-name" class="text-success form-label">Floor Name:</label>
                                    <input type="text" id="" class="form-control" style="height: 39px;">
                                </div>
                            </div>

                            <span class="badge badge-info" style="margin-left: 89%">Save</span>

                            <div class="col-sm-12">
                                <div class="table-responsive" style="margin-top: 4%">
                                    <table class="table card-table table-vcenter text-nowrap">
                                        <thead>
                                        <tr>
                                            <th>Floor Number</th>
                                            <th>Floor Name</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Hostel 2</td>
                                            <td>
                                                <i class="fa fa-trash-o" style="color: red; margin-left: 5%;font-size: 18px;"></i>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default">Close</button>
                </div>
                </div>
            </div>
        </div>
    </div>

    {{--<div class="container">
        <span id="msg" style="color: green">
            @if(session('hostelFloorStatus'))
                {{ session('hostelFloorStatus') }}
            @endif
        </span>
        <div class="card">
            <div class="card-header">
                <table width="100%" class="table" style="font-size: 15px">
                    <tr>
                        <td><span id="hostel">Hostel</span></td>
                        <td><span id="roomType">Room Type</span></td>
                    </tr>
                </table>
            </div>
            <div class="card-body">
                <div id="divHostel" class="row" >
                    <div class="card height-auto">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6"> All Hostels</div>
                                <div class="col-md-6" align="right">
                                    @can('hostel-write')
                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div id="createNewHostel">
                                                <i class="fa fa-plus" style="font-size: 15px;color: blue"> Create New Hostel</i>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                            </div>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table width="100%" class="table table-bordered table-striped table-condensed" id="tblHostel">
                                    <th>Sl.No</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Address</th>
                                    <th>Floor Management</th>
                                    <th>Capacity</th>
                                    <th>Available</th>
                                    <th>Action</th>
                                    @php $sl=0; @endphp
                                    @foreach($retrieveAllHostels as $retrieveSingleHostels)
                                        @php $sl++; @endphp
                                        <tr id="hostel{{$retrieveSingleHostels->id}}">
                                            <td>{{$sl}}</td>
                                            <td id="hostelName{{$retrieveSingleHostels->id}}">{{$retrieveSingleHostels->hostel_name}}</td>
                                            <td id="hostelType{{$retrieveSingleHostels->id}}">{{ucwords($retrieveSingleHostels->type)}}</td>
                                            <td id="hostelAddress{{$retrieveSingleHostels->id}}">{{$retrieveSingleHostels->address}}</td>
                                            <td>
                                                <button type="button" class="btn btn-info btn-lg" data-bs-toggle="modal" data-bs-target="#hostelFloorModal{{$retrieveSingleHostels->id}}">
                                                    @can('hostel-write')
                                                        @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            Manage
                                                        @else
                                                            View
                                                        @endif
                                                    @else
                                                        View
                                                    @endcan
                                                </button>

                                                <!-- Modal -->
                                                <div class="modal fade" id="hostelFloorModal{{$retrieveSingleHostels->id}}" role="dialog" style="margin-top: 3%">
                                                    <div class="modal-dialog modal-sm">
                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Manage Hostel Floor</h4>
                                                                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                @can('hostel-write')
                                                                    <form action="{{route('save-new-hostel-floor')}}" method="post">
                                                                        @csrf
                                                                        Floor Number: <input type="number" name="floor_number" class="form-control" required>
                                                                        Floor Name: <input type="text" name="floor_name" class="form-control" required>
                                                                        <input type="hidden" name="hostelId" value="{{$retrieveSingleHostels->id}}">
                                                                        <div align="right" style="margin-top: 4px">
                                                                            <button type="submit" class="btn btn-info btn-lg">Save</button>
                                                                        </div>
                                                                    </form>
                                                                @endcan
                                                                <table width="100%" style="margin-top: 4px">
                                                                    <th>Floor Number</th>
                                                                    <th>Floor Name</th>
                                                                    <th>Action</th>
                                                                    @foreach($retrieveAllHostelFloors as $retrieveSingleHostelFloors)
                                                                        @if($retrieveSingleHostelFloors->hostel_id==$retrieveSingleHostels->id)
                                                                            <tr>
                                                                                <td>{{$retrieveSingleHostelFloors->floor_number}}</td>
                                                                                <td>{{$retrieveSingleHostelFloors->floor_name}}</td>
                                                                                <td>
                                                                                    @can('hostel-write')
                                                                                        <i class="fa fa-trash" style="color: red"></i>
                                                                                    @endcan
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                    @endforeach
                                                                </table>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>


                                            </td>
                                            <td>
                                                @php $totCapacity   =  0; @endphp
                                                @foreach($hostelRoomCapacity as $singleHostelRoomCapacity)
                                                    @if($retrieveSingleHostels->id==$singleHostelRoomCapacity->hostel_id)
                                                        @php $totCapacity   =  $singleHostelRoomCapacity->tot_beds; @endphp
                                                        {{$singleHostelRoomCapacity->tot_beds}}
                                                        @php $totCapacity   =  $singleHostelRoomCapacity->tot_beds; @endphp
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @php $check =   0; @endphp
                                                @foreach($hostelRoomAvailable as $singleHostelRoomAvailable)
                                                    @if($singleHostelRoomAvailable->hostel_id==$retrieveSingleHostels->id)
                                                        @php $check =   1; @endphp
                                                        {{$totCapacity - $singleHostelRoomAvailable->totAlloted}}
                                                    @endif
                                                @endforeach
                                                @if($check==0)
                                                    --}}{{--{{$singleHostelRoomCapacity->tot_beds}}--}}{{--
                                                    {{$totCapacity}}
                                                @endif
                                            </td>
                                            <td>
                                                @can('hostel-write')
                                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <i class="fa fa-edit" style="font-size:18px;color:blue" onclick="editHostel({{$retrieveSingleHostels->id}})"></i>
                                                        <i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true" onclick="deleteHostel({{$retrieveSingleHostels->id}})"></i>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                    <label hidden id="lastSlSession">{{$sl}}</label>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div id="divNewHostel" class="col-sm-4" hidden>
                        --}}{{--<span style="font-size: 17px">
                            <b>Create Hostel</b> <br>
                        </span>--}}{{--
                        <div class="card height-auto">
                            <div class="card-header">
                                Add New Hostel
                            </div>
                            <div class="card-body">
                        <span style="font-size: 12px;">
                        <b>Name</b> : <span id="errorHostelName" style="color: red"></span>
                        <input type="text" class="form-control" id="hostelName">
                        <b>Type</b> : <span id="errorHostelType" style="color: red"></span>
                        <select name="" id="hostelType" class="form-control">
                        <option value="boys">Boys</option>
                        <option value="girls">Girls</option>
                        <option value="combine">Combine</option>
                        </select>
                        <b>Address</b> : <span id="errorHostelAddress" style="color: red"></span>
                            <textarea name="" id="hostelAddress" cols="20" rows="5" class="form-control"></textarea>
                        <b>Description</b> : <span id="errorHostelDescription" style="color: red"></span>
                            <textarea name="" id="hostelDescription" cols="20" rows="5" class="form-control"></textarea>
                        <input type="button" value="Create" class="btn btn-primary" id="btnSaveHostel">
                        <input type="button" value="Close" id="btnNewClose" class="btn btn-default">
                        </span>
                            </div>
                        </div>
                    </div>

                    <div id="divEditHostel" class="col-sm-4" hidden>
                        <span style="font-size: 17px">
                        <b>Edit Hostel</b> <br>
                        </span>
                                <span style="font-size: 12px;">
                        <b>Name</b> : <span id="editErrorHostelName" style="color: red"></span>
                            <input type="text" class="form-control" id="editHostelName">
                        <b>Type</b> : <span id="editErrorHostelType" style="color: red"></span>
                            <select name="" id="editHostelType" class="form-control">
                            <option value="boys">Boys</option>
                            <option value="girls">Girls</option>
                            <option value="combine">Combine</option>
                        </select>
                        <b>Address</b> : <span id="editErrorHostelAddress" style="color: red"></span>
                            <textarea name="" id="editHostelAddress" cols="20" rows="5" class="form-control"></textarea>
                        <b>Description</b> : <span id="editErrorHostelDescription" style="color: red"></span>
                            <textarea name="" id="editHostelDescription" cols="20" rows="5" class="form-control"></textarea>
                        <input type="button" value="Update" class="btn btn-primary" id="btnEditHostel">
                        <input type="button" value="Close" class="btn btn-default" id="btnEditClose">
                        <input type="hidden" id="editHostelID">
                        </span>
                                <br><br><br>
                    </div>



                </div>
                <div id="divRoomType" hidden>
                    <div id="divNewRoomType" class="col-sm-4" hidden>
                        <div><b>Create Room Type</b></div>
                        <div>
                            <div>
                                <b>Room Type</b> : <span id="errorRoomTypeName" style="color: red"></span>
                                <input type="text" class="form-control" id="roomTypeName">
                            </div>
                            <div>
                                <b>Description</b> : <span id="errorRoomTypeDescription" style="color: red"></span>
                                <textarea name="" id="roomTypeDescription" cols="20" rows="5" class="form-control"></textarea>
                                <input type="button" value="Create" class="btn btn-primary" id="btnSaveRoomType">
                                <input type="button" value="Close" id="btnNewRoomTypeClose" class="btn btn-default">
                            </div>
                        </div>
                    </div>

                    --}}{{--<div class="card height-auto">
                        <div class="card-body">

                        </div>
                    </div>--}}{{--
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    Hostel Rooms Types
                                </div>
                                <div class="col-md-6" align="right">
                                    @can('hostel-write')
                                        <b><span id="createNewRoomType" style="font-size: 15px;color: #0000ff"><i class="fa fa-plus">Create New Room Type</i></span></b>
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table style="width:100%" class="table table-bordered table-striped table-condensed" id="tblRoomType">
                                <tr>
                                    <th>Sl.No</th>
                                    <th>Room Type</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                                @php $sl=0; @endphp
                                @foreach($retrieveAllRoomTypes as $retrieveSingleRoomTypes)
                                    @php $sl++; @endphp
                                    <tr id="roomType{{$retrieveSingleRoomTypes->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            @can('hostel-write')
                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" value="{{$retrieveSingleRoomTypes->room_type}}" class="field-name-disabled" onblur="updateRoomTypeAndDescription(this,'{{$retrieveSingleRoomTypes->id}}','roomtype')">
                                                @else
                                                    <span>{{$retrieveSingleRoomTypes->room_type}}</span>
                                                @endif
                                            @else
                                                <span>{{$retrieveSingleRoomTypes->room_type}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can('hostel-write')
                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <textarea name="" id="" cols="50" rows="5" class="field-name-disabled"
                                                              onblur="updateRoomTypeAndDescription(this,'{{$retrieveSingleRoomTypes->id}}','roomtypedescription')">{{$retrieveSingleRoomTypes->description}}</textarea>
                                                @else
                                                    <span>{{$retrieveSingleRoomTypes->description}}</span>
                                                @endif
                                            @else
                                                <span>{{$retrieveSingleRoomTypes->description}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can('hostel-write')
                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true" onclick="deleteRoomType({{$retrieveSingleRoomTypes->id}})"></i>
                                                @endif
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                                <label hidden id="lastSlRoomType">{{$sl}}</label>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>--}}
@endsection

@section('custom-script')
    <script>
        /*$(function () {
            $('#addnewHostel').select2({
                dropdownParent: $('#addHostelRoomType')
            });
            $('#editHostelType').select2({
                dropdownParent: $('#editHostelRoomType')
            });
        });*/

        $(function () {
            $('#hostel_warden').removeClass("active show");
            $('#hostel1').addClass("active show");

        })

        function updateRoomTypeAndDescription(values,rtID,type) {
            var roomTypeId  =   rtID;
            var value       =   null;
            if(type=="roomtype"){
                value   =   $(values).val();
            }
            else if(type=="roomtypedescription"){
                value   =   $(values).val();
            }
            $.ajax({
                method      :   "PATCH",
                url         :   "{{route('update-roomtype')}}",
                dataType    :   "json",
                data: {
                    roomTypeId   :   roomTypeId,
                    type         :   type,
                    value        :   value,
                    "_token"     :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log('success');
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }

                },
                error: function () {
                }
            })

        }
        function editHostel(hId) {
            let hostelId    =   hId;
            $.ajax({
                method      :   "get",
                url         :   "{{route('edit-hostel')}}",
                dataType    :   "json",
                data: {
                    hostelId   :   hostelId,
                    "_token"   :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        $('#editHostelName').val(response.hostelName);
                        $("#editHostelType").val(response.hostelType).change();
                        $('#editHostelAddress').val(response.hostelAddress);
                        $('#editHostelDescription').val(response.hostelDescription);
                        $('#editHostelID').val(hostelId);

                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }
                },
                error: function () {
                }
            })
        }

        function deleteHostel(hId) {
            var c   =   confirm("Do You want to delete this Hostel ? ");
            if (c==true){
                console.log(hId);
                var hostelId    =   hId;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-hostel')}}",
                    dataType    :   "json",
                    data: {
                        hostelId   :   hostelId,
                        "_token"   :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Hostel Deleted");
                            $('#hostel'+hostelId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted").css('color','red');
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

        function deleteRoomType(rtId) {
            var c   =   confirm("Do You want to delete this Room Type ? ");
            if (c==true){
                console.log(rtId);
                var roomTypeId    =   rtId;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-roomtype')}}",
                    dataType    :   "json",
                    data: {
                        roomTypeId   :   roomTypeId,
                        "_token"     :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Room Type Deleted");
                            $('#roomType'+roomTypeId).remove();
                            $("#msg").html("");
                            $("#msg").fadeIn();
                            $("#msg").html("Deleted").css('color','red');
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

            $('.deleteHostelFloor').click(function () {
                if(confirm("Do you want to delete?")){
                    let floor_id    =   $(this).data('floor');
                    console.log(floor_id);
                    $.ajax({
                        method      :   "Delete",
                        url         :   "{{route('delete-hostel-floor')}}",
                        dataType    :   "json",
                        data: {
                            floor_id   :   floor_id,
                            "_token"   :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if(response.status=="success"){
                                alert(response.message);
                                $('#floor'+floor_id).remove();
                            }
                            else if(response.status=="fail"){
                                alert(response.message);
                            }
                            else{}
                        },
                        error: function () {
                        }
                    })
                }
            });

            $('#createNewHostel').click(function () {
                $('#divNewHostel').prop('hidden',false);
                $('#createNewHostel').prop('hidden',true);
                $('#divEditHostel').prop('hidden',true);
            });

            $('#createNewRoomType').click(function () {
                $('#divNewRoomType').prop('hidden',false);
                $('#createNewRoomType').prop('hidden',true);
            });

            $('#btnNewClose').click(function () {
                $('#divNewHostel').prop('hidden',true);
                $('#createNewHostel').prop('hidden',false);
            });

            $('#btnNewRoomTypeClose').click(function () {
                $('#divNewRoomType').prop('hidden',true);
                $('#createNewRoomType').prop('hidden',false);
            });

            $('#btnEditClose').click(function () {
                $('#divEditHostel').prop('hidden',true);
                $('#createNewHostel').prop('hidden',false);
            });

            $('#btnEditHostel').click(function () {
                var error               =   0;
                var hostelName          =   $('#editHostelName').val();
                var hostelType          =   $('#editHostelType').val();
                var hostelAddress       =   $('#editHostelAddress').val();
                var hostelDescription   =   $('#editHostelDescription').val();
                if(hostelName==""){
                    $('#editErrorHostelName').fadeIn();
                    $('#editErrorHostelName').html("Hostel Name can't be null");
                    $('#editErrorHostelName').fadeOut(5000);
                    console.log("Hostel Name can't be null");
                    error   =   1;
                }
                if(hostelType==""){
                    $('#editErrorHostelType').fadeIn();
                    $('#editErrorHostelType').html("Hostel Type can't be null");
                    $('#editErrorHostelType').fadeOut(5000);
                    console.log("Hostel Type can't be null");
                    error   =   1;
                }
                if(hostelAddress==""){
                    $('#editErrorHostelAddress').fadeIn();
                    $('#editErrorHostelAddress').html("Hostel Address can't be null");
                    $('#editErrorHostelAddress').fadeOut(5000);
                    console.log("Hostel Address can't be null");
                    error   =   1;
                }
                if(hostelDescription==""){
                    $('#editErrorHostelDescription').fadeIn();
                    $('#editErrorHostelDescription').html("Hostel Description can't be null");
                    $('#editErrorHostelDescription').fadeOut(5000);
                    console.log("Hostel Description can't be null");
                    error   =   1;
                }
                if(error==0){
                    console.log("good");
                    var url             =   "{{route('update-hostel')}}";
                    var editHostelID    =   $('#editHostelID').val();
                    $.post(url, {
                        hostelName          :   hostelName,
                        hostelType          :   hostelType,
                        hostelAddress       :   hostelAddress,
                        hostelDescription   :   hostelDescription,
                        editHostelID        :   editHostelID,
                        _token              :   "{{csrf_token()}}"
                    },function (data) {
                        if (data.status === "success") {
                            $('#msg').fadeIn();
                            $('#msg').html("Hostel details updated successfully");
                            $('#msg').fadeOut(5000);

                            $('#hostelName'+editHostelID).html(hostelName);
                            $('#hostelType'+editHostelID).html(hostelType);
                            $('#hostelAddress'+editHostelID).html(hostelAddress);
                        }
                        if (data.status === "fail") {

                        }
                    })

                }
            });

            $("input[name^='hostelFloor']").keypress(function (e) {
                //if the letter is not digit then display error and don't type anything
                if (e.which != 8 && e.which !=	46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                    //display error message
                    //$("#errorHostelFloor").html("Digits Only").show().fadeOut("slow");
                    return false;
                }
            });

            $('#btnSaveHostel').click(function () {
                var error               =   0;
                var hostelName          =   $('#hostelName').val();
                var hostelType          =   $('#hostelType').val();
                var hostelFloor         =   $('#hostelFloor').val();
                var hostelAddress       =   $('#hostelAddress').val();
                var hostelDescription   =   $('#hostelDescription').val();
                if(hostelName==""){
                    $('#errorHostelName').fadeIn();
                    $('#errorHostelName').html("Hostel Name can't be null");
                    $('#errorHostelName').fadeOut(5000);
                    console.log("Hostel Name can't be null");
                    error   =   1;
                }
                if(hostelType==""){
                    $('#errorHostelType').fadeIn();
                    $('#errorHostelType').html("Hostel Type can't be null");
                    $('#errorHostelType').fadeOut(5000);
                    console.log("Hostel Type can't be null");
                    error   =   1;
                }
                if(hostelFloor==""){
                    $('#errorHostelFloor').fadeIn();
                    $('#errorHostelFloor').html("Hostel Floor can't be null");
                    $('#errorHostelFloor').fadeOut(5000);
                    console.log("Hostel Floor can't be null");
                    error   =   1;
                }
                if(hostelAddress==""){
                    $('#errorHostelAddress').fadeIn();
                    $('#errorHostelAddress').html("Hostel Address can't be null");
                    $('#errorHostelAddress').fadeOut(5000);
                    console.log("Hostel Address can't be null");
                    error   =   1;
                }
                if(hostelDescription==""){
                    $('#errorHostelDescription').fadeIn();
                    $('#errorHostelDescription').html("Hostel Description can't be null");
                    $('#errorHostelDescription').fadeOut(5000);
                    console.log("Hostel Description can't be null");
                    error   =   1;
                }
                if(error==0){
                    console.log("good");
                    var url      =  "{{route('save-hostel')}}";
                    var lastSl   =  parseInt($('#lastSlSession').text())    +   1;
                    $.post(url, {
                            hostelName          :   hostelName,
                            hostelType          :   hostelType,
                            hostelFloor         :   hostelFloor,
                            hostelAddress       :   hostelAddress,
                            hostelDescription   :   hostelDescription,
                            _token              :   "{{csrf_token()}}"},
                        function (data) {
                            if (data.status === "success") {
                                $("#dName").val('');
                                $("#msg").html("Hostel Created Successfully").css('color','green');
                                $("#msg").fadeOut(4000);
                                $('#lastSlSession').html(lastSl);

                                $("#tblHostel").append(
                                    '<tr id="hostel'+data.hostelId+'">'+
                                    '<td>'+lastSl+'</td>'+
                                    '<td>'+hostelName+'</td>'+
                                    '<td>'+hostelType+'</td>'+
                                    '<td>'+hostelAddress+'</td>'+
                                    '<td>'+hostelFloor+'</td>'+
                                    '<td>0</td>'+
                                    '<td>0</td>'+
                                    '<td>'+
                                    '<i class="fa fa-edit" style="font-size:18px;color:blue"></i>'+
                                    '<i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true" onclick="deleteHostel('+data.hostelId+')"></i>'+
                                    '</td>'+
                                    '</tr>'
                                );
                                $('#hostelName').val("");
                                $('#hostelAddress').val("");
                                $('#hostelDescription').val("");
                            }
                            if (data.status === "fail") {

                            }
                        })
                }

            });

            $('#btnSaveRoomType').click(function () {
                var error                   =   0;
                var roomType                =   $('#roomTypeName').val();
                var roomTypeDescription     =   $('#roomTypeDescription').val();
                if(roomType==""){
                    $('#errorRoomTypeName').fadeIn();
                    $('#errorRoomTypeName').html("Room Type can't be null");
                    $('#errorRoomTypeName').fadeOut(5000);
                    console.log("Room Type can't be null");
                    error   =   1;
                }
                if(roomTypeDescription==""){
                    $('#errorRoomTypeDescription').fadeIn();
                    $('#errorRoomTypeDescription').html("Room Type Description can't be null");
                    $('#errorRoomTypeDescription').fadeOut(5000);
                    console.log("Room Type Description can't be null");
                    error   =   1;
                }
                if(error==0){
                    console.log("good");
                    var url         =   "{{route('save-roomtype')}}";
                    var lastSl      =   parseInt($('#lastSlRoomType').text())+1;
                    $.post(url, {
                            roomType                :   roomType,
                            roomTypeDescription     :   roomTypeDescription,
                            _token                  :   "{{csrf_token()}}"},
                        function (data) {
                            if (data.status === "success") {
                                $("#dName").val('');
                                $("#msg").html("Room Type Saved Successfully").css('color','green');
                                $("#msg").fadeOut(4000);
                                $('#lastSlRoomType').html(lastSl);

                                $("#tblRoomType").append(
                                    '<tr id="roomType'+data.roomTypeId+'">'+
                                    '<td>'+lastSl+'</td>'+
                                    '<td>'+
                                    '<input type="text" value="'+roomType+'" class="field-name-disabled"' +
                                    'onblur="updateRoomTypeAndDescription(this,'+data.roomTypeId+',"/roomtype"/)">'+
                                    '</td>'+
                                    '<td>'+
                                    '<textarea name="" id="" cols="200" rows="5" class="field-name-disabled"' +
                                    'onblur="updateRoomTypeAndDescription(this,'+data.roomTypeId+',"/roomtypedescription/")">'+roomTypeDescription+'</textarea>'+
                                    '</td>'+
                                    '<td>'+
                                    '<i class="fa fa-trash" style="font-size:18px;color:red" aria-hidden="true" onclick="deleteRoomType('+data.roomTypeId+')"></i>'+
                                    '</td>'+
                                    '</tr>'
                                );
                                $('#roomTypeName').val("");
                                $('#roomTypeDescription').val("");
                            }
                            if (data.status === "fail") {

                            }
                        })
                }
            });

            /*$('#hostel').click(function () {

            });*/

            $('#hostel').click(function () {
                $("#divHostel").prop('hidden',false);
                $("#divRoomType").prop('hidden',true);
                $('#divNewHostel').prop('hidden',true);
                $('#createNewHostel').prop('hidden',false);
                $('#divEditHostel').prop('hidden',true);
                $('#createNewHostel').prop('hidden',false);
            });

            $('#roomType').click(function () {
                $("#divRoomType").prop('hidden',false);
                $("#divHostel").prop('hidden',true);
                $('#divNewRoomType').prop('hidden',true);
                $('#createNewRoomType').prop('hidden',false);
            });
        });

    </script>
@endsection
