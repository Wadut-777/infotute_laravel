@extends('layouts_new.master')
@section('title')
    Invoices
@endsection
@section('custom-css')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">INVOICE</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("get-fees")}}">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Invoice</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box" id="invoiceDiv">
                <div class="box-header box bb-2 border-warning" id="newAccountModal1">
                    <div class="row">
                        <span style="color: black;font-size: 20px;">All Invoice(s)</span>
                    </div>
                    <a type="button" class="btn btn-primary btn-sm" href="{{route('fees-invoice-export',[$fees_id])}}">Export Fees</a>
                </div>
                <div class="col-4">
                    <form method="POST" enctype="multipart/form-data" action="{{route('fees-invoice-import',[$fees_id])}}">
                        @csrf
                        <input type="file" name="file" class="form-control">
                        <button type="submit" class="btn btn-success btn-sm" style="float: right; margin-top: 1%">submit</button>
                    </form>
                    <a href="{{route('fees-invoice-sample',[$fees_id])}}" style="font-weight: bold">sample_invoice</a>
                </div>
                <div class="box-body" id="updateFeeBlock">
                    <div class="table-responsive">
                        <table class="table data-table table-bordered">
                            {{--<table class="table" width="100%">--}}
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th>sl</th>
                                <th>Invoice ID</th>
                                <th>Fees Name</th>
                                <th>Payer Type</th>
                                <th>Payer</th>
                                <th>Unique id</th>
                                <th>Class</th>
                                <th>Amount( ₹ )</th>
                                <th>Paid Amount( ₹ )</th>
                                <th>Invoice Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @foreach($allInvoices as $index=>$singleInvoice)
                                @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) @endphp
                                @php $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id)) @endphp

                                <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                    <td>{{++$index}}</td>
                                    <td>{{$singleInvoice->invoice_id}}</td>
                                    <td>
                                        @if($singleInvoice->fees_name<>null)
                                            {{$singleInvoice->fees_name}}
                                        @else
                                            {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                        @endif
                                        {{--{{$singleInvoice->fees_id}}--}}
{{--                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}--}}
                                    </td>
                                    <td>
                                        @php $type =  $singleInvoice->type;   @endphp
                                        {{$type}}
                                    </td>
                                    <td>
                                        {{--@if($type=="student")
                                            @php $type_name =  "students";   @endphp
                                        @elseif($type=="teacher")
                                            @php $type_name =  "teachers";   @endphp
                                        @elseif($type=="parent")
                                            @php $type_name =  "parents";   @endphp
                                        @elseif($type=="staff")
                                            @php $type_name =  "staffs";   @endphp
                                        @elseif($type=="pre-admission")
                                            @php $type_name =  "pre-admissions";   @endphp
                                        @endif--}}

                                        {{ \App\Services\MyHelper::getUserDetail($type,$singleInvoice->type_id) }}</td>
                                    @php
                                        $Student = \App\Services\MyHelper::singleUserDetail($singleInvoice->type_id, $type);
                                    @endphp
                                    <td>
                                        {{ $Student['id_no'] }}
                                    </td>
                                    <td>
                                        {{ $Student['class_section'] }}
                                    </td>
                                    <td>
                                        {{ $tot }}
                                    </td>
                                    <td>
                                        {{ $paid }}
                                    </td>
                                    <td>{{$singleInvoice->invoice_date}}</td>
                                    <td>{{$singleInvoice->due_date}}</td>
                                    <td>
                                        @if($tot==$paid)
                                            @if($paid>0)
                                                <span>Paid</span>
                                            @else
                                                <span>Unpaid</span>
                                            @endif
                                        @elseif(($tot>$paid)&&($paid<>0))
                                            <span>Partially Paid</span>
                                        @else
                                            <span>Unpaid</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>&nbsp;
                                        @can('finance-write')
                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                @php $check =   false; @endphp
                                                @if(($tot<>$paid))
                                                    @php $check =   true; @endphp
                                                @endif
                                                @if(($tot==$paid)&&($paid==0))
                                                    @php $check =   true; @endphp
                                                @endif
                                                @if($check)
                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editInvoiceModal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')"><i class=" ti-pencil" style="color: #bd22bd"></i></a>&nbsp;

                                                    <a class="tooltip-toggle" data-tooltip="Payment" data-bs-toggle="modal" data-bs-target="#invoicePaymentModal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')"><i class="glyphicon glyphicon-ok-circle" style="color:blue"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="deleteInvoice glyphicon glyphicon-trash" data-content="{{Hashids::encode($singleInvoice->id)}}" style="color:red"></i></a>

                                                @endif
                                            @endif
                                        @endcan

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                        {{--invoice payment modal--}}
                        {{--<div class="modal fade" id="invoicePaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <form action="{{route("invoice-payment")}}" method="post">
                                        @csrf
                                        <div class="modal-header" style="background-color: #4dd0e1">
                                            <h5 class="modal-title" id="exampleModalLabel">Payment</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="">Due Amount</label>
                                                <span class="form-control">Rs. @{{ due_amount }}</span>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Payment Amount</label>
                                                <input type="text" v-if="financeFees.partial_payment==1" name="paid_amount" class="form-control" v-model="pay_amount" required @keypress="isNumber($event)">
                                                <input type="text" v-if="financeFees.partial_payment==0" name="paid_amount" class="form-control" readonly v-model="pay_amount" required @keypress="isNumber($event)">
                                                <small v-if="financeFees.partial_payment==0" style="color: red">Partial Payment Unavailable</small>

                                                --}}{{--@if($financeFees->partial_payment==1)
                                                    <input type="text" v-if="financeFees.partial_payment==1" name="paid_amount" class="form-control" v-model="due_amount" required @keypress="isNumber($event)">
                                                @else
                                                    <input type="text" v-else name="paid_amount" class="form-control" readonly v-model="pay_amount" required @keypress="isNumber($event)">
                                                    <small style="color: red">Partial Payment Unavailable</small>
                                                @endif--}}{{--
                                            </div>
                                            <div class="form-group">
                                                <label for="">Payment Type</label>
                                                <input type="radio" name="pay_type" id="pay_manual" value="manual" v-model="payment_type"><label for="pay_manual">Manual</label>
                                                <input type="radio" name="pay_type" id="pay_virtual" value="virtual" v-model="payment_type"><label for="pay_virtual">Virtual</label>
                                            </div>
                                            <div v-if="payment_type=='manual'">
                                                <div class="form-group">
                                                    <label for="">Payment Method</label>
                                                    <select name="payment_method" id="" class="form-control">
                                                        <option value="cash" selected>Cash</option>
                                                        <option value="cheque">Cheque</option>
                                                        <option value="credit_card">Credit Card</option>
                                                        <option value="debit_card">Debit Card</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Transction Id/Reference Id</label>
                                                    <input type="text" name="transaction_id" class="form-control" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Paid Date</label>
                                                    <vuejs-datepicker name="payment_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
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
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'">Pay</button>
                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                            <input type="hidden" name="invoice_id" v-model="invoiceId">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>--}}
                        @include('finance.invoice_payment_model')

                        {{--single invoice detail modal--}}
                        <div id="viewModal">
                            <div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" style="max-width: 90% !important;" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Invoice</h5>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;"></button>

                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="fees_name" class="text-success col-form-label">Fees Name:</label>
                                                                <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="invoice_date" class="text-success col-form-label">Invoice Date:</label>
                                                                <label for="" class="form-control">@{{ invoiceDetail.invoice_date }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="fees_type" class="text-success col-form-label">Fees Type:</label>
                                                                <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="due_date" class="text-success col-form-label">Due Date:</label>
                                                                <label for="" class="form-control">@{{ invoiceDetail.due_date }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="fees_description" class="text-success col-form-label">Description:</label>
                                                                <label for="" class="form-control">@{{ financeFees.description}}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="table-responsive">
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
                                                        {{--<table class="table table-bordered table-hover nowrap margin-top-10 w-p100" >
                                                            <thead class="bg-secondary" style="text-align: center">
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
                                                        </table>--}}
                                                        <hr>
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

                                                                        <label for="">aaSC/ST : </label>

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
                                                                            <label class="badge badge-pill badge-success-light" >aa50%</label>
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



                                                        {{--<div align="right">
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
                                                        </div>--}}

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
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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
                                    <div class="modal fade" id="editInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
                                        <div class="modal-dialog modal-xl" style="max-width: 90% !important;" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Edit Invoice</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                                                            <label for="fees_name" class="text-success col-form-label">Fees Name:</label>
                                                                            <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="invoice_date" class="text-success col-form-label">Invoice Date:</label>
                                                                            {{--<input type="text" class="form-control" name="invoice_date" v-model="invoiceDetail.invoice_date" id="invoice_date" required>--}}
                                                                            <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" v-model="invoiceDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="fees_type" class="text-success col-form-label">Fees Type:</label>
                                                                            <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="due_date" class="text-success col-form-label">Due Date:</label>
                                                                            {{--<input type="text" class="form-control" name="due_date" v-model="invoiceDetail.due_date" id="due_date" required>--}}
                                                                            <vuejs-datepicker name="due_date" format="yyyy-MM-dd" v-model="invoiceDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="fees_description" class="text-success col-form-label">Description:</label>
                                                                            <label for="fees_description" class="form-control">@{{ financeFees.description}}</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="table-responsive" >
                                                                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" >
                                                                        <thead class="bg-secondary" style="text-align: center">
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
                                                                            <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 60%;" required class="form-control"></td>
                                                                            <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 60%;" required class="form-control"></td>
                                                                            <td>
                                                                    <span>
                                                                        @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                    </span>
                                                                            </td>
                                                                            <td>
                                                                                <i class="glyphicon glyphicon-trash" v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                            </td>
                                                                        </tr>


                                                                        </tbody>
                                                                    </table>
                                                                    <div align="right">
                                                                        <button type="button" class="btn btn-primary btn-xs" @click="newLineItem()">
                                                                            + Add Line Item
                                                                        </button>
                                                                    </div>
                                                                    <hr>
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
                                                                                    <label for="">aaSC/ST</label>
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

                                                                    {{--<div align="right">
                                                                        Sub Total :
                                                                        <span>
                                                                @{{ computedAllItemTotal }}
                                                            </span>
                                                                    </div>
                                                                    <div align="right">
                                                                        <div v-if="enTax==1">
                                                                            Tax : @{{ computedTaxAmount }}
                                                                        </div>
                                                                    </div>
                                                                    <div align="right">
                                                                        <div v-if="enDis==1">
                                                                        <div>
                                                                            After Discount : @{{ computedDiscountAllItemTotal }}
                                                                        </div>
                                                                        <div>
                                                                            Discount Amount : @{{ computedDiscountAmount }}
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                    <div align="right">
                                                                        Grand Total : @{{ computedGrandTotal }}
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
                                                                                    <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 50%;" required class="form-control">
                                                                                </td>
                                                                                <td>
                                                                                    <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <div align="right">
                                                                            <button type="button" class="btn btn-primary " @click="newTax()">
                                                                                + Add New Tax
                                                                            </button>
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
                                                        <button type="submit" class="btn btn-primary" @click="submitFees">Update</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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
@endsection
@section('custom-script')
    <script src="https://pgi.billdesk.com/payments-checkout-widget/src/app.bundle.js"></script>
    <script>

        $(function () {

            /*function pay() {
                $.ajax({
                    type: 'GET',
                    url: "{{route('check-payment')}}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function (data) {
                        bdPayment.initialize({
                            "msg": "merchant_id|order_id|NA|100.00|NA|NA|NA|INR|NA|R|securityId|NA|NA|F|john@doe1.com|mobile_no|NA|NA|NA|NA|NA|NA"+data,
                            "options": {
                                "enableChildWindowPosting": true,
                                "enablePaymentRetry": true,
                                "retry_attempt_count": 2,
                                "txtPayCategory": "NETBANKING"
                            },
                            "callbackUrl": "http://domain.com/payment_response"
                        });
                    },
                    error: function (error) {

                    }
                });
            }*/

            let app = new Vue({
                el  :   '#invoiceDiv',
                // vuetify: new Vuetify(),
                components: {
                    vuejsDatepicker
                },
                data(){
                    return{
                        /*allLineItem  :  [{
                            'name'     :  "",
                            'des'      :  "",
                            'rate'     :  0,
                            'qty'      :  0,
                        }],*/
                        itemTotal    :  0,
                        subTotal     :  0,
                        disLabel:'',
                        disQty       :  0,
                        disType      :  'amount',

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

                        payment_type  :   'manual',
                        due_amount    :   0,
                        pay_amount    :   0,
                        pay_amount_partial    :   0,

                        financeFees   :   '',
                        fees_type     :   '',
                        current_date  : '{{$current_data}}',
                        discount_amount:    0,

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
                                    'amount'        :   this.pay_amount,
                                    'thisURL'       :   "{{url()->full()}}",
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
                                            "callbackUrl": data.callbackUrl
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
                                app.invoiceItem     =   response.data.invoiceItem;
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

            @can('finance-write')
            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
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
                    /* Read more about isConfirmed, isDenied below */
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
                                swal("Error", "Error in deleting :)", "error");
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
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                        dom: '<B>lfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            }
            catch (err){
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }


        });
    </script>
@endsection
