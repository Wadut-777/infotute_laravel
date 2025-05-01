@extends('layouts_new.master')
@section('title')
    Purchase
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
        .tooltip-toggle::before {
            width: 150px;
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
                            <img src="{{asset("/new_UI/images/asset purchage.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Asset Purchase</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Asset Purchase</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
              <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        <div class="box-header without-border">
                            @can('asset-write')
                                @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewAssetPurchaseModal">
                                            <i class="fs-6" data-feather="plus"></i>
                                            <div class="d-inline pt-1">Asset Purchase</div>
                                        </button>
                                    </div>
                                @endif
                            @endcan
                        </div>

                        <div class="box-body pt-0">
                            <div class="table-responsive">
                                <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl No</th>
                                        <th class="wd-15p">Asset</th>
                                        <th class="wd-20p">Vendor</th>
                                        <th class="wd-15p">Purchased By</th>
                                        <th class="wd-10p">Quantity</th>
                                        <th class="wd-25p">Unit</th>
                                        <th class="wd-25p">Price</th>
                                        <th class="wd-25p">Purchase Date</th>
                                        <th class="wd-25p">Service Date</th>
                                        <th class="wd-25p">Expiry Date</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody class="text-center">
                                    @php $sl=0; @endphp
                                    @foreach($retrieveAssetPurchase as $retrieveSingleAssetPurchase)
                                        @php $sl++; @endphp
                                        <tr id="assetPurchase{{$retrieveSingleAssetPurchase->apId}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$retrieveSingleAssetPurchase->aTitle}} ({{$retrieveSingleAssetPurchase->serial_no}})</td>
                                            <td>{{$retrieveSingleAssetPurchase->vName}}</td>
                                            <td>{{$retrieveSingleAssetPurchase->apPurchasedBy}}</td>
                                            <td>{{$retrieveSingleAssetPurchase->apQuantity}}</td>
                                            <td>{{$retrieveSingleAssetPurchase->apUnit}}</td>
                                            <td>{{$retrieveSingleAssetPurchase->apPrice}}</td>
                                            <td>{{ \Carbon\Carbon::parse($retrieveSingleAssetPurchase->apPurchaseDate)->format('d-m-Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($retrieveSingleAssetPurchase->apServiceDate)->format('d-m-Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($retrieveSingleAssetPurchase->asExpireDate)->format('d-m-Y') }}</td>
                                            <td>
                                                <a href="{{route('asset-purchase-copies',$retrieveSingleAssetPurchase->apId)}}" class="tooltip-toggle" data-tooltip="View Asset Copies"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>
                                                @can('asset-write')
                                                    @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#myEditAssetPurchaseModal"><i class="ti ti-pencil" onclick="editAssetPurchase('{{$retrieveSingleAssetPurchase->apId}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteAssetPurchase('{{$retrieveSingleAssetPurchase->apId}}')" style="color: red"></i></a>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- table-wrapper -->
                    </div>
                    <!-- section-wrapper -->

                </div>
            </div>
        </div>
    </div>

    {{--<div class="container">
        @include('layouts.messages')
        <span id="messageDetail"></span>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h3><b>Asset Purchases</b></h3>
                    </div>
                    <div class="col-md-6">
                        @can('asset-write')
                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div align="right">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetPurchaseModal">Add New Asset Purchase</button>
                                </div>
                            @endif
                        @endcan
                    </div>
                </div>

            </div>
            <div class="card-body">
                <div id="divAssetVendor">
                    <table style="width:100%" class="table responsive">
                        <th>sl no</th>
                        <th>Asset</th>
                        <th>Vendor</th>
                        <th>Purchase By</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Price</th>
                        <th>Purchase Date</th>
                        <th>Service Date</th>
                        <th>Expire Date</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($retrieveAssetPurchase as $retrieveSingleAssetPurchase)
                            @php $sl++; @endphp
                            <tr id="assetPurchase{{$retrieveSingleAssetPurchase->apId}}">
                                <td>{{$sl}}</td>
                                <td>{{$retrieveSingleAssetPurchase->aTitle}} ({{$retrieveSingleAssetPurchase->serial_no}})</td>
                                <td>{{$retrieveSingleAssetPurchase->vName}}</td>
                                <td>{{$retrieveSingleAssetPurchase->apPurchasedBy}}</td>
                                <td>{{$retrieveSingleAssetPurchase->apQuantity}}</td>
                                <td>{{$retrieveSingleAssetPurchase->apUnit}}</td>
                                <td>{{$retrieveSingleAssetPurchase->apPrice}}</td>
                                <td>{{$retrieveSingleAssetPurchase->apPurchaseDate}}</td>
                                <td>{{$retrieveSingleAssetPurchase->apServiceDate}}</td>
                                <td>{{$retrieveSingleAssetPurchase->asExpireDate}}</td>
                                <td>
                                    @can('asset-write')
                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-edit" style="color: #0000FF" onclick="editAssetPurchase('{{$retrieveSingleAssetPurchase->apId}}')" data-toggle="modal" data-target="#myEditAssetPurchaseModal"></i>&nbsp;&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red" onclick="deleteAssetPurchase('{{$retrieveSingleAssetPurchase->apId}}')"></i>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>--}}

    <!-- add new asset location modal -->
    <div class="modal fade" id="myNewAssetPurchaseModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('save-asset-purchase')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: #000000">Add New Purchase</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Asset</label>
                                    <select name="assetName" id="assetName" class="form-control select2" style="width: 100%">
                                        <option value="" hidden selected disabled>Select Asset</option>
                                        @foreach($retrieveAssets as $retrieveSingleAssets)
                                            <option value="{{$retrieveSingleAssets->id}}" {{ (collect(old('assetName'))->contains($retrieveSingleAssets->id)) ? 'selected':'' }}>{{$retrieveSingleAssets->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Vendor</label>
                                    <select name="vendor" id="vendor" class="form-control select2" style="width: 100%">
                                        <option value="" hidden selected disabled>Select Vendor</option>
                                        @foreach($retrieveVendors as $retrieveSingleVendors)
                                            <option value="{{$retrieveSingleVendors->id}}" {{ (collect(old('vendor'))->contains($retrieveSingleVendors->id)) ? 'selected':'' }}>{{$retrieveSingleVendors->vendor_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Purchased By</label>
                                    <select name="purchaseUser" id="purchaseUser" class="form-control select2" style="width: 100%">
                                        <option value="" hidden selected disabled>Select User</option>
                                        <option value="admin" {{ (collect(old('purchaseUser'))->contains('admin')) ? 'selected':'' }}>Admin</option>
                                        <option value="owner" {{ (collect(old('purchaseUser'))->contains('owner')) ? 'selected':'' }}>Owner</option>
                                        <option value="asset_manager" {{ (collect(old('purchaseUser'))->contains('asset_manager')) ? 'selected':'' }}>Asset Manager</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Quantity</label>
                                    <input id="purchaseQty" name="purchaseQty" type="number" value="{{old('purchaseQty')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Unit</label>
                                    <select name="purchaseUnit" id="purchaseUnit" class="form-control select2 piece" style="width: 100%">
                                        <option value="" hidden selected disabled>Select Unit</option>
                                        <option value="kg" {{ (collect(old('purchaseUnit'))->contains('kg')) ? 'selected':'' }}>Kg</option>
                                        <option value="litre" {{ (collect(old('purchaseUnit'))->contains('litre')) ? 'selected':'' }}>Litre</option>
                                        <option value="piece" {{ (collect(old('purchaseUnit'))->contains('piece')) ? 'selected':'' }}>Piece</option>
                                        <option value="other" {{ (collect(old('purchaseUnit'))->contains('other')) ? 'selected':'' }}>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 uniqueid" hidden>
                                <div class="form-group">
                                    <label class="text-success form-label">Asset Unique ID Prefix</label>
                                    <input type="text" name="assetCopyUniqueIdPrefix" id="assetCopyUniqueIdPrefix" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Purchase Price</label>
                                    <input type="number" id="purchasePrice" name="purchasePrice" value="{{old('purchasePrice')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Purchase Date</label>
                                    <input type="text" id="purchaseDate" name="purchaseDate" value="{{old('purchaseDate')}}" class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Service Date</label>
                                    <input type="text" id="serviceDate" name="serviceDate" value="{{old('serviceDate')}}" class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Expiry Date</label>
                                    <input type="text" id="expireDate" name="expireDate" value="{{old('expireDate')}}" class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                        </div>
                        {{--<table width="100%">
                            <tr>
                                <td><h5><label for="assetName">Asset</label></h5></td>
                                <td>
                                    <select name="assetName" id="assetName" class="form-control">
                                        <option value="" hidden selected disabled>Select Asset</option>
                                        @foreach($retrieveAssets as $retrieveSingleAssets)
                                            <option value="{{$retrieveSingleAssets->id}}" {{ (collect(old('assetName'))->contains($retrieveSingleAssets->id)) ? 'selected':'' }}>{{$retrieveSingleAssets->title}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="vendor">Vendor</label></h5></td>
                                <td>
                                    <select name="vendor" id="vendor" class="form-control">
                                        <option value="" hidden selected disabled>Select Vendor</option>
                                        @foreach($retrieveVendors as $retrieveSingleVendors)
                                            <option value="{{$retrieveSingleVendors->id}}" {{ (collect(old('vendor'))->contains($retrieveSingleVendors->id)) ? 'selected':'' }}>{{$retrieveSingleVendors->vendor_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseUser">Purchase By</label></h5></td>
                                <td>
                                    <select name="purchaseUser" id="purchaseUser" class="form-control">
                                        <option value="" hidden selected disabled>Select User</option>
                                        <option value="admin" {{ (collect(old('purchaseUser'))->contains('admin')) ? 'selected':'' }}>Admin</option>
                                        <option value="owner" {{ (collect(old('purchaseUser'))->contains('owner')) ? 'selected':'' }}>Owner</option>
                                        <option value="asset_manager" {{ (collect(old('purchaseUser'))->contains('asset_manager')) ? 'selected':'' }}>Asset Manager</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseQty">Quantity</label></h5></td>
                                <td>
                                    <input id="purchaseQty" name="purchaseQty" type="number" value="{{old('purchaseQty')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseUnit">Unit</label></h5></td>
                                <td>
                                    <select name="purchaseUnit" id="purchaseUnit" class="form-control">
                                        <option value="" hidden selected disabled>Select Unit</option>
                                        <option value="kg" {{ (collect(old('purchaseUnit'))->contains('kg')) ? 'selected':'' }}>Kg</option>
                                        <option value="litre" {{ (collect(old('purchaseUnit'))->contains('litre')) ? 'selected':'' }}>Litre</option>
                                        <option value="piece" {{ (collect(old('purchaseUnit'))->contains('piece')) ? 'selected':'' }}>Piece</option>
                                        <option value="other" {{ (collect(old('purchaseUnit'))->contains('other')) ? 'selected':'' }}>Other</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchasePrice">Purchase Price</label></h5></td>
                                <td>
                                    <input type="number" id="purchasePrice" name="purchasePrice" value="{{old('purchasePrice')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseDate">Purchase Date</label></h5></td>
                                <td>
                                    <input type="date" id="purchaseDate" name="purchaseDate" value="{{old('purchaseDate')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="serviceDate">Service Date</label></h5></td>
                                <td>
                                    <input type="date" id="serviceDate" name="serviceDate" value="{{old('serviceDate')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="expireDate">Expire Date</label></h5></td>
                                <td>
                                    <input type="date" id="expireDate" name="expireDate" value="{{old('expireDate')}}" class="form-control">
                                </td>
                            </tr>
                        </table>--}}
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
    <div class="modal fade" id="myEditAssetPurchaseModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('update-asset-purchase')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Update Asset Location</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Asset</label>
                                    <select name="assetName" id="editAssetName" class="form-control">
                                        <option value="" hidden selected disabled>Select Asset</option>
                                        @foreach($retrieveAssets as $retrieveSingleAssets)
                                            <option value="{{$retrieveSingleAssets->id}}">{{$retrieveSingleAssets->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Vendor</label>
                                    <select name="vendor" id="editVendor" class="form-control">
                                        <option value="" hidden selected disabled>Select Vendor</option>
                                        @foreach($retrieveVendors as $retrieveSingleVendors)
                                            <option value="{{$retrieveSingleVendors->id}}">{{$retrieveSingleVendors->vendor_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Purchased By</label>
                                    <select name="purchaseUser" id="editPurchaseUser" class="form-control">
                                        <option value="" hidden selected disabled>Select User</option>
                                        <option value="admin">Admin</option>
                                        <option value="owner">Owner</option>
                                        <option value="asset_manager">Asset Manager</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Quantity</label>
                                    <input id="editPurchaseQty" name="purchaseQty" type="number" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Unit</label>
                                    <select name="purchaseUnit" id="editPurchaseUnit" class="form-control">
                                        <option value="" hidden selected disabled>Select Unit</option>
                                        <option value="kg">Kg</option>
                                        <option value="litre">Litre</option>
                                        <option value="piece">Piece</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Purchase Price</label>
                                    <input type="number" id="editPurchasePrice" name="purchasePrice" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Purchase Date</label>
                                    <input type="text" id="editPurchaseDate" name="purchaseDate" class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Service Date</label>
                                    <input type="text" id="editServiceDate" name="serviceDate" class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Expiry Date</label>
                                    <input type="text" id="editExpireDate" name="expireDate" class="form-control my_date_picker" placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                        </div>
                        {{--<table width="100%">
                            <tr>
                                <td><h5><label for="assetName">Asset</label></h5></td>
                                <td>
                                    <select name="assetName" id="editAssetName" class="form-control">
                                        <option value="" hidden selected disabled>Select Asset</option>
                                        @foreach($retrieveAssets as $retrieveSingleAssets)
                                            <option value="{{$retrieveSingleAssets->id}}">{{$retrieveSingleAssets->title}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="vendor">Vendor</label></h5></td>
                                <td>
                                    <select name="vendor" id="editVendor" class="form-control">
                                        <option value="" hidden selected disabled>Select Vendor</option>
                                        @foreach($retrieveVendors as $retrieveSingleVendors)
                                            <option value="{{$retrieveSingleVendors->id}}">{{$retrieveSingleVendors->vendor_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseUser">Purchase By</label></h5></td>
                                <td>
                                    <select name="purchaseUser" id="editPurchaseUser" class="form-control">
                                        <option value="" hidden selected disabled>Select User</option>
                                        <option value="admin">Admin</option>
                                        <option value="owner">Owner</option>
                                        <option value="asset_manager">Asset Manager</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseQty">Quantity</label></h5></td>
                                <td>
                                    <input id="editPurchaseQty" name="purchaseQty" type="number" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseUnit">Unit</label></h5></td>
                                <td>
                                    <select name="purchaseUnit" id="editPurchaseUnit" class="form-control">
                                        <option value="" hidden selected disabled>Select Unit</option>
                                        <option value="kg">Kg</option>
                                        <option value="litre">Litre</option>
                                        <option value="piece">Piece</option>
                                        <option value="other">Other</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchasePrice">Purchase Price</label></h5></td>
                                <td>
                                    <input type="number" id="editPurchasePrice" name="purchasePrice" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="purchaseDate">Purchase Date</label></h5></td>
                                <td>
                                    <input type="date" id="editPurchaseDate" name="purchaseDate" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="serviceDate">Service Date</label></h5></td>
                                <td>
                                    <input type="date" id="editServiceDate" name="serviceDate" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="expireDate">Expire Date</label></h5></td>
                                <td>
                                    <input type="date" id="editExpireDate" name="expireDate" class="form-control">
                                </td>
                            </tr>
                        </table>--}}
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" id="assetPurchaseId" name="assetPurchaseId">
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

        function editAssetPurchase(apID) {
            $.ajax({
                method    :  "get",
                url       :  "{{route('retrieve-asset-purchase')}}",
                dataType  :  "json",
                data:{
                    assetPurchaseID  :  apID,
                    "_token"         :  "{{csrf_token()}}"
                },
                beforeSend:function () {
                    console.log("before send");
                },
                success:function (response) {
                    if (response.status=='success'){
                        console.log("success");
                        $('#assetPurchaseId').val(apID);
                        $('#editAssetName').val(response.retrieveAssetPurchase.asset_id);
                        $('#editVendor').val(response.retrieveAssetPurchase.vendor_id);
                        $('#editPurchaseUser').val(response.retrieveAssetPurchase.purchased_by);
                        $('#editPurchaseQty').val(response.retrieveAssetPurchase.quantity);
                        $('#editPurchaseUnit').val(response.retrieveAssetPurchase.unit);
                        $('#editPurchasePrice').val(response.retrieveAssetPurchase.price);
                        $('#editPurchaseDate').val(response.retrieveAssetPurchase.purchase_date);
                        $('#editServiceDate').val(response.retrieveAssetPurchase.service_date);
                        $('#editExpireDate').val(response.retrieveAssetPurchase.expire_date);
                    }
                    else if(response.status=="fail"){
                        console.log('fail');
                    }
                },
                error:function () {
                    console.log("error");
                }
            })
        }

        function deleteAssetPurchase(apID) {
            var c = confirm("Do you want to delete ? ");
            if(c===true){
                console.log(apID);
                $.ajax({
                    method    :  "DELETE",
                    url       :  "{{route('delete-asset-purchase')}}",
                    dataType  :  "json",
                    data : {
                        assetPurchaseID  :  apID,
                        "_token"         :  "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#assetPurchase'+apID).remove();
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
        });

        $('.piece').change(function () {
            $('.uniqueid').prop('hidden',true);
            if($(this).val()!==""){
                console.log($(this).val());
                if($(this).val()==='piece'){
                    $('.uniqueid').prop('hidden',false);
                }
            }
        });

    </script>
@endsection
