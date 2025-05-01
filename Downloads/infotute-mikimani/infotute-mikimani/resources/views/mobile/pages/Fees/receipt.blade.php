@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
        .present
        {
            color: white;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">

            @include('finance.invoice_content')



{{--            <div class="card">--}}
{{--                <div class="card-header">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-lg-6 col-md-6 col-sm-6">--}}
{{--                            <h3 class="card-title"><img src="{{URL::asset('storage/institute/infotute.png')}}" style="height: 60px;"></h3>--}}
{{--                        </div>--}}
{{--                        <div class="col-lg-6 col-md-6 col-sm-6">--}}
{{--                            <h3>Invoice</h3>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div class="card-body">--}}
{{--                    <div class="card-body pl-0 pr-0">--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-6 col-md-6 col-sm-6">--}}
{{--                                <span>Invoice No.</span>--}}
{{--                                <strong>{{$invoice->invoice_id}}</strong>--}}
{{--                            </div>--}}
{{--                            <div class="col-lg-6 col-md-6 col-sm-6 text-right">--}}
{{--                                <span>Payment Date</span>--}}
{{--                                <strong>{{\Carbon\Carbon::parse($invoice_payment->payment_date)->format('d-m-Y h:i:s')}}</strong>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    --}}{{--<div class="dropdown-divider"></div>--}}
{{--                    <div class="row pt-4">--}}
{{--                        <div class="col-lg-6 col-md-6 col-sm-6">--}}
{{--                            <p class="h3">To</p>--}}
{{--                            <h4 class="mb-1"><strong>{{$user_details->first_name}} {{$user_details->last_name}}</strong></h4>--}}
{{--                            <address>--}}
{{--                                <label>Unique Id:</label><span style="font-weight: bold"> {{$user_details->id_no}}</span><br>--}}
{{--                                <label>Class-Section:</label><span style="font-weight: bold"> {{$user_details->class_name}} - {{$user_details->section_name}}</span><br>--}}
{{--                            </address>--}}
{{--                        </div>--}}
{{--                        <div class="col-lg-6 col-md-6 col-sm-6 float-right" style="padding-left: 27%">--}}
{{--                            <h4 class="mb-1"><strong>{{$finance_fees->fees_name}} ({{$finance_fees->fees_type}})</strong></h4>--}}
{{--                            --}}{{--<p class="h3">From</p>--}}
{{--                            <h4 class="mb-1"><strong>Institute</strong></h4>--}}
{{--                            <address>--}}
{{--                                Street Address<br>--}}
{{--                                State, City<br>--}}
{{--                                Region, Postal Code<br>--}}
{{--                                ctr@example.com--}}
{{--                            </address>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="table-responsive push">--}}
{{--                        <table class="table table-bordered">--}}
{{--                            <tr class="">--}}
{{--                                <th class="text-center ">Sl</th>--}}
{{--                                <th>Items</th>--}}
{{--                                <th class="text-center">Rate</th>--}}
{{--                                <th class="text-right">Qty</th>--}}
{{--                                <th class="text-right">Total</th>--}}
{{--                            </tr>--}}
{{--                            @php $subtotal =   0; @endphp--}}
{{--                            @foreach($invoice_items as $key=>$item)--}}
{{--                                <tr>--}}
{{--                                    <td class="text-center">{{++$key}}</td>--}}
{{--                                    <td>--}}
{{--                                        <p class="font-w600 mb-1">{{$item->item_name}}</p>--}}
{{--                                    </td>--}}
{{--                                    <td class="text-center">{{$item->rate}}</td>--}}
{{--                                    <td class="text-right">{{$item->qty}}</td>--}}
{{--                                    @php $sub =  $item->rate * $item->qty; @endphp--}}
{{--                                    @php $subtotal +=  $sub; @endphp--}}
{{--                                    <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$sub}}</td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}
{{--                        </table>--}}
{{--                        <table class="table">--}}
{{--                            <tr>--}}
{{--                                <td colspan="4" class="font-w600 text-right">Subtotal</td>--}}
{{--                                <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal}}</td>--}}
{{--                            </tr>--}}
{{--                            @php $discount =   0; @endphp--}}
{{--                            @php $beforeDiscount =   $subtotal; @endphp--}}
{{--                            @if($invoice->discount<>null)--}}
{{--                                <tr>--}}
{{--                                    <td colspan="4" class="font-w600 text-right">Discount Amount</td>--}}
{{--                                    <td class="text-right">--}}
{{--                                        - <i class="fa fa-inr" aria-hidden="true"></i>--}}
{{--                                        @if($invoice->discount_type=="percentage")--}}
{{--                                            @php $discount =   ($invoice->discount_qty/100)*$subtotal; @endphp--}}
{{--                                            {{$discount}} ({{$invoice->discount_qty}}%)--}}
{{--                                        @elseif($invoice->discount_type=="amount")--}}
{{--                                            @php $discount =   $invoice->discount_qty; @endphp--}}
{{--                                            {{$discount}}--}}
{{--                                        @else--}}
{{--                                        @endif--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
{{--                            @endif--}}
{{--                            @php $afterDiscount =   $beforeDiscount - $discount; @endphp--}}
{{--                            @if($invoice->discount<>null)--}}
{{--                                <tr>--}}
{{--                                    <td colspan="4" class="font-w600 text-right">After Discount</td>--}}
{{--                                    <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$afterDiscount}}</td>--}}
{{--                                </tr>--}}
{{--                            @endif--}}
{{--                            @php $tax =   0; @endphp--}}
{{--                            @php $totTaxRate =   0; @endphp--}}
{{--                            @foreach($invoice_taxes as $key=>$tax)--}}
{{--                                <tr>--}}
{{--                                    <td colspan="4" class="font-w600 text-right">{{$tax->tax_name}}</td>--}}
{{--                                    <td class="text-right">--}}
{{--                                        + {{$tax->tax_rate}}%--}}
{{--                                        @php $totTaxRate +=   $tax->tax_rate; @endphp--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}
{{--                            @php $tax =   ($totTaxRate/100)*$afterDiscount; @endphp--}}
{{--                            @php $afterTax =   $afterDiscount  +   $tax; @endphp--}}
{{--                            <tr>--}}
{{--                                <td colspan="4" class="font-weight-bold text-uppercase text-right">Total Due</td>--}}
{{--                                <td class="font-weight-bold text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$afterTax}}</td>--}}
{{--                            </tr>--}}

{{--                            --}}{{--<tr>--}}
{{--                                <td colspan="5" class="text-right">--}}
{{--                                    <button type="button" class="btn btn-primary" onClick="javascript:window.print();"><i class="si si-wallet"></i> Pay Invoice</button>--}}
{{--                                    <button type="button" class="btn btn-secondary" onClick="javascript:window.print();"><i class="si si-paper-plane"></i> Send Invoice</button>--}}
{{--                                    <button type="button" class="btn btn-warning" onClick="javascript:window.print();"><i class="si si-printer"></i> Print Invoice</button>--}}
{{--                                </td>--}}
{{--                            </tr>--}}
{{--                        </table>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
    </div>
@endsection

@section('mobile-custom-script')

@endsection




