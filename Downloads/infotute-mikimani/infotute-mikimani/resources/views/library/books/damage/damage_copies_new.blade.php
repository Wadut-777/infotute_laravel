@extends('layouts_new.master')

@section('title')
    Book Copy List
@endsection

@section('custom-style')
@endsection

@section('main-content')

{{--    @include('shared.toasts')--}}

    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Book Copies</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Library</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('view.all.book.list') }}">Book</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('view.book.stocks') }}">Stocks</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Copies</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">

                @if(count($errors)>0)
                    <div class="alert alert-danger col-sm-8 text-center">
                        <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">&times;</a>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>
                                    <strong>{{$error}} </strong>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success col-sm-8 text-center" style="margin-top: 13px">
                        <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">&times;</a>

                        {{session('success')}}
                    </div>
                @endif
                @if(session('fail'))
                    <div class="alert alert-danger col-sm-8 text-center" style="margin-top: 13px">
                        <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">&times;</a>

                        {{session('fail')}}
                    </div>
                @endif


                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title">
                            Book Name : <span data-bs-toggle="tooltip" data-placement="top" data-title="Click to View Book Details" >
                                <b onclick="viewBookDetails('{{ Hashids::encode($bookDetails->book_id) }}')">{{ $bookDetails->book_title }}</b>
                            </span>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col" rowspan="2" class="align-text-top">#</th>
                                    <th scope="col" rowspan="2" class="align-text-top">Book Unique ID</th>
                                    <th scope="col" rowspan="2" class="align-text-top">Vendor</th>
                                    <th scope="col" rowspan="2" class="align-text-top">Unit Price</th>
                                    <th scope="col" colspan="2" class="align-text-top">Discount</th>
                                    <th scope="col" rowspan="2" class="align-text-top">Book Copy Status</th>
                                    <th scope="col" rowspan="2" class="align-text-top">Book Copy remarks</th>
                                    <th scope="col" rowspan="2" class="align-text-top">Action</th>
                                </tr>
                                <tr>
                                    <th>In %</th>
                                    <th>In INR</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($bookCopyDetails as $bookCopy)

                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td id="unique{{$bookCopy->book_copy_id}}">{{ $bookCopy->book_copy_unique_id }}</td>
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

                                                {{--@default--}}
                                                {{--<span class="badge badge-pill badge-success">available</span>--}}
                                                {{--@break--}}
                                            @endswitch()
                                            @foreach($bookCopyCondition as $condition)
                                                @if($condition->book_copy_id == $bookCopy->book_copy_id)
                                                    <span class="badge badge-pill badge-danger">{{$condition->book_copy_condition}}</span>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            {{$bookCopy->bcc_remarks}}
                                        </td>
                                        <td>
                                            <button class="btn btn-outline-warning">View</button>
                                            <button class="btn btn-outline-info" id="editBookCopy{{$bookCopy->book_copy_id}}" data-bs-toggle="modal" onclick="editBook({{$bookCopy->book_copy_id}})" data-bs-target="#editBookCopy">Edit</button>
                                            <button class="btn btn-outline-danger" id="deleteCopy" data-bs-toggle="modal" onclick="deleteBookCopy({{$bookCopy->book_copy_id}})" data-bs-target="#deleteBookCopy">Delete</button>
                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                            {{ $bookCopyDetails->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="viewBookDetailsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="font-bold text-white mb-0">Book Details</h5>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <label for="viewBookTitle"><b>Book Title :  </b></label>
                                <span id="viewBookTitle"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label for="viewBookDescription"><b>Book Description : </b></label>
                                <span id="viewBookDescription"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label for="viewBookRemark"><b>Book Remark : </b> </label>
                                <span id="viewBookRemark"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="viewBookAuthor"><b>Book Author(s) : </b></label>
                                <span id="viewBookAuthor"></span>
                            </div>
                            <div class="col-6">
                                <label for="viewPublisher"><b>Publisher : </b> </label>
                                <span id="viewPublisher"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="viewCoverPhoto"><b>Cover Photo : </b> </label>
                                <span id="viewCoverPhoto"></span>
                            </div>
                            <div class="col-6">
                                <label for="viewISBN"><b>ISBN : </b> </label>
                                <span id="viewISBN"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="viewBookCategory"><b>Book Category : </b></label>
                                <span id="viewBookCategory"></span>
                            </div>
                            <div class="col-6">
                                <label for="viewBookType"><b>Book Type : </b> </label>
                                <span id="viewBookType"></span>
                            </div>
                        </div>

                        {{--   Custom book Field --}}
                        <div id="viewCustomFields">

                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="viewSoftCopy"><b>Soft Copy : </b> </label>
                                <span id="viewSoftCopy"></span>
                            </div>
                            <div class="col-6">
                                <label for="viewEPUB"><b>EPUB : </b> </label>
                                <span id="viewEPUB"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="viewBookStatus"><b>Book Status : </b></label>
                                <span id="viewBookStatus"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{--delete book copy--}}
    <div class="modal fade" id="deleteBookCopy" role="dialog" style="margin-top: 50px">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" style="color: black">Delete Book Copy</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>

                <br>
                <div style="padding: 20px">
                    <h5> Are you sure ? <br> You want to delete book copy permanently.</h5>
                </div>
                <form action="{{ route('delete.book.copy') }}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <input type="hidden" name="copyId" id="delCopyId">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" >Yes</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">No</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



    {{--edit book copy--}}
    {{--<div class="modal fade" id="editBookCopy" tabindex="-1" role="dialog" aria-labelledby="addBookStockModalTitle" aria-hidden="true">--}}
    {{--<div class="modal-dialog modal-dialog-centered modal-lg" role="document">--}}
    {{--<div class="modal-content">--}}
    {{--<div class="modal-header bg-info">--}}
    {{--<h5 class="modal-title text-white" id="addBookStockModalTitle">Edit Book Copy Details</h5>--}}
    {{--<button type="button" class="close" data-dismiss="modal" aria-label="Close">--}}
    {{--<span aria-hidden="true">&times;</span>--}}
    {{--</button>--}}
    {{--</div>--}}

    {{--<form method="POST" action="{{ route('add.book.stock') }}" enctype="multipart/form-data">--}}
    {{--{{ csrf_field() }}--}}

    {{--<div class="modal-body">--}}
    {{--<div class="row">--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}

    {{--<label for="bookTitle">Book Title <span class="text-danger">*</span></label>--}}
    {{--<select name="bookTitle" id="bookTitle" class="form-control" ref="bookTitle" @change="checkNShowBookStockQuantity($event)" data-url="{{ route('check.n.show.book.stock.quantity',':bookRef') }}" required>--}}
    {{--@if($bookList->count())--}}
    {{--<option value="">Please select a book</option>--}}
    {{--@foreach($bookList as $book)--}}

    {{--<option value="{{ Hashids::encode($book->book_id) }}">{{ $book->book_title }}</option>--}}

    {{--@endforeach--}}

    {{--@else--}}

    {{--<option value="" disabled>No Book Available</option>--}}

    {{--@endif--}}
    {{--</select>--}}
    {{--</div>--}}
    {{--</div>--}}

    {{--</div>--}}
    {{--<div class="row">--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="uniqueId">Book Copy Unique ID Prefix<span class="text-danger">*</span></label>--}}
    {{--<input type="text" name="uniqueId" id="uniqueId" class="form-control" placeholder="" required>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="vendor">Vendor <span class="text-danger">*</span></label>--}}
    {{--<select name="vendor" id="vendor" class="form-control" ref="bookVendor" required>--}}
    {{--@if($vendorList->count())--}}
    {{--<option value="">Please select a vendor</option>--}}
    {{--@foreach($vendorList as $vendor)--}}
    {{--<option value="{{ Hashids::encode($vendor->id) }}">{{ $vendor->vendor_name }}</option>--}}
    {{--@endforeach--}}
    {{--@else--}}
    {{--<option value="" disabled>No vendor Available</option>--}}
    {{--@endif--}}
    {{--</select>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="row">--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="unitPrice">Unit Price <span class="text-danger">*</span></label>--}}
    {{--<input type="text" class="form-control" name="bookUnitPrice" id="unitPrice" v-model="bookUnitPrice" @blur="changeToNumber($event)" @change="calculateTotalPrice" required>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="vendor">Copy Status <span class="text-danger">*</span></label>--}}
    {{--<select name="vendor" id="copyStatus" class="form-control" ref="bookVendor" required>--}}
    {{--@if($vendorList->count())--}}
    {{--<option value="">Please select a vendor</option>--}}
    {{--@foreach($vendorList as $vendor)--}}
    {{--<option value="{{ Hashids::encode($vendor->id) }}">{{ $vendor->vendor_name }}</option>--}}
    {{--@endforeach--}}
    {{--@else--}}
    {{--<option value="" disabled>No vendor Available</option>--}}
    {{--@endif--}}
    {{--</select>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="row">--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="bookDiscount">Discount (optional)</label>--}}
    {{--<div class="input-group">--}}
    {{--<input type="text" id="bookDiscount" name="bookDiscount" aria-label="book discount" class="form-control" placeholder="Enter discount amount in % or INR" v-model="bookDiscount" @keyup="calculateTotalPrice" @change="checkDiscountType($event)" @blur="changeToNumber($event)">--}}
    {{--<select class="custom-select form-control" id="bookDiscountInOption" name="bookDiscountInOption" @change="checkNChangeBookDiscount($event)" v-model="bookDiscountInOption">--}}
    {{--<option value="percent" selected>in %</option>--}}
    {{--<option value="inr">in INR</option>--}}
    {{--</select>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="totalStockPrice">Total Price</label>--}}
    {{--<input type="text" class="form-control" name="totalStockPrice" id="totalStockPrice" v-model="totalStockPrice" disabled>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="row">--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="invoiceCopy">Invoice Copy (optional)</label>--}}
    {{--<input type="file" name="invoiceCopy" id="invoiceCopy" class="form-control">--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="col-6">--}}
    {{--<div class="form-group">--}}
    {{--<label for="bookStockRemarks">Remarks (optional)</label>--}}
    {{--<textarea name="bookStockRemarks" id="bookStockRemarks" class="form-control"></textarea>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--<div class="modal-footer">--}}
    {{--<button type="reset" @click="resetData" class="btn btn-outline-secondary">Clear</button>--}}
    {{--<button type="submit" class="btn btn-outline-success"><b>Submit</b></button>--}}
    {{--</div>--}}
    {{--</form>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}

@endsection

@section('custom-script')
    <script src="{{ asset('static1/vue/axios.js') }}"></script>
    <script>


        function searchCopy(id) {
            console.log(id);
            console.log($('#bookCopyStatusSearch').val());

            let status = $('#bookCopyStatusSearch').val();

            var url = '{{--{{ route("view.book.copies", [":status",":id"]) }}--}}';

            url2 = url.replace(':status', status);
            url1 = url2.replace(':id', id);

            window.location.href=url1;

            // window.location.href = 'view.book.copies' + status + id;
            {{--$.ajax({--}}
            {{--type: 'get',--}}
            {{--url: '{{ route('view.book.copies') }}',--}}
            {{--dataType: 'JSON',--}}
            {{--data:--}}
            {{--{--}}
            {{--bookId: id,--}}
            {{--status : status--}}
            {{--},--}}
            {{--success: function (data) {--}}
            {{--console.log(data.copy);--}}
            {{--if (data.status === 'success') {--}}
            {{--location.reload();--}}
            {{--}--}}
            {{--}--}}
            {{--});--}}

        }

        function deleteBookCopy(cId)
        {
            $("#delCopyId").val(cId);
            $('#deleteBookCopy').modal('show');
        }

        function editBook(id) {

            let EditBookCopy = $('#editBookCopy');
            let copyUniqueId = $('#uniqueId'),
                vendorId = $('#vendor'),
                copyUnitPrice = $('#unitPrice'),
                copyStatus = $('#copyStatus');
            // viewPublisherRef = $('#viewPublisher'),
            // viewCoverPhotoRef = $('#viewCoverPhoto'),
            // viewISBNRef = $('#viewISBN'),
            // viewBookCategoryRef = $('#viewBookCategory'),
            // viewCustomFields = $('#viewCustomFields'),
            // viewBookTypeRef = $('#viewBookType'),
            // viewSoftCopyRef = $('#viewSoftCopy'),
            // viewEPUBRef = $('#viewEPUB'),
            // viewBookStatusRef = $('#viewBookStatus');
            let bookStatusContent = "",
                bookTypeContent = "",
                bookAuthorCSV = '';

            $.ajax({
                type: 'get',
                url: '{{ route('get.book.copy.details') }}',
                dataType: 'JSON',
                data: { copyId:id },
                success: function(data){
                    console.log(data.copy);
                    if(data.status === 'success'){
                        copyUniqueId.text(data.copy.book_copy_unique_id);
                        // vendorId.text(data.copy.book_description);
                        // copyUnitPrice.text(data.bookDetails.book_remarks);
                        // for(let i in data.bookAuthors){
                        //     if(data.bookAuthors.hasOwnProperty(i)) {
                        //         bookAuthorCSV += data.bookAuthors[i].a_name + ', ';
                        //     }
                        // }

                        {{--copyStatus.text(bookAuthorCSV.substring(0,bookAuthorCSV.lastIndexOf(", ")));--}}
                        {{--viewPublisherRef.text(data.bookDetails.p_name);--}}
                        {{--if(data.bookDetails.book_cover){--}}
                        {{--let bookCoverUrl = '{{ asset('storage/library/books/cover_photo/') }}/'+data.bookDetails.book_cover,--}}
                        {{--viewBookCoverPhotoContent = '<a href="'+bookCoverUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';--}}
                        {{--viewCoverPhotoRef.html(viewBookCoverPhotoContent);--}}
                        {{--}else{--}}
                        {{--viewCoverPhotoRef.text('NA');--}}
                        {{--}--}}

                        {{--viewISBNRef.text(data.bookDetails.book_isbn);--}}
                        {{--viewBookCategoryRef.text(data.bookDetails.book_cat_name);--}}
                        {{--switch(data.bookDetails.book_type){--}}
                        {{--case 'both':--}}
                        {{--bookTypeContent = "Hard copy & Digital";--}}
                        {{--break;--}}
                        {{--case 'digital':--}}
                        {{--bookTypeContent = "Digital";--}}
                        {{--break;--}}
                        {{--default :--}}
                        {{--bookTypeContent = "Hard Copy";--}}
                        {{--break;--}}
                        {{--}--}}
                        {{--viewBookTypeRef.text(bookTypeContent);--}}
                        {{--if(data.bookDetails.book_soft_copy != null){--}}

                        {{--let bookSoftCopyUrl = '{{ asset('storage/library/books/soft_copy/') }}/'+data.bookDetails.book_soft_copy;--}}
                        {{--let viewBookSoftCopyContent = '<a href="'+bookSoftCopyUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';--}}
                        {{--viewSoftCopyRef.html(viewBookSoftCopyContent);--}}
                        {{--}else{--}}
                        {{--viewSoftCopyRef.text('NA');--}}
                        {{--}--}}

                        {{--if(data.bookDetails.book_e_pub){--}}
                        {{--let bookEPUBUrl = '{{ asset('storage/library/books/e_pub/') }}/'+data.bookDetails.book_e_pub;--}}
                        {{--let viewBookEPUBContent = '<a href="'+bookEPUBUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';--}}
                        {{--viewEPUBRef.html(viewBookEPUBContent);--}}
                        {{--}else{--}}
                        {{--viewEPUBRef.text('NA');--}}
                        {{--}--}}
                        {{--if(data.bookDetails.book_status === 'available'){--}}
                        {{--bookStatusContent = "<span class='badge badge-pill badge-success'>"+data.bookDetails.book_status+"</span>";--}}
                        {{--}else{--}}
                        {{--bookStatusContent = "<span class='badge badge-pill badge-danger'>"+data.bookDetails.book_status+"</span>";--}}
                        {{--}--}}

                        {{--let dynamicFieldContents='';--}}
                        {{--for(let loopIteration in data.dynamicFieldContents){--}}
                        {{--if (data.dynamicFieldContents.hasOwnProperty(loopIteration)) {--}}

                        {{--if(loopIteration === '0'){--}}
                        {{--dynamicFieldContents += '<div class="row">\n';--}}
                        {{--}--}}

                        {{--if(data.dynamicFieldContents[loopIteration].field_type === 'file'){--}}
                        {{--let dynamicFileUrl = '{{ asset('/storage/library/books/dynamic_files') }}/'+data.bookDetails.book_id+'/'+data.dynamicFieldContents[loopIteration].dynamic_field_value;--}}
                        {{--let viewDynamicFileContent = '<a href="'+dynamicFileUrl+'" class="btn btn-outline-warning" target="_blank" data-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';;--}}
                        {{--dynamicFieldContents += '    <div class="col-6">\n' +--}}
                        {{--'        <label for=""><b>'+data.dynamicFieldContents[loopIteration].label_name+' : </b> </label>\n' +--}}
                        {{--'        <span id="">'+viewDynamicFileContent+'</span>\n' +--}}
                        {{--'    </div>';--}}
                        {{--}else{--}}

                        {{--dynamicFieldContents += '    <div class="col-6">\n' +--}}
                        {{--'        <label for=""><b>'+data.dynamicFieldContents[loopIteration].label_name+' : </b> </label>\n' +--}}
                        {{--'        <span id="">'+data.dynamicFieldContents[loopIteration].dynamic_field_value+'</span>\n' +--}}
                        {{--'    </div>';--}}
                        {{--}--}}
                        {{--if(loopIteration !== '0' && loopIteration%2 !== 0){--}}
                        {{--dynamicFieldContents += '\n</div>' +--}}
                        {{--'\n<div class="row">\n';--}}
                        {{--}--}}

                        {{--if(data.dynamicFieldContents.length === loopIteration){--}}
                        {{--dynamicFieldContents += '\n</div>';--}}
                        {{--}--}}
                        {{--}--}}
                        {{--}--}}

                        // viewCustomFields.html( dynamicFieldContents );
                        //
                        // viewBookStatusRef.html(bookStatusContent);
                    }
                },
                error: function(){

                }
            });
            EditBookCopy.modal('show');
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
                                viewBookCoverPhotoContent = '<a href="'+bookCoverUrl+'" class="btn btn-outline-warning" target="_blank" data-bs-toggle="tooltip" data-placement="top" title="Previously uploaded file">View</a>';
                            viewCoverPhotoRef.html(viewBookCoverPhotoContent);
                        }else{
                            viewCoverPhotoRef.text('NA');
                        }

                        viewISBNRef.text(data.bookDetails.book_isbn);
                        viewBookCategoryRef.text(data.bookDetails.book_cat_name);
                        switch(data.bookDetails.book_type){
                            case 'both':
                                bookTypeContent = "Hard copy & Digital";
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

        let app = new Vue({
            el: '#app',
            data:{
                bookList: 'test'
            }
        });
    </script>
@endsection
