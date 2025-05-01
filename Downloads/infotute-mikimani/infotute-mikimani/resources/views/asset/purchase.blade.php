@extends('layouts.UI.master')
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
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Asset Purchase</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Asset Purchase</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #dee2e6">
                            <div class="card-title">Asset Purchases</div>
                        </div>

                        <div class="card-body">
                            <div class="col-12">
                                <span style="margin-bottom: 2px;float: right">
                                    <div class="btn-group mt-2 mb-2">
                                        @can('asset-write')
                                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div align="right">
                                                    <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetPurchaseModal">+ Asset Purchase</button>
                                                </div>
                                            @endif
                                        @endcan
                                    </div>
                                </span>
                            </div>
                            <div class="table-responsive">
                                <table id="" class="table table-striped table-bordered w-100 data-table">
                                    <thead>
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
                                    <tbody>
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
                                                        <i class="fa fa-edit" style="color: #16a1c3" onclick="editAssetPurchase('{{$retrieveSingleAssetPurchase->apId}}')" data-toggle="modal" data-target="#myEditAssetPurchaseModal"></i>&nbsp;&nbsp;&nbsp;
                                                        <i class="fa fa-trash" style="color: red" onclick="deleteAssetPurchase('{{$retrieveSingleAssetPurchase->apId}}')"></i>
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
                    <div class="modal-header">
                        <h4 class="modal-title"><b>Add New Purchase</b></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Asset</label>
                                    <select name="assetName" id="assetName" class="form-control">
                                        <option value="" hidden selected disabled>Select Asset</option>
                                        @foreach($retrieveAssets as $retrieveSingleAssets)
                                            <option value="{{$retrieveSingleAssets->id}}" {{ (collect(old('assetName'))->contains($retrieveSingleAssets->id)) ? 'selected':'' }}>{{$retrieveSingleAssets->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Vendor</label>
                                    <select name="vendor" id="vendor" class="form-control">
                                        <option value="" hidden selected disabled>Select Vendor</option>
                                        @foreach($retrieveVendors as $retrieveSingleVendors)
                                            <option value="{{$retrieveSingleVendors->id}}" {{ (collect(old('vendor'))->contains($retrieveSingleVendors->id)) ? 'selected':'' }}>{{$retrieveSingleVendors->vendor_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Purchased By</label>
                                    <select name="purchaseUser" id="purchaseUser" class="form-control">
                                        <option value="" hidden selected disabled>Select User</option>
                                        <option value="admin" {{ (collect(old('purchaseUser'))->contains('admin')) ? 'selected':'' }}>Admin</option>
                                        <option value="owner" {{ (collect(old('purchaseUser'))->contains('owner')) ? 'selected':'' }}>Owner</option>
                                        <option value="asset_manager" {{ (collect(old('purchaseUser'))->contains('asset_manager')) ? 'selected':'' }}>Asset Manager</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Quantity</label>
                                    <input id="purchaseQty" name="purchaseQty" type="number" value="{{old('purchaseQty')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Unit</label>
                                    <select name="purchaseUnit" id="purchaseUnit" class="form-control">
                                        <option value="" hidden selected disabled>Select Unit</option>
                                        <option value="kg" {{ (collect(old('purchaseUnit'))->contains('kg')) ? 'selected':'' }}>Kg</option>
                                        <option value="litre" {{ (collect(old('purchaseUnit'))->contains('litre')) ? 'selected':'' }}>Litre</option>
                                        <option value="piece" {{ (collect(old('purchaseUnit'))->contains('piece')) ? 'selected':'' }}>Piece</option>
                                        <option value="other" {{ (collect(old('purchaseUnit'))->contains('other')) ? 'selected':'' }}>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Purchase Price</label>
                                    <input type="number" id="purchasePrice" name="purchasePrice" value="{{old('purchasePrice')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Purchase Date</label>
                                    <input type="date" id="purchaseDate" name="purchaseDate" value="{{old('purchaseDate')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Service Date</label>
                                    <input type="date" id="serviceDate" name="serviceDate" value="{{old('serviceDate')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="date" id="expireDate" name="expireDate" value="{{old('expireDate')}}" class="form-control">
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
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                    <div class="modal-header">
                        <h3 class="modal-title"><b>Update Asset Location</b></h3>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Asset</label>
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
                                    <label class="form-label">Vendor</label>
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
                                    <label class="form-label">Purchased By</label>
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
                                    <label class="form-label">Quantity</label>
                                    <input id="editPurchaseQty" name="purchaseQty" type="number" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Unit</label>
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
                                    <label class="form-label">Purchase Price</label>
                                    <input type="number" id="editPurchasePrice" name="purchasePrice" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Purchase Date</label>
                                    <input type="date" id="editPurchaseDate" name="purchaseDate" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Service Date</label>
                                    <input type="date" id="editServiceDate" name="serviceDate" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="date" id="editExpireDate" name="expireDate" class="form-control">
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
                    <div class="modal-footer">
                        <input type="hidden" id="assetPurchaseId" name="assetPurchaseId">
                        <button type="submit" class="btn btn-success">Update</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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

    </script>
@endsection
