@extends('layouts_new.master')
@section('title')
    Roles & Permissions
@endsection
@section('custom-css')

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
                            <a href="javascript:void(0);" class="h3 author-name">Roles & Permission</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Role & Permission</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Role & Permission</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card" style="width: 100%!important;">
                        <div class="box-header without-border mt-0">
                            <div class="col-md-12" style="float: right">
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newRoleModal">
                                                <i class="fs-6" data-feather="plus"></i>
                                                <div class="d-inline pt-1">Add New Role</div>
                                            </button>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        <div class="table-responsive" id="rolespermissions">
                            <table id="" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Role Name</th>
                                    <th>Permission(s)</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @foreach($allRoles as $index=>$singleRole)
                                    <tr id="roletr{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}">
                                        <td>{{++$index}}</td>
                                        <td>
                                            <span>{{$singleRole->name}}</span>
                                            <span><i class="ti-pencil-alt" data-bs-toggle="modal" data-bs-target="#displayModelRoleName" data-rolename="{{$singleRole->name}}" data-roleid="{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}" onclick="updateRoleName('{{$singleRole->name}}','{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}')"></i></span>
                                        </td>
                                        <td>
                                            <a class="tooltip-toggle" data-tooltip="Display"><i class="glyphicon glyphicon-info-sign" style="color: #0b7ec4;font-size: 16px" data-bs-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleRole->id)}}')" data-bs-target="#displayModel"></i></a>&nbsp;
                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="tooltip-toggle" data-tooltip="Assign"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleRole->id)}}')" data-bs-target="#editModal"></i></a>&nbsp;
                                                @endif
                                            @endcan

                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    @if(!in_array($singleRole->id, $role_ids))
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: red;font-size: 16px;margin-left: 1%" onclick="deleteRole('{{\Vinkla\Hashids\Facades\Hashids::encode($singleRole->id)}}')"></i></a>
                                                    @endif
                                                @endif
                                            @endcan
{{--                                            <a><i class="glyphicon glyphicon-eye-open" style="color: #bd22bd" data-bs-toggle="modal"  data-bs-target="#Modal"></i></a>&nbsp;--}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            {{--display modal--}}
                            <div class="modal fade" id="displayModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">My Permission(s)</h5>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{--<div class="vscroll h-250">--}}
                                            <div class="row">
                                                <template v-for="(singlePer,index) in allPermissions">
                                                    <template v-if="myPermissions.includes(singlePer.id)">
                                                        <div class="col-md-4">
                                                            <i class="fa fa-check-circle" aria-hidden="true" style="color: green"></i>
                                                            <span style="cursor: pointer">@{{ singlePer.name }}</span>
                                                        </div>
                                                    </template>
                                                </template>
                                            </div>
                                            {{--</div>--}}
                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--                            display role name--}}
                            <div class="modal fade" id="displayModelRoleName" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <form action="{{route('update-role')}}" method="post">
                                            @method('PATCH')
                                            @csrf
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Role Name</h5>
                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="">Role Name</label>
                                                    <input type="text" name="role_name" class="form-control" id="role_name_update">
                                                </div>
                                            </div>
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <div class="modal-footer">
                                                    <input type="hidden" name="role_id" id="role_id_update" value="">
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @can('roles-permissions-write')
                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    {{--edit modal--}}
                                    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <h5 class="modal-title col-12" id="exampleModalLabel" style="color: black">Assign Permission(s)</h5>
                                                        </div>
                                                        <div class="col-md-4">
                                                           {{-- <input class="form-control" type="text" id="search_permission1" onkeyup="search()" placeholder="Search" aria-label="Search" style="width: 150px; margin-left: 80%">--}}
                                                            <input class="form-control" type='text' id='search' placeholder='Search' style="width: 150px; margin-left: 80%">
                                                            {{--<input id="myInput" type="text" placeholder="Search..">--}}
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div {{--id="search_permission"--}}>
                                                        <template v-for="(singleMod,indexM) in allModules">
                                                            <div {{--id="myTable"--}} class="row search" {{--class="row search_permission2"--}}>
                                                                <template>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <p style="font-size: medium;font-weight: bolder">@{{ singleMod.module }}</p>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <p style="font-size: medium;font-weight: bolder;opacity: 0.0;">@{{ singleMod.module.toLowerCase() }}</p>
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                                {{--<div class="col-md-4 search_permission2">
                                                                    aaa
                                                                </div>
                                                                <div class="col-md-4 search_permission2">
                                                                    bbb
                                                                </div>--}}
                                                                <template v-for="(singlePer,index) in allPermissions">
                                                                    <div class="col-md-4 search_permission2" v-if="singlePer.module==singleMod.module">
                                                                        <template v-if="myPermissions.includes(singlePer.id)">
                                                                            <input :id="singlePer.id" type="checkbox" :checked="1" @click="updatePermission(singlePer.id)">
                                                                            <label :for="singlePer.id" style="cursor: pointer;padding-right: 2%">@{{ singlePer.name }}</label>
                                                                        </template>
                                                                        <template v-else>
                                                                            <input :id="singlePer.id" type="checkbox" @click="updatePermission(singlePer.id)">
                                                                            <label :for="singlePer.id" style="cursor: pointer;padding-right: 2%">@{{ singlePer.name }}</label>
                                                                        </template>
                                                                    </div>
                                                                    {{--<div class="col-md-4 search_permission2" v-else>
                                                                        <p>aa</p>
                                                                    </div>--}}
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endcan

                        </div>
                    </div>
                </div>
            </div>

            @can('roles-permissions-write')
            @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <!-- Modal -->
                    <div class="modal fade" id="newRoleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{route('save-roles')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Role</h5>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="roleName">Name</label>
                                            <input type="text" class="form-control" name="roleName" id="roleName" aria-describedby="emailHelp" placeholder="Role Name">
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
            @endif
        @endcan

            {{--<div class="modal fade" id="Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Role & Permission(s)</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-5">
                                    <h5>Academic</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Academic Session</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Assessment</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Asset</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Attendance</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">assign</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Badges</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">assign</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Cafeteria</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Certificate</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">assign</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Class</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Class Schedule</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Complain</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Department</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Email</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Enquiry</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Event</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Exam</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Finance</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">Dashboard</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Grade Book</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Grade Setup</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Gradings</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Graduation</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Hostel</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>ID Card</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Import-Export</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Library</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>LMS</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Messaging</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Notice</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Parent</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Postal</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Pre-admission-applications</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Pre-admission-dynamic-form</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Promotion</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Report</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Role Permissions</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>School Structure</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Section</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>SMS</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Staff-detail</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Staff</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Student-activity</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Student-applications</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Student-details</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Student-dynamic-form</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Student-health-record</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Subject</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Teacher-details</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Teacher-health-record</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Teacher</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Training-placement</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Transcript</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Transport</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Users</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">delete</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-5">
                                    <h5>Visitor</h5>
                                </div>
                                <div class="col-7">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">read</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                        <label class="form-check-label text-success" for="inlineCheckbox1">write</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>--}}

        </div>
    </div>

@endsection
@section('custom-script')
    <script>
       /* function search() {
            var input = document.getElementById("search_permission1");
            var filter = input.value.toLowerCase();
            var nodes = document.getElementsByClassName('search_permission2');

            for (i = 0; i < nodes.length; i++) {
                if (nodes[i].innerText.toLowerCase().includes(filter)) {
                    nodes[i].style.display = "block";
                } else {
                    nodes[i].style.display = "none";
                }
            }
        }*/

        $(document).ready(function(){
            $('#search').keyup(function(){

                // Search text
                var text = $(this).val();

                // Hide all content class element
                $('.search').hide();

                // Search and show
                $('.search:contains("'+text+'")').show();
                /*$(".search div").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(text) > -1)
                });*/
            });
        });

        /*$(document).ready(function(){
            $("#myInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#myTable div").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });*/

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

        function updateRoleName(rolename,roleid){
            /*let role_name   =   $(this).data('rolename');
            let role_id   =   $(this).data('roleid');*/
            console.log(roleid,rolename);
            $('#role_id_update').val(roleid);
            $('#role_name_update').val(rolename);
        }

        let rpApp   =   new Vue({
            el   :   '#rolespermissions',
            data : {
                myPermissions   :   [],
                allPermissions  :   [],
                role_id         :   "",
                allModules      :   [],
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
                            rpApp.allModules  =   response.data.allModules;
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
