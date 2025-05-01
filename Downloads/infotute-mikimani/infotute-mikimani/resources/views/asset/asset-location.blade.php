@extends('layouts.UI.master')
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
            <div class="page-header">
                <h4 class="page-title">Asset</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Category & Location</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-sm-12 col-xl-12">
                    <div class="card">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="m-b-20">
                                    <div class="card-body" style="padding: 0">
                                        <div id="basicwizard" class="border pt-0" style="border: 1px solid #dee2e6">
                                            <ul class="nav nav-tabs nav-justified">
                                                <li class="nav-item"><a href="#tab1" data-toggle="tab" class="nav-link font-bold">Asset Location</a></li>
                                                <li class="nav-item"><a href="#tab2" data-toggle="tab" class="nav-link font-bold">Asset Category</a></li>
                                            </ul>
                                            <div class="tab-content card-body mt-3 b-0 mb-0">
                                                <div class="tab-pane m-t-10 fade" id="tab1">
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
                                                                                        <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetLocationModal">+ Asset Location</button>
                                                                                    </div>
                                                                                @endif
                                                                            @endcan
                                                                        </div>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="row" style="padding: 20px">
                                                                <div class="col-12">
                                                                    <div class="table-responsive">
                                                                        <table id="" class="table table-striped table-bordered w-100 data-table">
                                                                            <thead>
                                                                            <tr>
                                                                                <th class="wd-15p">Sl No</th>
                                                                                <th class="wd-15p">Location</th>
                                                                                <th class="wd-20p">Description</th>
                                                                                <th class="wd-15p">Actions</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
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
                                                                                                <i class="fa fa-edit" style="color: #16a1c3" onclick="editAssetLocation('{{$retrieveSingleAssetLocation->id}}')" data-toggle="modal" data-target="#myEditAssetLocationModal"></i>&nbsp;&nbsp;&nbsp;
                                                                                                <i class="fa fa-trash" style="color: red" onclick="deleteAssetLocation('{{$retrieveSingleAssetLocation->id}}')"></i>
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
                                                <div class="tab-pane m-t-10 fade" id="tab2">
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
                                                                                <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetCategoryModal">+ Asset Category</button>
                                                                            </div>
                                                                        @endif
                                                                    @endcan
                                                                </div>
                                                            </div>
                                                            <div class="row" style="padding: 20px">
                                                                <div class="table-responsive">
                                                                    <table id="" class="table table-striped table-bordered w-100 data-table">
                                                                        <thead>
                                                                        <tr>
                                                                            <th class="wd-15p">Sl No</th>
                                                                            <th class="wd-15p">Category Name</th>
                                                                            <th class="wd-15p">Description</th>
                                                                            <th class="wd-20p">Actions</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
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
                                                                                            <i class="fa fa-edit" style="color: #16a1c3" onclick="editAssetCategory('{{$retrieveSingleAssetCategory->id}}')" data-toggle="modal" data-target="#myEditAssetCategoryModal"></i>&nbsp;&nbsp;&nbsp;
                                                                                            <i class="fa fa-trash" style="color: red" onclick="deleteAssetCategory('{{$retrieveSingleAssetCategory->id}}')"></i>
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        <div class="modal-header">
                            <h6 class="modal-title">Add Asset Location</h6>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="assetLocationName" id="assetLocationName" value="{{old('assetLocationName')}}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <textarea name="assetLocationDescription" id="assetLocationDescription" cols="30" rows="3" class="form-control" required>{{old('assetLocationDescription')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                        <div class="modal-header">
                            <h6 class="modal-title">Add Category</h6>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="assetCategoryName" id="assetCategoryName" value="{{old('assetCategoryName')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <textarea name="assetCategoryDescription" id="assetCategoryDescription" cols="30" rows="3" class="form-control" required>{{old('assetCategoryDescription')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                        <div class="modal-header">
                            <h6 class="modal-title">Update Asset Location</h6>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="assetLocationName" id="editAssetLocationName" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <textarea name="assetLocationDescription" id="editAssetLocationDescription" cols="30" rows="3" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="assetLocationId" name="assetLocationId">
                            <button type="submit" class="btn btn-success">Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                        <div class="modal-header">
                            <h6 class="modal-title">Update Asset Category</h6>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="assetCategoryName" id="editAssetCategoryName" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <textarea name="assetCategoryDescription" id="editAssetCategoryDescription" cols="30" rows="3" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="assetCategoryId" name="assetCategoryId">
                            <button type="submit" class="btn btn-success">Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
