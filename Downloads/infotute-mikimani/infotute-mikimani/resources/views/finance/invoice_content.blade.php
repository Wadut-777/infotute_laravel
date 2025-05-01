<style>
    body *::-webkit-scrollbar {

        height: 0px;

    }
</style>

<div class="content-area">
    <div class="container">
        <div class="row" style="float: right;padding-right: 10px">
            {{--            <button class="btn btn-info print-window" type="button">Print</button>--}}
        </div>

        <div class="card" style="/*margin-top: 5%*/ break-after: page">
            <div class="card-header">
                <div class="col-12 col-md-12 col-lg-12 col-sm-12">
                    <div class="row">
                        @php
                            $allSchool    =   \App\models\Settings\OrganizationSettings::where(['key'=>'inst_invoice_header'])->first();

                        @endphp
                        @if($allSchool)
                            @if($objSettings->inst_invoice_header <> null)
                                <div class="col-md-12">
                                <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_invoice_header)}}" style="width: 100%; height: 70%">
                                </div>
                            @else
                                <div class="col-lg-1 col-md-1 col-sm-3 col-3">
                                    <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" style="width: 88px">
                                    {{--<img src="../storage/Settings/OrganizationProfile/{{$objSettings->inst_logo}}" style="width: 88px">--}}
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-9 col-9" style="text-align: center;padding-top: 10px">
                                    <div style="font-size: 21px; font-weight: bold">{{$objSettings->inst_name}}</div>
                                    <p>(student copy)<br>{{$objSettings->inst_address}}</p>
                                </div>
                            @endif
                        @else
                            <div class="col-lg-1 col-md-1 col-sm-3 col-3">
                                <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" style="width: 88px">
                                {{--<img src="../storage/Settings/OrganizationProfile/{{$objSettings->inst_logo}}" style="width: 88px">--}}
                            </div>
                            <div class="col-lg-10 col-md-10 col-sm-9 col-9" style="text-align: center;padding-top: 10px">
                                <div style="font-size: 21px; font-weight: bold">{{$objSettings->inst_name}}</div>
                                <p>(student copy)<br>{{$objSettings->inst_address}}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div style="font-weight: bold; text-align: center;font-size: 22px">
                @if($finance_fees->type_name=="admission_fees" && $user_details->provisional=="yes")
                    PROVISIONAL
                @endif
                RECEIPT</div>
            <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
            <div class="row pl-5 pr-5">
                <div class="col-6">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                        <span>Receipt No :</span>
                        <strong>{{$invoice->invoice_id}}</strong>
{{--                        {{dd($invoice)}}--}}
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                        <span>Date :</span>
                        <strong>{{\Carbon\Carbon::parse($invoice_payment->payment_date)->format('d-m-Y g:i:A')}}</strong>
                    </div>
                </div>

                <div class="col-6" style="padding-left: 18%">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Name : {{$user_details->std_full_name}}</span>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <span>Unique Id : {{$user_details->id_no}}</span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Class-Section : {{$user_details->class_name}} - {{$user_details->section_name}}</span>
                    </div>
                </div>
            </div>

            {{--<div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
            <div class="row pl-5 pr-5">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <span>Name : {{$user_details->first_name}} {{$user_details->last_name}}</span>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                    <span>Unique Id : {{$user_details->id_no}}</span>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <span>Class-Section : {{$user_details->class_name}} - {{$user_details->section_name}}</span>
                </div>
            </div>--}}
            <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>

            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center">
                        <h4 class="mb-1"><strong>{{$finance_fees->fees_name}} ({{$finance_fees->fees_type}})</strong></h4>
                    </div>
                </div>
                <div class="table-responsive push">
                    <table class="table table-bordered">
                        <thead style="text-align: center">
                        <tr class="">
                            <th class="text-center ">Sl</th>
                            <th>Items</th>
                            <th class="text-center">Rate</th>
                            <th class="text-center">Qty</th>
                            <th class="text-center">Sub Amount</th>
                            <th class="text-center">Discount</th>
                            <th class="text-center">Amount</th>
                        </tr>
                        </thead>
                        @php $subtotal1 =   0; @endphp
                        @php $subtotal =   0; @endphp
                        @foreach($invoice_items as $key=>$item)
                            <tbody style="text-align: center">
                            <tr>
                                <td class="text-center">{{++$key}}</td>
                                <td>
                                    <p class="font-w600 mb-1">{{$item->item_name}}</p>
                                </td>
                                <td class="text-center">{{$item->rate}}</td>
                                <td class="text-center">{{$item->qty}}</td>
                                {{--@php $sub =  $item->rate * $item->qty; @endphp
                                @php $subtotal +=  $sub; @endphp--}}
                                <td class="text-center">
                                    @php $subtotal +=  $item->qty*$item->rate;@endphp
                                    <span><i class="fa fa-inr" aria-hidden="true">{{$item->qty*$item->rate}}</i></span>
                                    @php $per=0;@endphp
{{--                                    {{dd($item)}}--}}
                                    @if(property_exists($item,'discount'))
                                        @foreach($item->discount as $key=>$dis)
                                            {{$dis->name}}[{{$dis->percentage}}]
                                            @php $per+=$dis->percentage;@endphp
                                        @endforeach
                                    @endif
                                    {{--@if($per>0)
                                        &#8377;{{round($sub/(1-($per/100)))}}
                                    @else
                                        <span>&#8377;{{$sub}}</span>
                                    @endif--}}
                                </td>

                                <td class="text-center">

                                        @foreach($item->discount as $key=>$dis)
                                            <span>{{$dis->name}}[ {{$dis->percentage}} %]</span>
{{--                                            @php $per+=$dis->percentage;@endphp--}}
                                        @endforeach
{{--                                    <span>- &#8377;{{round($sub/(1-($per/100)))-$sub}} [{{$per}}%]</span>--}}
                                    {{--@foreach($item->discount as $key=>$dis)
                                        <span>{{$dis->name}} [{{$dis->percentage}}%]</span>
                                    @endforeach--}}
                                        @if($item->dis_type=='amount')
                                            <span>
                                                Rs. {{$item['cus_discount']}}
                                            </span>
                                        @elseif($item->dis_type=='percentage') <span>
                                                {{$item['cus_discount']}} %
                                            </span>
                                        @else
                                        @endif
                                </td>
                                <td class="text-center">
                                    <i class="fa fa-inr" aria-hidden="true">
                                        @if($item->dis_type=='amount')
                                            <span>
                                                @php
                                                    $item_tot =   $item['rate'] * $item['qty'] - $item['cus_discount'];
                                                @endphp
                                                {{ $item_tot }}
                                            </span>
                                        @elseif($item->dis_type=='percentage')
                                            @php
                                                $item_tot =   ($item['rate'] * $item['qty']) - (($item['cus_discount']/100)*($item['rate'] * $item['qty']));
                                            @endphp
                                            <span>
                                            {{ $item_tot  }}
                                        </span>
                                        @else
                                            @php
                                                $item_tot =  $item['rate'] * $item['qty'];
                                            @endphp
                                            <span>{{ $item_tot }}</span>
                                        @endif
                                    @php $subtotal1 +=  $item_tot;@endphp
                                    </i>
                                 </td>
                            </tr>
                            </tbody>
                        @endforeach
                    </table>

                    <div class="row">
                        <div class="col-6"></div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-6">Invoice Amount</div>
                                <div class="col-2"></div>
                                <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal1}}</div>
                            </div>
                            <div class="row">

                                @if($invoice->discount_qty<>null)
                                    <div class="col-6">{{$invoice->discount_label}}</div>
                                    @if($invoice->discount_type=="percentage")
                                        <div class="col-2">
                                            <label class="badge badge-pill badge-success-light">{{$invoice->discount_qty}} %</label>
                                        </div>
                                    @elseif($invoice->discount_type=="amount")
                                        <div class="col-2">
                                            <label class="badge badge-pill badge-success-light"><i class="fa fa-inr" aria-hidden="true"></i>{{$invoice->discount_qty}}</label>
                                        </div>
                                    @else
                                    @endif
                                @php $all_discount_sum =   $invoice->grand_discount;@endphp
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>-{{$all_discount_sum}}</div>
                                @endif

                            </div>
                            <div class="row">
{{--                                @php $afterDiscount =   $beforeDiscount - $discount; @endphp--}}
                                @if($invoice->discount_qty<>null)
                                    <div class="col-6">Amount After Discount</div>
                                    <div class="col-2"></div>
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal-$all_discount_sum}}{{--{{$afterDiscount}}--}}</div>
                                @endif
                            </div>
                            @if($after_all_only_special_discount>0)
                                <div class="row">
                                    <div class="col-6">Special Discount</div>
                                    <div class="col-2">
                                        <label class="badge badge-pill badge-success-light"></label>
                                    </div>
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>-{{$after_all_only_special_discount}}</div>
                                </div>
                            @endif
                            @php $final_after_discount =   ($subtotal-$all_discount_sum)-$after_all_only_special_discount @endphp
                            @if($final_after_discount<>$subtotal)
                                <div class="row">
                                    <div class="col-6">Final amount After Discount</div>
                                    <div class="col-2"></div>
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>{{$final_after_discount}}</div>
                                </div>
                            @endif
                            @php
                                $afterDiscount    =   ($subtotal-$all_discount_sum)-$after_all_only_special_discount;
                                $tax =   0; @endphp
                            @php $totTaxRate =   0; @endphp
                            @foreach($invoice_taxes as $key=>$tax)
                                @php $totTaxRate +=   $tax->tax_rate; @endphp
                            @endforeach
                            @php $tax =   ($totTaxRate/100)*$afterDiscount; @endphp
                            @php $afterTax =   $afterDiscount  +   $tax; @endphp
                            @if($totTaxRate>0)
                                <div class="row">
                                    <div class="col-6">Tax</div>
                                    <div class="col-2"><label class="badge badge-pill badge-success-light">{{$totTaxRate}} %</label></div>
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>+ {{$tax}}</div>
                                </div>
                            @endif

                            @php
                                $paid_amount  =   \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($invoice->id));
                            @endphp
                            <div class="row">
                                <div class="col-6">Paid Amount</div>
                                <div class="col-2"></div>
{{--                                <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>{{$afterTax}}</div>--}}
                                <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{$paid_amount}}</div>
                            </div>
                            @if($subtotal>$paid_amount)
                                <div class="row">
                                    <div class="col-6">Remaining</div>
                                    <div class="col-2"></div>
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{ $invoice->tot_amount-$invoice->tot_paid_amount}}</div>
                                </div>
                            @endif

                        </div>
                    </div>
                     <hr>
                    {{--<table class="table">
                        <tr>
                            <td colspan="4" class="font-w600 text-right">Invoice Amount</td>
                            <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal}}</td>
                        </tr>
                        @php $discount =   0; @endphp
                        @php $beforeDiscount =   $subtotal; @endphp
                        @if($invoice->discount_qty<>null)
                            <tr>
                                <td colspan="4" class="font-w600 text-right">Discount Amount</td>
                                <td class="text-right">
                                    - <i class="fa fa-inr" aria-hidden="true"></i>
                                    @if($invoice->discount_type=="percentage")
                                        @php $discount =   ($invoice->discount_qty/100)*$subtotal; @endphp
                                    {{$discount}} ({{$invoice->discount_qty}}%)
                                    @elseif($invoice->discount_type=="amount")
                                        @php $discount =   $invoice->discount_qty; @endphp
                                        {{$discount}}
                                    @else
                                    @endif
                                </td>
                            </tr>
                        @endif
                        @php $afterDiscount =   $beforeDiscount - $discount; @endphp
                        @if($invoice->discount_qty<>null)
                            <tr>
                                <td colspan="4" class="font-w600 text-right">Amount After Discount</td>
                                <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$afterDiscount}}</td>
                            </tr>
                        @endif
                        @php $tax =   0; @endphp
                        @php $totTaxRate =   0; @endphp
                        @foreach($invoice_taxes as $key=>$tax)
                            <tr>
                                <td colspan="4" class="font-w600 text-right">{{$tax->tax_name}}</td>
                                <td class="text-right">+ {{$tax->tax_rate}}%
                                    @php $totTaxRate +=   $tax->tax_rate; @endphp
                                </td>
                            </tr>
                        @endforeach
                        @php $tax =   ($totTaxRate/100)*$afterDiscount; @endphp
                        @php $afterTax =   $afterDiscount  +   $tax; @endphp
                        <td colspan="3">
                            @if(sizeof($allDiscounts) > 0)
                                <span>*</span>
                                @foreach($allDiscounts as $dis)
                                    <span style="font-weight: bold">{{$dis}}</span>
                                @endforeach
                                <span>scholarship</span>
                                @if(sizeof($allDiscounts) == 1)
                                    is
                                @else
                                    are
                                @endif
                                applied to this Invoice
                            @endif
                        </td>
                        <tr>
                            <td colspan="4" class="font-weight-bold text-uppercase text-right">Payable Amount</td>
                            <td class="font-weight-bold text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$afterTax}}</td>
                        </tr>

                    </table>--}}
                </div>
                    <div class="row">
                        <div class="col-md-3 col-3">
                            <div>
                                <span>Printed By</span>
                            </div>
                            <div>
                                @php $user_type     =   Auth::user()->user_type;    @endphp
                                @php $user_type_id  =   Auth::user()->user_id;    @endphp
                                @if($user_type=="parent"||$user_type=="student")
                                    <span>Self</span>
                                @elseif($user_type=="super_admin")
                                    <span>{{$user_type}}</span>
                                @else
                                    <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{ucwords($user_type)}})</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <div>
                                <span>Collected By</span>
                            </div>
                        @foreach($invoice_payment_all as $single)
                            @if($single->collector_id<>null)
                                @if($single->payment_type=="manual")
                                        <div>
                                            @if($single->collector_id<>null)
                                                @php
                                                    $user   =   \App\Services\MyHelper::getUserDetailFromAuth($single->collector_id);
                                                @endphp
                                                @php $user_type     =   $user->user_type;    @endphp
                                                @php $user_type_id  =   $user->user_id;    @endphp
                                                @if($user_type=="parent"||$user_type=="student")
                                                    <span>Online</span>
                                                @elseif($user_type=="super_admin")
                                                    <span>{{$user_type}}</span>
                                                @else
                                                    <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{ucwords($user_type)}})</span>
                                                @endif
                                            @endif
                                        </div>
                                @elseif($single->payment_type=="online")
                                        <div>
                                            <span>Online</span>
                                        </div>
                                @endif
                            @endif
                        @endforeach
                        </div>
                        <div class="col-md-4 col-4">
                            <div>
                                <span>Paid By</span>
                            </div>
                            @foreach($invoice_payment_all as $single)
                                <div>
                                    <span>{{$single->payment_method}} <i class="fa fa-inr" aria-hidden="true"></i> {{$single->paid_amount}}</span>
                                    @if($single->payment_method=="debit_card"||$single->payment_method=="credit_card"||$single->payment_method=="online"||$single->payment_method=="cheque")
                                        <span>({{$single->transaction_id}})</span>
                                    @endif
                                    on <span style="font-size: x-small">{{\Carbon\Carbon::parse($single->payment_date)->format('d-m-Y g:i A')}}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-2 col-2">
                            <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                        </div>
                    </div>

                    {{--<div class="col-lg-12 col-md-12 col-sm-12 col-12" style="float: right">
                        <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Printed By</span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        @php $user_type     =   Auth::user()->user_type;    @endphp
                        @php $user_type_id  =   Auth::user()->user_id;    @endphp
                        @if($user_type=="parent"||$user_type=="student")
                            <span>Self</span>
                        @elseif($user_type=="super_admin")
                            <span>{{$user_type}}</span>
                        @else
                            <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{$user_type}})</span>
                        @endif
                    </div>--}}

                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span style="font-size: 10px">**This is a computer generated receipt**</span>
                    </div>

            </div>
         {{--   @php
                $inst_invoice_footer    =   \App\models\Settings\OrganizationSettings::where(['key'=>'inst_invoice_footer'])->first();

            @endphp
            @if($inst_invoice_footer)
                @if($objSettings->inst_invoice_footer <> null)
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-12">
                                <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_invoice_footer)}}" style="width: 100%; height: 60%">
                            </div>
                        </div>
                    </div>
                @endif
            @endif--}}
        </div>

        @if($doubleInvoice)
            <div class="card" style="/*margin-top: 10%*/">
                <div class="card-header">
                    <div class="col-12 col-md-12 col-lg-12 col-sm-12">
                        <div class="row">
                            @php
                                $allSchool    =   \App\models\Settings\OrganizationSettings::where(['key'=>'inst_invoice_header'])->first();

                            @endphp
                            @if($allSchool)
                                @if($objSettings->inst_invoice_header <> null)
                                    <div class="col-md-12">
                                    <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_invoice_header)}}" style="width: 100%; height: 70%">
                                    </div>
                                @else
                                    <div class="col-lg-1 col-md-1 col-sm-3 col-3">
                                        <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" style="width: 88px">
                                        {{--<img src="../storage/Settings/OrganizationProfile/{{$objSettings->inst_logo}}" style="width: 88px">--}}
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-9 col-9" style="text-align: center;padding-top: 10px">
                                        <div style="font-size: 21px; font-weight: bold">{{$objSettings->inst_name}}</div>
                                        <p>(institute copy)<br>{{$objSettings->inst_address}}</p>
                                    </div>
                                @endif
                            @else
                                <div class="col-lg-1 col-md-1 col-sm-3 col-3">
                                    <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" style="width: 88px">
                                    {{--<img src="../storage/Settings/OrganizationProfile/{{$objSettings->inst_logo}}" style="width: 88px">--}}
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-9 col-9" style="text-align: center;padding-top: 10px">
                                    <div style="font-size: 21px; font-weight: bold">{{$objSettings->inst_name}}</div>
                                    <p>(institute copy)<br>{{$objSettings->inst_address}}</p>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
                <div style="font-weight: bold; text-align: center;font-size: 22px">
                    @if($finance_fees->type_name=="admission_fees" && $user_details->provisional=="yes")
                        PROVISIONAL
                    @endif
                    RECEIPT</div>
                <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
                <div class="row pl-5 pr-5">
                    <div class="col-6">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                            <span>Receipt No :</span>
                            <strong>{{$invoice->invoice_id}}</strong>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                            <span>Date :</span>
                            <strong>{{\Carbon\Carbon::parse($invoice_payment->payment_date)->format('d-m-Y g:i:A')}}</strong>
                        </div>
                    </div>

                    <div class="col-6" style="padding-left: 18%">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                            <span>Name : {{$user_details->std_full_name}}</span>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                            <span>Unique Id : {{$user_details->id_no}}</span>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                            <span>Class-Section : {{$user_details->class_name}} - {{$user_details->section_name}}</span>
                        </div>
                    </div>
                </div>

                {{--<div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
                <div class="row pl-5 pr-5">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Name : {{$user_details->first_name}} {{$user_details->last_name}}</span>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <span>Unique Id : {{$user_details->id_no}}</span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Class-Section : {{$user_details->class_name}} - {{$user_details->section_name}}</span>
                    </div>
                </div>--}}
                <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center">
                            <h4 class="mb-1"><strong>{{$finance_fees->fees_name}} ({{$finance_fees->fees_type}})</strong></h4>
                        </div>
                    </div>
                    <div class="table-responsive push">
                        <table class="table table-bordered">
                            <thead style="text-align: center">
                            <tr class="">
                                <th class="text-center ">Sl</th>
                                <th>Items</th>
                                <th class="text-center">Rate</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Sub Amount</th>
                                <th class="text-center">Discount</th>
                                <th class="text-center">Amount</th>
                            </tr>
                            </thead>
                            @php $subtotal1 =   0; @endphp
                            @php $subtotal =   0; @endphp
                            @foreach($invoice_items as $key=>$item)
                                <tbody style="text-align: center">
                                <tr>
                                    <td class="text-center">{{++$key}}</td>
                                    <td>
                                        <p class="font-w600 mb-1">{{$item->item_name}}</p>
                                    </td>
                                    <td class="text-center">{{$item->rate}}</td>
                                    <td class="text-center">{{$item->qty}}</td>
                                    {{--@php $sub =  $item->rate * $item->qty; @endphp
                                    @php $subtotal +=  $sub; @endphp--}}
                                    <td class="text-center">
                                        @php $subtotal +=  $item->qty*$item->rate;@endphp
                                        <span><i class="fa fa-inr" aria-hidden="true">{{$item->qty*$item->rate}}</i></span>
                                        @php $per=0;@endphp
                                        {{--                                    {{dd($item)}}--}}
                                        @if(property_exists($item,'discount'))
                                            @foreach($item->discount as $key=>$dis)
                                                {{$dis->name}}[{{$dis->percentage}}]
                                                @php $per+=$dis->percentage;@endphp
                                            @endforeach
                                        @endif
                                        {{--@if($per>0)
                                            &#8377;{{round($sub/(1-($per/100)))}}
                                        @else
                                            <span>&#8377;{{$sub}}</span>
                                        @endif--}}
                                    </td>

                                    <td class="text-center">

                                        @foreach($item->discount as $key=>$dis)
                                            <span>{{$dis->name}}[ {{$dis->percentage}} %]</span>
                                            {{--                                            @php $per+=$dis->percentage;@endphp--}}
                                        @endforeach
                                        {{--                                    <span>- &#8377;{{round($sub/(1-($per/100)))-$sub}} [{{$per}}%]</span>--}}
                                        {{--@foreach($item->discount as $key=>$dis)
                                            <span>{{$dis->name}} [{{$dis->percentage}}%]</span>
                                        @endforeach--}}
                                        @if($item->dis_type=='amount')
                                            <span>
                                                Rs. {{$item['cus_discount']}}
                                            </span>
                                        @elseif($item->dis_type=='percentage') <span>
                                                {{$item['cus_discount']}} %
                                            </span>
                                        @else
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <i class="fa fa-inr" aria-hidden="true">
                                            @if($item->dis_type=='amount')
                                                <span>
                                                @php
                                                    $item_tot =   $item['rate'] * $item['qty'] - $item['cus_discount'];
                                                @endphp
                                                    {{ $item_tot }}
                                            </span>
                                            @elseif($item->dis_type=='percentage')
                                                @php
                                                    $item_tot =   ($item['rate'] * $item['qty']) - (($item['cus_discount']/100)*($item['rate'] * $item['qty']));
                                                @endphp
                                                <span>
                                            {{ $item_tot  }}
                                        </span>
                                            @else
                                                @php
                                                    $item_tot =  $item['rate'] * $item['qty'];
                                                @endphp
                                                <span>{{ $item_tot }}</span>
                                            @endif
                                            @php $subtotal1 +=  $item_tot;@endphp
                                        </i>
                                    </td>
                                </tr>
                                </tbody>
                            @endforeach
                        </table>

                        <div class="row">
                            <div class="col-6"></div>
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6">Invoice Amount</div>
                                    <div class="col-2"></div>
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal1}}</div>
                                </div>
                                <div class="row">

                                    @if($invoice->discount_qty<>null)
                                        <div class="col-6">{{$invoice->discount_label}}</div>
                                        @if($invoice->discount_type=="percentage")
                                            <div class="col-2">
                                                <label class="badge badge-pill badge-success-light">{{$invoice->discount_qty}} %</label>
                                            </div>
                                        @elseif($invoice->discount_type=="amount")
                                            <div class="col-2">
                                                <label class="badge badge-pill badge-success-light"><i class="fa fa-inr" aria-hidden="true"></i>{{$invoice->discount_qty}}</label>
                                            </div>
                                        @else
                                        @endif
                                        <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>-{{$all_discount_sum}}</div>
                                    @endif

                                </div>
                                <div class="row">
                                    {{--                                @php $afterDiscount =   $beforeDiscount - $discount; @endphp--}}
                                    @if($invoice->discount_qty<>null)
                                        <div class="col-6">Amount After Discount</div>
                                        <div class="col-2"></div>
                                        <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal-$all_discount_sum}}{{--{{$afterDiscount}}--}}</div>
                                    @endif
                                </div>
                                @if($after_all_only_special_discount>0)
                                    <div class="row">
                                        <div class="col-6">Special Discount</div>
                                        <div class="col-2">
                                            <label class="badge badge-pill badge-success-light"></label>
                                        </div>
                                        <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>-{{$after_all_only_special_discount}}</div>
                                    </div>
                                @endif
                                @php $final_after_discount =   ($subtotal-$all_discount_sum)-$after_all_only_special_discount @endphp
                                @if($final_after_discount<>$subtotal)
                                    <div class="row">
                                        <div class="col-6">Final amount After Discount</div>
                                        <div class="col-2"></div>
                                        <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>{{$final_after_discount}}</div>
                                    </div>
                                @endif
                                @php
                                    $afterDiscount    =   ($subtotal-$all_discount_sum)-$after_all_only_special_discount;
                                    $tax =   0; @endphp
                                @php $totTaxRate =   0; @endphp
                                @foreach($invoice_taxes as $key=>$tax)
                                    @php $totTaxRate +=   $tax->tax_rate; @endphp
                                @endforeach
                                @php $tax =   ($totTaxRate/100)*$afterDiscount; @endphp
                                @php $afterTax =   $afterDiscount  +   $tax; @endphp
                                @if($totTaxRate>0)
                                    <div class="row">
                                        <div class="col-6">Tax</div>
                                        <div class="col-2"><label class="badge badge-pill badge-success-light">{{$totTaxRate}} %</label></div>
                                        <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>+ {{$tax}}</div>
                                    </div>
                                @endif

                                @php
                                    $paid_amount  =   \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($invoice->id));
                                @endphp
                                <div class="row">
                                    <div class="col-6">Paid Amount</div>
                                    <div class="col-2"></div>
                                    {{--                                <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i>{{$afterTax}}</div>--}}
                                    <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{$paid_amount}}</div>
                                </div>
                                @if($subtotal>$paid_amount)
                                    <div class="row">
                                        <div class="col-6">Remaining</div>
                                        <div class="col-2"></div>
                                        <div class="col-4"><i class="fa fa-inr" aria-hidden="true"></i> {{ $invoice->tot_amount-$invoice->tot_paid_amount}}</div>
                                    </div>
                                @endif

                            </div>
                        </div>
                        <hr>
                        {{--<table class="table">
                            <tr>
                                <td colspan="4" class="font-w600 text-right">Invoice Amount</td>
                                <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$subtotal}}</td>
                            </tr>
                            @php $discount =   0; @endphp
                            @php $beforeDiscount =   $subtotal; @endphp
                            @if($invoice->discount_qty<>null)
                                <tr>
                                    <td colspan="4" class="font-w600 text-right">Discount Amount</td>
                                    <td class="text-right">
                                        - <i class="fa fa-inr" aria-hidden="true"></i>
                                        @if($invoice->discount_type=="percentage")
                                            @php $discount =   ($invoice->discount_qty/100)*$subtotal; @endphp
                                        {{$discount}} ({{$invoice->discount_qty}}%)
                                        @elseif($invoice->discount_type=="amount")
                                            @php $discount =   $invoice->discount_qty; @endphp
                                            {{$discount}}
                                        @else
                                        @endif
                                    </td>
                                </tr>
                            @endif
                            @php $afterDiscount =   $beforeDiscount - $discount; @endphp
                            @if($invoice->discount_qty<>null)
                                <tr>
                                    <td colspan="4" class="font-w600 text-right">Amount After Discount</td>
                                    <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$afterDiscount}}</td>
                                </tr>
                            @endif
                            @php $tax =   0; @endphp
                            @php $totTaxRate =   0; @endphp
                            @foreach($invoice_taxes as $key=>$tax)
                                <tr>
                                    <td colspan="4" class="font-w600 text-right">{{$tax->tax_name}}</td>
                                    <td class="text-right">+ {{$tax->tax_rate}}%
                                        @php $totTaxRate +=   $tax->tax_rate; @endphp
                                    </td>
                                </tr>
                            @endforeach
                            @php $tax =   ($totTaxRate/100)*$afterDiscount; @endphp
                            @php $afterTax =   $afterDiscount  +   $tax; @endphp
                            <td colspan="3">
                                @if(sizeof($allDiscounts) > 0)
                                    <span>*</span>
                                    @foreach($allDiscounts as $dis)
                                        <span style="font-weight: bold">{{$dis}}</span>
                                    @endforeach
                                    <span>scholarship</span>
                                    @if(sizeof($allDiscounts) == 1)
                                        is
                                    @else
                                        are
                                    @endif
                                    applied to this Invoice
                                @endif
                            </td>
                            <tr>
                                <td colspan="4" class="font-weight-bold text-uppercase text-right">Payable Amount</td>
                                <td class="font-weight-bold text-right"><i class="fa fa-inr" aria-hidden="true"></i> {{$afterTax}}</td>
                            </tr>

                        </table>--}}
                    </div>
                    <div class="row">
                        <div class="col-md-3 col-3">
                            <div>
                                <span>Printed By</span>
                            </div>
                            <div>
                                @php $user_type     =   Auth::user()->user_type;    @endphp
                                @php $user_type_id  =   Auth::user()->user_id;    @endphp
                                @if($user_type=="parent"||$user_type=="student")
                                    <span>Self</span>
                                @elseif($user_type=="super_admin")
                                    <span>{{$user_type}}</span>
                                @else
                                    <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{ucwords($user_type)}})</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <div>
                                <span>Collected By</span>
                            </div>
                            @foreach($invoice_payment_all as $single)
                                @if($single->collector_id<>null)
                                    @if($single->payment_type=="manual")
                                        <div>
                                            @if($single->collector_id<>null)
                                                @php
                                                    $user   =   \App\Services\MyHelper::getUserDetailFromAuth($single->collector_id);
                                                @endphp
                                                @php $user_type     =   $user->user_type;    @endphp
                                                @php $user_type_id  =   $user->user_id;    @endphp
                                                @if($user_type=="parent"||$user_type=="student")
                                                    <span>Online</span>
                                                @elseif($user_type=="super_admin")
                                                    <span>{{$user_type}}</span>
                                                @else
                                                    <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{ucwords($user_type)}})</span>
                                                @endif
                                            @endif
                                        </div>
                                    @elseif($single->payment_type=="online")
                                        <div>
                                            <span>Online</span>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                        <div class="col-md-4 col-4">
                            <div>
                                <span>Paid By</span>
                            </div>
                            @foreach($invoice_payment_all as $single)
                                <div>
                                    <span>{{$single->payment_method}} <i class="fa fa-inr" aria-hidden="true"></i> {{$single->paid_amount}}</span>
                                    @if($single->payment_method=="debit_card"||$single->payment_method=="credit_card"||$single->payment_method=="online"||$single->payment_method=="cheque")
                                        <span>({{$single->transaction_id}})</span>
                                    @endif
                                    on <span style="font-size: x-small">{{\Carbon\Carbon::parse($single->payment_date)->format('d-m-Y g:i A')}}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-2 col-2">
                            <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                        </div>
                    </div>

                    {{--<div class="col-lg-12 col-md-12 col-sm-12 col-12" style="float: right">
                        <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span>Printed By</span>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        @php $user_type     =   Auth::user()->user_type;    @endphp
                        @php $user_type_id  =   Auth::user()->user_id;    @endphp
                        @if($user_type=="parent"||$user_type=="student")
                            <span>Self</span>
                        @elseif($user_type=="super_admin")
                            <span>{{$user_type}}</span>
                        @else
                            <span>{{\App\Services\MyHelper::getUserDetail($user_type,$user_type_id)}} ({{$user_type}})</span>
                        @endif
                    </div>--}}

                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span style="font-size: 10px">**This is a computer generated receipt**</span>
                    </div>

                </div>
                {{--@php
                    $inst_invoice_footer    =   \App\models\Settings\OrganizationSettings::where(['key'=>'inst_invoice_footer'])->first();

                @endphp
                @if($inst_invoice_footer)
                    @if($objSettings->inst_invoice_footer <> null)
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-12">
                                    <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_invoice_footer)}}" style="width: 100%; height: 60%">
                                </div>
                            </div>
                        </div>
                    @endif
                @endif--}}
            </div>
        @endif
    </div>
</div>
