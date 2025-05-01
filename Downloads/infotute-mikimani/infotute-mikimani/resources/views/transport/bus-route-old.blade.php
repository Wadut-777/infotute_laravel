@extends('layouts.master1')
@section('title')
    Bus Route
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
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        <span id="messageDetail"></span>
        @can('transport-write')
            <div class="card">
                <div class="card-header">
                    <b>CREATE VEHICLE ROUTE</b>
                </div>
                <form action="{{route('save-vehicle-route')}}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-5">
                                <table width="90%">
                                    <tr>
                                        <td>Route</td>
                                        <td>
                                            <input type="text" name="destination" class="form-control" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Description</td>
                                        <td>
                                            <textarea name="description" id="" cols="30" rows="10" class="form-control" required>

                                            </textarea>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-sm-7">
                                <h4><b>Stoppage Details</b></h4>
                                <table id="tableStoppage" width="70%" class="table">
                                    <th>Stop Name</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                    <tr id=route'+sl+'>
                                        <td>
                                            <input type="text" name="stopName[]" class="form-control" required>
                                        </td>
                                        <td>
                                            <input type="number" min="1" name="stopPrice[]" class="form-control" required>
                                        </td>
                                        <td></td>
                                    </tr>
                                </table>
                                <div align="right">
                                    <span id="btnAddRoute" class="btn btn-primary">Add Route</span>
                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="card-footer">
                        <div align="right">
                            <button class="btn btn-primary btn-lg" type="submit">&nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp;</button>
                        </div>
                    </div>
                </form>
            </div>
        @endcan


        <div class="card">
            <div class="card-header">
                <span>All Routes</span>
            </div>
            <div class="card-body">
                <table style="width:100%" class="table">
                    <th>sl</th>
                    <th>Route</th>
                    <th>Stoppages</th>
                    <th>Action</th>
                    @php $sl=0; @endphp
                    @foreach($allVehicleRoute as $singleVehicleRoute)
                        @php $sl++; @endphp
                        <tr id="busRoute{{$singleVehicleRoute->id}}">
                            <td>{{$sl}}</td>
                            <td><b>{{$singleVehicleRoute->destination}}</b></td>
                            <td>
                                @foreach($allVehicleRouteStoppage as $singleVehicleRouteStoppage)
                                    @if($singleVehicleRouteStoppage->vehicle_route_id==$singleVehicleRoute->id)
                                        <span class="btn btn-info">
                                    {{$singleVehicleRouteStoppage->stoppage_name}} ( INR {{$singleVehicleRouteStoppage->price}} )
                                </span>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                @can('transport-write')
                                    <i class="fa fa-edit" onclick="editBusRoute('{{$singleVehicleRoute->id}}')" style="color: blue" data-toggle="modal" data-target="#editBusRouteModal"></i>
                                    <i class="fa fa-trash" style="color: red" onclick="deleteBusRouteAndRouteStoppage('{{$singleVehicleRoute->id}}')"></i>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </table>

                <form action="{{route('update-bus-route-and-stoppage')}}" method="post">
                    @csrf
                    <div class="modal fade" id="editBusRouteModal" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Edit Bus Route</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        @csrf
                                        <div class="col-sm-5">
                                            <input type="hidden" name="editBusRouteID" id="editBusRouteID">
                                            <input type="hidden" name="enableEdit" id="enableEdit" value="0">
                                            <table width="100%" style="margin-left: 3%">
                                                <tr>
                                                    <td>Destination</td>
                                                    <td>
                                                        <input type="text" name="editDestination" id="editDestination" class="form-control" required>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Route</td>
                                                    <td>
                                                <textarea name="editDescription" id="editDescription" cols="30" rows="10" class="form-control" required>
                                                </textarea>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-sm-7">
                                            <h4><b>Stoppage Details</b></h4>
                                            <table id="editTableStoppage" width="100%" class="table">
                                                <th>Stop Name</th>
                                                <th>Price</th>
                                                <th>Action</th>
                                            </table>
                                            <div align="right">
                                                <span id="btnEditAddRoute" class="btn btn-primary">Add Stoppage</span>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary" type="submit">Update</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>

        function deleteBusRouteStoppage(bsID) {
            var c   =   confirm('Do you want to delete this Bus Route Stoppage ? ');
            if(c==true){
                console.log(bsID);
                var busRouteStoppageId  =   bsID;
                $.ajax({
                    method    : "Delete",
                    url       : "{{route('delete-bus-route-stoppage')}}",
                    dataType  : "json",
                    data: {
                        busRouteStoppageId : busRouteStoppageId,
                        "_token"           : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Bus Route Stoppage Deleted");
                            $('#editBusStoppage'+busRouteStoppageId).remove();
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

        function editBusRoute(brID) {
            console.log(brID);
            var busRouteId  =   brID;
            $.ajax({
                method    : "get",
                url       : "{{route('retrieve-bus-route')}}",
                dataType  : "json",
                data: {
                    busRouteId : busRouteId,
                    "_token"   : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log("Bus Route Retrieved");
                        $('#editBusRouteID').val(busRouteId);
                        $('#editDestination').val(response.retrieveVehicleRoute.destination);
                        $('#editDescription').val(response.retrieveVehicleRoute.description);
                        $('#editTableStoppage').empty();
                        $.each(response.retrieveVehicleRouteStoppage,function (index,value) {
                            //console.log(value.stoppage_name);
                            $('#editTableStoppage').append(
                                '<tr id=editBusStoppage'+value.id+'>'+
                                '<td>'+
                                '<input type="text" name="stopName['+value.id+']" class="form-control" value="'+value.stoppage_name+'" required>'+
                                '</td>'+
                                '<td>'+
                                '<input type="number" name="stopPrice['+value.id+']" class="form-control" value="'+value.price+'" required>'+
                                '</td>'+
                                '<td>'+
                                '<i class="fa fa-trash fa-2x" style="color: red"  onclick="deleteBusRouteStoppage('+value.id+')"></i>'+
                                '</td>'+
                                '</tr>'
                            );
                        })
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

        function deleteBusRouteAndRouteStoppage(brID) {
            var c   =   confirm('Do you want to delete this Bus Route ? ');
            if(c==true){
                console.log(brID);
                var busRouteId  =   brID;
                $.ajax({
                    method    : "Delete",
                    url       : "{{route('delete-bus-route')}}",
                    dataType  : "json",
                    data: {
                        busRouteId : busRouteId,
                        "_token"   : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Bus Route Deleted");
                            $('#busRoute'+busRouteId).remove();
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

        function deleteBusRoute(brID) {
            var c = confirm('Do you want to delete ? ');
            if (c==true){
                console.log(brID);
                $('#route'+brID).remove();
            }
        }

        function deleteBusRouteEdit(brID) {
            var c = confirm('Do you want to delete ? ');
            if (c==true){
                console.log(brID);
                var a   = $('#enableEdit').val();
                a--;
                $('#enableEdit').val(a);
                $('#editRoute'+brID).remove();
            }
        }

        $(document).ready(function () {

            var sl1     =   0;
            //var count   =   0;
            $('#btnEditAddRoute').click(function () {
                sl1    ++;
                var a   = $('#enableEdit').val();
                a   ++;
                $('#enableEdit').val(a);

                $('#editTableStoppage').append(
                    '<tr id=editRoute'+sl1+'>'+
                    '<td>'+
                    '<input type="text" name="editStopName[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="number" name="editStopPrice[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash fa-2x" style="color: red"  onclick="deleteBusRouteEdit('+sl1+')"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });

            var sl  =   0;
            $('#btnAddRoute').click(function () {
                sl  ++;
                $('#tableStoppage').append(
                    '<tr id=route'+sl+'>'+
                    '<td>'+
                    '<input type="text" name="stopName[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="number" name="stopPrice[]" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash fa-2x" style="color: red"  onclick="deleteBusRoute('+sl+')"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });
        });

    </script>
@endsection
