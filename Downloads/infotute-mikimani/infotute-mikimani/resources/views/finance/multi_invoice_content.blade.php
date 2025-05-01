<div class="content-area">
    <div class="container">
        <div class="row" style="float: right;padding-right: 10px">
            {{--            <button class="btn btn-info print-window" type="button">Print</button>--}}
        </div>

        <div class="card" style="/*margin-top: 5%;*/  break-after: page">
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
                @if($provisional && $user_details->provisional=="Yes")
                    PROVISIONAL
                @endif
                RECEIPT</div>
            <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
            <div class="row pl-5 pr-5">
                <div class="col-6">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                        <span>Receipt No :</span>
                        <strong>{{$multi_payment->transaction_id}}</strong>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                        <span>Date :</span>
                        <strong>{{$multi_payment->payment_date}}</strong>
                        {{--                    <strong>{{\Carbon\Carbon::parse($multi_payment->created_at)->format('d-m-Y h:i:s')}}</strong>--}}
                    </div>
                </div>
                <div class="col-6" style="padding-left: 18%">
                    <div class="row pl-5 pr-5">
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

                <div class="table-responsive push">
                    <table class="table table-bordered">
                        <tr class="">
                            <th class="text-center ">Invoice No</th>
                            <th>Invoice(s)</th>
                            <th>Amount</th>
                            <th>Discount</th>
                            <th>Tax</th>
                            <th class="text-right">Total</th>
                        </tr>
                        @php $total =   0; @endphp
                        @foreach($invoices as $key=>$invoice)
                            <tr>
                                <td class="text-center"><b>{{$invoice->details->invoice_id}}</b></td>
                                <td>
                                    <b class="font-w600 mb-1" style="margin-left: 2%">{{ \App\Services\MyHelper::getFeesName($invoice->details->fees_id) }}</b>
                                    @foreach($invoice->invoice_items as $invoice_items)
                                        <li class="font-w600 mb-1" style="margin-left: 5%">{{$invoice_items->item_name}}</li>
                                       {{-- @php $total+=$invoice_items->qty*$invoice_items->rate @endphp--}}
                                    @endforeach
                                </td>
                                <td>
                                    <br><br>
                                    @foreach($invoice->invoice_items as $invoice_items)
                                        <p class="font-w600 mb-1" style="margin-left: 5%">
                                            &#8377;
                                            <span>{{$invoice_items->qty*$invoice_items->rate}}</i></span>
                                        </p>
                                    @endforeach
                                        <b style="margin-left: 40%"> &#8377; {{$invoice->original_single_all_item_total}}</b>

                                </td>
                                <td>
                                    <br><br>
                                    {{---  &#8377; {{$invoice->original_item_total_after_special_discount}}--}}

                                    {{--<span>- &#8377;{{round($invoice->total/(1-($per/100)))-$invoice->total}} [{{$per}}%]</span>--}}
                                    @foreach($invoice->invoice_items as $invoice_items)
                                        <p class="font-w600 mb-1" >
                                        -  &#8377; {{$invoice_items->tot_dis}}
                                        </p>
                                    @endforeach
                                    <b style="margin-left: 40%">-  &#8377; {{$invoice->abi_dis}}</b>
                                </td>
                                <td>
                                    <br><br>

                                    @foreach($invoice->invoice_items as $invoice_items)
                                        <p class="font-w600 mb-1">
                                        +  &#8377; {{$invoice->invoice_tax}}
                                        </p>
                                    @endforeach
                                        <b style="margin-left: 40%">+  &#8377; {{$invoice->invoice_tax}}</b>
                                </td>
                                <td>
                                    <br> <br>
                                    @foreach($invoice->invoice_items as $invoice_items)
                                        <p class="font-w600 mb-1" style="margin-left: 5%">
                                            &#8377;{{$invoice_items->tot_amt}}
                                        </p>
                                    @endforeach
                                        {{--<b style="margin-left: 30%">&#8377; {{$invoice->total}}</b>--}}
                                        <b style="margin-left: 30%">&#8377; {{$invoice->original_single_all_item_total - $invoice->abi_dis}}</b>
                                </td>
                                @php
                                    $total+=$invoice->total
                                @endphp
                            </tr>
                        @endforeach
                    </table>
                    <table class="table">
                        <tr>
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
                            <td colspan="1" class="font-weight-bold text-uppercase text-right">Amount Paid</td>
                            <td class="font-weight-bold text-right"><i class="fa fa-inr" aria-hidden="true"></i>{{$total}} </td>
                        </tr>

                    </table>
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
                        <div>
                            @if($multi_payment->collector_id<>null)

                                @if($multi_payment->collector_id<>null)
                                    @php
                                        $user   =   \App\Services\MyHelper::getUserDetailFromAuth($multi_payment->collector_id);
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

                            @else
                                <span>Online</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-3 col-3">
                        <div>
                            <span>Paid By</span>
                        </div>
                        <div>
                            @foreach($transaction_details as $sinDetail)
                                <div>
                                <span>{{$sinDetail->payment_method}} <i class="fa fa-inr" aria-hidden="true"></i> {{$sinDetail->paid_amount}}</span>
                                @if($sinDetail->payment_method=="debit_card"||$sinDetail->payment_method=="credit_card"||$sinDetail->payment_method=="online"||$sinDetail->payment_method=="cheque"||$sinDetail->payment_method=="upi")
                                    <span>({{$sinDetail->transaction_id}})</span>
                                @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-3 col-3">
                        <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                    </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <span style="font-size: 10px">**This is a computer generated receipt**</span>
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
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <span style="font-size: 10px">**This is a computer generated receipt**</span>
                </div>--}}

            </div>
           {{-- @php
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
                    @if($provisional && $user_details->provisional=="Yes")
                        PROVISIONAL
                    @endif
                    RECEIPT</div>
                <div class="col-12" style="border-bottom: 1px solid #eae9e9"></div>
                <div class="row pl-5 pr-5">
                    <div class="col-6">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                            <span>Receipt No :</span>
                            <strong>{{$multi_payment->transaction_id}}</strong>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12 col-xl-12">
                            <span>Date :</span>
                            <strong>{{$multi_payment->payment_date}}</strong>
                            {{--                    <strong>{{\Carbon\Carbon::parse($multi_payment->created_at)->format('d-m-Y h:i:s')}}</strong>--}}
                        </div>
                    </div>
                    <div class="col-6" style="padding-left: 18%">
                        <div class="row pl-5 pr-5">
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

                    <div class="table-responsive push">
                        <table class="table table-bordered">
                            <tr class="">
                                <th class="text-center ">Invoice Id</th>
                                <th>Invoice</th>
                                <th>Amount</th>
                                <th>Discount</th>
                                <th>Tax</th>
                                <th class="text-right">Total</th>
                            </tr>
                            @php $total =   0; @endphp
                            @foreach($invoices as $key=>$invoice)
                                <tr>
                                    <td class="text-center"><b>{{$invoice->details->invoice_id}}</b></td>
                                    <td>
                                        <b class="font-w600 mb-1" style="margin-left: 2%">{{ \App\Services\MyHelper::getFeesName($invoice->details->fees_id) }}</b>
                                        @foreach($invoice->invoice_items as $invoice_items)
                                            <li class="font-w600 mb-1" style="margin-left: 5%">{{$invoice_items->item_name}}</li>
                                            {{-- @php $total+=$invoice_items->qty*$invoice_items->rate @endphp--}}
                                        @endforeach
                                    </td>
                                    <td>
                                        <br><br>
                                        @foreach($invoice->invoice_items as $invoice_items)
                                            <p class="font-w600 mb-1" style="margin-left: 5%">
                                                &#8377;
                                                <span>{{$invoice_items->qty*$invoice_items->rate}}</i></span>
                                            </p>
                                        @endforeach
                                        <b style="margin-left: 40%"> &#8377; {{$invoice->original_single_all_item_total}}</b>

                                    </td>
                                    <td>
                                        <br><br>
                                        @foreach($invoice->invoice_items as $invoice_items)
                                            <p class="font-w600 mb-1" >
                                                -  &#8377; {{$invoice_items->tot_dis}}
                                            </p>
                                        @endforeach
                                        {{---  &#8377; {{$invoice->original_item_total_after_special_discount}}--}}
                                      {{--  <b style="margin-left: 40%">-  &#8377; {{$invoice->original_single_all_item_total - $invoice->total -   $invoice->original_item_total_after_special_discount}}</b>--}}
                                        <b style="margin-left: 40%">-  &#8377; {{$invoice->abi_dis}}</b>
                                        {{--<span>- &#8377;{{round($invoice->total/(1-($per/100)))-$invoice->total}} [{{$per}}%]</span>--}}
                                    </td>
                                    <td>
                                        <br><br>
                                        @foreach($invoice->invoice_items as $invoice_items)
                                            <p class="font-w600 mb-1">
                                                +  &#8377; {{$invoice->invoice_tax}}
                                            </p>
                                        @endforeach
                                        <b style="margin-left: 40%">+  &#8377; {{$invoice->invoice_tax}}</b>
                                    </td>
                                    <td>
                                        <br><br>
                                        @foreach($invoice->invoice_items as $invoice_items)
                                            <p class="font-w600 mb-1" style="margin-left: 5%">
                                                &#8377;{{$invoice_items->qty*$invoice_items->rate}}
                                            </p>
                                        @endforeach
                                        {{--<b style="margin-left: 30%">&#8377; {{$invoice->total}}</b>--}}
                                        <b style="margin-left: 30%">&#8377; {{$invoice->original_single_all_item_total - $invoice->abi_dis}}</b>
                                    </td>
                                    @php
                                        $total+=$invoice->total;
                                     @endphp
                                </tr>
                            @endforeach
                        </table>
                        <table class="table">
                            <tr>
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
                                <td colspan="1" class="font-weight-bold text-uppercase text-right">Amount Paid</td>
                                <td class="font-weight-bold text-right"><i class="fa fa-inr" aria-hidden="true"></i>{{$total}} </td>
                            </tr>

                        </table>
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
                            <div>
                                @if($multi_payment->collector_id<>null)

                                    @if($multi_payment->collector_id<>null)
                                        @php
                                            $user   =   \App\Services\MyHelper::getUserDetailFromAuth($multi_payment->collector_id);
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

                                @else
                                    <span>Online</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <div>
                                <span>Paid By</span>
                            </div>
                            <div>
                                @foreach($transaction_details as $sinDetail)
                                    <div>
                                        <span>{{$sinDetail->payment_method}} <i class="fa fa-inr" aria-hidden="true"></i> {{$sinDetail->paid_amount}}</span>
                                        @if($sinDetail->payment_method=="debit_card"||$sinDetail->payment_method=="credit_card"||$sinDetail->payment_method=="online"||$sinDetail->payment_method=="cheque"||$sinDetail->payment_method=="upi")
                                            <span>({{$sinDetail->transaction_id}})</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <span style="float: right;width: 20%"><img src="{{URL::asset('assets/images/invoice/paid.png')}}"></span>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span style="font-size: 10px">**This is a computer generated receipt**</span>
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
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <span style="font-size: 10px">**This is a computer generated receipt**</span>
                    </div>--}}

                </div>
               {{-- @php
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
