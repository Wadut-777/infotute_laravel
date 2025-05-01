@extends('layouts.master1')

@section('title')
    Library Management
@endsection

@section('custom-style')
@endsection

@section('main-content')
    @inject('carbon','\Carbon\Carbon')
    @include('shared.toasts')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#">Library</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('view.all.book.list') }}">Book</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('view.book.damaged') }}">Damaged</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title">Damaged Books
                            <span class="float-right">
                                {{--<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#addBookStockModal">--}}
  {{--<b>Add New Stock</b>--}}
{{--</button>--}}
                            </span>
                        </h5>


                        <div class="table-responsive">

                            <table class="table table-bordered">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col" class="align-text-top">#</th>
                                    <th scope="col" class="align-text-top w-25">Book Name</th>
                                    <th scope="col" class="align-text-top w-23">Vendor(s)</th>
                                    {{--<th scope="col" class="align-text-top w-10">Quantity</th>--}}
                                    {{--<th scope="col" class="align-text-top w-10">Total Price</th>--}}
                                    {{--<th scope="col" class="align-text-top w-10">Entry Date (Latest)</th>--}}
                                    <th scope="col" class="align-text-top w-12">Action</th>
                                </tr>
                                </thead>
                                <tbody>

                                @if($bookStocksList->count())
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
                                                        <span class="badge badge-pill badge-info" data-toggle="tooltip" data-placement="top" data-title="View Stock History">{{ $stockVendor->vendor_name }}</span>
                                                    @endif
                                                @endforeach
                                            </td>
                                            {{--<td class="text-center">{{ $bookStock->total_quantity }}</td>--}}
                                            {{--<td class="text-right">{{ sprintf('%.2f',$bookStock->total_price) }}</td>--}}
                                            {{--<td class="text-center">{{ $carbon->parse($bookStock->stock_entry_date)->format('d-m-Y') }}</td>--}}
                                            <td>
                                                <a href="{{ route('view.book.damaged.copies',['bookId' => Hashids::encode($bookStock->book_id)]) }}" class="btn btn-outline-warning" data-toggle="tooltip" data-placement="top" title="View Book Copies">View</a>
                                                {{--<button class="btn btn-outline-info" onclick="openBookStockModal(this,'{{ Hashids::encode($bookStock->book_id) }}','{{ $bookStock->total_quantity }}')" data-toggle="tooltip" data-placement="top" title="Restock Book">Restock</button>--}}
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

                            {{ $bookStocksList->links() }}

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')

    @include('shared.toast-js')

    <script src="{{ asset('static1/vue/axios.min.js') }}"></script>
    <script src="{{ asset('views/library/books/stock/index.js') }}"></script>
    <script>

    </script>
@endsection
