@extends('layouts.master1')
@section('title')
    Role's Permissions
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        <div class="row" style="margin-top: 1%">
            <div class="col-md-6 col-sm-6">
                <div class="card" style="width: 100%!important;height: auto!important;">
                    <div class="card-header" style="background-color: #01b2d2">
                        <div class="row">
                            <div class="col-md-6">
                                <span>Role(s)</span>
                            </div>
                            <div class="col-md-6" align="right">
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button class=" btn-info" data-toggle="modal" data-target="#newRoleModal"><i class="fa fa-plus"> Assign New Role</i></button>
                                    @endif
                                @endcan
                            </div>
                        </div>

                    </div>
                    <div class="card-body" id="">
                        <table style="width:100%" id="" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                            <thead style="background-color: #80bdff">
                            <tr>
                                <th>sl</th>
                                <th>Role Name</th>
                                <th>Action(s)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php $sl=0; @endphp
                            @foreach($allRoles as $index=>$singleRole)
                                @if(in_array($singleRole->id, $myRoleIds))
                                    @php $sl++; @endphp
                                    <tr id="roletr{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}">
                                        <td>{{$sl}}</td>
                                        <td>{{$singleRole->name}}</td>
                                        <td>
                                            @can('roles-permission-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <i class="fa fa-trash" style="color: red" onclick="unAssignedRole('role','{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}','{{$singleRole->name}}')"></i>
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

                <div class="card" style="width: 100%!important;height: auto!important;">
                    <div class="card-header" style="background-color: #01b2d2">
                        <div class="row">
                            <div class="col-md-6">
                                <span>Lock Permission(s)</span>
                            </div>
                            <div class="col-md-6" align="right">
                                @can('roles-permission-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button class=" btn-info" data-toggle="modal" data-target="#blockPermissionModal"><i class="fa fa-plus"> Lock Permission</i></button>
                                    @endif
                                @endcan
                            </div>
                        </div>

                    </div>
                    <div class="card-body" id="">
                        <table style="width:100%" id="" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                            <thead style="background-color: #80bdff">
                            <tr>
                                <th>sl</th>
                                <th>Permission Name</th>
                                <th>Action(s)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php $sl=0; @endphp
                            @foreach($myBlockPermissions as $index=>$singlePermission)
                                @php $sl++; @endphp
                                <tr id="blockPermissiontr{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->permission_id)}}">
                                    <td>{{$sl}}</td>
                                    <td>{{$singlePermission->permission_name}}</td>
                                    <td>
                                        @can('roles-permissions-write')
                                            @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <i class="fa fa-trash" style="color: red" onclick="unBlockPermission('{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->permission_id)}}')"></i>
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
            <div class="col-md-6 col-sm-6">
                <div class="card" style="width: 100%!important;height: auto!important;">
                    <div class="card-header" style="background-color: #01b2d2">
                        <div class="row">
                            <div class="col-md-6">
                                <span>Permission(s)</span>
                            </div>
                            <div class="col-md-6" align="right">
                                @can('roles-permission-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button class=" btn-info" data-toggle="modal" data-target="#newPermissionModal"><i class="fa fa-plus"> Assign New Permission</i></button>
                                    @endif
                                @endcan
                            </div>
                        </div>

                    </div>
                    <div class="card-body" id="">
                        <table style="width:100%" id="" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                            <thead style="background-color: #80bdff">
                            <tr>
                                <th>sl</th>
                                <th>Permission Name</th>
                                <th>Action(s)</th>
                            </tr>
                            </thead>
                            <tbody>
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
                                                    <i class="fa fa-trash" style="color: red" onclick="unAssignedRole('permission','{{\Vinkla\Hashids\Facades\Hashids::encode($singlePermission->id)}}','{{$singlePermission->name}}')"></i>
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
        </div>
        <div class="row">
            <div class="col-md-6 col-sm-6">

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
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Assign Role(s)</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="roles">Role(s)</label>
                                        <select name="roles[]" id="" class="select2" multiple>
                                            @foreach($allRoles as $singleRole)
                                                @if(!in_array($singleRole->id, $myRoleIds))
                                                    <option value="{{$singleRole->name}}">{{$singleRole->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" value="{{$type}}" name="type">
                                    <input type="hidden" value="{{$type_id}}" name="type_id">
                                    <input type="hidden" value="role" name="assess_type">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Assign Permission(s)</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="roles">Permission(s)</label>
                                        <select name="permissions[]" id="" class="select2" multiple>
                                            @foreach($allPermissions as $singlePermission)
                                                @if((!in_array($singlePermission->id, $myPermissionIds))&&(!in_array($singlePermission->id, $myAllPermissionIds)))
                                                    <option value="{{$singlePermission->name}}">{{$singlePermission->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" value="{{$type}}" name="type">
                                    <input type="hidden" value="{{$type_id}}" name="type_id">
                                    <input type="hidden" value="permission" name="assess_type">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Block Permission Modal -->
                <div class="modal fade" id="blockPermissionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('block-permissions')}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Block Permission(s)</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="roles">Permission(s)</label>
                                        <select name="permissions[]" id="" class="select2" multiple>
                                            @foreach($allPermissions as $singlePermission)
                                                @if((in_array($singlePermission->id, $myAllPermissionIds))&&(!in_array($singlePermission->id, $myBlockPermissionIds)))
                                                    <option value="{{$singlePermission->id}}">{{$singlePermission->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" value="{{$type}}" name="type">
                                    <input type="hidden" value="{{$type_id}}" name="type_id">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            @endif
        @endcan

   </div>

@endsection
@section('custom-script')
   <script>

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
       })

   </script>
@endsection
