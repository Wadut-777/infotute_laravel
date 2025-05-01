@extends('layouts.UI.master')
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
            <div class="page-header">
                <h4 class="page-title">Asset Allocation</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Asset Allocation</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #dee2e6">
                            <div class="card-title">Asset Allocation</div>
                        </div>

                        <div class="card-body">
                            <div class="col-12">
                                <span style="margin-bottom: 2px;float: right">
                                    <div class="btn-group mt-2 mb-2">
                                        @can('asset-write')
                                            @if(!in_array('asset-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                @if($newAssignment==1)
                                                    <button class="btn btn-primary" data-toggle="modal" data-target="#myNewAssetAllocationModal">New Asset Allocation</button>
                                                @endif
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
                                        <th class="wd-15p">User</th>
                                        <th class="wd-15p">Asset</th>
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
                                <div class="modal-header">
                                    <h4 class="modal-title"><b>New Asset Allocation</b></h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="form-label">Asset Location</label>
                                                <select name="assetLocation" id="assetLocation" class="form-control" required>
                                                    <option value="" hidden selected disabled>Select Asset Location</option>
                                                    @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                                        <option value="{{$retrieveSingleAssetLocation->id}}" {{ (collect(old('assetLocation'))->contains($retrieveSingleAssetLocation->id)) ? 'selected':'' }}>{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="form-label">Asset</label>
                                                <select name="assetName" id="assetName" class="form-control" required>
                                                    <option value="" hidden selected disabled>Select an Asset</option>
                                                </select>
                                                <p style="padding-top: 5px">Available : <span id="availableQty"></span></p>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="form-label">Quantity</label>
                                                <input type="number" class="form-control" name="qty" id="qty" min="1" value="{{old('qty')}}" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="form-label">User Type</label>
                                                <select name="assignToType" id="assignToType" class="form-control" required>
                                                    <option selected hidden value="">Select a User</option>
                                                    <option value="owner" {{ (collect(old('assignToType'))->contains('owner')) ? 'selected':'' }}>Owner</option>
                                                    <option value="admin" {{ (collect(old('assignToType'))->contains('admin')) ? 'selected':'' }}>Admin</option>
                                                    <option value="staff" {{ (collect(old('assignToType'))->contains('staff')) ? 'selected':'' }}>Staff</option>
                                                    <option value="teacher" {{ (collect(old('assignToType'))->contains('teacher')) ? 'selected':'' }}>Teacher</option>
                                                    <option value="student" {{ (collect(old('assignToType'))->contains('student')) ? 'selected':'' }}>Student</option>
                                                    <option value="parent" {{ (collect(old('assignToType'))->contains('parent')) ? 'selected':'' }}>Parent</option>
                                                    <option value="librarian" {{ (collect(old('assignToType'))->contains('librarian')) ? 'selected':'' }}>Librarian</option>
                                                    <option value="assistant_librarian" {{ (collect(old('assignToType'))->contains('assistant_librarian')) ? 'selected':'' }}>Assistant Librarian</option>
                                                    <option value="clerk" {{ (collect(old('assignToType'))->contains('clerk')) ? 'selected':'' }}>Clerk</option>
                                                    <option value="hr" {{ (collect(old('assignToType'))->contains('hr')) ? 'selected':'' }}>HR</option>
                                                    <option value="receptionist" {{ (collect(old('assignToType'))->contains('receptionist')) ? 'selected':'' }}>Receptionist</option>
                                                    <option value="transport_manger" {{ (collect(old('assignToType'))->contains('transport_manger')) ? 'selected':'' }}>Transport Manger</option>
                                                    <option value="hostel_manger" {{ (collect(old('assignToType'))->contains('hostel_manger')) ? 'selected':'' }}>Hostel Manger</option>
                                                    <option value="alumni" {{ (collect(old('assignToType'))->contains('alumni')) ? 'selected':'' }}>Alumni</option>
                                                    <option value="coordinator" {{ (collect(old('assignToType'))->contains('coordinator')) ? 'selected':'' }}>Coordinator</option>
                                                </select>
                                                <select name="student" id="student" class="form-control" data-live-search="true" hidden>
                                                    <option value="" hidden selected>Select a Student</option>
                                                    @foreach($applications as $singleApplications)
                                                        @foreach($studentFirstName as $sfn)
                                                            @foreach($studentLastName as $sln)
                                                                @if(($sfn->student_id==$singleApplications->id)&&($sln->student_id==$singleApplications->id)&&($sfn->student_id==$sfn->student_id))
                                                                    <option value="{{$singleApplications->id}}">{{$sfn->value}} {{$sln->value}} [{{$singleApplications->cName}}({{$singleApplications->name}})]</option>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                                <select name="teacher" id="teacher" class="form-control" data-live-search="true" hidden>
                                                    <option value="" hidden selected>Select a Teacher</option>
                                                    @foreach($teachersFirstName as $tfn)
                                                        @foreach($teachersLastName as $tln)
                                                            @if($tfn->teacher_ID==$tln->teacher_ID)
                                                                <option value="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="form-label">Assigned Date</label>
                                                <input type="date" name="assignDate" id="assignDate" class="form-control" value="{{old('assignDate')}}" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="form-label">Due Date</label>
                                                <input type="date" name="dueDate" id="dueDate" class="form-control" value="{{old('dueDate')}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{--<table width="100%">
                                        <tr>
                                            <td><h5><label for="assetName">Asset Location</label></h5></td>
                                            <td>
                                                <select name="assetLocation" id="assetLocation" class="form-control" required>
                                                    <option value="" hidden selected disabled>Select Asset Location</option>
                                                    @foreach($retrieveAssetLocation as $retrieveSingleAssetLocation)
                                                        <option value="{{$retrieveSingleAssetLocation->id}}" {{ (collect(old('assetLocation'))->contains($retrieveSingleAssetLocation->id)) ? 'selected':'' }}>{{$retrieveSingleAssetLocation->asset_location_name}}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="assetName">Asset</label></h5></td>
                                            <td>
                                                <select name="assetName" id="assetName" class="form-control" required>
                                                    <option value="" hidden selected disabled>Select an Asset</option>
                                                    --}}{{-- @foreach($retrieveAssets as $retrieveSingleAssets)
                                                         <option value="{{$retrieveSingleAssets->id}}" {{ (collect(old('assetName'))->contains($retrieveSingleAssets->id)) ? 'selected':'' }}>{{$retrieveSingleAssets->title}}</option>
                                                     @endforeach--}}{{--
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                --}}{{--Total : <span id="totalQty"></span>--}}{{--
                                                Available : <span id="availableQty"></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="qty">Quantity</label></h5></td>
                                            <td>
                                                <input type="number" class="form-control" name="qty" id="qty" min="1" value="{{old('qty')}}" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="assignToType">User Type</label></h5></td>
                                            <td width="70%">
                                                <select name="assignToType" id="assignToType" class="form-control" required>
                                                    <option selected hidden value="">Select a User</option>
                                                    <option value="owner" {{ (collect(old('assignToType'))->contains('owner')) ? 'selected':'' }}>Owner</option>
                                                    <option value="admin" {{ (collect(old('assignToType'))->contains('admin')) ? 'selected':'' }}>Admin</option>
                                                    <option value="staff" {{ (collect(old('assignToType'))->contains('staff')) ? 'selected':'' }}>Staff</option>
                                                    <option value="teacher" {{ (collect(old('assignToType'))->contains('teacher')) ? 'selected':'' }}>Teacher</option>
                                                    <option value="student" {{ (collect(old('assignToType'))->contains('student')) ? 'selected':'' }}>Student</option>
                                                    <option value="parent" {{ (collect(old('assignToType'))->contains('parent')) ? 'selected':'' }}>Parent</option>
                                                    <option value="librarian" {{ (collect(old('assignToType'))->contains('librarian')) ? 'selected':'' }}>Librarian</option>
                                                    <option value="assistant_librarian" {{ (collect(old('assignToType'))->contains('assistant_librarian')) ? 'selected':'' }}>Assistant Librarian</option>
                                                    <option value="clerk" {{ (collect(old('assignToType'))->contains('clerk')) ? 'selected':'' }}>Clerk</option>
                                                    <option value="hr" {{ (collect(old('assignToType'))->contains('hr')) ? 'selected':'' }}>HR</option>
                                                    <option value="receptionist" {{ (collect(old('assignToType'))->contains('receptionist')) ? 'selected':'' }}>Receptionist</option>
                                                    <option value="transport_manger" {{ (collect(old('assignToType'))->contains('transport_manger')) ? 'selected':'' }}>Transport Manger</option>
                                                    <option value="hostel_manger" {{ (collect(old('assignToType'))->contains('hostel_manger')) ? 'selected':'' }}>Hostel Manger</option>
                                                    <option value="alumni" {{ (collect(old('assignToType'))->contains('alumni')) ? 'selected':'' }}>Alumni</option>
                                                    <option value="coordinator" {{ (collect(old('assignToType'))->contains('coordinator')) ? 'selected':'' }}>Coordinator</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="" id="user"></label></h5></td>
                                            <td>
                                                <select name="student" id="student" class="form-control" data-live-search="true" hidden>
                                                    <option value="" hidden selected>Select a Student</option>
                                                    @foreach($applications as $singleApplications)
                                                        @foreach($studentFirstName as $sfn)
                                                            @foreach($studentLastName as $sln)
                                                                @if(($sfn->student_id==$singleApplications->id)&&($sln->student_id==$singleApplications->id)&&($sfn->student_id==$sfn->student_id))
                                                                    <option value="{{$singleApplications->id}}">{{$sfn->value}} {{$sln->value}} [{{$singleApplications->cName}}({{$singleApplications->name}})]</option>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                                <select name="teacher" id="teacher" class="form-control" data-live-search="true" hidden>
                                                    <option value="" hidden selected>Select a Teacher</option>
                                                    @foreach($teachersFirstName as $tfn)
                                                        @foreach($teachersLastName as $tln)
                                                            @if($tfn->teacher_ID==$tln->teacher_ID)
                                                                <option value="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="assignDate" id="user">Assign Date</label></h5></td>
                                            <td>
                                                <input type="date" name="assignDate" id="assignDate" class="form-control" value="{{old('assignDate')}}" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><h5><label for="" id="user">Due Date</label></h5></td>
                                            <td>
                                                <input type="date" name="dueDate" id="dueDate" class="form-control" value="{{old('dueDate')}}" required>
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
                        <br><br><br><br>
                        <div class="modal-content">
                            <form action="{{route('update-asset-purchase')}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h4 class="modal-title"><b>Edit Asset Allocation</b></h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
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
                                <div class="modal-footer">
                                    <input type="hidden" id="assetAssignmentId" name="assetAssignmentId">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                var url  =   "{{route('retrieve-assets-qty')}}";

                $.get(url,{
                    assetId  :  aId
                },function (data) {
                    $('#totalQty').html(data.retrieveAssetsTotalQty);
                    $('#availableQty').html(data.retrieveAssetsTotalQty-data.retrieveAssetsAssignedQty);
                    document.getElementById('qty').setAttribute('max', data.retrieveAssetsTotalQty-data.retrieveAssetsAssignedQty);
                    //$("#qty").attr('max',data.retrieveAssetsTotalQty-data.retrieveAssetsAssignedQty);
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

    </script>
@endsection
