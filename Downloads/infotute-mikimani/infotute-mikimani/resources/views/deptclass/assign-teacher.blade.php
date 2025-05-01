@extends('layouts_new.master')
@section('title')
   Assign User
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
                            <a href="javascript:void(0);" class="h3 author-name">Assign User</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#"> Teacher</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Assign Teacher</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAssign">
                        <i class="fs-6" data-feather="plus"></i>
                        <div class="d-inline pt-1">Assign Teacher</div>
                    </button>

                    <div class="table-responsive mt-30">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <!-- editable_table -->
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th>Sl</th>
                                <th>Unique Id</th>
                                <th>Teacher Name</th>
                               {{-- <th>Action</th>--}}
                            </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @php $sl=0; @endphp
                            @foreach($dynamicUser as $key=>$user)
                                @php $sl++; @endphp
                                <tr>
                                    <td>{{ $sl }}</td>
                                    <td>
                                        @php $unique_id = \App\Services\MyHelper::singleUserDetail($user->id,'teacher') @endphp
                                        {{$unique_id['id_no']}}
                                    </td>
                                    <td>
                                        @php $users = \App\Services\MyHelper::getUserDetail('teacher',$user->id) @endphp
                                        {{$users}}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalAssign" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form style="" method="post" action="{{route('save-assign-teacher')}}">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Assign User</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Assign</label>
                                    <span style="color: #ff0000">*</span>
                                    <select class="form-control select2" name="teachers[]" id="teacher" style="width: 100%" multiple>
                                        @foreach($allTeachers as $tea)
                                            @if((!in_array($tea['id'], $myPermissionIds)))
                                        <option value="{{$tea['id']}}">{{$tea['first_name']}} {{$tea['last_name']}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input class="form-check-input" type="checkbox" value="" id="checkbox">
                                    <label class="form-check-label text-success" for="checkbox">Select All</label>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" name="dept_id" value="{{$DeptId}}">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
<script>
    $("#teacher").select2();
    $(document).ready(function() {
        $("#checkbox").click(function(){
            if($("#checkbox").is(':checked') ){ //select all
                $("#teacher").find('option').prop("selected",true);
                $("#teacher").trigger('change');
            } else { //deselect all
                $("#teacher").find('option').prop("selected",false);
                $("#teacher").trigger('change');
            }
        });
    });
</script>
@endsection
