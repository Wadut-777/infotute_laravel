@extends('layouts_new.master')
@section('title')
    Asset Assignment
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
                            <img src="{{asset("/new_UI/images/assets.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Asset Assignment</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Asset Assignment</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        <div class="box-header" style="border-bottom: 1px solid #dee2e6">
                            <div class="box-title">Asset Allocation</div>
                        </div>

                        <div class="box-body pt-0">
                            <div class="box-header without-border mt-0">
                                @can('asset-write')
                                    @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        @if($newAssignment==1)
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewAssetAllocationModal">New Asset Allocation</button>
                                        @endif
                                    @endif
                                @endcan
                            </div>
                            <div class="table-responsive">
                                <table id="" class="table table-striped table-bordered data-table">
                                    <thead>
                                    <tr>
                                        <th class="wd-15p">Sl No</th>
                                        <th class="wd-15p">User</th>
                                        <th class="wd-15p">Asset</th>
                                        <th class="wd-15p">Asset Copy</th>
                                        <th class="wd-10p">Quantity</th>
                                        <th class="wd-25p">Assigned Date</th>
                                        <th class="wd-25p">Due Date</th>
                                        <th class="wd-25p">Returned Date</th>
                                        <th class="wd-25p">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl=0; @endphp
                                    @foreach($allAssetAssignment as $singleAssetAssignment)
                                        @php $sl++; @endphp
                                        <tr id="assetAssignment{{$singleAssetAssignment->aaId}}">
                                            <td>{{$sl}}</td>
                                            <td>
                                                {{App\Services\MyHelper::getUserDetail($singleAssetAssignment->assign_to,$singleAssetAssignment->assign_to_id)}}
                                                [ {{$singleAssetAssignment->assign_to}} ]</td>
                                            <td>{{$singleAssetAssignment->aTitle}} ({{$singleAssetAssignment->serial_no}})</td>
                                            <td>{{$singleAssetAssignment->copy_unique_id}}</td>
                                            <td>{{$singleAssetAssignment->qty}}</td>
                                            <td>{{$singleAssetAssignment->assigned_on}}</td>
                                            <td>{{$singleAssetAssignment->due_on}}
                                                @if($singleAssetAssignment->due_on == null)
                                                    <span style="color: red;font-size: 14px;font-weight: bold"> Not Applicable </span>
                                                @elseif(($singleAssetAssignment->due_on<Carbon\Carbon::today())&&($singleAssetAssignment->returned_on==null))
                                                    <span style="color: red;font-size: 14px;font-weight: bold"> (Over) </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($singleAssetAssignment->returned_on==null)
                                                    @can('asset-write')
                                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <button id="return{{$singleAssetAssignment->aaId}}" class="btn btn-danger btn-sm" onclick="assetReturn('{{$singleAssetAssignment->aaId}}')">Return</button>
                                                            <span id="returned{{$singleAssetAssignment->aaId}}" hidden></span>
                                                        @endif
                                                    @endcan
                                                @else
                                                    {{$singleAssetAssignment->returned_on}}</td>
                                            @endif
                                            <td>
                                                {{--<i class="fa fa-edit fa-2x" style="color: #0000FF" onclick="editAssetPurchase('{{$singleAssetAssignment->aaId}}')" data-toggle="modal" data-target="#myEditAssetPurchaseModal"></i>--}}
                                                @can('asset-write')
                                                    @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        @if($singleAssetAssignment->returned_on<>null)
                                                            <i class="fa fa-trash" style="color: red" onclick="deleteAssetAssignment('{{$singleAssetAssignment->aaId}}')"></i>
                                                        @else
                                                            <i id="delete{{$singleAssetAssignment->aaId}}" hidden class="fa fa-trash" style="color: red" onclick="deleteAssetAssignment('{{$singleAssetAssignment->aaId}}')"></i>
                                                        @endif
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
                        <h3><b>Asset Allocation</b></h3>
                    </div>
                    <div class="col-md-6">
                        <div align="right">
                            @can('asset-write')
                                @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    @if($newAssignment==1)
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetAllocationModal">New Asset Allocation</button>
                                    @endif
                                @endif

                            @endcan
                        </div>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <div id="divAssetVendor">
                    <table style="width:100%" class="table responsive">
                        <th>sl no</th>
                        <th>User</th>
                        <th>Asset</th>
                        <th>Quantity</th>
                        <th>Assigned Date</th>
                        <th>Due Date</th>
                        <th>Returned Date</th>
                        <th>Actions</th>
                        @php $sl=0; @endphp
                        @foreach($allAssetAssignment as $singleAssetAssignment)
                            @php $sl++; @endphp
                            <tr id="assetAssignment{{$singleAssetAssignment->aaId}}">
                                <td>{{$sl}}</td>
                                <td>
                                    {{App\Services\MyHelper::getUserDetail($singleAssetAssignment->assign_to,$singleAssetAssignment->assign_to_id)}}
                                    [ {{$singleAssetAssignment->assign_to}} ]</td>
                                <td>{{$singleAssetAssignment->aTitle}} ({{$singleAssetAssignment->serial_no}})</td>
                                <td>{{$singleAssetAssignment->qty}}</td>
                                <td>{{$singleAssetAssignment->assigned_on}}</td>
                                <td>{{$singleAssetAssignment->due_on}}
                                    @if(($singleAssetAssignment->due_on<Carbon\Carbon::today())&&($singleAssetAssignment->returned_on==null))
                                        <span style="color: red;font-size: 14px;font-weight: bold"> (Over) </span>
                                    @endif
                                </td>
                                <td>
                                    @if($singleAssetAssignment->returned_on==null)
                                        @can('asset-write')
                                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <button id="return{{$singleAssetAssignment->aaId}}" class="btn btn-danger" onclick="assetReturn('{{$singleAssetAssignment->aaId}}')">Return</button>
                                                <span id="returned{{$singleAssetAssignment->aaId}}" hidden></span>
                                            @endif
                                        @endcan
                                    @else
                                        {{$singleAssetAssignment->returned_on}}</td>
                                @endif
                                <td>
                                    --}}{{--<i class="fa fa-edit fa-2x" style="color: #0000FF" onclick="editAssetPurchase('{{$singleAssetAssignment->aaId}}')" data-toggle="modal" data-target="#myEditAssetPurchaseModal"></i>&nbsp;&nbsp;&nbsp;--}}{{--
                                    @can('asset-write')
                                        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            @if($singleAssetAssignment->returned_on<>null)
                                                <i class="fa fa-trash" style="color: red" onclick="deleteAssetAssignment('{{$singleAssetAssignment->aaId}}')"></i>
                                            @else
                                                <i id="delete{{$singleAssetAssignment->aaId}}" hidden class="fa fa-trash" style="color: red" onclick="deleteAssetAssignment('{{$singleAssetAssignment->aaId}}')"></i>
                                            @endif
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
    @can('asset-write')
        @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
            @if($newAssignment==1)
                <!-- add new asset location modal -->
                <div class="modal fade" id="myNewAssetAllocationModal" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{route('save-asset-assignment')}}" method="post">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center" style="color: black">New Asset Allocation</h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Asset Location</label>
                                                <span style="color: #FF0000">* </span>
                                                <select name="assetLocation" id="assetLocation" class="form-control select2" required style="width: 100%">
                                                    <option value="" hidden selected disabled>Select Asset Location</option>
                                                    @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                                        <option value="{{$retrieveSingleAssetLocation->id}}" {{ (collect(old('assetLocation'))->contains($retrieveSingleAssetLocation->id)) ? 'selected':'' }}>{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label ">Asset</label>
                                                <span style="color: #FF0000">* </span>
                                                <select name="assetName" id="assetName" class="form-control select2" required style="width: 100%">
                                                    <option value="" hidden selected disabled>Select an Asset</option>
                                                </select>

                                               {{-- <p style="padding-top: 5px">Available : <span id="availableQty"></span></p>--}}
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Asset Copies</label>
                                                <select name="assetCopy" id="assetCopy" class="form-control">
                                                    <option id="availableQty" value=""hidden selected disabled>select</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Quantity</label>
                                                <input type="number" class="form-control" name="qty" id="qty" min="1" value="1" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">User Type</label>
                                                <select class="form-control select2 gradingsAss" id="usertype" name="userType" style="width: 100%">
                                                    {{--<option id="availableQty" value=""hidden selected disabled>select user type</option>--}}
                                                    <option value="student">Student</option>
                                                    <option value="teacher">Teacher</option>
                                                    <option value="staff">Staff</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6 ui-front">
                                            <div class="form-group">
                                                <label class="text-success form-label" id="">Username/UniqueID</label>
                                                <input type="text" name="unique_id" value="" class="typeahead form-control" id="searchUser" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Assigned Date</label>
                                                <input type="date" name="assignDate" id="assignDate" class="form-control" value="{{old('assignDate')}}" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Due Date(if appicable)</label>
                                                <input type="date" name="dueDate" id="dueDate" class="form-control" value="{{old('dueDate')}}">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Fees</label>
                                                @if($finance->fees_id<>"")
                                                <select class="form-control" id="" name="fees" style="width: 100%" readonly="">
                                                    <option value="{{$finance->fees_id}}" selected>{{$finance->fees_name->fees_name}}</option>
                                                </select>
                                                @else
                                                    <span style="color: red">Please select default Fees for Asset Module</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Account</label>
                                                @if($finance->account_id<>"")
                                                    <select class="form-control" id="" name="account" style="width: 100%" readonly="">
                                                        <option value="{{$finance->account_id}}" selected>{{$finance->account_name->account_name}}</option>
                                                    </select>
                                                @else
                                                    <span style="color: red">Please select default Fees Account for Asset Module</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Paid</label>
                                                <select class="form-control" id="" name="paid" style="width: 100%">
                                                    <option value="yes" selected>Yes</option>
                                                    <option value="no">No</option>
                                                </select>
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
                <div class="modal fade" id="myEditAssetPurchaseModal" role="dialog">
                    <div class="modal-dialog">
                        <br><br><br><br>
                        <div class="modal-content">
                            <form action="{{route('update-asset-purchase')}}" method="post">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h4 class="modal-title col-12 text-center"><b>Edit Asset Allocation</b></h4>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <table width="100%">
                                        <tr>
                                            <td><h5><label for="assetName">Asset Location</label></h5></td>
                                            <td>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="assetName">Asset</label></h5></td>
                                            <td>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="qty">Quantity</label></h5></td>
                                            <td>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="assignToType">To Meet User Type</label></h5></td>
                                            <td width="70%">

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="assignDate" id="user">Assign Date</label></h5></td>
                                            <td>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="" id="user">Due Date</label></h5></td>
                                            <td>

                                            </td>
                                        </tr>

                                    </table>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="assetAssignmentId" name="assetAssignmentId">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    @endcan
@endsection

@section('custom-script')

    <script>

        function assetReturn(aaId) {
            console.log(aaId);
            var c = confirm('Do you want to return this asset ! ');
            if(c===true){
                $.ajax({
                    method    :  "put",
                    url       :  "{{route('return-asset-assignment')}}",
                    dataType  :  "json",
                    data:{
                        assetAssignmentID  :  aaId,
                        "_token"           :  "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function (response) {
                        if (response.status=='success'){
                            console.log("success");
                            console.log(response.returnDate);
                            $('#return'+aaId).prop('hidden',true);
                            $('#returned'+aaId).prop('hidden',false);
                            $('#returned'+aaId).html(response.returnDate);
                            $('#delete'+aaId).prop('hidden',false);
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
        }

        /*function editAssetPurchase(apID) {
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
        }*/

        function deleteAssetAssignment(aaID) {
            var c = confirm("Do you want to delete ? ");
            if(c===true){
                console.log(aaID);
                $.ajax({
                    method    :  "DELETE",
                    url       :  "{{route('delete-asset-assignment')}}",
                    dataType  :  "json",
                    data : {
                        assetAssignmentID  :  aaID,
                        "_token"           :  "{{csrf_token()}}"
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function () {
                        console.log("success");
                        $('#assetAssignment'+aaID).remove();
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

            $('#assignToType').change(function () {
                $('#owner').prop('hidden',true);
                $('#admin').prop('hidden',true);
                $('#staff').prop('hidden',true);
                $('#teacher').prop('hidden',true);
                $('#student').prop('hidden',true);
                $('#parent').prop('hidden',true);
                $('#librarian').prop('hidden',true);
                $('#assistant_librarian').prop('hidden',true);
                $('#clerk').prop('hidden',true);
                $('#hr').prop('hidden',true);
                $('#receptionist').prop('hidden',true);
                $('#transport_manger').prop('hidden',true);
                $('#hostel_manger').prop('hidden',true);
                $('#alumni').prop('hidden',true);
                $('#coordinator').prop('hidden',true);

                console.log($('#assignToType').val());
                var type =  $('#assignToType').val();
                $('#'+type).prop('required',true);
                $('#'+type).prop('hidden',false);
                $('#'+type).val('');
                $('#user').html(type);
            });

            $('#assetName').change(function () {
                console.log($('#assetName').val());
                var aId  =   $("#assetName").val();
                var cId  =   $("#assetName").val();
                var url  =   "{{route('retrieve-assets-qty')}}";

                $.get(url,{
                    assetId  :  aId,
                    assetName  :  cId
                },function (data) {
                    $('#totalQty').html(data.retrieveAssetsTotalQty);
                    $('#availableQty').html(data.retrieveAssetsTotalQty-data.retrieveAssetsAssignedQty);
                    document.getElementById('qty').setAttribute('max', data.retrieveAssetsTotalQty-data.retrieveAssetsAssignedQty);
                    //$("#qty").attr('max',data.retrieveAssetsTotalQty-data.retrieveAssetsAssignedQty);
                    $('#assetCopy').empty();
                    $('#assetCopy').append('<option value="" selected disabled hidden>Select an Asset Copy</option>');
                    $.each(data.retrieveAssetsCopy,function (index,copyObj) {
                        $('#assetCopy').append('<option value="'+copyObj.id+'">'+copyObj.copy_unique_id+'</option>')
                    });
                })
            });

            $('#assetLocation').change(function () {
                console.log($('#assetLocation').val());
                var alId =   $("#assetLocation").val();
                var url  =   "{{route('retrieve-assets')}}";

                $.get(url,{
                    assetLocationId  :  alId
                },function (data) {
                    $('#assetName').empty();
                    $('#assetName').append('<option value="" selected disabled hidden>Select an Asset</option>');
                    $.each(data.retrieveAssets,function (index,assetObj) {
                        $('#assetName').append('<option value="'+assetObj.id+'">'+assetObj.title+'</option>')
                    });
                })
            });
        });



        $( "#searchUser" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                  //  console.log($('#usertype').val());
                     if($('#usertype').val()==='student')
                         var path = "{{ route('asset-search-students') }}";
                    if($('#usertype').val()==='teacher')
                        var path = "{{ route('asset-search-teachers') }}";
                    if($('#usertype').val()==='staff')
                        var path = "{{ route('asset-search-staffs') }}";
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#searchUser').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

    </script>
@endsection
