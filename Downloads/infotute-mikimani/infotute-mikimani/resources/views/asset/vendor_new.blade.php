@extends('layouts_new.master')
@section('title')
    Vendor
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Vendor</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Vendor</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        <div class="box-header without-border mt-0">
                            @can('asset-write')
                                @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div align="right">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewVendorModal">
                                            <i class="fs-6" data-feather="plus"></i>
                                            <div class="d-inline pt-1">New Vendor</div>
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
                                        <th class="wd-15p">Vendor Name</th>
                                        <th class="wd-15p">Type</th>
                                        <th class="wd-10p">Email</th>
                                        <th class="wd-25p">Phone</th>
                                        <th class="wd-25p">Address</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl=0; @endphp
                                    @foreach($retrieveAllVendor as $retrieveSingleVendor)
                                        @php $sl++; @endphp
                                        <tr id="vendor{{$retrieveSingleVendor->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$retrieveSingleVendor->vendor_name}}</td>
                                            <td>{{$retrieveSingleVendor->vendor_type}}</td>
                                            <td>{{$retrieveSingleVendor->email}}</td>
                                            <td>{{$retrieveSingleVendor->phone}}</td>
                                            <td>{{$retrieveSingleVendor->address}}</td>
                                            <td>
                                                @can('asset-write')
                                                    @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#myEditAssetLocationModal"><i class="ti ti-pencil" onclick="editVendor('{{$retrieveSingleVendor->id}}')" style="color: #bd22bd"></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteVendor('{{$retrieveSingleVendor->id}}')" style="color: red"></i></a>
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

    {{--<div class="container">
        @include('layouts.messages')
        <span id="messageDetail"></span>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h3><b>Vendor</b></h3>
                    </div>
                    <div class="col-md-6">
                        @can('asset-write')
                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div align="right">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#myNewVendorModal">Add New Vendor</button>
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
                        <th>Vendor Name</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($retrieveAllVendor as $retrieveSingleVendor)
                            @php $sl++; @endphp
                            <tr id="vendor{{$retrieveSingleVendor->id}}">
                                <td>{{$sl}}</td>
                                <td>{{$retrieveSingleVendor->vendor_name}}</td>
                                <td>{{$retrieveSingleVendor->vendor_type}}</td>
                                <td>{{$retrieveSingleVendor->email}}</td>
                                <td>{{$retrieveSingleVendor->phone}}</td>
                                <td>{{$retrieveSingleVendor->address}}</td>
                                <td>
                                    @can('asset-write')
                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-edit" style="color: #0000FF" onclick="editVendor('{{$retrieveSingleVendor->id}}')" data-toggle="modal" data-target="#myEditAssetLocationModal"></i>&nbsp;&nbsp;&nbsp;
                                            <i class="fa fa-trash" style="color: red" onclick="deleteVendor('{{$retrieveSingleVendor->id}}')"></i>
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
    <div class="modal fade" id="myNewVendorModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{route('save-vendor')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: #000000">Add New Vendor</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Vendor Name</label>
                                    <input type="text" name="vendorName" id="vendorName" value="{{old('vendorName')}}" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Email</label>
                                    <input type="email" name="vendorEmail" id="vendorEmail" value="{{old('vendorEmail')}}" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Phone</label>
                                    <input type="text" name="vendorPhone" id="vendorPhone" class="form-control" value="{{old('vendorPhone')}}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">vendor Type</label>
                                    <select name="vendorType" id="vendorType" class="form-control select2" required style="width: 100%">
                                        <option value="" hidden selected disabled>Select Vendor Type</option>
                                        <option value="appliance">Appliance</option>
                                        <option value="hardware">Hardware</option>
                                        <option value="services">Services</option>
                                        <option value="software">Software</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Address</label>
                                    <textarea name="vendorAddress" id="vendorAddress" cols="30" rows="3" class="form-control">{{old('vendorAddress')}}</textarea>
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
                <form action="{{route('update-vendor')}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: #000000">Update Asset Location</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Vendor Name</label>
                                    <input type="text" name="vendorName" id="editVendorName" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Email</label>
                                    <input type="email" name="vendorEmail" id="editVendorEmail" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Phone</label>
                                    <input type="text" name="vendorPhone" id="editVendorPhone" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">vendor Type</label>
                                    <select name="vendorType" id="editVendorType" class="form-control">
                                        <option value="" hidden selected disabled>Select Vendor Type</option>
                                        <option value="appliance">Appliance</option>
                                        <option value="hardware">Hardware</option>
                                        <option value="services">Services</option>
                                        <option value="software">Software</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Address</label>
                                    <textarea name="vendorAddress" id="editVendorAddress" cols="30" rows="3" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" id="vendorId" name="vendorId">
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

        function editVendor(vID) {
            $.ajax({
                method    :  "get",
                url       :  "{{route('retrieve-vendor')}}",
                dataType  :  "json",
                data:{
                    vendorID  :  vID,
                    "_token"  :  "{{csrf_token()}}"
                },
                beforeSend:function () {
                    console.log("before send");
                },
                success:function (response) {
                    console.log("success");
                    $('#vendorId').val(vID);
                    $('#editVendorName').val(response.vendorName);
                    $('#editVendorEmail').val(response.vendorEmail);
                    $('#editVendorPhone').val(response.vendorPhone);
                    $('#editVendorType').val(response.vendorType);
                    $('#editVendorAddress').val(response.vendorAddress);
                },
                error:function () {
                    console.log("error");
                }
            })
        }

        function deleteVendor(vID) {
            var c = confirm("Do you want to delete ? ");
            if(c===true){
                console.log(vID);
                $.ajax({
                    method    :  "DELETE",
                    url       :  "{{route('delete-vendor')}}",
                    dataType  :  "json",
                    data : {
                        vendorID  :  vID,
                        "_token"  :  "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#vendor'+vID).remove();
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
