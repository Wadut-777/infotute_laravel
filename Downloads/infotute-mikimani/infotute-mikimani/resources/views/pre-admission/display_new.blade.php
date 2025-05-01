@extends('layouts_new.master')
@section('title')
    Pre-Admission Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/new_UI/css/mobile_verification.css')}}">
    <style>
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
          {{--  <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Form</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Pre-Admission</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>--}}
            @if($submitted)

                {{--<h1>Form Submitted Successful.</h1>--}}
                @if($form_detail->payment_last_date<>null)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box">
                                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                    <!-- Nav tabs -->
                                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                        <li class="nav-item"> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-book" aria-hidden="true"></i>Fees & Invoices</a></li>

                                        {{--<li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i>Receipt</a> </li>--}}

                                        <li class="nav-item"><a href="#navpills-3" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i>Application From</a> </li>
                                    </ul>
                                </div>

                                <div class="box-body pt-2">
                                    <!-- Tab panes -->
                                    <div class="box" id="invoiceDiv">
                                        <div class="box-header without-border pt-0" id="newAccountModal1"></div>
                                        <div id="updateFeeBlock">
                                            <div class="tab-content">
                                                <div id="navpills-1" class="tab-pane active">
                                                    <h3 class="text-center" style="color: green">Application Processing Status</h3>
                                                   {{-- <div class="table-responsive">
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
                                                                        <td>{{$singleInvoice->session_name}}</td>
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
                                                                            <span class="badge badge-pill badge-warning">{{$status}}</span>
                                                                        </td>
                                                                        <td>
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
                                                                            @endif
                                                                            @if(($tot==$paid)&&($paid>0))

                                                                                <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id)])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>--}}
                                                    <div class="container" style="width: 70%; margin-top: 5%">
                                                        <div class="row">
                                                            @foreach($allInvoices as $index=>$singleInvoice)
                                                            <div class="col-6">
                                                                <label class="text-success form-label" style="font-size: 20px">Student Name: <b>{{$preAdmissionForm['first_name']}} {{$preAdmissionForm['last_name']}}</b></label>
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="text-success form-label" style="font-size: 20px">Application No: <b>{{$admissionNo->pre_admission_no}}</b></label>
                                                            </div>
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
                                                           {{-- <div class="col-2">
                                                                <a class="btn btn-primary btn-sm" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal">view</a>
                                                            </div>--}}
                                                                <div class="col-6">
                                                                    <label class="form-label" style="font-size: 20px">Payable Amount: {{$singleInvoice->items_total}}</label>

                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label" style="font-size: 20px">Paid: {{ $paid }}</label>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label" style="font-size: 20px">Invoice Date: {{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</label>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label" style="font-size: 20px">Due Date: {{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</label>
                                                                </div>
                                                                <div class="col-12">
                                                                    <span class="badge badge-pill badge-warning">Status: {{$status}}</span>
                                                                </div>
                                                                <div class="text center col-12">
                                                                    @php $check =   false; @endphp
                                                                    @if(($tot<>$paid))
                                                                        @php $check =   true; @endphp
                                                                    @endif
                                                                    @if(($tot==$paid)&&($paid==0))
                                                                        @php $check =   true; @endphp
                                                                    @endif
                                                                    @if($check)

                                                                        <a class="btn" style="background-color: green; color: white" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal">Pay</a>&nbsp;
                                                                    @endif
                                                                    @if(($tot==$paid)&&($paid>0))

                                                                        <a class="btn" style="color: white; background-color: green" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}">Download</a>&nbsp;
                                                                        <a class="btn" style="background-color: darkred; color: white" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id)])}}" target="_blank"></a>&nbsp;
                                                                    @endif
                                                                </div>
                                                        </div>
                                                        @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                               {{-- <div id="navpills-2" class="tab-pane">
                                                    <h3>Receipt</h3>
                                                    <div class="table-responsive">
                                                        <table class="table data-table table-striped table-bordered" style="width:100%">
                                                            <thead class="bg-secondary" style="text-align: center">
                                                            <tr>
                                                                <td>sl</td>
                                                                <td>Invoice ID / Receipt ID</td>
                                                                <td>Fees Name</td>
                                                                <td>Amount( ₹ )</td>
                                                                <td>Paid Amount( ₹ )</td>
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
                                                                            <td>{{$singleInvoice->session_name}}</td>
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
                                                                            <td>
                                                                                @php $details   =  \App\Services\MyHelper::displayInvoicePaymentDetails($singleInvoice->id);
                                                                                @endphp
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
                                                                                @if($check)
                                                                                    <a class="tooltip-toggle" data-tooltip="Payment Detail"><i class="glyphicon glyphicon-ok-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i></a>&nbsp;
                                                                                @endif
                                                                                @if(($tot==$paid)&&($paid>0))

                                                                                    <a class="tooltip-toggle" data-tooltip="Download" href="{{route("download-invoice",[Hashids::encode($singleInvoice->id)])}}"><i class="glyphicon glyphicon-download" style="color: green;"></i></a>&nbsp;
                                                                                    <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-invoice",[Hashids::encode($singleInvoice->id)])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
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
                                                                    <td>{{$singleInvoice->session_name}}</td>
                                                                    <td>{{$sinMulti->transaction_id}}</td>
                                                                    <td>
                                                                        @foreach($sinMulti->fees_detail as $sinFee)
                                                                            <span  style="display: block">{{$sinFee}}</span>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>{{$sinMulti->total}}</td>
                                                                    <td>{{$sinMulti->paid}}</td>
                                                                    <td>{{$sinMulti->payment_date}}</td>
                                                                    <td>
                                                                        <span class="badge badge-pill badge-success">{{$status}}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if($status=="Paid")
                                                                            <a class="tooltip-toggle" data-tooltip="Print" href="{{route("print-multi-invoice",[Hashids::encode($sinMulti->id)])}}" target="_blank"><i class="glyphicon glyphicon-print" style="color: dodgerblue;"></i></a>&nbsp;
                                                                            @role('super_admin')

                                                                            <a class="tooltip-toggle" data-tooltip="Cancel"><i class="glyphicon glyphicon-remove cancelPaidMultiInvoice" style="color: #FF0000" aria-hidden="true" data-content="{{$sinMulti->id}}"></i></a>
                                                                            @endrole
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>--}}
                                                <div id="navpills-3" class="tab-pane">
                                                    <div class="box">
                                                        <div class="box-header">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <span class="">Applicant Details</span>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <span>Application No : <span style="font-weight: bold">{{$preAdmNo->pre_admission_no}}</span></span>
                                                                </div>
                                                                @php $write    =   false; @endphp
                                                                @can('pre-admission-details-write')
                                                                    @if(!in_array('pre-admission-details-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        @php $write    =   true; @endphp
                                                                    @else
                                                                        @php $write    =   false; @endphp
                                                                    @endif
                                                                @else
                                                                    @php $write    =   false; @endphp
                                                                @endcan
                                                                @if($write)
                                                                    <div class="col-md-4">
                                                                        <div class="box-controls pull-right">
                                                                            <label class="switch switch-border switch-success mt-2 p-1">
                                                                                <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                                                                <span class="switch-indicator"></span>
                                                                                <span class="switch-description"></span>
                                                                            </label>
                                                                            <span class="margin-adjustment me-1">Edit Data</span>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-4">
                            <span>
                                <b>Course(s) Applied : </b>
                                @foreach($myAdm as $adm)
                                    <span class="badge badge-pill badge-secondary">{{$adm}}</span>
                                @endforeach
                            </span>
                                                                </div>
                                                                <div class="col-md-4">
                            <span>Enrolled:
                                @if($preAdmNo->section_id<>null)
                                    @foreach($acaSections as $sinSec)
                                        @if($sinSec->secId==$preAdmNo->section_id)
                                            <span style="font-weight: bold">{{$sinSec->secName}}[ {{$sinSec->acaCode}} ]</span>
                                        @endif
                                    @endforeach
                                @endif</span>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <span>Points Secured : <span style="font-weight: bold">{{$preAdmNo->points_secured}}</span></span>
                                                                </div>
                                                            </div>
                                                            <div class="row">


                                                                @include('dynamic_fields.dynamic_field_data_display')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span id="btnGrandTotal" hidden class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#invoiceGrandPaymentModal">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="grandTotal"></span>)</span>
                                                    <div class="modal fade" id="invoiceGrandPaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <form action="{{route("grand-invoice-payment")}}" method="post">
                                                                    @csrf
                                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary" style="">
                                                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Payment</h5>
                                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label" for="">Due Amount</label>
                                                                            <span class="form-control">Rs. <span id="payGrandTotal"></span></span>
                                                                        </div>
                                                                        @include('finance.payment_modal_open')

                                                                    </div>
                                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="return confirm('Do you want to pay?');">Pay</button>
                                                                            <span id="virtualPay" class="btn btn-primary" onclick="onlinePay()" v-if="payment_type=='virtual'">Pay Online</span>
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
                                                @include('finance.invoice_payment_model_open')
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
                                                                                            @{{ sinItem['cus_discount']}}
                                                                                        </td>
                                                                                        <td>
                                                                                        <span v-if="disType=='amount'">
                                                                                            @{{ sinItem['rate'] * sinItem['qty'] - sinItem['cus_discount'] }}
                                                                                        </span>
                                                                                            <span v-else-if="disType=='percentage'">
                                                                                            @{{ (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_discount']/100)*(sinItem['rate'] * sinItem['qty']))  }}
                                                                                        </span>
                                                                                            <span v-else>@{{ sinItem['rate'] * sinItem['qty'] }}</span>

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

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                @include("pre-admission.display_contents_new")
            @endif
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/new_UI/js/academic_header.js')}}"></script>
    <script  src="{{ URL::asset('/new_UI/js/mobile_verification.js')}}"></script>
    @php
        $atom =   \App\Services\AtomPayment::atomDetailsNew();
    @endphp
    <script src="{{$atom->cdn}}"></script>
    <script>
        $(function(){
            let sl =   2;
            $('#btnNewExtra').click(function () {
                $('#tableExtra').append(
                '<tr id="extraTr'+sl+'">'+
                    '<td><span style="color: #FF0000">*</span></td>'+
                    '<td>'+
                        '<input type="text" name="extra[name][]" value="" class="form-control" required>'+
                    '</td>'+
                    '<td>'+
                        '<textarea name="extra[description][]" id="" class="form-control" cols="30" rows="2" required></textarea>'+
                    '<td>'+
                        '<div class="custom-file">'+
                            '<input type="file" class="form-control" name="extra[attachment][]" required>'+
                        '</div>'+
                    '</td>'+
                    '<td>' +
                        '<i class="fa fa-trash-o deleteExtra" style="color: #FF0000" data-extra="'+sl+'"></i>'+
                    '</td>'+
                    '</tr>'
                );
                sl++;
            });

            $('#tableExtra').on('click','.deleteExtra', function () {
                if (confirm('do you want to remove')){
                    let extraSl =   $(this).data('extra');
                    $("#extraTr"+extraSl).remove();
                }
            });


            $('.payment_method').on('change', function (){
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
                        $('#payment_method').val(response.data)
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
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
                        invoiceTax      :   [],
                        invoiceId       :   '',

                        allInvoices       :   [],

                        payment_type  :   'virtual',
                        due_amount    :   0,
                        discount_amount:    0,
                        pay_amount    :   0,
                        pay_amount_partial    :   0,

                        financeFees   :   '',
                        fees_type     :   '',
                        current_date  : '{{$current_data}}',

                        payment_method: "cash",
                        account_name    :   "{{$account_id_selected}}",
                        add_on_discount :   0,
                        add_on_discount_per :   0,
                        invoice_invoice_tax_tot :   0,

                    }
                },

                methods:{

                    pay(){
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
                                        console.log(data.result);
                                        $(".modal").on("hide.bs.modal", function () {
                                            $(".modal-backdrop").hide();
                                        });
                                        $('#invoicePaymentModal').modal('hide');
                                        console.log(data.result);
                                        // window.open(data.result, "_self");
                                        let atom = new AtomPaynetz(data.result, 'uat');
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
                        axios({
                            method   : 'get',
                            url      : '{{route('get-invoice-payment-detail')}}',
                            params   : {
                                invoiceId  :  invId,
                            },
                        })
                            .then(function (response) {
                                app.financeFees     =   response.data.financeFees;
                                app.fees_type       =   response.data.fees_type;
                                app.due_amount   =   response.data.due_amount;
                                app.discount_amount =   0;
                                if(app.financeFees.partial_payment==0) {
                                    app.pay_amount = response.data.due_amount;
                                }
                                else if(app.financeFees.partial_payment==1){
                                    app.pay_amount_partial = response.data.due_amount;
                                }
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
                                    app.disQty    =   '';
                                    app.disType   =   '';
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

                    onChangePaymentMethod(event) {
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
                                    app.account_name    =   response.data.data;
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
                                if(this.disType=="amount"){
                                    subTotal += parseInt(sinItem['cus_discount']);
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
                        }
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
                            console.log(sinItem['discount']);
                            sinItem['discount'].forEach((sDis,myIndex)=>{
                                SumDiscount +=  sDis['percentage'];
                            })
                            console.log(SumDiscount)
                            let singleItemBeforeDis  =   sinItem['rate'] * sinItem['qty'];
                            if (this.enDis==1){
                                if(this.disType=="amount"){
                                    singleItemBeforeDis  -=   this.disQty;
                                }
                                else if (this.disType=="percentage"){
                                    singleItemBeforeDis  -=   singleItemBeforeDis * (this.disQty / 100);
                                }
                            }
                            subSpecialDisTotal   +=  singleItemBeforeDis*(SumDiscount/100);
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
                ajaxFees()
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
                ajaxFees();
            });

            function ajaxFees() {
                $('#grandTotal').text('');
                $('#btnGrandTotal').prop('hidden',true);
                console.log(values);
                if (values.length>0) {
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
                }
            }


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
    <script>

        function changeSelectBoxOptions(xx,dfid){
            if($(xx).val()!=""){
                console.log($(xx).val());
                console.log(dfid);
                var url = "{{route('change-select-box-option')}}";
                $.post(url,{
                        dynamicFieldID  :   dfid,
                        fieldOption     :   $(xx).val(),
                        preAdmissionID  :   '{{$preAdmNo->id}}',
                        _token          :   "{{csrf_token()}}"
                    },
                    function (data) {
                    });
            }
        }

        function changeCheckBoxOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-check-box-option')}}";
            $.post(url,{
                    dynamicFieldID   :  dfid,
                    fieldOption      :  $(xx).val(),
                    preAdmissionID   :  '{{$preAdmNo->id}}',
                    _token           :  "{{csrf_token()}}"
                },
                function (data) {
                });
        }

        function changeRadioOptions(xx,dfid){
            console.log($(xx).val());
            console.log(dfid);
            var url = "{{route('change-radio-option')}}";
            $.post(url,{
                    dynamicFieldID   :  dfid,
                    fieldOption      :  $(xx).val(),
                    preAdmissionID   :  '{{$preAdmNo->id}}',
                    _token           :  "{{csrf_token()}}"
                },
                function (data) {
                    //alert('done')
                    if(data.status==="success"){

                    }
                    else if(data.status==="Error-After-Enrol"){
                        alert("Status cant be change once Enrol.")
                    }
                });
        }

        function fieldOnClickFunction(xx) {
            //console.log({{$preAdmNo->id}});
            //console.log($(xx).data('group-id'))
            //$(xx).addClass('field-disabled')
        }

        function fieldOnBlurFunction(xx) {
            console.log($(xx).val())
            var fieldValue  =   $(xx).val();
            var fieldID     =   $(xx).data('group-id')
            /*$(xx).addClass('field-disabled')*/
            $.ajax({
                method    :  "PUT",
                url       :  "{{route('field-value-update')}}",
                dataType  :  "json",
                data: {
                    pre_admission_id   :    "{{$preAdmNo->id}}",
                    field_id           :    fieldID,
                    field_value        :    fieldValue,
                    "_token"           :    "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("successfully");
                    //console.log(response);

                    jQuery.each(response.errors, function(key, value){
                        console.log(value);
                        $('#errorMessage').html('');
                        $('#errorMessage').html(value);
                        $('#errorMessageDiv').fadeIn();
                        $('#errorMessageDiv').fadeOut(3000);
                    });
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        $(function () {

            $('.check').click(function () {
                console.log($(this).text());
                var admissionStatus =   $(this).text();

                var url = "{{route('change-application-status',$preAdmNo->id)}}";
                $.post(url, {
                    status  :  admissionStatus,
                    _token  :  "{{csrf_token()}}"
                }, function (data) {
                    if (data.status === "success") {
                        alert('Status Changed to ' + admissionStatus);
                        $('.check').removeClass("red");
                        //$(this).addClass("red");
                        if (admissionStatus==="Admission Offered"){
                            console.log('Admission Offered');
                            $('.enrollYes').attr('hidden',false);
                            $('.enrollNo').attr('hidden',true);
                            $('.adm').addClass('red');
                        }
                        else {
                            if (admissionStatus==="Pending"){
                                console.log('Pending');
                                $('.pen').addClass('red');
                            }
                            else if(admissionStatus==="Accepted"){
                                console.log('Accepted');
                                $('.acc').addClass('red');
                            }
                            /*else if(admissionStatus==="Enrol"){
                                console.log('Enrol');
                                $('.enr').addClass('red');
                            }*/
                            $('.enrollYes').attr('hidden',true);
                            $('.enrollNo').attr('hidden',false);
                        }
                    }
                    else if (data.status === "error") {
                        alert("Status cant be Directly change to Admission Offered.")
                    }
                    else if (data.status === "Error-After-Enrol") {
                        alert("Status cant be change once Enrol.")
                    }
                    else if (data.status === "Error-direct-Enrol") {
                        alert("Status cant be Directly change to Enrol.")
                    }
                    else if(data.status==="fail"){
                        alert(data.message)
                    }
                    else{
                        console.log('else')
                    }
                });
            });

            $('#saveAsStudent').click(function () {
                //console.log($("#section").val());
                if($("#section").val()!==""){
                    var url = "{{route('change-application-status',$preAdmNo->id)}}";
                    $.post(url,{
                            status      :   "Enrol",
                            section_id  :   $("#section").val(),
                            _token      :   "{{csrf_token()}}"},
                        function (data){
                            //alert('done')
                            if(data.status==="success"){
                                alert('Status Change to Enrol');
                                location.reload();
                                $('.check').removeClass("red");
                                console.log('Enrol');
                                $('.enr').addClass('red');
                                $('.enrollYes').attr('hidden',true);
                                $('.enrollNo').attr('hidden',false);
                            }
                            else if(data.status==="error"){
                                alert("Status cant be Directly change to Enol.")
                            }
                            else{
                                alert(data.message);
                            }
                        });
                }
            });



        });

    </script>
@endsection
