@extends('layouts_new.master')
@section('title')
    Bus Route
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
                            <img src="{{asset("/new_UI/images/bus routes.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Route</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Route</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                        @include('transport.transport_management_topbar')

                        <div class="box-header without-border mt-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="box-title">All Routes</div>
                                </div>
                                <div class="col-md-6" align="right">
                                    @can('transport-write')
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddRoute">
                                            <i class="fs-6" data-feather="plus"></i>
                                            <div class="d-inline pt-1">Add Route</div>
                                        </button>
                                    @endcan
                                </div>
                            </div>
                        </div>

                        <div class="box-body pt-0">
                            <div class="table-responsive">
                                <table id="" class="table data-table table-bordered">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th style="width: 10%;">Sl No</th>
                                        <th style="width: 10%;">Route</th>
                                        <th>Stoppages</th>
                                        <th style="width: 10%;">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl=0; @endphp
                                    @foreach($allVehicleRoute as $singleVehicleRoute)
                                        @php $sl++; @endphp
                                        <tr id="busRoute{{$singleVehicleRoute->id}}">
                                            <td>{{$sl}}</td>
                                            <td><b>{{$singleVehicleRoute->destination}}</b></td>
                                            <td>
                                                @foreach($allVehicleRouteStoppage as $singleVehicleRouteStoppage)
                                                    @if($singleVehicleRouteStoppage->vehicle_route_id==$singleVehicleRoute->id)
                                                        <span class="badge badge-pill badge-success-light">
                                                            {{$singleVehicleRouteStoppage->stoppage_name}} ( INR {{$singleVehicleRouteStoppage->price}} )
                                                        </span>

                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @can('transport-write')
                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editBusRouteModal"><i class="ti ti-pencil" onclick="editBusRoute('{{$singleVehicleRoute->id}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteBusRouteAndRouteStoppage('{{$singleVehicleRoute->id}}')" style="color: red"></i></a>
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

    <!--add route  Modal -->
    <div id="modalAddRoute" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <form action="{{route('save-vehicle-route')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Create Vehicle Route</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Route</label>
                                    <input type="text" name="destination" class="form-control" required value="{{old('destination')}}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea name="description" id="" cols="30" rows="2" class="form-control" required>{{old('description')}}</textarea>
                                </div>
                            </div>
                        </div>
                        <p style="font-weight: bold;font-size: 17px;">Stoppage Details</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="tableStoppage">
                                <thead style="text-align: center">
                                <tr>
                                    <th class="wd-15p">Stoppage Name</th>
                                    <th class="wd-15p">Price</th>
                                    <th class="wd-25p">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr id=route'+sl+'>
                                    <td>
                                        <input type="text" name="stopName[]" class="form-control" required>
                                    </td>
                                    <td>
                                        <input type="number" min="1" name="stopPrice[]" class="form-control" required>
                                    </td>
                                    <td align="center">

                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <span id="btnAddRoute" class="btn btn-primary btn-xs" >Add Route</span>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- update route modal-->
    <div id="editBusRouteModal" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <form action="{{route('update-bus-route-and-stoppage')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Update Vehicle Route</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Route</label>
                                    <input type="text" name="editDestination" id="editDestination" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea name="editDescription" id="editDescription" cols="30" rows="2" class="form-control" required>
                                                </textarea>
                                </div>
                            </div>
                        </div>
                        <p class="text-success" style="font-weight: bold;font-size: 17px;">Stoppage Details</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" id="editTableStoppage">
                                <thead class="bg-primary text-white fs-5" style="text-align: center">
                                <tr>
                                    <th class="wd-15p">Stoppage Name</th>
                                    <th class="wd-15p">Price</th>
                                    <th class="wd-25p">Actions</th>
                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div align="right">
                            <span id="btnEditAddRoute" class="btn btn-primary">Add Stoppage</span>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" name="editBusRouteID" id="editBusRouteID">
                        <input type="hidden" name="enableEdit" id="enableEdit" value="0">
                        <button type="submit" class="btn btn-primary" >Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--<div class="container-fluid">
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
                                                    <td>Route</td>
                                                    <td>
                                                        <input type="text" name="editDestination" id="editDestination" class="form-control" required>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Description</td>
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

    </div>--}}
@endsection

@section('custom-script')
    <script>
        $(function () {
            $('#vehicle').removeClass("active show");
            $('#route').addClass("active show");
        });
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
                                '<i class="glyphicon glyphicon-trash" style="color: red"  onclick="deleteBusRouteStoppage('+value.id+')"></i>'+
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
                    '<i class="glyphicon glyphicon -trash" style="color: red;font-size: 20px"  onclick="deleteBusRouteEdit('+sl1+')"></i>'+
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
                    '<td align="center">'+
                    '<i class="glyphicon glyphicon-trash" style="color: red;font-size: 20px"  onclick="deleteBusRoute('+sl+')"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });
        });

    </script>
@endsection
