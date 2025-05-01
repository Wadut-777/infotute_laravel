@extends('layouts.UI.master')
@section('title')
    Collect Fees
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
            <div class="page-header">
                <h4 class="page-title">Collect Fees</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fees Collect</li>
                </ol>
            </div>

            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{route('retrieve-user-payments')}}" method="get">
                                <div class="form-group">
                                    <label for="">Unique Id</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-primary">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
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
                        </div>
                    </div>
                </div>
            </div>
            @if($show)
                <div class="row">
                    <div class="col-md-12">
                        <div class="card" id="invoiceDiv">
                            <div class="card-header" id="newAccountModal1">
                                <div class="row">
                                    <div>
                                        <h3>Fees & Invoices</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" id="updateFeeBlock">
                                <div class="table-responsive">
                                    <table class="table data-table table-striped table-bordered" style="width:100%">
                                        <thead class="thead-dark">
                                        <tr>
                                            <td>sl</td>
                                            <td><label for="enableAllAbi"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"> Select All</label></td>
                                            <td>Invoice ID</td>
                                            <td>Fees Name</td>
                                            <td>Amount( ₹ )</td>
                                            <td>Paid Amount( ₹ )</td>
                                            <td>Invoice Date</td>
                                            <td>Due Date</td>
                                            <td>Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        </thead>
                                        <tbody>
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
                                                            <input type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">
                                                        @endif
                                                    </td>
                                                    <td>{{$singleInvoice->invoice_id}}</td>
                                                    <td>
                                                        {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                    </td>
                                                    <td>
                                                        {{ $tot }}
                                                    </td>
                                                    <td>
                                                        {{ $paid }}
                                                    </td>
                                                    <td>{{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}</td>
                                                    <td>{{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}</td>
                                                    <td>
                                                        <span class="badge badge-pill badge-info">{{$status}}</span>
                                                    </td>
                                                    <td>
                                                        <i class="fa fa-info-circle" style="color: blue;" data-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#viewInvoiceModal"></i>
                                                        @php $check =   false; @endphp
                                                        @if(($tot<>$paid))
                                                            @php $check =   true; @endphp
                                                        @endif
                                                        @if(($tot==$paid)&&($paid==0))
                                                            @php $check =   true; @endphp
                                                        @endif
                                                        @if($check)
                                                            |
                                                            <i class="fa fa-check-circle" style="color: green;" data-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#invoicePaymentModal"></i>
                                                            |
                                                            <i class="fa fa-edit" style="color: blue;" data-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#editInvoiceModal"></i>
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

                                    {{--invoice payment modal--}}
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
                                                                            <td>Discount</td>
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
                                                                            </td>
                                                                            <td>
                                                                                <span v-for="(sinDis,index) in sinItem['discount']">
                                                                                    @{{ sinDis['name'] }} [@{{ sinDis['percentage'] }}%]
                                                                                </span>
                                                                            </td>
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
                                <div>
                                    <span id="btnGrandTotal" hidden class="btn btn-primary" data-toggle="modal" data-target="#invoiceGrandPaymentModal">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="grandTotal"></span>)</span>
                                    <div class="modal fade" id="invoiceGrandPaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <form action="{{route("grand-invoice-payment")}}" method="post">
                                                    @csrf
                                                    <div class="modal-header" style="">
                                                        <h5 class="modal-title" id="exampleModalLabel">Payment</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label for="">Due Amount</label>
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
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="return confirm('Do you want to pay?');">Pay</button>
{{--                                                        <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'" onclick="this.disabled=true; return confirm('Do you want to pay?');">Pay</button>--}}
{{--                                                        <span id="virtualPay" class="btn btn-primary grandOnlinePayment">Pay Online</span>--}}
                                                        <span id="virtualPay" class="btn btn-primary" onclick="onlinePay()" v-if="payment_type=='virtual'">Pay Online</span>
{{--                                                        <span id="virtualPay" class="btn btn-primary grandOnlinePayment" v-if="payment_type=='virtual'">Pay Online</span>--}}
                                                        <button type="button" class="btn btn-default grandOnlinePayment" data-dismiss="modal">Close</button>
                                                        <input type="hidden" id="invoice_ids" name="invoice_ids" value="">
                                                        <input type="hidden" id="unique_id" name="unique_id" value="{{$unique_id}}">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
{{--                                paid invoices--}}
                                <div class="table-responsive">
                                    <table class="table data-table table-striped table-bordered" style="width:100%">
                                        <thead class="thead-dark">
                                        <tr>
                                            <td>sl</td>
{{--                                            <td><label for="enableAllAbi"><input type="checkbox" id="enableAllAbi" class="enableAllAbi"> Select All</label></td>--}}
                                            <td>Invoice ID / Receipt ID</td>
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
                                        <tbody>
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
                                                        {{--                                                    <td>--}}
                                                        {{--                                                        @if($tot<>$paid)--}}
                                                        {{--                                                            <input type="checkbox" class="checkMeAbi" name="invoices[]" value="{{Hashids::encode($singleInvoice->id)}}">--}}
                                                        {{--                                                        @endif--}}
                                                        {{--                                                    </td>--}}
                                                        <td>{{$singleInvoice->invoice_id}}</td>
                                                        <td>
                                                            <span class="badge" style="display: block">{{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}</span>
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
                                                            @php $details   =  \App\Services\MyHelper::displayInvoicePaymentDetails($singleInvoice->id);
                                                            @endphp
                                                            <span>{{\Carbon\Carbon::parse($details->payment_date)->format('d-m-Y h:i:s')}}</span>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-pill badge-success">{{$status}}</span>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-info-circle" style="color: blue;" data-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#viewInvoiceModal"></i>
                                                            @php $check =   false; @endphp
                                                            @if(($tot<>$paid))
                                                                @php $check =   true; @endphp
                                                            @endif
                                                            @if(($tot==$paid)&&($paid==0))
                                                                @php $check =   true; @endphp
                                                            @endif
                                                            @if($check)
                                                                |
                                                                <i class="fa fa-check-circle" style="color: green;" data-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#invoicePaymentModal"></i>
                                                                |
                                                                <i class="fa fa-edit" style="color: blue;" data-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-target="#editInvoiceModal"></i>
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
                                                        <span class="badge" style="display: block">{{$sinFee}}</span>
                                                    @endforeach
                                                </td>
                                                <td>{{$sinMulti->total}}</td>
                                                <td>{{$sinMulti->paid}}</td>
                                                <td>{{$sinMulti->payment_date}}</td>
{{--                                                <td>{{\Carbon\Carbon::parse($sinMulti->created_at)->format('d-m-Y H:i:s')}}</td>--}}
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
                                {{--<h1>Multi Invoice</h1>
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
                                </div>--}}
                            </div>
                        </div>
                        <div class="row" id="hostelTransportDiv">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Hostel Fees</h3>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-striped table-bordered datatable data-table" style="width: 100%">
                                            <thead>
                                            <tr>
                                                <th><b>Sl.No</b></th>
                                                <th><b>Hostel Name (Room Number)</b></th>
                                                {{--<th><b>Room Number</b></th>
                                                <th><b>Room Type</b></th>--}}
                                                <th><b>Joined On</b></th>
                                                <th><b>Vacated On</b></th>
                                                <th><b>Sub Total</b></th>
                                                <th><b>Paid</b></th>
                                                <th><b>Balance</b></th>
                                                <th><b>Pay</b></th>
                                            </tr>
                                            </thead>
                                            <tbody>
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
                                                    {{--<td>{{$singleStudentHostelHistory->roomtype}}</td>--}}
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
                                                                <span class="badge badge-secondary" id="btnSinglePay" data-toggle="modal" data-target="#myRoomPricePay{{$singleStudentHostelHistory->hraID}}">Pay</span>
                                                                {{--<input type="button" id="btnSinglePay" class="btn btn-info" value="Pay" data-toggle="modal" data-target="#myRoomPricePay{{$singleStudentHostelHistory->hraID}}">--}}
                                                            @endcan
                                                        @else
                                                            <span class="badge badge-success">Paid</span>
                                                        {{--<input type="button" class="btn btn-info" value="Paid">--}}
                                                    @endif

                                                    <!-- Price  History Modal -->
                                                        <div class="modal fade" id="myRoomPricePay{{$singleStudentHostelHistory->hraID}}" role="dialog">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <form action="{{route('pay-hostel-fees')}}" method="post">
                                                                        @csrf
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Hostel Room Payment
                                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="message{{$singleStudentHostelHistory->hraID}}"></span>
                                                                            </h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>

                                                                        <div class="modal-body">
                                                                            {{-- <div class="row">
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
                                                                             </div>--}}
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Amount Due : </label>
                                                                                        <span class="form-control">Rs. {{$balance}}</span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="">Pay</label>
                                                                                        <input type="number" name="amount" class="form-control" min="1" max="{{$balance}}" value="{{$balance}}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @include("finance.payment_modal")
                                                                            {{--<div class="form-group">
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
                                                                            </div>--}}
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button id="btnPriceUpdate" type="submit" class="btn btn-primary">Pay</button>
                                                                            <input type="hidden" value="{{$studentId}}" name="studentID">
                                                                            <input type="hidden" value="{{$singleStudentHostelHistory->hraID}}" name="hraID">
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
                                                            <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totalBalance}}" data-toggle="modal" data-target="#myRoomsPricePay">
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
                                                    <div class="modal-header">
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
                        </div>

                        @if($busFees<>null)
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3>Transport</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered data-table" id="tblTransport" style="width: 100%">
                                                    <thead>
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
                                                            <td>{{$dt->format("F")}} - {{$dt->format("Y")}}</td>
                                                            <td><i class="fa fa-inr" aria-hidden="true"></i>{{$busFees->price}}
                                                                @php $totAmount  =   $totAmount  +  $busFees->price; @endphp
                                                            </td>
                                                            <td>
                                                                @if($check==1)
                                                                    <button class="btn btn-success">Paid</button>
                                                                @endif
                                                                @if($check==0)
                                                                    @can('transport-write')
                                                                        <button id="pay{{$dt->format("Y-m")}}" class="btn btn-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</button>
                                                                    @endcan
                                                                    <button id="paid{{$dt->format("Y-m")}}" class="btn btn-success" hidden>Paid</button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div>
                                                <span id="btnGrandTotalTransport" hidden class="btn btn-primary" data-toggle="modal" data-target="#invoiceGrandPaymentModalTransport">Pay <i class="fa fa-inr" aria-hidden="true"></i>(<span id="grandTotalTransport"></span>)</span>
                                                <div class="modal fade" id="transportGrandPaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <form action="" method="post">
                                                                @csrf
                                                                <div class="modal-header" style="">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Payment</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label for="">Due Amount</label>
                                                                        <span class="form-control">Rs. <span id="payGrandTotal"></span></span>
                                                                    </div>
                                                                    @include('finance.payment_modal')
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'">Pay</button>
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                    <input type="hidden" id="" name="invoice_ids" value="">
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
                                <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totAmount-$paidAmount}}" data-toggle="modal" data-target="#myBusFeesPay">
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
                                            <div class="modal-header">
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
                                                    {{--@php $totAmount   =   0; @endphp--}}
                                                    {{--@php $paidAmount  =   0; @endphp--}}

                                                    {{--@php $names = []; @endphp--}}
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
                                                                    {{--@php $names[$dt->format("Y-m")] = $busFees->price; @endphp--}}
                                                                    {{--@php $totAmount  =   $totAmount  +  $busFees->price; @endphp--}}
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

                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

@endsection
@section('custom-script')
    {{--billdesk
    <script src="https://pgi.billdesk.com/payments-checkout-widget/src/app.bundle.js"></script>--}}
{{--    <script src="https://pgtest.atomtech.in/staticdata/ots/js/atomcheckout.js"></script>--}}
    <script>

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
                    "_token"        :   "{{ csrf_token() }}",
                },
                success: function (data) {
                    //console.log( data.strAndChecksum);
                    if(data.status=="success") {
                        console.log(data.result);
                        window.open(data.result, "_self");
                        /*bdPayment.initialize({
                            "msg": data.strAndChecksum,
                            "options": {
                                "enableChildWindowPosting": data.enableChildWindowPosting,
                                "enablePaymentRetry": data.enablePaymentRetry,
                                "retry_attempt_count": data.retry,
                                //"txtPayCategory": data.txtPayCategory
                            },
                            "callbackUrl": data.callbackUrl,
                            "RU":"http://dev1.infotute.com"
                        });*/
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
                        account_name    :   "1"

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
                                        console.log(data.result);
                                        window.open(data.result, "_self");
                                        /*bdPayment.initialize({
                                            "msg": data.strAndChecksum,
                                            "options": {
                                                "enableChildWindowPosting": data.enableChildWindowPosting,
                                                "enablePaymentRetry": data.enablePaymentRetry,
                                                "retry_attempt_count": data.retry,
                                                //"txtPayCategory": data.txtPayCategory
                                            },
                                            "callbackUrl": data.callbackUrl,
                                            "RU":"http://dev1.infotute.com"
                                        });*/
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


            @can('finance-write')
                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                    $('.cancelPaidInvoice').click(function () {
                        var inId = $(this).attr('data-content');
                        console.log(inId);
                        swal({
                                title: "Do you want to unpay (cancel) this invoice?",
                                text: "You will not be able to recover this!",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonClass: "btn-danger",
                                confirmButtonText: "Yes, Unpay (cancel) !",
                                cancelButtonText: "No !",
                                closeOnConfirm: false,
                                closeOnCancel: false
                            },
                            function (isConfirm) {
                                if (isConfirm) {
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
                                                swal("Unpaid (Cancelled)!", response.message, "success");
                                                location.reload();
                                            } else if (response.status === "error") {
                                                swal("Error", response.message + " :)", "error");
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

                    $('.cancelPaidMultiInvoice').click(function () {
                        var multiId = $(this).attr('data-content');
                        console.log(multiId);
                        swal({
                                title: "Do you want to unpay (cancel) this invoices?",
                                text: "You will not be able to recover this!",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonClass: "btn-danger",
                                confirmButtonText: "Yes, Unpay (cancel) !",
                                cancelButtonText: "No !",
                                closeOnConfirm: false,
                                closeOnCancel: false
                            },
                            function (isConfirm) {
                                if (isConfirm) {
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
                                                swal("Unpaid (Cancelled)!", response.message, "success");
                                                location.reload();
                                            } else if (response.status === "error") {
                                                swal("Error", response.message + " :)", "error");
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
