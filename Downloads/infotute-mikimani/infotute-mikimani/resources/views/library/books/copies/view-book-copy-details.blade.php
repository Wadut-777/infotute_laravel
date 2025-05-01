@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')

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
                                    <li class="breadcrumb-item"><a href="{{route('view.book.stocks')}}">Book Stock Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Book Copy List</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <h5 class="box-header" style="border-bottom: 1px solid #eae9e9">Book Copy List</h5>
                <div class="box-body">
                    <table class="table table-bordered ">
                        <thead style="text-align: center">
                        <tr>
                            <th scope="col" rowspan="2" class="align-text-top">#</th>
                            <th scope="col" rowspan="2" class="align-text-top">Book issued From</th>
                            <th scope="col" rowspan="2" class="align-text-top">Book issued To</th>
                            <th scope="col" rowspan="2" class="align-text-top">Book return Date</th>
                            <th scope="col" rowspan="2" class="align-text-top">Name</th>
                            <th scope="col" rowspan="2" class="align-text-top">Member Id</th>
                            <th scope="col" rowspan="2" class="align-text-top">Type</th>
                        </tr>

                        </thead>
                        <tbody>
                        @foreach($BookIssue as $BookIssueHistory)

                            @php
                                $LibraryMembers = \App\models\Library\LibraryMember::where(['lm_id' => $BookIssueHistory->lm_id])->first();
                                $Login = \App\Login::where(['unique_id' => $LibraryMembers->lm_unique_id])->first();
                            @endphp
                            <tr>
                                <th scope="row"></th>
                                <th scope="row">{{$BookIssueHistory->book_issued_from}}</th>
                                <th scope="row">{{$BookIssueHistory->book_issued_to}}</th>
                                <th scope="row">{{$BookIssueHistory->book_return_date}}</th>
                                <th scope="row">{{\App\Services\MyHelper::getUserDetail('student',$Login->user_id)}}</th>
                                <th scope="row">{{$LibraryMembers->lm_unique_id}}</th>
                                <th scope="row">{{$LibraryMembers->lm_type}}</th>
                            </tr>

                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('custom-script')

@endsection
