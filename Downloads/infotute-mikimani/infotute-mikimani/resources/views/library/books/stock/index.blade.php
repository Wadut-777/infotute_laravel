@extends('layouts.UI.master')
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
                    <li class="breadcrumb-item active" aria-current="page">Book Stock Management</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Book Stock List</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12" align="right" style="padding-bottom: 10px">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addBookStockModal">Add Book Stock</button>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="myTable" class="table table-bordered table-striped display text-nowrap w-100 data-table">
                                                    <thead style="text-align: center">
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
                                                    <tbody>
                                                    @if(!$bookStocksList->isempty())
                                                        @foreach($bookStocksList as $bookStock)
                                                            <tr>
                                                                <th scope="row">{{ $loop->iteration }}</th>
                                                                <td>{{ $bookStock->book_title }}</td>
                                                                <td>
                                                                    @php $previousVendor = [] @endphp
                                                                    @foreach($stockVendorList as $stockVendor)
                                                                        @if($stockVendor->book_stock_id === $bookStock->book_stock_id
                                                                         && !in_array($stockVendor->vendor_name,$previousVendor)
                                                                         )
                                                                            @php $previousVendor[] = $stockVendor->vendor_name @endphp
                                                                            <span class="badge badge-pill badge-info">{{ $stockVendor->vendor_name }}</span>
                                                                        @endif
                                                                    @endforeach
                                                                </td>
                                                                <td class="text-center">{{ $bookStock->total_quantity }}</td>
                                                                <td class="text-right">{{ sprintf('%.2f',$bookStock->total_price) }}</td>
                                                                <td class="text-center">{{ \Carbon\Carbon::parse($bookStock->stock_entry_date)->format('d-m-Y') }}</td>
                                                                <td align="center">
                                                                    <a href="{{ route('view.book.copies',['status' => 'all', 'bookId' => Hashids::encode($bookStock->book_id)]) }}" class="tooltip--triangle" data-tooltip="View Book Copies"  data-placement="top"><i class="fa fa-eye" style="color: green"></i></a>&emsp;
                                                                    <a  onclick="openBookStockModal(this,'{{ Hashids::encode($bookStock->book_id) }}','{{ $bookStock->total_quantity }}')" class="tooltip--triangle" data-tooltip="Restock"><i class="mdi mdi-autorenew" style="color: #0b7ec4;font-size: 17px"></i></a>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--add stock-->
    <div id="addStockModalFormDiv">
        <div id="addBookStockModal" class="modal fade">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header pd-x-20">
                        <h6 class="modal-title">Add Book Stock</h6>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('add.book.stock') }}" method="post" enctype="multipart/form-data" style="padding: 10px">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Book Title</label>
                                    <select name="bookTitle" id="bookTitle" class="form-control" ref="bookTitle" @change="checkNShowBookStockQuantity($event)" data-url="{{ route('check.n.show.book.stock.quantity',':bookRef') }}" required>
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
                                            <span style="color: #FF0000"> * </span><label class="form-control-label">Vendor</label>
                                        </div>
                                        <div class="col-md-4 col-sm-4 float-right">
                                            <span class="form-control-label" data-toggle="modal" data-target="#myNewVendorModal"> + new</span>
                                        </div>
                                    </div>
                                    <select name="vendor" id="vendor" class="form-control" ref="bookVendor" required>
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
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Stock Entry Date</label>
                                    <input type="date" name="stockEntryDate" id="stockEntryDate" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            {{--<div class="col-6" id="bookCopyUniqueIdPrefixParent" ref="bookCopyUniqueIdPrefixParent">--}}
                            <div class="col-6" id="" ref="">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Book Copy Unique ID Prefix</label>
                                    <input type="text" name="bookCopyUniqueIdPrefix" id="bookCopyUniqueIdPrefix" class="form-control" @focus="showDefaultUniqueIdPrefix" @blur="removeWhiteSpace($event)" :placeholder="bookCopyUniqueIdPrefixPH">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label"> Stock Quantity</label>
                                    <span id="currentStockCount" ref="currentStockCount"></span>
                                    <input type="number" class="form-control" name="bookQuantity" id="bookQuantity" v-model="bookQuantity" @keyup="calculateTotalPrice" @blur="changeToNumber($event)" min="1" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Unit Price</label>
                                    <input type="text" class="form-control" name="bookUnitPrice" id="bookUnitPrice" v-model="bookUnitPrice" @blur="changeToNumber($event)" @change="calculateTotalPrice" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label class="form-control-label">Discount</label>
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
                                    <span style="color: #FF0000"> * </span><label class="form-control-label">Total Price</label>
                                    <input type="text" class="form-control" name="totalStockPrice" id="totalStockPrice" v-model="totalStockPrice" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-control-label">Invoice Copy</label>
                                    <input type="file" name="invoiceCopy" id="invoiceCopy" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-control-label">Remarks</label>
                                    <textarea name="bookStockRemarks" id="bookStockRemarks" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><b>Submit</b></button>
                            <button type="reset" @click="resetData" class="btn btn-secondary">Clear</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- add new asset location modal -->
        <div class="modal fade" id="myNewVendorModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form>
                        <div class="modal-header">
                            <h4 class="modal-title"><b>Add New Vendor</b></h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-label">Vendor Name</label>
                                        <input type="text" name="vendorName" id="vendorName" value="{{old('vendorName')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="vendorEmail" id="vendorEmail" value="{{old('vendorEmail')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone No</label>
                                        <input type="text" name="vendorPhone" id="vendorPhone" class="form-control onlyNumeric" data-limit="10" value="{{old('vendorPhone')}}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-label">Vendor Type</label>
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
                                        <label class="form-label">Address</label>
                                        <textarea name="vendorAddress" id="vendorAddress" cols="30" rows="3" class="form-control">{{old('vendorAddress')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="saveVendor">Save</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
