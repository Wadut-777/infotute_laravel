@extends('layouts_new.master')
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
          /*  margin-top: 14%; */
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Library Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Author</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        @include('library.library_book_topbar')
                        <div class="box-body">
                            <div class="row">
                                <h5>Author List</h5>
                                <div class="col-12" align="right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAuthor" style="margin-right: 2%">
                                        <i class="fs-6" data-feather="plus"></i>
                                        <div class="d-inline pt-1">Add Author</div>
                                    </button>
                                </div>
                            </div>
                            @if($authors->isEmpty())
                                <hr>
                                There is no Author !
                            @else
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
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
{{--                            <td id="aStatus{{$author->id}}" style="display: none">{{$author->status}}</td>--}}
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
                                                    <a class="tooltip-toggle" data-tooltip="edit" data-bs-toggle="modal" onclick="author({{$author->id}})" data-bs-target="#editAuthor">
                                                        <i class="ti-pencil" style="color: #bd22bd"></i>
                                                    </a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="delete" data-bs-toggle="modal" onclick="deleteAuthor({{$author->id}})" data-bs-target="#deleteAuthor">
                                                        <i class="glyphicon glyphicon-trash" style="color: red"></i>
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

    <!--add author-->
    <div id="addAuthor" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Add Author</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('save-author-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Author Name</label>
                                <input type="text" class="form-control" id="auth" name="authorName" placeholder="Enter Author Name" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Details</label>
                                <textarea class="form-control" id="authDetails" name="details" placeholder="Enter Author Details"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--edit author-->
    <div id="editAuthor" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Add Author</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('edit-author-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="authorId" id="authId" >

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Author Name</label>
                                <input type="text" class="form-control" id="authEdit" name="authorName" placeholder="Enter Author Name" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Details</label>
                                <textarea class="form-control" id="mDetailEdit" name="authorDetails" placeholder="Enter Author Details"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Status</label>
                                <select class="form-control" id="statusEdit" name="status" >
                                    <option  value="" selected></option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



@endsection

@section('custom-script')

    <script>
        $(function () {
            $('#manage_book').removeClass("active show");
            $('#manage_author').addClass("active show");
        })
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
