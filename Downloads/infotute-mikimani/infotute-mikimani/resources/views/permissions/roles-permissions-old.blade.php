@extends('layouts.UI.master')
@section('title')
    Role's Permissions
@endsection
@section('main-content')
    <style>
    </style>
    <div class="container">
        @include('layouts.messages')
        <div class="card" style="width: 100%!important;">
            <div class="card-header" style="background-color: #01b2d2">
                <div class="row">
                    <div class="col-md-6">
                        <span>Roles & Permission</span>
                    </div>
                    <div class="col-md-6" align="right">
                        @can('roles-permissions-write')
                            @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <button class=" btn-info" data-toggle="modal" data-target="#newRoleModal"><i class="fa fa-plus"> New Role</i></button>
                            @endif
                        @endcan
                    </div>
                </div>

            </div>
            <div class="card-body" id="rolespermissions">
                <table style="width:100%" id="" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                    <thead style="background-color: #80bdff">
                    <tr>
                        <th>sl</th>
                        <th>Role Name</th>
                        <th>Permission(s)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($allRoles as $index=>$singleRole)
                        <tr id="roletr{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}">
                            <td>{{++$index}}</td>
                            <td>{{$singleRole->name}}</td>
                            <td>
                                {{--<div class="row">
                                    <div class="col-md-1">--}}
                                        <i class="fa fa-info-circle" style="color: #0000ff" data-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleRole->id)}}')" data-target="#displayModel"></i>
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-edit" style="color: #0000ff;margin-left: 1%" data-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleRole->id)}}')" data-target="#editModal"></i>
                                    @endif
                                @endcan
                                    {{--</div>
                                    <div class="col-md-1">--}}
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        @if(!in_array($singleRole->id, $role_ids))
                                            <i class="fa fa-trash" style="color: red;margin-left: 1%" onclick="deleteRole('{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}')"></i>
                                        @endif
                                    @endif
                                @endcan
                                    {{--</div>
                                </div>--}}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                {{--display modal--}}
                <div class="modal fade" id="displayModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">My Permission(s)</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <span v-for="(singlePer,index) in allPermissions">
                                    <span v-if="myPermissions.includes(singlePer.id)">
                                        <span style="cursor: pointer;padding-right: 2%">@{{ singlePer.name }}     </span>
                                    </span>
                                </span>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                @can('roles-permissions-write')
                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        {{--edit modal--}}
                        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Assign Permission(s)</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        {{--<div class="row">--}}

                                        <span v-for="(singlePer,index) in allPermissions">
                                   <span v-if="myPermissions.includes(singlePer.id)">
                                        <input :id="singlePer.id" type="checkbox" :checked="1" @click="updatePermission(singlePer.id)">
                                        <label :for="singlePer.id" style="cursor: pointer;padding-right: 2%">@{{ singlePer.name }}</label>
                                   </span>
                                   <span v-else>
                                        <input :id="singlePer.id" type="checkbox" @click="updatePermission(singlePer.id)">
                                        <label :for="singlePer.id" style="cursor: pointer;padding-right: 2%">@{{ singlePer.name }}</label>
                                   </span>
                                </span>

                                        {{--<div class="col-md-3">
                                        </div>--}}
                                        {{--</div>--}}

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan

            </div>
        </div>

        @can('roles-permissions-write')
            @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
            <!-- Modal -->
                <div class="modal fade" id="newRoleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('save-roles')}}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">New Role</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="roleName">Name</label>
                                        <input type="text" class="form-control" name="roleName" id="roleName" aria-describedby="emailHelp" placeholder="Role Name">
                                    </div>
                                </div>
                                <div class="modal-footer">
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

        function deleteRole(roleId) {
            var r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-role')}}",
                    dataType : "json",
                    data: {
                        role_id     :   roleId,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            console.log("Role deleted successfully");
                            $('#roletr' + roleId).remove();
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


        let rpApp   =   new Vue({
            el   :   '#rolespermissions',
            data : {
                myPermissions   :   [],
                allPermissions  :   [],
                role_id         :   ""
            },
            methods:{
                updatePermission(perId){
                    console.log(perId);
                    axios({
                        method   : 'post',
                        url      : '{{route('assign-role-permissions')}}',
                        data   : {
                            role_id         :   this.role_id,
                            permission_id   :   perId
                        },
                    })
                        .then(function (response) {
                            rpApp.myPermissions  =   response.data.myPermissions;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                },

                retrieveFeesDetail(roleId){
                    console.log(roleId);
                    this.role_id    =   roleId;
                    let r_id  =   roleId;
                    axios({
                        method   : 'get',
                        url      : '{{route('get-my-permissions')}}',
                        params   : {
                            role_id    :   r_id,
                        },
                    })
                        .then(function (response) {
                            rpApp.myPermissions  =   response.data.myPermissions;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                }
            },
            computed:{

            },
            mounted:function(){
                axios({
                    method   : 'get',
                    url      : '{{route('get-all-permissions')}}',
                })
                    .then(function (response) {
                        rpApp.allPermissions  =   response.data.allPermissions;
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        });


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
