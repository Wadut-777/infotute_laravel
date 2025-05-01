@extends('layouts.UI.master')
@section('main-content')
    <div class="content-area" style="overflow:auto">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Account</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Account</li>
                </ol>

            </div>
            <div class="card" style="margin-top: 1%">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <span style="color: black;font-size: 20px;">All Account(s)</span>
                        </div>
                        <div class="col-md-6" align="right">
                            @can('finance-write')
                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#newAccountModal">Add New<i class="fas fa-plus mg-l-10"></i></button>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered data-table display text-nowrap w-100" style="width:100%!important;">
                            <thead class="thead-dark">
                            <tr>
                                <td>sl</td>
                                <td>Account Name</td>
                                <td>Account No</td>
                                <td>Actions</td>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allAccounts as $index=>$singleAccount)
                                <tr id="acc{{Hashids::encode($singleAccount->id)}}">
                                    <td>{{$index+1}}</td>
                                    <td>{{$singleAccount->account_name}}</td>
                                    <td>{{$singleAccount->account_number}}</td>
                                    <td>
                                        <i class="fa fa-info-circle" style="color: blue;" data-toggle="modal" data-target="#viewAccountModal{{Hashids::encode($singleAccount->id)}}"></i>
                                        @can('finance-write')
                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    |
                                                    <i class="fa fa-edit" style="color: blue;" data-toggle="modal" data-target="#updateAccountModal{{Hashids::encode($singleAccount->id)}}"></i> |
                                                    <i class="fa fa-trash deleteFinanceAccount" style="color: red;" data-content="{{Hashids::encode($singleAccount->id)}}"></i>
                                                @endif
                                            @endif
                                        @endcan

                                    <!-- view Modal -->
                                        <div class="modal fade" id="viewAccountModal{{Hashids::encode($singleAccount->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Account Detail</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label class="col-form-label">Account Name:</label>
                                                            <span class="form-control">{{$singleAccount->account_name}}</span>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label">Account Number:</label>
                                                            <span class="form-control">{{$singleAccount->account_number}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @can('finance-write')
                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <!-- update Modal -->
                                                <div class="modal fade" id="updateAccountModal{{Hashids::encode($singleAccount->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Update Account</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form method="post" action="{{route('update-account')}}">
                                                                <div class="modal-body">
                                                                    @method('PUT')
                                                                    @csrf
                                                                    <div class="form-group">
                                                                        <label for="account_name{{Hashids::encode($singleAccount->id)}}" class="col-form-label">Account Name:</label>
                                                                        <input type="text" class="form-control" id="account_name{{Hashids::encode($singleAccount->id)}}" name="account_name" value="{{$singleAccount->account_name}}">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="account_number{{Hashids::encode($singleAccount->id)}}" class="col-form-label">Account Number:</label>
                                                                        <input type="text" class="form-control" id="account_number{{Hashids::encode($singleAccount->id)}}" name="account_number" value="{{$singleAccount->account_number}}">
                                                                    </div>

                                                                </div>
                                                                <div class="modal-footer">
                                                                    <input type="hidden" name="accountId" value="{{Hashids::encode($singleAccount->id)}}">
                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endcan
                                        @endcan

                                    </td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            @can('finance-write')
            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <!-- save Modal -->
                    <div class="modal fade" id="newAccountModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">New Account</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" action="{{route('save-account')}}">
                                    <div class="modal-body">

                                        @csrf
                                        <div class="form-group">
                                            <label for="account_name" class="col-form-label">Account Name:</label>
                                            <input type="text" class="form-control" id="account_name" name="account_name">
                                        </div>
                                        <div class="form-group">
                                            <label for="account_number" class="col-form-label">Account Number:</label>
                                            <input type="text" class="form-control" id="account_number" name="account_number">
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
    </div>
@endsection
@section('custom-script')
    <script>
        $(document).ready(function () {
            $('.deleteFinanceAccount').click(function () {
                var accId  =  $(this).attr('data-content');
                console.log(accId);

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
                                url      : "{{route('delete-finance-account')}}",
                                dataType : "json",
                                data: {
                                    accountId :  accId,
                                    "_token"  :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        swal("Deleted!", "Account has been deleted.", "success");
                                        $('#acc'+accId).remove();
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
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }


        });
    </script>
@endsection
