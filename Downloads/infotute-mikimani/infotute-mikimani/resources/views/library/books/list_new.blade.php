@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')

    <style>

        .form-group input[type=file] {
            opacity: 1!important;
            position: relative!important;
        }

        .select2-container .select2-selection--multiple {
            box-sizing: border-box;
            cursor: pointer;
            display: block;
            min-height: 36px!important;
            user-select: none;
            -webkit-user-select: none;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            width: 100%!important;
            vertical-align: middle;
        }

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
          /*  margin-top: 14%;*/
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }


    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Manage Book</li>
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
                        <div class="box-body pt-0">
                            <div class="row mt-20">
                                <div class="col-4">
                                    <form method="POST" enctype="multipart/form-data" action="{{route('library-import')}}">
                                        @csrf
                                        <input type="file" name="file" class="form-control">
                                        <button type="submit" class="btn btn-success btn-sm" style="float: right; margin-top: 1%">submit</button>
                                    </form>
                                     <a href="{{'library-sample'}}" style="font-weight: bold">sample_library</a>
                                </div>

                                <h5>Book List</h5>
                                <div align="right">
                                    <a type="button" class="btn btn-primary btn-sm" href="{{'library-export'}}">Export library</a>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addNewBook" style="margin-right: 2%">
                                        <div class="d-inline pt-1">Add Book</div>
                                    </button>
                                </div>
                                <div align="center">
                                <div class="col-3">
                                    <form method="post" action="{{route('delete-select-book')}}">
                                        @csrf
                                        <button type="submit" id="btnDelete" hidden class="btn btn-sm" onclick="return confirm('Do you want to Delete?');" style="background-color: red; color: white">Delete </button>
                                        <input type="hidden" id="book_id">
                                    </form>
                                </div>
                                </div>
                            </div>

{{--<div class="container text-center" style="border: 1px solid #a1a1a1;padding: 15px;width: 70%;">--}}
{{--<img src="data:image/png;base64,{{\Milon\Barcode\DNS2D::getBarcodePNG('16', 'QRCODE',3,3)}}" alt="barcode" />--}}
{{--</div>--}}

                            <div class="table-responsive">
                                <table id="TableID" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl No.</th>
                                        <th class="wd-15p"></th>
                                        <th class="wd-15p">Book Title</th>
                                        <th class="wd-15p">Book Category</th>
                                        <th class="wd-15p">Author</th>
                                        <th class="wd-15p">Publisher</th>
                                        <th class="wd-15p">Actual Stock</th>
                                        <th class="wd-15p">Current Stock</th>
                                        <th class="wd-15p">Book Status</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($bookList as $book)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">
                                                <input id="{{$book->book_id}}}" type="checkbox" class="checkMeAbi" name="books[]" value="{{Hashids::encode($book->book_id)}}">
                                                <label for="{{$book->book_id}}}"></label>
                                            </td>
                                            <td>
                                                {{ $book->book_title }}
                                            </td>
                                            <td>
                                                @foreach($bookCategories as $bookCategory)
                                                    @if($bookCategory->id == $book->book_category_id)
                                                        {{ $bookCategory->book_cat_name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            @php
                                                $authorArray = [];
                                                                foreach($authorList as $author){
                                                                   foreach($author->authors as $bookAuthor){
                                                                       if($author->id == $bookAuthor->author_id && $book->book_id === $bookAuthor->book_id){
                                                                        array_push($authorArray,$author->a_name);
                                                                       }
                                                                    }
                                                                }
                                                                $authorCSV = implode(', ',$authorArray);
                                                            @endphp
                                            <td>
                                                @if($authorCSV == "dummy")
                                                @else
                                                {{ $authorCSV }}
                                                @endif
                                            </td>
                                            <td>
                                                @foreach($publisherList as $publisher)
                                                    @if($publisher->id == $book->publisher_id)
                                                        {{ $publisher->p_name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td class="text-center">{{ \App\Services\MyHelper::getBookCopiesStatus($book->book_id) }}</td>
                                            <td class="text-center">{{ \App\Services\MyHelper::getBookCopiesStatus($book->book_id,"available") }}</td>
                                            {{--<td class="text-center">{{ $book->actual_stock }}</td>
                                                           <td class="text-center">{{ $book->current_stock }}</td>--}}
                                            <td class="text-center">
                                                @if($book->book_status === 'available')
                                                    <span class="badge badge-pill badge-success">Available</span>
                                                @else
                                                    <span class="badge badge-pill badge-danger">Unavailable</span>
                                                @endif
                                            </td>
                                            <td align="center">
                                                <a class="tooltip--triangle" data-tooltip="details" onclick="viewBookDetails('{{ Hashids::encode($book->book_id) }}')"><i class="fa fa-eye" aria-hidden="true" style="color: green"></i></a>&emsp;
                                                <a class="tooltip--triangle" data-tooltip="edit" onclick="editBookDetails('{{ Hashids::encode($book->book_id) }}')"><i class="fa fa-edit" aria-hidden="true" style="color: dodgerblue"></i></a>
                                                {{--                                                                <a class="tooltip--triangle" data-tooltip="delete" onclick="deleteBook('{{ Hashids::encode($book->book_id) }}')"><i class="fa fa-trash" aria-hidden="true" style="color: red"></i></a>--}}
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
        </div>
    </div>

    <!--add new book-->
    {{--<div id="addNewBook" class="modal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" style="color: black">Add New Book</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('save.new.book') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Title</label>
                                <input type="text" class="form-control" id="bookTitle" name="bookTitle" placeholder="Enter book title" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Author</label>
                                    </div>
                                    <div class="col-md-4 col-sm-4 float-right">
                                        <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#addAuthor"> + new</span>
                                    </div>
                                </div>
                                <select name="bookAuthor[]" id="bookAuthor" class="form-control select2" multiple required>
                                    <option value="" disabled hidden>Please select one or more author</option>
                                    @foreach($authorList as $author)
                                        <option value="{{ Hashids::encode($author->id) }}">{{ $author->a_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="text-success form-label">Book Description</label>
                                <textarea name="bookDescription" id="bookDescription" class="form-control" placeholder="Write description here ..."></textarea>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Remarks</label>
                                <textarea name="bookRemarks" id="bookRemarks" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Visibility Level</label>
                                <select name="" id="" class="form-control">
                                    <option value="" disabled>Please select one or more level</option>
                                    <option value="" disabled>Not Found</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Visible to</label>
                                <select name="" id="" class="form-control">
                                    <option value="" disabled>Please select one or more option</option>
                                    <option value="" disabled>Not Found</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Publisher</label>
                                    </div>
                                    <div class="col-md-4 col-sm-4 float-right">
                                        <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#addPublisher"> + new</span>
                                    </div>
                                </div>
                                <select name="publisher" id="publisher" class="form-control" required>
                                    <option value="" disabled selected hidden>Please select a publisher</option>
                                    @foreach($publisherList as $publisher)
                                        <option value="{{ Hashids::encode($publisher->id) }}">{{ $publisher->p_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Cover Photo</label>
                                <input type="file" class="form-control" id="coverPhoto" name="coverPhoto" required/>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Soft Copy</label>
                                <input type="file" class="form-control" name="softCopy" id="softCopy">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">EPUB</label>
                                <input type="file" class="form-control" name="ePub" id="ePub">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Category</label>
                                    </div>
                                    <div class="col-md-4 col-sm-4 float-right">
                                        <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#addCategory"> + new</span>
                                    </div>
                                </div>
                                <select name="bookCategory" id="bookCategory" class="form-control" required>
                                    <option value="" disabled selected hidden>Please select a book category</option>
                                    @foreach($bookCategories as $bookCategory)
                                        <option value="{{ Hashids::encode($bookCategory->id) }}">{{ $bookCategory->book_cat_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Type</label>
                                <select name="bookType" id="bookType" class="form-control" required>
                                    <option value="">Please select a book type</option>
                                    <option value="hard_copy">Hard Copy</option>
                                    <option value="digital">Digital</option>
                                    <option value="both">Hard Copy & Digital</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">ISBN</label>
                                <input type="text" class="form-control" name="bookIsbn" id="bookIsbn">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Book Status</label>
                                <select name="bookStatus" id="bookStatus" class="form-control" required>
                                    <option value="">Please select a status</option>
                                    <option value="available">Available</option>
                                    <option value="unavailable">Unavailable</option>
                                </select>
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
    </div>--}}

    <div id="addStockModalFormDiv">
    <div id="addNewBook" class="modal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" style="color: black">Add New Book</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('save.new.book') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}
                    <div class="box-controls pull-right">
                        <label class="switch switch-border switch-success p-0 enable">
                            <input type="checkbox" id="custom-switch" value="1">
                            <span class="switch-indicator"></span>
                            <span class="switch-description"></span>
                        </label>
                        <span class="margin-adjustment me-1 mt-1">Show Optional field</span>
                    </div>
                    <div class="row mt-30">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Title</label>
                                <input type="text" class="form-control" id="bookTitle" name="bookTitle" placeholder="Enter book title" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Author</label>
                                    </div>
                                    <div class="col-md-4 col-sm-4 float-right">
                                        <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#addAuthor"> + new</span>
                                    </div>
                                </div>
                                <select name="bookAuthor[]" id="bookAuthor" class="form-control select2" multiple required>
                                    <option value="" disabled hidden>Please select one or more author</option>
                                    @foreach($authorList as $author)
                                        <option value="{{ Hashids::encode($author->id) }}">{{ $author->a_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Publisher</label>
                                    </div>
                                    <div class="col-md-4 col-sm-4 float-right">
                                        <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#addPublisher"> + new</span>
                                    </div>
                                </div>
                                <select name="publisher" id="publisher" class="form-control select2" required>
                                    <option value="" disabled selected hidden>Please select a publisher</option>
                                    @foreach($publisherList as $publisher)
                                        <option value="{{ Hashids::encode($publisher->id) }}">{{ $publisher->p_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Category</label>
                                    </div>
                                    <div class="col-md-4 col-sm-4 float-right">
                                        <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#addCategory"> + new</span>
                                    </div>
                                </div>
                                <select name="bookCategory" id="bookCategory" class="form-control select2" required>
                                    <option value="" disabled selected hidden>Please select a book category</option>
                                    @foreach($bookCategories as $bookCategory)
                                        <option value="{{ Hashids::encode($bookCategory->id) }}">{{ $bookCategory->book_cat_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Type</label>
                                <select name="bookType" id="bookType" class="form-control select2" required>
                                    <option value="">Please select a book type</option>
                                    <option value="hard_copy">Hard Copy</option>
                                    <option value="digital">Digital</option>
                                    <option value="both">Hard Copy & Digital</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div  class="hideme"  hidden>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Visibility Level</label>
                                    <select name="" id="" class="form-control select2">
                                        <option value="" disabled>Please select one or more level</option>
                                        <option value="" disabled>Not Found</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Visible to</label>
                                    <select name="" id="" class="form-control select2">
                                        <option value="" disabled>Please select one or more option</option>
                                        <option value="" disabled>Not Found</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Soft Copy</label>
                                    <input type="file" class="form-control" name="softCopy" id="softCopy">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">ISBN</label>
                                    <input type="text" class="form-control" name="bookIsbn" id="bookIsbn">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">EPUB</label>
                                    <input type="file" class="form-control" name="ePub" id="ePub">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Book Status</label>
                                    <select name="bookStatus" id="bookStatus" class="form-control select2">
                                        <option value="available" selected>Available</option>
                                        <option value="unavailable">Unavailable</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Cover Photo</label>
                                    <input type="file" class="form-control" id="coverPhoto" name="coverPhoto">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Book Description</label>
                                    <textarea name="bookDescription" id="bookDescription" class="form-control" placeholder="Write description here ..."></textarea>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="text-success form-label">Book Remarks</label>
                                    <textarea name="bookRemarks" id="bookRemarks" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div style="margin-top: 2%">
                    <div class="text-center p-2 bg-primary" style="margin-bottom: 2%"><h4>Stock</h4></div>
                        <div class="box-controls pull-right">
                            <label class="switch switch-border switch-success p-0 enable2">
                                <input type="checkbox" id="custom-switch" value="1">
                                <span class="switch-indicator"></span>
                                <span class="switch-description"></span>
                            </label>
                            <span class="margin-adjustment me-1 mt-1">Show Optional field</span>
                        </div>
                        <div class="row mt-30">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Stock Entry Date</label>
                                <input type="text" name="stockEntryDate" id="stockEntryDate" class="form-control my_date_picker" value="{{Carbon\Carbon::now()->format('d-m-Y')}}" required>
                            </div>
                        </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="text-success form-label"> Stock Quantity</label>
                                    <span id="currentStockCount" ref="currentStockCount"></span>
                                    <input type="text" class="form-control onlyNumeric" value="1" name="bookQuantity" id="bookQuantity" {{--v-model="bookQuantity"--}} @keyup="calculateTotalPrice" @blur="changeToNumber($event)" required>
                                </div>
                            </div>
                        {{--<div class="col-6" id="bookCopyUniqueIdPrefixParent" ref="bookCopyUniqueIdPrefixParent">--}}
                    </div>
                        <div  class="hideme2"  hidden>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Unit Price</label>
                                        <input type="text" class="form-control" name="bookUnitPrice" id="bookUnitPrice" v-model="bookUnitPrice" @blur="changeToNumber($event)" @change="calculateTotalPrice">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="text-success form-label">Discount</label>
                                    <div class="input-group">
                                        <input type="text" style="width: 270px" id="bookDiscount" name="bookDiscount" aria-label="book discount" class="form-control" placeholder="Enter discount amount in % or INR" v-model="bookDiscount" @keyup="calculateTotalPrice" @change="checkDiscountType($event)" @blur="changeToNumber($event)">
                                        <div class="input-group-append" style="height: 37px">
                                            <select class="custom-select form-control  select2" id="bookDiscountInOption" name="bookDiscountInOption" @change="checkNChangeBookDiscount($event)" v-model="bookDiscountInOption">
                                                <option value="percent" selected>in %</option>
                                                <option value="inr">in INR</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Total Price</label>
                                        <input type="text" class="form-control" name="totalStockPrice" id="totalStockPrice" v-model="totalStockPrice" disabled>
                                    </div>
                                </div>
                                <div class="col-6" id="" ref="">
                                    <div class="form-group">
                                        <label class="text-success form-label">Book Copy Unique ID Prefix</label>
                                        <input type="text" name="bookCopyUniqueIdPrefix" id="bookCopyUniqueIdPrefix" class="form-control" @focus="showDefaultUniqueIdPrefix" @blur="removeWhiteSpace($event)" :placeholder="bookCopyUniqueIdPrefixPH">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-8 col-sm-8">
                                                <label class="text-success form-label">Vendor</label>
                                            </div>
                                            <div class="col-md-4 col-sm-4 float-right">
                                                <button class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#myNewVendorModal"> + new</button>
                                            </div>
                                        </div>
                                        <select name="vendor" id="vendor" class="form-control select2" ref="bookVendor" style="width: 100%">
                                            {{--@if($vendorList->count())--}}
                                            <option value="" disabled selected hidden>Please select a vendor</option>
                                            @foreach($vendorList as $vendor)
                                                <option value="{{ Hashids::encode($vendor->id) }}">{{ $vendor->vendor_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Invoice Copy</label>
                                        <input type="file" name="invoiceCopy" id="invoiceCopy" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                    <label class="text-success form-label">Remarks</label>
                                    <textarea name="bookStockRemarks" id="bookStockRemarks" class="form-control"></textarea>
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
    </div>

    <!-- book Details-->
    <div id="viewBookDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Publisher Details</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="#" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Book Title </div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewBookTitle"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-2 head" align="left">Book Description</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-9" align="left"><span id="viewBookDescription"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-2 head" align="left">Book Remark</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-9" align="left"><span id="viewBookRemark"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Book Author(s)</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewBookAuthor"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Publisher</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewPublisher"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Cover Photo</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewCoverPhoto"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">ISBN</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewISBN"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Book Category</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewBookCategory"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Book Type</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewBookType"></span></div>
                            </div>
                        </div>
                    </div>
                    {{--                    <div id="viewCustomFields"></div>--}}
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Soft Copy</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewSoftCopy"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">EPUB</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewEPUB"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Book Status</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewBookStatus"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">QR Code</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-6" align="left"><span id="viewBookQrCode"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--edit book-->
    <div id="editBookDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center col-12 text-center" style="color: black">Edit Book Details</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{ route('update.book.details') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" id="bookRefU" name="bookRef" value="">

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Title</label>
                                <input type="text" class="form-control" id="bookTitleU" name="bookTitle" placeholder="Enter book title" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Author</label>
                                <select name="bookAuthor[]" id="bookAuthorU" class="form-control select2" multiple required>
                                    <option value="">Please select one or more author</option>
                                    @foreach($authorList as $author)

                                        <option value="{{ $author->id }}">{{ $author->a_name }}</option>

                                    @endforeach

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="text-success form-label">Book Description</label>
                                <textarea name="bookDescription" id="bookDescriptionU" class="form-control" placeholder="Write description here ..."></textarea>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="text-success form-label">Book Remarks</label>
                                <textarea name="bookRemarks" id="bookRemarksU" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Visibility Level</label>
                                <select name="" id="" class="form-control select2">
                                    <option value="" disabled>Please select one or more level</option>
                                    <option value="" disabled>Not Found</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Visible to</label>
                                <select name="" id="" class="form-control select2">
                                    <option value="" disabled>Please select one or more option</option>
                                    <option value="" disabled>Not Found</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Publisher</label>
                                <select name="publisher" id="publisherU" class="form-control select2" required>
                                    <option value="">Please select a publisher</option>
                                    @foreach($publisherList as $publisher)

                                        <option value="{{ $publisher->id }}">{{ $publisher->p_name }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Cover Photo</label>
                                <input type="file" class="form-control" id="coverPhotoU" name="coverPhoto"/>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Soft Copy</label>
                                <input type="file" class="form-control" name="softCopy" id="softCopyU">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">EPUB</label>
                                <input type="file" class="form-control" name="ePub" id="ePubU">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Category</label>
                                <select name="bookCategory" id="bookCategoryU" class="form-control select2" required>
                                    <option value="">Please select a book category</option>
                                    @foreach($bookCategories as $bookCategory)
                                        <option value="{{ $bookCategory->id }}">{{ $bookCategory->book_cat_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Type</label>
                                <select name="bookType" id="bookTypeU" class="form-control select2" required>
                                    <option value="">Please select a book type</option>
                                    <option value="hard_copy">Hard Copy</option>
                                    <option value="digital">Digital</option>
                                    <option value="both">Hard Copy & Digital</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">ISBN</label>
                                <input type="text" class="form-control" name="bookIsbn" id="bookIsbnU">
                            </div>
                        </div>
                    </div>

                    <div class="row">


                        <div class="col-4">
                            <div class="form-group">
                                <label class="text-success form-label">Book Status</label>
                                <select name="bookStatus" id="bookStatusU" class="form-control select2" required>
                                    <option value="">Please select a status</option>
                                    <option value="available">Available</option>
                                    <option value="unavailable">Unavailable</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--add publisher-->
    <div id="addPublisher" class="modal fade" style="border-radius: 10px;">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h3 class="modal-title">Add Publisher</h3>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form style="padding: 10px">
                    <input type="hidden" name="jobId" id="authId" >
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Publisher Name</label>
                                <input type="text" class="form-control" id="pub_name" name="publisherName" placeholder="Enter Publisher Name" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-control-label">Phone No</label>
                                <input type="text" class="form-control onlyNumeric" data-limit="10" id="phone" name="phoneNo" placeholder="Enter Phone Number" minlength="10" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-control-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Id">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-control-label">Address</label>
                                <textarea class="form-control" id="address" name="address" placeholder="Enter Address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-control-label">Additional Note</label>
                                <textarea class="form-control" id="note" name="additionalNote" placeholder="Enter Additional Note"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" id="savePublisher" class="btn btn-primary" >Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!--add category-->
    <div id="addCategory" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title">Add Book Category</h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form style="padding: 10px">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Category</label>
                                <input type="text" class="form-control" id="category" name="category" placeholder="Eg.  Text Book, Magazine" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-control-label">Details</label>
                                <textarea class="form-control" id="categoryDetails" name="details" placeholder="Enter Category Details"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="saveCategory">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--add author-->
    <div id="addAuthor" class="modal">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title col-12 text-center" style="color: black">Add Author</h6>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form style="padding: 10px">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Author Name</label>
                                <input type="text" class="form-control" id="author" name="authorName" placeholder="Enter Author Name" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-success form-label">Details</label>
                                <textarea class="form-control" id="authorDetails" name="details" placeholder="Enter Author Details"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="saveAuthor">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="myNewVendorModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="container"></div>
                <form>
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Add New Vendor</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Vendor Name</label>
                                    <input type="text" name="vendorName" id="vendorName" value="{{old('vendorName')}}" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Email</label>
                                    <input type="email" name="vendorEmail" id="vendorEmail" value="{{old('vendorEmail')}}" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Phone No</label>
                                    <input type="text" name="vendorPhone" id="vendorPhone" class="form-control onlyNumeric" data-limit="10" value="{{old('vendorPhone')}}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Vendor Type</label>
                                    <select name="vendorType" id="vendorType" class="form-control" required>
                                        <option value="" hidden selected disabled>Select Vendor Type</option>
                                        <option value="appliance">Appliance</option>
                                        <option value="hardware">Hardware</option>
                                        <option value="services">Services</option>
                                        <option value="software">Software</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Address</label>
                                    <textarea name="vendorAddress" id="vendorAddress" cols="30" rows="3" class="form-control">{{old('vendorAddress')}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="saveVendor">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')

    <script>
        $(document).ready(function () {
            $(".enable input").on("change", function(e) {
            console.log(e.currentTarget.checked)
            const isOn = e.currentTarget.checked;

            if (isOn) {
                $('.hideme').prop('hidden',false);
                $(".hideme").show();
            } else {
                $(".hideme").hide();
            }
         });

            $(".enable2 input").on("change", function(e) {
            console.log(e.currentTarget.checked)
            const isOn = e.currentTarget.checked;

            if (isOn) {
                $('.hideme2').prop('hidden',false);
                $(".hideme2").show();
            } else {
                $(".hideme2").hide();
            }
         });

            $('#saveVendor').click(function (e) {
                e.preventDefault();
                let vendorName    =   $('#vendorName').val();
                let vendorEmail       =   $('#vendorEmail').val();
                let vendorPhone       =   $('#vendorPhone').val();
                let vendorType     =   $('#vendorType').val();
                let vendorAddress        =   $('#vendorAddress').val();
                if(vendorName!=="" && vendorEmail!=="" && vendorPhone!=="" && vendorType!=="" && vendorAddress!==""){
                    console.log(vendorName,vendorEmail,vendorPhone,vendorType,vendorAddress);
                    axios({
                        method  : 'post',
                        url     : "{{route('save-vendor-book-stock-view')}}",
                        data: {
                            vendorName: vendorName,
                            vendorEmail: vendorEmail,
                            vendorPhone: vendorPhone,
                            vendorType: vendorType,
                            vendorAddress: vendorAddress,
                        },
                    })
                        .then(function (response) {
                            let status  =   response.data.status;
                            if(status=="success") {
                                let myVal = response.data.vendor;
                                $('#vendor').append('<option value="' + myVal.v_id + '" selected>' + myVal.v_name + '</option>');
                                $('#myNewVendorModal').modal('toggle');
                            }
                            else {
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        })
                }
                else{
                    alert("Please fill up all required fields");
                }
            });

        });

        $(".modal").on("show.bs.modal", function () {
            $(".modal-backdrop").hide();
        });

        $(function () {
            $('#manage_publisher').removeClass("active show");
            $('#manage_book').addClass("active show");
        })

        function editBookDetails(bookRef){
            let bookTitleURef = $('#bookTitleU'),
                bookDescriptionURef = $('#bookDescriptionU'),
                bookAuthorURef = $('#bookAuthorU'),
                publisherURef = $('#publisherU'),
                coverPhotoURef = $('#coverPhotoU'),
                bookIsbnURef = $('#bookIsbnU'),
                bookCategoryURef = $('#bookCategoryU'),
                bookDynamicFieldGroupURef = $('#bookDynamicFieldGroupU'),
                bookTypeURef = $('#bookTypeU'),
                softCopyURef = $('#softCopyU'),
                ePubURef = $('#ePubU'),
                bookRemarksURef = $('#bookRemarksU'),
                bookStatusURef = $('#bookStatusU'),
                coverPhotoLinkURef = $('#coverPhotoLinkU'),
                softCopyLinkURef = $('#softCopyLinkU'),
                ePubULinkURef = $('#ePubULinkU');
            let bookStatusContentU = "",
                bookTypeContentU = "",
                bookAuthorIdArray = [];
            let editModalContent = $('#edit-modal-content'),
                modalLoader = editModalContent.parents().eq(1).find('.modal-loader');
            editModalContent.hide();
            modalLoader.show();
            $('#bookRefU').val(bookRef);
            $.ajax({
                type: 'get',
                url: '{{ route('get.book.details') }}',
                dataType: 'JSON',
                data: { bookRef:bookRef },
                success: function(data) {
                    if (data.status === 'success') {
                        bookTitleURef.val(data.bookDetails.book_title);
                        bookDescriptionURef.val(data.bookDetails.book_description);
                        bookIsbnURef.val(data.bookDetails.book_isbn);
                        bookRemarksURef.val(data.bookDetails.book_remarks);
                        bookStatusURef.val(data.bookDetails.book_status);

                        for(let i in data.bookAuthors){
                            if (data.bookAuthors.hasOwnProperty(i)) {
                                bookAuthorIdArray.push(data.bookAuthors[i].id);
                            }
                        }

                        bookAuthorURef.val(bookAuthorIdArray).trigger('change');
                        publisherURef.val(data.bookDetails.publisher_id).trigger('change');

                        if(data.bookDetails.book_cover){
                            let bookCoverUrl = '{{ asset('storage/library/books/cover_photo/') }}/'+data.bookDetails.book_cover,
                                viewBookCoverPhotoContent = '\t<a href="'+bookCoverUrl+'" class="btn btn-outline-warning" target="_blank"  data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            coverPhotoURef.prop('required',false);
                            coverPhotoLinkURef.html('');
                            coverPhotoLinkURef.append(viewBookCoverPhotoContent);
                        }else{
                            coverPhotoURef.prop('required',true);
                            coverPhotoLinkURef.html('');
                        }

                        bookIsbnURef.text(data.bookDetails.book_isbn);
                        bookCategoryURef.val(data.bookDetails.book_cat_id).trigger('change', { dFCValue: data.dynamicFieldContentsOriginal, bookId: data.bookDetails.book_id});


                        bookTypeURef.val(data.bookDetails.book_type).trigger('change');
                        if(data.bookDetails.book_soft_copy){

                            let bookSoftCopyUrl = '{{ asset('storage/library/books/soft_copy/') }}/'+data.bookDetails.book_soft_copy;
                            let viewBookSoftCopyContent = '<a href="'+bookSoftCopyUrl+'" class="btn btn-outline-warning" target="_blank"  data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            softCopyURef.prop('required',false);

                            softCopyLinkURef.html('');
                            softCopyLinkURef.html(viewBookSoftCopyContent);
                        }else{
                            softCopyLinkURef.html('');
                        }

                        if(data.bookDetails.book_e_pub){
                            let bookEPUBUrl = '{{ asset('storage/library/books/e_pub/') }}/'+data.bookDetails.book_e_pub;
                            let viewBookEPUBContent = '<a href="'+bookEPUBUrl+'" class="btn btn-outline-warning" target="_blank"  data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            ePubURef.prop('required',false);
                            ePubULinkURef.html('');
                            ePubULinkURef.html(viewBookEPUBContent);
                        }else{
                            ePubULinkURef.html('');
                        }
                        if(data.bookDetails.book_status === 'available'){
                            bookStatusContentU = "<span class='badge badge-pill badge-success'>"+data.bookDetails.book_status+"</span>";
                        }else{
                            bookStatusContentU = "<span class='badge badge-pill badge-danger'>"+data.bookDetails.book_status+"</span>";
                        }

                    }
                }
            });
            modalLoader.hide();
            editModalContent.show();
            $('#editBookDetailsModal').modal('show');
        }

        function viewBookDetails(bookRef) {
            let viewBookDetailsModalRef = $('#viewBookDetailsModal');
            let viewBookTitleRef = $('#viewBookTitle'),
                viewBookDescriptionRef = $('#viewBookDescription'),
                viewBookRemarkRef = $('#viewBookRemark'),
                viewBookAuthorRef = $('#viewBookAuthor'),
                viewPublisherRef = $('#viewPublisher'),
                viewCoverPhotoRef = $('#viewCoverPhoto'),
                viewISBNRef = $('#viewISBN'),
                viewBookCategoryRef = $('#viewBookCategory'),
                viewCustomFields = $('#viewCustomFields'),
                viewBookTypeRef = $('#viewBookType'),
                viewSoftCopyRef = $('#viewSoftCopy'),
                viewEPUBRef = $('#viewEPUB'),
                viewBookStatusRef = $('#viewBookStatus');
                viewQrCodeRef = $('#viewBookQrCode');
            let bookStatusContent = "",
                bookTypeContent = "",
                bookAuthorCSV = '';

            $.ajax({
                type: 'get',
                url: '{{ route('get.book.details') }}',
                dataType: 'JSON',
                data: { bookRef:bookRef },
                success: function(data){
                    if(data.status === 'success'){
                        viewBookTitleRef.text(data.bookDetails.book_title);
                        viewQrCodeRef.html('<img src="'+ data.QrCode +'" alt="barcode" />');
{{--                        // viewQrCodeRef.html('<img src="data:image/png;base64,{{\DNS2D::getBarcodePNG(' + data.bookDetails.book_id + ', \'QRCODE\')}}" alt="barcode" />');--}}
                        viewBookDescriptionRef.text(data.bookDetails.book_description);
                        viewBookRemarkRef.text(data.bookDetails.book_remarks);
                        for(let i in data.bookAuthors)
                        {
                            if (data.bookAuthors.hasOwnProperty(i))
                            {
                                bookAuthorCSV += data.bookAuthors[i].a_name + ', ';
                            }
                        }

                        viewBookAuthorRef.text(bookAuthorCSV.substring(0,bookAuthorCSV.lastIndexOf(", ")));
                        viewPublisherRef.text(data.bookDetails.p_name);
                        if(data.bookDetails.book_cover){
                            let bookCoverUrl = '{{ asset('storage/library/books/cover_photo/') }}/'+data.bookDetails.book_cover,
                                viewBookCoverPhotoContent = '<a href="'+bookCoverUrl+'" class="btn btn-outline-warning" target="_blank" data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            viewCoverPhotoRef.html(viewBookCoverPhotoContent);
                        }else{
                            viewCoverPhotoRef.text('NA');
                        }

                        viewISBNRef.text(data.bookDetails.book_isbn);
                        viewBookCategoryRef.text(data.bookDetails.book_cat_name);
                        switch(data.bookDetails.book_type){
                            case 'both':
                                bookTypeContent = "Hard copy & Digital"
                                break;
                            case 'digital':
                                bookTypeContent = "Digital";
                                break;
                            default :
                                bookTypeContent = "Hard Copy";
                                break;
                        }
                        viewBookTypeRef.text(bookTypeContent);
                        if(data.bookDetails.book_soft_copy != null){

                            let bookSoftCopyUrl = '{{ asset('storage/library/books/soft_copy/') }}/'+data.bookDetails.book_soft_copy;
                            let viewBookSoftCopyContent = '<a href="'+bookSoftCopyUrl+'" class="btn btn-outline-warning" target="_blank" data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            viewSoftCopyRef.html(viewBookSoftCopyContent);
                        }else{
                            viewSoftCopyRef.text('NA');
                        }

                        if(data.bookDetails.book_e_pub){
                            let bookEPUBUrl = '{{ asset('storage/library/books/e_pub/') }}/'+data.bookDetails.book_e_pub;
                            let viewBookEPUBContent = '<a href="'+bookEPUBUrl+'" class="btn btn-outline-warning" target="_blank" data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            viewEPUBRef.html(viewBookEPUBContent);
                        }else{
                            viewEPUBRef.text('NA');
                        }
                        if(data.bookDetails.book_status === 'available'){
                            bookStatusContent = "<span class='badge badge-pill badge-success'>"+data.bookDetails.book_status+"</span>";
                        }else{
                            bookStatusContent = "<span class='badge badge-pill badge-danger'>"+data.bookDetails.book_status+"</span>";
                        }

                        let dynamicFieldContents='';
                        for(let loopIteration in data.dynamicFieldContents){
                            if (data.dynamicFieldContents.hasOwnProperty(loopIteration)) {

                                if(loopIteration === '0'){
                                    dynamicFieldContents += '<div class="row">\n';
                                }

                                if(data.dynamicFieldContents[loopIteration].field_type === 'file'){
                                    let dynamicFileUrl = '{{ asset('/storage/library/books/dynamic_files') }}/'+data.bookDetails.book_id+'/'+data.dynamicFieldContents[loopIteration].dynamic_field_value;
                                    let viewDynamicFileContent = '<a href="'+dynamicFileUrl+'" class="btn btn-outline-warning" target="_blank" data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';;
                                    dynamicFieldContents += '    <div class="col-6">\n' +
                                        '        <label for=""><b>'+data.dynamicFieldContents[loopIteration].label_name+' : </b> </label>\n' +
                                        '        <span id="">'+viewDynamicFileContent+'</span>\n' +
                                        '    </div>';
                                }else{

                                    dynamicFieldContents += '    <div class="col-6">\n' +
                                        '        <label for=""><b>'+data.dynamicFieldContents[loopIteration].label_name+' : </b> </label>\n' +
                                        '        <span id="">'+data.dynamicFieldContents[loopIteration].dynamic_field_value+'</span>\n' +
                                        '    </div>';
                                }
                                if(loopIteration !== '0' && loopIteration%2 !== 0){
                                    dynamicFieldContents += '\n</div>' +
                                        '\n<div class="row">\n';
                                }

                                if(data.dynamicFieldContents.length === loopIteration){
                                    dynamicFieldContents += '\n</div>';
                                }
                            }
                        }

                        viewCustomFields.html( dynamicFieldContents );

                        viewBookStatusRef.html(bookStatusContent);
                    }
                },
                error: function(){

                }
            });
            viewBookDetailsModalRef.modal('show');
        }

        function deleteBook(bId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Book! you will not be able to recover this action",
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
                        url      : "{{route('delete.book')}}",
                        dataType : "json",
                        data: {
                            bookId     :   bId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#publisher' + pId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Publisher Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Books assigned with publisher, You cannot delete publisher',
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


        $(function () {

            $('#savePublisher').click(function (e) {
                e.preventDefault();
                let pub_name    =   $('#pub_name').val();
                let phone       =   $('#phone').val();
                let email       =   $('#email').val();
                let address     =   $('#address').val();
                let note        =   $('#note').val();
                if(pub_name!==""){
                    console.log(pub_name,phone,email,address,note);
                    axios({
                        method  : 'post',
                        url     : "{{route('save-publisher-book-view')}}",
                    data: {
                        pub_name: pub_name,
                        phone: phone,
                        email: email,
                        address: address,
                        note: note,
                    },
                })
                    .then(function (response) {
                        let status  =   response.data.status;
                        if(status=="success") {
                            let myVal = response.data.publisher;
                            $('#publisher').append('<option value="' + myVal.p_id + '" selected>' + myVal.p_name + '</option>');
                            $('#addPublisher').hide();
                        }
                        else {
                            alert(response.data.message);
                        }
                    })
                    .catch(function (error) {

                    })
                }
                else{
                    alert("Please fill up all required fields");
                }
            });

            $('#saveCategory').click(function (e) {
                e.preventDefault();
                let category            =   $('#category').val();
                let categoryDetails     =   $('#categoryDetails').val();
                if(category!==""){
                    console.log(category,categoryDetails);
                    axios({
                        method  : 'post',
                        url     : "{{route('save-category-book-view')}}",
                        data: {
                            category: category,
                            categoryDetails: categoryDetails,
                        },
                    })
                        .then(function (response) {
                            let status  =   response.data.status;
                            if(status=="success") {
                                let myVal = response.data.category;
                                $('#bookCategory').append('<option value="' + myVal.c_id + '" selected>' + myVal.c_name + '</option>');
                                $('#addCategory').hide();
                            }
                            else {
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        })
                }
                else{
                    alert("Please fill up all required fields");
                }
            });

            $('#saveAuthor').click(function (e) {
                e.preventDefault();
                let author            =   $('#author').val();
                let authorDetails     =   $('#authorDetails').val();
                if(author!==""){
                    console.log(author,authorDetails);
                    axios({
                        method  : 'post',
                        url     : "{{route('save-author-book-view')}}",
                        data: {
                            author: author,
                            authorDetails: authorDetails,
                        },
                    })
                        .then(function (response) {
                            let status  =   response.data.status;
                            if(status=="success") {
                                let myVal = response.data.author;
                                $('#bookAuthor').append('<option value="' + myVal.a_id + '" selected>' + myVal.a_name + '</option>');
                                $('#addAuthor').hide();
                            }
                            else {
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        })
                }
                else{
                    alert("Please fill up all required fields");
                }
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

            let values = [];
            $('#TableID').on('click','.checkMeAbi',function (){
                console.log("bef :"+values);
                $('.checkMeAbi').each(function () {
                    let $this   =   $(this);
                    let myVal   =   $this.val();
                    let check   =   $.inArray(myVal, values);
                    if ($this.is(':checked')) {
                        if(check==-1) {
                            values.push($this.val());
                        }
                    }
                    else{
                        if(check!==-1) {
                            values.splice(check,1);
                        }
                        //console.log(check);
                    }
                });
                console.log("after :"+ values);
                ajaxBooks(values);
            });

            function ajaxBooks(book_array) {
                $('#btnDelete').prop('hidden',true);
                console.log(book_array);
                if (book_array.length>0) {
                    axios({
                        method: 'get',
                        url: "{{route('retrieve-select-book')}}",
                        params: {
                            values: book_array,
                        },
                    })
                        .then(function (response) {
                            let MyData  =   response.data;
                            console.log(response.data);
                            if (MyData.status=="success"){
                                console.log(MyData.books);
                                $('#book_id').empty();
                                $.each(MyData.books,function (index,valuebooks) {
                                    $.each(valuebooks,function (index2,objItembooks) {
                                        $('#book_id').append(
                                            '<input type="hidden" name="book_id[]" value="'+objItembooks.book_id+'">'
                                        )
                                    });
                                });
                                $('#btnDelete').prop('hidden',false);
                            }
                        })
                        .catch(function (error) {
                        });
                }
            }

        });



    </script>

    <script src="{{ asset('static1/vue/axios.min.js') }}"></script>
    <script src="{{ asset('views/library/books/stock/index.js') }}"></script>
    <script>
     /*   $(".modal").on("show.bs.modal", function () {
            $(".modal-backdrop").hide();
        });*/
        $(function () {

            $('#saveVendor').click(function (e) {
                e.preventDefault();
                let vendorName    =   $('#vendorName').val();
                let vendorEmail       =   $('#vendorEmail').val();
                let vendorPhone       =   $('#vendorPhone').val();
                let vendorType     =   $('#vendorType').val();
                let vendorAddress        =   $('#vendorAddress').val();
                if(vendorName!=="" && vendorEmail!=="" && vendorPhone!=="" && vendorType!=="" && vendorAddress!==""){
                    console.log(vendorName,vendorEmail,vendorPhone,vendorType,vendorAddress);
                    axios({
                        method  : 'post',
                        url     : "{{route('save-vendor-book-stock-view')}}",
                        data: {
                            vendorName: vendorName,
                            vendorEmail: vendorEmail,
                            vendorPhone: vendorPhone,
                            vendorType: vendorType,
                            vendorAddress: vendorAddress,
                        },
                    })
                        .then(function (response) {
                            let status  =   response.data.status;
                            if(status=="success") {
                                let myVal = response.data.vendor;
                                $('#vendor').append('<option value="' + myVal.v_id + '" selected>' + myVal.v_name + '</option>');
                                $('#myNewVendorModal').modal('toggle');
                            }
                            else {
                                alert(response.data.message);
                            }
                        })
                        .catch(function (error) {

                        })
                }
                else{
                    alert("Please fill up all required fields");
                }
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });

    </script>
@endsection
