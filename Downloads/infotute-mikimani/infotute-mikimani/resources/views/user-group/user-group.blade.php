@extends('layouts.UI.master')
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
        <div class="page-header">
            <h4 class="page-title">Group Users</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Users</a></li>
                <li class="breadcrumb-item active" aria-current="page">Group</li>
            </ol>

        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="card-title">Group</h3>
                            </div>
                            <div class="col-md-6" align="right">
                                <span id="showNewAttendanceStatus" class="btn btn-secondary btn-sm ml-2" data-toggle="modal" data-target="#newGroupModal">+ new group</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table id="allStatus" width="100%" class="table card-table table-vcenter text-nowrap data-table">
                                <thead>
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>Group</th>
                                    <th>Members</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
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
                <div class="modal-content">
                    <form action="{{route('save-new-user-group')}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">New group</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="form-control-label">Group Name</label>
                                        <input type="text" name="group_name" id="status" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="recipient-name" class="form-control-label">User UniqueId</label>
                                        <input type="text" name="unique_ids" id="status_short_code"  class="form-control" required>
                                        <span style="color: red;font-size: small">eg: 1111,2222,3333</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" id="saveStatus" value="Save" class="btn btn-success">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

            $('.deletegroup').click(function () {
                let group_id  =  $(this).attr('data-group');
                console.log(group_id);

                swal({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                    },
                    function(isConfirm) {
                        if (isConfirm) {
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
                                        swal("Deleted!", "Group has been deleted.", "success");
                                        $('#group_id'+group_id).remove();
                                    }
                                    else if (response.status==="fail"){
                                        swal("Error", response.message+" :)", "error");
                                    }
                                },
                                error: function () {
                                    swal("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            swal("Cancelled", "Your data is safe :)", "error");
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
