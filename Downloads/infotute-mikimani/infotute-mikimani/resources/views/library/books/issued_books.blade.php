@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')

@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid" id="bookSearchForIssueDiv">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Book Issue.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Issued Books</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        @include('library.library_transection_topbar')
                        <div class="box-body">
                            <div class="box">
                                <form action="{{route('search-issued_books')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-2">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">From</label>
                                                <input class="form-control" type="date" value="{{$date_from->format('Y-m-d')}}" name="date_from">
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Till</label>
                                                <input class="form-control" type="date" value="{{$date_till->format('Y-m-d')}}" name="date_till">
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Select</label>
                                                <select name="status" class="form-control select2" >
                                                    <option value="" disabled selected>select</option>
                                                    <option value="returned" @if($status == "returned")  selected @endif>Returned</option>
                                                    <option value="lost" @if($status == "lost")  selected @endif>Lost</option>
                                                    <option value="overdue" @if($status == "overdue")  selected @endif>Overdue</option>
                                                    <option value="issued" @if($status == "issued")  selected @endif>Issued</option>
                                                    <option value="damaged" @if($status == "damaged")  selected @endif>Damaged</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <input class="btn btn-primary" type="submit" value="submit" style="margin-top: 11%;">
                                        </div>
                                    </div>
                                </form>
                                @foreach($book_issued as $row)
                                <div class="box-body ribbon-box bg-success-light" style="padding: 0.9rem; border-radius: 0px">
                                    @if($row->bi_status=='returned')
                                        <div class="ribbon ribbon-success">
                                            {{$row->bi_status}}
                                        </div>
                                    @elseif($row->bi_status=='lost')
                                        <div class="ribbon ribbon-danger">
                                            {{$row->bi_status}}
                                        </div>
                                    @elseif(Carbon\Carbon::parse($row->book_issued_from)->addDays($max_day->max_day_to_hold_a_book) <= Carbon\Carbon::now())
                                        <div class="ribbon ribbon-danger">
                                            Overdue
                                        </div>
                                    @elseif($row->bi_status=='damaged')
                                        <div class="ribbon ribbon-danger">
                                            {{$row->bi_status}}
                                        </div>
                                    @else
                                        <div class="ribbon ribbon-warning">
                                            Issued
                                        </div>
                                    @endif

                                    {{--<div class="ribbon ribbon-warning">
                                        {{$row->bi_status}}
                                    </div>--}}


                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div>
                                                <h6>Member ID</h6>
                                            </div>
                                            <p class="fw-800 mb-20">{{ $row->lm_unique_id}}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <div>
                                                <h6>Book Id</h6>
                                            </div>
                                            <p class="fw-800 mb-20">{{ $row->book_copy_unique_id }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <div>
                                                <h6>Book Name</h6>
                                            </div>
                                            <p class="fw-800 mb-20">{{ $row->book_title }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <div>
                                                <h6>Book Type</h6>
                                            </div>
                                            <p class="fw-800 mb-20">{{ $row->book_type}}</p>
                                        </div>
                                    </div>
                                </div>
                                    <div class="box-footer bg-secondary-light" style="padding: 0">
                                        <div class="row text-center">
                                            <div class="col-4 be-1">
                                                <div>Book issued to</div>
                                                @php
                                                    $Student = \App\Services\MyHelper::singleUserDetail($row->lm_ref_id, $row->lm_type);
                                                @endphp
                                                <p><span>{{\App\Services\MyHelper::getUserDetail($row->lm_type,$row->lm_ref_id)}}(@if($row->lm_type=="student") {{ $Student['class_section'] }} @endif{{ $row->lm_type}})</span></p>

                                            </div>
                                            <div class="col-4 be-1">
                                                <div>Book issued date</div>
                                                <p>{{ $row->book_issued_from }}</p>
                                            </div>
                                            <div class="col-4 be-1">
                                                <div>Author Name</div>
                                                <p>{{ $row->a_name}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                @endforeach
                            </div>
                        </div>
                        <table class="table">
                       {{-- @foreach($book_issued as $row)
                            <tbody>
                            <tr>
                                <td>{{ $row->book_copies_id }}</td>
                                <td>{{ $row->book_issued_to }}</td>
                                <td>{{ $row->lm_ref_id}}</td>
                                </tr>
                            </tbody>
                        @endforeach--}}
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('custom-script')
    <script>
        $(function () {
            $('#book_request').removeClass("active show");
            $('#issued_book').addClass("active show");
        })
    </script>
@endsection
