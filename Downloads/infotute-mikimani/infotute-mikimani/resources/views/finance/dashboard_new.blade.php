@extends('layouts_new.master')
@section('title')
    Finance Dashboard
@endsection
@section('custom-css')
    <style>
        .form-control::placeholder {
            color: red;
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
                            <img src="{{asset("/new_UI/images/finance.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Finance Dashboard</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance & Fees</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Finance Dashboard</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            @can("finance-dashboard")
                @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="row">
                        <div class="col-xl-3 mt-2">
                            <div class="box">
                                <div class="box-body">
                                    <div class="col-xl-12 col-md-12">
                                        <div class="box">
                                            <form action="{{route('send-notification-section')}}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <h5><b>Notification</b></h5>

                                                    <select id="notification" type="select" name="notification" class="form-control" required>
                                                        <option value="" disabled>select</option>
                                                        <option value="overdue">Overdue</option>
                                                        <option value="due">Due</option>
                                                    </select>
                                                    <div class="form-group" id="enabledue" hidden>
                                                        <label class="text-success form-label" for="">Due in Day(s)</label>
                                                        <input type="text" class="form-control onlyNumeric" name="duedays" value="1">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Notification Type</label>
                                                        <select type="select" name="type[]" multiple class="form-control select2" required>
                                                            <option value="push" selected>push</option>
                                                            <option value="sms">sms</option>
                                                            <option value="email">email</option>
                                                        </select>
                                                    </div>
                                                    <div class="allstudent">
                                                        <div class="form-group">
                                                            <label class="text-success form-label">Class/Section</label>
                                                            <select id="e1" class="form-select select2" name="section[]" aria-label="Default select example" multiple style="width: 100%" required>
                                                                @foreach($classes as $class)
                                                                    @foreach($sections as $section)
                                                                        @if($section->classid==$class->id)
                                                                            <option value="{{$section->id}}">{{$section->code}}</option>
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="checkbox">
                                                            <label class="form-check-label" for="checkbox">Select All</label>
                                                        </div>
                                                    </div>
                                                    <div align="right" class="mt-20">
                                                        <input class="btn btn-success btn-sm" type="submit" value="submit">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-9 mt-2">
                            <div class="box">
                                <div class="box-body">
                                    <div class="row justify-content-between">
                                        <div class="col-xxxl-3 col-xl-6 col-md-4 col-12">
                                            <div class="p-10">
                                                <h5 class="text-uppercase fw-600">Accounts Details, Financial Year
                                                </h5>
                                                <h1 class="fw-700 text-dark mt-20"><i class="fa fa-inr" aria-hidden="true" id="total">Loading</i></h1>
                                                <p class="mb-50"><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmount">Loading</span> Expected <a href="{{route('all-invoice-paid-unpaid')}}" class="custom-btn edit full-screen btn" ><i class="glyphicon glyphicon-exclamation-sign"></i></a></p>
                                            </div>
                                            <div class="col-xl-8 col-md-12">
                                                <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                                    <div class="box-body">
                                                        <h6>
                                                            <span>Amount Collected: </span>
                                                            <span style="font-weight: bold;color: green;font-size: medium"><i class="fa fa-inr" aria-hidden="true"></i> </span>
                                                        </h6>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> <span id="total_cash">loading</span> Cash
                                                                </h6>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> <span id="total_online">loading</span> Bank
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxxl-8 col-xl-6 col-md-8 col-12">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="box bg-warning bg-brick-dark rounded30 mb-md-30 mt-30 mb-0">
                                                        <div class="box-body">
                                                            <div>
                                                                <i class="cc BTC text-white" title="BTC"></i>
                                                                <h4>Monthly</h4>
                                                            </div>
                                                            <div class="mt-50">
                                                                <h3 class="fw-600"><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_total">loading</span></h3>
                                                                <h6><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_cash">loading</span> Cash</h6>
                                                                <h6><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_online">loading</span> Bank</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="box bg-danger bg-brick-dark rounded30 mb-md-30 mt-30 mb-0">
                                                        <div class="box-body">
                                                            <div>
                                                                <i class="cc XRP text-white" title="XRP"></i>
                                                                <h4>Weekly</h4>
                                                            </div>
                                                            <div class="mt-50">
                                                                <h3 class="fw-600"><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_total">loading</span></h3>
                                                                <h6><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_cash">loading</span> Cash</h6>
                                                                <h6><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_online">loading</span> Bank</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="box bg-info bg-brick-dark rounded30 mb-md-30 mt-30 mb-0">
                                                        <div class="box-body">
                                                            <div>
                                                                <i class="cc USDT text-white" title="USDT"></i>
                                                                <h4>Today</h4>
                                                            </div>
                                                            <div class="mt-50">
                                                                <h3 class="fw-600"><i class="fa fa-inr" aria-hidden="true"><span id="tod_tot"></span></i></h3>
                                                                <h6><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_cash">loading</span> Cash</h6>
                                                                <h6><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_online">loading</span> Bank</h6>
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
                    <div class="row">

                        {{--                <div class="col-4">--}}
                        {{--                    <div class="card">--}}
                        {{--                        <div class="card-body">--}}
                        {{--                            <div>--}}
                        {{--                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Total</p>--}}
                        {{--                                <p style="color: green">Expected<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmount">loading</span></span></p>--}}
                        {{--                                <p style="color: green">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="total_cash">loading</span></span></p>--}}
                        {{--                                <p style="color: green">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="total_online">loading</span></span></p>--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}
                        {{--                    </div>--}}
                        {{--                </div>--}}
                        {{--                <div class="col-4">--}}
                        {{--                    <div class="card ">--}}
                        {{--                        <div class="card-body">--}}
                        {{--                            <div>--}}
                        {{--                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Monthly</p>--}}
                        {{--                                <p style="color: green">Total<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_total">loading</span></span></p>--}}
                        {{--                                <p style="color: green">Expected<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="">loading</span></span></p>--}}
                        {{--                                <p style="color: green;padding-left: 1%">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_cash">loading</span></span></p>--}}
                        {{--                                <p style="color: green;padding-left: 1%">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_online">loading</span></span></p>--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}
                        {{--                    </div>--}}
                        {{--                </div>--}}
                        {{--                <div class="col-4">--}}
                        {{--                    <div class="card ">--}}
                        {{--                        <div class="card-body">--}}
                        {{--                            <div>--}}
                        {{--                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Weekly</p>--}}
                        {{--                                <p style="color: green">Total<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_total">loading</span></span></p>--}}
                        {{--                                <p style="color: green;padding-left: 1%">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_cash">loading</span></span></p>--}}
                        {{--                                <p style="color: green;padding-left: 1%">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_online">loading</span></span></p>--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}
                        {{--                    </div>--}}
                        {{--                </div>--}}
                        {{--<div class="col-6">
                            <div class="card ">
                                <div class="card-body">
                                    <div>
                                        <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Total</p>
                                        <span id="chart-loading" style="color: #0a53be">Loading...</span>
                                        <canvas id="myChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>--}}
                        {{--                <div class="col-12">--}}
                        {{--                    <div class="row">--}}
                        {{--                        <div class="col-12">--}}
                        {{--                            <div class="card ">--}}
                        {{--                                <div class="card-body">--}}
                        {{--                                    <div>--}}
                        {{--                                        <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Today</p>--}}
                        {{--                                        <p style="color: green">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_cash">loading</span></span></p>--}}
                        {{--                                        <p style="color: green">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_online">loading</span></span></p>--}}
                        {{--                                        <p style="color: green">Debit Card<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_debit_card">loading</span></span></p>--}}
                        {{--                                        <p style="color: green">Credit Card<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_credit_card">loading</span></span></p>--}}
                        {{--                                        <p style="color: green">UPI<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_upi">loading</span></span></p>--}}
                        {{--                                    </div>--}}
                        {{--                                </div>--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}

                        {{--                    </div>--}}

                        {{--                </div>--}}

                    </div>
                @endif
            @endcan
            <div class="box">
                <div class="box-header box bb-2 border-warning"><h3>Collections</h3></div>
                {{--@can("finance-dashboard")
                    @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                        <div align="right" style="margin-right: 5%">
                            <a href="{{route('Class-Section-fees')}}" class="btn btn-success btn-sm"> Class-Sections</a>
                            <a type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalClass">Payment</a>
                        </div>
                    {{--@endif
                @endcan--}}
                <div class="box-body">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form action="{{route('finance-dashboard-post')}}" method="post">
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
                                            <select name="payment_method" class="form-control select2" >
                                                <option value="all" selected>All</option>
                                                <option value="bank">Bank Collect</option>
                                                <option value="online">Online</option>
                                                <option value="upi">UPI</option>
                                                <option value="cash" >Cash</option>
                                                <option value="cheque">Cheque</option>
                                                <option value="credit_card">Credit Card</option>
                                                <option value="debit_card">Debit Card</option>
                                                <option value="draft">Draft</option>
                                                <option value="neft">NEFT</option>
                                                <option value="rtgs">RTGS</option>
                                                <option value="imps">IMPS</option>
                                                <option value="wallet">Wallet</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <input class="btn btn-primary" type="submit" value="submit" style="margin-top: 11%;">
                                    </div>
                                    <div class="col-xl-3 col-md-4 col-12">
                                        <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                            <div class="box-body">
                                                <h6>
                                                    <span>Amount Collected: </span>
                                                    <span style="font-weight: bold;color: green;font-size: medium"><i class="fa fa-inr" aria-hidden="true"></i>{{$amount_collected_cash + $amount_collected_online}}</span>
                                                </h6>
                                               {{-- @can("finance-dashboard")
                                                    @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> <span {{--id="total_cash"--}}>{{$amount_collected_cash}}</span> Cash
                                                                </h6>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> <span {{--id="total_online"--}}>{{$amount_collected_online}}</span> Bank
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    {{--@endif
                                                @endcan--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="row">
                                @foreach($allFeesType as $type)
                                    <div class="col-3" style="margin-bottom: 2%">
                                        <form action="{{route('finance-dashboard-show-hide',[$type->id])}}" method="post">
                                            @csrf
                                            <button type="submit" class=" badge badge-lg badge-primary-light" style="border : 2px solid #03d9f1"><strong>{{$type->fees_type}} : <i class="fa fa-inr" aria-hidden="true"></i> {{$type->tot_paid}}</strong>
                                                <div class="row">
                                                    <div class="col-6">cash: {{$type->cash_paid}}</div>
                                                    <div class="col-6">online: {{$type->online_paid}}</div>
                                                </div>
                                            </button>

                                            <input type="hidden" name="date_from" value="{{$date_from}}">
                                            <input type="hidden" name="date_till" value="{{$date_till}}">
                                            <input type="hidden" name="payment_method" value="{{$paymentMethod}}">
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl</th>
                                        <th>Invoice No</th>
                                        <th>Fees Name</th>
                                        <th>Fees Type</th>
                                        <th>Student</th>
                                        <th>Unique id</th>
                                        <th>Class</th>
                                        <th>Amount Paid</th>
                                        <th>Payment Type</th>
                                        <th>Payment Method</th>
                                        <th>Transaction Id</th>
                                        <th>Receipt No</th>
                                        <th>Payment Date</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($payments as $index=>$singlePayments)
                                        <tr class="pay{{$singlePayments->fees_type}}">
                                            @php $values    =   \App\Services\MyHelper::getInvoicedetail('id',$singlePayments->invoice_id) @endphp
                                            <td>{{$index+1}}</td>
                                            <td>{{$values['invoice_no']}}</td>
                                            <td>{{$values['fees_name']}}</td>
                                            <td>{{$singlePayments->fee_type}}</td>
                                            <td>{{$values['name']}}</td>
                                            <td>{{$values['id_no']}}</td>
                                            <td>{{$values['class_section']}}</td>
                                            <td>{{$singlePayments->paid_amount}}</td>
                                            <td>{{$singlePayments->payment_type}}</td>
                                            <td>{{$singlePayments->payment_method}}</td>
                                            <td>{{$singlePayments->transaction_id}}</td>
                                            <td>{{$singlePayments->receipt_no}}</td>
                                            <td>{{\Carbon\Carbon::parse($singlePayments->payment_date)->format('d-m-Y h:i:s')}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="col-md-12 col-lg-12">
                 <div class="card ">
                     <div class="card-body">
                         <div class="">
                             <div class="card-body">
                                 <div class="table-responsive">
                                     <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                         <thead class="bg-primary text-white fs-5" style="text-align: center">
                                         <tr>
                                             <td>sl</td>
                                             <td>Name</td>
                                             <td>Type</td>
                                             <td>Amount( ₹ )</td>
                                             --}}{{--<td>Total Amount( ₹ )</td>
                                             <td>Amount Collected( ₹ )</td>--}}{{--
                                             <td>Due Date</td>
                                         </tr>
                                         </thead>
                                         <tbody>
                                         @foreach($allFinanceFees as $index=>$singleFee)
                                             --}}{{--@php $fees_detail  =   \App\Services\MyHelper::getFeesDetail(Hashids::encode($singleFee->id));   @endphp--}}{{--
                                             <tr id="acc{{Hashids::encode($singleFee->id)}}">
                                                 <td>{{$index+1}}</td>
                                                 <td>{{$singleFee->fees_name}}</td>
                                                 <td>
                                                     <span>{{$singleFee->fees_type_name}}</span>
                                                 </td>
                                                 <td>
                                                     <span>{{\App\Services\MyHelper::getFeesTotal($singleFee->id)}}</span>
                                                 </td>
                                                 --}}{{--<td>{{$fees_detail->grandInvoiceAmount}}</td>
                                                 <td>{{$fees_detail->grandInvoiceAmountReceived}}</td>--}}{{--
                                                 <td>{{\Carbon\Carbon::parse($singleFee->due_date)->format('d-m-Y')}}</td>
                                             </tr>
                                         @endforeach
                                         </tbody>
                                     </table>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

             </div>--}}

            <div class="modal fade" id="modalClass" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Class</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>

                        </div>
                        <form method="POST" enctype="multipart/form-data" action="{{route('fee-payment-import')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <div class="form-group">
                                                <span style="color: #FF0000">* </span>
                                                <label class="text-success form-label" for="">Payment Method</label>
                                                <select name="payment_method" class="form-control select2" style="width: 100%">
                                                    <option value="all" selected>All</option>
                                                    <option value="bank">Bank Collect</option>
                                                    <option value="upi">UPI</option>
                                                    <option value="cash" >Cash</option>
                                                    <option value="cheque">Cheque</option>
                                                    <option value="credit_card">Credit Card</option>
                                                    <option value="debit_card">Debit Card</option>
                                                    <option value="draft">Draft</option>
                                                    <option value="neft">NEFT</option>
                                                    <option value="rtgs">RTGS</option>
                                                    <option value="imps">IMPS</option>
                                                    <option value="wallet">Wallet</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Account</label>
                                            <span style="color: red">*</span>
                                            <select name="account_no" class="form-control" required id="account_no" v-model="account_name" readonly="">
                                                <option value="" disabled hidden>select account</option>
                                                @foreach($allFinanceAccount as $acc)
                                                    <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <span style="color: #FF0000">* </span>
                                    <label class="text-success form-label">File</label>
                                    <input type="file" class="form-control border-success" name="file" >
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js"></script>
    <script>
        $('#clas').change(function () {
            var cid = $("#clas").val();
            var url = "retrieve-section";

            $.get(url, {ClasId  :  cid}, function (data) {
                $('#section').empty();
                // $('#subject').empty();
                $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                $.each(data.allSection, function (index, sectionObj) {
                    $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
                });
            })
        });

        $('#section').change(function () {
            var cid = $("#section").val();
            var url = "retrieve-section";

            $.get(url, {sectionId  :  cid}, function (data) {

            })
        });

        $(function () {
            $("#checkbox").click(function(){
                if($("#checkbox").is(':checked') ){ //select all
                    $("#e1").find('option').prop("selected",true);
                    $("#e1").trigger('change');
                } else { //deselect all
                    $("#e1").find('option').prop("selected",false);
                    $("#e1").trigger('change');
                }
            });

            $('#notification').change(function () {
                let val    =   $(this).val()
                console.log(val);
                if(val=="due"){
                    $('#enabledue').prop('hidden',false);
                }
                else{
                    $('#enabledue').prop('hidden',true);
                }
            });

            //var ctx = document.getElementById("myChart").getContext('2d');
            /*var myChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ["Total","Paid","Unpaid"],
                    datasets: [{
                        backgroundColor: [
                            "#3498db",
                            "#2ecc71",
                            "#e74c3c",
                        ],
                        data: [1, 1, 1]
                    }]
                }
            });*/
            //console.log(myChart.data.datasets[0].data[0])

            axios({
                method  : 'get',
                url     : "retrieve-fianance-summary",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#tod_cash').text(myData.tod_cash);
                    $('#tod_debit_card').text(myData.tod_debit_card);
                    $('#tod_credit_card').text(myData.tod_credit_card);
                    $('#tod_upi').text(myData.tod_upi);
                    $('#tod_tot').text(myData.tod_cash+myData.tod_online);
                    $('#tod_online').text(myData.tod_online);
                    $('#week_cash').text(myData.week_cash);
                    $('#week_online').text(myData.week_online);
                    $('#week_total').text(myData.week_online+myData.week_cash);
                    $('#month_cash').text(myData.month_cash);
                    $('#month_online').text(myData.month_online);
                    $('#total_cash').text(myData.total_cash);
                    $('#total_online').text(myData.total_online);
                    $('#total').text(myData.total);
                    $('#month_total').text(myData.month_cash+myData.month_online);
                })
                .catch(function (error) {

                });

            axios({
                method  : 'get',
                url     : "retrieve-finance-summary-totals",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#grandInvoiceAmount').text(myData.grandInvoiceAmount);
                    $('#grandInvoiceAmountReceived').text(myData.grandInvoiceAmountReceived);
                    $('#chart-loading').empty();
                    /*myChart.data.datasets[0].data[0]    =   myData.grandInvoiceAmount;
                    myChart.data.datasets[0].data[1]    =   myData.grandInvoiceAmountReceived;
                    myChart.data.datasets[0].data[2]    =   myData.grandInvoiceAmountUnpaid;*/
                    var myChart = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: ["Total","Paid","Unpaid"],
                            datasets: [{
                                backgroundColor: [
                                    "#3498db",
                                    "#2ecc71",
                                    "#e74c3c",
                                ],
                                data: [myData.grandInvoiceAmount, myData.grandInvoiceAmountReceived, myData.grandInvoiceAmountUnpaid]
                            }]
                        }
                    });
                })
                .catch(function (error) {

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
                            targets: [0,1, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });

    </script>
@endsection
