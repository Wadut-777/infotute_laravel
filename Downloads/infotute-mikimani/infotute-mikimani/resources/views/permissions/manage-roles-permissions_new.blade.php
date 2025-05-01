@extends('layouts_new.master')
@section('title')
    Manage Roles & Permissions
@endsection
@section('custom-css')
    <style>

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
                            <a href="javascript:void(0);" class="h3 author-name">Assign Roles & Permissions</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">@if($type=="teacher") Teacher @elseif($type=="student") Student @elseif($type=="staff") Staff @endif</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Roles & Permissions</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
             <div class="row" style="margin-top: 1%">
                <div class="col-md-6 col-sm-6">
                    <div class="box">
                        <div class="box-header with-border">
                            <div class="row">
                                <div class="col-md-6">
                                    <h3 class="box-title">Roles</h3>
                                </div>
                                <div class="col-md-6" align="right">
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn waves-effect btn-primary full-screen" data-bs-toggle="modal" data-bs-target="#newRoleModal">
                                                <i class="glyphicon glyphicon-edit"></i>
                                                <div class="d-inline pt-1">Assign New Role</div>
                                            </button>

                                            {{--<button class=" btn-info" data-bs-toggle="modal" data-bs-target="#newRoleModal"><i class="fa fa-plus"> Assign New Role</i></button>--}}
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table style="width:100%" id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Role Name</th>
                                    <th>Action(s)</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl=0; @endphp
                                @foreach($allRoles as $index=>$singleRole)
                                    @if(in_array($singleRole->id, $myRoleIds))
                                        @php $sl++; @endphp
                                        <tr id="roletr{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singleRole->name}}</td>
                                            <td>
                                                @can('roles-permissions-write')
                                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: #FF0000;font-size: 16px" onclick="unAssignedRole('role','{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}','{{$singleRole->name}}')"></i></a>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6">
                    <div class="box">
                        <div class="box-header with-border">
                            <div class="row">
                                <div class="col-md-6">
                                    <h3 class="box-title">Permissions</h3>
                                </div>
                                <div class="col-md-6" align="right">
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn waves-effect btn-primary full-screen" data-bs-toggle="modal" data-bs-target="#newPermissionModal">
                                                <i class="glyphicon glyphicon-edit"></i>
                                                <div class="d-inline pt-1">Assign New Permission</div>
                                            </button>

                                            {{--<button class=" btn-info" data-bs-toggle="modal" data-bs-target="#newPermissionModal"><i class="fa fa-plus"> Assign New Permission</i></button>--}}
                                        @endif
                                    @endcan
                                </div>
                            </div>

                        </div>
                        <div class="table-responsive">
                            <table style="width:100%" id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Permission Name</th>
                                    <th>Action(s)</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl=0; @endphp
                                @foreach($allPermissions as $index=>$singlePermission)
                                    @if(in_array($singlePermission->id, $myPermissionIds))
                                        @php $sl++; @endphp
                                        <tr id="permissiontr{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->id)}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singlePermission->name}}</td>
                                            <td>
                                                @can('roles-permissions-write')
                                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: #FF0000;font-size: 16px" onclick="unAssignedRole('permission','{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->id)}}','{{$singlePermission->name}}')"></i></a>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-sm-12">
                    <div class="box" style="width: 100%!important;height: auto!important;">
                        <div class="box-header without-border">
                            <div class="row">
                                <div class="col-md-6">
                                    <h3 class="box-title"><i class="fa fa-lock" data-bs-toggle="modal" data-bs-target="#blockPermission"  style="color: #FF0000;font-size: 20px;"></i>  Lock Permissions</h3>
                                </div>
                                <div class="col-md-6" align="right">
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn waves-effect btn-primary full-screen" data-bs-toggle="modal" data-bs-target="#blockPermissionModal">
                                                <i class="glyphicon glyphicon-edit"></i>
                                                <div class="d-inline pt-1">Lock Permission</div>
                                            </button>

                                            {{--<button class=" btn-info" data-bs-toggle="modal" data-bs-target="#blockPermissionModal"><i class="fa fa-plus"> Lock Permission</i></button>--}}
                                        @endif
                                    @endcan
                                </div>
                            </div>

                        </div>
                        <div class="table-responsive">
                            <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Permission Name</th>
                                    <th>Action(s)</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl=0; @endphp
                                @foreach($myBlockPermissions as $index=>$singlePermission)
                                    @php $sl++; @endphp
                                    <tr id="blockPermissiontr{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->permission_id)}}">
                                        <td>{{$sl}}</td>
                                        <td>{{$singlePermission->permission_name}}</td>
                                        <td>
                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: #FF0000;font-size: 16px" onclick="unBlockPermission('{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->permission_id)}}')"></i></a>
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

        @can('roles-permissions-write')
            @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                <!-- Role Modal -->
                    <div class="modal fade" id="newRoleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{route('custom-roles-permissions')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Assign Role(s)</h5>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="roles">Role(s)</label>
                                            <select name="roles[]" id="assignRole" class="select2 form-control" style="width: 100%" multiple>
                                                @foreach($allRoles as $singleRole)
                                                    @if(!in_array($singleRole->id, $myRoleIds))
                                                        <option value="{{$singleRole->name}}">{{$singleRole->name}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" value="{{$type}}" name="type">
                                        <input type="hidden" value="{{$type_id}}" name="type_id">
                                        <input type="hidden" value="role" name="assess_type">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Permission Modal -->
                    <div class="modal fade" id="newPermissionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{route('custom-roles-permissions')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Assign Permission(s)</h5>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="roles">Permission(s)</label>
                                            <select name="permissions[]" id="assignPermission" class="select2" style="width: 100%" multiple>
                                                @foreach($allPermissions as $singlePermission)
                                                    @if((!in_array($singlePermission->id, $myPermissionIds))&&(!in_array($singlePermission->id, $myAllPermissionIds)))
                                                        <option value="{{$singlePermission->name}}">{{$singlePermission->name}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" value="{{$type}}" name="type">
                                        <input type="hidden" value="{{$type_id}}" name="type_id">
                                        <input type="hidden" value="permission" name="assess_type">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- lock Permission Modal -->
                    <div class="modal fade" id="blockPermissionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{route('block-permissions')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Lock Permission(s)</h5>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="roles">Permission(s)</label>
                                            <select name="permissions[]" id="lockPermission" class="select2" style="width: 100%" multiple>
                                                @foreach($allPermissions as $singlePermission)
                                                    @if((in_array($singlePermission->id, $myAllPermissionIds))&&(!in_array($singlePermission->id, $myBlockPermissionIds)))
                                                        <option value="{{$singlePermission->id}}">{{$singlePermission->name}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" value="{{$type}}" name="type">
                                        <input type="hidden" value="{{$type_id}}" name="type_id">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                @endif
            @endcan

        </div>
    </div>
@endsection
@section('custom-script')
   <script>
       $(function () {
           $('#assignRole').select2({
               dropdownParent: $('#newRoleModal')
           });
           $('#assignPermission').select2({
               dropdownParent: $('#newPermissionModal')
           });
           $('#lockPermission').select2({
               dropdownParent: $('#blockPermissionModal')
           });
       });




       function unBlockPermission(permissionId) {
           var r = confirm("Do you want to delete");
           if (r === true) {
               $.ajax({
                   method   : "DELETE",
                   url      : "{{route('unblock-permission')}}",
                   dataType : "json",
                   data: {
                       permissionId :   permissionId,
                       type         :   '{{$type}}',
                       type_id      :   '{{$type_id}}',
                       "_token"     :   "{{ csrf_token() }}",
                   },
                   beforeSend: function () {
                       console.log("beforeSend")
                   },
                   success: function (response) {
                       if(response.status==="success"){
                           console.log("Permission unblock successfully");
                           $('#blockPermissiontr' + permissionId).remove();
                       }
                       else if (response.status==="error"){
                           alert(response.message);
                       }
                   },
                   error: function () {
                       console.log("error")
                   }
               })
           }
       }

       function unAssignedRole(assessType,accessId,accessName) {
           var r = confirm("Do you want to delete");
           if (r === true) {
               $.ajax({
                   method   : "DELETE",
                   url      : "{{route('revoke-role-permission')}}",
                   dataType : "json",
                   data: {
                       assessType  :   assessType,
                       accessName  :   accessName,
                       type        :   '{{$type}}',
                       type_id     :   '{{$type_id}}',
                       "_token"    :   "{{ csrf_token() }}",
                   },
                   beforeSend: function () {
                       console.log("beforeSend")
                   },
                   success: function (response) {
                       if(response.status==="success"){
                           if(assessType==="role"){
                               console.log("Role revoked successfully");
                               $('#roletr' + accessId).remove();
                               $.each(response.deletedPermissionIds,function (key,$myAllPermissionIds) {
                                   $('#blockPermissiontr' + value).remove();
                               });
                           }
                           else if(assessType==="permission"){
                               console.log("Permission revoked successfully");
                               $('#permissiontr' + accessId).remove();
                           }
                           else{

                           }
                       }
                       else if (response.status==="error"){
                           alert(response.message);
                       }
                   },
                   error: function () {
                       console.log("error")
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
                       lengthMenu: [5,10, 30, 50, 100],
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
       })

   </script>
@endsection
