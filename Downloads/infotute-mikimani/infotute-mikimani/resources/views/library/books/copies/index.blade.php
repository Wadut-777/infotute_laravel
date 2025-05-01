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
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Library Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('view.book.stocks')}}">Book Stock Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Book Copy List</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Book Copy List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <form action="{{route("print-barcode")}}" method="post" target="_blank">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-6" align="left" style="padding-bottom: 10px">
                                                        <h4>Book Name :
                                                            <span class="tooltip--triangle" data-tooltip="Click to View Book Details">
                                                            <b onclick="viewBookDetails('{{ Hashids::encode($bookDetails->book_id) }}')">{{ $bookDetails->book_title }}</b>
                                                        </span>
                                                        </h4>
                                                    </div>
                                                    <div class="col-6" align="right" style="padding-bottom: 10px">
                                                        <div class="btn-group mt-2 mb-2" style="">
                                                            <input type="hidden" name="book_id" value="{{ Hashids::encode($bookDetails->book_id) }}">
                                                            <button type="submit" class="btn btn-primary" style="margin-right: 2%">Print Barcode</button>
                                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                                                Status <span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu" role="">
                                                                <li><a href="{{ route("view.book.copies", ['status' => 'all',Hashids::encode($bookDetails->book_id)]) }}">All</a></li>
                                                                <li><a href="{{ route("view.book.copies", ['status' => 'issued',Hashids::encode($bookDetails->book_id)]) }}">Issued</a></li>
                                                                <li><a href="{{ route("view.book.copies", ['status' => 'available',Hashids::encode($bookDetails->book_id)]) }}">Available</a></li>
                                                                {{--                                                        <li><a href="{{ route("view.book.copies", ['status' => 'damaged',Hashids::encode($bookDetails->book_id)]) }}">Damaged</a></li>--}}
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table id="myTable" class="table table-bordered table-striped display text-nowrap w-100 data-table">
                                                        <thead style="text-align: center">
                                                        <tr>
                                                            <th scope="col" rowspan="2" class="align-text-top">#</th>
                                                            <th scope="col" rowspan="2" class="align-text-top">
                                                                Select All <input type="checkbox" class="enableAllAbi">
                                                            </th>
                                                            <th scope="col" rowspan="2" class="align-text-top">Book Unique ID</th>
                                                            <th scope="col" rowspan="2" class="align-text-top">Barcode</th>
                                                            <th scope="col" rowspan="2" class="align-text-top">Vendor</th>
                                                            <th scope="col" rowspan="2" class="align-text-top">Unit Price</th>
                                                            <th scope="col" colspan="2" class="align-text-top">Discount</th>
                                                            <th scope="col" rowspan="2" class="align-text-top">Book Copy Status</th>
                                                            <th scope="col" rowspan="2" class="align-text-top">Action</th>
                                                        </tr>
                                                        <tr>
                                                            <th>In %</th>
                                                            <th>In INR</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($bookCopyDetails as $bookCopy)

                                                            <tr id="copy{{$bookCopy->book_copy_id}}">
                                                                <th scope="row">{{ $loop->iteration }}</th>
                                                                <td>
                                                                    <input type="checkbox" class="checkMeAbi" name="book_copy[]" value="{{$bookCopy->book_copy_id}}">
                                                                </td>
                                                                <td id="unique{{$bookCopy->book_copy_id}}">{{ $bookCopy->book_copy_unique_id }}</td>
                                                                <td><img style="width: 50%;" src="data:image/png;base64,{{\Milon\Barcode\DNS1D::getBarcodePNG(strval($bookCopy->book_copy_unique_id), 'C39')}}" alt="barcode" /></td>
                                                                <td class="text-center" id="vendor{{$bookCopy->book_copy_id}}">{{ $bookCopy->vendor_name }}</td>
                                                                <td class="text-right" id="unit{{$bookCopy->book_copy_id}}">{{ sprintf("%.2f",$bookCopy->book_unit_price) }}</td>
                                                                <td class="text-right" id="discount{{$bookCopy->book_copy_id}}">{{ $bookCopy->bsh_discount_in_amount ? sprintf("%.2f", $bookCopy->bsh_discount_in_amount) : 'NA' }}</td>
                                                                <td class="text-right" id="percent{{$bookCopy->book_copy_id}}">{{ $bookCopy->bsh_discount_in_percentage ? sprintf("%.2f",$bookCopy->bsh_discount_in_percentage) : 'NA' }}</td>
                                                                <td class="text-center" id="status{{$bookCopy->book_copy_id}}">
                                                                    @switch($bookCopy->book_copy_status)
                                                                        @case('booked')
                                                                        <span class="badge badge-pill badge-warning">booked</span>
                                                                        @break

                                                                        @case('issued')
                                                                        <span class="badge badge-pill badge-info">issued</span>
                                                                        @break

                                                                        @case('lost')
                                                                        <span class="badge badge-pill badge-dark">lost</span>
                                                                        @break

                                                                        @case('stolen')
                                                                        <span class="badge badge-pill badge-danger">stolen</span>
                                                                        @break

                                                                        @case('available')
                                                                        <span class="badge badge-pill badge-success">available</span>
                                                                        @break
                                                                    @endswitch()
                                                                    @foreach($bookCopyCondition as $condition)
                                                                        @if($condition->book_copy_id == $bookCopy->book_copy_id)
                                                                            <span class="badge badge-pill badge-danger">{{$condition->book_copy_condition}}</span>
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                                <td align="center">

                                                                    {{--                                                                <button class="btn btn-outline-warning">View</button>--}}
                                                                    {{--                                                                <button class="btn btn-outline-info" id="editBookCopy{{$bookCopy->book_copy_id}}" data-toggle="modal" onclick="editBook({{$bookCopy->book_copy_id}})" data-target="#editBookCopy">Edit</button>--}}
                                                                    <a class="tooltip--triangle" data-tooltip="delete" id="deleteCopy" data-toggle="modal" onclick="deleteBookCopy({{$bookCopy->book_copy_id}})" data-target="#deleteBookCopy"><i class="fa fa-trash" style="color: red"></i></a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                {{--@php
                                                    $links = $bookCopyDetails->links();
                                                    $patterns = '#\?page=#';

                                                    $replacements = url()->current().'/?page=';
                                                    $one = preg_replace($patterns, $replacements, $links);

                                                    $pattern2 = '#page/([1-9]+[0-9]*)/page/([1-9]+[0-9]*)#';
                                                    $replacements2 = '/page=$2';
                                                    $paginate_links = preg_replace($pattern2, $replacements2, $one);
                                                    echo $paginate_links;
                                                @endphp--}}
                                                {{--{{ $bookCopyDetails->links() }}--}}
                                            </form>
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

    <!--add publisher-->
    <div id="addPublisher" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add Publisher</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save-publisher-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="jobId" id="authId" >

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Publisher Name</label>
                                <input type="text" class="form-control" id="pub" name="publisherName" placeholder="Enter Publisher Name" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Phone No</label>
                                <input type="text" class="form-control" id="phone" name="phoneNo" placeholder="Enter Phone Number" minlength="10" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Id">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Address</label>
                                <textarea class="form-control" id="pub" name="address" placeholder="Enter Address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Additional Note</label>
                                <textarea class="form-control" id="pub" name="additionalNote" placeholder="Enter Additional Note"></textarea>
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

    <!--edit publisher-->
    <div id="editPublisher" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Add Publisher</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('edit-publisher-post') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="publisherId" id="pubId" >

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Publisher Name</label>
                                <input type="text" class="form-control" id="name" name="publisherName" placeholder="Enter Publisher Name" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Phone No</label>
                                <input type="text" class="form-control" id="pPhone" name="phoneNo" placeholder="Enter Phone Number" minlength="10" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Email</label>
                                <input type="email" class="form-control" id="pEmail" name="email" placeholder="Enter Email Id">
                            </div>
                        </div>
                        <div class="col-6">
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
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Address</label>
                                <textarea class="form-control" id="address" name="address" placeholder="Enter Address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label class="form-control-label">Additional Note</label>
                                <textarea class="form-control" id="note" name="additionalNote" placeholder="Enter Additional Note"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" >Update</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- book Details-->
    <div id="viewBookDetailsModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Publisher Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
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
                        <div class="col-2 head" align="left">Book Status</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="viewBookStatus"></span></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>




@endsection

@section('custom-script')

    <script>

        function deleteBookCopy(cId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Book Copy! you will not be able to recover this action",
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
                        url      : "{{route('delete.book.copy')}}",
                        dataType : "json",
                        data: {
                            copyId     :   cId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {
                                console.log("Item disabled successfully");
                                $('#copy' + cId).remove();

                                Swal.fire(
                                    'Deleted!',
                                    'Book Copy Deleted!',
                                    'success'
                                )

                            }
                            else if (response.status==="issued") {
                                Swal.fire(
                                    'Error!',
                                    'Book copy issued. Cannot be deleted!!',
                                    'error'
                                )
                            }
                            else if (response.status==="repairing") {
                                Swal.fire(
                                    'Error!',
                                    'Book copy damaged or sent for repairing. Cannot be deleted!!',
                                    'error'
                                )
                            }
                            else if (response.status==="not_exist") {
                                Swal.fire(
                                    'Error!',
                                    'Book copy does not exists',
                                    'error'
                                )
                            }
                            else if (response.status==="fail") {
                                Swal.fire(
                                    'Error!',
                                    'Cannot delete Book Copy',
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

            // $("#delCopyId").val(cId);
            // $('#deleteBookCopy').modal('show');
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
                        viewBookDescriptionRef.text(data.bookDetails.book_description);
                        viewBookRemarkRef.text(data.bookDetails.book_remarks);
                        for(let i in data.bookAuthors){
                            if (data.bookAuthors.hasOwnProperty(i)) {
                                bookAuthorCSV += data.bookAuthors[i].a_name + ', ';
                            }
                        }

                        viewBookAuthorRef.text(bookAuthorCSV.substring(0,bookAuthorCSV.lastIndexOf(", ")));
                        viewPublisherRef.text(data.bookDetails.p_name);
                        if(data.bookDetails.book_cover){
                            let bookCoverUrl = '{{ asset('storage/library/books/cover_photo/') }}/'+data.bookDetails.book_cover,
                                viewBookCoverPhotoContent = '<a href="'+bookCoverUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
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
                            let viewBookSoftCopyContent = '<a href="'+bookSoftCopyUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            viewSoftCopyRef.html(viewBookSoftCopyContent);
                        }else{
                            viewSoftCopyRef.text('NA');
                        }

                        if(data.bookDetails.book_e_pub){
                            let bookEPUBUrl = '{{ asset('storage/library/books/e_pub/') }}/'+data.bookDetails.book_e_pub;
                            let viewBookEPUBContent = '<a href="'+bookEPUBUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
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
                                    let viewDynamicFileContent = '<a href="'+dynamicFileUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';;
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

        function publisher(pId)
        {
            axios({
                method: 'get',
                url: "{{route('publisher-detail')}}",
                params: {
                    id: pId,
                },
            })
                .then(function (response) {

                    $("#pubId").val(pId);
                    $("#name").val(response.data.publisher.p_name);
                    $("#pPhone").val(response.data.publisher.p_phone);
                    $("#pEmail").val(response.data.publisher.p_email);
                    $("#address").val(response.data.publisher.p_address);
                    $("#note").val(response.data.publisher.p_note);
                    $("#status").val(response.data.publisher.status);
                    $('#editPublisher').modal('show');

                })
                .catch(function (error) {

                })
        }


        function publisherDetail(pId)
        {
            let id = pId;
            axios({
                method: 'get',
                url: "{{route('publisher-detail')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

                    $('#mPubName').text();
                    $('#mPubPh').text();
                    $('#mqPubEmail').text();
                    $('#mPubAdd').text();
                    $('#mPubNote').text();

                    $("#pId").val(id);
                    $('#mPubName').text(response.data.publisher.p_name);
                    $('#mPubPh').text(response.data.publisher.p_phone);
                    $('#mqPubEmail').text(response.data.publisher.p_email);
                    $('#mPubAdd').text(response.data.publisher.p_address);
                    $('#mPubNote').text(response.data.publisher.p_note);

                    // $('#mapplicablefor').text(response.data.trainer);
                    $('#publisherDetailsModal').modal('show');

                })
                .catch(function (error) {

                })
        }


        function deletePublisher(pId)
        {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Publisher! you will not be able to recover this action",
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
                        url      : "{{route('delete-publisher-post')}}",
                        dataType : "json",
                        data: {
                            publisherId     :   pId,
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

            $('.enableAllAbi').click(function () {
                if ($(this).is(':checked')){
                    $('#myTable').find(".checkMeAbi").prop("checked",true);
                }
                else{
                    $('#myTable').find(".checkMeAbi").prop("checked",false);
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
                            targets: [0, 1,-1], // column or columns numbers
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
