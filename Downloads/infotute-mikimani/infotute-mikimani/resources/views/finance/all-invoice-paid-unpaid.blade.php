@extends('layouts_new.master')
@section('title')
    Fees
@endsection
@section('custom-css')
    <style>
         /* (A) TABLE WRAPPER */
         #demoDW {
             width: 100%;
             max-height: 500px;
             overflow: auto;
         }

         /* (B) STICKY HEADERS */
         #demoDT th {
             position: sticky;
             top: 0;
             z-index: 2;
         }
         #demoDT th[scope=row] {
             left: 0;
             z-index: 1;
         }

         #demoDT th { background: #e4ebff; }
         #demoDT td { background: #f9fafc; }
     </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/finance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Class Sections</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance & Fees</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('finance-dashboard')}}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">All Fees Paid Unpaid</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-9">
                            <form action="{{route('retrieve-all-invoice-paid-unpaid')}}" method="get">
                                @csrf
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">From</label>
                                            <input class="form-control" type="date" value="{{$date_from}}" name="date_from">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Till</label>
                                            <input class="form-control" type="date" value="{{$date_till}}" name="date_till">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="clas">Status</label>
                                            <select name="status" required class="form-control select2" style="width:100% ">
                                                <option value="" selected disabled hidden>Select Status</option>
                                                <option @if($status == "paid") selected @endif value="paid">Paid</option>
                                                <option @if($status == "unpaid") selected @endif value="unpaid">Unpaid</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3" style="">
                                        <div class="form-group">
                                            <button class="btn btn-primary" style="margin-top: 9%">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @if($show == 1)
                        <div id="demoDW" class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions" id="demoDT">
                                <thead class="text-center">
                                <tr>
                                    <th>Sl No.</th>
                                    <th>Fees Name</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Class Section</th>
                                    <th>Unique Id</th>
                                    <th>Amount</th>
                                </tr>
                                </thead>
                                <tbody class="text-center">
                                @php $sl=0; @endphp
                                @foreach($All_invoice as $invoice)
                                    @php $sl++ @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td>{{$invoice->fees_name}}</td>
                                        <td>{{$invoice->invoice_date}}</td>
                                        <td>{{ \App\Services\MyHelper::getUserDetail('student',$invoice->type_id) }}</td>
                                        @php
                                            $Student = \App\Services\MyHelper::singleUserDetail($invoice->type_id, "student");
                                        @endphp
                                        <td>{{ $Student['class_section'] }}</td>
                                        <td>{{ $Student['id_no'] }}</td>
                                        <td>{{$invoice->tot_amount}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js"></script>
    {{--<script src="{{URL::asset('new_UI/tableExport.js')}}"></script>--}}
    <script>


    </script>
@endsection
