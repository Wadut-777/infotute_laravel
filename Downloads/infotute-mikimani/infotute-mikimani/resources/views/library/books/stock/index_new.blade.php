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
           /* margin-top: 14%; */
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }
        .tooltip-toggle::before {
            width: 150px;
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
                            <img src="{{asset("/new_UI/images/Book Stock Management.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Book Stock Management</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <h5 class="box-header" style="border-bottom: 1px solid #eae9e9">Book Stock List</h5>
                <div class="box-body">
                    <div align="right">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBookStockModal">
                            <i class="fs-6" data-feather="plus"></i>
                            <div class="d-inline pt-1">Add Book Stock</div>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th class="wd-15p">Sl No.</th>
                                <th class="wd-15p">Book Name</th>
                                <th class="wd-15p">Vendor(s)</th>
                                <th class="wd-15p">Quantity</th>
                                <th class="wd-15p">Total Price</th>
                                <th class="wd-15p">Entry Date(Latest)</th>
                                <th class="wd-15p">Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @if(!$bookStocksList->isempty())
                                @foreach($bookStocksList as $bookStock)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $bookStock->book_title }}</td>
                                        <td>
                                            @php $previousVendor = [] @endphp
                                          {{--  @foreach($stockVendorList as $stockVendor)
                                                @if($stockVendor->book_stock_id === $bookStock->book_stock_id
                                                                        && !in_array($stockVendor->vendor_name,$previousVendor)
                                                                         )
                                                    @php $previousVendor[] = $stockVendor->vendor_name @endphp
                                                    <span class="badge badge-pill badge-info">{{ $stockVendor->vendor_name }}</span>
                                                @endif
                                            @endforeach--}}
                                            <span class="badge badge-pill badge-info">{{ \App\Services\MyHelper::getstockVendorList($bookStock->book_stock_id) }}</span>
                                        </td>
                                        <td class="text-center">{{--{{ $bookStock->total_quantity }} --{{$bookStock->book_id}}--{{$bookStock->book_stock_id}}---}}
                                        {{ \App\Services\MyHelper::getCountTotalBook($bookStock->book_id,$bookStock->book_stock_id) }}</td>
                                        <td class="text-right">{{ sprintf('%.2f',$bookStock->total_price) }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($bookStock->stock_entry_date)->format('d-m-Y') }}</td>
                                        <td align="center">
                                            <a href="{{ route('view.book.copies',['status' => 'all', 'bookId' => Hashids::encode($bookStock->book_id),$bookStock->book_stock_id]) }}" class="tooltip-toggle" data-tooltip="View Book Copies"  data-placement="top"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>&nbsp;
                                            <a onclick="openBookStockModal(this,'{{ Hashids::encode($bookStock->book_id) }}','{{ $bookStock->total_quantity }}')" class="tooltip-toggle" data-tooltip="Restock"><i class="glyphicon glyphicon-refresh" style="color: #0b7ec4;font-size: 17px"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                        @unless($bookStocksList->count())
                            <div class="alert alert-danger text-center" role="alert">
                                No Book available in stocks !!!
                            </div>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!--add stock-->
    <div id="addStockModalFormDiv">
        <div class="modal" id="addBookStockModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Add Book Stock</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="container"></div>
                    <form action="{{ route('add.book.stock') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Title</label>
                                        <select name="bookTitle" id="bookTitle" class="form-control select2" ref="bookTitle" @change="checkNShowBookStockQuantity($event)" data-url="{{ route('check.n.show.book.stock.quantity',':bookRef') }}" required style="width: 100%">
                                            @if($bookList->count())
                                                <option value="">Please select a book</option>
                                                @foreach($bookList as $book)
                                                    <option value="{{ Hashids::encode($book->book_id) }}">{{ $book->book_title }}</option>
                                                @endforeach
                                            @else
                                                <option value="" disabled>No Book Available</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-8 col-sm-8">
                                                <span style="color: #FF0000"> * </span><label class="text-success form-label">Vendor</label>
                                            </div>
                                            <div class="col-md-4 col-sm-4 float-right">
                                                <button class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#myNewVendorModal"> + new</button>
                                            </div>
                                        </div>
                                        <select name="vendor" id="vendor" class="form-control select2" ref="bookVendor" required style="width: 100%">
                                            {{--@if($vendorList->count())--}}
                                            <option value="" disabled selected hidden>Please select a vendor</option>
                                            @foreach($vendorList as $vendor)
                                                <option value="{{ Hashids::encode($vendor->id) }}">{{ $vendor->vendor_name }}</option>
                                            @endforeach
                                            {{--@else
                                                <option value="" disabled>No vendor Available</option>
                                            @endif--}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Stock Entry Date</label>
                                        <input type="text" name="stockEntryDate" id="stockEntryDate" class="form-control my_date_picker" value="{{Carbon\Carbon::now()->format('d-m-Y')}}" placeholder="" required>
                                    </div>
                                </div>
                                {{--<div class="col-6" id="bookCopyUniqueIdPrefixParent" ref="bookCopyUniqueIdPrefixParent">--}}
                                <div class="col-6" id="" ref="">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Book Copy Unique ID Prefix</label>
                                        <input type="text" name="bookCopyUniqueIdPrefix" id="bookCopyUniqueIdPrefix" class="form-control" @focus="showDefaultUniqueIdPrefix" @blur="removeWhiteSpace($event)" :placeholder="bookCopyUniqueIdPrefixPH">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label"> Stock Quantity</label>
                                        <span id="currentStockCount" ref="currentStockCount"></span>
                                        <input type="number" class="form-control" name="bookQuantity" id="bookQuantity" v-model="bookQuantity" @keyup="calculateTotalPrice" @blur="changeToNumber($event)" min="1" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Unit Price</label>
                                        <input type="text" class="form-control" name="bookUnitPrice" id="bookUnitPrice" v-model="bookUnitPrice" @blur="changeToNumber($event)" @change="calculateTotalPrice" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <label class="text-success form-label">Discount</label>
                                    <div class="input-group">
                                        <input type="text" style="width: 270px" id="bookDiscount" name="bookDiscount" aria-label="book discount" class="form-control" placeholder="Enter discount amount in % or INR" v-model="bookDiscount" @keyup="calculateTotalPrice" @change="checkDiscountType($event)" @blur="changeToNumber($event)">
                                        <div class="input-group-append" style="height: 37px">
                                            <select class="custom-select form-control" id="bookDiscountInOption" name="bookDiscountInOption" @change="checkNChangeBookDiscount($event)" v-model="bookDiscountInOption">
                                                <option value="percent" selected>in %</option>
                                                <option value="inr">in INR</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label">Total Price</label>
                                        <input type="text" class="form-control" name="totalStockPrice" id="totalStockPrice" v-model="totalStockPrice" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Invoice Copy</label>
                                        <input type="file" name="invoiceCopy" id="invoiceCopy" class="form-control">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Remarks</label>
                                        <textarea name="bookStockRemarks" id="bookStockRemarks" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="reset" @click="resetData" class="btn btn-secondary">Clear</button>
                                </div>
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
    </div>

@endsection

@section('custom-script')

    <script src="{{ asset('static1/vue/axios.min.js') }}"></script>
    <script src="{{ asset('views/library/books/stock/index.js') }}"></script>
    <script>
        $(".modal").on("show.bs.modal", function () {
            $(".modal-backdrop").hide();
        });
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
