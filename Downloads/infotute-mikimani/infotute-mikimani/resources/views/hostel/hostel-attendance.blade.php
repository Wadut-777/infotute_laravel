@extends('layouts_new.master')
@section('title')
    Attendance
@endsection
@section('custom-style')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }

    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/student attendance setting.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Attendance</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{route('hostel')}}">Hostel</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Attendance</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Hostel list</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="allStatus" class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Sl.No.</th>
                                    <th>Name</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center; font-weight: bold;">
                                @php $sl=0; @endphp
                                @foreach($Hostel as $hostel)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td><a href="{{route('student-hostel-attendance',[$hostel->id])}}">{{$hostel->hostel_name}}</a></td>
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
@endsection

@section('custom-script')

    <script></script>
@endsection
