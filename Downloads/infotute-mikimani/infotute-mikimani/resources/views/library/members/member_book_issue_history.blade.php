@extends('layouts.master1')

@section('title')
    Library Management
@endsection

@section('custom-style')
    <style>
        .card{
            border-radius: 0 0 2px 2px;
            background-color: white;
            border-top: 1px solid rgba(160,160,160,0.2);
            position: relative;
            padding: 15px;
            -webkit-box-shadow: 0 2px 2px 0 rgba(0,0,0,0.14), 0 3px 1px -2px rgba(0,0,0,0.12), 0 1px 5px 0 rgba(0,0,0,0.2);
            box-shadow: 0 2px 2px 0 rgba(0,0,0,0.14), 0 3px 1px -2px rgba(0,0,0,0.12), 0 1px 5px 0 rgba(0,0,0,0.2);
        }
    </style>
@endsection

@section('main-content')

    @include('shared.toasts')

    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent">
                    <li class="breadcrumb-item"><a href="#">Library</a></li>
                    <li class="breadcrumb-item"><a href="#">Members</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card">
        <div class="item-title">
            <h5>
                Library Members Book Issue History
            </h5>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light text-center">
                <tr>
                    <th scope="col" class="align-text-top" width="5%">#</th>
                    <th scope="col" class="align-text-top" width="10%">Book</th>
                    <th scope="col" class="align-text-top" width="15%">Book Copy Unique ID</th>
                    <th scope="col" class="align-text-top" width="10%">Issue Unique ID</th>
                    <th scope="col" class="align-text-top" width="10%">Issued on</th>
                    <th scope="col" class="align-text-top" width="10%">Issued to</th>
                    <th scope="col" class="align-text-top" width="8%">Returned on</th>
                    <th scope="col" class="align-text-top" width="8%">Status</th>
                    <th scope="col" class="align-text-top" width="5%">Penalty</th>
                    <th scope="col" class="align-text-top" width="5%">Penalty paid</th>
                    <th scope="col" class="align-text-top" width="22%">Remarks</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($issueHistory as $history)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $history->book_title}}</td>
                            <td>{{$history->book_copy_unique_id}}</td>
                            <td>{{$history->bim_unique_id}}</td>
                            <td>{{\Carbon\Carbon::parse($history->book_issued_from)->format('d-m-Y')}}</td>
                            <td>{{\Carbon\Carbon::parse($history->book_issued_to)->format('d-m-Y')}}</td>
                            <td class="text-center">{{\Carbon\Carbon::parse($history->book_return_date)->format('d-m-Y')}}</td>
                            <td class="text-center">{{$history->bi_status}}</td>
                            <td class="text-center">{{$history->bi_penalty}}</td>
                            <td>{{$history->bi_penalty_paid}}</td>
                            <td>{{$history->bi_return_remarks}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@section('custom-script')

    <script src="{{ asset('static1/vue/axios.js') }}"></script>
    <script src="{{ asset('static1/js/jquery/jquery.chain.js') }}"></script>
    <script src="{{ asset('views/library/members/index.js') }}"></script>
    @include('shared.toast-js')
@endsection
