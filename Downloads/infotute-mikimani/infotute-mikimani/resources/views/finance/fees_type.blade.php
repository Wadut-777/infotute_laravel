@extends('layouts.UI.master')
@section('custom-style')
    <style>
        #myInput {
            box-sizing: border-box;
            background-image: url('');
            background-position: 14px 12px;
            background-repeat: no-repeat;
            font-size: 16px;
            padding: 14px 20px 12px 45px;
            border: none;
            border-bottom: 1px solid #ddd;
        }

        #myInput:focus {
            outline: 3px solid #ddd;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            position: absolute;
            background-color: #f6f6f6;
            min-width: 230px;
            overflow: auto;
            border: 1px solid #ddd;
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown a:hover {
            background-color: #ddd;
        }

        .show {
            display: block;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">All Fees Type(s)</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fee Type</li>
                </ol>
            </div>

            <div class="card">
                <div class="card-header" id="newAccountModal1">
                    <div class="row">
                        <div class="col-md-6">
                            <span style="color: black;font-size: 20px;">All Fees Type(s)</span>
                        </div>

                        <div class="col-md-6" align="right">
                            @can('finance-write')
                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#newFeesTypeModal">Add Fees Type<i
                                            class="fas fa-plus mg-l-10"></i></button>
                                @endif
                            @endcan
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered data-table display text-nowrap w-100" style="width:100%">
                            <thead class="thead-dark">
                            <tr>
                                <td>sl</td>
                                <td>Name</td>
                                <td>Description</td>
                                <td>Actions</td>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allFeesType as $index=>$singleFeesType)
                                <tr id="acc{{Hashids::encode($singleFeesType->id)}}">
                                    <td>{{$index+1}}</td>
                                    <td>{{$singleFeesType->fees_type}}</td>
                                    <td>{{$singleFeesType->status}}</td>
                                    <td>
                                        @can('finance-write')
                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <i class="fa fa-edit" style="color: blue;" data-toggle="modal"
                                                   data-target="#editFeesTypeModal{{Hashids::encode($singleFeesType->id)}}"></i> |

                                                <i class="fa fa-trash deleteFeesType" style="color: red;"
                                                   data-content="{{Hashids::encode($singleFeesType->id)}}"></i>

                                                <!-- update Modal -->
                                                <div class="modal fade" id="editFeesTypeModal{{Hashids::encode($singleFeesType->id)}}" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <form action="{{route('update-fees-type')}}" method="post">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Update Fees Type</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label for="fees_type">Name</label>
                                                                        <input type="text" class="form-control" name="fees_type" id="fees_type" value="{{$singleFeesType->fees_type}}" placeholder="Fees Type Name">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <input type="hidden" name="feesTypeId" value="{{Hashids::encode($singleFeesType->id)}}">
                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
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
        @can('finance-write')
            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <!-- Modal -->
                    <div class="modal fade" id="newFeesTypeModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <form action="{{route('save-fees-type')}}" method="post">
                            @csrf
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">New Fees Type</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="fees_type">Name</label>
                                            <input type="text" class="form-control" name="fees_type" id="fees_type" placeholder="Fees Type Name">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            @endcan

        </div>
    </div>
@endsection
@section('custom-script')
    <script>

        $(document).ready(function () {

            $('.deleteFeesType').click(function () {
                var feesType  =  $(this).attr('data-content');
                console.log(feesType);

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
                                url      : "{{route('delete-fees-type')}}",
                                dataType : "json",
                                data: {
                                    feesTypeId :  feesType,
                                    "_token"   :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        swal("Deleted!", "Fees Type has been deleted.", "success");
                                        $('#acc'+feesType).remove();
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
            catch (err) {
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }

        });
    </script>
@endsection
