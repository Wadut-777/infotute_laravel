@extends('layouts.UI.master')
@section('title')
    Assets
@endsection
@section('custom-css')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css">--}}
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
                    <li class="breadcrumb-item active" aria-current="page">Asset</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #dee2e6">
                            <div class="card-title">Assets</div>
                        </div>

                        <div class="card-body">
                            <div class="col-12">
                                <span style="margin-bottom: 2px;float: right">
                                    <div class="btn-group mt-2 mb-2">
                                        @can('asset-write')
                                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div align="right">
                                                    <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetModal">+ New Asset</button>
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
                                        <th class="wd-15p">Serial</th>
                                        <th class="wd-15p">Title</th>
                                        <th class="wd-10p">Condition</th>
                                        <th class="wd-25p">Category</th>
                                        <th class="wd-25p">Location</th>
                                        <th class="wd-25p">Image</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl=0; @endphp
                                    @foreach($retrieveAsset as $retrieveSingleAsset)
                                        @php $sl++; @endphp
                                        <tr id="asset{{$retrieveSingleAsset->aID}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$retrieveSingleAsset->aSerial}}</td>
                                            <td>{{$retrieveSingleAsset->aTitle}}</td>
                                            <td>{{$retrieveSingleAsset->aCondition}}</td>
                                            <td>{{$retrieveSingleAsset->aCategoryName}}</td>
                                            <td>{{$retrieveSingleAsset->aLocationName}}</td>
                                            <td>
                                                <img src="/storage/Asset-Images/{{$retrieveSingleAsset->aImage}}" style="width:100px;height:100px" alt="No Image">
                                            </td>
                                            <td>
                                                @can('asset-write')
                                                    @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <i class="fa fa-edit" style="color: #16a1c3" onclick="editAsset('{{$retrieveSingleAsset->aID}}')" data-toggle="modal" data-target="#myEditAssetModal"></i>&nbsp;&nbsp;&nbsp;
                                                        <i class="fa fa-trash" style="color: red" onclick="deleteAsset('{{$retrieveSingleAsset->aID}}')"></i>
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
                        <h3><b>Assets</b></h3>
                    </div>
                    <div class="col-md-6">
                        @can('asset-write')
                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div align="right">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetModal">Add New Asset</button>
                                </div>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="divAssetVendor">
                    <table width="100%" class="table responsive">
                        <th>sl no</th>
                        <th>Serial</th>
                        <th>Title</th>
                        <th>Condition</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Image</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($retrieveAsset as $retrieveSingleAsset)
                            @php $sl++; @endphp
                            <tr id="asset{{$retrieveSingleAsset->aID}}">
                                <td>{{$sl}}</td>
                                <td>{{$retrieveSingleAsset->aSerial}}</td>
                                <td>{{$retrieveSingleAsset->aTitle}}</td>
                                <td>{{$retrieveSingleAsset->aCondition}}</td>
                                <td>{{$retrieveSingleAsset->aCategoryName}}</td>
                                <td>{{$retrieveSingleAsset->aLocationName}}</td>
                                <td>
                                    <img src="/storage/Asset-Images/{{$retrieveSingleAsset->aImage}}" style="width:100px;height:80px" alt="No Image">
                                </td>
                                <td>
                                    @can('asset-write')
                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-edit" style="color: #0000FF" onclick="editAsset('{{$retrieveSingleAsset->aID}}')" data-toggle="modal" data-target="#myEditAssetModal"></i>&nbsp;&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red" onclick="deleteAsset('{{$retrieveSingleAsset->aID}}')"></i>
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
    <div class="modal fade" id="myNewAssetModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('save-asset')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title"><b>Add New Asset</b></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Serial</label>
                                    <input type="text" name="assetSerial" id="assetSerial" value="{{old('assetSerial')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="assetTitle" id="assetTitle" value="{{old('assetTitle')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Condition</label>
                                    <select name="assetCondition" id="assetCondition" class="form-control">
                                        <option value="" hidden selected disabled>Select Condition</option>
                                        <option value="new">New</option>
                                        <option value="used">Used</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <select name="assetCategory" id="assetCategory" class="form-control">
                                        <option value="" hidden selected disabled>Select Category</option>
                                        @foreach($retrieveAssetCategory as $retrieveSingleAssetCategory)
                                            <option value="{{$retrieveSingleAssetCategory->id}}">{{$retrieveSingleAssetCategory->asset_category_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Location</label>
                                    <select name="assetLocation" id="assetLocation" class="form-control">
                                        <option value="" hidden selected disabled>Select Location</option>
                                        @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                            <option value="{{$retrieveSingleAssetLocation->id}}">{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Image</label>
                                    {{--<input type="file" name="assetImage" id="assetImage" class="form-control">--}}
                                    <div class="custom-file">
                                        <input type="file" name="assetImage" id="assetImage" class="custom-file-input" name="example-file-input-custom">
                                        <label class="custom-file-label">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--<table width="100%">
                            <tr>
                                <td><h5><label for="assetSerial">Serial</label></h5></td>
                                <td>
                                    <input type="text" name="assetSerial" id="assetSerial" value="{{old('assetSerial')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="assetTitle">Title</label></h5></td>
                                <td>
                                    <input type="text" name="assetTitle" id="assetTitle" value="{{old('assetTitle')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="assetCondition">Condition</label></h5></td>
                                <td>
                                    <select name="assetCondition" id="assetCondition" class="form-control">
                                        <option value="" hidden selected disabled>Select Condition</option>
                                        <option value="new">New</option>
                                        <option value="used">Used</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="assetCategory">Category</label></h5></td>
                                <td>
                                    <select name="assetCategory" id="assetCategory" class="form-control">
                                        <option value="" hidden selected disabled>Select Category</option>
                                        @foreach($retrieveAssetCategory as $retrieveSingleAssetCategory)
                                            <option value="{{$retrieveSingleAssetCategory->id}}">{{$retrieveSingleAssetCategory->asset_category_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="assetLocation">Location</label></h5></td>
                                <td>
                                    <select name="assetLocation" id="assetLocation" class="form-control">
                                        <option value="" hidden selected disabled>Select Location</option>
                                        @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                            <option value="{{$retrieveSingleAssetLocation->id}}">{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="assetImage">Image</label></h5></td>
                                <td>
                                    <input type="file" name="assetImage" id="assetImage" class="form-control">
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
    <div class="modal fade" id="myEditAssetModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('update-asset')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h3 class="modal-title"><b>Update Asset</b></h3>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Serial</label>
                                    <input type="text" name="assetSerial" id="editAssetSerial" value="{{old('assetSerial')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="assetTitle" id="editAssetTitle" value="{{old('assetTitle')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Condition</label>
                                    <select name="assetCondition" id="editAssetCondition" class="form-control">
                                        <option value="" hidden selected disabled>Select Condition</option>
                                        <option value="new">New</option>
                                        <option value="used">Used</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <select name="assetCategory" id="editAssetCategory" class="form-control">
                                        <option value="" hidden selected disabled>Select Category</option>
                                        @foreach($retrieveAssetCategory as $retrieveSingleAssetCategory)
                                            <option value="{{$retrieveSingleAssetCategory->id}}">{{$retrieveSingleAssetCategory->asset_category_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Location</label>
                                    <select name="assetLocation" id="editAssetLocation" class="form-control">
                                        <option value="" hidden selected disabled>Select Location</option>
                                        @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                            <option value="{{$retrieveSingleAssetLocation->id}}">{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Image</label>
                                    {{--<input type="file" name="assetImage" id="editAssetImage" class="form-control">--}}
                                    <div class="custom-file">
                                        <input type="file" name="assetImage" id="assetImage" class="custom-file-input" name="example-file-input-custom">
                                        <label class="custom-file-label">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--<table width="100%">
                            <tr>
                                <td><h5><label for="editAssetSerial">Serial</label></h5></td>
                                <td>
                                    <input type="text" name="assetSerial" id="editAssetSerial" value="{{old('assetSerial')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="editAssetTitle">Title</label></h5></td>
                                <td>
                                    <input type="text" name="assetTitle" id="editAssetTitle" value="{{old('assetTitle')}}" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="editAssetCondition">Condition</label></h5></td>
                                <td>
                                    <select name="assetCondition" id="editAssetCondition" class="form-control">
                                        <option value="" hidden selected disabled>Select Condition</option>
                                        <option value="new">New</option>
                                        <option value="used">Used</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="editAssetCategory">Category</label></h5></td>
                                <td>
                                    <select name="assetCategory" id="editAssetCategory" class="form-control">
                                        <option value="" hidden selected disabled>Select Category</option>
                                        @foreach($retrieveAssetCategory as $retrieveSingleAssetCategory)
                                            <option value="{{$retrieveSingleAssetCategory->id}}">{{$retrieveSingleAssetCategory->asset_category_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="editAssetLocation">Location</label></h5></td>
                                <td>
                                    <select name="assetLocation" id="editAssetLocation" class="form-control">
                                        <option value="" hidden selected disabled>Select Location</option>
                                        @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                            <option value="{{$retrieveSingleAssetLocation->id}}">{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><h5><label for="editAssetImage">Image</label></h5></td>
                                <td>
                                    <input type="file" name="assetImage" id="editAssetImage" class="form-control">
                                </td>
                            </tr>
                        </table>--}}
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="assetId" name="assetId">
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

        function editAsset(aID) {
            $.ajax({
                method    :  "get",
                url       :  "{{route('retrieve-asset')}}",
                dataType  :  "json",
                data:{
                    assetID   :  aID,
                    "_token"  :  "{{csrf_token()}}"
                },
                beforeSend:function () {
                    console.log("before send");
                },
                success:function (response) {
                    console.log("success");
                    $('#assetId').val(aID);
                    $('#editAssetSerial').val(response.retrieveSingleAsset.serial_no);
                    $('#editAssetTitle').val(response.retrieveSingleAsset.title);
                    $('#editAssetCondition').val(response.retrieveSingleAsset.condition);
                    $('#editAssetCategory').val(response.retrieveSingleAsset.category_id);
                    $('#editAssetLocation').val(response.retrieveSingleAsset.location_id);
                    /*$('#editAssetImage').val(response.vendorAddress);*/
                },
                error:function () {
                    console.log("error");
                }
            })
        }

        function deleteAsset(aID) {
            var c = confirm("Do you want to delete ? ");
            if(c===true){
                console.log(aID);
                $.ajax({
                    method    :  "DELETE",
                    url       :  "{{route('delete-asset')}}",
                    dataType  :  "json",
                    data : {
                        assetID   :  aID,
                        "_token"  :  "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#asset'+aID).remove();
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
