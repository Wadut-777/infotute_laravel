@extends('layouts_new.master')
@section('title')
    Vehicle
@endsection
@section('custom-css')
    <style>
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 2px;
        }

        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }


        .example h3 > small {
            font-weight: 200;
            font-size: 0.75em;
            color: #939aa5;
        }

        .rheaGap
        {
            padding: 7px;
        }
        .wholeSpace
        {
            padding: 10px;
        }


        .badge {
            position: relative;
            /*width: 200px;*/
            cursor: pointer;
            text-align: left;
            user-select: none;
            -webkit-transform: translateZ(0);
            -webkit-font-smoothing: antialiased
        }
        #trigger a {
            display:block;
            height:100%;
            width:100%;
        }
        .dialog {

            background: #fff;
            bottom: -200%;
            color: #666;
            display: block;
            left: 30px;
            opacity: 0;
            /*padding: 25px;*/
            pointer-events: none;
            position: absolute;
            width: 100%;
            transform: translateY(10px);
            transition: all .25s ease-out;
            padding-left: 25px;
            padding-top: 10px;
            padding-bottom: 10px;
        }
        #trigger:hover ~ .dialog,
        #trigger:hover + .dialog
        #trigger:active ~ .dialog,
        #trigger:active + .dialog {
            opacity: 1;
        }
        .dialog:target {
            opacity:1;
            pointer-events: auto;
        }

        .close.button {
            color: #666;
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 15px;
            text-decoration: none;
        }


        .close.box {
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            color: inherit;
            text-decoration:none;
        }

        #open3
        {
            background: #d4e8f5;
            border: 1px solid #bce6f1;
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
                            <a href="javascript:void(0);" class="h3 author-name">Vehicle</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Vehicle</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        @include('transport.transport_management_topbar')
                        <div class="box-header without-border mt-0">

                                <div class="box-title">All Vehicles</div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                @can('transport-write')
                                    <div class="btn-group mt-2 mb-2">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addNewVehicleModal">
                                            <i class="fs-6" data-feather="plus"></i>
                                            <div class="d-inline pt-1">Add Vehicles</div>
                                        </button>
                                    </div>
                                    <div class="btn-group mt-2 mb-2">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#assignDriverModal">
                                            <i class="glyphicon glyphicon-edit"></i>
                                            <div class="d-inline pt-1">Assign Driver</div>
                                        </button>
                                    </div>
                                    <div class="btn-group mt-2 mb-2">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#assignRouteModal">
                                            <i class="glyphicon glyphicon-edit"></i>
                                            <div class="d-inline pt-1">Assign Route</div>
                                        </button>
                                    </div>
                                @endcan
                            </div>
                        </div>

                        <div class="box-body pt-0">
                            <div class="table-responsive">
                                <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl No</th>
                                        <th class="wd-15p">Number</th>
                                        <th class="wd-15p">Model</th>
                                        <th class="wd-15p">Total Seat</th>
                                        <th class="wd-15p">Available Seat</th>
                                        <th class="wd-15p">Route</th>
                                        <th class="wd-15p">Driver Name</th>
                                        <th class="wd-15p">Driver Phone</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl    =   0;@endphp
                                    @foreach($retrieveAllVehicle as $retrieveSingleVehicle)
                                        @php $sl  ++ ;@endphp
                                        <tr id="vehicle{{$retrieveSingleVehicle->vid}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$retrieveSingleVehicle->number}}</td>
                                            <td>{{$retrieveSingleVehicle->model}}</td>
                                            <td>{{$retrieveSingleVehicle->seats}}</td>
                                            <td>
                                                @php $check =   0;@endphp
                                                @foreach($allocatedBusSeat as $singleBusSeat)
                                                    @if($singleBusSeat->vehicle_id==$retrieveSingleVehicle->vid)
                                                        @php $check =   1;@endphp
                                                        {{$retrieveSingleVehicle->seats-$singleBusSeat->alloted}}
                                                    @endif
                                                @endforeach
                                                @if($check==0)
                                                    {{$retrieveSingleVehicle->seats}}
                                                @endif
                                            </td>
                                            <td>
                                <div id="removeRoute{{$retrieveSingleVehicle->vid}}">
                                    <span>{{$retrieveSingleVehicle->destination}}</span>
                                    @if($retrieveSingleVehicle->destination)
                                        {{--<div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                            <span class="tooltiptext">
                                                <br>
                                                @foreach($allVehicleRouteStoppage as $singleVehicleRouteStoppage)
                                                    @if($singleVehicleRouteStoppage->vehicle_route_id==$retrieveSingleVehicle->vrid)
                                                        <span class="btn btn-info">
                                                            {{$singleVehicleRouteStoppage->stoppage_name}} ( INR {{$singleVehicleRouteStoppage->price}} )
                                                        </span>
                                                        <br>
                                                    @endif
                                                @endforeach

                                            </span>
                                        </div>--}}
                                        <div class="badge" style="width: 200px;">
                                            <div id="trigger">
                                                <i class="fa fa-info-circle" aria-hidden="true" style="color: #2973da"></i>&nbsp;
                                            </div>
                                            <div id="open3" class="dialog">
                                                @foreach($allVehicleRouteStoppage as $singleVehicleRouteStoppage)
                                                    @if($singleVehicleRouteStoppage->vehicle_route_id==$retrieveSingleVehicle->vrid)
                                                        <div class="row" style="padding-bottom: 5px">
                                                            <span class="tag tag-azure">{{$singleVehicleRouteStoppage->stoppage_name}} ( INR {{$singleVehicleRouteStoppage->price}} )</span>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                            </td>
                                            <td>
                                <span id="removeDriverName{{$retrieveSingleVehicle->vid}}">
                                    {{$retrieveSingleVehicle->fName}} {{$retrieveSingleVehicle->lName}}
                                </span>
                                            </td>
                                            <td>
                                <span id="removeDriverPhone{{$retrieveSingleVehicle->vid}}">
                                    {{$retrieveSingleVehicle->phone}}
                                </span>
                                            </td>
                                            <td>
                                                @can('transport-write')
                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editVehicleModal"><i class="ti ti-pencil" onclick="editVehicle('{{$retrieveSingleVehicle->vid}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteVehicle('{{$retrieveSingleVehicle->vid}}')" style="color: red"></i></a>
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
            </div>
        </div>
    </div>

    {{--<div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <b>All Vehicles</b>
                    </div>
                    <div class="col-md-6">
                        @can('transport-write')
                            <div align="right">
                                <button class="btn btn-primary" data-toggle="modal" data-target="#addNewVehicleModal">Add New Vehicle</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <button class="btn btn-info" data-toggle="modal" data-target="#assignDriverModal">Assign Driver</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <button class="btn btn-info" data-toggle="modal" data-target="#assignRouteModal">Assign Route</button>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table" id="tblVehicle">
                    <th>sl no</th>
                    <th>Number</th>
                    <th>Model</th>
                    <th>Total Seat</th>
                    <th>Available Seat</th>
                    <th>Route</th>
                    <th>Driver Name</th>
                    <th>Driver Phone</th>
                    <th>Action</th>
                    @php $sl    =   0;@endphp
                    @foreach($retrieveAllVehicle as $retrieveSingleVehicle)
                        @php $sl  ++ ;@endphp
                        <tr id="vehicle{{$retrieveSingleVehicle->vid}}">
                            <td>{{$sl}}</td>
                            <td>{{$retrieveSingleVehicle->number}}</td>
                            <td>{{$retrieveSingleVehicle->model}}</td>
                            <td>{{$retrieveSingleVehicle->seats}}</td>
                            <td>
                                @php $check =   0;@endphp
                                @foreach($allocatedBusSeat as $singleBusSeat)
                                    @if($singleBusSeat->vehicle_id==$retrieveSingleVehicle->vid)
                                        @php $check =   1;@endphp
                                        {{$retrieveSingleVehicle->seats-$singleBusSeat->alloted}}
                                    @endif
                                @endforeach
                                @if($check==0)
                                    {{$retrieveSingleVehicle->seats}}
                                @endif
                            </td>
                            <td>
                                <span id="removeRoute{{$retrieveSingleVehicle->vid}}">
                                    {{$retrieveSingleVehicle->destination}}
                                    @if($retrieveSingleVehicle->destination)
                                        <div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                            <span class="tooltiptext">
                                                <br>
                                                @foreach($allVehicleRouteStoppage as $singleVehicleRouteStoppage)
                                                    @if($singleVehicleRouteStoppage->vehicle_route_id==$retrieveSingleVehicle->vrid)
                                                        <span class="btn btn-info">
                                                            {{$singleVehicleRouteStoppage->stoppage_name}} ( INR {{$singleVehicleRouteStoppage->price}} )
                                                        </span>
                                                        <br>
                                                    @endif
                                                @endforeach

                                            </span>
                                        </div>
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span id="removeDriverName{{$retrieveSingleVehicle->vid}}">
                                    {{$retrieveSingleVehicle->fName}} {{$retrieveSingleVehicle->lName}}
                                </span>
                            </td>
                            <td>
                                <span id="removeDriverPhone{{$retrieveSingleVehicle->vid}}">
                                    {{$retrieveSingleVehicle->phone}}
                                </span>
                            </td>
                            <td>
                                @can('transport-write')
                                    <i class="fa fa-edit" style="color: blue" onclick="editVehicle('{{$retrieveSingleVehicle->vid}}')" data-toggle="modal" data-target="#editVehicleModal"></i>&nbsp;&nbsp;&nbsp;
                                    <i class="fa fa-trash" style="color: red" onclick="deleteVehicle('{{$retrieveSingleVehicle->vid}}')"></i>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>--}}
        <!-- Modal -->
        <div class="modal fade" id="addNewVehicleModal" role="dialog">
            <div class="modal-dialog" style="margin-top: 8%">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Add New Vehicle</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form action="{{route('save-vehicle')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Number</label>
                                        <input type="text" name="vehicleNumber" class="form-control" value="{{old('vehicleNumber')}}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Model</label>
                                        <input type="text" name="vehicleModel" class="form-control" value="{{old('vehicleModel')}}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Seats</label>
                                        <input type="number" name="vehicleSeats" class="form-control" value="{{old('vehicleSeats')}}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="vehicleDescription" id="" cols="30" rows="2" class="form-control">{{old('vehicleDescription')}}</textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <form action="{{route('assign-bus-route')}}" method="post">
            @csrf
            <div class="modal fade" id="assignRouteModal" role="dialog">
                <br><br><br><br>
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Assign Route</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                <th>Vehicle</th>
                                <th>Route</th>
                                <th>Action</th>
                                @foreach($retrieveAllVehicle as $retrieveSingleVehicle)
                                    <tr>
                                        <td>{{$retrieveSingleVehicle->number}}</td>
                                        <td>
                                            @php $check = 0;@endphp
                                            @php $driverID = 0;@endphp
                                            <select name="vehicle[{{$retrieveSingleVehicle->vid}}]" id="" class="form-control">
                                                <option value="" selected hidden>Select a Route</option>
                                                @foreach($vehicleRoutes as $singleVehicleRoutes)
                                                    @if($singleVehicleRoutes->id==$retrieveSingleVehicle->vehicle_route_id)
                                                        @php $check     =  1; @endphp
                                                        @php $routeID   =  $singleVehicleRoutes->id;@endphp
                                                        <option class="activeRoute{{$singleVehicleRoutes->id}}{{$retrieveSingleVehicle->vid}}" selected value="{{$singleVehicleRoutes->id}}">{{$singleVehicleRoutes->destination}}</option>
                                                    @else
                                                        <option class="activeRoute{{$singleVehicleRoutes->id}}{{$retrieveSingleVehicle->vid}}" value="{{$singleVehicleRoutes->id}}">{{$singleVehicleRoutes->destination}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            @if($check==1)
                                                <span id="rou{{$retrieveSingleVehicle->vid}}" onclick="unallocateRoute('{{$retrieveSingleVehicle->vid}}','{{$routeID}}')" style="color: red">Remove</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal -->
        <form action="{{route('assign-driver')}}" method="post">
            @csrf
            <div class="modal fade" id="assignDriverModal" role="dialog">
                <div class="modal-dialog"  style="margin-top: 8%">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Assign Driver</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        {{--<form action="{{route('save-vehicle')}}" method="post">--}}
                        {{--@csrf--}}
                        <div class="modal-body">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Action</th>
                                @foreach($retrieveAllVehicle as $retrieveSingleVehicle)
                                    <tr>
                                        <td>{{$retrieveSingleVehicle->number}}</td>
                                        <td>
                                            @php $check = 0;@endphp
                                            @php $driverID = 0;@endphp
                                            <select name="vehicle[{{$retrieveSingleVehicle->vid}}]" id="" class="form-control">
                                                <option value="" selected hidden>Select a Driver</option>
                                                @foreach($retrieveAllDriver as $retrieveSingleDriver)
                                                    @if($retrieveSingleDriver->id==$retrieveSingleVehicle->driver_id)
                                                        @php $check     =  1; @endphp
                                                        @php $driverID  =  $retrieveSingleDriver->id;@endphp
                                                        <option class="activeDriver{{$retrieveSingleDriver->id}}" selected value="{{$retrieveSingleDriver->id}}">{{$retrieveSingleDriver->fName}} {{$retrieveSingleDriver->lName}}</option>
                                                    @else
                                                        <option class="activeDriver{{$retrieveSingleDriver->id}}" value="{{$retrieveSingleDriver->id}}">{{$retrieveSingleDriver->fName}} {{$retrieveSingleDriver->lName}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            @if($check==1)
                                                <span id="veh{{$retrieveSingleVehicle->vid}}" onclick="unallocateDriver('{{$retrieveSingleVehicle->vid}}','{{$driverID}}')" style="color: red">Remove</span>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            {{--@foreach($allocatedDriver as $allocatedSingleDriver)
                                <script>
                                    var did =   {{$allocatedSingleDriver->driver_id}};
                                    $('.activeDriver'+did).prop("disabled", true);
                                </script>
                            @endforeach--}}
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        {{--</form>--}}
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal -->
        <div class="modal fade" id="editVehicleModal" role="dialog">
            <div class="modal-dialog" style="margin-top: 8%">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Edit Vehicle</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form action="{{route('update-vehicle-detail')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Number</label>
                                        <input type="text" name="editVehicleNumber" id="editVehicleNumber" class="form-control">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Model</label>
                                        <input type="text" name="editVehicleModel" id="editVehicleModel" class="form-control">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Seats</label>
                                        <input type="number" name="editVehicleSeats" id="editVehicleSeats" class="form-control">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="editVehicleDescription" id="editVehicleDescription" cols="30" rows="2" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>

                            {{--<table>
                                <tr>
                                    <td>Number</td>
                                    <td>
                                        <input type="text" name="editVehicleNumber" id="editVehicleNumber" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Model</td>
                                    <td>
                                        <input type="text" name="editVehicleModel" id="editVehicleModel" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Seats</td>
                                    <td>
                                        <input type="number" name="editVehicleSeats" id="editVehicleSeats" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td>
                                        <textarea name="editVehicleDescription" id="editVehicleDescription" cols="30" rows="10" class="form-control">

                                        </textarea>
                                    </td>
                                </tr>
                            </table>--}}
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="hidden" id="vehicleID" name="vehicleID">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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
            $('#route').removeClass("active show");
            $('#vehicle').addClass("active show");
        });
        function unallocateRoute(vid,rid) {
            var c   =   confirm('Do you want to remove');
            if(c==true){
                console.log(rid);
                var vehicleId   =   vid;
                $.ajax({
                    method    : "delete",
                    url       : "{{route('unallocate-bus-route')}}",
                    dataType  : "json",
                    data: {
                        vehicleId   : vehicleId,
                        "_token"    : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status == "success") {
                            console.log("Unallocated Bus Route");
                            $('#rou'+vid).remove();
                            $('.activeRoute'+rid+vid).prop("selected", false);
                            $('#removeRoute'+vid).remove();
                            /*$('#removeDriverPhone'+vid).remove();
                            $('.activeDriver'+did).prop("disabled", false);*/
                            //$("select option").prop("selected", false);
                        }
                        else if (response.status == "fail") {
                            console.log("fail");
                        }
                        else if (response.status == "NotFound") {
                            console.log("Not Found");
                        }
                    },
                    error: function () {
                        console.log('error')
                    }
                });
            }
        }

        function unallocateDriver(vid,did) {
            var c   =   confirm('Do you want to remove');
            if(c==true){
                console.log(vid);
                var vehicleId   =   vid;
                $.ajax({
                    method    : "delete",
                    url       : "{{route('unallocate-bus-driver')}}",
                    dataType  : "json",
                    data: {
                        vehicleId : vehicleId,
                        "_token"  : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status == "success") {
                            console.log("Unallocated Bus Driver");
                            $('#veh'+vid).remove();
                            $('#removeDriverName'+vid).remove();
                            $('#removeDriverPhone'+vid).remove();
                            $('.activeDriver'+did).prop("selected", false);
                            $('.activeDriver'+did).prop("disabled", false);
                            //$("select option").prop("selected", false);
                        }
                        else if (response.status == "fail") {
                            console.log("fail");
                        }
                        else if (response.status == "NotFound") {
                            console.log("Not Found");
                        }
                    },
                    error: function () {
                        console.log('error')
                    }
                });
            }
        }

        function editVehicle(vId) {
            console.log(vId);
            $('#vehicleID').val(vId);

            var vehicleId  =   vId;
            $.ajax({
                method: "get",
                url: "{{route('retrieve-bus-detail')}}",
                dataType: "json",
                data: {
                    vehicleId: vehicleId,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if (response.status == "success") {
                        console.log("Bus Detail Retrieved");
                        $('#editVehicleNumber').val(response.retrieveBusDetail.number);
                        $('#editVehicleModel').val(response.retrieveBusDetail.model);
                        $('#editVehicleSeats').val(response.retrieveBusDetail.seats);
                        $('#editVehicleDescription').val(response.retrieveBusDetail.description);

                    }
                    else if (response.status == "fail") {
                        console.log("fail");
                    }
                    else if (response.status == "NotFound") {
                        console.log("Not Found");
                    }
                },
                error: function () {
                    console.log('error')
                }
            });

        }

        function deleteVehicle(vID) {
            var c = confirm('Do you want to delete ? ');
            if(c==true){
                console.log(vID);
                var vehicleId  =   vID;
                $.ajax({
                    method    : "Delete",
                    url       : "{{route('delete-vehicle')}}",
                    dataType  : "json",
                    data: {
                        vehicleId : vehicleId,
                        "_token"  : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Vehicle Deleted");
                            $('#vehicle'+vehicleId).remove();
                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }
                        else if(response.status=="NotFound"){
                            console.log("Not Found");
                        }
                    },
                    error: function () {
                        console.log('error')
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

            @foreach($allocatedDriver as $allocatedSingleDriver)
                var did =   {{$allocatedSingleDriver->driver_id}};
                $('.activeDriver'+did).prop("disabled", true);
            @endforeach
        });

    </script>
@endsection
