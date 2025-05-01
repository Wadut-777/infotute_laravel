@extends('layouts.UI.master')
@section('title')
    Invoices
@endsection
@section('custom-css')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid" style="margin-top: 59px">
            <div class="page-header">
                <h4 class="page-title">INVOICE</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Invoice</li>
                </ol>
            </div>


            <div class="card" id="invoiceDiv">
                <div class="card-header" id="newAccountModal1">
                    <div class="row">
                        <div>
                            <span style="color: black;font-size: 20px;">All Invoice(s)</span>
                        </div>
                    </div>
                </div>
                <div class="card-body" id="updateFeeBlock">
                    <div class="table-responsive">
                        <table class="table data-table table-striped table-bordered" width="100%">
                            {{--<table class="table" width="100%">--}}
                            <thead class="thead-dark">
                            <tr>
                                <td>sl</td>
                                <td>Invoice ID</td>
                                <td>Fees Name</td>
                                <td>Payer Type</td>
                                <td>Payer</td>
                                <td>Amount( ₹ )</td>
                                <td>Paid Amount( ₹ )</td>
                                <td>Invoice Date</td>
                                <td>Due Date</td>
                                <td>Status</td>
                                <td>Actions</td>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allInvoices as $index=>$singleInvoice)
                                @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) @endphp
                                @php $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id)) @endphp

                                <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                    <td>{{++$index}}</td>
                                    <td>{{$singleInvoice->invoice_id}}</td>
                                    <td>
                                        {{--{{$singleInvoice->fees_id}}--}}
                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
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
                                        <i class="fa fa-info-circle" style="color: blue;" data-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#viewInvoiceModal" ></i>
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
                                                    |
                                                    <i class="fa fa-edit" style="color: blue;" data-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#editInvoiceModal"></i> |
                                                    <i class="fa fa-check-circle" style="color: green;" data-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#invoicePaymentModal"></i> |

                                                    <i class="fa fa-trash deleteInvoice" style="color: red;" data-content="{{Hashids::encode($singleInvoice->id)}}"></i>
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
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <input type="hidden" name="invoice_id" v-model="invoiceId">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>--}}
                        @include('finance.invoice_payment_model')

                        {{--single invoice detail modal--}}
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
                                                                    {{--<span>Enable Tax </span>
                                                                    <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1" @click="enTax=1">
                                                                    <label for="taxYes">Yes</label>
                                                                    <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0" checked @click="enTax=0">
                                                                    <label for="taxNo">No</label>--}}


                                                                    {{--<div v-if="enTax==0">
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
                                                                    </div>--}}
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
                                {{--single invoice edit modal--}}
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
                                                                            {{--<input type="text" class="form-control" name="invoice_date" v-model="invoiceDetail.invoice_date" id="invoice_date" required>--}}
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
                                                                            {{--<input type="text" class="form-control" name="due_date" v-model="invoiceDetail.due_date" id="due_date" required>--}}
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
                                                                            {{--<span class="btn btn-primary" @click="newTax()">New Tax</span>--}}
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
                        return this.computedDiscountAllItemTotal + this.computedTaxAmount;
                    },

                    computedTaxAmount(){
                        if (this.enTax==1){
                            let subTot    =  this.computedDiscountAllItemTotal;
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
                            }
                        }
                        else {
                            return 0;
                        }
                    },

                    computedDiscountAllItemTotal(){
                        let subTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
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
                        return subTotal;
                    },

                    computedAllItemTotal(){
                        let subTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        return subTotal;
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

                swal({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                    },
                    function(isConfirm) {
                        if (isConfirm) {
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
                                        swal("Deleted!", "Invoice has been deleted.", "success");
                                        $('#invoice'+inId).remove();
                                    }
                                    else if (response.status==="fail"){
                                        swal("Error", response.message+" :)", "error");
                                    }
                                },
                                error: function () {
                                    swal("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            swal("Cancelled", "Your data is safe :)", "error");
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
