@extends('layouts_new.master')
@section('title')
    Asset Location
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
                            <img src="{{asset("/new_UI/images/Asset allocation.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Asset</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Category & Location</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        {{--@include('asset.asset_topbar')--}}
                        <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                            <!-- Nav tabs -->
                            <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                <li class="nav-item"> <a href="#tab1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">
                                        <i class="fa fa-location-arrow" aria-hidden="true"></i>Asset Location</a> </li>
                                <li class="nav-item"> <a href="#tab2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">
                                        <i class="fa fa-list-alt" aria-hidden="true"></i>
                                        Asset Category</a> </li>
                            </ul>
                        </div>
                        <div class="box-body pt-0">
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div id="tab1" class="tab-pane active">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                    <span style="margin-bottom: 5px">Asset Location</span>
                                                </div>
                                                <div class="col-6" style="float: right">
                                                    <span style="margin-bottom: 5px;float: right">
                                                        <div class="btn-group mt-2 mb-2">
                                                            @can('asset-write')
                                                                @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <div align="right">
                                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewAssetLocationModal">
                                                                            <i class="fs-6" data-feather="plus"></i>
                                                                            <div class="d-inline pt-1">Asset Location</div>
                                                                        </button>
                                                                    </div>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                            <thead class="bg-secondary" style="text-align: center">
                                                            <tr>
                                                                <th class="wd-15p">Sl No</th>
                                                                <th class="wd-15p">Location</th>
                                                                <th class="wd-15p">Description</th>
                                                                <th class="wd-15p">Actions</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody style="text-align: center">
                                                            @php $sl=0; @endphp
                                                            @foreach($retrieveAllAssetLocation as $retrieveSingleAssetLocation)
                                                                @php $sl++; @endphp
                                                                <tr id="assetLocation{{$retrieveSingleAssetLocation->id}}">
                                                                    <td>{{$sl}}</td>
                                                                    <td>{{$retrieveSingleAssetLocation->asset_location_name}}</td>
                                                                    <td class="text-wrap">{{$retrieveSingleAssetLocation->asset_location_description}}</td>
                                                                    <td>
                                                                        @can('asset-write')
                                                                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#myEditAssetLocationModal"><i class="ti ti-pencil" onclick="editAssetLocation('{{$retrieveSingleAssetLocation->id}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteAssetLocation('{{$retrieveSingleAssetLocation->id}}')" style="color: red"></i></a>
                                                                            @endif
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
                                <div id="tab2" class="tab-pane">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-6" style="float:left;font-weight: bold;font-size: 17px;">
                                                    <span style="margin-bottom: 5px">Asset Category</span>
                                                </div>
                                                <div class="col-6" style="float: right">
                                                    @can('asset-write')
                                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <div align="right">
                                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewAssetCategoryModal">
                                                                    <i class="fs-6" data-feather="plus"></i>
                                                                    <div class="d-inline pt-1">Asset Category</div>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                            <div class="row" style="padding: 20px">
                                                <div class="table-responsive">
                                                    <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                        <thead class="bg-secondary" style="text-align: center">
                                                        <tr>
                                                            <th class="wd-15p">Sl No</th>
                                                            <th class="wd-15p">Category Name</th>
                                                            <th class="wd-15p">Description</th>
                                                            <th class="wd-20p">Actions</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody style="text-align: center">
                                                        @php $sl=0; @endphp
                                                        @foreach($retrieveAllAssetCategory as $retrieveSingleAssetCategory)
                                                            @php $sl++; @endphp
                                                            <tr id="assetCategory{{$retrieveSingleAssetCategory->id}}">
                                                                <td>{{$sl}}</td>
                                                                <td>{{$retrieveSingleAssetCategory->asset_category_name}}</td>
                                                                <td class="text-wrap">{{$retrieveSingleAssetCategory->asset_category_description}}</td>
                                                                <td>
                                                                    @can('asset-write')
                                                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#myEditAssetCategoryModal"><i class="ti ti-pencil" onclick="editAssetCategory('{{$retrieveSingleAssetCategory->id}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteAssetCategory('{{$retrieveSingleAssetCategory->id}}')" style="color: red"></i></a>

                                                                        @endif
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
                        <!-- /.box-body -->
                    </div>
                    <!-- /.box -->
                </div>
            </div>


        </div>
    </div>

    {{--<div class="container">
        <span id="messageDetail"></span>

        <div class="card">
            <div class="card-header">
                <table class="table" style="font-size: 15px;width: 100%">
                    <tr>
                        <td><span id="assetLocation">Asset Location</span></td>
                        <td><span id="assetCategory">Asset Category</span></td>
                    </tr>
                </table>
            </div>
            <div class="card-body">
                <div id="divAssetLocation">
                    <div class="row">
                        <div class="col-md-6">
                            <h3><b>Asset Location</b></h3><br>
                        </div>
                        <div class="col-md-6">
                            @can('asset-write')
                                @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetLocationModal">Add New Asset Location</button>
                                    </div>
                                @endif
                            @endcan
                        </div>
                    </div>

                    <table style="width:100%" class="table">
                        <th>sl no</th>
                        <th>Location Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($retrieveAllAssetLocation as $retrieveSingleAssetLocation)
                            @php $sl++; @endphp
                            <tr id="assetLocation{{$retrieveSingleAssetLocation->id}}">
                                <td>{{$sl}}</td>
                                <td>{{$retrieveSingleAssetLocation->asset_location_name}}</td>
                                <td width="65%">{{$retrieveSingleAssetLocation->asset_location_description}}</td>
                                <td>
                                    @can('asset-write')
                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-edit" style="color: #0000FF" onclick="editAssetLocation('{{$retrieveSingleAssetLocation->id}}')" data-toggle="modal" data-target="#myEditAssetLocationModal"></i>&nbsp;&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red" onclick="deleteAssetLocation('{{$retrieveSingleAssetLocation->id}}')"></i>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                <div id="divAssetCategory" hidden>
                    <div class="row">
                        <div class="col-md-6">
                            <h3><b>Asset Category</b></h3>
                        </div>
                        <div class="col-md-6">
                            @can('asset-write')
                                @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetCategoryModal">Add New Asset Category</button>
                                    </div>
                                @endif
                            @endcan
                        </div>
                    </div>

                    <table style="width:100%" class="table">
                        <th>sl no</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($retrieveAllAssetCategory as $retrieveSingleAssetCategory)
                            @php $sl++; @endphp
                            <tr id="assetCategory{{$retrieveSingleAssetCategory->id}}">
                                <td>{{$sl}}</td>
                                <td>{{$retrieveSingleAssetCategory->asset_category_name}}</td>
                                <td width="65%">{{$retrieveSingleAssetCategory->asset_category_description}}</td>
                                <td>
                                    @can('asset-write')
                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-edit" style="color: #0000FF" onclick="editAssetCategory('{{$retrieveSingleAssetCategory->id}}')" data-toggle="modal" data-target="#myEditAssetCategoryModal"></i>&nbsp;&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red" onclick="deleteAssetCategory('{{$retrieveSingleAssetCategory->id}}')"></i>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>--}}

        <!-- add new asset location modal -->
        <div class="modal fade" id="myNewAssetLocationModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('save-asset-location')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Add Asset Location</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <input type="text" name="assetLocationName" id="assetLocationName" value="{{old('assetLocationName')}}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="assetLocationDescription" id="assetLocationDescription" cols="30" rows="3" class="form-control" required>{{old('assetLocationDescription')}}</textarea>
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

        <!-- add new asset category modal -->
        <div class="modal fade" id="myNewAssetCategoryModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('save-asset-category')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Add Category</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <input type="text" name="assetCategoryName" id="assetCategoryName" value="{{old('assetCategoryName')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="assetCategoryDescription" id="assetCategoryDescription" cols="30" rows="3" class="form-control" required>{{old('assetCategoryDescription')}}</textarea>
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

        <!-- edit asset location modal -->
        <div class="modal fade" id="myEditAssetLocationModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('update-asset-location')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Update Asset Location</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <input type="text" name="assetLocationName" id="editAssetLocationName" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="assetLocationDescription" id="editAssetLocationDescription" cols="30" rows="3" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="hidden" id="assetLocationId" name="assetLocationId">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- edit asset category modal -->
        <div class="modal fade" id="myEditAssetCategoryModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('update-asset-category')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: #000000">Update Asset Category</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <input type="text" name="assetCategoryName" id="editAssetCategoryName" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea name="assetCategoryDescription" id="editAssetCategoryDescription" cols="30" rows="3" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="hidden" id="assetCategoryId" name="assetCategoryId">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    {{--</div>--}}
@endsection

@section('custom-script')

    <script>

        function editAssetCategory(acID) {
            $.ajax({
                method    :  "get",
                url       :  "{{route('retrieve-asset-category')}}",
                dataType  :  "json",
                data:{
                    assetCategoryID :   acID,
                    "_token"        :   "{{csrf_token()}}"
                },
                beforeSend:function () {
                    console.log("before send");
                },
                success:function (response) {
                    console.log("success");
                    $('#assetCategoryId').val(acID);
                    $('#editAssetCategoryName').val(response.assetCategoryName);
                    $('#editAssetCategoryDescription').val(response.assetCategoryDescription);

                },
                error:function () {
                    console.log("error");
                }
            })
        }

        function deleteAssetCategory(acID) {
            var c = confirm("Do you want to delete ? ");
            if(c===true){
                console.log(acID);
                $.ajax({
                    method    :  "DELETE",
                    url       :  "{{route('delete-asset-category')}}",
                    dataType  :  "json",
                    data:{
                        assetCategoryID :   acID,
                        "_token"        :   "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#assetCategory'+acID).remove();
                    },
                    error:function () {
                        console.log("error");
                    }
                })
            }
        }

        function editAssetLocation(alID) {
            $.ajax({
                method    :  "get",
                url       :  "{{route('retrieve-asset-location')}}",
                dataType  :  "json",
                data:{
                    assetLocationID :   alID,
                    "_token"        :   "{{csrf_token()}}"
                },
                beforeSend:function () {
                    console.log("before send");
                },
                success:function (response) {
                    console.log("success");
                    $('#assetLocationId').val(alID);
                    $('#editAssetLocationName').val(response.assetLocationName);
                    $('#editAssetLocationDescription').val(response.assetLocationDescription);

                },
                error:function () {
                    console.log("error");
                }
            })
        }

        function deleteAssetLocation(alID) {
            var c = confirm("Do you want to delete ? ");
            if(c===true){
                console.log(alID);
                $.ajax({
                    method    :  "DELETE",
                    url       :  "{{route('delete-asset-location')}}",
                    dataType  :  "json",
                    data:{
                        assetLocationID :   alID,
                        "_token"        :   "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#assetLocation'+alID).remove();
                    },
                    error:function () {
                        console.log("error");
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
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $('#assetLocation').click(function () {
                $('#divAssetLocation').prop('hidden',false);
                $('#divAssetCategory').prop('hidden',true);
            });

            $('#assetCategory').click(function () {
                $('#divAssetLocation').prop('hidden',true);
                $('#divAssetCategory').prop('hidden',false);
            });
        });

    </script>
@endsection
