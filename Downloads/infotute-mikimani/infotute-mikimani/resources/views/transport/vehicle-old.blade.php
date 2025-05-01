@extends('layouts.master1')
@section('title')
    Vehicle
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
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
        .removeDriver{

        }
        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 200px;
            background-color: white;
            color: #000000;
            font-size: 10px;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        <span id="messageDetail"></span>
        @include('layouts.messages')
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

        <!-- Modal -->
        <div class="modal fade" id="addNewVehicleModal" role="dialog" style="margin-top: 4%">
            <div class="modal-dialog modal-sm">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add New Vehicle</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{route('save-vehicle')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <table>
                                <tr>
                                    <td>Number</td>
                                    <td>
                                        <input type="text" name="vehicleNumber" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Model</td>
                                    <td>
                                        <input type="text" name="vehicleModel" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Seats</td>
                                    <td>
                                        <input type="number" name="vehicleSeats" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td>
                                        <textarea name="vehicleDescription" id="" cols="30" rows="10" class="form-control">

                                        </textarea>
                                    </td>
                                </tr>
                            </table>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                <div class="modal-dialog modal-sm">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Assign Route</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        {{--<form action="{{route('save-vehicle')}}" method="post">--}}
                        {{--@csrf--}}
                        <div class="modal-body">
                            <table width="100%" class="table">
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
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                        {{--</form>--}}
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal -->
        <form action="{{route('assign-driver')}}" method="post">
            @csrf
            <div class="modal fade" id="assignDriverModal" role="dialog" style="margin-top: 4%">
                <div class="modal-dialog modal-sm">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Assign Driver</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        {{--<form action="{{route('save-vehicle')}}" method="post">--}}
                        {{--@csrf--}}
                        <div class="modal-body">
                            <table width="100%" class="table">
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
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                        {{--</form>--}}
                    </div>
                </div>
            </div>
        </form>

        <!-- Modal -->
        <div class="modal fade" id="editVehicleModal" role="dialog"  style="margin-top: 4%">
            <div class="modal-dialog modal-sm">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Vehicle</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{route('update-vehicle-detail')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <table>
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
                            </table>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="vehicleID" name="vehicleID">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>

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

        $(document).ready(function () {
            @foreach($allocatedDriver as $allocatedSingleDriver)
                var did =   {{$allocatedSingleDriver->driver_id}};
                $('.activeDriver'+did).prop("disabled", true);
            @endforeach
        });

    </script>
@endsection
