@extends('layouts_new.master')
@section('title')
    Collect Fees
@endsection
@section('custom-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
        .form-control::placeholder {
            color: red;
        }
        .invoice{
            border: none;
        }
        .tooltip-toggle::before {

            width: 210px;
        }
    </style>
    <style>
.down:before{content: "\f019"}
.back:before{content:"\f112"}

.cd__credit{
    padding: 12px;
    font-size: 9pt;
    margin-top: 40px;

}
.cd__credit span:before{
   font-family: FontAwesome;
   color: #e41b17;
   content: "\f004";


}
.cd__credit a{
   color: #333;
   text-decoration: none;
}
.cd__credit a:hover{
   color: #1DBF73;
}
.cd__credit a:hover:after{
    font-family: FontAwesome;
    content: "\f08e";
    font-size: 9pt;
    position: absolute;
    margin: 3px;
}
.cd__main{
  background: #fff;
  padding: 20px;
  flex-direction: row;
  flex-wrap: wrap;
  justify-content: center;

}
.cd__main{
    display: flex;
    width: 100%;
}

@charset "UTF-8";
@import url("https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css");
.pcs:after {
  content: " pcs";
}

.cur:before {
  content: "$";
}

.per:after {
  content: "%";
}

* {
  box-sizing: border-box;
}

table {
  width: 100%;
}
table th {
  text-align: left;
  border-bottom: 1px solid #ccc;
}
table th, table td {
  padding: 0.4em;
}

table.fold-table > tbody > tr.view td, table.fold-table > tbody > tr.view th {
  cursor: pointer;
}
table.fold-table > tbody > tr.view td:first-child,
table.fold-table > tbody > tr.view th:first-child {
  position: relative;
  padding-left: 20px;
}
table.fold-table > tbody > tr.view td:first-child:before,
table.fold-table > tbody > tr.view th:first-child:before {
  position: absolute;
  top: 50%;
  left: 5px;
  width: 9px;
  height: 16px;
  margin-top: -8px;
  font: 16px fontawesome;
  color: #999;
  content: "";
  transition: all 0.3s ease;
}
table.fold-table > tbody > tr.view:nth-child(4n-1) {
  background: #eee;
}
table.fold-table > tbody > tr.view:hover {
  background: dodgerblue;
}
table.fold-table > tbody > tr.view.open {
  background: tomato;
  color: white;
}
table.fold-table > tbody > tr.view.open td:first-child:before, table.fold-table > tbody > tr.view.open th:first-child:before {
  transform: rotate(-180deg);
  color: #333;
}
table.fold-table > tbody > tr.fold {
  display: none;
}
table.fold-table > tbody > tr.fold.open {
  display: table-row;
}

.fold-content {
  padding-top: 0.7em;
  padding-bottom: 0.9em;
}
.fold-content h3 {
  margin-top: 0;
}
.fold-content > table {
  border: 2px solid #ccc;
}
.fold-content > table > tbody tr:nth-child(even) {
  background: #eee;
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
                            <img src="{{asset("/new_UI/images/collect Fees.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Collect Fees</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Fees Collect</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <form action="{{route('retrieve-user-payments')}}" method="get">
                        <div class="form-group">
                            <label class="text-success form-label" for="">Unique Id/Name</label>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-primary">Retrieve</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-4 mt-30">
                    @if($show)
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">Notification</button>
                    @endif
                </div>
                <div class="col-md-2 mt-30">
                    @if($show)
                        @php
                            $checkWallet  =   \App\Services\MyHelper::walletDetails($parent_login_id);
                        @endphp
                        @if($checkWallet<>-1)
                            <div class="form-group">
                                {{--<label class="text-success form-label" for="">Wallet
                                        <a href="{{route('wallet-statement',[$parent_login_id])}}"><i class="fa fa-info-circle" aria-hidden="true"></i></a>

                                </label>--}}
                                <div class="row">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <img src="{{asset("/new_UI/images/wallet.png")}}" style="width: 30px">
                                            <label class="text-success form-label" for="">Wallet</label>
                                                </div>
                                            <div align="right" class="col-6">
                                                <a data-bs-toggle="modal" data-bs-target="#walletCreditModal" class="btn btn-primary btn-xs" style="border-radius: 100%;"><i aria-hidden="true" class="fa fa-plus"></i></a>
                                                <a href="{{route('wallet-statement',[$parent_login_id])}}"><i class="fa fa-info-circle" aria-hidden="true"></i></a>
                                            </div>
                                            </div>
                                            <h4 class="text-center"><i class="fa fa-inr" aria-hidden="true"></i> {{$checkWallet}}</h4>
                                        </div>
                                    </div>
                                   {{-- <div class="col-md-12">
                                        <span class="badge badge-pill badge-success"><i class="fa fa-inr" aria-hidden="true"></i> {{$checkWallet}} </span>
                                        <span class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#walletCreditModal">+ add money</span>
                                    </div>--}}
                                    {{--<div class="col-md-8">
                                        <span class="btn" data-bs-toggle="modal" data-bs-target="#walletCreditModal">+ add money</span>
                                    </div>--}}
                                </div>

                            </div>
                        @else
                            <form action="{{route('create-wallet')}}" method="post">
                                @csrf
                                <input type="submit" value="Create Wallet" class="btn-primary btn-sm">
                                <input type="hidden" name="user_id" value="{{$parent_login_id}}">
                            </form>

                        @endif
{{--                        <i class="fas fa-solid fas fa-indian-rupee-sign"></i> <i class="fa fa-solid fa fa-wallet"></i>--}}
                    @endif
                </div>
            </div>

            @if($show)
                <div class="card" style="margin-top: 1%">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-3">
                                <div class="box box-widget widget-user-4">
                                    <div class="widget-user-header bg-success-light">
                                        <div class="overlay overlay-none">
                                            <div class=>
                                                <img class="rounded-circle bg-info-light avatar avatar-xl" src="{{$userDetails->photo_thumbnail}}" alt="User Avatar">
                                            </div>
                                            <h4 class="widget-user" style="font-size: 1.2vw;">{{$userDetails->first_name}} {{$userDetails->middle_name}} {{$userDetails->last_name}}</h4>
                                            <h6 class="widget-user-desc" style="font-size: 1vw;">{{$userDetails->class_name}} ({{$userDetails->section_name}})</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-9 col-xl-6" style="font-size: 1vw;">

                                <div class="box bg-secondary-light">
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div>
                                                    <h6>Total Fee(A)</h6>
                                                </div>
                                                <p class="fw-800 mb-20"><i class="fa fa-inr" aria-hidden="true"></i>{{$original_total}}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <div>
                                                    <h6>Allocated concession(B)</h6>
                                                </div>
                                                <p class="fw-800 mb-20"><i class="fa fa-inr" aria-hidden="true"></i>{{$discount_total}}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <div>
                                                    <h6>Payable Fee(C=A-B)</h6>
                                                </div>
                                                <p class="fw-800 mb-20"><i class="fa fa-inr" aria-hidden="true"></i>{{$abi_total}}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <div>
                                                    <h6>Paid Till Date(D)</h6>
                                                </div>
                                                <div class="fw-800 mb-0"><i class="fa fa-inr" aria-hidden="true"></i>{{$total_invoice_amt_paid}}</div>
                                            </div>
                                            <div class="col-md-4">
                                                <div>
                                                    <h6>Fee Due(Annual)(E=C-D)</h6>
                                                </div>
                                                <div class="fw-800 mb-0"><i class="fa fa-inr" aria-hidden="true"></i>{{$abi_total-$total_invoice_amt_paid}}</div>
                                            </div>
                                            <div class="col-md-4">
                                                <div>
                                                    <h6>Fee Due(As On Date)</h6>
                                                </div>
                                                <div class="fw-800 mb-0"><i class="fa fa-inr" aria-hidden="true"></i>{{$total_invoice_amt_due_till_today}}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6 col-xl-2 text-nowrap" style="font-size: 1vw;">
                                @if($show)
                                    <div class="box bg-secondary-light">
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div>
                                                        <h6>Fine due</h6>
                                                    </div>
                                                    <p class="fw-800 mb-20"><i class="fa fa-inr" aria-hidden="true"></i>{{$allInvoiceItemsUnpaid}}</p>
                                                </div>
                                                <div class="col-md-8">
                                                    <div>
                                                        <h6>Fine Paid</h6>
                                                    </div>
                                                    <p class="fw-800 mb-0"><i class="fa fa-inr" aria-hidden="true"></i>{{$allInvoiceItemsPaid}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6 col-xl-2" style="font-size: 1vw;">
                                @if($show)
                                    <div class="box bg-secondary-light">
                                        <div class="box-body">
                                            <div class="row">
                                                <div>
                                                    <h6>Previous Session's due <a href="{{route('retrieve-user-payments',['unique_id'=> $unique_id,'session_id'=>"prev"])}}"><i class="fa fa-info-circle"></i></a></h6>
                                                </div>
                                                <p class="fw-800 mb-20"><i class="fa fa-inr" aria-hidden="true"></i>
                                                    {{$total_invoice_amt_unpaid_prev_session}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <h6>Discount Applied
                                        @foreach($discounts as $sin_dis)
                                            <span class="badge badge-pill badge-success-light">{{$sin_dis->short_code}}</span>
                                        @endforeach
                                    </h6>

                                @endif

                            </div>
                          {{--  <div class="col-md-6 col-xl-2" style="font-size: 1vw;">
                                @if($show)
                                    <div class="box bg-secondary-light">
                                        <div class="box-body">
                                            <form action="{{route('send-notification')}}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div>
                                                        <h5><b>Notification</b></h5>
                                                    </div>
                                                    <select id="notification" type="select" name="notification" class="form-control" required>
                                                        <option value="" disabled>select</option>
                                                        <option value="overdue">Overdue</option>
                                                        <option value="due">Due</option>
                                                    </select>
                                                    <div id="enabledue" hidden>
                                                        <label for="">Due in Day(s)</label>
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
                                                    <div align="right" class="mt-2">
                                                    <input class="btn btn-success btn-sm" type="submit" value="submit">
                                                    <input type="hidden" id="unique_id" name="unique_id" value="{{$unique_id}}">
                                                    </div>

                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>--}}
                            {{--<div class="col-xl-2 col-md-6 col-12">
                                @if($show)
                                <div class="box bg-secondary-light" >
                                    <div class="box-body">

                                            <h4><span>{{$userDetails->first_name}} {{$userDetails->last_name}}</span></h4>
                                            <p class="text-fade mb-0 fs-12">{{$userDetails->class_name}} ({{$userDetails->section_name}})</p>

                                    </div>
                                </div>
                                @endif
                            </div>--}}


                            {{-- <div class="col-md-4">
                                 @if($show)
                                     <div class="row">
                                         <div class="col-md-12">
                                             <label for="">Name : </label>
                                             <span>{{$userDetails->first_name}} {{$userDetails->last_name}}</span>
                                         </div>
                                         <div class="col-md-12">
                                             <label for="">Class-Section : </label>
                                             <span>{{$userDetails->class_name}} ({{$userDetails->section_name}})</span>
                                         </div>
                                     </div>
                                 @endif
                             </div>--}}
                        </div>
                    </div>
                </div>
            @endif
            @if($show)
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                <!-- Nav tabs -->
                                <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                    <li class="nav-item"> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-book" aria-hidden="true"></i>Fees & Invoices</a></li>

                                    <li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i>Receipt</a> </li>
                                </ul>
                            </div>

                            <div class="box-body pt-2">
                                <!-- Tab panes -->
                                <div class="box" id="invoiceDiv">
                                    <div class="box-header without-border pt-0" id="newAccountModal1"></div>
                                    <div id="updateFeeBlock">
                                        <div class="tab-content">
                                            <div id="navpills-1" class="tab-pane active">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <h3>Fees and Invoices</h3>
                                                    </div>
                                                    <div align="right" class="col-4">
                                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ReGenerate">Re-Generate</button>
                                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#Delete">Delete</button>
                                                    </div>
                                                    <div align="right" class="col-2">
                                                        <button class="btn btn-primary btn-sm" aria-hidden="true" data-bs-toggle="modal" data-bs-target="#discountModal" >Add Discount</button>
                                                        @if ($FinanceSetting)
                                                            @if ($FinanceSetting->invoice_group == 0)
                                                                <span id="btnGrandTotal" hidden class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#invoiceGrandPaymentModal">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="grandTotal"></span>)</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>

                                                @if (count($sessionRange)==0)
                                                    <div class="table-responsive">
                                                        <table class="table data-table table-striped table-bordered">
                                                            <thead class="bg-secondary" style="text-align: center">
                                                            <tr>
                                                                <th rowspan="2">sl</th>
                                                                <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                <th rowspan="2">Session</th>
                                                                <th rowspan="2">Invoice ID</th>
                                                                <th rowspan="2">Fees Name</th>
                                                                <th colspan="5">Amount( ₹ )</th>
                                                                <th rowspan="2">Paid</th>
                                                                <th rowspan="2">Invoice Date</th>
                                                                <th rowspan="2">Due Date</th>
                                                                <th rowspan="2">Status</th>
                                                                <th rowspan="2">Actions</th>
                                                            </tr>
                                                            <tr>
                                                                <td>Invoice Amount( ₹ )</td>
                                                                <td>Discount( ₹ )</td>
                                                                <td>After Discount( ₹ )</td>
                                                                <td>Tax( ₹ )</td>
                                                                <td>Payable Amount( ₹ )</td>
                                                            </tr>
                                                            </thead>
                                                            <tbody style="text-align: center">
                                                            @php
                                                                $sl   =   1;
                                                            @endphp
                                                            @foreach($allInvoices as $index=>$singleInvoice)

                                                                @php
                                                                    $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                    $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                    $status =   "Unpaid";
                                                                    $details   =  \App\Services\MyHelper::displayInvoicePaymentDetails($singleInvoice->id);
                                                                    $FinanceInvoiceItem = \App\models\Finance\FinanceInvoiceItem::where(['invoice_id' => $singleInvoice->id])
                                                                    ->where('item_name','<>',"Late Fine")->sum('original_tot');
                                                                @endphp

                                                                @if($tot==$paid)
                                                                    @if($paid>0)
                                                                        @php $status =   "Paid";@endphp
                                                                    @elseif($paid==0)
                                                                        @if($details<>null)
                                                                            @php $status =   "Paid";@endphp
                                                                        @endif
                                                                    @else
                                                                        @php $status =   "Unpaid";@endphp
                                                                    @endif
                                                                @elseif(($tot>$paid)&&($paid<>0))
                                                                    @php $status =   "Partially Paid";@endphp
                                                                @elseif(($tot<$paid)&&($paid<>0))
                                                                    @php $status =   "Over Paid";@endphp
                                                                @else
                                                                    @php $status =   "Unpaid";@endphp
                                                                @endif
                                                                @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                    <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                        <td>{{$sl++}}</td>
                                                                        <td>
                                                                            @if($tot<>$paid)
                                                                                <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                <label for="{{$singleInvoice->id}}}"></label>
                                                                            @endif
                                                                        </td>
                                                                        <td>{{$singleInvoice->session_name}}</td>
                                                                        <td>{{$singleInvoice->invoice_id}}</td>
                                                                        <td>
                                                                            @if($singleInvoice->fees_name<>null)
                                                                                {{$singleInvoice->fees_name}}
                                                                            @else
                                                                                {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                            @endif
                                                                        </td>
                                                                        {{--<td>{{$singleInvoice->items_total}}</td>--}}
                                                                        <td>{{--{{$singleInvoice->grand_total}}--}}
                                                                            @if($FinanceInvoiceItem)
                                                                            {{$FinanceInvoiceItem}}
                                                                            @endif
                                                                        </td>
                                                                        <td>{{$singleInvoice->grand_discount}}</td>
                                                                        <td>
                                                                           {{-- {{$singleInvoice->grand_total - $singleInvoice->grand_discount}}--}}
{{--                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}--}}
                                                                            @if($FinanceInvoiceItem)
                                                                                {{$FinanceInvoiceItem - $singleInvoice->grand_discount}}
                                                                            @endif
                                                                        </td>
                                                                        <td>{{$singleInvoice->tax_amount}}</td>
                                                                        <td>{{$singleInvoice->items_total - $singleInvoice->grand_discount}}</td>
{{--                                                                        <td>{{ $tot }}</td>--}}
                                                                        <td>
                                                                            {{ $paid }}
                                                                        </td>
                                                                        <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                        <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                        <td>
                                                                            @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                @php
                                                                                    $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                @endphp
                                                                                @if ($fine<>null)
                                                                                    <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                @endif
                                                                            @else
                                                                                @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                    <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                @else
                                                                                    <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                @endif

                                                                            @endif
    {{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}
                                                                        </td>
                                                                        <td>
                                                                            @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                @can('invoice-cancel')
                                                                                    @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                    @endif
                                                                                @endcan
                                                                            @else
                                                                                <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                @php $check =   false; @endphp
                                                                                @if(($tot<>$paid))
                                                                                    @php $check =   true; @endphp
                                                                                @endif
                                                                                @if(($tot==$paid)&&($paid==0))
                                                                                    @php $check =   true; @endphp
                                                                                @endif
                                                                                @if($check)

                                                                                    <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                    @can('invoice-edit')
                                                                                        @if(!in_array('invoice-edit', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                            <a class="tooltip-toggle" data-tooltip=""><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;
                                                                                        @endif
                                                                                    @endcan
                                                                                    @can('invoice-cancel')
                                                                                        @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                        @endif
                                                                                    @endcan
                                                                                @endif
                                                                                @if(($tot==$paid)&&($paid>0))

                                                                                    <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                    <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                    @role('super_admin')

                                                                                    <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                    @endrole
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                    </tr>

                                                                @endif
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    @if ($FinanceSetting)
                                                        @if($FinanceSetting->invoice_group == 0)
                                                            <div class="table-responsive">
                                                                <table class="table data-table table-striped table-bordered">
                                                                    <thead class="bg-secondary" style="text-align: center">
                                                                    <tr>
                                                                        <th rowspan="2">sl</th>
                                                                        <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                        <th rowspan="2">Session</th>
                                                                        <th rowspan="2">Invoice ID</th>
                                                                        <th rowspan="2">Fees Name</th>
                                                                        <th colspan="5">Amount( ₹ )</th>
                                                                        <th rowspan="2">Paid</th>
                                                                        <th rowspan="2">Invoice Date</th>
                                                                        <th rowspan="2">Due Date</th>
                                                                        <th rowspan="2">Status</th>
                                                                        <th rowspan="2">Actions</th>
                                                                    </tr>
                                                                    <tr>

                                                                        <td>Invoice Amount( ₹ )</td>
                                                                        <td>Discount( ₹ )</td>
                                                                        <td>After Discount( ₹ )</td>
                                                                        <td>Tax( ₹ )</td>
                                                                        <td>Payable Amount( ₹ )</td>

                                                                    </tr>
                                                                    </thead>
                                                                    <tbody style="text-align: center">
                                                                    @php
                                                                        $sl   =   1;
                                                                    @endphp
                                                                    @foreach($allInvoices as $index=>$singleInvoice)

                                                                        @php
                                                                            $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                            $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                            $status =   "Unpaid";
                                                                            $FinanceInvoiceItem = \App\models\Finance\FinanceInvoiceItem::where(['invoice_id' => $singleInvoice->id])
                                                                    ->where('item_name','<>',"Late Fine")->sum('original_tot');
                                                                        @endphp

                                                                        @if($tot==$paid)
                                                                            @if($paid>0)
                                                                                @php $status =   "Paid";@endphp
                                                                            @else
                                                                                @php $status =   "Unpaid";@endphp
                                                                            @endif
                                                                        @elseif(($tot>$paid)&&($paid<>0))
                                                                            @php $status =   "Partially Paid";@endphp
                                                                        @elseif(($tot<$paid)&&($paid<>0))
                                                                            @php $status =   "Over Paid";@endphp
                                                                        @else
                                                                            @php $status =   "Unpaid";@endphp
                                                                        @endif
                                                                        @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                            <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                <td>{{$sl++}}</td>
                                                                                <td>
                                                                                    @if($tot<>$paid)
                                                                                        <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                        <label for="{{$singleInvoice->id}}}"></label>
                                                                                    @endif
                                                                                </td>
                                                                                <td>{{$singleInvoice->session_name}}</td>
                                                                                <td>{{$singleInvoice->invoice_id}}</td>
                                                                                <td>
                                                                                    @if($singleInvoice->fees_name<>null)
                                                                                        {{$singleInvoice->fees_name}}
                                                                                    @else
                                                                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                    @endif
                                                                                </td>
                                                                               {{-- <td>{{$singleInvoice->items_total}}</td>--}}
                                                                                <td>{{--{{$singleInvoice->grand_total}}--}}
                                                                                    @if($FinanceInvoiceItem)
                                                                                        {{$FinanceInvoiceItem}}
                                                                                    @endif
                                                                                </td>
                                                                                <td>{{$singleInvoice->grand_discount}}</td>
                                                                                <td>
                                                                                   {{-- {{$singleInvoice->grand_total - $singleInvoice->grand_discount}}--}}
                                                                                    {{--                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}--}}
                                                                                    @if($FinanceInvoiceItem)
                                                                                        {{$FinanceInvoiceItem - $singleInvoice->grand_discount}}
                                                                                    @endif
                                                                                </td>
                                                                                <td>{{$singleInvoice->tax_amount}}</td>
                                                                                <td>{{$singleInvoice->items_total - $singleInvoice->grand_discount}}</td>
                                                                                {{--                                                                        <td>{{ $tot }}</td>--}}
                                                                                <td>
                                                                                    {{ $paid }}
                                                                                </td>
                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                <td>
                                                                                    @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                        <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                        @php
                                                                                            $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                        @endphp
                                                                                        @if ($fine<>null)
                                                                                            <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                        @endif
                                                                                    @else
                                                                                        @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                            <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                        @else
                                                                                            <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                        @endif

                                                                                    @endif
                                                                                    {{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}
                                                                                </td>
                                                                                <td>
                                                                                    @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                        <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                        @can('invoice-cancel')
                                                                                            @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                            @endif
                                                                                        @endcan
                                                                                    @else
                                                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                        @php $check =   false; @endphp
                                                                                        @if(($tot<>$paid))
                                                                                            @php $check =   true; @endphp
                                                                                        @endif
                                                                                        @if(($tot==$paid)&&($paid==0))
                                                                                            @php $check =   true; @endphp
                                                                                        @endif
                                                                                        @if($check)

                                                                                            <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                            @can('invoice-edit')
                                                                                                @if(!in_array('invoice-edit', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <a class="tooltip-toggle" data-tooltip=""><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;
                                                                                                @endif
                                                                                            @endcan
                                                                                            @can('invoice-cancel')
                                                                                                @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                @endif
                                                                                            @endcan
                                                                                        @endif
                                                                                        @if(($tot==$paid)&&($paid>0))

                                                                                            <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                            @role('super_admin')

                                                                                            <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                            @endrole
                                                                                        @endif
                                                                                    @endif
                                                                                </td>
                                                                            </tr>

                                                                        @endif
                                                                    @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @else
                                                            <main class="cd__main">
                                                                <!-- Start DEMO HTML (Use the following code into your project)-->
                                                                <table class="fold-table">
                                                                    <thead>
                                                                    <tr>
                                                                        <th>Range</th>
                                                                        <th>Total AMT</th>
                                                                        <th>Total Discount</th>
                                                                        <th>After Discount</th>
                                                                        <th>Total Paid</th>
                                                                        <th>Remaining</th>
                                                                        <th>Status</th>
                                                                        <th>Pay</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @foreach($sessionRange as $key=>$range)
                                                                        @if($range->tot_remaining_amount <> 0)
                                                                            <tr class="view">
                                                                                <td>{{$range->name}} [{{\Carbon\Carbon::parse($range->start_date)->format('d-M-Y')}} - {{\Carbon\Carbon::parse($range->end_date)->format('d-M-Y')}}]</td>
                                                                                <td>₹ {{$range->grand_total}}</td>
                                                                                <td>₹ {{$range->grand_dis}}</td>
                                                                                <td>₹ {{$range->total_amount}}</td>
                                                                                <td>₹ {{$range->tot_paid_amount}}</td>
                                                                                <td>₹ {{$range->tot_remaining_amount}}</td>
                                                                                @php
                                                                                    $statusRange =   "Unpaid";

                                                                                @endphp
                                                                                @if($range->total_amount==$range->tot_paid_amount)
                                                                                    @if($range->tot_paid_amount>0)
                                                                                        @php $statusRange =   "Paid";@endphp
                                                                                    @else
                                                                                        @php $statusRange =   "Unpaid";@endphp
                                                                                    @endif
                                                                                @elseif(($range->total_amount>$range->tot_paid_amount)&&($range->tot_paid_amount<>0))
                                                                                    @php $statusRange =   "Partially Paid";@endphp
                                                                                @elseif(($range->total_amount<$range->tot_paid_amount)&&($range->tot_paid_amount<>0))
                                                                                    @php $statusRange =   "Over Paid";@endphp
                                                                                @else
                                                                                    @php $statusRange =   "Unpaid";@endphp
                                                                                @endif
                                                                                <td>{{$statusRange}}</td>
                                                                                <td>
                                                                                    <span id="<!--btnGrandTotal-->" class="btn btn-success btn-sm"  data-bs-toggle="modal" data-bs-target="#invoiceGrandPaymentModal">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="<!--grandTotal-->" class="rangeInvTotal" data-bs-invoices="{{$range->invoices_ids}}">{{$range->tot_remaining_amount}}</span>)</span>
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="fold">
                                                                                <td colspan="8">
                                                                                    <div class="fold-content">
                                                                                        <h3>{{$range->name}}</h3>

                                                                                        <table class="table-striped table-bordered">
                                                                                            <thead class="bg-secondary" style="text-align: center">
                                                                                            <tr>
                                                                                                <th rowspan="2">sl</th>
                                                                                                <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                                <th rowspan="2">Session</th>
                                                                                                <th rowspan="2">Invoice ID</th>
                                                                                                <th rowspan="2">Fees Name</th>
                                                                                                <th colspan="5">Amount( ₹ )</th>
                                                                                                <th rowspan="2">Paid</th>
                                                                                                <th rowspan="2">Invoice Date</th>
                                                                                                <th rowspan="2">Due Date</th>
                                                                                                <th rowspan="2">Status</th>
                                                                                                <th rowspan="2">Actions</th>
                                                                                            </tr>
                                                                                            <tr>

                                                                                                <td>Invoice Amount( ₹ )</td>
                                                                                                <td>Discount( ₹ )</td>
                                                                                                <td>After Discount( ₹ )</td>
                                                                                                <td>Tax( ₹ )</td>
                                                                                                <td>Payable Amount( ₹ )</td>

                                                                                            </tr>
                                                                                            </thead>
                                                                                            <tbody style="text-align: center">
                                                                                            @php
                                                                                                $sl   =   1;
                                                                                            @endphp
                                                                                            @foreach($allInvoices as $index=>$singleInvoice)
                                                                                                @if(\Carbon\Carbon::parse($singleInvoice->due_date)->between(\Carbon\Carbon::parse($range->start_date),\Carbon\Carbon::parse($range->end_date)))

                                                                                                    @php
                                                                                                        $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                                        $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                                        $status =   "Unpaid";
                                                                                                        $FinanceInvoiceItem = \App\models\Finance\FinanceInvoiceItem::where(['invoice_id' => $singleInvoice->id])
                                                                    ->where('item_name','<>',"Late Fine")->sum('original_tot');
                                                                                                    @endphp

                                                                                                    @if($tot==$paid)
                                                                                                        @if($paid>0)
                                                                                                            @php $status =   "Paid";@endphp
                                                                                                        @else
                                                                                                            @php $status =   "Unpaid";@endphp
                                                                                                        @endif
                                                                                                    @elseif(($tot>$paid)&&($paid<>0))
                                                                                                        @php $status =   "Partially Paid";@endphp
                                                                                                    @elseif(($tot<$paid)&&($paid<>0))
                                                                                                        @php $status =   "Over Paid";@endphp
                                                                                                    @else
                                                                                                        @php $status =   "Unpaid";@endphp
                                                                                                    @endif
                                                                                                    @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                                        <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                                            <td>{{$sl++}}</td>
                                                                                                            <td>
                                                                                                                @if($tot<>$paid)
                                                                                                                    <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                                    <label for="{{$singleInvoice->id}}}"></label>
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            <td>{{$singleInvoice->session_name}}</td>
                                                                                                            <td>{{$singleInvoice->invoice_id}}</td>
                                                                                                            <td>
                                                                                                                @if($singleInvoice->fees_name<>null)
                                                                                                                    {{$singleInvoice->fees_name}}
                                                                                                                @else
                                                                                                                    {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            {{--<td>{{$singleInvoice->items_total}}</td>--}}
                                                                                                            <td>{{--{{$singleInvoice->grand_total}}--}}
                                                                                                                @if($FinanceInvoiceItem)
                                                                                                                    {{$FinanceInvoiceItem}}
                                                                                                                @endif</td>
                                                                                                            <td>{{$singleInvoice->grand_discount}}</td>
                                                                                                            <td>
                                                                                                                {{--{{$singleInvoice->grand_total - $singleInvoice->grand_discount}}--}}
                                                                                                                {{--                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}--}}
                                                                                                                @if($FinanceInvoiceItem)
                                                                                                                    {{$FinanceInvoiceItem - $singleInvoice->grand_discount}}
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            <td>{{$singleInvoice->tax_amount}}</td>
                                                                                                            <td>{{$singleInvoice->grand_total - $singleInvoice->items_total}}</td>
                                                                                                            {{--                                                                        <td>{{ $tot }}</td>--}}
                                                                                                            <td>
                                                                                                                {{ $paid }}
                                                                                                            </td>
                                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                                            <td>
                                                                                                                @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                                    <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                                    @php
                                                                                                                        $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                                    @endphp
                                                                                                                    @if ($fine<>null)
                                                                                                                        <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                                    @endif
                                                                                                                @else
                                                                                                                    @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                                    @else
                                                                                                                        <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                                    @endif

                                                                                                                @endif
                                                                                                                {{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                                    <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                                    <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                                    <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                                    @can('invoice-cancel')
                                                                                                                        @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                            <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                                        @endif
                                                                                                                    @endcan
                                                                                                                @else
                                                                                                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                                    @php $check =   false; @endphp
                                                                                                                    @if(($tot<>$paid))
                                                                                                                        @php $check =   true; @endphp
                                                                                                                    @endif
                                                                                                                    @if(($tot==$paid)&&($paid==0))
                                                                                                                        @php $check =   true; @endphp
                                                                                                                    @endif
                                                                                                                    @if($check)

                                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                                        @can('invoice-edit')
                                                                                                                            @if(!in_array('invoice-edit', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;
                                                                                                                            @endif
                                                                                                                        @endcan
                                                                                                                        @can('invoice-cancel')
                                                                                                                            @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                                            @endif
                                                                                                                        @endcan
                                                                                                                    @endif
                                                                                                                    @if(($tot==$paid)&&($paid>0))

                                                                                                                        <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                                        @role('super_admin')

                                                                                                                        <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                                        @endrole
                                                                                                                    @endif
                                                                                                                @endif
                                                                                                            </td>
                                                                                                        </tr>

                                                                                                    @endif
                                                                                                @endif
                                                                                            @endforeach
                                                                                            </tbody>
                                                                                        </table>

                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                    @endforeach


                                                                    </tbody>
                                                                </table>
                                                                <!-- END EDMO HTML (Happy Coding!)-->
                                                            </main>
                                                        @endif
                                                    @endif
                                                    {{--<div class="myadmin-dd dd" id="nestable12">
                                                    @foreach($sessionRange as $key=>$range)
                                                            <ol class="dd-list">
                                                                <li class="dd-item @if(\Carbon\Carbon::now()->between(\Carbon\Carbon::parse($range->start_date),\Carbon\Carbon::parse($range->end_date))) @else dd-collapsed @endif " data-id="{{$key}}">
                                                                    <div class="dd-handle bg-success-light"> {{$range->name}} [{{\Carbon\Carbon::parse($range->start_date)->format('d-M-Y')}} - {{\Carbon\Carbon::parse($range->end_date)->format('d-M-Y')}}]

                                                                        <span class="badge badge-pill " style="background-color: #5fbece"> Total AMT: ₹ {{$range->grand_total}}</span>
                                                                        <span class="badge badge-pill " style="background-color: #5fbece"> Total Discount: ₹ {{$range->grand_dis}}</span>
                                                                        <span class="badge badge-pill " style="background-color: #5fbece">After Discount: ₹ {{$range->total_amount}}</span>
                                                                      <span class="badge badge-pill " style="background-color: #5fbece">  Total Paid: ₹ {{$range->tot_paid_amount}}</span>
                                                                      <span class="badge badge-pill " style="background-color: #5fbece">  Remaining: ₹ {{$range->tot_remaining_amount}}</span>

                                                                        @php
                                                                            $statusRange =   "Unpaid";

                                                                        @endphp
                                                                        @if($range->total_amount==$range->tot_paid_amount)
                                                                            @if($range->tot_paid_amount>0)
                                                                                @php $statusRange =   "Paid";@endphp
                                                                            @else
                                                                                @php $statusRange =   "Unpaid";@endphp
                                                                            @endif
                                                                        @elseif(($range->total_amount>$range->tot_paid_amount)&&($range->tot_paid_amount<>0))
                                                                            @php $statusRange =   "Partially Paid";@endphp
                                                                        @elseif(($range->total_amount<$range->tot_paid_amount)&&($range->tot_paid_amount<>0))
                                                                            @php $statusRange =   "Over Paid";@endphp
                                                                        @else
                                                                            @php $statusRange =   "Unpaid";@endphp
                                                                        @endif
                                                                        @if($statusRange == "Paid")
                                                                            <span class="badge badge-pill " style="background-color: #09f609">{{$statusRange}}</span>
                                                                        @elseif($statusRange == "Unpaid")
                                                                            <span class="badge badge-pill badge-danger">{{$statusRange}}</span>
                                                                        @elseif($statusRange == "Partially Paid")
                                                                            <span class="badge badge-pill badge-info">{{$statusRange}}</span>
                                                                        @endif

                                                                        <span id="<!--btnGrandTotal-->" class="btn btn-success btn-sm"  data-bs-toggle="modal" data-bs-target="#invoiceGrandPaymentModal">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="<!--grandTotal-->" class="rangeInvTotal" data-bs-invoices="{{$range->invoices_ids}}">{{$range->tot_remaining_amount}}</span>)</span>

                                                                        <a class="text-danger p-1 pull-right"><i class="glyphicon $rangeglyphicon-trash"></i></a>
                                                                    </div>
                                                                    <ol class="dd-list">
                                                                        <li class="dd-item" data-id="{{$key}}">

                                                                            <div class="table-responsive">
                                                                                <table class="table data-table table-striped table-bordered">
                                                                                    <thead class="bg-secondary" style="text-align: center">
                                                                                    <tr>
                                                                                        <th rowspan="2">sl</th>
                                                                                        <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                        <th rowspan="2">Session</th>
                                                                                        <th rowspan="2">Invoice ID</th>
                                                                                        <th rowspan="2">Fees Name</th>
                                                                                        <th colspan="5">Amount( ₹ )</th>
                                                                                        <th rowspan="2">Paid</th>
                                                                                        <th rowspan="2">Invoice Date</th>
                                                                                        <th rowspan="2">Due Date</th>
                                                                                        <th rowspan="2">Status</th>
                                                                                        <th rowspan="2">Actions</th>
                                                                                    </tr>
                                                                                    <tr>

                                                                                        <td>Invoice Amount( ₹ )</td>
                                                                                        <td>Discount( ₹ )</td>
                                                                                        <td>After Discount( ₹ )</td>
                                                                                        <td>Tax( ₹ )</td>
                                                                                        <td>Payable Amount( ₹ )</td>

                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align: center">
                                                                                    @php
                                                                                        $sl   =   1;
                                                                                    @endphp
                                                                                    @foreach($allInvoices as $index=>$singleInvoice)
                                                                                        @if(\Carbon\Carbon::parse($singleInvoice->due_date)->between(\Carbon\Carbon::parse($range->start_date),\Carbon\Carbon::parse($range->end_date)))

                                                                                            @php
                                                                                                $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                                $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                                $status =   "Unpaid";
                                                                                            @endphp

                                                                                            @if($tot==$paid)
                                                                                                @if($paid>0)
                                                                                                    @php $status =   "Paid";@endphp
                                                                                                @else
                                                                                                    @php $status =   "Unpaid";@endphp
                                                                                                @endif
                                                                                            @elseif(($tot>$paid)&&($paid<>0))
                                                                                                @php $status =   "Partially Paid";@endphp
                                                                                            @elseif(($tot<$paid)&&($paid<>0))
                                                                                                @php $status =   "Over Paid";@endphp
                                                                                            @else
                                                                                                @php $status =   "Unpaid";@endphp
                                                                                            @endif
                                                                                            @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                                <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                                    <td>{{$sl++}}</td>
                                                                                                    <td>
                                                                                                        @if($tot<>$paid)
                                                                                                            <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                            <label for="{{$singleInvoice->id}}}"></label>
                                                                                                        @endif
                                                                                                    </td>
                                                                                                    <td>{{$singleInvoice->session_name}}</td>
                                                                                                    <td>{{$singleInvoice->invoice_id}}</td>
                                                                                                    <td>
                                                                                                        @if($singleInvoice->fees_name<>null)
                                                                                                            {{$singleInvoice->fees_name}}
                                                                                                        @else
                                                                                                            {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                        @endif
                                                                                                    </td>
                                                                                                    <td>{{$singleInvoice->items_total}}</td>
                                                                                                    <td>{{$singleInvoice->grand_discount}}</td>
                                                                                                    <td>
                                                                                                        {{$singleInvoice->tot_amount}}
                                                                                                        --}}{{--                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}--}}{{--
                                                                                                    </td>
                                                                                                    <td>{{$singleInvoice->tax_amount}}</td>
                                                                                                    <td>{{$singleInvoice->tot_amount}}</td>
                                                                                                    --}}{{--                                                                        <td>{{ $tot }}</td>--}}{{--
                                                                                                    <td>
                                                                                                        {{ $paid }}
                                                                                                    </td>
                                                                                                    <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                                    <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                                    <td>
                                                                                                        @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                            <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                            @php
                                                                                                                $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                            @endphp
                                                                                                            @if ($fine<>null)
                                                                                                                <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                            @endif
                                                                                                        @else
                                                                                                            @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                                <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                            @else
                                                                                                                <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                            @endif

                                                                                                        @endif
                                                                                                        --}}{{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}{{--
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                            <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                            <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                            @can('invoice-cancel')
                                                                                                                @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                    <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                                @endif
                                                                                                            @endcan
                                                                                                        @else
                                                                                                            <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                            @php $check =   false; @endphp
                                                                                                            @if(($tot<>$paid))
                                                                                                                @php $check =   true; @endphp
                                                                                                            @endif
                                                                                                            @if(($tot==$paid)&&($paid==0))
                                                                                                                @php $check =   true; @endphp
                                                                                                            @endif
                                                                                                            @if($check)

                                                                                                                <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                                @can('invoice-edit')
                                                                                                                    @if(!in_array('invoice-edit', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;
                                                                                                                    @endif
                                                                                                                @endcan
                                                                                                                @can('invoice-cancel')
                                                                                                                    @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                                    @endif
                                                                                                                @endcan
                                                                                                            @endif
                                                                                                            @if(($tot==$paid)&&($paid>0))

                                                                                                                <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                                <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                                @role('super_admin')

                                                                                                                <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                                @endrole
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    </td>
                                                                                                </tr>

                                                                                            @endif
                                                                                        @endif
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>

                                                                        </li>
                                                                    </ol>
                                                                </li>
                                                            </ol>


                                               --}}{{-- <div class="myadmin-dd dd" id="nestable13">
                                                    <ol class="dd-list">
                                                        <li class="dd-item dd-collapsed" data-id="2">
                                                            <div class="dd-handle bg-success-light"> Quater 2 [01-05-2024 - 31-08-2024]
                                                                <a class="text-danger p-1 pull-right"><i class="glyphicon glyphicon-trash"></i></a>
                                                            </div>
                                                            <ol class="dd-list">
                                                                <li class="dd-item" data-id="2">
                                                                    @if (count($sessionRange)==0)
                                                                        <div class="table-responsive">
                                                                            <table class="table data-table table-striped table-bordered">
                                                                                <thead class="bg-secondary" style="text-align: center">
                                                                                <tr>
                                                                                    <th rowspan="2">sl</th>
                                                                                    <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                    <th rowspan="2">Session</th>
                                                                                    <th rowspan="2">Invoice ID</th>
                                                                                    <th rowspan="2">Fees Name</th>
                                                                                    <th colspan="5">Amount( ₹ )</th>
                                                                                    <th rowspan="2">Paid</th>
                                                                                    <th rowspan="2">Invoice Date</th>
                                                                                    <th rowspan="2">Due Date</th>
                                                                                    <th rowspan="2">Status</th>
                                                                                    <th rowspan="2">Actions</th>
                                                                                </tr>
                                                                                <tr>

                                                                                    <td>Invoice Amount( ₹ )</td>
                                                                                    <td>Discount( ₹ )</td>
                                                                                    <td>After Discount( ₹ )</td>
                                                                                    <td>Tax( ₹ )</td>
                                                                                    <td>Payable Amount( ₹ )</td>

                                                                                </tr>
                                                                                </thead>
                                                                                <tbody style="text-align: center">
                                                                                @php
                                                                                    $sl   =   1;
                                                                                @endphp
                                                                                @foreach($allInvoices as $index=>$singleInvoice)

                                                                                    @php
                                                                                        $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                        $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                        $status =   "Unpaid";
                                                                                    @endphp

                                                                                    @if($tot==$paid)
                                                                                        @if($paid>0)
                                                                                            @php $status =   "Paid";@endphp
                                                                                        @else
                                                                                            @php $status =   "Unpaid";@endphp
                                                                                        @endif
                                                                                    @elseif(($tot>$paid)&&($paid<>0))
                                                                                        @php $status =   "Partially Paid";@endphp
                                                                                    @elseif(($tot<$paid)&&($paid<>0))
                                                                                        @php $status =   "Over Paid";@endphp
                                                                                    @else
                                                                                        @php $status =   "Unpaid";@endphp
                                                                                    @endif
                                                                                    @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                        <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                            <td>{{$sl++}}</td>
                                                                                            <td>
                                                                                                @if($tot<>$paid)
                                                                                                    <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                    <label for="{{$singleInvoice->id}}}"></label>
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->session_name}}</td>
                                                                                            <td>{{$singleInvoice->invoice_id}}</td>
                                                                                            <td>
                                                                                                @if($singleInvoice->fees_name<>null)
                                                                                                    {{$singleInvoice->fees_name}}
                                                                                                @else
                                                                                                    {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->items_total}}</td>
                                                                                            <td>{{$singleInvoice->grand_discount}}</td>
                                                                                            <td>
                                                                                                {{$singleInvoice->tot_amount}}
                                                                                                                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->tax_amount}}</td>
                                                                                            <td>{{$singleInvoice->tot_amount}}</td>
                                                                                                                                                                    <td>{{ $tot }}</td>
                                                                                            <td>
                                                                                                {{ $paid }}
                                                                                            </td>
                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                            <td>
                                                                                                @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                    <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                    @php
                                                                                                        $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                    @endphp
                                                                                                    @if ($fine<>null)
                                                                                                        <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                    @endif
                                                                                                @else
                                                                                                    @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                    @else
                                                                                                        <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                    @endif

                                                                                                @endif
                                                                                                                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                            </td>
                                                                                            <td>
                                                                                                @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                    <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                    <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                    <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                    @can('invoice-cancel')
                                                                                                        @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                @else
                                                                                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                    @php $check =   false; @endphp
                                                                                                    @if(($tot<>$paid))
                                                                                                        @php $check =   true; @endphp
                                                                                                    @endif
                                                                                                    @if(($tot==$paid)&&($paid==0))
                                                                                                        @php $check =   true; @endphp
                                                                                                    @endif
                                                                                                    @if($check)

                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                    @endif
                                                                                                    @if(($tot==$paid)&&($paid>0))

                                                                                                        <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                        @role('super_admin')

                                                                                                        <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                        @endrole
                                                                                                    @endif
                                                                                                @endif
                                                                                            </td>
                                                                                        </tr>

                                                                                    @endif
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    @else
                                                                        @foreach($sessionRange as $range)
                                                                            <div class="table-responsive">
                                                                                <table class="table data-table table-striped table-bordered">
                                                                                    <thead class="bg-secondary" style="text-align: center">
                                                                                    <tr>
                                                                                        <th rowspan="2">sl</th>
                                                                                        <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                        <th rowspan="2">Session</th>
                                                                                        <th rowspan="2">Invoice ID</th>
                                                                                        <th rowspan="2">Fees Name</th>
                                                                                        <th colspan="5">Amount( ₹ )</th>
                                                                                        <th rowspan="2">Paid</th>
                                                                                        <th rowspan="2">Invoice Date</th>
                                                                                        <th rowspan="2">Due Date</th>
                                                                                        <th rowspan="2">Status</th>
                                                                                        <th rowspan="2">Actions</th>
                                                                                    </tr>
                                                                                    <tr>

                                                                                        <td>Invoice Amount( ₹ )</td>
                                                                                        <td>Discount( ₹ )</td>
                                                                                        <td>After Discount( ₹ )</td>
                                                                                        <td>Tax( ₹ )</td>
                                                                                        <td>Payable Amount( ₹ )</td>

                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align: center">
                                                                                    @php
                                                                                        $sl   =   1;
                                                                                    @endphp
                                                                                    @foreach($range->allInvoices as $index=>$singleInvoice)

                                                                                        @php
                                                                                            $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                            $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                            $status =   "Unpaid";
                                                                                        @endphp

                                                                                        @if($tot==$paid)
                                                                                            @if($paid>0)
                                                                                                @php $status =   "Paid";@endphp
                                                                                            @else
                                                                                                @php $status =   "Unpaid";@endphp
                                                                                            @endif
                                                                                        @elseif(($tot>$paid)&&($paid<>0))
                                                                                            @php $status =   "Partially Paid";@endphp
                                                                                        @elseif(($tot<$paid)&&($paid<>0))
                                                                                            @php $status =   "Over Paid";@endphp
                                                                                        @else
                                                                                            @php $status =   "Unpaid";@endphp
                                                                                        @endif
                                                                                        @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                            <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                                <td>{{$sl++}}</td>
                                                                                                <td>
                                                                                                    @if($tot<>$paid)
                                                                                                        <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                        <label for="{{$singleInvoice->id}}}"></label>
                                                                                                    @endif
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->session_name}}</td>
                                                                                                <td>{{$singleInvoice->invoice_id}}</td>
                                                                                                <td>
                                                                                                    @if($singleInvoice->fees_name<>null)
                                                                                                        {{$singleInvoice->fees_name}}
                                                                                                    @else
                                                                                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                    @endif
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->items_total}}</td>
                                                                                                <td>{{$singleInvoice->discount_amount}}</td>
                                                                                                <td>
                                                                                                    {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->tax_amount}}</td>
                                                                                                <td>{{ $tot }}</td>
                                                                                                <td>
                                                                                                    {{ $paid }}
                                                                                                </td>
                                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                                <td>
                                                                                                    @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                        <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                        @php
                                                                                                            $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                        @endphp
                                                                                                        @if ($fine<>null)
                                                                                                            <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                        @endif
                                                                                                    @else
                                                                                                        @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                            <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                        @else
                                                                                                            <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                        @endif

                                                                                                    @endif
                                                                                                                                                                            <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                </td>
                                                                                                <td>
                                                                                                    @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                        <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                        @can('invoice-cancel')
                                                                                                            @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    @else
                                                                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                        @php $check =   false; @endphp
                                                                                                        @if(($tot<>$paid))
                                                                                                            @php $check =   true; @endphp
                                                                                                        @endif
                                                                                                        @if(($tot==$paid)&&($paid==0))
                                                                                                            @php $check =   true; @endphp
                                                                                                        @endif
                                                                                                        @if($check)

                                                                                                            <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                                            <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                        @endif
                                                                                                        @if(($tot==$paid)&&($paid>0))

                                                                                                            <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                            @role('super_admin')

                                                                                                            <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                            @endrole
                                                                                                        @endif
                                                                                                    @endif
                                                                                                </td>
                                                                                            </tr>

                                                                                        @endif
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </li>
                                                            </ol>
                                                        </li>
                                                    </ol>
                                                </div>--}}{{--


                                                    @endforeach
                                                    </div>--}}
                                                @endif

                                              {{--  <div class="myadmin-dd dd" id="nestable12">
                                                    <ol class="dd-list">
                                                        <li class="dd-item dd-collapsed" data-id="2">
                                                            <div class="dd-handle bg-success-light"> Quater 1 [01-01-2024 - 30-04-2024]
                                                                <a class="text-danger p-1 pull-right"><i class="glyphicon glyphicon-trash"></i></a>
                                                            </div>
                                                            <ol class="dd-list">
                                                                <li class="dd-item" data-id="2">
                                                                    @if (count($sessionRange)==0)
                                                                        <div class="table-responsive">
                                                                            <table class="table data-table table-striped table-bordered">
                                                                                <thead class="bg-secondary" style="text-align: center">
                                                                                <tr>
                                                                                    <th rowspan="2">sl</th>
                                                                                    <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                    <th rowspan="2">Session</th>
                                                                                    <th rowspan="2">Invoice ID</th>
                                                                                    <th rowspan="2">Fees Name</th>
                                                                                    <th colspan="5">Amount( ₹ )</th>
                                                                                    <th rowspan="2">Paid</th>
                                                                                    <th rowspan="2">Invoice Date</th>
                                                                                    <th rowspan="2">Due Date</th>
                                                                                    <th rowspan="2">Status</th>
                                                                                    <th rowspan="2">Actions</th>
                                                                                </tr>
                                                                                <tr>

                                                                                    <td>Invoice Amount( ₹ )</td>
                                                                                    <td>Discount( ₹ )</td>
                                                                                    <td>After Discount( ₹ )</td>
                                                                                    <td>Tax( ₹ )</td>
                                                                                    <td>Payable Amount( ₹ )</td>

                                                                                </tr>
                                                                                </thead>
                                                                                <tbody style="text-align: center">
                                                                                @php
                                                                                    $sl   =   1;
                                                                                @endphp
                                                                                @foreach($allInvoices as $index=>$singleInvoice)

                                                                                    @php
                                                                                        $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                        $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                        $status =   "Unpaid";
                                                                                    @endphp

                                                                                    @if($tot==$paid)
                                                                                        @if($paid>0)
                                                                                            @php $status =   "Paid";@endphp
                                                                                        @else
                                                                                            @php $status =   "Unpaid";@endphp
                                                                                        @endif
                                                                                    @elseif(($tot>$paid)&&($paid<>0))
                                                                                        @php $status =   "Partially Paid";@endphp
                                                                                    @elseif(($tot<$paid)&&($paid<>0))
                                                                                        @php $status =   "Over Paid";@endphp
                                                                                    @else
                                                                                        @php $status =   "Unpaid";@endphp
                                                                                    @endif
                                                                                    @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                        <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                            <td>{{$sl++}}</td>
                                                                                            <td>
                                                                                                @if($tot<>$paid)
                                                                                                    <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                    <label for="{{$singleInvoice->id}}}"></label>
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->session_name}}</td>
                                                                                            <td>{{$singleInvoice->invoice_id}}</td>
                                                                                            <td>
                                                                                                @if($singleInvoice->fees_name<>null)
                                                                                                    {{$singleInvoice->fees_name}}
                                                                                                @else
                                                                                                    {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->items_total}}</td>
                                                                                            <td>{{$singleInvoice->grand_discount}}</td>
                                                                                            <td>
                                                                                                {{$singleInvoice->tot_amount}}
                                                                                                --}}{{--                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}--}}{{--
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->tax_amount}}</td>
                                                                                            <td>{{$singleInvoice->tot_amount}}</td>
                                                                                            --}}{{--                                                                        <td>{{ $tot }}</td>--}}{{--
                                                                                            <td>
                                                                                                {{ $paid }}
                                                                                            </td>
                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                            <td>
                                                                                                @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                    <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                    @php
                                                                                                        $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                    @endphp
                                                                                                    @if ($fine<>null)
                                                                                                        <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                    @endif
                                                                                                @else
                                                                                                    @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                    @else
                                                                                                        <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                    @endif

                                                                                                @endif
                                                                                                --}}{{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}{{--
                                                                                            </td>
                                                                                            <td>
                                                                                                @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                    <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                    <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                    <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                    @can('invoice-cancel')
                                                                                                        @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                @else
                                                                                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                    @php $check =   false; @endphp
                                                                                                    @if(($tot<>$paid))
                                                                                                        @php $check =   true; @endphp
                                                                                                    @endif
                                                                                                    @if(($tot==$paid)&&($paid==0))
                                                                                                        @php $check =   true; @endphp
                                                                                                    @endif
                                                                                                    @if($check)

                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                    @endif
                                                                                                    @if(($tot==$paid)&&($paid>0))

                                                                                                        <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                        @role('super_admin')

                                                                                                        <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                        @endrole
                                                                                                    @endif
                                                                                                @endif
                                                                                            </td>
                                                                                        </tr>

                                                                                    @endif
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    @else
                                                                        @foreach($sessionRange as $range)
                                                                            <div class="table-responsive">
                                                                                <table class="table data-table table-striped table-bordered">
                                                                                    <thead class="bg-secondary" style="text-align: center">
                                                                                    <tr>
                                                                                        <th rowspan="2">sl</th>
                                                                                        <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                        <th rowspan="2">Session</th>
                                                                                        <th rowspan="2">Invoice ID</th>
                                                                                        <th rowspan="2">Fees Name</th>
                                                                                        <th colspan="5">Amount( ₹ )</th>
                                                                                        <th rowspan="2">Paid</th>
                                                                                        <th rowspan="2">Invoice Date</th>
                                                                                        <th rowspan="2">Due Date</th>
                                                                                        <th rowspan="2">Status</th>
                                                                                        <th rowspan="2">Actions</th>
                                                                                    </tr>
                                                                                    <tr>

                                                                                        <td>Invoice Amount( ₹ )</td>
                                                                                        <td>Discount( ₹ )</td>
                                                                                        <td>After Discount( ₹ )</td>
                                                                                        <td>Tax( ₹ )</td>
                                                                                        <td>Payable Amount( ₹ )</td>

                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align: center">
                                                                                    @php
                                                                                        $sl   =   1;
                                                                                    @endphp
                                                                                    @foreach($range->allInvoices as $index=>$singleInvoice)

                                                                                        @php
                                                                                            $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                            $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                            $status =   "Unpaid";
                                                                                        @endphp

                                                                                        @if($tot==$paid)
                                                                                            @if($paid>0)
                                                                                                @php $status =   "Paid";@endphp
                                                                                            @else
                                                                                                @php $status =   "Unpaid";@endphp
                                                                                            @endif
                                                                                        @elseif(($tot>$paid)&&($paid<>0))
                                                                                            @php $status =   "Partially Paid";@endphp
                                                                                        @elseif(($tot<$paid)&&($paid<>0))
                                                                                            @php $status =   "Over Paid";@endphp
                                                                                        @else
                                                                                            @php $status =   "Unpaid";@endphp
                                                                                        @endif
                                                                                        @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                            <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                                <td>{{$sl++}}</td>
                                                                                                <td>
                                                                                                    @if($tot<>$paid)
                                                                                                        <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                        <label for="{{$singleInvoice->id}}}"></label>
                                                                                                    @endif
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->session_name}}</td>
                                                                                                <td>{{$singleInvoice->invoice_id}}</td>
                                                                                                <td>
                                                                                                    @if($singleInvoice->fees_name<>null)
                                                                                                        {{$singleInvoice->fees_name}}
                                                                                                    @else
                                                                                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                    @endif
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->items_total}}</td>
                                                                                                <td>{{$singleInvoice->discount_amount}}</td>
                                                                                                <td>
                                                                                                    {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->tax_amount}}</td>
                                                                                                <td>{{ $tot }}</td>
                                                                                                <td>
                                                                                                    {{ $paid }}
                                                                                                </td>
                                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                                <td>
                                                                                                    @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                        <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                        @php
                                                                                                            $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                        @endphp
                                                                                                        @if ($fine<>null)
                                                                                                            <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                        @endif
                                                                                                    @else
                                                                                                        @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                            <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                        @else
                                                                                                            <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                        @endif

                                                                                                    @endif
                                                                                                    --}}{{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}{{--
                                                                                                </td>
                                                                                                <td>
                                                                                                    @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                        <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                        @can('invoice-cancel')
                                                                                                            @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    @else
                                                                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                        @php $check =   false; @endphp
                                                                                                        @if(($tot<>$paid))
                                                                                                            @php $check =   true; @endphp
                                                                                                        @endif
                                                                                                        @if(($tot==$paid)&&($paid==0))
                                                                                                            @php $check =   true; @endphp
                                                                                                        @endif
                                                                                                        @if($check)

                                                                                                            <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                                            <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                        @endif
                                                                                                        @if(($tot==$paid)&&($paid>0))

                                                                                                            <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                            @role('super_admin')

                                                                                                            <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                            @endrole
                                                                                                        @endif
                                                                                                    @endif
                                                                                                </td>
                                                                                            </tr>

                                                                                        @endif
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </li>
                                                            </ol>
                                                        </li>
                                                    </ol>
                                                </div>

                                                <div class="myadmin-dd dd" id="nestable13">
                                                    <ol class="dd-list">
                                                        <li class="dd-item dd-collapsed" data-id="2">
                                                            <div class="dd-handle bg-success-light"> Quater 2 [01-05-2024 - 31-08-2024]
                                                                <a class="text-danger p-1 pull-right"><i class="glyphicon glyphicon-trash"></i></a>
                                                            </div>
                                                            <ol class="dd-list">
                                                                <li class="dd-item" data-id="2">
                                                                    @if (count($sessionRange)==0)
                                                                        <div class="table-responsive">
                                                                            <table class="table data-table table-striped table-bordered">
                                                                                <thead class="bg-secondary" style="text-align: center">
                                                                                <tr>
                                                                                    <th rowspan="2">sl</th>
                                                                                    <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                    <th rowspan="2">Session</th>
                                                                                    <th rowspan="2">Invoice ID</th>
                                                                                    <th rowspan="2">Fees Name</th>
                                                                                    <th colspan="5">Amount( ₹ )</th>
                                                                                    <th rowspan="2">Paid</th>
                                                                                    <th rowspan="2">Invoice Date</th>
                                                                                    <th rowspan="2">Due Date</th>
                                                                                    <th rowspan="2">Status</th>
                                                                                    <th rowspan="2">Actions</th>
                                                                                </tr>
                                                                                <tr>

                                                                                    <td>Invoice Amount( ₹ )</td>
                                                                                    <td>Discount( ₹ )</td>
                                                                                    <td>After Discount( ₹ )</td>
                                                                                    <td>Tax( ₹ )</td>
                                                                                    <td>Payable Amount( ₹ )</td>

                                                                                </tr>
                                                                                </thead>
                                                                                <tbody style="text-align: center">
                                                                                @php
                                                                                    $sl   =   1;
                                                                                @endphp
                                                                                @foreach($allInvoices as $index=>$singleInvoice)

                                                                                    @php
                                                                                        $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                        $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                        $status =   "Unpaid";
                                                                                    @endphp

                                                                                    @if($tot==$paid)
                                                                                        @if($paid>0)
                                                                                            @php $status =   "Paid";@endphp
                                                                                        @else
                                                                                            @php $status =   "Unpaid";@endphp
                                                                                        @endif
                                                                                    @elseif(($tot>$paid)&&($paid<>0))
                                                                                        @php $status =   "Partially Paid";@endphp
                                                                                    @elseif(($tot<$paid)&&($paid<>0))
                                                                                        @php $status =   "Over Paid";@endphp
                                                                                    @else
                                                                                        @php $status =   "Unpaid";@endphp
                                                                                    @endif
                                                                                    @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                        <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                            <td>{{$sl++}}</td>
                                                                                            <td>
                                                                                                @if($tot<>$paid)
                                                                                                    <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                    <label for="{{$singleInvoice->id}}}"></label>
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->session_name}}</td>
                                                                                            <td>{{$singleInvoice->invoice_id}}</td>
                                                                                            <td>
                                                                                                @if($singleInvoice->fees_name<>null)
                                                                                                    {{$singleInvoice->fees_name}}
                                                                                                @else
                                                                                                    {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                @endif
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->items_total}}</td>
                                                                                            <td>{{$singleInvoice->grand_discount}}</td>
                                                                                            <td>
                                                                                                {{$singleInvoice->tot_amount}}
                                                                                                --}}{{--                                                                            {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}--}}{{--
                                                                                            </td>
                                                                                            <td>{{$singleInvoice->tax_amount}}</td>
                                                                                            <td>{{$singleInvoice->tot_amount}}</td>
                                                                                            --}}{{--                                                                        <td>{{ $tot }}</td>--}}{{--
                                                                                            <td>
                                                                                                {{ $paid }}
                                                                                            </td>
                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                            <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                            <td>
                                                                                                @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                    <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                    @php
                                                                                                        $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                    @endphp
                                                                                                    @if ($fine<>null)
                                                                                                        <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                    @endif
                                                                                                @else
                                                                                                    @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                    @else
                                                                                                        <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                    @endif

                                                                                                @endif
                                                                                                --}}{{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}{{--
                                                                                            </td>
                                                                                            <td>
                                                                                                @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                    <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                    <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                    <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                    @can('invoice-cancel')
                                                                                                        @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                @else
                                                                                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                    @php $check =   false; @endphp
                                                                                                    @if(($tot<>$paid))
                                                                                                        @php $check =   true; @endphp
                                                                                                    @endif
                                                                                                    @if(($tot==$paid)&&($paid==0))
                                                                                                        @php $check =   true; @endphp
                                                                                                    @endif
                                                                                                    @if($check)

                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                    @endif
                                                                                                    @if(($tot==$paid)&&($paid>0))

                                                                                                        <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                        @role('super_admin')

                                                                                                        <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                        @endrole
                                                                                                    @endif
                                                                                                @endif
                                                                                            </td>
                                                                                        </tr>

                                                                                    @endif
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    @else
                                                                        @foreach($sessionRange as $range)
                                                                            <div class="table-responsive">
                                                                                <table class="table data-table table-striped table-bordered">
                                                                                    <thead class="bg-secondary" style="text-align: center">
                                                                                    <tr>
                                                                                        <th rowspan="2">sl</th>
                                                                                        <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                                                                        <th rowspan="2">Session</th>
                                                                                        <th rowspan="2">Invoice ID</th>
                                                                                        <th rowspan="2">Fees Name</th>
                                                                                        <th colspan="5">Amount( ₹ )</th>
                                                                                        <th rowspan="2">Paid</th>
                                                                                        <th rowspan="2">Invoice Date</th>
                                                                                        <th rowspan="2">Due Date</th>
                                                                                        <th rowspan="2">Status</th>
                                                                                        <th rowspan="2">Actions</th>
                                                                                    </tr>
                                                                                    <tr>

                                                                                        <td>Invoice Amount( ₹ )</td>
                                                                                        <td>Discount( ₹ )</td>
                                                                                        <td>After Discount( ₹ )</td>
                                                                                        <td>Tax( ₹ )</td>
                                                                                        <td>Payable Amount( ₹ )</td>

                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align: center">
                                                                                    @php
                                                                                        $sl   =   1;
                                                                                    @endphp
                                                                                    @foreach($range->allInvoices as $index=>$singleInvoice)

                                                                                        @php
                                                                                            $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                                            $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                                            $status =   "Unpaid";
                                                                                        @endphp

                                                                                        @if($tot==$paid)
                                                                                            @if($paid>0)
                                                                                                @php $status =   "Paid";@endphp
                                                                                            @else
                                                                                                @php $status =   "Unpaid";@endphp
                                                                                            @endif
                                                                                        @elseif(($tot>$paid)&&($paid<>0))
                                                                                            @php $status =   "Partially Paid";@endphp
                                                                                        @elseif(($tot<$paid)&&($paid<>0))
                                                                                            @php $status =   "Over Paid";@endphp
                                                                                        @else
                                                                                            @php $status =   "Unpaid";@endphp
                                                                                        @endif
                                                                                        @if($status=="Unpaid"||$status=="Partially Paid"||$status=="Over Paid")

                                                                                            <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                                                <td>{{$sl++}}</td>
                                                                                                <td>
                                                                                                    @if($tot<>$paid)
                                                                                                        <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                                                                        <label for="{{$singleInvoice->id}}}"></label>
                                                                                                    @endif
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->session_name}}</td>
                                                                                                <td>{{$singleInvoice->invoice_id}}</td>
                                                                                                <td>
                                                                                                    @if($singleInvoice->fees_name<>null)
                                                                                                        {{$singleInvoice->fees_name}}
                                                                                                    @else
                                                                                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                                                                    @endif
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->items_total}}</td>
                                                                                                <td>{{$singleInvoice->discount_amount}}</td>
                                                                                                <td>
                                                                                                    {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}
                                                                                                </td>
                                                                                                <td>{{$singleInvoice->tax_amount}}</td>
                                                                                                <td>{{ $tot }}</td>
                                                                                                <td>
                                                                                                    {{ $paid }}
                                                                                                </td>
                                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                                                <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                                                                <td>
                                                                                                    @if(\Carbon\Carbon::parse($singleInvoice->due_date)->lt(\Carbon\Carbon::now()))

                                                                                                        <span class="badge badge-pill badge-warning">Overdue {{(\Carbon\Carbon::parse($singleInvoice->due_date)->diffInDays(\Carbon\Carbon::now()))}} day(s)</span>
                                                                                                        @php
                                                                                                            $fine   =   \App\Services\MyHelper::getLateFeesDetails($singleInvoice->id);
                                                                                                        @endphp
                                                                                                        @if ($fine<>null)
                                                                                                            <span class="badge badge-pill badge-danger" style="padding-top: 1%">Fine ₹ {{$fine}}</span>
                                                                                                        @endif
                                                                                                    @else
                                                                                                        @if((\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date)))>5)
                                                                                                            <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                                                        @else
                                                                                                            <span class="badge badge-pill badge-warning">Due in {{\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($singleInvoice->due_date))+1}} day(s)</span>
                                                                                                        @endif

                                                                                                    @endif
                                                                                                    --}}{{--                                                                        <span class="badge badge-pill badge-warning">{{$status}}</span>--}}{{--
                                                                                                </td>
                                                                                                <td>
                                                                                                    @if($status=="Partially Paid"||$status=="Over Paid")
                                                                                                        <span class="badge badge-pill badge-info">{{$status}}</span>
                                                                                                        <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                        <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                                        @can('invoice-cancel')
                                                                                                            @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <a class="tooltip-toggle" data-tooltip="delete payment record"><i class="glyphicon glyphicon-remove" style="color: red;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewPaymentModal"></i></a>&nbsp;
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    @else
                                                                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                                                        @php $check =   false; @endphp
                                                                                                        @if(($tot<>$paid))
                                                                                                            @php $check =   true; @endphp
                                                                                                        @endif
                                                                                                        @if(($tot==$paid)&&($paid==0))
                                                                                                            @php $check =   true; @endphp
                                                                                                        @endif
                                                                                                        @if($check)

                                                                                                            <a class="tooltip-toggle" data-tooltip="Payment"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                                            <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                                        @endif
                                                                                                        @if(($tot==$paid)&&($paid>0))

                                                                                                            <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                                            @role('super_admin')

                                                                                                            <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>
                                                                                                            @endrole
                                                                                                        @endif
                                                                                                    @endif
                                                                                                </td>
                                                                                            </tr>

                                                                                        @endif
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </li>
                                                            </ol>
                                                        </li>
                                                    </ol>
                                                </div>--}}

                                            </div>
                                            <div id="navpills-2" class="tab-pane">
                                                <h3>Receipt</h3>
                                                <div class="table-responsive">
                                                    <table class="table data-table table-striped table-bordered" style="width:100%">
                                                        <thead class="bg-secondary" style="text-align: center">
                                                        <tr>
                                                            <td>sl</td>
                                                            {{--                                            <td><label for="enableAllAbi"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"> Select All</label></td>--}}
                                                            <td>Invoice ID / Receipt ID</td>
                                                            <td>Session</td>
                                                            <td>Fees Name</td>
                                                            <td>Amount( ₹ )</td>
                                                            <td>Paid Amount( ₹ )</td>
                                                            {{--<td>Invoice Date</td>
                                                            <td>Due Date</td>--}}
                                                            <td>Payment Date</td>
                                                            <td>Status</td>
                                                            <td>Actions</td>
                                                        </tr>
                                                        </thead>
                                                        <tbody style="text-align: center">
                                                        @php
                                                            $sl   =   1;
                                                        @endphp
                                                        @foreach($allInvoices as $index=>$singleInvoice)
                                                            {{--                                            check multi--}}
                                                            @php $exist    =   \App\Services\MyHelper::checkInvoiceMulti($singleInvoice->id) @endphp
                                                            @if(!$exist)
                                                                @php
                                                                    $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                                    $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                                    $status =   "Unpaid";

                                                                     $details   =  \App\Services\MyHelper::displayInvoicePaymentDetails($singleInvoice->id);

                                                                @endphp

                                                                @if($tot==$paid)
                                                                    @if($paid>0)
                                                                        @php $status =   "Paid";@endphp
                                                                    @elseif($paid==0)
                                                                        @if($details<>null)
                                                                            @php $status =   "Paid";@endphp
                                                                        @endif
                                                                    @else
                                                                        @php $status =   "Unpaid";@endphp
                                                                    @endif
                                                                @elseif(($tot>$paid)&&($paid<>0))
                                                                    @php $status =   "Partially Paid";@endphp
                                                                @else
                                                                    @php $status =   "Unpaid";@endphp
                                                                @endif
                                                                @if($status=="Paid")
                                                                    <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                                        <td>{{$sl++}}</td>
                                                                        {{--                                                    <td>--}}
                                                                        {{--                                                        @if($tot<>$paid)--}}
                                                                        {{--                                                            <input type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">--}}
                                                                        {{--                                                        @endif--}}
                                                                        {{--                                                    </td>--}}
                                                                        <td>{{$singleInvoice->invoice_id}}</td>
                                                                        <td>{{$singleInvoice->session_name}}</td>
                                                                        <td>
                                                                            <span  style="display: block">{{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}</span>
                                                                        </td>
                                                                        <td>
                                                                            {{ $tot }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $paid }}
                                                                        </td>
                                                                        {{--<td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                                        <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>--}}
                                                                        <td>

                                                                            <span>{{\Carbon\Carbon::parse($details->payment_date)->format('d-m-Y h:i:s')}}</span>
                                                                        </td>
                                                                        <td>
                                                                            <span class="badge badge-pill badge-success">{{$status}}</span>
                                                                        </td>
                                                                        <td>
                                                                            <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open"  style="color: #1bafec" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i></a>
                                                                            @php $check =   false; @endphp
                                                                            @if(($tot<>$paid))
                                                                                @php $check =   true; @endphp
                                                                            @endif
                                                                            @if(($tot==$paid)&&($paid==0))
                                                                                @php $check =   true; @endphp
                                                                            @endif
                                                                            {{--@if($check)
                                                                                <a class="tooltip-toggle" data-tooltip="Paymenttt Detail"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;

                                                                                <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i></a>&nbsp;

                                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                            @endif--}}
                                                                            @if(($tot==$paid)&&($paid>=0))

                                                                                <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                                @can('invoice-cancel')
                                                                                    @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i></a>&nbsp;
                                                                                    @endif
                                                                                @endcan
                                                                            @endif
                                                                            <a href="{{route("page-downoad",[Hashids::encode($singleInvoice->id),$session_id,'download'=>'pdf'])}}" class="btn" style="background-color: green; color:white; margin-top: 4%; margin-bottom: 4%">Generate</a>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @else

                                                            @endif
                                                        @endforeach

                                                        @foreach($myMultiPayment as $index=>$sinMulti)
                                                            @php $status =   "N/A";@endphp
                                                            @if($sinMulti->total==$sinMulti->paid)
                                                                @if($sinMulti->paid>0)
                                                                    @php $status =   "Paid";@endphp
                                                                @else
                                                                    @php $status =   "Unpaid!";@endphp
                                                                @endif
                                                            @elseif(($sinMulti->total>$sinMulti->paid)&&($sinMulti->paid<>0))
                                                                @php $status =   "Partially Paid";@endphp
                                                            @else
                                                                @php $status =   "Unpaid!!";@endphp
                                                            @endif
                                                            @if($status=="Paid" || $status=="Partially Paid")
                                                                <tr id="multiPay{{$sinMulti->id}}">
                                                                    <td>{{$sl++}}</td>
                                                                    <td>{{$sinMulti->transaction_id}}</td>
                                                                    <td>
                                                                        @foreach($sinMulti->fee_session as $session)
                                                                            <p>{{$session[0]}}</p>
                                                                    @endforeach
                                                                    <td>
                                                                        @foreach($sinMulti->fees_detail as $sinFee)
                                                                            <span  style="display: block">{{$sinFee}}</span>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        {{$sinMulti->total}}

                                                                    </td>
                                                                    <td>{{$sinMulti->paid}}</td>
                                                                    <td>{{$sinMulti->payment_date}}</td>
                                                                    {{--                                                <td>{{\Carbon\Carbon::parse($sinMulti->created_at)->format('d-m-Y H:i:s')}}</td>--}}
                                                                    <td>
                                                                        <span class="badge badge-pill badge-success">{{$status}}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if($status=="Paid")
                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-multi-invoice",[Hashids::encode($sinMulti->id),$session_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                            @can('invoice-cancel')
                                                                                @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                                                    <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidMultiInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{$sinMulti->id}}"></i></a>
                                                                                @endif
                                                                            @endcan
                                                                        @elseif($status=="Partially Paid")
                                                                            <span>Refer Fees & Invoices Tab</span>
                                                                            {{--<a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-multi-invoice",[Hashids::encode($sinMulti->id)])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>--}}&nbsp;
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        </tbody>
                                                    </table>

                                                    {{--invoice payment modal--}}{{--
                                                    @include('finance.invoice_payment_model')

                                                    --}}{{--single invoice detail modal--}}{{--
                                                    <div id="viewModal">
                                                        <div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                                            <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">View Invoice</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-8">
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                                            <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                                            <label for="" class="form-control">@{{ invoiceDetail.invoice_date }}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                                            <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="form-group">
                                                                                            <label for="due_date" class="col-form-label">Due Date:</label>
                                                                                            <label for="" class="form-control">@{{ invoiceDetail.due_date }}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label for="fees_description" class="col-form-label">Description:</label>
                                                                                            <label for="" class="form-control">@{{ financeFees.description}}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="table-responsive" style="margin-top: 10%">
                                                                                    <table class="table" style="width:100%">
                                                                                        <thead class="thead-dark">
                                                                                        <tr>
                                                                                            <td>sl</td>
                                                                                            <td>Line Item</td>
                                                                                            <td>Rate</td>
                                                                                            <td>Qty</td>
                                                                                            <td>Item Total</td>
                                                                                        </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                        <tr v-for="(sinItem,index) in invoiceItem">
                                                                                            <td>
                                                                                                @{{ ++index }}
                                                                                            </td>
                                                                                            <td>
                                                                                                <div>
                                                                                                    <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                                                                                </div>
                                                                                            </td>
                                                                                            <td>
                                                                                                <label for="" class="form-control">@{{ sinItem['rate'] }}</label>
                                                                                            </td>
                                                                                            <td>
                                                                                                <label for="" class="form-control">@{{ sinItem['qty'] }}</label>
                                                                                            <td>
                                                                                    <span>
                                                                                        @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                                    </span>
                                                                                            </td>
                                                                                        </tr>


                                                                                        </tbody>
                                                                                    </table>

                                                                                    <hr>
                                                                                    <div align="right">
                                                                                        Sub Total :
                                                                                        <span>
                                                                                @{{ computedAllItemTotal }}
                                                                            </span>
                                                                                    </div>
                                                                                    <div align="right">

                                                                                        <div v-if="enDis==1">
                                                                                            <div>
                                                                                                After Discount : @{{ computedDiscountAllItemTotal }}
                                                                                            </div>
                                                                                            <div>
                                                                                                Discount Amount : @{{ computedDiscountAmount }}
                                                                                            </div>
                                                                                            <div>
                                                                                                <div class="col-md-3">
                                                                                                    <label for="">@{{ disLabel }} : </label>
                                                                                                    <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                                    <label for="">@{{ disQty }}</label>
                                                                                                    <label for="" v-if="disType=='percentage'"> %</label>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div align="right">
                                                                                        <div>
                                                                                            <div class="col-md-6">
                                                                                                --}}{{--<span>Enable Tax </span>
                                                                                                <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1" @click="enTax=1">
                                                                                                <label for="taxYes">Yes</label>
                                                                                                <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0" checked @click="enTax=0">
                                                                                                <label for="taxNo">No</label>--}}{{--


                                                                                                --}}{{--<div v-if="enTax==0">
                                                                                                    <input type="radio" name="enableTax" id="taxYes" value="1" @click="enTax=1">
                                                                                                    <label for="taxYes">Yes</label>
                                                                                                    <input type="radio" name="enableTax" id="taxNo" value="0" checked @click="enTax=0">
                                                                                                    <label for="taxNo">No</label>
                                                                                                </div>
                                                                                                <div v-else>
                                                                                                    <input type="radio" name="enableTax" id="taxYes" value="1" checked @click="enTax=1">
                                                                                                    <label for="taxYes">Yes</label>
                                                                                                    <input type="radio" name="enableTax" id="taxNo" value="0" @click="enTax=0">
                                                                                                    <label for="taxNo">No</label>
                                                                                                </div>--}}{{--
                                                                                            </div>
                                                                                        </div>
                                                                                        <div v-if="enTax==1">
                                                                                            Tax : @{{ computedTaxAmount }}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div align="right">
                                                                                        Grand Total : @{{ computedGrandTotal }}
                                                                                    </div>

                                                                                </div>

                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div style="margin-top: 60%" v-if="enTax==1">
                                                                                    Taxes
                                                                                    <div class="table-responsive">
                                                                                        <table class="table" width="100%">
                                                                                            <thead class="thead-dark">
                                                                                            <tr>
                                                                                                <td>sl</td>
                                                                                                <td>Tax Name</td>
                                                                                                <td>Rate (%)</td>
                                                                                            </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                            <tr v-for="(singleTax,index) in invoiceTax">
                                                                                                <td>@{{ index+1 }}</td>
                                                                                                <td>
                                                                                                    <label for="">@{{ singleTax['tax_name'] }}</label>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <label for="">@{{ singleTax['tax_rate'] }}</label>
                                                                                                </td>

                                                                                            </tr>
                                                                                            </tbody>
                                                                                        </table>

                                                                                        <hr>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    @can('finance-write')
                                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            --}}{{--single invoice edit modal--}}{{--
                                                            <div id="editModal">
                                                                <div class="modal fade" id="editInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                                                    <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="exampleModalLabel">Edit Invoice</h5>
                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                    <span aria-hidden="true">&times;</span>
                                                                                </button>
                                                                            </div>
                                                                            <form method="post" action="{{route('edit-invoice')}}">
                                                                                @csrf
                                                                                @method('PATCH')
                                                                                <div class="modal-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-8">
                                                                                            <div class="row">
                                                                                                <div class="col-md-6">
                                                                                                    <div class="form-group">
                                                                                                        <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                                                        <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div class="form-group">
                                                                                                        <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                                                        --}}{{--<input type="text" class="form-control" name="invoice_date" v-model="invoiceDetail.invoice_date" id="invoice_date" required>--}}{{--
                                                                                                        <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" v-model="invoiceDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-md-6">
                                                                                                    <div class="form-group">
                                                                                                        <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                                                        <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div class="form-group">
                                                                                                        <label for="due_date" class="col-form-label">Due Date:</label>
                                                                                                        --}}{{--<input type="text" class="form-control" name="due_date" v-model="invoiceDetail.due_date" id="due_date" required>--}}{{--
                                                                                                        <vuejs-datepicker name="due_date" format="yyyy-MM-dd" v-model="invoiceDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-md-12">
                                                                                                    <div class="form-group">
                                                                                                        <label for="fees_description" class="col-form-label">Description:</label>
                                                                                                        <label for="fees_description" class="form-control">@{{ financeFees.description}}</label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="table-responsive" style="margin-top: 10%">
                                                                                                <table class="table" style="width:100%">
                                                                                                    <thead class="thead-dark">
                                                                                                    <tr>
                                                                                                        <td>sl</td>
                                                                                                        <td>Line Item</td>
                                                                                                        <td>Rate</td>
                                                                                                        <td>Qty</td>
                                                                                                        <td>Item Total</td>
                                                                                                        <td>Action(s)</td>
                                                                                                    </tr>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                    <tr v-for="(sinItem,index) in invoiceItem">
                                                                                                        <td>@{{ index+1 }}</td>
                                                                                                        <td>
                                                                                                            <div>
                                                                                                                <input type="text" name="itemName[]" v-model="sinItem['item_name']" placeholder="Item Name" required class="form-control">
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <input type="text" name="itemDescription[]" v-model="sinItem['item_description']" placeholder="Item Description" class="form-control">
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 40%;" required class="form-control"></td>
                                                                                                        <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 40%;" required class="form-control"></td>
                                                                                                        <td>
                                                                                    <span>
                                                                                        @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                                    </span>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <i class="fa fa-trash" style="color: red;"  v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                                                        </td>
                                                                                                    </tr>


                                                                                                    </tbody>
                                                                                                </table>
                                                                                                <div align="right">
                                                                                                    <i class="" aria-hidden="true" @click="newLineItem()"> + Add Line Item</i>
                                                                                                </div>
                                                                                                <hr>
                                                                                                <div align="right">
                                                                                                    Sub Total :
                                                                                                    <span>
                                                                                @{{ computedAllItemTotal }}
                                                                            </span>
                                                                                                </div>
                                                                                                <div align="right">
                                                                                                    <div>
                                                                                                        <div class="col-md-6">
                                                                                                            <span>Enable Discount </span>
                                                                                                            <input type="radio" name="enableDiscount" id="disYes" v-model="enDis" value="1">
                                                                                                            <label for="disYes">Yes</label>
                                                                                                            <input type="radio" name="enableDiscount" id="disNo" v-model="enDis" value="0">
                                                                                                            <label for="disNo">No</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div v-if="enDis==1">
                                                                                                        <div>
                                                                                                            After Discount : @{{ computedDiscountAllItemTotal }}
                                                                                                        </div>
                                                                                                        <div>
                                                                                                            Discount Amount : @{{ computedDiscountAmount }}
                                                                                                        </div>
                                                                                                        <div>
                                                                                                            <div>
                                                                                                                <input type="text" style="width: 20%;" value="Discount Name" v-model="disLabel" name="discount_name" class="form-control">
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <div class="row">
                                                                                                                    <div class="col-md-6">
                                                                                                                    </div>
                                                                                                                    <div class="col-md-6">
                                                                                                                        <div class="row">
                                                                                                                            <div class="col-md-6">

                                                                                                                            </div>
                                                                                                                            <div class="col-md-6">
                                                                                                                                <input type="text" style="width: 20%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty" class="">
                                                                                                                                <input type="radio" name="discountType" v-model="disType" value="amount"><span>Rs</span>
                                                                                                                                <input type="radio" name="discountType" v-model="disType" value="percentage"><span>%</span>
                                                                                                                            </div>
                                                                                                                        </div>


                                                                                                                    </div>
                                                                                                                </div>


                                                                                                            </div>

                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div align="right">
                                                                                                    <div>
                                                                                                        <div class="col-md-6">
                                                                                                            <span>Enable Tax </span>
                                                                                                            <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                                                            <label for="taxYes">Yes</label>
                                                                                                            <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                                                            <label for="taxNo">No</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div v-if="enTax==1">
                                                                                                        Tax : @{{ computedTaxAmount }}
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div align="right">
                                                                                                    Grand Total : @{{ computedGrandTotal }}
                                                                                                </div>

                                                                                            </div>

                                                                                        </div>
                                                                                        <div class="col-md-4">
                                                                                            <div style="margin-top: 60%" v-if="enTax==1">
                                                                                                <span>Add Taxes</span>
                                                                                                <div class="table-responsive">
                                                                                                    <table class="table" width="100%">
                                                                                                        <thead class="thead-dark">
                                                                                                        <tr>
                                                                                                            <td>sl</td>
                                                                                                            <td>Tax Name</td>
                                                                                                            <td>Rate (%)</td>
                                                                                                            <td>Action(s)</td>
                                                                                                        </tr>
                                                                                                        </thead>
                                                                                                        <tbody>
                                                                                                        <tr v-for="(singleTax,index) in invoiceTax">
                                                                                                            <td>@{{ index+1 }}</td>
                                                                                                            <td>
                                                                                                                <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" required class="form-control">
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 40%;" required class="form-control">
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                    <div align="right">
                                                                                                        <i class="" aria-hidden="true" @click="newTax()"> +Add New Tax</i>
                                                                                                        --}}{{--<span class="btn btn-primary" @click="newTax()">New Tax</span>--}}{{--
                                                                                                    </div>
                                                                                                    <hr>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="submit" class="btn btn-primary" @click="submitFees">Update</button>
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                    <input type="hidden" name="invoiceId" v-model="invoiceId">
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        @endif
                                                    @endcan--}}

                                                </div>
                                            </div>
                                            <div>
                                                <div class="modal fade" id="invoiceGrandPaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content" style="width: 100%; padding: 0px !important;">
                                                            <form action="{{route("grand-invoice-payment")}}" method="post">
                                                                @csrf
                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary" style="">
                                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Payment</h5>
                                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <h4>{{$userDetails->first_name}} {{$userDetails->middle_name}} {{$userDetails->last_name}}</h4>
                                                                    <h6>{{$userDetails->class_name}} ({{$userDetails->section_name}}) <b>Unique Id: {{$unique_id}}
                                                                        </b></h6>
                                                                   {{-- <label id="FeesName" class="text-success form-label"></label>--}}
                                                                  {{--  <div class="row">
                                                                        <div class="col-md-3">
                                                                            <label>Line Item</label>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label>Description</label>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label>Rate</label>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label>Quantity</label>
                                                                        </div>
                                                                    </div>--}}
                                                                    <table class="table-bordered" id="InvoiceItems"></table>
                                                                    <div class="form-group">
                                                                        <label class="text-success form-label" for="">Due Amount</label>
                                                                        <span class="form-control">Rs. <span id="payGrandTotal"></span></span>
                                                                    </div>
                                                                    @include('finance.payment_modal')
                                                                    {{--<div v-if="payment_type=='virtual'">
                                                                        <span style="color: red">Currently Online Payment is not available for multiple invoices. Please pay individually</span>
                                                                    </div>--}}
                                                                    {{--<div class="form-group">
                                                                        <label for="">Payment Type</label>
                                                                        <input type="radio" name="pay_type" id="pay_manual" value="manual" v-model="payment_type"><label for="pay_manual">Manual</label>
                                                                        <input type="radio" name="pay_type" id="pay_virtual" value="virtual" v-model="payment_type"><label for="pay_virtual">Virtual</label>
                                                                    </div>
                                                                    <div v-if="payment_type=='manual'">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Payment Method</label>
                                                                                    <select name="payment_method" id="" class="form-control">
                                                                                        <option value="cash" selected>Cash</option>
                                                                                        <option value="cheque">Cheque</option>
                                                                                        <option value="credit_card">Credit Card</option>
                                                                                        <option value="debit_card">Debit Card</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Account</label>
                                                                                    <select name="account_no" id="" class="form-control" required>
                                                                                        <option value="" disabled selected hidden>select account</option>
                                                                                        @foreach($allFinanceAccount as $acc)
                                                                                            <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Transction Id/Reference Id</label>
                                                                                    <input type="text" name="transaction_id" class="form-control" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Paid Date</label>
                                                                                    <vuejs-datepicker name="payment_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="payment_type=='virtual'">
                                                                        <span style="color: red">Currently No Virtual Payment Available</span>

                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="">Paid By</label>
                                                                        <select name="paid_by" id="" class="form-control">
                                                                            <option value="student" selected>Student</option>
                                                                            <option value="parents">Parents</option>
                                                                            <option value="other">Other</option>
                                                                        </select>
                                                                    </div>--}}
                                                                </div>
                                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                    <div class="modal-footer">
                                                                        <input type="hidden" id="mulGrandTotalAmount" name="mulGrandTotalAmount" value="">
                                                                        <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="return confirm('Do you want to pay?');">Pay</button>
                                                                        {{--                                                        <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="this.disabled=true; return confirm('Do you want to pay?');">Pay</button>--}}
                                                                        {{--                                                        <span id="virtualPay" class="btn btn-primary grandOnlinePayment">Pay Online</span>--}}
                                                                        <span id="virtualPay" class="btn btn-primary" onclick="onlinePay()" v-if="payment_type=='virtual'">Pay Online</span>
                                                                        {{--                                                        <span id="virtualPay" class="btn btn-primary grandOnlinePayment" v-if="payment_type=='virtual'">Pay Online</span>--}}
                                                                        <button type="button" class="btn btn-default grandOnlinePayment" data-bs-dismiss="modal">Close</button>
                                                                        <input type="hidden" id="invoice_ids" name="invoice_ids" value="">
                                                                        <input type="hidden" id="unique_id" name="unique_id" value="{{$unique_id}}">
                                                                        <input type="hidden" name="sess_id" value="{{$session_id}}">
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="viewPaymentModal">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Payment</h4>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <span>Paid By</span>
                                                            <table class="table table-bordered">
                                                                <thead class="thead-dark" style="text-align: center">
                                                                <tr>
                                                                    <td>sl</td>
                                                                    <td>Paid Amount</td>
                                                                    <td>Payment Type</td>
                                                                    <td>Payment Date</td>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr  id="payment" v-for="(sinItem,index) in invoice_payment_all">
                                                                    <td>@{{ index+1 }}</td>
                                                                    <td>@{{ sinItem['paid_amount']}}</td>
                                                                    <td>@{{ sinItem['payment_type']}}</td>
                                                                    <td>@{{ sinItem['payment_date']}}</td>
                                                                    <td>
                                                                        <i class="fa fa-trash" style="color: red;"  {{--v-if="index!=0"--}} @click="deleteInvoicePayment( sinItem['id'] )"></i>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                            <div class="modal-footer">

                                                                <button type="button" class="btn btn-default grandOnlinePayment" data-bs-dismiss="modal">Close</button>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                            {{--invoice payment modal--}}
                                            @include('finance.invoice_payment_model')
                                            {{--single invoice detail modal--}}
                                            <div id="viewModal">
                                                <div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog"          aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-xl" style="max-width: 90% !important;" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">
                                                                    View Invoice</h5>
                                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2"
                                                                        data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="fees_name" class="text-success form-label">Fees
                                                                                        Name:</label>
                                                                                    <label for="" class="form-control">@{{  financeFees
                                                                                        .fees_name }}</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="invoice_date" class="text-success
                                                                            form-label">Invoice
                                                                                        Date:</label>
                                                                                    <label for="" class="form-control">@{{ invoiceDetail
                                                                                        .invoice_date }}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="fees_type" class="text-success form-label">Fees Type:</label>
                                                                                    <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="due_date" class="text-success form-label">Due
                                                                                        Date:</label>
                                                                                    <label for="" class="form-control">@{{ invoiceDetail
                                                                                        .due_date }}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <label for="fees_description" class="text-success
                                                                            form-label">Description:</label>
                                                                                    <label for="" class="form-control">@{{ financeFees.
                                                                                        description}}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="table-responsive" style="margin-top: 10%">
                                                                            <table class="table table-bordered">
                                                                                <thead class="thead-dark" style="text-align: center">
                                                                                <tr>
                                                                                    <td>sl</td>
                                                                                    <td>Line Item</td>
                                                                                    <td>Rate</td>
                                                                                    <td>Qty</td>
                                                                                    <td>discount</td>
                                                                                    <td>Cus Discount</td>
                                                                                    <td>Item Total</td>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody style="text-align: center">
                                                                                <tr v-for="(sinItem,index) in invoiceItem">
                                                                                    <td>
                                                                                        @{{ ++index }}
                                                                                    </td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                                                                        </div>
                                                                                        <div>
                                                                                            <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <label for="" class="form-control">@{{ sinItem['rate'] }}</label>
                                                                                    </td>
                                                                                    <td>
                                                                                        <label for="" class="form-control">@{{ sinItem['qty'] }}</label>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span v-for="sinDis in sinItem['discount']" class="badge badge-pill badge-success-light">@{{sinDis['name']}}[ @{{sinDis['percentage']}} %]</span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span v-if="sinItem['dis_type']=='amount'">
                                                                                            Rs @{{ sinItem['cus_discount'] }}
                                                                                        </span>
                                                                                        <span v-else-if="sinItem['dis_type']=='percentage'">
                                                                                            @{{ sinItem['cus_discount'] }} %
                                                                                        </span>
                                                                                        <span v-else></span>

                                                                                    </td>
                                                                                    <td>
                                                                                        <span v-if="sinItem['dis_type']=='amount'">
                                                                                            @{{ sinItem['rate'] * sinItem['qty'] - sinItem['cus_discount'] }}
                                                                                        </span>
                                                                                        <span v-else-if="sinItem['dis_type']=='percentage'">
                                                                                            @{{ (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_discount']/100)*(sinItem['rate'] * sinItem['qty']))  }}
                                                                                        </span>
                                                                                        <span v-else>@{{ sinItem['rate'] * sinItem['qty'] }}</span>
                                                                                        {{--<span>
                                                                                            @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                                        </span>--}}
                                                                                        {{--<span>
                                                                                            @{{ (sinItem['rate'] * sinItem['qty'])-() }}
                                                                                        </span>--}}
                                                                                    </td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                                            <hr>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-6"></div>
                                                                            <div class="col-6">
                                                                                <div class="row">
                                                                                    <div class="col-6">
                                                                                        Invoice Amount:
                                                                                    </div>
                                                                                    <div class="col-2"></div>
                                                                                    <div class="col-4">
                                                                            <span>
                                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                                            </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div v-if="enDis==1">
                                                                                    <div class="row">
                                                                                        <div class="col-6">
                                                                                            <label for="">@{{ disLabel }} : </label>
                                                                                        </div>
                                                                                        <div class="col-2">
                                                                                            <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                            <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                            {{--<label for="" > %</label>--}}
                                                                                        </div>
                                                                                        <div class="col-4">
                                                                                            <div>
                                                                                                <i class="fa fa-inr" aria-hidden="true"></i> - @{{ computedDiscountAmount }}
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    {{--<div class="row">
                                                                                        <div class="col-6">
                                                                                            After Discount :
                                                                                        </div>
                                                                                        <div class="col-2"></div>
                                                                                        <div class="col-4">
                                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                        </div>
                                                                                    </div>--}}
                                                                                </div>
                                                                                <div v-if="enDis==1" class="row">
                                                                                    <div class="col-6">
                                                                                        After Discount :
                                                                                    </div>
                                                                                    <div class="col-2"></div>
                                                                                    <div class="col-4">
                                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal - computedDiscountAmount }}
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-6">
                                                                                        <label for="">Special Discount : </label>
                                                                                    </div>
                                                                                    <div class="col-2">
                                                                                        {{--<label class="badge badge-pill badge-success-light">@{{ add_on_discount_per }}</label>--}}
                                                                                    </div>
                                                                                    <div class="col-4">
                                                                                        <div>
                                                                                            <i class="fa fa-inr" aria-hidden="true"></i>-<!--@{{add_on_discount}}-->@{{ computedSpecialDiscountAmount }}
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-6">
                                                                                        Final Amount After Discount :
                                                                                    </div>
                                                                                    <div class="col-2"></div>
                                                                                    <div class="col-4">
                                                                                        <i class="fa fa-inr" aria-hidden="true"></i>{{--@{{ computedDiscountAllItemTotal }}--}}{{--@{{ computedAllItemTotal - computedDiscountAmount -  computedSpecialDiscountAmount }}--}}
                                                                                        @{{ computeFinalAmountAfterDiscount }}
                                                                                    </div>
                                                                                </div>

                                                                                <div v-if="enTax==1">
                                                                                    <div class="row">
                                                                                        <div class="col-6">
                                                                                            <label>Tax :</label>
                                                                                        </div>
                                                                                        <div class="col-2">
                                                                                            <label class="badge badge-pill badge-success-light">@{{ invoice_invoice_tax_tot }}%</label>
                                                                                        </div>
                                                                                        <div class="col-4">
                                                                                            <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-6">
                                                                                        Payable Amount :
                                                                                    </div>
                                                                                    <div class="col-2"></div>
                                                                                    <div class="col-4">
                                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div style="margin-top: 60%" v-if="enTax==1">
                                                                            Taxes
                                                                            <div class="table-responsive">
                                                                                <table class="table" width="100%">
                                                                                    <thead class="thead-dark" style="text-align: center">
                                                                                    <tr>
                                                                                        <td>sl</td>
                                                                                        <td>Tax Name</td>
                                                                                        <td>Rate (%)</td>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align: center">
                                                                                    <tr v-for="(singleTax,index) in invoiceTax">
                                                                                        <td>@{{ index+1 }}</td>
                                                                                        <td>
                                                                                            <label for="">@{{ singleTax['tax_name'] }}</label>
                                                                                        </td>
                                                                                        <td>
                                                                                            <label for="">@{{ singleTax['tax_rate'] }}</label>
                                                                                        </td>

                                                                                    </tr>
                                                                                    </tbody>
                                                                                </table>

                                                                                <hr>
                                                                            </div>
                                                                        </div>
                                                                        <div v-if="enDis==1">
                                                                            Discount
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <input type="text" class="form-control" placeholder="Discount Name" name="discount_name" v-model="disLabel" style="margin-top: 2%" disabled>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <div class="input-group">
                                                                                        <input type="text" class="form-control" name="discount_qty" value="disQty" placeholder="Qty" v-model="disQty" required disabled>
                                                                                        <div class="input-group-append" style="height: 37px">
                                                                                            <select type="text" name="discountType" id="" class="form-control onlyNumeric"  v-model="disType" disabled>
                                                                                                <option name="discountType" value="amount">in INR</option>
                                                                                                <option name="discountType" value="percentage">in %</option>
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default"
                                                                            data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @can('finance-write')
                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    {{--single invoice edit modal--}}
                                                    <div id="editModal">
                                                        <div class="modal fade" id="editInvoiceModal" tabindex="-1" role="dialog"
                                                             aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-xl" style="max-width: 90% !important;" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Edit Invoice</h5>
                                                                        <button type="button" class="btn-close position-absolute top-0 end-0
                                                                p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                        </button>
                                                                    </div>
                                                                    <form method="post" action="{{route('edit-invoice')}}">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-8">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="fees_name"
                                                                                                       class="text-success form-label">Fees
                                                                                                    Name:</label>
                                                                                                <label for="" class="form-control">@{{
                                                                                                    financeFees.fees_name }}</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="invoice_date"
                                                                                                       class="text-success form-label">Invoice
                                                                                                    Date:</label>
                                                                                                {{--<input type="text" class="form-control" name="invoice_date" v-model="invoiceDetail.invoice_date" id="invoice_date" required>--}}
                                                                                                <vuejs-datepicker name="invoice_date"
                                                                                                                  format="yyyy-MM-dd"
                                                                                                                  v-model="invoiceDetail
                                                                                                          .invoice_date"
                                                                                                                  class="form-control"
                                                                                                                  required></vuejs-datepicker>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="fees_type"
                                                                                                       class="text-success form-label">Fees
                                                                                                    Type:</label>
                                                                                                <label for="" class="form-control">@{{
                                                                                                    fees_type.fees_type}}</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="due_date"
                                                                                                       class="text-success form-label">Due
                                                                                                    Date:</label>
                                                                                                {{--<input type="text" class="form-control"
                                                                                                name="due_date" v-model="invoiceDetail
                                                                                                .due_date" id="due_date" required>--}}
                                                                                                <vuejs-datepicker name="due_date"
                                                                                                                  format="yyyy-MM-dd"
                                                                                                                  v-model="invoiceDetail
                                                                                                          .due_date"
                                                                                                                  class="form-control"
                                                                                                                  required></vuejs-datepicker>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label for="fees_description"
                                                                                                       class="text-success form-label">
                                                                                                    Description:</label>
                                                                                                <label for="fees_description"
                                                                                                       class="form-control"
                                                                                                >@{{ financeFees.description}}</label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="table-responsive" style="margin-top: 10%">
                                                                                        <table class="table table-bordered">
                                                                                            <thead class="bg-secondary" style="text-align: center">
                                                                                            <tr>
                                                                                                <td>sl</td>
                                                                                                <td>Line Item</td>
                                                                                                <td>Rate</td>
                                                                                                <td>Qty</td>
                                                                                                <td>Discount</td>
                                                                                                <td>Item Total</td>
                                                                                                <td>Action(s)</td>
                                                                                            </tr>
                                                                                            </thead>
                                                                                            <tbody style="text-align: center">
                                                                                            <tr v-for="(sinItem,index) in invoiceItem">
                                                                                                <td>@{{ index+1 }}</td>
                                                                                                <td>
                                                                                                    <div>
                                                                                                        <input type="text" name="itemName[]" v-model="sinItem['item_name']" placeholder="Item Name" class="form-control">
                                                                                                    </div>
                                                                                                    <div>
                                                                                                        <textarea type="text" name="itemDescription[]" v-model="sinItem['item_description']" placeholder="Item Description" class="form-control"></textarea>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 100%;" required class="form-control"></td>
                                                                                                <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 40%;" required class="form-control"></td>
                                                                                                <td>
                                                                                                    {{--@foreach($discounts as $sin_dis)
                                                                                                        <span class="badge badge-pill badge-success-light">{{$sin_dis->short_code}},</span>
                                                                                                    @endforeach--}}
                                                                                                    <div class="input-group">
                                                                                                        <input type="text" class="form-control" name="discount_qty[]" value="0" v-model="sinItem['cus_discount']" placeholder="discount">
                                                                                                        <div class="input-group-append" style="height: 37px">
                                                                                                            <select type="text" name="discountType[]" id="" class="form-control onlyNumeric">
                                                                                                                <option name="discountType" value="amount" :selected="sinItem['dis_type']==='amount'">in INR</option>
                                                                                                                <option name="discountType" value="percentage" :selected="sinItem['dis_type']==='percentage'">in %</option>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>
                                                                                    <span>
                                                                                        <span v-if="sinItem['dis_type']=='amount'">
                                                                                            @{{ sinItem['rate'] * sinItem['qty'] - sinItem['cus_discount'] }}
                                                                                        </span>
                                                                                        <span v-else-if="sinItem['dis_type']=='percentage'">
                                                                                            @{{ (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_discount']/100)*(sinItem['rate'] * sinItem['qty']))  }}
                                                                                        </span>
                                                                                        <span v-else>@{{ sinItem['rate'] * sinItem['qty'] }}</span>
{{--                                                                        @{{ sinItem['rate'] * sinItem['qty'] -}}--}}
                                                                                    </span>
                                                                                                </td>

                                                                                                <td>
                                                                                                    <i class="fa fa-trash" style="color: red;"  v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                                                </td>
                                                                                            </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                        <div align="right">
                                                                                            <span class="btn-primary" aria-hidden="true"
                                                                                                    @click="newLineItem
                                                                                    ()"> + Add Line Item</span>
                                                                                        </div>
                                                                                        <hr>
                                                                                        <div class="row">
                                                                                            <div class="col-6"></div>
                                                                                            <div class="col-6">
                                                                                                <div class="row">
                                                                                                    <div class="col-6">
                                                                                                        Invoice Amount:
                                                                                                    </div>
                                                                                                    <div class="col-2"></div>
                                                                                                    <div class="col-4">
                                                                            <span>
                                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                                            </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div v-if="enDis==1">
                                                                                                    <div class="row">
                                                                                                        <div class="col-6">
                                                                                                            <label for="">@{{ disLabel }} : </label>
                                                                                                        </div>
                                                                                                        <div class="col-2">
                                                                                                            <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                                            <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                                            {{--<label for="" > %</label>--}}
                                                                                                        </div>
                                                                                                        <div class="col-4">
                                                                                                            <div>
                                                                                                                <i class="fa fa-inr" aria-hidden="true"></i> - @{{ computedDiscountAmount }}
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    {{--<div class="row">
                                                                                                        <div class="col-6">
                                                                                                            After Discount :
                                                                                                        </div>
                                                                                                        <div class="col-2"></div>
                                                                                                        <div class="col-4">
                                                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                                        </div>
                                                                                                    </div>--}}
                                                                                                </div>
                                                                                                <div v-if="enDis==1" class="row">
                                                                                                    <div class="col-6">
                                                                                                        After Discount :
                                                                                                    </div>
                                                                                                    <div class="col-2"></div>
                                                                                                    <div class="col-4">
                                                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal - computedDiscountAmount }}
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-6">
                                                                                                        <label for="">Special Discount : </label>
                                                                                                    </div>
                                                                                                    <div class="col-2">
                                                                                                        {{--<label class="badge badge-pill badge-success-light">@{{ add_on_discount_per }}</label>--}}
                                                                                                    </div>
                                                                                                    <div class="col-4">
                                                                                                        <div>
                                                                                                            <i class="fa fa-inr" aria-hidden="true"></i>-<!--@{{add_on_discount}}-->@{{ computedSpecialDiscountAmount }}
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-6">
                                                                                                        Final Amount After Discount :
                                                                                                    </div>
                                                                                                    <div class="col-2"></div>
                                                                                                    <div class="col-4">
                                                                                                        <i class="fa fa-inr" aria-hidden="true"></i>{{--@{{ computedDiscountAllItemTotal }}--}}@{{ computeFinalAmountAfterDiscount }}
                                                                                                        {{--                                                                                                    <i class="fa fa-inr" aria-hidden="true"></i>--}}{{--@{{ computedDiscountAllItemTotal }}--}}{{--@{{ computedAllItemTotal - computedDiscountAmount -  computedSpecialDiscountAmount }}--}}
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div v-if="enTax==1">
                                                                                                    <div class="row">
                                                                                                        <div class="col-6">
                                                                                                            <label>Tax :</label>
                                                                                                        </div>
                                                                                                        <div class="col-2">
                                                                                                            <label class="badge badge-pill badge-success-light">@{{ invoice_invoice_tax_tot }}%</label>
                                                                                                        </div>
                                                                                                        <div class="col-4">
                                                                                                            <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-6">
                                                                                                        Payable Amount :
                                                                                                    </div>
                                                                                                    <div class="col-2"></div>
                                                                                                    <div class="col-4">
                                                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        {{--<div class="row">
                                                                                            <div class="col-6"></div>
                                                                                            <div class="col-6">
                                                                                                <div class="row">
                                                                                                    <div class="col-6">
                                                                                                        Invoice Amount:
                                                                                                    </div>
                                                                                                    <div class="col-2"></div>
                                                                                                    <div class="col-4">
                                                                                    <span>
                                                                        <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                                    </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div v-if="enDis==1">
                                                                                                    <div class="row">
                                                                                                        <div class="col-6">
                                                                                                            <label for="">@{{ disLabel }} : </label>
                                                                                                        </div>
                                                                                                        <div class="col-2">
                                                                                                            <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                                            <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                                            --}}{{--<label for="" > %</label>--}}{{--
                                                                                                        </div>
                                                                                                        <div class="col-4">
                                                                                                            <div>
                                                                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="row">
                                                                                                        <div class="col-6">
                                                                                                            After Discount :
                                                                                                        </div>
                                                                                                        <div class="col-2"></div>
                                                                                                        <div class="col-4">
                                                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                        <div class="row">
                                                                                                            <div class="col-6">
                                                                                                                <label for="">@if(isset($sin_dis)) {{$sin_dis->short_code}} @endif : </label>
                                                                                                            </div>
                                                                                                            <div class="col-2">
                                                                                                                <label class="badge badge-pill badge-success-light">aa5%</label>
                                                                                                            </div>
                                                                                                            <div class="col-4">
                                                                                                                <div>
                                                                                                                    <i class="fa fa-inr" aria-hidden="true"></i>aa-20
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="row">
                                                                                                            <div class="col-6">
                                                                                                                Final Amount After Discount :
                                                                                                            </div>
                                                                                                            <div class="col-2"></div>
                                                                                                            <div class="col-4">
                                                                                                                <i class="fa fa-inr" aria-hidden="true"></i>aa1111
                                                                                                            </div>
                                                                                                        </div>

                                                                                                <div v-if="enTax==1">
                                                                                                    <div class="row">
                                                                                                        <div class="col-6">
                                                                                                            <label>Tax :</label>
                                                                                                        </div>
                                                                                                        <div class="col-2">
                                                                                                            <label class="badge badge-pill badge-success-light">aa50%</label>
                                                                                                        </div>
                                                                                                        <div class="col-4">
                                                                                                            <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-6">
                                                                                                        Payable Amount :
                                                                                                    </div>
                                                                                                    <div class="col-2"></div>
                                                                                                    <div class="col-4">
                                                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>--}}
                                                                                    </div>

                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <span>Enable Tax </span>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                                            <label for="taxYes">Yes</label>
                                                                                            <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                                            <label for="taxNo">No</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div v-if="enTax==1">
                                                                                        <span>Add Taxes</span>
                                                                                        <div class="table-responsive">
                                                                                            <table class="table table-bordered">
                                                                                                <thead class="thead-dark" style="text-align: center">
                                                                                                <tr>
                                                                                                    <td>sl</td>
                                                                                                    <td>Tax Name</td>
                                                                                                    <td>Rate (%)</td>
                                                                                                    <td>Action(s)</td>
                                                                                                </tr>
                                                                                                </thead>
                                                                                                <tbody style="text-align: center">
                                                                                                <tr v-for="(singleTax,index) in invoiceTax">
                                                                                                    <td>@{{ index+1 }}</td>
                                                                                                    <td>
                                                                                                        <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" required class="form-control">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 40%;" required class="form-control">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                            <div align="right">
                                                                                                <button class="btn-primary" aria-hidden="true" @click="newTax()"> +Add New Tax</button>
                                                                                                {{--<span class="btn btn-primary" @click="newTax()">New Tax</span>--}}
                                                                                            </div>
                                                                                            <hr>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row mt-10">
                                                                                        <div class="col-md-6">
                                                                                            <span>Enable Discount </span>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <input type="radio" name="enableDiscount" id="disYes" v-model="enDis" value="1">
                                                                                            <label for="disYes">Yes</label>
                                                                                            <input type="radio" name="enableDiscount" id="disNo" v-model="enDis" value="0">
                                                                                            <label for="disNo">No</label>
                                                                                        </div>
                                                                                        <div v-if="enDis==1">
                                                                                            {{-- <div>
                                                                                                 <div>
                                                                                                     <input type="text" style="width: 20%;" value="Discount Name" v-model="disLabel" name="discount_name" class="form-control">
                                                                                                 </div>
                                                                                                 <div>
                                                                                                     <div class="row">
                                                                                                         <div class="col-md-6">
                                                                                                         </div>
                                                                                                         <div class="col-md-6">
                                                                                                             <div class="row">
                                                                                                                 <div class="col-md-6">

                                                                                                                 </div>
                                                                                                                 <div class="col-md-6">
                                                                                                                     <input type="text" style="width: 20%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty" class="">
                                                                                                                     <input type="radio" name="discountType" v-model="disType" value="amount"><span>Rs</span>
                                                                                                                     <input type="radio" name="discountType" v-model="disType" value="percentage"><span>%</span>
                                                                                                                 </div>
                                                                                                             </div>


                                                                                                         </div>
                                                                                                     </div>


                                                                                                 </div>

                                                                                             </div>--}}
                                                                                            <div class="row">
                                                                                                <div class="col-6">
                                                                                                    <input type="text" class="form-control" {{--value="Discount Name"--}} placeholder="Discount Name" name="discount_name" v-model="disLabel" style="margin-top: 2%">
                                                                                                </div>
                                                                                                <div class="col-6">
                                                                                                    <div class="input-group">
                                                                                                        <input type="text" class="form-control" name="discount_qty" value="disQty" placeholder="Qty" v-model="disQty" required>
                                                                                                        <div class="input-group-append" style="height: 37px">
                                                                                                            <select type="text" name="discountType" id="" class="form-control onlyNumeric"  v-model="disType">
                                                                                                                <option name="discountType" value="amount">in INR</option>
                                                                                                                <option name="discountType" value="percentage">in %</option>
                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                            <div class="modal-footer">
                                                                                <button type="submit" class="btn btn-primary"
                                                                                        @click="submitFees">Update</button>
                                                                                <button type="button" class="btn btn-default"
                                                                                        data-bs-dismiss="modal">Close</button>
                                                                                <input type="hidden" name="invoiceId" v-model="invoiceId">
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                @endif
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    {{--<div class="box" id="invoiceDiv">
                        <div class="box-header" id="newAccountModal1">
                            <div class="row">
                                <div>
                                    <h3>Fees & Invoices</h3>
                                </div>
                            </div>
                        </div>
                        <div class="box-body" id="updateFeeBlock">
                            <div class="table-responsive">
                                <table class="table data-table table-striped table-bordered">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th rowspan="2">sl</th>
                                        <th rowspan="2"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"><label for="enableAllAbi"> Select All</label></th>
                                        <th rowspan="2">Invoice ID</th>
                                        <th rowspan="2">Fees Name</th>
                                        <th colspan="5">Amount( ₹ )</th>
                                        <th rowspan="2">Paid</th>
                                        <th rowspan="2">Invoice Date</th>
                                        <th rowspan="2">Due Date</th>
                                        <th rowspan="2">Status</th>
                                        <th rowspan="2">Actions</th>
                                    </tr>
                                    <tr>

                                        <td>Invoice Amount( ₹ )</td>
                                        <td>Discount( ₹ )</td>
                                        <td>After Discount( ₹ )</td>
                                        <td>Tax( ₹ )</td>
                                        <td>Payable Amount( ₹ )</td>

                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php
                                      $sl   =   1;
                                    @endphp
                                    @foreach($allInvoices as $index=>$singleInvoice)

                                        @php
                                            $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                            $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                            $status =   "Unpaid";
                                        @endphp

                                        @if($tot==$paid)
                                            @if($paid>0)
                                                @php $status =   "Paid";@endphp
                                            @else
                                                @php $status =   "Unpaid";@endphp
                                            @endif
                                        @elseif(($tot>$paid)&&($paid<>0))
                                            @php $status =   "Partially Paid";@endphp
                                        @else
                                            @php $status =   "Unpaid";@endphp
                                        @endif
                                        @if($status=="Unpaid"||$status=="Partially Paid")
                                            <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                <td>{{$sl++}}</td>
                                                <td>
                                                    @if($tot<>$paid)
                                                        <input id="{{$singleInvoice->id}}}" type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                        <label for="{{$singleInvoice->id}}}"></label>
                                                    @endif
                                                </td>
                                                <td>{{$singleInvoice->invoice_id}}</td>
                                                <td>
                                                    {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                </td>
                                                <td>{{$singleInvoice->items_total}}</td>
                                                <td>{{$singleInvoice->discount_amount}}</td>
                                                <td>
                                                    {{$singleInvoice->items_total -  $singleInvoice->discount_amount}}
                                                </td>
                                                <td>{{$singleInvoice->tax_amount}}</td>
                                                <td>{{ $tot }}</td>
                                                <td>
                                                    {{ $paid }}
                                                </td>
                                                <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                <td>
                                                    <span class="badge badge-pill badge-info">{{$status}}</span>
                                                </td>
                                                <td>
                                                    <i class="fa fa-info-circle" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i>
                                                    @php $check =   false; @endphp
                                                    @if(($tot<>$paid))
                                                        @php $check =   true; @endphp
                                                    @endif
                                                    @if(($tot==$paid)&&($paid==0))
                                                        @php $check =   true; @endphp
                                                    @endif
                                                    @if($check)
                                                        |
                                                        <i class="fa fa-check-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i>
                                                        |
                                                        <i class="fa fa-edit" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i>
                                                        |
                                                        <i class="fa fa-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i>
                                                    @endif
                                                    @if(($tot==$paid)&&($paid>0))
                                                        |
                                                        <a href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="fa fa-download" style="color: green;"></i></a> |
                                                        <a href="{{route("print-invoice",[Hashids::encode($singleInvoice->id)])}}" target="_blank"><i class="fa fa-print" style="color: dodgerblue;"></i></a>
                                                        @role('super_admin')
                                                        |
                                                        <i class="fa fa-times cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i>
                                                        @endrole
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                                --}}{{--invoice payment modal--}}{{--
                                @include('finance.invoice_payment_model')

                                --}}{{--single invoice detail modal--}}{{--
                                <div id="viewModal">
                                    <div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog"          aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl" style="max-width: 90% !important;" role="document">
                                            <div class="modal-content" style="border-radius: 1%;">
                                                <div class="modal-header bg-primary-light">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">
                                                        View Invoice</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2"
                                                            data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="fees_name" class="text-success form-label">Fees
                                                                            Name:</label>
                                                                        <label for="" class="form-control">@{{  financeFees
                                                                            .fees_name }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="invoice_date" class="text-success
                                                                        form-label">Invoice
                                                                            Date:</label>
                                                                        <label for="" class="form-control">@{{ invoiceDetail
                                                                            .invoice_date }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="fees_type" class="text-success form-label">Fees Type:</label>
                                                                        <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="due_date" class="text-success form-label">Due
                                                                            Date:</label>
                                                                        <label for="" class="form-control">@{{ invoiceDetail
                                                                            .due_date }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="fees_description" class="text-success
                                                                        form-label">Description:</label>
                                                                        <label for="" class="form-control">@{{ financeFees.
                                                                            description}}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="table-responsive" style="margin-top: 10%">
                                                                <table class="table table-bordered">
                                                                    <thead class="thead-dark" style="text-align: center">
                                                                    <tr>
                                                                        <td>sl</td>
                                                                        <td>Line Item</td>
                                                                        <td>Rate</td>
                                                                        <td>Qty</td>
                                                                        <td>discount</td>
                                                                        <td>Item Total</td>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody style="text-align: center">
                                                                    <tr v-for="(sinItem,index) in invoiceItem">
                                                                        <td>
                                                                            @{{ ++index }}
                                                                        </td>
                                                                        <td>
                                                                            <div>
                                                                                <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                                                            </div>
                                                                            <div>
                                                                                <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <label for="" class="form-control">@{{ sinItem['rate'] }}</label>
                                                                        </td>
                                                                        <td>
                                                                            <label for="" class="form-control">@{{ sinItem['qty'] }}</label>
                                                                        </td>
                                                                        <td>
                                                                                <span v-for="sinDis in sinItem['discount']" class="badge badge-pill badge-success-light">@{{sinDis['name']}}[ @{{sinDis['percentage']}} %]</span>
                                                                        </td>
                                                                        <td>
                                                                            <span>
                                                                                @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                            </span>
                                                                            --}}{{--<span>
                                                                                @{{ (sinItem['rate'] * sinItem['qty'])-() }}
                                                                            </span>--}}{{--
                                                                        </td>
                                                                    </tr>


                                                                    </tbody>
                                                                </table>
                                                                <hr>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6"></div>
                                                                <div class="col-6">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            Invoice Amount:
                                                                        </div>
                                                                        <div class="col-2"></div>
                                                                        <div class="col-4">
                                                                        <span>
                                                            <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                        </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label for="">Special Discount : </label>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <label class="badge badge-pill badge-success-light">@{{ add_on_discount_per }} %</label>
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <div>
                                                                                <i class="fa fa-inr" aria-hidden="true"></i>-@{{add_on_discount}}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            After Special Discount :
                                                                        </div>
                                                                        <div class="col-2"></div>
                                                                        <div class="col-4">
                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal - add_on_discount }}
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="enDis==1">
                                                                        <div class="row">
                                                                        <div class="col-6">
                                                                            <label for="">@{{ disLabel }} : </label>
                                                                        </div>
                                                                        <div class="col-2">
                                                                                <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                    --}}{{--<label for="" > %</label>--}}{{--
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <div>
                                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                        --}}{{--<div class="row">
                                                                            <div class="col-6">
                                                                                After Discount :
                                                                            </div>
                                                                            <div class="col-2"></div>
                                                                            <div class="col-4">
                                                                                <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                            </div>
                                                                        </div>--}}{{--
                                                                    </div>



                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            Final Amount After Discount :
                                                                        </div>
                                                                        <div class="col-2"></div>
                                                                        <div class="col-4">
                                                                            <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAllItemTotal }}
                                                                        </div>
                                                                    </div>

                                                                    <div v-if="enTax==1">
                                                                            <div class="row">
                                                                        <div class="col-6">
                                                                            <label>Tax :</label>
                                                                        </div>
                                                                        <div class="col-2">
                                                                            <label class="badge badge-pill badge-success-light">@{{ invoice_invoice_tax_tot }}%</label>
                                                                        </div>
                                                                        <div class="col-4">
                                                                            <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            Payable Amount :
                                                                        </div>
                                                                        <div class="col-2"></div>
                                                                        <div class="col-4">
                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-4">
                                                            <div style="margin-top: 60%" v-if="enTax==1">
                                                                Taxes
                                                                <div class="table-responsive">
                                                                    <table class="table" width="100%">
                                                                        <thead class="thead-dark" style="text-align: center">
                                                                        <tr>
                                                                            <td>sl</td>
                                                                            <td>Tax Name</td>
                                                                            <td>Rate (%)</td>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody style="text-align: center">
                                                                        <tr v-for="(singleTax,index) in invoiceTax">
                                                                            <td>@{{ index+1 }}</td>
                                                                            <td>
                                                                                <label for="">@{{ singleTax['tax_name'] }}</label>
                                                                            </td>
                                                                            <td>
                                                                                <label for="">@{{ singleTax['tax_rate'] }}</label>
                                                                            </td>

                                                                        </tr>
                                                                        </tbody>
                                                                    </table>

                                                                    <hr>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default"
                                                            data-bs-dismiss="modal">Close</button>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @can('finance-write')
                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        --}}{{--single invoice edit modal--}}{{--
                                        <div id="editModal">
                                            <div class="modal fade" id="editInvoiceModal" tabindex="-1" role="dialog"
                                                 aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-xl" style="max-width: 90% !important;" role="document">
                                                    <div class="modal-content" style="border-radius: 1%;">
                                                        <div class="modal-header bg-primary-light">
                                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel">Edit Invoice</h5>
                                                            <button type="button" class="btn-close position-absolute top-0 end-0
                                                            p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                            </button>
                                                        </div>
                                                        <form method="post" action="{{route('edit-invoice')}}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="fees_name"
                                                                                           class="text-success form-label">Fees
                                                                                        Name:</label>
                                                                                    <label for="" class="form-control">@{{
                                                                                        financeFees.fees_name }}</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="invoice_date"
                                                                                           class="text-success form-label">Invoice
                                                                                        Date:</label>
                                                                                    --}}{{--<input type="text" class="form-control" name="invoice_date" v-model="invoiceDetail.invoice_date" id="invoice_date" required>--}}{{--
                                                                                    <vuejs-datepicker name="invoice_date"
                                                                                                      format="yyyy-MM-dd"
                                                                                                      v-model="invoiceDetail
                                                                                                      .invoice_date"
                                                                                                      class="form-control"
                                                                                                      required></vuejs-datepicker>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="fees_type"
                                                                                           class="text-success form-label">Fees
                                                                                        Type:</label>
                                                                                    <label for="" class="form-control">@{{
                                                                                        fees_type.fees_type}}</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="due_date"
                                                                                           class="text-success form-label">Due
                                                                                        Date:</label>
                                                                                    --}}{{--<input type="text" class="form-control"
                                                                                    name="due_date" v-model="invoiceDetail
                                                                                    .due_date" id="due_date" required>--}}{{--
                                                                                    <vuejs-datepicker name="due_date"
                                                                                                      format="yyyy-MM-dd"
                                                                                                      v-model="invoiceDetail
                                                                                                      .due_date"
                                                                                                      class="form-control"
                                                                                                      required></vuejs-datepicker>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <label for="fees_description"
                                                                                           class="text-success form-label">
                                                                                        Description:</label>
                                                                                    <label for="fees_description"
                                                                                           class="form-control"
                                                                                    >@{{ financeFees.description}}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="table-responsive" style="margin-top: 10%">
                                                                            <table class="table table-bordered">
                                                                                <thead class="bg-secondary" style="text-align: center">
                                                                                <tr>
                                                                                    <td>sl</td>
                                                                                    <td>Line Item</td>
                                                                                    <td>Rate</td>
                                                                                    <td>Qty</td>
                                                                                    <td>Discount</td>
                                                                                    <td>Item Total</td>
                                                                                    <td>Action(s)</td>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody style="text-align: center">
                                                                                <tr v-for="(sinItem,index) in invoiceItem">
                                                                                    <td>@{{ index+1 }}</td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <input type="text" name="itemName[]" v-model="sinItem['item_name']" placeholder="Item Name" required class="form-control">
                                                                                        </div>
                                                                                        <div>
                                                                                            <textarea type="text" name="itemDescription[]" v-model="sinItem['item_description']" placeholder="Item Description" class="form-control"></textarea>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 40%;" required class="form-control"></td>
                                                                                    <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 40%;" required class="form-control"></td>
                                                                                    <td>
                                                                                        @foreach($discounts as $sin_dis)
                                                                                            <span class="badge badge-pill badge-success-light">{{$sin_dis->short_code}},</span>
                                                                                        @endforeach
                                                                                    </td>
                                                                                    <td>
                                                                <span>
                                                                    @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                </span>
                                                                                    </td>

                                                                                    <td>
                                                                                        <i class="fa fa-trash" style="color: red;"  v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                                    </td>
                                                                                </tr>


                                                                                </tbody>
                                                                            </table>
                                                                            <div align="right">
                                                                                <button class="btn-primary" aria-hidden="true"
                                                                                        @click="newLineItem
                                                                                ()"> + Add Line Item</button>
                                                                            </div>
                                                                            <hr>
                                                                            <div class="row">
                                                                                <div class="col-6"></div>
                                                                                <div class="col-6">
                                                                                    <div class="row">
                                                                                        <div class="col-6">
                                                                                            Invoice Amount:
                                                                                        </div>
                                                                                        <div class="col-2"></div>
                                                                                        <div class="col-4">
                                                                        <span>
                                                            <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                        </span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div v-if="enDis==1">
                                                                                        <div class="row">
                                                                                            <div class="col-6">
                                                                                                <label for="">@{{ disLabel }} : </label>
                                                                                            </div>
                                                                                            <div class="col-2">
                                                                                                <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                                <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                                --}}{{--<label for="" > %</label>--}}{{--
                                                                                            </div>
                                                                                            <div class="col-4">
                                                                                                <div>
                                                                                                    <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            <div class="col-6">
                                                                                                After Discount :
                                                                                            </div>
                                                                                            <div class="col-2"></div>
                                                                                            <div class="col-4">
                                                                                                <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="row">
                                                                                        <div class="col-6">
                                                                                            <label for="">@if(isset($sin_dis)) {{$sin_dis->short_code}} @endif : </label>
                                                                                        </div>
                                                                                        <div class="col-2">
                                                                                            <label class="badge badge-pill badge-success-light">aa5%</label>
                                                                                        </div>
                                                                                        <div class="col-4">
                                                                                            <div>
                                                                                                <i class="fa fa-inr" aria-hidden="true"></i>aa-20
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="row">
                                                                                        <div class="col-6">
                                                                                            Final Amount After Discount :
                                                                                        </div>
                                                                                        <div class="col-2"></div>
                                                                                        <div class="col-4">
                                                                                            <i class="fa fa-inr" aria-hidden="true"></i>aa1111
                                                                                        </div>
                                                                                    </div>

                                                                                    <div v-if="enTax==1">
                                                                                        <div class="row">
                                                                                            <div class="col-6">
                                                                                                <label>Tax :</label>
                                                                                            </div>
                                                                                            <div class="col-2">
                                                                                                <label class="badge badge-pill badge-success-light">aa50%</label>
                                                                                            </div>
                                                                                            <div class="col-4">
                                                                                                <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-6">
                                                                                            Payable Amount :
                                                                                        </div>
                                                                                        <div class="col-2"></div>
                                                                                        <div class="col-4">
                                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <span>Enable Tax </span>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                                <label for="taxYes">Yes</label>
                                                                                <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                                <label for="taxNo">No</label>
                                                                            </div>
                                                                        </div>
                                                                        <div v-if="enTax==1">
                                                                            <span>Add Taxes</span>
                                                                            <div class="table-responsive">
                                                                                <table class="table table-bordered">
                                                                                    <thead class="thead-dark" style="text-align: center">
                                                                                    <tr>
                                                                                        <td>sl</td>
                                                                                        <td>Tax Name</td>
                                                                                        <td>Rate (%)</td>
                                                                                        <td>Action(s)</td>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody style="text-align: center">
                                                                                    <tr v-for="(singleTax,index) in invoiceTax">
                                                                                        <td>@{{ index+1 }}</td>
                                                                                        <td>
                                                                                            <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" required class="form-control">
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 40%;" required class="form-control">
                                                                                        </td>
                                                                                        <td>
                                                                                            <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                                        </td>
                                                                                    </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                                <div align="right">
                                                                                    <button class="btn-primary" aria-hidden="true" @click="newTax()"> +Add New Tax</button>
                                                                                    --}}{{--<span class="btn btn-primary" @click="newTax()">New Tax</span>--}}{{--
                                                                                </div>
                                                                                <hr>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mt-10">
                                                                            <div class="col-md-6">
                                                                                    <span>Enable Discount </span>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                            <input type="radio" name="enableDiscount" id="disYes" v-model="enDis" value="1">
                                                                                    <label for="disYes">Yes</label>
                                                                                    <input type="radio" name="enableDiscount" id="disNo" v-model="enDis" value="0">
                                                                                    <label for="disNo">No</label>
                                                                                </div>
                                                                            <div v-if="enDis==1">
                                                                               --}}{{-- <div>
                                                                                    <div>
                                                                                        <input type="text" style="width: 20%;" value="Discount Name" v-model="disLabel" name="discount_name" class="form-control">
                                                                                    </div>
                                                                                    <div>
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <div class="row">
                                                                                                    <div class="col-md-6">

                                                                                                    </div>
                                                                                                    <div class="col-md-6">
                                                                                                        <input type="text" style="width: 20%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty" class="">
                                                                                                        <input type="radio" name="discountType" v-model="disType" value="amount"><span>Rs</span>
                                                                                                        <input type="radio" name="discountType" v-model="disType" value="percentage"><span>%</span>
                                                                                                    </div>
                                                                                                </div>


                                                                                            </div>
                                                                                        </div>


                                                                                    </div>

                                                                                </div>--}}{{--
                                                                                <div class="row">
                                                                                    <div class="col-6">
                                                                                        <input type="text" class="form-control" --}}{{--value="Discount Name"--}}{{-- placeholder="Discount Name" name="discount_name" v-model="disLabel" style="margin-top: 2%">
                                                                                    </div>
                                                                                    <div class="col-6">
                                                                                        <div class="input-group">
                                                                                            <input type="text" class="form-control" name="discount_qty" value="disQty" placeholder="Qty" v-model="disQty" required>
                                                                                            <div class="input-group-append" style="height: 37px">
                                                                                                <select type="text" name="discountType" id="" class="form-control onlyNumeric"  v-model="disType">
                                                                                                    <option name="discountType" value="amount">in INR</option>
                                                                                                    <option name="discountType" value="percentage">in %</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary"
                                                                        @click="submitFees">Update</button>
                                                                <button type="button" class="btn btn-default"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                <input type="hidden" name="invoiceId" v-model="invoiceId">
                                                            </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                @endcan

                            <div>
                                <span id="btnGrandTotal" hidden class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#invoiceGrandPaymentModal">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="grandTotal"></span>)</span>
                                <div class="modal fade" id="invoiceGrandPaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content" style="border-radius: 1%;">
                                            <form action="{{route("grand-invoice-payment")}}" method="post">
                                                @csrf
                                                <div class="modal-header bg-primary-light" style="">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Payment</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Due Amount</label>
                                                        <span class="form-control">Rs. <span id="payGrandTotal"></span></span>
                                                    </div>
                                                    @include('finance.payment_modal')
                                                    --}}{{--<div v-if="payment_type=='virtual'">
                                                        <span style="color: red">Currently Online Payment is not available for multiple invoices. Please pay individually</span>
                                                    </div>--}}{{--
                                                    --}}{{--<div class="form-group">
                                                        <label for="">Payment Type</label>
                                                        <input type="radio" name="pay_type" id="pay_manual" value="manual" v-model="payment_type"><label for="pay_manual">Manual</label>
                                                        <input type="radio" name="pay_type" id="pay_virtual" value="virtual" v-model="payment_type"><label for="pay_virtual">Virtual</label>
                                                    </div>
                                                    <div v-if="payment_type=='manual'">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="">Payment Method</label>
                                                                    <select name="payment_method" id="" class="form-control">
                                                                        <option value="cash" selected>Cash</option>
                                                                        <option value="cheque">Cheque</option>
                                                                        <option value="credit_card">Credit Card</option>
                                                                        <option value="debit_card">Debit Card</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="">Account</label>
                                                                    <select name="account_no" id="" class="form-control" required>
                                                                        <option value="" disabled selected hidden>select account</option>
                                                                        @foreach($allFinanceAccount as $acc)
                                                                            <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="">Transction Id/Reference Id</label>
                                                                    <input type="text" name="transaction_id" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="">Paid Date</label>
                                                                    <vuejs-datepicker name="payment_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div v-if="payment_type=='virtual'">
                                                        <span style="color: red">Currently No Virtual Payment Available</span>

                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">Paid By</label>
                                                        <select name="paid_by" id="" class="form-control">
                                                            <option value="student" selected>Student</option>
                                                            <option value="parents">Parents</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>--}}{{--
                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="return confirm('Do you want to pay?');">Pay</button>
--}}{{--                                                        <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="this.disabled=true; return confirm('Do you want to pay?');">Pay</button>--}}{{--
--}}{{--                                                        <span id="virtualPay" class="btn btn-primary grandOnlinePayment">Pay Online</span>--}}{{--
                                                    <span id="virtualPay" class="btn btn-primary" onclick="onlinePay()" v-if="payment_type=='virtual'">Pay Online</span>
--}}{{--                                                        <span id="virtualPay" class="btn btn-primary grandOnlinePayment" v-if="payment_type=='virtual'">Pay Online</span>--}}{{--
                                                    <button type="button" class="btn btn-default grandOnlinePayment" data-bs-dismiss="modal">Close</button>
                                                    <input type="hidden" id="invoice_ids" name="invoice_ids" value="">
                                                    <input type="hidden" id="unique_id" name="unique_id" value="{{$unique_id}}">
                                                </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
--}}{{--                                paid invoices--}}{{--
                            <div class="table-responsive">
                                <table class="table data-table table-striped table-bordered" style="width:100%">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <td>sl</td>
--}}{{--                                            <td><label for="enableAllAbi"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"> Select All</label></td>--}}{{--
                                        <td>Invoice ID / Receipt ID</td>
                                        <td>Fees Name</td>
                                        <td>Amount( ₹ )</td>
                                        <td>Paid Amount( ₹ )</td>
                                        --}}{{--<td>Invoice Date</td>
                                        <td>Due Date</td>--}}{{--
                                        <td>Payment Date</td>
                                        <td>Status</td>
                                        <td>Actions</td>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php
                                        $sl   =   1;
                                    @endphp
                                    @foreach($allInvoices as $index=>$singleInvoice)
--}}{{--                                            check multi--}}{{--
                                        @php $exist    =   \App\Services\MyHelper::checkInvoiceMulti($singleInvoice->id) @endphp
                                        @if(!$exist)
                                            @php
                                                $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) ;
                                                $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                                $status =   "Unpaid";
                                            @endphp

                                            @if($tot==$paid)
                                                @if($paid>0)
                                                    @php $status =   "Paid";@endphp
                                                @else
                                                    @php $status =   "Unpaid";@endphp
                                                @endif
                                            @elseif(($tot>$paid)&&($paid<>0))
                                                @php $status =   "Partially Paid";@endphp
                                            @else
                                                @php $status =   "Unpaid";@endphp
                                            @endif
                                            @if($status=="Paid")
                                                <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                    <td>{{$sl++}}</td>
                                                    --}}{{--                                                    <td>--}}{{--
                                                    --}}{{--                                                        @if($tot<>$paid)--}}{{--
                                                    --}}{{--                                                            <input type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">--}}{{--
                                                    --}}{{--                                                        @endif--}}{{--
                                                    --}}{{--                                                    </td>--}}{{--
                                                    <td>{{$singleInvoice->invoice_id}}</td>
                                                    <td>
                                                        <span  style="display: block">{{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}</span>
                                                    </td>
                                                    <td>
                                                        {{ $tot }}
                                                    </td>
                                                    <td>
                                                        {{ $paid }}
                                                    </td>
                                                    --}}{{--<td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                    <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>--}}{{--
                                                    <td>
                                                        @php $details   =  \App\Services\MyHelper::displayInvoicePaymentDetails($singleInvoice->id);
                                                        @endphp
                                                        <span>{{\Carbon\Carbon::parse($details->payment_date)->format('d-m-Y h:i:s')}}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-pill badge-success">{{$status}}</span>
                                                    </td>
                                                    <td>
                                                        <i class="fa fa-info-circle" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"></i>
                                                        @php $check =   false; @endphp
                                                        @if(($tot<>$paid))
                                                            @php $check =   true; @endphp
                                                        @endif
                                                        @if(($tot==$paid)&&($paid==0))
                                                            @php $check =   true; @endphp
                                                        @endif
                                                        @if($check)
                                                            |
                                                            <i class="fa fa-check-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i>
                                                            |
                                                            <i class="fa fa-edit" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#editInvoiceModal"></i>
                                                            |
                                                            <i class="fa fa-trash deleteInvoice" style="color: #FF0000;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i>
                                                        @endif
                                                        @if(($tot==$paid)&&($paid>0))
                                                            |
                                                            <a href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="fa fa-download" style="color: green;"></i></a> |
                                                            <a href="{{route("print-invoice",[Hashids::encode($singleInvoice->id)])}}" target="_blank"><i class="fa fa-print" style="color: dodgerblue;"></i></a>
                                                            @role('super_admin')
                                                            |
                                                            <i class="fa fa-times cancelPaidInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{Hashids::encode($singleInvoice->id)}}"></i>
                                                            @endrole
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach

                                    @foreach($myMultiPayment as $index=>$sinMulti)
                                        @php $status =   "N/A";@endphp
                                        @if($sinMulti->total==$sinMulti->paid)
                                            @if($sinMulti->paid>0)
                                                @php $status =   "Paid";@endphp
                                            @else
                                                @php $status =   "Unpaid";@endphp
                                            @endif
                                        @elseif(($sinMulti->tot>$sinMulti->paid)&&($sinMulti->paid<>0))
                                            @php $status =   "Partially Paid";@endphp
                                        @else
                                            @php $status =   "Unpaid";@endphp
                                        @endif
                                        <tr id="multiPay{{$sinMulti->id}}">
                                            <td>{{$sl++}}</td>
                                            <td>{{$sinMulti->transaction_id}}</td>
                                            <td>
                                                @foreach($sinMulti->fees_detail as $sinFee)
                                                    <span  style="display: block">{{$sinFee}}</span>
                                                @endforeach
                                            </td>
                                            <td>{{$sinMulti->total}}</td>
                                            <td>{{$sinMulti->paid}}</td>
                                            <td>{{$sinMulti->payment_date}}</td>
--}}{{--                                                <td>{{\Carbon\Carbon::parse($sinMulti->created_at)->format('d-m-Y H:i:s')}}</td>--}}{{--
                                            <td>
                                                <span class="badge badge-pill badge-success">{{$status}}</span>
                                            </td>
                                            <td>
                                                @if($status=="Paid")
                                                    <a href="{{route("print-multi-invoice",[Hashids::encode($sinMulti->id)])}}" target="_blank"><i class="fa fa-print" style="color: dodgerblue;"></i></a>
                                                    @role('super_admin')
                                                    |
                                                    <i class="fa fa-times cancelPaidMultiInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{$sinMulti->id}}"></i>
                                                    @endrole
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                                --}}{{--invoice payment modal--}}{{----}}{{--
                                @include('finance.invoice_payment_model')

                                --}}{{----}}{{--single invoice detail modal--}}{{----}}{{--
                                <div id="viewModal">
                                    <div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                        <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">View Invoice</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                        <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                        <label for="" class="form-control">@{{ invoiceDetail.invoice_date }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                        <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="due_date" class="col-form-label">Due Date:</label>
                                                                        <label for="" class="form-control">@{{ invoiceDetail.due_date }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="fees_description" class="col-form-label">Description:</label>
                                                                        <label for="" class="form-control">@{{ financeFees.description}}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="table-responsive" style="margin-top: 10%">
                                                                <table class="table" style="width:100%">
                                                                    <thead class="thead-dark">
                                                                    <tr>
                                                                        <td>sl</td>
                                                                        <td>Line Item</td>
                                                                        <td>Rate</td>
                                                                        <td>Qty</td>
                                                                        <td>Item Total</td>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr v-for="(sinItem,index) in invoiceItem">
                                                                        <td>
                                                                            @{{ ++index }}
                                                                        </td>
                                                                        <td>
                                                                            <div>
                                                                                <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                                                            </div>
                                                                            <div>
                                                                                <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <label for="" class="form-control">@{{ sinItem['rate'] }}</label>
                                                                        </td>
                                                                        <td>
                                                                            <label for="" class="form-control">@{{ sinItem['qty'] }}</label>
                                                                        <td>
                                                                <span>
                                                                    @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                </span>
                                                                        </td>
                                                                    </tr>


                                                                    </tbody>
                                                                </table>

                                                                <hr>
                                                                <div align="right">
                                                                    Sub Total :
                                                                    <span>
                                                            @{{ computedAllItemTotal }}
                                                        </span>
                                                                </div>
                                                                <div align="right">

                                                                    <div v-if="enDis==1">
                                                                        <div>
                                                                            After Discount : @{{ computedDiscountAllItemTotal }}
                                                                        </div>
                                                                        <div>
                                                                            Discount Amount : @{{ computedDiscountAmount }}
                                                                        </div>
                                                                        <div>
                                                                            <div class="col-md-3">
                                                                                <label for="">@{{ disLabel }} : </label>
                                                                                <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                <label for="">@{{ disQty }}</label>
                                                                                <label for="" v-if="disType=='percentage'"> %</label>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div align="right">
                                                                    <div>
                                                                        <div class="col-md-6">
                                                                            --}}{{----}}{{--<span>Enable Tax </span>
                                                                            <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1" @click="enTax=1">
                                                                            <label for="taxYes">Yes</label>
                                                                            <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0" checked @click="enTax=0">
                                                                            <label for="taxNo">No</label>--}}{{----}}{{--


                                                                            --}}{{----}}{{--<div v-if="enTax==0">
                                                                                <input type="radio" name="enableTax" id="taxYes" value="1" @click="enTax=1">
                                                                                <label for="taxYes">Yes</label>
                                                                                <input type="radio" name="enableTax" id="taxNo" value="0" checked @click="enTax=0">
                                                                                <label for="taxNo">No</label>
                                                                            </div>
                                                                            <div v-else>
                                                                                <input type="radio" name="enableTax" id="taxYes" value="1" checked @click="enTax=1">
                                                                                <label for="taxYes">Yes</label>
                                                                                <input type="radio" name="enableTax" id="taxNo" value="0" @click="enTax=0">
                                                                                <label for="taxNo">No</label>
                                                                            </div>--}}{{----}}{{--
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="enTax==1">
                                                                        Tax : @{{ computedTaxAmount }}
                                                                    </div>
                                                                </div>
                                                                <div align="right">
                                                                    Grand Total : @{{ computedGrandTotal }}
                                                                </div>

                                                            </div>

                                                        </div>
                                                        <div class="col-md-4">
                                                            <div style="margin-top: 60%" v-if="enTax==1">
                                                                Taxes
                                                                <div class="table-responsive">
                                                                    <table class="table" width="100%">
                                                                        <thead class="thead-dark">
                                                                        <tr>
                                                                            <td>sl</td>
                                                                            <td>Tax Name</td>
                                                                            <td>Rate (%)</td>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        <tr v-for="(singleTax,index) in invoiceTax">
                                                                            <td>@{{ index+1 }}</td>
                                                                            <td>
                                                                                <label for="">@{{ singleTax['tax_name'] }}</label>
                                                                            </td>
                                                                            <td>
                                                                                <label for="">@{{ singleTax['tax_rate'] }}</label>
                                                                            </td>

                                                                        </tr>
                                                                        </tbody>
                                                                    </table>

                                                                    <hr>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @can('finance-write')
                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        --}}{{----}}{{--single invoice edit modal--}}{{----}}{{--
                                        <div id="editModal">
                                            <div class="modal fade" id="editInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                                <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Edit Invoice</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <form method="post" action="{{route('edit-invoice')}}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                                    <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                                    --}}{{----}}{{--<input type="text" class="form-control" name="invoice_date" v-model="invoiceDetail.invoice_date" id="invoice_date" required>--}}{{----}}{{--
                                                                                    <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" v-model="invoiceDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                                    <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="due_date" class="col-form-label">Due Date:</label>
                                                                                    --}}{{----}}{{--<input type="text" class="form-control" name="due_date" v-model="invoiceDetail.due_date" id="due_date" required>--}}{{----}}{{--
                                                                                    <vuejs-datepicker name="due_date" format="yyyy-MM-dd" v-model="invoiceDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <label for="fees_description" class="col-form-label">Description:</label>
                                                                                    <label for="fees_description" class="form-control">@{{ financeFees.description}}</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="table-responsive" style="margin-top: 10%">
                                                                            <table class="table" style="width:100%">
                                                                                <thead class="thead-dark">
                                                                                <tr>
                                                                                    <td>sl</td>
                                                                                    <td>Line Item</td>
                                                                                    <td>Rate</td>
                                                                                    <td>Qty</td>
                                                                                    <td>Item Total</td>
                                                                                    <td>Action(s)</td>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                <tr v-for="(sinItem,index) in invoiceItem">
                                                                                    <td>@{{ index+1 }}</td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <input type="text" name="itemName[]" v-model="sinItem['item_name']" placeholder="Item Name" required class="form-control">
                                                                                        </div>
                                                                                        <div>
                                                                                            <input type="text" name="itemDescription[]" v-model="sinItem['item_description']" placeholder="Item Description" class="form-control">
                                                                                        </div>
                                                                                    </td>
                                                                                    <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 40%;" required class="form-control"></td>
                                                                                    <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 40%;" required class="form-control"></td>
                                                                                    <td>
                                                                <span>
                                                                    @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                </span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <i class="fa fa-trash" style="color: red;"  v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                                    </td>
                                                                                </tr>


                                                                                </tbody>
                                                                            </table>
                                                                            <div align="right">
                                                                                <i class="" aria-hidden="true" @click="newLineItem()"> + Add Line Item</i>
                                                                            </div>
                                                                            <hr>
                                                                            <div align="right">
                                                                                Sub Total :
                                                                                <span>
                                                            @{{ computedAllItemTotal }}
                                                        </span>
                                                                            </div>
                                                                            <div align="right">
                                                                                <div>
                                                                                    <div class="col-md-6">
                                                                                        <span>Enable Discount </span>
                                                                                        <input type="radio" name="enableDiscount" id="disYes" v-model="enDis" value="1">
                                                                                        <label for="disYes">Yes</label>
                                                                                        <input type="radio" name="enableDiscount" id="disNo" v-model="enDis" value="0">
                                                                                        <label for="disNo">No</label>
                                                                                    </div>
                                                                                </div>
                                                                                <div v-if="enDis==1">
                                                                                    <div>
                                                                                        After Discount : @{{ computedDiscountAllItemTotal }}
                                                                                    </div>
                                                                                    <div>
                                                                                        Discount Amount : @{{ computedDiscountAmount }}
                                                                                    </div>
                                                                                    <div>
                                                                                        <div>
                                                                                            <input type="text" style="width: 20%;" value="Discount Name" v-model="disLabel" name="discount_name" class="form-control">
                                                                                        </div>
                                                                                        <div>
                                                                                            <div class="row">
                                                                                                <div class="col-md-6">
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div class="row">
                                                                                                        <div class="col-md-6">

                                                                                                        </div>
                                                                                                        <div class="col-md-6">
                                                                                                            <input type="text" style="width: 20%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty" class="">
                                                                                                            <input type="radio" name="discountType" v-model="disType" value="amount"><span>Rs</span>
                                                                                                            <input type="radio" name="discountType" v-model="disType" value="percentage"><span>%</span>
                                                                                                        </div>
                                                                                                    </div>


                                                                                                </div>
                                                                                            </div>


                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div align="right">
                                                                                <div>
                                                                                    <div class="col-md-6">
                                                                                        <span>Enable Tax </span>
                                                                                        <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                                        <label for="taxYes">Yes</label>
                                                                                        <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                                        <label for="taxNo">No</label>
                                                                                    </div>
                                                                                </div>
                                                                                <div v-if="enTax==1">
                                                                                    Tax : @{{ computedTaxAmount }}
                                                                                </div>
                                                                            </div>
                                                                            <div align="right">
                                                                                Grand Total : @{{ computedGrandTotal }}
                                                                            </div>

                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div style="margin-top: 60%" v-if="enTax==1">
                                                                            <span>Add Taxes</span>
                                                                            <div class="table-responsive">
                                                                                <table class="table" width="100%">
                                                                                    <thead class="thead-dark">
                                                                                    <tr>
                                                                                        <td>sl</td>
                                                                                        <td>Tax Name</td>
                                                                                        <td>Rate (%)</td>
                                                                                        <td>Action(s)</td>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    <tr v-for="(singleTax,index) in invoiceTax">
                                                                                        <td>@{{ index+1 }}</td>
                                                                                        <td>
                                                                                            <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" required class="form-control">
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 40%;" required class="form-control">
                                                                                        </td>
                                                                                        <td>
                                                                                            <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                                        </td>
                                                                                    </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                                <div align="right">
                                                                                    <i class="" aria-hidden="true" @click="newTax()"> +Add New Tax</i>
                                                                                    --}}{{----}}{{--<span class="btn btn-primary" @click="newTax()">New Tax</span>--}}{{----}}{{--
                                                                                </div>
                                                                                <hr>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary" @click="submitFees">Update</button>
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                <input type="hidden" name="invoiceId" v-model="invoiceId">
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                @endcan--}}{{--

                            </div>
                            --}}{{--<h1>Multi Invoice</h1>
                            <div class="table-responsive">
                                <table class="table data-table table-striped table-bordered" style="width:100%">
                                    <thead class="thead-dark">
                                    <tr>
                                        <td>sl</td>
                                        <td>Receipt ID</td>
                                        <td>Fees Name</td>
                                        <td>Amount( ₹ )</td>
                                        <td>Paid Amount( ₹ )</td>
                                        <td>Payment Date</td>
                                        <td>Status</td>
                                        <td>Actions</td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $sl   =   1;
                                    @endphp

                                    @foreach($myMultiPayment as $index=>$sinMulti)
                                        @php $status =   "N/A";@endphp
                                        @if($sinMulti->total==$sinMulti->paid)
                                            @if($sinMulti->paid>0)
                                                @php $status =   "Paid";@endphp
                                            @else
                                                @php $status =   "Unpaid";@endphp
                                            @endif
                                        @elseif(($sinMulti->tot>$sinMulti->paid)&&($sinMulti->paid<>0))
                                            @php $status =   "Partially Paid";@endphp
                                        @else
                                            @php $status =   "Unpaid";@endphp
                                        @endif
                                            <tr id="i">
                                                <td>{{$sl++}}</td>
                                                <td>{{$sinMulti->transaction_id}}</td>
                                                <td>
                                                    @foreach($sinMulti->fees_detail as $sinFee)
                                                        <span class="badge" style="display: block">{{$sinFee}}</span>
                                                    @endforeach
                                                </td>
                                                <td>{{$sinMulti->total}}</td>
                                                <td>{{$sinMulti->paid}}</td>
                                                <td>{{\Carbon\Carbon::parse($sinMulti->created_at)->format('d-m-Y H:i:s')}}</td>
                                                <td>
                                                    <span class="badge badge-pill badge-success">{{$status}}</span>
                                                </td>
                                                <td>
                                                    @if($status=="Paid")
                                                        <a href="{{route("print-multi-invoice",[Hashids::encode($sinMulti->id)])}}" target="_blank"><i class="fa fa-print" style="color: dodgerblue;"></i></a>
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>--}}{{--
                        </div>
                    </div>--}}
                    {{--<div class="row" id="hostelTransportDiv">
                        <div class="box">
                            <div class="box-header">
                                <h3>Hostel Fees</h3>
                            </div>
                            <div class="box-body">
                                <table class="table table-striped table-bordered datatable data-table" style="width: 100%">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th><b>Sl.No</b></th>
                                        <th><b>Hostel Name (Room Number)</b></th>
                                        --}}{{--<th><b>Room Number</b></th>
                                        <th><b>Room Type</b></th>--}}{{--
                                        <th><b>Joined On</b></th>
                                        <th><b>Vacated On</b></th>
                                        <th><b>Sub Total</b></th>
                                        <th><b>Paid</b></th>
                                        <th><b>Balance</b></th>
                                        <th><b>Pay</b></th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl            =   0; @endphp
                                    @php $totalPrice    =   0; @endphp
                                    @php $totalBalance  =   0; @endphp

                                    @php $roomIdandAmount =   null;@endphp

                                    @foreach($studentHostelHistory as $singleStudentHostelHistory)
                                        @php $sl++; @endphp
                                        @php $amount    =   0; @endphp
                                        @php $balance    =   0; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$singleStudentHostelHistory->hname}} ({{$singleStudentHostelHistory->hrn}})</td>
                                            --}}{{--<td>{{$singleStudentHostelHistory->roomtype}}</td>--}}{{--
                                            <td>{{date('d-m-Y', strtotime($singleStudentHostelHistory->joinedOn))}}
                                            </td>
                                            <td>
                                                @if($singleStudentHostelHistory->vacatedOn<>null)
                                                    {{date('d-m-Y', strtotime($singleStudentHostelHistory->vacatedOn))}}
                                                @endif
                                            </td>
                                            <td>
                                                @foreach($roomIDandPrice as $hrID=>$price)
                                                    @if($singleStudentHostelHistory->hrID==$hrID)
                                                        <i class="fas fa-rupee-sign"></i> {{round($price)}}
                                                        @php $amount        =   round($price); @endphp
                                                        @php $balance       =   round($price); @endphp
                                                        @php $totalPrice    =   $totalPrice +   round($price); @endphp
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($paidHostelFees as $singlePaidHostelFees)
                                                    @if($singlePaidHostelFees->hostel_room_allocation_id==$singleStudentHostelHistory->hraID)
                                                        {{$singlePaidHostelFees->amount}}
                                                        @php $balance    =   $balance    -   $singlePaidHostelFees->amount; @endphp
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                {{$balance}}
                                                @php $totalBalance  =   $totalBalance   +   $balance; @endphp
                                                @if($balance>0)
                                                    @php $roomIdandAmount[$singleStudentHostelHistory->hraID] =   $balance;@endphp
                                                @endif
                                            </td>
                                            <td>
                                                @if($balance<>0)
                                                    @can('hostel-write')
                                                        <span class="badge badge-secondary" id="btnSinglePay" data-bs-toggle="modal" data-bs-target="#myRoomPricePay{{$singleStudentHostelHistory->hraID}}">Pay</span>
                                                        --}}{{--<input type="button" id="btnSinglePay" class="btn btn-info" value="Pay" data-toggle="modal" data-target="#myRoomPricePay{{$singleStudentHostelHistory->hraID}}">--}}{{--
                                                    @endcan
                                                @else
                                                    <span class="badge badge-success">Paid</span>
                                                --}}{{--<input type="button" class="btn btn-info" value="Paid">--}}{{--
                                            @endif

                                            <!-- Price  History Modal -->
                                                <div class="modal fade" id="myRoomPricePay{{$singleStudentHostelHistory->hraID}}" role="dialog">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form action="{{route('pay-hostel-fees')}}" method="post">
                                                                @csrf
                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                    <h4 class="modal-title col-12 text-center" style="color: black">Hostel Room Payment
                                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="message{{$singleStudentHostelHistory
->hraID}}"></span>
                                                                    </h4>
                                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                    </button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    --}}{{-- <div class="row">
                                                                         <div class="col-md-6">
                                                                             <span>Amount Due</span>
                                                                         </div>
                                                                         <div class="col-md-6">
                                                                             <span>{{$balance}}</span>
                                                                         </div>
                                                                         <div class="col-md-6">
                                                                             <span>Pay</span>
                                                                         </div>
                                                                         <div class="col-md-6">
                                                                             <input type="number" name="amount" class="form-control" min="1" max="{{$balance}}" value="{{$balance}}">
                                                                         </div>
                                                                     </div>--}}{{--
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Amount Due : </label>
                                                                                <span class="form-control">Rs. {{$balance}}</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="">Pay</label>
                                                                                <input type="number" name="amount" class="form-control" min="1" max="{{$balance}}" value="{{$balance}}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @include("finance.payment_modal")
                                                                    --}}{{--<div class="form-group">
                                                                        <label for="">Payment Type</label>
                                                                        <label for="pay_manual_hostel"><input type="radio" name="pay_type" id="pay_manual_hostel" value="manual" v-model="payment_type">Manual</label>
                                                                        <label for="pay_virtual_hostel"><input type="radio" name="pay_type" id="pay_virtual_hostel" value="virtual" v-model="payment_type">Virtual</label>
                                                                    </div>
                                                                    <div v-if="payment_type=='manual'">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Payment Method</label>
                                                                                    <select name="payment_method" id="" class="form-control">
                                                                                        <option value="cash" selected>Cash</option>
                                                                                        <option value="cheque">Cheque</option>
                                                                                        <option value="credit_card">Credit Card</option>
                                                                                        <option value="debit_card">Debit Card</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Account</label>
                                                                                    <select name="account_no" id="" class="form-control" required>
                                                                                        <option value="" disabled selected hidden>select account</option>
                                                                                        @foreach($allFinanceAccount as $acc)
                                                                                            <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Transction Id/Reference Id</label>
                                                                                    <input type="text" name="transaction_id" class="form-control" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Paid Date</label>
                                                                                    <vuejs-datepicker name="payment_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="payment_type=='virtual'">
                                                                        <span style="color: red">Currently No Virtual Payment Available</span>

                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="">Paid By</label>
                                                                        <select name="paid_by" id="" class="form-control">
                                                                            <option value="student" selected>Student</option>
                                                                            <option value="parents">Parents</option>
                                                                            <option value="other">Other</option>
                                                                        </select>
                                                                    </div>--}}{{--
                                                                </div>
                                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                    <div class="modal-footer">
                                                                        <button id="btnPriceUpdate" type="submit" class="btn btn-primary">Pay</button>
                                                                        <input type="hidden" value="{{$studentId}}" name="studentID">
                                                                        <input type="hidden" value="{{$singleStudentHostelHistory->hraID}}" name="hraID">
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span style="font-size: 15px;color: green;float: right;">Total : <i class="fas fa-rupee-sign"></i>  {{$totalPrice}} </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fas fa-rupee-sign"></i>  {{$totalBalance}}</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" align="right">
                                        @if($roomIdandAmount!=null)
                                            @can('hostel-write')
                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <i class="fas fa-rupee-sign" style="font-size: 15px;color: green;"></i>
                                                    <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totalBalance}}" data-bs-toggle="modal" data-bs-target="#myRoomsPricePay">
                                                @endif
                                            @endcan
                                        @else
                                            <span style="font-size: 15px;color: green;float: right;">
                                                <input type="button" class="btn btn-success" value="Paid">
                                            </span>

                                        @endif
                                    </div>
                                </div>

                                <!-- Price  History Modal -->
                                <div class="modal fade" id="myRoomsPricePay" role="dialog" style="">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h4 class="modal-title">Hostel Room Payment
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="message"></span>
                                                </h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            @if($roomIdandAmount!=null)
                                                <form action="{{route('pay-total-hostel-fees',$studentId)}}" method="post">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            @foreach($roomIdandAmount as $id=>$amount)
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="">Amount Due : </label>
                                                                        <span class="form-control">Rs. {{$amount}}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="">Pay</label>
                                                                        <input type="number" name="{{$id}}" class="form-control" min="1" max="{{$amount}}" value="{{$amount}}">
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        @include('finance.payment_modal')
                                                        <input type="hidden" value="{{$studentId}}" name="studentID">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button id="btnPriceUpdate" type="submit" class="btn btn-primary">Pay</button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($busFees<>null)
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Transports</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered data-table" id="tblTransport" style="width: 100%">
                                                <thead style="text-align: center">
                                                <tr>
                                                    <th>sl.no</th>
                                                    <td><label for="enableAllAbiTransport"><input type="checkbox" id="enableAllAbiTransport" class="enableAllAbiTransport"> Select All</label></td>
                                                    <th>Month ( Year )</th>
                                                    <th>Amount</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @php
                                                    if($busFees<>null){
                                                        $start      = (new DateTime($busFees->vehicle_alloted_on))->modify('first day of this month');
                                                        $end        =   (new DateTime('- 4 week'))->modify('first day of next month');
                                                        $interval   =   DateInterval::createFromDateString('1 month');
                                                        $period     =   new DatePeriod($start, $interval, $end);
                                                    }
                                                @endphp
                                                @php $sl    =   0;  @endphp
                                                @php $totAmount   =   0; @endphp
                                                @php $paidAmount  =   0; @endphp
                                                @foreach ($period as $dt)
                                                    @php $sl++; @endphp
                                                    @php $check=0; @endphp
                                                    @foreach($busFeesPaid as $singleBusFeesPaid)
                                                        @if($dt->format("Y-m")==$singleBusFeesPaid->paid_for_month)
                                                            @php $check =   1; @endphp

                                                            @php $paidAmount  =   $paidAmount + $busFees->price; @endphp
                                                        @endif
                                                    @endforeach
                                                    <tr>
                                                        <td>{{$sl}}</td>
                                                        <td>
                                                            @if($check==0)
                                                                <input type="checkbox" class="checkMeAbiTransport" name="transportMonth[]" value="{{$dt->format("Y-m")}}">
                                                            @endif
                                                        </td>
                                                        <td>{{$dt->format("F")}} - {{$dt->format("Y")}}
                                                            @php $month    =  $dt->format("F") ."-". $dt->format("Y");  @endphp
                                                        </td>
                                                        <td><i class="fa fa-inr" aria-hidden="true"></i>{{$busFees->price}}
                                                            @php $totAmount  =   $totAmount  +  $busFees->price; @endphp
                                                        </td>
                                                        <td>
                                                            @if($check==1)
                                                                <button class="btn btn-success">Paid</button>
                                                                <a href="" id="paid{{$dt->format("Y-m")}}" class="btn btn-success" hidden>Paid</a><a class="tooltip-toggle" data-tooltip="Print" href="{{route('print-transport-fees',[$month,$busFees->price,$unique_id])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>
                                                            @endif
                                                            @if($check==0)
                                                                @can('transport-write')
                                                                    <button id="pay{{$dt->format("Y-m")}}" class="btn btn-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</button>
                                                                @endcan

                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div>
                                            <span id="btnGrandTotalTransport" hidden class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#invoiceGrandPaymentModalTransport">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="grandTotalTransport"></span>)</span>
                                            <div class="modal fade" id="transportGrandPaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <form action="" method="post">
                                                            @csrf
                                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary" style="">
                                                                <h5 class="modal-title" id="exampleModalLabel">Payment</h5>
                                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="">Due Amount</label>
                                                                    <span class="form-control">Rs. <span id="payGrandTotal"></span></span>
                                                                </div>
                                                                @include('finance.payment_modal')
                                                            </div>
                                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'">Pay</button>
                                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                    <input type="hidden" id="" name="invoice_ids" value="">
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12" align="right">
                                                <span style="font-size: 15px;color: green;float: right;">Total : <i class="fa fa-inr" aria-hidden="true"></i> {{$totAmount}} </span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12" align="right">
                                                <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fa fa-inr" aria-hidden="true"></i>{{$totAmount-$paidAmount}}</span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12" align="right">
                                                @if($totAmount-$paidAmount!=0)
                                                    @can('transport-write')
                                                        <span style="font-size: 15px;color: green;float: right;"><i class="fa fa-inr" aria-hidden="true"></i>
                                <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totAmount-$paidAmount}}" data-bs-toggle="modal" data-bs-target="#myBusFeesPay">
                            </span>
                                                    @endcan
                                                @else
                                                    <span style="font-size: 15px;color: green;float: right;">
                                                        <input type="button" id="btnVacate" class="btn btn-success" value="Paid">
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="myBusFeesPay" role="dialog">
                            <div class="modal-dialog">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <form action="{{route('pay-all-bus-fees',$sid)}}" method="post">
                                        @csrf
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h4 class="modal-title">Pay Bus Fare</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>

                                        <div class="modal-body">
                                            <table class="table table-striped table-bordered datatable" cellspacing="0" width="100%">
                                                <tbody>
                                                @php
                                                    $start      =   (new DateTime($busFees->vehicle_alloted_on))->modify('first day of this month');
                                                    $end        =   (new DateTime('- 4 week'))->modify('first day of next month');
                                                    $interval   =   DateInterval::createFromDateString('1 month');
                                                    $period     =   new DatePeriod($start, $interval, $end);
                                                @endphp
                                                @php $sl  =  0;  @endphp
                                                --}}{{--@php $totAmount   =   0; @endphp--}}{{--
                                                --}}{{--@php $paidAmount  =   0; @endphp--}}{{--

                                                --}}{{--@php $names = []; @endphp--}}{{--
                                                @foreach ($period as $dt)
                                                    @php $check=0; @endphp
                                                    @foreach($busFeesPaid as $singleBusFeesPaid)
                                                        @if($dt->format("Y-m")==$singleBusFeesPaid->paid_for_month)
                                                            @php $check=1; @endphp
                                                        @endif
                                                    @endforeach
                                                    @if($check==0)
                                                        @php $sl++; @endphp
                                                        <tr>
                                                            <td>{{$sl}}</td>
                                                            <td>{{$dt->format("F")}} - {{$dt->format("Y")}}</td>
                                                            <td>{{$busFees->price}}
                                                                <input type="hidden" name="pay[{{$dt->format("Y-m")}}]" value="{{$busFees->price}}">
                                                                --}}{{--@php $names[$dt->format("Y-m")] = $busFees->price; @endphp--}}{{--
                                                                --}}{{--@php $totAmount  =   $totAmount  +  $busFees->price; @endphp--}}{{--
                                                            </td>
                                                            <td>
                                                                <button id="pay{{$dt->format("Y-m")}}" class="btn btn-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</button>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <span style="font-size: 15px;color: green;float: right;">Total : <i class="fa fa-inr" aria-hidden="true"></i>  {{$totAmount}} </span>
                                            <br><br>
                                            <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fa fa-inr" aria-hidden="true"></i>  {{$totAmount-$paidAmount}}
                        </span>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success">Pay</button>
                                            <input type="hidden" name="studentId" value="{{$sid}}">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @endif--}}
                </div>

                <div class="modal fade" id="myModal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Notification</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{route('send-notification')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <select id="notification" type="select" name="notification" class="form-control select2" style="width: 100%" required>
                                            <option value="" disabled>select</option>
                                            <option value="overdue">Overdue</option>
                                            <option value="due">Due</option>
                                        </select>
                                        <div id="enabledue" hidden>
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">Due in Day(s)</label>
                                                <input type="text" class="form-control onlyNumeric" name="duedays" value="1">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Notification Type</label>
                                            <select type="select" name="type[]" multiple class="form-control select2" style="width: 100%" required>
                                                <option value="push" selected>push</option>
                                                <option value="sms">sms</option>
                                                <option value="email">email</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div align="right">
                                    <div align="right" class="modal-footer">
                                        <input class="btn btn-success" type="submit" value="submit">
                                        <input type="hidden" id="unique_id" name="unique_id" value="{{$unique_id}}">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="modal fade" id="ReGenerate">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-center">Re Generate</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{route('regenerate-all-invoices-single')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">From</label>
                                                <input class="form-control" type="date" value="{{$AcademicSession->start_date}}" name="date_from">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">To</label>
                                                <input class="form-control" type="date" value="{{$AcademicSession->end_date}}" name="date_till">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div align="right">
                                    <div align="right" class="modal-footer">
                                        <input class="btn btn-success" type="submit" value="submit">
                                        <input type="hidden" name="sid" value="{{$sid}}">
                                        <input type="hidden" name="sess_id" value="{{$session_id}}">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="modal fade" id="Delete">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-center">Delete</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{route('delete-all-invoices-single')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">From</label>
                                                <input class="form-control" type="date" value="{{$AcademicSession->start_date}}" name="date_from">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="">To</label>
                                                <input class="form-control" type="date" value="{{$AcademicSession->end_date}}" name="date_till">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div align="right">
                                    <div align="right" class="modal-footer">
                                        <input class="btn btn-success" type="submit" value="submit">
                                        <input type="hidden" name="sid" value="{{$sid}}">
                                        <input type="hidden" name="sess_id" value="{{$session_id}}">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="modal fade" id="walletCreditModal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Add Money</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{route('add-credit-wallet')}}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="creditAmt">Amount</label>
                                                <input type="text" name="creditAmt" class="form-control onlyNumeric" id="creditAmt" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="creditType">Type</label>
                                                <select id="creditType" type="select" name="creditType" class="form-control select2" style="width: 100%" required>
                                                    <option value="" disabled>select</option>
                                                    <option value="cash">Cash</option>
                                                    <option value="cheque">Cheque</option>
                                                    <option value="debit_card">Debit Card</option>
                                                    <option value="credit_card">Credit Card</option>
                                                    <option value="upi">UPI</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label" for="credit_transaction_id">Transaction Id</label>
                                                <input type="text" name="credit_transaction_id" class="form-control" id="credit_transaction_id" required value="cash">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div align="right">
                                    <div align="right" class="modal-footer">
                                        <input class="btn btn-success" type="submit" value="submit">
                                        <input type="hidden" id="unique_id" name="unique_id" value="{{$parent_login_id}}">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="modal fade" id="discountModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{route('add-discount')}}" method="post">
                                @csrf
                                <div class="modal-header bg-primary ">
                                    <h4 class="modal-title col-12 text-center" style="color: black">Add Discount</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Discount Label</label>
                                                <input name="label" type="text" class="form-control" data-limit="3">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Quantity</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control onlyNumeric" name="discount_qty" value="" placeholder="Qty" required>
                                                    <div class="input-group-append" style="height: 37px">
                                                        <select type="text" name="discountType" id="" class="form-control">
                                                            <option name="discountType" value="percentage">in %</option>
                                                            <option name="discountType" value="amount">in INR</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="text-success form-label">Fess Invoice</label>
                                                <select type="select" name="invoice[]" class="form-control select2" style="width: 100%" multiple required>
                                                    @foreach($FeesInvoice as $inv)
                                                        <option value="{{$inv->id}}">{{$inv->fees_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <span style="color: red">Discount is calculated from Initial Total Amount</span>
                                        </div>
                                    </div>
                                </div>
                                <div align="right">
                                    <div class="modal-footer">
                                        <input type="hidden" name="std_id" value="{{$studentId}}">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
@section('custom-script')

    @php
        $payment_gateway  =   \App\Services\MyHelper::getPaymentGateway();

        if ($payment_gateway->type=="atom"){
            $atom =   \App\Services\AtomPayment::atomDetailsNew();
        }
        elseif($payment_gateway->type=="billdesk"){
            $bill   =   \App\Services\Billdesk::billdeskDetails();
        }

    @endphp
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <script async src="{{asset('new_UI/js/expand_collapse.js')}}"></script>

    @if ($payment_gateway->type=="atom")
        <script src="{{$atom->cdn}}"></script>
    @elseif($payment_gateway->type=="billdesk")
{{--        <script src="{{$bill->cdn}}"></script>--}}
       {{-- <script type="module" src="https://uat1.billdesk.com/merchant-uat/sdk/dist/billdesksdk/billdesksdk.esm.js"></script>
        <script nomodule="" src="https://uat1.billdesk.com/merchant-uat/sdk/dist/billdesksdk.js"></script>
        <link href="https://uat1.billdesk.com/merchant-uat/sdk/dist/billdesksdk/billdesksdk.css" rel="stylesheet">--}}
        <script type="module" src="https://pay.billdesk.com/jssdk/v1/dist/billdesksdk/billdesksdk.esm.js"></script>
        <script nomodule="" src="https://pay.billdesk.com/jssdk/v1/dist/billdesksdk.js"></script>
        <link href="https://pay.billdesk.com/jssdk/v1/dist/billdesksdk/billdesksdk.css" rel="stylesheet">
    @elseif($payment_gateway->type=="federal")
{{--        <script type="text/javascript"  src="https://www.paynimo.com/paynimocheckout/client/lib/jquery.min.js" ></script>--}}
        <script type="text/javascript" src="https://www.paynimo.com/Paynimocheckout/server/lib/checkout.js"></script>

    @endif


    <script>
        @if(session('success2'))
        Swal.fire({
            title: '{{session('success2')}}',
            text: "Do you want to print ?" ,
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: "Print",
            denyButtonText: `Don't Print`
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                @if(session('type') == "single")
                    window.location.href = "{{route('print-invoice', [session('invoice_id'),session('sess_id')])}}";

                 @elseif(session('type')=="multiple")
                    window.location.href = "{{route('print-multi-invoice', [session('invoice_ids'),session('sess_id')])}}";
                @endif
                //    Swal.fire("Saved!", "", "success"+InvoiceId);
            } else if (result.isDenied) {
                Swal.fire("Invoice is not Print", "", "info");
            }
        });
            @endif

        var path = "{{ route('search-students-application') }}";

        $( "#search" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {

                            response(data);
                        }

                    });
                }
            },
            select: function (event, ui) {
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        @if($show)
            function payBusFare(sid,monthYear,price) {
                var c = confirm('Do you want to pay ? ');
                if (c===true){
                    console.log('pay');
                    var studentId  =   sid;
                    $.ajax({
                        method    : "post",
                        url       : "{{route('pay-bus-route-fare')}}",
                        dataType  : "json",
                        data: {
                            studentId  :  studentId,
                            monthYear  :  monthYear,
                            price      :  price,
                            "_token"   :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if(response.status==="success"){
                                $('#pay'+monthYear).prop('hidden',true);
                                $('#paid'+monthYear).prop('hidden',false);
                                location.reload(true);
                            }
                            else if(response.status==="fail"){
                                console.log("fail");
                            }
                            else if(response.status==="NotFound"){
                                console.log("Not Found");
                            }
                        },
                        error: function () {
                            console.log('error')
                        }
                    })
                }
            }

            function onlinePay(){
                console.log('aaaa');
                let invoice_ids =   $('#invoice_ids').val();
                let grand_total =   $('#payGrandTotal').html();
                console.log(invoice_ids,grand_total);
                $.ajax({
                    type: 'GET',
                    url: "{{route('check-grand-payment')}}",
                    data: {
                        'invoice_ids'   :   invoice_ids,
                        'amount'        :   grand_total,
                        'thisURL'       :   "{{url()->full()}}",
                        'unique_id'     :   "{{$unique_id}}",
                        'user_name'     :   "{{$userDetails->first_name}}",
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    success: function (data) {
                        //console.log( data.strAndChecksum);
                        if(data.status=="success") {
                            console.log(data);
                            $(".modal").on("hide.bs.modal", function () {
                                $(".modal-backdrop").hide();
                            });
                            $('#invoiceGrandPaymentModal').modal('hide');
                            // console.log(data.result);
                            // window.open(data.result, "_self");
                                @if ($payment_gateway->type=="atom")
                                    let atom = new AtomPaynetz(data.result, 'uat');
                                @elseif($payment_gateway->type=="billdesk")
                                    console.log('billdesk');
                                    let billdesk_data   =   data.billdesk_data;
                                    var flow_config = {
                                        merchantId: billdesk_data['merchantId'],
                                        bdOrderId: billdesk_data['bdorderid'],
                                        authToken: billdesk_data['authorization_token'],
                                        childWindow: true,
                                        returnUrl: billdesk_data['returnUrl'],
                                        retryCount: 3,
                                        prefs: {
                                            "payment_categories": ["card", "emi", "nb", "upi", "wallets","qr", "gpay"],
                                            "allowed_bins": ["459150", "525211"]
                                        },
                                        netBanking:{
                                            "showPopularBanks" : "Y",
                                            "popularBanks": ["Kotak Bank"," AXIS Bank [Retail]"]
                                        }
                                    }
                                    var responseHandler = function (txn) {
                                        console.log("callback received status:: ",txn.status)
                                        console.log("callback received response:: ",txn.response)
                                    }
                                    var theme_config = {
                                        sdkPrimaryColor: "#69068a",
                                        sdkAccentColor: "#cf5df5",
                                        sdkBackgroundColor: "#f2caff",
                                        sdkBannerColor: "#982cbb"
                                    }
                                    var config = {
                                        responseHandler: responseHandler,
                                        merchantLogo: "data:image/png;base64:eqwewqesddhgjdxsc==",
                                        flowConfig: flow_config,
                                        flowType: "payments",
                                        themeConfig: theme_config
                                    }
                                    window.loadBillDeskSdk(config);

                                @elseif($payment_gateway->type=="federal")
                                    console.log("federal");
                                    let paymentDetails =    data.paymentDetails;
                                    console.log(paymentDetails.marchantId)
                                    var configJson = {
                                        'tarCall': false,
                                        'features': {
                                            'showPGResponseMsg': true,
                                            'enableNewWindowFlow' : true,
                                            'enableAbortResponse': true,
                                            'enableExpressPay': false,
                                            'enableInstrumentDeRegistration': false,
                                            'enableMerTxnDetails': true,
                                            'siDetailsAtMerchantEnd': false,
                                            'enableSI': false,
                                            'hideSIDetails': false,
                                            'enableDebitDay': false,
                                            'expandSIDetails': false,
                                            'enableTxnForNonSICards':  false,
                                            'showSIConfirmation':  false,
                                            'showSIResponseMsg': false,
                                        },
                                        'consumerData': {
                                            'deviceId': 'WEBSH2',	//possible values 'WEBSH1' or 'WEBSH2'
                                            'token':paymentDetails.hash,
                                            'returnUrl': paymentDetails.returnUrl,
                                            'responseHandler': handleResponse,
                                            'paymentMode': paymentDetails.paymentMode,
                                            'checkoutElement': '',
                                            'merchantLogoUrl': paymentDetails.logoURL, //provided merchant logo will be displayed
                                            'merchantId': paymentDetails.marchantId,
                                            'currency': paymentDetails.currencycode,
                                            'consumerId': paymentDetails.consumerId,
                                            'consumerMobileNo': paymentDetails.mobileNumber,
                                            'consumerEmailId': paymentDetails.email,
                                            'txnId': paymentDetails.txnId,   //Unique merchant transaction ID
                                            'items': [{
                                                'itemId': 'Invoice',
                                                'amount': paymentDetails.amount,
                                                'comAmt': '0'
                                            }],
                                            'customStyle': {
                                                'PRIMARY_COLOR_CODE': 'red',   //merchant primary color code
                                                'SECONDARY_COLOR_CODE': 'white',   //provide merchant's suitable color code
                                                'BUTTON_COLOR_CODE_1': 'red',   //merchant's button background color code
                                                'BUTTON_COLOR_CODE_2': 'white'   //provide merchant's suitable color code for button text
                                            },
                                            'accountNo': '',    //Pass this if accountNo is captured at merchant side for eMandate/eNACH
                                            'accountHolderName': '',  //Pass this if accountHolderName is captured at merchant side for ICICI eMandate & eNACH registration this is mandatory field, if not passed from merchant Customer need to enter in Checkout UI.
                                            'ifscCode': '',       //Pass this if ifscCode is captured at merchant side.
                                            'accountType': '',   //Required for eNACH registration this is mandatory field
                                            'debitStartDate': '',
                                            'debitEndDate': '',
                                            'maxAmount': '',
                                            'amountType': '',
                                            'frequency': '',
                                            'merchantMsg': 'Invoice Payment',
                                            'disclaimerMsg': 'Invoice Payment',
                                            'saveInstrument': '0',

                                            'paymentModeOrder':  ['netBanking','cards','imps','cashCards','UPI','MVISA','debitPin','NEFTRTGS','emiBanks','wallets']
                                        }

                                    };
                                    console.log(configJson);
                                    $.pnCheckout(configJson);
                                    if(configJson.features.enableNewWindowFlow) {
                                        pnCheckoutShared.openNewWindow();
                                    }
                                    function handleResponse(res) {
                                        let stringResponse = res.stringResponse;
                                    };
                            @elseif($payment_gateway->type=="easebuzz")
                            console.log(data.options.result.access_key);
                            let Detail = data.options.result;
                            window.location.href = "https://pay.easebuzz.in/pay/"+ Detail.access_key;
                                @endif
                        }
                        else if(data.status=="error"){
                            alert(data.message);
                        }
                        else{
                            alert(data.message);
                        }
                    },
                    error: function (error) {

                    }
                });
            }

            $(function () {

            /*$('.payment_method').on('change', function (){
                console.log("aa");
                console.log($(that).val())
                let payment_method  =   $(that).val();
                axios({
                    method   : 'get',
                    url      : '{{route('get-payment-method')}}',
                    params   : {
                        payment_method  :   payment_method
                    },
                })
                    .then(function (response) {
                        console.log(response.data)
                        $('#payment_method').val(response.data)
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            });

            $('.payment_method_2').on('change', function (){
                console.log("aaa");
                console.log($(that).val())
                let payment_method  =   $(that).val();
                axios({
                    method   : 'get',
                    url      : '{{route('get-payment-method')}}',
                    params   : {
                        payment_method  :   payment_method
                    },
                })
                    .then(function (response) {
                        console.log(response.data)
                        $('#payment_method_2').val(response.data)
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            });
*/
            let appNew = new Vue({
                el: '#hostelTransportDiv',
                components: {
                    vuejsDatepicker
                },
                data() {
                    return {
                        payment_type  :   'manual',
                    }
                },
            });

            let app = new Vue({
                el  :   '#invoiceDiv',
                components: {
                    vuejsDatepicker
                },
                data(){
                    return{
                        itemTotal    :  0,
                        subTotal     :  0,
                        disLabel:'',
                        disQty       :  0,
                        disType      :  "amount",

                        allTax       :  [],
                        payerType    :  1,
                        searchValue  :  '',

                        allPayers   :   [],
                        linkFin     :   0,
                        enDis       :   0,
                        enTax       :   0,

                        invoiceDetail   :   [],
                        invoiceItem     :   [],
                        grandDiscount     :   [],
                        lateItem     :   [],
                        invoice_payment_all     :   [],
                        invoiceTax      :   [],
                        invoiceId       :   '',

                        allInvoices       :   [],

                        payment_type  :   'manual',
                        due_amount    :   0,
                        discount_amount:    0,
                        pay_amount    :   0,
                        pay_amount_partial    :   0,

                        financeFees   :   '',
                        fees_type     :   '',
                        current_date  : '{{$current_data}}',

                        payment_method: "cash",
                        payment_method_2: "cash",
                        account_name    :   "{{$account_id_selected}}",
                        account_name_2    :   "{{$account_id_selected}}",
                        add_on_discount :   0,
                        add_on_discount_per :   0,
                        invoice_invoice_tax_tot :   0,
                        show_date   :   false,
                        new_payment_method    :   false,
                        sub1    :   0,
                        sub2    :   0,
                        disabled: 1,
                        InvoiceItem: [],
                        isButtonDisabled: false,
                        transaction_id  :   "cash",
                        fineAmt :   0,
                    }
                },

                methods:{

                    pay(){
                        this.isButtonDisabled = true;
                        //console.log(this.invoiceId);
                        if (this.pay_amount   <=  this.due_amount) {
                            $.ajax({
                                type: 'GET',
                                url: "{{route('check-payment')}}",
                                data: {
                                    'invoice_id'    :   this.invoiceId,
                                    'amount'        :   this.due_amount,
                                    'thisURL'       :   "{{url()->full()}}",
                                    "_token"        :   "{{ csrf_token() }}",
                                },
                                success: function (data) {
                                    //console.log( data.strAndChecksum);
                                    if(data.status=="success") {
                                        $(".modal").on("hide.bs.modal", function () {
                                            $(".modal-backdrop").hide();
                                        });
                                        $('#invoicePaymentModal').modal('hide');
                                        // console.log(data.result);
                                        // window.open(data.result, "_self");
                                        @if ($payment_gateway->type=="atom")
                                            console.log('atom');
                                            let atom = new AtomPaynetz(data.result, 'uat');

                                        @elseif($payment_gateway->type=="billdesk")
                                        console.log('billdesk');
                                        let billdesk_data   =   data.billdesk_data;
                                        var flow_config = {
                                            merchantId: billdesk_data['merchantId'],
                                            bdOrderId: billdesk_data['bdorderid'],
                                            authToken: billdesk_data['authorization_token'],
                                            childWindow: true,
                                            returnUrl: billdesk_data['returnUrl'],
                                            retryCount: 3,
                                            prefs: {
                                                "payment_categories": ["card", "emi", "nb", "upi", "wallets","qr", "gpay"],
                                                "allowed_bins": ["459150", "525211"]
                                            },
                                            netBanking:{
                                                "showPopularBanks" : "Y",
                                                "popularBanks": ["Kotak Bank"," AXIS Bank [Retail]"]
                                            }
                                        }
                                        var responseHandler = function (txn) {
                                            console.log("callback received status:: ",txn.status)
                                            console.log("callback received response:: ",txn.response)
                                        }
                                        var theme_config = {
                                            sdkPrimaryColor: "#69068a",
                                            sdkAccentColor: "#cf5df5",
                                            sdkBackgroundColor: "#f2caff",
                                            sdkBannerColor: "#982cbb"
                                        }
                                        var config = {
                                            responseHandler: responseHandler,
                                            merchantLogo: "data:image/png;base64:eqwewqesddhgjdxsc==",
                                            flowConfig: flow_config,
                                            flowType: "payments",
                                            themeConfig: theme_config
                                        }
                                        window.loadBillDeskSdk(config);


                                        @elseif($payment_gateway->type=="federal")
                                            console.log("federal");
                                            let paymentDetails =    data.paymentDetails;
                                            console.log(paymentDetails.marchantId)
                                            var configJson = {
                                                'tarCall': false,
                                                'features': {
                                                    'showPGResponseMsg': true,
                                                    'enableNewWindowFlow' : true,
                                                    'enableAbortResponse': true,
                                                    'enableExpressPay': false,
                                                    'enableInstrumentDeRegistration': false,
                                                    'enableMerTxnDetails': true,
                                                    'siDetailsAtMerchantEnd': false,
                                                    'enableSI': false,
                                                    'hideSIDetails': false,
                                                    'enableDebitDay': false,
                                                    'expandSIDetails': false,
                                                    'enableTxnForNonSICards':  false,
                                                    'showSIConfirmation':  false,
                                                    'showSIResponseMsg': false,
                                                },
                                                'consumerData': {
                                                    'deviceId': 'WEBSH2',	//possible values 'WEBSH1' or 'WEBSH2'
                                                    'token':paymentDetails.hash,
                                                    'returnUrl': paymentDetails.returnUrl,
                                                    'responseHandler': handleResponse,
                                                    'paymentMode': paymentDetails.paymentMode,
                                                    'checkoutElement': '',
                                                    'merchantLogoUrl': paymentDetails.logoURL, //provided merchant logo will be displayed
                                                    'merchantId': paymentDetails.marchantId,
                                                    'currency': paymentDetails.currencycode,
                                                    'consumerId': paymentDetails.consumerId,
                                                    'consumerMobileNo': paymentDetails.mobileNumber,
                                                    'consumerEmailId': paymentDetails.email,
                                                    'txnId': paymentDetails.txnId,   //Unique merchant transaction ID
                                                    'items': [{
                                                        'itemId': 'Invoice',
                                                        'amount': paymentDetails.amount,
                                                        'comAmt': '0'
                                                    }],
                                                    'customStyle': {
                                                        'PRIMARY_COLOR_CODE': 'red',   //merchant primary color code
                                                        'SECONDARY_COLOR_CODE': 'white',   //provide merchant's suitable color code
                                                        'BUTTON_COLOR_CODE_1': 'red',   //merchant's button background color code
                                                        'BUTTON_COLOR_CODE_2': 'white'   //provide merchant's suitable color code for button text
                                                    },
                                                    'accountNo': '',    //Pass this if accountNo is captured at merchant side for eMandate/eNACH
                                                    'accountHolderName': '',  //Pass this if accountHolderName is captured at merchant side for ICICI eMandate & eNACH registration this is mandatory field, if not passed from merchant Customer need to enter in Checkout UI.
                                                    'ifscCode': '',       //Pass this if ifscCode is captured at merchant side.
                                                    'accountType': '',   //Required for eNACH registration this is mandatory field
                                                    'debitStartDate': '',
                                                    'debitEndDate': '',
                                                    'maxAmount': '',
                                                    'amountType': '',
                                                    'frequency': '',
                                                    'merchantMsg': 'Invoice Payment',
                                                    'disclaimerMsg': 'Invoice Payment',
                                                    'saveInstrument': '0',

                                                    'paymentModeOrder':  ['netBanking','cards','imps','cashCards','UPI','MVISA','debitPin','NEFTRTGS','emiBanks','wallets']
                                                }

                                            };
                                            console.log(configJson);
                                            $.pnCheckout(configJson);
                                            if(configJson.features.enableNewWindowFlow) {
                                                pnCheckoutShared.openNewWindow();
                                            }
                                            function handleResponse(res) {
                                                let stringResponse = res.stringResponse;
                                            };
                                        @elseif($payment_gateway->type=="easebuzz")
                                        console.log(data.options.result.access_key);
                                        let Detail = data.options.result;
                                        window.location.href = "https://pay.easebuzz.in/pay/"+ Detail.access_key;
                                        @endif


                                    }
                                    else if(data.status=="error"){
                                        alert(data.message);
                                    }
                                    else{
                                        alert(data.message);
                                    }
                                },
                                error: function (error) {

                                }
                            });
                        }
                        else {
                            alert("Amount pay must be equal to/ less then amount due");
                        }
                    },

                    retrieveInvoicePaymentDetail(invId){
                        this.invoiceId  =   invId;
                        this.dateChange(this.current_date)

                        axios({
                            method   : 'get',
                            url      : '{{route('get-invoice-payment-detail')}}',
                            params   : {
                                invoiceId  :  invId,
                            },
                        })
                            .then(function (response) {
                                app.invoiceItem     =   response.data.invoiceItem;
                                app.invoice_payment_all     =   response.data.invoice_payment_all;
                                app.financeFees     =   response.data.financeFees;
                                app.fees_type       =   response.data.fees_type;
                                app.due_amount   =   response.data.due_amount;
                                app.sub1    =   response.data.due_amount;
                                app.grandDiscount    =   response.data.grandDiscount;
                                app.discount_amount =   0;
                                if(app.financeFees.partial_payment==0) {
                                    app.pay_amount = response.data.due_amount;
                                    app.disabled =   1;
                                }
                                else if(app.financeFees.partial_payment==1){
                                    app.pay_amount_partial = response.data.due_amount;
                                    app.disabled =   0;
                                }
                                $('#StudentDetails').text(response.data.StudentName);
                                $('#ClassSection').text(response.data.ClassSection);
                                $('#UniqueId').text(response.data.UniqueID);


                            })
                            .catch(function (error) {
                                console.log(error);
                            });

                    },


                    invoiceGrandTotal(iId){
                        console.log(iId);
                    },

                    studentName(sId){
                        console.log(sId);
                        axios({
                            method   : 'get',
                            {{--url      : '{{route('get-student-name')}}',--}}
                            params   : {
                                'student_id'   :   sId,
                            },
                        })
                            .then(function (response) {
                                app.allInvoices   =   response.data.allInvoices;
                                console.log(response.data.allInvoices);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    retrieveInvoiceDetail(invId){
                        this.invoiceId  =   invId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-invoice-detail')}}',
                            params   : {
                                invoiceId  :  invId,
                            },
                        })
                            .then(function (response) {
                                app.invoiceDetail   =   response.data.invoiceDetail;
                                app.invoiceItem     =   response.data.invoiceItem;


                                app.financeFees     =   response.data.financeFees;
                                app.fees_type       =   response.data.fees_type;
                                app.add_on_discount =   response.data.tot_add_on_discount;
                                app.add_on_discount_per =   response.data.tot_add_on_discount_percentage;
                                app.invoice_invoice_tax_tot =   response.data.invoice_invoice_tax_tot;

                                if(response.data.invoiceTax.length>0){
                                    app.invoiceTax   =   response.data.invoiceTax;
                                    app.enTax  = 1;
                                }
                                else {
                                    app.enTax  = 0;
                                    app.invoiceTax  =[];
                                }
                                if (response.data.invoiceDetail.discount_qty!==null){
                                    app.enDis     =   1;
                                    app.disLabel  =   response.data.invoiceDetail.discount_label;
                                    app.disQty    =   response.data.invoiceDetail.discount_qty;
                                    app.disType   =   response.data.invoiceDetail.discount_type;
                                }
                                else {
                                    app.enDis   =   0;
                                    app.disLabel  =   '';
                                    app.disQty    =   0;
                                    app.disType   =   'amount';
                                }
                                console.log(app.invoiceDetail);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    submitFees(){
                        if(confirm('Are you sure you want to submit?')){

                        }
                        else {
                            e.preventDefault();
                        }
                    },

                    isNumber(evt) {
                        evt = (evt) ? evt : window.event;
                        var charCode = (evt.which) ? evt.which : evt.keyCode;
                        if ((charCode > 31 && (charCode < 48 || charCode > 57)) && charCode !== 46) {
                            evt.preventDefault();
                        } else {
                            return true;
                        }
                    },

                    keymonitor(e){
                        console.log(this.searchValue);
                        console.log(this.searchValue);
                    },

                    newTax(){
                        console.log(this.allTax);
                        let newItem = {
                            'tax_name'  :  "",
                            'tax_rate'  :  0,
                        };
                        this.invoiceTax.push(newItem);
                    },

                    deleteTax(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            let myCheck = this.invoiceTax.splice(index,1);
                            console.log(myCheck);
                            console.log(this.invoiceTax);
                        }
                    },

                    newLineItem(){
                        console.log(this.allLineItem);
                        let newItem = {
                            'item_name'     :  "",
                            'item_description'      :  "",
                            'rate'     :  0,
                            'qty'      :  0,
                            'discount'      :  [],
                            'dis_type'      :  "amount",
                        };
                        this.invoiceItem.push(newItem);
                    },

                    deleteLineItem(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            this.invoiceItem.splice(index,1);
                            console.log(this.invoiceItem);
                        }
                    },

                    deleteInvoicePayment(id){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(id);
                            $.ajax({
                                type  : "GET",
                                url     : "{{route('delete-invoice-payment')}}",
                                dataType: "json",
                                data: {
                                    id   :   id,
                                    "_token"    :   "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("beforeSend")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        $('#payment' + id).remove();
                                        alert(response.message);
                                        location.reload();
                                    }
                                    else if (response.status==="error"){
                                        alert(response.message);
                                    }
                                },
                                error: function () {
                                    console.log("error")
                                }
                            })
                        }
                    },

                    onChangePaymentMethod(event) {
                        console.log("bb");
                        console.log(event.target.value);

                        let walletAmt =    "{{$checkWallet}}";
                        let payment_method  =   event.target.value;
                        // console.log(walletAmt,this.sub1);
                        let checkAva    =   true;
                        if(payment_method=="wallet"){
                            if (walletAmt>this.sub1) {
                                checkAva    =   true;
                            }
                            else{
                                checkAva    =   false;
                                alert('Available Amount in Wallet: ₹'+walletAmt);
                            }
                        }
                        else if(payment_method=="cash"){
                            app.transaction_id  =   "cash";
                        }
                        else if(payment_method=="bank"){
                            app.transaction_id  =   "bank collect";
                        }
                        else{
                            app.transaction_id  =   "";
                        }
                        if(checkAva){
                            axios({
                                method: 'get',
                                url: '{{route('get-payment-method')}}',
                                params: {
                                    payment_method: payment_method
                                },
                            })
                                .then(function (response) {
                                    console.log(response.data)
                                    if (response.data.status == "success") {
                                        app.account_name = response.data.data;
                                    }
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        }

                    },

                    onChangePaymentMethod2(event) {
                        console.log(event.target.value)
                        var payment_method  =   event.target.value;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-payment-method')}}',
                            params   : {
                                payment_method  :   payment_method
                            },
                        })
                            .then(function (response) {
                                console.log(response.data)
                                if(response.data.status=="success"){
                                    app.account_name_2    =   response.data.data;
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    newPaymentMethod(){
                        this.new_payment_method  =   true;
                        this.disabled   =   0;
                    },

                    newPaymentMethod2(){
                        this.new_payment_method  =   false;
                        this.disabled   =   0;
                        // this.sub1   =   this.due_amount;
                    },

                    onTransactionId() {
                        if (this.transaction_id !== "cash" && this.transaction_id !=="") {
                            axios({
                                method: 'get',
                                url: '{{route('check-finance-transaction-id')}}',
                                params: {
                                    invoiceId: this.transaction_id,
                                },
                            })
                                .then(function (response) {
                                    if (response.data.status=="error"){
                                        alert(response.data.message);
                                    }
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        }
                    },

                    dateChange: function(selectValue){
                        console.log(selectValue,this.invoiceId);
                        axios({
                            method   : 'get',
                            url      : '{{route('check-invoice-fine')}}',
                            params   : {
                                invoiceId  :  this.invoiceId,
                                date  :  selectValue,
                            },
                        })
                            .then(function (response) {
                                let myRes   =   response.data;
                                if (myRes.status=="success"){
                                    app.lateItem    =   [];
                                    if(myRes.data > 0) {
                                        app.fineAmt =   myRes.data;
                                        let newItem = {
                                            'item_name': "Late Fine",
                                            'item_description': "",
                                            'rate': response.data.data,
                                            'qty': 1,
                                            'discount': [],
                                            'dis_type': "",
                                        };
                                        app.lateItem.push(newItem);
                                        alert('Late fine is applied on this Invoice. Check above for details');
                                    }
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            });

                    },

                    verifyLate(){
                        this.$refs.myButton.innerText = 'Applied';
                      console.log(this.fineAmt);
                        axios({
                            method   : 'get',
                            url      : '{{route('add-invoice-fine-item')}}',
                            params   : {
                                invoiceId  :  this.invoiceId,
                                fineAmt    :  this.fineAmt,
                            },
                        })
                            .then(function (response) {
                                let myRes   =   response.data;
                                if (myRes.status=="success"){
                                    alert('Late Fine Applied');
                                    app.$refs.myButton.innerText = 'Applied';
                                    app.due_amount  =   myRes.grandAmt;
                                    app.sub1  =   myRes.grandAmt;
                                    app.pay_amount_partial  =   myRes.grandAmt;
                                    app.pay_amount  =   myRes.grandAmt;
                                }
                                else{
                                    alert(myRes.message);
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            });

                    },

                },
                watch:{
                    discount_amount(val){
                        if (val<=this.due_amount) {
                            var a = this.due_amount;
                            var b = val
                            this.pay_amount = a - b;
                        }
                        else{
                            alert('Discount cant be greater then due amount');
                            this.discount_amount    =   0;
                        }
                    }
                },
                computed:{

                    computedGrandTotal(){
                        return (this.computeFinalAmountAfterDiscount + this.computedTaxAmount);
                    },

                    computedTaxAmount(){
                        if (this.enTax==1){
                            let subTot    =  this.computeFinalAmountAfterDiscount;
                            let totTaxPer =  0;
                            let taxAmount =  0;
                            this.invoiceTax.forEach((singleTax, index) => {
                                totTaxPer += parseInt(singleTax['tax_rate']);
                            });
                            taxAmount = (totTaxPer/100)*subTot;
                            return taxAmount;
                        }
                        else {
                            return 0;
                        }

                    },

                    computedDiscountAmount(){
                        if (this.enDis==1){
                            let subTotal  = 0;
                            this.invoiceItem.forEach((sinItem, index) => {
                                subTotal += sinItem['rate'] * sinItem['qty'];
                            });
                            if(this.disType=="amount"){
                                return this.disQty;
                            }
                            else if (this.disType=="percentage"){
                                if(this.disQty>100){
                                    alert('Percentage cant be greater then 100%');
                                    //this.disType = 'amount';
                                }
                                else {
                                    return subTotal*(this.disQty/100);
                                }
                            }
                        }
                        else {
                            return 0;
                        }
                        /*if (this.enDis==1){
                            let subTotal  = 0;
                            this.invoiceItem.forEach((sinItem, index) => {
                                if(this.disType=="amount"){
                                    if (sinItem['cus_discount']!==null) {
                                        subTotal += parseInt(sinItem['cus_discount']);
                                    }
                                }
                                else if (this.disType=="percentage"){
                                    if(this.disQty>100){
                                        alert('Percentage cant be greater then 100%');
                                    }
                                    else {
                                        subTotal += ((sinItem['cus_discount']/100)*(sinItem['rate'] * sinItem['qty']));
                                    }
                                }
                            });


                            return subTotal.toFixed(2);
                        }
                        else {
                            return 0;
                        }*/
                        /*if (this.enDis==1){
                            let subTotal  = 0;
                            let singleItemBeforeDis  = 0;
                            let itemsAfterDis  = 0;
                            this.invoiceItem.forEach((sinItem, index) => {
                                singleItemBeforeDis  =   sinItem['rate'] * sinItem['qty'];
                                if(this.disType=="amount"){
                                    //singleItemAfterDis  -=  this.disQty;
                                    itemsAfterDis   +=  this.disQty;
                                }
                                else if (this.disType=="percentage"){
                                    if(this.disQty>100){
                                        alert('Percentage cant be greater then 100%');
                                        //this.disType = 'amount';
                                    }
                                    else {
                                        //singleItemAfterDis  -=  singleItemBeforeDis*(this.disQty/100);
                                        itemsAfterDis   +=  singleItemBeforeDis*(this.disQty/100);
                                    }
                                }
                                //subTotal += itemsAfterDis;
                            });
                            return  itemsAfterDis;
                            /!*subTotal    -=  this.add_on_discount;
                            if(this.disType=="amount"){
                                return "- "+this.disQty;
                            }
                            else if (this.disType=="percentage"){
                                if(this.disQty>100){
                                    alert('Percentage cant be greater then 100%');
                                    //this.disType = 'amount';
                                }
                                else {
                                    return "- "+subTotal*(this.disQty/100);
                                }
                            }*!/
                        }
                        else {
                            return 0;
                        }*/
                    },

                    computedSpecialDiscountAmount(){
                        let subSpecialDisTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            let SumDiscount =   0;
                            // console.log(sinItem['discount']);
                            sinItem['discount'].forEach((sDis,myIndex)=>{
                                SumDiscount +=  sDis['percentage'];
                            })
                            // console.log(SumDiscount)
                            item_discount   =   0;
                            let singleItemBeforeDis  =   sinItem['rate'] * sinItem['qty'];
                            // if (this.enDis==1){
                                if(sinItem['dis_type']=="amount"){
                                    item_discount   =   sinItem['cus_discount'];
                                    singleItemBeforeDis  -=  item_discount
                                }
                                else if (sinItem['dis_type']=="percentage"){
                                    console.log(singleItemBeforeDis,sinItem['cus_discount']);
                                    item_discount   =   singleItemBeforeDis * (sinItem['cus_discount'] / 100);
                                    singleItemBeforeDis  -=   singleItemBeforeDis * item_discount
                                }
                            console.log(singleItemBeforeDis);
                            // }
                            if(SumDiscount!==0) {
                                subSpecialDisTotal += item_discount;
                                // subSpecialDisTotal += singleItemBeforeDis * (SumDiscount / 100);
                            }
                            else{
                                subSpecialDisTotal += item_discount;
                            }
                        });
                        return subSpecialDisTotal.toFixed(2);

                    },

                    computedDiscountAllItemTotal(){
                        let subTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        subTotal    -=  this.add_on_discount;
                        if (this.enDis==1){
                            if(this.disType=="amount"){
                                subTotal = subTotal-this.disQty;
                            }
                            else if (this.disType=="percentage"){
                                if(this.disQty>100){
                                    //alert('Percentage cant be greater then 100%');
                                    //this.disType = 'amount';
                                }
                                else {
                                    subTotal -= subTotal * (this.disQty / 100);
                                }
                            }
                        }
                        else {
                            //return subTotal;
                        }
                        return subTotal.toFixed(2);
                    },

                    computedAllItemTotal(){
                        let subTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        return subTotal.toFixed(2);
                    },

                    computeFinalAmountAfterDiscount(){
                        return (this.computedAllItemTotal - this.computedDiscountAmount -  this.computedSpecialDiscountAmount).toFixed(2);
                    },

                },
                mounted:function(){
                },
                created(){

                }
            });


            let values = [];
            $('.enableAllAbi').click(function () {
                console.log("bef :"+values);
                if ($(this).is(':checked')){
                    $('.checkMeAbi').prop("checked",true);
                    $('.checkMeAbi').each(function () {
                        let $this   =   $(this);
                        let myVal   =   $this.val();
                        let check   =   $.inArray(myVal, values);
                        if ($this.is(':checked')) {
                            if(check==-1) {
                                values.push($this.val());
                            }
                        }
                    });
                }
                else{
                    $('.checkMeAbi').prop("checked",false);
                    $('.checkMeAbi').each(function () {
                        let $this   =   $(this);
                        let myVal   =   $this.val();
                        let check   =   $.inArray(myVal, values);
                        if (!$this.is(':checked')) {
                            if(check!==-1) {
                                values.splice(check,1);
                            }
                        }
                    });
                }
                console.log("after :"+ values);
                ajaxFees(values)
            });


            $('.checkMeAbi').click(function () {
                console.log("bef :"+values);
                $('.checkMeAbi').each(function () {
                    let $this   =   $(this);
                    let myVal   =   $this.val();
                    let check   =   $.inArray(myVal, values);
                    if ($this.is(':checked')) {
                        if(check==-1) {
                            values.push($this.val());
                        }
                    }
                    else{
                        if(check!==-1) {
                            values.splice(check,1);
                        }
                        //console.log(check);
                    }
                });
                console.log("after :"+ values);
                ajaxFees(values);
            });

            $(".rangeInvTotal").click(function () {
                    // let values = [];
                    let invoices    =   $(this).data('bsInvoices');
                    let inv_array   =   invoices.split(',');
                    console.log('aa');
                    console.log(inv_array);
                    // values.push(inv_array);
                    $.each(inv_array,function (index,value) {

                        let check   =   $.inArray(value, values);

                        if(check==-1) {
                            values.push(value);
                        }

                        if(check!==-1) {
                            values.splice(check,1);
                        }
                        //console.log(check);


                    });
                    console.log("ab");
                    console.log("after :"+ values);
                    console.log("cd");
                    ajaxFees(inv_array);
                    // console.log($(this).data());

            });

            function ajaxFees(inv_array) {
                $('#grandTotal').text('');
                $('#btnGrandTotal').prop('hidden',true);
                console.log(inv_array);
                if (inv_array.length>0) {
                    axios({
                        method: 'get',
                        url: "{{route('retrieve-user-due-fees')}}",
                        params: {
                            values: inv_array,
                        },
                    })
                        .then(function (response) {
                            let myData  =   response.data;
                            if (myData.status=="success"){
                                if (myData.total>0) {
                                    /*if (myData.data>0){
                                        alert('Late fine is applied on this Invoice. Check above for details');
                                    }*/

                                    console.log(myData.data);
                                    console.log('aaaaaaaaaa');
                                    $('#grandTotal').text(myData.total_amount);
                                    $('#payGrandTotal').text(myData.total_amount);
                                    $('.clsPayGrandTotalAA').val(myData.total_amount);
                                    $('#mulGrandTotalAmount').val(myData.total_amount);
                                    $('#invoice_ids').val(values);
                                    $('#btnGrandTotal').prop('hidden',false);
                                    app.sub1    =   myData.total_amount;

                                    $('#InvoiceItems').empty();
                                    $.each(myData.totalInvoice,function (index,value) {
                                        $.each(value , function(index2, objItem){
                                            $.each(objItem , function(index3, Items){
                                                // console.log(Items);
                                                if(Items.fees_name){
                                                    $('#InvoiceItems').append(
                                                        '<thead>'+
                                                        '<th class="invoice" style="color: darkblue;" >'+Items.fees_name+'</th>'+
                                                        '<tr>'+
                                                        '<td>Line Item</td>'+
                                                        '<td>Rate</td>'+
                                                        '<td>Qty</td>'+
                                                        '<td>Discount</td>'+
                                                        '<td>Cus Discount</td>'+
                                                        '<td>Total</td>'+
                                                        '</tr>'+
                                                        '</thead>'
                                                    );
                                                }
                                                if(Items.item_name){
                                                    var LateFine ;
                                                    var Tot  ;
                                                    if(Items.item_name == "Late Fine"){
                                                        LateFine = "";
                                                        Tot = Items.rate * Items.qty;
                                                    }
                                                    else{
                                                        LateFine = myData.grandDiscount ;
                                                        Tot = (Items.rate * Items.qty)-myData.grandDiscount ;
                                                    }
                                                    $('#InvoiceItems').append(
                                                        '<tbody>'+

                                                        '<tr>'+
                                                        '<td>'+Items.item_name+'</td>'+
                                                        '<td>'+Items.rate+'</td>'+
                                                        '<td>'+Items.qty+'</td>'+
                                                        '<td>'+Items.discount+'</td>'+
                                                        @if('+Items.dis_type+' == "amount" )
                                                        '<td>'+Items.cus_discount+'</td>'+
                                                        @elseif('+Items.dis_type+' == "percentage")
                                                            '<td>'+Items.cus_discount+'</td>'+
                                                        @else

                                                            '<td>'+LateFine+'</td>'+
                                                        @endif
                                                        '<td>'+Tot +'</td>'+
                                                        '</tr>'+
                                                        '</tbody>'
                                                    );
                                                }


                                            })

                                        })

                                    })
                                    app.InvoiceItem    =   myData.totalInvoice;
                                }
                            }
                        })
                        .catch(function (error) {
                        });
                }
            }



            let valuesTransport = [];

            $('.enableAllAbiTransport').click(function () {
                console.log("bef :"+valuesTransport);
                if ($(this).is(':checked')){
                    $('#tblTransport .checkMeAbiTransport').prop("checked",true);
                    $('#tblTransport .checkMeAbiTransport').each(function () {
                        let $this   =   $(this);
                        let myVal   =   $this.val();
                        let check   =   $.inArray(myVal, valuesTransport);
                        if ($this.is(':checked')) {
                            if(check==-1) {
                                valuesTransport.push($this.val());
                            }
                        }
                    });
                }
                else{
                    $('#tblTransport .checkMeAbiTransport').prop("checked",false);
                    $('#tblTransport .checkMeAbiTransport').each(function () {
                        let $this   =   $(this);
                        let myVal   =   $this.val();
                        let check   =   $.inArray(myVal, valuesTransport);
                        if (!$this.is(':checked')) {
                            if(check!==-1) {
                                valuesTransport.splice(check,1);
                            }
                        }
                    });
                }
                console.log("after :"+ valuesTransport);
                ajaxTransportAmount()
            });

            $('.checkMeAbiTransport').click(function () {
                console.log("bef :"+valuesTransport);
                $('#tblTransport .checkMeAbiTransport').each(function () {
                    let $this   =   $(this);
                    let myVal   =   $this.val();
                    let check   =   $.inArray(myVal, valuesTransport);
                    if ($this.is(':checked')) {
                        if(check==-1) {
                            valuesTransport.push($this.val());
                        }
                    }
                    else{
                        if(check!==-1) {
                            valuesTransport.splice(check,1);
                        }
                        //console.log(check);
                    }
                });
                console.log("after :"+ valuesTransport);
                ajaxTransportAmount();
            });

            function ajaxTransportAmount() {
                /*$('#grandTotal').text('');
                $('#btnGrandTotal').prop('hidden',true);*/
                console.log(valuesTransport);
                /*if (valuesTransport.length>0) {
                    axios({
                        method: 'get',
                        url: "{{route('retrieve-user-due-fees')}}",
                        params: {
                            values: values,
                        },
                    })
                        .then(function (response) {
                            let myData  =   response.data;
                            if (myData.status=="success"){
                                if (myData.total>0) {
                                    $('#grandTotal').text(myData.total);
                                    $('#payGrandTotal').text(myData.total);
                                    $('#invoice_ids').val(values);
                                    $('#btnGrandTotal').prop('hidden',false);
                                }
                            }
                        })
                        .catch(function (error) {
                        });
                }*/
            }

            // $('#virtualPay').on('click',function () {
            /*$('.grandOnlinePayment').click(function () {
                let invoice_ids =   $('#invoice_ids').val();
                let grand_total =   $('#payGrandTotal').html();
                console.log(invoice_ids,grand_total);
                $.ajax({
                    type: 'GET',
                    url: "{{route('check-grand-payment')}}",
                    data: {
                        'invoice_ids'   :   invoice_ids,
                        'amount'        :   grand_total,
                        'thisURL'       :   "{{url()->full()}}",
                        'unique_id'     :   "{{$unique_id}}",
                        "_token"        :   "{{ csrf_token() }}",
                    },
                    success: function (data) {
                        //console.log( data.strAndChecksum);
                        if(data.status=="success") {
                            bdPayment.initialize({
                                "msg": data.strAndChecksum,
                                "options": {
                                    "enableChildWindowPosting": data.enableChildWindowPosting,
                                    "enablePaymentRetry": data.enablePaymentRetry,
                                    "retry_attempt_count": data.retry,
                                    //"txtPayCategory": data.txtPayCategory
                                },
                                "callbackUrl": data.callbackUrl,
                                "RU":"http://dev1.infotute.com"
                            });
                        }
                        else if(data.status=="error"){
                            alert(data.message);
                        }
                        else{
                            alert(data.message);
                        }
                    },
                    error: function (error) {

                    }
                });
            });*/


            @can('invoice-cancel')
            @if(!in_array('invoice-cancel', \Illuminate\Support\Facades\Session::get('block_permissions')))

            $('.cancelPaidInvoice').click(function () {
                var inId = $(this).attr('data-content');
                console.log(inId);
                Swal.fire({
                    title: "Do you want to unpay (cancel) this invoice?",
                    text: "You will not be able to recover this!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Yes, Unpay (cancel) !",
                    cancelButtonText: "No !",
                    closeOnConfirm: false,
                    closeOnCancel: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            method: "DELETE",
                            url: "{{route('unpay-invoice')}}",
                            dataType: "json",
                            data: {
                                invoiceId: inId,
                                "_token": "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status === "success") {
                                    console.log("success");
                                    Swal.fire("Unpaid (Cancelled)!", response.message, "success");
                                    location.reload();
                                } else if (response.status === "error") {
                                    Swal.fire("Error", response.message + " :)", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });

                    } else {
                        Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
            });

            $('.cancelPaidMultiInvoice').click(function () {
                var multiId = $(this).attr('data-content');
                console.log(multiId);
                Swal.fire({
                    title: "Do you want to unpay (cancel) this invoices?",
                    text: "You will not be able to recover this!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Yes, Unpay (cancel) !",
                    cancelButtonText: "No !",
                    closeOnConfirm: false,
                    closeOnCancel: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            method: "DELETE",
                            url: "{{route('unpay-multi-invoice')}}",
                            dataType: "json",
                            data: {
                                multiId: multiId,
                                "_token": "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response){
                                if (response.status === "success") {
                                    console.log("success");
                                    Swal.fire("Unpaid (Cancelled)!", response.message, "success");
                                    location.reload();
                                } else if (response.status === "error") {
                                    Swal.fire("Error", response.message + " :)", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });

                    } else {
                        Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
            });

            $('.deleteInvoice').click(function () {
                var inId  =  $(this).attr('data-content');
                console.log(inId);

                Swal.fire({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-invoice')}}",
                            dataType : "json",
                            data: {
                                invoiceId :  inId,
                                "_token"  :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    Swal.fire("Deleted!", "Invoice has been deleted.", "success");
                                    $('#invoice'+inId).remove();
                                }
                                else if (response.status==="fail"){
                                    Swal.fire("Error", response.message+" :)", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
            });
            @endif
                @endcan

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


        });
        @endif

    </script>
    <script>
        $(function(){
            $(".fold-table tr.view").on("click", function(){
                $(this).toggleClass("open").next(".fold").toggleClass("open");
            });
        });
    </script>
@endsection
