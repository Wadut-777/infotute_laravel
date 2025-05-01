@extends('layouts.UI.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')

    <style>

        .happyReza
        {
            color: green;
        }
        .angryReza
        {
            color: red;
        }

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
            margin-top: 14%;
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }
        .text-nowrap {
            white-space: none!important;
        }

        /*table {*/
        /*    table-layout:fixed;!important;*/
        /*}*/

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Library Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Manage Author</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Author List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12" align="right" style="padding-bottom: 10px">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addAuthor">Add Author</button>
                                                </div>
                                            </div>
                                            @if($authors->isEmpty())
                                                <hr>
                                                There is no Author !
                                            @else
                                                <div class="table-responsive">
                                                    <table id="myTable" class="table table-bordered table-striped display w-100 data-table">
                                                        <thead style="text-align: center">
                                                        <tr>
                                                            <th class="wd-15p">Sl No.</th>
                                                            <th class="wd-15p">Author Name</th>
                                                            <th class="wd-15p">Author Code</th>
                                                            <th class="wd-15p" >Details</th>
                                                            <th class="wd-15p">Status</th>
                                                            <th class="wd-15p">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($authors as $author)
                                                            <tr id="author{{$author->id}}" style="text-align: center">
                                                                <td>{{ $loop->iteration }}</td>
                                                                <td id="aName{{$author->id}}">{{$author->a_name}}</td>
                                                                <td id="aCode{{$author->id}}">{{$author->a_code}}</td>
                                                                <td id="aDetails{{$author->id}}" style="word-wrap:break-word;">{{$author->details}}</td>
{{--                                                                <td id="aStatus{{$author->id}}" style="display: none">{{$author->status}}</td>--}}
                                                                <td>
                                                                    @if($author->status === 'active')
                                                                        <i class="fa fa-circle happyReza" ></i>&nbsp;
                                                                        Active
                                                                    @else
                                                                        <i class="fa fa-circle angryReza" ></i>&nbsp;
                                                                        Inactive
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a class="tooltip--triangle" data-tooltip="edit" data-toggle="modal" onclick="author({{$author->id}})" data-target="#editAuthor">
                                                                        <i class="fa fa-edit" style="color: dodgerblue"></i>

                                                                    </a>&emsp;
                                                                    <a class="tooltip--triangle" data-tooltip="delete" data-toggle="modal" onclick="deleteAuthor({{$author->id}})" data-target="#deleteAuthor">
                                                                        <i class="fa fa-trash" style="color: red"></i>

                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--add author-->
    <div id="addAuthor" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add Author</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save-author-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Author Name</label>
                                <input type="text" class="form-control" id="auth" name="authorName" placeholder="Enter Author Name" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Details</label>
                                <textarea class="form-control" id="authDetails" name="details" placeholder="Enter Author Details"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!--edit author-->
    <div id="editAuthor" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add Author</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('edit-author-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="authorId" id="authId" >

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Author Name</label>
                                <input type="text" class="form-control" id="authEdit" name="authorName" placeholder="Enter Author Name" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Details</label>
                                <textarea class="form-control" id="mDetailEdit" name="authorDetails" placeholder="Enter Author Details"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-control-label">Status</label>
                                <select class="form-control" id="statusEdit" name="status" >
                                    <option  value="" selected></option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Update</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>



@endsection

@section('custom-script')

    <script>

        function author(aId)
        {
            axios({
                method: 'get',
                url: "{{route('author-details')}}",
                params: {
                    id: aId,
                },
            })
                .then(function (response) {

                    $("#authId").val(aId);
                    $("#mDetailEdit").val(response.data.author.details);
                    $("#authEdit").val(response.data.author.a_name);
                    $("#statusEdit").val(response.data.author.status);
                    $('#editAuthor').modal('show');

                })
                .catch(function (error) {

                })
        }

        function deleteAuthor(aId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Author! you will not be able to recover this action",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "post",
                        url      : "{{route('delete-author-post')}}",
                        dataType : "json",
                        data: {
                            authorId     :   aId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#author' + aId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Author Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Books assigned with Author, You cannot delete Author',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            })
        }


        $(document).ready(function () {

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
                        },
                            { width: '3%', targets: 0 },
                            { width: '8%', targets: 1 },
                            { width: '5%', targets: 2 },
                            { width: '15%', targets: 3 },
                            { width: '3%', targets: 4 },
                            { width: '5%', targets: 5 },
                        ],

                    });
                }
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });



    </script>
@endsection
