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
                    <li class="breadcrumb-item active" aria-current="page">Manage Category</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Book Category List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12" align="right" style="padding-bottom: 10px">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addCategory">Add Book Category</button>
                                                </div>
                                            </div>
                                            @if($bookCat->isEmpty())
                                                <hr>
                                                There is no book category !
                                            @else
                                                <div class="table-responsive">
                                                    <table id="myTable" class="table table-bordered table-striped display w-100 data-table">
                                                        <thead style="text-align: center">
                                                        <tr>
                                                            <th class="wd-15p">Sl No.</th>
                                                            <th class="wd-15p">Category Name</th>
                                                            <th class="wd-15p" >Details</th>
                                                            <th class="wd-15p" >Category Status</th>
                                                            <th class="wd-15p">Status</th>
                                                            <th class="wd-15p">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($bookCat as $billi)
                                                            <tr id="category{{$billi->id}}" align="center">

                                                                <td>{{ $loop->iteration }}</td>
                                                                <td id="cName{{ Hashids::encode($billi->id) }}">{{$billi->book_cat_name}}</td>
                                                                {{--<td id="cType{{ Hashids::encode($billi->id) }}">{{$billi->book_cat_type}}</td>--}}
                                                                <td id="cDetails{{ Hashids::encode($billi->id) }}">{{$billi->book_cat_details}}</td>
                                                                <td id="catStatus{{ Hashids::encode($billi->id) }}" data-info="{{ $billi->book_cat_status }}">
                                                                    @if($billi->book_cat_status == 'draft')
                                                                        <i class="fa fa-spinner fa-pulse" ></i>&nbsp;
                                                                        Draft
                                                                    @else
                                                                        <i class="fa fa-check-square-o" ></i>&nbsp;
                                                                        Finalized
                                                                    @endif
                                                                </td>
                                                                <td id="status{{Hashids::encode($billi->id)}}" data-info="{{ $billi->status }}">
                                                                    @if($billi->status === 'active')
                                                                        <i class="fa fa-circle happyReza" ></i>&nbsp;
                                                                        Active
                                                                    @else
                                                                        <i class="fa fa-circle angryReza" ></i>&nbsp;
                                                                        Inactive
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a class="tooltip--triangle" data-tooltip="edit" data-toggle="modal" onclick="editBookCategory('{{ Hashids::encode($billi->id) }}')" data-target="#editCat">
                                                                        <i class="fa fa-edit" style="color: #0b7ec4"></i>
                                                                    </a>&emsp;
                                                                    <a class="tooltip--triangle" data-tooltip="delete" id="deletePub" onclick="deleteBookCategory('{{Hashids::encode($billi->id)}}')">
                                                                        <i class="fa fa-trash" style="color: red"></i>
                                                                    </a>
{{--                                                                    <a href="{{ route('view.field.group.for.book.category',Hashids::encode($billi->id)) }}"  class="btn btn-info" style="background-color: #673AB7; color: white;">--}}
{{--                                                                        <i class="fa fa-cog"></i>--}}
{{--                                                                        Custom Book Field--}}
{{--                                                                    </a>--}}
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

    <!--add category-->
    <div id="addCategory" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add Book Category</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save-book-category-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Category</label>
                                <input type="text" class="form-control" id="cat" name="category" placeholder="Eg.  Text Book, Magazine" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Details</label>
                                <textarea class="form-control" id="details" name="details" placeholder="Enter Category Details"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>



    <!--edit category-->
    <div id="editAuthor" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Update Book Category</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('edit-book-category-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="catId" id="catId" >

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Category</label>
                                <input type="text" class="form-control" id="cName" name="category">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Details</label>
                                <textarea class="form-control" id="cDetails" name="categoryDetails"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Category Status</label>
                                <select class="form-control" id="cStatus" name="catStatus" >
                                    <option  value="" selected></option>
                                    <option value="draft">Draft</option>
                                    <option value="finalized">Finalized</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Status</label>
                                <select class="form-control" id="status" name="status" >
                                    <option  value="" selected></option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>



@endsection

@section('custom-script')

    <script>

        function deleteBookCategory(delCatUrl)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Book Category! you will not be able to recover this action",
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
                        url      : "{{route('delete-book-category-get')}}",
                        dataType : "json",
                        data: {
                            id     :   delCatUrl,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                console.log('category' + delCatUrl);
                                $('#category' + response.id).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Category Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Books assigned with Category, You cannot delete Category',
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

        function editBookCategory(cId)
        {
            $("#catId").val(cId);
            $("#cName").val($("#cName"+cId).text());
            $("#cDetails").val($("#cDetails"+cId).text());
            let catStatusData = $("#catStatus"+cId).attr('data-info'),
                catStatus = $("#status"+cId).attr('data-info');
            console.log(catStatusData+'---'+catStatus);
            $("#cStatus").val(catStatusData);
            $("#status").val(catStatus);
            $('#editAuthor').modal('show');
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
                            // { width: '3%', targets: 0 },
                            // { width: '8%', targets: 1 },
                            // { width: '5%', targets: 2 },
                            // { width: '15%', targets: 3 },
                            // { width: '3%', targets: 4 },
                            // { width: '5%', targets: 5 },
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
