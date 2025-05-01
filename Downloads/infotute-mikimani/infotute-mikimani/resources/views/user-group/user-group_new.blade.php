@extends('layouts_new.master')
@section('title')
    Group Users
@endsection
@section('custom-style')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .card-body{
            padding-top: 0.5rem;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/user Group.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Group Users</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Users</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Group</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                    <div class="box-header">
                        <div class="row">
                            <div class="col-6">
                                <h4>Group</h4>
                            </div>
                            <div align="right" class="col-6">
                                <span id="showNewAttendanceStatus" class="btn btn-primary btn-sm ml-2" data-bs-toggle="modal" data-bs-target="#newGroupModal">+ new group</span>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="allStatus" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Group</th>
                                    <th>Members</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl=0; @endphp
                                @foreach($allGroups as $group)
                                    <tr id="group_id{{Hashids::encode($group->id)}}">
                                        <td>{{++$sl}}</td>
                                        <td>{{$group->title}}</td>
                                        <td>
                                            @foreach($group->users as $user)
                                                <span style="display: block">{{$user->name}} {{$user->unique_id}} {{$user->type}}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            <i class="fa fa-trash deletegroup" style="color: #FF0000;" data-group="{{Hashids::encode($group->id)}}"></i>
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

        <!-- New user group Modal -->
        <div class="modal fade" id="newGroupModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <form action="{{route('save-new-user-group')}}" method="post">
                        @csrf
                        <div class="modal-header bg-primary-light">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New group</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">Group Name</label>
                                        <input type="text" name="group_name" id="status" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="text-success form-label">User UniqueId</label>
                                        <input type="text" name="unique_ids" id="status_short_code"  class="form-control" required>
                                        <span style="color: red;font-size: small">eg: 1111,2222,3333</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="submit" id="saveStatus" value="Save" class="btn btn-primary">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')

    <script>

        $(function () {
            $('#allStatus').on('click','.deletegroup',function () {
            // $('#allStatus .deletegroup').click(function () {
                let group_id  =  $(this).attr('data-group');
                console.log(group_id);

                Swal.fire({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                }).then((result) => {
                    if (result.isConfirmed) {
                            $.ajax({
                                method   : "DELETE",
                                url      : "{{route('delete-user-group')}}",
                                dataType : "json",
                                data: {
                                    group_id :  group_id,
                                    "_token"  :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        Swal.fire("Deleted!", "Group has been deleted.", "success");
                                        $('#group_id'+group_id).remove();
                                    }
                                    else if (response.status==="fail"){
                                        Swal.fire("Error", response.message+" :)", "error");
                                    }
                                },
                                error: function () {
                                    Swal.fire("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            Swal.fire("Cancelled", "Your data is safe :)", "error");
                        }
                    });
            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0,1, -1], // column or columns numbers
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
